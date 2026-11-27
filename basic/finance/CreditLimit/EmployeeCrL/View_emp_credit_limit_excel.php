<?php
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'employee_credit_limit_view.csv';

$query = $_POST['query'];
$history_query = $_POST['history_query'];
$get_details_query = $_POST['get_details_query'];

$statement = mysqli_query($con, $query);
$get_details_statement = mysqli_query($con, $get_details_query);
$history_statement = mysqli_query($con, $history_query);

$row = mysqli_fetch_object($statement);

$file = fopen($filename, 'w');
fputcsv($file, ["Request Details :"]);
$column_headers1 = ["Type", "Request No", "Request By"];
if ($row->type == 0) {
    $column_headers2 = ["From Date", "To Date (Expiry Date)", "Employee Name"];
} else {
    $column_headers2 = [];
}
$column_headers3 = ["Created On", "Message", "Status"];
if ($row->type == 0) {
    $column_headers4 = ["Requested Amount", "Requested Amount (as per Indian currency )"];
} else {
    $column_headers4 = [];
}

$final_headers = array_merge($column_headers1, $column_headers2, $column_headers3, $column_headers4);
fputcsv($file, $final_headers);

if ($row > 0) {
    $row_data = array();
    $row_data2 = array();
    $row_data3 = array();
    if ($row->type == 0) {
        $type = 'Individual Limit';
    } else {
        $type = 'Overall Limit';
    }

    $table = 'prj_credit_lmt_empl_approve';
    $fieldname = 'prjm_id';
    $refid = $row->id;
    $getfield = "remark";
    $statuscol = 'status';
    /* function to get status */
    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $row_data[] = $type;
    $row_data[] = !empty($row->req_no) ? $row->req_no : 'Not Available';
    $row_data[] = getAllemployeedetails($con, $row->created_by);
    if ($row->type == 0) {
        $row_data[] = !empty($row->from_date) ? date("d-m-Y", strtotime($row->from_date)) : 'Not Available';
        $row_data[] = !empty($row->to_date) ? date("d-m-Y", strtotime($row->to_date)) : 'Not Available';
        $row_data[] = getAllemployeedetails($con, $row->emp_name_spcl);
    }
    $row_data[] = date(getdateformat($con) . ' H:i:s', strtotime($row->created_on));;
    $row_data[] = $row->mymsg;
    $row_data[] = $status;
    if ($row->type == 0) {
        $row_data[] = number_format($row->crdt_amt_spcl, 2);
    }
    if ($row->type == 0) {
        $words = convertToIndianCurrency(abs($row->crdt_amt_spcl));
        $words = ucwords($words) . 'Only';
        $row_data[] = $words;
    }
    fputcsv($file, $row_data);

    fputcsv($file, [""]);
    if ($row->type == 1) {
        $column_second_hearder1 = ["", "Sl.NO", "From Service Period", "To Service Period"];
        if ($row->ca_status == 0) {
            $column_second_hearder2 = ["Request Amount"];
        } else {
            $column_second_hearder2 = ["Request Amount(In Percentage)"];
        }
        $final_second_hearders = array_merge($column_second_hearder1, $column_second_hearder2);
        fputcsv($file, $final_second_hearders);

        $i = 1;
        $row_data2[] = '';
        $row_data2[] = $i;
        $row_data2[] = number_format($row->crdt_amt_spcl, 2);
        $row_data2[] = $row->s_age;
        $row_data2[] = $row->crdt_amt_spcl;
        fputcsv($file, $row_data2);
        while ($get_details = mysqli_fetch_object($get_details_statement)) {
            $row_data3 = [];
            $row_data3[] = '';
            $row_data3[] = ++$i;
            $row_data3[] = $get_details->service_period;
            $row_data3[] = $get_details->salary_percentage;

            if ($get_details->ca_status == 0) {
                $row_data3[] = number_format($get_details->amt, 2);
            } else {
                $row_data3[] = $get_details->amt;
            }

            fputcsv($file, $row_data3); // write each row to CSV
        }
    }
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}

fputcsv($file, ["Approval Trail :"]);
$column_headers = ["Sl.NO", "Status", "Action By", "Message", "Trail Date and Time", "IP Address"];
fputcsv($file, $column_headers);

if (mysqli_num_rows($history_statement) > 0) {
    $i = 1;
    while ($row = mysqli_fetch_object($history_statement)) {
        $row_data = array();
        $row_data[] = $i;
        $row_data[] = !empty($row->remark) ? $row->remark : 'Not Available';
        $row_data[] = getAllemployeedetails($con, $row->approve_by);
        $row_data[] = !empty($row->dtlmsg) ? $row->dtlmsg : 'Not Available';
        $row_data[] = !empty($row->approve_date) ? date("d-m-Y H:i:s", strtotime($row->approve_date)) : 'Not Available';
        $row_data[] = !empty($row->ip_address) ? $row->ip_address : 'Not Available';
        fputcsv($file, $row_data);
        $i++;
    }
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}

fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();
