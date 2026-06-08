<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function edit()
    {
        $data = [
            'title'     => 'Pengaturan Klinik Sehat',
            'subtitle'  => 'Pengaturan',
            'menu'      => 'setting',
            // 'setting'   => Setting::where('id', $id)->first(),
        ];

        return view('admin.backend.settings.edit', $data);
    }

   public function update(Request $request)
{
    foreach ($request->except('_token', '_method') as $key => $value) {
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    return redirect()->back()->with('success', 'Pengaturan berhasil disimpan!');
    }

}
