@extends('layouts.admin')

@section('title', 'Ubah Produk & Jadwal Panen — Melon Golden')

@section('content')
<div class="mx-auto max-w-6xl">
    <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="font-sans text-[28px] font-bold leading-tight tracking-tight text-[#111827]">
                Ubah Produk &amp; Jadwal Panen
            </h1>
            <p class="mt-1 font-sans text-sm text-[#4B5563]">
                Perbarui informasi varietas melon, harga per kilogram, stok, dan jadwal panen greenhouse
            </p>
        </div>

        <a
            href="{{ route('admin.produk.index') }}"
            class="inline-flex shrink-0 items-center gap-2 rounded-full border border-gray-200 bg-white px-4 py-2 font-sans text-xs font-semibold text-[#111827] hover:bg-gray-50"
        >
            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"/>
                <path d="m12 19-7-7 7-7"/>
            </svg>
            Kembali ke Produk &amp; Jadwal Panen
        </a>
    </div>

    <div class="mt-5 grid grid-cols-1 items-start gap-5 lg:grid-cols-12">
        <section aria-labelledby="judul-detail-produk" class="rounded-2xl bg-[#E9EFE3] p-5 sm:p-6 lg:col-span-7">
            <header>
                <h2 id="judul-detail-produk" class="font-sans text-base font-bold text-[#111827]">
                    Detail Produk &amp; Jadwal Panen
                </h2>
                <p class="mt-0.5 font-sans text-xs text-[#6B7280]">
                    Perubahan akan langsung tampil pada katalog pelanggan setelah disimpan.
                </p>
            </header>

            <form
                method="POST"
                action="{{ route('admin.produk.update', $produk) }}"
                enctype="multipart/form-data"
                class="mt-4 space-y-3.5"
            >
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 font-sans text-sm text-red-800" role="alert">
                        <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label for="nama" class="block font-sans text-xs font-semibold text-[#111827]">
                        Nama Varietas Melon
                    </label>
                    <input
                        id="nama"
                        name="nama"
                        type="text"
                        value="{{ old('nama', $produk->nama) }}"
                        required
                        class="mt-1.5 block h-10 w-full rounded-xl border border-transparent bg-white px-3.5 font-sans text-sm text-black placeholder:text-black placeholder:opacity-100 focus:border-footer-heading focus:outline-none"
                    >
                    @error('nama')
                        <p class="mt-1 font-sans text-xs text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                    <div>
                        <label for="greenhouse" class="block font-sans text-xs font-semibold text-[#111827]">
                            Lokasi Greenhouse
                        </label>
                        <div class="relative mt-1.5">
                            <select
                                id="greenhouse"
                                name="greenhouse"
                                required
                                class="block h-10 w-full appearance-none rounded-xl border border-transparent bg-white px-3.5 pr-9 font-sans text-sm text-black focus:border-footer-heading focus:outline-none"
                            >
                                <option value="Greenhouse 01" @selected(old('greenhouse', $produk->greenhouse) === 'Greenhouse 01')>Greenhouse 01</option>
                                <option value="Greenhouse 02" @selected(old('greenhouse', $produk->greenhouse) === 'Greenhouse 02')>Greenhouse 02</option>
                                <option value="Greenhouse 03" @selected(old('greenhouse', $produk->greenhouse) === 'Greenhouse 03')>Greenhouse 03</option>
                            </select>
                            <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#111827]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </div>
                        @error('greenhouse')
                            <p class="mt-1 font-sans text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jadwal_panen" class="block font-sans text-xs font-semibold text-[#111827]">
                            Jadwal Panen
                        </label>
                        <input
                            id="jadwal_panen"
                            name="jadwal_panen"
                            type="date"
                            value="{{ old('jadwal_panen', optional($produk->jadwal_panen)->format('Y-m-d')) }}"
                            required
                            class="mt-1.5 block h-10 w-full rounded-xl border border-transparent bg-white px-3.5 font-sans text-sm text-black focus:border-footer-heading focus:outline-none"
                        >
                        @error('jadwal_panen')
                            <p class="mt-1 font-sans text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                    <div>
                        <label for="harga_per_kg" class="block font-sans text-xs font-semibold text-[#111827]">
                            Harga per Kilogram (Rp)
                        </label>
                        <div class="mt-1.5 flex h-10 items-center rounded-xl border border-transparent bg-white px-3.5 focus-within:border-footer-heading">
                            <span class="mr-2 shrink-0 font-sans text-xs font-medium text-[#6B7280]">Rp</span>
                            <input
                                id="harga_per_kg"
                                name="harga_per_kg"
                                type="number"
                                min="0"
                                step="500"
                                value="{{ old('harga_per_kg', $produk->harga_per_kg) }}"
                                required
                                class="w-full border-0 bg-transparent p-0 font-sans text-sm text-black focus:outline-none"
                            >
                            <span class="ml-2 shrink-0 font-sans text-xs font-medium text-[#6B7280]">/ kg</span>
                        </div>
                        @error('harga_per_kg')
                            <p class="mt-1 font-sans text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stok_kg" class="block font-sans text-xs font-semibold text-[#111827]">
                            Stok Tersedia (kg)
                        </label>
                        <input
                            id="stok_kg"
                            name="stok_kg"
                            type="number"
                            min="0"
                            step="1"
                            value="{{ old('stok_kg', $produk->stok_kg) }}"
                            required
                            class="mt-1.5 block h-10 w-full rounded-xl border border-transparent bg-white px-3.5 font-sans text-sm text-black focus:border-footer-heading focus:outline-none"
                        >
                        @error('stok_kg')
                            <p class="mt-1 font-sans text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <span class="block font-sans text-xs font-semibold text-[#111827]">
                        Status Ketersediaan
                    </span>
                    <div class="mt-1.5 flex flex-wrap items-center gap-2">
                        @foreach (['Panen Aktif', 'Stok Siap', 'Jadwal Mendatang'] as $opsiStatus)
                            <label class="cursor-pointer">
                                <input
                                    type="radio"
                                    name="status"
                                    value="{{ $opsiStatus }}"
                                    @checked(old('status', $produk->status) === $opsiStatus)
                                    required
                                    class="peer sr-only"
                                >
                                <span class="inline-flex rounded-full border border-transparent bg-white px-3.5 py-1.5 font-sans text-xs font-medium text-black transition-colors peer-checked:border-footer-heading peer-checked:bg-[#D8F3DC] peer-checked:font-semibold peer-checked:text-black">
                                    {{ $opsiStatus }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('status')
                        <p class="mt-1 font-sans text-xs text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div>
                        <label for="tingkat_manis" class="block font-sans text-xs font-semibold text-[#111827]">
                            Tingkat Manis
                        </label>
                        <input
                            id="tingkat_manis"
                            name="tingkat_manis"
                            type="text"
                            value="{{ old('tingkat_manis', $produk->tingkat_manis) }}"
                            placeholder="14,5° Brix"
                            required
                            class="mt-1.5 block h-10 w-full rounded-xl border border-transparent bg-white px-3.5 font-sans text-sm text-black placeholder:text-black placeholder:opacity-100 focus:border-footer-heading focus:text-black focus:outline-none"
                        >
                        @error('tingkat_manis')
                            <p class="mt-1 font-sans text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="estimasi_berat" class="block font-sans text-xs font-semibold text-[#111827]">
                            Bobot Rata-rata
                        </label>
                        <input
                            id="estimasi_berat"
                            name="estimasi_berat"
                            type="text"
                            value="{{ old('estimasi_berat', $produk->estimasi_berat) }}"
                            placeholder="1,4 – 1,8 kg"
                            required
                            class="mt-1.5 block h-10 w-full rounded-xl border border-transparent bg-white px-3.5 font-sans text-sm text-black placeholder:text-black placeholder:opacity-100 focus:border-footer-heading focus:text-black focus:outline-none"
                        >
                        @error('estimasi_berat')
                            <p class="mt-1 font-sans text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kualitas" class="block font-sans text-xs font-semibold text-[#111827]">
                            Kualitas
                        </label>
                        <input
                            id="kualitas"
                            name="kualitas"
                            type="text"
                            value="{{ old('kualitas', $produk->kualitas) }}"
                            placeholder="Grade A"
                            required
                            class="mt-1.5 block h-10 w-full rounded-xl border border-transparent bg-white px-3.5 font-sans text-sm text-black placeholder:text-black placeholder:opacity-100 focus:border-footer-heading focus:text-black focus:outline-none"
                        >
                        @error('kualitas')
                            <p class="mt-1 font-sans text-xs text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block font-sans text-xs font-semibold text-[#111827]">
                        Deskripsi Singkat &amp; Karakteristik
                    </label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="2"
                        required
                        class="mt-1.5 block w-full resize-none rounded-xl border border-transparent bg-white px-3.5 py-2.5 font-sans text-sm leading-relaxed text-black placeholder:text-black placeholder:opacity-100 focus:border-footer-heading focus:text-black focus:outline-none"
                    >{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1 font-sans text-xs text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <span class="block font-sans text-xs font-semibold text-[#111827]">
                        Foto Produk
                    </span>
                    <div class="mt-1.5 flex items-center justify-between gap-3 rounded-xl bg-white p-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-[#6B7280]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                                    <circle cx="9" cy="9" r="2"/>
                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate font-sans text-xs font-semibold text-[#111827]">
                                    {{ basename($produk->gambar ?? 'melon-golden-aroma.jpg') }}
                                </p>
                                <p class="font-sans text-micro text-[#6B7280]">
                                    Rasio 4:3, maksimal 5 MB
                                </p>
                            </div>
                        </div>

                        <label
                            for="gambar"
                            class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 font-sans text-xs font-semibold text-[#111827] hover:bg-gray-50"
                        >
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/>
                                <circle cx="12" cy="13" r="3"/>
                            </svg>
                            Ganti Foto
                        </label>
                        <input
                            id="gambar"
                            name="gambar"
                            type="file"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            class="sr-only"
                        >
                    </div>
                    @error('gambar')
                        <p class="mt-1 font-sans text-xs text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2.5 border-t border-[#D5E0D0] pt-4">
                    <a
                        href="{{ route('admin.produk.index') }}"
                        class="rounded-xl border border-gray-200 bg-white px-4 py-2 font-sans text-xs font-semibold text-[#111827] hover:bg-gray-50"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-footer-heading px-4 py-2 font-sans text-xs font-semibold text-white hover:bg-forest-700"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        <div class="space-y-4 lg:col-span-5">
            <section aria-labelledby="judul-pratinjau" class="rounded-2xl bg-[#E9EFE3] p-5">
                <header>
                    <h2 id="judul-pratinjau" class="font-sans text-sm font-bold text-[#111827]">
                        Pratinjau Tampilan Katalog
                    </h2>
                </header>

                <article class="mt-3.5 overflow-hidden rounded-xl border border-gray-200 bg-white">
                    <div class="relative aspect-4/3 w-full bg-page">
                        <img
                            src="{{ asset(str_starts_with($produk->gambar, 'images/') ? $produk->gambar : 'images/'.$produk->gambar) }}"
                            alt="{{ $produk->nama }}"
                            class="h-full w-full object-cover object-center"
                        >
                        <span class="absolute left-3 top-3 rounded-full bg-[#D8F3DC] px-2.5 py-0.5 font-sans text-micro font-semibold text-footer-heading">
                            {{ $produk->status }}
                        </span>
                    </div>

                    <div class="p-4">
                        <h3 class="font-sans text-sm font-bold text-[#111827]">
                            {{ $produk->nama }}
                        </h3>
                        <p class="mt-1 line-clamp-2 font-sans text-xs leading-relaxed text-[#6B7280]">
                            {{ $produk->deskripsi }} &bull; Stok: {{ $produk->stok_kg }} kg
                        </p>
                        <p class="mt-3 font-sans text-sm font-bold text-gold-700">
                            Rp{{ number_format($produk->harga_per_kg, 0, ',', '.') }} / kg
                        </p>
                    </div>
                </article>
            </section>

            <section aria-labelledby="judul-visibilitas" class="rounded-2xl bg-[#E9EFE3] p-5">
                <h2 id="judul-visibilitas" class="font-sans text-sm font-bold text-[#111827]">
                    Pengaturan Visibilitas Produk
                </h2>
                <p class="mt-1 font-sans text-xs leading-relaxed text-[#6B7280]">
                    Menghapus produk akan menghapusnya secara permanen dari katalog.
                </p>

                <form method="POST" action="{{ route('admin.produk.destroy', $produk) }}" class="mt-3.5">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-1.5 rounded-xl border border-[#FECACA] bg-white px-4 py-2.5 font-sans text-xs font-semibold text-[#DC2626] hover:bg-red-50"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18"/>
                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                            <line x1="10" x2="10" y1="11" y2="17"/>
                            <line x1="14" x2="14" y1="11" y2="17"/>
                        </svg>
                        Nonaktifkan / Hapus Produk
                    </button>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection
