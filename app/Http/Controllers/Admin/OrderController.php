<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\LoyaltyService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items', 'voucher', 'complaints']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order, LoyaltyService $loyalty, NotificationService $notifier)
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'in:unpaid,paid'],
            'order_status' => ['required', 'in:pending,diproses,dikirim,selesai,batal'],
            'subtotal' => ['nullable', 'integer', 'min:0'],
        ]);

        $awardedPoints = 0;

        DB::transaction(function () use ($order, $validated, $loyalty, &$awardedPoints) {
            /** @var Order $locked */
            $locked = Order::where('id', $order->id)->lockForUpdate()->with('user')->firstOrFail();

            $subtotal = isset($validated['subtotal']) ? (int) $validated['subtotal'] : $locked->subtotal;
            $totalAmount = max(0, $subtotal - $locked->discount_amount + $locked->packing_fee);

            $locked->update([
                'subtotal' => $subtotal,
                'total_amount' => $totalAmount,
                'payment_status' => $validated['payment_status'],
                'order_status' => $validated['order_status'],
            ]);

            // Poin loyalitas HANYA diberikan jika paid + selesai & belum pernah diberikan
            if ($locked->payment_status === 'paid' && $locked->order_status === 'selesai') {
                $awardedPoints = $loyalty->awardOrderPoints($locked);
            }
        });

        $order->refresh();
        $msgPoints = $awardedPoints > 0 ? " Poin loyalitas bertambah +{$awardedPoints} poin." : '';

        $notifier->send(
            $order->user->email,
            "Update Status Pesanan {$order->order_code}",
            "Halo {$order->user->name},\n\nStatus pesanan {$order->order_code} saat ini: " . strtoupper($order->order_status) . " (Pembayaran: " . strtoupper($order->payment_status) . ").{$msgPoints}\n\nTerima kasih,\nBilary Guitar",
            'order',
            $order->user
        );

        return back()->with('success', "Status pesanan diperbarui.{$msgPoints}");
    }
}
