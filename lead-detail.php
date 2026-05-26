<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_auth();

$leadId = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT l.*, u.name AS owner_name FROM leads l INNER JOIN users u ON u.id = l.owner_id WHERE l.id = ? LIMIT 1');
$stmt->execute([$leadId]);
$lead = $stmt->fetch();

if (!$lead) {
    set_flash('Lead not found.', 'error');
    redirect('leads.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? 'Call';
    $note = trim($_POST['note'] ?? '');
    $nextFollowUp = $_POST['next_follow_up'] ?: null;

    if (!in_array($type, ['Call', 'Email', 'Meeting'], true)) {
        set_flash('Please choose a valid activity type.', 'error');
    } else {
        $stmt = db()->prepare('INSERT INTO activities (lead_id, type, note, next_follow_up) VALUES (?, ?, ?, ?)');
        $stmt->execute([$leadId, $type, $note, $nextFollowUp]);
        set_flash('Activity added.');
    }

    redirect('lead-detail.php?id=' . $leadId);
}

$activitiesStmt = db()->prepare('SELECT * FROM activities WHERE lead_id = ? ORDER BY created_at DESC');
$activitiesStmt->execute([$leadId]);
$activities = $activitiesStmt->fetchAll();
$flash = get_flash();

$pageTitle = 'Lead Detail';
$activePage = 'leads';
require __DIR__ . '/includes/header.php';
?>

<?php if ($flash): ?>
  <div class="flash <?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<section class="panel">
  <div class="panel-header">
    <div>
      <h2><?= h($lead['name']) ?></h2>
      <p class="muted">
        <?= h($lead['email']) ?> | <?= h($lead['phone']) ?> | Owner: <?= h($lead['owner_name']) ?>
      </p>
    </div>
    <span class="status <?= h($lead['status']) ?>"><?= h($lead['status']) ?></span>
  </div>
</section>

<section class="panel">
  <h2>Add Activity</h2>
  <form method="post" class="form-grid">
    <div class="field col-3">
      <label for="type">Type</label>
      <select id="type" name="type">
        <option>Call</option>
        <option>Email</option>
        <option>Meeting</option>
      </select>
    </div>
    <div class="field col-3">
      <label for="next_follow_up">Next Follow-up</label>
      <input id="next_follow_up" name="next_follow_up" type="date">
    </div>
    <div class="field col-6">
      <label for="note">Notes</label>
      <textarea id="note" name="note" rows="3"></textarea>
    </div>
    <button class="btn col-12" type="submit">Add Activity</button>
  </form>
</section>

<section class="panel">
  <h2>Activity Timeline</h2>
  <?php if (!$activities): ?>
    <p class="empty">No activities recorded for this lead.</p>
  <?php else: ?>
    <ul class="timeline">
      <?php foreach ($activities as $activity): ?>
        <li>
          <strong><?= h($activity['type']) ?></strong>
          <p><?= h($activity['note']) ?></p>
          <small>
            Next follow-up: <?= h($activity['next_follow_up'] ?: 'N/A') ?> |
            Created: <?= h(date('M d, Y', strtotime($activity['created_at']))) ?>
          </small>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
