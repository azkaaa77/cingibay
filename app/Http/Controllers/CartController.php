<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $this->hydratedCart($request);

        return view('keranjang', [
            'cartItems' => $cart['items'],
            'totalHarga' => $cart['total'],
        ]);
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:50'],
            'catatan_item' => ['nullable', 'string', 'max:255'],
        ]);

        $menu = Menu::findOrFail($validated['menu_id']);

        if (! $menu->is_available) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => "{$menu->nama_menu} sedang habis.",
                ], 422);
            }

            return back()->with('error', "{$menu->nama_menu} sedang habis.");
        }

        $cart = $request->session()->get('cart', []);
        $key = (string) $menu->id;
        $qtyToAdd = (int) ($validated['qty'] ?? 1);
        $catatan = trim((string) ($validated['catatan_item'] ?? ''));

        if (isset($cart[$key])) {
            $cart[$key]['qty'] = min(50, $cart[$key]['qty'] + $qtyToAdd);
            if ($catatan !== '') {
                $cart[$key]['catatan_item'] = $catatan;
            }
        } else {
            $cart[$key] = [
                'menu_id' => $menu->id,
                'qty' => $qtyToAdd,
                'catatan_item' => $catatan,
            ];
        }

        $request->session()->put('cart', $cart);
        $totalCount = collect($cart)->sum('qty');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$menu->nama_menu} ditambahkan ke keranjang.",
                'cart_count' => $totalCount,
            ]);
        }

        return back()->with('success', "{$menu->nama_menu} ditambahkan ke keranjang.");
    }

    public function update(Request $request, int $menuId): RedirectResponse
    {
        $validated = $request->validate([
            'qty' => ['required', 'integer', 'min:0', 'max:50'],
            'catatan_item' => ['nullable', 'string', 'max:255'],
        ]);

        $cart = $request->session()->get('cart', []);
        $key = (string) $menuId;

        if (! isset($cart[$key])) {
            return back();
        }

        if ($validated['qty'] === 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['qty'] = (int) $validated['qty'];
            if (array_key_exists('catatan_item', $validated)) {
                $cart[$key]['catatan_item'] = trim((string) ($validated['catatan_item'] ?? ''));
            }
        }

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Request $request, int $menuId): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[(string) $menuId]);
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    /**
     * @return array{items: list<array{menu: Menu, qty: int, catatan_item: string, subtotal: int}>, total: int}
     */
    public function hydratedCart(Request $request): array
    {
        $rawCart = $request->session()->get('cart', []);
        if (empty($rawCart)) {
            return ['items' => [], 'total' => 0];
        }

        $menuIds = array_keys($rawCart);
        $menus = Menu::whereIn('id', $menuIds)->get()->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($rawCart as $id => $entry) {
            $menu = $menus->get((int) $id);
            if (! $menu) {
                continue;
            }
            $qty = max(1, (int) ($entry['qty'] ?? 1));
            $subtotal = $menu->harga * $qty;
            $total += $subtotal;
            $items[] = [
                'menu' => $menu,
                'qty' => $qty,
                'catatan_item' => (string) ($entry['catatan_item'] ?? ''),
                'subtotal' => $subtotal,
            ];
        }

        return ['items' => $items, 'total' => $total];
    }
}
