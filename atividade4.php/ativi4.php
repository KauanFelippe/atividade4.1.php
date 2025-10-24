<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h2> Formulario de Cadastro de Aluno <h2>

    <form action="part2.php?campanha=cadastrodealuno&&versao=1.0" method="post">
        <label>nome do aluno:</label><br>
        <input type="text" name="nomedoaluno" required><br>

        <label>idade:<label><br>
        <input type="nuber" min="0" name="idade" required><br>

        <label>turma:<label><br>
        <input type="text" name="turma" required><br>

        <label>nota1:<label><br>
        <input type="number" min="0" step="0.01" name="nota1" required><br>

        <label>nota2:<label><br>
        <input type="number" min="0" step="0.01" name="nota2" required>

        <input type="submit" value="Enviar">

</form>

</body>
</html>