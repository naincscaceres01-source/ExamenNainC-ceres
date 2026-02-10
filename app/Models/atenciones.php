<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Atencion extends Model
{
    use HasFactory;

    protected $fillable = [
        'fecha',
        'hora',
        'motivo',
        'paciente_id',
        'profesional_id',
        'categoria_motivo_id',
    ];

    
    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function profesional(): BelongsTo
    {
        return $this->belongsTo(Profesional::class);
    }

    public function categoriaMotivo(): BelongsTo
    {
        return $this->belongsTo(CategoriaMotivo::class, 'categoria_motivo_id');
    }
}