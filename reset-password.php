<?php
session_start();
require_once __DIR__ . '/config.php';

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
$indexUrl = ($baseUrl === '' ? '' : $baseUrl) . '/index.php';

$token = trim($_GET['token'] ?? $_POST['token'] ?? '');
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $token) {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
    if (!$password || !$confirm) {
        $error = 'Please fill in both password fields.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $conn = getDb();
        $stmt = $conn->prepare('SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()');
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if (!$user) {
            $stmt->close();
            $conn->close();
            $error = 'This reset link is invalid or has expired. Request a new one.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $conn->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?');
            $upd->bind_param('si', $hash, $user['id']);
            $upd->execute();
            $upd->close();
            $stmt->close();
            $conn->close();
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Your password has been reset. You can now log in.'];
            $_SESSION['auth_panel'] = 'login';
            header('Location: ' . $indexUrl);
            exit;
        }
    }
}

if (!$token && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Invalid reset link.'];
    header('Location: ' . $indexUrl);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset password</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-wrapper auth-wrapper">
    <h1>Set new password</h1>
    <?php if ($error): ?>
      <div class="flash flash-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form action="reset-password.php" method="post" class="form">
      <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
      <div class="field">
        <label for="password">New password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required minlength="6">
      </div>
      <div class="field">
        <label for="confirm">Confirm password</label>
        <input type="password" id="confirm" name="confirm" placeholder="••••••••" required minlength="6">
      </div>
      <button type="submit">Reset password</button>
    </form>
    <p class="auth-hint" style="margin-top: 1rem; text-align: center;">
      <a href="index.php" class="forgot-link">Back to login</a>
    </p>
  </div>
</body>
</html>
