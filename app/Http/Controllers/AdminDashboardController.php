<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Only admins should access this
        if (!Auth::user()->hasRole('Admin')) {
            abort(403);
        }

        $stats = [
            'total_packages' => Package::count(),
            'active_packages' => Package::where('current_status', '!=', 'Bezorgd')->count(),
            'total_companies' => Company::count(),
            'total_users' => User::count(),
            'total_revenue_cents' => Package::sum('shipping_cost_cents'),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Display the list of users with role filtering.
     */
    public function users(Request $request)
    {
        // Only admins should access this
        if (!Auth::user()->hasRole('Admin')) {
            abort(403);
        }

        $roleFilter = $request->query('role');
        $query = User::query();

        if ($roleFilter) {
            $query->whereHas('roles', function ($q) use ($roleFilter) {
                $q->where('name', $roleFilter);
            });
        }

        $users = $query->orderBy('name')->get();

        return view('admin.users', compact('users', 'roleFilter'));
    }

    /**
     * Switch impersonated role.
     */
    public function switchRole(Request $request)
    {
        $request->validate(['role' => 'required|string']);
        session(['impersonated_role' => $request->role]);
        return redirect()->route('packages.index')->with('success', 'Rol gewisseld naar: ' . $request->role);
    }

    /**
     * Stop impersonating.
     */
    public function stopImpersonation()
    {
        session()->forget('impersonated_role');
        return back()->with('success', 'Impersonatie gestopt.');
    }
}
