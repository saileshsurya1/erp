<?php
require_once('../../config.php');
require_once('../../auth.php');

if(isset($_POST['year']) && isset($_POST['office'])) {
 
    $year = mysqli_real_escape_string($con, $_POST['year']);
    $office = mysqli_real_escape_string($con, $_POST['office']);

    $query = "SELECT unique_id FROM hr_holidays WHERE year = '$year' AND office = '$office' ORDER BY id DESC LIMIT 1";

    $result = mysqli_query($con, $query);

    if($result) {

        $row = mysqli_fetch_assoc($result);
        $uniqueId = $row['unique_id'];
        // echo $uniqueId;

        $com_hld = mysqli_query($con, "SELECT dated FROM `hr_common_holidays` WHERE `unique_id` = '$uniqueId' AND `status`!=6 ");
        $adi_hld = mysqli_query($con, "SELECT dated FROM `hr_addional_holidays` WHERE `unique_id` = '$uniqueId' AND `status`!=6 ");
        // echo "SELECT dated FROM `hr_common_holidays` WHERE `unique_id` = '$uniqueId' AND `status`!=6 ";
        // echo "SELECT dated FROM `hr_addional_holidays` WHERE `unique_id` = '$uniqueId' AND `status`!=6 ";

        $all_dates = array();

        while ($row = mysqli_fetch_assoc($com_hld)) {
            $all_dates[] = $row['dated'];
        }

        while ($row = mysqli_fetch_assoc($adi_hld)) {
            $all_dates[] = $row['dated'];
        }

        echo json_encode($all_dates);
    } else {
        echo "Error: Unable to fetch unique ID";
    }
} else {
    echo "Error: Invalid data received";
}
?>
