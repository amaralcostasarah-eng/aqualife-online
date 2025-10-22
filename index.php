<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aqualife - Dashboard em Tempo Real</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard">
        <header>
            <h1>🌊 Aqualife - Monitoramento Inteligente</h1>
            <div class="status-geral" id="status-geral">
                <span class="status-online">● ONLINE</span>
                <span id="ultima-atualizacao">Atualizando...</span>
            </div>
        </header>

        <div class="container">
            <!-- CARDS DE DADOS ATUAIS -->
            <div class="cards-grid">
                <div class="card card-ph">
                    <div class="card-icon">🧪</div>
                    <div class="card-content">
                        <h3>Nível de pH</h3>
                        <div class="card-value" id="ph-value">0.00</div>
                        <div class="card-status" id="ph-status">NEUTRO</div>
                    </div>
                </div>

                <div class="card card-volume">
                    <div class="card-icon">💧</div>
                    <div class="card-content">
                        <h3>Volume de Água</h3>
                        <div class="card-value" id="volume-value">0 ml</div>
                        <div class="card-info" id="volume-info">Tanque: 0%</div>
                    </div>
                </div>

                <div class="card card-tempo">
                    <div class="card-icon">⏰</div>
                    <div class="card-content">
                        <h3>Atualização</h3>
                        <div class="card-value" id="tempo-value">Agora</div>
                        <div class="card-info" id="tempo-info">Tempo real</div>
                    </div>
                </div>
            </div>

            <!-- GRÁFICOS -->
            <div class="graficos-grid">
                <div class="grafico-container">
                    <h3>📈 Histórico de pH (Últimas 24h)</h3>
                    <canvas id="grafico-ph"></canvas>
                </div>

                <div class="grafico-container">
                    <h3>📊 Histórico de Volume</h3>
                    <canvas id="grafico-volume"></canvas>
                </div>
            </div>

            <!-- HISTÓRICO RECENTE -->
            <div class="historico-container">
                <h3>🕒 Leituras Recentes</h3>
                <div class="tabela-historico">
                    <table id="tabela-historico">
                        <thead>
                            <tr>
                                <th>Data/Hora</th>
                                <th>pH</th>
                                <th>Volume</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="corpo-historico">
                            <tr>
                                <td colspan="4">Carregando dados...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>