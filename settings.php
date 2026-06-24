<?php
require_once __DIR__ . '/includes/functions.php';

$user = require_auth();

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'reset'
) {

    db()->exec('DELETE FROM activities');
    db()->exec('DELETE FROM leads');

    set_flash(
        'CRM data cleared successfully.',
        'success'
    );

    redirect('settings.php');
}

$flash = get_flash();

$pageTitle = 'Settings';
$activePage = 'settings';

require __DIR__ . '/includes/header.php';
?>

<div class="container-fluid">

    <!-- PAGE TITLE -->

    <div class="row mb-4">

        <div class="col">

            <h2 class="fw-bold">
                ⚙ Settings
            </h2>

            <p class="text-muted">
                Manage your account and CRM system preferences.
            </p>

        </div>

    </div>

    <!-- FLASH MESSAGE -->

    <?php if ($flash): ?>

        <div class="alert alert-<?= $flash['type'] == 'error' ? 'danger' : 'success' ?> alert-dismissible fade show">

            <?= h($flash['message']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>

    <div class="row">

        <!-- PROFILE CARD -->

        <div class="col-lg-6 mb-4">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">
                        👤 User Profile
                    </h5>

                </div>

                <div class="card-body">

                    <div class="text-center mb-4">

                        <div
                            class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                            style="
                                width:90px;
                                height:90px;
                                font-size:36px;
                                font-weight:bold;
                            ">

                            <?= strtoupper(substr($user['name'],0,1)) ?>

                        </div>

                    </div>

                    <table class="table table-bordered align-middle">

                        <tr>

                            <th width="35%">
                                Name
                            </th>

                            <td>
                                <?= h($user['name']) ?>
                            </td>

                        </tr>

                        <tr>

                            <th>
                                Email
                            </th>

                            <td>
                                <?= h($user['email']) ?>
                            </td>

                        </tr>

                        <tr>

                            <th>
                                Role
                            </th>

                            <td>

                                <span class="badge bg-success">

                                    <?= h($user['role']) ?>

                                </span>

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

        <!-- SYSTEM CARD -->

        <div class="col-lg-6 mb-4">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-danger text-white">

                    <h5 class="mb-0">
                        🗑 System Maintenance
                    </h5>

                </div>

                <div class="card-body">

                    <div class="alert alert-warning">

                        <strong>Warning!</strong>

                        <hr>

                        Resetting CRM data will permanently delete:

                        <ul class="mt-2 mb-0">

                            <li>All Leads</li>

                            <li>All Activities</li>

                            <li>Pipeline Data</li>

                        </ul>

                        <br>

                        User accounts will remain safe.

                    </div>

                    <form
                        method="post"
                        onsubmit="return confirm('Are you sure you want to clear all CRM data?');">

                        <input
                            type="hidden"
                            name="action"
                            value="reset">

                        <div class="d-grid">

                            <button
                                class="btn btn-danger btn-lg"
                                type="submit">

                                🗑 Reset CRM Data

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <!-- SYSTEM INFO -->

    <div class="row">

        <div class="col-12">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-dark text-white">

                    <h5 class="mb-0">
                        📊 System Information
                    </h5>

                </div>

                <div class="card-body">

                    <div class="row text-center">

                        <div class="col-md-4 mb-3">

                            <h3 class="text-primary">
                                PHP
                            </h3>

                            <p class="text-muted">

                                <?= phpversion() ?>

                            </p>

                        </div>

                        <div class="col-md-4 mb-3">

                            <h3 class="text-success">
                                MySQL
                            </h3>

                            <p class="text-muted">

                                Connected

                            </p>

                        </div>

                        <div class="col-md-4 mb-3">

                            <h3 class="text-info">
                                NEXORAQ
                            </h3>

                            <p class="text-muted">

                                Version 1.0

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>