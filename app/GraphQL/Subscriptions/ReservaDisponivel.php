<?php declare(strict_types=1);

namespace App\GraphQL\Subscriptions;

use App\Models\Reserva;
use Illuminate\Http\Request;
use Nuwave\Lighthouse\Schema\Types\GraphQLSubscription;
use Nuwave\Lighthouse\Subscriptions\Subscriber;

/**
 * Notifica em tempo real o usuario que era o proximo da fila de reserva assim
 * que o exemplar que ele esperava e devolvido e reservado para ele.
 */
class ReservaDisponivel extends GraphQLSubscription
{
    public function authorize(Subscriber $subscriber, Request $request): bool
    {
        return true;
    }

    public function filter(Subscriber $subscriber, mixed $root): bool
    {
        if (! $root instanceof Reserva) {
            return false;
        }

        return (string) $subscriber->args['usuarioId'] === (string) $root->usuario_id;
    }
}
