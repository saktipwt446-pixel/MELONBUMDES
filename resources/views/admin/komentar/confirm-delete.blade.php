@extends('layouts.admin')

@section('title', 'Konfirmasi Hapus Komentar')
@section('bodyClass', 'admin-komentar-page')
@section('shellClass', 'admin-komentar-shell')
@section('mainClass', 'admin-komentar-main')

@section('content')
    <div class="hapus-confirmation">
        <h1>Hapus Komentar?</h1>
        <p><strong>{{ $komentar->author_name }}</strong><br>{{ $komentar->body }}</p>
        <p class="hapus-warning">Komentar yang dipilih akan dihapus permanen.</p>

        <form method="POST" action="{{ route('admin.komentar.destroy', $komentar) }}">
            @csrf
            @method('DELETE')
            <div class="komentar-form-actions">
                <a class="form-cancel" href="{{ route('admin.komentar') }}">Batal</a>
                <button class="form-delete" type="submit">Ya, Hapus</button>
            </div>
        </form>
    </div>
@endsection
