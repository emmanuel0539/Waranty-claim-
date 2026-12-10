<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function adminLogin()
    {
        return view('auth.login', [
            'portal' => 'admin'
        ]);
    }

    public function customerLogin()
    {
        return view('auth.login', [
            'portal' => 'customer'
        ]);
    }

    public function authenticateAdmin(Request $request)
    {
        return $this->authenticatePortal($request, 'admin');
    }

    public function authenticateCustomer(Request $request)
    {
        return $this->authenticatePortal($request, 'customer');
    }

    private function authenticatePortal(
        Request $request,
        string $role
    ) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['role'] = $role;
        $credentials['is_active'] = true;

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Invalid credentials or unauthorized account for this portal.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        if ($role === 'admin') {
            return redirect()->route('dashboard');
        }

        return redirect()->route('customer.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }
}
