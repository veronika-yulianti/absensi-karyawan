<x-app-layout>
    <x-slot name="title">Absensi Hari Ini - AbsensiKu</x-slot>
    <x-slot name="breadcrumb">Absensi</x-slot>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Absensi Hari Ini</h1>
        <p class="mt-1 text-sm text-gray-500">{{ $today->translatedFormat('l, d F Y') }}</p>
    </div>

    @if($employee)
        {{-- Check In / Out Card --}}
        <div class="bg-white rounded-xl ring-1 ring-gray-900/5 p-6 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div class="flex items-center gap-4">
                    @if($employee->foto)
                        <img src="{{ Storage::url($employee->foto) }}" alt="{{ $employee->nama }}" class="w-14 h-14 rounded-full object-cover">
                    @else
                        <div class="w-14 h-14 rounded-full bg-[#003580]/10 flex items-center justify-center text-[#003580] text-lg font-bold">
                            {{ substr($employee->nama, 0, 2) }}
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold text-gray-900">{{ $employee->nama }}</p>
                        <p class="text-sm text-gray-500">{{ $employee->nik }} &middot; {{ $employee->position->nama }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if(! $todayAttendance)
                        <form method="POST" action="{{ route('attendances.check-in') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 rounded-lg text-sm font-semibold text-white hover:bg-green-700 transition-colors">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0" /></svg>
                                Check In
                            </button>
                        </form>
                    @elseif(! $todayAttendance->jam_keluar)
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Masuk: <span class="font-mono font-medium text-gray-900">{{ $todayAttendance->jam_masuk }}</span></p>
                        </div>
                        <form method="POST" action="{{ route('attendances.check-out') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-red-600 rounded-lg text-sm font-semibold text-white hover:bg-red-700 transition-colors">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15" /></svg>
                                Check Out
                            </button>
                        </form>
                    @else
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Masuk: <span class="font-mono font-medium text-gray-900">{{ $todayAttendance->jam_masuk }}</span></p>
                            <p class="text-sm text-gray-500">Keluar: <span class="font-mono font-medium text-gray-900">{{ $todayAttendance->jam_keluar }}</span></p>
                        </div>
                        @php
                            $masuk = \Carbon\Carbon::parse($todayAttendance->jam_masuk);
                            $keluar = \Carbon\Carbon::parse($todayAttendance->jam_keluar);
                            $durasi = $masuk->diff($keluar);
                        @endphp
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium bg-gray-100 text-gray-700">
                            {{ $durasi->hours }}j {{ $durasi->minutes }}m
                        </span>
                    @endif
                </div>
            </div>

            {{-- Status badge for today --}}
            @if($todayAttendance)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    @php
                        $statusConfig = [
                            'Hadir' => 'bg-green-50 text-green-700 ring-green-600/20',
                            'Terlambat' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                            'Izin' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                            'Sakit' => 'bg-purple-50 text-purple-700 ring-purple-600/20',
                            'Alpha' => 'bg-red-50 text-red-700 ring-red-600/20',
                        ];
                    @endphp
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-500">Status hari ini:</span>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $statusConfig[$todayAttendance->status] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20' }}">
                            {{ $todayAttendance->status }}
                        </span>
                        @if($todayAttendance->keterangan)
                            <span class="text-xs text-gray-400">&middot; {{ $todayAttendance->keterangan }}</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- Recent History --}}
        <div class="bg-white rounded-xl ring-1 ring-gray-900/5 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-900">Riwayat Absensi</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/50">
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam Masuk</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam Keluar</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Durasi</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recentAttendances as $att)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-5 py-3 text-gray-900">{{ $att->tanggal->translatedFormat('d M Y') }}</td>
                                <td class="px-5 py-3 text-gray-500 font-mono text-xs">{{ $att->jam_masuk ?? '-' }}</td>
                                <td class="px-5 py-3 text-gray-500 font-mono text-xs">{{ $att->jam_keluar ?? '-' }}</td>
                                <td class="px-5 py-3 text-gray-500 text-xs">
                                    @if($att->jam_masuk && $att->jam_keluar)
                                        @php
                                            $m = \Carbon\Carbon::parse($att->jam_masuk);
                                            $k = \Carbon\Carbon::parse($att->jam_keluar);
                                            $d = $m->diff($k);
                                        @endphp
                                        {{ $d->hours }}j {{ $d->minutes }}m
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $statusConfig[$att->status] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20' }}">
                                        {{ $att->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500">Belum ada riwayat absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl ring-1 ring-gray-900/5 p-8 text-center">
            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0" /></svg>
            <p class="text-sm text-gray-500">Data karyawan tidak ditemukan untuk akun Anda.</p>
        </div>
    @endif
</x-app-layout>
