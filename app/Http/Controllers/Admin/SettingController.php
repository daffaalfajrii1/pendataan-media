<?php

// app/Http/Controllers/Admin/SettingController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::first() ?? SiteSetting::create([]);
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = SiteSetting::first() ?? SiteSetting::create([]);

        $request->validate([
            'hero1' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'hero2' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'hero3' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'wa_number' => ['nullable','regex:/^62[0-9]{7,15}$/'], // contoh: 628xx
            'carousel_autoplay_ms' => ['required','integer','min:2000','max:60000'],
            'hero_title' => ['nullable','string','max:120'],
        ],[
            'wa_number.regex'=>'Nomor WA gunakan format internasional tanpa +, mis: 6281234567890'
        ]);

        // upload helper
        $upload = function(string $field) use ($request, $settings) {
            if (!$request->hasFile($field)) return;
            // hapus lama
            if ($settings->$field) Storage::disk('public')->delete($settings->$field);
            $path = $request->file($field)->store('hero','public'); // storage/app/public/hero/xxx
            $settings->$field = $path;
        };

        $upload('hero1'); $upload('hero2'); $upload('hero3');

        $settings->wa_number = $request->wa_number;
        $settings->carousel_autoplay_ms = $request->carousel_autoplay_ms;
        $settings->hero_title = $request->hero_title;
        $settings->save();

        return back()->with('success','Pengaturan tersimpan.');
    }
}
