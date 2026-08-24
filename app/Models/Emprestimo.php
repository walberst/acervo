<?php declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Emprestimo extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'exemplar_id',
        'data_retirada',
        'data_prevista_devolucao',
        'data_devolucao',
        'valor_multa',
    ];

    protected function casts(): array
    {
        return [
            'data_retirada' => 'datetime',
            'data_prevista_devolucao' => 'date',
            'data_devolucao' => 'datetime',
            'valor_multa' => 'decimal:2',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function exemplar(): BelongsTo
    {
        return $this->belongsTo(Exemplar::class);
    }

    public function estaAtivo(): bool
    {
        return $this->data_devolucao === null;
    }

    public function diasDeAtraso(?Carbon $referencia = null): int
    {
        $referencia ??= Carbon::now();
        $prevista = Carbon::parse($this->data_prevista_devolucao)->startOfDay();
        $atual = $referencia->copy()->startOfDay();

        if ($atual->lessThanOrEqualTo($prevista)) {
            return 0;
        }

        return $prevista->diffInDays($atual);
    }
}
