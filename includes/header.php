<?php
/**
 * Cabeçalho e menu lateral compartilhados pelas páginas internas do portal.
 * Espera que $pageTitle e $activeMenu estejam definidos antes do include,
 * e que Auth::exigirLogin() já tenha sido chamado.
 */
$activeMenu = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'Portal B2B Núcleo') ?></title>
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<div class="app-shell">
  <aside class="sidebar">
    <div class="sidebar-logo">
      <span class="logo-mark"></span>
      PORTAL NÚCLEO
    </div>
    <nav class="sidebar-nav">
      <a href="/dashboard/index.php" class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
        <span class="nav-icon">◧</span> Dashboard BI
      </a>
      <a href="/pedidos/index.php" class="<?= $activeMenu === 'pedidos' ? 'active' : '' ?>">
        <span class="nav-icon">▤</span> Meus pedidos
      </a>
    </nav>
    <div class="sidebar-footer">
      <?= htmlspecialchars(Auth::nomeEmpresa()) ?><br>
      <a href="/auth/logout.php" style="color:var(--ink-faint)">sair</a>
    </div>
  </aside>

  <div class="main-area">
    <header class="topbar">
      <h1><?= htmlspecialchars($pageTitle ?? '') ?></h1>
      <div class="topbar-user">
        <span class="status-dot"></span> <?= htmlspecialchars(Auth::nomeEmpresa()) ?>
      </div>
    </header>
    <main class="content">
