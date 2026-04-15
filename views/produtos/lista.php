<?php require __DIR__ . '/../layout.php'; ?>

<!-- Mensagem de sucesso/erro -->
<?php if (!empty($mensagem)): ?>
    <div class="alert alert-<?= htmlspecialchars($tipo_mensagem) ?> alert-dismissible fade show">
        <?= htmlspecialchars($mensagem) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Produtos</h2>
    <a href="index.php?acao=criar" class="btn btn-success">+ Novo Produto</a>
</div>

<!-- Lista de produtos -->
<?php if (empty($produtos)): ?>
    <div class="alert alert-info">Nenhum produto cadastrado.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Preço</th>
                    <th>Criado em</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['nome']) ?></td>
                        <td><?= htmlspecialchars($p['descricao'] ?? '—') ?></td>
                        <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($p['criado_em'])) ?></td>
                        <td class="text-center">
                            <a href="index.php?acao=editar&id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                            <a href="index.php?acao=excluir&id=<?= $p['id'] ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../footer.php'; ?>
