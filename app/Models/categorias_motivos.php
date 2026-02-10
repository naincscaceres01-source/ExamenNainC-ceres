<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaMotivo extends Model
{
    use HasFactory;

    protected $table = 'categorias_motivos'; 

    protected $fillable = [
        'nombre',
    ];

    
    public function atenciones(): HasMany
    {
        return $this->hasMany(Atencion::class);
    }
}