
<?php
include 'conexao.php';
echo "CHEGOU NO ARQUIVO SALVAR";

if (isset($_POST['titulo'])) {

    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $genero = $_POST['genero'];
    $ano = $_POST['ano'];

    $sql = "INSERT INTO livros (titulo, autor, genero, ano)
    VALUES ('$titulo', '$autor', '$genero', '$ano')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Livro cadastrado com sucesso!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Erro: " . $conn->error;
    }

} else {
    echo "Preencha o formulário de cadastro primeiro.";
}

$conn->close();
?>

