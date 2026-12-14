@extends('layouts.admin')

@section('title', 'Balas Komentar')
@section('bodyClass', 'admin-komentar-page')
@section('shellClass', 'admin-komentar-shell')
@section('mainClass', 'admin-komentar-main')

@section('content')
    <div class="komentar-form-page">
        <a class="komentar-back" href="{{ route('admin.komentar') }}">← Kembali ke Kelola Komentar</a>
        <h1>Balas Komentar</h1>

        <article class="komentar-preview">
            <strong>{{ $komentar->author_name }}</strong>
            <p>{{ $komentar->body }}</p>
        </article>

        <form class="komentar-form" method="POST" action="{{ route('admin.komentar.reply.update', $komentar) }}">
            @csrf
            @method('PATCH')

            @include('admin.komentar._errors')

            <label for="reply">Isi balasan
                <textarea id="reply" name="reply" rows="5" required>{{ old('reply', $komentar->reply) }}</textarea>
            </label>

            <div class="komentar-form-actions">
                <a class="form-cancel" href="{{ route('admin.komentar') }}">Batal</a>
                <button class="form-submit" type="submit">Simpan Balasan</button>
            </div>
        </form>
    </div>
@endsection
