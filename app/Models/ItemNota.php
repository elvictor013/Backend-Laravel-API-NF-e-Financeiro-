<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemNota extends Model
{
    protected $table = 'itens_nota';
    protected $fillable = [
        'nota_fiscal_id',
        'numero_item',
        'codigo_produto',
        'descricao',
        'ncm',
        'cfop',
        'unidade',
        'quantidade',
        'valor_unitario',
        'valor_total',
    ];

    protected $casts = [
        'quantidade'    => 'decimal:4',
        'valor_unitario'=> 'decimal:4',
        'valor_total'   => 'decimal:2',
    ];

    public function notaFiscal(): BelongsTo
    {
        return $this->belongsTo(NotaFiscal::class);
    }
}