<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WasteCategory extends Model
{
     use HasFactory;

    protected $fillable = [
        'name', 'description', 'price_per_kg', 'image_path'
    ];

    public function transactionDetails() {
        return $this->hasMany(TransactionDetail::class);
    }
}
