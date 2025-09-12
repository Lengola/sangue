<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Centro extends Model
{
    use HasFactory;

    protected $table = 'centros';

    /**
     * Atributos que podem ser atribuídos em massa (mass assignment).
     */
    protected $fillable = [
        'user_id',
        'nome_centro',
        'bairro',
        'provincia',
        'municipio',
        'latitude',
        'longitude',
        'telefone',
        'email',
        'numero_alvara',
        'validade_alvara',
        'imagem',
        'responsavel',
        'ativo'
    ];

    /**
     * Conversão de tipos para atributos.
     */
    protected $casts = [
        'ativo' => 'boolean',
        'validade_alvara' => 'date'
    ];

    /**
     * Relacionamento com o usuário.
     * Um centro pertence a um usuário.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
