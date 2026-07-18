<x-app-layout>
    <x-slot name="title">Edit Karyawan - AbsensiKu</x-slot>
    <x-slot name="breadcrumb">Edit Karyawan</x-slot>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Karyawan</h1>
        <p class="mt-1 text-sm text-gray-500">Perbarui data karyawan "{{ $employee->nama }}".</p>
    </div>

    <div class="bg-white rounded-xl ring-1 ring-gray-900/5 p-6">
        <form method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Photo Upload --}}
                <div class="lg:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Profil</label>
                    <div class="flex flex-col items-center gap-4">
                        <div id="photoPreview" class="w-32 h-32 rounded-full overflow-hidden bg-gray-100 border-2 border-dashed border-gray-300 flex items-center justify-center">
                            @if($employee->foto)
                                <img src="{{ Storage::url($employee->foto) }}" class="w-32 h-32 object-cover">
                            @else
                                <svg class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0" /></svg>
                            @endif
                        </div>
                        <div class="text-center">
                            <label for="foto" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" /></svg>
                                Ganti Foto
                            </label>
                            <input type="file" id="foto" name="foto" accept="image/*" class="hidden" onchange="previewPhoto(event)">
                            <p class="mt-1 text-xs text-gray-400">JPG/PNG, maks 2MB</p>
                        </div>
                        @error('foto') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Form Fields --}}
                <div class="lg:col-span-2 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK <span class="text-red-500">*</span></label>
                            <input type="text" id="nik" name="nik" value="{{ old('nik', $employee->nik) }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm" required>
                            @error('nik') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $employee->nama) }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm" required>
                            @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $employee->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $employee->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $employee->tanggal_lahir->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm" required>
                            @error('tanggal_lahir') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm" required>
                            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="telepon" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                            <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $employee->telepon) }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm">
                            @error('telepon') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1">Departemen <span class="text-red-500">*</span></label>
                            <select id="department_id" name="department_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm" required>
                                <option value="">Pilih Departemen</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->nama }}</option>
                                @endforeach
                            </select>
                            @error('department_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="position_id" class="block text-sm font-medium text-gray-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
                            <select id="position_id" name="position_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm" required>
                                <option value="">Pilih Jabatan</option>
                                @foreach($positions as $pos)
                                    <option value="{{ $pos->id }}" {{ old('position_id', $employee->position_id) == $pos->id ? 'selected' : '' }}>{{ $pos->nama }}</option>
                                @endforeach
                            </select>
                            @error('position_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="2" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0071C2] focus:ring-2 focus:ring-[#0071C2] outline-none text-sm">{{ old('alamat', $employee->alamat) }}</textarea>
                        @error('alamat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('employees.index') }}" class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Batal</a>
                <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0071C2] rounded-lg hover:bg-[#005999] transition-colors">Perbarui</button>
            </div>
        </form>
    </div>

    <script>
        function previewPhoto(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const preview = document.getElementById('photoPreview');
                preview.innerHTML = '<img src="' + reader.result + '" class="w-32 h-32 rounded-full object-cover">';
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</x-app-layout>
