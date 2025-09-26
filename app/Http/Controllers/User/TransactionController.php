<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $data = Transaction::whereIn('status', ['Done', 'Canceled', 'Rejected'])
            ->orderBy('id', 'DESC')
            ->get()
            ->groupBy('code');

        $filterData = $data->map(function ($group) {
            return $group->first();
        });

        $filterData->transform(function ($item) {
            $item->created_at = Carbon::parse($item->created_at);
            return $item;
        });

        return view('pages.app.transactions_pelanggan', [
            'data' => $filterData
        ]);
    }

    public function show($code)
    {
        $data = Transaction::whereIn('status', ['Rejected', 'Done', 'Canceled'])
            ->orderBy('id', 'DESC')
            ->get()
            ->groupBy('code');

        $filteredData = $data->map(function ($group) {
            return $group->first();
        });

        $order = Transaction::where(['code' => $code])->get();
        $dataBuyer = Transaction::where('code', $code)->first();

        // Ambil data pembayaran dari tabel orders
        $orderPayment = Order::where('code', $code)->first();

        if (!$order || !$dataBuyer) {
            return abort(404);
        }

        // Hitung total harga
        $totalPrice = $order->sum(function ($item) {
            return $item->menu->price * $item->quantity;
        });

        return view('pages.app.transactions_show_pelanggan', [
            'data' => $filteredData,
            'order' => $order,
            'dataBuyer' => $dataBuyer,
            'orderPayment' => $orderPayment,
            'totalPrice' => $totalPrice,
            // 'snapToken' => $dataBuyer->snapToken
        ]);
    }

}