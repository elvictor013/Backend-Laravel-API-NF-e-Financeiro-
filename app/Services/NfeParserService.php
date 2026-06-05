<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use SimpleXMLElement;

class NfeParserService
{
    public function parse(UploadedFile $file): array
    {
        $xml = $this->loadXml($file);

        // registra o namespace da NF-e para poder navegar na árvore
        $xml->registerXPathNamespace('nfe', 'http://www.portalfiscal.inf.br/nfe');

        $infNFe = $xml->NFe->infNFe ?? $xml->infNFe;

        return [
            'nota'         => $this->parseNota($infNFe),
            'emitente'     => $this->parseEmitente($infNFe->emit),
            'destinatario' => $this->parseDestinatario($infNFe->dest),
            'itens'        => $this->parseItens($infNFe->det),
            'parcelas'     => $this->parseParcelas($infNFe->cobr->dup ?? null),
        ];
    }

    private function loadXml(UploadedFile $file): SimpleXMLElement
    {
        $content = file_get_contents($file->getRealPath());

        // remove o namespace para simplificar a navegação
        $content = preg_replace('/xmlns[^=]*="[^"]*"/i', '', $content);
        $content = preg_replace('/\s+/', ' ', $content);

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($content);

        if ($xml === false) {
            $errors = libxml_get_errors();
            libxml_clear_errors();
            throw new \InvalidArgumentException(
                'XML inválido ou corrompido: ' . ($errors[0]->message ?? 'erro desconhecido')
            );
        }

        return $xml;
    }


    private function parseNota(SimpleXMLElement $infNFe): array
    {
        $ide = $infNFe->ide;

        return [
            'chave_acesso'       => (string) $infNFe->attributes()['Id']
                ? substr((string) $infNFe->attributes()['Id'], 3)
                : '',
            'numero'             => (string) $ide->nNF,
            'serie'              => (string) $ide->serie,
            'data_emissao'       => date('Y-m-d', strtotime((string) $ide->dhEmi ?: (string) $ide->dEmi)),
            'valor_total'        => (float)  $infNFe->total->ICMSTot->vNF,
            'natureza_operacao'  => (string) $ide->natOp,
        ];
    }



    private function parseEmitente(SimpleXMLElement $emit): array
    {
        $endereco = $emit->enderEmit;

        return [
            'cnpj'          => (string) $emit->CNPJ,
            'razao_social'  => (string) $emit->xNome,
            'nome_fantasia' => (string) $emit->xFant ?: null,
            'logradouro'    => (string) $endereco->xLgr   ?: null,
            'numero'        => (string) $endereco->nro    ?: null,
            'bairro'        => (string) $endereco->xBairro ?: null,
            'municipio'     => (string) $endereco->xMun   ?: null,
            'uf'            => (string) $endereco->UF     ?: null,
            'cep'           => (string) $endereco->CEP    ?: null,
        ];
    }



    private function parseDestinatario(SimpleXMLElement $dest): array
    {
        $endereco = $dest->enderDest;

        return [
            'cpf_cnpj'      => (string) ($dest->CNPJ ?: $dest->CPF),
            'razao_social'  => (string) $dest->xNome  ?: null,
            'logradouro'    => (string) $endereco->xLgr    ?: null,
            'numero'        => (string) $endereco->nro     ?: null,
            'bairro'        => (string) $endereco->xBairro ?: null,
            'municipio'     => (string) $endereco->xMun    ?: null,
            'uf'            => (string) $endereco->UF      ?: null,
            'cep'           => (string) $endereco->CEP     ?: null,
            'email'         => (string) $dest->email       ?: null,
        ];
    }



    private function parseItens(mixed $det): array
    {
        $itens = [];

        foreach ($det as $index => $item) {
            $prod = $item->prod;
            $itens[] = [
                'numero_item' => (int) $index + 1,
                'codigo_produto' => (string) $prod->cProd   ?: null,
                'descricao'      => (string) $prod->xProd,
                'ncm'            => (string) $prod->NCM     ?: null,
                'cfop'           => (string) $prod->CFOP    ?: null,
                'unidade'        => (string) $prod->uCom    ?: null,
                'quantidade'     => (float)  $prod->qCom,
                'valor_unitario' => (float)  $prod->vUnCom,
                'valor_total'    => (float)  $prod->vProd,
            ];
        }

        return $itens;
    }



    private function parseParcelas(mixed $dup): array
    {
        if (empty($dup)) {
            return [];
        }

        $parcelas = [];

        foreach ($dup as $duplicata) {
            $parcelas[] = [
                'numero'          => (string) $duplicata->nDup,
                'data_vencimento' => date('Y-m-d', strtotime((string) $duplicata->dVenc)),
                'valor'           => (float) $duplicata->vDup,
            ];
        }

        return $parcelas;
    }
}
