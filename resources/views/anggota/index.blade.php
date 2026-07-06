<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="bi bi-people mr-2"></i>{{ __('Daftar Anggota') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('anggota.export') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="bi bi-file-excel mr-2"></i> Export Excel
                </a>
                <a href="{{ route('anggota.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="bi bi-plus-circle mr-2"></i> Tambah Anggota
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Statistik --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-green-500">
                    <div class="p-6 text-gray-900 flex justify-between items-center">
                        <div>
                            <h6 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Anggota</h6>
                            <h2 class="text-3xl font-bold text-gray-800 mt-1">{{ $totalAnggota }}</h2>
                        </div>
                        <i class="bi bi-people-fill text-green-500 text-5xl"></i>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-blue-500">
                    <div class="p-6 text-gray-900 flex justify-between items-center">
                        <div>
                            <h6 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Anggota Aktif</h6>
                            <h2 class="text-3xl font-bold text-gray-800 mt-1">{{ $anggotaAktif }}</h2>
                        </div>
                        <i class="bi bi-person-check-fill text-blue-500 text-5xl"></i>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-gray-500">
                    <div class="p-6 text-gray-900 flex justify-between items-center">
                        <div>
                            <h6 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Anggota Nonaktif</h6>
                            <h2 class="text-3xl font-bold text-gray-800 mt-1">{{ $anggotaNonaktif }}</h2>
                        </div>
                        <i class="bi bi-person-x-fill text-gray-500 text-5xl"></i>
                    </div>
                </div>
            </div>

            {{-- Form Advanced Search & Filter --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <form action="{{ route('anggota.search') }}" method="GET">
                        <div class="flex flex-col md:flex-row gap-4 items-center">
                            <div class="w-full md:w-1/4">
                                <x-text-input type="text" name="keyword" class="w-full block" 
                                       placeholder="Cari nama/email/telepon" value="{{ request('keyword') }}" />
                            </div>
                            <div class="w-full md:w-1/5">
                                <select name="jenis_kelamin" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">Semua Gender</option>
                                    <option value="Laki-laki" {{ request('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ request('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="w-full md:w-1/5">
                                <select name="status" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">Semua Status</option>
                                    <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                            <div class="w-full md:w-1/5">
                                <select name="pekerjaan" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">Semua Pekerjaan</option>
                                    <option value="Mahasiswa" {{ request('pekerjaan') == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                    <option value="Pegawai" {{ request('pekerjaan') == 'Pegawai' ? 'selected' : '' }}>Pegawai</option>
                                    <option value="Wiraswasta" {{ request('pekerjaan') == 'Wiraswasta' ? 'selected' : '' }}>Wiraswasta</option>
                                </select>
                            </div>
                            <div class="w-full md:w-1/4 flex gap-2">
                                <x-primary-button type="submit" class="w-full justify-center">
                                    <i class="bi bi-search mr-2"></i> Cari
                                </x-primary-button>
                                <a href="{{ route('anggota.index') }}" class="inline-flex items-center justify-center w-full px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 focus:bg-gray-600 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <i class="bi bi-x mr-1"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tabel Anggota --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gender</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($anggotas as $anggota)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <code class="bg-gray-100 text-pink-600 px-2 py-1 rounded">{{ $anggota->kode_anggota }}</code>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $anggota->nama }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <i class="bi bi-envelope mr-1 text-gray-400"></i>{{ $anggota->email }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <i class="bi bi-telephone mr-1 text-gray-400"></i>{{ $anggota->telepon }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            @if ($anggota->jenis_kelamin == 'Laki-laki')
                                                <i class="bi bi-gender-male text-blue-500 mr-1"></i>
                                            @else
                                                <i class="bi bi-gender-female text-pink-500 mr-1"></i>
                                            @endif
                                            {{ $anggota->jenis_kelamin }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($anggota->status == 'Aktif')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    <i class="bi bi-check-circle mr-1 mt-0.5"></i> Aktif
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                    <i class="bi bi-x-circle mr-1 mt-0.5"></i> Nonaktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex gap-2">
                                                {{-- Tombol Detail --}}
                                                <a href="{{ route('anggota.show', $anggota->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-100 hover:bg-blue-200 p-2 rounded transition" title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                
                                                {{-- Tombol Edit --}}
                                                <a href="{{ route('anggota.edit', $anggota->id) }}" class="text-yellow-600 hover:text-yellow-900 bg-yellow-100 hover:bg-yellow-200 p-2 rounded transition" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                
                                                {{-- Tombol Delete --}}
                                                <form action="{{ route('anggota.destroy', $anggota->id) }}"
                                                    method="POST"
                                                    class="inline delete-form">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-900 bg-red-100 hover:bg-red-200 p-2 rounded transition"
                                                        title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-10 text-center text-gray-500">
                                            <i class="bi bi-inbox text-4xl block mb-2 text-gray-300"></i>
                                            Tidak ada data anggota
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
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