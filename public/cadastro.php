<?php
include '../includes/db.php'; // Incluindo a conexão com o banco de dados

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nome, $email, $senha);

    if ($stmt->execute()) {
        echo json_encode(["mensagem" => "Cadastro realizado com sucesso!"]);
    } else {
        echo json_encode(["erro" => "Erro ao cadastrar usuário."]);
    }

    $stmt->close();
    $conn->close();
}
?>
