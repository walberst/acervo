<?php declare(strict_types=1);

namespace App\Exceptions\Dominio;

use GraphQL\Error\ClientAware;
use GraphQL\Error\ProvidesExtensions;
use RuntimeException;

/**
 * Base para erros de regra de negocio do acervo (limite de emprestimo, exemplar
 * indisponivel, etc). Sao sempre seguros de mostrar ao cliente GraphQL, ao
 * contrario de exceptions tecnicas genericas que viram "Internal server error".
 */
abstract class DominioException extends RuntimeException implements ClientAware, ProvidesExtensions
{
    public function isClientSafe(): bool
    {
        return true;
    }

    public function getExtensions(): ?array
    {
        return ['category' => $this->categoria()];
    }

    abstract public function categoria(): string;
}
