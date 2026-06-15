<?php
/**
 * Controle de sessão e autenticação do Portal B2B.
 * Inclua este arquivo no início de páginas que exigem login.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Auth
{
    public static function logado(): bool
    {
        return isset($_SESSION['empresa_id']);
    }

    public static function exigirLogin(): void
    {
        if (!self::logado()) {
            header('Location: /auth/login.php');
            exit;
        }
    }

    public static function empresaId(): ?int
    {
        return $_SESSION['empresa_id'] ?? null;
    }

    public static function nomeEmpresa(): string
    {
        return $_SESSION['empresa_nome'] ?? '';
    }

    public static function login(int $id, string $nome): void
    {
        $_SESSION['empresa_id'] = $id;
        $_SESSION['empresa_nome'] = $nome;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}
