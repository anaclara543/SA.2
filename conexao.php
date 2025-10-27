<?php
// ATENÇÃO: Configure estas credenciais!
$host = 'localhost';
$db   = 'estrutura_sql'; // Certifique-se que o nome no seu BD é este!
$user = 'root';              
$pass = '';                  
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Erro de Conexão com o Banco de Dados: " . $e->getMessage());
}
?>