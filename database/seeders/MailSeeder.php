<?php

namespace Database\Seeders;

use App\Models\MailDomain;
use App\Models\MailServer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $srv = MailServer::create([
            'name'      => 'Main WHM',
            'hostname'  => '194.163.176.24',   
            'imap_port' => 993,
            'smtp_port' => 465,
            'tls'       => true,
        ]);

        foreach (['amnak.app','hostlix.com','hostlix.net','midya.co','msllc.sa','shashty.sa'] as $d) {
            MailDomain::firstOrCreate(['domain'=>$d], ['mail_server_id'=>$srv->id]);
        }
    }
}
