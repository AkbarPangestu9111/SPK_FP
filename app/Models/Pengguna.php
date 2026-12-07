<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'password_hash',
        'role',
    ];

    protected $hidden = [
        'password_hash',
    ];

    /**
     * 1. Beri tahu Laravel bahwa password disimpan di kolom 'password_hash'
     */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    /**
     * 2. Beri tahu Laravel nama kolom yang benar saat melakukan auto-rehash password
     */
    public function getAuthPasswordName()
    {
        return 'password_hash';
    }

    /**
     * 3. Matikan fitur "Remember Me" karena kolom remember_token tidak ada di tabel database
     */
    public function getRememberTokenName()
    {
        return null; 
    }

    /**
     * Helper untuk cek role
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}