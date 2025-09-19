<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Bem-vindo</title>
</head>
<body>
    <?php
   
    $nome = $_POST['nome'] ?? '';
    $habilidades = $_POST['habilidades'] ?? [];

    
    $listaHabilidades = empty($habilidades) ? "nenhuma habilidade selecionada" : implode(", ", $habilidades);

    echo "<h2>Olá {$nome}, bem-vindo!</h2>";
    echo "<p>Vi aqui que você tem conhecimento em: {$listaHabilidades}</p>";
    ?>
</body>
</html>