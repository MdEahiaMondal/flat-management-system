<?php


namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Building;
use App\Models\Flat;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        } elseif ($user->hasRole('house_owner')) {
            return $this->houseOwnerDashboard();
        } elseif ($user->hasRole('tenant')) {
            return $this->tenantDashboard();
        }
        return view('dashboard');
    }

    private function adminDashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_buildings' => Building::count(),
            'total_flats' => Flat::count(),
            'total_bills' => Bill::count(),
            'unpaid_bills' => Bill::where('status', 'unpaid')->count(),
        ];

        $recentBills = Bill::with(['flat.building.houseOwner', 'billCategory'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboards.admin', compact('stats', 'recentBills'));
    }

    private function houseOwnerDashboard()
    {
        $user = auth()->user();

        $stats = [
            'total_buildings' => $user->buildings()->count(),
            'total_flats' => Flat::whereHas('building', function ($query) use ($user) {
                $query->where('house_owner_id', $user->id);
            })->count(),
            'total_bills' => Bill::whereHas('flat.building', function ($query) use ($user) {
                $query->where('house_owner_id', $user->id);
            })->count(),
            'unpaid_bills' => Bill::whereHas('flat.building', function ($query) use ($user) {
                $query->where('house_owner_id', $user->id);
            })->where('status', 'unpaid')->count(),
            'total_revenue' => Bill::whereHas('flat.building', function ($query) use ($user) {
                $query->where('house_owner_id', $user->id);
            })->where('status', 'paid')->sum('amount'),
        ];

        $recentBills = Bill::with(['flat.building', 'billCategory'])
            ->whereHas('flat.building', function ($query) use ($user) {
                $query->where('house_owner_id', $user->id);
            })
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboards.house-owner', compact('stats', 'recentBills'));
    }

    private function tenantDashboard()
    {
        return view('dashboards.tenant');
    }
}
