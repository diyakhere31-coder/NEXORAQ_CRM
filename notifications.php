<?php

require_once __DIR__ . '/includes/functions.php';

$user = require_auth();

$stmt = db()->prepare(
    "SELECT *
     FROM notifications
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$user['id']]);

$notifications = $stmt->fetchAll();

$pageTitle = 'Notifications';
$activePage = 'notifications';

require __DIR__ . '/includes/header.php';

?>

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="row mb-4">

        <div class="col-md-6">

            <h2 class="fw-bold">
                🔔 Notifications
            </h2>

            <p class="text-muted">
                Stay updated with your CRM activities.
            </p>

        </div>

        <div class="col-md-6 text-end">

            <span class="badge bg-primary fs-6">

                <?= count($notifications) ?>

                Notifications

            </span>

        </div>

    </div>

    <?php if (!$notifications): ?>

        <div class="card shadow-sm border-0">

            <div class="card-body text-center py-5">

                <div style="font-size:70px;">
                    🔔
                </div>

                <h4 class="mt-3">

                    No Notifications

                </h4>

                <p class="text-muted">

                    You don't have any notifications yet.

                </p>

            </div>

        </div>

    <?php else: ?>

        <?php foreach ($notifications as $notification): ?>

            <?php

            $icon = "🔔";

            if (($notification['type'] ?? '') == 'success') {
                $icon = "✅";
            }

            if (($notification['type'] ?? '') == 'info') {
                $icon = "ℹ️";
            }

            if (($notification['type'] ?? '') == 'warning') {
                $icon = "⚠️";
            }

            if (($notification['type'] ?? '') == 'error') {
                $icon = "❌";
            }

            ?>

            <div class="card shadow-sm border-0 mb-3 <?= !$notification['is_read'] ? 'border-start border-5 border-primary' : '' ?>">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">

                        <div class="d-flex">

                            <div
                                class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3"
                                style="width:55px;height:55px;font-size:24px;">

                                <?= $icon ?>

                            </div>

                            <div>

                                <h5 class="mb-1 fw-bold">

                                    <?= htmlspecialchars($notification['title']) ?>

                                    <?php if (!$notification['is_read']): ?>

                                        <span class="badge bg-danger ms-2">

                                            New

                                        </span>

                                    <?php endif; ?>

                                </h5>

                                <p class="text-muted mb-2">

                                    <?= htmlspecialchars($notification['message']) ?>

                                </p>

                                <small class="text-secondary">

                                    🕒

                                    <?= date(
                                        'd M Y, h:i A',
                                        strtotime($notification['created_at'])
                                    ) ?>

                                </small>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?php

$stmt = db()->prepare(
    "UPDATE notifications
     SET is_read = 1
     WHERE user_id = ?"
);

$stmt->execute([$user['id']]);

?>

<?php require __DIR__ . '/includes/footer.php'; ?>