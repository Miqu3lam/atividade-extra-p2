<?php
$host = 'db';
$db   = 'users_db';
$user = 'user';
$pass = 'userpass';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Falha na conexão: " . $conn->connect_error);
}
?>
