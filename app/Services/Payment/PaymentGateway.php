<?php

namespace App\Services\Payment;

use App\Models\Order;

/**
 * Titik sambung untuk payment gateway.
 *
 * Saat ini memakai SimulatorGateway (tombol "Payment Now" langsung dianggap lunas).
 * Nanti, buat class baru (misal MidtransGateway / XenditGateway) yang
 * mengimplementasikan interface ini, lalu daftarkan di AppServiceProvider.
 * Konfirmasi lunas dari gateway (webhook) cukup memanggil
 * OrderService::markAsPaid($order, $method, $reference).
 */
interface PaymentGateway
{
    /**
     * Memulai pembayaran. Kembalikan PaymentResult::paid(...) bila langsung lunas,
     * atau PaymentResult::redirect($url) bila user perlu diarahkan ke halaman gateway.
     */
    public function pay(Order $order, string $method): PaymentResult;
}
