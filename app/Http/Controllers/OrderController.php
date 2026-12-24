<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Voucher;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public const PACKING_KAYU_FEE = 50000; // Sesuaikan tarif resmi packing kayu Bilary Guitar

    public function cart()
    {
        $cart = session('cart', []);
        $productIds = array_keys($cart);
        $products = empty($productIds) ? collect() : Product::whereIn('id', $productIds)->get()->keyBy('id');

        $items = [];
        $subtotal = 0;
        foreach ($cart as $pid => $row) {
            if (!isset($products[$pid])) {
                continue;
            }
            $product = $products[$pid];
            $qty = max(1, (int) ($row['qty'] ?? 1));
            $lineSubtotal = $product->price * $qty;
            $subtotal += $lineSubtotal;
            $items[] = [
                'product' => $product,
                'qty' => $qty,
                'is_bundle' => (bool) ($row['is_bundle'] ?? false),
                'subtotal' => $lineSubtotal,
            ];
        }

        // Rekomendasi cross-selling bundel di halaman keranjang
        $bundleSuggestions = Product::where('is_bundle_item', true)
            ->whereNotIn('id', $productIds)
            ->get();

        $availableVouchers = Voucher::where('is_active', true)->get();

        return view('orders.cart', compact('items', 'subtotal', 'bundleSuggestions', 'availableVouchers'));
    }

    public function addToCart(Request $request, Product $product)
    {
        $data = $request->validate([
            'qty' => ['nullable', 'integer', 'min:1', 'max:50'],
            'is_bundle' => ['nullable', 'boolean'],
        ]);

        $qty = (int) ($data['qty'] ?? 1);
        $cart = session('cart', []);
        $currentQty = (int) ($cart[$product->id]['qty'] ?? 0);
        $newQty = $currentQty + $qty;

        if ($product->stock_status !== 'po' && $newQty > $product->stock_qty) {
            return back()->with('error', "Stok {$product->name} hanya tersedia {$product->stock_qty} unit. Silakan kurangi jumlah atau gunakan pesanan Custom/PO.");
        }

        $cart[$product->id] = [
            'qty' => $newQty,
            'is_bundle' => (bool) ($data['is_bundle'] ?? ($cart[$product->id]['is_bundle'] ?? false)),
        ];
        session(['cart' => $cart]);

        return back()->with('success', "{$product->name} berhasil ditambahkan ke keranjang.");
    }

    public function updateCart(Request $request, Product $product)
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $cart = session('cart', []);
        if ($data['qty'] === 0) {
            unset($cart[$product->id]);
        } else {
            if ($product->stock_status !== 'po' && $data['qty'] > $product->stock_qty) {
                return back()->with('error', "Stok {$product->name} hanya tersedia {$product->stock_qty} unit.");
            }
            $cart[$product->id]['qty'] = (int) $data['qty'];
        }
        session(['cart' => $cart]);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function removeFromCart(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', "{$product->name} dihapus dari keranjang.");
    }

    public function checkout(Request $request, NotificationService $notifier)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('orders.cart')->with('error', 'Keranjang belanja masih kosong.');
        }

        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'min:10', 'max:500'],
            'payment_method' => ['required', 'in:transfer,qris,cod_solo'],
            'packing_kayu' => ['nullable', 'boolean'],
            'voucher_code' => ['nullable', 'string', 'max:30'],
        ], [
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'payment_method.required' => 'Pilih metode pembayaran terlebih dahulu.',
        ]);

        $user = Auth::user();
        $voucher = null;
        $discountAmount = 0;

        $order = DB::transaction(function () use ($cart, $validated, $user, &$voucher, &$discountAmount) {
            $productIds = array_keys($cart);
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

            $subtotal = 0;
            $preparedItems = [];
            foreach ($cart as $pid => $row) {
                if (!isset($products[$pid])) {
                    continue;
                }
                $product = $products[$pid];
                $qty = max(1, (int) ($row['qty'] ?? 1));

                if ($product->stock_status !== 'po' && $qty > $product->stock_qty) {
                    throw ValidationException::withMessages(['cart' => "Stok {$product->name} tidak mencukupi (tersedia {$product->stock_qty}). Silakan gunakan opsi Pre-Order (PO)."]);
                }

                $lineSub = $product->price * $qty;
                $subtotal += $lineSub;
                $preparedItems[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'subtotal' => $lineSub,
                    'is_bundle' => (bool) ($row['is_bundle'] ?? false),
                ];
            }

            if (empty($preparedItems)) {
                throw ValidationException::withMessages(['cart' => 'Tidak ada produk valid di keranjang.']);
            }

            if (!empty($validated['voucher_code'])) {
                $code = strtoupper(trim($validated['voucher_code']));
                $voucher = Voucher::where('code', $code)->first();
                if (!$voucher || !$voucher->isValidFor($user, $subtotal)) {
                    throw ValidationException::withMessages(['voucher_code' => 'Voucher tidak valid atau tidak memenuhi syarat penggunaan.']);
                }
                $discountAmount = $voucher->calculateDiscount($subtotal);
            }

            $packingKayu = (bool) ($validated['packing_kayu'] ?? false);
            $packingFee = $packingKayu ? self::PACKING_KAYU_FEE : 0;
            $totalAmount = max(0, $subtotal - $discountAmount + $packingFee);

            $orderCode = 'BG-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            $created = Order::create([
                'order_code' => $orderCode,
                'user_id' => $user->id,
                'voucher_id' => $voucher?->id,
                'order_type' => 'reguler',
                'shipping_address' => $validated['shipping_address'],
                'packing_kayu' => $packingKayu,
                'payment_method' => $validated['payment_method'],
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'packing_fee' => $packingFee,
                'total_amount' => $totalAmount,
                'payment_status' => 'unpaid',
                'order_status' => 'pending',
                'points_earned' => 0, // Poin HANYA masuk setelah lunas & selesai
            ]);

            foreach ($preparedItems as $item) {
                OrderItem::create([
                    'order_id' => $created->id,
                    'product_id' => $item['product']->id,
                    'item_name' => $item['product']->name,
                    'qty' => $item['qty'],
                    'unit_price' => $item['product']->price,
                    'subtotal' => $item['subtotal'],
                    'is_bundle' => $item['is_bundle'],
                ]);

                if ($item['product']->stock_status !== 'po') {
                    $newQty = max(0, $item['product']->stock_qty - $item['qty']);
                    $newStatus = $newQty === 0 ? 'po' : ($newQty <= 3 ? 'menipis' : 'ready_stock');
                    $item['product']->update(['stock_qty' => $newQty, 'stock_status' => $newStatus]);
                }
            }

            return $created;
        });

        session()->forget('cart');

        $notifier->send(
            $user->email,
            "Konfirmasi Pesanan {$order->order_code}",
            "Halo {$user->name},\n\nPesanan Anda {$order->order_code} berhasil dibuat dengan total Rp" . number_format($order->total_amount, 0, ',', '.') . ".\nStatus pembayaran: Belum Lunas.\nPoin loyalitas akan ditambahkan otomatis setelah pembayaran diverifikasi dan pesanan berstatus Selesai.\n\nTerima kasih,\nBilary Guitar",
            'order',
            $user
        );

        return redirect()->route('orders.show', $order)->with('success', "Pesanan {$order->order_code} berhasil dibuat!");
    }

    public function customForm()
    {
        return view('orders.custom');
    }

    public function submitCustom(Request $request, NotificationService $notifier)
    {
        $validated = $request->validate([
            'custom_spec' => ['required', 'string', 'min:15', 'max:1500'],
            'shipping_address' => ['required', 'string', 'min:10', 'max:500'],
            'payment_method' => ['required', 'in:transfer,qris,cod_solo'],
            'packing_kayu' => ['nullable', 'boolean'],
        ], [
            'custom_spec.required' => 'Detail spesifikasi gitar custom wajib diisi.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
        ]);

        $user = Auth::user();
        $packingKayu = (bool) ($validated['packing_kayu'] ?? false);
        $packingFee = $packingKayu ? self::PACKING_KAYU_FEE : 0;
        $orderCode = 'BG-CST-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        $order = Order::create([
            'order_code' => $orderCode,
            'user_id' => $user->id,
            'order_type' => 'custom',
            'custom_spec' => $validated['custom_spec'],
            'shipping_address' => $validated['shipping_address'],
            'packing_kayu' => $packingKayu,
            'payment_method' => $validated['payment_method'],
            'subtotal' => 0, // Akan ditetapkan Admin setelah estimasi pengrajin
            'discount_amount' => 0,
            'packing_fee' => $packingFee,
            'total_amount' => $packingFee,
            'payment_status' => 'unpaid',
            'order_status' => 'pending',
            'points_earned' => 0,
        ]);

        $notifier->send(
            $user->email,
            "Pengajuan Gitar Custom {$order->order_code}",
            "Halo {$user->name},\n\nPengajuan gitar custom Anda ({$order->order_code}) telah diterima dan akan dikonfirmasi estimasi harga serta waktu pengerjaan oleh tim Bilary Guitar.\n\nSalam musik,\nBilary Guitar",
            'order',
            $user
        );

        return redirect()->route('orders.show', $order)->with('success', "Pengajuan gitar custom {$order->order_code} berhasil dikirim!");
    }

    public function show(Order $order)
    {
        $user = Auth::user();
        if ($order->user_id !== $user->id && !$user->isAdminOrOwner()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $order->load(['items', 'voucher', 'testimonial', 'complaints']);
        return view('orders.show', compact('order'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $validated['payment_proof']->store('payment_proofs', 'public');
        $order->update(['payment_proof' => $path]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi Admin.');
    }
}
