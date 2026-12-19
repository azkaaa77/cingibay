<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * @var list<string>
     */
    private const STATUSES = ['pending', 'diproses', 'selesai', 'dibatalkan'];

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $tanggal = (string) $request->query('tanggal', '');

        $orders = Order::with(['user', 'items'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($tanggal !== '', fn ($q) => $q->whereDate('created_at', $tanggal))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $menus = Menu::query()
            ->where('is_available', true)
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        return view('admin.orders.index', [
            'orders' => $orders,
            'menus' => $menus,
            'statuses' => self::STATUSES,
            'selectedStatus' => $status,
            'selectedTanggal' => $tanggal,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'qty' => ['required', 'integer', 'min:1', 'max:50'],
            'catatan_item' => ['nullable', 'string', 'max:255'],
            'catatan_umum' => ['nullable', 'string', 'max:500'],
            'status' => ['nullable', Rule::in(self::STATUSES)],
        ]);

        $menu = Menu::findOrFail((int) $validated['menu_id']);
        $qty = (int) $validated['qty'];
        $totalHarga = $menu->harga * $qty;

        $order = DB::transaction(function () use ($request, $validated, $menu, $qty, $totalHarga): Order {
            $order = Order::create([
                'kode_pesanan' => Order::generateKodePesanan(),
                'user_id' => $request->user()->id,
                'total_harga' => $totalHarga,
                'catatan_umum' => $validated['catatan_umum'] ?? null,
                'status' => $validated['status'] ?? 'pending',
            ]);

            $order->items()->create([
                'menu_id' => $menu->id,
                'nama_menu_snapshot' => $menu->kategori === 'Topping' ? "[Topping] {$menu->nama_menu}" : $menu->nama_menu,
                'harga_snapshot' => $menu->harga,
                'qty' => $qty,
                'catatan_item' => $validated['catatan_item'] ?? null,
            ]);

            return $order;
        });

        return redirect()->route('admin.orders.index')
            ->with('success', "Pesanan walk-in {$order->kode_pesanan} berhasil dibuat.");
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
            'catatan_umum' => ['nullable', 'string', 'max:500'],
        ]);

        $order->update([
            'status' => $validated['status'],
            'catatan_umum' => $validated['catatan_umum'] ?? null,
        ]);

        return back()->with('success', "Pesanan {$order->kode_pesanan} berhasil diperbarui.");
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', "Status pesanan {$order->kode_pesanan} diubah menjadi {$validated['status']}.");
    }

    public function destroy(Order $order): RedirectResponse
    {
        $kode = $order->kode_pesanan;
        $order->items()->delete();
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', "Pesanan {$kode} dihapus.");
    }
}
