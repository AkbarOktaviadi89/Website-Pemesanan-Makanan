<?php

namespace App\Http\Controllers\Admin;

use App\Charts\MonthlyAdminChart;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard beserta metrik dan grafik.
     * - Metrik dihitung dari database (total sales/item, total buyers, total menu).
     * - Top product diambil dari transaksi yang laku.
     */
    public function index(MonthlyAdminChart $chart)
    {
        // Definisikan "transaksi laku": payment_status = PAID atau status = Done
        $paidTx = Transaction::query()
            ->where(function ($q) {
                $q->where('payment_status', 'PAID')
                  ->orWhere('status', 'Done');
            });

        // Total Sales = total item (qty) terjual dari transaksi laku
        $totalSales = (int) (clone $paidTx)->sum('quantity');

        // Total Buyers = jumlah user unik yang melakukan transaksi laku
        $totalBuyers = (int) (clone $paidTx)->distinct('user_id')->count('user_id');

        // Total Menu = jumlah menu aktif (contoh sederhana: belum di-soft delete)
        $totalMenu = (int) Menu::query()
            ->whereNull('deleted_at')
            ->count();

        // Top Product = menu terlaris berdasarkan total qty dari transaksi laku
        $topProducts = (clone $paidTx)
            ->select('menu_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('menu_id')
            ->orderByDesc('total_qty')
            ->with(['menu:id,name,price,image']) // ambil info menu yang dibutuhkan
            ->limit(10)
            ->get();

        return view('pages.app.dashboard', [
            'chart'        => $chart->build(), // grafik 12 bulan terakhir
            'totalSales'   => $totalSales,
            'totalBuyers'  => $totalBuyers,
            'totalMenu'    => $totalMenu,
            'topProducts'  => $topProducts,
        ]);
    }

    /**
     * Tampilkan form create (tidak digunakan di dashboard).
     */
    public function create()
    {
        //
    }

    /**
     * Simpan resource baru (tidak digunakan di dashboard).
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Tampilkan resource tertentu (tidak digunakan di dashboard).
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Tampilkan form edit (tidak digunakan di dashboard).
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update resource (tidak digunakan di dashboard).
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Hapus resource (tidak digunakan di dashboard).
     */
    public function destroy(string $id)
    {
        //
    }
}
