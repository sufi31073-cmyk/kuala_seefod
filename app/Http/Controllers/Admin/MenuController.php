<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $query = Menu::with('category');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $menus = $query->orderBy('name', 'asc')->paginate(10)->withQueryString();
        $categories = Category::where('status', 'active')->get();

        return view('admin.menus.index', compact('menus', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        return view('admin.menus.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:menus',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|in:active,inactive',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.unique' => 'Nama menu sudah terdaftar.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal adalah 2 MB.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

            // Save across uploads/menu and storage/menu for 100% hosting compatibility
            $dir1 = base_path('uploads/menu');
            $dir2 = public_path('uploads/menu');
            $dir3 = base_path('storage/menu');
            $dir4 = public_path('storage/menu');

            foreach ([$dir1, $dir2, $dir3, $dir4] as $dir) {
                if (!file_exists($dir)) {
                    @mkdir($dir, 0755, true);
                }
            }

            @copy($file->getRealPath(), $dir1 . '/' . $fileName);
            @copy($file->getRealPath(), $dir3 . '/' . $fileName);
            @copy($file->getRealPath(), $dir4 . '/' . $fileName);
            $file->move($dir2, $fileName);

            $imagePath = 'uploads/menu/' . $fileName;
        }

        Menu::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect('/admin/menus')->with('success', 'Menu baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $categories = Category::where('status', 'active')->get();
        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:menus,name,' . $menu->id,
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|in:active,inactive',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.unique' => 'Nama menu sudah terdaftar.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal adalah 2 MB.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        $imagePath = $menu->image;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

            $dir1 = base_path('uploads/menu');
            $dir2 = public_path('uploads/menu');
            $dir3 = base_path('storage/menu');
            $dir4 = public_path('storage/menu');

            foreach ([$dir1, $dir2, $dir3, $dir4] as $dir) {
                if (!file_exists($dir)) {
                    @mkdir($dir, 0755, true);
                }
            }

            @copy($file->getRealPath(), $dir1 . '/' . $fileName);
            @copy($file->getRealPath(), $dir3 . '/' . $fileName);
            @copy($file->getRealPath(), $dir4 . '/' . $fileName);
            $file->move($dir2, $fileName);

            $imagePath = 'uploads/menu/' . $fileName;
        }

        $menu->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect('/admin/menus')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        
        // Check if menu has been ordered
        if ($menu->orderItems()->count() > 0) {
            return redirect()->back()->with('error', 'Menu tidak dapat dihapus karena sudah memiliki riwayat pemesanan. Anda bisa mengubah statusnya menjadi inactive.');
        }

        if ($menu->image) {
            @unlink(base_path($menu->image));
            @unlink(public_path($menu->image));
            @unlink(base_path('storage/' . $menu->image));
            @unlink(public_path('storage/' . $menu->image));
        }

        $menu->delete();
        return redirect('/admin/menus')->with('success', 'Menu berhasil dihapus.');
    }
}
