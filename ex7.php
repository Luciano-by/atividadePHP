<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EX 7</title>
</head>


<body>
    <Style>
        
    </Style>
    <form method="get">
    Numero 1: <input type="number" name="n1"><br><br>
    Numero 2: <input type="number" name="n2"><br><br>
    <input type="submit" value="Calc">
    </form>
    <?php
    if(isset($_GET["n1"]) && isset($_GET["n2"])){
        $n1 = $_GET["n1"];
        $n2 = $_GET["n2"];
        $soma = $n1 + $n2;
        $media = $soma / 2;

        echo "$media é a media";
    }?>

</body>
</html>