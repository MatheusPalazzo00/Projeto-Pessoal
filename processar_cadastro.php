<?php
// Configurações do banco de dados
$servername = "localhost";
$username = "root"; 
$password = "1234"; 
$dbname = "projeto";

// Conexão com o banco de dados
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificando a conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Recebe os dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

// Hash da senha - para segurança
$hashed_senha = password_hash($senha, PASSWORD_DEFAULT);

// Prepara a consulta SQL para inserir os dados na tabela
$sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$hashed_senha')";

if ($conn->query($sql) === TRUE) {
    // Cadastro realizado com sucesso
    echo "Cadastro realizado com sucesso!";
    
    // Redireciona para a página de login após 3 segundos
    header("refresh:3; url=Login.html");
} else {
    // Erro ao inserir os dados
    echo "Erro ao cadastrar o usuário: " . $conn->error;
}

// Fecha a conexão com o banco de dados
$conn->close();
?>
