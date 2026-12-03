<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function show(Request $request, Shipment $shipment)
    {
        abort_unless((int) $shipment->user_id === (int) $request->user()->id || $request->user()->is_admin, 404);

        $shipment->load('events', 'items', 'subscription.package');

        return view('tracking.show', compact('shipment'));
    }
}
