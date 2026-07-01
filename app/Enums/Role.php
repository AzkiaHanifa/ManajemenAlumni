<?php

namespace App\Enums;

enum Role: string
{
    case Admin         = 'admin';
    case Alumni        = 'alumni';
    case KepalaSekolah = 'kepala_sekolah';

    public function label(): string
    {
        return match($this) {
            self::Admin         => 'Administrator',
            self::Alumni        => 'Alumni',
            self::KepalaSekolah => 'Kepala Sekolah',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Admin         => 'role-admin',
            self::Alumni        => 'role-alumni',
            self::KepalaSekolah => 'role-kepala_sekolah',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn($r) => $r->label(), self::cases())
        );
    }
}
