<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotação de Moedas</title>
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

        select {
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

        .valor {
            font-size: 2rem;
            color: #111;
            font-weight: bold;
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

        <h1>Cotação de Moedas</h1>

        <form method="GET">
            <input type="hidden" name="pagina" value="cotacao">

            <select name="par">
                <option value="">Escolha uma moeda</option>
                <?php foreach ($pares as $codigo => $nome): ?>
                    <option value="<?= $codigo ?>" <?= $codigo === $par ? 'selected' : '' ?>>
                        <?= $nome ?> (<?= $codigo ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Buscar</button>
        </form>

        <?php if ($erro): ?>
            <p class="erro"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <?php if ($cotacao): ?>
            <div class="card">
                <p><strong><?= htmlspecialchars($cotacao['name']) ?></strong></p>
                <p class="valor">R$ <?= number_format((float) $cotacao['bid'], 2, ',', '.') ?></p>
                <p><strong>Máxima do dia:</strong> R$ <?= number_format((float) $cotacao['high'], 2, ',', '.') ?></p>
                <p><strong>Mínima do dia:</strong> R$ <?= number_format((float) $cotacao['low'], 2, ',', '.') ?></p>
                <p><strong>Atualizado em:</strong> <?= htmlspecialchars($cotacao['create_date']) ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>