<?php

namespace App\Modules\Academic\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\Classroom\Models\Kelas;

class Subject extends Model
{
    public function classes(): HasMany
    {
        return $this->hasMany(Kelas::class, 'mata_pelajaran', 'nama');
    }
}