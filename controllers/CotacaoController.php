<?php

class CotacaoController
{
    private array $paresPermitidos = [
        'USD-BRL' => 'Dólar',
        'EUR-BRL' => 'Euro',
        'BTC-BRL' => 'Bitcoin',
    ];

    public function index(): void
    {
        $cotacao = null;
        $erro = null;

        $par = $_GET['par'] ?? '';

        if ($par !== '') {
            if (!array_key_exists($par, $this->paresPermitidos)) {
                $erro = 'Moeda inválida.';
            } else {
                $dados = $this->consumirApi($par);

                $chave = str_replace('-', '', $par);

                if (empty($dados[$chave])) {
                    $erro = 'Não foi possível buscar a cotação.';
                } else {
                    $cotacao = $dados[$chave];
                }
            }
        }

        $this->view('cotacao', [
            'par'     => $par,
            'pares'   => $this->paresPermitidos,
            'cotacao' => $cotacao,
            'erro'    => $erro,
        ]);
    }

    private function consumirApi(string $par): array
    {
        $url = "https://economia.awesomeapi.com.br/json/last/{$par}";

        $resposta = file_get_contents($url);

        if ($resposta === false) {
            return [];
        }

        return json_decode($resposta, true) ?? [];
    }


    private function view(string $nome, array $dados = []): void
    {
        extract($dados);

        require __DIR__ . "/../views/{$nome}.php";
    }
}
