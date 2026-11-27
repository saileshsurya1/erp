<?php
require_once('../../auth.php');
require_once('../../config.php');

if (isset($_POST['organisation'])) {
    $organisation = mysqli_real_escape_string($con, $_POST['organisation']);

    error_log("Organization ID: " . $organisation);

    // First, check if there are any DD payment requests at all
    $check_query = "SELECT COUNT(*) as total FROM fin_payment_request_dd";
    $check_result = mysqli_query($con, $check_query);
    $check_row = mysqli_fetch_object($check_result);
    error_log("Total DD payment requests: " . $check_row->total);

    // Check if there are any DD payment requests for the organization via join
    $query = "SELECT dd.id, dd.unique_id 
              FROM fin_payment_request_dd dd
              LEFT JOIN fin_dd_pay_request x ON (x.id = dd.payreq_id OR x.pay_request_id = dd.payreq_id)
              WHERE x.organisation_id = '$organisation' AND x.request_for = 'dd' AND x.payreq_status = '1'
              ORDER BY dd.unique_id ASC";

    error_log("Query: " . $query);

    $result = mysqli_query($con, $query);

    // Debug: Log query and error if any
    if (!$result) {
        error_log("Query error: " . mysqli_error($con));
        echo '<option value="">Query Error: ' . mysqli_error($con) . '</option>';
        exit;
    }

    $count = mysqli_num_rows($result);
    error_log("Number of rows found: " . $count);

    $options = '<option value="">---Select---</option>';
    if ($count > 0) {
        while ($row = mysqli_fetch_object($result)) {
            $options .= '<option value="' . $row->id . '">' . $row->unique_id . '</option>';
            error_log("Found: ID=" . $row->id . ", unique_id=" . $row->unique_id);
        }
    } else {
        $options .= '<option value="">No DD Pay Requests Found</option>';
    }

    echo $options;
}
