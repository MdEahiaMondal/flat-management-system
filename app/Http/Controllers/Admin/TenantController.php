<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class TenantController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware(['auth', 'role:admin']),
        ];
    }

    public function index()
    {
        $tenants = Tenant::with(['user', 'building.houseOwner', 'flat'])
            ->paginate(15);
        return view('admin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        $users = User::role('tenant')->get();
        $buildings = Building::with('houseOwner')->get();
        return view('admin.tenants.create', compact('users', 'buildings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'building_id' => 'required|exists:buildings,id',
            'flat_id' => 'nullable|exists:flats,id',
            'move_in_date' => 'required|date',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->flat_id) {
            $building = Building::find($request->building_id);
            if (!$building->flats()->where('id', $request->flat_id)->exists()) {
                return back()->withErrors(['flat_id' => 'Selected flat does not belong to the selected building']);
            }
        }

        $existingTenant = Tenant::where('user_id', $request->user_id)
            ->where('building_id', $request->building_id)
            ->where('status', 'active')
            ->first();

        if ($existingTenant) {
            return back()->withErrors(['user_id' => 'This tenant is already assigned to this building']);
        }

        Tenant::create($request->all());

        $building = Building::find($request->building_id);
        User::find($request->user_id)->update([
            'assigned_to' => $building->house_owner_id
        ]);

        return redirect()->route('admin.tenants.index')
            ->with('success', 'Tenant assigned successfully');
    }

    public function show(Tenant $tenant)
    {
        $tenant->load(['user', 'building.houseOwner', 'flat']);
        return view('admin.tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant)
    {
        $users = User::role('tenant')->get();
        $buildings = Building::with('houseOwner')->get();
        $flats = $tenant->building ? $tenant->building->flats : collect();
        return view('admin.tenants.edit', compact('tenant', 'users', 'buildings', 'flats'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'building_id' => 'required|exists:buildings,id',
            'flat_id' => 'nullable|exists:flats,id',
            'move_in_date' => 'required|date',
            'move_out_date' => 'nullable|date|after:move_in_date',
            'status' => 'required|in:active,inactive',
        ]);

        $tenant->update($request->all());

        $building = Building::find($request->building_id);
        User::find($request->user_id)->update([
            'assigned_to' => $building->house_owner_id
        ]);

        return redirect()->route('admin.tenants.index')
            ->with('success', 'Tenant updated successfully');
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->user->update(['assigned_to' => null]);

        $tenant->delete();

        return redirect()->route('admin.tenants.index')
            ->with('success', 'Tenant removed successfully');
    }

    public function getFlats(Building $building)
    {
        $flats = $building->flats ?? collect();
        return response()->json($flats);
    }
}
