<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Triagem extends Model
{
    use HasFactory;
    protected $table = 'triagens';
    protected $fillable = [
        'agendamento_id',
        'medico_id',
        'observacoes',
        'pressao_arterial',
        'temperatura',
        'frequencia_cardiaca',
        'peso',
        'altura'
    ];

    public function agendamento()
    {
        return $this->belongsTo(Agendamento::class);
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class);
    }
}
