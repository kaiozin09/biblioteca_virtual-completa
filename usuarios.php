
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Leitores</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow p-4 mb-4">

        <h2 class="text-primary mb-2">Biblioteca Virtual</h2>
        <h4 class="mb-4">Cadastro de Leitores</h4>

        <form action="salvar_leitor.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" class="form-control"
                name="nome" placeholder="Digite o nome" required>
            </div>

            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" class="form-control"
                name="email" placeholder="Digite o e-mail" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Telefone</label>
                <input type="text" class="form-control"
                name="telefone" placeholder="Digite o telefone">
            </div>

            <div class="mb-3">
                <label class="form-label">Matrícula</label>
                <input type="text" class="form-control"
                name="matricula" placeholder="Digite a matrícula">
            </div>

            <button type="submit" class="btn btn-success">
                Cadastrar Leitor
            </button>

        </form>

    </div>

    <a href="inicio.php" class="btn btn-secondary">Página Inicial</a>

</div>

</body>
</html>

