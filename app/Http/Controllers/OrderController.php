<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly CartController $cartController) {}

    public function checkout(Request $request): RedirectResponse
    {
        $cart = $this->cartController->hydratedCart($request);

        if (empty($cart['items'])) {
            return redirect()->route('keranjang')->with('error', 'Keranjang Anda masih kosong.');
        }

        $unavailable = collect($cart['items'])
            ->filter(fn (array $item) => ! $item['menu']->is_available)
            ->map(fn (array $item) => $item['menu']->nama_menu)
            ->values();

        if ($unavailable->isNotEmpty()) {
            return redirect()->route('keranjang')->with(
                'error',
                'Menu berikut sedang habis dan perlu dihapus dari keranjang: '.$unavailable->implode(', ')
            );
        }

        $validated = $request->validate([
            'catatan_umum' => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function () use ($cart, $validated): Order {
            $order = Order::create([
                'kode_pesanan' => Order::generateKodePesanan(),
                'user_id' => Auth::id(),
                'total_harga' => $cart['total'],
                'catatan_umum' => trim((string) ($validated['catatan_umum'] ?? '')) ?: null,
                'status' => 'pending',
            ]);

            foreach ($cart['items'] as $entry) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $entry['menu']->id,
                    'nama_menu_snapshot' => $entry['menu']->nama_menu,
                    'harga_satuan_snapshot' => $entry['menu']->harga,
                    'qty' => $entry['qty'],
                    'catatan_item' => $entry['catatan_item'] !== '' ? $entry['catatan_item'] : null,
                ]);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()
            ->route('riwayat.show', ['order' => $order->kode_pesanan, 'wa' => '1'])
            ->with('success', "Pesanan {$order->kode_pesanan} berhasil dicatat.");
    }

    public function history(): View
    {
        $orders = Auth::user()
            ->orders()
            ->with('items')
            ->latest()
            ->get();

        return view('riwayat.index', [
            'orders' => $orders,
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        $user = Auth::user();
        if (! $user || ($order->user_id !== $user->id && ! $user->isAdmin())) {
            abort(403);
        }

        $order->load(['user', 'items.menu']);

        return view('riwayat.show', [
            'order' => $order,
            'waUrl' => $order->buildWhatsAppUrl(),
            'waMessage' => $order->buildWhatsAppMessage(),
            'autoOpenWa' => $request->query('wa') === '1',
        ]);
    }
}
