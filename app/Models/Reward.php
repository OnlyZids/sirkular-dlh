<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
     use HasFactory;

    protected $fillable = [
        'name', 'type', 'price_in_rupiah', 'image_path'
    ];

    public function transactions() {
        return $this->hasMany(Transaction::class);
    }
}
