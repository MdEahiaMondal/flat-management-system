<?php

namespace App\Http\Controllers\HouseOwner;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\BillCategory;
use App\Models\Flat;
use App\Events\BillCreated;
use App\Events\BillPaid;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class BillController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware(['auth', 'role:house_owner', 'tenant.access']),
        ];
    }

    public function index()
    {
        $query = Bill::with(['flat.building', 'billCategory'])
            ->whereHas('flat.building', function ($q) {
                $q->where('house_owner_id', auth()->id());
            });

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        if ($month = request('month')) {
            $query->where('month', $month);
        }

        $bills = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('house-owner.bills.index', compact('bills'));
    }


    public function create()
    {
        $flats = Flat::with('building')
            ->whereHas('building', function ($query) {
                $query->where('house_owner_id', auth()->id());
            })
            ->get();

        $categories = BillCategory::where('tenant_id', auth()->id())->get();

        return view('house-owner.bills.create', compact('flats', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'flat_id' => 'required|exists:flats,id',
            'bill_category_id' => 'required|exists:bill_categories,id',
            'month' => 'required|date_format:Y-m',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        $flat = Flat::with('building')
            ->where('id', $request->flat_id)
            ->whereHas('building', function ($query) {
                $query->where('house_owner_id', auth()->id());
            })
            ->firstOrFail();

        $existingBill = Bill::where('flat_id', $request->flat_id)
            ->where('bill_category_id', $request->bill_category_id)
            ->where('month', $request->month)
            ->first();

        if ($existingBill) {
            return back()->withErrors(['month' => 'Bill already exists for this flat, category, and month.']);
        }

        $previousDue = Bill::where('flat_id', $request->flat_id)
            ->where('bill_category_id', $request->bill_category_id)
            ->where('status', 'unpaid')
            ->sum('amount');

        $bill = Bill::create([
            'flat_id' => $request->flat_id,
            'bill_category_id' => $request->bill_category_id,
            'month' => $request->month,
            'amount' => $request->amount,
            'due_amount' => $previousDue,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
            'tenant_id' => auth()->id(),
        ]);

        event(new BillCreated($bill));

        return redirect()->route('house-owner.bills.index')
            ->with('success', 'Bill created successfully');
    }

    public function show(Bill $bill)
    {
        $this->authorize('view', $bill);
        $bill->load(['flat.building', 'billCategory']);
        return view('house-owner.bills.show', compact('bill'));
    }

    public function edit(Bill $bill)
    {
        $this->authorize('update', $bill);

        $flats = Flat::with('building')
            ->whereHas('building', function ($query) {
                $query->where('house_owner_id', auth()->id());
            })
            ->get();

        $categories = BillCategory::where('tenant_id', auth()->id())->get();

        return view('house-owner.bills.edit', compact('bill', 'flats', 'categories'));
    }

    public function update(Request $request, Bill $bill)
    {
        $this->authorize('update', $bill);

        $request->validate([
            'flat_id' => 'required|exists:flats,id',
            'bill_category_id' => 'required|exists:bill_categories,id',
            'month' => 'required|date_format:Y-m',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $bill->update([
            'flat_id' => $request->flat_id,
            'bill_category_id' => $request->bill_category_id,
            'month' => $request->month,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('house-owner.bills.index')
            ->with('success', 'Bill updated successfully');
    }

    public function markAsPaid(Bill $bill)
    {
        $this->authorize('update', $bill);

        $bill->markAsPaid();

        event(new BillPaid($bill));

        return redirect()->back()
            ->with('success', 'Bill marked as paid');
    }

    public function destroy(Bill $bill)
    {
        $this->authorize('delete', $bill);
        $bill->delete();

        return redirect()->route('house-owner.bills.index')
            ->with('success', 'Bill deleted successfully');
    }
}
