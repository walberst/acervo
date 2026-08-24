<?php declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprestimos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('usuario_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exemplar_id')->constrained()->cascadeOnDelete();
            $table->dateTime('data_retirada');
            $table->date('data_prevista_devolucao');
            $table->dateTime('data_devolucao')->nullable();
            $table->decimal('valor_multa', 8, 2)->nullable();
            $table->timestamps();

            // Emprestimos em aberto (data_devolucao null) sao consultados o tempo
            // todo para checar limite por usuario e atrasos, por isso o indice.
            $table->index(['usuario_id', 'data_devolucao']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprestimos');
    }
};
