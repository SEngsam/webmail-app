<?php

namespace Tests\Feature;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use Webklex\PHPIMAP\ClientManager;
use Webklex\PHPIMAP\Exceptions\ConnectionFailedException;
use Tests\TestCase;

class MailServiceTest extends TestCase
{
    public function test_send_email()
    {
        // ================= إعداد بيانات البريد =================
        $email       = 'test@hostilx.com';
        $password    = 'StrongPass123';
        $smtpHost    = 'mail.hostilx.com';
        $imapPort    = 993; // جرب 143 إذا 993 مسكر أو فشل
        $to          = 'Sana.mousa96@gmail.com'; // استبدل بالمستلم

        $sent = false;
        $mail  = null;

        // ================= محاولة الإرسال على SSL ثم TLS =================
        $protocols = [
            ['secure' => 'ssl', 'port' => 465],
            ['secure' => 'tls', 'port' => 587],
        ];

        foreach ($protocols as $p) {
            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host       = $smtpHost;
                $mail->SMTPAuth   = true;
                $mail->Username   = $email;
                $mail->Password   = $password;
                $mail->SMTPSecure = $p['secure'];
                $mail->Port       = $p['port'];

                $mail->setFrom($email, 'Laravel Webmail');
                $mail->addAddress($to);
                $mail->isHTML(true);
                $mail->Subject = 'رسالة تجريبية من Laravel Webmail Client';
                $mail->Body    = '<h3>تم الإرسال بنجاح 🎉</h3>';

                $sent = $mail->send();
                if ($sent) {
                    break; // إذا نجح الإرسال نخرج من الحلقة
                }
            } catch (PHPMailerException $e) {
                \Log::warning("فشل الإرسال على {$p['secure']}: " . $mail->ErrorInfo);
                continue; // الانتقال للبروتوكول التالي
            }
        }

        if (!$sent) {
            $this->fail("فشل الإرسال على كل من SSL و TLS: " . $mail->ErrorInfo);
        }

        // ================= حفظ نسخة في مجلد Sent عبر IMAP =================
        try {
            $clientManager = new ClientManager();
            $imap = $clientManager->make([
                'host'          => $smtpHost,
                'port'          => $imapPort,
                'encryption'    => 'ssl', // جرب 'tls' إذا SSL فشل
                'validate_cert' => false,
                'username'      => $email,
                'password'      => $password,
                'protocol'      => 'imap',
            ]);

            $imap->connect();

            // أسماء مجلدات Sent محتملة
            $sentFolders = ['INBOX.Sent', 'Sent', 'Sent Messages'];
            $folderFound = false;

            foreach ($sentFolders as $folderName) {
                try {
                    $sentFolder = $imap->getFolder($folderName);
                    if ($sentFolder) {
                        $sentFolder->appendMessage($mail->getSentMIMEMessage());
                        $folderFound = true;
                        \Log::info("تم حفظ الرسالة في مجلد: {$folderName}");
                        break;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            if (!$folderFound) {
                \Log::warning('Could not find a Sent folder on server.');
            }
        } catch (ConnectionFailedException $e) {
            \Log::warning('Could not save sent email to Sent folder: ' . $e->getMessage());
        }

        // ================= Assertion للتأكد من نجاح الإرسال =================
        $this->assertTrue($sent, 'The email should be sent successfully');
    }
}
