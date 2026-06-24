
<?php

$pageTitle = $pageTitle ?? 'NEXORAQ INTELLIGENT LEAD TRACKING SYSTEM';
$activePage = $activePage ?? '';
$user = $user ?? current_user();

$notificationCount = ['total' => 0];

if ($user) {

    try {

        $countStmt = db()->prepare(
            "SELECT COUNT(*) as total
             FROM notifications
             WHERE user_id = ?
             AND is_read = 0"
        );

        $countStmt->execute([$user['id']]);

        $notificationCount = $countStmt->fetch();

    } catch (Exception $e) {

        $notificationCount = ['total' => 0];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= h($pageTitle) ?></title>

    <link rel="stylesheet"
          href="assets/css/app.css">
          
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

<main class="content">
<?php if ($user): ?>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="bg-primary text-white vh-100 p-3 shadow"
         style="width:260px;position:fixed;">

        <h3 class="fw-bold mb-4">
            <i class="bi bi-lightning-charge-fill"></i>
            NEXORAQ
        </h3>

        <div class="nav flex-column">

            <a class="nav-link text-white <?= active_class($activePage,'dashboard') ?>"
               href="dashboard.php">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>

            <a class="nav-link text-white <?= active_class($activePage,'leads') ?>"
               href="leads.php">
                <i class="bi bi-people"></i>
                Leads
            </a>

            <a class="nav-link text-white <?= active_class($activePage,'activities') ?>"
               href="activities.php">
                <i class="bi bi-calendar-event"></i>
                Activities
            </a>

            <a class="nav-link text-white <?= active_class($activePage,'kanban') ?>"
               href="kanban.php">
                <i class="bi bi-kanban"></i>
                Pipeline
            </a>

            <a class="nav-link text-white <?= active_class($activePage,'reports') ?>"
               href="reports.php">
                <i class="bi bi-graph-up"></i>
                Reports
            </a>

            <a class="nav-link text-white <?= active_class($activePage,'settings') ?>"
               href="settings.php">
                <i class="bi bi-gear"></i>
                Settings
            </a>

            <a class="nav-link text-white d-flex justify-content-between align-items-center"
               href="notifications.php">

                <span>
                    <i class="bi bi-bell"></i>
                    Notifications
                </span>

                <?php if(($notificationCount['total'] ?? 0) > 0): ?>

                    <span class="badge bg-danger">
                        <?= $notificationCount['total'] ?>
                    </span>

                <?php endif; ?>

            </a>

        </div>

        <div class="position-absolute bottom-0 start-0 w-100 p-3 border-top border-light">

            <div class="mb-2">

                <strong><?= h($user['name']) ?></strong>

                <br>

                <small><?= h($user['role']) ?></small>

            </div>

            <a href="logout.php"
               class="btn btn-danger btn-sm w-100">

                Logout

            </a>

        </div>

    </div>

    <!-- Main Content -->
    <div class="flex-grow-1"
         style="margin-left:260px;">

        <!-- Topbar -->
        <nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">

            <div>

                <small class="text-muted">
                    NEXORAQ INTELLIGENT LEAD TRACKING SYSTEM
                </small>

                <h4 class="mb-0">
                    <?= h($pageTitle) ?>
                </h4>

            </div>

            <div class="ms-auto d-flex align-items-center gap-3">

                <!-- <input type="text"
                       class="form-control"
                       placeholder="Search leads..."
                       style="width:250px;"> -->

                <div class="dropdown">

                    <button class="btn btn-light dropdown-toggle"
                            data-bs-toggle="dropdown">

                        <i class="bi bi-person-circle"></i>
                        <?= h($user['name']) ?>

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <a class="dropdown-item"
                               href="settings.php">
                                Profile
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="logout.php">
                                Logout
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </nav>

        <div class="container-fluid p-4">

            <main>

<?php endif; ?>
