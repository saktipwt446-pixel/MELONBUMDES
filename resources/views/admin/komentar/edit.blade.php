@extends('layouts.komentar')

@section('title', 'Edit Komentar')

@section('content')
    <div class="form-page">
        <a class="form-back" href="{{ route('admin.komentar') }}">← Kembali ke Kelola Komentar</a>
        <h1>Edit Komentar</h1>

        @include('admin.komentar._form', [
            'action' => route('admin.komentar.update', $komentar),
            'method' => 'PATCH',
            'submitLabel' => 'Simpan Perubahan',
            'komentar' => $komentar,
        ])
    </div>
@endsection
