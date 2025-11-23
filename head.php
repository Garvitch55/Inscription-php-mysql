<?php

/** 
 * Génere l'entète de la page avec un titre personalisé 
 * @param $title
 * @return void
 */

function head_with_title($title = "PhpExo1")
{
?>
    <!DOCTYPE html>
    <html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <base href="http://localhost:8080/phpexo1/">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
        <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <!-- on va linker notre css qui se trouve dans poublic/build  -->
        <!-- LE HTML NE SAIT PAS LIRE LE SASS DONC TOUJOURS LINKER LE CSS -->
        <link rel="stylesheet" href="public/build/style.css">
        <title><?= $title ?></title>
    </head>

    <body class="justify-content-center  align-items-center">
    <?php
}

    ?>