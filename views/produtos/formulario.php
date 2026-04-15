<?php require __DIR__ . '/../layout.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <h2 class="mb-3"><?= htmlspecialchars($titulo) ?></h2>

        <!-- para exibir erros de validação -->
        <?php if (!empty($erros)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($erros as $erro): ?>
                        <li><?= htmlspecialchars($erro) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Formulário -->
        <form action="<?= htmlspecialchars($acaoForm) ?>" method="POST">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nome" name="nome"
                       value="<?= htmlspecialchars($nome) ?>" required maxlength="255">
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" name="descricao"
                          rows="3"><?= htmlspecialchars($descricao) ?></textarea>
            </div>

            <div class="mb-3">
                <label for="preco" class="form-label">Preço (R$) <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="preco" name="preco"
                       value="<?= htmlspecialchars($preco) ?>" step="0.01" min="0" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../footer.php'; ?>
