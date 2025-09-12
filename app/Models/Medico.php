<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
   use HasFactory;

    protected $fillable = [
        'user_id',
        'especialidade',
        'numero_ordem',
        'telefone',
        'bi',
        'foto',
        'provincia',
        'municipio',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
