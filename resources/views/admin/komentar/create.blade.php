@extends('layouts.admin')

@section('title', 'Tambah Komentar')
@section('bodyClass', 'admin-komentar-page')
@section('shellClass', 'admin-komentar-shell')
@section('mainClass', 'admin-komentar-main')

@section('content')
    <div class="komentar-form-page">
        <a class="komentar-back" href="{{ route('admin.komentar') }}">← Kembali ke Kelola Komentar</a>
        <h1>Tambah Komentar</h1>

        @include('admin.komentar._form', [
            'action' => route('admin.komentar.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Komentar',
            'komentar' => null,
        ])
    </div>
@endsection
