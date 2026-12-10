
<?php
include 'conexao.php';

if (isset($_POST['nome_leitor'])) {

    $nome_leitor = $_POST['nome_leitor'];
    $titulo_livro = $_POST['titulo_livro'];
    $data_emprestimo = $_POST['data_emprestimo'];
    $data_devolucao = $_POST['data_devolucao'];
    $status = "Em andamento";

    $sql = "INSERT INTO emprestimos
    (nome_leitor, titulo_livro, data_emprestimo, data_devolucao, status)
    VALUES
    ('$nome_leitor', '$titulo_livro', '$data_emprestimo', '$data_devolucao', '$status')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Empréstimo registrado com sucesso!');
                window.location.href = 'emprestimos.php';
              </script>";
    } else {
        echo "Erro: " . $conn->error;
    }

} else {
    echo "Preencha o formulário primeiro.";
}

$conn->close();
?>
