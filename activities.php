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

<div class="container-fluid">

    <!-- Header Card -->

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <h3 class="mb-3 mb-md-0">
                    Activity Center
                </h3>

                <a href="activities.php?<?= h(http_build_query([
                    'search' => $search,
                    'export' => 'csv'
                ])) ?>"
                   class="btn btn-success">

                    <i class="bi bi-download"></i>
                    Export CSV

                </a>

            </div>

            <hr>

            <form method="get">

                <div class="row g-2">

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search lead name or activity note..."
                            value="<?= h($search) ?>">

                    </div>

                    <div class="col-md-2 d-grid">

                        <button class="btn btn-primary">

                            <i class="bi bi-search"></i>
                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- Activities Table -->

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">

            <h5 class="mb-0">

                Recent Activities

            </h5>

        </div>

        <div class="card-body">

            <?php if(!$activities): ?>

                <div class="alert alert-info mb-0">

                    No activities found.

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>

                                <th>Lead</th>

                                <th>Activity Type</th>

                                <th>Note</th>

                                <th>Next Follow-Up</th>

                                <th>Created Date</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach($activities as $activity): ?>

                                <tr>

                                    <td>

                                        <strong>

                                            <?= h($activity['lead_name']) ?>

                                        </strong>

                                    </td>

                                    <td>

                                        <?php

                                        $badge = 'bg-primary';

                                        if ($activity['type'] === 'Call')
                                            $badge = 'bg-success';

                                        elseif ($activity['type'] === 'Email')
                                            $badge = 'bg-warning text-dark';

                                        elseif ($activity['type'] === 'Meeting')
                                            $badge = 'bg-info text-dark';

                                        ?>

                                        <span class="badge <?= $badge ?>">

                                            <?= h($activity['type']) ?>

                                        </span>

                                    </td>

                                    <td>

                                        <?= h($activity['note']) ?>

                                    </td>

                                    <td>

                                        <?=
                                        $activity['next_follow_up']
                                        ? date(
                                            'd M Y',
                                            strtotime(
                                                $activity['next_follow_up']
                                            )
                                          )
                                        : '-'
                                        ?>

                                    </td>

                                    <td>

                                        <?= date(
                                            'd M Y',
                                            strtotime(
                                                $activity['created_at']
                                            )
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

    <!-- Pagination -->

    <div class="d-flex justify-content-center mt-4">

        <nav>

            <ul class="pagination">

                <?php for($i=1; $i <= $totalPages; $i++): ?>

                    <?php
                    $query = http_build_query([
                        'search' => $search,
                        'page' => $i
                    ]);
                    ?>

                    <li class="page-item <?= ($page == $i ? 'active' : '') ?>">

                        <a class="page-link"
                           href="activities.php?<?= h($query) ?>">

                            <?= $i ?>

                        </a>

                    </li>

                <?php endfor; ?>

            </ul>

        </nav>

    </div>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>