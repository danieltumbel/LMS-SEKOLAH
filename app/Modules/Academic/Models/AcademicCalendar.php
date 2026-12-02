<?php

namespace App\Modules\Academic\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicCalendar extends Model
{
    public const HARI = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    protected $fillable = [
        'school_id',
        'tahun_ajaran',
        'semester',
        'hari_efektif',
        'tanggal_mulai',
        'tanggal_selesai',
        'jam_mulai_presensi',
        'jam_selesai_presensi',
        'is_active',
    ];

    protected $casts = [
        'hari_efektif'    => 'array',
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'is_active'       => 'boolean',
    ];
}