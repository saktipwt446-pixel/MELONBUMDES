@extends('layouts.admin')

@section('title', 'Tambah Produk & Jadwal Panen')

@section('content')
    <div class="produk-create-page">
        <a class="produk-back-link" href="{{ route('admin.produk.index') }}">
            <span aria-hidden="true">←</span> Kembali ke Produk &amp; Jadwal Panen
        </a>

        <h1 class="produk-create-title">Tambah Produk &amp; Jadwal Panen</h1>

        <form class="produk-create-form" action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="produk-form-errors" role="alert">
                    <p class="produk-form-errors-title">Periksa kembali data yang dimasukkan:</p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="produk-fields">
                <label class="produk-field" for="nama">
                    Nama Produk / Varietas
                    <input class="produk-control" id="nama" name="nama" type="text" value="{{ old('nama') }}" placeholder="Contoh: Melon Golden Aroma" required>
                    @error('nama')
                        <span class="produk-field-error">{{ $message }}</span>
                    @enderror
                </label>

                <div class="produk-field-grid produk-field-grid-two">
                    <label class="produk-field" for="greenhouse">
                        Asal Greenhouse
                        <select class="produk-control" id="greenhouse" name="greenhouse" required>
                            <option value="" disabled @selected(old('greenhouse') === null)>Pilih greenhouse</option>
                            @foreach (['Greenhouse 01', 'Greenhouse 02', 'Greenhouse 03'] as $greenhouse)
                                <option value="{{ $greenhouse }}" @selected(old('greenhouse') === $greenhouse)>{{ $greenhouse }}</option>
                            @endforeach
                        </select>
                        @error('greenhouse')
                            <span class="produk-field-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="produk-field" for="jadwal_panen">
                        Jadwal Panen
                        <input class="produk-control" id="jadwal_panen" name="jadwal_panen" type="date" value="{{ old('jadwal_panen') }}" required>
                        @error('jadwal_panen')
                            <span class="produk-field-error">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <div class="produk-field-grid produk-field-grid-two">
                    <label class="produk-field" for="harga_per_kg">
                        Harga per kg (Rp)
                        <input class="produk-control" id="harga_per_kg" name="harga_per_kg" type="number" min="0" step="1" value="{{ old('harga_per_kg') }}" placeholder="37000" required>
                        @error('harga_per_kg')
                            <span class="produk-field-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="produk-field" for="stok_kg">
                        Stok Siap Jual (kg)
                        <input class="produk-control" id="stok_kg" name="stok_kg" type="number" min="0" step="1" value="{{ old('stok_kg') }}" placeholder="120" required>
                        @error('stok_kg')
                            <span class="produk-field-error">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <label class="produk-field" for="status">
                    Status Panen
                    <select class="produk-control" id="status" name="status" required>
                        @foreach (['Panen Aktif', 'Stok Siap', 'Jadwal Mendatang'] as $status)
                            <option value="{{ $status }}" @selected(old('status', 'Panen Aktif') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <span class="produk-field-error">{{ $message }}</span>
                    @enderror
                </label>

                <div class="produk-field-grid produk-field-grid-three">
                    <label class="produk-field" for="tingkat_manis">
                        Tingkat Manis
                        <input class="produk-control" id="tingkat_manis" name="tingkat_manis" type="text" value="{{ old('tingkat_manis') }}" placeholder="Contoh: 14,5° Brix" required>
                        @error('tingkat_manis')
                            <span class="produk-field-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="produk-field" for="estimasi_berat">
                        Bobot Rata-rata
                        <input class="produk-control" id="estimasi_berat" name="estimasi_berat" type="text" value="{{ old('estimasi_berat') }}" placeholder="Contoh: 1,4 – 1,8 kg" required>
                        @error('estimasi_berat')
                            <span class="produk-field-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="produk-field" for="kualitas">
                        Kualitas
                         Status Panen
                    <select class="produk-control" id="kualitas" name="kualitas" required> type="text" value="{{ old('kualitas') }}" placeholder="Contoh: Grade A" required>
                        @foreach (['Panen Aktif', 'Stok Siap', 'Jadwal Mendatang'] as $kualitas)
                            <option value="{{ $kualitas }}" @selected(old(' Kualitas, 'Panen Aktif') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>


                    @error('kualitas')
                        @enderror
                    </label>
                </div>

                <label class="produk-field" for="deskripsi">
                    Deskripsi Singkat
                    <textarea class="produk-control produk-textarea" id="deskripsi" name="deskripsi" rows="2" placeholder="Jelaskan karakteristik rasa, tekstur daging buah, dan aroma..." required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <span class="produk-field-error">{{ $message }}</span>
                    @enderror
                </label>

                <div class="produk-field">
                    <label for="gambar">Foto Produk Melon</label>
                    <div class="produk-upload-box">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 16V4"/>
                            <path d="m7 9 5-5 5 5"/>
                            <path d="M20 16.5v2A1.5 1.5 0 0 1 18.5 20h-13A1.5 1.5 0 0 1 4 18.5v-2"/>
                        </svg>
                        <p class="produk-upload-title">Unggah Foto Produk (JPG atau PNG)</p>
                        <p class="produk-upload-help">Rekomendasi rasio 4:3, maksimal 5 MB</p>
                        <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                    </div>
                    @error('gambar')
                        <span class="produk-field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="produk-form-actions">
                <a class="produk-cancel-button" href="{{ route('admin.produk.index') }}">Batal</a>
                <button class="produk-create-submit-button" type="submit">Simpan Produk</button>
            </div>
        </form>
    </div>
    @endif
