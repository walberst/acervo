<?php declare(strict_types=1);

namespace App\Exceptions\Dominio;

class EmprestimoJaDevolvidoException extends DominioException
{
    public function __construct()
    {
        parent::__construct('Este emprestimo ja foi devolvido.');
    }

    public function categoria(): string
    {
        return 'emprestimo_ja_devolvido';
    }
}
