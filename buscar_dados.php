<?php
// CONEXÃO
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "aqualife";

header('Content-Type: application/json');

$conn = new mysqli($servidor, $usuario, $senha, $banco);

if ($conn->connect_error) {
    echo json_encode(['erro' => 'Conexão falhou: ' . $conn->connect_error]);
    exit;
}

// Buscar o último registro da tabela valores
$sql = "SELECT * FROM valores ORDER BY idvalores DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $dados = $result->fetch_assoc();
    
    // Garantir que os dados existem
    $ph = isset($dados['pH']) ? floatval($dados['pH']) : 0;
    $volume = isset($dados['volume']) ? $dados['volume'] : '0';
    $data_hora = isset($dados['data-e-hora']) ? $dados['data-e-hora'] : 'Nunca';
    
    // Corrigir data inválida "0000-00-00 00:00:00"
    if ($data_hora == '0000-00-00 00:00:00' || empty($data_hora)) {
        $data_hora = date('Y-m-d H:i:s'); // Data atual
    }
    
    // Determinar status do pH
    if ($ph < 6.5) {
        $status_ph = "ÁCIDO";
    } else if ($ph > 7.5) {
        $status_ph = "ALCALINO";
    } else {
        $status_ph = "NEUTRO";
    }
    
    // Preparar resposta
    $resposta = [
        'pH' => $ph,
        'volume' => $volume,
        'data_hora' => $data_hora,
        'status_ph' => $status_ph
    ];
    
    echo json_encode($resposta);
    
} else {
    // Se não houver dados
    echo json_encode([
        'pH' => 0,
        'volume' => '0',
        'data_hora' => 'Nunca',
        'status_ph' => 'SEM DADOS'
    ]);
}

$conn->close();
?>