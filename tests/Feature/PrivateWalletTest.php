<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PrivateWalletTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique();
            $table->decimal('balance', 18, 2)->default(0);
            $table->char('currency', 3)->default('MAD');
            $table->timestamps();
        });

        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('symbol')->unique();
            $table->string('name');
            $table->string('exchange')->default('Casablanca');
            $table->string('sector')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('market_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id');
            $table->decimal('price', 24, 8);
            $table->decimal('variation', 24, 8)->default(0);
            $table->decimal('variation_percent', 12, 6)->default(0);
            $table->decimal('volume', 24, 8)->default(0);
            $table->timestamp('captured_at');
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->foreignId('asset_id');
            $table->enum('type', ['buy', 'sell']);
            $table->decimal('quantity', 15, 4);
            $table->decimal('price', 15, 4);
            $table->enum('status', ['pending', 'executed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function test_wallet_is_only_available_to_an_authenticated_client(): void
    {
        $this->get(route('wallet.show'))->assertRedirect(route('login'));

        $response = $this->post(route('register.store'), [
            'name' => 'First Client',
            'email' => 'first@example.com',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ]);

        $response->assertRedirect(route('wallet.show'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('wallets', [
            'user_id' => auth()->id(),
            'balance' => '0.00',
            'currency' => 'MAD',
        ]);
    }

    public function test_a_client_cannot_see_another_clients_wallet_balance(): void
    {
        $client = User::factory()->create();
        $client->wallet()->create([
            'balance' => 1350.50,
            'currency' => 'MAD',
        ]);
        $otherClient = User::factory()->create();
        $otherClient->wallet()->create([
            'balance' => 9876.54,
            'currency' => 'MAD',
        ]);

        $this->actingAs($client)
            ->get(route('wallet.show'))
            ->assertOk()
            ->assertSee('1,350.50')
            ->assertDontSee('9,876.54');
    }

    public function test_order_submission_requires_sign_in_and_assigns_the_client(): void
    {
        $asset = Asset::create([
            'symbol' => 'TEST',
            'name' => 'Test Asset',
        ]);
        $client = User::factory()->create();
        $orderData = [
            'asset_id' => $asset->id,
            'type' => 'buy',
            'quantity' => 1.1111,
            'price' => 10,
        ];

        $this->post(route('trading.orders.store'), $orderData)
            ->assertRedirect(route('login'));

        $this->actingAs($client)
            ->post(route('trading.orders.store'), $orderData)
            ->assertRedirect(route('trading.dashboard'));

        $this->post(route('trading.orders.store'), [
            ...$orderData,
            'type' => 'sell',
        ])->assertRedirect(route('trading.dashboard'));

        $this->assertDatabaseHas('orders', [
            'user_id' => $client->id,
            'asset_id' => $asset->id,
            'quantity' => '1.1111',
            'type' => 'buy',
        ]);
        $this->assertDatabaseHas('orders', [
            'user_id' => $client->id,
            'asset_id' => $asset->id,
            'quantity' => '1.1111',
            'type' => 'sell',
        ]);
    }

    public function test_order_history_only_displays_the_signed_in_clients_orders(): void
    {
        $asset = Asset::create([
            'symbol' => 'TEST',
            'name' => 'Test Asset',
        ]);
        $client = User::factory()->create();
        $otherClient = User::factory()->create();

        Order::create([
            'user_id' => $client->id,
            'asset_id' => $asset->id,
            'type' => 'buy',
            'quantity' => 1.1111,
            'price' => 10,
        ]);
        Order::create([
            'user_id' => $otherClient->id,
            'asset_id' => $asset->id,
            'type' => 'sell',
            'quantity' => 8.8888,
            'price' => 20,
        ]);

        $this->actingAs($client)
            ->get(route('trading.dashboard'))
            ->assertOk()
            ->assertSee('Place an order')
            ->assertSee('value="buy"', false)
            ->assertSee('value="sell"', false)
            ->assertSee('1.1111')
            ->assertDontSee('>8.8888<', false);
    }
}
