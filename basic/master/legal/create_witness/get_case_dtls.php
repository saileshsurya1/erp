<?php
include("../../../config.php");
include_once('../../../approvalmatrixfunction.php');
//for case id
if (isset($_POST['case_no'])) {
    $case_no = intval($_POST['case_no']);
    error_log("Fetching Case ID for Case No: " . $case_no);

    $query = "SELECT `id`, `case_id` FROM `leg_create_case_dtl` WHERE `id` = $case_no";
    $result = mysqli_query($con, $query);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . $row['id'] . '">' . $row['case_id'] . '</option>';
        }
    } else {
        echo '<option value="">No Case Id Available</option>';
    }
}
//for case type
if (isset($_POST['case_type'])) {
    $case_type = intval($_POST['case_type']);
    error_log("Fetching Case Type for Case No: " . $case_type);

    $query1 = "SELECT x.`id`, y.`case_type` FROM `leg_create_case_dtl` x JOIN `leg_case_type` y ON x.`case_typ_id` = y.`id` WHERE x.`id` = $case_type";
    $result1 = mysqli_query($con, $query1);
    if (mysqli_num_rows($result1) > 0) {
        while ($row = mysqli_fetch_assoc($result1)) {
            echo '<option value="' . $row['id'] . '">' . $row['case_type'] . '</option>';
        }
    } else {
        echo '<option value="">No Case Type Available</option>';
    }
}

//for case state
if (isset($_POST['case_state'])) {
    $case_state = intval($_POST['case_state']);
    error_log("Fetching Case Type for Case No: " . $case_state);

    $query1 = "SELECT x.`id`, y.`sname` FROM `leg_create_case_dtl` x JOIN `prj_state` y ON x.`state_id` = y.`id` WHERE x.`id` = $case_state";
    $result1 = mysqli_query($con, $query1);
    if (mysqli_num_rows($result1) > 0) {
        while ($row = mysqli_fetch_assoc($result1)) {
            echo '<option value="' . $row['id'] . '">' . $row['sname'] . '</option>';
        }
    } else {
        echo '<option value="">No Case Type Available</option>';
    }
}

//for case court
if (isset($_POST['case_court'])) {
    $case_court = intval($_POST['case_court']);
    error_log("Fetching Case Type for Case No: " . $case_court);

    echo $query1 = "SELECT x.`id`, y.`court_name` FROM `leg_create_case_dtl` x JOIN `leg_create_court` y ON x.`court_id` = y.`id` WHERE x.`id` = $case_court";
    $result1 = mysqli_query($con, $query1);
    if (mysqli_num_rows($result1) > 0) {
        while ($row = mysqli_fetch_assoc($result1)) {
            echo '<option value="' . $row['id'] . '">' . $row['court_name'] . '</option>';
        }
    } else {
        echo '<option value="">No Case Type Available</option>';
    }
}

//for case registration date
if (isset($_POST['case_reg_date'])) {
    $case_reg_date = intval($_POST['case_reg_date']);
    error_log("Fetching Case Registration Date for Case No: " . $case_reg_date);

    $query1 = "SELECT `id`, `regd_date` FROM `leg_create_case_dtl` WHERE `id` = $case_reg_date";
    $result1 = mysqli_query($con, $query1);
    if (mysqli_num_rows($result1) > 0) {
        while ($row = mysqli_fetch_assoc($result1)) {
            $dth = $row['regd_date'];
            $datefomat = getdateformat($con); //D-M-Y
            $rgdt = date($datefomat, strtotime($dth));
            echo '<option value="' . $rgdt . '">' . $rgdt . '</option>';
        }
    } else {
        echo '<option value="">No Case Type Available</option>';
    }
}
