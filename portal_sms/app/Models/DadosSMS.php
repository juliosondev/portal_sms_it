<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DadosSMS extends Model
{
    //
    // Campos permitidos para mass assignment
    protected $fillable = [
        'destinatario_id',
        'campo_mensagem_1',
        'campo_mensagem_2',
        'status',
    ];
}
