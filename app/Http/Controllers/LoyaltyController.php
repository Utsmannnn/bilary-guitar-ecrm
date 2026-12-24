<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Services\LoyaltyService;
use Illuminate\Support\Facades\Auth;

class LoyaltyController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pointLogs = $user->pointLogs()->get();
        $vouchers = Voucher::where('is_active', true)->get();

        $nextTierName = null;
        $pointsNeeded = 0;
        if ($user->points_balance < LoyaltyService::CLASSIC_THRESHOLD) {
            $nextTierName = 'Classic';
            $pointsNeeded = LoyaltyService::CLASSIC_THRESHOLD - $user->points_balance;
        } elseif ($user->points_balance < LoyaltyService::MAESTRO_THRESHOLD) {
            $nextTierName = 'Maestro';
            $pointsNeeded = LoyaltyService::MAESTRO_THRESHOLD - $user->points_balance;
        }

        return view('loyalty.index', compact('user', 'pointLogs', 'vouchers', 'nextTierName', 'pointsNeeded'));
    }
}
