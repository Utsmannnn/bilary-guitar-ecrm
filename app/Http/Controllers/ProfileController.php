<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = $user->orders()->with(['items', 'testimonial'])->latest()->get();
        $complaints = $user->complaints()->latest()->get();

        return view('profile.index', compact('user', 'orders', 'complaints'));
    }
}
