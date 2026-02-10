<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paciente extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_interno',
        'nombre_completo',
        'numero_identidad',
        'telefono',
        'email',
        'direccion',
    ];

    
    public function atenciones(): HasMany
    {
        return $this->hasMany(Atencion::class);
    }
}