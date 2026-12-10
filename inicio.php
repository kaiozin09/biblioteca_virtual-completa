
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Virtual</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow p-5 text-center">

        <h1 class="text-primary mb-3">Biblioteca Virtual</h1>

        <p class="text-muted mb-4">
            Sistema de gerenciamento de livros, leitores e empréstimos.
        </p>

        <div class="d-grid gap-3">

            <a href="index.php" class="btn btn-primary">
                Cadastrar Livros
            </a>

            <a href="livros.php" class="btn btn-outline-primary">
                Ver Livros Cadastrados
            </a>

            <a href="usuarios.php" class="btn btn-success">
                Cadastrar Leitores
            </a>

            <a href="listar_leitores.php" class="btn btn-outline-success">
                Ver Leitores Cadastrados
            </a>

            <a href="emprestimos.php" class="btn btn-warning">
                Registrar Empréstimos
            </a>

            <a href="listar_emprestimos.php" class="btn btn-outline-warning">
                Ver Empréstimos
            </a>

        </div>

    </div>

</div>

</body>
</html>
