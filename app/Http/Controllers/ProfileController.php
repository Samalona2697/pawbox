<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        return view('profile.show', [
            'user' => $user,
            'subscription' => $user->currentSubscription()->with('package')->first(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+ ]{8,20}$/'],
            'address' => ['required', 'string', 'max:500'],
            'update_active_subscription' => ['nullable', 'boolean'],
        ], [], ['name' => 'nama', 'phone' => 'nomor handphone', 'address' => 'alamat']);

        $user->update($data);

        // Alamat baru juga dipakai untuk box-box berikutnya yang belum dikirim.
        if ($request->boolean('update_active_subscription') && $subscription = $user->currentSubscription) {
            $recipient = [
                'recipient_name' => $data['name'],
                'recipient_phone' => $data['phone'],
                'shipping_address' => $data['address'],
            ];
            $subscription->update($recipient);
            $subscription->shipments()->where('status', 'scheduled')->update($recipient);
        }

        return back()->with('status', 'Profil berhasil diperbarui.');
    }
}
