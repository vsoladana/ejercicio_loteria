<?php
// Opcional: amplía el tiempo de ejecución si tarda muchos intentos
set_time_limit(0);
/* Creamos las variables*/
$num_jugado = "00031"; // Como string para mantener los ceros a la izquierda
$precio_decimo = 20;
$dias_jugados = 0;
$gasto = 0;
$sorteo = "";

/* Hacemos un while, que se repita mientras el número sea distinto a la variable*/ 
while ($sorteo !== $num_jugado) {
/*
str_pad rellena con 0's a laizquierda hasta tener 5 digitos
(string) lo convierte a cadena de texto
random nos genera un número entero aleatorio entre 0 y 99999
$dias_jugados : va incrementando en +1 el contador de los dias jugados
$gasto suma el coste de cada participacion que es el gasto + el precio del decimo

*/
    $sorteo = str_pad((string) random_int(0, 99999), 5, "0", STR_PAD_LEFT);
    $dias_jugados++;
    $gasto += $precio_decimo;
}
//nos muestra los años
$anos = round($dias_jugados / 365, 2);
 /* Nos muestra la salida por echo o print*/
echo "<p>¡Ha salido el GORDO! Número: <strong>{$sorteo}</strong></p>";
echo "<p>Has gastado: <strong>{$gasto} €</strong></p>";
echo "<p>Has jugado: <strong>{$dias_jugados}</strong> días (aprox. <strong>{$anos}</strong> años)</p>";
?>