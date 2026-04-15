<?php

require_once __DIR__ . '/../config/database.php';

// Listar todos os produtos
function listarProdutos($pdo)
{
    $sql = "SELECT * FROM produtos ORDER BY criado_em DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Buscar um produto pelo ID
function buscarProduto($pdo, $id)
{
    $sql = "SELECT * FROM produtos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Cadastrar novo produto
function criarProduto($pdo, $nome, $descricao, $preco)
{
    $sql = "INSERT INTO produtos (nome, descricao, preco) VALUES (:nome, :descricao, :preco)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'nome' => $nome,
        'descricao' => $descricao,
        'preco' => $preco,
    ]);
}

// Atualizar produto existente
function atualizarProduto($pdo, $id, $nome, $descricao, $preco)
{
    $sql = "UPDATE produtos SET nome = :nome, descricao = :descricao, preco = :preco WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id' => $id,
        'nome' => $nome,
        'descricao' => $descricao,
        'preco' => $preco,
    ]);
}

// Excluir produto
function excluirProduto($pdo, $id)
{
    $sql = "DELETE FROM produtos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
}
