<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $periode = (string) $request->query('periode', 'harian');
        $bulan = (string) $request->query('bulan', now()->format('Y-m'));

        $dailyRecap = Order::query()
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as jumlah_pesanan'),
                DB::raw("SUM(CASE WHEN status != 'dibatalkan' THEN total_harga ELSE 0 END) as pendapatan"),
                DB::raw("SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai_count")
            )
            ->where('created_at', 'like', "{$bulan}%")
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderByDesc('tanggal')
            ->get();

        $monthlySummary = [
            'total_pesanan' => $dailyRecap->sum('jumlah_pesanan'),
            'total_pendapatan' => $dailyRecap->sum('pendapatan'),
            'total_selesai' => $dailyRecap->sum('selesai_count'),
        ];

        return view('admin.reports.index', [
            'periode' => $periode,
            'bulan' => $bulan,
            'dailyRecap' => $dailyRecap,
            'monthlySummary' => $monthlySummary,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $bulan = (string) $request->query('bulan', now()->format('Y-m'));
        $orders = Order::with(['user', 'items'])
            ->where('created_at', 'like', "{$bulan}%")
            ->orderBy('created_at')
            ->get();

        $filename = "rekap-penjualan-cingibay-{$bulan}.csv";

        return response()->streamDownload(function () use ($orders): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Kode Pesanan',
                'Tanggal',
                'Pelanggan',
                'No WA',
                'Detail Item',
                'Total Harga',
                'Status',
            ]);

            foreach ($orders as $order) {
                $itemSummary = $order->items
                    ->map(fn ($i) => "{$i->nama_menu_snapshot} ({$i->qty}x)")
                    ->implode('; ');

                fputcsv($handle, [
                    $order->kode_pesanan,
                    $order->created_at?->format('Y-m-d H:i'),
                    $order->user?->nama ?? '-',
                    $order->user?->no_wa ?? '-',
                    $itemSummary,
                    $order->total_harga,
                    $order->status,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
