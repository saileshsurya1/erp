<?php
include("../../../config.php");

$caseId = mysqli_real_escape_string($con, $_GET['case_id']); // get case id safely

$query = mysqli_query($con, "SELECT x.*, k.id AS mainId, DATE(k.created_on) AS fllwupdt FROM leg_create_case_dtl x LEFT JOIN leg_case_followup_dtls k ON k.cs_fllwup_no = x.id WHERE x.approve_status = '1' AND x.id = '$caseId' ORDER BY k.created_on DESC");


$hasValidDates = false;

if (mysqli_num_rows($query) > 0) {
    $output = '<div class="d-flex flex-wrap mb-2">';
    while ($row = mysqli_fetch_assoc($query)) {
        $dbDate = $row['fllwupdt'];
        if (empty($dbDate) || $dbDate == '0000-00-00' || $dbDate == '1970-01-01') continue;

        $hasValidDates = true;
        $displayDate = date("d-m-Y", strtotime($dbDate));
        $output .= '<button class="btn btn-primary created-date-btn m-1" 
                    data-date="' . $dbDate . '">' . $displayDate . '</button>';
    }
    $output .= '</div>';

    if ($hasValidDates) {
        $output .= "<div style='flex-basis:100%;'>
                        <p class='text-muted p-2 mb-0'>Click on a follow-up date to view case details.</p>
                    </div>";
    } else {
        $output = "<p class='text-muted p-3 mb-0'>No Follow-Up dates available.</p>";
    }

    echo $output;
} else {
    echo "<p class='text-muted p-3 mb-0'>No Follow-Up dates available.</p>";
}

?>
