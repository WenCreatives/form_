<?php
session_start();

$flash = null;
$panel = 'login-form';
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
if (isset($_SESSION['auth_panel'])) {
    $panel = $_SESSION['auth_panel'] . '-form';
    unset($_SESSION['auth_panel']);
}

$loggedIn = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login / Register</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-wrapper auth-wrapper">
    <?php if ($loggedIn): ?>
      <div class="auth-panel active">
        <h1>Logged in</h1>
        <p class="auth-hint">You are logged in as <strong><?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?></strong> (<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>).</p>
        <form action="auth.php" method="post">
          <input type="hidden" name="action" value="logout">
          <button type="submit">Logout</button>
        </form>
      </div>
    <?php else: ?>
    <div class="auth-tabs">
      <button type="button" class="auth-tab <?php echo $panel === 'login-form' ? 'active' : ''; ?>" data-tab="login">Login</button>
      <button type="button" class="auth-tab <?php echo $panel === 'register-form' ? 'active' : ''; ?>" data-tab="register">Register</button>
    </div>

    <?php if ($flash): ?>
      <div class="flash flash-<?php echo $flash['type']; ?>"><?php echo htmlspecialchars($flash['message']); ?></div>
    <?php endif; ?>

    <!-- Login form -->
    <div id="login-form" class="auth-panel <?php echo $panel === 'login-form' ? 'active' : ''; ?>">
      <h1>Welcome back</h1>
      <form action="auth.php" method="post" class="form">
        <input type="hidden" name="action" value="login">
        <div class="field">
          <label for="login-email">Email</label>
          <input type="email" id="login-email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>
        <div class="field">
          <label for="login-password">Password</label>
          <input type="password" id="login-password" name="password" placeholder="••••••••" required>
        </div>
        <div class="field forgot-row">
          <a href="#" class="forgot-link" id="show-forgot">Forgot password?</a>
        </div>
        <button type="submit">Login</button>
      </form>
    </div>

    <!-- Forgot password form -->
    <div id="forgot-form" class="auth-panel <?php echo $panel === 'forgot-form' ? 'active' : ''; ?>">
      <h1>Reset password</h1>
      <p class="auth-hint">Enter your email and we'll send you a reset link.</p>
      <form action="auth.php" method="post" class="form">
        <input type="hidden" name="action" value="forgot">
        <div class="field">
          <label for="forgot-email">Email</label>
          <input type="email" id="forgot-email" name="email" placeholder="you@example.com" required>
        </div>
        <button type="submit">Send reset link</button>
        <button type="button" class="btn-link" id="back-to-login">Back to login</button>
      </form>
    </div>

    <!-- Register form -->
    <div id="register-form" class="auth-panel <?php echo $panel === 'register-form' ? 'active' : ''; ?>">
      <h1>Create account</h1>
      <form action="auth.php" method="post" class="form">
        <input type="hidden" name="action" value="register">
        <div class="field">
          <label for="reg-name">Name</label>
          <input type="text" id="reg-name" name="name" placeholder="Your name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
        </div>
        <div class="field">
          <label for="reg-email">Email</label>
          <input type="email" id="reg-email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>
        <div class="field">
          <label for="reg-password">Password</label>
          <input type="password" id="reg-password" name="password" placeholder="••••••••" required>
        </div>
        <div class="field">
          <label for="reg-confirm">Confirm password</label>
          <input type="password" id="reg-confirm" name="confirm" placeholder="••••••••" required>
        </div>
        <button type="submit">Register</button>
      </form>
    </div>
    <?php endif; ?>
  </div>

  <script>
    (function () {
      var tabs = document.querySelectorAll('.auth-tab');
      var panels = document.querySelectorAll('.auth-panel');
      var showForgot = document.getElementById('show-forgot');
      var backToLogin = document.getElementById('back-to-login');

      function showPanel(panelId) {
        panels.forEach(function (p) {
          p.classList.toggle('active', p.id === panelId);
        });
        tabs.forEach(function (t) {
          t.classList.toggle('active', t.getAttribute('data-tab') === panelId.replace('-form', ''));
        });
      }

      if (tabs.length) {
        tabs.forEach(function (tab) {
          tab.addEventListener('click', function () {
            var tabName = this.getAttribute('data-tab');
            showPanel(tabName + '-form');
          });
        });
      }

      if (showForgot) {
        showForgot.addEventListener('click', function (e) {
          e.preventDefault();
          showPanel('forgot-form');
        });
      }

      if (backToLogin) {
        backToLogin.addEventListener('click', function () {
          showPanel('login-form');
        });
      }
    })();
  </script>
</body>
</html>
