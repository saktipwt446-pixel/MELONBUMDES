<?php

namespace Tests\Feature;

use Database\Seeders\MelonCommentSeeder;
use Database\Seeders\MelonSeeder;
use Database\Seeders\OrderSeeder;
use Database\Seeders\StockMutationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_sidebar_destination_loads_with_only_its_own_item_active(): void
    {
        $this->seed(MelonSeeder::class);
        $this->seed(StockMutationSeeder::class);
        $this->seed(OrderSeeder::class);
        $this->seed(MelonCommentSeeder::class);

        $destinations = [
            'admin' => route('admin'),
            'admin.produk.index' => route('admin.produk.index'),
            'admin.stok.index' => route('admin.stok.index'),
            'orders.index' => route('orders.index'),
            'admin.comments.index' => route('admin.comments.index'),
            'reports.index' => route('reports.index'),
        ];

        foreach ($destinations as $routeName => $url) {
            $response = $this->get($url)->assertOk();
            $html = $response->getContent();
            preg_match('/<nav aria-label="Navigasi admin">(.*?)<\/nav>/s', $html, $navigation);
            preg_match_all('/aria-current="page"/', $navigation[1] ?? '', $activeItems);

            $this->assertCount(1, $activeItems[0], "Expected exactly one active sidebar item for {$routeName}.");

            foreach ($destinations as $destinationUrl) {
                $this->assertStringContainsString('href="'.$destinationUrl.'"', $navigation[1] ?? '');
            }
        }
    }
}
