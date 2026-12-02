<?php

namespace App\Livewire\AdminSekolah;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ManageCalendar extends Component
{
    public string $tahun_ajaran = '2026/2027';
    public string $semester = 'Ganjil';

    // Hari Efektif Sekolah (1=Senin, 2=Selasa, 3=Rabu, 4=Kamis, 5=Jumat, 6=Sabtu, 0=Minggu)
    public array $hari_efektif = [];
    // Periode Akademik & Presensi
    public string $tanggal_mulai = '2026-07-13';
    public string $tanggal_selesai = '2026-12-19';
    public string $jam_mulai = '06:45';
    public string $jam_selesai = '15:00';

    // Navigasi Bulan Kalender Kanan
    public int $currentMonth = 7;
    public int $currentYear = 2026;

    public function mount(): void
    {
        $schoolId = $this->currentSchoolId();

        if (Schema::hasTable('academic_calendars')) {
            $schoolCol = Schema::hasColumn('academic_calendars', 'school_id') ? 'school_id' : 'tenant_id';
            $record = DB::table('academic_calendars')
                ->where($schoolCol, $schoolId)
                ->latest('id')
                ->first();

            if ($record) {
                $this->tahun_ajaran    = $record->tahun_ajaran ?? $this->tahun_ajaran;
                $this->semester        = $record->semester ?? $this->semester;
                $this->tanggal_mulai   = $record->tanggal_mulai ?? $record->start_date ?? $this->tanggal_mulai;
                $this->tanggal_selesai = $record->tanggal_selesai ?? $record->end_date ?? $this->tanggal_selesai;
                $this->jam_mulai       = isset($record->jam_mulai) ? substr($record->jam_mulai, 0, 5) : $this->jam_mulai;
                $this->jam_selesai     = isset($record->jam_selesai) ? substr($record->jam_selesai, 0, 5) : $this->jam_selesai;

                if (!empty($record->hari_efektif)) {
                    $decoded = is_string($record->hari_efektif) ? json_decode($record->hari_efektif, true) : $record->hari_efektif;
                    if (is_array($decoded)) {
                        $this->hari_efektif = array_map('intval', $decoded);
                    }
                }
            }
        }

        if (!empty($this->tanggal_mulai)) {
            $start = Carbon::parse($this->tanggal_mulai);
            $this->currentMonth = $start->month;
            $this->currentYear  = $start->year;
        }
    }

    private function currentSchoolId(): int
    {
        $user = Auth::user();
        return (int) ($user->school_id ?? $user->tenant_id ?? 1);
    }

    public function updatedTanggalMulai($value): void
    {
        if (!empty($value)) {
            $date = Carbon::parse($value);
            $this->currentMonth = $date->month;
            $this->currentYear  = $date->year;
        }
    }

    public function prevMonth(): void
    {
        $date = Carbon::create($this->currentYear, $this->currentMonth, 1)->subMonth();
        $this->currentMonth = $date->month;
        $this->currentYear  = $date->year;
    }

    public function nextMonth(): void
    {
        $date = Carbon::create($this->currentYear, $this->currentMonth, 1)->addMonth();
        $this->currentMonth = $date->month;
        $this->currentYear  = $date->year;
    }

    public function save(): void
    {
        $this->validate([
            'tahun_ajaran'    => 'required|string|max:20',
            'semester'        => 'required|in:Ganjil,Genap',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai'       => 'required',
            'jam_selesai'     => 'required',
            'hari_efektif'    => 'array',
        ]);

        $schoolId  = $this->currentSchoolId();
        $schoolCol = Schema::hasColumn('academic_calendars', 'school_id') ? 'school_id' : 'tenant_id';

        $data = [
            $schoolCol   => $schoolId,
            'updated_at' => now(),
        ];

        // Sesuaikan secara otomatis dengan kolom yang ada di tabel academic_calendars Anda
        if (Schema::hasColumn('academic_calendars', 'tahun_ajaran')) $data['tahun_ajaran'] = $this->tahun_ajaran;
        if (Schema::hasColumn('academic_calendars', 'semester')) $data['semester'] = $this->semester;
        if (Schema::hasColumn('academic_calendars', 'hari_efektif')) $data['hari_efektif'] = json_encode(array_map('intval', $this->hari_efektif));
        if (Schema::hasColumn('academic_calendars', 'tanggal_mulai')) $data['tanggal_mulai'] = $this->tanggal_mulai;
        if (Schema::hasColumn('academic_calendars', 'start_date')) $data['start_date'] = $this->tanggal_mulai;
        if (Schema::hasColumn('academic_calendars', 'tanggal_selesai')) $data['tanggal_selesai'] = $this->tanggal_selesai;
        if (Schema::hasColumn('academic_calendars', 'end_date')) $data['end_date'] = $this->tanggal_selesai;
        if (Schema::hasColumn('academic_calendars', 'jam_mulai')) $data['jam_mulai'] = $this->jam_mulai;
        if (Schema::hasColumn('academic_calendars', 'jam_selesai')) $data['jam_selesai'] = $this->jam_selesai;
        if (Schema::hasColumn('academic_calendars', 'judul')) $data['judul'] = "Kalender Akademik {$this->tahun_ajaran} ({$this->semester})";
        if (Schema::hasColumn('academic_calendars', 'status')) $data['status'] = 'aktif';

        $existing = DB::table('academic_calendars')
            ->where($schoolCol, $schoolId)
            ->when(Schema::hasColumn('academic_calendars', 'tahun_ajaran'), fn($q) => $q->where('tahun_ajaran', $this->tahun_ajaran))
            ->when(Schema::hasColumn('academic_calendars', 'semester'), fn($q) => $q->where('semester', $this->semester))
            ->first();

        if ($existing) {
            DB::table('academic_calendars')->where('id', $existing->id)->update($data);
        } else {
            $data['created_at'] = now();
            DB::table('academic_calendars')->insert($data);
        }

        session()->flash('success', 'Pengaturan kalender akademik berhasil disimpan.');
    }

    #[Layout('components.adminSekolah-layout', ['title' => 'Kalender Akademik', 'headerTitle' => 'Kalender Akademik'])]
    public function render()
    {
        $firstDayOfMonth = Carbon::create($this->currentYear, $this->currentMonth, 1);
        $daysInMonth     = $firstDayOfMonth->daysInMonth;
        // Konversi dayOfWeekIso (1=Senin ... 7=Minggu) menjadi offset kolom (0=Senin ... 6=Minggu)
        $startOffset     = $firstDayOfMonth->dayOfWeekIso - 1;

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ][$this->currentMonth];

        $startPeriod = !empty($this->tanggal_mulai) ? Carbon::parse($this->tanggal_mulai)->startOfDay() : null;
        $endPeriod   = !empty($this->tanggal_selesai) ? Carbon::parse($this->tanggal_selesai)->endOfDay() : null;
        $efektifInts = array_map('intval', $this->hari_efektif);

        $calendarDays = [];
        for ($i = 0; $i < $startOffset; $i++) {
            $calendarDays[] = null;
        }

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dateObj = Carbon::create($this->currentYear, $this->currentMonth, $day);
            $isWithinPeriod = $startPeriod && $endPeriod && $dateObj->between($startPeriod, $endPeriod);
            $isEffectiveDay = in_array($dateObj->dayOfWeek, $efektifInts, true);

            $calendarDays[] = [
                'day'       => $day,
                'highlight' => $isWithinPeriod && $isEffectiveDay,
            ];
        }

        return view('admin-sekolah.kalender-akademik', [
            'namaBulan'    => $namaBulan,
            'calendarDays' => $calendarDays,
        ]);
    }
}
