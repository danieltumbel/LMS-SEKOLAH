<?php

namespace App\Livewire\AdminSekolah;

use App\Enums\Role; // Sesuaikan dengan namespace file Role.php Anda
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class ManageUsers extends Component
{
    use WithPagination;

    public string $tab = 'guru'; // 'guru' atau 'siswa'
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
        $this->resetPage();
    }

    public function deleteUser(int $id): void
    {
        $user = User::where('tenant_id', Auth::user()->tenant_id)->findOrFail($id);
        $user->delete();

        session()->flash('success', 'Data pengguna berhasil dihapus.');
    }

     #[Layout('components.adminSekolah-layout')]
    public function render()
    {
        $tenantId = Auth::user()->tenant_id;
        $targetRole = $this->tab === 'guru' ? Role::Teacher : Role::Student;

        $query = User::query()
            ->where('tenant_id', $tenantId)
            ->where('role', $targetRole->value);

        // Jika tab guru, muat relasi kelas & mata pelajaran yang diampu
        if ($this->tab === 'guru') {
            $query->with(['classes.subject']);
        }

        // Filter pencarian nama, NIP/NISN (nomor_induk), atau email
        if (!empty($this->search)) {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm)
                  ->orWhere('nomor_induk', 'like', $searchTerm)
                  ->orWhere('email', 'like', $searchTerm);
            });
        }

        $users = $query->orderBy('name', 'asc')->paginate(10);

        return view('AdminSekolah.users', [
            'users' => $users,
        ])->layout('components.adminSekolah-layout', [
            'title' => 'Manajemen Pengguna - ' . ($this->tab === 'guru' ? 'Guru' : 'Siswa'),
            'headerTitle' => 'Manajemen Pengguna - ' . ($this->tab === 'guru' ? 'Guru' : 'Siswa'),
        ]);
    }
}
