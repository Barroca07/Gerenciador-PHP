<?php

function conectar() {
    $pdo = new PDO('sqlite:tarefas.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}