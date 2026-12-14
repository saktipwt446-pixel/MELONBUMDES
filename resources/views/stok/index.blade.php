<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok & Barang Masuk - Melon Golden</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; background: #f7f7eb; color: #20251f; }
        .sidebar { position: fixed; inset: 0 auto 0 0; width: 205px; padding: 22px 15px; background: #285b35; color: #fff; display: flex; flex-direction: column; }
        .brand { display: flex; align-items: center; gap: 10px; margin: 0 0 38px 2px; }
        .brand-logo { width: 34px; height: 34px; border-radius: 50%; background: #f6f7e9; color: #65934c; display: grid; place-items: center; font-size: 20px; }
        .brand strong { display: block; color: #f1df70; font-size: 14px; letter-spacing: .2px; }
        .brand small { display: block; margin-top: 3px; font-size: 8px; letter-spacing: 1px; color: #dce9d9; }
        .nav a, .bottom-nav a { display: flex; align-items: center; gap: 10px; color: #e5eee4; text-decoration: none; font-size: 12px; padding: 11px 10px; border-radius: 9px; margin: 3px 0; }
        .nav a.active, .nav a:hover { background: #477b50; color: white; }
        .nav-icon { width: 14px; text-align: center; opacity: .9; }
        .bottom-nav { margin-top: auto; }
        .main { margin-left: 205px; padding: 30px 28px 45px; }
        h1 { font-size: 27px; margin: 0 0 5px; font-weight: 700; }
        .subtitle { color: #7a8076; font-size: 12px; margin: 0 0 23px; }
        .panel { background: #ecefe5; border-radius: 13px; padding: 20px; margin-bottom: 18px; box-shadow: 0 3px 14px rgba(45,70,40,.035); }
        .panel h2 { font-size: 16px; margin: 0 0 5px; }
        .panel-desc { color: #858b80; font-size: 11px; margin: 0 0 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 13px; }
        label { display: block; font-size: 11px; font-weight: 700; margin: 0 0 7px; }
        input, select { width: 100%; height: 39px; padding: 0 12px; border: 1px solid #e2e6dd; border-radius: 9px; background: #fff; color: #30372f; font-size: 11px; outline: none; }
        input:focus, select:focus { border-color: #5c9366; box-shadow: 0 0 0 2px rgba(66,125,76,.1); }
        .notes-row { display: grid; grid-template-columns: 1fr auto; gap: 12px; align-items: end; margin-top: 14px; }
        .btn { border: 0; border-radius: 9px; padding: 12px 17px; cursor: pointer; font-size: 11px; font-weight: 700; }
        .btn-primary { background: #174a2c; color: #fff; height: 39px; white-space: nowrap; }
        .btn-primary:hover { background: #23643a; }
        .table-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 15px; }
        .table-head h2 { margin: 0; }
        .table-head span { color: #7b8278; font-size: 10px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 760px; background: transparent; }
        th { text-align: left; color: #697166; font-size: 10px; font-weight: 700; padding: 12px 9px; background: rgba(255,255,255,.55); }
        td { padding: 14px 9px; font-size: 10px; border-bottom: 1px solid #e0e5dc; vertical-align: middle; }
        tr:last-child td { border-bottom: 0; }
        .type { display: inline-block; padding: 4px 8px; border-radius: 20px; font-size: 9px; font-weight: 700; }
        .masuk { color: #16834c; background: #d9f2df; }
        .keluar { color: #a56c14; background: #fff0c9; }
        .positive { color: #17834b; font-weight: 700; }
        .negative { color: #a65b2b; font-weight: 700; }
        .actions { display: flex; gap: 6px; }
        .btn-small { padding: 6px 9px; border-radius: 7px; border: 1px solid #e1e5dc; background: white; color: #3e493d; font-size: 9px; cursor: pointer; }
        .btn-delete { color: #b54b4b; }
        .empty { text-align: center; color: #8a9087; padding: 25px; }
        @media (max-width: 850px) {
            .sidebar { width: 170px; }
            .main { margin-left: 170px; padding: 24px 18px; }
            .form-grid { grid-template-columns: repeat(2, minmax(0,1fr)); }
        }
        @media (max-width: 560px) {
            .sidebar { position: static; width: 100%; min-height: auto; }
            .brand { margin-bottom: 15px; }
            .nav { display: grid; grid-template-columns: repeat(2,1fr); }
            .bottom-nav { display: none; }
            .main { margin-left: 0; padding: 22px 14px; }
            h1 { font-size: 23px; }
            .form-grid { grid-template-columns: 1fr; }
            .notes-row { grid-template-columns: 1fr; }
            .btn-primary { width: 100%; }
        }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="brand">
        <div class="brand-logo">♧</div>
        <div><strong>Melon Golden</strong><small>DASH PENGELOLA</small></div>
    </div>
    <nav class="nav">
        <a href="#"><span class="nav-icon">⌂</span>Ringkasan</a>
        <a href="#"><span class="nav-icon">♧</span>Produk & Jadwal Panen</a>
        <a class="active" href="#"><span class="nav-icon">▣</span>Stok & Barang Masuk</a>
        <a href="#"><span class="nav-icon">▤</span>Kelola Pesanan</a>
        <a href="#"><span class="nav-icon">◉</span>Kelola Komentar</a>
        <a href="#"><span class="nav-icon">▥</span>Laporan</a>
    </nav>
    <div class="bottom-nav">
        <a href="#"><span class="nav-icon">▧</span>Lihat Toko</a>
        <a href="#"><span class="nav-icon">↪</span>Keluar</a>
    </div>
</aside>

<main class="main">
    <h1>Stok & Barang Masuk</h1>
    <p class="subtitle">Catat penambahan hasil panen greenhouse dan pantau seluruh mutasi stok keluar-masuk.</p>

    <section class="panel">
        <h2>Catat Stok Masuk Hasil Panen</h2>
        <p class="panel-desc">Tambahkan hasil panen terbaru ke inventaris siap jual per varietas.</p>
        <form id="stockForm">
            <div class="form-grid">