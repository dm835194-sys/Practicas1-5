<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // 1. Importación agregada

class Tag extends Model
{
    use HasFactory; // 2. Trait agregado dentro de la clase

    // Permitimos la asignación masiva para el campo name
    protected $fillable = ['name'];
}