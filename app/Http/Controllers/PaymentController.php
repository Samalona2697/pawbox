<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use App\Services\Payment\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function show(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        if ($order->isPaid()) {
            return redirect()->route('payment.success', $order);
        }

        return view('payment.show', ['order' => $order->load('items')]);
    }

    public function pay(Request $request, Order $order, PaymentGateway $gateway, OrderService $orders)
    {
        $this->authorizeOrder($request, $order);

        $data = $request->validate([
            'method' => ['required', Rule::in(array_keys(config('pawbox.payment_methods')))],
        ], ['method.required' => 'Pilih metode pembayaran terlebih dahulu.']);

        if ($order->isPaid()) {
            return redirect()->route('payment.success', $order);
        }

        $result = $gateway->pay($order, $data['method']);

        if ($result->redirectUrl) {
            $order->update(['payment_method' => $data['method'], 'payment_reference' => $result->reference]);

            return redirect()->away($result->redirectUrl);
        }

        $orders->markAsPaid($order, $data['method'], $result->reference);

        return redirect()->route('payment.success', $order);
    }

    public function success(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        if (! $order->isPaid()) {
            return redirect()->route('payment.show', $order);
        }

        $order->load('items', 'subscription', 'shipments');
        $firstShipment = $order->shipments()->orderBy('scheduled_for')->first()
            ?? $order->subscription?->shipments()->first();

        return view('payment.success', compact('order', 'firstShipment'));
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless((int) $order->user_id === (int) $request->user()->id, 404);
    }
}
