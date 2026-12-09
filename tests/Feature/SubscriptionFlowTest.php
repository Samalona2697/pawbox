<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Package;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionFlowTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function customer(): User
    {
        return User::where('email', 'althena@pawbox.test')->firstOrFail();
    }

    private function subscribe(User $user, int $months = 3, bool $withAddon = true): Order
    {
        $package = Package::where('pet_type', 'kucing')->where('tier', 'happy')->firstOrFail();
        $this->actingAs($user)->post(route('cart.package', $package), ['months' => $months])->assertRedirect(route('cart.show'));

        if ($withAddon) {
            $product = Product::where('name', 'Ball Toy')->firstOrFail();
            $this->post(route('cart.product.add', $product));
        }

        $this->post(route('cart.voucher'), ['code' => 'pelanggansetia']);

        $this->get(route('checkout.show'))->assertOk()->assertSee('Happy Box Kucing');

        $response = $this->post(route('checkout.store'), [
            'name' => $user->name,
            'phone' => $user->phone,
            'address' => $user->address,
        ]);

        $order = Order::latest('id')->firstOrFail();
        $response->assertRedirect(route('payment.show', $order));

        return $order;
    }

    public function test_package_detail_shows_contents_and_duration_total(): void
    {
        $package = Package::where('pet_type', 'kucing')->where('tier', 'happy')->firstOrFail();

        // 229.000 × 3 = 687.000, hemat 5% = 34.350, total 652.650
        $this->assertSame(['months' => 3, 'rate' => 5, 'gross' => 687000, 'discount' => 34350, 'net' => 652650], $package->totalFor(3));
        $this->assertSame(229000, $package->totalFor(1)['net']);

        $this->assertGreaterThanOrEqual(5, $package->contents()->count());
        $this->assertGreaterThan($package->price, $package->contents()->sum('value'));

        $this->actingAs($this->customer())
            ->get(route('packages.show', ['kucing', 'happy', 'bulan' => 3]))
            ->assertOk()
            ->assertSee('Dry Food Salmon &amp; Tuna', false)
            ->assertSee('800 g')
            ->assertSee('Rp 652.650');

        $this->get(route('packages.show', ['kucing', 'super']))->assertNotFound();
        $this->get(route('packages.pet', 'ikan'))->assertOk()->assertSee('Lihat detail isi');
    }

    public function test_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('PawBox');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();

        $this->actingAs($this->customer());
        foreach (['home', 'packages.index', 'products.index', 'promo', 'cart.show', 'subscriptions.index', 'profile.show', 'notifications.index'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('packages.pet', 'anjing'))->assertOk()->assertSee('Paket Favorit Anjing');
        foreach ([1, 2, 3] as $step) {
            $this->get(route('onboarding', $step))->assertOk();
        }
    }

    public function test_register_leads_to_onboarding(): void
    {
        $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'phone' => '081234567890',
            'address' => 'Jl. Gatot Subroto No. 5, Medan',
            'password' => 'rahasia123',
        ])->assertRedirect(route('onboarding', 1));

        $this->assertAuthenticated();
    }

    public function test_cart_totals(): void
    {
        $order = $this->subscribe($this->customer());

        // Happy Box Kucing 229.000 x 3 = 687.000, Ball Toy 20.000
        $this->assertSame(707000, $order->subtotal);
        $this->assertSame(34350, $order->duration_discount);      // 5% dari 687.000
        $this->assertSame(30000, $order->voucher_discount);
        $this->assertSame(64265, $order->tax);                    // 10% dari 642.650
        $this->assertSame(706915, $order->total);
        $this->assertSame(Order::PENDING, $order->status);
        $this->assertSame(0, Subscription::count(), 'Belum bayar = belum ada langganan');
    }

    public function test_paying_creates_subscription_with_monthly_shipments(): void
    {
        $user = $this->customer();
        $order = $this->subscribe($user, months: 3);

        $this->get(route('payment.show', $order))
            ->assertOk()
            ->assertSee('Selesaikan Pembayaran')
            ->assertSee('Memproses Pembayaran')
            ->assertSee('Bayar Sekarang');

        $this->post(route('payment.pay', $order), ['method' => 'qris'])
            ->assertRedirect(route('payment.success', $order));

        $order->refresh();
        $this->assertTrue($order->isPaid());

        $subscription = $order->subscription;
        $this->assertSame(Subscription::ACTIVE, $subscription->status);

        $shipments = $subscription->shipments;
        $this->assertCount(3, $shipments);
        $this->assertSame(
            [today()->toDateString(), today()->addMonthsNoOverflow(1)->toDateString(), today()->addMonthsNoOverflow(2)->toDateString()],
            $shipments->map(fn ($s) => $s->scheduled_for->toDateString())->all(),
        );

        // Box pertama langsung diproses dan berisi produk tambahan.
        $this->assertSame(Shipment::PROCESSING, $shipments[0]->status);
        $this->assertSame('Ball Toy', $shipments[0]->items->first()->name);
        $this->assertSame(Shipment::SCHEDULED, $shipments[1]->status);

        $this->get(route('payment.success', $order))->assertOk()->assertSee('Pembayaran Berhasil');
        $this->get(route('tracking.show', $shipments[0]))->assertOk()->assertSee('Pesanan &amp; Kurasi Siap Dipersiapkan', false);
        $this->assertGreaterThan(0, $user->unreadNotifications()->count());

        // Paying twice must not create a second subscription.
        $this->post(route('payment.pay', $order), ['method' => 'qris']);
        $this->assertSame(1, Subscription::count());
    }

    public function test_scheduler_processes_next_month_and_subscription_completes(): void
    {
        $user = $this->customer();
        $order = $this->subscribe($user, months: 3, withAddon: false);
        $this->post(route('payment.pay', $order), ['method' => 'bca']);
        $subscription = $order->fresh()->subscription;

        // Nothing new is due today.
        $this->artisan('pawbox:process-shipments')->expectsOutputToContain('0 pengiriman');

        $this->travelTo(today()->addMonthsNoOverflow(1)->setTime(7, 0));
        $this->artisan('pawbox:process-shipments')->expectsOutputToContain('1 pengiriman');
        $this->assertSame(Shipment::PROCESSING, $subscription->shipments()->where('cycle_number', 2)->first()->status);

        // Admin moves every box to delivered.
        $admin = User::where('is_admin', true)->first();
        $this->travelTo(today()->addMonthsNoOverflow(1)->setTime(7, 0));
        $this->artisan('pawbox:process-shipments');

        foreach ($subscription->shipments()->get() as $shipment) {
            while ($shipment->fresh()->nextStatus()) {
                $this->actingAs($admin)->patch(route('admin.shipments.advance', $shipment))->assertRedirect();
            }
            $this->assertNotNull($shipment->fresh()->tracking_number);
        }

        $this->assertSame(Subscription::COMPLETED, $subscription->fresh()->status);
    }

    public function test_pause_resume_and_cancel(): void
    {
        $user = $this->customer();
        $order = $this->subscribe($user, months: 3, withAddon: false);
        $this->post(route('payment.pay', $order), ['method' => 'va']);
        $subscription = $order->fresh()->subscription;

        $this->post(route('subscriptions.pause', $subscription))->assertRedirect();
        $this->assertSame(Subscription::PAUSED, $subscription->fresh()->status);

        // Paused subscriptions are skipped by the scheduler.
        $this->travelTo(today()->addMonthsNoOverflow(2));
        $this->artisan('pawbox:process-shipments')->expectsOutputToContain('0 pengiriman');

        // Resume: remaining boxes are rescheduled from today, monthly.
        $this->post(route('subscriptions.resume', $subscription))->assertRedirect();
        $remaining = $subscription->shipments()->where('cycle_number', '>', 1)->get();
        $this->assertSame(Shipment::PROCESSING, $remaining[0]->status);
        $this->assertSame(today()->toDateString(), $remaining[0]->scheduled_for->toDateString());
        $this->assertSame(today()->addMonthsNoOverflow(1)->toDateString(), $remaining[1]->scheduled_for->toDateString());

        $this->post(route('subscriptions.cancel', $subscription))->assertRedirect();
        $this->assertSame(Subscription::CANCELLED, $subscription->fresh()->status);
        $this->assertSame(Shipment::CANCELLED, $remaining[1]->fresh()->status);
    }

    public function test_addon_only_order_rides_along_with_next_box(): void
    {
        $user = $this->customer();
        $order = $this->subscribe($user, months: 3, withAddon: false);
        $this->post(route('payment.pay', $order), ['method' => 'qris']);

        $product = Product::where('name', 'Pet Vitamin')->firstOrFail();
        $this->post(route('cart.product.add', $product));
        $this->post(route('checkout.store'), ['name' => $user->name, 'phone' => $user->phone, 'address' => $user->address]);
        $addonOrder = Order::latest('id')->first();
        $this->post(route('payment.pay', $addonOrder), ['method' => 'qris']);

        $next = $order->fresh()->subscription->shipments()->where('cycle_number', 2)->first();
        $this->assertSame('Pet Vitamin', $next->items->first()->name);
        $this->assertSame(1, Subscription::count());
    }

    public function test_users_cannot_see_other_users_orders(): void
    {
        $order = $this->subscribe($this->customer());
        $other = User::factory()->create();

        $this->actingAs($other)->get(route('payment.show', $order))->assertNotFound();
        $this->get(route('admin.shipments.index'))->assertForbidden();
    }

    public function test_admin_navbar_and_dashboard_optimizations(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();

        // Admin login redirects directly to the admin shipments dashboard.
        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'Lona1234',
        ])->assertRedirect(route('admin.shipments.index'));

        // Admin navbar must not show customer subscription/order/cart links.
        $this->actingAs($admin)
            ->get(route('admin.shipments.index'))
            ->assertOk()
            ->assertSee('Admin Pengiriman')
            ->assertDontSee('Langganan &amp; pesanan', false)
            ->assertDontSee('Status Langganan')
            ->assertDontSee('Paket Bulanan')
            ->assertDontSee('aria-label="Keranjang', false);

        // Customer navbar still shows subscription & order links.
        $this->actingAs($this->customer())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Langganan &amp; pesanan', false)
            ->assertSee('Status Langganan')
            ->assertDontSee('Admin pengiriman');

        // Create a paid subscription so shipments exist, then test search & stage filters.
        $order = $this->subscribe($this->customer(), months: 2, withAddon: false);
        $this->post(route('payment.pay', $order), ['method' => 'qris']);

        $this->actingAs($admin)
            ->get(route('admin.shipments.index', ['status' => 'processing', 'q' => $this->customer()->name]))
            ->assertOk()
            ->assertSee($this->customer()->name);

        $this->actingAs($admin)
            ->get(route('admin.shipments.index', ['status' => 'processing', 'q' => 'tidak-ada-nama-ini']))
            ->assertOk()
            ->assertSee('Tidak ada pengiriman yang cocok dengan pencarian');
    }
}
