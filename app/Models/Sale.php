<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\SaleDetail;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'total',
        'payment',
        'change_amount',
        'transaction_date',
        'created_by',
    ];

    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}