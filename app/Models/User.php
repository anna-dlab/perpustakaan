<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'user';
    protected $primaryKey = 'UserID';
    protected $fillable = ['Username', 'Password', 'Email', 'NamaLengkap', 'Kelas'];
    protected $hidden = ['Password'];

    public function getAuthPassword()
    {
        return $this->Password;
    }
}