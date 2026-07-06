<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="bi bi-pencil-square mr-2"></i>Edit Anggota: {{ $anggota->nama }}
        </h2>
    </x-slot>

    {{-- CSS Flatpickr + Override ukuran SVG Tailwind bawaan langsung di dalam halaman --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .flatpickr-calendar svg {
            width: 14px !important;
            height: 14px !important;
            display: inline-block !important;
        }
    </style>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="bg-yellow-500 px-6 py-4">
                    <h4 class="text-white font-semibold flex items-center text-lg">
                        <i class="bi bi-pencil-square mr-2"></i>
                        Form Edit Anggota
                    </h4>
                </div>
                
                <div class="p-6 text-gray-900">
                    <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        {{-- Row 1: Kode Anggota & Nama --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            {{-- Kode Anggota --}}
                            <div class="md:col-span-1">
                                <label for="kode_anggota" class="block text-sm font-medium text-gray-700">
                                    Kode Anggota <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="kode_anggota"
                                       name="kode_anggota" 
                                       class="mt-1 block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('kode_anggota') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-yellow-500 focus:ring-yellow-500' }}" 
                                       value="{{ old('kode_anggota', $anggota->kode_anggota) }}">
                                @error('kode_anggota')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            {{-- Nama --}}
                            <div class="md:col-span-2">
                                <label for="nama" class="block text-sm font-medium text-gray-700">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="nama" 
                                       id="nama" 
                                       class="mt-1 block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('nama') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-yellow-500 focus:ring-yellow-500' }}"
                                       value="{{ old('nama', $anggota->nama) }}">
                                @error('nama')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        {{-- Row 2: Email & Telepon --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            {{-- Email --}}
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       class="mt-1 block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('email') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-yellow-500 focus:ring-yellow-500' }}"
                                       value="{{ old('email', $anggota->email) }}">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            {{-- Telepon --}}
                            <div>
                                <label for="telepon" class="block text-sm font-medium text-gray-700">
                                    Nomor Telepon <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="telepon" 
                                       id="telepon" 
                                       class="mt-1 block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('telepon') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-yellow-500 focus:ring-yellow-500' }}"
                                       value="{{ old('telepon', $anggota->telepon) }}">
                                @error('telepon')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        {{-- Alamat --}}
                        <div class="mb-6">
                            <label for="alamat" class="block text-sm font-medium text-gray-700">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea name="alamat" 
                                      id="alamat" 
                                      rows="3" 
                                      class="mt-1 block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('alamat') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-yellow-500 focus:ring-yellow-500' }}">{{ old('alamat', $anggota->alamat) }}</textarea>
                            @error('alamat')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        {{-- Row 3: Tanggal Lahir, JK, Pekerjaan --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            {{-- Tanggal Lahir (Gunakan type text untuk Flatpickr) --}}
                            <div>
                                <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700">
                                    Tanggal Lahir <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="tanggal_lahir" 
                                       id="tanggal_lahir" 
                                       class="mt-1 block w-full rounded-md shadow-sm sm:text-sm bg-white {{ $errors->has('tanggal_lahir') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-yellow-500 focus:ring-yellow-500' }}"
                                       value="{{ old('tanggal_lahir', $anggota->tanggal_lahir?->format('Y-m-d')) }}">
                                @error('tanggal_lahir')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            {{-- Jenis Kelamin --}}
                            <div>
                                <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700">
                                    Jenis Kelamin <span class="text-red-500">*</span>
                                </label>
                                <select name="jenis_kelamin" 
                                        id="jenis_kelamin" 
                                        class="mt-1 block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('jenis_kelamin') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-yellow-500 focus:ring-yellow-500' }}">
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    @foreach(['Laki-laki', 'Perempuan'] as $jk)
                                        <option value="{{ $jk }}" {{ old('jenis_kelamin', $anggota->jenis_kelamin) == $jk ? 'selected' : '' }}>
                                            {{ $jk }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jenis_kelamin')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            {{-- Pekerjaan --}}
                            <div>
                                <label for="pekerjaan" class="block text-sm font-medium text-gray-700">Pekerjaan</label>
                                <input type="text" 
                                       name="pekerjaan" 
                                       id="pekerjaan" 
                                       class="mt-1 block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('pekerjaan') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-yellow-500 focus:ring-yellow-500' }}"
                                       value="{{ old('pekerjaan', $anggota->pekerjaan) }}">
                                @error('pekerjaan')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        {{-- Row 4: Tanggal Daftar & Status --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            {{-- Tanggal Daftar (Gunakan type text untuk Flatpickr) --}}
                            <div>
                                <label for="tanggal_daftar" class="block text-sm font-medium text-gray-700">
                                    Tanggal Pendaftaran <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="tanggal_daftar" 
                                       id="tanggal_daftar" 
                                       class="mt-1 block w-full rounded-md shadow-sm sm:text-sm bg-white {{ $errors->has('tanggal_daftar') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-yellow-500 focus:ring-yellow-500' }}"
                                       value="{{ old('tanggal_daftar', $anggota->tanggal_daftar?->format('Y-m-d')) }}">
                                @error('tanggal_daftar')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            {{-- Status --}}
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select name="status" 
                                        id="status" 
                                        class="mt-1 block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('status') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-yellow-500 focus:ring-yellow-500' }}">
                                    @foreach(['Aktif', 'Nonaktif'] as $st)
                                        <option value="{{ $st }}" {{ old('status', $anggota->status) == $st ? 'selected' : '' }}>
                                            {{ $st }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <hr class="my-6 border-gray-200">
                        
                        {{-- Buttons --}}
                        <div class="flex items-center justify-between">
                            <a href="{{ route('anggota.show', $anggota->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 focus:bg-gray-600 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="bi bi-arrow-left mr-2"></i> Kembali
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 focus:bg-yellow-600 active:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="bi bi-save mr-2"></i> Update Anggota
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Info Update Card --}}
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-md shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-info-circle text-blue-500 text-lg"></i>
                    </div>
                    <div class="ml-3 text-sm text-blue-700">
                        <p class="font-bold mb-1">Informasi:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Anggota terdaftar: {{ $anggota->created_at->format('d M Y H:i') }}</li>
                            <li>Terakhir diupdate: {{ $anggota->updated_at->format('d M Y H:i') }}</li>
                            <li>Lama menjadi anggota: {{ $anggota->lama_anggota }} hari ({{ round($anggota->lama_anggota / 365, 1) }} tahun)</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Script JavaScript Flatpickr --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Flatpickr
            flatpickr("#tanggal_lahir", {
                dateFormat: "Y-m-d",
                maxDate: "today",
                locale: "id",
                altInput: true,
                altFormat: "d F Y",
            });
            
            flatpickr("#tanggal_daftar", {
                dateFormat: "Y-m-d",
                maxDate: "today",
                locale: "id",
                altInput: true,
                altFormat: "d F Y",
            });
        });
    </script>
</x-app-layout>