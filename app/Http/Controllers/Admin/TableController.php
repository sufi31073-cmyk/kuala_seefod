<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use App\Models\QrCode as QrModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TableController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Table::with('qrCode');

        if ($search) {
            $query->where('table_number', 'like', '%' . $search . '%')
                  ->orWhere('location', 'like', '%' . $search . '%');
        }

        if ($status) {
            $query->where('status', $status);
        }

        $tables = $query->orderBy('table_number', 'asc')->paginate(10)->withQueryString();

        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|max:50|unique:tables',
            'capacity' => 'required|integer|min:1',
            'location' => 'nullable|string|max:100',
            'status' => 'required|in:available,occupied',
        ], [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique' => 'Nomor meja sudah terdaftar.',
            'capacity.required' => 'Kapasitas meja wajib diisi.',
            'capacity.min' => 'Kapasitas minimal adalah 1 orang.',
            'status.required' => 'Status meja wajib dipilih.',
        ]);

        DB::beginTransaction();
        try {
            $table = Table::create($request->all());

            // Generate unique token for QR Code
            $token = bin2hex(random_bytes(16));

            QrModel::create([
                'table_id' => $table->id,
                'token' => $token,
                'status' => 'active',
            ]);

            DB::commit();
            return redirect('/admin/tables')->with('success', 'Meja baru berhasil ditambahkan dan QR Code otomatis tergenerasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/admin/tables')->with('error', 'Terjadi kesalahan saat menambahkan meja: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $table = Table::findOrFail($id);
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, $id)
    {
        $table = Table::findOrFail($id);

        $request->validate([
            'table_number' => 'required|string|max:50|unique:tables,table_number,' . $table->id,
            'capacity' => 'required|integer|min:1',
            'location' => 'nullable|string|max:100',
            'status' => 'required|in:available,occupied',
        ], [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique' => 'Nomor meja sudah terdaftar.',
            'capacity.required' => 'Kapasitas meja wajib diisi.',
            'capacity.min' => 'Kapasitas minimal adalah 1 orang.',
            'status.required' => 'Status meja wajib dipilih.',
        ]);

        $table->update($request->all());

        return redirect('/admin/tables')->with('success', 'Data meja berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $table = Table::findOrFail($id);

        // Check if table has active orders or reservations
        if ($table->orders()->whereIn('order_status', ['pending', 'confirmed', 'processing', 'ready'])->count() > 0) {
            return redirect()->back()->with('error', 'Meja tidak dapat dihapus karena sedang digunakan dalam pesanan aktif.');
        }

        if ($table->reservations()->whereIn('status', ['pending', 'confirmed'])->count() > 0) {
            return redirect()->back()->with('error', 'Meja tidak dapat dihapus karena terikat pada reservasi aktif.');
        }

        $table->delete(); // QrCode will cascade delete automatically due to migration cascade rule
        return redirect('/admin/tables')->with('success', 'Meja berhasil dihapus.');
    }
}
