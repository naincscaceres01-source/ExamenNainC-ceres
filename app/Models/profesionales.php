<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profesional extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'especialidad_id',
    ];

   
    public function especialidad(): BelongsTo
    {
        return $this->belongsTo(Especialidad::class);
    }

    
    public function atenciones(): HasMany
    {
        return $this->hasMany(Atencion::class);
    }
}