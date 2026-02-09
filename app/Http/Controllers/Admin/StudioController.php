<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\StudioCredentialsMail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class StudioController extends Controller
{
    // =======================
    // CREATE STUDIO FORM
    // =======================
    public function create()
    {
        return view('admin.studios.create');
    }

    // =======================
    // STORE STUDIO
    // =======================
    public function store(Request $request)
    {
        $request->validate([
            'owner_name'  => 'required|string|max:255',
            'studio_name' => 'required|string|max:255',
            'email'       => 'required|email|unique:studios,email',
            'address_at'  => 'required|string',
            'district'    => 'required|string',
            'state'       => 'required|string',
            'pin_code'    => 'required|digits:6',
            'whatsapp_no' => 'required|digits:10',
            'contact_no'  => 'required|digits:10',
        ]);

        $plainPassword = Str::random(6);

        $studio = Studio::create([
            'owner_name'  => $request->owner_name,
            'studio_name' => $request->studio_name,
            'email'       => $request->email,
            'password'    => Hash::make($plainPassword),
            'address_at'  => $request->address_at,
            'address_po'  => $request->address_po,
            'district'    => $request->district,
            'state'       => $request->state,
            'pin_code'    => $request->pin_code,
            'whatsapp_no' => $request->whatsapp_no,
            'contact_no'  => $request->contact_no,
            'status'      => 'active',
        ]);

        try {
            Mail::to($studio->email)->send(
                new StudioCredentialsMail(
                    $studio->owner_name,
                    $studio->studio_name,
                    $studio->email,
                    $plainPassword
                )
            );

            return back()->with(
                'success',
                'Studio created & credentials emailed successfully.'
            );

        } catch (\Exception $e) {
            return back()->with(
                'success',
                "Studio created, but email failed.<br>
                 Email: {$studio->email}<br>
                 Password: {$plainPassword}"
            );
        }
    }

    // =======================
    // MANAGE STUDIOS PAGE
    // =======================
    public function index()
    {
        $studios = DB::table('studios')
            ->select(
                'studios.*',
                DB::raw('(SELECT COUNT(*) FROM albums WHERE albums.studio_id = studios.studio_id) AS album_count')
            )
            ->orderByDesc('studios.created_at')
            ->get();

        return view('admin.studios.index', compact('studios'));
    }

    // =======================
    // TOGGLE STATUS (AJAX)
    // =======================
    public function toggleStatus(Request $request)
    {
        $studio = DB::table('studios')
            ->where('studio_id', $request->studio_id)
            ->first();

        if (!$studio) {
            return response()->json(['success' => false]);
        }

        $newStatus = $studio->status === 'active' ? 'inactive' : 'active';

        DB::table('studios')
            ->where('studio_id', $request->studio_id)
            ->update(['status' => $newStatus]);

        return response()->json([
            'success' => true,
            'status'  => $newStatus
        ]);
    }

    // =======================
    // EDIT STUDIO FORM
    // =======================
    public function edit($id)
    {
        $studio = DB::table('studios')
            ->where('studio_id', $id)
            ->first();

        if (!$studio) {
            return redirect()->route('admin.studios.index');
        }

        return view('admin.studios.edit', compact('studio'));
    }

    // =======================
    // UPDATE STUDIO
    // =======================
    public function update(Request $request, $id)
    {
        $request->validate([
            'owner_name'  => 'required|string|max:255',
            'studio_name' => 'required|string|max:255',
            'email'       => 'required|email',
            'address_at'  => 'required|string',
            'district'    => 'required|string',
            'state'       => 'required|string',
            'pin_code'    => 'required|digits:6',
            'whatsapp_no' => 'required|digits:10',
            'contact_no'  => 'required|digits:10',
        ]);

        DB::table('studios')
            ->where('studio_id', $id)
            ->update([
                'owner_name'  => $request->owner_name,
                'studio_name' => $request->studio_name,
                'email'       => $request->email,
                'address_at'  => $request->address_at,
                'address_po'  => $request->address_po,
                'district'    => $request->district,
                'state'       => $request->state,
                'pin_code'    => $request->pin_code,
                'whatsapp_no' => $request->whatsapp_no,
                'contact_no'  => $request->contact_no,
            ]);

        return redirect()
            ->route('admin.studios.edit', $id)
            ->with('success', 'Studio updated successfully!');
    }


    // =======================
// DELETE STUDIO
// =======================
public function destroy($id)
{
    // Get studio
    $studio = DB::table('studios')
        ->where('studio_id', $id)
        ->first();

    if (!$studio) {
        return redirect()->route('admin.studios.index');
    }

    DB::transaction(function () use ($id) {
        // Get all albums of studio
        $albums = DB::table('albums')
            ->where('studio_id', $id)
            ->get();

        $albumIds = $albums->pluck('album_id')->all();

        foreach ($albums as $album) {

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

            // Delete QR code from storage disk
            if (!empty($album->qr_code)) {
                Storage::disk('public')->delete($album->qr_code);
            }

            // Delete album images folder (storage disk)
            Storage::disk('public')->deleteDirectory("albums/{$album->album_id}");
            // Delete legacy local-disk folder (storage/app/private)
            Storage::disk('local')->deleteDirectory("public/albums/{$album->album_id}");

            // Delete legacy album folder (public/uploads)
            $legacyAlbumFolder = public_path('uploads/albums/' . $album->album_id);
            if (File::exists($legacyAlbumFolder)) {
                File::deleteDirectory($legacyAlbumFolder);
            }
        }

        // Delete album images from DB
        if (!empty($albumIds)) {
            DB::table('album_images')
                ->whereIn('album_id', $albumIds)
                ->delete();
        }

        // Delete albums
        DB::table('albums')
            ->where('studio_id', $id)
            ->delete();

        // Delete customers
        DB::table('customers')
            ->where('studio_id', $id)
            ->delete();

        // Delete studio
        DB::table('studios')
            ->where('studio_id', $id)
            ->delete();
    });

    return redirect()
        ->route('admin.studios.index')
        ->with('success', 'Studio deleted successfully!');
}
// =======================
// VIEW STUDIO ALBUMS
// =======================
public function albums($id)
{
    // Get studio
    $studio = DB::table('studios')
        ->where('studio_id', $id)
        ->first();

    if (!$studio) {
        return redirect()->route('admin.studios.index');
    }

    // Get albums with image count (NO GROUP BY error)
    $albums = DB::table('albums')
        ->select(
            'albums.*',
            DB::raw('(SELECT COUNT(*) FROM album_images WHERE album_images.album_id = albums.album_id) AS image_count')
        )
        ->where('albums.studio_id', $id)
        ->orderByDesc('albums.created_at')
        ->get();

    return view('admin.studios.albums', compact('studio', 'albums'));
}

}
