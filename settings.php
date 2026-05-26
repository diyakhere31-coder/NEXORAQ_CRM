<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reset') {
    db()->exec('DELETE FROM activities');
    db()->exec('DELETE FROM leads');
    set_flash('CRM data cleared.');
    redirect('settings.php');
}

$flash = get_flash();
$pageTitle = 'Settings';
$activePage = 'settings';
require __DIR__ . '/includes/header.php';
?>

<?php if ($flash): ?>
  <div class="flash <?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<section class="panel">
  <h2>User Profile</h2>
  <table>
    <tbody>
      <tr>
        <th>Name</th>
        <td><?= h($user['name']) ?></td>
      </tr>
      <tr>
        <th>Email</th>
        <td><?= h($user['email']) ?></td>
      </tr>
      <tr>
        <th>Role</th>
        <td><?= h($user['role']) ?></td>
      </tr>
    </tbody>
  </table>
</section>

<section class="panel">
  <h2>System</h2>
  <p class="muted">Resetting CRM data deletes leads and their activities. User accounts stay in MySQL.</p>
  <form method="post">
    <input type="hidden" name="action" value="reset">
    <button class="btn danger" type="submit">Reset CRM Data</button>
  </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
