<x-app-layout>
    <x-slot name="title">Kelola Absensi - AbsensiKu</x-slot>
    <x-slot name="breadcrumb">Kelola Absensi</x-slot>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Absensi</h1>
            <p class="mt-1 text-sm text-gray-500">Lihat dan kelola data absensi karyawan.</p>
        </div>
        <button type="button" onclick="document.getElementById('addModal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0071C2] rounded-lg text-sm font-semibold text-white hover:bg-[#005999] transition-colors shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Tambah Absensi
        </button>
    </div>

    {{-- Filters --}}
    <div class="mb-4">
        <form method="GET" action="{{ route('attendances.admin') }}" class="flex flex-col sm:flex-row gap-3">
            <div>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#0071C2] focus:border-[#0071C2] outline-none">
            </div>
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

    {{-- Table --}}
    <div class="bg-white rounded-xl ring-1 ring-gray-900/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Karyawan</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Departemen</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Masuk</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Keluar</th>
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
                            <td class="px-5 py-3 text-gray-500">{{ $attendances->firstItem() + $index }}</td>
                            <td class="px-5 py-3 text-gray-900">{{ $att->tanggal->translatedFormat('d M Y') }}</td>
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
                            <td colspan="8" class="px-5 py-12 text-center">
                                <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                <p class="text-sm text-gray-500">Tidak ada data absensi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($attendances->hasPages())
            <div class="px-5 py-3 border-t border-gray-100">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>

    {{-- Add Modal --}}
    <div id="addModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-900/50 transition-opacity" onclick="document.getElementById('addModal').classList.add('hidden')"></div>
            <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Tambah Absensi</h3>
                    <button onclick="document.getElementById('addModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('attendances.store') }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-1">Karyawan <span class="text-red-500">*</span></label>
                            <select id="employee_id" name="employee_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm" required>
                                <option value="">Pilih Karyawan</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                            <input type="date" id="tanggal" name="tanggal" value="{{ $today }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm" required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="jam_masuk" class="block text-sm font-medium text-gray-700 mb-1">Jam Masuk</label>
                                <input type="time" id="jam_masuk" name="jam_masuk" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm">
                            </div>
                            <div>
                                <label for="jam_keluar" class="block text-sm font-medium text-gray-700 mb-1">Jam Keluar</label>
                                <input type="time" id="jam_keluar" name="jam_keluar" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm">
                            </div>
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                            <select id="status" name="status" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm" required>
                                <option value="Hadir">Hadir</option>
                                <option value="Terlambat">Terlambat</option>
                                <option value="Izin">Izin</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Alpha">Alpha</option>
                            </select>
                        </div>
                        <div>
                            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                            <input type="text" id="keterangan" name="keterangan" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm">
                        </div>
                    </div>
                    <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
                        <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Batal</button>
                        <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0071C2] rounded-lg hover:bg-[#005999] transition-colors">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
