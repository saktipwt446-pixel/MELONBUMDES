@extends('layouts.admin')

@section('title', 'Ringkasan Pengelola')

@section('content')
    <div class="mx-auto max-w-7xl font-sans">
        <header class="mb-7">
            <h1 class="text-[30px] font-bold tracking-[-0.02em] text-[#111827] sm:text-[32px]">Ringkasan</h1>
            <p class="mt-1 text-sm text-[#5C6B5A]">Ringkasan pengelolaan produk, stok, pesanan, dan komentar Melon Golden.</p>
        </header>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan pengelolaan">
            <a class="rounded-xl border border-[#DCE5D5] bg-[#EDF2E9] p-5 transition hover:bg-[#E5EDE0]" href="{{ route('admin.produk.index') }}">
                <p class="text-sm text-[#4B5563]">Produk Melon</p>
                <p class="mt-2 text-2xl font-bold text-[#244B24]">{{ $productCount }}</p>
                <span class="mt-3 inline-block text-xs font-semibold text-[#4B5563]">Lihat Produk &amp; Jadwal Panen</span>
            </a>
            <a class="rounded-xl border border-[#DCE5D5] bg-[#EDF2E9] p-5 transition hover:bg-[#E5EDE0]" href="{{ route('admin.stok.index') }}">
                <p class="text-sm text-[#4B5563]">Mutasi Stok</p>
                <p class="mt-2 text-2xl font-bold text-[#244B24]">{{ $stockMutationCount }}</p>
                <span class="mt-3 inline-block text-xs font-semibold text-[#4B5563]">Lihat Stok &amp; Barang Masuk</span>
            </a>
            <a class="rounded-xl border border-[#DCE5D5] bg-[#EDF2E9] p-5 transition hover:bg-[#E5EDE0]" href="{{ route('orders.index') }}">
                <p class="text-sm text-[#4B5563]">Pesanan Pelanggan</p>
                <p class="mt-2 text-2xl font-bold text-[#244B24]">{{ $orderCount }}</p>
                <span class="mt-3 inline-block text-xs font-semibold text-[#4B5563]">Kelola Pesanan</span>
            </a>
            <a class="rounded-xl border border-[#DCE5D5] bg-[#EDF2E9] p-5 transition hover:bg-[#E5EDE0]" href="{{ route('admin.comments.index') }}">
                <p class="text-sm text-[#4B5563]">Komentar Pelanggan</p>
                <p class="mt-2 text-2xl font-bold text-[#244B24]">{{ $commentCount }}</p>
                <span class="mt-3 inline-block text-xs font-semibold text-[#4B5563]">Lihat Kelola Komentar</span>
            </a>
        </section>

        <a class="mt-6 inline-flex items-center gap-2 rounded-lg bg-[#244B24] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1D3D1D]" href="{{ route('reports.index') }}">
            Buka Laporan Penjualan &amp; Panen
        </a>
    </div>
@endsection
