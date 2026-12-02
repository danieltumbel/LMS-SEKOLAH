<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Modules\Classroom\Models\Kelas;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'nomor_induk',
    'mata_pelajaran',
    'kelas',
    'is_active',
    'school_id',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Kelas yang diampu oleh guru (kolom guru_id di tabel classes).
     */
    public function classes(): HasMany
    {
        return $this->hasMany(Kelas::class, 'guru_id');
    }

    /**
     * Daftar kelas yang diikuti oleh siswa melalui tabel enrollments.
     */
    public function enrolledClasses(): BelongsToMany
    {
        $pivotTable = Schema::hasTable('enrollments') ? 'enrollments' : 'class_enrollments';
        $userKey = Schema::hasColumn($pivotTable, 'student_id') ? 'student_id' : 'user_id';

        return $this->belongsToMany(Kelas::class, $pivotTable, $userKey, 'class_id');
    }
}
