<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings');
    }

    public function update(Request $request)
    {
        $keys = [
            'academy_name_ar', 'academy_name_en', 'tagline_ar', 'tagline_en',
            'about_ar', 'about_en', 'vision_ar', 'vision_en', 'mission_ar', 'mission_en',
            'primary_color', 'secondary_color',
            'contact_email', 'contact_phone', 'contact_address_ar', 'contact_address_en',
            'facebook', 'instagram', 'youtube', 'whatsapp', 'telegram', 'linkedin',
            'cert_brand', 'cert_company_ar', 'cert_company_en', 'cert_tagline_en',
            'cert_ceo_name', 'cert_ceo_title_ar', 'cert_ceo_title_en',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        if ($request->hasFile('logo')) {
            $request->validate(['logo' => ['image', 'max:2048']]);
            $file = $request->file('logo');
            $name = 'logo_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $name);
            Setting::set('logo', 'uploads/' . $name);
        }

        return back()->with('success', __('ui.saved_successfully'));
    }
}
