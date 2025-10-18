<?php
    // Punto 1
    $nombre = "Andre";
    $edad = 21;

    echo"Hola, mi nombre es: ".$nombre." y tengo ".$edad." años<br><hr>";
    // Punto 2
    $num1 = 3;
    $num2 = 5;
    $sum = $num1 + $num2;
    $res = $num2 - $num1;
    $mult = $num1 * $num2;
    $div = $num1 / $num2;
    echo"Numeros de la operacion:<br> Numero 1: ".$num1."<br> Numero 2: ".$num2."<br>";
    echo "<br>";
    echo"Los resultados de las operaciones son: <br>";
    echo"Suma: ".$sum."<br>";
    echo"Resta: ".$res."<br>";
    echo"Multiplicacion: ".$mult."<br>";
    echo"Division: ".$div."<br><hr>"; 

    // Punto 3
    $radio = 5;
    $areaCirculo = M_PI * ($radio**2);
    echo "El area del circulo es: ".$areaCirculo."<hr>";

    // Punto 4
    echo"<strong>";
    echo"Andre Villegas";
    echo"</strong><hr>";

    // Punto 5
    $nota1 = 10;
    $nota2 = 5;
    $nota3 = 7.5;
    $prom = ($nota1 + $nota2 + $nota3)/3;
    if ($prom >= 9){
        echo"Aprobado con distincion";
    } else if ($prom >= 6 || $prom < 9){
        echo"Aprobado";
    } else {
        echo"Reprobado";
    }
    echo"<hr>";

    // Punto 6
    for ($i = 0; $i < 5; $i++) {
        for ($j = 0; $j < 5; $j++) {
            echo"*";
        } 
        echo"<br>";   
    }
    echo"<hr>";

    // Punto 7
    $fraseEjemplo = "Adenosintrifosfato";
    $arregloFrase = str_split($fraseEjemplo);
    $contadorVocales = 0;
    for ($i = 0; $i < count($arregloFrase); $i++){
        switch ($arregloFrase[$i]){
            case ($arregloFrase[$i] == "a" || $arregloFrase[$i] == "A"):
                $contadorVocales++;
                break;
            case ($arregloFrase[$i] == "e"|| $arregloFrase[$i] == "E"):
                $contadorVocales++;
                break;
            case ($arregloFrase[$i] == "i"|| $arregloFrase[$i] == "I"):
                $contadorVocales++;
                break;
            case ($arregloFrase[$i] == "o"|| $arregloFrase[$i] == "O"):
                $contadorVocales++;
                break;
            case ($arregloFrase[$i] == "u"|| $arregloFrase[$i] == "U"):
                $contadorVocales++;
                break;
            default:
                echo "";
                break;
        }
    }
    echo"La cantidad total de vocales en la frase es: ".$contadorVocales."<hr>";

    // Punto 8
    $inventario = array(
        "Manzanas" => 10,
        "Naranjas" => 5,
        "Platanos" => 8,
        "Peras" => 12,
        "Zanahorias" => 15,
        "Lechugas" => 4,
        "Patillas" => 3
    );

    foreach ($inventario as $item => $cantidad){
        if ($cantidad < 10){
            echo"ALERTA: Stock bajo de ".$item." - Cantidad: ".$cantidad."<br>";
        }
    }
    echo"<hr>";

    // Punto 9
    $numInicial = 0;
    $numSiguiente = 1;
    for ($i = 0; $i < 10; $i++){
        echo $numInicial." ";
        $temp = $numInicial;
        $numInicial = $numSiguiente;
        $numSiguiente = $temp + $numSiguiente;
    }
    echo"<hr>";

    // Punto 10
    $cont = 0;
    while (true) {
        echo "7 x ".$cont." = ".(7 * $cont)."<br>";
        if ($cont == 10) {
            break;
        }
        $cont++;
    }
?>