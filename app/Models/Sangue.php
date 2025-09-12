<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sangue extends Model
{
    use HasFactory;

    protected $fillable = [
        'doacao_id', 'codigo_bolsa', 'status',
        'hiv', 'hepatite_b', 'hepatite_c', 'sifilis', 'malaria'
    ];

    public function doacao()
    {
        return $this->belongsTo(Doacao::class);
    }

    public function verificarStatus()
    {
        if ($this->hiv && $this->hepatite_b && $this->hepatite_c && $this->sifilis && $this->malaria) {
            return 'concluida';
        } else {
            return 'cancelada';
        }
    }
}

