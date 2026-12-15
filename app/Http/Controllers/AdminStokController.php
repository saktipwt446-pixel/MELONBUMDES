<?php

namespace App\Http\Controllers;

use App\Models\Melon;
use App\Models\StockMutation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminStokController extends Controller
{
    private const GREENHOUSES = [
        'Greenhouse 01',
        'Greenhouse 02',
        'Greenhouse 03',
        'Greenhouse 04',
    ];

    public function index(): View
    {
        return view('stok.index', [
            'melonVarieties' => Melon::query()->orderBy('nama')->get(['id', 'nama']),
            'greenhouses' => self::GREENHOUSES,
            'mutations' => StockMutation::query()
                ->with('melon')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis_melon' => ['required', 'integer', 'exists:melons,id'],
            'asal_greenhouse' => ['required', Rule::in(self::GREENHOUSES)],
            'jumlah_stok' => ['required', 'integer', 'min:1'],
            'tanggal_panen' => ['required', 'date'],
            'catatan_panen' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data): void {
            $melon = Melon::query()->lockForUpdate()->findOrFail($data['jenis_melon']);
            $initialBalance = $this->initialBalance($melon);
            $note = trim($data['catatan_panen'] ?? '');

            $melon->stockMutations()->create([
                'tanggal_panen' => $data['tanggal_panen'],
                'tipe' => 'MASUK',
                'jumlah_stok' => $data['jumlah_stok'],
                'catatan' => $note !== '' ? $note : 'Panen',
                'greenhouse' => $data['asal_greenhouse'],
                'saldo_sebelum' => $initialBalance,
                'sisa_stok' => $initialBalance + $data['jumlah_stok'],
            ]);

            $this->recalculateBalances($melon, $initialBalance);
        });

        return redirect()
            ->route('admin.stok.index')
            ->with('success', 'Stok hasil panen berhasil disimpan.');
    }

    public function edit(StockMutation $stok): View
    {
        return view('stok.edit', ['mutation' => $stok->load('melon')]);
    }

    public function update(Request $request, StockMutation $stok): RedirectResponse
    {
        $data = $request->validate([
            'jenis_melon' => ['sometimes', 'required', 'integer', 'exists:melons,id'],
            'tipe' => ['sometimes', 'required', Rule::in(['MASUK', 'KELUAR'])],
            'tanggal_panen' => ['required', 'date'],
            'jumlah_stok' => ['required', 'integer', 'min:1'],
            'catatan_panen' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data, $stok): void {
            $oldMelonId = (int) $stok->melon_id;
            $newMelonId = (int) ($data['jenis_melon'] ?? $oldMelonId);
            $melons = Melon::query()
                ->whereKey(array_unique([$oldMelonId, $newMelonId]))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $oldMelon = $melons->get($oldMelonId);
            $newMelon = $melons->get($newMelonId);

            if (! $oldMelon || ! $newMelon) {
                abort(404);
            }

            $oldInitialBalance = $this->initialBalance($oldMelon);
            $newInitialBalance = $oldMelonId === $newMelonId
                ? $oldInitialBalance
                : $this->initialBalance($newMelon);

            $stok->update([
                'melon_id' => $newMelonId,
                'tipe' => $data['tipe'] ?? $stok->tipe,
                'tanggal_panen' => $data['tanggal_panen'],
                'jumlah_stok' => $data['jumlah_stok'],
                'catatan' => trim($data['catatan_panen']),
                'greenhouse' => $oldMelonId === $newMelonId
                    ? $stok->greenhouse
                    : $newMelon->greenhouse,
            ]);

            $this->recalculateBalances($oldMelon, $oldInitialBalance);

            if ($oldMelonId !== $newMelonId) {
                $this->recalculateBalances($newMelon, $newInitialBalance);
            }
        });

        return redirect()
            ->route('admin.stok.index')
            ->with('success', 'Mutasi stok berhasil diperbarui.');
    }

    public function destroy(StockMutation $stok): RedirectResponse
    {
        DB::transaction(function () use ($stok): void {
            $melon = Melon::query()->lockForUpdate()->findOrFail($stok->melon_id);
            $initialBalance = $this->initialBalance($melon);

            $stok->delete();
            $this->recalculateBalances($melon, $initialBalance);
        });

        return redirect()
            ->route('admin.stok.index')
            ->with('success', 'Mutasi stok berhasil dihapus.');
    }

    private function initialBalance(Melon $melon): int
    {
        $firstMutation = $melon->stockMutations()
            ->orderBy('id')
            ->first();

        return $firstMutation?->saldo_sebelum ?? (int) $melon->stok_kg;
    }

    private function recalculateBalances(Melon $melon, int $balance): void
    {
        $mutations = $melon->stockMutations()
            ->orderBy('id')
            ->get();

        foreach ($mutations as $mutation) {
            $mutation->saldo_sebelum = $balance;
            $balance += $mutation->tipe === 'MASUK'
                ? $mutation->jumlah_stok
                : -$mutation->jumlah_stok;

            if ($balance < 0) {
                throw ValidationException::withMessages([
                    'jumlah_stok' => 'Jumlah mutasi ini tidak boleh membuat sisa stok negatif.',
                ]);
            }

            $mutation->sisa_stok = $balance;
            $mutation->save();
        }

        $melon->update(['stok_kg' => $balance]);
    }
}
