<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Gerenciador de Tarefas - Organize suas tarefas de forma simples e elegante">
    <title>Gerenciador de Tarefas</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark shadow">
        <div class="container">
            <span class="navbar-brand mb-0 h1">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px; vertical-align: -3px; opacity: 0.9;">
                    <path d="M9 11l3 3L22 4"/>
                    <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
                </svg>
                Gerenciador de Tarefas
            </span>
        </div>
    </nav>

    <div class="container mt-5">

        <!-- Adicionar tarefa -->
        <div class="card shadow-sm p-4 mb-4">
            <form action="<?= BASE_URL ?>/adicionar" method="POST" class="d-flex gap-2" id="form-adicionar">
                <input 
                    type="text" 
                    name="titulo" 
                    class="form-control" 
                    placeholder=" O que você precisa fazer?" 
                    required
                    autocomplete="off"
                    id="input-titulo"
                >
                <button class="btn btn-primary" type="submit" id="btn-adicionar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" style="margin-right: 4px; vertical-align: -2px;">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    Adicionar
                </button>
            </form>

            <!-- Stats Cards -->
            <div class="row text-center mb-2 mt-4">
                <div class="col">
                    <div class="card shadow-sm p-3">
                        <h5> Total</h5>
                        <h3><?= $total ?></h3>
                    </div>
                </div>

                <div class="col">
                    <div class="card shadow-sm p-3">
                        <h5> Pendentes</h5>
                        <h3><?= $pendentes ?></h3>
                    </div>
                </div>

                <div class="col">
                    <div class="card shadow-sm p-3">
                        <h5> Concluídas</h5>
                        <h3><?= $concluidas ?></h3>
                    </div>
                </div>
            </div>

            <!-- Progress Bar -->
            <?php if ($total > 0): ?>
            <div class="progress-bar-container" title="<?= round(($concluidas / $total) * 100) ?>% concluído">
                <div class="progress-bar-fill" style="width: <?= round(($concluidas / $total) * 100) ?>%"></div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Filtros -->
        <div class="mb-3 d-flex gap-2 flex-wrap">
            <a href="<?= BASE_URL ?>/" class="btn btn-secondary btn-sm <?= !isset($_GET['filtro']) ? 'active' : '' ?>" id="filtro-todas">
                 Todas
            </a>
            <a href="<?= BASE_URL ?>/?filtro=pendentes" class="btn btn-secondary btn-sm <?= ($_GET['filtro'] ?? '') === 'pendentes' ? 'active' : '' ?>" id="filtro-pendentes">
                 Pendentes
            </a>
            <a href="<?= BASE_URL ?>/?filtro=concluidas" class="btn btn-secondary btn-sm <?= ($_GET['filtro'] ?? '') === 'concluidas' ? 'active' : '' ?>" id="filtro-concluidas">
                 Concluídas
            </a>
        </div>

        <!-- Lista de tarefas -->
        <div class="card shadow-sm">
            <ul class="list-group list-group-flush">

                <?php if (empty($tarefas)): ?>
                    <li class="list-group-item text-center" style="padding: 3rem 1.5rem !important; border: none !important;">
                        <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">
                            <?php if (($_GET['filtro'] ?? '') === 'concluidas'): ?>
                                
                            <?php elseif (($_GET['filtro'] ?? '') === 'pendentes'): ?>
                                
                            <?php else: ?>
                                
                            <?php endif; ?>
                        </div>
                        <span style="color: var(--text-muted); font-weight: 500;">
                            <?php if (($_GET['filtro'] ?? '') === 'concluidas'): ?>
                                Nenhuma tarefa concluída ainda
                            <?php elseif (($_GET['filtro'] ?? '') === 'pendentes'): ?>
                                Tudo em dia! Nenhuma tarefa pendente
                            <?php else: ?>
                                Nenhuma tarefa ainda. Que tal adicionar uma?
                            <?php endif; ?>
                        </span>
                    </li>
                <?php endif; ?>

                <?php foreach ($tarefas as $tarefa): ?>

                <li class="list-group-item d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3" style="flex: 1; min-width: 0;">
                        <a href="<?= BASE_URL ?>/toggle/<?= $tarefa['id'] ?>" style="text-decoration: none; flex-shrink: 0;" title="<?= $tarefa['concluida'] ? 'Marcar como pendente' : 'Marcar como concluída' ?>">
                            <?php if ($tarefa['concluida'] == 1): ?>
                                <div style="width: 24px; height: 24px; border-radius: 8px; background: linear-gradient(135deg, var(--success), #16a34a); display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(34, 197, 94, 0.3); transition: transform 0.2s;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                </div>
                            <?php else: ?>
                                <div style="width: 24px; height: 24px; border-radius: 8px; border: 2px solid rgba(124, 58, 237, 0.35); transition: all 0.2s; display: flex; align-items: center; justify-content: center;" 
                                     onmouseover="this.style.borderColor='rgba(124, 58, 237, 0.8)'; this.style.boxShadow='0 0 0 3px rgba(124, 58, 237, 0.15)'"
                                     onmouseout="this.style.borderColor='rgba(124, 58, 237, 0.35)'; this.style.boxShadow='none'">
                                </div>
                            <?php endif; ?>
                        </a>

                        <?php if ($tarefa['concluida'] == 1): ?>
                            <span class="text-decoration-line-through text-muted" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?= htmlspecialchars($tarefa['titulo']) ?>
                            </span>
                        <?php else: ?>
                            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 500;">
                                <?= htmlspecialchars($tarefa['titulo']) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-1" style="flex-shrink: 0; margin-left: 0.75rem;">
                        <a href="<?= BASE_URL ?>/editar/<?= $tarefa['id'] ?>" class="btn btn-primary btn-sm" title="Editar" id="btn-editar-<?= $tarefa['id'] ?>">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </a>

                        <a href="<?= BASE_URL ?>/remover/<?= $tarefa['id'] ?>" class="btn btn-danger btn-sm" title="Remover" id="btn-remover-<?= $tarefa['id'] ?>">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                                <line x1="10" y1="11" x2="10" y2="17"/>
                                <line x1="14" y1="11" x2="14" y2="17"/>
                            </svg>
                        </a>
                    </div>

                </li>

                <?php endforeach; ?>

            </ul>
        </div>

        <!-- Footer -->
        <div class="text-center mt-4 mb-3" style="color: var(--text-muted); font-size: 0.8rem; font-weight: 400; opacity: 0.6;">
            Gerenciador de Tarefas &mdash; Feito com 💜 em PHP
        </div>

    </div>

    <script>
        // Auto-focus input on load
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('input-titulo');
            if (input) input.focus();
        });

        // Keyboard shortcut: Ctrl+Enter to submit
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                const form = document.getElementById('form-adicionar');
                if (form) form.submit();
            }
        });

        // Active filter button styling
        document.querySelectorAll('.btn-secondary.active').forEach(btn => {
            btn.style.background = 'rgba(124, 58, 237, 0.2)';
            btn.style.borderColor = 'rgba(124, 58, 237, 0.4)';
            btn.style.color = '#c084fc';
        });
    </script>

</body>
</html>