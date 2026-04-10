<?php
$host = 'localhost';
$dbname = 'englishexplorer';  // TEM QUE SER EXATAMENTE IGUAL AO NOME DO SEU BANCO
$username = 'root'; // No XAMPP geralmente é 'root'
$password = ''; // No XAMPP geralmente é vazio

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage();
}
?>