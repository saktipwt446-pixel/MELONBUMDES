@extends('layouts.admin')

@section('title', 'Laporan Penjualan & Panen Melon')

@section('content')
    <style>
        #report-preview[hidden] {
            display: none;
        }

        @media print {
            @page {
                margin: 14mm;
            }

            body {
                background: #fff !important;
            }

            aside,
            .no-print,
            .report-page-content {
                display: none !important;
            }

            main {
                padding: 0 !important;
                background: #fff !important;
            }

            #report-preview {
                position: static !important;
                display: block !important;
                overflow: visible !important;
                padding: 0 !important;
                background: #fff !important;
            }

            #report-preview[hidden] {
                display: none !important;
            }

            .report-document {
                width: 100% !important;
                max-width: none !important;
                max-height: none !important;
                overflow: visible !important;
                border: 0 !important;
                border-radius: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
            }

            .report-section,
            tr {
                break-inside: avoid;
            }
        }
    </style>

    <div class="report-page-content space-y-6 font-sans">
        <header>
            <h1 class="text-[28px] font-bold tracking-[-0.02em] text-[#111827] sm:text-[32px]">Laporan Penjualan &amp; Panen Melon</h1>
            <p class="mt-1 text-sm text-[#6B7280]">Rekapitulasi transaksi penjualan, volume panen terjual, dan sisa stok siap jual BUMDes Berseri.</p>
        </header>

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-col items-stretch justify-between gap-4 rounded-xl bg-[#E8EDE2] px-5 py-5 sm:flex-row sm:items-end sm:px-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:gap-5">
                <label class="block text-xs font-semibold text-[#1F2937]" for="start-date">
                    <span class="mb-1.5 block">Dari Tanggal</span>
                    <input
                        id="start-date"
                        class="w-full rounded-lg border border-[#DCE3D5] bg-white px-4 py-2.5 text-sm font-normal text-[#1F2937] outline-none focus:border-[#52764A] focus:ring-2 focus:ring-[#52764A]/15 sm:w-[230px]"
                        type="date"
                        name="start_date"
                        value="{{ $startDate }}"
                        required
                        onchange="this.form.requestSubmit()"
                    >
                </label>
                <label class="block text-xs font-semibold text-[#1F2937]" for="end-date">
                    <span class="mb-1.5 block">Sampai Tanggal</span>
                    <input
                        id="end-date"
                        class="w-full rounded-lg border border-[#DCE3D5] bg-white px-4 py-2.5 text-sm font-normal text-[#1F2937] outline-none focus:border-[#52764A] focus:ring-2 focus:ring-[#52764A]/15 sm:w-[230px]"
                        type="date"
                        name="end_date"
                        value="{{ $endDate }}"
                        required
                        onchange="this.form.requestSubmit()"
                    >
                </label>
            </div>
            <button class="inline-flex items-center justify-center gap-2 self-start rounded-lg border border-[#DCE3D5] bg-white px-4 py-2.5 text-sm font-medium text-[#1F2937] shadow-sm transition hover:bg-gray-50 sm:self-auto" type="button" onclick="openReportPreview()">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 9V2h12v7"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <path d="M6 14h12v8H6z"/>
                    <path d="M18 12h.01"/>
                </svg>
                Cetak
            </button>
        </form>

        <section class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3" aria-label="Ringkasan laporan penjualan">
            <article class="rounded-xl bg-[#E8EDE2] px-6 py-5">
                <p class="mb-2 text-xs text-[#4B5563]">Total Pendapatan</p>
                <p class="text-2xl font-bold text-[#1E5629]">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </article>
            <article class="rounded-xl bg-[#E8EDE2] px-6 py-5">
                <p class="mb-2 text-xs text-[#4B5563]">Total Melon Terjual</p>
                <p class="text-2xl font-bold text-[#111827]">{{ rtrim(rtrim(number_format((float) $totalSoldKg, 2, ',', '.'), '0'), ',') }} kg</p>
            </article>
            <article class="rounded-xl bg-[#E8EDE2] px-6 py-5">
                <p class="mb-2 text-xs text-[#4B5563]">Transaksi Selesai</p>
                <p class="text-2xl font-bold text-[#111827]">{{ $completedOrdersCount }} Pesanan</p>
            </article>
        </section>

        <section class="overflow-hidden rounded-xl bg-[#E8EDE2] px-5 py-5 sm:px-6" aria-label="Rekap penjualan per varietas">
            <div class="mb-4 flex flex-col justify-between gap-1 sm:flex-row sm:items-center">
                <h2 class="text-base font-bold text-[#111827] sm:text-lg">Rekap Penjualan per Varietas</h2>
                <p class="text-xs text-[#6B7280]">Periode {{ $periodLabel }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] border-collapse text-sm">
                    <caption class="sr-only">Rekap penjualan dan stok melon berdasarkan varietas</caption>
                    <thead>
                        <tr class="border-b border-[#D5DDCF] text-xs font-medium text-[#6B7280]">
                            <th class="py-3 text-left" scope="col">Varietas Melon</th>
                            <th class="px-3 py-3 text-center" scope="col">Terjual</th>
                            <th class="px-3 py-3 text-center" scope="col">Harga/kg</th>
                            <th class="px-3 py-3 text-right" scope="col">Pendapatan</th>
                            <th class="py-3 pl-3 text-right" scope="col">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D5DDCF]">
                        @forelse ($varietyRows as $row)
                            <tr>
                                <td class="py-4 font-semibold text-[#111827]">{{ $row['variety'] }}</td>
                                <td class="px-3 py-4 text-center font-semibold text-[#111827]">{{ rtrim(rtrim(number_format((float) $row['sold_kg'], 2, ',', '.'), '0'), ',') }} kg</td>
                                <td class="whitespace-nowrap px-3 py-4 text-center text-[#4B5563]">Rp{{ number_format($row['price_per_kg'], 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-3 py-4 text-right font-bold text-[#1E5629]">Rp{{ number_format($row['revenue'], 0, ',', '.') }}</td>
                                <td class="py-4 pl-3 text-right">
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-[#D8F3DC] px-3 py-1 text-xs font-semibold text-[#1E7E34]">{{ rtrim(rtrim(number_format((float) $row['remaining_stock_kg'], 2, ',', '.'), '0'), ',') }} kg</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-10 text-center text-sm text-[#6B7280]" colspan="5">Belum ada data varietas untuk ditampilkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    @php
        $totalReportedKg = $varietyRows->sum('sold_kg');
        $totalReportedRevenue = $varietyRows->sum('revenue');
        $totalRemainingStockKg = $varietyRows->sum('remaining_stock_kg');
    @endphp

    <div id="report-preview" hidden class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="report-document-title">
        <article class="report-document max-h-[94vh] w-full max-w-[1000px] overflow-y-auto rounded-2xl bg-white p-5 shadow-2xl sm:p-8 lg:p-10">
            <header class="report-section flex flex-col justify-between gap-5 border-b border-[#E5E7EB] pb-5 sm:flex-row sm:items-start">
                <div class="flex min-w-0 items-start gap-3">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full border border-[#DCE7D5] bg-[#ECFDF3] p-1">
                        <img class="h-full w-full object-contain" src="{{ asset('images/logo-melon-golden.jpeg') }}" alt="">
                    </span>
                    <div class="min-w-0">
                        <p class="text-lg font-bold text-[#164225]">Melon Golden</p>
                        <p class="mt-0.5 text-sm text-[#4B5563]"><strong class="font-semibold text-[#374151]">BUMDes Berseri</strong> <span aria-hidden="true">•</span> Desa Kebocoran</p>
                        <p class="mt-1 text-xs leading-relaxed text-[#6B7280]">Desa Kebocoran, Kec. Kedungbanteng, Kab. Banyumas, Jawa Tengah</p>
                    </div>
                </div>
                <div class="no-print flex shrink-0 items-center gap-2 sm:justify-end">
                    <button class="rounded-lg p-2 text-xl leading-none text-[#6B7280] hover:bg-gray-100 hover:text-[#374151]" type="button" aria-label="Tutup pratinjau" onclick="closeReportPreview()">&times;</button>
                    <button class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#1B3D24] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#16331E]" type="button" onclick="window.print()">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 9V2h12v7"/>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                            <path d="M6 14h12v8H6z"/>
                            <path d="M18 12h.01"/>
                        </svg>
                        Unduh PDF / Cetak Dokumen
                    </button>
                </div>
            </header>

            <section class="report-section pt-6">
                <h2 id="report-document-title" class="text-2xl font-bold tracking-tight text-[#111827] sm:text-[28px]">Laporan Penjualan &amp; Panen</h2>
                <div class="mt-3 flex flex-wrap gap-x-6 gap-y-2 text-xs text-[#6B7280] sm:text-sm">
                    <p>Periode: <strong class="font-semibold text-[#374151]">{{ $periodLabel }}</strong></p>
                    <p>Filter: <strong class="font-semibold text-[#374151]">Semua Varietas, Semua Pembeli</strong></p>
                    <p>Transaksi Selesai: <strong class="font-semibold text-[#374151]">{{ $completedOrdersCount }} Pesanan</strong></p>
                </div>
            </section>

            <section class="report-section mt-7">
                <h3 class="mb-3 text-base font-bold text-[#111827]">Rekap Penjualan per Varietas</h3>
                <div class="overflow-x-auto rounded-lg">
                    <table class="w-full min-w-[690px] border-collapse text-xs sm:text-sm">
                        <caption class="sr-only">Rekap penjualan melon per varietas dalam periode {{ $periodLabel }}</caption>
                        <thead class="bg-[#F3F4F6] text-[#6B7280]">
                            <tr>
                                <th class="px-3 py-3 text-left font-semibold sm:px-4" scope="col">Varietas Melon</th>
                                <th class="px-3 py-3 text-right font-semibold" scope="col">Terjual</th>
                                <th class="px-3 py-3 text-right font-semibold" scope="col">Harga/kg</th>
                                <th class="px-3 py-3 text-right font-semibold" scope="col">Total Pendapatan</th>
                                <th class="px-3 py-3 text-right font-semibold sm:px-4" scope="col">Sisa Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB]">
                            @forelse ($varietyRows as $row)
                                <tr>
                                    <td class="px-3 py-4 font-semibold text-[#111827] sm:px-4">{{ $row['variety'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-right text-[#374151]">{{ rtrim(rtrim(number_format((float) $row['sold_kg'], 2, ',', '.'), '0'), ',') }} kg</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-right text-[#4B5563]">Rp{{ number_format($row['price_per_kg'], 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-right font-bold text-[#1E5629]">Rp{{ number_format($row['revenue'], 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-right text-[#374151] sm:px-4">{{ rtrim(rtrim(number_format((float) $row['remaining_stock_kg'], 2, ',', '.'), '0'), ',') }} kg</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-8 text-center text-sm text-[#6B7280]" colspan="5">Belum ada data varietas untuk ditampilkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="bg-[#EDF5EE] font-bold text-[#1E5631]">
                                <th class="px-3 py-4 text-left sm:px-4" scope="row">Total</th>
                                <td class="whitespace-nowrap px-3 py-4 text-right">{{ rtrim(rtrim(number_format((float) $totalReportedKg, 2, ',', '.'), '0'), ',') }} kg</td>
                                <td class="px-3 py-4 text-right">—</td>
                                <td class="whitespace-nowrap px-3 py-4 text-right">Rp{{ number_format($totalReportedRevenue, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-3 py-4 text-right sm:px-4">{{ rtrim(rtrim(number_format((float) $totalRemainingStockKg, 2, ',', '.'), '0'), ',') }} kg</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <footer class="report-section mt-8 border-t border-[#E5E7EB] pt-5">
                <div class="ml-auto w-fit text-right text-xs text-[#6B7280]">
                    <p>Desa Kebocoran, {{ $documentDateLabel }}</p>
                    <p class="mt-1 font-bold text-[#374151]">Pengelola BUMDes Berseri</p>
                    <div class="h-12"></div>
                </div>
                <div class="mt-4 flex flex-col justify-between gap-2 border-t border-[#E5E7EB] pt-3 text-[10px] text-[#9CA3AF] sm:flex-row sm:items-center">
                    <p>Dicetak dari sistem Ruang Pengelola Wisata Melon Golden, {{ $documentDateLabel }}, 10.45 WIB</p>
                    <div class="h-px w-24 bg-[#D1D5DB]" aria-hidden="true"></div>
                </div>
            </footer>
        </article>
    </div>

    <script>
        const reportPreview = document.getElementById('report-preview');

        function openReportPreview() {
            reportPreview.hidden = false;
            document.body.classList.add('overflow-hidden');
            reportPreview.querySelector('[aria-label="Tutup pratinjau"]').focus();
        }

        function closeReportPreview() {
            reportPreview.hidden = true;
            document.body.classList.remove('overflow-hidden');
        }

        reportPreview.addEventListener('click', (event) => {
            if (event.target === reportPreview) {
                closeReportPreview();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !reportPreview.hidden) {
                closeReportPreview();
            }
        });
    </script>
@endsection
