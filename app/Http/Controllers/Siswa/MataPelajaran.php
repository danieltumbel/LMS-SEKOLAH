<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MataPelajaranController extends Controller
{
    public function index(Request $request): View
    {
        // SESUAIKAN: pakai query yang sama dengan "Kelas Saya" di dashboard siswa.
        // Yang dibutuhkan view: kelas yang diikuti siswa (enrollment aktif) dengan
        // atribut nama, mata_pelajaran, dan relasi guru.
        $kelas = Kelas::query()
            ->whereHas('enrollments', fn ($q) => $q
                ->where('user_id', $request->user()->id)
                ->where('status', 'aktif'))
            ->with('guru:id,name')
            // Opsional: kalau relasi materi/tugas ada, jumlahnya tampil otomatis di kartu.
            // ->withCount(['materi', 'tugas'])
            ->orderBy('mata_pelajaran')
            ->get();

        return view('siswa.mata-pelajaran', ['kelas' => $kelas]);
    }
}