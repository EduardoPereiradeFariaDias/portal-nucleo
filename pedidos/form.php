<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

Auth::exigirLogin();

$db = Database::getConnection();
$empresaId = Auth::empresaId();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descricao = trim($_POST['descricao'] ?? '');
    $valor = (float) ($_POST['valor'] ?? 0);

    if ($descricao === '' || $valor <= 0) {
        $erro = 'Descreva a solicitação e informe um valor estimado maior que zero.';
    } else {
        $stmt = $db->prepare(
            "INSERT INTO pedidos (empresa_id, descricao, valor, status) VALUES (?, ?, ?, 'pendente')"
        );
        $stmt->execute([$empresaId, $descricao, $valor]);
        header('Location: /pedidos/index.php?msg=criado');
        exit;
    }
}

$pageTitle = 'Nova solicitação';
$activeMenu = 'pedidos';

require __DIR__ . '/../includes/header.php';
?>

<?php if ($erro): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>

<div class="panel mb-0">
  <div class="panel-head">
    <h2>Nova solicitação de serviço</h2>
    <a href="/pedidos/index.php" class="btn btn-sm">Voltar</a>
  </div>

  <form method="POST">
    <div class="form-grid full">
      <div class="field">
        <label for="descricao">Descreva o que sua empresa precisa</label>
        <input type="text" id="descricao" name="descricao" required
               value="<?= htmlspecialchars($_POST['descricao'] ?? '') ?>"
               placeholder="Ex.: Integração com novo fornecedor via API">
      </div>
      <div class="field">
        <label for="valor">Valor estimado (R$)</label>
        <input type="number" id="valor" name="valor" step="0.01" min="0.01" required
               value="<?= htmlspecialchars($_POST['valor'] ?? '') ?>"
               placeholder="Caso não saiba o valor exato, informe uma estimativa">
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Enviar solicitação</button>
      <a href="/pedidos/index.php" class="btn">Cancelar</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
