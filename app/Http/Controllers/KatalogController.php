<?php

namespace App\Http\Controllers;

use App\Models\Melon;
use App\Models\MelonComment;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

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
            ->when(($filters['harga'] ?? 'all') === 'under-38', fn (Builder $query) => $query->where('harga', '<', 38000))
            ->when(($filters['harga'] ?? 'all') === '38-40', fn (Builder $query) => $query->whereBetween('harga', [38000, 40000]))
            ->when($request->boolean('stok_tersedia'), fn (Builder $query) => $query->where('stok_kg', '>', 0))
            ->when($sort === 'price-low', fn (Builder $query) => $query->orderBy('harga'))
            ->when($sort === 'price-high', fn (Builder $query) => $query->orderByDesc('harga'))
            ->when(! in_array($sort, ['price-low', 'price-high'], true), fn (Builder $query) => $query->orderBy('id'))
            ->get();

        return view('katalog.index', [
            'melons' => $melons,
            'scheduleMelons' => Melon::query()->orderBy('id')->get(),
        ]);
    }

    public function show(Request $request, Melon $melon): View
    {
        return $this->productDetail($request, $melon);
    }

    public function showBySlug(Request $request, string $slug): View
    {
        $melon = Melon::query()
            ->get()
            ->first(fn (Melon $candidate) => Str::slug($candidate->jenis) === $slug);

        abort_if(! $melon, 404);

        return $this->productDetail($request, $melon);
    }

    public function storeComment(Request $request, string $slug): RedirectResponse
    {
        $melon = $this->findBySlug($slug);
        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $melon->comments()->create([
            'author_name' => $request->user()?->name ?? 'Tri Wahyudi',
            'body' => $data['body'],
            'commented_at' => now(),
        ]);

        return redirect()
            ->to(route('produk.show', $slug).'#comments')
            ->with('success', 'Komentar Anda berhasil dikirim.');
    }

    public function addToCart(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'melon_id' => ['required', 'integer', 'exists:melons,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $melon = Melon::query()->findOrFail($data['melon_id']);
        $cart = $request->session()->get('cart', []);
        $cart = is_array($cart) ? $cart : [];
        $currentQuantity = (int) ($cart[$melon->id] ?? 0);

        if ($melon->stok_kg < 1 || $currentQuantity >= $melon->stok_kg) {
            return back()
                ->withErrors(['quantity' => 'Stok produk ini sudah tidak tersedia.'])
                ->withInput();
        }

        $addedQuantity = min($data['quantity'], $melon->stok_kg - $currentQuantity);
        $cart[$melon->id] = $currentQuantity + $addedQuantity;
        $request->session()->put('cart', $cart);

        return redirect()
            ->route('produk.show', Str::slug($melon->jenis))
            ->with('success', "{$addedQuantity} kg {$melon->nama} ditambahkan ke keranjang.");
    }

    public function updateCart(Request $request, Melon $melon): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (! is_array($cart) || ! array_key_exists($melon->id, $cart)) {
            return back()->withErrors(['cart' => 'Produk ini tidak ada di keranjang.']);
        }

        if ($melon->stok_kg < 1) {
            return back()->withErrors(['quantity' => 'Stok produk ini sudah tidak tersedia.']);
        }

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.$melon->stok_kg],
        ]);

        $cart[$melon->id] = $data['quantity'];
        $request->session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('status', 'Jumlah pesanan berhasil diperbarui.');
    }

    public function removeFromCart(Request $request, Melon $melon): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (is_array($cart)) {
            unset($cart[$melon->id]);
            $request->session()->put('cart', $cart);
        }

        return redirect()
            ->route('cart.index')
            ->with('status', "{$melon->nama} dihapus dari keranjang.");
    }

    public function cart(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $cart = is_array($cart) ? $cart : [];
        $items = Melon::query()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->map(fn (Melon $melon) => [
                'melon' => $melon,
                'quantity' => (int) $cart[$melon->id],
                'subtotal' => $melon->harga * (int) $cart[$melon->id],
                'sku' => sprintf('MG-%04d', $melon->id),
            ]);

        return view('katalog.cart', [
            'items' => $items,
            'total' => $items->sum('subtotal'),
            'totalWeight' => $items->sum('quantity'),
        ]);
    }

    private function productDetail(Request $request, Melon $melon): View
    {
        $requestedQuantity = filter_var($request->query('qty', 1), FILTER_VALIDATE_INT);
        $maxQuantity = max(1, $melon->stok_kg);
        $quantity = max(1, min($maxQuantity, $requestedQuantity === false ? 1 : $requestedQuantity));

        return view('katalog.show', [
            'melon' => $melon,
            'slug' => Str::slug($melon->jenis),
            'quantity' => $quantity,
            'comments' => $melon->comments()
                ->orderByDesc('commented_at')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    private function findBySlug(string $slug): Melon
    {
        $melon = Melon::query()
            ->get()
            ->first(fn (Melon $candidate) => Str::slug($candidate->jenis) === $slug);

        abort_if(! $melon, 404);

        return $melon;
    }
}
