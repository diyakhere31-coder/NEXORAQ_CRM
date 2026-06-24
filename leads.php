<?php
require_once __DIR__ . '/includes/functions.php';

$user = require_auth();

$allowedStatuses = statuses();

$flash = get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    if ($action === 'save') {

        $id = (int) ($_POST['id'] ?? 0);

        $name = trim($_POST['name'] ?? '');

        $email = trim($_POST['email'] ?? '');

        $phone = trim($_POST['phone'] ?? '');

        $status = $_POST['status'] ?? 'New';

        $priority_level = $_POST['priority_level'] ?? 'Medium';

        if (
            !$name ||
            !$email ||
            !in_array($status, $allowedStatuses, true)
        ) {

            set_flash(
                'Please provide valid lead information.',
                'error'
            );

        }

        // UPDATE LEAD
        elseif ($id > 0) {

            $stmt = db()->prepare(
                'UPDATE leads
                 SET
                 name = ?,
                 email = ?,
                 phone = ?,
                 status = ?,
                 priority_level = ?
                 WHERE id = ?'
            );

            $stmt->execute([
                $name,
                $email,
                $phone,
                $status,
                $priority_level,
                $id
            ]);

            set_flash('Lead updated.');

        }

        // INSERT LEAD
        else {

            $stmt = db()->prepare(
                'INSERT INTO leads
                (name, email, phone,
                 status, priority_level, owner_id)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );

            $stmt->execute([
                $name,
                $email,
                $phone,
                $status,
                $priority_level,
                $user['id']
            ]);

            
            create_notification(
                $user['id'],
                'New Lead Added',
                'A new lead "' . $name . '" was added.',
                'success'
            );

            set_flash('Lead added.');

        }
    }

    // STATUS UPDATE
    if ($action === 'status') {

        $id = (int) ($_POST['id'] ?? 0);

        $status = $_POST['status'] ?? '';

        if (
            $id > 0 &&
            in_array($status, $allowedStatuses, true)
        ) {

            $stmt = db()->prepare(
                'UPDATE leads
                 SET status = ?
                 WHERE id = ?'
            );

            $stmt->execute([$status, $id]);


          create_notification(
              $user['id'],
              'Lead Status Updated',
              'Lead moved to "' . $status . '" stage.',
              'info'
          );

          set_flash('Status changed.');


        }
    }

    // DELETE LEAD
    if ($action === 'delete') {

        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {

            $stmt = db()->prepare(
                'DELETE FROM leads
                 WHERE id = ?'
            );

            $stmt->execute([$id]);

            set_flash('Lead deleted.');
        }
    }

    redirect('leads.php');
}

// EDIT LEAD
$editLead = null;

if (isset($_GET['edit'])) {

    $stmt = db()->prepare(
        'SELECT * FROM leads
         WHERE id = ?
         LIMIT 1'
    );

    $stmt->execute([(int) $_GET['edit']]);

    $editLead = $stmt->fetch() ?: null;
}

// SEARCH & FILTER
$search = trim($_GET['search'] ?? '');

$filter = $_GET['status'] ?? '';

$page = max(1, (int) ($_GET['page'] ?? 1));

$perPage = 5;

$offset = ($page - 1) * $perPage;

$where = [];

$params = [];

if ($search !== '') {

    $where[] = 'l.name LIKE ?';

    $params[] = '%' . $search . '%';
}

if (
    $filter !== '' &&
    in_array($filter, $allowedStatuses, true)
) {

    $where[] = 'l.status = ?';

    $params[] = $filter;
}

$whereSql = $where
    ? 'WHERE ' . implode(' AND ', $where)
    : '';

$countStmt = db()->prepare(
    "SELECT COUNT(*) FROM leads l {$whereSql}"
);

$countStmt->execute($params);

$totalRows = (int) $countStmt->fetchColumn();

$totalPages = max(
    1,
    (int) ceil($totalRows / $perPage)
);

$stmt = db()->prepare(
    "SELECT l.*, u.name AS owner_name
     FROM leads l
     INNER JOIN users u
     ON u.id = l.owner_id
     {$whereSql}
     ORDER BY l.created_at DESC
     LIMIT {$perPage}
     OFFSET {$offset}"
);

$stmt->execute($params);

$leads = $stmt->fetchAll();

$pageTitle = 'Leads Pipeline';

$activePage = 'leads';

require __DIR__ . '/includes/header.php';
?>

<?php if ($flash): ?>

<div class="flash <?= h($flash['type']) ?>">
    <?= h($flash['message']) ?>
</div>

<?php endif; ?>

<!-- ADD / EDIT FORM -->
<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-white">

        <h4 class="mb-0">

            <?= $editLead ? 'Edit Lead' : 'Add New Lead' ?>

        </h4>

    </div>

    <div class="card-body">

        <form method="post">

            <input type="hidden" name="action" value="save">

            <input type="hidden"
                   name="id"
                   value="<?= h((string)($editLead['id'] ?? '')) ?>">

            <div class="row g-3">

                <div class="col-md-3">

                    <label class="form-label">

                        Lead Name

                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="<?= h($editLead['name'] ?? '') ?>"
                           required>

                </div>

                <div class="col-md-3">

                    <label class="form-label">

                        Email

                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= h($editLead['email'] ?? '') ?>"
                           required>

                </div>

                <div class="col-md-2">

                    <label class="form-label">

                        Phone

                    </label>

                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="<?= h($editLead['phone'] ?? '') ?>">

                </div>

                <div class="col-md-2">

                    <label class="form-label">

                        Status

                    </label>

                    <select name="status"
                            class="form-select">

                        <?php foreach($allowedStatuses as $status): ?>

                            <option value="<?= h($status) ?>"
                                <?= (($editLead['status'] ?? 'New') === $status)
                                    ? 'selected'
                                    : '' ?>>

                                <?= h($status) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="col-md-2">

                    <label class="form-label">

                        Priority

                    </label>

                    <select name="priority_level"
                            class="form-select">

                        <option value="Low">Low</option>

                        <option value="Medium"
                            selected>

                            Medium

                        </option>

                        <option value="High">

                            High

                        </option>

                    </select>

                </div>

                <div class="col-12">

                    <button class="btn btn-primary">

                        <?= $editLead
                            ? 'Update Lead'
                            : 'Add Lead' ?>

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>


<!-- TABLE -->
<div class="card shadow-sm border-0">

    <div class="card-header bg-white d-flex justify-content-between align-items-center">

        <h4 class="mb-0">

            Lead Pipeline

        </h4>

        <form method="get" class="d-flex gap-2">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search lead..."
                   value="<?= h($search) ?>">

            <select name="status"
                    class="form-select">

                <option value="">

                    All Status

                </option>

                <?php foreach($allowedStatuses as $status): ?>

                    <option value="<?= h($status) ?>"
                        <?= ($filter === $status)
                            ? 'selected'
                            : '' ?>>

                        <?= h($status) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button class="btn btn-primary">

                Search

            </button>

        </form>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>Name</th>

                        <th>Status</th>

                        <th>Priority</th>

                        <th>Owner</th>

                        <th width="250">

                            Actions

                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php if(!$leads): ?>

                        <tr>

                            <td colspan="5"
                                class="text-center">

                                No leads found

                            </td>

                        </tr>

                    <?php endif; ?>

                    <?php foreach($leads as $lead): ?>

                    <tr>

                        <td>

                            <strong>

                                <?= h($lead['name']) ?>

                            </strong>

                            <br>

                            <small class="text-muted">

                                <?= h($lead['email']) ?>

                            </small>

                        </td>

                        <td>

                            <form method="post"
                                  class="d-flex gap-2">

                                <input type="hidden"
                                       name="action"
                                       value="status">

                                <input type="hidden"
                                       name="id"
                                       value="<?= $lead['id'] ?>">

                                <select name="status"
                                        class="form-select form-select-sm">

                                    <?php foreach($allowedStatuses as $status): ?>

                                    <option value="<?= h($status) ?>"
                                        <?= $lead['status'] === $status
                                            ? 'selected'
                                            : '' ?>>

                                        <?= h($status) ?>

                                    </option>

                                    <?php endforeach; ?>

                                </select>

                                <button class="btn btn-sm btn-outline-primary">

                                    Save

                                </button>

                            </form>

                        </td>

                        <td>

                            <?php if($lead['priority_level'] === 'High'): ?>

                                <span class="badge bg-danger">

                                    High

                                </span>

                            <?php elseif($lead['priority_level'] === 'Medium'): ?>

                                <span class="badge bg-warning text-dark">

                                    Medium

                                </span>

                            <?php else: ?>

                                <span class="badge bg-success">

                                    Low

                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <?= h($lead['owner_name']) ?>

                        </td>

                        <td>

                            <div class="btn-group">

                                <a href="leads.php?edit=<?= $lead['id'] ?>"
                                   class="btn btn-sm btn-outline-warning">

                                    Edit

                                </a>

                                <a href="lead-detail.php?id=<?= $lead['id'] ?>"
                                   class="btn btn-sm btn-outline-info">

                                    View

                                </a>

                            </div>

                            <form method="post"
                                  class="d-inline">

                                <input type="hidden"
                                       name="action"
                                       value="delete">

                                <input type="hidden"
                                       name="id"
                                       value="<?= $lead['id'] ?>">

                                <button class="btn btn-sm btn-outline-danger">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- PAGINATION -->

<nav class="mt-4">

    <ul class="pagination justify-content-center">

        <?php for($i=1;$i<=$totalPages;$i++): ?>

            <?php
            $query = http_build_query([
                'search'=>$search,
                'status'=>$filter,
                'page'=>$i
            ]);
            ?>

            <li class="page-item <?= ($i==$page)?'active':'' ?>">

                <a class="page-link"
                   href="leads.php?<?= h($query) ?>">

                    <?= $i ?>

                </a>

            </li>

        <?php endfor; ?>

    </ul>

</nav>


<?php require __DIR__ . '/includes/footer.php'; ?>
