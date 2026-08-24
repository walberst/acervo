<?php declare(strict_types=1);

namespace App\Enums;

enum StatusReserva: string
{
    case EmEspera = 'em_espera';
    case Notificada = 'notificada';
    case Atendida = 'atendida';
    case Cancelada = 'cancelada';
    case Expirada = 'expirada';
}
