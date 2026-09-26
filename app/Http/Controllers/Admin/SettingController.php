<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    private $settingsFile = 'settings.json';

    private function getSettings()
    {
        if (Storage::disk('local')->exists($this->settingsFile)) {
            return json_decode(Storage::disk('local')->get($this->settingsFile), true);
        }

        return [
            'restaurant_name' => 'Kuala Seafood',
            'restaurant_email' => 'info@kualaseafood.com',
            'restaurant_phone' => '081234567890',
            'restaurant_address' => 'Jl. Pantai Kuala Indah No. 100, Sumatera Utara',
            'tax_rate' => 10,
            'service_charge_rate' => 5,
        ];
    }

    public function index()
    {
        $settings = $this->getSettings();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'restaurant_name' => 'required|string|max:255',
            'restaurant_email' => 'required|email|max:255',
            'restaurant_phone' => 'required|string|max:20',
            'restaurant_address' => 'required|string|max:500',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'service_charge_rate' => 'required|numeric|min:0|max:100',
        ], [
            'restaurant_name.required' => 'Nama restoran wajib diisi.',
            'restaurant_email.required' => 'Email restoran wajib diisi.',
            'restaurant_phone.required' => 'Nomor telepon wajib diisi.',
            'restaurant_address.required' => 'Alamat restoran wajib diisi.',
            'tax_rate.required' => 'Pajak wajib diisi.',
            'service_charge_rate.required' => 'Biaya layanan wajib diisi.',
        ]);

        $settings = [
            'restaurant_name' => $request->restaurant_name,
            'restaurant_email' => $request->restaurant_email,
            'restaurant_phone' => $request->restaurant_phone,
            'restaurant_address' => $request->restaurant_address,
            'tax_rate' => $request->tax_rate,
            'service_charge_rate' => $request->service_charge_rate,
        ];

        Storage::disk('local')->put($this->settingsFile, json_encode($settings, JSON_PRETTY_PRINT));

        return redirect('/admin/settings')->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
