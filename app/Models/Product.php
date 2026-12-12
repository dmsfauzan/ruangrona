<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['nama_produk', 'slug', 'deskripsi_produk', 'harga_produk', 'foto_produk', 'is_active'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'harga_produk' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = static::uniqueSlug($product->nama_produk);
            }
        });

        static::updating(function (Product $product) {
            if ($product->isDirty('nama_produk') && ! $product->isDirty('slug')) {
                $product->slug = static::uniqueSlug($product->nama_produk, $product->id);
            }
        });
    }

    public static function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama) ?: 'paket';
        $slug = $base;
        $i = 1;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getHargaRupiahAttribute(): string
    {
        return 'Rp '.number_format($this->harga_produk, 0, ',', '.');
    }

    /**
     * URL foto paket: upload admin (disk public) atau asset statis bawaan.
     */
    public function getFotoUrlAttribute(): string
    {
        if (! filled($this->foto_produk)) {
            return asset('assets/landing/img/Studio1.jpg');
        }

        return Storage::disk('public')->exists($this->foto_produk)
            ? Storage::disk('public')->url($this->foto_produk)
            : asset($this->foto_produk);
    }
}
