<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doador extends Model
{
    use HasFactory;

    protected $table = 'doadores';

    /**
     * Os atributos que podem ser atribuídos em massa.
     */
    protected $fillable = [
        'user_id',
        'data_nascimento',
        'sexo',
        'tipo_sanguineo',
        'endereco',
        'ultimo_agendamento',
        'telefone',
        'peso',
        'ativo',
        'profile_photo_path'
    ];

    /**
     * Casts para tipos específicos.
     */
    protected $casts = [
        'data_nascimento' => 'date',
        'ultimo_agendamento' => 'datetime',
        'ativo' => 'boolean',
        'peso' => 'decimal:2',
    ];

    /**
     * Relacionamento com User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Escopo para doadores ativos.
     */
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }
}
