<?php
include 'conexao.php';

if ($_POST) {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "Login realizado com sucesso!";
    } else {
        echo "Usuário não encontrado!";
    }
}

$conn->close();
?>