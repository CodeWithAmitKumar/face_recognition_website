<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $total_studios = DB::table('studios')->count();
        $active_studios = DB::table('studios')->where('status', 'active')->count();
        $total_albums = DB::table('albums')->count();
        $total_images = DB::table('album_images')->count();

        // Recent studios
        $recent_studios = DB::table('studios')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'total_studios',
            'active_studios',
            'total_albums',
            'total_images',
            'recent_studios'
        ));
    }
}
