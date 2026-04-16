<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Tarefa - Gerenciador de Tarefas</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
</head>
<body class="bg-light">

    <div class="edit-page">
        <div class="edit-container">
            <div class="edit-card border-danger">

                <h2 class="text-danger">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 6px; vertical-align: -3px;">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                        <line x1="10" y1="11" x2="10" y2="17"/>
                        <line x1="14" y1="11" x2="14" y2="17"/>
                    </svg>
                    Excluir Tarefa
                </h2>

                <p class="mb-4 text-muted">Você tem certeza que deseja excluir esta tarefa? Esta ação não pode ser desfeita.</p>

                <div class="task-preview mb-4 p-3 rounded-3 bg-white border">
                    <span style="font-weight: 600; color: #1e1b4b;"><?= htmlspecialchars($tarefa['titulo']) ?></span>
                </div>

                <form method="POST">
                    <button type="submit" class="btn btn-danger w-100 py-3 mb-3" style="font-weight: 700; border-radius: 12px; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);">
                        Confirmar Exclusão
                    </button>
                </form>

                <a href="<?= BASE_URL ?>/" class="back-link text-center d-block" id="link-voltar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"/>
                        <polyline points="12 19 5 12 12 5"/>
                    </svg>
                    Cancelar e voltar
                </a>

            </div>
        </div>
    </div>

</body>
</html>
