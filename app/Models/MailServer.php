<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MailServer extends Model
{
    protected $fillable = ['name', 'ip', 'imap_port', 'smtp_port', 'tls'];
    public function domains(): HasMany
    {
        return $this->hasMany(MailDomain::class);
    }
}
