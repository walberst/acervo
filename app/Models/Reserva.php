<?php declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reserva extends Model
{
    use HasFactory;

    // status guarda o valor bruto (StatusReserva::X->value), veja o comentario
    // equivalente em Exemplar sobre a serializacao do enum GraphQL.
    protected $fillable = ['usuario_id', 'livro_id', 'exemplar_id', 'status', 'notificada_em'];

    protected function casts(): array
    {
        return [
            'notificada_em' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function livro(): BelongsTo
    {
        return $this->belongsTo(Livro::class);
    }

    public function exemplar(): BelongsTo
    {
        return $this->belongsTo(Exemplar::class);
    }
}
