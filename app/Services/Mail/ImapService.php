<?php
namespace App\Services\Mail;

use App\Repositories\Mail\ImapRepositoryInterface;

class ImapService {

    protected $imapRepo;

    public function __construct(ImapRepositoryInterface $imapRepo) {
        $this->imapRepo = $imapRepo;
    }

    public function loginAndFetchInbox(): array {
        if ($this->imapRepo->connect()) {
            return $this->imapRepo->getMessages('INBOX')->toArray();
        }
        return [];
    }

    public function sendEmail(string $to, string $subject, string $body, array $attachments = []): bool {
        return $this->imapRepo->sendMail($to, $subject, $body, $attachments);
    }
}
