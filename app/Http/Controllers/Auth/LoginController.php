<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // SHOW LOGIN PAGE
    public function showLogin()
    {
        return view('auth.login');
    }

    // HANDLE LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        /* =========================
           CHECK STUDIO FIRST
        ==========================*/
        $studio = DB::table('studios')
            ->where('email', $request->email)
            ->first();

        if ($studio && Hash::check($request->password, $studio->password)) {

            session([
                'user_type'   => 'studio',
                'studio_id'   => $studio->studio_id,
                'studio_name' => $studio->studio_name,
                'email'       => $studio->email,
            ]);

            $request->session()->regenerate();

            DB::table('studios')
                ->where('studio_id', $studio->studio_id)
                ->update(['last_login' => now()]);

            return redirect()->route('studio.dashboard');
        }

        /* =========================
           CHECK CUSTOMER
        ==========================*/
        $customer = DB::table('customers')
            ->where('email', $request->email)
            ->first();

        if ($customer && Hash::check($request->password, $customer->password)) {

            session([
                'user_type'    => 'customer',
                'customer_id'  => $customer->customer_id,
                'customer_name'=> $customer->customer_name,
                'studio_id'    => $customer->studio_id,
                'email'        => $customer->email,
            ]);

            $request->session()->regenerate();

            return redirect()->route('customer.dashboard');
        }

        return back()->with('error', 'Invalid email or password');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
