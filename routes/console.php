<?php

use App\Services\SubscriptionService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
| Pengiriman otomatis: box yang jadwalnya sudah tiba masuk tahap "Dikurasi".
| Jalankan scheduler Laravel di server: `php artisan schedule:work` (dev)
| atau cron `* * * * * php artisan schedule:run` (produksi).
*/
Artisan::command('pawbox:process-shipments', function (SubscriptionService $subscriptions) {
    $count = $subscriptions->processDueShipments();
    $this->info("{$count} pengiriman masuk tahap kurasi.");
})->purpose('Proses box langganan yang jadwal kirimnya sudah tiba');

Schedule::command('pawbox:process-shipments')->dailyAt('06:00');
