<?php
session_start(); // Iniciar sessão para o carrinho de compras

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $produto_id = $_POST['produto_id'];
    $quantidade = $_POST['quantidade'];

    // Verifica se o carrinho já existe
    if (!isset($_SESSION['carrinho'])) {
        $_SESSION['carrinho'] = [];
    }

    // Adiciona ou atualiza o item no carrinho
    $_SESSION['carrinho'][$produto_id] = $quantidade;

    echo json_encode(["mensagem" => "Produto adicionado ao carrinho"]);
}
?>
