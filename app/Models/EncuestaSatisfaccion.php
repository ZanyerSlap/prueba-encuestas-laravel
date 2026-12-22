<?php

namespace App\Models; // Indica que este archivo pertenece a esa carpeta

// Importamos clases base de Eloquent 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// El Modelo representa una tabla de la base de datos y permite interactuar con ella
class EncuestaSatisfaccion extends Model
{
    use HasFactory;

    /**
     * Laravel por defecto buscaría una tabla llamada "encuesta_satisfaccions".
     * Como la prueba exige el nombre exacto "encuestas_satisfaccion", lo declaramos manualmente aquí.
     */
    protected $table = 'encuestas_satisfaccion';

    /**
     * $fillable indica qué columnas están permitidas para asignación masiva, esto protege contra ataques de asignación masiva.
     */
    protected $fillable = [
        'nombre',
        'correo',
        'calificacion',
        'comentarios',
    ];

    /**
     * $casts convierte automáticamente el valor al tipo indicado así calificacion siempre sera un número entero.
     */
    protected $casts = [
        'calificacion' => 'integer',
    ];
}
