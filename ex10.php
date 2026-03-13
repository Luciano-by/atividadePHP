<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EX 10s</title>
</head>


<body>
    <Style>
        
    </Style>
    <form method="get">
    Idade: <input type="number" name="n1"><br><br>
    <input type="submit" value="Calc">
    </form>
    <?php
    if(isset($_GET["n1"])){
        $n1 = $_GET["n1"];
        $anoAtual = 2026;
        $anoIdade = $anoAtual - $n1;
        echo "Iade é $anoIdade";

    }?>

</body>
</html>