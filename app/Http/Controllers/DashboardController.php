<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Claim;

class DashboardController extends Controller
{
    public function index()
    {
        $months = [];
        $monthlyClaims = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->startOfMonth()->subMonths($i);

            $months[] = $date->format('M Y');

            $monthlyClaims[] = Claim::whereYear('claim_date', $date->year)
                ->whereMonth('claim_date', $date->month)
                ->count();
        }

        return view('dashboard', [
            'customers' => Customer::count(),
            'products' => Product::count(),
            'total' => Claim::count(),
            'pending' => Claim::where('status', 'Pending')->count(),
            'approved' => Claim::where('status', 'Approved')->count(),
            'rejected' => Claim::where('status', 'Rejected')->count(),
            'completed' => Claim::where('status', 'Completed')->count(),
            'claims' => Claim::with('customer', 'product')
                ->latest()->take(5)->get(),
            'months' => $months,
            'monthlyClaims' => $monthlyClaims
        ]);
    }
}