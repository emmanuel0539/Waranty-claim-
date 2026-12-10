<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $customer = $request->user()->customer;

        abort_if(!$customer, 403);

        return view('customer.profile.edit', compact('customer'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        abort_if(!$customer, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($user, $customer, $data) {

            $user->update([
                'name' => $data['name'],
            ]);

            $customer->update($data);
        });

        return back()->with(
            'success',
            'Your profile has been updated successfully.'
        );
    }
}
