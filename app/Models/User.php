<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Model
{
    use HasFactory;

    protected $fillable = ['username', 'password', 'server_id'];

    public function server()
    {
        return $this->belongsTo(Server::class);
    }

    public function emails()
    {
        return $this->hasMany(Email::class);
    }
}
