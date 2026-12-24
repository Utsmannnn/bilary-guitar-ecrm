<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Voucher;

class HomeController extends Controller
{
    public function index()
    {
        $featuredGuitars = Product::where('type', 'gitar')
            ->orderBy('price')
            ->get();

        $approvedTestimonials = Testimonial::with('user')
            ->where('moderation_status', 'approved')
            ->latest()
            ->take(3)
            ->get();

        $avgRating = Testimonial::where('moderation_status', 'approved')->avg('rating');

        $activeVouchers = Voucher::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('valid_until')->orWhereDate('valid_until', '>=', today());
            })
            ->take(3)
            ->get();

        return view('home', compact('featuredGuitars', 'approvedTestimonials', 'avgRating', 'activeVouchers'));
    }
}
