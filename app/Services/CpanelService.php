<?php

namespace App\Services;

use App\Repositories\CpanelRepository;
use App\Models\MailServer;
use App\Models\Server;
use App\Models\MailDomain;
use App\Models\MailEmail;

class CpanelService
{
    protected CpanelRepository $cpanelRepo;

    public function __construct(CpanelRepository $cpanelRepo)
    {
        $this->cpanelRepo = $cpanelRepo;
    }

    public function fetchAndSaveDomains()
    {
        $accounts = $this->cpanelRepo->listAccounts();

        foreach ($accounts as $account) {
            $mailServer = MailServer::updateOrCreate(
                ['ip' => $account['ip']],
                [
                    'name' => $account['domain'],
                    'hostname' => null,
                    'imap_port' => 993,
                    'smtp_port' => 465,
                    'tls' => true,
                ]
            );

            $server = Server::updateOrCreate(
                ['user' => $account['user']],
                [
                    'domain' => $account['domain'] ?? null,
                    'ip' => $account['ip'] ?? null,
                    'plan' => $account['plan'] ?? null,
                    'email' => $account['email'] ?? null,
                    'owner' => $account['owner'] ?? null,
                    'suspended' => $account['suspended'] ?? 0,
                    'suspendreason' => $account['suspendreason'] ?? null,
                    'startdate' => $account['startdate'] ?? null,
                    'diskused' => $account['diskused'] ?? null,
                    'disklimit' => $account['disklimit'] ?? null,
                    'mail_server_id' => $mailServer->id,
                ]
            );

            if (!empty($account['domain'])) {
                $mailDomain = MailDomain::updateOrCreate(
                    ['domain' => $account['domain']],
                    [
                        'server_id' => $server->id,
                        'mail_server_id' => $mailServer->id,
                    ]
                );

                $emails = $this->cpanelRepo->listEmails($account['user']);
                foreach ($emails as $email) {
                    MailEmail::updateOrCreate(
                        ['email' => $email['email']],
                        [
                            'domain_id' => $mailDomain->id,
                            'user' => $email['user'],
                            'quota' => $email['quota'],
                        ]
                    );
                }
            }
        }
    }
}
