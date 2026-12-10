<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\PurchasedProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Throwable;

class PurchasedProductController extends Controller
{
    public function index(Request $request)
    {
        $customer = $request->user()->customer;

        abort_if(!$customer, 403);

        $products = $customer->purchasedProducts()
            ->with('product')
            ->latest()
            ->paginate(10);

        return view('customer.products.index', compact('products'));
    }

    public function create()
    {
        return view('customer.products.create');
    }

    public function store(Request $request)
    {
        $customer = $request->user()->customer;

        abort_if(!$customer, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'serial_number' => [
                'required',
                'string',
                'max:100',
                'unique:products,serial_number',
            ],
            'purchase_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
            'warranty_months' => [
                'required',
                'integer',
                'min:1',
                'max:120',
            ],
            'receipt' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $expiry = Carbon::parse($data['purchase_date'])
            ->addMonthsNoOverflow((int) $data['warranty_months'])
            ->toDateString();

        $receiptPath = $request->file('receipt')
            ->store('receipts', 'local');

        abort_if(!$receiptPath, 500, 'Receipt upload failed.');

        try {

            DB::transaction(function () use (
                $data,
                $customer,
                $expiry,
                $receiptPath
            ) {

                $product = Product::create([
                    'name' => $data['name'],
                    'serial_number' => $data['serial_number'],
                    'purchase_date' => $data['purchase_date'],
                    'warranty_expiry' => $expiry,
                ]);

                $purchase = new PurchasedProduct();

                $purchase->customer_id = $customer->id;
                $purchase->product_id = $product->id;
                $purchase->receipt_path = $receiptPath;
                $purchase->verification_status = 'Pending';

                $purchase->save();
            });

        } catch (Throwable $exception) {

            Storage::disk('local')->delete($receiptPath);

            throw $exception;
        }

        return redirect()
            ->route('customer.products.index')
            ->with(
                'success',
                'Product registered successfully. Awaiting administrator verification.'
            );
    }

    public function receipt(
        Request $request,
        PurchasedProduct $purchase
    ) {
        $customer = $request->user()->customer;

        abort_unless(
            $customer &&
            (int) $purchase->customer_id === (int) $customer->id,
            403
        );

        abort_unless(
            $purchase->receipt_path &&
            Storage::disk('local')->exists($purchase->receipt_path),
            404
        );

        return Storage::disk('local')->download(
            $purchase->receipt_path
        );
    }
}
