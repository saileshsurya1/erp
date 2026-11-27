<?php
require_once "../../../config.php";

if (isset($_POST['party_names'])) {
    $party_id = $_POST['party_names'];
    $sql = "SELECT x.*, y.`party_type` FROM `leg_create_party` x LEFT JOIN `leg_party_type` y ON x.`prty_type` = y.`id` WHERE x.`party_name` = '$party_id'";
    $data = mysqli_query($con, $sql);

    if ($data && mysqli_num_rows($data) > 0) {
        $party_row = mysqli_fetch_assoc($data);
        echo json_encode([
            "id" => $party_row['id'],
            "prty_type" => $party_row['party_type'],
            "rspnsble_prsn" => $party_row['rspnsble_prsn'],
            "phone_no" => $party_row['phone_no'],
            "prty_email_id" => $party_row['prty_email_id'],
            "prty_addrss" => $party_row['prty_addrss']
        ]);
    } else {
        echo json_encode([]); // Empty response if no data found
    }
}
?>
