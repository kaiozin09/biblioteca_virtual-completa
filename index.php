

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Virtual - Cadastro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">
    <h1>TESTE DA BIBLIOTECA</h1>

<div class="container py-5">

    <div class="card shadow p-4 mb-4">

        <h2 class="text-primary mb-2">Biblioteca Virtual</h2>
        <h4 class="mb-4">Cadastro de Livros</h4>

        <form action="salvar.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Título do Livro</label>
                <input type="text" class="form-control"
                name="titulo" placeholder="Digite o título do livro" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Autor</label>
                <input type="text" class="form-control"
                name="autor" placeholder="Digite o nome do autor" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Gênero</label>
                <input type="text" class="form-control"
                name="genero" placeholder="Ex: Romance, Suspense, Aventura">
            </div>

            <div class="mb-3">
                <label class="form-label">Ano de publicação</label>
                <input type="number" class="form-control"
                name="ano" placeholder="Digite o ano">
            </div>

            <button type="submit" class="btn btn-success">
                Cadastrar Livro
            </button>

        </form>

    </div>

    <a href="livros.php" class="btn btn-primary">
        Ver Livros Cadastrados
    </a>

    <a href="inicio.php" class="btn btn-secondary">
        Página Inicial
    </a>

</div>

</body>
</html>
