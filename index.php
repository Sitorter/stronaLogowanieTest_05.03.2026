<?php
session_start();
require_once 'config.php';

$message = '';
$type    = 'info';

// ------------------- REJESTRACJA -------------------
if (isset($_POST['register'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $name     = trim($_POST['name'] ?? '');

    if (empty($email) || empty($password) || empty($name)) {
        $message = 'Wypełnij wszystkie pola';
        $type    = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Nieprawidłowy email';
        $type    = 'error';
    } elseif (strlen($password) < 6) {
        $message = 'Hasło musi mieć minimum 6 znaków';
        $type    = 'error';
    } else {
        // sprawdzamy czy email już istnieje
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $message = 'Ten email jest już zajęty';
            $type    = 'error';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hash]);

            $message = 'Rejestracja zakończona sukcesem! Możesz się zalogować.';
            $type    = 'success';
        }
    }
}

// ------------------- LOGOWANIE -------------------
if (isset($_POST['login'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $message = 'Wypełnij email i hasło';
        $type    = 'error';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: dashboard.php"); // ← zmień na swoją stronę po zalogowaniu
            exit;
        } else {
            $message = 'Nieprawidłowy email lub hasło';
            $type    = 'error';
        }
    }
}

// Jeśli już zalogowany → przekieruj
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Logowanie / Rejestracja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="card">
        <h1>Witaj!</h1>

        <?php if ($message): ?>
            <div class="alert alert-<?= $type ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- Zakładki -->
        <div class="tabs">
            <button class="tab active" data-tab="login">Zaloguj się</button>
            <button class="tab" data-tab="register">Zarejestruj się</button>
        </div>

        <!-- Formularz logowania -->
        <form id="login-form" class="form active" method="post">
            <input type="hidden" name="login" value="1">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="jan.kowalski@gmail.com" />
            </div>

            <div class="form-group">
                <label>Hasło</label>
                <input type="password" name="password" required placeholder="••••••••" />
            </div>

            <button type="submit" class="btn btn-primary">Zaloguj się</button>
        </form>

        <!-- Formularz rejestracji -->
        <form id="register-form" class="form" method="post">
            <input type="hidden" name="register" value="1">

            <div class="form-group">
                <label>Imię / Nick</label>
                <input type="text" name="name" required placeholder="Jan Kowalski" />
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="jan.kowalski@gmail.com" />
            </div>

            <div class="form-group">
                <label>Hasło</label>
                <input type="password" name="password" required placeholder="Minimum 6 znaków" />
            </div>

            <button type="submit" class="btn btn-primary">Utwórz konto</button>
        </form>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelectorAll('.tab');
        const forms = document.querySelectorAll('.form');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                forms.forEach(f => f.classList.remove('active'));

                tab.classList.add('active');
                document.getElementById(tab.dataset.tab + '-form').classList.add('active');
            });
        });
    });
</script>
</body>
</html>