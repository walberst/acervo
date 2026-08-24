<?php declare(strict_types=1);

namespace App\Providers;

use App\Models\Livro;
use App\Observers\LivroObserver;
use Elastic\Elasticsearch\Client;
use Elastic\Elasticsearch\ClientBuilder;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Client::class, static function (): Client {
            $host = config('acervo.elasticsearch.host');
            $port = config('acervo.elasticsearch.port');

            return ClientBuilder::create()
                ->setHosts(["{$host}:{$port}"])
                ->build();
        });
    }

    public function boot(): void
    {
        Livro::observe(LivroObserver::class);
    }
}
