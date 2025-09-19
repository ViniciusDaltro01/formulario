<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Formulário de Boas-Vindas</title>
</head>
<body>
    <h2>Preencha seus dados</h2>
    <form action="bemvindo.php" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required><br><br>
        
        <label for="sobrenome">Sobrenome:</label>
        <input type="text" name="sobrenome" id="sobrenome" required><br><br>
        
        <label for="idade">Idade:</label>
        <input type="number" name="idade" id="idade" required><br><br>

        <label>Habilidades:</label><br>
        <input type="checkbox" name="habilidades[]" value="HTML" id="html">
        <label for="html">HTML</label><br>
        <input type="checkbox" name="habilidades[]" value="CSS" id="css">
        <label for="css">CSS</label><br>
        <input type="checkbox" name="habilidades[]" value="JS" id="js">
        <label for="js">JS</label><br>
        <input type="checkbox" name="habilidades[]" value="PHP" id="php">
        <label for="php">PHP</label><br><br>

        <input type="submit" value="Enviar">
    </form>
</body>
</html>