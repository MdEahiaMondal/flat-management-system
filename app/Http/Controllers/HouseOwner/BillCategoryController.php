<?php

namespace App\Http\Controllers\HouseOwner;

use App\Http\Controllers\Controller;
use App\Models\BillCategory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class BillCategoryController extends Controller
{

    public static function middleware(): array
    {
        return [
            new Middleware(['auth', 'role:house_owner', 'tenant.access']),
        ];
    }

    public function index()
    {
        $categories = BillCategory::where('tenant_id', auth()->id())
            ->paginate(15);
        return view('house-owner.bill-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('house-owner.bill-categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        BillCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'tenant_id' => auth()->id(),
        ]);

        return redirect()->route('house-owner.bill-categories.index')
            ->with('success', 'Bill category created successfully');
    }

    public function edit(BillCategory $billCategory)
    {
        $this->authorize('update', $billCategory);
        return view('house-owner.bill-categories.edit', compact('billCategory'));
    }

    public function update(Request $request, BillCategory $billCategory)
    {
        $this->authorize('update', $billCategory);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $billCategory->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('house-owner.bill-categories.index')
            ->with('success', 'Bill category updated successfully');
    }

    public function destroy(BillCategory $billCategory)
    {
        $this->authorize('delete', $billCategory);
        $billCategory->delete();

        return redirect()->route('house-owner.bill-categories.index')
            ->with('success', 'Bill category deleted successfully');
    }
}
