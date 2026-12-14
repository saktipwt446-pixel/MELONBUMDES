@extends('layouts.admin')

@section('title', 'Ubah Produk & Jadwal Panen — Melon Golden')

@section('content')
<div class="produk-edit-page">
    <div class="produk-edit-header">
        <div>
            <h1 class="produk-edit-title">
                Ubah Produk &amp; Jadwal Panen
            </h1>
            <p class="produk-edit-subtitle">
                Perbarui informasi varietas melon, harga per kilogram, stok, dan jadwal panen greenhouse
            </p>
        </div>

        <a
            href="{{ route('admin.produk.index') }}"
            class="produk-edit-back"
        >
            <svg class="produk-icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"/>
                <path d="m12 19-7-7 7-7"/>
            </svg>
            Kembali ke Produk &amp; Jadwal Panen
        </a>
    </div>

    <div class="produk-edit-layout">
        <section aria-labelledby="judul-detail-produk" class="produk-edit-card produk-edit-form-card">
            <header>
                <h2 id="judul-detail-produk" class="produk-edit-section-title">
                    Detail Produk &amp; Jadwal Panen
                </h2>
                <p class="produk-edit-section-help">
                    Perubahan akan langsung tampil pada katalog pelanggan setelah disimpan.
                </p>
            </header>

            <form
                method="POST"
                action="{{ route('admin.produk.update', $produk) }}"
                enctype="multipart/form-data"
                class="produk-edit-fields"
            >
                @csrf
                @method('PUT')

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

                <div>
                    <label for="nama" class="produk-edit-label">
                        Nama Varietas Melon
                    </label>
                    <input
                        id="nama"
                        name="nama"
                        type="text"
                        value="{{ old('nama', $produk->nama) }}"
                        required
                        class="produk-edit-control"
                    >
                    @error('nama')
                        <p class="produk-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="produk-edit-grid produk-edit-grid-two">
                    <div>
                        <label for="greenhouse" class="produk-edit-label">
                            Lokasi Greenhouse
                        </label>
                        <div class="produk-edit-select-wrap">
                            <select
                                id="greenhouse"
                                name="greenhouse"
                                required
                                class="produk-edit-control produk-edit-select"
                            >
                                <option value="Greenhouse 01" @selected(old('greenhouse', $produk->greenhouse) === 'Greenhouse 01')>Greenhouse 01</option>
                                <option value="Greenhouse 02" @selected(old('greenhouse', $produk->greenhouse) === 'Greenhouse 02')>Greenhouse 02</option>
                                <option value="Greenhouse 03" @selected(old('greenhouse', $produk->greenhouse) === 'Greenhouse 03')>Greenhouse 03</option>
                            </select>
                            <svg class="produk-edit-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </div>
                        @error('greenhouse')
                            <p class="produk-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jadwal_panen" class="produk-edit-label">
                            Jadwal Panen
                        </label>
                        <input
                            id="jadwal_panen"
                            name="jadwal_panen"
                            type="date"
                            value="{{ old('jadwal_panen', optional($produk->jadwal_panen)->format('Y-m-d')) }}"
                            required
                            class="produk-edit-control"
                        >
                        @error('jadwal_panen')
                            <p class="produk-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="produk-edit-grid produk-edit-grid-two">
                    <div>
                        <label for="harga_per_kg" class="produk-edit-label">
                            Harga per Kilogram (Rp)
                        </label>
                        <div class="produk-edit-price-control">
                            <span class="produk-edit-price-prefix">Rp</span>
                            <input
                                id="harga_per_kg"
                                name="harga_per_kg"
                                type="number"
                                min="0"
                                step="500"
                                value="{{ old('harga_per_kg', $produk->harga_per_kg) }}"
                                required
                                class="produk-edit-price-input"
                            >
                            <span class="produk-edit-price-suffix">/ kg</span>
                        </div>
                        @error('harga_per_kg')
                            <p class="produk-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stok_kg" class="produk-edit-label">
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
                            class="produk-edit-control"
                        >
                        @error('stok_kg')
                            <p class="produk-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <span class="produk-edit-label">
                        Status Ketersediaan
                    </span>
                    <div class="produk-status-options">
                        @foreach (['Panen Aktif', 'Stok Siap', 'Jadwal Mendatang'] as $opsiStatus)
                            <label class="produk-status-radio">
                                <input
                                    type="radio"
                                    name="status"
                                    value="{{ $opsiStatus }}"
                                    @checked(old('status', $produk->status) === $opsiStatus)
                                    required
                                    class="produk-status-radio-input"
                                >
                                <span class="produk-status-option">
                                    {{ $opsiStatus }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('status')
                        <p class="produk-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="produk-edit-grid produk-edit-grid-three">
                    <div>
                        <label for="tingkat_manis" class="produk-edit-label">
                            Tingkat Manis
                        </label>
                        <input
                            id="tingkat_manis"
                            name="tingkat_manis"
                            type="text"
                            value="{{ old('tingkat_manis', $produk->tingkat_manis) }}"
                            placeholder="14,5° Brix"
                            required
                            class="produk-edit-control"
                        >
                        @error('tingkat_manis')
                            <p class="produk-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="estimasi_berat" class="produk-edit-label">
                            Bobot Rata-rata
                        </label>
                        <input
                            id="estimasi_berat"
                            name="estimasi_berat"
                            type="text"
                            value="{{ old('estimasi_berat', $produk->estimasi_berat) }}"
                            placeholder="1,4 – 1,8 kg"
                            required
                            class="produk-edit-control"
                        >
                        @error('estimasi_berat')
                            <p class="produk-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kualitas" class="produk-edit-label">
                            Kualitas
                        </label>
                        <input
                            id="kualitas"
                            name="kualitas"
                            type="text"
                            value="{{ old('kualitas', $produk->kualitas) }}"
                            placeholder="Grade A"
                            required
                            class="produk-edit-control"
                        >
                        @error('kualitas')
                            <p class="produk-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="produk-edit-label">
                        Deskripsi Singkat &amp; Karakteristik
                    </label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="2"
                        required
                        class="produk-edit-control produk-edit-textarea"
                    >{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="produk-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <span class="produk-edit-label">
                        Foto Produk
                    </span>
                    <div class="produk-current-image">
                        <div class="produk-current-image-info">
                            <div class="produk-image-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                                    <circle cx="9" cy="9" r="2"/>
                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                                </svg>
                            </div>
                            <div class="produk-current-image-copy">
                                <p class="produk-current-image-name">
                                    {{ basename($produk->gambar ?? 'melon-golden-aroma.jpg') }}
                                </p>
                                <p class="produk-current-image-help">
                                    Rasio 4:3, maksimal 5 MB
                                </p>
                            </div>
                        </div>

                        <label
                            for="gambar"
                            class="produk-change-image"
                        >
                            <svg class="produk-icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                            class="produk-sr-only"
                        >
                    </div>
                    @error('gambar')
                        <p class="produk-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="produk-edit-form-actions">
                    <a
                        href="{{ route('admin.produk.index') }}"
                        class="produk-cancel-button"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="produk-submit-button"
                    >
                        <svg class="produk-icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        <div class="produk-edit-aside">
            <section aria-labelledby="judul-pratinjau" class="produk-edit-card produk-preview-card">
                <header>
                    <h2 id="judul-pratinjau" class="produk-edit-section-title produk-preview-title">
                        Pratinjau Tampilan Katalog
                    </h2>
                </header>

                <article class="produk-preview-product">
                    <div class="produk-preview-image">
                        <img
                            src="{{ asset(str_starts_with($produk->gambar, 'images/') ? $produk->gambar : 'images/'.$produk->gambar) }}"
                            alt="{{ $produk->nama }}"
                            class="produk-preview-photo"
                        >
                        <span class="produk-preview-status">
                            {{ $produk->status }}
                        </span>
                    </div>

                    <div class="produk-preview-copy">
                        <h3 class="produk-preview-name">
                            {{ $produk->nama }}
                        </h3>
                        <p class="produk-preview-description">
                            {{ $produk->deskripsi }} &bull; Stok: {{ $produk->stok_kg }} kg
                        </p>
                        <p class="produk-preview-price">
                            Rp{{ number_format($produk->harga_per_kg, 0, ',', '.') }} / kg
                        </p>
                    </div>
                </article>
            </section>

            <section aria-labelledby="judul-visibilitas" class="produk-edit-card produk-visibility-card">
                <h2 id="judul-visibilitas" class="produk-edit-section-title produk-visibility-title">
                    Pengaturan Visibilitas Produk
                </h2>
                <p class="produk-visibility-help">
                    Menghapus produk akan menghapusnya secara permanen dari katalog.
                </p>

                <form method="POST" action="{{ route('admin.produk.destroy', $produk) }}" class="produk-delete-form">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="produk-delete-product-button"
                    >
                        <svg class="produk-icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
