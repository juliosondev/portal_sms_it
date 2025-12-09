<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mensagens extends Model
{
    //
    // Campos permitidos para mass assignment
    protected $fillable = [
        'dados_s_m_s_id',
        'destinatario_id',
        'mensagem',
        'status',
    ];
}
