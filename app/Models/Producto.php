<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = [
        'categoria_id',
        'nombre',
        'marca',
        'descripcion',
        'precio',
        'stock',
        'imagen'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function disponible(): bool
    {
        return $this->stock > 0;
    }

    public function estadoStock(): string
    {
        if ($this->stock <= 0) {
            return 'Agotado';
        }

        if ($this->stock <= 5) {
            return 'Últimas unidades';
        }

        return 'En stock';
    }

    public function colorStock(): string
    {
        if ($this->stock <= 0) {
            return 'danger';
        }

        if ($this->stock <= 5) {
            return 'warning';
        }

        return 'success';
    }
}
