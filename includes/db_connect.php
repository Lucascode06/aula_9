<?php

$SERVERNAME = "localhost";
$USERNAME = "root";
$PASSWORD = "root";
$DBNAME = "banco_hash";

try {
    $con = new PDO("mysql:host=$SERVERNAME;dbname=$DBNAME",
     $USERNAME, $PASSWORD);
    
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "conexão falhou: " . $e->getMessage();
}
