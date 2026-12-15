@extends('layouts.komentar')

@section('title', 'Tambah Komentar')

@section('content')
    <div class="form-page">
        <a class="form-back" href="{{ route('admin.komentar') }}">← Kembali ke Kelola Komentar</a>
        <h1>Tambah Komentar</h1>

        @include('admin.komentar._form', [
            'action' => route('admin.komentar.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Komentar',
            'komentar' => null,
        ])
    </div>
@endsection
