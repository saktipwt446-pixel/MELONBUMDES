@extends('layouts.admin')

@section('title', 'Ubah Mutasi Stok')

@section('content')
    <div class="mb-8">
        <a class="text-sm font-semibold text-[#315C35] hover:underline" href="{{ route('admin.stok.index') }}">← Kembali ke Stok &amp; Barang Masuk</a>
        <h1 class="mt-4 text-3xl font-bold tracking-tight text-[#111827]">Ubah Mutasi Stok</h1>
        <p class="mt-2 text-sm text-[#6B7280]">{{ $mutation->melon->nama }} · {{ $mutation->catatan }}</p>
    </div>

    <section class="max-w-3xl rounded-2xl bg-[#EEF3EB] p-5 sm:p-6" aria-labelledby="edit-stock-title">
        <h2 class="mb-5 text-lg font-bold text-[#172318]" id="edit-stock-title">Detail Mutasi</h2>
        <form action="{{ route('admin.stok.update', $mutation) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="tanggal_panen">Tanggal</label>
                    <input class="w-full rounded-lg border border-[#E2E6E0] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="tanggal_panen" name="tanggal_panen" type="date" value="{{ old('tanggal_panen', $mutation->tanggal_panen->toDateString()) }}" required>
                    @error('tanggal_panen')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="jumlah_stok">Jumlah (kg)</label>
                    <input class="w-full rounded-lg border border-[#E2E6E0] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="jumlah_stok" name="jumlah_stok" type="number" min="1" step="1" value="{{ old('jumlah_stok', $mutation->jumlah_stok) }}" required>
                    @error('jumlah_stok')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-[#29332B]" for="catatan_panen">Catatan Panen</label>
                    <input class="w-full rounded-lg border border-[#E2E6E0] bg-white px-3.5 py-2.5 text-sm text-[#1F2937] focus:border-[#315C35] focus:outline-none focus:ring-2 focus:ring-[#315C35]/15" id="catatan_panen" name="catatan_panen" type="text" maxlength="1000" value="{{ old('catatan_panen', $mutation->catatan) }}" required>
                    @error('catatan_panen')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a class="inline-flex justify-center rounded-lg border border-[#E2E6E0] bg-white px-5 py-2.5 text-sm font-semibold text-[#1F2937] hover:bg-[#F7F8F3]" href="{{ route('admin.stok.index') }}">Batal</a>
                <button class="rounded-lg bg-[#234628] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#193720]" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </section>
@endsection
