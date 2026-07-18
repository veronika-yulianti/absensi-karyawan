<x-app-layout>
    <x-slot name="title">Edit Departemen - AbsensiKu</x-slot>
    <x-slot name="breadcrumb">Edit Departemen</x-slot>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Departemen</h1>
        <p class="mt-1 text-sm text-gray-500">Perbarui data departemen "{{ $department->nama }}".</p>
    </div>

    <div class="bg-white rounded-xl ring-1 ring-gray-900/5 p-6 max-w-xl">
        <form method="POST" action="{{ route('departments.update', $department) }}">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Departemen <span class="text-red-500">*</span></label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $department->nama) }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm" required>
                    @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm">{{ old('deskripsi', $department->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6 pt-5 border-t border-gray-100">
                <a href="{{ route('departments.index') }}" class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Batal</a>
                <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0071C2] rounded-lg hover:bg-[#005999] transition-colors">Perbarui</button>
            </div>
        </form>
    </div>
</x-app-layout>
