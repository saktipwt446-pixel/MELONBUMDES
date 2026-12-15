@extends('layouts.admin')

@section('title', 'Produk & Jadwal Panen')

@section('content')
    <div class="produk-index">
        <div class="produk-index-header">
            <div class="produk-index-intro">
                <h1>Produk &amp; Jadwal Panen</h1>
                <p>Kelola harga per kilogram, stok varietas melon, dan jadwal panen greenhouse.</p>
            </div>
            <a class="produk-primary-button" href="{{ route('admin.produk.create') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Produk Panen
            </a>
        </div>

        @if (session('success'))
            <div class="produk-success" role="status">{{ session('success') }}</div>
        @endif

        <section class="produk-table-section" aria-label="Daftar produk melon">
            <table class="produk-table">
                <caption class="produk-sr-only">Daftar produk dan jadwal panen</caption>
                <thead>
                    <tr>
                        <th class="produk-th-name" scope="col">Produk</th>
                        <th scope="col">Greenhouse</th>
                        <th scope="col">Jadwal Panen</th>
                        <th scope="col">Harga / kg</th>
                        <th scope="col">Stok (kg)</th>
                        <th scope="col">Status</th>
                        <th class="produk-th-action" scope="col">Ubah</th>
                        <th class="produk-th-action" scope="col">Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($melons as $melon)
                        <tr>
                            <td class="produk-name-cell">{{ $melon->nama }}</td>
                            <td class="produk-data-cell">{{ $melon->greenhouse }}</td>
                            <td class="produk-data-cell produk-nowrap">{{ $melon->jadwal_panen ? $melon->jadwal_panen->locale('id')->translatedFormat('d M Y') : '-' }}</td>
                            <td class="produk-price-cell">Rp{{ number_format($melon->harga_per_kg, 0, ',', '.') }}</td>
                            <td class="produk-price-cell">{{ $melon->stok_kg }} kg</td>
                            <td class="produk-status-cell">
                                <span class="produk-status">{{ $melon->status }}</span>
                            </td>
                            <td class="produk-action-cell">
                                <a class="produk-edit-link" href="{{ route('admin.produk.edit', $melon) }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                        <path d="m15 5 4 4"/>
                                    </svg>
                                    Ubah
                                </a>
                            </td>
                            <td class="produk-action-cell">
                                <a class="produk-delete-link" href="{{ route('admin.produk.index', ['confirm_delete' => $melon->id]) }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                        <line x1="10" x2="10" y1="11" y2="17"/>
                                        <line x1="14" x2="14" y1="11" y2="17"/>
                                    </svg>
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="produk-empty-cell" colspan="8">Belum ada produk. Tambahkan produk pertama untuk mengisi katalog.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    @if ($deleteCandidate)
        <div class="produk-dialog-backdrop" role="dialog" aria-modal="true" aria-labelledby="judul-konfirmasi-hapus">
            <div class="produk-dialog">
                <h2 id="judul-konfirmasi-hapus">Hapus Data Ini?</h2>
                <p>Data yang dipilih akan dihapus permanen dan tidak dapat dikembalikan.</p>

                <div class="produk-dialog-actions">
                    <a href="{{ route('admin.produk.index') }}" class="produk-dialog-cancel">Batal</a>
                    <form method="POST" action="{{ route('admin.produk.destroy', $deleteCandidate) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="produk-dialog-delete">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
