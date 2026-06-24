<?php
require_once __DIR__ . '/includes/functions.php';

$user = require_auth();

$total = (int) db()->query("SELECT COUNT(*) FROM leads")->fetchColumn();

$converted = (int) db()->query(
    "SELECT COUNT(*) FROM leads
     WHERE status='Converted'"
)->fetchColumn();

$lost = (int) db()->query(
    "SELECT COUNT(*) FROM leads
     WHERE status='Lost'"
)->fetchColumn();

$conversionRate = $total > 0
    ? number_format(($converted / $total) * 100, 1)
    : '0';

$stmt = db()->query(
    "SELECT
        a.type,
        a.next_follow_up,
        l.name AS lead_name
     FROM activities a
     INNER JOIN leads l
        ON l.id = a.lead_id
     WHERE a.next_follow_up
     BETWEEN CURDATE()
     AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
     ORDER BY a.next_follow_up ASC"
);

$followUps = $stmt->fetchAll();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';

require __DIR__ . '/includes/header.php';
?>

<div class="container-fluid">

    <!-- KPI CARDS -->

    <div class="row g-4 mb-4">

        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">
                        Total Leads
                    </div>

                    <h2 class="fw-bold text-primary mt-2">
                        <?= $total ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">
                        Converted Leads
                    </div>

                    <h2 class="fw-bold text-success mt-2">
                        <?= $converted ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">
                        Lost Leads
                    </div>

                    <h2 class="fw-bold text-danger mt-2">
                        <?= $lost ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">
                        Conversion Rate
                    </div>

                    <h2 class="fw-bold text-warning mt-2">
                        <?= $conversionRate ?>%
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- FOLLOW UPS -->

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Upcoming Follow-Ups
            </h5>

            <a href="activities.php"
               class="btn btn-primary btn-sm">

                View All
            </a>

        </div>

        <div class="card-body">

            <?php if(!$followUps): ?>

                <div class="alert alert-info mb-0">

                    No follow-ups due in the next 7 days.

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>

                                <th>Lead Name</th>

                                <th>Activity Type</th>

                                <th>Follow-Up Date</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach($followUps as $item): ?>

                            <tr>

                                <td>

                                    <strong>
                                        <?= h($item['lead_name']) ?>
                                    </strong>

                                </td>

                                <td>

                                    <span class="badge bg-primary">

                                        <?= h($item['type']) ?>

                                    </span>

                                </td>

                                <td>

                                    <?= date(
                                        'd M Y',
                                        strtotime($item['next_follow_up'])
                                    ) ?>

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
