<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $customer = $request->user()->customer;

        abort_if(!$customer, 403, 'Customer profile not found.');

        $totalProducts = DB::table('purchased_products')
            ->where('customer_id', $customer->id)
            ->count();

        $totalClaims = $customer->claims()->count();

        $pendingClaims = $customer->claims()
            ->where('status', 'Pending')
            ->count();

        $resolvedClaims = $customer->claims()
            ->whereIn('status', ['Completed', 'Resolved'])
            ->count();

        return view('customer.dashboard', compact(
            'customer',
            'totalProducts',
            'totalClaims',
            'pendingClaims',
            'resolvedClaims'
        ));
    }
}
