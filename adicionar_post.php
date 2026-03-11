<?php
include 'conexao.php';

if ($_POST) {

    $nome = $_POST['nome_instrutor'];
    $especializacao = $_POST['especializacao'];
    $aulas = $_POST['aulas_ministradas'];
    $preco = $_POST['preco'];
    $cidade = $_POST['cidade'];

    // Upload imagem
    $imagem = $_FILES['imagem'];
    $caminho = "uploads/" . $imagem['name'];
    move_uploaded_file($imagem['tmp_name'], $caminho);

    $sql = "INSERT INTO posts 
            (nome_instrutor, especializacao, aulas_ministradas, preco, cidade, imagem_path)
            VALUES 
            ('$nome','$especializacao','$aulas','$preco','$cidade','$caminho')";

    $conn->query($sql);

    header("Location: index.php");
}

$conn->close();
?>