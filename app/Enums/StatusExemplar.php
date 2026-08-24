<?php declare(strict_types=1);

namespace App\Enums;

enum StatusExemplar: string
{
    case Disponivel = 'disponivel';
    case Emprestado = 'emprestado';
    case Reservado = 'reservado';
    case Manutencao = 'manutencao';
}
