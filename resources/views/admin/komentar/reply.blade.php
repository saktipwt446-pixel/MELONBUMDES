@extends('layouts.komentar')

@section('title', 'Balas Komentar')

@section('content')
    <div class="form-page">
        <a class="form-back" href="{{ route('admin.komentar') }}">← Kembali ke Kelola Komentar</a>
        <h1>Balas Komentar</h1>

        <article class="form-preview">
            <strong>{{ $komentar->author_name }}</strong>
            <p>{{ $komentar->body }}</p>
        </article>

        <form class="comment-form" method="POST" action="{{ route('admin.komentar.reply.update', $komentar) }}">
            @csrf
            @method('PATCH')

            @include('admin.komentar._errors')

            <label for="reply">Isi balasan
                <textarea id="reply" name="reply" rows="5" required>{{ old('reply', $komentar->reply) }}</textarea>
            </label>

            <div class="form-actions">
                <a class="form-cancel" href="{{ route('admin.komentar') }}">Batal</a>
                <button class="form-submit" type="submit">Simpan Balasan</button>
            </div>
        </form>
    </div>
@endsection
