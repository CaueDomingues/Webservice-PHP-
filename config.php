<?php
function db_connect()
{
    $host = "localhost";
    $db_name = "fatec";
    $username = "root";
    $password = "";

    try {
        $PDO = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
        $PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $PDO->exec("SET NAMES utf8");
        return $PDO;
    } catch (PDOException $e) {
        die("Erro na conexão com o banco de dados: " . $e->getMessage());
    }
}
?>
