<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $anggota->nama }}
            </h2>
            
            {{-- Breadcrumb --}}
            <nav class="flex text-sm text-gray-500" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="hover:text-gray-900 transition">
                            <i class="bi bi-house mr-1"></i> Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="bi bi-chevron-right text-xs mx-1"></i>
                            <a href="{{ route('anggota.index') }}" class="hover:text-gray-900 transition">Anggota</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="bi bi-chevron-right text-xs mx-1"></i>
                            <span class="text-gray-800 font-medium">{{ $anggota->nama }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                {{-- Detail Anggota (Kolom Kiri - Lebih Lebar) --}}
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="bg-green-600 px-6 py-4">
                            <h4 class="text-white font-semibold flex items-center text-lg">
                                <i class="bi bi-person mr-2"></i> Detail Anggota
                            </h4>
                        </div>
                        
                        <div class="p-6 text-gray-900">
                            <div class="text-center mb-8">
                                @if ($anggota->jenis_kelamin == 'Laki-laki')
                                    <i class="bi bi-person-circle text-blue-500" style="font-size: 5rem;"></i>
                                @else
                                    <i class="bi bi-person-circle text-pink-500" style="font-size: 5rem;"></i>
                                @endif
                                <h3 class="text-2xl font-bold mt-2 text-gray-800">{{ $anggota->nama }}</h3>
                                
                                <div class="mt-2">
                                    @if ($anggota->status == 'Aktif')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                            <i class="bi bi-check-circle mr-1"></i> Anggota Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                            <i class="bi bi-x-circle mr-1"></i> Nonaktif
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-600">
                                    <tbody>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800 w-1/3">
                                                <i class="bi bi-upc text-green-600 mr-2"></i> Kode Anggota
                                            </td>
                                            <td class="py-3 px-2">:</td>
                                            <td class="py-3"><code class="bg-gray-100 text-pink-600 px-2 py-1 rounded">{{ $anggota->kode_anggota }}</code></td>
                                        </tr>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-envelope text-green-600 mr-2"></i> Email
                                            </td>
                                            <td class="py-3 px-2">:</td>
                                            <td class="py-3">{{ $anggota->email }}</td>
                                        </tr>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-telephone text-green-600 mr-2"></i> Telepon
                                            </td>
                                            <td class="py-3 px-2">:</td>
                                            <td class="py-3">{{ $anggota->telepon }}</td>
                                        </tr>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-geo-alt text-green-600 mr-2"></i> Alamat
                                            </td>
                                            <td class="py-3 px-2">:</td>
                                            <td class="py-3">{{ $anggota->alamat }}</td>
                                        </tr>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-calendar text-green-600 mr-2"></i> Tanggal Lahir
                                            </td>
                                            <td class="py-3 px-2">:</td>
                                            <td class="py-3">{{ $anggota->tanggal_lahir->format('d F Y') }} <span class="text-gray-400">({{ $anggota->umur }} tahun)</span></td>
                                        </tr>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-gender-ambiguous text-green-600 mr-2"></i> Jenis Kelamin
                                            </td>
                                            <td class="py-3 px-2">:</td>
                                            <td class="py-3">{{ $anggota->jenis_kelamin }}</td>
                                        </tr>
                                        <tr class="border-b border-gray-100">
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-briefcase text-green-600 mr-2"></i> Pekerjaan
                                            </td>
                                            <td class="py-3 px-2">:</td>
                                            <td class="py-3">{{ $anggota->pekerjaan ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="py-3 font-semibold text-gray-800">
                                                <i class="bi bi-calendar-check text-green-600 mr-2"></i> Tanggal Daftar
                                            </td>
                                            <td class="py-3 px-2">:</td>
                                            <td class="py-3">{{ $anggota->tanggal_daftar->format('d F Y') }} <span class="text-gray-400">({{ $anggota->lama_anggota }} hari)</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <hr class="my-6 border-gray-200">
                            
                            <div class="flex flex-col md:flex-row justify-between text-xs text-gray-500 space-y-2 md:space-y-0">
                                <div>
                                    <i class="bi bi-clock mr-1"></i> 
                                    Ditambahkan: {{ $anggota->created_at->format('d M Y H:i') }}
                                </div>
                                <div class="md:text-right">
                                    <i class="bi bi-clock-history mr-1"></i> 
                                    Terakhir Update: {{ $anggota->updated_at->format('d M Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Aksi (Kolom Kanan) --}}
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="bg-gray-700 px-6 py-4">
                            <h6 class="text-white font-semibold flex items-center text-md mb-0">
                                <i class="bi bi-gear mr-2"></i> Aksi
                            </h6>
                        </div>
                        
                        <div class="p-6 flex flex-col gap-3">
                            <a href="{{ route('anggota.edit', $anggota->id) }}" class="inline-flex justify-center items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 focus:bg-yellow-600 active:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150 w-full">
                                <i class="bi bi-pencil mr-2 text-sm"></i> Edit Anggota
                            </a>
                            
                            <a href="{{ route('anggota.index') }}" class="inline-flex justify-center items-center px-4 py-2 bg-white border-2 border-green-600 rounded-md font-semibold text-xs text-green-600 uppercase tracking-widest hover:bg-green-50 focus:bg-green-50 active:bg-green-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 w-full">
                                <i class="bi bi-arrow-left mr-2 text-sm"></i> Kembali
                            </a>
                            
                            <hr class="border-gray-200 my-2">
                            
                            <form action="{{ route('anggota.destroy', $anggota->id) }}"
                                method="POST"
                                class="w-full delete-form">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="inline-flex justify-center items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 w-full">
                                    <i class="bi bi-trash mr-2 text-sm"></i>
                                    Hapus Anggota
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Notifikasi berhasil --}}
    @if(session('success'))
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: "{{ session('success') }}",
        timer: 2000,
        showConfirmButton: false
    });
    </script>
    @endif

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.delete-form').forEach(function(form){

            form.addEventListener('submit', function(e){

                e.preventDefault();

                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: 'Apakah Anda yakin ingin menghapus anggota ini?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {

                    if(result.isConfirmed){
                        form.submit();
                    }

                });

            });

        });

    });
    </script>
    @endpush
</x-app-layout>