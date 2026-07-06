<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Anggota Baru
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg overflow-hidden">

                <div class="bg-green-600 px-6 py-4">
                    <h4 class="text-white text-lg font-semibold flex items-center">
                        <i class="bi bi-person-plus mr-2"></i>
                        Tambah Anggota Baru
                    </h4>
                </div>

                <div class="p-6">

                    <form action="{{ route('anggota.store') }}" method="POST">
                        @csrf

                        {{-- Row 1 --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                            {{-- Kode Anggota --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Kode Anggota
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="kode_anggota"
                                    id="kode_anggota"
                                    readonly
                                    value="{{ old('kode_anggota',$kodeAnggota) }}"
                                    class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">

                                <p class="text-xs text-gray-500 mt-1">
                                    *Kode anggota digenerate otomatis oleh sistem.
                                </p>
                            </div>

                            {{-- Nama --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Nama Lengkap
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="nama"
                                    id="nama"
                                    value="{{ old('nama') }}"
                                    placeholder="Nama lengkap anggota"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 @error('nama') border-red-500 @enderror">

                                @error('nama')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Row 2 --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                            {{-- Email --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Email
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email') }}"
                                    placeholder="email@example.com"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 @error('email') border-red-500 @enderror">

                                @error('email')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Telepon --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Nomor Telepon
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="telepon"
                                    id="telepon"
                                    value="{{ old('telepon') }}"
                                    placeholder="081234567890"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 @error('telepon') border-red-500 @enderror">

                                @error('telepon')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror

                                <p class="text-xs text-gray-500 mt-1">
                                    Format: 08xxxxxxxxxx atau +628xxxxxxxxxx
                                </p>
                            </div>

                        </div>

                        {{-- Alamat --}}
                        <div class="mb-6">

                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Alamat Lengkap
                                <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                name="alamat"
                                id="alamat"
                                rows="3"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 @error('alamat') border-red-500 @enderror"
                                placeholder="Alamat lengkap dengan kota dan kode pos">{{ old('alamat') }}</textarea>

                            @error('alamat')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- Row 3 --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                            {{-- Tanggal Lahir --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Tanggal Lahir
                                </label>

                                <input
                                    type="date"
                                    name="tanggal_lahir"
                                    id="tanggal_lahir"
                                    value="{{ old('tanggal_lahir') }}"
                                    max="{{ date('Y-m-d') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 @error('tanggal_lahir') border-red-500 @enderror">

                                @error('tanggal_lahir')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror

                            </div>

                            {{-- Jenis Kelamin --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Jenis Kelamin
                                </label>

                                <select
                                    name="jenis_kelamin"
                                    id="jenis_kelamin"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 @error('jenis_kelamin') border-red-500 @enderror">

                                    <option value="">-- Pilih --</option>

                                    <option value="Laki-laki" @selected(old('jenis_kelamin')=='Laki-laki')>
                                        Laki-laki
                                    </option>

                                    <option value="Perempuan" @selected(old('jenis_kelamin')=='Perempuan')>
                                        Perempuan
                                    </option>

                                </select>

                                @error('jenis_kelamin')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror

                            </div>

                            {{-- Pekerjaan --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Pekerjaan
                                </label>

                                <input
                                    type="text"
                                    name="pekerjaan"
                                    id="pekerjaan"
                                    value="{{ old('pekerjaan') }}"
                                    placeholder="Mahasiswa, Pegawai..."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">

                            </div>

                        </div>

                        {{-- Row 4 --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                            {{-- Tanggal Daftar --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Tanggal Pendaftaran
                                </label>

                                <input
                                    type="date"
                                    name="tanggal_daftar"
                                    id="tanggal_daftar"
                                    value="{{ old('tanggal_daftar',date('Y-m-d')) }}"
                                    max="{{ date('Y-m-d') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm">

                            </div>

                            {{-- Status --}}
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    class="w-full rounded-md border-gray-300 shadow-sm">

                                    <option value="Aktif" @selected(old('status','Aktif')=='Aktif')>
                                        Aktif
                                    </option>

                                    <option value="Nonaktif" @selected(old('status')=='Nonaktif')>
                                        Nonaktif
                                    </option>

                                </select>

                            </div>

                        </div>

                        <hr class="my-6">

                        <div class="flex justify-between">

                            <a href="{{ route('anggota.index') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                                <i class="bi bi-arrow-left mr-2"></i>
                                Kembali
                            </a>

                            <button
                                type="submit"
                                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">

                                <i class="bi bi-save mr-2"></i>
                                Simpan Anggota

                            </button>

                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('telepon').addEventListener('input', function () {
                this.value = this.value.replace(/[^\d+]/g, '');
            });
        </script>
    @endpush

</x-app-layout>