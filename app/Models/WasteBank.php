<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WasteBank extends Model
{
     use HasFactory;

    protected $fillable = [
        'admin_id', 'name', 'address', 'latitude', 'longitude', 'operating_hours'
    ];

    // Relasi balik ke Admin yang jaga
    public function admin() {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function transactions() {
        return $this->hasMany(Transaction::class);
    }
}
