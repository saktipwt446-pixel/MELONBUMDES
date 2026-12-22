@extends('layouts.komentar')

@section('title', 'Kelola Komentar Pelanggan')

@section('content')
    @if (session('success'))
        <p class="notice" role="status">{{ session('success') }}</p>
    @endif

    <div class="head">
        <h1>Kelola Komentar Pelanggan</h1>
        <button class="btn-add" type="button" data-bs-toggle="modal" data-bs-target="#createCommentModal">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Komentar
        </button>
    </div>

    <div class="stats">
        <div class="stat"><p>Total Komentar</p><b>{{ $counts['total'] }} Komentar</b></div>
        <div class="stat"><p>Tampil Publik</p><b>{{ $counts['tampil'] }} Komentar</b></div>
        <div class="stat"><p>Perlu Tinjauan</p><b>{{ $counts['tinjauan'] }} Komentar</b></div>
        <div class="stat"><p>Belum Dibalas</p><b class="red">{{ $counts['belumDibalas'] }} Komentar</b></div>
    </div>

    <div class="filter">
        <div class="tabs">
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
                    class="{{ $activeStatus === $statusKey ? 'on' : '' }}"
                    href="{{ route('admin.komentar', array_filter(['status' => $statusKey === 'semua' ? null : $statusKey, 'melon' => $selectedMelon, 'q' => $search])) }}"
                    @if ($activeStatus === $statusKey) aria-current="page" @endif
                >{{ $statusLabel }} ({{ $statusCount }})</a>
            @endforeach
        </div>

        <form id="commentFilterForm" method="GET" action="{{ route('admin.komentar') }}">
            @if ($activeStatus !== 'semua')
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif
            <select name="melon" aria-label="Jenis melon" onchange="this.form.submit()">
                <option value="" @selected($selectedMelon === null)>Semua Jenis Melon</option>
                @foreach ($melons as $melon)
                    <option value="{{ $melon->id }}" @selected((string) $selectedMelon === (string) $melon->id)>{{ $melon->nama }}</option>
                @endforeach
            </select>
            <div class="search">
                <button type="submit" aria-label="Cari">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                </button>
                <input name="q" type="search" value="{{ $search }}" placeholder="Cari nama pelanggan atau isi komen" aria-label="Cari nama pelanggan atau isi komen">
            </div>
        </form>
    </div>

    <div class="list">
        @forelse ($comments as $komentar)
            <article>
                <div class="meta">
                    <b>{{ $komentar->author_name }}</b>
                    <span>· {{ $komentar->commented_at->locale('id')->translatedFormat('d M Y') }}</span>
                    <em>· {{ $komentar->melon?->nama ?? 'Melon Golden Aroma' }}</em>
                </div>
                <p>{{ $komentar->body }}</p>
                @if ($komentar->reply)
                    <p class="comment-reply"><strong>Balasan:</strong> {{ $komentar->reply }}</p>
                @endif
                <div class="acts">
                    <a class="reply" href="{{ route('admin.komentar.reply', $komentar) }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 6 6v4"/></svg>
                        Balas
                    </a>
                    <a href="{{ route('admin.komentar.edit', $komentar) }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                        Edit
                    </a>
                    <form method="POST" action="{{ route('admin.komentar.visibility', $komentar) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $activeStatus }}">
                        <input type="hidden" name="melon" value="{{ $selectedMelon }}">
                        <input type="hidden" name="q" value="{{ $search }}">
                        <button type="submit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                @if ($komentar->status === 'disembunyikan')
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12"/><circle cx="12" cy="12" r="3"/>
                                @else
                                    <path d="M10.58 10.58a2 2 0 0 0 2.83 2.83"/>
                                    <path d="M16.68 16.68A10.94 10.94 0 0 1 12 17.5c-5 0-9.27-3.11-11-7.5a11.8 11.8 0 0 1 4.12-5.01"/>
                                    <path d="m2 2 20 20"/>
                                    <path d="M9.88 5.09A10.94 10.94 0 0 1 12 4.5c5 0 9.27 3.11 11 7.5a11.8 11.8 0 0 1-2.16 3.19"/>
                                @endif
                            </svg>
                            {{ $komentar->status === 'disembunyikan' ? 'Tampilkan' : 'Sembunyikan' }}
                        </button>
                    </form>
                    <a class="del" href="{{ route('admin.komentar.confirm-delete', $komentar) }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/></svg>
                        Hapus
                    </a>
                </div>
            </article>
        @empty
            <p class="empty">Tidak ada komentar yang cocok dengan filter.</p>
        @endforelse
    </div>

    <div class="modal fade comment-modal" id="createCommentModal" tabindex="-1" aria-labelledby="createCommentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="createCommentModalLabel">Tambah Komentar Produk</h2>
                </div>
                <form method="POST" action="{{ route('admin.komentar.store') }}">
                    @csrf
                    <div class="modal-body comment-modal-body">
                        @if ($errors->any())
                            <div class="comment-modal-errors" role="alert">
                                <strong>Periksa kembali data komentar:</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="comment-modal-field">
                            <label for="create_author_name">Nama Pelanggan <span>*</span></label>
                            <input id="create_author_name" name="author_name" type="text" value="{{ old('author_name') }}" placeholder="Contoh: Rian Hidayat" required>
                        </div>

                        <div class="comment-modal-field">
                            <label for="create_melon_id">Jenis Melon <span>*</span></label>
                            <select id="create_melon_id" name="melon_id" required>
                                <option value="">Pilih jenis melon</option>
                                @foreach ($melons as $melon)
                                    <option value="{{ $melon->id }}" @selected((string) old('melon_id') === (string) $melon->id)>{{ $melon->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="comment-modal-field">
                            <label for="create_commented_at">Tanggal Komentar <span>*</span></label>
                            <input id="create_commented_at" name="commented_at" type="date" value="{{ old('commented_at', now()->toDateString()) }}" required>
                        </div>

                        <div class="comment-modal-field">
                            <label for="create_body">Isi Komentar <span>*</span></label>
                            <textarea id="create_body" name="body" rows="4" required>{{ old('body') }}</textarea>
                        </div>

                        <fieldset class="comment-modal-field comment-modal-status">
                            <legend>Status Tampil <span class="comment-modal-required">*</span></legend>
                            <label for="create_status_public">
                                <input id="create_status_public" name="status" type="radio" value="tampil" @checked(old('status', 'tampil') !== 'disembunyikan') required>
                                Tampil Publik
                            </label>
                            <label for="create_status_hidden">
                                <input id="create_status_hidden" name="status" type="radio" value="disembunyikan" @checked(old('status') === 'disembunyikan')>
                                Disembunyikan (Draf)
                            </label>
                        </fieldset>
                    </div>
                    <div class="modal-footer comment-modal-footer">
                        <button class="comment-modal-cancel" type="button" data-bs-dismiss="modal">Batal</button>
                        <button class="comment-modal-submit" type="submit">Simpan Komentar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('createCommentModal')).show();
            });
        </script>
    @endif
@endsection