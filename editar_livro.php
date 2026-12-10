
<?php
include 'conexao.php';

$id = $_GET['id'];

$sql = "SELECT * FROM livros WHERE id = $id";
$resultado = $conn->query($sql);
$livro = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Livro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow p-4">

        <h3 class="mb-4">Editar Livro</h3>

        <form action="atualizar_livro.php" method="POST">

            <input type="hidden" name="id" value="<?php echo $livro['id']; ?>">

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control"
                value="<?php echo $livro['titulo']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Autor</label>
                <input type="text" name="autor" class="form-control"
                value="<?php echo $livro['autor']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Gênero</label>
                <input type="text" name="genero" class="form-control"
                value="<?php echo $livro['genero']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Ano</label>
                <input type="number" name="ano" class="form-control"
                value="<?php echo $livro['ano']; ?>">
            </div>

            <button type="submit" class="btn btn-primary">Salvar Alterações</button>

            <a href="livros.php" class="btn btn-secondary">Voltar</a>

        </form>

    </div>

</div>

</body>
</html>
