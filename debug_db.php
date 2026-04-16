<?php
require 'database.php';
$conn = conectar();
$stmt = $conn->query("SELECT * FROM tarefas");
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "TASKS IN DB:\n";
print_r($tarefas);
