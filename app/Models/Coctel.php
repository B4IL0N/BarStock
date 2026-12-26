<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Coctel extends Model
{
    protected $table = 'cocteles';

    protected $fillable = ['nombre', 'precio'];

    protected $casts = [
        'precio' => 'decimal:2',
    ];

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'coctel_producto')->withPivot('cantidad_ml');
    }
}
