<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class MenuController extends Controller
{
    // Menampilkan daftar menu
    public function index(Request $request)
    {
        $query = Menu::query();

        if ($request->filled('search')) {
            $query->where('nama_menu', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $menus = $query->latest()->paginate(10)->withQueryString();

        $kategoris = Menu::select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('admin.menus.index', compact('menus', 'kategoris'));
    }


    // Menampilkan form tambah menu
    public function create()
    {
        return view('admin.menus.create');
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'deskripsi' => 'required|string',
            'level_pedas' => [
                'required',
                Rule::in([
                    'Tidak Pedas',
                    'Level 1',
                    'Level 2',
                    'Level 3',
                    'Level 4',
                    'Level 5',
                ]),
            ],

            'level_manis' => [
                'required',
                \Illuminate\Validation\Rule::in([
                    'Tidak Manis',
                    'Level 1',
                    'Level 2',
                    'Level 3',
                    'Level 4',
                    'Level 5',
                ]),
            ],

            'status' => 'required|in:Tersedia,Habis',
            'is_best_seller' => ['nullable', 'boolean'],
        ]);

        $validated['is_best_seller'] = $request->boolean('is_best_seller');
        
        $validated['gambar'] = $request->file('gambar')
            ->store('menus', 'public');

        Menu::create($validated);

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    // Menampilkan detail menu
    public function show(Menu $menu)
    {
        return view('admin.menus.show', compact('menu'));
    }

    // Menampilkan form edit
    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    // Memperbarui data menu
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'deskripsi' => 'required|string',
            'level_pedas' => [
                'required',
                Rule::in([
                    'Tidak Pedas',
                    'Level 1',
                    'Level 2',
                    'Level 3',
                    'Level 4',
                    'Level 5',
                ]),
            ],
            'level_manis' => [
                'required',
                \Illuminate\Validation\Rule::in([
                    'Tidak Manis',
                    'Level 1',
                    'Level 2',
                    'Level 3',
                    'Level 4',
                    'Level 5',
                ]),
            ],
            'status' => 'required|in:Tersedia,Habis',
            'is_best_seller' => ['nullable', 'boolean'],
        ]);
            
        $validated['is_best_seller'] = $request->boolean('is_best_seller');
        
        if ($request->hasFile('gambar')) {
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('menus', 'public');
        } else {
            unset($validated['gambar']);
        }

        $menu->update($validated);

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui!');
    }

    // Menghapus menu
    public function destroy(Menu $menu)
    {
        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $menu->delete();

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus!');
    }

    public function exportPdf(Request $request)
    {
        $query = Menu::query();

        if ($request->filled('search')) {
            $query->where('nama_menu', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $menus = $query->latest()->get();

        $pdf = Pdf::loadView('admin.menus.pdf', compact('menus'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-menu-singgah.pdf');
    }

}