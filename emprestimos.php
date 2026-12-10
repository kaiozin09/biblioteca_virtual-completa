
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empréstimos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow p-4 mb-4">

        <h2 class="text-primary mb-2">Biblioteca Virtual</h2>
        <h4 class="mb-4">Registrar Empréstimo</h4>

        <form action="salvar_emprestimo.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Nome do Leitor</label>
                <input type="text" class="form-control"
                name="nome_leitor" placeholder="Digite o nome do leitor" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Título do Livro</label>
                <input type="text" class="form-control"
                name="titulo_livro" placeholder="Digite o título do livro" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Data do Empréstimo</label>
                <input type="date" class="form-control"
                name="data_emprestimo" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Data de Devolução</label>
                <input type="date" class="form-control"
                name="data_devolucao" required>
            </div>

            <button type="submit" class="btn btn-success">
                Registrar Empréstimo
            </button>

        </form>

    </div>

    <a href="inicio.php" class="btn btn-secondary">Página Inicial</a>

</div>

</body>
</html>

