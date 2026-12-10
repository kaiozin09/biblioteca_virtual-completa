
<?php
include 'conexao.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM livros WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Livro excluído com sucesso!');
                window.location.href = 'livros.php';
              </script>";
    } else {
        echo "Erro ao excluir: " . $conn->error;
    }

} else {
    echo "Livro não encontrado.";
}

$conn->close();
?>
