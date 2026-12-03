<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function __construct(private SubscriptionService $service) {}

    public function index(Request $request)
    {
        $user = $request->user();

        return view('subscriptions.index', [
            'subscriptions' => $user->subscriptions()->with('package', 'shipments.items')->latest()->get(),
            'oneOffShipments' => $user->shipments()->whereNull('subscription_id')->with('items')->latest()->get(),
            'pendingOrders' => $user->orders()->where('status', Order::PENDING)->latest()->get(),
        ]);
    }

    public function pause(Request $request, Subscription $subscription)
    {
        $this->authorizeSubscription($request, $subscription);
        $this->service->pause($subscription);

        return back()->with('status', 'Langganan dijeda. Box berikutnya tidak akan dikirim sampai kamu melanjutkan.');
    }

    public function resume(Request $request, Subscription $subscription)
    {
        $this->authorizeSubscription($request, $subscription);
        $this->service->resume($subscription);

        return back()->with('status', 'Langganan dilanjutkan. Jadwal box berikutnya sudah diperbarui.');
    }

    public function cancel(Request $request, Subscription $subscription)
    {
        $this->authorizeSubscription($request, $subscription);
        $this->service->cancel($subscription);

        return back()->with('status', 'Langganan dibatalkan. Box yang belum dikirim tidak akan diproses.');
    }

    private function authorizeSubscription(Request $request, Subscription $subscription): void
    {
        abort_unless((int) $subscription->user_id === (int) $request->user()->id, 404);
    }
}
