<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_auth();

$total = (int) db()->query('SELECT COUNT(*) FROM leads')->fetchColumn();
$converted = (int) db()->query("SELECT COUNT(*) FROM leads WHERE status = 'Converted'")->fetchColumn();
$lost = (int) db()->query("SELECT COUNT(*) FROM leads WHERE status = 'Lost'")->fetchColumn();
$conversionRate = $total > 0 ? number_format(($converted / $total) * 100, 1) : '0';

$stmt = db()->query(
    "SELECT a.type, a.next_follow_up, l.name AS lead_name
     FROM activities a
     INNER JOIN leads l ON l.id = a.lead_id
     WHERE a.next_follow_up BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
     ORDER BY a.next_follow_up ASC, a.created_at DESC"
);
$followUps = $stmt->fetchAll();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
require __DIR__ . '/includes/header.php';
?>

<section class="metrics">
  <article class="metric">
    <span class="muted">Total Leads</span>
    <strong><?= $total ?></strong>
  </article>
  <article class="metric">
    <span class="muted">Converted</span>
    <strong><?= $converted ?></strong>
  </article>
  <article class="metric">
    <span class="muted">Lost</span>
    <strong><?= $lost ?></strong>
  </article>
  <article class="metric">
    <span class="muted">Conversion Rate</span>
    <strong><?= $conversionRate ?>%</strong>
  </article>
</section>

<section class="panel">
  <div class="panel-header">
    <h2>Upcoming Follow-ups</h2>
    <a class="btn secondary small" href="activities.php">View all</a>
  </div>
  <?php if (!$followUps): ?>
    <p class="empty">No follow-ups due in the next 7 days.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Lead</th>
          <th>Type</th>
          <th>Next Follow-up</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($followUps as $item): ?>
          <tr>
            <td><?= h($item['lead_name']) ?></td>
            <td><?= h($item['type']) ?></td>
            <td><?= h($item['next_follow_up']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
