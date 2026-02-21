<?php
require_once __DIR__ . '/../includes/auth.php';

$message = null;
$is_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    if ($action === 'register') {
        $login = isset($_POST['user']) ? $_POST['user'] : '';
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        list($ok, $msg) = register_account_simple($login, $email, $password);
        $message = $msg;
        $is_error = !$ok;
    }

    if ($action === 'login') {
        $login = isset($_POST['login']) ? $_POST['login'] : '';
        $password = isset($_POST['login_password']) ? $_POST['login_password'] : '';
        list($ok, $msg) = login_account_simple($login, $password);
        $message = $msg;
        $is_error = !$ok;
    }
}
?>

<section class="card">
    <h1>Cadastro</h1>
    <?php if ($message) { ?>
        <p class="notice <?php echo $is_error ? 'error' : 'success'; ?>"><?php echo $message; ?></p>
    <?php } ?>
    <form class="form" action="?p=cadastro" method="post">
        <input type="hidden" name="action" value="register">
        <label>Usuario
            <input type="text" name="user" placeholder="Seu usuario">
        </label>
        <label>Email
            <input type="email" name="email" placeholder="email@exemplo.com">
        </label>
        <label>Senha
            <input type="password" name="password" placeholder="********">
        </label>
        <button type="submit">Criar Conta</button>
    </form>
</section>

<section class="card" style="margin-top: 16px;">
    <h1>Login</h1>
    <form class="form" action="?p=cadastro" method="post">
        <input type="hidden" name="action" value="login">
        <label>Usuario ou Email
            <input type="text" name="login" placeholder="Seu usuario ou email">
        </label>
        <label>Senha
            <input type="password" name="login_password" placeholder="********">
        </label>
        <button type="submit">Entrar</button>
    </form>
</section>
