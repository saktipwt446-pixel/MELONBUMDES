<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use App\Models\Melon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KomentarController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'semua');
        $status = in_array($status, ['semua', 'tampil', 'disembunyikan', 'belum-dibalas'], true)
            ? $status
            : 'semua';
        $melonId = $request->filled('melon') ? (int) $request->query('melon') : null;
        $search = trim((string) $request->query('q', ''));

        $query = Komentar::query()->with('melon');

        if ($status === 'tampil') {
            $query->where('status', 'tampil');
        } elseif ($status === 'disembunyikan') {
            $query->where('status', 'disembunyikan');
        } elseif ($status === 'belum-dibalas') {
            $query->whereNull('reply');
        }

        if ($melonId) {
            $query->where('melon_id', $melonId);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('author_name', 'like', '%'.$search.'%')
                    ->orWhere('body', 'like', '%'.$search.'%');
            });
        }

        $comments = $query->orderByDesc('commented_at')->get();
        $allComments = Komentar::query();

        $counts = [
            'total' => (clone $allComments)->count(),
            'tampil' => (clone $allComments)->where('status', 'tampil')->count(),
            'tinjauan' => (clone $allComments)->where('status', 'tinjauan')->count(),
            'belumDibalas' => (clone $allComments)->whereNull('reply')->count(),
            'disembunyikan' => (clone $allComments)->where('status', 'disembunyikan')->count(),
        ];

        return view('admin.komentar.index', [
            'comments' => $comments,
            'counts' => $counts,
            'activeStatus' => $status,
            'melons' => Melon::query()->orderBy('nama')->get(),
            'selectedMelon' => $melonId,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.komentar.create', [
            'melons' => Melon::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'melon_id' => ['required', 'integer', Rule::exists('melons', 'id')],
            'author_name' => ['required', 'string', 'max:255'],
            'commented_at' => ['required', 'date'],
            'body' => ['required', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['tampil', 'disembunyikan', 'tinjauan'])],
        ]);

        Komentar::query()->create($data);

        return redirect()->route('admin.komentar')->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function edit(Komentar $komentar): View
    {
        return view('admin.komentar.edit', [
            'komentar' => $komentar,
            'melons' => Melon::query()->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Komentar $komentar): RedirectResponse
    {
        $data = $request->validate([
            'melon_id' => ['required', 'integer', Rule::exists('melons', 'id')],
            'author_name' => ['required', 'string', 'max:255'],
            'commented_at' => ['required', 'date'],
            'body' => ['required', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['tampil', 'disembunyikan', 'tinjauan'])],
        ]);

        $komentar->update($data);

        return redirect()->route('admin.komentar')->with('success', 'Komentar berhasil diperbarui.');
    }

    public function replyForm(Komentar $komentar): View
    {
        return view('admin.komentar.reply', ['komentar' => $komentar]);
    }

    public function reply(Request $request, Komentar $komentar): RedirectResponse
    {
        $data = $request->validate([
            'reply' => ['required', 'string', 'max:5000'],
        ]);

        $komentar->update($data);

        return redirect()->route('admin.komentar')->with('success', 'Balasan berhasil disimpan.');
    }

    public function toggleVisibility(Komentar $komentar): RedirectResponse
    {
        $komentar->update([
            'status' => $komentar->status === 'disembunyikan' ? 'tampil' : 'disembunyikan',
        ]);

        return redirect()->route('admin.komentar', request()->only(['status', 'melon', 'q']))
            ->with('success', $komentar->status === 'tampil'
                ? 'Komentar berhasil ditampilkan.'
                : 'Komentar berhasil disembunyikan.');
    }

    public function confirmDelete(Komentar $komentar): View
    {
        return view('admin.komentar.confirm-delete', ['komentar' => $komentar]);
    }

    public function destroy(Komentar $komentar): RedirectResponse
    {
        $komentar->delete();

        return redirect()->route('admin.komentar')->with('success', 'Komentar berhasil dihapus.');
    }
}
