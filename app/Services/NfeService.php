<?php

namespace App\Services;

use App\Models\Destinatario;
use App\Models\Emitente;
use App\Models\NotaFiscal;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class NfeService
{
    public function __construct(
        private NfeParserService $parser
    ) {}

    public function processarUpload(UploadedFile $file): NotaFiscal
    {
        $dados = $this->parser->parse($file);

        $this->verificarChaveDuplicada($dados['nota']['chave_acesso']);

        return DB::transaction(function () use ($dados) {
            $emitente     = $this->salvarEmitente($dados['emitente']);
            $destinatario = $this->salvarDestinatario($dados['destinatario']);
            $nota         = $this->salvarNota($dados['nota'], $emitente->id, $destinatario->id);

            $this->salvarItens($nota, $dados['itens']);
            $this->salvarParcelas($nota, $dados['parcelas']);

            return $nota->load(['emitente', 'destinatario', 'itens', 'parcelas']);
        });
    }

 

    private function verificarChaveDuplicada(string $chave): void
    {
        if (NotaFiscal::where('chave_acesso', $chave)->exists()) {
            throw new \DomainException("Nota fiscal com chave de acesso {$chave} já existe.");
        }
    }

  

    private function salvarEmitente(array $dados): Emitente
    {
        return Emitente::firstOrCreate(
            ['cnpj' => $dados['cnpj']],
            $dados
        );
    }

   

    private function salvarDestinatario(array $dados): Destinatario
    {
        return Destinatario::firstOrCreate(
            ['cpf_cnpj' => $dados['cpf_cnpj']],
            $dados
        );
    }


    private function salvarNota(array $dados, int $emitenteId, int $destinatarioId): NotaFiscal
    {
        return NotaFiscal::create([
            ...$dados,
            'emitente_id'     => $emitenteId,
            'destinatario_id' => $destinatarioId,
        ]);
    }


    private function salvarItens(NotaFiscal $nota, array $itens): void
    {
        foreach ($itens as $item) {
            $nota->itens()->create($item);
        }
    }


    private function salvarParcelas(NotaFiscal $nota, array $parcelas): void
    {
        foreach ($parcelas as $parcela) {
            $nota->parcelas()->create($parcela);
        }
    }
}