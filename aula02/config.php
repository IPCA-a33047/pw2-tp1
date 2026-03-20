<?php
// config.php
$host = 'localhost';
$user = 'root';        // substitua pelo seu usuário
$password = '';        // substitua pela sua senha
$database = 'ipca_gestao';
 
$conn = new mysqli($host, $user, $password, $database);
 
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
 
// Define o charset para UTF-8
$conn->set_charset("utf8");
?>