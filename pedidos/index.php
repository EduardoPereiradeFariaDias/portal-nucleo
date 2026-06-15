<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

Auth::exigirLogin();

$pageTitle = 'Meus pedidos';
$activeMenu = 'pedidos';

$db = Database::getConnection();
$empresaId = Auth::empresaId();

// Exclusão (apenas pedidos pendentes podem ser cancelados pelo cliente)
if (isset($_GET['cancelar'])) {
    $id = (int) $_GET['cancelar'];
    $stmt = $db->prepare("UPDATE pedidos SET status = 'cancelado' WHERE id = ? AND empresa_id = ? AND status = 'pendente'");
    $stmt->execute([$id, $empresaId]);
    header('Location: /pedidos/index.php?msg=cancelado');
    exit;
}

$stmt = $db->prepare("SELECT * FROM pedidos WHERE empresa_id = ? ORDER BY criado_em DESC");
$stmt->execute([$empresaId]);
$pedidos = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-ok">
    <?php
      $messages = [
        'criado' => 'Solicitação enviada com sucesso. Nosso time vai analisar e dar andamento.',
        'cancelado' => 'Solicitação cancelada.',
      ];
      echo $messages[$_GET['msg']] ?? 'Operação realizada com sucesso.';
    ?>
  </div>
<?php endif; ?>

<div class="panel mb-0">
  <div class="panel-head">
    <h2>Meus pedidos</h2>
    <a href="/pedidos/form.php" class="btn btn-primary">+ Nova solicitação</a>
  </div>

  <?php if (count($pedidos) === 0): ?>
    <div class="empty-state">Você ainda não fez nenhuma solicitação. Clique em "Nova solicitação" para começar.</div>
  <?php else: ?>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Descrição</th>
        <th>Valor</th>
        <th>Status</th>
        <th>Data</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($pedidos as $pedido): ?>
      <tr>
        <td class="num">#<?= $pedido['id'] ?></td>
        <td><?= htmlspecialchars($pedido['descricao']) ?></td>
        <td class="num">R$ <?= number_format($pedido['valor'], 2, ',', '.') ?></td>
        <td>
          <?php
            $statusMap = [
              'pendente' => ['badge-warn', 'Pendente'],
              'em_andamento' => ['badge-neutral', 'Em andamento'],
              'concluido' => ['badge-ok', 'Concluído'],
              'cancelado' => ['badge-danger', 'Cancelado'],
            ];
            [$class, $label] = $statusMap[$pedido['status']];
          ?>
          <span class="badge <?= $class ?>"><?= $label ?></span>
        </td>
        <td class="text-dim"><?= date('d/m/Y', strtotime($pedido['criado_em'])) ?></td>
        <td class="actions-cell">
          <?php if ($pedido['status'] === 'pendente'): ?>
            <a href="/pedidos/index.php?cancelar=<?= $pedido['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Cancelar esta solicitação?')">Cancelar</a>
          <?php else: ?>
            <span class="text-dim" style="font-family:var(--font-display); font-size:12px;">—</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
