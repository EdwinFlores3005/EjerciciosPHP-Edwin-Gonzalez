<?php
//Ejercicio 1
function generarFibonacci($n) {
    $a = 0;
    $b = 1;
    $serie = [];

    // generamos los primeros n numeros
    for ($i = 0; $i < $n; $i++) {
        $serie[] = $a; // guardamos el numero actual
        $suma = $a + $b; // siguiente numero es suma de los 2 anteriores
        $a = $b;
        $b = $suma;
    }
    return $serie;
}

// Ejercicio 2
function esPrimo($numero) {
    if ($numero <= 1) {
        return false; // menores o iguales a 1 no son primos
    }
    // probamos si tiene divisores
    for ($i = 2; $i < $numero; $i++) {
        if ($numero % $i == 0) {
            return false;
        }
    }
    return true;
}

// Ejercicio 3
function esPalindromo($texto) {
    // quitamos espacios y pasamos a minuscula
    $texto = strtolower(str_replace(' ', '', $texto));
    // si el texto al reves es igual entonces es palindromo
    if ($texto == strrev($texto)) {
        return true;
    } else {
        return false;
    }
}
?>

<html>
<body>

<h2>Serie Fibonacci</h2>
<form method="post">
    Cuántos numeros? <input name="n">
    <input type="submit" value="Generar">
</form>

<?php
if (isset($_POST['n'])) {
    $n = $_POST['n'];
    $resultado = generarFibonacci($n);
    echo "Fibonacci: ";
    foreach ($resultado as $num) {
        echo $num . " ";
    }
}
?>

<hr>

<h2>Numero Primo</h2>
<form method="post">
    Escribe un numero 
    <input name="numero">
    <input type="submit" value="Verificar">
</form>

<?php
if (isset($_POST['numero'])) {
    $numero = $_POST['numero'];
    if (esPrimo($numero)) {
        echo $numero . " es primo";
    } else {
        echo $numero . " no es primo";
    }
}
?>

<hr>

<h2>Palindromo</h2>
<form method="post">
    escribe texto <input name="texto">
    <input type="submit" value="revisar">
</form>

<?php
if (isset($_POST['texto'])) {
    $texto = $_POST['texto'];
    if (esPalindromo($texto)) {
        echo $texto . " es palindromo";
    } else {
        echo $texto . " no es palindromo";
    }
}
?>

</body>
</html>