<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pencarian') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h2 class="text-2xl font-semibold mb-6">
                        Hasil Pencarian: "{{ $keyword }}"
                    </h2>

                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#tab-buku">
                                Buku ({{ $results['buku']->count() }})
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-anggota">
                                Anggota ({{ $results['anggota']->count() }})
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-transaksi">
                                Transaksi ({{ $results['transaksi']->count() }})
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">

                        {{-- Tab Buku --}}
                        <div class="tab-pane fade show active" id="tab-buku">
                            @forelse($results['buku'] as $buku)
                                <div class="bg-white border rounded-lg shadow-sm p-4 mb-3">
                                    <h6 class="font-semibold">
                                        {!! str_ireplace($keyword, '<mark>'.$keyword.'</mark>', e($buku->judul)) !!}
                                    </h6>

                                    <small class="text-gray-500">
                                        {{ $buku->penulis }} — Stok: {{ $buku->stok }}
                                    </small>
                                </div>
                            @empty
                                <p class="text-gray-500">Tidak ada buku yang cocok.</p>
                            @endforelse
                        </div>

                        {{-- Tab Anggota --}}
                        <div class="tab-pane fade" id="tab-anggota">
                            @forelse($results['anggota'] as $anggota)
                                <div class="bg-white border rounded-lg shadow-sm p-4 mb-3">
                                    <h6 class="font-semibold">
                                        {!! str_ireplace($keyword, '<mark>'.$keyword.'</mark>', e($anggota->nama)) !!}
                                    </h6>

                                    <small class="text-gray-500">
                                        {{ $anggota->nim }} — {{ $anggota->email }}
                                    </small>
                                </div>
                            @empty
                                <p class="text-gray-500">Tidak ada anggota yang cocok.</p>
                            @endforelse
                        </div>

                        {{-- Tab Transaksi --}}
                        <div class="tab-pane fade" id="tab-transaksi">
                            @forelse($results['transaksi'] as $trx)
                                <div class="bg-white border rounded-lg shadow-sm p-4 mb-3">
                                    <h6 class="font-semibold">
                                        {{ $trx->kode_transaksi }}
                                    </h6>

                                    <small class="text-gray-500">
                                        {{ $trx->anggota->nama }} — {{ $trx->buku->judul }}
                                    </small>
                                </div>
                            @empty
                                <p class="text-gray-500">Tidak ada transaksi yang cocok.</p>
                            @endforelse
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>