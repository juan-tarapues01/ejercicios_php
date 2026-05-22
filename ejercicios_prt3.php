echo "Ejercicios de PHP - Parte 3" . "<br>" . "<br>" ;

/*Variables y operaciones básicas*/
<?php
//eje_1 Calcular el perímetro de un rectángulo.  
$largo = 4;
$ancho = 2;

$perimetro = 2 * ($largo + $ancho);

echo "El perímetro del rectángulo es: " . $perimetro . "<br>";
?>

<?php
//eje_2 calcular el promedio de 4 números
$num1 = 3;
$num2 = 4;
$num3 = 2;
$num4 = 5;

$promedio = ($num1 + $num2 + $num3 + $num4) / 4;

echo "El promedio es: " . $promedio . "<br>" ;
?>

<?php
//eje_3 Convertir kilómetros a metros
$km = 5;
$metros = $km * 1000;
echo "Metros: " . $metros . "<br>" ;
?>

<?php
//eje_4 Calcular el IVA(19%) de un producto
$precio = 100000;

$iva= $precio * 0.19;
$total = $precio + $iva;
echo "IVA:" . $iva . "<br>";
echo "Total: " . $total . "<br>" ;
?>

<?php
//eje_5 Elevar un número a la cuarta potencia
$numero = 6;
$resultado = $numero**4;
echo "Resultado: " . $resultado . "<br>";
?>

/*Condicionales */
<?php
//eje_6 Verificar si un número es multiplo de 2
$numero = 8;

if ($numero % 2 == 0) {
    echo "Es múltiplo de 2";
} else {
    echo "No es múltiplo de 2". "<br>" . "<br>" ;
}
?>

<?php
//eje_7 Determinar si un número es mayor a 100
$numero = 200;

if ($numero > 100) {
    echo "El número es mayor a 100";
} else {
    echo "El número no es mayor a 100";
}
?>

<?php
//eje_8 Validar si una persona puede votar (>=18)
$edad = 17;

if ($edad >= 18) {
    echo "Puede votar";
} else {
    echo "No puede votar";
}
?>

<?php
//eje_9 Comparar tres números y mostrar el menor
$num1 = 8;
$num2 = 3;
$num3 = 5;

if ($num1 < $num2 and $num1 < $num3) {
    echo "El menor es: " . $num1;
} elseif ($num2 < $num1 and $num2 < $num3) {
    echo "El menor es: " . $num2;
} else {
    echo "El menor es: " . $num3;
}
?>

<?php
//eje_10 Verificar si un número es divisible entre 4
$numero = 20;

if ($numero % 4 == 0) {
    echo "Es divisible entre 4";
} else {
    echo "No es divisible entre 4";
}
?>

/*Bucles for*/
<?php
//eje_11 Mostrar números del 5 al 50 de 5 en 5. 
for ($i = 5; $i <= 50; $i += 5) {
    echo $i . "<br>";
}
?>

<?php
//eje_12 Generar tabla de multiplicar del 5
for ($i = 1; $i <= 10; $i++) {
    echo "5 x " . $i . " = " . (5 * $i) . "<br>";
}
?>

<?php
//eje_13 Sumar los números pares del 1 al 50
$suma = 0;

for ($i = 1; $i <= 50; $i++) {
    if ($i % 2 == 0) {
        $suma += $i;
    }
}

echo "La suma es: " . $suma;
?>

<?php
//eje_14 Mostrar los cuadrados de los números del 1 al 10
for ($i = 1; $i <= 10; $i++) {
    echo $i . "² = " . ($i * $i) . "<br>";
}
?>

<?php
//eje_15 Contar cuántos números son múltiplos de 3 entre 1 y 100
$contador = 0;

for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 == 0) {
        $contador++;
    }
}

echo "Cantidad de múltiplos de 3: " . $contador;
?>


/*Bucles while*/
<?php
//eje_16 Mostrar números del 10 al 1 
$i = 10;

while ($i >= 1) {
    echo $i . "<br>";
    $i--;
}
?>

<?php
//eje_17 Sumar números hasta llegar a 50
$suma=0;
$i=1;

while ($suma <50) {
    $suma += $i;
    $i++;
}
echo "La suma final es: " . $suma;
?>

<?php
//eje_18 Pedir números hasta ingresar uno negativo
$numero = 1;

while ($numero >= 0) {
    $numero = readline("Ingrese un número: ");
}

echo "Ingresaste un número negativo";
?>

<?php
//eje_19 Contar números ingresados por el usuario
$contador = 0;
$numero = 0;

while ($numero != -1) {
    $numero = readline("Ingrese un número (-1 para salir): ");
    $contador++;
}

echo "Cantidad de números ingresados: " . ($contador - 1);
?>

<?php
//eje_20 Mostrar números múltiplos de 4 hasta 100
$i = 4;
while ($i <= 100) {
    echo $i . "<br>";
    $i += 4;
}
?>