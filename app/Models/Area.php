<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Supplier;

class Area extends Model
{
    protected $fillable = ['kode_area', 'jenis', 'nomor_lantai', 'stopkontak', 'wifi', 'status', 'supplier_id'];

    protected $casts = [
        'stopkontak' => 'boolean',
        'wifi' => 'boolean',
    ];
    public function supplier()
{
    return $this->belongsTo(Supplier::class);
}
}