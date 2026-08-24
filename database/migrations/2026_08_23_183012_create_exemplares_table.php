<?php declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exemplares', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('livro_id')->constrained()->cascadeOnDelete();
            $table->string('codigo_patrimonial', 40)->unique();
            $table->enum('status', ['disponivel', 'emprestado', 'reservado', 'manutencao'])
                ->default('disponivel');
            $table->timestamps();

            $table->index(['livro_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exemplares');
    }
};
