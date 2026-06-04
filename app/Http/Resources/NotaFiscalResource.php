<?php

namespace App\Http\Resources;

use App\Models\Destinatario;
use App\Models\Emitente;
use App\Models\Parcela;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotaFiscalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'chave_acesso'       => $this->chave_acesso,
            'numero'             => $this->numero,
            'serie'              => $this->serie,
            'data_emissao'       => $this->data_emissao->format('d/m/Y'),
            'valor_total'        => number_format($this->valor_total, 2, ',', '.'),
            'natureza_operacao'  => $this->natureza_operacao,

            'emitente' => [
                'cnpj'         => $this->emitente->cnpj,
                'razao_social' => $this->emitente->razao_social,
                'nome_fantasia'=> $this->emitente->nome_fantasia,
                'endereco'     => $this->formatarEndereco($this->emitente),
            ],

            'destinatario' => [
                'cpf_cnpj'     => $this->destinatario->cpf_cnpj,
                'razao_social' => $this->destinatario->razao_social,
                'endereco'     => $this->formatarEndereco($this->destinatario),
            ],

            'itens' => $this->itens->map(fn($item) => [
                'numero_item'    => $item->numero_item,
                'descricao'      => $item->descricao,
                'ncm'            => $item->ncm,
                'cfop'           => $item->cfop,
                'unidade'        => $item->unidade,
                'quantidade'     => $item->quantidade,
                'valor_unitario' => number_format($item->valor_unitario, 2, ',', '.'),
                'valor_total'    => number_format($item->valor_total, 2, ',', '.'),
            ]),

            'parcelas' => ParcelaResource::collection($this->parcelas),

            'created_at' => $this->created_at->format('d/m/Y H:i:s'),
        ];
    }

    private function formatarEndereco(Emitente|Destinatario $entity): string
    {
        return implode(', ', array_filter([
            $entity->logradouro,
            $entity->numero,
            $entity->bairro,
            $entity->municipio,
            $entity->uf,
            $entity->cep,
        ]));
    }
}