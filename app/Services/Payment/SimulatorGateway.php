<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Support\Str;

/**
 * Gateway sementara untuk development: pembayaran langsung dianggap berhasil.
 * JANGAN dipakai di produksi.
 */
class SimulatorGateway implements PaymentGateway
{
    public function pay(Order $order, string $method): PaymentResult
    {
        return PaymentResult::paid('SIM-'.Str::upper(Str::random(10)));
    }
}
