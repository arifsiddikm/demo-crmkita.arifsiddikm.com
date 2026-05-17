<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\UserPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $company    = CompanySetting::getInstance();
        $preference = auth()->user()->preference ?? new UserPreference();
        return view('admin.settings.company', compact('company', 'preference'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'company_name'    => 'required|string|max:150',
            'company_email'   => 'nullable|email|max:100',
            'company_phone'   => 'nullable|string|max:20',
            'company_address' => 'nullable|string',
            'company_website' => 'nullable|url|max:200',
            'company_npwp'    => 'nullable|string|max:30',
            'company_description' => 'nullable|string',
            'company_logo'    => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        $company = CompanySetting::getInstance();
        $data = $request->only([
            'company_name', 'company_email', 'company_phone',
            'company_address', 'company_website', 'company_npwp', 'company_description',
        ]);

        if ($request->hasFile('company_logo')) {
            if ($company->company_logo) Storage::disk('public')->delete($company->company_logo);
            $data['company_logo'] = $request->file('company_logo')->store('company', 'public');
        }

        $company->update($data);
        return back()->with('success', 'Pengaturan perusahaan berhasil disimpan!');
    }

    public function updateTheme(Request $request)
    {
        $request->validate([
            'primary_color' => 'required|string|max:10',
            'accent_color'  => 'required|string|max:10',
            'sidebar_color' => 'required|string|max:10',
            'theme_mode'    => 'required|in:light,dark',
            'font_size'     => 'required|in:sm,md,lg',
        ]);

        $user = auth()->user();
        $pref = $user->preference ?? new UserPreference(['user_id' => $user->id]);
        $pref->fill($request->only(['primary_color', 'accent_color', 'sidebar_color', 'theme_mode', 'font_size']));
        $pref->save();

        return back()->with('success', 'Tema berhasil diperbarui!');
    }

    public function updateSignature(Request $request)
    {
        $request->validate([
            'signature_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $company = CompanySetting::getInstance();
        if ($company->signature_image) Storage::disk('public')->delete($company->signature_image);
        $company->update([
            'signature_image' => $request->file('signature_image')->store('company/signatures', 'public'),
        ]);

        return back()->with('success', 'Tanda tangan berhasil diperbarui!');
    }
}
