<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
// Fetch company name form customer based on subtype_id | form page
if (isset($_POST['subtype_id']) && isset($_POST['type'])) {
    $subtype_id = $_POST['subtype_id'];
    $type   = $_POST['type'];
    $customers  = getcustomersBySubtype($subtype_id, $type, $con);
    echo json_encode($customers);
}
// Fetch company details form customers based on customer_ID | form page
if (isset($_POST['customerId']) && isset($_POST['subtypeid'])) {
    $subtype_id       = $_POST['subtypeid'];
    $customerId       = $_POST['customerId'];
    $customer_details = getCustomerDetailsByCustomerId($subtype_id, $customerId, $con);
    echo json_encode($customer_details);
}
// History details of block unblock in view page
if (isset($_POST['action']) && $_POST['action'] == 'view_history') {
    $id = $_POST['id'];
    $query = "SELECT sts_remark, msg, approve_date, approve_by, appv_ip 
              FROM fin_customer_blocking_history 
              WHERE parent_id = '$id' 
              ORDER BY id DESC";

    $result = mysqli_query($con, $query);

    $output = '<table class="table table-bordered mb-0">
        <tr class="bg-success">
            <th class="text-center">Sl No.</th>
            <th class="text-center">Remark</th>
            <th class="text-center">Message</th>
            <th class="text-center">Approved Date</th>
            <th class="text-center">Approved By</th>
            <th class="text-center">IP Address</th>
        </tr>';
    $i = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $output .= "<tr>
            <td>" . $i++ . "</td>
            <td>{$row['sts_remark']}</td>
            <td>{$row['msg']}</td>
            <td>" . (!empty($row['approve_date']) ? date(getdateformat($con) . ' H:i:s', strtotime($row['approve_date'])) : 'Not Available') . "</td>
            <td>" . strip_tags(getAllemployeedetails($con, $row['approve_by'])) . "</td>
            <td>{$row['appv_ip']}</td>
        </tr>";
    }

    $output .= '</table>';

    echo $output;
}
function getcustomersBySubtype($subtype_id, $type, $con)
{
    $sql = mysqli_query($con, "SELECT DISTINCT c.id, c.companynm , c.gstin , c.pan , c.tan FROM fin_customers c LEFT JOIN fin_customer_blocking b ON b.parent_id = c.id AND b.type = '$subtype_id' WHERE c.group_subtype = '$subtype_id' AND c.status = '$type' AND c.cust_status = '1' AND NOT EXISTS (SELECT 1 FROM fin_customer_blocking bx WHERE bx.parent_id = c.id AND bx.type = '$subtype_id' AND bx.apv_status NOT IN (1, 6)) ORDER BY c.companynm ASC");
    $customers = [];
    if (!$sql) {
        return ['error' => mysqli_error($con)];
    } else {
        while ($row = mysqli_fetch_assoc($sql)) {
            $customers[] = $row;
        }
    }
    return $customers;
}
function getCustomerDetailsByCustomerId($subtype_id, $customer_Id, $con)
{
    $sql = mysqli_query($con, "SELECT f.cusmail AS email,f.workph AS phone,f.dsgntn AS designation,f.gsttreat AS gst_treatment,f.gstin AS gstin,f.pan AS pan,f.tan AS tan,f.bilattn AS attention,f.shpcntry AS country,f.biladd AS address,f.bilcity AS city,s.sname AS state,f.shpzip AS zip_code,f.bilphone AS phone_number,c.accunt_type  AS account_type,c.account_no AS account_no,c.banknm AS bank_name,c.branchnam AS branch_name,c.domtic_ifsc  AS ifsc,c.swift_code   AS swift FROM `fin_customers` AS f LEFT JOIN prj_state AS s ON s.id = f.bilstate LEFT JOIN creditor_bank_details AS c ON c.parent_id = f.id AND c.subtype = $subtype_id WHERE f.id = $customer_Id");

    if (!$sql) {
        return ['error' => mysqli_error($con)];
    }

    $customer = mysqli_fetch_assoc($sql);

    return $customer ?: [];
}
function getBlockingType($type)
{
    $allowedTypes = [
        '0' => 'Unblocking',
        '1' => 'Blocking'
    ];
    return $allowedTypes[$type] ?? '';
}
function getPageName($pageName, $type)
{
    if ($pageName == "My_Customer_Blocking")
        return "my_customer_" . $type;
    else if ($pageName == "All_Customer_Blocking")
        return "all_customer_" . $type;
    else if ($pageName == "Pending_Customer_Blocking")
        return "pending_customer_" . $type;
    else
        return "";
}
function allExcelXtraRecords($con, $id)
{
    $id = intval($id);
    $query = mysqli_query($con, "SELECT b.accunt_type, b.account_no, b.banknm, b.branchnam, b.domtic_ifsc, b.swift_code, c.cusmail AS email, c.dsgntn AS designation, c.pan AS pan, c.tan AS tan, c.bilattn AS attention, c.shpcntry AS country, c.biladd AS address, c.bilcity AS city, st.sname AS state, c.shpzip AS zip_code, c.bilphone AS phone_number FROM fin_creditor_blocking x LEFT JOIN prj_creditor c ON c.id = x.parent_id LEFT JOIN creditor_bank_details b ON b.parent_id = x.parent_id LEFT JOIN prj_state st ON st.id = c.bilstate WHERE x.id = '$id'");
    if ($query && mysqli_num_rows($query) > 0) {
        return mysqli_fetch_assoc($query);
    }
    return false;
}
function safeValue($value)
{
    $value = $value ?? '';
    $value = preg_replace('/\s+/u', '', $value);
    return htmlspecialchars($value !== '' ? $value : 'Not Available');
}
function valueToStatus($value)
{
    $array = [
        "0" => "Pending",
        "1" => "Approved",
        "2" => "Pending",
        "3" => "Recheck",
        "4" => "Hold",
        "6" => "Reject"
    ];
    return $array[$value];
}
