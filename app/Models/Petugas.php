<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Petugas extends Authenticatable
{
    protected $table = 'petugas';
    protected $primaryKey = 'PetugasID';
    protected $fillable = ['Username', 'Password', 'Email', 'NamaLengkap', 'NoTelp'];
    protected $hidden = ['Password'];

    public function getAuthPassword()
    {
        return $this->Password;
    }
}