
<?php include 'conexao.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Livros Cadastrados</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <h3 class="mb-4">Livros Cadastrados</h3>

    <table class="table table-striped table-hover shadow bg-white">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Gênero</th>
                <th>Ano</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $sql = "SELECT * FROM livros";
            $resultado = $conn->query($sql);

            if ($resultado->num_rows > 0) {
                while ($linha = $resultado->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $linha['id'] . "</td>
                            <td>" . $linha['titulo'] . "</td>
                            <td>" . $linha['autor'] . "</td>
                            <td>" . $linha['genero'] . "</td>
                            <td>" . $linha['ano'] . "</td>
                            <td>
                                <a href='editar_livro.php?id=" . $linha['id'] . "' 
                                class='btn btn-warning btn-sm'>
                                Editar
                                </a>

                                <a href='excluir_livro.php?id=" . $linha['id'] . "' 
                                class='btn btn-danger btn-sm'
                                onclick=\"return confirm('Deseja excluir este livro?')\">
                                Excluir
                                </a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>Nenhum livro cadastrado.</td></tr>";
            }
            ?>
        </tbody>

    </table>

    <a href="index.php" class="btn btn-primary">Cadastrar Livro</a>
    <a href="inicio.php" class="btn btn-secondary">Página Inicial</a>

</div>

</body>
</html>
