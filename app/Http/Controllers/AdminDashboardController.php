<?php

namespace App\Http\Controllers;

use App\Models\Melon;
use App\Models\MelonComment;
use App\Models\Order;
use App\Models\StockMutation;
use Illuminate\Contracts\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'productCount' => Melon::query()->count(),
            'stockMutationCount' => StockMutation::query()->count(),
            'orderCount' => Order::query()->count(),
            'commentCount' => MelonComment::query()->count(),
        ]);
    }
}
