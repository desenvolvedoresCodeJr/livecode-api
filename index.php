<?php


require __DIR__ . '/controllers/CepController.php';
require __DIR__ . '/controllers/CotacaoController.php';


$pagina = $_GET['pagina'] ?? 'cep';

if ($pagina === 'cotacao') {
    $controller = new CotacaoController();
} else {
    $controller = new CepController();
}

$controller->index();
