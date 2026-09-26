<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QrCode as QrModel;
use App\Models\Table;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    public function index(Request $request)
    {
        $qrs = QrModel::with('table')->orderBy('id', 'asc')->paginate(10);
        return view('admin.qrcodes.index', compact('qrs'));
    }

    public function regenerate($id)
    {
        $qr = QrModel::findOrFail($id);
        $qr->update([
            'token' => bin2hex(random_bytes(16))
        ]);

        return redirect('/admin/qr-codes')->with('success', 'Token QR Code berhasil diperbarui.');
    }

    public function download($id)
    {
        $qr = QrModel::with('table')->findOrFail($id);
        $url = url('/menu/table/' . $qr->token);
        
        $svgContent = QrCode::size(300)
            ->color(2, 132, 199) // Ocean blue color theme!
            ->margin(1)
            ->generate($url);
        
        return response($svgContent)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="qrcode-meja-' . str_replace(' ', '-', strtolower($qr->table->table_number)) . '.svg"');
    }
}
