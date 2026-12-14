<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ada Lovelace</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3eff8;
            color: #333;
            margin: 0;
            line-height: 1.7;
        }

        header {
            background-color: #49366b;
            color: white;
            text-align: center;
            padding: 30px;
        }

        main {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }

        section {
            background-color: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 12px #00000018;
            border-left: 6px solid #9275b8;
        }

        h2 {
            color: #674b91;
            border-bottom: 2px solid #e2d6f0;
            padding-bottom: 10px;
        }

        p {
            font-size: 17px;
        }

        img {
            display: block;
            max-width: 100%;
            height: auto;
            margin: 20px auto;
            border-radius: 12px;
        }

        footer {
            background-color: #49366b;
            color: white;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body>

<header>
    <h1>Ada Lovelace, la primera programadora</h1>
    <p>Su historia y su contribución a la informática</p>
</header>

<main>

<?php

function codeWeek(){

    echo "<section>";
    echo "<h2>1.Quién era?</h2>";

    echo "<div class='contenido'>";
    echo "<p>
    Ada Lovelace (1815-1852) fue una matemática y escritora británica, reconocida como la primera programadora de la historia";

    echo '<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS5BG9AL4F_GDKRGJsYtZd_5HmoChk9hRFA1Vtjy3MtMw&s=10" alt="Ada Lovelace">';

    echo "</div>";
    echo "</section>";


    echo "<section>";
    echo "<h2>2. Con quién trabajaba?</h2>";

    echo "<p>
    Ada Lovelace trabajó principalmente con el matemático e inventor Charles Babbage,
    conocido como el «padre de los ordenadores»
    </p>";

    echo "</section>";


    echo "<section>";
    echo "<h2>3.En qué trabajaban?</h2>";

    echo "<p>
    Ada y Charles trabajaron juntos en el desarrollo conceptual y la programación de la Máquina Analítica,
    que es considerada el primer diseño de un ordenador de propósito general de la historia.
    </p>";

    echo '<img src="https://imagenes.elpais.com/resizer/v2/YZOMQS22RJHBZOXEQ47JWPP2VM.jpg?auth=2fad2afbefbb06bd55056738960672fa1abcf73fbed648a672f9ef7ef24ab082&width=1960&height=1470&smart=true" alt="Máquina Analítica">';

    echo "</section>";


    echo "<section>";
    echo "<h2>4.Qué inventó y por qué su invento es tan importante para nosotros</h2>";

    echo "<p>
    Ada Lovelace escribió un algoritmo destinado a la Máquina Analítica
    para calcular números de Bernoulli y es importante porque demostró que una máquina podía
    ejecutar una serie de instrucciones y no limitarse a hacer
    una única operación matemática
    </p>";
    echo '<img src="https://ingenierosinformaticarioja.com/files/mujerTIC/ada_machine.jpg alt = "Invención de Ada Lovelace">';
    echo "</section>";

}

codeWeek();

?>

</main>

<footer>
    <p>Trabajo sobre Ada Lovelace</p>
</footer>

</body>
</html>