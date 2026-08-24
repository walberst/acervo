<?php declare(strict_types=1);

namespace App\Models;

use App\Enums\StatusExemplar;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Livro extends Model
{
    use HasFactory;

    protected $fillable = ['titulo', 'autor', 'isbn'];

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function exemplares(): HasMany
    {
        return $this->hasMany(Exemplar::class);
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }

    public function temExemplarDisponivel(): bool
    {
        return $this->exemplares()->where('status', StatusExemplar::Disponivel->value)->exists();
    }
}
