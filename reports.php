<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_auth();

$statusCounts = count_leads_by_status();
$total = array_sum($statusCounts);
$converted = $statusCounts['Converted'];
$lost = $statusCounts['Lost'];
$conversionRate = $total > 0 ? number_format(($converted / $total) * 100, 1) : '0';

if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="report.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Status', 'Count']);
    foreach ($statusCounts as $status => $count) {
        fputcsv($out, [$status, $count]);
    }
    fclose($out);
    exit;
}

$monthlyRows = db()->query(
    "SELECT DATE_FORMAT(created_at, '%b %Y') AS month_name, COUNT(*) AS total
     FROM leads
     GROUP BY YEAR(created_at), MONTH(created_at), month_name
     ORDER BY YEAR(created_at), MONTH(created_at)"
)->fetchAll();

$pageTitle = 'Reports & Analytics';
$activePage = 'reports';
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
    <h2>Lead Status Summary</h2>
    <a class="btn" href="reports.php?export=csv">Export CSV</a>
  </div>
  <table>
    <thead>
      <tr>
        <th>Status</th>
        <th>Count</th>
        <th>Overview</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($statusCounts as $status => $count): ?>
        <?php $width = $total > 0 ? max(4, (int) round(($count / $total) * 100)) : 4; ?>
        <tr>
          <td><span class="status <?= h($status) ?>"><?= h($status) ?></span></td>
          <td><?= $count ?></td>
          <td><div class="bar" style="width: <?= $width ?>%;"></div></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

<section class="panel">
  <h2>Monthly Lead Trend</h2>
  <?php if (!$monthlyRows): ?>
    <p class="empty">No monthly lead data available.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Month</th>
          <th>Leads</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($monthlyRows as $row): ?>
          <tr>
            <td><?= h($row['month_name']) ?></td>
            <td><?= (int) $row['total'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
