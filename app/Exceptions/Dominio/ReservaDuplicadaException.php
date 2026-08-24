<?php declare(strict_types=1);

namespace App\Exceptions\Dominio;

class ReservaDuplicadaException extends DominioException
{
    public function __construct()
    {
        parent::__construct('Usuario ja possui uma reserva ativa para este livro.');
    }

    public function categoria(): string
    {
        return 'reserva_duplicada';
    }
}
