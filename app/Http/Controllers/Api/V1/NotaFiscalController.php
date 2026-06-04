<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadNotaFiscalRequest;
use App\Http\Resources\NotaFiscalResource;
use App\Http\Resources\BoletoResource;
use App\Models\NotaFiscal;
use App\Services\NfeService;
use Illuminate\Http\JsonResponse;

class NotaFiscalController extends Controller
{
    public function __construct(
        private NfeService $nfeService
    ) {}

    public function upload(UploadNotaFiscalRequest $request): JsonResponse
    {
        $nota = $this->nfeService->processarUpload($request->file('xml'));

        return (new NotaFiscalResource($nota))
            ->response()
            ->setStatusCode(201);
    }

    public function boletos(string $id): JsonResponse
    {
        $nota = is_numeric($id)
            ? NotaFiscal::with(['emitente', 'destinatario', 'parcelas'])->findOrFail($id)
            : NotaFiscal::with(['emitente', 'destinatario', 'parcelas'])->where('chave_acesso', $id)->firstOrFail();

        return (new BoletoResource($nota))->response();
    }
}
