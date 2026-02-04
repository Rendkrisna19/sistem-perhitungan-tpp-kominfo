<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Config;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil data dari database, jika tidak ada pakai default
        $jamMasuk = Config::where('key_name', 'jam_masuk_baku')->value('value') ?? '07:30:00';
        $jamPulang = Config::where('key_name', 'jam_pulang_baku')->value('value') ?? '16:00:00';

        return view('setting.index', compact('jamMasuk', 'jamPulang'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'jam_masuk' => 'required',
            'jam_pulang' => 'required',
        ]);

        // Update atau Create jika belum ada
        Config::updateOrCreate(
            ['key_name' => 'jam_masuk_baku'],
            ['value' => $request->jam_masuk]
        );

        Config::updateOrCreate(
            ['key_name' => 'jam_pulang_baku'],
            ['value' => $request->jam_pulang]
        );

        return back()->with('success', 'Pengaturan Jam Kerja Berhasil Disimpan!');
    }
}