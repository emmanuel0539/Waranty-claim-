<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function index(Request $request)
{
    $request->validate([
        'search' => 'nullable|string|max:100',
        'status' => 'nullable|in:Pending,Approved,Rejected,Completed',
        'from' => 'nullable|date',
        'to' => 'nullable|date|after_or_equal:from'
    ]);

    $query = Claim::with('customer', 'product');

    if ($request->filled('search')) {
        $search = $request->search;
        $id = preg_replace('/^WC-/i', '', $search);

        $query->where(function ($q) use ($search, $id) {

            if (ctype_digit($id)) {
                $q->where('id', (int) $id);
            }

            $q->orWhereHas('customer', function ($c) use ($search) {
                $c->where('name', 'like', "%$search%");
            })->orWhereHas('product', function ($p) use ($search) {
                $p->where('name', 'like', "%$search%")
                  ->orWhere('serial_number', 'like', "%$search%");
            });
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('from')) {
        $query->whereDate('claim_date', '>=', $request->from);
    }

    if ($request->filled('to')) {
        $query->whereDate('claim_date', '<=', $request->to);
    }

   $claims = $query->latest()->paginate(10)->withQueryString();

    return view('claims.index', compact('claims'));
}

    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();

        return view('claims.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:products,id',
            'claim_date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'issue_description' => 'required|string',
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($data['claim_date'] < $product->purchase_date ||
            $data['claim_date'] > $product->warranty_expiry) {

            $data['status'] = 'Rejected';
            $data['remarks'] = 'Claim date is outside the warranty period.';

        } else {
            $data['status'] = 'Pending';
        }

        Claim::create($data);

        return redirect()->route('claims.index')
            ->with('success', 'Claim registered successfully.');
    }

    public function edit(Claim $claim)
    {
        $customers = Customer::all();
        $products = Product::all();

        return view('claims.edit',
            compact('claim', 'customers', 'products'));
    }

    public function update(Request $request, Claim $claim)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:products,id',
            'claim_date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'issue_description' => 'required|string',
            'status' => 'required|in:Pending,Approved,Rejected,Completed',
            'remarks' => 'nullable|string'
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($data['claim_date'] < $product->purchase_date ||
            $data['claim_date'] > $product->warranty_expiry) {

            $data['status'] = 'Rejected';
            $data['remarks'] = 'Claim date is outside the warranty period.';
        }

        $claim->update($data);

        return redirect()->route('claims.index')
            ->with('success', 'Claim updated successfully.');
    }

    public function destroy(Claim $claim)
    {
        $claim->delete();

        return redirect()->route('claims.index')
            ->with('success', 'Claim deleted successfully.');
    }


    public function show(Claim $claim)
{
    $claim->load('customer', 'product');

    return view('claims.show', compact('claim'));
}
}