<?php

namespace App\Repositories\Mail;

use Exception;
use Illuminate\Support\Facades\Log;
use Webklex\PHPIMAP\Client;
use Webklex\PHPIMAP\ClientManager;
use Webklex\PHPIMAP\Folder;
use Webklex\PHPIMAP\Message;

class WebklexImapRepository implements ImapRepositoryInterface
{
    protected Client $client;

    public function __construct(array $config)
    {
        $manager = new ClientManager();

        $this->client = $manager->make([
            'host'          => $config['ip'],
            'port'          => $config['port'],
            'encryption'    => $config['ssl'] ? 'ssl' : null,
            'validate_cert' => false,
            'username'      => $config['username'],
            'password'      => $config['password'],
            'protocol'      => 'imap',
            'options'       => ['timeout' => 15],
        ]);
    }

    public function connect(): bool
    {
        try {
            $start = microtime(true);
            Log::info('Creating IMAP client and connecting...');
            $this->client->connect();
            $duration = microtime(true) - $start;
            Log::info("IMAP Connect duration: {$duration} seconds");
            return true;
        } catch (Exception $e) {
            Log::warning('IMAP connect failed: ' . $e->getMessage());
            return false;
        }
    }

    public function getClient(): Client
    {
        return $this->client;
    }

    public function getFolders(): array
    {
        try {
            $folders = $this->client->getFolders();
            $data = [];

            foreach ($folders as $folder) {
                $info = $folder->examine();
                $data[] = [
                    'name'   => $folder->name,
                    'path'   => $folder->path,
                    'total'  => (int)($info['exists'] ?? 0),
                    'unread' => (int)($info['unseen'] ?? 0),
                ];

                // Children folders
                foreach ($folder->children as $child) {
                    $childInfo = $child->examine();
                    $data[] = [
                        'name'   => $child->name,
                        'path'   => $child->path,
                        'total'  => (int)($childInfo['exists'] ?? 0),
                        'unread' => (int)($childInfo['unseen'] ?? 0),
                    ];
                }
            }

            return $data;
        } catch (Exception $e) {
            Log::error('Failed to fetch folders: ' . $e->getMessage());
            return [];
        }
    }

    public function getFolder(string $name): ?Folder
    {
        try {
            return $this->client->getFolder($name);
        } catch (Exception $e) {
            Log::error("Failed to fetch folder {$name}: " . $e->getMessage());
            return null;
        }
    }

    public function getMessages(string $folder = 'INBOX'): array
    {
        $folderObj = $this->getFolder($folder);

        if (!$folderObj) {
            return [];
        }

        $messages = $folderObj->messages()->all()->get();
        $data = [];

        foreach ($messages as $message) {
            $fromEmail = $message->from[0]->mail ?? null;
            $fromName  = $message->from[0]->personal ?? null;
            $data[] = [
                'uid'         => $message->uid,
                'subject'     => $message->subject,
                'from'        => $message->from[0]->mail ?? null,
                'to'          => $message->to[0]->mail ?? null,
                'date'        => $message->date ? \Carbon\Carbon::parse($message->date->get())->format('Y-m-d H:i') : null,
                'unseen'      => !$message->seen,
                'body'        => $message->getHTMLBody() ?? $message->getTextBody(),
                'folder'      => $message->folder_path,
                'attachments' => $message->getAttachments(),
                // 'avatar'      => $fromEmail ? generate_avatar($fromEmail, $fromName) : asset('images/default-avatar.png'),
            ];
        }

        return $data;
    }

    public function getMessageByUid(int $uid, string $folderName = 'INBOX'): ?Message
    {
        $folder = $this->getFolder($folderName);
        if (!$folder) return null;

        $msg = $folder->messages()->getMessageByUid($uid);
        return $msg ?: null;
    }
}
