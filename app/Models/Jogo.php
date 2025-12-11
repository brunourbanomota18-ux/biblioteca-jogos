<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jogo extends Model
{
    use HasFactory;

    // É essa linha aqui que você precisa adicionar:
    protected $fillable = [
        'titulo', 
        'desenvolvedora', 
        'genero', 
        'plataforma', 
        'ano_lancamento', 
        'status', 
        'nota', 
        'observacoes', 
        'capa'
    ];
}