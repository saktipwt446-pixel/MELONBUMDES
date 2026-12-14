@extends('layouts.admin')

@section('title', 'Kelola Komentar Pelanggan')
@section('bodyClass', 'admin-komentar-page')
@section('shellClass', 'admin-komentar-shell')
@section('mainClass', 'admin-komentar-main')

@section('content')
    <div class="komentar-page">
        @if (session('success'))
            <p class="komentar-success" role="status">{{ session('success') }}</p>
        @endif

        <header class="komentar-header">
            <h1>Kelola Komentar Pelanggan</h1>
            <a class="tambah-komentar" href="{{ route('admin.komentar.create') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Komentar
            </a>
        </header>

        <section class="statistik-grid" aria-label="Ringkasan komentar">
            <article class="statistik-card"><span>Total Komentar</span><strong>{{ $counts['total'] }} Komentar</strong></article>
            <article class="statistik-card"><span>Tampil Publik</span><strong>{{ $counts['tampil'] }} Komentar</strong></article>
            <article class="statistik-card"><span>Perlu Tinjauan</span><strong>{{ $counts['tinjauan'] }} Komentar</strong></article>
            <article class="statistik-card"><span>Belum Dibalas</span><strong class="stat-red">{{ $counts['belumDibalas'] }} Komentar</strong></article>
        </section>

        <section class="filter-bar" aria-label="Filter komentar">
            <nav class="filter-tabs" aria-label="Status komentar">
                @foreach ([
                    'semua' => 'Semua',
                    'tampil' => 'Tampil',
                    'disembunyikan' => 'Disembunyikan',
                    'belum-dibalas' => 'Belum Dibalas',
                ] as $statusKey => $statusLabel)
                    @php
                        $statusCount = match ($statusKey) {
                            'tampil' => $counts['tampil'],
                            'disembunyikan' => $counts['disembunyikan'],
                            'belum-dibalas' => $counts['belumDibalas'],
                            default => $counts['total'],
                        };
                    @endphp
                    <a
                        class="filter-tab {{ $activeStatus === $statusKey ? 'active' : '' }}"
                        href="{{ route('admin.komentar', array_filter(['status' => $statusKey === 'semua' ? null : $statusKey, 'melon' => $selectedMelon, 'q' => $search])) }}"
                        @if ($activeStatus === $statusKey) aria-current="page" @endif
                    >{{ $statusLabel }} ({{ $statusCount }})</a>
                @endforeach
            </nav>

            <form class="filter-tools" method="GET" action="{{ route('admin.komentar') }}">
                <input type="hidden" name="status" value="{{ $activeStatus === 'semua' ? '' : $activeStatus }}">
                <select name="melon" aria-label="Filter jenis melon">
                    <option value="">Semua Jenis Melon</option>
                    @foreach ($melons as $melon)
                        <option value="{{ $melon->id }}" @selected($selectedMelon === $melon->id)>{{ $melon->nama }}</option>
                    @endforeach
                </select>
                <label class="search-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <span class="sr-only">Cari komentar</span>
                    <input name="q" type="search" value="{{ $search }}" placeholder="Cari nama pelanggan atau isi komen">
                    <button type="submit" aria-label="Cari">Cari</button>
                </label>
            </form>
        </section>

        <section class="komentar-list" aria-label="Daftar komentar pelanggan">
            @forelse ($comments as $komentar)
                <article class="komentar-item">
                    <div class="komentar-meta">
                        <strong class="komentar-nama">{{ $komentar->author_name }}</strong>
                        <span class="komentar-tanggal">{{ $komentar->commented_at->locale('id')->translatedFormat('d M Y') }}</span>
                        <span class="komentar-produk">{{ $komentar->melon?->nama ?? 'Melon Golden Aroma' }}</span>
                    </div>
                    <p class="komentar-isi">{{ $komentar->body }}</p>
                    @if ($komentar->reply)
                        <p class="komentar-balasan"><strong>Balasan:</strong> {{ $komentar->reply }}</p>
                    @endif
                    <div class="komentar-actions">
                        <a class="aksi-komentar aksi-balas" href="{{ route('admin.komentar.reply', $komentar) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 6 6v4"/></svg>
                            Balas
                        </a>
                        <a class="aksi-komentar" href="{{ route('admin.komentar.edit', $komentar) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.komentar.visibility', $komentar) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $activeStatus }}">
                            <input type="hidden" name="melon" value="{{ $selectedMelon }}">
                            <input type="hidden" name="q" value="{{ $search }}">
                            <button class="aksi-komentar" type="submit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    @if ($komentar->status === 'disembunyikan')
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12"/><circle cx="12" cy="12" r="3"/>
                                    @else
                                        <path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                    @endif
                                </svg>
                                {{ $komentar->status === 'disembunyikan' ? 'Tampilkan' : 'Sembunyikan' }}
                            </button>
                        </form>
                        <a class="aksi-komentar aksi-hapus" href="{{ route('admin.komentar.confirm-delete', $komentar) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/></svg>
                            Hapus
                        </a>
                    </div>
                </article>
            @empty
                <p class="kosong">Tidak ada komentar yang cocok dengan filter.</p>
            @endforelse
        </section>
    </div>
@endsection
