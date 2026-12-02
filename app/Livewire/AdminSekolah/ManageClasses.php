<?php

namespace App\Livewire\AdminSekolah;

use App\Enums\Role;
use App\Models\User;
use App\Modules\Classroom\Models\Kelas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ManageClasses extends Component
{
    use WithPagination;

    public string $search = '';

    // State Modal Form
    public bool $showFormModal = false;
    public ?int $editingId = null;

    // Input Form Kelas (sesuai tabel classes)
    public string $nama = '';
    public string $mata_pelajaran = '';
    public ?int $guru_id = null;
    public ?int $wali_kelas_id = null;
    public string $tahun_ajaran = '2026/2027';
    public string $semester = 'Ganjil';
    public int $kapasitas = 30;
    public string $kode_undangan = '';
    public string $deskripsi = '';
    public string $status = 'aktif';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    private function currentSchoolId(): int
    {
        $user = Auth::user();
        return (int) ($user->school_id ?? $user->tenant_id ?? 2);
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->kode_undangan = strtoupper(Str::random(8));
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $kelas = Kelas::where('school_id', $this->currentSchoolId())->findOrFail($id);

        $this->editingId      = $kelas->id;
        $this->nama           = $kelas->nama ?? '';
        $this->mata_pelajaran = $kelas->mata_pelajaran ?? '';
        $this->guru_id        = $kelas->guru_id;
        $this->wali_kelas_id  = $kelas->wali_kelas_id;
        $this->tahun_ajaran   = $kelas->tahun_ajaran ?? '2026/2027';
        $this->semester       = $kelas->semester ?? 'Ganjil';
        $this->kapasitas      = (int) ($kelas->kapasitas ?? 30);
        $this->kode_undangan  = $kelas->kode_undangan ?? '';
        $this->deskripsi      = $kelas->deskripsi ?? '';
        $this->status         = $kelas->status ?? 'aktif';

        $this->showFormModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'nama'           => 'required|string|max:255',
            'mata_pelajaran' => 'required|string|max:255',
            'guru_id'        => 'required|exists:users,id',
            'wali_kelas_id'  => 'nullable|exists:users,id',
            'tahun_ajaran'   => 'required|string|max:20',
            'semester'       => 'required|in:Ganjil,Genap',
            'kapasitas'      => 'required|integer|min:1|max:200',
            'kode_undangan'  => 'required|string|max:20',
            'deskripsi'      => 'nullable|string|max:500',
            'status'         => 'required|in:aktif,nonaktif',
        ]);

        $schoolId = $this->currentSchoolId();

        $data = [
            'school_id'      => $schoolId,
            'nama'           => $this->nama,
            'mata_pelajaran' => $this->mata_pelajaran,
            'guru_id'        => $this->guru_id,
            'wali_kelas_id'  => $this->wali_kelas_id ?: null,
            'tahun_ajaran'   => $this->tahun_ajaran,
            'semester'       => $this->semester,
            'kapasitas'      => $this->kapasitas,
            'kode_undangan'  => strtoupper($this->kode_undangan),
            'deskripsi'      => $this->deskripsi ?: null,
            'status'         => $this->status,
        ];

        if ($this->editingId) {
            Kelas::where('school_id', $schoolId)->whereKey($this->editingId)->update($data);
            session()->flash('success', 'Data kelas / rombel berhasil diperbarui.');
        } else {
            Kelas::create($data);
            session()->flash('success', 'Kelas / rombel baru berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function deleteClass(int $id): void
    {
        Kelas::where('school_id', $this->currentSchoolId())->whereKey($id)->delete();
        session()->flash('success', 'Kelas / rombel berhasil dihapus.');
    }

    public function closeModal(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->editingId      = null;
        $this->nama           = '';
        $this->mata_pelajaran = '';
        $this->guru_id        = null;
        $this->wali_kelas_id  = null;
        $this->tahun_ajaran   = '2026/2027';
        $this->semester       = 'Ganjil';
        $this->kapasitas      = 30;
        $this->kode_undangan  = '';
        $this->deskripsi      = '';
        $this->status         = 'aktif';
        $this->resetValidation();
    }

    #[Layout('components.adminSekolah-layout', ['title' => 'Kelas / Rombel', 'headerTitle' => 'Manajemen Kelas / Rombel'])]
    public function render()
    {
        $schoolId = $this->currentSchoolId();

        $query = Kelas::query()
            ->with(['guru', 'waliKelas'])
            ->where('school_id', $schoolId);

        if (!empty($this->search)) {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('nama', 'like', $searchTerm)
                  ->orWhere('mata_pelajaran', 'like', $searchTerm)
                  ->orWhere('kode_undangan', 'like', $searchTerm);
            });
        }

        $classes = $query->orderBy('nama', 'asc')->paginate(10);

        $teachers = User::query()
            ->where('role', Role::Teacher->value)
            ->when(
                \Illuminate\Support\Facades\Schema::hasColumn('users', 'school_id'),
                fn ($q) => $q->where('school_id', $schoolId),
                fn ($q) => $q->where('tenant_id', $schoolId)
            )
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return view('admin-sekolah.classes', [
            'classes'  => $classes,
            'teachers' => $teachers,
        ]);
    }
}
