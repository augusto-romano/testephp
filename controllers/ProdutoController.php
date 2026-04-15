<?php

require_once __DIR__ . '/../models/Produto.php';



$acao = isset($_GET['acao']) ? $_GET['acao'] : 'listar';

//  LISTAR
if ($acao === 'listar') {

    $produtos = listarProdutos($pdo);
    $mensagem = isset($_SESSION['mensagem']) ? $_SESSION['mensagem'] : null;
    $tipo_mensagem = isset($_SESSION['tipo_mensagem']) ? $_SESSION['tipo_mensagem'] : 'success';
    unset($_SESSION['mensagem'], $_SESSION['tipo_mensagem']);

    require __DIR__ . '/../views/produtos/lista.php';
}

//  CRIAR
elseif ($acao === 'criar') {

    $erros = [];
    $nome = '';
    $descricao = '';
    $preco = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = trim($_POST['nome']);
        $descricao = trim($_POST['descricao']);
        $preco = trim($_POST['preco']);

        // Validação
        if ($nome === '') {
            $erros[] = 'O campo Nome é obrigatório.';
        }
        if ($preco === '' || !is_numeric($preco) || $preco < 0) {
            $erros[] = 'O campo Preço deve ser um valor numérico válido.';
        }

        if (empty($erros)) {
            criarProduto($pdo, $nome, $descricao, $preco);
            $_SESSION['mensagem'] = 'Produto cadastrado com sucesso!';
            $_SESSION['tipo_mensagem'] = 'success';
            header('Location: index.php');
            exit;
        }
    }

    $titulo = 'Novo Produto';
    $acaoForm = 'index.php?acao=criar';
    require __DIR__ . '/../views/produtos/formulario.php';
}

// EDITAR
elseif ($acao === 'editar') {

    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $produto = buscarProduto($pdo, $id);

    if (!$produto) {
        $_SESSION['mensagem'] = 'Produto não encontrado.';
        $_SESSION['tipo_mensagem'] = 'danger';
        header('Location: index.php');
        exit;
    }

    $erros = [];
    $nome = $produto['nome'];
    $descricao = $produto['descricao'];
    $preco = $produto['preco'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = trim($_POST['nome']);
        $descricao = trim($_POST['descricao']);
        $preco = trim($_POST['preco']);

        // Validação
        if ($nome === '') {
            $erros[] = 'O campo Nome é obrigatório.';
        }
        if ($preco === '' || !is_numeric($preco) || $preco < 0) {
            $erros[] = 'O campo Preço deve ser um valor numérico válido.';
        }

        if (empty($erros)) {
            atualizarProduto($pdo, $id, $nome, $descricao, $preco);
            $_SESSION['mensagem'] = 'Produto atualizado com sucesso!';
            $_SESSION['tipo_mensagem'] = 'success';
            header('Location: index.php');
            exit;
        }
    }

    $titulo = 'Editar Produto';
    $acaoForm = 'index.php?acao=editar&id=' . $id;
    require __DIR__ . '/../views/produtos/formulario.php';
}

//  EXCLUIR 
elseif ($acao === 'excluir') {

    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    if ($id > 0) {
        excluirProduto($pdo, $id);
        $_SESSION['mensagem'] = 'Produto excluído com sucesso!';
        $_SESSION['tipo_mensagem'] = 'success';
    } else {
        $_SESSION['mensagem'] = 'Produto não encontrado.';
        $_SESSION['tipo_mensagem'] = 'danger';
    }

    header('Location: index.php');
    exit;
}
