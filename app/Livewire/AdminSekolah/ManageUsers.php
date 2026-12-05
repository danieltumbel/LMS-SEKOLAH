<?php

namespace App\Livewire\AdminSekolah;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ManageUsers extends Component
{
    use WithPagination;
    use WithFileUploads;

    #[Url]
    public string $tab = 'guru'; // 'guru' atau 'siswa'

    public string $search = '';

    public bool $showFormModal = false;
    public bool $showDetailModal = false;
    public bool $showImportModal = false;
    public bool $isEdit = false;

    public ?int $userId = null;
    public string $name = '';
    public string $nomor_induk = '';
    public string $mata_pelajaran = '';
    public string $kelas = '';
    public string $email = '';
    public string $password = '';
    public bool $is_active = true;

    public ?User $selectedUser = null;
    public $importFile = null;

    private function currentSchoolId(): int
    {
        $user = Auth::user();
        return (int) ($user->school_id ?? $user->tenant_id ?? 0);
    }

    public function boot(): void
    {
        $user = Auth::user();
        abort_unless($user && in_array($user->role, ['school_admin', 'admin'], true), 403);
    }

    public function scopedUsers()
    {
        $kolom = Schema::hasColumn('users', 'school_id') ? 'school_id' : 'tenant_id';

        return User::query()
        ->where($kolom, $this->currentSchoolId())
        ->wherein('role', [Role::Teacher->value, Role::Student->value]);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setTab(string $tab): void
    {
        $this->tab = in_array($tab, ['guru', 'siswa'], true) ? $tab : 'guru';
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->isEdit = false;
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $user = User::findOrFail($id);

        $this->userId = $user->id;
        $this->name = $user->name;
        $this->nomor_induk = (string) ($user->nomor_induk ?? '');
        $this->mata_pelajaran = (string) ($user->mata_pelajaran ?? '');
        $this->kelas = (string) ($user->kelas ?? '');
        $this->email = $user->email;
        $this->password = '';
        $this->is_active = (bool) ($user->is_active ?? true);

        $this->isEdit = true;
        $this->showFormModal = true;
    }

    public function saveUser(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'nomor_induk' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->userId)],
            'password' => [$this->isEdit ? 'nullable' : 'required', 'string', 'min:8'],
            'is_active' => ['boolean'],
        ];

        $validated = $this->validate($rules);

        $targetRole = $this->tab === 'guru' ? Role::Teacher : Role::Student;
        $schoolId = $this->currentSchoolId();

        $payload = [
            'name' => $validated['name'],
            'nomor_induk' => $validated['nomor_induk'],
            'email' => $validated['email'],
            'role' => $targetRole->value,
            'is_active' => $this->is_active,
        ];

        if (Schema::hasColumn('users', 'school_id')) {
            $payload['school_id'] = $schoolId;
        }
        if (Schema::hasColumn('users', 'tenant_id')) {
            $payload['tenant_id'] = $schoolId;
        }

        if (!empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        if ($this->isEdit && $this->userId) {
            User::findOrFail($this->userId)->update($payload);
            $message = 'Data ' . ($this->tab === 'guru' ? 'guru' : 'siswa') . ' berhasil diperbarui.';
        } else {
            User::create($payload);
            $message = 'Data ' . ($this->tab === 'guru' ? 'guru' : 'siswa') . ' berhasil ditambahkan.';
        }

        $this->showFormModal = false;
        $this->resetForm();
        $this->resetPage();
        session()->flash('success', $message);
    }

    public function showDetail(int $id): void
    {
        $this->selectedUser = User::findOrFail($id);
        $this->showDetailModal = true;
    }

    public function deleteUser(int $id): void
    {
        if (Auth::id() === $id) {
            session()->flash('success', 'Akun yang sedang login tidak dapat dihapus.');
            return;
        }

        $user = User::findOrFail($id);
        $user->delete();

        session()->flash('success', 'Data pengguna berhasil dihapus.');
    }

    public function importUsers(): void
    {
        $this->validate([
            'importFile' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $path = $this->importFile->getRealPath();
        $handle = fopen($path, 'r');

        if ($handle === false) {
            $this->addError('importFile', 'Gagal membaca file import.');
            return;
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            $this->addError('importFile', 'File kosong atau format header tidak valid.');
            return;
        }

        $header = array_map(fn ($col) => strtolower(trim((string) $col)), $header);
        $targetRole = $this->tab === 'guru' ? Role::Teacher : Role::Student;
        $schoolId = $this->currentSchoolId();
        $importedCount = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) === 1 && trim((string) $row[0]) === '') {
                continue;
            }

            $data = array_combine($header, array_pad($row, count($header), null));
            if (!$data || empty($data['name']) || empty($data['email'])) {
                continue;
            }

            $email = trim((string) $data['email']);
            $defaultPassword = !empty($data['password']) ? (string) $data['password'] : 'password123';

            $userData = [
                'name' => trim((string) $data['name']),
                'nomor_induk' => isset($data['nomor_induk']) ? trim((string) $data['nomor_induk']) : null,
                'role' => $targetRole->value,
                'password' => $defaultPassword,
                'is_active' => true,
            ];

            if (Schema::hasColumn('users', 'school_id')) {
                $userData['school_id'] = $schoolId;
            }
            if (Schema::hasColumn('users', 'tenant_id')) {
                $userData['tenant_id'] = $schoolId;
            }

            User::updateOrCreate(['email' => $email], $userData);

            $importedCount++;
        }

        fclose($handle);

        $this->showImportModal = false;
        $this->importFile = null;
        session()->flash('success', "{$importedCount} data " . ($this->tab === 'guru' ? 'guru' : 'siswa') . ' berhasil diimpor.');
    }

    private function resetForm(): void
    {
        $this->userId = null;
        $this->name = '';
        $this->nomor_induk = '';
        $this->mata_pelajaran = '';
        $this->kelas = '';
        $this->email = '';
        $this->password = '';
        $this->is_active = true;
        $this->resetErrorBag();
    }

    #[Layout('components.adminSekolah-layout')]
    public function render()
    {
        $targetRole = $this->tab === 'guru' ? Role::Teacher : Role::Student;
        $schoolId = $this->currentSchoolId();

        $query = User::query()
            ->where('role', $targetRole->value)
            ->when(
                Schema::hasColumn('users', 'school_id'),
                fn ($q) => $q->where('school_id', $schoolId),
                fn ($q) => $q->where('tenant_id', $schoolId)
            );

        if (!empty($this->search)) {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm)
                    ->orWhere('nomor_induk', 'like', $searchTerm)
                    ->orWhere('email', 'like', $searchTerm);
            });
        }

        $users = $query->orderBy('name', 'asc')->paginate(5);

        return view('admin-sekolah.users', [
            'users' => $users,
        ]);
    }
}
