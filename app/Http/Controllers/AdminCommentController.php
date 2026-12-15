<?php

namespace App\Http\Controllers;

use App\Models\MelonComment;
use Illuminate\Contracts\View\View;

class AdminCommentController extends Controller
{
    public function index(): View
    {
        return view('admin.comments.index', [
            'comments' => MelonComment::query()
                ->with('melon')
                ->orderByDesc('commented_at')
                ->paginate(15),
        ]);
    }
}
