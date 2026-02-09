<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Mail\CustomerCredentialsMail;

class CustomerManageController extends Controller
{
    /**
     * List customers
     */
    public function index()
    {
        $studioId = session('studio_id');

        if (!$studioId) {
            return redirect('/login')->with('error', 'Session expired.');
        }

        $customers = DB::table('customers as c')
            ->leftJoin('albums as a', 'c.customer_id', '=', 'a.customer_id')
            ->where('c.studio_id', $studioId)
            ->select(
                'c.customer_id',
                'c.customer_name',
                'c.email',
                'c.contact_no',
                'c.whatsapp_no',
                'c.district',
                'c.state',
                'c.created_at',
                DB::raw('COUNT(a.album_id) as album_count')
            )
            ->groupBy(
                'c.customer_id',
                'c.customer_name',
                'c.email',
                'c.contact_no',
                'c.whatsapp_no',
                'c.district',
                'c.state',
                'c.created_at'
            )
            ->orderByDesc('c.created_at')
            ->get();

        return view('studio.customers.index', compact('customers'));
    }

    /**
     * Show add customer form
     */
    public function create()
    {
        return view('studio.customers.create');
    }

    /**
     * Store customer + send email
     */
    public function store(Request $request)
    {
        $studioId   = session('studio_id');
        $studioName = session('studio_name');

        if (!$studioId) {
            return redirect('/login')->with('error', 'Session expired.');
        }

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'email'         => 'required|email',
            'address_at'    => 'required|string',
            'district'      => 'required|string',
            'state'         => 'required|string',
            'pin_code'      => 'required|digits:6',
            'whatsapp_no'   => 'required|digits:10',
            'contact_no'    => 'required|digits:10',
        ]);

        // Check email exists
        $emailExists =
            DB::table('customers')->where('email', $request->email)->exists() ||
            DB::table('studios')->where('email', $request->email)->exists();

        if ($emailExists) {
            return back()->with('error', 'Email already exists!');
        }

        // Generate password
        $plainPassword = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('customers')->insert([
            'studio_id'     => $studioId,
            'customer_name' => $request->customer_name,
            'email'         => $request->email,
            'password'      => Hash::make($plainPassword),
            'address_at'    => $request->address_at,
            'address_po'    => $request->address_po,
            'district'      => $request->district,
            'state'         => $request->state,
            'pin_code'      => $request->pin_code,
            'whatsapp_no'   => $request->whatsapp_no,
            'contact_no'    => $request->contact_no,
            'created_at'    => now(),
        ]);

        // Send email
        try {
            Mail::to($request->email)->send(
                new CustomerCredentialsMail(
                    $request->customer_name,
                    $request->email,
                    $plainPassword,
                    $studioName
                )
            );
            $emailSent = true;
        } catch (\Exception $e) {
            $emailSent = false;
        }

        session()->flash('customer_created', [
            'name'       => $request->customer_name,
            'email'      => $request->email,
            'password'   => $plainPassword,
            'email_sent' => $emailSent,
        ]);

        return redirect()
            ->route('studio.customers.index')
            ->with('success', 'Customer created successfully!');
    }

    /**
     * ✅ SHOW EDIT FORM
     */
    public function edit($id)
    {
        $studioId = session('studio_id');

        $customer = DB::table('customers')
            ->where('customer_id', $id)
            ->where('studio_id', $studioId)
            ->first();

        if (!$customer) {
            return redirect()
                ->route('studio.customers.index')
                ->with('error', 'Customer not found.');
        }

        return view('studio.customers.edit', compact('customer'));
    }

    /**
     * ✅ UPDATE CUSTOMER
     */
    public function update(Request $request, $id)
{
    $studioId = session('studio_id');

    if (!$studioId) {
        return redirect('/login')->with('error', 'Session expired.');
    }

    // Validate fields
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'address_at'    => 'required|string',
        'district'      => 'required|string',
        'state'         => 'required|string',
        'pin_code'      => 'required|digits:6',
        'whatsapp_no'   => 'required|digits:10',
        'contact_no'    => 'required|digits:10',
        // email optional (only if editable in future)
        'email'         => 'nullable|email',
    ]);

    // Fetch customer
    $customer = DB::table('customers')
        ->where('customer_id', $id)
        ->where('studio_id', $studioId)
        ->first();

    if (!$customer) {
        return redirect()
            ->route('studio.customers.index')
            ->with('error', 'Customer not found.');
    }

    /**
     * ✅ EMAIL DUPLICATE CHECK (IGNORE CURRENT CUSTOMER)
     */
    if ($request->filled('email') && $request->email !== $customer->email) {

        $emailExists =
            DB::table('customers')
                ->where('email', $request->email)
                ->where('customer_id', '!=', $id)
                ->exists()
            ||
            DB::table('studios')
                ->where('email', $request->email)
                ->exists();

        if ($emailExists) {
            return back()
                ->withInput()
                ->with('error', 'Email already exists!');
        }
    }

    // Update customer
    DB::table('customers')
        ->where('customer_id', $id)
        ->where('studio_id', $studioId)
        ->update([
            'customer_name' => $request->customer_name,
            'email'         => $request->email ?? $customer->email,
            'address_at'    => $request->address_at,
            'address_po'    => $request->address_po,
            'district'      => $request->district,
            'state'         => $request->state,
            'pin_code'      => $request->pin_code,
            'whatsapp_no'   => $request->whatsapp_no,
            'contact_no'    => $request->contact_no,
            'updated_at'    => now(),
        ]);

    return redirect()
        ->route('studio.customers.index')
        ->with('success', 'Customer updated successfully!');
}


    /**
     * Delete customer
     */
    public function destroy($id)
    {
        $studioId = session('studio_id');

        $customer = DB::table('customers')
            ->where('customer_id', $id)
            ->where('studio_id', $studioId)
            ->first();

        if (!$customer) {
            return back()->with('error', 'Customer not found.');
        }

        DB::transaction(function () use ($id, $studioId) {
            $albums = DB::table('albums')
                ->where('customer_id', $id)
                ->where('studio_id', $studioId)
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

                // Delete QR code if exists
                if (!empty($album->qr_code)) {
                    Storage::disk('public')->delete($album->qr_code);
                }

                // Delete album image folder (storage disk)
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
                ->where('customer_id', $id)
                ->where('studio_id', $studioId)
                ->delete();

            // Delete customer
            DB::table('customers')
                ->where('customer_id', $id)
                ->where('studio_id', $studioId)
                ->delete();
        });

        return back()->with('success', 'Customer deleted successfully!');
    }
}
