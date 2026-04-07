<?php
include '../includes/db.php'; // Incluindo a conexão com o banco de dados

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
        if (password_verify($senha, $usuario['senha'])) {
            echo json_encode(["mensagem" => "Login bem-sucedido!"]);
            // Você pode iniciar uma sessão ou retornar um token aqui
        } else {
            echo json_encode(["erro" => "Senha incorreta."]);
        }
    } else {
        echo json_encode(["erro" => "Usuário não encontrado."]);
    }

    $stmt->close();
    $conn->close();
}
?>
