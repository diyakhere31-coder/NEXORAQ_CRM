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
<div class="alert alert-<?= $flash['type'] == 'error' ? 'danger' : 'success' ?> alert-dismissible fade show">
    <?= h($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                <?= h($lead['name']) ?>
            </h2>

            <p class="text-muted mb-0">
                Lead Details & Activity History
            </p>
        </div>

        <a href="leads.php" class="btn btn-outline-dark">
            ← Back to Leads
        </a>

    </div>

    <div class="row">

        <!-- Lead Information -->

        <div class="col-lg-4 mb-4">

            <div class="card shadow-sm border-0 rounded-4">

                <div class="card-header bg-primary text-white rounded-top-4">

                    <h5 class="mb-0">
                        Lead Information
                    </h5>

                </div>

                <div class="card-body">

                    <p>
                        <strong>Name:</strong><br>
                        <?= h($lead['name']) ?>
                    </p>

                    <p>
                        <strong>Email:</strong><br>
                        <?= h($lead['email']) ?>
                    </p>

                    <p>
                        <strong>Phone:</strong><br>
                        <?= h($lead['phone']) ?>
                    </p>

                    <p>
                        <strong>Owner:</strong><br>
                        <?= h($lead['owner_name']) ?>
                    </p>

                    <p>
                        <strong>Status:</strong><br>

                        <?php

                        $badge = "secondary";

                        if($lead['status']=="Converted")
                            $badge="success";

                        elseif($lead['status']=="Lost")
                            $badge="danger";

                        elseif($lead['status']=="Contacted")
                            $badge="warning";

                        elseif($lead['status']=="Qualified")
                            $badge="info";

                        ?>

                        <span class="badge bg-<?= $badge ?> fs-6">
                            <?= h($lead['status']) ?>
                        </span>

                    </p>

                </div>

            </div>

        </div>

        <!-- Add Activity -->

        <div class="col-lg-8 mb-4">

            <div class="card shadow-sm border-0 rounded-4">

                <div class="card-header bg-success text-white rounded-top-4">

                    <h5 class="mb-0">
                        Add New Activity
                    </h5>

                </div>

                <div class="card-body">

                    <form method="post">

                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <label class="form-label">

                                    Activity Type

                                </label>

                                <select
                                    name="type"
                                    class="form-select">

                                    <option>Call</option>

                                    <option>Email</option>

                                    <option>Meeting</option>

                                </select>

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">

                                    Next Follow Up

                                </label>

                                <input
                                    type="date"
                                    name="next_follow_up"
                                    class="form-control">

                            </div>

                            <div class="col-md-12 mb-3">

                                <label class="form-label">

                                    Notes

                                </label>

                                <textarea
                                    name="note"
                                    rows="4"
                                    class="form-control"
                                    placeholder="Write activity details..."></textarea>

                            </div>

                        </div>

                        <button
                            class="btn btn-success">

                            Save Activity

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <!-- Timeline -->

    <div class="card shadow-sm border-0 rounded-4">

        <div class="card-header bg-dark text-white rounded-top-4">

            <h5 class="mb-0">
                Activity Timeline
            </h5>

        </div>

        <div class="card-body">

            <?php if (!$activities): ?>

                <div class="text-center text-muted py-4">

                    <h5>
                        No activities available
                    </h5>

                    <p>
                        Add the first activity for this lead.
                    </p>

                </div>

            <?php else: ?>

                <div class="timeline">

                    <?php foreach ($activities as $activity): ?>

                        <div class="card mb-3 border-start border-4 border-primary">

                            <div class="card-body">

                                <div class="d-flex justify-content-between">

                                    <h5 class="fw-bold">

                                        <?= h($activity['type']) ?>

                                    </h5>

                                    <small class="text-muted">

                                        <?= date(
                                            'd M Y',
                                            strtotime($activity['created_at'])
                                        ) ?>

                                    </small>

                                </div>

                                <p class="mt-2 mb-2">

                                    <?= h($activity['note']) ?>

                                </p>

                                <span class="badge bg-secondary">

                                    Next Follow-up:
                                    <?= h($activity['next_follow_up'] ?: 'N/A') ?>

                                </span>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
