<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Teste - Gerenciador de Tarefas</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark shadow">
        <div class="container">
            <a href="<?= BASE_URL ?>/" class="navbar-brand mb-0 h1" style="text-decoration: none; color: white;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px; vertical-align: -3px; opacity: 0.9;">
                    <path d="M9 11l3 3L22 4"/>
                    <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
                </svg>
                Gerenciador de Tarefas
            </a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm p-5 text-center">
                    <div style="font-size: 4rem; margin-bottom: 1.5rem;">🧪</div>
                    <h1 class="mb-3" style="font-weight: 800; color: #1e1b4b;">Ambiente de Teste</h1>
                    <p class="text-muted mb-4" style="font-size: 1.1rem; max-width: 500px; margin: 0 auto;">
                        Esta é a aba de teste que você solicitou. Aqui podemos validar novas funcionalidades, designs ou componentes antes de irem para a produção.
                    </p>
                    
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <a href="<?= BASE_URL ?>/" class="btn btn-primary px-4 py-2" style="font-weight: 600; border-radius: 10px;">
                            Voltar para o Início
                        </a>
                        <button class="btn btn-outline-secondary px-4 py-2" style="font-weight: 600; border-radius: 10px;" onclick="location.reload()">
                            Recarregar Página
                        </button>
                    </div>

                    <div class="mt-5 pt-4 border-top">
                        <div class="row text-start g-4">
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3" style="background: rgba(124, 58, 237, 0.05); border: 1px solid rgba(124, 58, 237, 0.1);">
                                    <h6 style="color: #6d28d9; font-weight: 700; margin-bottom: 0.5rem;">🛠️ Componentes</h6>
                                    <small class="text-muted">Todos os componentes do sistema estão prontos para uso nesta aba.</small>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3" style="background: rgba(34, 197, 94, 0.05); border: 1px solid rgba(34, 197, 94, 0.1);">
                                    <h6 style="color: #16a34a; font-weight: 700; margin-bottom: 0.5rem;">🚀 Performance</h6>
                                    <small class="text-muted">A página está otimizada para carregamento instantâneo em qualquer conexão.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4 mb-3" style="color: var(--text-muted); font-size: 0.8rem; font-weight: 400; opacity: 0.6;">
            Aba de Teste &mdash; Gerenciador de Tarefas
        </div>
    </div>

</body>
</html>
