<div class="space-y-6">
    @if (session()->has('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Cari kelas, mata pelajaran, atau kode undangan..."
                   class="w-full sm:w-80 px-4 py-2 text-xs bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">

            <button type="button" wire:click="openCreateModal"
                    class="px-4 py-2 text-xs font-semibold text-white bg-[#1d63dc] hover:bg-[#1751b8] rounded-lg shadow-sm">
                + Tambah Kelas
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 bg-gray-50/70 border-y border-gray-100">
                        <th class="py-3 px-3 font-medium w-12">No</th>
                        <th class="py-3 px-3 font-medium">Kelas / Rombel</th>
                        <th class="py-3 px-3 font-medium">Mata Pelajaran</th>
                        <th class="py-3 px-3 font-medium">Guru Pengampu</th>
                        <th class="py-3 px-3 font-medium">Wali Kelas</th>
                        <th class="py-3 px-3 font-medium">Kode Undangan</th>
                        <th class="py-3 px-3 font-medium">Status</th>
                        <th class="py-3 px-3 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($classes as $index => $kelas)
                        <tr class="hover:bg-gray-50/70">
                            <td class="py-4 px-3 text-gray-600">{{ $classes->firstItem() + $index }}</td>
                            <td class="py-4 px-3">
                                <p class="font-semibold text-gray-800">{{ $kelas->nama }}</p>
                                <p class="text-[11px] text-gray-400">{{ $kelas->tahun_ajaran }} ({{ $kelas->semester }})</p>
                            </td>
                            <td class="py-4 px-3 text-gray-700 font-medium">{{ $kelas->mata_pelajaran }}</td>
                            <td class="py-4 px-3 text-gray-600">{{ $kelas->guru->name ?? '-' }}</td>
                            <td class="py-4 px-3 text-gray-600">{{ $kelas->waliKelas->name ?? '-' }}</td>
                            <td class="py-4 px-3">
                                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-[#1d63dc] font-mono text-[11px] font-semibold">
                                    {{ $kelas->kode_undangan }}
                                </span>
                            </td>
                            <td class="py-4 px-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $kelas->status === 'aktif' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                                    {{ ucfirst($kelas->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-3 text-center space-x-1">
                                <button type="button" wire:click="openEditModal({{ $kelas->id }})"
                                        class="px-3 py-1 text-[11px] font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100">
                                    Edit
                                </button>
                                <button type="button" wire:click="deleteClass({{ $kelas->id }})"
                                        wire:confirm="Yakin ingin menghapus kelas {{ $kelas->nama }}?"
                                        class="px-3 py-1 text-[11px] font-medium text-red-600 bg-red-50 rounded-md hover:bg-red-100">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">
                                Belum ada data kelas / rombel.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 pt-3 border-t border-gray-100">
            {{ $classes->links() }}
        </div>
    </div>

      {{-- Modal Form Tambah / Edit Kelas --}}
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6">
                <h3 class="text-base font-bold text-gray-800 mb-4">
                    {{ $editingId ? 'Edit Kelas / Rombel' : 'Tambah Kelas / Rombel' }}
                </h3>

                @if ($errors->any())
                    <div class="mb-3 bg-red-50 border border-red-200 text-red-600 text-[11px] p-3 rounded-lg">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form wire:submit.prevent="save" class="space-y-3.5 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Nama Kelas / Rombel *</label>
                            <input type="text" wire:model="nama" placeholder="Contoh: X MIPA 1"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                            @error('nama') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Mata Pelajaran *</label>
                            <input type="text" wire:model="mata_pelajaran" placeholder="Contoh: Matematika"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                            @error('mata_pelajaran') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Guru Pengampu *</label>
                            <select wire:model="guru_id"
                                    class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                                <option value="">-- Pilih Guru --</option>
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                            @error('guru_id') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Wali Kelas</label>
                            <select wire:model="wali_kelas_id"
                                    class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                                <option value="">-- Pilih Wali Kelas --</option>
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Tahun Ajaran *</label>
                            <input type="text" wire:model="tahun_ajaran" placeholder="2026/2027"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Semester *</label>
                            <select wire:model="semester"
                                    class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Kapasitas *</label>
                            <input type="number" wire:model="kapasitas"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Kode Undangan *</label>
                            <input type="text" wire:model="kode_undangan"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg font-mono uppercase focus:outline-none focus:border-[#1d63dc]">
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Status *</label>
                            <select wire:model="status"
                                    class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea wire:model="deskripsi" rows="2" placeholder="Keterangan kelas..."
                                  class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                        <button type="button" wire:click="closeModal"
                                class="px-4 py-2 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-4 py-2 text-white bg-[#1d63dc] hover:bg-[#1751b8] rounded-lg font-semibold">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
