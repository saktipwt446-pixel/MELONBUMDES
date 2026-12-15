<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use App\Models\Melon;
use Illuminate\Contracts\View\View;

class RingkasanController extends Controller
{
    public function index(): View
    {
        return view('admin.ringkasan.index', [
            'metrics' => [
                'revenue' => 18450000,
                'transactions' => 64,
                'readyStock' => Melon::query()
                    ->whereIn('status', ['Panen Aktif', 'Stok Siap'])
                    ->sum('stok_kg'),
                'comments' => Komentar::query()->count(),
            ],
            'harvestVolumes' => [
                ['name' => 'Golden Aroma', 'kilograms' => 185, 'class' => 'golden-aroma'],
                ['name' => 'Honey Globe', 'kilograms' => 95, 'class' => 'honey-globe'],
            ],
            'recentTransactions' => [
                ['variety' => 'Honey Globe', 'customer' => 'Naufal Azfa Rais Pandia', 'total' => 203000],
                ['variety' => 'Golden Aroma', 'customer' => 'Toko Buah Segar Jaya (Reseller)', 'total' => 650000],
                ['variety' => 'Honey Globe', 'customer' => 'Febiola Azka Putri Chesa Dila', 'total' => 148000],
            ],
        ]);
    }
}
