<?php

namespace App\Services\Mail;

use App\Models\MailDomain;
use App\Models\MailServer;
use App\Repositories\Mail\ImapCacheRepository;
use App\Repositories\Mail\WebklexImapRepository;
use Illuminate\Contracts\Encryption\Encrypter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MailService
{
    private ?WebklexImapRepository $repo =null ;
    private ImapCacheRepository $cache;
    private Encrypter $crypt;
    private bool $connected = false;

    public function __construct(ImapCacheRepository $cache, Encrypter $crypt)
    {
        $this->cache = $cache;
        $this->crypt = $crypt;
    }

    // -------------------- LOGIN & CONNECT --------------------
    public function attemptLogin(string $email, string $password): bool
    {
        $domain = Str::after($email, '@');
        $domainRow = MailDomain::with('server')->where('domain', $domain)->first();

        if (!$domainRow || !$domainRow->server) {
            return false;
        }

        $srv = $domainRow->server;

        $repo = new WebklexImapRepository([
            'ip'       => $srv->ip,
            'port'     => $srv->imap_port,
            'ssl'      => (bool) $srv->tls,
            'username' => $email,
            'password' => $password,
        ]);

        if (!$repo->connect()) {
            Log::error('IMAP connect failed', [
                'email' => $email,
                'server' => $srv->ip,
                'port' => $srv->imap_port,
                'ssl' => $srv->tls,
            ]);
            return false;
        }

        session([
            'mail.server_id' => $srv->id,
            'mail.email'     => $email,
            'mail.pass_enc'  =>  $this->crypt->encryptString($password),
            'mail.messages_cache' => [],
            'mail.messages_cache_updated' => [],
        ]);

        $this->repo = $repo;
        $this->connected = true;

        return true;
    }

    public function repoFromSession(): ?WebklexImapRepository
    {
        if ($this->repo !== null) return $this->repo;

        $srvId   = session('mail.server_id');
        $email   = session('mail.email');
        $passEnc = session('mail.pass_enc');

        if (!$srvId || !$email || !$passEnc) return null;

        $srv = MailServer::find($srvId);
        if (!$srv) return null;

        $this->repo = new WebklexImapRepository([
            'ip'       => $srv->ip,
            'port'     => $srv->imap_port,
            'ssl'      => (bool) $srv->tls,
            'username' => $email,
            'password' => $this->crypt->decryptString($passEnc),
        ]);

        return $this->repo;
    }

    public function connect(): bool
    {
        if ($this->connected && $this->repo?->getClient()?->isConnected()) {
            return true;
        }

        $repo = $this->repoFromSession();
        if (!$repo) return false;

        if ($repo->getClient()->isConnected()) {
            $this->connected = true;
            return true;
        }

        $result = $repo->connect();
        if ($result) $this->connected = true;

        return $result;
    }

    public function logout(): void
    {
        session()->forget([
            'mail.server_id',
            'mail.email',
            'mail.pass_enc',
            'mail.messages_cache',
            'mail.messages_cache_updated',
        ]);

        $this->repo = null;
        $this->connected = false;
    }

    // -------------------- FOLDER METHODS --------------------
    public function getFolders(): array
    {
        $cached = $this->cache->getFolders();
        if ($cached !== null) return $cached;

        $repo = $this->repoFromSession();
        if (!$repo || !$this->connect()) return [];

        $folders = $repo->getFolders();
        $this->cache->setFolders($folders);

        return $folders;
    }

    // -------------------- MESSAGE METHODS --------------------
    public function getMessagesByFolder(string $folder = 'INBOX'): array
    {
        $cached = $this->cache->getMessages($folder);
        if ($cached !== null) return $cached;

        $repo = $this->repoFromSession();
        if (!$repo || !$this->connect()) return [];

        $folders = $this->getFolders();
        $folderObj = collect($folders)->first(fn($f) => strtoupper($f['name']) === strtoupper($folder))
            ?? collect($folders)->first(fn($f) => stripos($f['name'], $folder) !== false);

        $imapFolderName = $folderObj['name'] ?? 'INBOX';
        $rawMessages = $repo->getMessages($imapFolderName);

        $messages = collect($rawMessages)->map(fn($m) => [
            'uid' => $m['uid'] ?? null,
            'subject' => $m['subject'] ?? '(No Subject)',
            'from' => $m['from'] ?? null,
            'to' => $m['to'] ?? null,
            'date' => $m['date'] ?? null,
            'unseen' => $m['unseen'] ?? true,
            'body' => $m['body'] ?? '(No Content)',
            'folder' => $m['folder'] ?? null,
            'attachments' => $m['attachments'] ?? [],
        ])->toArray();

        $this->cache->setMessages($folder, $messages);

        return $messages;
    }

    public function getInboxMessages(): array
    {
        return $this->getMessagesByFolder('INBOX');
    }
}
