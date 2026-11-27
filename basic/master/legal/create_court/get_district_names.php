<?php
include("../../../config.php");

if (isset($_POST['state_id'])) {
    // Sanitize the state_id to prevent SQL injection
    $state_id = intval($_POST['state_id']);

    error_log("State ID: " . $state_id);

    // Use sanitized state_id in the query
    $query = "SELECT id, distname FROM prj_district WHERE sid = $state_id";

    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        echo "<option value=''>Select District Name</option>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . $row['id'] . '">' . $row['distname'] . '</option>';
        }
    } else {
        echo '<option value="">No Districts Available</option>';
    }
} else {
    echo '<option value="">Invalid Request</option>';
}
?>

