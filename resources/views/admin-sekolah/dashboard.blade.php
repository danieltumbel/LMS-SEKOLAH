<x-adminSekolah-layout title="Dashboard Admin Sekolah" headerTitle="Dashboard">
    <div class="space-y-6">
        <!-- 4 Kartu Statistik Utama -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Total Guru -->
            <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm flex items-start gap-4">
                <div class="p-2.5 rounded-lg bg-blue-50 text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Total Guru</p>
                    <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ $totalGuru ?? 0 }}</p>
                    <p class="text-[11px] text-emerald-600 mt-1">+{{ $guruBaruBulanIni ?? 0 }} bulan ini</p>
                </div>
            </div>

            <!-- Total Siswa -->
            <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm flex items-start gap-4">
                <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Total Siswa</p>
                    <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ $totalSiswa ?? 0 }}</p>
                    <p class="text-[11px] text-emerald-600 mt-1">+{{ $siswaBaruBulanIni ?? 0 }} bulan ini</p>
                </div>
            </div>

            <!-- Total Kelas -->
            <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm flex items-start gap-4">
                <div class="p-2.5 rounded-lg bg-amber-50 text-amber-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Total Kelas</p>
                    <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ $totalKelas ?? 0 }}</p>
                    <p class="text-[11px] text-emerald-600 mt-1">+{{ $kelasBaruBulanIni ?? 0 }} bulan ini</p>
                </div>
            </div>

            <!-- Kehadiran Hari Ini -->
            <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm flex items-start gap-4">
                <div class="p-2.5 rounded-lg bg-purple-50 text-purple-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Kehadiran Hari Ini</p>
                    <p class="text-2xl font-bold text-gray-900 mt-0.5">-</p>
                    <p class="text-[11px] text-purple-600 mt-1">Belum ada data presensi</p>
                </div>
            </div>
        </div>

        <!-- Progres Kelas & Aktivitas Terbaru -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Tabel Progres Kelas -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-gray-900 mb-4">Progres Kelas</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-gray-400 border-b border-gray-100">
                                <th class="pb-3 font-medium">Kelas</th>
                                <th class="pb-3 font-medium">Kehadiran</th>
                                <th class="pb-3 font-medium">Progres Tugas</th>
                                <th class="pb-3 font-medium">Rata-rata Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($progresKelas ?? [] as $item)
                                <tr>
                                    <td class="py-3.5">
                                        <p class="font-semibold text-gray-800">{{ $item->name }}</p>
                                        <p class="text-[11px] text-gray-400">{{ $item->subject->name ?? '-' }}</p>
                                    </td>
                                    <td class="py-3.5 text-gray-400">-</td>
                                    <td class="py-3.5">
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-gray-700 w-8">{{ $item->progres_tugas ?? 0 }}%</span>
                                            <div class="w-24 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                                <div class="h-full bg-amber-400 rounded-full" style="width: {{ $item->progres_tugas ?? 0 }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 font-semibold text-gray-700">{{ $item->rata_rata_nilai ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-gray-400">Belum ada data kelas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Panel Aktivitas Terbaru -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-gray-900 mb-4">Aktivitas Terbaru</h3>
                <div class="space-y-4">
                    @forelse ($aktivitasTerbaru ?? [] as $userBaru)
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </span>
                                <span class="text-gray-700">Siswa baru terdaftar: <strong>{{ $userBaru->name }}</strong></span>
                            </div>
                            <span class="text-[11px] text-gray-400 shrink-0">{{ $userBaru->created_at->format('d M Y') }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 text-center py-6">Belum ada aktivitas terbaru.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-adminSekolah-layout>
