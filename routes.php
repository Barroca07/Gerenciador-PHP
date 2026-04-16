<?php
require_once 'database.php';

function index() {
    $filtro = $_GET['filtro'] ?? null;

    $conn = conectar();

    if ($filtro == "pendentes") {
        $stmt = $conn->query("SELECT * FROM tarefas WHERE concluida = 0");
    } elseif ($filtro == "concluidas") {
        $stmt = $conn->query("SELECT * FROM tarefas WHERE concluida = 1");
    } else {
        $stmt = $conn->query("SELECT * FROM tarefas");
    }

    $tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total = $conn->query("SELECT COUNT(*) FROM tarefas")->fetchColumn();
    $pendentes = $conn->query("SELECT COUNT(*) FROM tarefas WHERE concluida = 0")->fetchColumn();
    $concluidas = $conn->query("SELECT COUNT(*) FROM tarefas WHERE concluida = 1")->fetchColumn();

    require __DIR__ . '/views/index.php';
}

function adicionar() {
    $titulo = $_POST['titulo'];

    $conn = conectar();

    $stmt = $conn->prepare("INSERT INTO tarefas (titulo, concluida) VALUES (?, 0)");
    $stmt->execute([$titulo]);

    header("Location: " . BASE_URL . "/");
    exit;
}

function toggle($id) {
    $conn = conectar();

    $stmt = $conn->prepare("SELECT concluida FROM tarefas WHERE id = ?");
    $stmt->execute([$id]);
    $tarefa = $stmt->fetch();

    $novo_status = ($tarefa['concluida'] == 1) ? 0 : 1;

    $stmt = $conn->prepare("UPDATE tarefas SET concluida = ? WHERE id = ?");
    $stmt->execute([$novo_status, $id]);

    header("Location: " . BASE_URL . "/");
    exit;
}

function remover($id) {
    $conn = conectar();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $conn->prepare("DELETE FROM tarefas WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: " . BASE_URL . "/");
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM tarefas WHERE id = ?");
    $stmt->execute([$id]);
    $tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tarefa) {
        header("Location: " . BASE_URL . "/");
        exit;
    }

    require 'views/excluir.php';
}


function editar($id) {
    $conn = conectar();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titulo = $_POST['titulo'];

        $stmt = $conn->prepare("UPDATE tarefas SET titulo = ? WHERE id = ?");
        $stmt->execute([$titulo, $id]);

        header("Location: " . BASE_URL . "/");
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM tarefas WHERE id = ?");
    $stmt->execute([$id]);
    $tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tarefa) {
        header("Location: " . BASE_URL . "/");
        exit;
    }

    require 'views/editar.php';
}

function teste() {
    require 'views/teste.php';
}
