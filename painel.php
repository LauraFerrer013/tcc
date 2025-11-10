<?php
include 'conexao.php';



if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $titulo = $_POST['titulo'];
    $conteudo = $_POST['conteudo'];
    $cidade = $_POST['cidade'];
    $tipo = $_POST['tipo'];
    $img = $_POST['img'];

    

    $sql = "INSERT INTO postagem (titulo, conteudo, cidade, tipo, img) VALUE ('$titulo','$conteudo','$cidade','$tipo','$img')";

    mysqli_query($conexao, $sql);

    header("Location: ?sucesso=1");
}



?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Registrar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h2>Cadastro</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Titulo do post:</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Conteúdo:</label>
            <input type="text" name="conteudo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Cidade:</label>
            <input type="text" name="cidade" class="form-control" required>
        </div>
         <div class="mb-3">
            <label>Tipo:</label>
            <input type="text" name="tipo" class="form-control" required>
        </div>
         <div class="mb-3">
            <label>URL DA IMAGEM:</label>
            <input type="text" name="img" class="form-control" required>
        </div>
        <button class="btn btn-primary">Enviar Post</button>
    </form>
</body>
</html>