<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'total_harga',
        'catatan_umum',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_harga' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateKodePesanan(): string
    {
        $datePrefix = now()->format('Ymd');
        $prefix = "CGB-{$datePrefix}-";
        $latest = self::where('kode_pesanan', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($latest) {
            $parts = explode('-', $latest->kode_pesanan);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    public function formattedTotal(): string
    {
        return 'Rp '.number_format($this->total_harga, 0, ',', '.');
    }

    public function buildWhatsAppMessage(): string
    {
        $this->loadMissing(['user', 'items.menu']);

        $lines = [
            'Halo Warung Seblak Cingibay!',
            'Saya ingin memesan dengan detail berikut:',
            '',
            "Kode Pesanan: {$this->kode_pesanan}",
            'Nama: '.($this->user?->nama ?? 'Pelanggan'),
            'No. WA: '.($this->user?->no_wa ?? '-'),
            '',
            'Daftar Pesanan:',
        ];

        foreach ($this->items as $index => $item) {
            $num = $index + 1;
            $isTopping = $item->menu?->kategori === 'Topping';
            $prefix = $isTopping ? '[Topping] ' : '';
            $subtotal = 'Rp '.number_format($item->harga_satuan_snapshot * $item->qty, 0, ',', '.');
            $lines[] = "{$num}. {$prefix}{$item->nama_menu_snapshot} ({$item->qty}x) - {$subtotal}";

            if (! empty($item->catatan_item)) {
                $lines[] = "   Catatan: {$item->catatan_item}";
            }
        }

        if (! empty($this->catatan_umum)) {
            $lines[] = '';
            $lines[] = "Catatan Umum: {$this->catatan_umum}";
        }

        $lines[] = '';
        $lines[] = "Total: {$this->formattedTotal()}";
        $lines[] = 'Mohon konfirmasi ya, terima kasih!';

        return implode("\n", $lines);
    }

    public function buildWhatsAppUrl(): string
    {
        $phone = config('warung.whatsapp_number', '6281234567890');
        $text = rawurlencode($this->buildWhatsAppMessage());

        return "https://wa.me/{$phone}?text={$text}";
    }
}
