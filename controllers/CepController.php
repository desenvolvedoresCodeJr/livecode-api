<?php

class CepController
{
    public function index()
    {
        $endereco = null;
        $erro = null;

        $cep = preg_replace('/\D/', '', $_GET['cep'] ?? '');

        if ($cep !== '') {
            if (strlen($cep) !== 8) {
                $erro = 'O CEP informado não tem 8 digitos';
            } else {
                $endereco = $this->consumirApi($cep);

                if (empty($endereco) || isset($endereco['erro'])) {
                    $erro = 'CEP não encontrado ou erro no sistema';
                    $endereco = null;
                }
            }
        }

        return $this->view(
            'cep',
            [
                'cep' => $cep,
                'endereco' => $endereco,
                'erro' => $erro
            ]
        );
    }

    private function consumirApi(string $cep): array
    {
        $url = "https://viacep.com.br/ws/{$cep}/json/";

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

//22241-330
//22290-240
//04094-000 
//36036-900
