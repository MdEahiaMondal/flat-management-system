<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class BuildingController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware(['auth', 'role:admin']),
        ];
    }

    public function index()
    {
        $buildings = Building::with(['houseOwner', 'flats'])->paginate(15);
        return view('admin.buildings.index', compact('buildings'));
    }

    public function create()
    {
        $houseOwners = User::role('house_owner')->get();
        return view('admin.buildings.create', compact('houseOwners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'house_owner_id' => 'required|exists:users,id',
        ]);

        Building::create([
            'name' => $request->name,
            'address' => $request->address,
            'house_owner_id' => $request->house_owner_id,
            'tenant_id' => $request->house_owner_id,
        ]);

        return redirect()->route('admin.buildings.index')
            ->with('success', 'Building created and assigned successfully');
    }

    public function show(Building $building)
    {
        $building->load(['houseOwner', 'flats', 'tenants.user']);
        return view('admin.buildings.show', compact('building'));
    }

    public function edit(Building $building)
    {
        $houseOwners = User::role('house_owner')->get();
        return view('admin.buildings.edit', compact('building', 'houseOwners'));
    }

    public function update(Request $request, Building $building)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'house_owner_id' => 'required|exists:users,id',
        ]);

        $building->update([
            'name' => $request->name,
            'address' => $request->address,
            'house_owner_id' => $request->house_owner_id,
            'tenant_id' => $request->house_owner_id,
        ]);

        return redirect()->route('admin.buildings.index')
            ->with('success', 'Building updated successfully');
    }

    public function destroy(Building $building)
    {
        $building->delete();
        return redirect()->route('admin.buildings.index')
            ->with('success', 'Building deleted successfully');
    }
}
