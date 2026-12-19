@extends('layouts.admin')

@section('title', 'Laporan Penjualan - Admin Cingibay')
@section('page_title', 'Laporan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div class="min-w-0">
            <span class="eyebrow-pill mb-2">Rekap Transaksi</span>
            <h1 class="type-heading text-2xl sm:text-3xl text-[#790D17]">Laporan Penjualan</h1>
            <p class="mt-1 text-sm text-[#790D17]/80">
                Rekap transaksi harian dan bulanan Warung Seblak Cingibay (pengganti buku tulis manual).
            </p>
        </div>

        <a href="{{ route('admin.reports.export', ['bulan' => $bulan]) }}" class="btn-primary !min-h-[42px] !px-5 !text-sm shrink-0">
            Ekspor CSV ({{ $bulan }})
        </a>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}"
        class="surface-panel p-4 mb-6 flex flex-wrap items-end gap-3">
        <div>
            <label for="bulan" class="block text-xs font-semibold uppercase tracking-wider text-[#790D17]/75 mb-1.5">Pilih Bulan</label>
            <input id="bulan" type="month" name="bulan" value="{{ $bulan }}"
                class="field-input tabular-nums">
        </div>
        <button type="submit" class="btn-ink !min-h-[44px]">Tampilkan Rekap</button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="surface-panel p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#790D17]/75">Total Pesanan ({{ $bulan }})</p>
            <p class="mt-2 tabular-nums text-3xl font-semibold text-[#790D17]">{{ $monthlySummary['total_pesanan'] }}</p>
        </div>
        <div class="rounded-[14px] border-[1.5px] border-[#790D17] bg-[#FFD900] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#790D17]/85">Total Pendapatan</p>
            <p class="mt-2 tabular-nums text-2xl sm:text-3xl font-semibold text-[#790D17]">Rp {{ number_format($monthlySummary['total_pendapatan'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-[14px] border-[1.5px] border-[#790D17] bg-[#790D17] text-[#FFF3CF] p-5 bg-maroon">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#FFD900]">Pesanan Selesai</p>
            <p class="mt-2 tabular-nums text-3xl font-semibold">{{ $monthlySummary['total_selesai'] }}</p>
        </div>
    </div>

    @if ($dailyRecap->isEmpty())
        <div class="surface-panel p-8 text-center">
            <p class="text-base font-medium text-[#790D17]">Belum ada transaksi tercatat pada bulan {{ $bulan }}.</p>
        </div>
    @else
        <div class="surface-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#790D17]/20 bg-[#790D17] text-[#FFD900] text-xs font-semibold uppercase tracking-wider">
                            <th class="p-3.5">Tanggal</th>
                            <th class="p-3.5">Jumlah Pesanan</th>
                            <th class="p-3.5">Pesanan Selesai</th>
                            <th class="p-3.5">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8D7A7] text-sm">
                        @foreach ($dailyRecap as $row)
                            <tr>
                                <td class="p-3.5 tabular-nums font-medium">{{ $row->tanggal }}</td>
                                <td class="p-3.5 tabular-nums">{{ $row->jumlah_pesanan }}</td>
                                <td class="p-3.5 tabular-nums">{{ $row->selesai_count }}</td>
                                <td class="p-3.5 tabular-nums font-semibold">Rp {{ number_format($row->pendapatan, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
