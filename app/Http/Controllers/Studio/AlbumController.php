<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    /**
     * List albums
     */
    public function index()
    {
        $studioId = session('studio_id');

        if (!$studioId) {
            return redirect('/login')->with('error', 'Session expired.');
        }

        $albums = DB::table('albums')
            ->select(
                'albums.*',
                DB::raw('(SELECT COUNT(*) FROM album_images WHERE album_images.album_id = albums.album_id) AS image_count')
            )
            ->where('albums.studio_id', $studioId)
            ->orderByDesc('albums.created_at')
            ->get();

        return view('studio.albums.index', compact('albums'));
    }
    /**
     * Show create album form
     */
    public function create()
    {
        $studioId = session('studio_id');

        if (!$studioId) {
            return redirect('/login')->with('error', 'Session expired.');
        }

        $customers = DB::table('customers')
            ->where('studio_id', $studioId)
            ->orderBy('customer_name')
            ->get();

        return view('studio.albums.create', compact('customers'));
    }

    /**
     * Store album
     */
    public function store(Request $request)
    {
        $studioId = session('studio_id');

        if (!$studioId) {
            return redirect('/login')->with('error', 'Session expired.');
        }

        $request->validate([
            'customer_id' => 'required|exists:customers,customer_id',
            'album_name'  => 'required|string|max:255',
            'cover_image' => 'required|image|mimes:jpg,jpeg,png,gif|max:5120',
        ]);

        // ✅ Verify customer belongs to this studio
        $customer = DB::table('customers')
            ->where('customer_id', $request->customer_id)
            ->where('studio_id', $studioId)
            ->first();

        if (!$customer) {
            return back()->with('error', 'Invalid customer selected.');
        }

        // ✅ Upload cover image
        $coverName = 'cover_' . uniqid() . '.' . $request->file('cover_image')->extension();

        $request->file('cover_image')->move(
            public_path('uploads/covers'),
            $coverName
        );

        // ✅ Insert album & get ID
        $albumId = DB::table('albums')->insertGetId([
            'studio_id'   => $studioId,
            'customer_id' => $request->customer_id,
            'album_name'  => $request->album_name,
            'cover_image' => $coverName,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // ✅ Create album folder
        $albumFolder = public_path('uploads/albums/' . $albumId);
        if (!is_dir($albumFolder)) {
            mkdir($albumFolder, 0755, true);
        }

        // ✅ CORRECT ROUTE
        return redirect()
            ->route('studio.albums.upload.form', ['album' => $albumId])
            ->with('success', 'Album created successfully!');
    }

    /**
     * Delete album and related files
     */
    public function destroy($albumId)
    {
        $studioId = session('studio_id');

        if (!$studioId) {
            return redirect('/login')->with('error', 'Session expired.');
        }

        $album = DB::table('albums')
            ->where('album_id', $albumId)
            ->where('studio_id', $studioId)
            ->first();

        if (!$album) {
            return back()->with('error', 'Album not found.');
        }

        DB::transaction(function () use ($albumId, $album) {
            // Delete cover image (supports stored filename or stored path)
            if (!empty($album->cover_image)) {
                $directCoverPath = public_path($album->cover_image);
                $fallbackCoverPath = public_path('uploads/covers/' . $album->cover_image);

                if (File::exists($directCoverPath)) {
                    File::delete($directCoverPath);
                } elseif (File::exists($fallbackCoverPath)) {
                    File::delete($fallbackCoverPath);
                }
            }

            // Delete QR code if exists
            if (!empty($album->qr_code)) {
                Storage::disk('public')->delete($album->qr_code);
            }

            // Delete album image folder (public disk)
            Storage::disk('public')->deleteDirectory("albums/{$albumId}");
            // Delete legacy local-disk folder (storage/app/private)
            Storage::disk('local')->deleteDirectory("public/albums/{$albumId}");

            // Delete legacy album folder (public/uploads)
            $legacyAlbumFolder = public_path('uploads/albums/' . $albumId);
            if (File::exists($legacyAlbumFolder)) {
                File::deleteDirectory($legacyAlbumFolder);
            }

            // Delete DB records
            DB::table('album_images')
                ->where('album_id', $albumId)
                ->delete();

            DB::table('albums')
                ->where('album_id', $albumId)
                ->delete();
        });

        return back()->with('success', 'Album deleted successfully!');
    }
}
