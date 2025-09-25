<?php


namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class ProfileController extends Controller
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

        if (!$user->tenantProfile) {
            return redirect()->route('dashboard')
                ->with('error', 'Tenant profile not found.');
        }

        $tenantProfile = $user->tenantProfile->load(['building.houseOwner', 'flat']);

        return view('tenant.profile', compact('tenantProfile'));
    }
}
