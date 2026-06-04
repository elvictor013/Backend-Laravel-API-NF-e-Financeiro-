<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destinatario extends Model
{
    protected $table = 'destinatarios';
    protected $fillable = [
        'cpf_cnpj',
        'razao_social',
        'logradouro',
        'numero',
        'bairro',
        'municipio',
        'uf',
        'cep',
        'email',
    ];

    public function notasFiscais(): HasMany
    {
        return $this->hasMany(NotaFiscal::class);
    }
}