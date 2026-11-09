<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Apakah email ini terdaftar sebagai admin di ADMIN_EMAILS (config/admin.php). */
    public static function isAdminEmail(?string $email): bool
    {
        $email = Str::lower(trim((string) $email));

        return $email !== '' && in_array($email, config('admin.emails', []), true);
    }

    public function isAdmin(): bool
    {
        return static::isAdminEmail($this->email);
    }

    /**
     * Tertutup secara default: hanya email di ADMIN_EMAILS yang boleh masuk.
     * Memiliki baris di tabel users saja tidak cukup untuk membuka /admin.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin();
    }
}
