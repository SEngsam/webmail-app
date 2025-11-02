<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Server extends Model
{
    use HasFactory;

    protected $fillable = [
        'user',
        'domain',
        'ip',
        'plan',
        'email',
        'owner',
        'suspended',
        'suspendreason',
        'startdate',
        'diskused',
        'disklimit'
    ];
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function domains()
    {
        return $this->hasMany(Domain::class);
    }
}
