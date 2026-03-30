<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';
    protected $primaryKey = 'AdminID';
    protected $fillable = ['Username', 'Password', 'Email', 'NamaLengkap'];
    protected $hidden = ['Password'];

    // Override karena nama kolom password kita beda
    public function getAuthPassword()
    {
        return $this->Password;
    }
}