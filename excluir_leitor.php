
<?php
include 'conexao.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM leitores WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Leitor excluído com sucesso!');
                window.location.href = 'listar_leitores.php';
              </script>";
    } else {
        echo "Erro ao excluir: " . $conn->error;
    }

} else {
    echo "Leitor não encontrado.";
}

$conn->close();
?>
