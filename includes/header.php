<?php
$pageTitle = $pageTitle ?? 'NEXORAQ INTELLIGENT LEAD TRACKING SYSTEM';
$activePage = $activePage ?? '';
$user = $user ?? current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?></title>
  <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<?php if ($user): ?>
<aside class="sidebar">
  <a class="brand" href="dashboard.php">
    <span class="brand-mark">N</span>
    <span>NEXORAQ</span>
  </a>
  <nav class="nav">
    <a class="nav-link<?= active_class($activePage, 'dashboard') ?>" href="dashboard.php">Dashboard</a>
    <a class="nav-link<?= active_class($activePage, 'leads') ?>" href="leads.php">Leads</a>
    <a class="nav-link<?= active_class($activePage, 'activities') ?>" href="activities.php">Activities</a>
    <a class="nav-link<?= active_class($activePage, 'reports') ?>" href="reports.php">Reports</a>
    <a class="nav-link<?= active_class($activePage, 'settings') ?>" href="settings.php">Settings</a>
  </nav>
  <div class="sidebar-footer">
    <div>
      <strong><?= h($user['name']) ?></strong>
      <small><?= h($user['role']) ?></small>
    </div>
    <a class="logout" href="logout.php">Logout</a>
  </div>
</aside>
<div class="shell">
  <header class="topbar">
    <div>
      <p class="eyebrow">NEXORAQ CRM</p>
      <h1><?= h($pageTitle) ?></h1>
    </div>
  </header>
  <main class="content">
<?php endif; ?>
