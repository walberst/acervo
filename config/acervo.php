<?php declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Regras de emprestimo
    |--------------------------------------------------------------------------
    */

    // Quantidade maxima de emprestimos ativos (sem devolucao) por usuario.
    'limite_emprestimos_simultaneos' => (int) env('ACERVO_LIMITE_EMPRESTIMOS', 3),

    // Prazo padrao, em dias corridos, entre a retirada e a devolucao prevista.
    'prazo_emprestimo_dias' => (int) env('ACERVO_PRAZO_DIAS', 14),

    /*
    |--------------------------------------------------------------------------
    | Multa por atraso
    |--------------------------------------------------------------------------
    */

    // Valor cobrado por dia de atraso na devolucao.
    'multa_valor_por_dia' => (float) env('ACERVO_MULTA_VALOR_DIA', 1.00),

    // Teto maximo de multa por emprestimo, independente de quantos dias de atraso.
    'multa_valor_teto' => (float) env('ACERVO_MULTA_VALOR_TETO', 30.00),

    /*
    |--------------------------------------------------------------------------
    | Reservas
    |--------------------------------------------------------------------------
    */

    // Dias que o usuario notificado tem para retirar o exemplar reservado antes
    // de a reserva expirar e passar para o proximo da fila.
    'prazo_retirada_reserva_dias' => (int) env('ACERVO_PRAZO_RETIRADA_RESERVA', 3),

    /*
    |--------------------------------------------------------------------------
    | Busca (Elasticsearch)
    |--------------------------------------------------------------------------
    */

    'elasticsearch' => [
        'host' => env('ELASTICSEARCH_HOST', 'localhost'),
        'port' => (int) env('ELASTICSEARCH_PORT', 9200),
        'indice_livros' => env('ELASTICSEARCH_INDICE_LIVROS', 'livros'),
    ],
];
