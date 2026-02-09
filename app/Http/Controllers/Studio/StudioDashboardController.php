<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class StudioDashboardController extends Controller
{
    public function index(Request $request)
    {
        // ✅ Session check (same behavior as old PHP)
        $studioId = session('studio_id');

        if (!$studioId) {
            return redirect('/login')
                ->with('error', 'Session expired. Please login again.');
        }

        // ✅ Fetch studio
        $studio = DB::table('studios')
            ->where('studio_id', $studioId)
            ->first();

        if (!$studio) {
            session()->flush();
            return redirect('/login')
                ->with('error', 'Studio not found. Please login again.');
        }

        // ✅ Status check (same as requireStudioLogin + status logic)
        $isInactive = $studio->status === 'inactive';

        if ($isInactive) {
            session()->flash(
                'status_error',
                'Your studio account is deactivated. Please contact admin.'
            );
        }

        // =========================
        // 📊 DASHBOARD STATS
        // =========================

        $totalAlbums = DB::table('albums')
            ->where('studio_id', $studioId)
            ->count();

        $totalCustomers = DB::table('customers')
            ->where('studio_id', $studioId)
            ->count();

        $totalImages = DB::table('album_images as ai')
            ->join('albums as a', 'ai.album_id', '=', 'a.album_id')
            ->where('a.studio_id', $studioId)
            ->count();

        $totalSearches = DB::table('search_logs as sl')
            ->join('albums as a', 'sl.album_id', '=', 'a.album_id')
            ->where('a.studio_id', $studioId)
            ->count();

        $stats = DB::table('albums')
            ->where('studio_id', $studioId)
            ->whereIn('selection_status', ['submitted', 'approved'])
            ->selectRaw("
                COUNT(*) as total_submitted,
                SUM(selection_status='submitted') as pending_approval,
                SUM(selection_status='approved') as approved
            ")
            ->first();

        // =========================
        // 📂 RECENT ALBUMS
        // =========================

        $recentAlbums = DB::table('albums as a')
            ->leftJoin('album_images as ai', 'a.album_id', '=', 'ai.album_id')
            ->select(
                'a.album_id',
                'a.album_name',
                'a.cover_image',
                'a.created_at',
                DB::raw('COUNT(ai.image_id) as image_count')
            )
            ->where('a.studio_id', $studioId)
            ->groupBy(
                'a.album_id',
                'a.album_name',
                'a.cover_image',
                'a.created_at'
            )
            ->orderByDesc('a.created_at')
            ->limit(6)
            ->get();

        // ✅ Pass everything to blade
        return view('studio.dashboard', compact(
            'studio',
            'isInactive',
            'totalAlbums',
            'totalCustomers',
            'totalImages',
            'totalSearches',
            'recentAlbums',
            'stats'
        ));
    }
}
