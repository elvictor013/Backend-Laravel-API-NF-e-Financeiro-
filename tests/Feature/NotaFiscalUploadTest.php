<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class NotaFiscalUploadTest extends TestCase
{
    use RefreshDatabase;

    private function xmlFile(string $filename = 'nfe_exemplo.xml'): UploadedFile
    {
        $path = base_path("tests/Fixtures/{$filename}");

        return new UploadedFile(
            path: $path,
            originalName: $filename,
            mimeType: 'text/xml',
            error: UPLOAD_ERR_OK,
            test: true
        );
    }

    // -----------------------------------------------------------

    public function test_upload_nota_fiscal_com_sucesso(): void
    {
        $response = $this->postJson('/api/v1/notas-fiscais/upload', [
            'xml' => $this->xmlFile(),
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'data' => [
                         'id',
                         'chave_acesso',
                         'numero',
                         'serie',
                         'data_emissao',
                         'valor_total',
                         'emitente',
                         'destinatario',
                         'itens',
                         'parcelas',
                     ]
                 ]);

        $this->assertDatabaseHas('notas_fiscais', [
            'chave_acesso' => '35240312345678000195550010000001231000000128',
            'numero'       => '123',
        ]);

        $this->assertDatabaseCount('parcelas', 2);
        $this->assertDatabaseCount('itens_nota', 2);
    }

    // -----------------------------------------------------------

    public function test_rejeita_chave_de_acesso_duplicada(): void
    {
        $this->postJson('/api/v1/notas-fiscais/upload', [
            'xml' => $this->xmlFile(),
        ]);

        $response = $this->postJson('/api/v1/notas-fiscais/upload', [
            'xml' => $this->xmlFile(),
        ]);

        $response->assertStatus(422)
                 ->assertJsonFragment([
                     'message' => 'Nota fiscal com chave de acesso 35240312345678000195550010000001231000000128 já existe.'
                 ]);
    }

    // -----------------------------------------------------------

    public function test_rejeita_upload_sem_arquivo(): void
    {
        $response = $this->postJson('/api/v1/notas-fiscais/upload', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['xml']);
    }

    // -----------------------------------------------------------

    public function test_retorna_boletos_por_id(): void
    {
        $upload = $this->postJson('/api/v1/notas-fiscais/upload', [
            'xml' => $this->xmlFile(),
        ]);

        $id = $upload->json('data.id');

        $response = $this->getJson("/api/v1/notas-fiscais/{$id}/boletos");

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         'cedente',
                         'sacado',
                         'nota_fiscal',
                         'parcelas' => [
                             '*' => [
                                 'numero',
                                 'data_vencimento',
                                 'valor',
                                 'linha_digitavel',
                             ]
                         ]
                     ]
                 ]);
    }

    // -----------------------------------------------------------

    public function test_retorna_404_para_nota_inexistente(): void
    {
        $response = $this->getJson('/api/v1/notas-fiscais/999/boletos');

        $response->assertStatus(404);
    }
}