<?php declare(strict_types=1);

namespace App\Exceptions\Dominio;

class ReservaDesnecessariaException extends DominioException
{
    public function __construct()
    {
        parent::__construct('Ha exemplar disponivel para este livro, faca o emprestimo direto em vez de reservar.');
    }

    public function categoria(): string
    {
        return 'reserva_desnecessaria';
    }
}
