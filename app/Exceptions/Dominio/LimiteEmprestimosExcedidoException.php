<?php declare(strict_types=1);

namespace App\Exceptions\Dominio;

class LimiteEmprestimosExcedidoException extends DominioException
{
    public function __construct(int $limite)
    {
        parent::__construct("Usuario ja atingiu o limite de {$limite} emprestimos simultaneos.");
    }

    public function categoria(): string
    {
        return 'limite_emprestimos_excedido';
    }
}
