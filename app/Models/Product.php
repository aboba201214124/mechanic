<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function productbrand()
    {
        return $this->belongsTo(ProductBrand::class);
    }
    public function productbrands()
    {
        return $this->hasMany(ProductBrand::class);
    }
    public function part()
    {
        return $this->belongsTo(Part::class);
    }
}
