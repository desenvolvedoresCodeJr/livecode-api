<?php

class CepController
{
    public function index(): void
    {
        //
    }

    private function consumirApi(string $cep): array
    {
        //"https://viacep.com.br/ws/{$cep}/json/";
    }


    private function view(string $nome, array $dados = []): void
    {
        extract($dados);

        require __DIR__ . "/../views/{$nome}.php";
    }
}
