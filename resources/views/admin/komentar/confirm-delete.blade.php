@extends('layouts.komentar')

@section('title', 'Konfirmasi Hapus Komentar')

@section('content')
    <div class="delete-confirmation">
        <h1>Hapus Komentar?</h1>
        <p><strong>{{ $komentar->author_name }}</strong><br>{{ $komentar->body }}</p>
        <p class="warning">Komentar yang dipilih akan dihapus permanen.</p>

        <form method="POST" action="{{ route('admin.komentar.destroy', $komentar) }}">
            @csrf
            @method('DELETE')
            <div class="form-actions">
                <a class="form-cancel" href="{{ route('admin.komentar') }}">Batal</a>
                <button class="form-delete" type="submit">Ya, Hapus</button>
            </div>
        </form>
    </div>
@endsection
