<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi',
        'gambar_url',
        'is_best_seller',
        'is_available',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'is_best_seller' => 'boolean',
            'is_available' => 'boolean',
        ];
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @param  Builder<Menu>  $query
     * @return Builder<Menu>
     */
    public function scopeBestSellerSeblak(Builder $query): Builder
    {
        return $query->where('kategori', 'Seblak')->where('is_best_seller', true);
    }

    public function formattedHarga(): string
    {
        return 'Rp '.number_format($this->harga, 0, ',', '.');
    }
}
