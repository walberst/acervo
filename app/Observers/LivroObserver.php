<?php declare(strict_types=1);

namespace App\Observers;

use App\Models\Livro;
use App\Search\LivroIndexador;

/**
 * So cuida da remocao no indice. A indexacao de criacao/edicao fica a cargo do
 * LivroService, que so chama o indexador depois que as tags (relacao N:N)
 * ja foram sincronizadas, evitando indexar o livro sem assunto/tags.
 */
class LivroObserver
{
    public function __construct(
        private readonly LivroIndexador $indexador,
    ) {
    }

    public function deleted(Livro $livro): void
    {
        $this->indexador->remover($livro->id);
    }
}
