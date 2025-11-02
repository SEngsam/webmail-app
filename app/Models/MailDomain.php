<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MailDomain extends Model
{
     protected $fillable = ['domain','mail_server_id','server_id'];
    public function server(): BelongsTo {
        return $this->belongsTo(MailServer::class, 'mail_server_id');
    }
}
