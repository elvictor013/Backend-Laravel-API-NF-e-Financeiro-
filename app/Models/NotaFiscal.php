<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NotaFiscal extends Model
{
    protected $table = 'notas_fiscais';
    protected $fillable = [
        'chave_acesso',
        'numero',
        'serie',
        'data_emissao',
        'valor_total',
        'natureza_operacao',
        'emitente_id',
        'destinatario_id',
    ];

    protected $casts = [
        'data_emissao' => 'date',
        'valor_total'  => 'decimal:2',
    ];

    public function emitente(): BelongsTo
    {
        return $this->belongsTo(Emitente::class);
    }

    public function destinatario(): BelongsTo
    {
        return $this->belongsTo(Destinatario::class);
    }

    public function itens(): HasMany
    {
        return $this->hasMany(ItemNota::class);
    }

    public function parcelas(): HasMany
    {
        return $this->hasMany(Parcela::class);
    }
}