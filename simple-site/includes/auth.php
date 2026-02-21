<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/db.php';

function is_valid_email_simple($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function get_hash_password_simple($password) {
    $hash = "*" . sha1(sha1($password, true));
    return strtoupper($hash);
}

function register_account_simple($login, $email, $password) {
    global $DB_ACCOUNT;

    $login = trim($login);
    $email = trim($email);

    if ($login === '' || $email === '' || $password === '') {
        return array(false, 'Preencha todos os campos.');
    }

    if (!is_valid_email_simple($email)) {
        return array(false, 'Email invalido.');
    }

    $pdo = get_db_connection($DB_ACCOUNT);
    $check = $pdo->prepare('SELECT id FROM account WHERE login = :login OR email = :email LIMIT 1');
    $check->execute(array(':login' => $login, ':email' => $email));
    if ($check->fetch(PDO::FETCH_ASSOC)) {
        return array(false, 'Usuario ou email ja existe.');
    }

    $hash = get_hash_password_simple($password);
    $status = 'OK';
    $social_id = substr(md5($login . microtime(true)), 0, 7);

    $stmt = $pdo->prepare('INSERT INTO account(login, password, social_id, email, create_time, status) VALUES(:login, :password, :social_id, :email, NOW(), :status)');
    $ok = $stmt->execute(array(
        ':login' => $login,
        ':password' => $hash,
        ':social_id' => $social_id,
        ':email' => $email,
        ':status' => $status
    ));

    if (!$ok) {
        return array(false, 'Falha ao cadastrar.');
    }

    return array(true, 'Conta criada com sucesso.');
}

function login_account_simple($login, $password) {
    global $DB_ACCOUNT;

    $login = trim($login);
    if ($login === '' || $password === '') {
        return array(false, 'Informe login e senha.');
    }

    $pdo = get_db_connection($DB_ACCOUNT);
    $hash = get_hash_password_simple($password);

    if (is_valid_email_simple($login)) {
        $stmt = $pdo->prepare('SELECT id, login, email, coins, status FROM account WHERE email = :login AND password = :password LIMIT 1');
    } else {
        $stmt = $pdo->prepare('SELECT id, login, email, coins, status FROM account WHERE login = :login AND password = :password LIMIT 1');
    }

    $stmt->execute(array(':login' => $login, ':password' => $hash));
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        return array(false, 'Login ou senha incorretos.');
    }

    if ($row['status'] !== 'OK') {
        return array(false, 'Conta bloqueada.');
    }

    $_SESSION['account_id'] = (int)$row['id'];
    $_SESSION['account_login'] = $row['login'];
    return array(true, 'Login realizado.');
}

function get_account_info_simple($accountId) {
    global $DB_ACCOUNT;

    $pdo = get_db_connection($DB_ACCOUNT);
    $stmt = $pdo->prepare('SELECT id, login, email, coins, status FROM account WHERE id = :id LIMIT 1');
    $stmt->execute(array(':id' => $accountId));
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
