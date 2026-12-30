<?php

namespace App\Models;
use App\Models\Area;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['nama_supplier', 'no_telp', 'alamat', 'wilayah_asal'];
    public function areas()
{
    return $this->hasMany(Area::class);
}
}
