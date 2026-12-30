<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\IdMessages;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings');
    }

    public function update(Request $request)
    {
        // rapikan nomor WA: 0812xxx / 812xxx / +62812xxx -> 62812xxx
        $wa = preg_replace('/\D+/', '', (string) $request->input('whatsapp'));
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        } elseif (str_starts_with($wa, '8')) {
            $wa = '62' . $wa;
        }
        $request->merge(['whatsapp' => $wa]);

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:60'],
            'tagline'       => ['required', 'string', 'max:100'],
            'whatsapp'      => ['required', 'regex:/^62\d{8,13}$/'],
            'address'       => ['required', 'string', 'max:255'],
            'maps_url'      => ['nullable', 'url', 'max:500'],
            'open'          => ['required', 'date_format:H:i'],
            'close'         => ['required', 'date_format:H:i'],
            'announcement'  => ['nullable', 'string', 'max:200'],
            'delivery_note' => ['nullable', 'string', 'max:255'],
        ], IdMessages::messages(), IdMessages::attributes());

        if ($data['close'] <= $data['open']) {
            return back()->withInput()->withErrors(['close' => 'Jam tutup harus setelah jam buka.']);
        }

        Setting::put($data);

        return back()->with('success', 'Pengaturan warung disimpan.');
    }
}
