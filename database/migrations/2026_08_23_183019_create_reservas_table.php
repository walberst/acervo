<?php declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('usuario_id')->constrained()->cascadeOnDelete();
            $table->foreignId('livro_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exemplar_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['em_espera', 'notificada', 'atendida', 'cancelada', 'expirada'])
                ->default('em_espera');
            $table->dateTime('notificada_em')->nullable();
            $table->timestamps();

            // A fila de espera de um livro e sempre percorrida em ordem de chegada.
            $table->index(['livro_id', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
