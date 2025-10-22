console.log("Aqualife Dashboard - Iniciado");

// Variáveis globais para os gráficos
let graficoPH, graficoVolume;
let historicoDados = [];

// Inicializar gráficos
function inicializarGraficos() {
    const ctxPH = document.getElementById('grafico-ph').getContext('2d');
    const ctxVolume = document.getElementById('grafico-volume').getContext('2d');

    graficoPH = new Chart(ctxPH, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Nível de pH',
                data: [],
                borderColor: '#4ecdc4',
                backgroundColor: 'rgba(78, 205, 196, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Variação do pH ao Longo do Tempo'
                }
            },
            scales: {
                y: {
                    min: 0,
                    max: 14,
                    title: {
                        display: true,
                        text: 'Valor do pH'
                    }
                }
            }
        }
    });

    graficoVolume = new Chart(ctxVolume, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'Volume (ml)',
                data: [],
                backgroundColor: '#a29bfe',
                borderColor: '#6c5ce7',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Volume de Água no Tanque'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Volume (ml)'
                    }
                }
            }
        }
    });
}

// Buscar dados do servidor
async function carregarDados() {
    try {
        const response = await fetch('buscar_dados.php');
        const dados = await response.json();
        
        console.log("Dados recebidos:", dados);
        
        atualizarInterface(dados);
        atualizarGraficos(dados);
        atualizarHistorico(dados);
        
    } catch (error) {
        console.error('Erro ao carregar dados:', error);
        document.getElementById('status-geral').innerHTML = '<span class="status-offline">● OFFLINE</span>';
    }
}

// Atualizar interface principal
function atualizarInterface(dados) {
    // Atualizar cards
    document.getElementById('ph-value').textContent = dados.pH.toFixed(2);
    document.getElementById('volume-value').textContent = dados.volume + ' ml';
    document.getElementById('tempo-value').textContent = formatarTempoRelativo(dados.data_hora);
    
    // Atualizar status
    const phStatus = document.getElementById('ph-status');
    phStatus.textContent = dados.status_ph;
    phStatus.className = 'card-status ' + dados.status_ph;
    
    // Calcular porcentagem do tanque (assumindo capacidade máxima de 8360ml)
    const capacidadeMaxima = 8360;
    const porcentagem = Math.round((dados.volume / capacidadeMaxima) * 100);
    document.getElementById('volume-info').textContent = `Tanque: ${porcentagem}%`;
    
    // Atualizar timestamp
    document.getElementById('ultima-atualizacao').textContent = 
        `Última atualização: ${formatarDataCompleta(dados.data_hora)}`;
}

// Atualizar gráficos
function atualizarGraficos(dados) {
    const agora = new Date();
    const timestamp = agora.toLocaleTimeString('pt-BR', { 
        hour: '2-digit', 
        minute: '2-digit' 
    });

    // Adicionar ao histórico
    historicoDados.push({
        timestamp: timestamp,
        ph: dados.pH,
        volume: dados.volume,
        time: agora.getTime()
    });

    // Manter apenas últimos 20 pontos
    if (historicoDados.length > 20) {
        historicoDados.shift();
    }

    // Atualizar gráfico de pH
    graficoPH.data.labels = historicoDados.map(d => d.timestamp);
    graficoPH.data.datasets[0].data = historicoDados.map(d => d.ph);
    graficoPH.update();

    // Atualizar gráfico de volume
    graficoVolume.data.labels = historicoDados.map(d => d.timestamp);
    graficoVolume.data.datasets[0].data = historicoDados.map(d => d.volume);
    graficoVolume.update();
}

// Atualizar tabela de histórico
function atualizarHistorico(dados) {
    const tbody = document.getElementById('corpo-historico');
    const novaLinha = `
        <tr>
            <td>${formatarDataCompleta(dados.data_hora)}</td>
            <td><strong>${dados.pH.toFixed(2)}</strong></td>
            <td>${dados.volume} ml</td>
            <td><span class="status-badge status-${dados.status_ph.toLowerCase()}">${dados.status_ph}</span></td>
        </tr>
    `;
    
    tbody.innerHTML = novaLinha + tbody.innerHTML;
    
    // Manter apenas últimas 10 linhas
    const linhas = tbody.getElementsByTagName('tr');
    if (linhas.length > 10) {
        tbody.removeChild(linhas[linhas.length - 1]);
    }
}

// Funções de formatação
function formatarTempoRelativo(dataString) {
    if (!dataString || dataString === 'Nunca') return 'Nunca';
    
    try {
        const data = new Date(dataString);
        const agora = new Date();
        const diffMs = agora - data;
        const diffMinutos = Math.floor(diffMs / 60000);
        
        if (diffMinutos < 1) return 'Agora mesmo';
        if (diffMinutos < 60) return `Há ${diffMinutos} min`;
        return data.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
    } catch (e) {
        return 'Agora';
    }
}

function formatarDataCompleta(dataString) {
    if (!dataString || dataString === 'Nunca') return 'Nunca';
    
    try {
        const data = new Date(dataString);
        return data.toLocaleString('pt-BR');
    } catch (e) {
        return dataString;
    }
}

// Inicializar e atualizar
document.addEventListener('DOMContentLoaded', function() {
    inicializarGraficos();
    carregarDados();
    setInterval(carregarDados, 5000); // Atualizar a cada 5 segundos
});

// Adicionar CSS para status offline
const style = document.createElement('style');
style.textContent = `
    .status-offline {
        background: #e74c3c;
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.9em;
        font-weight: 600;
    }
`;
document.head.appendChild(style);