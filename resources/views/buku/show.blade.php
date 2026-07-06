<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $buku->judul }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <input type="hidden" id="success-message" value="{{ session('success') }}">
            @endif

            @if(session('error'))
                <input type="hidden" id="error-message" value="{{ session('error') }}">
            @endif
            
            {{-- Breadcrumb --}}
            <nav class="flex mb-6 text-sm text-gray-600" aria-label="breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="inline-flex items-center hover:text-blue-600">
                            Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <span class="mx-2 text-gray-400">/</span>
                            <a href="{{ route('buku.index') }}" class="hover:text-blue-600">Buku</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <span class="mx-2 text-gray-400">/</span>
                            <span class="text-gray-500 font-medium">{{ $buku->judul }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                
                {{-- Kolom Kiri (Detail Buku) --}}
                <div class="md:col-span-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        
                        {{-- Card Header --}}
                        <div class="bg-blue-600 px-6 py-4">
                            <h4 class="mb-0 text-white font-semibold text-lg flex items-center">
                                <i class="bi bi-book mr-2"></i> Detail Buku
                            </h4>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-6 text-gray-900">
                            {{-- Judul --}}
                            <h2 class="mb-4 text-2xl font-bold text-gray-800">{{ $buku->judul }}</h2>

                            {{-- Badge Kategori --}}
                            <div class="mb-6">
                                @php
                                    $badgeClass = $buku->kategori == 'Programming' ? 'bg-blue-100 text-blue-800' : 
                                                  ($buku->kategori == 'Database' ? 'bg-green-100 text-green-800' : 
                                                  ($buku->kategori == 'Web Design' ? 'bg-cyan-100 text-cyan-800' : 
                                                  ($buku->kategori == 'Networking' ? 'bg-yellow-100 text-yellow-800' : 
                                                  'bg-red-100 text-red-800')));
                                @endphp
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $badgeClass }}">
                                    <i class="bi bi-tag mr-1 mt-0.5"></i> {{ $buku->kategori }}
                                </span>
                            </div>

                            {{-- Informasi Detail --}}
                            <div class="overflow-x-auto mb-6">
                                <table class="w-full text-left text-sm text-gray-600">
                                    <tbody>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 w-1/3 font-semibold text-gray-800">
                                                <i class="bi bi-upc text-blue-600 mr-2"></i> Kode Buku
                                            </td>
                                            <td class="py-3">: {{ $buku->kode_buku }}</td>
                                        </tr>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-person text-blue-600 mr-2"></i> Pengarang
                                            </td>
                                            <td class="py-3">: {{ $buku->pengarang }}</td>
                                        </tr>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-building text-blue-600 mr-2"></i> Penerbit
                                            </td>
                                            <td class="py-3">: {{ $buku->penerbit }}</td>
                                        </tr>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-calendar text-blue-600 mr-2"></i> Tahun Terbit
                                            </td>
                                            <td class="py-3">: {{ $buku->tahun_terbit }}</td>
                                        </tr>
                                        
                                        @if ($buku->isbn)
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-hash text-blue-600 mr-2"></i> ISBN
                                            </td>
                                            <td class="py-3">: {{ $buku->isbn }}</td>
                                        </tr>
                                        @endif

                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-translate text-blue-600 mr-2"></i> Bahasa
                                            </td>
                                            <td class="py-3">: {{ $buku->bahasa }}</td>
                                        </tr>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-cash text-blue-600 mr-2"></i> Harga
                                            </td>
                                            <td class="py-3">
                                                : <span class="text-green-600 text-lg font-bold">{{ $buku->harga_format }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-boxes text-blue-600 mr-2"></i> Stok
                                            </td>
                                            <td class="py-3 flex items-center gap-2">
                                                <span>: <span class="font-bold">{{ $buku->stok }}</span> buku</span>
                                                @if ($buku->stok > 0)
                                                    <span class="px-2 py-0.5 text-xs bg-green-100 text-green-800 font-semibold rounded-full flex items-center">
                                                        <i class="bi bi-check-circle mr-1"></i> Tersedia
                                                    </span>
                                                @else
                                                    <span class="px-2 py-0.5 text-xs bg-red-100 text-red-800 font-semibold rounded-full flex items-center">
                                                        <i class="bi bi-x-circle mr-1"></i> Habis
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="border-t border-gray-200 pt-6 mb-6">
                                @if ($buku->deskripsi)
                                    <h5 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                                        <i class="bi bi-file-text text-blue-600 mr-2"></i> Deskripsi
                                    </h5>
                                    <p class="text-gray-600 text-justify leading-relaxed">
                                        {{ $buku->deskripsi }}
                                    </p>
                                @else
                                    <p class="text-gray-500 italic text-sm flex items-center">
                                        <i class="bi bi-info-circle mr-2"></i> Tidak ada deskripsi untuk buku ini
                                    </p>
                                @endif
                            </div>

                            {{-- Timestamp --}}
                            <div class="border-t border-gray-200 pt-4 flex flex-col md:flex-row justify-between text-xs text-gray-500 mt-6">
                                <div class="mb-2 md:mb-0 flex items-center">
                                    <i class="bi bi-clock mr-1"></i>
                                    Ditambahkan: {{ $buku->created_at->format('d M Y H:i') }}
                                </div>
                                <div class="flex items-center md:justify-end">
                                    <i class="bi bi-clock-history mr-1"></i>
                                    Terakhir Update: {{ $buku->updated_at->format('d M Y H:i') }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan --}}
                <div class="md:col-span-4 space-y-6">
                    
                    {{-- Card Aksi --}}
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="bg-gray-700 px-4 py-3">
                            <h6 class="mb-0 text-white font-semibold flex items-center">
                                <i class="bi bi-gear mr-2"></i> Aksi
                            </h6>
                        </div>
                        <div class="p-4 flex flex-col gap-3">
                            {{-- Edit --}}
                            <a href="{{ route('buku.edit', $buku->id) }}" class="inline-flex justify-center items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150 w-full">
                                <i class="bi bi-pencil mr-2"></i> Edit Buku
                            </a>
                            
                            {{-- Delete Button dengan SweetAlert --}}
                            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="w-full delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="inline-flex justify-center items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 w-full btn-delete" data-judul="{{ $buku->judul }}">
                                    <i class="bi bi-trash mr-2"></i> Hapus
                                </button>
                            </form>
                            
                            @push('scripts')
                            <script>
                                // SweetAlert confirmation untuk delete
                                document.querySelectorAll('.btn-delete').forEach(button => {
                                    button.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        const form = this.closest('form');
                                        const judul = this.getAttribute('data-judul');
                                        
                                        Swal.fire({
                                            title: 'Konfirmasi Hapus',
                                            text: `Apakah Anda yakin ingin menghapus buku "${judul}"?`,
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: '#d33',
                                            cancelButtonColor: '#3085d6',
                                            confirmButtonText: 'Ya, Hapus!',
                                            cancelButtonText: 'Batal'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                form.submit();
                                            }
                                        });
                                    });
                                });
                            </script>
                            @endpush

                            {{-- Kembali --}}
                            <a href="{{ route('buku.index') }}" class="inline-flex justify-center items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 w-full">
                                <i class="bi bi-arrow-left mr-2"></i> Kembali
                            </a>
                        </div>
                    </div>

                    {{-- Card Status Stok --}}
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="bg-cyan-600 px-4 py-3">
                            <h6 class="mb-0 text-white font-semibold flex items-center">
                                <i class="bi bi-info-circle mr-2"></i> Status Stok
                            </h6>
                        </div>
                        <div class="p-4">
                            @if ($buku->stok == 0)
                                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-0 rounded-r-md">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <i class="bi bi-exclamation-triangle text-red-500"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-bold text-red-800">Stok Habis!</p>
                                            <p class="text-sm text-red-700 mt-1">Buku ini sedang tidak tersedia.</p>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($buku->stok <= 5)
                                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-0 rounded-r-md">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <i class="bi bi-exclamation-circle text-yellow-500"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-bold text-yellow-800">Stok Menipis!</p>
                                            <p class="text-sm text-yellow-700 mt-1">Tersisa {{ $buku->stok }} buku.</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-0 rounded-r-md">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <i class="bi bi-check-circle text-green-500"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-bold text-green-800">Stok Aman!</p>
                                            <p class="text-sm text-green-700 mt-1">Tersedia {{ $buku->stok }} buku.</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Buku Serupa --}}
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="bg-gray-800 px-4 py-3">
                            <h6 class="mb-0 text-white font-semibold flex items-center">
                                <i class="bi bi-collection mr-2"></i> Buku Serupa
                            </h6>
                        </div>
                        <div class="p-4">
                            @php
                                $bukuSerupa = App\Models\Buku::where('kategori', $buku->kategori)
                                    ->where('id', '!=', $buku->id)
                                    ->take(3)
                                    ->get();
                            @endphp

                            <div class="space-y-3">
                                @forelse ($bukuSerupa as $item)
                                    <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition duration-150">
                                        <h6 class="mb-1 font-semibold text-gray-800 truncate">
                                            <a href="{{ route('buku.show', $item->id) }}" class="hover:text-blue-600 transition">
                                                {{ $item->judul }}
                                            </a>
                                        </h6>
                                        <small class="text-gray-500 block mb-1">
                                            <i class="bi bi-person mr-1"></i> {{ $item->pengarang }}
                                        </small>
                                        <small class="text-gray-500 block mb-2">
                                            <i class="bi bi-calendar mr-1"></i> {{ $item->tahun_terbit }}
                                        </small>
                                        <div>
                                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-md font-medium">
                                                {{ $item->kategori }}
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-gray-500 text-sm flex items-center">
                                        <i class="bi bi-info-circle mr-2"></i> Tidak ada buku serupa
                                    </p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelector('.btn-delete')?.addEventListener('click', function (e) {

            e.preventDefault();

            const form = this.closest('form');
            const judul = this.dataset.judul;

            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus buku "${judul}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });

    });
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const success = document.getElementById('success-message');
        const error = document.getElementById('error-message');

        if(success){
            Swal.fire({
                icon:'success',
                title:'Berhasil',
                text: success.value,
                timer:2000,
                showConfirmButton:false
            });
        }

        if(error){
            Swal.fire({
                icon:'error',
                title:'Gagal',
                text:error.value
            });
        }

    });
    </script>
    @endpush

    @stack('scripts')
</x-app-layout>