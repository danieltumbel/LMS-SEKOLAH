<?php

namespace App\Enums;

enum Role: string
{
    case SuperAdmin = 'super_admin';
    case SchoolAdmin = 'school_admin';
    case Teacher = 'teacher';
    case Student = 'student';

    public function home(): string
    {
        return match ($this) {
            self::SuperAdmin  => route('super-admin.dashboard'),
            self::SchoolAdmin => route('admin-sekolah.dashboard'),
            self::Teacher     => route('guru.dashboard'),
            self::Student     => route('siswa.dashboard'),
        };
    }
}
