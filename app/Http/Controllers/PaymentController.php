<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        return view('payments.show', compact('order'));
    }

    public function confirm(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'payment_method' => 'required|in:qris,transfer_bank,e_wallet',
        ]);

        if ($order->payment_status === 'berhasil') {
            return redirect()->route('orders.index')
                ->with('success', 'Pembayaran sudah dikonfirmasi sebelumnya.');
        }

        if ($order->payment_status === 'dibatalkan') {
            return back()->with('error', 'Pesanan ini sudah dibatalkan.');
        }

        $order->forceFill([
    'payment_method' => $validated['payment_method'],
    'payment_status' => 'berhasil',
    'payment_reference' => 'PAY-' . Str::upper(Str::random(10)),
    'paid_at' => now(),
])->save();

        return redirect()->route('orders.index')
            ->with('success', 'Simulasi pembayaran berhasil!');
    }
}


