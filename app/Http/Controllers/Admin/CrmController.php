<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\EmailLog;
use App\Models\Testimonial;
use App\Services\LoyaltyService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CrmController extends Controller
{
    public function testimonials()
    {
        $testimonials = Testimonial::with(['user', 'order'])->latest()->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function moderateTestimonial(Request $request, Testimonial $testimonial, LoyaltyService $loyalty)
    {
        $validated = $request->validate([
            'moderation_status' => ['required', 'in:pending,approved,hidden'],
        ]);

        DB::transaction(function () use ($testimonial, $validated, $loyalty) {
            /** @var Testimonial $locked */
            $locked = Testimonial::where('id', $testimonial->id)->lockForUpdate()->with('user')->firstOrFail();
            $locked->update(['moderation_status' => $validated['moderation_status']]);

            if ($validated['moderation_status'] === 'approved') {
                $loyalty->awardTestimonialBonus($locked);
            }
        });

        return back()->with('success', 'Status moderasi testimoni diperbarui.');
    }

    public function complaints()
    {
        $complaints = Complaint::with(['user', 'order'])->latest()->get();
        return view('admin.complaints.index', compact('complaints'));
    }

    public function updateComplaint(Request $request, Complaint $complaint, NotificationService $notifier)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,diproses,selesai'],
            'admin_response' => ['nullable', 'string', 'max:2000'],
        ]);

        $complaint->update([
            'status' => $validated['status'],
            'admin_response' => $validated['admin_response'] ?? $complaint->admin_response,
            'resolved_at' => $validated['status'] === 'selesai' ? ($complaint->resolved_at ?? now()) : null,
        ]);

        $notifier->send(
            $complaint->user->email,
            "Update Tiket Pengaduan {$complaint->ticket_code}",
            "Halo {$complaint->user->name},\n\nStatus tiket {$complaint->ticket_code} kini: " . strtoupper($complaint->status) . ".\nTanggapan Admin: " . ($complaint->admin_response ?: '-') . "\n\nSalam,\nBilary Guitar",
            'ticket',
            $complaint->user
        );

        return back()->with('success', "Tiket {$complaint->ticket_code} berhasil diperbarui.");
    }

    public function emailLogs()
    {
        $logs = EmailLog::with('user')->orderByDesc('sent_at')->take(100)->get();
        return view('admin.emails.index', compact('logs'));
    }
}
