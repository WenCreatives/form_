<?php
session_start();
require_once __DIR__ . '/config.php';

function redirect(string $url, string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    header('Location: ' . $url);
    exit;
}

function setPanel(string $panel): void {
    $_SESSION['auth_panel'] = $panel;
}

$action = $_POST['action'] ?? '';
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
$indexUrl = ($baseUrl === '' ? '' : $baseUrl) . '/index.php';

if ($action === 'register') {
    setPanel('register');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!$name || !$email || !$password || !$confirm) {
        redirect($indexUrl, 'error', 'All fields are required.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirect($indexUrl, 'error', 'Please enter a valid email address.');
    }
    if (strlen($password) < 6) {
        redirect($indexUrl, 'error', 'Password must be at least 6 characters.');
    }
    if ($password !== $confirm) {
        redirect($indexUrl, 'error', 'Passwords do not match.');
    }

    $conn = getDb();
    $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()) {
        $stmt->close();
        $conn->close();
        redirect($indexUrl, 'error', 'An account with this email already exists.');
    }
    $stmt->close();

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $name, $email, $hash);
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        require_once __DIR__ . '/mail.php';
        sendWelcomeEmail($email, $name);
        setPanel('login');
        redirect($indexUrl, 'success', 'Account created. Check your email for a welcome message. You can log in now.');
    }
    $err = $stmt->error ?: $conn->error;
    $stmt->close();
    $conn->close();
    redirect($indexUrl, 'error', 'Registration failed. ' . ($err ? $err : 'Please try again.'));
}

if ($action === 'login') {
    setPanel('login');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        redirect($indexUrl, 'error', 'Email and password are required.');
    }

    $conn = getDb();
    $stmt = $conn->prepare('SELECT id, name, email, password FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        redirect($indexUrl, 'success', 'Welcome back, ' . htmlspecialchars($user['name']) . '!');
    }
    redirect($indexUrl, 'error', 'Invalid email or password.');
}

if ($action === 'forgot') {
    setPanel('forgot');
    $email = trim($_POST['email'] ?? '');
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirect($indexUrl, 'error', 'Please enter a valid email address.');
    }

    $conn = getDb();
    $stmt = $conn->prepare('SELECT id, name FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour
        $upd = $conn->prepare('UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?');
        $upd->bind_param('sss', $token, $expires, $email);
        $upd->execute();
        $upd->close();
        require_once __DIR__ . '/mail.php';
        sendResetPasswordEmail($email, $user['name'], $token);
    }
    $stmt->close();
    $conn->close();
    redirect($indexUrl, 'success', 'If that email is registered, we sent a password reset link. Check your inbox.');
}

if ($action === 'logout') {
    session_destroy();
    header('Location: ' . $indexUrl);
    exit;
}

redirect($indexUrl, 'error', 'Invalid request.');
