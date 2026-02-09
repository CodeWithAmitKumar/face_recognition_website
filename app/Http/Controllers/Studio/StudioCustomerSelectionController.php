<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudioCustomerSelectionController extends Controller
{
    /**
     * List customer selections
     */
    public function index()
    {
        $studioId = session('studio_id');

        $albums = DB::table('albums as a')
            ->join('customers as c', 'a.customer_id', '=', 'c.customer_id')
            ->leftJoin('customer_photo_selections as cps', 'a.album_id', '=', 'cps.album_id')
            ->where('a.studio_id', $studioId)
            ->whereIn('a.selection_status', ['submitted', 'approved'])
            ->groupBy(
                'a.album_id',
                'a.album_name',
                'a.cover_image',
                'a.selection_status',
                'a.created_at',
                'c.customer_name',
                'c.email'
            )
            ->selectRaw("
                a.album_id,
                a.album_name,
                a.cover_image,
                a.selection_status,
                a.created_at,
                c.customer_name,
                c.email as customer_email,
                COUNT(cps.selection_id) as selected_count,
                (SELECT COUNT(*) FROM album_images WHERE album_id = a.album_id) as total_photos
            ")
            ->orderBy('a.selection_status')
            ->orderByDesc('a.created_at')
            ->get();

        $stats = DB::table('albums')
            ->where('studio_id', $studioId)
            ->whereIn('selection_status', ['submitted', 'approved'])
            ->selectRaw("
                COUNT(*) as total_submitted,
                SUM(selection_status='submitted') as pending_approval,
                SUM(selection_status='approved') as approved
            ")
            ->first();

        return view('studio.selections.index', compact('albums', 'stats'));
    }

    /**
     * Approve customer selection
     */
    public function approve(Request $request, $albumId)
    {
        $studioId = session('studio_id');

        $album = DB::table('albums')
            ->where('album_id', $albumId)
            ->where('studio_id', $studioId)
            ->first();

        if (!$album) {
            return back()->with('error', 'Album not found');
        }

        $selectedIds = DB::table('customer_photo_selections')
            ->where('album_id', $albumId)
            ->pluck('image_id')
            ->toArray();

        if (count($selectedIds) === 0) {
            return back()->with('error', 'No photos selected by customer');
        }

        $images = DB::table('album_images')
            ->where('album_id', $albumId)
            ->get();

        $deleted = 0;

        foreach ($images as $image) {
            if (!in_array($image->image_id, $selectedIds)) {

                // delete file
                Storage::disk('public')->delete(
                    "albums/{$albumId}/{$image->image_path}"
                );
                Storage::disk('local')->delete(
                    "public/albums/{$albumId}/{$image->image_path}"
                );

                // delete DB record
                DB::table('album_images')
                    ->where('image_id', $image->image_id)
                    ->delete();

                $deleted++;
            }
        }

        DB::table('customer_photo_selections')
            ->where('album_id', $albumId)
            ->update(['status' => 'approved']);

        DB::table('albums')
            ->where('album_id', $albumId)
            ->update(['selection_status' => 'approved']);

        return back()->with(
            'success',
            "Selection approved! Kept " . count($selectedIds) . " photo(s), removed {$deleted}."
        );
    }
}
