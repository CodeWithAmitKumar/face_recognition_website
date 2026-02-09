<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerAlbumController extends Controller
{
    public function view($albumId)
    {
        $customerId = session('customer_id');

        // Album verification
        $album = DB::table('albums')
            ->join('studios', 'albums.studio_id', '=', 'studios.studio_id')
            ->where('albums.album_id', $albumId)
            ->where('albums.customer_id', $customerId)
            ->select('albums.*', 'studios.studio_name')
            ->first();

        if (!$album) {
            return redirect()->route('customer.dashboard');
        }

        // Images + selection status
        $images = DB::table('album_images')
            ->leftJoin('customer_photo_selections', function ($join) use ($customerId) {
                $join->on('album_images.image_id', '=', 'customer_photo_selections.image_id')
                     ->where('customer_photo_selections.customer_id', $customerId);
            })
            ->where('album_images.album_id', $albumId)
            ->select(
                'album_images.*',
                'customer_photo_selections.selection_id'
            )
            ->orderByDesc('album_images.uploaded_at')
            ->get();

        $selectedCount = DB::table('customer_photo_selections')
            ->where('customer_id', $customerId)
            ->where('album_id', $albumId)
            ->count();

        return view('customer.album.view', compact(
            'album',
            'images',
            'selectedCount'
        ));
    }

    public function addSelection(Request $request, $albumId)
    {
        $customerId = session('customer_id');

        if (!$request->selected_photos) {
            return back();
        }

        foreach ($request->selected_photos as $imageId) {
            DB::table('customer_photo_selections')->updateOrInsert(
                [
                    'customer_id' => $customerId,
                    'album_id'    => $albumId,
                    'image_id'    => $imageId,
                ],
                [
                    'status' => 'pending',
                ]
            );
        }

        return back()->with('success', 'Photos added to selection!');
    }

    public function submitFinal($albumId)
    {
        $customerId = session('customer_id');

        $count = DB::table('customer_photo_selections')
            ->where('customer_id', $customerId)
            ->where('album_id', $albumId)
            ->count();

        if ($count === 0) {
            return back()->with('error', 'Select at least one photo.');
        }

        DB::table('albums')
            ->where('album_id', $albumId)
            ->update(['selection_status' => 'submitted']);

        return back()->with('success', 'Selection submitted for approval!');
    }
}
