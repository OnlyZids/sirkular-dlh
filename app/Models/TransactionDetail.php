<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id', 'waste_category_id', 'weight_kg', 'subtotal_price'
    ];

    public function transaction() {
        return $this->belongsTo(Transaction::class);
    }

    public function wasteCategory() {
        return $this->belongsTo(WasteCategory::class);
    }
}
