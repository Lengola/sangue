<?php

namespace App\Models;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doacao extends Model
{
    use HasFactory;

    protected $table = 'doacoes';
    
    protected $fillable = [
        'agendamento_id',
        'data_doacao',
        'tipo_doacao',
        'status',
        'observacao',
    ];

    public function agendamento()
    {
        return $this->belongsTo(Agendamento::class);
    }
}
