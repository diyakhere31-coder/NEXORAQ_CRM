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

<div class="container-fluid">

    <!-- KPI Cards -->

    <div class="row mb-4">

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <small class="text-muted">

                        Total Leads

                    </small>

                    <h2 class="fw-bold text-primary">

                        <?= $total ?>

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <small class="text-muted">

                        Converted

                    </small>

                    <h2 class="fw-bold text-success">

                        <?= $converted ?>

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <small class="text-muted">

                        Lost

                    </small>

                    <h2 class="fw-bold text-danger">

                        <?= $lost ?>

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <small class="text-muted">

                        Conversion Rate

                    </small>

                    <h2 class="fw-bold text-warning">

                        <?= $conversionRate ?>%

                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- Lead Status -->

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">

                Lead Status Summary

            </h4>

            <a href="reports.php?export=csv"
               class="btn btn-primary">

                Export CSV

            </a>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                    <tr>

                        <th>Status</th>

                        <th>Count</th>

                        <th>Progress</th>

                    </tr>

                    </thead>

                    <tbody>

                    <?php foreach($statusCounts as $status => $count): ?>

                        <?php

                        $width = $total > 0
                            ? round(($count/$total)*100)
                            : 0;

                        ?>

                        <tr>

                            <td>

                                <?php

                                $badge = "secondary";

                                if($status=="Converted")
                                    $badge="success";

                                elseif($status=="Lost")
                                    $badge="danger";

                                elseif($status=="Contacted")
                                    $badge="warning";

                                ?>

                                <span class="badge bg-<?= $badge ?>">

                                    <?= h($status) ?>

                                </span>

                            </td>

                            <td>

                                <strong>

                                    <?= $count ?>

                                </strong>

                            </td>

                            <td width="50%">

                                <div class="progress">

                                    <div
                                    class="progress-bar"
                                    style="width:<?= $width ?>%">

                                        <?= $width ?>%

                                    </div>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Monthly Trend -->

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white">

            <h4 class="mb-0">

                Monthly Lead Trend

            </h4>

        </div>

        <div class="card-body">

            <?php if(!$monthlyRows): ?>

                <div class="alert alert-info">

                    No monthly lead data available.

                </div>

            <?php else: ?>

            <div class="table-responsive">

                <table class="table table-striped">

                    <thead class="table-light">

                    <tr>

                        <th>Month</th>

                        <th>Total Leads</th>

                    </tr>

                    </thead>

                    <tbody>

                    <?php foreach($monthlyRows as $row): ?>

                        <tr>

                            <td>

                                <?= h($row['month_name']) ?>

                            </td>

                            <td>

                                <span class="badge bg-primary">

                                    <?= $row['total'] ?>

                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

