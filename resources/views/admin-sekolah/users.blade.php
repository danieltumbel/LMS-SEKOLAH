<div class="space-y-5">
    {{-- Subjudul Halaman --}}
    <p class="-mt-4 text-xs text-gray-500">
        Kelola data {{ $tab === 'guru' ? 'guru' : 'siswa' }} di sekolah Anda.
    </p>

    {{-- Notifikasi Sukses --}}
    @if (session()->has('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs px-4 py-3 rounded-xl flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Tab Switcher Guru / Siswa --}}
    <div class="inline-flex items-center bg-gray-100/90 p-1 rounded-xl border border-gray-200/60">
        <button type="button" wire:click="setTab('guru')"
                class="relative px-8 py-2 rounded-lg text-xs font-semibold transition {{ $tab === 'guru' ? 'bg-[#1d63dc] text-white shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
            Guru
            @if ($tab === 'guru')
                <span class="absolute -bottom-1 left-2 right-2 h-0.5 bg-[#1d63dc] rounded-full"></span>
            @endif
        </button>
        <button type="button" wire:click="setTab('siswa')"
                class="relative px-8 py-2 rounded-lg text-xs font-semibold transition {{ $tab === 'siswa' ? 'bg-[#1d63dc] text-white shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
            Siswa
            @if ($tab === 'siswa')
                <span class="absolute -bottom-1 left-2 right-2 h-0.5 bg-[#1d63dc] rounded-full"></span>
            @endif
        </button>
    </div>

    {{-- Card Tabel Utama --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        {{-- Baris Pencarian & Tombol Aksi --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text"
                       wire:model.live.debounce.300ms="search"
                       placeholder="Cari nama, {{ $tab === 'guru' ? 'NIP' : 'NISN' }}, atau {{ $tab === 'guru' ? 'mata pelajaran' : 'kelas' }}..."
                       class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#1d63dc]">
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <button type="button" wire:click="$set('showImportModal', true)"
                        class="px-4 py-2.5 text-xs font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#1d63dc]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    <span>Import CSV/Excel</span>
                </button>
                <button type="button" wire:click="openCreateModal"
                        class="px-4 py-2.5 text-xs font-semibold text-white bg-[#1d63dc] hover:bg-[#1751b8] rounded-xl shadow-sm flex items-center gap-1.5">
                    <span class="text-sm leading-none">+</span>
                    <span>Tambah {{ $tab === 'guru' ? 'Guru' : 'Siswa' }}</span>
                </button>
            </div>
        </div>

        {{-- Tabel Data --}}
        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-500 bg-gray-50/80 border-b border-gray-100">
                        <th class="py-3.5 px-4 font-semibold w-14">No</th>
                        <th class="py-3.5 px-4 font-semibold">Nama {{ $tab === 'guru' ? 'Guru' : 'Siswa' }}</th>
                        <th class="py-3.5 px-4 font-semibold">{{ $tab === 'guru' ? 'NIP' : 'NISN' }}</th>
                        <th class="py-3.5 px-4 font-semibold">{{ $tab === 'guru' ? 'Mata Pelajaran' : 'Kelas / Rombel' }}</th>
                        <th class="py-3.5 px-4 font-semibold">Status</th>
                        <th class="py-3.5 px-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $index => $user)
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-4 px-4 text-gray-600">{{ $users->firstItem() + $index }}</td>
                            <td class="py-4 px-4 font-semibold text-gray-800">{{ $user->name }}</td>
                            <td class="py-4 px-4 text-gray-600">{{ $user->nomor_induk ?? '-' }}</td>
                          <td class="py-4 px-3 text-gray-600">
    @if ($tab === 'guru')
        {{ $user->classes->pluck('mata_pelajaran')->filter()->unique()->implode(', ') ?: ($user->mata_pelajaran ?? '-') }}
    @else
        {{ $user->enrolledClasses->pluck('nama')->filter()->unique()->implode(', ') ?: ($user->kelas ?? '-') }}
    @endif
</td>
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold {{ ($user->is_active ?? true) ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-500' }}">
                                    {{ ($user->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center justify-center gap-2" x-data="{ openAction: false }">
                                    <button type="button" wire:click="showDetail({{ $user->id }})"
                                            class="px-3.5 py-1.5 text-[11px] font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                                        Lihat
                                    </button>

                                    <div class="relative">
                                        <button type="button" @click="openAction = !openAction" @click.away="openAction = false"
                                                class="p-1.5 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                            </svg>
                                        </button>

                                        <div x-show="openAction" style="display: none;"
                                             class="absolute right-0 mt-1 w-32 bg-white border border-gray-100 rounded-xl shadow-lg py-1 z-20 text-left">
                                            <button type="button" wire:click="openEditModal({{ $user->id }})" @click="openAction = false"
                                                    class="w-full text-left px-3 py-1.5 text-xs text-gray-700 hover:bg-gray-50">
                                                Edit Data
                                            </button>
                                            <button type="button"
                                                    wire:click="deleteUser({{ $user->id }})"
                                                    wire:confirm="Yakin ingin menghapus {{ $user->name }}?"
                                                    class="w-full text-left px-3 py-1.5 text-xs text-red-600 hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-gray-400">
                                Belum ada data {{ $tab === 'guru' ? 'guru' : 'siswa' }}. Klik tombol <strong>+ Tambah {{ $tab === 'guru' ? 'Guru' : 'Siswa' }}</strong> untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer Pagination Kustom --}}
        <div class="mt-6 pt-2 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
            <div class="flex items-center gap-1.5">
                @if ($users->hasPages())
                    @if ($users->onFirstPage())
                        <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-300 cursor-not-allowed">&lsaquo;</span>
                    @else
                        <button type="button" wire:click="previousPage"
                                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">&lsaquo;</button>
                    @endif

                    @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                        @if ($page == $users->currentPage())
                            <span class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#1d63dc] text-white font-semibold shadow-sm">{{ $page }}</span>
                        @else
                            <button type="button" wire:click="gotoPage({{ $page }})"
                                    class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">{{ $page }}</button>
                        @endif
                    @endforeach

                    @if ($users->hasMorePages())
                        <button type="button" wire:click="nextPage"
                                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">&rsaquo;</button>
                    @else
                        <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-300 cursor-not-allowed">&rsaquo;</span>
                    @endif
                @endif
            </div>

            <div class="text-gray-500">
                Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} data
            </div>
        </div>
    </div>

    {{-- MODAL 1: FORM TAMBAH / EDIT GURU & SISWA --}}
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h3 class="text-base font-bold text-gray-900">
                        {{ $isEdit ? 'Edit' : 'Tambah' }} {{ $tab === 'guru' ? 'Guru' : 'Siswa' }}
                    </h3>
                    <button type="button" wire:click="$set('showFormModal', false)" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <form wire:submit.prevent="saveUser" class="mt-4 space-y-3.5 text-xs">
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                        <input type="text" wire:model="name" placeholder="Contoh: Budi Santoso"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        @error('name') <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">{{ $tab === 'guru' ? 'NIP' : 'NISN' }} *</label>
                        <input type="text" wire:model="nomor_induk" placeholder="Masukkan {{ $tab === 'guru' ? 'NIP' : 'NISN' }}"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        @error('nomor_induk') <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">{{ $tab === 'guru' ? 'Mata Pelajaran' : 'Kelas / Rombel' }} *</label>
                        @if ($tab === 'guru')
                            <input type="text" wire:model="mata_pelajaran" placeholder="Contoh: Matematika"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                            @error('mata_pelajaran') <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                        @else
                            <input type="text" wire:model="kelas" placeholder="Contoh: X IPA 1"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                            @error('kelas') <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Email *</label>
                        <input type="email" wire:model="email" placeholder="nama@sekolah.sch.id"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        @error('email') <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">
                            Password {{ $isEdit ? '(Kosongkan jika tidak diubah)' : '*' }}
                        </label>
                        <input type="password" wire:model="password" placeholder="Minimal 8 karakter"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        @error('password') <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="rounded border-gray-300 text-[#1d63dc] focus:ring-[#1d63dc]">
                            <span class="text-gray-700 font-medium">Status Aktif</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="$set('showFormModal', false)"
                                class="px-4 py-2 text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled"
                                class="px-4 py-2 font-semibold text-white bg-[#1d63dc] hover:bg-[#1751b8] rounded-lg shadow-sm disabled:opacity-60">
                            <span wire:loading.remove wire:target="saveUser">Simpan</span>
                            <span wire:loading wire:target="saveUser">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL 2: DETAIL PENGGUNA --}}
    @if ($showDetailModal && $selectedUser)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 text-xs">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h3 class="text-base font-bold text-gray-900">
                        Detail {{ $tab === 'guru' ? 'Guru' : 'Siswa' }}
                    </h3>
                    <button type="button" wire:click="$set('showDetailModal', false)" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <dl class="mt-4 space-y-3">
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-400">Nama Lengkap</dt>
                        <dd class="font-semibold text-gray-800 text-right">{{ $selectedUser->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-400">{{ $tab === 'guru' ? 'NIP' : 'NISN' }}</dt>
                        <dd class="text-gray-700 text-right">{{ $selectedUser->nomor_induk ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-400">{{ $tab === 'guru' ? 'Mata Pelajaran' : 'Kelas / Rombel' }}</dt>
                        <dd class="text-gray-700 text-right">
                            {{ $tab === 'guru' ? ($selectedUser->mata_pelajaran ?? '-') : ($selectedUser->kelas ?? '-') }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-400">Email</dt>
                        <dd class="text-gray-700 text-right">{{ $selectedUser->email }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-400">Status</dt>
                        <dd>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ ($selectedUser->is_active ?? true) ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-500' }}">
                                {{ ($selectedUser->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </dd>
                    </div>
                </dl>

                <div class="mt-6 pt-3 border-t border-gray-100 flex justify-end">
                    <button type="button" wire:click="$set('showDetailModal', false)"
                            class="px-4 py-2 font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL 3: IMPORT CSV / EXCEL --}}
    @if ($showImportModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 text-xs">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h3 class="text-base font-bold text-gray-900">
                        Import {{ $tab === 'guru' ? 'Guru' : 'Siswa' }} (CSV / Excel)
                    </h3>
                    <button type="button" wire:click="$set('showImportModal', false)" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <form wire:submit.prevent="importUsers" class="mt-4 space-y-4">
                    <p class="text-gray-500 leading-relaxed">
                        Format kolom:
                        <code class="px-1.5 py-0.5 bg-gray-100 rounded text-gray-700">
                            name, nomor_induk, {{ $tab === 'guru' ? 'mata_pelajaran' : 'kelas' }}, email, password
                        </code>
                    </p>

                    <div>
                        <input type="file" wire:model="importFile" accept=".csv,.xlsx,.xls"
                               class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#1d63dc] hover:file:bg-blue-100">
                        @error('importFile') <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                        <div wire:loading wire:target="importFile" class="text-gray-400 text-[11px] mt-1">Mengunggah berkas...</div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100">
                        <button type="button" wire:click="$set('showImportModal', false)"
                                class="px-4 py-2 text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled"
                                class="px-4 py-2 font-semibold text-white bg-[#1d63dc] hover:bg-[#1751b8] rounded-lg shadow-sm disabled:opacity-60">
                            <span wire:loading.remove wire:target="importUsers">Proses Import</span>
                            <span wire:loading wire:target="importUsers">Mengimpor...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>