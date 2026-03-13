<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EX 8</title>
</head>


<body>
    <Style>
        
    </Style>
    <form method="get">
    Numero 1: <input type="number" name="n1"><br><br>
    Numero 2: <input type="number" name="n2"><br><br>
    Numero 3: <input type="number" name="n3"><br><br>
    <input type="submit" value="Calc">
    </form>
    <?php
    if(isset($_GET["n1"]) && isset($_GET["n2"]) && isset($_GET["n3"])){
        $n1 = $_GET["n1"];
        $n2 = $_GET["n2"];
        $n3 = $_GET["n3"];
        
        
        $soma = $n1 + $n2 + $n3;
        $media = $soma / 3;

        if($media >= 7){
            echo "A soma das notas é $soma. A media das notas é $media. Ele foi Aprovado";
        } else if ($media <6) {
            echo "A soma das notas é $soma. A media das notas é $media. Ele esta em recuperação";
        } else {
            echo "A soma das notas é $soma. A media das notas é $media. Ele foi reprovado";
        }
        // echo "A soma das notas é $soma. A media das notas é $media. ele foi Aprovado";

    }?>

</body>
</html>