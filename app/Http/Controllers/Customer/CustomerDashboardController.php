<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $customerId = session('customer_id');

        if (!$customerId) {
            return redirect('/login')
                ->with('error', 'Session expired. Please login again.');
        }

        $customer = DB::table('customers as c')
            ->leftJoin('studios as s', 'c.studio_id', '=', 's.studio_id')
            ->select('c.*', 's.studio_name')
            ->where('c.customer_id', $customerId)
            ->first();

        if (!$customer) {
            session()->flush();
            return redirect('/login')
                ->with('error', 'Customer not found. Please login again.');
        }

        $albums = DB::table('albums')
            ->select(
                'albums.*',
                DB::raw('(SELECT COUNT(*) FROM album_images WHERE album_images.album_id = albums.album_id) AS image_count')
            )
            ->where('albums.customer_id', $customerId)
            ->orderByDesc('albums.created_at')
            ->get();

        $totalPhotos = DB::table('album_images as ai')
            ->join('albums as a', 'ai.album_id', '=', 'a.album_id')
            ->where('a.customer_id', $customerId)
            ->count();

        return view('customer.dashboard', compact('customer', 'albums', 'totalPhotos'));
    }
}
