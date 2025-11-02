<?php

function conectarDB(): mysqli
{
    $usuario = "root";
    $password = "root";
    $hostName = "localhost";
    $dbName = "supermercado";
    $db = mysqli_connect($hostName, $usuario, $password, $dbName);

    if (!$db) {
        echo "Error al tratar de conectar a la base de datos";
        exit;
    }

    return $db;
}
