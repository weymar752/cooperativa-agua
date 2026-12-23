<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lectura extends Model
{
    protected $table = 'lecturas';

    protected $primaryKey = 'id_lectura';

    public $timestamps = false;

    protected $fillable = [
        'id_medidor',
        'id_usuario',
        'fecha_lectura',
        'valor_m3',
        'observacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_lectura' => 'date',
            'valor_m3' => 'decimal:2',
        ];
    }

    public function medidor(): BelongsTo
    {
        return $this->belongsTo(Medidor::class, 'id_medidor', 'id_medidor');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }
}
