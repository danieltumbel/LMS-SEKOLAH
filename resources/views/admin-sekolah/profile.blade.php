<div class="space-y-6">
    <div>
        <p class="text-xs text-gray-500">Informasi akun dan data diri kamu.</p>
    </div>

    @if (session()->has('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <!-- Grid Utama: Kiri (Informasi Akun) & Kanan (Data Sekolah) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kartu Kiri: Profil Akun Admin Sekolah -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-gray-100 shadow-sm p-7">
            <!-- Header Avatar, Nama & Tombol Edit Profil -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-gray-100">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-[#dbeafe] text-[#0d3b66] flex items-center justify-center shrink-0 overflow-hidden border border-blue-200">
                        <svg class="w-11 h-11 mt-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900">{{ $name }}</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Admin Sekolah &bull; {{ $nama_sekolah ?: 'SMA Negeri 1 Banyuwangi' }}</p>
                    </div>
                </div>

                <button type="button" wire:click="openEditModal"
                        class="px-5 py-2 text-xs font-semibold text-[#1d63dc] bg-white border border-gray-200 rounded-lg hover:bg-blue-50/60 transition shadow-2xs self-start sm:self-center">
                    Edit Profil
                </button>
            </div>

            <!-- Daftar Rincian Data Diri -->
            <div class="divide-y divide-gray-100 text-xs">
                <!-- NIP -->
                <div class="py-4 flex items-center">
                    <div class="w-40 flex items-center gap-3 text-gray-400 shrink-0">
                        <svg class="w-4 h-4 text-[#1d63dc]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                        </svg>
                        <span>NIP</span>
                    </div>
                    <div class="font-medium text-gray-700">{{ $nomor_induk }}</div>
                </div>

                <!-- Email -->
                <div class="py-4 flex items-center">
                    <div class="w-40 flex items-center gap-3 text-gray-400 shrink-0">
                        <svg class="w-4 h-4 text-[#1d63dc]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Email</span>
                    </div>
                    <div class="font-medium text-gray-700">{{ $email }}</div>
                </div>

                <!-- No. HP -->
                <div class="py-4 flex items-center">
                    <div class="w-40 flex items-center gap-3 text-gray-400 shrink-0">
                        <svg class="w-4 h-4 text-[#1d63dc]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>No. HP</span>
                    </div>
                    <div class="font-medium text-gray-700">{{ $no_telpon }}</div>
                </div>

                <!-- Alamat -->
                <div class="py-4 flex items-center">
                    <div class="w-40 flex items-center gap-3 text-gray-400 shrink-0">
                        <svg class="w-4 h-4 text-[#1d63dc]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Alamat</span>
                    </div>
                    <div class="font-medium text-gray-700">{{ $alamat }}</div>
                </div>
            </div>
        </div>

        <!-- Kartu Kanan: Data Sekolah -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-gray-100 shadow-sm p-7">
            <h4 class="text-sm font-bold text-gray-900 pb-4 border-b border-gray-100">Data Sekolah</h4>

            <div class="divide-y divide-gray-100 text-xs">
                <div class="py-3.5 flex items-center justify-between gap-4">
                    <span class="text-gray-400">Nama Sekolah</span>
                    <span class="font-semibold text-gray-700 text-right">{{ $nama_sekolah ?: 'SMA Negeri 1 Banyuwangi' }}</span>
                </div>
                <div class="py-3.5 flex items-center justify-between gap-4">
                    <span class="text-gray-400">Jabatan</span>
                    <span class="font-semibold text-gray-700 text-right">Admin Sekolah</span>
                </div>
                <div class="py-3.5 flex items-center justify-between gap-4">
                    <span class="text-gray-400">Tahun Ajaran</span>
                    <span class="font-semibold text-gray-700 text-right">{{ $tahun_ajaran }}</span>
                </div>
                <div class="py-3.5 flex items-center justify-between gap-4">
                    <span class="text-gray-400">Semester</span>
                    <span class="font-semibold text-gray-700 text-right">{{ $semester }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Profil Akun -->
    @if ($showEditModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h3 class="text-base font-bold text-gray-900">Edit Profil Akun</h3>
                    <button type="button" wire:click="$set('showEditModal', false)" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <form wire:submit.prevent="saveProfile" class="mt-4 space-y-3.5 text-xs">
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                        <input type="text" wire:model="name"
                               class="w-full px-3.5 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        @error('name') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">NIP</label>
                            <input type="text" wire:model="nomor_induk"
                                   class="w-full px-3.5 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">No. HP</label>
                            <input type="text" wire:model="no_telpon"
                                   class="w-full px-3.5 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Email *</label>
                        <input type="email" wire:model="email"
                               class="w-full px-3.5 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        @error('email') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea wire:model="alamat" rows="2"
                                  class="w-full px-3.5 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]"></textarea>
                    </div>

                    <div class="pt-2 border-t border-gray-100">
                        <p class="text-[11px] font-semibold text-gray-500 mb-2">Ubah Password (Opsional)</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <input type="password" wire:model="new_password" placeholder="Password baru"
                                       class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">

                                                           <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">NIP</label>
                            <input type="text" wire:model="nomor_induk"
                                   class="w-full px-3.5 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">No. HP</label>
                            <input type="text" wire:model="no_telpon"
                                   class="w-full px-3.5 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Email *</label>
                        <input type="email" wire:model="email"
                               class="w-full px-3.5 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        @error('email') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea wire:model="alamat" rows="2"
                                  class="w-full px-3.5 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]"></textarea>
                    </div>

                    <div class="pt-2 border-t border-gray-100">
                        <p class="text-[11px] font-semibold text-gray-500 mb-2">Ubah Password (Opsional)</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <input type="password" wire:model="new_password" placeholder="Password baru"
                                       class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                                @error('new_password') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <input type="password" wire:model="new_password_confirmation" placeholder="Konfirmasi password"
                                       class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 flex justify-end gap-2 border-t border-gray-100">
                        <button type="button" wire:click="$set('showEditModal', false)"
                                class="px-4 py-2 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2 text-white font-semibold bg-[#1d63dc] hover:bg-[#1751b8] rounded-lg">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
