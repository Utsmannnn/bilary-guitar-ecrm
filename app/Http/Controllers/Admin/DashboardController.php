<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = User::where('role', 'pelanggan')->count();
        $totalOrders = Order::count();
        $paidRevenue = (int) Order::where('payment_status', 'paid')->sum('total_amount');
        $avgRating = Testimonial::where('moderation_status', 'approved')->avg('rating');
        $openComplaints = Complaint::whereIn('status', ['open', 'diproses'])->count();

        $tierDistribution = User::where('role', 'pelanggan')
            ->select('membership_tier', DB::raw('COUNT(*) as total'))
            ->groupBy('membership_tier')
            ->pluck('total', 'membership_tier');

        $topProducts = OrderItem::select('item_name', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('item_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $complaintsByCategory = Complaint::select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->pluck('total', 'category');

        $lowStockProducts = Product::whereIn('stock_status', ['menipis', 'po'])
            ->orderBy('stock_qty')
            ->take(5)
            ->get();

        $recentOrders = Order::with('user')->latest()->take(6)->get();
        $categories = Complaint::categories();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalOrders',
            'paidRevenue',
            'avgRating',
            'openComplaints',
            'tierDistribution',
            'topProducts',
            'complaintsByCategory',
            'lowStockProducts',
            'recentOrders',
            'categories'
        ));
    }
}
