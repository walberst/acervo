<?php declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\StatusExemplar;
use App\Enums\StatusReserva;
use App\Models\Emprestimo;
use App\Models\Exemplar;
use App\Models\Livro;
use App\Models\Reserva;
use App\Models\Tag;
use App\Models\Usuario;
use App\Search\LivroIndexador;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Dados de demonstracao para rodar `php artisan db:seed` num acervo vazio.
 * Nunca e chamado automaticamente pelas migrations, so por comando explicito
 * (ver README).
 */
class DatabaseSeeder extends Seeder
{
    /** @var array<string, Tag> */
    private array $tags = [];

    public function run(): void
    {
        $this->criarTags();
        $livros = $this->criarLivros();
        $usuarios = Usuario::factory(12)->create();

        $this->simularEmprestimos($livros, $usuarios);
        $this->simularFilaDeReserva($livros, $usuarios);

        app(LivroIndexador::class)->reindexarTodos();

        $this->command?->info('Seed concluido: '.$livros->count().' livros, '.$usuarios->count().' usuarios.');
    }

    private function criarTags(): void
    {
        $nomes = [
            'Ficcao', 'Nao ficcao', 'Infantil', 'Didatico', 'Aventura', 'Romance',
            'Terror', 'Poesia', 'Historia', 'Ciencia', 'Biografia', 'Fantasia',
            'Suspense', 'Autoajuda', 'Tecnologia',
        ];

        foreach ($nomes as $nome) {
            $this->tags[$nome] = Tag::firstOrCreate(['nome' => $nome]);
        }
    }

    /** @return \Illuminate\Support\Collection<int, Livro> */
    private function criarLivros(): \Illuminate\Support\Collection
    {
        $catalogo = [
            ['titulo' => 'Dom Casmurro', 'autor' => 'Machado de Assis', 'tags' => ['Ficcao', 'Romance'], 'exemplares' => 3],
            ['titulo' => 'Memorias Postumas de Bras Cubas', 'autor' => 'Machado de Assis', 'tags' => ['Ficcao'], 'exemplares' => 2],
            ['titulo' => 'O Cortico', 'autor' => 'Aluisio Azevedo', 'tags' => ['Ficcao', 'Historia'], 'exemplares' => 2],
            ['titulo' => 'Vidas Secas', 'autor' => 'Graciliano Ramos', 'tags' => ['Ficcao'], 'exemplares' => 1],
            ['titulo' => 'Capitaes da Areia', 'autor' => 'Jorge Amado', 'tags' => ['Ficcao', 'Aventura'], 'exemplares' => 2],
            ['titulo' => 'A Hora da Estrela', 'autor' => 'Clarice Lispector', 'tags' => ['Ficcao'], 'exemplares' => 1],
            ['titulo' => 'Grande Sertao: Veredas', 'autor' => 'Joao Guimaraes Rosa', 'tags' => ['Ficcao', 'Aventura'], 'exemplares' => 2],
            ['titulo' => 'O Pequeno Principe', 'autor' => 'Antoine de Saint-Exupery', 'tags' => ['Infantil', 'Ficcao'], 'exemplares' => 4],
            ['titulo' => 'Sapiens', 'autor' => 'Yuval Noah Harari', 'tags' => ['Nao ficcao', 'Historia', 'Ciencia'], 'exemplares' => 2],
            ['titulo' => 'Uma Breve Historia do Tempo', 'autor' => 'Stephen Hawking', 'tags' => ['Ciencia', 'Nao ficcao'], 'exemplares' => 1],
            ['titulo' => 'O Poder do Habito', 'autor' => 'Charles Duhigg', 'tags' => ['Autoajuda', 'Nao ficcao'], 'exemplares' => 2],
            ['titulo' => 'Clean Code', 'autor' => 'Robert C. Martin', 'tags' => ['Tecnologia', 'Didatico'], 'exemplares' => 2],
            ['titulo' => 'Introducao a Algoritmos', 'autor' => 'Thomas H. Cormen', 'tags' => ['Tecnologia', 'Didatico'], 'exemplares' => 1],
            ['titulo' => 'It: A Coisa', 'autor' => 'Stephen King', 'tags' => ['Terror', 'Suspense'], 'exemplares' => 2],
            ['titulo' => 'Poemas Escolhidos', 'autor' => 'Carlos Drummond de Andrade', 'tags' => ['Poesia'], 'exemplares' => 1],
        ];

        return collect($catalogo)->map(function (array $dados): Livro {
            $livro = Livro::factory()->create([
                'titulo' => $dados['titulo'],
                'autor' => $dados['autor'],
            ]);

            $livro->tags()->attach(collect($dados['tags'])->map(fn (string $nome) => $this->tags[$nome]->id));

            Exemplar::factory($dados['exemplares'])->create(['livro_id' => $livro->id]);

            return $livro;
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Livro>  $livros
     * @param  \Illuminate\Support\Collection<int, Usuario>  $usuarios
     */
    private function simularEmprestimos(\Illuminate\Support\Collection $livros, \Illuminate\Support\Collection $usuarios): void
    {
        // Emprestimo em dia: retirado ha 3 dias, prazo normal de 14 dias.
        $this->emprestar($livros[0]->exemplares->first(), $usuarios[0], Carbon::now()->subDays(3));

        // Emprestimo atrasado: prazo venceu ha 6 dias, ainda sem devolucao.
        $this->emprestar($livros[1]->exemplares->first(), $usuarios[1], Carbon::now()->subDays(20));

        // Emprestimo ja devolvido, com multa paga (para mostrar historico).
        $exemplarDevolvido = $livros[2]->exemplares->first();
        $retirada = Carbon::now()->subDays(30);
        $devolucao = $retirada->copy()->addDays(17); // 3 dias de atraso
        Emprestimo::factory()->create([
            'usuario_id' => $usuarios[2]->id,
            'exemplar_id' => $exemplarDevolvido->id,
            'data_retirada' => $retirada,
            'data_prevista_devolucao' => $retirada->copy()->addDays(14),
            'data_devolucao' => $devolucao,
            'valor_multa' => 3.00,
        ]);
    }

    private function emprestar(Exemplar $exemplar, Usuario $usuario, Carbon $retirada): void
    {
        Emprestimo::factory()->create([
            'usuario_id' => $usuario->id,
            'exemplar_id' => $exemplar->id,
            'data_retirada' => $retirada,
            'data_prevista_devolucao' => $retirada->copy()->addDays(14),
        ]);

        $exemplar->update(['status' => StatusExemplar::Emprestado->value]);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Livro>  $livros
     * @param  \Illuminate\Support\Collection<int, Usuario>  $usuarios
     */
    private function simularFilaDeReserva(\Illuminate\Support\Collection $livros, \Illuminate\Support\Collection $usuarios): void
    {
        // "Vidas Secas" tem um unico exemplar: emprestamos ele e colocamos dois
        // usuarios na fila de espera, cenario tipico que a busca por reserva
        // deve resolver.
        $livroComFila = $livros->firstWhere('titulo', 'Vidas Secas');
        $exemplarUnico = $livroComFila->exemplares->first();

        $this->emprestar($exemplarUnico, $usuarios[3], Carbon::now()->subDays(2));

        Reserva::factory()->create([
            'usuario_id' => $usuarios[4]->id,
            'livro_id' => $livroComFila->id,
            'status' => StatusReserva::EmEspera->value,
        ]);

        Reserva::factory()->create([
            'usuario_id' => $usuarios[5]->id,
            'livro_id' => $livroComFila->id,
            'status' => StatusReserva::EmEspera->value,
        ]);
    }
}
