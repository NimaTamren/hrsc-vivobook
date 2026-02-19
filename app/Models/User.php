<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username', // Baru
        'email',
        'password',
        'status',   // Baru
        'is_admin', // Baru (Untuk Logic Admin)
        'permissions', // Baru (Untuk Logic Akses)
        'last_login_at', // Baru (Untuk Info Login)
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',
        'permissions' => 'array',
        'last_login_at' => 'datetime', // Casting ke format tanggal
    ];

    // --- HELPER UNTUK CEK AKSES ---
    public function hasAccess($feature, $type = 'view')
    {
        if ($this->is_admin) return true;

        $perms = $this->permissions ?? [];
        $accessLevel = $perms[$feature] ?? 'none';

        if ($type === 'view') {
            return $accessLevel === 'view' || $accessLevel === 'full';
        }

        if ($type === 'write' || $type === 'full') {
            return $accessLevel === 'full';
        }

        return false;
    }
}
