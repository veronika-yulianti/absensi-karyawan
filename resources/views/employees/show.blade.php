<x-app-layout>
    <x-slot name="title">{{ $employee->nama }} - AbsensiKu</x-slot>
    <x-slot name="breadcrumb">{{ $employee->nama }}</x-slot>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            @if($employee->foto)
                <img src="{{ Storage::url($employee->foto) }}" alt="{{ $employee->nama }}" class="w-16 h-16 rounded-full object-cover">
            @else
                <div class="w-16 h-16 rounded-full bg-[#003580]/10 flex items-center justify-center text-[#003580] text-xl font-bold">
                    {{ substr($employee->nama, 0, 2) }}
                </div>
            @endif
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $employee->nama }}</h1>
                <p class="mt-0.5 text-sm text-gray-500">{{ $employee->nik }} &middot; {{ $employee->position->nama }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('employees.edit', $employee) }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" /></svg>
                Edit
            </a>
            <a href="{{ route('employees.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Kembali</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Info Card --}}
        <div class="bg-white rounded-xl ring-1 ring-gray-900/5 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-900">Informasi Karyawan</h2>
            </div>
            <div class="p-5 space-y-4 text-sm">
                <div>
                    <p class="text-gray-400 text-xs mb-0.5">NIK</p>
                    <p class="font-mono text-gray-900">{{ $employee->nik }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs mb-0.5">Nama Lengkap</p>
                    <p class="text-gray-900">{{ $employee->nama }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs mb-0.5">Jenis Kelamin</p>
                    <p class="text-gray-900">{{ $employee->jenis_kelamin }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs mb-0.5">Tanggal Lahir</p>
                    <p class="text-gray-900">{{ $employee->tanggal_lahir->translatedFormat('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs mb-0.5">Email</p>
                    <p class="text-gray-900">{{ $employee->email }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs mb-0.5">No. Telepon</p>
                    <p class="text-gray-900">{{ $employee->telepon ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs mb-0.5">Departemen</p>
                    <p class="text-gray-900">{{ $employee->department->nama }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs mb-0.5">Jabatan</p>
                    <p class="text-gray-900">{{ $employee->position->nama }}</p>
                </div>
                @if($employee->alamat)
                    <div>
                        <p class="text-gray-400 text-xs mb-0.5">Alamat</p>
                        <p class="text-gray-900">{{ $employee->alamat }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Recent Attendance --}}
        <div class="lg:col-span-2 bg-white rounded-xl ring-1 ring-gray-900/5 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-900">Riwayat Absensi (10 Terakhir)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/50">
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam Masuk</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam Keluar</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($employee->attendances as $att)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-5 py-3 text-gray-900">{{ $att->tanggal->translatedFormat('d M Y') }}</td>
                                <td class="px-5 py-3 text-gray-500 font-mono text-xs">{{ $att->jam_masuk ?? '-' }}</td>
                                <td class="px-5 py-3 text-gray-500 font-mono text-xs">{{ $att->jam_keluar ?? '-' }}</td>
                                <td class="px-5 py-3">
                                    @php
                                        $statusColors = [
                                            'hadir' => 'bg-green-50 text-green-700 ring-green-600/20',
                                            'terlambat' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                            'izin' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                            'sakit' => 'bg-purple-50 text-purple-700 ring-purple-600/20',
                                            'alpha' => 'bg-red-50 text-red-700 ring-red-600/20',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $statusColors[$att->status] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20' }}">
                                        {{ ucfirst($att->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-gray-500">{{ $att->keterangan ?? '-' }}</td>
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
    </div>
</x-app-layout>
