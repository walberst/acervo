<?php declare(strict_types=1);

namespace App\Exceptions\Dominio;

class ExemplarIndisponivelException extends DominioException
{
    public function __construct()
    {
        parent::__construct('Exemplar nao esta disponivel para emprestimo.');
    }

    public function categoria(): string
    {
        return 'exemplar_indisponivel';
    }
}
