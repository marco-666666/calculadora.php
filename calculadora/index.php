<?php

require_once "calculadora.php";

$expresion = "";
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["numero"])) {

        $expresion = $_POST["expresion"] . $_POST["numero"];

    } elseif (isset($_POST["operador"])) {

        $expresion = $_POST["expresion"] . $_POST["operador"];

    } elseif (isset($_POST["igual"])) {

        $expresion = $_POST["expresion"];

        $resultado = calcular($expresion);

    } elseif (isset($_POST["borrar"])) {

        $expresion = "";
        $resultado = "";
    }
}

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Calculadora PHP</title>

    <!-- Conexión con CSS -->
    <link rel="stylesheet" href="estilo.css">

</head>

<body>

<div class="calculadora">

    <form method="POST">

        <?php
        $pantalla = $resultado !== ""
            ? $resultado
            : $expresion;
        ?>

        <input
            type="text"
            class="pantalla"
            value="<?php echo htmlspecialchars($pantalla); ?>"
            readonly
        >

        <input
            type="hidden"
            name="expresion"
            value="<?php echo htmlspecialchars($expresion); ?>"
        >

        <div class="botones">

            <!-- Borrar -->

            <button
                type="submit"
                name="borrar"
                class="borrar">
                C
            </button>

            <!-- Operadores -->

            <button
                type="submit"
                name="operador"
                value="/"
                class="operador">
                ÷
            </button>

            <button
                type="submit"
                name="operador"
                value="*"
                class="operador">
                ×
            </button>

            <button
                type="submit"
                name="operador"
                value="-"
                class="operador">
                −
            </button>


            <!-- 7 8 9 + -->

            <button
                type="submit"
                name="numero"
                value="7"
                class="numero">
                7
            </button>

            <button
                type="submit"
                name="numero"
                value="8"
                class="numero">
                8
            </button>

            <button
                type="submit"
                name="numero"
                value="9"
                class="numero">
                9
            </button>

            <button
                type="submit"
                name="operador"
                value="+"
                class="operador">
                +
            </button>


            <!-- 4 5 6 -->

            <button
                type="submit"
                name="numero"
                value="4"
                class="numero">
                4
            </button>

            <button
                type="submit"
                name="numero"
                value="5"
                class="numero">
                5
            </button>

            <button
                type="submit"
                name="numero"
                value="6"
                class="numero">
                6
            </button>

            <button
                type="submit"
                name="numero"
                value="."
                class="numero">
                .
            </button>


            <!-- 1 2 3 -->

            <button
                type="submit"
                name="numero"
                value="1"
                class="numero">
                1
            </button>

            <button
                type="submit"
                name="numero"
                value="2"
                class="numero">
                2
            </button>

            <button
                type="submit"
                name="numero"
                value="3"
                class="numero">
                3
            </button>


            <!-- Igual y 0 -->

            <button
                type="submit"
                name="igual"
                class="igual">
                =
            </button>

            <button
                type="submit"
                name="numero"
                value="0"
                class="numero">
                0
            </button>

        </div>

    </form>

</div>

</body>

</html>
