<?php

include 'config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

$lead_id = $data['lead_id'];
$stage = $data['stage'];

// $query = "UPDATE leads
//           SET pipeline_stage='$stage'
//           WHERE id='$lead_id'";

$stmt = db()->prepare( "UPDATE leads SET pipeline_stage = ? WHERE id = ?" );

$stmt->execute([$stage, $lead_id]);


if(mysqli_query($conn, $query)) {

    $activity = "INSERT INTO activities
                 (lead_id, type, note)
                 VALUES
                 ('$lead_id',
                  'Pipeline Update',
                  'Lead moved to $stage stage')";

    mysqli_query($conn, $activity);

    echo "Stage Updated";
}
else {
    echo "Failed";
}

?>