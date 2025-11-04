<html>
<head>
<title>Calcular</title>
</head>
<body>
    <style>
    body{
        background-image: url(fondo.jpg);
        background-size: cover;
        background-repeat: no-repeat;
        
    }
</style>
</head>
<center><h4><body style"font-family:initial; sans-serif; text-aling:;"> <br><br><br><br><br>
<?php
if ($_REQUEST['radiol'] == "suma") {
$suma = $_REQUEST['valor1'] + $_REQUEST['valor2'];
echo "La suma es:". $suma;

} elseif ($_REQUEST['radiol'] == "resta") {
$resta = $_REQUEST['valor1'] - $_REQUEST['valor2'];
echo "La resta es:" . $resta;

} elseif ($_REQUEST['radiol'] == "multiplicar") {
$multiplicar = $_REQUEST['valor1'] * $_REQUEST['valor2'];
echo "La multiplicar es:" . $multiplicar;

} elseif ($_REQUEST['radiol'] == "division") {
$division = $_REQUEST['valor1'] / $_REQUEST['valor2'];
echo "La division es:" . $division;
}
?>
<br> <br>
<a href="index.html">Inicio</a>
</body>
</html>