
<?php
include 'conexao.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM emprestimos WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Empréstimo excluído com sucesso!');
                window.location.href = 'listar_emprestimos.php';
              </script>";
    } else {
        echo "Erro ao excluir: " . $conn->error;
    }

} else {
    echo "Empréstimo não encontrado.";
}

$conn->close();
?>
