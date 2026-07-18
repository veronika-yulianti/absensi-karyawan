<x-app-layout>
    <x-slot name="title">Dashboard - AbsensiKu</x-slot>

    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500">Ringkasan data kehadiran karyawan hari ini.</p>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">

        {{-- Total Karyawan --}}
        <div class="bg-white rounded-xl p-5 ring-1 ring-gray-900/5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Karyawan</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_employees'] }}</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-[#003580]/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#003580]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                </div>
            </div>
        </div>

        {{-- Total Departemen --}}
        <div class="bg-white rounded-xl p-5 ring-1 ring-gray-900/5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Departemen</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_departments'] }}</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-[#0071C2]/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#0071C2]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                </div>
            </div>
        </div>

        {{-- Total Jabatan --}}
        <div class="bg-white rounded-xl p-5 ring-1 ring-gray-900/5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Jabatan</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_positions'] }}</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                </div>
            </div>
        </div>

        {{-- Hadir Hari Ini --}}
        <div class="bg-white rounded-xl p-5 ring-1 ring-gray-900/5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Hadir Hari Ini</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['today_present'] }}</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-emerald-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </div>
            </div>
        </div>

        {{-- Terlambat Hari Ini --}}
        <div class="bg-white rounded-xl p-5 ring-1 ring-gray-900/5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Terlambat Hari Ini</p>
                    <p class="text-2xl font-bold text-amber-500 mt-1">{{ $stats['today_late'] }}</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </div>
            </div>
        </div>

        {{-- Tidak Hadir Hari Ini --}}
        <div class="bg-white rounded-xl p-5 ring-1 ring-gray-900/5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Tidak Hadir Hari Ini</p>
                    <p class="text-2xl font-bold text-red-500 mt-1">{{ $stats['today_absent'] }}</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-red-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Today's Attendance Table (2 cols) --}}
        <div class="lg:col-span-2 bg-white rounded-xl ring-1 ring-gray-900/5 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-900">Absensi Hari Ini</h2>
                <a href="{{ route('attendances.index') }}" class="text-xs font-medium text-[#0071C2] hover:text-[#005999]">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Karyawan</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam Masuk</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam Keluar</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($todayAttendances as $attendance)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-[#003580]/10 flex items-center justify-center text-[#003580] text-xs font-semibold shrink-0">
                                            {{ substr($attendance->employee->nama, 0, 2) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-medium text-gray-900 truncate">{{ $attendance->employee->nama }}</p>
                                            <p class="text-xs text-gray-500 truncate">{{ $attendance->employee->nik }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-gray-600">{{ $attendance->jam_masuk ?? '-' }}</td>
                                <td class="px-5 py-3 text-gray-600">{{ $attendance->jam_keluar ?? '-' }}</td>
                                <td class="px-5 py-3">
                                    @if($attendance->status === 'Hadir')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">Hadir</span>
                                    @elseif($attendance->status === 'Terlambat')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700">Terlambat</span>
                                    @elseif($attendance->status === 'Izin')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">Izin</span>
                                    @elseif($attendance->status === 'Sakit')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-50 text-purple-700">Sakit</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700">Alpha</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center">
                                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                    <p class="text-sm text-gray-500">Belum ada data absensi hari ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="space-y-6">

            {{-- Weekly Chart --}}
            <div class="bg-white rounded-xl ring-1 ring-gray-900/5 p-5">
                <h2 class="text-sm font-semibold text-gray-900 mb-4">Kehadiran Mingguan</h2>
                <div class="space-y-3">
                    @foreach($weeklyAttendance as $day => $count)
                        @php
                            $maxCount = max($weeklyAttendance->values()->toArray());
                            $percentage = $maxCount > 0 ? ($count / $maxCount) * 100 : 0;
                        @endphp
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-medium text-gray-500 w-10 shrink-0">{{ \Carbon\Carbon::parse($day)->locale('id')->isoFormat('ddd') }}</span>
                            <div class="flex-1 h-5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-[#0071C2] rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="text-xs font-semibold text-gray-700 w-6 text-right">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- New Employees --}}
            <div class="bg-white rounded-xl ring-1 ring-gray-900/5 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="text-sm font-semibold text-gray-900">Karyawan Terbaru</h2>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse($recentEmployees as $employee)
                        <div class="px-5 py-3 flex items-center gap-3 hover:bg-gray-50/50 transition-colors">
                            <div class="w-9 h-9 rounded-full bg-[#003580]/10 flex items-center justify-center text-[#003580] text-xs font-semibold shrink-0">
                                {{ substr($employee->nama, 0, 2) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $employee->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $employee->position->nama }} &middot; {{ $employee->department->nama }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center">
                            <p class="text-sm text-gray-500">Belum ada data karyawan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
