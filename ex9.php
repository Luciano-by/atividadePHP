<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EX 9</title>
</head>


<body>
    <Style>
        
    </Style>
    <form method="get">
    Temperatura em Celsius: <input type="number" name="n1"><br><br>
    <input type="submit" value="Calc">
    </form>
    <?php
    if(isset($_GET["n1"])){
        $n1 = $_GET["n1"];
        $tempF = ($n1 * 9/5) + 32;
        echo "A temperatura de C para F é $tempF";

    }?>

</body>
</html>