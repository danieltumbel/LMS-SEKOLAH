<?php

namespace App\Livewire\AdminSekolah;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ManageProfile extends Component
{
    // Data Akun Admin
    public string $name = '';
    public string $email = '';
    public string $nomor_induk = '';
    public string $no_telpon = '';
    public string $alamat = '';

    // Data Sekolah (Read-only di kartu kanan)
    public string $nama_sekolah = '';
    public string $npsn = '-';
    public string $tahun_ajaran = '2026/2027';
    public string $semester = '1 (Ganjil)';

    // Modal Edit Profil & Ubah Password
    public bool $showEditModal = false;
    public string $new_password = '';
    public string $new_password_confirmation = '';

    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->name        = $user->name ?? '';
        $this->email       = $user->email ?? '';
        $this->nomor_induk = $user->nomor_induk ?? '-';
        $this->no_telpon   = $user->no_telpon ?? '-';
        $this->alamat      = $user->alamat ?? '-';

        $schoolId = $user->school_id ?? $user->tenant_id ?? 1;
        $schoolTable = Schema::hasTable('schools') ? 'schools' : (Schema::hasTable('school') ? 'school' : null);

        if ($schoolTable) {
            $school = DB::table($schoolTable)->where('id', $schoolId)->first();
            if ($school) {
                $this->nama_sekolah = $school->name ?? $school->nama_sekolah ?? 'SMA Negeri 1 Banyuwangi';
                $this->npsn         = $school->npsn ?? '-';
            }
        }

        if (Schema::hasTable('academic_calendars')) {
            $schoolCol = Schema::hasColumn('academic_calendars', 'school_id') ? 'school_id' : 'tenant_id';
            $cal = DB::table('academic_calendars')->where($schoolCol, $schoolId)->latest('id')->first();
            if ($cal) {
                $this->tahun_ajaran = $cal->tahun_ajaran ?? $this->tahun_ajaran;
                $this->semester     = $cal->semester ?? $this->semester;
            }
        }
    }

    public function openEditModal(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->name        = $user->name ?? '';
        $this->email       = $user->email ?? '';
        $this->nomor_induk = $user->nomor_induk ?? '';
        $this->no_telpon   = $user->no_telpon ?? '';
        $this->alamat      = $user->alamat ?? '';
        $this->new_password = '';
        $this->new_password_confirmation = '';
        $this->resetValidation();

        $this->showEditModal = true;
    }

    public function saveProfile(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'nomor_induk'  => 'nullable|string|max:50',
            'no_telpon'    => 'nullable|string|max:25',
            'alamat'       => 'nullable|string|max:500',
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        $updateData = [
            'name'  => $this->name,
            'email' => $this->email,
        ];

        if (Schema::hasColumn('users', 'nomor_induk')) $updateData['nomor_induk'] = $this->nomor_induk ?: null;
        if (Schema::hasColumn('users', 'no_telpon'))   $updateData['no_telpon']   = $this->no_telpon ?: null;
        if (Schema::hasColumn('users', 'alamat'))      $updateData['alamat']      = $this->alamat ?: null;

        if (!empty($this->new_password)) {
            $updateData['password'] = Hash::make($this->new_password);
        }

        User::whereKey($user->id)->update($updateData);

        $this->nomor_induk = $this->nomor_induk ?: '-';
        $this->no_telpon   = $this->no_telpon ?: '-';
        $this->alamat      = $this->alamat ?: '-';
        $this->showEditModal = false;

        session()->flash('success', 'Informasi profil akun berhasil diperbarui.');
    }

    #[Layout('components.adminSekolah-layout', ['title' => 'Profil Admin Sekolah', 'headerTitle' => 'Profil'])]
    public function render()
    {
        return view('admin-sekolah.profile');
    }
}
