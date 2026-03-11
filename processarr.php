<html>
<head>
    <Title>Lista</Title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<?php
$servername = "localhost";
$username = "root";
$password = "Senac@trijuntos25";
$dbname = "meubanco";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

    /*==================================================
    SE VEIO UM ID PELO POST -> DELETA
    ==================================================*/

    if (isset($_POST['id']))  {
        $id = $_POST['id'];
        $conn->query("DELETE FROM usuarios WHERE id = $id");
    }

    /*==================================================
    SE VEIO UM NOVO EMAIL -> ALTERA O EMAIL
    ==================================================*/
    if (isset($_POST['novo_email']) && isset($_POST['id_email'])) {
        $id = $_POST['id_email'];
        $novoemail = $_POST['novo_email'];
        $conn->query("UPDATE usuarios SET email = '$novoemail' WHERE id = $id ");
    }

    /*==================================================
    BUSCA OS DADOS
    ==================================================*/
    $sql = "SELECT id, nome, email FROM usuarios";
    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        echo "<div class='offset-4 col-4 offset-4 mt-5'>";
        echo "<table border='1' class='table table table-striped'>";
        echo "<tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Excluir</th>
                <th>Alterar E-mail</th>
             </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<div class='offset-3 col-2 offset-3'>";
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["nome"] . "</td>";
        echo "<td>" . $row["email"]. "</td>";

        // Formulário para excluir
        echo "<td>
                 <form method='post'>
                   <input type='hidden' name='id' value='" . $row["id"] . "'>
                   <button class='btn btn-danger' type='submit'>Excluir</button>
                 </form>
            </td>";

        // Formulário para atualizar o email
        echo "<td>
                 <form method='post'>
                   <input type='hidden' name='id_email' value='" . $row["id"] . "'>
                   <input type='email' name='novo_email' value='" . $row["email"] . "' required>
                   <button class='btn btn-warning' type='submit'>Alterar</button>
                 </form>
            </td>";
             
    }
    echo "</table>";
    echo "</div>";
      
    } else {
        echo "<p class='h1 text-bg-secondary text-center'>SEM REGISTRADOS!</p>";
    }

    $conn->close(); // Encerra a conexão.
?> 

<script src="js/bootstrap.min.js"></script>
</body>
</html>
