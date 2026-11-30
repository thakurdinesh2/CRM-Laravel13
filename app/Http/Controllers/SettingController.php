<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        if ($request->user()->role !== 'owner') {
            abort(403);
        }
        $agency = trim((string) $request->input('agency_name'));
        $city = trim((string) $request->input('city'));
        $errors = [];
        if (mb_strlen($agency) < 2) {
            $errors[] = 'Enter the agency name.';
        }
        if ($errors !== []) {
            return back()->with('form_errors', $errors);
        }
        Setting::put([
            'agency_name' => $agency,
            'phone' => trim((string) $request->input('phone')),
            'ra_license' => trim((string) $request->input('ra_license')),
            'city' => $city === '' ? 'Mohali' : $city,
        ]);

        return back()->with('status', 'Agency details saved.')->with('status_type', 'success');
    }

    public function password(Request $request): RedirectResponse
    {
        $current = (string) $request->input('current_password');
        $password = (string) $request->input('new_password');
        $confirm = (string) $request->input('new_password_confirm');
        $errors = [];
        if (! Hash::check($current, (string) $request->user()->password_hash)) {
            $errors[] = 'Current password is wrong.';
        }
        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = 'Use a new password of 8 to 72 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'New passwords do not match.';
        }
        if ($errors !== []) {
            return back()->with('form_errors', $errors);
        }
        $request->user()->update(['password_hash' => Hash::make($password)]);
        Auth::login($request->user());
        $request->session()->regenerate();

        return back()->with('status', 'Password changed.')->with('status_type', 'success');
    }
}
