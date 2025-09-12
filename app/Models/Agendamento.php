<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Agendamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'centro_id',
        'data_agendamento',
        'hora_agendamento',
        'status',
    ];

    public function doador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function centro()
    {
        return $this->belongsTo(Centro::class);
    }

    public function triagem()
    {
        return $this->hasOne(Triagem::class);
    }

    
}


