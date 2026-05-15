<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $category_id
 * @property string $name
 * @property string|null $brand
 * @property string $slug
 * @property string|null $description
 * @property float $price
 * @property float|null $discount_price
 * @property bool $include_ppn
 * @property bool $free_shipping
 * @property int $stock
 * @property string|null $image
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read bool $has_discount
 * @property-read float $effective_price
 * @property-read string $stock_status
 * @property-read string $stock_badge
 * @property-read float|null $reviews_avg_rating
 * @property-read int|null $reviews_count
 * @property-read int|null $transaction_details_count
 * @property-read \App\Models\Category|null $category
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\TransactionDetail[] $transactionDetails
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Wishlist[] $wishlists
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Review[] $reviews
 */
class Product extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'brand', 'slug', 'description', 'price', 'discount_price', 'include_ppn', 'free_shipping', 'stock', 'image'];

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function transactionDetails(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function wishlists(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getEffectivePriceAttribute(): float
    {
        return $this->discount_price ?? $this->price;
    }

    public function getHasDiscountAttribute(): bool
    {
        return !is_null($this->discount_price) && $this->discount_price < $this->price;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0) return 'habis';
        if ($this->stock <= 5) return 'limited';
        return 'tersedia';
    }

    public function getStockBadgeAttribute(): string
    {
        return [
            'habis' => 'Stok Habis',
            'limited' => 'Sisa Sedikit',
            'tersedia' => 'Stok Tersedia',
        ][$this->stock_status] ?? 'Stok Tersedia';
    }

    public function scopePopular($query, $limit = 5)
    {
        return $query->withCount('transactionDetails')
            ->orderBy('transaction_details_count', 'desc')
            ->limit($limit);
    }
}
