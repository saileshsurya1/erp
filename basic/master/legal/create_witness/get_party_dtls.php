<?php
include("../../../config.php");
//for Party Type
if (isset($_POST['party_name'])) {
    $party_name = intval($_POST['party_name']);
    error_log("Fetching Party Type for Case No: " . $party_name);

    $query = "SELECT x.`id`, y.`party_type` FROM `leg_create_party` x JOIN `leg_party_type` y ON x.`prty_type` = y.`id` WHERE x.`id` = $party_name";
    $result = mysqli_query($con, $query);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . $row['id'] . '">' . $row['party_type'] . '</option>';
        }
    } else {
        echo '<option value="">No Party Type Available</option>';
    }
}

//for Party responsible person
if (isset($_POST['rspnsble_prsn'])) {
    $rspnsble_prsn = intval($_POST['rspnsble_prsn']);
    error_log("Fetching Responsible Person for Party Name: " . $rspnsble_prsn);

    $query1 = "SELECT `id`, `rspnsble_prsn` FROM `leg_create_party` WHERE `id` = $rspnsble_prsn";
    $result1 = mysqli_query($con, $query1);
    if (mysqli_num_rows($result1) > 0) {
        while ($row = mysqli_fetch_assoc($result1)) {
            echo '<option value="' . $row['id'] . '">' . $row['rspnsble_prsn'] . '</option>';
        }
    } else {
        echo '<option value="">No Responsible Person Available</option>';
    }
}

//for Party Phone Number
if (isset($_POST['prty_ph_no'])) {
    $prty_ph_no = intval($_POST['prty_ph_no']);
    error_log("Fetching Party Phone Number for Party Name: " . $prty_ph_no);

    $query2 = "SELECT `id`, `phone_no` FROM `leg_create_party` WHERE `id` = $prty_ph_no";
    $result2 = mysqli_query($con, $query2);
    if (mysqli_num_rows($result2) > 0) {
        while ($row = mysqli_fetch_assoc($result2)) {
            echo '<option value="' . $row['id'] . '">' . $row['phone_no'] . '</option>';
        }
    } else {
        echo '<option value="">No Phone Number Available</option>';
    }
}

//for Party Email Id
if (isset($_POST['prty_email_id'])) {
    $prty_email_id = intval($_POST['prty_email_id']);
    error_log("Fetching Party Email Id for Party Name: " . $prty_email_id);

    $query3 = "SELECT `id`, `prty_email_id` FROM `leg_create_party` WHERE `id` = $prty_email_id";
    $result3 = mysqli_query($con, $query3);
    if (mysqli_num_rows($result3) > 0) {
        while ($row = mysqli_fetch_assoc($result3)) {
            echo '<option value="' . $row['id'] . '">' . $row['prty_email_id'] . '</option>';
        }
    } else {
        echo '<option value="">No Party Email Id Available</option>';
    }
}

//for Party Address
if (isset($_POST['prty_addrss'])) {
    $prty_addrss = intval($_POST['prty_addrss']);
    error_log("Fetching Party Address Party Name: " . $prty_addrss);

    $query4 = "SELECT `prty_addrss` FROM `leg_create_party` WHERE `id` = $prty_addrss";
    $result4 = mysqli_query($con, $query4);
    if (mysqli_num_rows($result4) > 0) {
        $row = mysqli_fetch_assoc($result4);
        echo htmlspecialchars($row['prty_addrss']); // Output the address
    } else {
        echo 'No Party Address Available'; // Handle no result
    }
}
?>
