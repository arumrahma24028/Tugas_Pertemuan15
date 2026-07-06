<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Buku') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold flex items-center gap-2">
                        <i class="bi bi-plus-circle"></i>
                        Tambah Buku Baru
                    </h3>
                </div>

                <div class="p-6">

                    <form action="{{ route('buku.store') }}" method="POST">
                        @csrf

                        {{-- Baris 1 --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                            {{-- Kode Buku --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Kode Buku <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="kode_buku"
                                    value="{{ old('kode_buku') }}"
                                    placeholder="BK-PROG-001"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                @error('kode_buku')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Judul --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Judul Buku <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="judul"
                                    value="{{ old('judul') }}"
                                    placeholder="Masukkan judul buku"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                @error('judul')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Baris 2 --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-5">

                            {{-- Kategori --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Kategori <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="kategori"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                    <option value="">-- Pilih Kategori --</option>

                                    @foreach([
                                        'Programming',
                                        'Database',
                                        'Web Design',
                                        'Networking',
                                        'Data Science'
                                    ] as $kategori)

                                        <option value="{{ $kategori }}"
                                            {{ old('kategori') == $kategori ? 'selected' : '' }}>
                                            {{ $kategori }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('kategori')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Pengarang --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Pengarang <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="pengarang"
                                    value="{{ old('pengarang') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                @error('pengarang')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Penerbit --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Penerbit <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="penerbit"
                                    value="{{ old('penerbit') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                @error('penerbit')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Baris 3 --}}
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mt-5">

                            {{-- Tahun --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Tahun Terbit
                                </label>

                                <input
                                    type="number"
                                    name="tahun_terbit"
                                    value="{{ old('tahun_terbit', date('Y')) }}"
                                    min="1900"
                                    max="{{ date('Y') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                @error('tahun_terbit')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- ISBN --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    ISBN
                                </label>

                                <input
                                    type="text"
                                    name="isbn"
                                    value="{{ old('isbn') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                @error('isbn')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Bahasa --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Bahasa
                                </label>

                                <select
                                    name="bahasa"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                    <option value="Indonesia"
                                        {{ old('bahasa','Indonesia') == 'Indonesia' ? 'selected' : '' }}>
                                        Indonesia
                                    </option>

                                    <option value="Inggris"
                                        {{ old('bahasa') == 'Inggris' ? 'selected' : '' }}>
                                        Inggris
                                    </option>

                                </select>

                                @error('bahasa')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Harga --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Harga
                                </label>

                                <input
                                    id="harga"
                                    type="number"
                                    name="harga"
                                    value="{{ old('harga',0) }}"
                                    min="0"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                @error('harga')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Stok --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Stok
                                </label>

                                <input
                                    type="number"
                                    name="stok"
                                    value="{{ old('stok',0) }}"
                                    min="0"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                @error('stok')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Deskripsi --}}
                        <div class="mt-5">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Deskripsi
                            </label>

                            <textarea
                                name="deskripsi"
                                rows="4"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('deskripsi') }}</textarea>

                            @error('deskripsi')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tombol --}}
                        <div class="flex justify-between mt-8">

                            <a href="{{ route('buku.index') }}"
                               class="px-5 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                                Kembali
                            </a>

                            <button
                                type="submit"
                                id="submitBtn"
                                class="px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Simpan Buku
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

    <script>
        document.getElementById('harga').addEventListener('blur', function () {
            this.value = this.value.replace(/\D/g, '');
        });

        document.querySelector('form').addEventListener('submit', function () {
            let btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = "Menyimpan...";
        });
    </script>

</x-app-layout>