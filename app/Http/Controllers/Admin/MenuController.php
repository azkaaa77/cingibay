<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Services\SupabaseStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * @var list<string>
     */
    private const CATEGORIES = ['Seblak', 'Topping', 'Indomie', 'Cilor', 'Minuman', 'Lainnya'];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');

        $menus = Menu::query()
            ->when($search !== '', fn ($q) => $q->where('nama_menu', 'like', "%{$search}%"))
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori))
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        return view('admin.menus.index', [
            'menus' => $menus,
            'categories' => self::CATEGORIES,
            'search' => $search,
            'selectedKategori' => $kategori,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(self::CATEGORIES)],
            'harga' => ['required', 'integer', 'min:500', 'max:1000000'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'gambar' => ['nullable', 'image', 'max:2048'],
            'is_best_seller' => ['nullable', 'boolean'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $gambarUrl = $this->resolveGambarUrl($request, $validated['kategori'], app(SupabaseStorageService::class));

        Menu::create([
            'nama_menu' => $validated['nama_menu'],
            'kategori' => $validated['kategori'],
            'harga' => (int) $validated['harga'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'gambar_url' => $gambarUrl,
            'is_best_seller' => $request->boolean('is_best_seller'),
            'is_available' => $request->boolean('is_available', true),
        ]);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(self::CATEGORIES)],
            'harga' => ['required', 'integer', 'min:500', 'max:1000000'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'gambar' => ['nullable', 'image', 'max:2048'],
            'remove_gambar' => ['nullable', 'boolean'],
            'is_best_seller' => ['nullable', 'boolean'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $gambarUrl = $menu->gambar_url;
        $supabaseStorage = app(SupabaseStorageService::class);

        if ($request->hasFile('gambar')) {
            $this->deleteStoredImage($gambarUrl, $supabaseStorage);
            if ($supabaseStorage->isConfigured()) {
                $uploadedUrl = $supabaseStorage->uploadMenuImage($request->file('gambar'));
                if ($uploadedUrl) {
                    $gambarUrl = $uploadedUrl;
                }
            } else {
                $path = $request->file('gambar')->store('menus', 'public');
                $gambarUrl = '/storage/'.$path;
            }
        } elseif ($request->boolean('remove_gambar')) {
            $this->deleteStoredImage($gambarUrl, $supabaseStorage);
            $gambarUrl = $this->defaultGambarUrl($validated['kategori']);
        }

        $menu->update([
            'nama_menu' => $validated['nama_menu'],
            'kategori' => $validated['kategori'],
            'harga' => (int) $validated['harga'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'gambar_url' => $gambarUrl,
            'is_best_seller' => $request->boolean('is_best_seller'),
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('admin.menus.index')->with('success', "{$menu->nama_menu} berhasil diperbarui.");
    }

    public function toggleAvailability(Menu $menu): RedirectResponse
    {
        $menu->update([
            'is_available' => ! $menu->is_available,
        ]);

        $statusLabel = $menu->is_available ? 'Tersedia (Restock)' : 'Habis (Hold)';

        return back()->with('success', "{$menu->nama_menu} diubah menjadi {$statusLabel}.");
    }

    public function toggleBestSeller(Menu $menu): RedirectResponse
    {
        $menu->update([
            'is_best_seller' => ! $menu->is_best_seller,
        ]);

        return back()->with('success', "Status Best Seller {$menu->nama_menu} diperbarui.");
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $name = $menu->nama_menu;
        $this->deleteStoredImage($menu->gambar_url, app(SupabaseStorageService::class));
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', "{$name} dihapus.");
    }

    private function deleteStoredImage(?string $gambarUrl, SupabaseStorageService $supabaseStorage): void
    {
        if (! $gambarUrl) {
            return;
        }

        if ($supabaseStorage->isConfigured()) {
            $supabaseStorage->deleteMenuImageByUrl($gambarUrl);
        }

        if (str_starts_with($gambarUrl, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $gambarUrl));
        }
    }

    private function defaultGambarUrl(string $kategori): string
    {
        return match ($kategori) {
            'Seblak' => '/images/menu-seblak.svg',
            'Topping' => '/images/menu-topping.svg',
            'Minuman' => '/images/menu-minuman.svg',
            default => '/images/menu-lain.svg',
        };
    }

    private function resolveGambarUrl(Request $request, string $kategori, SupabaseStorageService $supabaseStorage): string
    {
        if ($request->hasFile('gambar')) {
            if ($supabaseStorage->isConfigured()) {
                $uploadedUrl = $supabaseStorage->uploadMenuImage($request->file('gambar'));
                if ($uploadedUrl) {
                    return $uploadedUrl;
                }
            }

            $path = $request->file('gambar')->store('menus', 'public');

            return '/storage/'.$path;
        }

        return $this->defaultGambarUrl($kategori);
    }
}
