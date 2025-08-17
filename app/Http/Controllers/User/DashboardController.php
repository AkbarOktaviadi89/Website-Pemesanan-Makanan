<?php

namespace App\Http\Controllers\User;

use App\Charts\MonthlyUsersChart;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Dashboard pelanggan (data dinamis per user yang login).
     */
    public function index(MonthlyUsersChart $chart)
{
    $userId = auth()->id();

    // metrik lain tetap seperti sebelumnya
    $paidTx = Transaction::where('user_id', $userId)
        ->where(function ($q) {
            $q->where('payment_status', 'PAID')
              ->orWhere('status', 'Done');
        });

    $totalPurchases = (clone $paidTx)->count();
    $totalCart = Transaction::where('user_id', $userId)->where('status', 'Cart')->sum('quantity');
    $totalSales = (clone $paidTx)->sum('quantity');

    $topProducts = Transaction::where(function ($q) {
            $q->where('payment_status', 'PAID')
              ->orWhere('status', 'Done');
        })
        ->select('menu_id', DB::raw('SUM(quantity) as total_qty'))
        ->groupBy('menu_id')
        ->orderByDesc('total_qty')
        ->with(['menu:id,name,price,image'])
        ->limit(10)
        ->get();

    return view('pages.app.dashboard_pelanggan', [
        'chart' => $chart->build($userId),
        'totalPurchases' => $totalPurchases,
        'totalCart' => $totalCart,
        'totalSales' => $totalSales,
        'topProducts' => $topProducts,
    ]);
}


    public function create() { /* not used */ }
    public function store(Request $request) { /* not used */ }
    public function show(string $id) { /* not used */ }
    public function edit(string $id) { /* not used */ }
    public function update(Request $request, string $id) { /* not used */ }
    public function destroy(string $id) { /* not used */ }
}
