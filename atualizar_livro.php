
<?php
include 'conexao.php';

$id = $_POST['id'];
$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$genero = $_POST['genero'];
$ano = $_POST['ano'];

$sql = "UPDATE livros SET
titulo = '$titulo',
autor = '$autor',
genero = '$genero',
ano = '$ano'
WHERE id = $id";

if ($conn->query($sql) === TRUE) {

    echo "<script>
            alert('Livro atualizado com sucesso!');
            window.location.href = 'livros.php';
          </script>";

} else {
    echo "Erro ao atualizar: " . $conn->error;
}

$conn->close();
?>
