<x-app-layout>
    <x-slot name="title">{{ $position->nama }} - AbsensiKu</x-slot>
    <x-slot name="breadcrumb">{{ $position->nama }}</x-slot>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $position->nama }}</h1>
            <p class="mt-1 text-sm text-gray-500">{{ $position->deskripsi ?? 'Tidak ada deskripsi' }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('positions.edit', $position) }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" /></svg>
                Edit
            </a>
            <a href="{{ route('positions.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Kembali</a>
        </div>
    </div>

    <div class="bg-white rounded-xl ring-1 ring-gray-900/5 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-900">Karyawan dengan Jabatan Ini ({{ $position->employees_count }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">NIK</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Departemen</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($position->employees as $employee)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-5 py-3 text-gray-500 font-mono text-xs">{{ $employee->nik }}</td>
                            <td class="px-5 py-3 font-medium text-gray-900">{{ $employee->nama }}</td>
                            <td class="px-5 py-3 text-gray-500">{{ $employee->department->nama }}</td>
                            <td class="px-5 py-3 text-gray-500">{{ $employee->email }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-sm text-gray-500">Belum ada karyawan dengan jabatan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
