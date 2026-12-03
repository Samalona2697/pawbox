<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function __construct(private SubscriptionService $service) {}

    public function index(Request $request)
    {
        $status = $request->query('status', 'aktif');
        $search = trim((string) $request->query('q', ''));
        $searchId = ltrim($search, '#');

        $shipments = Shipment::with('user', 'subscription.package', 'items')
            ->when($status === 'aktif', fn ($q) => $q->whereIn('status', [Shipment::PROCESSING, Shipment::PACKED, Shipment::SHIPPED]))
            ->when($status !== 'aktif' && $status !== 'semua', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search, $searchId) {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $q->where(function ($sub) use ($like, $searchId) {
                    if ($searchId !== '' && ctype_digit($searchId)) {
                        $sub->orWhere('id', (int) $searchId);
                    }
                    $sub->orWhere('recipient_name', 'like', $like)
                        ->orWhere('recipient_phone', 'like', $like)
                        ->orWhere('tracking_number', 'like', $like)
                        ->orWhere('shipping_address', 'like', $like);
                });
            })
            ->when(
                in_array($status, ['delivered', 'cancelled', 'semua'], true),
                fn ($q) => $q->orderByDesc('scheduled_for')->orderByDesc('id'),
                fn ($q) => $q->orderBy('scheduled_for')->orderBy('id'),
            )
            ->paginate(25)
            ->withQueryString();

        $counts = Shipment::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $dueTodayCount = Shipment::query()
            ->where('status', Shipment::SCHEDULED)
            ->whereDate('scheduled_for', '<=', today())
            ->where(fn ($q) => $q->whereNull('subscription_id')
                ->orWhereHas('subscription', fn ($s) => $s->where('status', Subscription::ACTIVE)))
            ->count();

        return view('admin.shipments', compact('shipments', 'status', 'search', 'counts', 'dueTodayCount'));
    }

    public function advance(Request $request, Shipment $shipment)
    {
        $next = $shipment->nextStatus();
        abort_unless($next, 422, 'Pengiriman ini sudah di tahap akhir.');

        $data = $request->validate([
            'description' => ['nullable', 'string', 'max:500'],
            'tracking_number' => ['nullable', 'string', 'max:40', 'unique:shipments,tracking_number,'.$shipment->id],
            'courier' => ['nullable', 'string', 'max:100'],
        ]);

        $this->service->advance($shipment, $next, $data['description'] ?? null, $data['tracking_number'] ?? null, $data['courier'] ?? null);

        return back()->with('status', "Pengiriman #{$shipment->id} → ".Shipment::FLOW[$next]['label']);
    }

    public function processDue()
    {
        $count = $this->service->processDueShipments();

        return back()->with('status', "$count pengiriman terjadwal masuk tahap kurasi.");
    }
}
