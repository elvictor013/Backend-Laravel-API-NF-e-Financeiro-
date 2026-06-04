<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Emitente extends Model
{
    protected $table = 'emitentes';
    protected $fillable = [
        'cnpj',
        'razao_social',
        'nome_fantasia',
        'logradouro',
        'numero',
        'bairro',
        'municipio',
        'uf',
        'cep',
    ];

    public function notasFiscais(): HasMany
    {
        return $this->hasMany(NotaFiscal::class);
    }
}