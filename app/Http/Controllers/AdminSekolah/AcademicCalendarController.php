<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAcademicCalendarRequest;
use App\Models\AcademicCalendar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicCalendarController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjaranList = $this->tahunAjaranOptions();
        $schoolId        = $request->user()?->school_id;

        $tahun    = $request->query('tahun_ajaran');
        $semester = $request->query('semester');

        if (! $tahun || ! $semester) {
            $aktif = AcademicCalendar::when($schoolId, fn ($q) => $q->where('school_id', $schoolId))
                ->where('is_active', true)
                ->first();

            $tahun    = $tahun ?: ($aktif->tahun_ajaran ?? ($tahunAjaranList[1] ?? '2026/2027'));
            $semester = $semester ?: ($aktif->semester ?? 'Ganjil');
        }

        $calendar = AcademicCalendar::when($schoolId, fn ($q) => $q->where('school_id', $schoolId))
            ->where('tahun_ajaran', $tahun)
            ->where('semester', $semester)
            ->first();

        return view('AdminSekolah.kalender-akademik.index', [
            'calendar'        => $calendar,
            'tahun'           => $tahun,
            'semester'        => $semester,
            'tahunAjaranList' => $tahunAjaranList,
            'hariList'        => AcademicCalendar::HARI,
            'schoolName'      => $request->user()?->school?->name ?? 'SMA Negeri 1 Banyuwangi',
        ]);
    }

    public function store(StoreAcademicCalendarRequest $request)
    {
        $data     = $request->validated();
        $schoolId = $request->user()?->school_id;

        $data['school_id']    = $schoolId;
        $data['is_active']    = $request->boolean('is_active', true);
        $data['hari_efektif'] = array_values(array_unique(array_map('intval', $data['hari_efektif'] ?? [])));

        DB::transaction(function () use ($data, $schoolId) {
            if ($data['is_active']) {
                AcademicCalendar::when($schoolId, fn ($q) => $q->where('school_id', $schoolId))
                    ->update(['is_active' => false]);
            }

            AcademicCalendar::updateOrCreate(
                [
                    'school_id'    => $schoolId,
                    'tahun_ajaran' => $data['tahun_ajaran'],
                    'semester'     => $data['semester'],
                ],
                $data
            );
        });

        return redirect()
            ->route('AdminSekolah.kalender-akademik.index', [
                'tahun_ajaran' => $data['tahun_ajaran'],
                'semester'     => $data['semester'],
            ])
            ->with('status', 'Kalender akademik berhasil disimpan.');
    }

    private function tahunAjaranOptions(): array
    {
        $mulai = now()->month >= 7 ? now()->year : now()->year - 1;

        return collect(range($mulai - 1, $mulai + 2))
            ->map(fn ($y) => $y . '/' . ($y + 1))
            ->all();
    }
}