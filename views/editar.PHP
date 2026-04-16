<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarefa - Gerenciador de Tarefas</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
</head>
<body class="bg-light">

    <div class="edit-page">
        <div class="edit-container">
            <div class="edit-card">

                <h2>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="url(#editGradient)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 6px; vertical-align: -3px;">
                        <defs>
                            <linearGradient id="editGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#f4f4f5"/>
                                <stop offset="100%" style="stop-color:#c084fc"/>
                            </linearGradient>
                        </defs>
                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Editar Tarefa
                </h2>

                <form method="POST">
                    <input 
                        type="text" 
                        name="titulo" 
                        value="<?= htmlspecialchars($tarefa['titulo']) ?>" 
                        required
                        autocomplete="off"
                        autofocus
                        id="input-editar-titulo"
                        placeholder="Nome da tarefa"
                    >
                    <button type="submit" id="btn-salvar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 6px; vertical-align: -2px;">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Salvar Alterações
                    </button>
                </form>

                <a href="<?= BASE_URL ?>/" class="back-link" id="link-voltar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"/>
                        <polyline points="12 19 5 12 12 5"/>
                    </svg>
                    Voltar para tarefas
                </a>

            </div>
        </div>
    </div>

</body>
</html>