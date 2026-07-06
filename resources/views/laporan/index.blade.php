<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Filter Form --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Dari Tanggal
                            </label>
                            <input
                                type="date"
                                name="dari"
                                value="{{ request('dari') }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Sampai Tanggal
                            </label>
                            <input
                                type="date"
                                name="sampai"
                                value="{{ request('sampai') }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Status
                            </label>

                            <select
                                name="status"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                <option value="">Semua</option>

                                <option value="Dipinjam"
                                    {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>
                                    Dipinjam
                                </option>

                                <option value="Dikembalikan"
                                    {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>
                                    Dikembalikan
                                </option>

                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Anggota
                            </label>

                            <select
                                name="anggota_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                <option value="">Semua</option>

                                @foreach($anggotas as $anggota)
                                    <option value="{{ $anggota->id }}"
                                        {{ request('anggota_id') == $anggota->id ? 'selected' : '' }}>
                                        {{ $anggota->nama }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="md:col-span-4 flex gap-3 mt-2">
                            <button
                                type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                <i class="bi bi-filter"></i> Filter
                            </button>

                            <a
                                href="{{ route('laporan.index') }}"
                                class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                                Reset
                            </a>

                            <button
                                type="button"
                                onclick="window.print()"
                                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                                <i class="bi bi-printer"></i> Cetak
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            {{-- Summary --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

                <div class="bg-blue-600 text-white rounded-lg shadow p-6 text-center">
                    <h6 class="text-sm">Total Transaksi</h6>
                    <h3 class="text-3xl font-bold">{{ $summary['total'] }}</h3>
                </div>

                <div class="bg-yellow-400 text-gray-900 rounded-lg shadow p-6 text-center">
                    <h6 class="text-sm">Dipinjam</h6>
                    <h3 class="text-3xl font-bold">{{ $summary['dipinjam'] }}</h3>
                </div>

                <div class="bg-green-600 text-white rounded-lg shadow p-6 text-center">
                    <h6 class="text-sm">Dikembalikan</h6>
                    <h3 class="text-3xl font-bold">{{ $summary['dikembalikan'] }}</h3>
                </div>

                <div class="bg-red-600 text-white rounded-lg shadow p-6 text-center">
                    <h6 class="text-sm">Total Denda</h6>
                    <h3 class="text-2xl font-bold">
                        Rp {{ number_format($summary['total_denda'], 0, ',', '.') }}
                    </h3>
                </div>

            </div>

            {{-- Tabel --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-800 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left">No</th>
                                <th class="px-4 py-3 text-left">Kode</th>
                                <th class="px-4 py-3 text-left">Anggota</th>
                                <th class="px-4 py-3 text-left">Buku</th>
                                <th class="px-4 py-3 text-left">Tgl Pinjam</th>
                                <th class="px-4 py-3 text-left">Tgl Kembali</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Denda</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">

                            @forelse($transaksis as $i => $trx)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-4 py-3">{{ $i + 1 }}</td>

                                    <td class="px-4 py-3">
                                        {{ $trx->kode_transaksi }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $trx->anggota->nama }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $trx->buku->judul }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $trx->tanggal_pinjam->format('d/m/Y') }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $trx->tanggal_dikembalikan?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        @if($trx->status == 'Dipinjam')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                {{ $trx->status }}
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                {{ $trx->status }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $trx->denda ? 'Rp ' . number_format($trx->denda,0,',','.') : '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-6 text-gray-500">
                                        Tidak ada data transaksi.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </div>

    <style>
        @media print {
            form,
            button,
            nav,
            footer {
                display: none !important;
            }

            .shadow-sm,
            .shadow {
                box-shadow: none !important;
            }
        }
    </style>
</x-app-layout>