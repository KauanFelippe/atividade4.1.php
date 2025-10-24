<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nomedoaluno"];
        $idade = $_POST["idade"];
        $turma = $_POST["turma"];
        $nota1 = $_POST["nota1"];
        $nota2 = $_POST["nota2"];
        $somatoria = ($nota1 + $nota2)/2;



        echo "<h3>Rsulatado (POST)</h3>";
        echo "nome do aluno: $nomedoaluno <br>";
        echo "idade: $idade <br>";
        echo "turma: $turma <br>";
        echo "nota1: $nota1 <br>";
        echo "nota2: $nota2 <br>";
        echo "Total de pts: $somatoria <br>";
    
        if ($somatoria >=6) {
            echo "Prabens, você passou <br><br>";
        }
        if ($somatoria <6) {
            echo "Infelizmente você está reprovado  <br><br>";
        }

    }

    if (isset($_GET['campanha'])&&isset($_GET['versao'])) {
        $campanha = $_GET['campanha'];
        $versao = $_GET['versao'];

        echo "campanha: $campanha <br>";
        echo "versao: $versao <br>";
    }
    
        
    
    ?>
</body>
</html>