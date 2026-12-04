<?php
/** Funciones de apoyo: sesión, escape HTML, mensajes flash y token CSRF. */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function obtenerFlash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function csrfCampo(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrfValido(): bool
{
    return !empty($_SESSION['csrf'])
        && isset($_POST['csrf'])
        && is_string($_POST['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

function redirigir(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Toma de $_POST solo los campos indicados, garantizando que sean texto. */
function datosPost(array $campos): array
{
    $salida = [];
    foreach ($campos as $campo) {
        if (isset($_POST[$campo])) {
            $salida[$campo] = is_string($_POST[$campo]) ? $_POST[$campo] : '';
        }
    }
    return $salida;
}

function claseActiva(string $actual, string $pagina): string
{
    return $actual === $pagina ? ' active' : '';
}

function dinero(?string $valor): string
{
    return '$' . number_format((float)$valor, 2);
}
