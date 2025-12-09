<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destinatario extends Model
{
    //
    // Campos permitidos para mass assignment
    protected $fillable = [
        'cod_estudante',
        'nome',
        'telefone',
        'email',
        'curso',
        'telefone_alternativo',
        'status',
    ];

}
