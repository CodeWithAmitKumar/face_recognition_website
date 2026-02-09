<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailSetting;
use Illuminate\Http\Request;

class EmailSettingController extends Controller
{
    // SHOW FORM
    public function index()
    {
        $settings = EmailSetting::first();
        return view('admin.email-settings', compact('settings'));
    }

    // SAVE / UPDATE
    public function store(Request $request)
    {
        $request->validate([
            'smtp_host'        => 'required|string',
            'smtp_port'        => 'required|numeric',
            'smtp_username'    => 'required|email',
            'smtp_password'    => 'required|string',
            'smtp_from_email'  => 'required|email',
            'smtp_from_name'   => 'required|string',
        ]);

        $settings = EmailSetting::first();

        if ($settings) {
            // UPDATE existing row
            $settings->update([
                'smtp_host'        => $request->smtp_host,
                'smtp_port'        => $request->smtp_port,
                'smtp_username'    => $request->smtp_username,
                'smtp_password'    => $request->smtp_password,
                'smtp_from_email'  => $request->smtp_from_email,
                'smtp_from_name'   => $request->smtp_from_name,
            ]);
        } else {
            // INSERT new row
            EmailSetting::create([
                'smtp_host'        => $request->smtp_host,
                'smtp_port'        => $request->smtp_port,
                'smtp_username'    => $request->smtp_username,
                'smtp_password'    => $request->smtp_password,
                'smtp_from_email'  => $request->smtp_from_email,
                'smtp_from_name'   => $request->smtp_from_name,
            ]);
        }

        return back()->with('success', 'Email settings saved successfully!');
    }
}
