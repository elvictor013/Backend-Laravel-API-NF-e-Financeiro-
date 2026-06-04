<?php

namespace App\Http\Resources;

use App\Models\Destinatario;
use App\Models\Emitente;
use App\Models\Parcela;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BoletoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'cedente' => [
                'cnpj'         => $this->emitente->cnpj,
                'razao_social' => $this->emitente->razao_social,
                'nome_fantasia'=> $this->emitente->nome_fantasia,
                'endereco'     => $this->formatarEndereco($this->emitente),
            ],

            'sacado' => [
                'cpf_cnpj'     => $this->destinatario->cpf_cnpj,
                'razao_social' => $this->destinatario->razao_social,
                'endereco'     => $this->formatarEndereco($this->destinatario),
            ],

            'nota_fiscal' => [
                'id'           => $this->id,
                'chave_acesso' => $this->chave_acesso,
                'numero'       => $this->numero,
                'serie'        => $this->serie,
                'valor_total'  => number_format($this->valor_total, 2, ',', '.'),
            ],

            'parcelas' => $this->parcelas->map(fn($parcela) => [
                'numero'          => $parcela->numero,
                'data_vencimento' => $parcela->data_vencimento->format('d/m/Y'),
                'valor'           => number_format($parcela->valor, 2, ',', '.'),
                'linha_digitavel' => $this->gerarLinhaDigitavel($parcela),
            ]),
        ];
    }

    private function gerarLinhaDigitavel(Parcela $parcela): string
    {
        $valor = str_pad(
            str_replace('.', '', number_format($parcela->valor, 2)),
            10,
            '0',
            STR_PAD_LEFT
        );

        $vencimento = $parcela->data_vencimento->format('Ymd');
        $cnpj       = preg_replace('/\D/', '', $this->emitente->cnpj);

        return vsprintf('%s.%s %s.%s %s.%s %s %s%s', [
            substr($cnpj, 0, 5),
            substr($cnpj, 5, 5) . '0',
            substr($cnpj, 0, 5),
            substr($cnpj, 5, 5) . '1',
            substr($cnpj, 0, 5),
            substr($cnpj, 5, 5) . '2',
            '1',
            $vencimento,
            $valor,
        ]);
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