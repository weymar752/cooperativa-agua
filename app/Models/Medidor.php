<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medidor extends Model
{
    protected $table = 'medidores';

    protected $primaryKey = 'id_medidor';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'codigo',
        'domicilio',
        'limite_m3',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'limite_m3' => 'decimal:2',
        ];
    }

    public function lecturas(): HasMany
    {
        return $this->hasMany(Lectura::class, 'id_medidor', 'id_medidor');
    }
}
