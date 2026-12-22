<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $request->merge([
            'start_date' => $request->query('start_date', '2026-11-01'),
            'end_date' => $request->query('end_date', '2026-12-07'),
        ]);
        $filters = $request->validate([
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        $catalog = $this->melonCatalog();
        $varieties = $catalog->mapWithKeys(function (object $melon): array {
            $price = (int) ($melon->harga_per_kg ?? 0);

            if ($price <= 0) {
                $price = (int) ($melon->harga ?? 0);
            }

            return [
                mb_strtolower(trim((string) $melon->nama)) => [
                    'variety' => (string) $melon->nama,
                    'sold_kg' => 0.0,
                    'price_per_kg' => $price,
                    'revenue' => 0,
                    'remaining_stock_kg' => (int) ($melon->stok_kg ?? 0),
                ],
            ];
        });

        $orders = $this->completedOrders($filters['start_date'], $filters['end_date']);
        $totalSoldKg = 0.0;
        $fallbackRevenue = 0;
        $hasUnpricedSales = false;
        $hasParsedSales = false;

        foreach ($orders as $order) {
            $orderSoldKg = 0.0;
            $summary = (string) ($order->order_summary ?? '');
            preg_match_all(
                '/(?<variety>[^,]+?)\s*\(\s*(?<weight>\d+(?:[.,]\d+)?)\s*kg\s*\)/iu',
                $summary,
                $items,
                PREG_SET_ORDER,
            );

            foreach ($items as $item) {
                $name = trim($item['variety']);
                $key = mb_strtolower($name);
                $weight = (float) str_replace(',', '.', $item['weight']);
                $orderSoldKg += $weight;
                $hasParsedSales = true;

                if (! $varieties->has($key)) {
                    $varieties->put($key, [
                        'variety' => $name,
                        'sold_kg' => 0.0,
                        'price_per_kg' => 0,
                        'revenue' => 0,
                        'remaining_stock_kg' => 0,
                    ]);
                }

                $variety = $varieties->get($key);
                $variety['sold_kg'] += $weight;
                $variety['revenue'] += (int) round($weight * $variety['price_per_kg']);
                $hasUnpricedSales = $hasUnpricedSales || $variety['price_per_kg'] <= 0;
                $varieties->put($key, $variety);
            }

            if ($orderSoldKg === 0.0) {
                $orderSoldKg = (float) ($order->total_weight_kg ?? 0);
            }

            $totalSoldKg += $orderSoldKg;
            $fallbackRevenue += max(
                0,
                (int) ($order->total_amount ?? 0) - (int) ($order->shipping_cost ?? 0),
            );
        }

        $varietyRows = $varieties
            ->sortBy('variety', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
        $revenueFromVarieties = (int) $varietyRows->sum('revenue');
        $totalRevenue = $hasParsedSales && ! $hasUnpricedSales
            ? $revenueFromVarieties
            : $fallbackRevenue;
        $startDate = Carbon::parse($filters['start_date'])->locale('id');
        $endDate = Carbon::parse($filters['end_date'])->locale('id');
        $periodLabel = $startDate->year === $endDate->year
            ? $startDate->translatedFormat('j M').' – '.$endDate->translatedFormat('j M Y')
            : $startDate->translatedFormat('j M Y').' – '.$endDate->translatedFormat('j M Y');

        return view('admin.reports.index', [
            'startDate' => $filters['start_date'],
            'endDate' => $filters['end_date'],
            'periodLabel' => $periodLabel,
            'documentDateLabel' => $endDate->translatedFormat('j F Y'),
            'varietyRows' => $varietyRows,
            'totalRevenue' => $totalRevenue,
            'totalSoldKg' => $totalSoldKg,
            'completedOrdersCount' => $orders->count(),
        ]);
    }

    private function melonCatalog(): Collection
    {
        if (! Schema::hasTable('melons') || ! Schema::hasColumn('melons', 'nama')) {
            return collect();
        }

        $columns = ['nama'];
        foreach (['harga_per_kg', 'harga', 'stok_kg'] as $column) {
            if (Schema::hasColumn('melons', $column)) {
                $columns[] = $column;
            }
        }

        $canUseMutationBalance = ! in_array('stok_kg', $columns, true)
            && Schema::hasTable('stock_mutations')
            && Schema::hasColumn('stock_mutations', 'melon_id')
            && Schema::hasColumn('stock_mutations', 'sisa_stok')
            && Schema::hasColumn('stock_mutations', 'id')
            && Schema::hasColumn('melons', 'id');
        $melonColumns = $canUseMutationBalance ? ['id', ...$columns] : $columns;
        $melons = DB::table('melons')->select($melonColumns)->get();

        if ($canUseMutationBalance) {
            $stockBalances = DB::table('stock_mutations')
                ->select('melon_id', 'sisa_stok')
                ->orderByDesc('id')
                ->get()
                ->unique('melon_id')
                ->keyBy('melon_id');
            $melons->each(function (object $melon) use ($stockBalances): void {
                $melon->stok_kg = $stockBalances->get($melon->id)?->sisa_stok ?? 0;
            });
        }

        return $melons;
    }

    private function completedOrders(string $startDate, string $endDate): Collection
    {
        if (! Schema::hasTable('orders')
            || ! Schema::hasColumn('orders', 'status')
            || ! Schema::hasColumn('orders', 'order_date')) {
            return collect();
        }

        $columns = ['status', 'order_date'];
        foreach (['order_summary', 'total_weight_kg', 'total_amount', 'shipping_cost'] as $column) {
            if (Schema::hasColumn('orders', $column)) {
                $columns[] = $column;
            }
        }

        return DB::table('orders')
            ->select($columns)
            ->where('status', 'completed')
            ->whereDate('order_date', '>=', $startDate)
            ->whereDate('order_date', '<=', $endDate)
            ->orderBy('order_date')
            ->get();
    }
}
