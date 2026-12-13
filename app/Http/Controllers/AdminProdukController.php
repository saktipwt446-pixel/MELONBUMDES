<?php

namespace App\Http\Controllers;

use App\Models\Melon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminProdukController extends Controller
{
    public function index(Request $request): View
    {
        $melons = Melon::orderBy('id')->get();
        $deleteCandidate = $request->filled('confirm_delete')
            ? Melon::find($request->query('confirm_delete'))
            : null;

        return view('admin.produk.index', compact('melons', 'deleteCandidate'));
    }

    public function create(): View
    {
        return view('admin.produk.create', ['melon' => new Melon]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('melons', 'nama')],
            'greenhouse' => ['required', Rule::in(['Greenhouse 01', 'Greenhouse 02', 'Greenhouse 03'])],
            'jadwal_panen' => ['required', 'date'],
            'harga_per_kg' => ['required', 'integer', 'min:0'],
            'stok_kg' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['Panen Aktif', 'Stok Siap', 'Jadwal Mendatang'])],
            'tingkat_manis' => ['required', 'string', 'max:100'],
            'estimasi_berat' => ['required', 'string', 'max:100'],
            'kualitas' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);
        $data['jenis'] = Str::startsWith($data['nama'], 'Melon ')
            ? Str::after($data['nama'], 'Melon ')
            : $data['nama'];
        $data['gambar'] = $request->file('gambar')
            ? $this->storeImage($request)
            : 'images/melon-golden-aroma.jpg';
        $data['harga'] = $data['harga_per_kg'];
        $data['brix'] = $this->legacyBrixValue($data['tingkat_manis']);

        Melon::query()->create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk melon berhasil ditambahkan.');
    }

    public function edit(Melon $produk): View
    {
        return view('admin.produk.edit', [
            'melon' => $produk,
            'produk' => $produk,
        ]);
    }

    public function update(Request $request, Melon $produk): RedirectResponse
    {
        $data = $request->validate($this->rules($produk));
        $data['jenis'] = Str::startsWith($data['nama'], 'Melon ')
            ? Str::after($data['nama'], 'Melon ')
            : $data['nama'];

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storeImage($request);
        } else {
            unset($data['gambar']);
        }

        $data['harga'] = $data['harga_per_kg'];
        $data['brix'] = $this->legacyBrixValue($data['tingkat_manis']);
        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Data produk melon berhasil diperbarui.');
    }

    public function destroy(Melon $produk): RedirectResponse
    {
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk melon berhasil dihapus.');
    }

    private function rules(?Melon $produk = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:255', Rule::unique('melons', 'nama')->ignore($produk)],
            'greenhouse' => ['required', Rule::in(['Greenhouse 01', 'Greenhouse 02', 'Greenhouse 03'])],
            'jadwal_panen' => ['required', 'date'],
            'harga_per_kg' => ['required', 'integer', 'min:0'],
            'stok_kg' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['Panen Aktif', 'Stok Siap', 'Jadwal Mendatang'])],
            'tingkat_manis' => ['required', 'string', 'max:100'],
            'estimasi_berat' => ['required', 'string', 'max:100'],
            'kualitas' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    private function storeImage(Request $request): string
    {
        $image = $request->file('gambar');
        $filename = 'melon-'.Str::uuid().'.'.$image->extension();
        $image->move(public_path('images'), $filename);

        return 'images/'.$filename;
    }

    private function legacyBrixValue(string $value): float
    {
        if (! preg_match('/\d+(?:[.,]\d+)?/', $value, $matches)) {
            return 0;
        }

        return (float) str_replace(',', '.', $matches[0]);
    }
}
