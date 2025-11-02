<?php

namespace App\Http\Controllers;

use App\Services\Mail\MailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class MailController extends Controller
{
    protected MailService $mail;

    public function __construct(MailService $mailService)
    {
        $this->mail = $mailService;

        // $this->mail->connect();
    }

    protected function loadMailboxData($folder = null)
    {
        $folders = $this->mail->getFolders();


        $folders = array_values(array_filter($folders, fn($f) => strtolower($f['name']) !== 'spam'));

        $activeFolder = $folder ?? 'INBOX';


        $folderObj = collect($folders)->first(fn($f) => strtoupper($f['name']) === strtoupper($activeFolder));
        if (!$folderObj) {
            $folderObj = collect($folders)->first(fn($f) => stripos($f['name'], $activeFolder) !== false);
        }
        $activeFolder = $folderObj['name'] ?? 'INBOX';

        $messages = $this->mail->getMessagesByFolder($activeFolder);

        return [
            'totalMessages' => array_sum(array_column($folders, 'total')),
            'totalUnread'   => array_sum(array_column($folders, 'unread')),
            'activeFolder'  => $activeFolder,
            'folders'       => $folders,
            'messages'      => $messages,
        ];
    }


    public function index(Request $request)
    {
        $folder = $request->query('folder', 'Inbox');
        return Inertia::render('Mail/Index', $this->loadMailboxData($folder));
    }

    public function compose()
    {
        return Inertia::render('Mail/Compose', [
            'to'      => '',
            'subject' => '',
            'body'    => ''
        ]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'to'      => 'required|email',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // $sent = $this->mail->sendEmail($request->to, $request->subject, $request->content);

        // return redirect()->route('mail.index')->with(
        //     $sent ? 'success' : 'error',
        //     $sent ? 'Email sent successfully!' : 'Failed to send email.'
        // );
    }

    public function reply($uid)
    {
        // $message = $this->mail->getMessageByUid($uid);

        // return Inertia::render('Mail/Compose', [
        //     'to'      => $message['from'] ?? '',
        //     'subject' => 'Re: ' . ($message['subject'] ?? ''),
        //     'body'    => "\n\n--- Original Message ---\n" . ($message['body'] ?? '')
        // ]);
    }

    public function forward($uid)
    {
        // $message = $this->mail->getMessageByUid($uid);

        // return Inertia::render('Mail/Compose', [
        //     'to'      => '',
        //     'subject' => 'Fwd: ' . ($message['subject'] ?? ''),
        //     'body'    => "\n\n--- Forwarded Message ---\n" . ($message['body'] ?? '')
        // ]);
    }

    public function sent()
    {
        // $messages = $this->mail->getSentMessages();

        // return Inertia::render('Mail/Sent', ['messages' => $messages]);
    }

    public function folder($folder)
    {
        $messages = $this->mail->getMessagesByFolder($folder);

        return Inertia::render('Mail/Index', [
            'messages' => $messages
        ])->toResponse(request());
    }

    public function getFolderMessages($folder)
    {

        $start = microtime(true);

        $messages = $this->mail->getMessagesByFolder($folder);


        $end = microtime(true);
        Log::info("Fetch messages time: " . ($end - $start) * 1000 . " ms");

        return response()->json([
            'messages' => $messages,
        ]);
    }
}
