<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $tab = (string) $request->query('tab', 'semua');

        $menus = Menu::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('nama_menu', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            })
            ->when($tab === 'seblak', fn ($query) => $query->where('kategori', 'Seblak'))
            ->when($tab === 'topping', fn ($query) => $query->where('kategori', 'Topping'))
            ->when($tab === 'lainnya', fn ($query) => $query->whereIn('kategori', ['Cilor', 'Indomie', 'Minuman', 'Lainnya']))
            ->orderByDesc('is_available')
            ->orderByDesc('is_best_seller')
            ->orderBy('id')
            ->get();

        return view('katalog', [
            'menus' => $menus,
            'search' => $search,
            'tab' => $tab,
        ]);
    }
}
