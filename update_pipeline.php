<?php

require_once __DIR__ . '/includes/functions.php';

$user = require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$leadId = (int) ($_POST['lead_id'] ?? 0);
$stage  = trim($_POST['stage'] ?? '');

$allowedStages = [
    'New Lead',
    'Contacted',
    'Interested',
    'Negotiation',
    'Converted',
    'Lost'
];

if (
    $leadId <= 0 ||
    !in_array($stage, $allowedStages, true)
) {
    http_response_code(400);
    exit('Invalid Request');
}

try {

    $stmt = db()->prepare(
        "UPDATE leads
         SET pipeline_stage = ?
         WHERE id = ?"
    );

    $stmt->execute([
        $stage,
        $leadId
    ]);

    /*
    |--------------------------------------------------------------------------
    | Optional Notification
    |--------------------------------------------------------------------------
    */

    if (function_exists('create_notification')) {

        create_notification(
            $user['id'],
            'Pipeline Updated',
            'A lead was moved to "' . $stage . '" stage.',
            'info'
        );

    }

    /*
    |--------------------------------------------------------------------------
    | Optional Activity Log
    |--------------------------------------------------------------------------
    */

    try {

        $activityStmt = db()->prepare(
            "INSERT INTO activities
            (
                lead_id,
                type,
                note,
                created_at
            )
            VALUES
            (
                ?,
                ?,
                ?,
                NOW()
            )"
        );

        $activityStmt->execute([
            $leadId,
            'Pipeline',
            'Lead moved to "' . $stage . '"'
        ]);

    } catch (Exception $e) {
        // Ignore if activities table structure is different
    }

    header('Content-Type: application/json');

    echo json_encode([
        'success' => true,
        'message' => 'Pipeline updated successfully.'
    ]);

} catch (Exception $e) {

    http_response_code(500);

    header('Content-Type: application/json');

    echo json_encode([
        'success' => false,
        'message' => 'Database error.'
    ]);

}