<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomerProfileController extends Controller
{
    public function index()
    {
        $customerId = session('customer_id');

        $customer = DB::table('customers as c')
            ->join('studios as s', 'c.studio_id', '=', 's.studio_id')
            ->where('c.customer_id', $customerId)
            ->select(
                'c.*',
                's.studio_name',
                's.email as studio_email',
                's.contact_no as studio_contact'
            )
            ->first();

        return view('customer.profile', compact('customer'));
    }

    public function changePassword(Request $request)
    {
        $customerId = session('customer_id');

        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        $customer = DB::table('customers')
            ->where('customer_id', $customerId)
            ->first();

        if (!Hash::check($request->current_password, $customer->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        DB::table('customers')
            ->where('customer_id', $customerId)
            ->update([
                'password' => Hash::make($request->new_password),
            ]);

        return back()->with('success', 'Password changed successfully!');
    }
}
