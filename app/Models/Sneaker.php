<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sneaker extends Model
{
    use HasFactory;

    // Forzamos el nombre de la tabla para evitar errores de pluralización
    protected $table = 'sneakers';

    // Todos estos campos deben coincidir con tu migración y tu formulario
    protected $fillable = [
        'nombre',
        'marca',
        'categoria',
        'precio',
        'stock',
        'talla',
        'color',
        'imagen',
        'descripcion',
    ];

    /**
     * Casts para asegurar que los datos mantengan su tipo correcto.
     * Esto ayuda a que el precio siempre se maneje como un número con decimales.
     */
    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer',
    ];
}