<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_auth();

$search = trim($_GET['search'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 5;
$offset = ($page - 1) * $perPage;

$where = '';
$params = [];
if ($search !== '') {
    $where = 'WHERE l.name LIKE ? OR a.note LIKE ?';
    $params = ['%' . $search . '%', '%' . $search . '%'];
}

if (($_GET['export'] ?? '') === 'csv') {
    $stmt = db()->prepare(
        "SELECT l.name AS lead_name, a.type, a.note, a.next_follow_up, a.created_at
         FROM activities a
         INNER JOIN leads l ON l.id = a.lead_id
         {$where}
         ORDER BY a.created_at DESC"
    );
    $stmt->execute($params);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="activities.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Lead', 'Type', 'Note', 'Next Follow-Up', 'Date']);
    foreach ($stmt as $row) {
        fputcsv($out, [$row['lead_name'], $row['type'], $row['note'], $row['next_follow_up'], $row['created_at']]);
    }
    fclose($out);
    exit;
}

$countStmt = db()->prepare(
    "SELECT COUNT(*)
     FROM activities a
     INNER JOIN leads l ON l.id = a.lead_id
     {$where}"
);
$countStmt->execute($params);
$totalRows = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$stmt = db()->prepare(
    "SELECT a.*, l.name AS lead_name
     FROM activities a
     INNER JOIN leads l ON l.id = a.lead_id
     {$where}
     ORDER BY a.created_at DESC
     LIMIT {$perPage} OFFSET {$offset}"
);
$stmt->execute($params);
$activities = $stmt->fetchAll();

$pageTitle = 'Activity Center';
$activePage = 'activities';
require __DIR__ . '/includes/header.php';
?>

<section class="panel">
  <div class="panel-header">
    <h2>Activities</h2>
    <a class="btn" href="activities.php?<?= h(http_build_query(['search' => $search, 'export' => 'csv'])) ?>">Export CSV</a>
  </div>
  <form method="get" class="searchbar">
    <input name="search" value="<?= h($search) ?>" placeholder="Search by lead or note...">
    <button class="btn secondary" type="submit">Search</button>
  </form>
</section>

<section class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Lead</th>
        <th>Type</th>
        <th>Note</th>
        <th>Next Follow-Up</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$activities): ?>
        <tr><td colspan="5" class="empty">No activities found.</td></tr>
      <?php endif; ?>
      <?php foreach ($activities as $activity): ?>
        <tr>
          <td><?= h($activity['lead_name']) ?></td>
          <td><span class="status"><?= h($activity['type']) ?></span></td>
          <td><?= h($activity['note']) ?></td>
          <td><?= h($activity['next_follow_up'] ?: '-') ?></td>
          <td><?= h(date('M d, Y', strtotime($activity['created_at']))) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

<nav class="pagination">
  <?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <?php $query = http_build_query(['search' => $search, 'page' => $i]); ?>
    <?= $i === $page ? '<span class="current">' . $i . '</span>' : '<a href="activities.php?' . h($query) . '">' . $i . '</a>' ?>
  <?php endfor; ?>
</nav>

<?php require __DIR__ . '/includes/footer.php'; ?>
