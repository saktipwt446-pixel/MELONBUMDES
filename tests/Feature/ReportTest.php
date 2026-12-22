<?php

namespace Tests\Feature;

use Database\Seeders\MelonSeeder;
use Database\Seeders\OrderSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_summarizes_completed_sales_for_the_default_period(): void
    {
        $this->seed(MelonSeeder::class);
        $this->seed(OrderSeeder::class);

        $this->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Laporan Penjualan &amp; Panen Melon', false)
            ->assertSee('Dari Tanggal')
            ->assertSee('Sampai Tanggal')
            ->assertSee('Cetak')
            ->assertSee('id="report-preview" hidden', false)
            ->assertSee('Periode 1 Nov – 7 Des 2026')
            ->assertSee('2.627.000')
            ->assertSee('71 kg')
            ->assertSee('35 Pesanan')
            ->assertSee('Melon Golden Aroma')
            ->assertSee('117 kg')
            ->assertSee('85 kg');
    }

    public function test_report_filters_completed_sales_by_date_range(): void
    {
        $this->seed(MelonSeeder::class);
        $this->seed(OrderSeeder::class);

        $this->get(route('reports.index', [
            'start_date' => '2026-12-04',
            'end_date' => '2026-12-04',
        ]))
            ->assertOk()
            ->assertSee('111.000')
            ->assertSee('3 kg')
            ->assertSee('1 Pesanan');
    }

    public function test_report_rejects_an_end_date_before_the_start_date(): void
    {
        $this->from(route('reports.index'))
            ->get(route('reports.index', [
                'start_date' => '2026-12-07',
                'end_date' => '2026-11-01',
            ]))
            ->assertSessionHasErrors('end_date');
    }

    public function test_report_renders_when_there_are_no_sales_or_melons(): void
    {
        $this->get(route('reports.index'))
            ->assertOk()
            ->assertSee('0 Pesanan')
            ->assertSee('Belum ada data varietas untuk ditampilkan.');
    }
}
