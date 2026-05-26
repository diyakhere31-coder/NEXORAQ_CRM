<?php
require_once __DIR__ . '/includes/functions.php';

if (current_user()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $stmt = db()->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $error = 'Invalid credentials';
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['expires_at'] = time() + SESSION_LIFETIME;
        redirect('dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NEXORAQ | Login</title>
  <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="login-page">
  <section class="login-card">
    <p class="eyebrow">Lead intelligence</p>
    <h1>NEXORAQ</h1>
    <p class="muted">Sign in to manage leads, follow-ups, and reports.</p>

    <?php if ($error): ?>
      <div class="flash error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">
      <div class="field col-12">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= h($_POST['email'] ?? '') ?>" required>
      </div>
      <div class="field col-12">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
      </div>
      <button class="btn col-12" type="submit">Login</button>
    </form>
  </section>
</body>
</html>
