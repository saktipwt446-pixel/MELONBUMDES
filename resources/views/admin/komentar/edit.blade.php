@extends('layouts.komentar')

@section('title', 'Edit Komentar')

@section('content')
    <div class="comment-edit-page">
        <h1>Edit Komentar</h1>

        <form class="comment-edit-form" method="POST" action="{{ route('admin.komentar.update', $komentar) }}">
            @csrf
            @method('PATCH')

            @include('admin.komentar._errors')

            <p class="comment-edit-meta">
                <strong class="comment-edit-name">{{ $komentar->author_name }}</strong>
                <span class="comment-edit-date">• {{ $komentar->commented_at->locale('id')->translatedFormat('d M Y') }}</span>
                <span class="comment-edit-melon">• {{ $komentar->melon->nama }}</span>
            </p>

            <label class="comment-edit-field" for="body">
                Isi Komentar
                <textarea id="body" name="body" rows="5" required>{{ old('body', $komentar->body) }}</textarea>
            </label>
            <p class="comment-edit-note">Perubahan tampil di halaman produk jika komentar berstatus tampil publik.</p>

            <fieldset class="comment-edit-status" aria-label="Status">
                <label for="status_public">
                    <input id="status_public" name="status" type="radio" value="tampil" @checked(old('status', $komentar->status) !== 'disembunyikan') required>
                    <span>Tampil Publik</span>
                </label>
                <label for="status_hidden">
                    <input id="status_hidden" name="status" type="radio" value="disembunyikan" @checked(old('status', $komentar->status) === 'disembunyikan')>
                    <span>Disembunyikan (Draf)</span>
                </label>
            </fieldset>

            <div class="comment-edit-actions">
                <a class="form-cancel" href="{{ route('admin.komentar') }}">Batal</a>
                <button class="form-submit comment-edit-submit" type="submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
