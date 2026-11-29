<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de CEP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 2rem;
        }

        .container {
            max-width: 480px;
            margin: 0 auto;
        }

        h1 {
            color: #333;
        }

        nav {
            margin-bottom: 1rem;
        }

        nav a {
            color: #2563eb;
            margin-right: 1rem;
        }

        form {
            display: flex;
            gap: .5rem;
            margin-bottom: 1.5rem;
        }

        input {
            flex: 1;
            padding: .6rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
        }

        button {
            padding: .6rem 1.2rem;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            padding: 1rem 1.25rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .1);
        }

        .card p {
            margin: .4rem 0;
            color: #555;
        }

        .erro {
            color: #b91c1c;
        }
    </style>
</head>

<body>
    <div class="container">
        <nav>
            <a href="?pagina=cep">Consulta de CEP</a>
            <a href="?pagina=cotacao">Cotação de Moedas</a>
        </nav>

        <h1>Consulta de CEP</h1>

        <form method="GET">
            <input type="text" name="cep" placeholder="Digite o CEP (ex.: 01001-000)"
                value="<?= htmlspecialchars($cep) ?>" maxlength="9">
            <button type="submit">Buscar</button>
        </form>

        <?php if ($erro): ?>
            <p class="erro"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <?php if ($endereco): ?>
            <div class="card">
                <p><strong>CEP:</strong> <?= htmlspecialchars($endereco['cep']) ?></p>
                <p><strong>Rua:</strong> <?= htmlspecialchars($endereco['logradouro']) ?></p>
                <p><strong>Bairro:</strong> <?= htmlspecialchars($endereco['bairro']) ?></p>
                <p><strong>Cidade:</strong> <?= htmlspecialchars($endereco['localidade']) ?></p>
                <p><strong>Estado:</strong> <?= htmlspecialchars($endereco['uf']) ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>