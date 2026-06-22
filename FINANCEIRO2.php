<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financeiro Alexandre</title>
    
    <!-- Configuração do Aplicativo (Forçando Novo Ícone Neon) -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Financeiro">
    
    <!-- Ícones Diretos de Alta Resolução (Evita o ícone padrão do Google) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='22' fill='%230b0f19'/><text x='50%25' y='68%25' font-family='sans-serif' font-weight='bold' font-size='56' fill='%2300ff87' text-anchor='middle' style='filter: drop-shadow(0px 0px 6px %2300ff87);'>$</text></svg>">
    <link rel="apple-touch-icon" href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='22' fill='%230b0f19'/><text x='50%25' y='68%25' font-family='sans-serif' font-weight='bold' font-size='56' fill='%2300ff87' text-anchor='middle' style='filter: drop-shadow(0px 0px 6px %2300ff87);'>$</text></svg>">
    
    <!-- Manifesto Otimizado v4 (Garante Ícone Neon no Atalho da Tela Inicial) -->
    <link rel="manifest" href="data:application/json;base64,ewogICJuYW1lIjogIkZpbmFuY2Vpcm8gQWxleGFuZHJlIiwKICAic2hvcnRfbmFtZSI6ICJGaW5hbmNlaXJvIiwKICAic3RhcnRvdXJsIjogIi4vIiwKICAic3RhcnRfdXJsIjogIi4vIiwKICAiZGlzcGxheSI6ICJzdGFuZGFsb25lIiwKICAiYmFja2dyb3VuZF9jb2xvciI6ICIjMGIwZjE5IiwKICAidGhlbWVfY29sb3IiOiAiIzBiMGYxOSIsCiAgImljb25zIjogWwogICAgewogICAgICAic3JjIjogImRhdGE6aW1hZ2Uvc3ZnK3htbDt1dGY4LDxzdmcgeG1sbnM9J2h0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnJyB2aWV3Qm94PScwIDAgMTAwIDEwMCc+PHJlY3Qgd2lkdGg9Jz1wMCcgaGVpZ2h0PScxMDAnIHJ4PScyMicgZmlsbD0nJTIzMGIwZjE5Jy8+PHRleHQgeD0nNTAlJyB5PSc2OCUnIGZvbnQtZmFtaWx5PSdzYW5zLXNlcmlmJyBmb250LXdlaWdodD0nYm9sZCcgZm9udC1zaXplPSc1NicgZmlsbD0nJTIzMDBmZjg3JyB0ZXh0LWFuY2hvcj0nbWlkZGxlJyBzdHlsZT0nZmlsdGVyOiBkcm9wLXNoYWRvdygwcHggMHB4IDZweCBfMDAwZmY4Nyk7Jz4kPC90ZXh0Pjwvc3ZnPiIsCiAgICAgICJzaXplcyI6ICI1MTJ4NTEyIiwKICAgICAgInR5cGUiOiAiaW1hZ2Uvc3ZnK3htbCIsCiAgICAgICJwdXJwb3NlIjogImFueSBtYXNrYWJsZSIKICAgIH0KICBdCn0=">

    <!-- Chart.js para os gráficos neon -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --bg-color: #0b0f19;
            --card-bg: #141b2d;
            --text-color: #e2e8f0;
            --text-muted: #94a3b8;
            --border-color: #232d45;
            
            /* Cores Neon */
            --neon-green: #00ff87;
            --neon-blue: #00e5ff;
            --neon-yellow: #ffdf00;
            --neon-red: #ff3860;
            --neon-purple: #9d4edd;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        header {
            margin-bottom: 25px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            position: relative;
        }

        @media (min-width: 768px) {
            header {
                flex-direction: row;
                justify-content: space-between;
                text-align: left;
            }
        }

        header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 0 0 10px rgba(0, 229, 255, 0.3);
        }

        header h1 span {
            color: var(--neon-blue);
        }

        .header-controls {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn-settings {
            background: none;
            border: none;
            font-size: 1.8rem;
            cursor: pointer;
            color: var(--text-muted);
            transition: color 0.3s, transform 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-settings:hover {
            color: var(--neon-blue);
            transform: rotate(45deg);
        }

        .filter-container {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 8px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 0 15px rgba(0, 235, 255, 0.1);
        }

        .filter-container label {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 600;
        }

        /* Grid de Cards Superiores */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 20px;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .card.quinzena-1 {
            border: 1px solid rgba(0, 255, 135, 0.2);
            box-shadow: 0 4px 20px rgba(0, 255, 135, 0.05);
        }
        .card.quinzena-1:hover { box-shadow: 0 0 15px rgba(0, 255, 135, 0.25); }
        .card.quinzena-1 h3 { color: var(--neon-green); }

        .card.quinzena-2 {
            border: 1px solid rgba(0, 235, 255, 0.2);
            box-shadow: 0 4px 20px rgba(0, 235, 255, 0.05);
        }
        .card.quinzena-2:hover { box-shadow: 0 0 15px rgba(0, 235, 255, 0.25); }
        .card.quinzena-2 h3 { color: var(--neon-blue); }

        .card.total-receitas {
            border: 1px solid rgba(255, 223, 0, 0.2);
            box-shadow: 0 4px 20px rgba(255, 223, 0, 0.05);
        }
        .card.total-receitas:hover { box-shadow: 0 0 15px rgba(255, 223, 0, 0.25); }
        .card.total-receitas h3 { color: var(--neon-yellow); }

        .card.mini-indicator {
            padding: 15px 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .card.indicator-pagas { border: 1px solid rgba(0, 255, 135, 0.15); }
        .card.indicator-pagas h3 { color: var(--neon-green); }
        .card.indicator-atrasadas { border: 1px solid rgba(255, 56, 96, 0.15); }
        .card.indicator-atrasadas h3 { color: var(--neon-red); }
        .card.indicator-pendentes { border: 1px solid rgba(255, 223, 0, 0.15); }
        .card.indicator-pendentes h3 { color: var(--neon-yellow); }

        .card h3 {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .card-value-wrapper {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .card .display-value {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .card input[type="number"] {
            background: transparent;
            border: none;
            border-bottom: 2px solid var(--border-color);
            color: var(--text-color);
            font-size: 1.5rem;
            font-weight: bold;
            width: 100%;
            padding: 2px;
            outline: none;
            transition: border-color 0.3s;
        }

        .card input[type="number"]:focus {
            border-color: currentColor;
        }

        /* Layout Principal */
        .main-content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        @media (min-width: 992px) {
            .main-content {
                grid-template-columns: 380px 1fr;
            }
        }

        /* Painel Esquerdo com Abas */
        .panel {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 22px;
            border: 1px solid var(--border-color);
        }

        .panel-tabs-header {
            display: flex;
            gap: 10px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 18px;
        }

        .tab-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 600;
            padding: 10px 12px;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            bottom: -1px;
            border-bottom: 2px solid transparent;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tab-btn:hover {
            color: var(--text-color);
        }

        .tab-btn.active[data-tab="contas"] {
            color: var(--neon-blue);
            border-bottom: 2px solid var(--neon-blue);
        }

        .tab-btn.active[data-tab="receitas"] {
            color: var(--neon-green);
            border-bottom: 2px solid var(--neon-green);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .panel-title {
            font-size: 1.15rem;
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-color);
        }

        /* Formulários e Inputs */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 5px;
        }

        .form-control {
            width: 100%;
            background-color: var(--bg-color);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 10px 12px;
            color: var(--text-color);
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: var(--neon-blue);
            box-shadow: 0 0 5px rgba(0, 225, 255, 0.2);
        }

        /* Checkbox de Conta Fixa */
        .form-checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
            cursor: pointer;
            user-select: none;
        }

        .form-checkbox-group input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--neon-blue);
            cursor: pointer;
        }

        .form-checkbox-group span {
            font-size: 0.9rem;
            color: var(--text-color);
        }

        /* Botões */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px;
            background-color: transparent;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .btn-primary {
            border: 1px solid var(--neon-blue);
            color: var(--neon-blue);
        }

        .btn-primary:hover {
            background-color: var(--neon-blue);
            color: #000;
            box-shadow: 0 0 15px rgba(0, 225, 255, 0.4);
        }

        .btn-success {
            border: 1px solid var(--neon-green);
            color: var(--neon-green);
        }

        .btn-success:hover {
            background-color: var(--neon-green);
            color: #000;
            box-shadow: 0 0 15px rgba(0, 255, 135, 0.4);
        }

        .btn-cancel {
            border: 1px solid var(--text-muted);
            color: var(--text-muted);
            margin-top: 8px;
        }

        .btn-cancel:hover {
            background-color: var(--text-muted);
            color: var(--bg-color);
        }

        /* Tabelas */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            padding: 12px 14px;
            border-bottom: 2px solid var(--border-color);
        }

        td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.9rem;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* Ganhos Extras Lista */
        .mini-table-title {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-top: 25px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        /* Statuses e Badges */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: bold;
            white-space: nowrap;
        }

        .badge-q1 { background-color: rgba(0, 255, 135, 0.1); color: var(--neon-green); border: 1px solid rgba(0, 255, 135, 0.2); }
        .badge-q2 { background-color: rgba(0, 235, 255, 0.1); color: var(--neon-blue); border: 1px solid rgba(0, 235, 255, 0.2); }

        .status-pago { color: var(--neon-green); text-shadow: 0 0 8px rgba(0, 255, 135, 0.3); font-weight: bold; }
        .status-atrasada { color: var(--neon-red); text-shadow: 0 0 8px rgba(255, 56, 96, 0.3); font-weight: bold; }
        .status-hoje { color: var(--neon-yellow); text-shadow: 0 0 8px rgba(255, 223, 0, 0.3); font-weight: bold; }
        .status-emdia { color: var(--neon-blue); text-shadow: 0 0 8px rgba(0, 235, 255, 0.3); font-weight: bold; }

        .actions-cell {
            display: flex;
            gap: 14px;
            align-items: center;
        }

        .btn-icon {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2rem;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s;
        }

        .btn-icon:active {
            transform: scale(0.85);
        }

        .btn-pay-toggle { color: var(--neon-green); }
        .btn-pay-undo { color: var(--text-muted); }
        .btn-edit { color: var(--neon-blue); }
        .btn-delete { color: var(--neon-red); }

        /* Resumo do Mês Inferior */
        .resume-section {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 22px;
            border: 1px solid var(--border-color);
        }

        .resume-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            text-align: center;
        }

        .resume-item {
            padding: 12px;
            border-radius: 8px;
            background-color: rgba(255,255,255,0.01);
            border: 1px solid rgba(255,255,255,0.03);
        }

        .resume-item label {
            display: block;
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .resume-item .value {
            font-size: 1.4rem;
            font-weight: bold;
        }

        .situation-positive { color: var(--neon-green); }
        .situation-negative { color: var(--neon-red); }

        /* Modal de Configurações */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(5, 7, 12, 0.85);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            padding: 15px;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-container {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            width: 100%;
            max-width: 900px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 0 30px rgba(0, 229, 255, 0.15);
            transform: scale(0.9);
            transition: transform 0.3s ease;
            overflow: hidden;
        }

        .modal-overlay.active .modal-container {
            transform: scale(1);
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            font-size: 1.4rem;
            color: var(--text-color);
            display: flex;
            align-items: center;
            gap: 10px;
            text-shadow: 0 0 10px rgba(0, 229, 255, 0.2);
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 1.5rem;
            cursor: pointer;
            transition: color 0.2s;
        }

        .modal-close:hover {
            color: var(--neon-red);
        }

        .modal-body {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            height: 100%;
        }

        @media (min-width: 768px) {
            .modal-body {
                flex-direction: row;
            }
        }

        .modal-sidebar {
            width: 100%;
            border-bottom: 1px solid var(--border-color);
            background-color: rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: row;
            overflow-x: auto;
            white-space: nowrap;
        }

        @media (min-width: 768px) {
            .modal-sidebar {
                width: 220px;
                border-bottom: none;
                border-right: 1px solid var(--border-color);
                flex-direction: column;
                overflow-x: visible;
            }
        }

        .menu-item-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            padding: 15px 20px;
            text-align: left;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
            width: auto;
        }

        @media (min-width: 768px) {
            .menu-item-btn {
                width: 100%;
                border-left: 3px solid transparent;
            }
        }

        .menu-item-btn:hover {
            color: var(--text-color);
            background-color: rgba(255, 255, 255, 0.02);
        }

        .menu-item-btn.active {
            color: var(--neon-blue);
            background-color: rgba(0, 229, 255, 0.05);
        }

        @media (min-width: 768px) {
            .menu-item-btn.active {
                border-left: 3px solid var(--neon-blue);
            }
        }

        .modal-content-area {
            flex: 1;
            padding: 25px;
            overflow-y: auto;
            max-height: 65vh;
        }

        @media (min-width: 768px) {
            .modal-content-area {
                max-height: 75vh;
            }
        }

        .config-section {
            display: none;
        }

        .config-section.active {
            display: block;
        }

        .config-section h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--text-color);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 8px;
        }

        .backup-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
        }

        @media (min-width: 576px) {
            .backup-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .medias-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .history-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-color);
            padding: 12px 18px;
            border-radius: 8px;
        }

        .history-item span {
            font-weight: 600;
        }

        .meta-card {
            background-color: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .meta-header-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .progress-bar-bg {
            background-color: var(--bg-color);
            height: 12px;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 10px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--neon-blue), var(--neon-purple));
            box-shadow: 0 0 8px rgba(0, 229, 255, 0.5);
            width: 0%;
            transition: width 0.5s ease;
        }

        .meta-footer-info {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .theme-select-box {
            display: flex;
            gap: 15px;
        }

        .theme-option {
            flex: 1;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .theme-option.active {
            border-color: var(--neon-blue);
            background-color: rgba(0, 229, 255, 0.05);
            color: var(--neon-blue);
        }

        .chart-box {
            position: relative;
            width: 100%;
            height: 320px;
        }

        @media (max-width: 768px) {
            body { padding: 10px; }
            .main-content { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h1>Financeiro <span>Alexandre</span></h1>
            <div class="header-controls">
                <div class="filter-container">
                    <label for="filtro-mes">Mês de Referência:</label>
                    <input type="month" id="filtro-mes" class="form-control" style="width: auto; padding: 5px 10px;" onchange="filtrarPorMes()">
                </div>
                <button class="btn-settings" onclick="abrirModalConfig()" title="Configurações do Aplicativo">⚙️</button>
            </div>
        </header>

        <!-- Indicadores Superiores -->
        <section class="cards-grid">
            <div class="card quinzena-1">
                <h3>Recebo dia 05 (1ª Q)</h3>
                <div class="card-value-wrapper">
                    <span>R$</span>
                    <input type="number" id="rec-dia-05" value="3200" step="0.01" oninput="calcularFinanceiro()">
                </div>
            </div>
            <div class="card quinzena-2">
                <h3>Recebo dia 20 (2ª Q)</h3>
                <div class="card-value-wrapper">
                    <span>R$</span>
                    <input type="number" id="rec-dia-20" value="2000" step="0.01" oninput="calcularFinanceiro()">
                </div>
            </div>
            <div class="card total-receitas">
                <h3>Total de Receitas</h3>
                <div class="card-value-wrapper">
                    <span>R$</span>
                    <input type="number" id="total-receitas-input" value="0.00" readonly>
                </div>
            </div>
            <div class="card mini-indicator indicator-pagas">
                <h3>🟢 Contas Pagas</h3>
                <div class="display-value" id="qtd-pagas">0</div>
            </div>
            <div class="card mini-indicator indicator-atrasadas">
                <h3>🔴 Atrasadas</h3>
                <div class="display-value" id="qtd-atrasadas">0</div>
            </div>
            <div class="card mini-indicator indicator-pendentes">
                <h3>🟡 Pendentes</h3>
                <div class="display-value" id="qtd-pendentes">0</div>
            </div>
        </section>

        <!-- Layout de Abas e Tabelas -->
        <main class="main-content">
            
            <section class="panel">
                <div class="panel-tabs-header">
                    <button class="tab-btn active" data-tab="contas" onclick="alternarAba('contas')">📄 Adicionar Conta</button>
                    <button class="tab-btn" data-tab="receitas" onclick="alternarAba('receitas')">💰 Outras Receitas</button>
                </div>

                <!-- Formulário de Contas -->
                <div id="tab-contas" class="tab-content active">
                    <form id="conta-form" onsubmit="salvarConta(event)">
                        <input type="hidden" id="conta-id">
                        <div class="form-group">
                            <label for="conta-nome">Descrição da Conta</label>
                            <input type="text" id="conta-nome" class="form-control" placeholder="Ex: Energia, Internet..." required>
                        </div>
                        <div class="form-group">
                            <label for="conta-data">Data de Vencimento</label>
                            <input type="date" id="conta-data" class="form-control" required onchange="atualizarQuinzenaPrevia()">
                        </div>
                        <div class="form-group">
                            <label for="conta-valor">Valor (R$)</label>
                            <input type="number" id="conta-valor" class="form-control" placeholder="0.00" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label>Quinzena</label>
                            <input type="text" id="conta-quinzena-previa" class="form-control" readonly style="opacity: 0.7;" placeholder="Definido pela data">
                        </div>
                        
                        <!-- Caixinha de Seleção para Conta Fixa -->
                        <label class="form-checkbox-group" id="container-checkbox-fixa">
                            <input type="checkbox" id="conta-fixa">
                            <span>🔁 Conta Fixa (Replicar p/ próximos 12 meses)</span>
                        </label>

                        <button type="submit" class="btn btn-primary" id="btn-salvar">Adicionar Conta</button>
                        <button type="button" class="btn btn-cancel" id="btn-cancelar" style="display: none;" onclick="resetarFormulario()">Cancelar Edição</button>
                    </form>
                </div>

                <!-- Formulário de Ganhos Extras -->
                <div id="tab-receitas" class="tab-content">
                    <form id="receita-form" onsubmit="salvarReceitaExtra(event)">
                        <div class="form-group">
                            <label for="rec-extra-nome">Origem da Receita Extra</label>
                            <input type="text" id="rec-extra-nome" class="form-control" placeholder="Ex: Uber, Freelance..." required>
                        </div>
                        <div class="form-group">
                            <label for="rec-extra-valor">Valor Recebido (R$)</label>
                            <input type="number" id="rec-extra-valor" class="form-control" placeholder="0.00" step="0.01" required>
                        </div>
                        <button type="submit" class="btn btn-success">Adicionar Ganho Extra</button>
                    </form>

                    <div class="mini-table-title">Ganhos Extras do Mês</div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Origem</th>
                                    <th>Valor</th>
                                    <th style="text-align: center;">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="receitas-mini-tabela-body"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Tabela Principal -->
            <section class="panel">
                <div class="panel-title">Contas a Pagar do Período</div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Conta</th>
                                <th>Vencimento</th>
                                <th>Quinzena</th>
                                <th>Valor</th>
                                <th>Status</th>
                                <th style="text-align: center;">Ações</th>
                            </tr>
                        </thead>
                        <tbody id="contas-tabela-body"></tbody>
                    </table>
                </div>
            </section>
        </main>

        <!-- Resumo Inferior -->
        <section class="resume-section">
            <div class="panel-title" style="border: none; margin-bottom: 15px;">Resumo Financeiro do Mês</div>
            <div class="resume-grid">
                <div class="resume-item">
                    <label>Receitas Totais</label>
                    <div class="value" id="resumo-receitas" style="color: var(--neon-yellow);">R$ 0,00</div>
                </div>
                <div class="resume-item">
                    <label>Despesas Totais</label>
                    <div class="value" id="resumo-despesas" style="color: var(--text-color);">R$ 0,00</div>
                </div>
                <div class="resume-item">
                    <label>Valor Já Pago</label>
                    <div class="value" id="resumo-pago" style="color: var(--neon-green);">R$ 0,00</div>
                </div>
                <div class="resume-item">
                    <label>Ainda Pendente</label>
                    <div class="value" id="resumo-pendente" style="color: var(--neon-yellow);">R$ 0,00</div>
                </div>
                <div class="resume-item">
                    <label>Saldo Disponível</label>
                    <div class="value" id="resumo-saldo">R$ 0,00</div>
                </div>
                <div class="resume-item">
                    <label>Situação</label>
                    <div class="value" id="resumo-situacao">Estável</div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Janela de Configurações -->
    <div class="modal-overlay" id="config-modal" onclick="fecharModalConfigExterno(event)">
        <div class="modal-container">
            <div class="modal-header">
                <h2>⚙️ Configurações do Aplicativo</h2>
                <button class="modal-close" onclick="fecharModalConfig()">&times;</button>
            </div>
            <div class="modal-body">
                <nav class="modal-sidebar">
                    <button class="menu-item-btn active" data-subtab="backup" onclick="alternarSubAba('backup')">💾 Backup</button>
                    <button class="menu-item-btn" data-subtab="historico" onclick="alternarSubAba('historico')">📅 Histórico</button>
                    <button class="menu-item-btn" data-subtab="medias" onclick="alternarSubAba('medias')">📈 Médias</button>
                    <button class="menu-item-btn" data-subtab="graficos" onclick="alternarSubAba('graficos')">📊 Gráficos</button>
                    <button class="menu-item-btn" data-subtab="metas" onclick="alternarSubAba('metas')">🎯 Metas</button>
                    <button class="menu-item-btn" data-subtab="aparencia" onclick="alternarSubAba('aparencia')">🌙 Aparência</button>
                    <button class="menu-item-btn" data-subtab="sobre" onclick="alternarSubAba('sobre')">ℹ️ Sobre</button>
                </nav>

                <div class="modal-content-area">
                    <!-- Aba: Backup -->
                    <div id="subtab-backup" class="config-section active">
                        <h3>📥 Gerenciamento de Dados</h3>
                        <div class="backup-grid">
                            <div class="card" style="border: 1px solid rgba(0, 229, 255, 0.2);">
                                <h4 style="margin-bottom:10px; color:var(--neon-blue);">Fazer Backup</h4>
                                <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:15px;">Baixe todos os seus dados estruturados em formato JSON.</p>
                                <button class="btn btn-primary" onclick="executarBackup()">📥 Exportar JSON</button>
                            </div>
                            <div class="card" style="border: 1px solid rgba(255, 223, 0, 0.2);">
                                <h4 style="margin-bottom:10px; color:var(--neon-yellow);">Restaurar Backup</h4>
                                <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:15px;">Importe seus arquivos anteriores para restaurar as finanças.</p>
                                <input type="file" id="import-file" accept=".json" style="display:none" onchange="executarRestauracao(event)">
                                <button class="btn btn-success" onclick="document.getElementById('import-file').click()">📤 Importar JSON</button>
                            </div>
                        </div>
                    </div>

                    <!-- Aba: Histórico Financeiro -->
                    <div id="subtab-historico" class="config-section">
                        <h3>📅 Meses Registrados</h3>
                        <div class="history-list" id="lista-historico-meses"></div>
                    </div>

                    <!-- Aba: Média Financeira -->
                    <div id="subtab-medias" class="config-section">
                        <h3>📈 Médias Gerais de Todos os Períodos</h3>
                        <div class="medias-grid">
                            <div class="card mini-indicator" style="border: 1px solid rgba(255, 223, 0, 0.2)">
                                <h3 style="color:var(--neon-yellow)">Média de Receitas</h3>
                                <div class="display-value" id="media-receitas" style="font-size:1.3rem;">R$ 0,00</div>
                            </div>
                            <div class="card mini-indicator" style="border: 1px solid rgba(252, 252, 252, 0.2)">
                                <h3 style="color:var(--text-color)">Média de Despesas</h3>
                                <div class="display-value" id="media-despesas" style="font-size:1.3rem;">R$ 0,00</div>
                            </div>
                            <div class="card mini-indicator" style="border: 1px solid rgba(0, 255, 135, 0.2)">
                                <h3 style="color:var(--neon-green)">Média de Saldo</h3>
                                <div class="display-value" id="media-saldo" style="font-size:1.3rem;">R$ 0,00</div>
                            </div>
                        </div>
                        <p style="font-size:0.8rem; color:var(--text-muted); text-align:center;">Cálculo baseado em todos os meses guardados no banco de dados.</p>
                    </div>

                    <!-- Aba: Gráficos -->
                    <div id="subtab-graficos" class="config-section">
                        <h3>📊 Evolução Financeira</h3>
                        <div class="chart-box">
                            <canvas id="financeiroChart"></canvas>
                        </div>
                    </div>

                    <!-- Aba: Metas Financeiras -->
                    <div id="subtab-metas" class="config-section">
                        <h3>🎯 Sistema de Metas Financeiras</h3>
                        <form id="meta-form" onsubmit="adicionarMeta(event)" style="margin-bottom: 20px;">
                            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-bottom:10px;">
                                <input type="text" id="meta-nome" class="form-control" placeholder="Nome da Meta" required>
                                <input type="number" id="meta-objetivo" class="form-control" placeholder="Alvo (R$)" step="0.01" required>
                                <input type="number" id="meta-atual" class="form-control" placeholder="Atual (R$)" step="0.01" required>
                            </div>
                            <button type="submit" class="btn btn-primary" style="padding:8px;">🎯 Criar Meta</button>
                        </form>
                        <div id="lista-metas-container"></div>
                    </div>

                    <!-- Aba: Aparência -->
                    <div id="subtab-aparencia" class="config-section">
                        <h3>🌙 Personalização do Sistema</h3>
                        <div class="theme-select-box">
                            <div class="theme-option active">
                                <div>🌙</div>
                                <span>Dark Neon (Ativo)</span>
                            </div>
                            <div class="theme-option" style="opacity: 0.4; cursor: not-allowed;">
                                <div>☀️</div>
                                <span>Light Theme (Futuro)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Aba: Sobre -->
                    <div id="subtab-sobre" class="config-section">
                        <h3>ℹ️ Informações</h3>
                        <div class="card" style="text-align: center; border: 1px solid var(--border-color)">
                            <h2 style="font-size: 1.6rem; color: var(--neon-blue); margin-bottom:10px;">Financeiro Alexandre</h2>
                            <p style="color: var(--text-color); font-weight:600; margin-bottom:5px;">Versão 1.1</p>
                            <p style="color: var(--text-muted); font-size:0.85rem;">Desenvolvido com foco em velocidade, controle quinzenal e painel escuro de alta performance.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let contas = [];
        let receitasExtras = [];
        let metas = [];
        let mixChartInstance = null;
        
        window.addEventListener('DOMContentLoaded', () => {
            definirMesAtual();
            carregarDados();
            calcularFinanceiro();
        });

        function definirMesAtual() {
            const hoje = new Date();
            const ano = hoje.getFullYear();
            const mes = String(hoje.getMonth() + 1).padStart(2, '0');
            document.getElementById('filtro-mes').value = `${ano}-${mes}`;
        }

        function alternarAba(nomeAba) {
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            document.querySelector(`.tab-btn[data-tab="${nomeAba}"]`).classList.add('active');
            document.getElementById(`tab-${nomeAba}`).classList.add('active');
        }

        function alternarSubAba(nomeSubAba) {
            document.querySelectorAll('.menu-item-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.config-section').forEach(content => content.classList.remove('active'));
            document.querySelector(`.menu-item-btn[data-subtab="${nomeSubAba}"]`).classList.add('active');
            document.getElementById(`subtab-${nomeSubAba}`).classList.add('active');

            if(nomeSubAba === 'medias') renderizarMediasGerais();
            if(nomeSubAba === 'historico') renderizarHistoricoMeses();
            if(nomeSubAba === 'graficos') carregarEvolucaoGraficos();
            if(nomeSubAba === 'metas') renderizarMetas();
        }

        function abrirModalConfig() {
            document.getElementById('config-modal').classList.add('active');
            alternarSubAba('backup');
        }

        function fecharModalConfig() {
            document.getElementById('config-modal').classList.remove('active');
        }

        function fecharModalConfigExterno(e) {
            if(e.target.id === 'config-modal') fecharModalConfig();
        }

        function carregarDados() {
            const mesFiltro = document.getElementById('filtro-mes').value;
            const receitasSalvas = JSON.parse(localStorage.getItem(`fin_alexandre_receitas_${mesFiltro}`));
            
            if(receitasSalvas) {
                document.getElementById('rec-dia-05').value = receitasSalvas.dia05;
                document.getElementById('rec-dia-20').value = receitasSalvas.dia20;
            } else {
                document.getElementById('rec-dia-05').value = 3200;
                document.getElementById('rec-dia-20').value = 2000;
            }

            contas = JSON.parse(localStorage.getItem('fin_alexandre_contas_v2')) || [];
            receitasExtras = JSON.parse(localStorage.getItem('fin_alexandre_extras')) || [];
            metas = JSON.parse(localStorage.getItem('fin_alexandre_metas')) || [];

            renderizarTabelaReceitasExtras();
            renderizarTabela();
        }

        function salvarDadosNoStorage() {
            const mesFiltro = document.getElementById('filtro-mes').value;
            const dia05 = parseFloat(document.getElementById('rec-dia-05').value) || 0;
            const dia20 = parseFloat(document.getElementById('rec-dia-20').value) || 0;
            
            localStorage.setItem(`fin_alexandre_receitas_${mesFiltro}`, JSON.stringify({ dia05, dia20 }));
            localStorage.setItem('fin_alexandre_contas_v2', JSON.stringify(contas));
            localStorage.setItem('fin_alexandre_extras', JSON.stringify(receitasExtras));
            localStorage.setItem('fin_alexandre_metas', JSON.stringify(metas));
            
            compilarHistoricoGeralCompleto();
        }

        function compilarHistoricoGeralCompleto() {
            let historicoGlobal = {};
            const mesAtualFiltro = document.getElementById('filtro-mes').value;
            
            const recDia05Atual = parseFloat(document.getElementById('rec-dia-05').value) || 0;
            const recDia20Atual = parseFloat(document.getElementById('rec-dia-20').value) || 0;
            const baseReceitaAtual = recDia05Atual + recDia20Atual;
            
            contas.forEach(c => {
                const m = c.data.substring(0, 7);
                if(!historicoGlobal[m]) historicoGlobal[m] = { receitas: 0, despesas: 0, saldo: 0, pago: 0 };
                historicoGlobal[m].despesas += c.valor;
                if(c.pago) historicoGlobal[m].pago += c.valor;
            });

            for (let i = 0; i < localStorage.length; i++) {
                const key = localStorage.key(i);
                if (key.startsWith('fin_alexandre_receitas_')) {
                    const m = key.replace('fin_alexandre_receitas_', '');
                    const recs = JSON.parse(localStorage.getItem(key));
                    if(!historicoGlobal[m]) historicoGlobal[m] = { receitas: 0, despesas: 0, saldo: 0, pago: 0 };
                    historicoGlobal[m].receitas += ((parseFloat(recs.dia05) || 0) + (parseFloat(recs.dia20) || 0));
                }
            }

            receitasExtras.forEach(r => {
                if(!historicoGlobal[r.mes]) historicoGlobal[r.mes] = { receitas: 0, despesas: 0, saldo: 0, pago: 0 };
                historicoGlobal[r.mes].receitas += r.valor;
            });

            Object.keys(historicoGlobal).forEach(m => {
                if(historicoGlobal[m].receitas === 0) {
                    historicoGlobal[m].receitas = (m === mesAtualFiltro) ? baseReceitaAtual : 5200;
                }
                historicoGlobal[m].saldo = historicoGlobal[m].receitas - historicoGlobal[m].despesas;
            });

            localStorage.setItem('fin_alexandre_historico_calculado', JSON.stringify(historicoGlobal));
        }

        function filtrarPorMes() {
            carregarDados();
            calcularFinanceiro();
            resetarFormulario();
        }

        function salvarReceitaExtra(event) {
            event.preventDefault();
            const mesFiltro = document.getElementById('filtro-mes').value;
            const nome = document.getElementById('rec-extra-nome').value.trim();
            const valor = parseFloat(document.getElementById('rec-extra-valor').value) || 0;

            receitasExtras.push({ id: Date.now(), mes: mesFiltro, nome, valor });
            document.getElementById('receita-form').reset();
            
            salvarDadosNoStorage();
            renderizarTabelaReceitasExtras();
            calcularFinanceiro();
        }

        function excluirReceitaExtra(id) {
            receitasExtras = receitasExtras.filter(r => r.id !== id);
            salvarDadosNoStorage();
            renderizarTabelaReceitasExtras();
            calcularFinanceiro();
        }

        function renderizarTabelaReceitasExtras() {
            const tbody = document.getElementById('receitas-mini-tabela-body');
            tbody.innerHTML = '';
            const mesFiltro = document.getElementById('filtro-mes').value;
            const extrasFiltradas = receitasExtras.filter(r => r.mes === mesFiltro);

            if(extrasFiltradas.length === 0) {
                tbody.innerHTML = `<tr><td colspan="3" style="text-align: center; color: var(--text-muted); font-size: 0.8rem;">Nenhum extra cadastrado.</td></tr>`;
                return;
            }

            extrasFiltradas.forEach(rec => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${rec.nome}</strong></td>
                    <td style="color: var(--neon-green); font-weight: 600;">${formatarMoeda(rec.valor)}</td>
                    <td style="text-align: center;"><button class="btn-icon btn-delete" onclick="excluirReceitaExtra(${rec.id})">&#128465;</button></td>
                `;
                tbody.appendChild(tr);
            });
        }

        function atualizarQuinzenaPrevia() {
            const dataValor = document.getElementById('conta-data').value;
            const inputPrevia = document.getElementById('conta-quinzena-previa');
            if(!dataValor) { inputPrevia.value = ""; return; }
            const dia = parseInt(dataValor.split('-')[2]);
            inputPrevia.value = (dia <= 15) ? "1ª Quinzena" : "2ª Quinzena";
        }

        function salvarConta(event) {
            event.preventDefault();
            const id = document.getElementById('conta-id').value;
            const nome = document.getElementById('conta-nome').value.trim();
            const dataStr = document.getElementById('conta-data').value;
            const valor = parseFloat(document.getElementById('conta-valor').value) || 0;
            const ehFixa = document.getElementById('conta-fixa').checked;
            
            const dia = parseInt(dataStr.split('-')[2]);
            const quinzena = (dia <= 15) ? 1 : 2;

            if (id) {
                const index = contas.findIndex(c => c.id == id);
                if (index !== -1) contas[index] = { ...contas[index], nome, data: dataStr, valor, quinzena };
            } else {
                if (ehFixa) {
                    const idBaseComum = Date.now();
                    contas.push({ id: idBaseComum, nome, data: dataStr, valor, quinzena, pago: false });

                    const partesData = dataStr.split('-');
                    let anoCorrente = parseInt(partesData[0]);
                    let mesCorrente = parseInt(partesData[1]) - 1;
                    let diaCorrente = parseInt(partesData[2]);

                    for (let i = 1; i <= 12; i++) {
                        let novaData = new Date(anoCorrente, mesCorrente + i, diaCorrente);
                        
                        let anoString = novaData.getFullYear();
                        let mesString = String(novaData.getMonth() + 1).padStart(2, '0');
                        let diaString = String(novaData.getDate()).padStart(2, '0');
                        let dataFinalGerada = `${anoString}-${mesString}-${diaString}`;
                        
                        contas.push({
                            id: idBaseComum + i,
                            nome: nome,
                            data: dataFinalGerada,
                            valor: valor,
                            quinzena: (novaData.getDate() <= 15) ? 1 : 2,
                            pago: false
                        });
                    }
                } else {
                    contas.push({ id: Date.now(), nome, data: dataStr, valor, quinzena, pago: false });
                }
            }

            salvarDadosNoStorage();
            renderizarTabela();
            calcularFinanceiro();
            resetarFormulario();
        }

        function alternarPagamento(id) {
            const index = contas.findIndex(c => c.id == id);
            if(index !== -1) {
                contas[index].pago = !contas[index].pago;
                salvarDadosNoStorage();
                renderizarTabela();
                calcularFinanceiro();
            }
        }

        function excluirConta(id) {
            contas = contas.filter(c => c.id !== id);
            salvarDadosNoStorage();
            renderizarTabela();
            calcularFinanceiro();
        }

        function prepararEdicao(id) {
            const conta = contas.find(c => c.id == id);
            if (!conta) return;
            alternarAba('contas');
            document.getElementById('conta-id').value = conta.id;
            document.getElementById('conta-nome').value = conta.nome;
            document.getElementById('conta-data').value = conta.data;
            document.getElementById('conta-valor').value = conta.valor;
            
            document.getElementById('container-checkbox-fixa').style.display = 'none';
            
            atualizarQuinzenaPrevia();
            document.getElementById('btn-salvar').innerText = "Salvar Alterações";
            document.getElementById('btn-cancelar').style.display = "block";
        }

        function resetarFormulario() {
            document.getElementById('conta-id').value = "";
            document.getElementById('conta-form').reset();
            document.getElementById('conta-quinzena-previa').value = "";
            document.getElementById('container-checkbox-fixa').style.display = 'flex';
            document.getElementById('btn-salvar').innerText = "Adicionar Conta";
            document.getElementById('btn-cancelar').style.display = "none";
        }

        function formatarMoeda(valor) {
            return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
        }

        function formatarDataBR(dataStr) {
            const partes = dataStr.split('-');
            return `${partes[2]}/${partes[1]}/${partes[0]}`;
        }

        function obterStatusConta(conta) {
            if (conta.pago) return { texto: "🟢 Pago", classe: "status-pago" };
            const hoje = new Date(); hoje.setHours(0,0,0,0);
            const venc = new Date(conta.data + 'T00:00:00'); venc.setHours(0,0,0,0);

            if (venc.getTime() < hoje.getTime()) return { texto: "🔴 Atrasada", classe: "status-atrasada" };
            if (venc.getTime() === hoje.getTime()) return { texto: "🟡 Vence Hoje", classe: "status-hoje" };
            return { texto: "🔵 Em Dia", classe: "status-emdia" };
        }

        function renderizarTabela() {
            const tbody = document.getElementById('contas-tabela-body');
            tbody.innerHTML = '';
            const mesFiltro = document.getElementById('filtro-mes').value;
            const contasFiltradas = contas.filter(c => c.data.substring(0, 7) === mesFiltro);

            if (contasFiltradas.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Nenhuma conta cadastrada para este mês.</td></tr>`;
                return;
            }

            contasFiltradas.sort((a,b) => new Date(a.data) - new Date(b.data)).forEach(conta => {
                const status = obterStatusConta(conta);
                const tr = document.createElement('tr');
                
                const botaoPagamento = conta.pago 
                    ? `<button class="btn-icon btn-pay-undo" onclick="alternarPagamento(${conta.id})" title="Mudar para Pendente">&#128259;</button>`
                    : `<button class="btn-icon btn-pay-toggle" onclick="alternarPagamento(${conta.id})" title="Marcar como Pago">&#9989;</button>`;

                tr.innerHTML = `
                    <td><strong>${conta.nome}</strong></td>
                    <td>${formatarDataBR(conta.data)}</td>
                    <td><span class="badge ${conta.quinzena === 1 ? 'badge-q1' : 'badge-q2'}">${conta.quinzena === 1 ? '1ª Quinzena' : '2ª Quinzena'}</span></td>
                    <td style="font-weight: 600;">${formatarMoeda(conta.valor)}</td>
                    <td><span class="${status.classe}">${status.texto}</span></td>
                    <td>
                        <div class="actions-cell" style="justify-content: center;">
                            ${botaoPagamento}
                            <button class="btn-icon btn-edit" onclick="prepararEdicao(${conta.id})" title="Editar">&#9999;</button>
                            <button class="btn-icon btn-delete" onclick="excluirConta(${conta.id})" title="Excluir">&#128465;</button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function calcularFinanceiro() {
            const recDia05 = parseFloat(document.getElementById('rec-dia-05').value) || 0;
            const recDia20 = parseFloat(document.getElementById('rec-dia-20').value) || 0;
            const mesFiltro = document.getElementById('filtro-mes').value;

            const valorExtrasDoMes = receitasExtras
                .filter(r => r.mes === mesFiltro)
                .reduce((soma, r) => soma + r.valor, 0);

            const totalReceitasGerais = recDia05 + recDia20 + valorExtrasDoMes;
            document.getElementById('total-receitas-input').value = totalReceitasGerais.toFixed(2);

            const contasDoMes = contas.filter(c => c.data.substring(0, 7) === mesFiltro);

            let despesasTotais = 0;
            let valorPago = 0;
            let valorPendente = 0;
            let pagas = 0, atrasadas = 0, pendentes = 0;

            contasDoMes.forEach(conta => {
                despesasTotais += conta.valor;
                const status = obterStatusConta(conta);

                if (conta.pago) {
                    valorPago += conta.valor;
                    pagas++;
                } else {
                    valorPendente += conta.valor;
                    pendentes++;
                    if (status.texto.includes("Atrasada")) atrasadas++;
                }
            });

            const saldoDisponivel = totalReceitasGerais - despesasTotais;

            document.getElementById('qtd-pagas').innerText = pagas;
            document.getElementById('qtd-atrasadas').innerText = atrasadas;
            document.getElementById('qtd-pendentes').innerText = pendentes;

            document.getElementById('resumo-receitas').innerText = formatarMoeda(totalReceitasGerais);
            document.getElementById('resumo-despesas').innerText = formatarMoeda(despesasTotais);
            document.getElementById('resumo-pago').innerText = formatarMoeda(valorPago);
            document.getElementById('resumo-pendente').innerText = formatarMoeda(valorPendente);
            
            const saldoElemento = document.getElementById('resumo-saldo');
            saldoElemento.innerText = formatarMoeda(saldoDisponivel);

            const situacaoElemento = document.getElementById('resumo-situacao');
            if (saldoDisponivel >= 0) {
                saldoElemento.style.color = "var(--neon-green)";
                situacaoElemento.innerText = "Positiva";
                situacaoElemento.className = "value situation-positive";
            } else {
                saldoElemento.style.color = "var(--neon-red)";
                situacaoElemento.innerText = "Negativa";
                situacaoElemento.className = "value situation-negative";
            }

            salvarDadosNoStorage();
        }

        // BACKUP EXPORTAR
        function ejecutarBackup() {
            const objetoExportacao = {};
            for (let i = 0; i < localStorage.length; i++) {
                const key = localStorage.key(i);
                if (key.startsWith('fin_alexandre_')) {
                    objetoExportacao[key] = localStorage.getItem(key);
                }
            }
            const dataStr = new Date().toISOString().substring(0, 10);
            const dataBlob = new Blob([JSON.stringify(objetoExportacao, null, 2)], {type : 'application/json'});
            const urlDescarga = URL.createObjectURL(dataBlob);
            const linkAuxiliar = document.createElement('a');
            linkAuxiliar.href = urlDescarga;
            linkAuxiliar.download = `backup-financeiro-${dataStr}.json`;
            linkAuxiliar.click();
            URL.revokeObjectURL(urlDescarga);
        }

        // RESTAURAR BACKUP
        function ejecutarRestauracao(event) {
            const arquivo = event.target.files[0];
            if (!arquivo) return;
            const leitor = new FileReader();
            leitor.onload = function(e) {
                try {
                    const dadosImportados = JSON.parse(e.target.result);
                    Object.keys(dadosImportados).forEach(chave => {
                        if (chave.startsWith('fin_alexandre_')) {
                            localStorage.setItem(chave, dadosImportados[chave]);
                        }
                    });
                    alert("Dados importados com sucesso!");
                    window.location.reload();
                } catch (err) {
                    alert("Erro ao ler o arquivo JSON.");
                }
            };
            leitor.readAsText(arquivo);
        }

        // MEDIAS GERAIS
        function renderizarMediasGerais() {
            const hist = JSON.parse(localStorage.getItem('fin_alexandre_historico_calculado')) || {};
            const chaves = Object.keys(hist);
            const quant = chaves.length;

            if (quant === 0) {
                document.getElementById('media-receitas').innerText = "R$ 0,00";
                document.getElementById('media-despesas').innerText = "R$ 0,00";
                document.getElementById('media-saldo').innerText = "R$ 0,00";
                return;
            }

            let sRec = 0, sDes = 0, sSal = 0;
            chaves.forEach(m => {
                sRec += hist[m].receitas || 0;
                sDes += hist[m].despesas || 0;
                sSal += hist[m].saldo || 0;
            });

            document.getElementById('media-receitas').innerText = formatarMoeda(sRec / quant);
            document.getElementById('media-despesas').innerText = formatarMoeda(sDes / quant);
            document.getElementById('media-saldo').innerText = formatarMoeda(sSal / quant);
        }

        // HISTORICO LISTA
        function renderizarHistoricoMeses() {
            const container = document.getElementById('lista-historico-meses');
            container.innerHTML = '';
            const hist = JSON.parse(localStorage.getItem('fin_alexandre_historico_calculado')) || {};
            const mesesOrdenados = Object.keys(hist).sort().reverse();

            if (mesesOrdenados.length === 0) {
                container.innerHTML = `<p style="text-align:center; font-size:0.9rem; color:var(--text-muted);">Nenhum mês histórico registrado.</p>`;
                return;
            }

            mesesOrdenados.forEach(m => {
                const item = hist[m];
                const partes = m.split('-');
                const mesFormatadoBR = `${partes[1]}/${partes[0]}`;

                const div = document.createElement('div');
                div.className = 'history-item';
                div.innerHTML = `
                    <div>
                        <strong>${mesFormatadoBR}</strong> 
                        <span style="margin-left:15px; font-size:0.85rem; color:var(--text-muted);">Despesas: ${formatarMoeda(item.despesas)}</span>
                    </div>
                    <button class="btn btn-primary" style="padding: 5px 10px; width:auto; font-size:0.8rem;" onclick="carregarMesEspecifico('${m}')">👁 Ver Mês</button>
                `;
                container.appendChild(div);
            });
        }

        function carregarMesEspecifico(mesChave) {
            document.getElementById('filtro-mes').value = mesChave;
            filtrarPorMes();
            fecharModalConfig();
        }

        // METAS SISTEMA
        function adicionarMeta(e) {
            e.preventDefault();
            const nome = document.getElementById('meta-nome').value.trim();
            const objetivo = parseFloat(document.getElementById('meta-objetivo').value) || 0;
            const atual = parseFloat(document.getElementById('meta-atual').value) || 0;
            metas.push({ id: Date.now(), nome, objetivo, atual });
            document.getElementById('meta-form').reset();
            salvarDadosNoStorage();
            renderizarMetas();
        }

        function excluirMeta(id) {
            metas = metas.filter(m => m.id !== id);
            salvarDadosNoStorage();
            renderizarMetas();
        }

        function renderizarMetas() {
            const container = document.getElementById('lista-metas-container');
            container.innerHTML = '';
            if (metas.length === 0) {
                container.innerHTML = `<p style="text-align:center; font-size:0.9rem; color:var(--text-muted);">Nenhuma meta criada ainda.</p>`;
                return;
            }
            metas.forEach(m => {
                const percentual = Math.min((m.atual / m.objetivo) * 100, 100).toFixed(1);
                const restante = Math.max(m.objetivo - m.atual, 0);
                const div = document.createElement('div');
                div.className = 'meta-card';
                div.innerHTML = `
                    <div class="meta-header-info">
                        <span>🎯 ${m.nome}</span>
                        <span style="color:var(--neon-blue)">${percentual}%</span>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: ${percentual}%"></div>
                    </div>
                    <div class="meta-footer-info">
                        <span>Alvo: ${formatarMoeda(m.objetivo)} | Guardado: ${formatarMoeda(m.atual)}</span>
                        <span style="color:var(--neon-yellow)">Falta: ${formatarMoeda(restante)}</span>
                    </div>
                    <div style="text-align:right; margin-top:8px;">
                        <button class="btn-icon btn-delete" style="font-size:0.9rem;" onclick="excluirMeta(${m.id})">&#128465; Remover Meta</button>
                    </div>
                `;
                container.appendChild(div);
            });
        }

        // EVOLUCAO GRAFICOS
        function carregarEvolucaoGraficos() {
            const hist = JSON.parse(localStorage.getItem('fin_alexandre_historico_calculado')) || {};
            const mesesEixoX = Object.keys(hist).sort();

            const dadosReceitas = [];
            const dadosDespesas = [];
            const dadosSaldos = [];

            mesesEixoX.forEach(m => {
                dadosReceitas.push(hist[m].receitas || 0);
                dadosDespesas.push(hist[m].despesas || 0);
                dadosSaldos.push(hist[m].saldo || 0);
            });

            const labelsFormatadas = mesesEixoX.map(m => {
                const p = m.split('-');
                return `${p[1]}/${p[0]}`;
            });

            if (mixChartInstance) {
                mixChartInstance.destroy();
            }

            const ctx = document.getElementById('financeiroChart').getContext('2d');
            mixChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labelsFormatadas,
                    datasets: [
                        {
                            label: 'Saldo Disponível',
                            type: 'line',
                            data: dadosSaldos,
                            borderColor: '#00ff87',
                            borderWidth: 3,
                            pointBackgroundColor: '#00ff87',
                            tension: 0.3,
                            fill: false
                        },
                        {
                            label: 'Receitas',
                            data: dadosReceitas,
                            backgroundColor: 'rgba(0, 229, 255, 0.4)',
                            borderColor: '#00e5ff',
                            borderWidth: 1
                        },
                        {
                            label: 'Despesas',
                            data: dadosDespesas,
                            backgroundColor: 'rgba(255, 56, 96, 0.4)',
                            borderColor: '#ff3860',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { labels: { color: '#e2e8f0' } }
                    },
                    scales: {
                        x: { ticks: { color: '#94a3b8' }, grid: { color: '#232d45' } },
                        y: { ticks: { color: '#94a3b8' }, grid: { color: '#232d45' } }
                    }
                }
            });
        }
    </script>
</body>
</html>