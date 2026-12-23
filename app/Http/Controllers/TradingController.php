<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Order;
use App\Services\TradingService;
use Illuminate\Http\Request;

class TradingController extends Controller
{
    public function dashboard()
    {
        $assets = Asset::with([
            'prices' => fn ($query) => $query
                ->latest('captured_at')
                ->limit(1),
        ])->where('is_active', true)->get();

        $orders = auth()->check()
            ? Order::with('asset')
                ->where('user_id', auth()->id())
                ->latest()
                ->limit(10)
                ->get()
            : collect();

        return view('trading.dashboard', compact(
            'assets',
            'orders'
        ));
    }

    public function storeOrder(
        Request $request,
        TradingService $trading
    ) {
        $data = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'type' => ['required', 'in:buy,sell'],
            'quantity' => ['required', 'numeric', 'gt:0', 'decimal:0,4', 'max:99999999999.9999'],
            'price' => ['required', 'numeric', 'gt:0', 'decimal:0,4', 'max:99999999999.9999'],
        ]);

        $order = $trading->createOrder($data);

        return redirect()
            ->route('trading.dashboard')
            ->with('success', 'Order created successfully.');
    }
}
