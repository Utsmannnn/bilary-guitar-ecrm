<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ComplaintController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $complaints = $user->complaints()->with('order')->latest()->get();
        $orders = $user->orders()->latest()->get();
        $categories = Complaint::categories();

        return view('complaints.index', compact('complaints', 'orders', 'categories'));
    }

    public function store(Request $request, NotificationService $notifier)
    {
        $validated = $request->validate([
            'order_id' => ['nullable', 'exists:orders,id'],
            'category' => ['required', 'in:kerusakan_pengiriman,kualitas_setup,salah_kurang,garansi'],
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'photo_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category.required' => 'Kategori pengaduan wajib dipilih.',
            'photo_proof.image' => 'Lampiran harus berupa gambar (JPG/JPEG/PNG/WEBP).',
            'photo_proof.mimes' => 'Format gambar yang diizinkan: jpg, jpeg, png, webp.',
        ]);

        $user = Auth::user();

        if (!empty($validated['order_id'])) {
            $ownsOrder = $user->orders()->where('id', $validated['order_id'])->exists();
            if (!$ownsOrder) {
                return back()->withErrors(['order_id' => 'Pesanan tidak ditemukan pada akun Anda.'])->withInput();
            }
        }

        $photoPath = null;
        if ($request->hasFile('photo_proof')) {
            $photoPath = $request->file('photo_proof')->store('complaint_proofs', 'public');
        }

        $ticketCode = 'BG-TKT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        $complaint = Complaint::create([
            'ticket_code' => $ticketCode,
            'user_id' => $user->id,
            'order_id' => $validated['order_id'] ?? null,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'message' => $validated['message'],
            'photo_proof' => $photoPath,
            'status' => 'open',
        ]);

        $notifier->send(
            $user->email,
            "Tiket Pengaduan {$complaint->ticket_code} Diterima",
            "Halo {$user->name},\n\nTiket pengaduan Anda dengan kode {$complaint->ticket_code} ({$complaint->categoryLabel()}) telah diterima dengan status Open.\nTim Bilary Guitar akan segera menindaklanjuti.\n\nSalam,\nBilary Guitar",
            'ticket',
            $user
        );

        return back()->with('success', "Tiket pengaduan {$complaint->ticket_code} berhasil dikirim dengan status Open.");
    }
}
