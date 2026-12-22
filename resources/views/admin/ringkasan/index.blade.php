<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#315C35">
    <title>Admin Ringkasan — Melon Golden</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-ringkasan.css') }}">
</head>
<body>
    <aside class="side">
        <div class="brand">
            <img src="{{ asset('images/logo-melon-golden.jpeg') }}" alt="Logo Melon Golden">
            <div>
                <strong>Melon Golden</strong>
                <span>DASH PENGELOLA</span>
            </div>
        </div>

        <nav class="menu" aria-label="Navigasi admin">
            <a class="on" href="{{ route('admin.ringkasan') }}" aria-current="page">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="7" height="7" x="3" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="14" rx="1.5"/><rect width="7" height="7" x="3" y="14" rx="1.5"/>
                </svg>
                Ringkasan
            </a>
            <a href="{{ route('admin.produk.index') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m10 11 11 .9a1 1 0 0 1 .8 1.1l-.665 4.158a1 1 0 0 1-.988.842H20"/><path d="M16 18h-5"/><path d="M18 5a1 1 0 0 0-1 1v5.573"/><path d="M3 4h8.129a1 1 0 0 1 .99.863L13 11.246"/><path d="M4 11V4"/><path d="M7 15h.01"/><path d="M8 10.1V4"/><circle cx="18" cy="18" r="2"/><circle cx="7" cy="15" r="5"/>
                </svg>
                Produk &amp; Jadwal Panen
            </a>
            <a href="#" aria-disabled="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"/><path d="m7.5 4.27 9 5.15"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="m17 17.5 1 1 2-2"/>
                </svg>
                Stok &amp; Barang Masuk
            </a>
            <a href="#" aria-disabled="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                Kelola Pesanan
            </a>
            <a href="{{ route('admin.komentar') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M13 8H7"/><path d="M17 12H7"/>
                </svg>
                Kelola Komentar
            </a>
            <a href="#" aria-disabled="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 20h18"/><rect width="3.5" height="6" x="5" y="11" rx=".75"/><rect width="3.5" height="9" x="10.25" y="8" rx=".75"/><rect width="3.5" height="12" x="15.5" y="5" rx=".75"/>
                </svg>
                Laporan
            </a>
        </nav>

        <nav class="menu bottom" aria-label="Tautan toko dan akun">
            <a href="{{ route('katalog.index') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 9l1.5-5h15L21 9"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M5 11.5V19a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7.5"/><path d="M10 21v-4a2 2 0 0 1 4 0v4"/>
                </svg>
                Lihat Toko
            </a>
            <a href="{{ route('katalog.index') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M11 4h6a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6"/><path d="M15 12H4"/><path d="m8 8-4 4 4 4"/>
                </svg>
                Keluar
            </a>
        </nav>
    </aside>

    <main class="page">
        <header class="page-header">
            <h1>Ringkasan Penjualan &amp; Panen</h1>
            <p>BUMDes Berseri, Desa Kebocoran • Periode Desember 2026</p>
        </header>

        <section class="metrics" aria-label="Ringkasan bulan ini">
            <article class="metric">
                <p>Pendapatan Bulan Ini</p>
                <strong>Rp{{ number_format($metrics['revenue'], 0, ',', '.') }}</strong>
            </article>
            <article class="metric">
                <p>Total Transaksi</p>
                <strong>{{ number_format($metrics['transactions'], 0, ',', '.') }} Transaksi</strong>
            </article>
            <article class="metric">
                <p>Stok Siap Kirim</p>
                <strong>{{ number_format($metrics['readyStock'], 0, ',', '.') }} kg</strong>
            </article>
            <article class="metric">
                <p>Total Komentar</p>
                <strong>{{ number_format($metrics['comments'], 0, ',', '.') }} Komentar</strong>
            </article>
        </section>

        <section class="dashboard-grid" aria-label="Rincian panen dan transaksi">
            <article class="harvest-card">
                <h2>Volume Panen &amp; Penjualan</h2>
                <p class="card-subtitle">Distribusi per varietas (kg) minggu ini</p>

                <div class="harvest-list">
                    @foreach ($harvestVolumes as $volume)
                        <div class="harvest-item {{ $volume['class'] }}">
                            <div class="harvest-labels">
                                <span>{{ $volume['name'] }}</span>
                                <strong>{{ number_format($volume['kilograms'], 0, ',', '.') }} kg</strong>
                            </div>
                            <div class="progress-track" role="img" aria-label="{{ $volume['name'] }} {{ $volume['kilograms'] }} kg">
                                <div class="progress-fill {{ $volume['class'] }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>

            <section class="transactions-card" aria-labelledby="transactions-title">
                <header class="transactions-header">
                    <h2 id="transactions-title">Transaksi Terbaru</h2>
                    <a href="{{ route('admin.komentar') }}" class="view-all">Lihat Semua</a>
                </header>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Jenis Melon</th>
                                <th scope="col">Pelanggan</th>
                                <th scope="col" class="total-column">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentTransactions as $transaction)
                                <tr class="{{ $transaction['customer'] === 'Toko Buah Segar Jaya (Reseller)' ? 'reseller-row' : '' }}">
                                    <td class="melon-cell">{{ $transaction['variety'] }}</td>
                                    <td>
                                        @if ($transaction['customer'] === 'Toko Buah Segar Jaya (Reseller)')
                                            <span class="customer-name-reseller">Toko Buah Segar<br>Jaya (Reseller)</span>
                                        @else
                                            <span>{{ $transaction['customer'] }}</span>
                                        @endif
                                    </td>
                                    <td class="amount-cell">Rp{{ number_format($transaction['total'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </section>
    </main>
</body>
</html>