<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TradingService
{
    public function createOrder(array $data): Order
    {
        if (!in_array($data['type'], ['buy', 'sell'])) {
            throw new InvalidArgumentException('Invalid order type.');
        }

        if ($data['quantity'] <= 0 || $data['price'] <= 0) {
            throw new InvalidArgumentException(
                'Quantity and price must be positive.'
            );
        }

        return DB::transaction(function () use ($data) {
            return Order::create([
                'user_id' => auth()->id(),
                'asset_id' => $data['asset_id'],
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'price' => $data['price'],
                'status' => 'pending',
            ]);
        });
    }
}