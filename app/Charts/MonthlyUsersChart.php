<?php

namespace App\Charts;

use App\Models\Transaction;
use Carbon\Carbon;
use ConsoleTVs\Charts\Classes\Chartjs\Chart;
use Illuminate\Support\Facades\DB;

class MonthlyUsersChart extends Chart
{
    public function __construct()
    {
        parent::__construct();
    }

    public function build(int $userId): Chart
    {
        Carbon::setLocale('id');

        $start = now()->copy()->startOfMonth()->subMonths(5);
        $end   = now()->copy()->endOfMonth();

        // Ambil data qty per bulan untuk user ini
        $rows = Transaction::query()
            ->where('user_id', $userId)
            ->where(function ($q) {
                $q->where('payment_status', 'PAID')
                  ->orWhere('status', 'Done');
            })
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, SUM(quantity) as total_qty")
            ->groupBy('ym')
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        $labels = [];
        $data   = [];
        $cursor = $start->copy();

        while ($cursor <= $end) {
            $ym = $cursor->format('Y-m');
            $labels[] = $cursor->translatedFormat('M Y');
            $data[]   = (int) ($rows[$ym]->total_qty ?? 0);
            $cursor->addMonth();
        }

        // Konfigurasi Chart.js
        $this->labels($labels);
        $this->dataset('Item Terjual', 'line', $data)->options([
            'borderColor' => '#ffffff',
            'backgroundColor' => 'rgba(255,255,255,0.2)',
            'borderWidth' => 3,
            'pointBackgroundColor' => '#ffffff',
            'pointBorderColor' => '#ffffff',
            'pointRadius' => 4,
            'fill' => false,
            'tension' => 0.3,
        ]);

        return $this;
    }
}
