<?php

namespace App\Events;

use App\Models\MarketPrice;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PriceUpdated implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public MarketPrice $marketPrice
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('market.prices'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'price.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'asset_id' => $this->marketPrice->asset_id,
            'price' => $this->marketPrice->price,
            'variation' => $this->marketPrice->variation,
            'variation_percent' => $this->marketPrice->variation_percent,
            'captured_at' => $this->marketPrice->captured_at,
        ];
    }
}