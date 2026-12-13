@extends('layouts.admin')

@section('title', 'Tambah Produk & Jadwal Panen')

@section('content')
    <div class="mx-auto max-w-4xl font-sans">
        <a class="inline-flex items-center gap-2 text-sm font-medium text-footer-heading hover:underline" href="{{ route('admin.produk.index') }}">
            <span aria-hidden="true">←</span> Kembali ke Produk &amp; Jadwal Panen
        </a>

        <h1 class="mt-4 text-2xl font-bold tracking-tight text-[#111827]">Tambah Produk &amp; Jadwal Panen</h1>

        <form class="mt-4 rounded-2xl bg-[#E9EFE3] p-4 sm:p-5" action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-3">
                <label class="grid gap-1 text-sm font-semibold text-[#1F2937]" for="nama">
                    Nama Produk / Varietas
                    <input class="h-9 w-full rounded-xl border border-field-border bg-white px-3.5 text-sm font-normal text-black placeholder:text-black placeholder:opacity-100 focus:border-[#335D38] focus:outline-none focus:ring-2 focus:ring-[#335D38]/15" id="nama" name="nama" type="text" value="{{ old('nama') }}" placeholder="Contoh: Melon Golden Aroma" required>
                    @error('nama')
                        <span class="text-xs font-normal text-red-700">{{ $message }}</span>
                    @enderror
                </label>

                <div class="grid gap-x-5 gap-y-3 sm:grid-cols-2">
                    <label class="grid gap-1 text-sm font-semibold text-[#1F2937]" for="greenhouse">
                        Asal Greenhouse
                        <select class="h-9 w-full rounded-xl border border-field-border bg-white px-3.5 text-sm font-normal text-black focus:border-[#335D38] focus:outline-none focus:ring-2 focus:ring-[#335D38]/15" id="greenhouse" name="greenhouse" required>
                            <option value="" disabled @selected(old('greenhouse') === null)>Pilih greenhouse</option>
                            @foreach (['Greenhouse 01', 'Greenhouse 02', 'Greenhouse 03'] as $greenhouse)
                                <option value="{{ $greenhouse }}" @selected(old('greenhouse') === $greenhouse)>{{ $greenhouse }}</option>
                            @endforeach
                        </select>
                        @error('greenhouse')
                            <span class="text-xs font-normal text-red-700">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="grid gap-1 text-sm font-semibold text-[#1F2937]" for="jadwal_panen">
                        Jadwal Panen
                        <input class="h-9 w-full rounded-xl border border-field-border bg-white px-3.5 text-sm font-normal text-black focus:border-[#335D38] focus:outline-none focus:ring-2 focus:ring-[#335D38]/15" id="jadwal_panen" name="jadwal_panen" type="date" value="{{ old('jadwal_panen') }}" required>
                        @error('jadwal_panen')
                            <span class="text-xs font-normal text-red-700">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <div class="grid gap-x-5 gap-y-3 sm:grid-cols-2">
                    <label class="grid gap-1 text-sm font-semibold text-[#1F2937]" for="harga_per_kg">
                        Harga per kg (Rp)
                        <input class="h-9 w-full rounded-xl border border-field-border bg-white px-3.5 text-sm font-normal text-black placeholder:text-black placeholder:opacity-100 focus:border-[#335D38] focus:outline-none focus:ring-2 focus:ring-[#335D38]/15" id="harga_per_kg" name="harga_per_kg" type="number" min="0" step="1" value="{{ old('harga_per_kg') }}" placeholder="37000" required>
                        @error('harga_per_kg')
                            <span class="text-xs font-normal text-red-700">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="grid gap-1 text-sm font-semibold text-[#1F2937]" for="stok_kg">
                        Stok Siap Jual (kg)
                        <input class="h-9 w-full rounded-xl border border-field-border bg-white px-3.5 text-sm font-normal text-black placeholder:text-black placeholder:opacity-100 focus:border-[#335D38] focus:outline-none focus:ring-2 focus:ring-[#335D38]/15" id="stok_kg" name="stok_kg" type="number" min="0" step="1" value="{{ old('stok_kg') }}" placeholder="120" required>
                        @error('stok_kg')
                            <span class="text-xs font-normal text-red-700">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <label class="grid gap-1 text-sm font-semibold text-[#1F2937]" for="status">
                    Status Panen
                    <select class="h-9 w-full rounded-xl border border-field-border bg-white px-3.5 text-sm font-normal text-black focus:border-[#335D38] focus:outline-none focus:ring-2 focus:ring-[#335D38]/15" id="status" name="status" required>
                        @foreach (['Panen Aktif', 'Stok Siap', 'Jadwal Mendatang'] as $status)
                            <option value="{{ $status }}" @selected(old('status', 'Panen Aktif') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <span class="text-xs font-normal text-red-700">{{ $message }}</span>
                    @enderror
                </label>

                <div class="grid gap-x-5 gap-y-3 sm:grid-cols-3">
                    <label class="grid gap-1 text-sm font-semibold text-[#1F2937]" for="tingkat_manis">
                        Tingkat Manis
                        <input class="h-9 w-full rounded-xl border border-field-border bg-white px-3.5 text-sm font-normal text-black placeholder:text-black placeholder:opacity-100 focus:border-[#335D38] focus:outline-none focus:ring-2 focus:ring-[#335D38]/15" id="tingkat_manis" name="tingkat_manis" type="text" value="{{ old('tingkat_manis') }}" placeholder="Contoh: 14,5° Brix" required>
                        @error('tingkat_manis')
                            <span class="text-xs font-normal text-red-700">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="grid gap-1 text-sm font-semibold text-[#1F2937]" for="estimasi_berat">
                        Bobot Rata-rata
                        <input class="h-9 w-full rounded-xl border border-field-border bg-white px-3.5 text-sm font-normal text-black placeholder:text-black placeholder:opacity-100 focus:border-[#335D38] focus:outline-none focus:ring-2 focus:ring-[#335D38]/15" id="estimasi_berat" name="estimasi_berat" type="text" value="{{ old('estimasi_berat') }}" placeholder="Contoh: 1,4 – 1,8 kg" required>
                        @error('estimasi_berat')
                            <span class="text-xs font-normal text-red-700">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="grid gap-1 text-sm font-semibold text-[#1F2937]" for="kualitas">
                        Kualitas
                        <input class="h-9 w-full rounded-xl border border-field-border bg-white px-3.5 text-sm font-normal text-black placeholder:text-black placeholder:opacity-100 focus:border-[#335D38] focus:outline-none focus:ring-2 focus:ring-[#335D38]/15" id="kualitas" name="kualitas" type="text" value="{{ old('kualitas') }}" placeholder="Contoh: Grade A" required>
                        @error('kualitas')
                            <span class="text-xs font-normal text-red-700">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <label class="grid gap-1 text-sm font-semibold text-[#1F2937]" for="deskripsi">
                    Deskripsi Singkat
                    <textarea class="w-full resize-none rounded-xl border border-field-border bg-white px-3.5 py-2 text-sm font-normal leading-6 text-black placeholder:text-black placeholder:opacity-100 focus:border-[#335D38] focus:outline-none focus:ring-2 focus:ring-[#335D38]/15" id="deskripsi" name="deskripsi" rows="2" placeholder="Jelaskan karakteristik rasa, tekstur daging buah, dan aroma..." required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <span class="text-xs font-normal text-red-700">{{ $message }}</span>
                    @enderror
                </label>

                <div class="grid gap-1 text-sm font-semibold text-[#1F2937]">
                    <label for="gambar">Foto Produk Melon</label>
                    <div class="rounded-xl border border-dashed border-[#A9B6A3] bg-white/70 px-4 py-3.5 text-center">
                        <svg class="mx-auto h-8 w-8 text-[#335D38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 16V4"/>
                            <path d="m7 9 5-5 5 5"/>
                            <path d="M20 16.5v2A1.5 1.5 0 0 1 18.5 20h-13A1.5 1.5 0 0 1 4 18.5v-2"/>
                        </svg>
                        <p class="mt-1.5 text-sm font-semibold text-[#1F2937]">Unggah Foto Produk (JPG atau PNG)</p>
                        <p class="mt-1 text-xs font-normal text-[#6B7280]">Rekomendasi rasio 4:3, maksimal 5 MB</p>
                        <input class="mx-auto mt-2 block max-w-full text-xs font-normal text-black file:mr-3 file:rounded-lg file:border-0 file:bg-[#E8EFE5] file:px-3 file:py-2 file:font-semibold file:text-black hover:file:bg-[#DDE8D8]" id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                    </div>
                    @error('gambar')
                        <span class="text-xs font-normal text-red-700">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mt-4 flex flex-col-reverse justify-end gap-3 border-t border-[#D3DDD0] pt-2 sm:flex-row">
                <a class="inline-flex h-9 items-center justify-center rounded-xl border border-[#D1D5DB] bg-white px-4 py-2 text-sm font-semibold text-[#374151] transition hover:bg-gray-50" href="{{ route('admin.produk.index') }}">Batal</a>
                <button class="inline-flex h-9 items-center justify-center rounded-xl bg-neutral-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-neutral-950" type="submit">Simpan Produk</button>
            </div>
        </form>
    </div>
@endsection
