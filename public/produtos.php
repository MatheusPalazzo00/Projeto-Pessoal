<?php
include '../includes/db.php'; // Incluindo a conexão com o banco de dados

$sql = "SELECT * FROM produtos";
$result = $conn->query($sql);

$produtos = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $produtos[] = $row;
    }
}

echo json_encode($produtos);

$conn->close();
?>
