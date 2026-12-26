<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = ['nombre', 'categoria_id', 'precio', 'stock', 'stock_minimo'];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer',
        'stock_minimo' => 'integer',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function cocteles(): BelongsToMany
    {
        return $this->belongsToMany(Coctel::class, 'coctel_producto')->withPivot('cantidad_ml');
    }

    public function bajoMinimo(): bool
    {
        return $this->stock <= $this->stock_minimo;
    }
}
