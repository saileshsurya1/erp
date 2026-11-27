<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'Ledger_Linking_Report.csv';

$query = $_POST['query'];
$history_query = $_POST['history_query'];

$statement = mysqli_query($con, $query);
$history_statement = mysqli_query($con, $history_query);

$row = mysqli_fetch_object($statement);
$pan_tan      = ($row->pan_tan == '0') ? 'PAN' : 'TAN';
$pan_tan_no   = $row->pan_tan_no;

$file = fopen($filename, 'w');
fputcsv($file, ["Request Details :"]);
$column_headers1 = ["Request No", "Company Name", $pan_tan . " Number", "GST Treatment"];
if (!empty($row->gst_no)):
    $column_headers2 = ["GST Number"];
endif;
$column_headers3 = ["Principal Place of Business", "Contact Person", "Contact Number", "Designation", "Owner / Director / CEO", "Contact Number", "From Where", "Request By", "Created On", "Status"];
$column_headers = array_merge($column_headers1, $column_headers2, $column_headers3);
fputcsv($file, $column_headers);

if ($row > 0) {
    $row_data = array();
    $table     = 'fin_ledger_linking_history';
    $fieldname = 'parent_id';
    $refid     = $row->id;
    $getfield  = "sts_remark";
    $statuscol = 'status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $row_data[] = $row->req_no;
    $row_data[] = htmlspecialchars($row->comp_name);
    $row_data[] = htmlspecialchars($pan_tan_no);;
    $row_data[] = htmlspecialchars($row->gst_treat);
    if (!empty($row->gst_no)):
        $row_data[] = htmlspecialchars($row->gst_no);
    endif;
    $row_data[] = htmlspecialchars($row->biz_place);;
    $row_data[] = htmlspecialchars($row->cont_person);
    $row_data[] = htmlspecialchars($row->conn_no);
    $row_data[] = htmlspecialchars($row->desig);
    $row_data[] = htmlspecialchars($row->owner_type);
    $row_data[] = htmlspecialchars($row->cont_no);
    $row_data[] = htmlspecialchars($row->from_where);
    $row_data[] = getAllemployeedetails($con, $row->created_by, 1);
    $row_data[] = date('d-m-Y H:i:s', strtotime($row->created_on));
    $row_data[] = $status;
    fputcsv($file, $row_data);
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}
fputcsv($file, [""]);
fputcsv($file, ["Request Details for PAN/TAN"]);
$tables = [
    'prj_supplier'  => ['company_name' => 'supplier_name', 'gst_no' => 'sup_tin_no', 'pan' => 'supplier_pan', 'tan' => 'supplier_tan', 'phone_num' => 'supplier_contact', 'apv_status' => 'sup_status'],
    'prj_vendor'    => ['company_name' => 'vendor_name', 'gst_no' => 'tin_no', 'pan' => 'vendor_pan', 'tan' => 'vendor_tan', 'phone_num' => 'vendor_contact', 'apv_status' => 'vendor_status'],
    'prj_transport' => ['company_name' => 'transport_name', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tsnprt_tan', 'phone_num' => 'transport_contact', 'apv_status' => 'tport_status'],
    'prj_creditor'  => ['company_name' => 'companynm', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tan', 'phone_num' => 'workph', 'apv_status' => 'cred_status'],
    'fin_customers' => ['company_name' => 'companynm', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tan', 'phone_num' => 'workph', 'apv_status' => 'cust_status'],
];
$dataRows = [];
$i = 1;

foreach ($tables as $table => $value) {
    $query = mysqli_query($con, "SELECT f.subtypenm as subtypenm , x.{$value['company_name']} AS company , x.{$value['gst_no']} AS gst_no , x.{$value['phone_num']} AS phone , s.sname as state FROM $table x INNER JOIN fin_grouping_subtype f on f.id = x.group_subtype LEFT JOIN prj_state AS s ON s.id = x.bilstate WHERE {$value['pan']} = '$pan_tan_no' OR {$value['tan']} = '$pan_tan_no' AND x.{$value['apv_status']} = '1'");

    while ($res = mysqli_fetch_object($query)) {
        $dataRows[] = [
            'slno'    => $i++,
            'type'    => $res->subtypenm,
            'panTan'  => $pan_tan_no,
            'company' => $res->company,
            'phone'   => $res->phone,
            'gst_no'  => $res->gst_no,
            'state'   => $res->state,
        ];
    }
}
if (!empty($dataRows)) :
    fputcsv($file, ["Sl.NO", "Group Type", "Company Name", "GSTIN / UIN", "PAN/TAN", "State", "Phone Number"]);
    foreach ($dataRows as $item):
        $row_data = array();
        $row_data[] = $item['slno'];
        $row_data[] = !empty($item['type']) ? htmlspecialchars($item['type']) : "Not Available";
        $row_data[] = !empty($item['company']) ? htmlspecialchars($item['company']) : "Not Available";
        $row_data[] = !empty($item['gst_no']) ? htmlspecialchars($item['gst_no']) : "Not Available";
        $row_data[] = htmlspecialchars($item['panTan']);
        $row_data[] = !empty($item['state']) ? htmlspecialchars($item['state']) : "Not Available";
        $row_data[] = !empty($item['phone']) ? htmlspecialchars($item['phone']) : "Not Available";
        fputcsv($file, $row_data);
    endforeach;
else :
    fputcsv($file, ["", "No matching PAN/TAN records found."]);
endif;

fputcsv($file, [""]);
fputcsv($file, ["Sl.NO", "Status", "Action By", "Message", "Trail Date and Time", "IP Address"]);
if (mysqli_num_rows($history_statement) > 0) {
    $i = 1;
    while ($row = mysqli_fetch_object($history_statement)) {
        $row_data = array();
        $row_data[] = $i;
        $row_data[] = $row->sts_remark;
        $row_data[] = strip_tags(getAllemployeedetails($con, $row->approve_by));
        $row_data[] = $row->msg;
        $row_data[] = date('d-m-Y H:i:s', strtotime($row->approve_date));
        $row_data[] = $row->appv_ip;;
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
