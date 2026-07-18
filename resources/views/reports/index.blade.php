<x-app-layout>
    <x-slot name="title">Laporan Absensi - AbsensiKu</x-slot>
    <x-slot name="breadcrumb">Laporan</x-slot>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan Absensi</h1>
            <p class="mt-1 text-sm text-gray-500">{{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</p>
        </div>
        <a href="{{ route('reports.export', array_merge(request()->only('bulan', 'employee_id', 'department_id', 'status'))) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-green-600 rounded-lg text-sm font-semibold text-white hover:bg-green-700 transition-colors shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
            Export CSV
        </a>
    </div>

    {{-- Filters --}}
    <div class="mb-6">
        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div>
                <input type="month" name="bulan" value="{{ $bulan }}" class="text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0071C2] focus:border-[#0071C2] outline-none">
            </div>
            <select name="department_id" class="text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0071C2] focus:border-[#0071C2] outline-none">
                <option value="">Semua Departemen</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->nama }}</option>
                @endforeach
            </select>
            <select name="employee_id" class="text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0071C2] focus:border-[#0071C2] outline-none">
                <option value="">Semua Karyawan</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->nama }}</option>
                @endforeach
            </select>
            <select name="status" class="text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0071C2] focus:border-[#0071C2] outline-none">
                <option value="">Semua Status</option>
                <option value="Hadir" {{ request('status') === 'Hadir' ? 'selected' : '' }}>Hadir</option>
                <option value="Terlambat" {{ request('status') === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                <option value="Izin" {{ request('status') === 'Izin' ? 'selected' : '' }}>Izin</option>
                <option value="Sakit" {{ request('status') === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                <option value="Alpha" {{ request('status') === 'Alpha' ? 'selected' : '' }}>Alpha</option>
            </select>
            <button type="submit" class="px-4 py-2.5 text-sm font-medium text-white bg-[#003580] rounded-lg hover:bg-[#00224F] transition-colors">Filter</button>
        </form>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl ring-1 ring-gray-900/5 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Hadir</p>
            <p class="mt-1 text-2xl font-bold text-green-600">{{ $totalHadir }}</p>
        </div>
        <div class="bg-white rounded-xl ring-1 ring-gray-900/5 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Terlambat</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ $totalTerlambat }}</p>
        </div>
        <div class="bg-white rounded-xl ring-1 ring-gray-900/5 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Izin</p>
            <p class="mt-1 text-2xl font-bold text-blue-600">{{ $totalIzin }}</p>
        </div>
        <div class="bg-white rounded-xl ring-1 ring-gray-900/5 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Sakit</p>
            <p class="mt-1 text-2xl font-bold text-purple-600">{{ $totalSakit }}</p>
        </div>
        <div class="bg-white rounded-xl ring-1 ring-gray-900/5 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Alpha</p>
            <p class="mt-1 text-2xl font-bold text-red-600">{{ $totalAlpha }}</p>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl ring-1 ring-gray-900/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">NIK</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Departemen</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam Masuk</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam Keluar</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @php
                        $statusColors = [
                            'Hadir' => 'bg-green-50 text-green-700 ring-green-600/20',
                            'Terlambat' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                            'Izin' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                            'Sakit' => 'bg-purple-50 text-purple-700 ring-purple-600/20',
                            'Alpha' => 'bg-red-50 text-red-700 ring-red-600/20',
                        ];
                    @endphp
                    @forelse($attendances as $index => $att)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-5 py-3 text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-5 py-3 text-gray-900">{{ $att->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-3 text-gray-500 font-mono text-xs">{{ $att->employee->nik }}</td>
                            <td class="px-5 py-3 font-medium text-gray-900">{{ $att->employee->nama }}</td>
                            <td class="px-5 py-3 text-gray-500">{{ $att->employee->department->nama }}</td>
                            <td class="px-5 py-3 text-gray-500 font-mono text-xs">{{ $att->jam_masuk ?? '-' }}</td>
                            <td class="px-5 py-3 text-gray-500 font-mono text-xs">{{ $att->jam_keluar ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $statusColors[$att->status] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20' }}">
                                    {{ $att->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-gray-500 text-xs">{{ $att->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center">
                                <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                                <p class="text-sm text-gray-500">Tidak ada data absensi untuk periode ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
