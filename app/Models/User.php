<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'alumni_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role'     => Role::class,
        ];
    }

    // ─── Role helpers ──────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    public function isAlumni(): bool
    {
        return $this->role === Role::Alumni;
    }

    public function isPimpinan(): bool
    {
        return $this->role === Role::KepalaSekolah;
    }

    public function hasRole(Role|string ...$roles): bool
    {
        $values = array_map(
            fn($r) => $r instanceof Role ? $r->value : $r,
            $roles
        );
        return in_array($this->role->value, $values);
    }

    // ─── Relasi ────────────────────────────────────────────────────────────────

    public function alumni()
    {
        return $this->belongsTo(Alumni::class, 'alumni_id');
    }
}
