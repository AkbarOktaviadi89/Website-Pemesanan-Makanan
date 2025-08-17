<?php

namespace App\Charts;

use App\Models\Transaction;
use Carbon\Carbon;
use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class MonthlyAdminChart extends Chart
{
    /**
     * Konstruktor chart (Chart.js via consoletvs/charts).
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Bangun data chart: jumlah item terjual per bulan (12 bulan terakhir).
     * - Bulan tanpa data diisi 0.
     * - Transaksi dianggap laku jika payment_status = 'PAID' atau status = 'Done'.
     * - Tidak memakai options()/optionsRaw() untuk menghindari error versi lama.
     */
    public function build(): Chart
    {
        Carbon::setLocale('id');

        $start = now()->copy()->startOfMonth()->subMonths(11);
        $end   = now()->copy()->endOfMonth();

        // Agregasi qty per bulan
        $rows = Transaction::query()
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
            $labels[] = $cursor->translatedFormat('M Y'); // contoh: Agu 2025
            $data[]   = (int) ($rows[$ym]->total_qty ?? 0);
            $cursor->addMonth();
        }

        $this->labels($labels);

        $this->dataset('Item Terjual', 'line', $data)->options([
            'tension' => 0.3,
            'fill'    => false,
            'borderColor' => '#ffffff',
            'borderWidth' => 3,
            'pointBackgroundColor' => '#ffffff',
            'pointBorderColor' => '#ffffff',
            'pointRadius' => 4,
        ]);

        $this->options([
            'responsive' => true,
            'legend' => [
                'labels' => [
                    'fontColor' => '#ffffff',
                    'fontSize'  => 16
                ]
            ]
        ]);



        // Catatan:
        // - Kita tidak memanggil $this->options(...) agar kompatibel dengan versi lama.
        // - Chart.js default sudah responsive dan tooltip aktif.
        // - Jika kamu BENAR-BENAR butuh beginAtZero, pertimbangkan upgrade package
        //   ke ^7.2 sehingga bisa pakai optionsRaw(), atau atur via custom script di Blade.

        return $this;
    }
}
