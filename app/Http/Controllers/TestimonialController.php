<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::with('user')
            ->where('moderation_status', 'approved')
            ->latest()
            ->get();

        $avgRating = $testimonials->avg('rating');

        $reviewableOrders = collect();
        if (Auth::check()) {
            $reviewableOrders = Auth::user()->orders()
                ->where('order_status', 'selesai')
                ->whereDoesntHave('testimonial')
                ->latest()
                ->get();
        }

        return view('testimonials.index', compact('testimonials', 'avgRating', 'reviewableOrders'));
    }

    public function store(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id() || $order->order_status !== 'selesai') {
            abort(403, 'Ulasan hanya dapat dikirim untuk pesanan Anda yang sudah selesai.');
        }

        if ($order->testimonial()->exists()) {
            return back()->with('error', 'Pesanan ini sudah pernah diulas.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'comment.required' => 'Komentar ulasan wajib diisi.',
        ]);

        Testimonial::create([
            'user_id' => Auth::id(),
            'order_id' => $order->id,
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'],
            'moderation_status' => 'pending', // Wajib moderasi Admin sebelum tayang & +5 poin!
            'point_awarded' => false,
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim dan sedang menunggu moderasi Admin. Anda akan memperoleh +5 poin setelah ulasan disetujui.');
    }
}
