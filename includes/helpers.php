<?php
/**
 * includes/helpers.php
 * Funções auxiliares: autenticação, formatação, CSRF, carrinho.
 */
require_once __DIR__ . '/../config/db.php';

function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function money(float $v): string {
    return number_format($v, 2, ',', '.') . ' Kz';
}

function user(): ?array {
    return $_SESSION['user'] ?? null;
}
function isAdmin(): bool {
    return (user()['tipo'] ?? '') === 'admin';
}
function requireLogin(string $redirect = 'login.php'): void {
    if (!user()) { header("Location: $redirect"); exit; }
}
function requireAdmin(): void {
    if (!isAdmin()) { header('Location: ../login.php'); exit; }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        die('Sessão expirada. Recarregue a página.');
    }
}

function flash(string $key, ?string $msg = null) {
    if ($msg === null) {
        $m = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $m;
    }
    $_SESSION['flash'][$key] = $msg;
}

/** Carrinho em sessão */
function cart(): array { return $_SESSION['cart'] ?? []; }
function cart_count(): int {
    return array_sum(array_column(cart(), 'qty'));
}
function cart_total(): float {
    $t = 0;
    foreach (cart() as $i) $t += $i['preco'] * $i['qty'];
    return $t;
}
function cart_add(int $pid, int $qty = 1): void {
    $p = db()->prepare("SELECT * FROM products WHERE id=?");
    $p->execute([$pid]);
    $row = $p->fetch();
    if (!$row) return;
    $c = cart();
    if (isset($c[$pid])) $c[$pid]['qty'] += $qty;
    else $c[$pid] = ['id'=>$pid,'nome'=>$row['nome'],'preco'=>(float)$row['preco'],'imagem'=>$row['imagem'],'qty'=>$qty];
    $_SESSION['cart'] = $c;
}
function cart_set(int $pid, int $qty): void {
    $c = cart();
    if ($qty <= 0) unset($c[$pid]);
    elseif (isset($c[$pid])) $c[$pid]['qty'] = $qty;
    $_SESSION['cart'] = $c;
}
function cart_remove(int $pid): void {
    $c = cart();
    unset($c[$pid]);
    $_SESSION['cart'] = $c;
}
function cart_clear(): void { $_SESSION['cart'] = []; }

function gen_order_code(): string {
    return 'BP-' . date('Y') . '-' . str_pad((string)random_int(1, 99999), 5, '0', STR_PAD_LEFT);
}

function estado_label(string $e): string {
    return [
        'recebido'    => 'Recebido',
        'em_analise'  => 'Em análise',
        'producao'    => 'Em produção',
        'montagem'    => 'Montagem',
        'acabamento'  => 'Acabamento',
        'pronto'      => 'Pronto para entrega',
        'entregue'    => 'Entregue',
    ][$e] ?? $e;
}

function product_image(?string $name): string {
    // Retorna SVG placeholder se imagem não existir
    if ($name && file_exists(__DIR__ . '/../uploads/products/' . $name)) {
        return 'uploads/products/' . $name;
    }
    return 'assets/images/placeholder.svg';
}
