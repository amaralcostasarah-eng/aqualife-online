<?php
// Buscar últimos registros para o histórico
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "aqualife";

header('Content-Type: application/json');

$conn = new mysqli($servidor, $usuario, $senha, $banco);

if ($conn->connect_error) {
    echo json_encode([]);
    exit;
}

// Buscar últimos 10 registros
$sql = "SELECT * FROM valores ORDER BY idvalores DESC LIMIT 10";
$result = $conn->query($sql);

$historico = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $historico[] = $row;
    }
}

echo json_encode($historico);
$conn->close();
?>