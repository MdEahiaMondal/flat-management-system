<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Events\BillPaid;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class BillController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware(['auth', 'role:tenant']),
        ];
    }

    public function index()
    {
        $user = auth()->user();

        if (!$user->tenantProfile || !$user->tenantProfile->flat) {
            return redirect()->route('dashboard')
                ->with('error', 'You are not assigned to any flat yet.');
        }

        $bills = Bill::with(['billCategory'])
            ->where('flat_id', $user->tenantProfile->flat_id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'total_bills' => $bills->total(),
            'paid_bills' => Bill::where('flat_id', $user->tenantProfile->flat_id)->where('status', 'paid')->count(),
            'unpaid_bills' => Bill::where('flat_id', $user->tenantProfile->flat_id)->where('status', 'unpaid')->count(),
            'overdue_bills' => Bill::where('flat_id', $user->tenantProfile->flat_id)->where('status', 'overdue')->count(),
            'total_amount_paid' => Bill::where('flat_id', $user->tenantProfile->flat_id)->where('status', 'paid')->sum('amount'),
            'total_amount_due' => Bill::where('flat_id', $user->tenantProfile->flat_id)->where('status', 'unpaid')->sum('amount'),
        ];

        return view('tenant.bills.index', compact('bills', 'stats'));
    }

    public function show(Bill $bill)
    {
        $user = auth()->user();

        if (!$user->tenantProfile || $bill->flat_id !== $user->tenantProfile->flat_id) {
            abort(403, 'Unauthorized access to this bill.');
        }

        $bill->load(['flat.building', 'billCategory']);
        return view('tenant.bills.show', compact('bill'));
    }

    public function markAsPaid(Request $request, Bill $bill)
    {
        $user = auth()->user();

        if (!$user->tenantProfile || $bill->flat_id !== $user->tenantProfile->flat_id) {
            abort(403, 'Unauthorized access to this bill.');
        }

        if ($bill->status === 'paid') {
            return redirect()->back()->with('error', 'Bill is already paid.');
        }

        $request->validate([
            'payment_method' => 'required|string',
            'payment_notes' => 'nullable|string|max:500',
        ]);

        $bill->update([
            'status' => 'paid',
            'paid_date' => now(),
            'notes' => ($bill->notes ? $bill->notes . "\n\n" : '') .
                "Paid by tenant on " . now()->format('M d, Y H:i') .
                "\nPayment Method: " . $request->payment_method .
                ($request->payment_notes ? "\nNotes: " . $request->payment_notes : "")
        ]);

        event(new BillPaid($bill));

        return redirect()->route('tenant.bills.index')
            ->with('success', 'Bill marked as paid successfully!');
    }
}
