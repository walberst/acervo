<?php declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exemplar extends Model
{
    use HasFactory;

    // status guarda o valor bruto (StatusExemplar::X->value) em vez de usar cast
    // nativo de enum: assim o campo GraphQL StatusExemplar (mapeado via @enum)
    // serializa a partir da string do banco sem precisar de resolver dedicado.
    protected $fillable = ['livro_id', 'codigo_patrimonial', 'status'];

    public function livro(): BelongsTo
    {
        return $this->belongsTo(Livro::class);
    }

    public function emprestimos(): HasMany
    {
        return $this->hasMany(Emprestimo::class);
    }
}
