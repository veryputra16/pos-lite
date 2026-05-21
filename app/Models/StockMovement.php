<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $table = 'stock_movements';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'type',
        'qty',
        'note',
        'created_by',
        'created_at',
    ];

    // relasi product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // relasi user
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // auto update stock
    protected static function booted()
    {
        static::created(function ($movement) {

            $product = $movement->product;

            if ($movement->type === 'in') {

                $product->increment('stock', $movement->qty);

            } elseif ($movement->type === 'out') {

                $product->decrement('stock', $movement->qty);
            }
        });
    }
}