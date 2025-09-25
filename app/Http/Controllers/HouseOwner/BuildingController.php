<?php

namespace App\Http\Controllers\HouseOwner;

use App\Http\Controllers\Controller;
use App\Models\Building;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class BuildingController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware(['auth', 'role:house_owner', 'tenant.access']),
        ];
    }

    public function index()
    {
        $buildings = auth()->user()->buildings()->with('flats')->paginate(10);
        return view('house-owner.buildings.index', compact('buildings'));
    }

    public function create()
    {
        return view('house-owner.buildings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
        ]);

        Building::create([
            'name' => $request->name,
            'address' => $request->address,
            'house_owner_id' => auth()->id(),
            'tenant_id' => auth()->id(),
        ]);

        return redirect()->route('house-owner.buildings.index')
            ->with('success', 'Building created successfully');
    }

    public function show(Building $building)
    {
        $this->authorize('view', $building);
        $building->load('flats', 'tenants.user');
        return view('house-owner.buildings.show', compact('building'));
    }

    public function edit(Building $building)
    {
        $this->authorize('update', $building);
        return view('house-owner.buildings.edit', compact('building'));
    }

    public function update(Request $request, Building $building)
    {
        $this->authorize('update', $building);

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
        ]);

        $building->update([
            'name' => $request->name,
            'address' => $request->address,
        ]);

        return redirect()->route('house-owner.buildings.index')
            ->with('success', 'Building updated successfully');
    }

    public function destroy(Building $building)
    {
        $this->authorize('delete', $building);
        $building->delete();

        return redirect()->route('house-owner.buildings.index')
            ->with('success', 'Building deleted successfully');
    }
}
