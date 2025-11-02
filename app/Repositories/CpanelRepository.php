<?php

namespace App\Repositories;

use Gufy\CpanelPhp\Cpanel;

class CpanelRepository
{
    protected Cpanel $cpanel;

    public function __construct()
    {
        $this->cpanel = new Cpanel([
            'host'       => config('cpanel.host'),
            'username'   => config('cpanel.user'),
            'auth_type'  => 'whm',
            'accesshash' => config('cpanel.token'),
            'scheme'     => 'https',
        ]);
    }

    public function listAccounts(): array
    {
        try {
            $response = $this->cpanel->listaccts();
            return $response['acct'] ?? [];
        } catch (\Exception $e) {
            throw new \Exception("Failed to fetch accounts: " . $e->getMessage());
        }
    }

    public function listEmails(string $username): array
    {
        try {
            $response = $this->cpanel->listpops($username);
            return $response['pops'] ?? [];
        } catch (\Exception $e) {
            return [];
        }
    }
}
