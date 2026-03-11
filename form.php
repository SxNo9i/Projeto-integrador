<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeria de Produtos</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>


<body class="bg-light">

    <div class="container mt-5">

        <h2 class="text-center mb-4">Enviar Imagem do Produto</h2>

        <!-- Formulário -->
        <div class="card mb-5 shadow-sm">
            <div class="card-body">
                
                <form action="processar.php" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">ID do Produto</label>
                        <input type="number" name="produto_id" class="form-control" placeholder="ID do produto"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Selecionar Imagem</label>
                        <input type="file" name="imagem" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Enviar
                    </button>

                </form>
            </div>
        </div>

        <h3 class="mb-4">Imagens Enviadas</h3>

        <div class="row">

            <!-- Card 1 -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="https://via.placeholder.com/400x300" class="card-img-top"
                        style="height:250px; object-fit:cover;">
                    <div class="card-body">
                        <p class="card-text">Produto ID: 1</p>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="https://via.placeholder.com/400x300" class="card-img-top"
                        style="height:250px; object-fit:cover;">
                    <div class="card-body">
                        <p class="card-text">Produto ID: 2</p>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="https://via.placeholder.com/400x300" class="card-img-top"
                        style="height:250px; object-fit:cover;">
                    <div class="card-body">
                        <p class="card-text">Produto ID: 3</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script src="js/bootstrap.min.js"></script>
</body>

</html>