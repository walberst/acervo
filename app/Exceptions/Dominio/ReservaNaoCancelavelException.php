<?php declare(strict_types=1);

namespace App\Exceptions\Dominio;

class ReservaNaoCancelavelException extends DominioException
{
    public function __construct()
    {
        parent::__construct('Somente reservas em espera ou notificadas podem ser canceladas.');
    }

    public function categoria(): string
    {
        return 'reserva_nao_cancelavel';
    }
}
