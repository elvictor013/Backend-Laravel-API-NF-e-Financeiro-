<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notas_fiscais', function (Blueprint $table) {
            $table->id();
            $table->string('chave_acesso', 44)->unique();
            $table->string('numero', 9);
            $table->string('serie', 3);
            $table->date('data_emissao');
            $table->decimal('valor_total', 15, 2);
            $table->string('natureza_operacao')->nullable();

            $table->foreignId('emitente_id')
                ->constrained('emitentes')
                ->cascadeOnDelete();

            $table->foreignId('destinatario_id')
                ->constrained('destinatarios')
                ->cascadeOnDelete();

            $table->index('chave_acesso');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notas_fiscais');
    }
};
