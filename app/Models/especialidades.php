<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Especialidad extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
    ];
    
    public function profesionales(): HasMany
    {
        return $this->hasMany(Profesional::class);
    }
}