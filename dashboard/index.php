<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

Auth::exigirLogin();

$pageTitle = 'Dashboard BI';
$activeMenu = 'dashboard';

$db = Database::getConnection();
$empresaId = Auth::empresaId();

// KPIs gerais da empresa logada
$totalPedidos = $db->prepare("SELECT COUNT(*) FROM pedidos WHERE empresa_id = ?");
$totalPedidos->execute([$empresaId]);
$totalPedidos = $totalPedidos->fetchColumn();

$valorTotal = $db->prepare("SELECT COALESCE(SUM(valor),0) FROM pedidos WHERE empresa_id = ?");
$valorTotal->execute([$empresaId]);
$valorTotal = $valorTotal->fetchColumn();

$emAndamento = $db->prepare("SELECT COUNT(*) FROM pedidos WHERE empresa_id = ? AND status = 'em_andamento'");
$emAndamento->execute([$empresaId]);
$emAndamento = $emAndamento->fetchColumn();

$concluidos = $db->prepare("SELECT COUNT(*) FROM pedidos WHERE empresa_id = ? AND status = 'concluido'");
$concluidos->execute([$empresaId]);
$concluidos = $concluidos->fetchColumn();

// Dados para o gráfico de vendas por mês (últimos 6 meses)
$stmt = $db->prepare("
    SELECT DATE_FORMAT(criado_em, '%Y-%m') AS mes, SUM(valor) AS total
    FROM pedidos
    WHERE empresa_id = ? AND criado_em >= NOW() - INTERVAL 6 MONTH
    GROUP BY mes
    ORDER BY mes ASC
");
$stmt->execute([$empresaId]);
$vendasPorMes = $stmt->fetchAll();

$labelsMeses = [];
$valoresMeses = [];
$mesesPt = ['01'=>'Jan','02'=>'Fev','03'=>'Mar','04'=>'Abr','05'=>'Mai','06'=>'Jun','07'=>'Jul','08'=>'Ago','09'=>'Set','10'=>'Out','11'=>'Nov','12'=>'Dez'];
foreach ($vendasPorMes as $row) {
    [$ano, $mes] = explode('-', $row['mes']);
    $labelsMeses[] = $mesesPt[$mes] . '/' . substr($ano, 2);
    $valoresMeses[] = (float) $row['total'];
}

// Dados para o gráfico de status dos pedidos
$stmt = $db->prepare("
    SELECT status, COUNT(*) AS total
    FROM pedidos
    WHERE empresa_id = ?
    GROUP BY status
");
$stmt->execute([$empresaId]);
$statusRows = $stmt->fetchAll();

$statusLabelsMap = [
    'pendente' => 'Pendente',
    'em_andamento' => 'Em andamento',
    'concluido' => 'Concluído',
    'cancelado' => 'Cancelado',
];
$statusLabels = [];
$statusValores = [];
foreach ($statusRows as $row) {
    $statusLabels[] = $statusLabelsMap[$row['status']] ?? $row['status'];
    $statusValores[] = (int) $row['total'];
}

require __DIR__ . '/../includes/header.php';
?>

<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-label">Total de pedidos</div>
    <div class="kpi-value"><?= $totalPedidos ?></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Valor total contratado</div>
    <div class="kpi-value accent">R$ <?= number_format($valorTotal, 2, ',', '.') ?></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Em andamento</div>
    <div class="kpi-value"><?= $emAndamento ?></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Concluídos</div>
    <div class="kpi-value ok"><?= $concluidos ?></div>
  </div>
</div>

<div class="chart-grid">
  <div class="chart-card">
    <h2>Volume contratado por mês (últimos 6 meses)</h2>
    <canvas id="chartVendas"></canvas>
  </div>
  <div class="chart-card">
    <h2>Pedidos por status</h2>
    <canvas id="chartStatus"></canvas>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
  const corAccent = '#d6e84c';
  const corLinha = '#2c3228';
  const corTexto = '#9aa192';

  Chart.defaults.font.family = "'IBM Plex Mono', monospace";
  Chart.defaults.color = corTexto;
  Chart.defaults.borderColor = corLinha;

  // Gráfico de vendas por mês
  new Chart(document.getElementById('chartVendas'), {
    type: 'bar',
    data: {
      labels: <?= json_encode($labelsMeses) ?>,
      datasets: [{
        label: 'Valor contratado (R$)',
        data: <?= json_encode($valoresMeses) ?>,
        backgroundColor: corAccent,
        borderRadius: 4,
        maxBarThickness: 48
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, grid: { color: corLinha } },
        x: { grid: { display: false } }
      }
    }
  });

  // Gráfico de status (donut)
  new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
      labels: <?= json_encode($statusLabels) ?>,
      datasets: [{
        data: <?= json_encode($statusValores) ?>,
        backgroundColor: ['#e8c25f', '#9aa192', '#6fcf97', '#e2766b'],
        borderColor: '#181c16',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 16 } }
      }
    }
  });
</script>

<?php if (count($labelsMeses) === 0): ?>
  <div class="panel mb-0" style="margin-top:24px;">
    <div class="empty-state">Ainda não há pedidos suficientes para gerar o histórico mensal.</div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
