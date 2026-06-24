<?php
require_once __DIR__ . '/includes/functions.php';

if (current_user()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare(
        "SELECT id, name, email, password_hash, role
         FROM users
         WHERE email = ?
         LIMIT 1"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {

        $error = "Invalid email or password.";

    } else {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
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

  <title>NEXORAQ CRM | Login</title>

  <!-- Bootstrap -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    body {
      background: linear-gradient(135deg,
          #0f172a,
          #1e3a8a,
          #2563eb);

      min-height: 100vh;

      display: flex;
      align-items: center;
      justify-content: center;

      font-family: Arial, Helvetica, sans-serif;
    }

    .login-card {

      width: 100%;
      max-width: 420px;

      background: #fff;

      border-radius: 20px;

      padding: 40px;

      box-shadow:
        0 20px 50px rgba(0, 0, 0, .25);
    }

    .logo-box {

      width: 80px;
      height: 80px;

      margin: auto;

      border-radius: 20px;

      background: linear-gradient(135deg,
          #2563eb,
          #7c3aed);

      display: flex;
      align-items: center;
      justify-content: center;

      color: #fff;

      font-size: 34px;

      margin-bottom: 20px;
    }

    .form-control {

      height: 50px;

      border-radius: 12px;
    }

    .btn-login {

      height: 50px;

      border-radius: 12px;

      font-weight: bold;

      font-size: 17px;

      background: linear-gradient(135deg,
          #2563eb,
          #7c3aed);

      border: none;
    }

    .btn-login:hover {

      opacity: .9;
    }

    .footer-text {

      color: #64748b;

      font-size: 14px;
    }
  </style>

</head>

<body>

  <div class="container">

    <div class="row justify-content-center">

      <div class="col-lg-10">

        <div class="card border-0 shadow-lg overflow-hidden rounded-4">

          <div class="row g-0">

            <!-- LEFT PANEL -->

            <div class="col-md-6 text-white p-5" style="
                         background:linear-gradient(
                         135deg,
                         #2563eb,
                         #7c3aed
                         );">

              <div class="logo-box mb-4">

                <i class="bi bi-bar-chart-fill"></i>

              </div>

              <h2 class="fw-bold">

                Welcome to NEXORAQ

              </h2>

              <p class="mt-3">

                Intelligent Lead Tracking System

              </p>

              <hr>

              <ul class="list-unstyled mt-4">

                <li class="mb-3">
                  ✅ Lead Management
                </li>

                <li class="mb-3">
                  ✅ Kanban Pipeline
                </li>

                <li class="mb-3">
                  ✅ Activity Tracking
                </li>

                <li class="mb-3">
                  ✅ Reports & Analytics
                </li>

                <li>
                  ✅ Real-time Notifications
                </li>

              </ul>

            </div>

            <!-- RIGHT PANEL -->

            <div class="col-md-6 p-5">

              <h3 class="fw-bold mb-2">

                Sign In

              </h3>

              <p class="text-muted mb-4">

                Login to access your CRM dashboard

              </p>

              <?php if (!empty($error)): ?>

              <div class="alert alert-danger">

                <?= h($error) ?>

              </div>

              <?php endif; ?>

              <form method="POST">

                <div class="mb-3">

                  <label class="form-label">

                    Email Address

                  </label>

                  <div class="input-group">

                    <span class="input-group-text">

                      <i class="bi bi-envelope"></i>

                    </span>

                    <input type="email" name="email" class="form-control" placeholder="Enter your email"
                      value="<?= h($_POST['email'] ?? '') ?>" required>

                  </div>

                </div>

                <div class="mb-4">

                  <label class="form-label">

                    Password

                  </label>

                  <div class="input-group">

                    <span class="input-group-text">

                      <i class="bi bi-lock"></i>

                    </span>

                    <input type="password" name="password" class="form-control" placeholder="Enter your password"
                      required>

                  </div>

                </div>

                <button type="submit" class="btn btn-primary w-100 py-3">

                  <i class="bi bi-box-arrow-in-right"></i>

                  Login

                </button>

              </form>

              <div class="text-center mt-4 text-muted">

                © <?= date('Y') ?>

                NEXORAQ CRM

              </div>
              <div class="text-center mt-4">

                Don't have an account?

                <a href="signup.php" class="fw-bold text-decoration-none">

                  Create Account

                </a>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

</body>

</html>