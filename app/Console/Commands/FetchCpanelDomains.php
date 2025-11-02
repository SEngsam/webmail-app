<?php

namespace App\Console\Commands;

use App\Models\MailDomain;
use App\Models\MailEmail;
use App\Models\MailServer;
use App\Models\Server;
use Illuminate\Console\Command;

class FetchCpanelDomains extends Command
{
    protected $signature = 'cpanel:fetch-domains';
    protected $description = 'Fetch all domains and emails from cPanel via API';

    public function handle()
    {
        $cpanelHost = 'vmi2750351.contaboserver.net';
        $cpanelUser = 'root';
        $cpanelToken = 'BGO3JT6TE0PG5DN04B6NM6T2124HH3Z0';

        // Fetch accounts
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://$cpanelHost:2087/json-api/listaccts?api.version=1",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: whm $cpanelUser:$cpanelToken"
            ],
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            $this->error('Curl error: ' . curl_error($curl));
            return;
        }

        $data = json_decode($response, true);
        curl_close($curl);

        if (!isset($data['data']['acct'])) {
            $this->error('No accounts found.');
            return;
        }

        foreach ($data['data']['acct'] as $account) {
            echo "Domain: " . $account['domain'] . " - Mail Server: " . $account['ip'] . "\n";
            $mailServer = MailServer::updateOrCreate(
                ['ip' => $account['ip']],
                [
                    'name' => $account['domain'],
                    'hostname' => null,
                    'imap_port' => 993,
                    'smtp_port' => 465,
                    'tls' => true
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

                // Fetch emails for this user
                $curlEmails = curl_init();
                curl_setopt_array($curlEmails, [
                    CURLOPT_URL => "https://$cpanelHost:2087/json-api/listpops?api.version=1&user={$account['user']}",
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HTTPHEADER => [
                        "Authorization: whm $cpanelUser:$cpanelToken"
                    ],
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                ]);

                // $emailsResponse = curl_exec($curlEmails);
                // if (!curl_errno($curlEmails)) {
                //     $emailsData = json_decode($emailsResponse, true);
                //     if (isset($emailsData['data']['pops'])) {
                //         foreach ($emailsData['data']['pops'] as $email) {
                //             MailEmail::updateOrCreate(
                //                 ['email' => $email['email']],
                //                 [
                //                     'domain_id' => $mailDomain->id,
                //                     'user' => $email['user'],
                //                     'quota' => $email['quota'],
                //                 ]
                //             );
                //         }
                //     }
                // }
                curl_close($curlEmails);
            }
        }

        $this->info('✅ All domains and emails have been saved to the database.');
    }
}
