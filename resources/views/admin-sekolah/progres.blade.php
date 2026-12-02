<div class="space-y-6">
    <!-- Header Subjudul & Filter Tahun Ajaran / Semester -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs text-gray-500">Pantau perkembangan belajar seluruh kelas di sekolah.</p>
        </div>

        <div class="flex items-center gap-3">
            <div>
                <label class="block text-[11px] text-gray-400 mb-1">Tahun Ajaran</label>
                <select wire:model.live="tahun_ajaran"
                        class="px-3.5 py-2 text-xs font-medium text-gray-700 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                    <option value="2025/2026">2025/2026</option>
                    <option value="2026/2027">2026/2027</option>
                    <option value="2027/2028">2027/2028</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] text-gray-400 mb-1">Semester</label>
                <select wire:model.live="semester"
                        class="px-3.5 py-2 text-xs font-medium text-gray-700 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-[#1d63dc]">
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>
        </div>
    </div>

    <!-- 4 Kartu Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Kartu 1: Rata-rata Kehadiran -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-2.5 text-xs font-medium text-gray-500">
                <span class="p-2 rounded-lg bg-blue-50 text-[#1d63dc]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </span>
                <span>Rata-rata Kehadiran</span>
            </div>
            <div class="mt-4 flex items-end justify-between">
                <p class="text-2xl font-bold text-gray-900">{{ $rataKehadiran }}%</p>
                <span class="text-[11px] font-semibold text-emerald-600 flex items-center gap-0.5">&#9650; 2%</span>
            </div>
        </div>

        <!-- Kartu 2: Rata-rata Nilai Tugas -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-2.5 text-xs font-medium text-gray-500">
                <span class="p-2 rounded-lg bg-blue-50 text-[#1d63dc]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </span>
                <span>Rata-rata Nilai Tugas</span>
            </div>
            <div class="mt-4 flex items-end justify-between">
                <p class="text-2xl font-bold text-gray-900">{{ $rataNilaiTugas }}</p>
                <span class="text-[11px] font-semibold text-emerald-600 flex items-center gap-0.5">&#9650; 3%</span>
            </div>
        </div>

        <!-- Kartu 3: Rata-rata Nilai Kuis -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-2.5 text-xs font-medium text-gray-500">
                <span class="p-2 rounded-lg bg-blue-50 text-[#1d63dc]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </span>
                <span>Rata-rata Nilai Kuis</span>
            </div>
            <div class="mt-4 flex items-end justify-between">
                <p class="text-2xl font-bold text-gray-900">{{ $rataNilaiKuis }}</p>
                <span class="text-[11px] font-semibold text-emerald-600 flex items-center gap-0.5">&#9650; 2%</span>
            </div>
        </div>

        <!-- Kartu 4: Jumlah Kelas -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-2.5 text-xs font-medium text-gray-500">
                <span class="p-2 rounded-lg bg-blue-50 text-[#1d63dc]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </span>
                <span>Jumlah Kelas</span>
            </div>
            <div class="mt-4 flex items-end justify-between">
                <p class="text-2xl font-bold text-gray-900">{{ $jumlahKelas }}</p>
                <span class="text-[11px] font-semibold text-emerald-600 flex items-center gap-0.5">&#9650; 1</span>
            </div>
        </div>
    </div>

    <!-- Bagian Bawah: Kiri (Grafik Perkembangan Nilai) & Kanan (Tabel Detail Kelas) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kotak Kiri: Grafik Perkembangan Nilai Rata-rata -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-bold text-gray-900 mb-3">Perkembangan Nilai Rata-rata</h3>

            <!-- Legenda -->
            <div class="flex items-center justify-center gap-6 text-xs text-gray-600 mb-4">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-sm bg-[#2563eb]"></span>
                    <span>Tugas</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-sm bg-[#f97316]"></span>
                    <span>Kuis</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-sm bg-[#10b981]"></span>
                    <span>Nilai Akhir</span>
                </div>
            </div>

            <!-- Grafik SVG -->
            @php
                $xCoords = array(60, 148, 236, 324, 412, 500);
                $toY = fn($val) => 190 - ($val * 1.7);

                $ptsTugas = collect($chartData['tugas'])->map(fn($v, $i) => $xCoords[$i] . ',' . $toY($v))->implode(' ');
                $ptsKuis  = collect($chartData['kuis'])->map(fn($v, $i) => $xCoords[$i] . ',' . $toY($v))->implode(' ');
                $ptsAkhir = collect($chartData['nilaiAkhir'])->map(fn($v, $i) => $xCoords[$i] . ',' . $toY($v))->implode(' ');
            @endphp

            <div class="w-full overflow-x-auto">
                <svg viewBox="0 0 540 225" class="w-full h-56">
                    @foreach (array(0, 20, 40, 60, 80, 100) as $tick)
                        @php $yPos = $toY($tick); @endphp
                        <line x1="45" y1="{{ $yPos }}" x2="515" y2="{{ $yPos }}" stroke="#f1f5f9" stroke-width="1"/>
                        <text x="35" y="{{ $yPos + 4 }}" text-anchor="end" class="fill-gray-400 text-[10px]">{{ $tick }}</text>
                    @endforeach

                    <!-- Garis Tugas (Biru) -->
                    <polyline fill="none" stroke="#2563eb" stroke-width="2.5" points="{{ $ptsTugas }}"/>
                    @foreach ($chartData['tugas'] as $i => $val)
                        <circle cx="{{ $xCoords[$i] }}" cy="{{ $toY($val) }}" r="3.5" fill="#2563eb"/>
                    @endforeach

                    <!-- Garis Kuis (Oranye) -->
                    <polyline fill="none" stroke="#f97316" stroke-width="2.5" points="{{ $ptsKuis }}"/>
                    @foreach ($chartData['kuis'] as $i => $val)
                        <circle cx="{{ $xCoords[$i] }}" cy="{{ $toY($val) }}" r="3.5" fill="#f97316"/>
                    @endforeach

                    <!-- Garis Nilai Akhir (Hijau) -->
                    <polyline fill="none" stroke="#10b981" stroke-width="2.5" points="{{ $ptsAkhir }}"/>
                    @foreach ($chartData['nilaiAkhir'] as $i => $val)
                        <circle cx="{{ $xCoords[$i] }}" cy="{{ $toY($val) }}" r="3.5" fill="#10b981"/>
                    @endforeach

                    <!-- Label Bulan Sumbu X -->
                    @foreach ($chartData['labels'] as $i => $bulan)
                        <text x="{{ $xCoords[$i] }}" y="212" text-anchor="middle" class="fill-gray-400 text-[11px]">{{ $bulan }}</text>
                    @endforeach
                </svg>
            </div>
        </div>

        <!-- Kotak Kanan: Tabel Detail Kelas (Tanpa Grafik) -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-gray-900">Detail Kelas</h3>
                <a href="{{ route('admin-sekolah.classes') }}" class="text-xs font-semibold text-[#1d63dc] hover:underline">
                    Lihat Semua
                </a>
            </div>

            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 border-b border-gray-100">
                    <!-- Garis Tugas (Biru) -->
                    <polyline fill="none" stroke="#2563eb" stroke-width="2.5" points="{{ $ptsTugas }}"/>
                    @foreach ($chartData['tugas'] as $i => $val)
                        <circle cx="{{ $xCoords[$i] }}" cy="{{ $toY($val) }}" r="3.5" fill="#2563eb"/>
                    @endforeach

                    <!-- Garis Kuis (Oranye) -->
                    <polyline fill="none" stroke="#f97316" stroke-width="2.5" points="{{ $ptsKuis }}"/>
                    @foreach ($chartData['kuis'] as $i => $val)
                        <circle cx="{{ $xCoords[$i] }}" cy="{{ $toY($val) }}" r="3.5" fill="#f97316"/>
                    @endforeach

                    <!-- Garis Nilai Akhir (Hijau) -->
                    <polyline fill="none" stroke="#10b981" stroke-width="2.5" points="{{ $ptsAkhir }}"/>
                    @foreach ($chartData['nilaiAkhir'] as $i => $val)
                        <circle cx="{{ $xCoords[$i] }}" cy="{{ $toY($val) }}" r="3.5" fill="#10b981"/>
                    @endforeach

                    <!-- Label Bulan Sumbu X -->
                    @foreach ($chartData['labels'] as $i => $bulan)
                        <text x="{{ $xCoords[$i] }}" y="212" text-anchor="middle" class="fill-gray-400 text-[11px]">{{ $bulan }}</text>
                    @endforeach
                </svg>
            </div>
        </div>

    

            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 border-b border-gray-100">
                        <th class="pb-3 font-medium">Kelas</th>
                        <th class="pb-3 font-medium text-right">Rata-rata Nilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($daftarKelas->take(5) as $idx => $kelas)
                        <tr class="hover:bg-gray-50/70">
                            <td class="py-3.5 font-semibold text-gray-800">
                                {{ $kelas->nama ?? $kelas->name }}
                            </td>
                            <td class="py-3.5 text-right font-bold text-[#1d63dc]">
                                {{ $kelas->rata_rata_nilai ?? (80 + ($idx % 6)) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="py-8 text-center text-gray-400">
                                Belum ada data kelas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
