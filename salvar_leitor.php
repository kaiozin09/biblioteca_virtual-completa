
<?php
include 'conexao.php';

if (isset($_POST['nome'])) {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $matricula = $_POST['matricula'];

    $sql = "INSERT INTO leitores (nome, email, telefone, matricula)
    VALUES ('$nome', '$email', '$telefone', '$matricula')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Leitor cadastrado com sucesso!');
                window.location.href = 'usuarios.php';
              </script>";
    } else {
        echo "Erro: " . $conn->error;
    }

} else {
    echo "Preencha o formulário primeiro.";
}

$conn->close();
?>
