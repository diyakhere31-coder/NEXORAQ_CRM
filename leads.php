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

        if (!$name || !$email || !in_array($status, $allowedStatuses, true)) {
            set_flash('Please provide a valid lead name, email, and status.', 'error');
        } elseif ($id > 0) {
            $stmt = db()->prepare('UPDATE leads SET name = ?, email = ?, phone = ?, status = ? WHERE id = ?');
            $stmt->execute([$name, $email, $phone, $status, $id]);
            set_flash('Lead updated.');
        } else {
            $stmt = db()->prepare('INSERT INTO leads (name, email, phone, status, owner_id) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$name, $email, $phone, $status, $user['id']]);
            set_flash('Lead added.');
        }
    }

    if ($action === 'status') {
        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if ($id > 0 && in_array($status, $allowedStatuses, true)) {
            $stmt = db()->prepare('UPDATE leads SET status = ? WHERE id = ?');
            $stmt->execute([$status, $id]);
            set_flash('Status changed.');
        }
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = db()->prepare('DELETE FROM leads WHERE id = ?');
            $stmt->execute([$id]);
            set_flash('Lead deleted.');
        }
    }

    redirect('leads.php');
}

$editLead = null;
if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM leads WHERE id = ? LIMIT 1');
    $stmt->execute([(int) $_GET['edit']]);
    $editLead = $stmt->fetch() ?: null;
}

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
if ($filter !== '' && in_array($filter, $allowedStatuses, true)) {
    $where[] = 'l.status = ?';
    $params[] = $filter;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = db()->prepare("SELECT COUNT(*) FROM leads l {$whereSql}");
$countStmt->execute($params);
$totalRows = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$stmt = db()->prepare(
    "SELECT l.*, u.name AS owner_name
     FROM leads l
     INNER JOIN users u ON u.id = l.owner_id
     {$whereSql}
     ORDER BY l.created_at DESC
     LIMIT {$perPage} OFFSET {$offset}"
);
$stmt->execute($params);
$leads = $stmt->fetchAll();

$pageTitle = 'Leads Pipeline';
$activePage = 'leads';
require __DIR__ . '/includes/header.php';
?>

<?php if ($flash): ?>
  <div class="flash <?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<section class="panel">
  <div class="panel-header">
    <h2><?= $editLead ? 'Edit Lead' : 'Add Lead' ?></h2>
    <?php if ($editLead): ?><a class="btn secondary small" href="leads.php">Cancel edit</a><?php endif; ?>
  </div>
  <form method="post" class="form-grid">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= h((string) ($editLead['id'] ?? '')) ?>">
    <div class="field col-3">
      <label for="name">Lead Name</label>
      <input id="name" name="name" value="<?= h($editLead['name'] ?? '') ?>" required>
    </div>
    <div class="field col-3">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" value="<?= h($editLead['email'] ?? '') ?>" required>
    </div>
    <div class="field col-3">
      <label for="phone">Phone</label>
      <input id="phone" name="phone" value="<?= h($editLead['phone'] ?? '') ?>">
    </div>
    <div class="field col-3">
      <label for="lead-status">Status</label>
      <select id="lead-status" name="status">
        <?php foreach ($allowedStatuses as $status): ?>
          <option value="<?= h($status) ?>" <?= (($editLead['status'] ?? 'New') === $status) ? 'selected' : '' ?>><?= h($status) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button class="btn col-12" type="submit"><?= $editLead ? 'Update Lead' : 'Add Lead' ?></button>
  </form>
</section>

<section class="panel">
  <form method="get" class="searchbar">
    <input name="search" value="<?= h($search) ?>" placeholder="Search leads...">
    <select name="status">
      <option value="">All Status</option>
      <?php foreach ($allowedStatuses as $status): ?>
        <option value="<?= h($status) ?>" <?= $filter === $status ? 'selected' : '' ?>><?= h($status) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn secondary" type="submit">Apply</button>
  </form>
</section>

<section class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Name</th>
        <th>Status</th>
        <th>Owner</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$leads): ?>
        <tr><td colspan="4" class="empty">No leads found.</td></tr>
      <?php endif; ?>
      <?php foreach ($leads as $lead): ?>
        <tr>
          <td>
            <strong><?= h($lead['name']) ?></strong><br>
            <small><?= h($lead['email']) ?></small>
          </td>
          <td>
            <form method="post" class="actions">
              <input type="hidden" name="action" value="status">
              <input type="hidden" name="id" value="<?= (int) $lead['id'] ?>">
              <select name="status">
                <?php foreach ($allowedStatuses as $status): ?>
                  <option value="<?= h($status) ?>" <?= $lead['status'] === $status ? 'selected' : '' ?>><?= h($status) ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn secondary small" type="submit">Update</button>
            </form>
          </td>
          <td><?= h($lead['owner_name']) ?></td>
          <td class="actions">
            <a class="btn secondary small" href="leads.php?edit=<?= (int) $lead['id'] ?>">Edit</a>
            <a class="btn secondary small" href="lead-detail.php?id=<?= (int) $lead['id'] ?>">View</a>
            <form method="post">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $lead['id'] ?>">
              <button class="btn danger small" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

<nav class="pagination">
  <?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <?php $query = http_build_query(['search' => $search, 'status' => $filter, 'page' => $i]); ?>
    <?= $i === $page ? '<span class="current">' . $i . '</span>' : '<a href="leads.php?' . h($query) . '">' . $i . '</a>' ?>
  <?php endfor; ?>
</nav>

<?php require __DIR__ . '/includes/footer.php'; ?>
