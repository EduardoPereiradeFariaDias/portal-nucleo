<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

if (Auth::logado()) {
    header('Location: /dashboard/index.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $erro = 'Informe e-mail e senha.';
    } else {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM empresas WHERE email = ?");
        $stmt->execute([$email]);
        $empresa = $stmt->fetch();

        if ($empresa && password_verify($senha, $empresa['senha_hash'])) {
            Auth::login((int) $empresa['id'], $empresa['nome_fantasia']);
            header('Location: /dashboard/index.php');
            exit;
        } else {
            $erro = 'E-mail ou senha inválidos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portal B2B Núcleo — Login</title>
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<div class="login-shell">
  <div class="login-card">
    <div class="login-logo">
      <span class="logo-mark"></span>
      PORTAL NÚCLEO
    </div>
    <div class="login-sub">Acesse o painel da sua empresa parceira.</div>

    <?php if ($erro): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="field">
        <label for="email">E-mail corporativo</label>
        <input type="email" id="email" name="email" required placeholder="contato@suaempresa.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required placeholder="••••••••">
      </div>
      <button type="submit" class="btn btn-primary">Entrar no portal</button>
    </form>

    <div class="login-hint">
      acesso de demonstração ·<br>
      contato@andrade.com · contato@silvafilhos.com · contato@techoffice.com<br>
      senha: parceiro123
    </div>
  </div>
</div>

</body>
</html>
