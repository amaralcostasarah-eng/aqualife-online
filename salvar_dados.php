<?php
// CONEXÃO DIRETA
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "aqualife";

// Criar conexão
$conn = new mysqli($servidor, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Receber dados do ESP8266
$ph = $_GET['ph'] ?? null;
$volume = $_GET['volume'] ?? null;

if ($ph !== null && $volume !== null) {
    
    // Data atual para corrigir o problema
    $data_atual = date('Y-m-d H:i:s');
    
    // Inserir com data correta
    $sql = "INSERT INTO valores (pH, volume, `data-e-hora`) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $ph_float = floatval($ph);
        $volume_str = strval($volume);
        
        $stmt->bind_param("dss", $ph_float, $volume_str, $data_atual);
        
        if ($stmt->execute()) {
            echo "Dados salvos: pH=$ph, Volume=$volume ml";
        } else {
            echo "Erro ao salvar: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        echo "Erro na preparação: " . $conn->error;
    }
} else {
    echo "Dados incompletos";
}

$conn->close();
?>