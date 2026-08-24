<?php declare(strict_types=1);

namespace App\Console\Commands;

use App\Search\LivroIndexador;
use Illuminate\Console\Command;

class ReindexarLivros extends Command
{
    protected $signature = 'livros:reindex';

    protected $description = 'Reconstroi o indice do Elasticsearch a partir dos livros cadastrados no MySQL';

    public function handle(LivroIndexador $indexador): int
    {
        $this->info('Reindexando livros no Elasticsearch...');

        $total = $indexador->reindexarTodos();

        $this->info("Concluido: {$total} livro(s) indexado(s).");

        return self::SUCCESS;
    }
}
