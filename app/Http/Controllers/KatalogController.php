<?php

namespace App\Http\Controllers;

use App\Models\Melon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'jenis' => ['nullable', 'in:all,Golden Aroma,Honey Globe'],
            'sort' => ['nullable', 'in:newest,price-low,price-high'],
            'harga' => ['nullable', 'in:all,under-38,38-40'],
            'stok_tersedia' => ['nullable', 'boolean'],
        ]);

        $sort = $filters['sort'] ?? 'newest';
        $melons = Melon::query()
            ->when($filters['search'] ?? null, fn (Builder $query, string $search) => $query->where('nama', 'like', "%{$search}%"))
            ->when(($filters['jenis'] ?? 'all') !== 'all', fn (Builder $query) => $query->where('jenis', $filters['jenis']))
            ->when(($filters['harga'] ?? 'all') === 'under-38', fn (Builder $query) => $query->where('harga_per_kg', '<', 38000))
            ->when(($filters['harga'] ?? 'all') === '38-40', fn (Builder $query) => $query->whereBetween('harga_per_kg', [38000, 40000]))
            ->when($request->boolean('stok_tersedia'), fn (Builder $query) => $query->where('stok_kg', '>', 0))
            ->when($sort === 'price-low', fn (Builder $query) => $query->orderBy('harga_per_kg'))
            ->when($sort === 'price-high', fn (Builder $query) => $query->orderByDesc('harga_per_kg'))
            ->when(! in_array($sort, ['price-low', 'price-high'], true), fn (Builder $query) => $query->orderBy('id'))
            ->get();

        return view('katalog.index', [
            'melons' => $melons,
            'scheduleMelons' => Melon::query()->orderBy('id')->get(),
        ]);
    }

    public function show(Melon $melon): View
    {
        return view('katalog.show', compact('melon'));
    }
}
