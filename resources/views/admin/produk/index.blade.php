@extends('layouts.admin')

@section('title', 'Produk & Jadwal Panen')

@section('content')
    <div class="mx-auto max-w-7xl font-sans">
        <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="font-sans text-[32px] font-bold tracking-[-0.02em] text-[#111827]">Produk &amp; Jadwal Panen</h1>
                <p class="mt-1 font-sans text-sm font-normal text-[#4B5563]">Kelola harga per kilogram, stok varietas melon, dan jadwal panen greenhouse.</p>
            </div>
            <a class="inline-flex items-center gap-2 rounded-xl bg-footer-heading px-5 py-3 text-sm font-semibold text-white transition hover:bg-forest-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-footer-heading" href="{{ route('admin.produk.create') }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Produk Panen
            </a>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white" aria-label="Daftar produk melon">
            <table class="w-full table-auto text-left font-sans text-xs sm:text-sm">
                <caption class="sr-only">Daftar produk dan jadwal panen</caption>
                <thead class="bg-gray-100 text-xs font-semibold text-[#4B5563]">
                    <tr>
                        <th class="w-40 max-w-40 px-2 py-3 text-left sm:px-4" scope="col">Produk</th>
                        <th class="px-2 py-3 text-left sm:px-3" scope="col">Greenhouse</th>
                        <th class="px-2 py-3 text-left sm:px-3" scope="col">Jadwal Panen</th>
                        <th class="px-2 py-3 text-left sm:px-3" scope="col">Harga / kg</th>
                        <th class="px-2 py-3 text-left sm:px-3" scope="col">Stok (kg)</th>
                        <th class="px-2 py-3 text-left sm:px-3" scope="col">Status</th>
                        <th class="px-2 py-3 text-center sm:px-3" scope="col">Ubah</th>
                        <th class="px-2 py-3 text-center sm:px-3" scope="col">Hapus</th>
                    </tr>
                </thead>
                <tbody class="bg-[#E9EFE3]">
                    @forelse ($melons as $melon)
                        <tr class="transition hover:bg-[#E4ECDE]">
                            <td class="w-40 max-w-40 wrap-break-word px-2 py-5 text-left font-sans font-semibold leading-snug text-[#111827] sm:px-4">{{ $melon->nama }}</td>
                            <td class="px-2 py-5 font-semibold text-[#111827] sm:px-3">{{ $melon->greenhouse }}</td>
                            <td class="whitespace-nowrap px-2 py-5 font-semibold text-[#111827] sm:px-3">{{ $melon->jadwal_panen ? $melon->jadwal_panen->locale('id')->translatedFormat('d M Y') : '-' }}</td>
                            <td class="whitespace-nowrap px-2 py-5 text-left font-bold text-footer-heading sm:px-3">Rp{{ number_format($melon->harga_per_kg, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-2 py-5 text-left font-bold text-footer-heading sm:px-3">{{ $melon->stok_kg }} kg</td>
                            <td class="px-2 py-5 sm:px-3">
                                <span class="inline-flex whitespace-nowrap rounded-full bg-[#D8F3DC] px-3.5 py-1 text-xs font-sans font-semibold text-footer-heading">{{ $melon->status }}</span>
                            </td>
                            <td class="px-2 py-5 text-center sm:px-3">
                                <a class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-xs font-sans font-semibold text-[#111827] transition hover:bg-gray-50" href="{{ route('admin.produk.edit', $melon) }}">
                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                        <path d="m15 5 4 4"/>
                                    </svg>
                                    Ubah
                                </a>
                            </td>
                            <td class="px-2 py-5 text-center sm:px-3">
                                <a class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border border-[#FECACA] bg-white px-3.5 py-1.5 text-xs font-sans font-semibold text-[#DC2626] transition hover:bg-red-50" href="{{ route('admin.produk.index', ['confirm_delete' => $melon->id]) }}">
                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                                <td class="px-4 py-12 text-center text-sm text-muted" colspan="8">Belum ada produk. Tambahkan produk pertama untuk mengisi katalog.</td>
                            </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    @if ($deleteCandidate)
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="judul-konfirmasi-hapus"
            class="fixed inset-0 z-50 bg-black/45"
        >
            <div class="fixed left-1/2 top-1/2 z-50 w-[90%] max-w-95 -translate-x-1/2 -translate-y-1/2 rounded-2xl bg-white p-7 shadow-2xl">
                <h2 id="judul-konfirmasi-hapus" class="font-sans text-lg font-bold text-[#111827]">
                    Hapus Data Ini?
                </h2>
                <p class="mt-2 font-sans text-xs leading-relaxed text-[#4B5563]">
                    Data yang dipilih akan dihapus permanen dan tidak dapat dikembalikan.
                </p>

                <div class="mt-6 flex items-center justify-end gap-2.5">
                    <a
                        href="{{ route('admin.produk.index') }}"
                        class="rounded-xl border border-gray-200 bg-white px-4 py-2 font-sans text-xs font-semibold text-[#111827] hover:bg-gray-50"
                    >
                        Batal
                    </a>

                    <form method="POST" action="{{ route('admin.produk.destroy', $deleteCandidate) }}">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="rounded-xl border border-gray-200 bg-white px-4 py-2 font-sans text-xs font-semibold text-[#DC2626] hover:bg-red-50"
                        >
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
