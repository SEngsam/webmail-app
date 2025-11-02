<?php

namespace App\Repositories\Mail;

use Illuminate\Support\Facades\Session;

class ImapCacheRepository
{
    private int $ttl;

    public function __construct(int $ttl = 300)
    {
        $this->ttl = $ttl;
    }

    // -------------------- FOLDERS --------------------
    public function getFolders(): ?array
    {
        $folders = Session::get('mail.folders_cache', null);
        $updated = Session::get('mail.folders_cache_updated', 0);

        if ($folders !== null && (time() - $updated) <= $this->ttl) {
            return $folders;
        }

        return null;
    }

    public function setFolders(array $folders): void
    {
        Session::put('mail.folders_cache', $folders);
        Session::put('mail.folders_cache_updated', time());
    }

    public function clearFolders(): void
    {
        Session::forget(['mail.folders_cache', 'mail.folders_cache_updated']);
    }

    // -------------------- MESSAGES --------------------
    public function getMessages(string $folder): ?array
    {
        $cache = Session::get('mail.messages_cache', []);
        $updated = Session::get('mail.messages_cache_updated', []);

        if (isset($cache[$folder], $updated[$folder]) && (time() - $updated[$folder]) <= $this->ttl) {
            return $cache[$folder];
        }

        return null;
    }

    public function setMessages(string $folder, array $messages): void
    {
        $cache = Session::get('mail.messages_cache', []);
        $updated = Session::get('mail.messages_cache_updated', []);

        $cache[$folder] = $messages;
        $updated[$folder] = time();

        Session::put('mail.messages_cache', $cache);
        Session::put('mail.messages_cache_updated', $updated);
    }

    public function clearMessages(string $folder): void
    {
        $cache = Session::get('mail.messages_cache', []);
        $updated = Session::get('mail.messages_cache_updated', []);

        unset($cache[$folder], $updated[$folder]);

        Session::put('mail.messages_cache', $cache);
        Session::put('mail.messages_cache_updated', $updated);
    }

    public function clearAllMessages(): void
    {
        Session::forget(['mail.messages_cache', 'mail.messages_cache_updated']);
    }

    // -------------------- CLEAR ALL --------------------
    public function clearAll(): void
    {
        $this->clearFolders();
        $this->clearAllMessages();
    }
}
