<div class="space-y-6">
    @if (session()->has('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-6">
        <!-- Kartu Atas: Tahun Ajaran, Semester & Tombol Simpan -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="flex flex-col sm:flex-row gap-4 flex-1">
                <div class="w-full sm:w-52">
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Tahun Ajaran</label>
                    <select wire:model="tahun_ajaran"
                            class="w-full px-3.5 py-2 text-xs text-gray-800 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        <option value="2025/2026">2025/2026</option>
                        <option value="2026/2027">2026/2027</option>
                        <option value="2027/2028">2027/2028</option>
                    </select>
                </div>

                <div class="w-full sm:w-52">
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Semester</label>
                    <select wire:model="semester"
                            class="w-full px-3.5 py-2 text-xs text-gray-800 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                    </select>
                </div>
            </div>

            <button type="submit"
                    class="px-7 py-2.5 text-xs font-semibold text-white bg-[#1d63dc] hover:bg-[#1751b8] rounded-lg shadow-sm transition shrink-0">
                Simpan
            </button>
        </div>

        <!-- Grid 3 Kolom Utama -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Kolom 1: Hari Efektif Sekolah -->
            <div class="lg:col-span-3 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Hari Efektif Sekolah</h3>
                <div class="space-y-3 text-xs text-gray-700">
                    @php
                        $daftarHari = [
                            1 => 'Senin',
                            2 => 'Selasa',
                            3 => 'Rabu',
                            4 => 'Kamis',
                            5 => 'Jumat',
                            6 => 'Sabtu',
                            0 => 'Minggu',
                        ];
                    @endphp

                    @foreach ($daftarHari as $kodeHari => $namaHari)
                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input type="checkbox"
                                   wire:model.live="hari_efektif"
                                   value="{{ $kodeHari }}"
                                   class="w-4 h-4 rounded border-gray-300 text-[#1d63dc] focus:ring-[#1d63dc]">
                            <span>{{ $namaHari }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Kolom 2: Periode Akademik & Periode Presensi -->
            <div class="lg:col-span-4 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                <h3 class="text-sm font-bold text-gray-800">Periode Akademik</h3>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Tanggal Mulai</label>
                    <input type="date"
                           wire:model.live="tanggal_mulai"
                           class="w-full px-3.5 py-2 text-xs text-gray-800 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                    @error('tanggal_mulai') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Tanggal Selesai</label>
                    <input type="date"
                           wire:model.live="tanggal_selesai"
                           class="w-full px-3.5 py-2 text-xs text-gray-800 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                    @error('tanggal_selesai') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                </div>

                <div class="pt-1">
                    <p class="text-xs font-semibold text-gray-700 mb-2">Periode Presensi</p>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] text-gray-400 mb-1">Mulai</label>
                            <input type="time"
                                   wire:model="jam_mulai"
                                   class="w-full px-3 py-2 text-xs text-gray-800 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        </div>
                        <div>
                            <label class="block text-[11px] text-gray-400 mb-1">Selesai</label>
                            <input type="time"
                                   wire:model="jam_selesai"
                                   class="w-full px-3 py-2 text-xs text-gray-800 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom 3: Kalender Bulanan Interaktif -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <!-- Header Bulan -->
                    <div class="flex items-center justify-between mb-5">
                        <button type="button" wire:click="prevMonth"
                                class="p-1.5 text-gray-400 hover:text-gray-700 rounded-lg hover:bg-gray-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <h4 class="text-sm font-bold text-gray-800">{{ $namaBulan }} {{ $currentYear }}</h4>
                        <button type="button" wire:click="nextMonth"
                                class="p-1.5 text-gray-400 hover:text-gray-700 rounded-lg hover:bg-gray-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Nama Hari -->
                    <div class="grid grid-cols-7 gap-1.5 text-center text-[11px] font-medium text-gray-400 mb-2">
                        <div>Sen</div>
                        <div>Sel</div>
                        <div>Rab</div>
                        <div>Kam</div>
                        <div>Jum</div>
                        <div>Sab</div>
                        <div>Min</div>
                    </div>

                    <!-- Grid Tanggal -->
                    <div class="grid grid-cols-7 gap-1.5 text-center text-xs">
                        @foreach ($calendarDays as $cell)
                            @if ($cell === null)
                                <div class="h-8"></div>
                            @else
                                <div class="h-8 flex items-center justify-center rounded-md font-medium transition
                                    {{ $cell['highlight'] ? 'bg-[#dbeafe] text-[#1d63dc] font-semibold' : 'text-gray-600' }}">
                                    {{ $cell['day'] }}
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Keterangan Bawah Kalender -->
                <div class="mt-6 pt-3 border-t border-gray-100 flex items-center justify-between text-[11px]">
                    <div class="flex items-center gap-2 text-gray-500">
                        <span class="w-3 h-3 rounded-sm bg-[#dbeafe] border border-blue-200 inline-block"></span>
                        <span>Hari efektif dalam periode</span>
                    </div>
                    <span class="text-gray-400 font-medium">Kalender aktif</span>
                </div>
            </div>
        </div>
    </form>
</div>
