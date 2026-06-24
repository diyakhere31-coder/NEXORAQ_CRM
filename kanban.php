<?php

require_once __DIR__ . '/includes/functions.php';

$user = require_auth();

$pageTitle = 'Kanban Pipeline';
$activePage = 'kanban';

require __DIR__ . '/includes/header.php';

$stages = [
    'New Lead',
    'Contacted',
    'Interested',
    'Negotiation',
    'Converted',
    'Lost'
];

/* Dashboard Stats */

$totalLeads = (int) db()->query(
    "SELECT COUNT(*) FROM leads"
)->fetchColumn();

$convertedLeads = (int) db()->query(
    "SELECT COUNT(*) FROM leads
     WHERE pipeline_stage='Converted'"
)->fetchColumn();

$activeLeads = (int) db()->query(
    "SELECT COUNT(*) FROM leads
     WHERE pipeline_stage!='Converted'
     AND pipeline_stage!='Lost'"
)->fetchColumn();

$lostLeads = (int) db()->query(
    "SELECT COUNT(*) FROM leads
     WHERE pipeline_stage='Lost'"
)->fetchColumn();

?>

<div class="container-fluid py-4">

    <!-- PAGE HEADER -->

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <h2 class="fw-bold mb-2">
                        🚀 Lead Pipeline
                    </h2>

                    <p class="text-muted mb-0">
                        Manage your sales process with drag and drop.
                    </p>

                </div>

                <div class="col-md-4 text-end">

                    <a href="leads.php"
                       class="btn btn-primary">

                        + Add New Lead

                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- STATS -->

    <div class="row mb-4">

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body">

                    <small class="text-muted">
                        Total Leads
                    </small>

                    <h2 class="fw-bold">
                        <?= $totalLeads ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body">

                    <small class="text-muted">
                        Active Leads
                    </small>

                    <h2 class="fw-bold text-primary">
                        <?= $activeLeads ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body">

                    <small class="text-muted">
                        Converted
                    </small>

                    <h2 class="fw-bold text-success">
                        <?= $convertedLeads ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body">

                    <small class="text-muted">
                        Lost
                    </small>

                    <h2 class="fw-bold text-danger">
                        <?= $lostLeads ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- KANBAN BOARD -->

    <div class="d-flex gap-4 overflow-auto pb-3">

    <?php foreach($stages as $stage): ?>

    <?php

    $countStmt = db()->prepare(
        "SELECT COUNT(*) total
         FROM leads
         WHERE pipeline_stage=?"
    );

    $countStmt->execute([$stage]);

    $count = $countStmt->fetch();

    $leadStmt = db()->prepare(
        "SELECT *
         FROM leads
         WHERE pipeline_stage=?
         ORDER BY id DESC"
    );

    $leadStmt->execute([$stage]);

    $leads = $leadStmt->fetchAll();

    ?>

    <div style="min-width:330px;max-width:330px;">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-header text-white

            <?php

            if($stage=="New Lead")
                echo "bg-secondary";

            elseif($stage=="Contacted")
                echo "bg-info";

            elseif($stage=="Interested")
                echo "bg-warning";

            elseif($stage=="Negotiation")
                echo "bg-primary";

            elseif($stage=="Converted")
                echo "bg-success";

            else
                echo "bg-danger";

            ?>

            ">

                <div class="d-flex justify-content-between">

                    <strong>

                        <?= $stage ?>

                    </strong>

                    <span class="badge bg-light text-dark">

                        <?= $count['total'] ?>

                    </span>

                </div>

            </div>

            <div class="card-body lead-list"
                 data-stage="<?= $stage ?>"
                 style="min-height:550px;max-height:75vh;overflow-y:auto;">

            <?php if(empty($leads)): ?>

                <div class="text-center text-muted py-5">

                    No Leads

                </div>

            <?php endif; ?>

            <?php foreach($leads as $lead): ?>

            <div class="card shadow-sm border-0 rounded-4 mb-3 lead-card"
                 data-id="<?= $lead['id'] ?>">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <strong>

                            <?= htmlspecialchars($lead['name']) ?>

                        </strong>

                        <?php

                        if($lead['priority_level']=="High"){

                            echo '<span class="badge bg-danger">High</span>';

                        }elseif($lead['priority_level']=="Medium"){

                            echo '<span class="badge bg-warning text-dark">Medium</span>';

                        }else{

                            echo '<span class="badge bg-success">Low</span>';

                        }

                        ?>

                    </div>

                    <hr>

                    <small class="d-block text-muted">

                        📧
                        <?= htmlspecialchars($lead['email']) ?>

                    </small>

                    <small class="d-block text-muted mb-3">

                        📱
                        <?= htmlspecialchars($lead['phone']) ?>

                    </small>

                    <div class="d-flex justify-content-between align-items-center">

                        <small class="text-secondary">

                            #<?= $lead['id'] ?>

                        </small>

                        <a href="lead-detail.php?id=<?= $lead['id'] ?>"
                           class="btn btn-primary btn-sm">

                            View

                        </a>

                    </div>

                </div>

            </div>

            <?php endforeach; ?>

            </div>

        </div>

    </div>

    <?php endforeach; ?>

    </div>

</div>

<!-- SORTABLE JS -->

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

<script>

document.querySelectorAll(".lead-list").forEach(column=>{

    new Sortable(column,{

        group:"pipeline",

        animation:200,

        ghostClass:"bg-light",

        onEnd:function(evt){

            let leadId=evt.item.dataset.id;

            let stage=evt.to.dataset.stage;

            fetch(
                "update_pipeline.php",
                {
                    method:"POST",

                    headers:{
                        "Content-Type":
                        "application/x-www-form-urlencoded"
                    },

                    body:
                    "lead_id="+leadId+
                    "&stage="+
                    encodeURIComponent(stage)
                }
            );

        }

    });

});

</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
