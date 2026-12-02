<div class="space-y-6">
    <!-- Notifikasi Sukses -->
    @if (session()->has('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tab Switcher: Guru / Siswa -->
    <div class="flex items-center gap-3">
        <button type="button" wire:click="setTab('guru')"
                class="px-5 py-2 rounded-lg text-xs font-semibold transition shadow-sm {{ $tab === 'guru' ? 'bg-[#1d63dc] text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
            Guru
        </button>
        <button type="button" wire:click="setTab('siswa')"
                class="px-5 py-2 rounded-lg text-xs font-semibold transition shadow-sm {{ $tab === 'siswa' ? 'bg-[#1d63dc] text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
            Siswa
        </button>
    </div>

    <!-- Card Utama Tabel Pengguna -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <!-- Baris Pencarian & Tombol Aksi -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <!-- Input Search -->
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text"
                       wire:model.live.debounce.300ms="search"
                       placeholder="Cari nama, {{ $tab === 'guru' ? 'NIP' : 'NISN' }}, atau email..."
                       class="w-full pl-10 pr-4 py-2 text-xs bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc] focus:ring-1 focus:ring-[#1d63dc] text-gray-700 placeholder-gray-400">
            </div>

            <!-- Tombol Import & Tambah -->
            <div class="flex items-center gap-3 shrink-0">
                <button type="button"
                        class="px-4 py-2 text-xs font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                    Import CSV/Excel
                </button>
                <a href="{{ $tab === 'guru' ? route('admin-sekolah.teachers.create') : '#' }}"
                   class="px-4 py-2 text-xs font-semibold text-white bg-[#1d63dc] hover:bg-[#1751b8] rounded-lg shadow-sm transition flex items-center gap-1.5">
                    <span>+</span>
                    <span>Tambah {{ $tab === 'guru' ? 'Guru' : 'Siswa' }}</span>
                </a>
            </div>
        </div>

        <!-- Tabel Data dari Database -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 border-b border-gray-100">
                        <th class="pb-3.5 font-medium w-12">No</th>
                        <th class="pb-3.5 font-medium">Nama {{ $tab === 'guru' ? 'Guru' : 'Siswa' }}</th>
                        <th class="pb-3.5 font-medium">{{ $tab === 'guru' ? 'NIP' : 'NISN' }}</th>
                        <th class="pb-3.5 font-medium">{{ $tab === 'guru' ? 'Mata Pelajaran' : 'Email' }}</th>
                        <th class="pb-3.5 font-medium">Status</th>
                        <th class="pb-3.5 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $index => $user)
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-4 text-gray-600">{{ $users->firstItem() + $index }}</td>
                            <td class="py-4 font-medium text-gray-800">{{ $user->name }}</td>
                            <td class="py-4 text-gray-600">{{ $user->nomor_induk ?? '-' }}</td>
                            <td class="py-4 text-gray-600">
                                @if ($tab === 'guru')
                                    {{ $user->classes->pluck('subject.name')->filter()->unique()->implode(', ') ?: '-' }}
                                @else
                                    {{ $user->email }}
                                @endif
                            </td>
                            <td class="py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ ($user->is_active ?? true) ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                                    {{ ($user->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-4">
                                <div class="flex items-center justify-center gap-2" x-data="{ openMenu: false }">
                                    <a href="#"
                                       class="px-3.5 py-1 text-[11px] font-medium text-gray-600 bg-white border border-gray-200 rounded-md hover:bg-gray-50 transition">
                                        Lihat
                                    </a>

                                    <!-- Menu Titik Tiga -->
                                    <div class="relative">
                                        <button type="button" @click="openMenu = !openMenu" @click.away="openMenu = false"
                                                class="p-1 text-gray-400 hover:text-gray-600 rounded">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                            </svg>
                                        </button>

                                        <div x-show="openMenu" x-cloak
                                             class="absolute right-0 mt-1 w-32 bg-white border border-gray-100 rounded-lg shadow-lg py-1 z-20 text-left">
                                            <a href="#" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-gray-50">Edit</a>
                                            <button type="button"
                                                    wire:click="deleteUser({{ $user->id }})"
                                                    wire:confirm="Yakin ingin menghapus data ini?"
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
                            <td colspan="6" class="py-8 text-center text-gray-400">
                                Tidak ada data {{ $tab === 'guru' ? 'guru' : 'siswa' }} ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer Tabel: Pagination & Info Jumlah Data -->
        <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
            <div>
                {{ $users->links() }}
            </div>
            <div>
                @if ($users->total() > 0)
                    Menampilkan {{ $users->firstItem() }}-{{ $users->lastItem() }} dari {{ $users->total() }} data
                @else
                    Menampilkan 0 data
                @endif
            </div>
        </div>
    </div>
</div>
