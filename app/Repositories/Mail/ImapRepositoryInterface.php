<?php

namespace App\Repositories\Mail;

use Webklex\PHPIMAP\Message;

interface ImapRepositoryInterface
{
    public function connect(): bool;
    public function getFolder(string $name);
    public function getMessages(string $folder = 'INBOX');
    public function getMessageByUid(int $uid ,string $folderName): ?Message;
}
