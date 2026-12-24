<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'pelanggan')
            ->withCount('orders')
            ->withSum(['orders as total_paid_spend' => function ($q) {
                $q->where('payment_status', 'paid');
            }], 'total_amount')
            ->orderByDesc('points_balance')
            ->get();

        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Ekspor CSV pelanggan untuk diimpor langsung ke Zoho CRM / Zoho Campaigns.
     */
    public function exportCsv(): StreamedResponse
    {
        $customers = User::where('role', 'pelanggan')->orderBy('id')->get();
        $filename = 'bilary_guitar_customers_zoho_' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($customers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'First Name',
                'Email',
                'Mobile',
                'Membership Tier',
                'Points Balance',
                'Referral Code',
                'Lead Source',
                'Joined At',
            ]);
            foreach ($customers as $c) {
                fputcsv($out, [
                    $c->name,
                    $c->email,
                    $c->phone_wa ?? '',
                    strtoupper($c->membership_tier),
                    $c->points_balance,
                    $c->referral_code ?? '',
                    'Web',
                    $c->created_at?->format('Y-m-d') ?? '',
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
