<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::latest()->get();
        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:vouchers,code'],
            'title' => ['required', 'string', 'max:100'],
            'discount_type' => ['required', 'in:percent,fixed'],
            'discount_value' => ['required', 'integer', 'min:1'],
            'min_spend' => ['nullable', 'integer', 'min:0'],
            'target_tier' => ['required', 'in:all,acoustic,classic,maestro'],
            'valid_until' => ['nullable', 'date'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['min_spend'] = (int) ($validated['min_spend'] ?? 0);
        $validated['is_active'] = true;

        Voucher::create($validated);

        return back()->with('success', "Voucher {$validated['code']} berhasil ditambahkan.");
    }

    public function toggle(Voucher $voucher)
    {
        $voucher->update(['is_active' => !$voucher->is_active]);
        return back()->with('success', "Status voucher {$voucher->code} diperbarui.");
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return back()->with('success', 'Voucher berhasil dihapus.');
    }
}
