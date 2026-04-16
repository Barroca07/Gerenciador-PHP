<?php

$conn = new PDO('sqlite:tarefas.db');

$conn->exec("
    CREATE TABLE IF NOT EXISTS tarefas (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titulo TEXT NOT NULL,
        concluida INTEGER DEFAULT 0
    )
");

echo "Tabela criada com sucesso!";