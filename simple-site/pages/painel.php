<?php
require __DIR__ . '/../includes/auth.php';

if (!isset($_SESSION['account_id'])) {
    echo '<section class="card"><h1>Painel</h1><p class="notice error">Voce precisa estar logado.</p><p><a href="?p=cadastro">Ir para login</a></p></section>';
    return;
}

$info = get_account_info_simple($_SESSION['account_id']);
?>

<section class="card">
    <h1>Painel do Usuario</h1>
    <?php if (!$info) { ?>
        <p class="notice error">Conta nao encontrada.</p>
    <?php } else { ?>
        <table class="table">
            <tbody>
                <tr><td>ID</td><td><?php echo (int)$info['id']; ?></td></tr>
                <tr><td>Login</td><td><?php echo htmlspecialchars($info['login']); ?></td></tr>
                <tr><td>Email</td><td><?php echo htmlspecialchars($info['email']); ?></td></tr>
                <tr><td>Coins</td><td><?php echo (int)$info['coins']; ?></td></tr>
                <tr><td>Status</td><td><?php echo htmlspecialchars($info['status']); ?></td></tr>
            </tbody>
        </table>
    <?php } ?>
</section>
