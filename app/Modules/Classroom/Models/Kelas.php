<?php

namespace App\Modules\Classroom\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'school_id',
        'guru_id',
        'wali_kelas_id',
        'nama',
        'mata_pelajaran',
        'tahun_ajaran',
        'semester',
        'kapasitas',
        'deskripsi',
        'kode_undangan',
        'perlu_persetujuan',
        'status',
    ];

    protected $casts = [
        'perlu_persetujuan' => 'boolean',
    ];

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'wali_kelas_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'class_id');
    }
}
