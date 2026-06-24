<?php

require_once __DIR__ . '/includes/functions.php';

if (current_user()) {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (
        empty($name) ||
        empty($email) ||
        empty($password)
    ) {

        $error = "Please fill all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email address.";

    } elseif ($password != $confirm) {

        $error = "Passwords do not match.";

    } elseif (strlen($password) < 6) {

        $error = "Password must be at least 6 characters.";

    } else {

        $check = db()->prepare(
            "SELECT id
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $check->execute([$email]);

        if ($check->fetch()) {

            $error = "Email already exists.";

        } else {

            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = db()->prepare(
                "INSERT INTO users
                (name,email,password_hash,role)
                VALUES
                (?,?,?,'Sales User')"
            );

            $stmt->execute([
                $name,
                $email,
                $hash
            ]);

            $success = "Account created successfully.";

        }

    }

}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>NEXORAQ CRM | Sign Up</title>

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

    body{

        background:linear-gradient(
        135deg,
        #0f172a,
        #1e3a8a,
        #2563eb);

        min-height:100vh;

        display:flex;
        align-items:center;
    }

    .logo-box{

        width:70px;
        height:70px;

        background:rgba(255,255,255,.2);

        border-radius:18px;

        display:flex;
        align-items:center;
        justify-content:center;

        font-size:30px;
    }

    .card{

        border:none;

        border-radius:25px;

        overflow:hidden;
    }

    .form-control{

        height:50px;
    }

    .btn-primary{

        background:linear-gradient(
        135deg,
        #2563eb,
        #7c3aed);

        border:none;

        font-weight:bold;
    }

    .btn-primary:hover{

        opacity:.9;
    }

    @media(max-width:768px){

        .left-panel{

            display:none;
        }

    }

    </style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-10">

<div class="card shadow-lg">

<div class="row g-0">

<!-- LEFT -->

<div
class="col-md-6 p-5 text-white left-panel"
style="background:linear-gradient(135deg,#2563eb,#7c3aed);">

<div class="logo-box mb-4">

<i class="bi bi-person-plus-fill"></i>

</div>

<h2 class="fw-bold">

Join NEXORAQ

</h2>

<p class="mt-3">

Create your CRM account and manage leads smarter.

</p>

<hr>

<ul class="list-unstyled">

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

<!-- RIGHT -->

<div class="col-md-6 p-5">

<h3 class="fw-bold">

Create Account

</h3>

<p class="text-muted mb-4">

Register to start using NEXORAQ CRM

</p>

<?php if($error): ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php endif; ?>

<?php if($success): ?>

<div class="alert alert-success">

<?= $success ?>

<br><br>

<a
href="login.php"
class="btn btn-success btn-sm">

Go to Login

</a>

</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Full Name

</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-person"></i>

</span>

<input
type="text"
name="name"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">

Email

</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-envelope"></i>

</span>

<input
type="email"
name="email"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">

Password

</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-lock"></i>

</span>

<input
type="password"
name="password"
class="form-control"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">

Confirm Password

</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-shield-lock"></i>

</span>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

</div>

<button
class="btn btn-primary w-100 py-3">

<i class="bi bi-person-check"></i>

Create Account

</button>

</form>

<div class="text-center mt-4">

Already have an account?

<a
href="login.php"
class="text-decoration-none fw-bold">

Login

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