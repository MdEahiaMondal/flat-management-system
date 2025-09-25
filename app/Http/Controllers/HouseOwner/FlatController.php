<?php

namespace App\Http\Controllers\HouseOwner;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Flat;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class FlatController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware(['auth', 'role:house_owner', 'tenant.access']),
        ];
    }

    public function index()
    {
        $flats = Flat::with('building')
            ->whereHas('building', function ($query) {
                $query->where('house_owner_id', auth()->id());
            })
            ->paginate(15);

        return view('house-owner.flats.index', compact('flats'));
    }

    public function create()
    {
        $buildings = auth()->user()->buildings;
        return view('house-owner.flats.create', compact('buildings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'flat_number' => 'required|string|max:50',
            'flat_owner_name' => 'required|string|max:255',
            'flat_owner_phone' => 'nullable|string|max:20',
            'flat_owner_email' => 'nullable|email|max:255',
        ]);

        $building = Building::where('id', $request->building_id)
            ->where('house_owner_id', auth()->id())
            ->firstOrFail();

        Flat::create([
            'building_id' => $request->building_id,
            'flat_number' => $request->flat_number,
            'flat_owner_name' => $request->flat_owner_name,
            'flat_owner_phone' => $request->flat_owner_phone,
            'flat_owner_email' => $request->flat_owner_email,
            'tenant_id' => auth()->id(),
        ]);

        return redirect()->route('house-owner.flats.index')
            ->with('success', 'Flat created successfully');
    }

    public function show(Flat $flat)
    {
        $this->authorize('view', $flat);
        $flat->load('building', 'bills.billCategory');
        return view('house-owner.flats.show', compact('flat'));
    }

    public function edit(Flat $flat)
    {
        $this->authorize('update', $flat);
        $buildings = auth()->user()->buildings;
        return view('house-owner.flats.edit', compact('flat', 'buildings'));
    }

    public function update(Request $request, Flat $flat)
    {
        $this->authorize('update', $flat);

        $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'flat_number' => 'required|string|max:50',
            'flat_owner_name' => 'required|string|max:255',
            'flat_owner_phone' => 'nullable|string|max:20',
            'flat_owner_email' => 'nullable|email|max:255',
        ]);

        $flat->update([
            'building_id' => $request->building_id,
            'flat_number' => $request->flat_number,
            'flat_owner_name' => $request->flat_owner_name,
            'flat_owner_phone' => $request->flat_owner_phone,
            'flat_owner_email' => $request->flat_owner_email,
        ]);

        return redirect()->route('house-owner.flats.index')
            ->with('success', 'Flat updated successfully');
    }

    public function destroy(Flat $flat)
    {
        $this->authorize('delete', $flat);
        $flat->delete();

        return redirect()->route('house-owner.flats.index')
            ->with('success', 'Flat deleted successfully');
    }
}
