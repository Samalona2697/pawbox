<?php

namespace App\Services\Payment;

class PaymentResult
{
    private function __construct(
        public readonly bool $paid,
        public readonly ?string $reference = null,
        public readonly ?string $redirectUrl = null,
    ) {}

    public static function paid(string $reference): self
    {
        return new self(true, $reference);
    }

    public static function redirect(string $url, ?string $reference = null): self
    {
        return new self(false, $reference, $url);
    }
}
