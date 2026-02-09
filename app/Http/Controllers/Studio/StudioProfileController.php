<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class StudioProfileController extends Controller
{
    /**
     * Show profile page
     */
    public function index()
    {
        $studioId = session('studio_id');

        $studio = DB::table('studios')
            ->where('studio_id', $studioId)
            ->first();

        return view('studio.profile', compact('studio'));
    }

    /**
     * Update profile info
     */
    public function updateProfile(Request $request)
    {
        $studioId = session('studio_id');

        $request->validate([
            'owner_name'  => 'required|string|max:255',
            'studio_name' => 'required|string|max:255',
            'address_at'  => 'required|string',
            'district'    => 'required|string',
            'state'       => 'required|string',
            'pin_code'    => 'required|digits:6',
            'whatsapp_no' => 'required|digits:10',
            'contact_no'  => 'required|digits:10',
        ]);

        DB::table('studios')
            ->where('studio_id', $studioId)
            ->update([
                'owner_name'  => $request->owner_name,
                'studio_name' => $request->studio_name,
                'address_at'  => $request->address_at,
                'address_po'  => $request->address_po,
                'district'    => $request->district,
                'state'       => $request->state,
                'pin_code'    => $request->pin_code,
                'whatsapp_no' => $request->whatsapp_no,
                'contact_no'  => $request->contact_no,
                'updated_at'  => now(),
            ]);

        session(['studio_name' => $request->studio_name]);

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $studioId = session('studio_id');

        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        $studio = DB::table('studios')
            ->where('studio_id', $studioId)
            ->first();

        if (!Hash::check($request->current_password, $studio->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        DB::table('studios')
            ->where('studio_id', $studioId)
            ->update([
                'password' => Hash::make($request->new_password),
            ]);

        return back()->with('success', 'Password changed successfully!');
    }
    /**
     * Delete studio and all related data (albums, images, folders, QR codes)
     */
    public function destroyStudio(Request $request)
    {
        $studioId = session('studio_id');

        DB::transaction(function () use ($studioId) {

            // 1. Get all albums of the studio
            $albums = DB::table('albums')
                ->where('studio_id', $studioId)
                ->get();

            foreach ($albums as $album) {

                // 2. Delete cover image (supports stored filename or stored path)
                if (!empty($album->cover_image)) {
                    $directCoverPath = public_path($album->cover_image);
                    $fallbackCoverPath = public_path('uploads/covers/' . $album->cover_image);

                    if (File::exists($directCoverPath)) {
                        File::delete($directCoverPath);
                    } elseif (File::exists($fallbackCoverPath)) {
                        File::delete($fallbackCoverPath);
                    }
                }

                // 3. Delete QR code if exists
                if (!empty($album->qr_code)) {
                    Storage::disk('public')->delete($album->qr_code);
                }

                // 4. Delete album image folder (storage disk)
                Storage::disk('public')->deleteDirectory(
                    "albums/{$album->album_id}"
                );
                // Delete legacy local-disk folder (storage/app/private)
                Storage::disk('local')->deleteDirectory(
                    "public/albums/{$album->album_id}"
                );

                // 5. Delete legacy album folder (public/uploads)
                $legacyAlbumFolder = public_path('uploads/albums/' . $album->album_id);
                if (File::exists($legacyAlbumFolder)) {
                    File::deleteDirectory($legacyAlbumFolder);
                }

                // 6. Delete album images from DB
                DB::table('album_images')
                    ->where('album_id', $album->album_id)
                    ->delete();
            }

            // 7. Delete albums
            DB::table('albums')
                ->where('studio_id', $studioId)
                ->delete();

            // 8. Delete customers
            DB::table('customers')
                ->where('studio_id', $studioId)
                ->delete();

            // 9. Delete studio
            DB::table('studios')
                ->where('studio_id', $studioId)
                ->delete();
        });

        // 7. Logout studio
        session()->flush();

        return redirect()->route('login')
            ->with('success', 'Studio account and all related data deleted successfully.');
    }

}
