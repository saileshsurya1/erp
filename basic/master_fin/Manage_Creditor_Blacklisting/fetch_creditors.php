<?php
require_once('../../config.php');
require_once('../../auth.php');
require_once('../../approvalmatrixfunction.php');
// Fetch company name form creditor based on subtype_id 
if (isset($_POST['subtype_id'])) {
    $type   = $_POST['type'];
    $subtype_id = $_POST['subtype_id'];
    $creditors = getCreditorsBySubtype($type, $subtype_id, $con);
    echo json_encode($creditors);
}
// Fetch company details form creditor based on creditor_ID
if (isset($_POST['creditor_Id'])) {
    $subtype_id       = $_POST['subtypeid'];
    $creditor_Id      = $_POST['creditor_Id'];
    $creditor_details = getCreditorDetailsByCreditorId($subtype_id, $creditor_Id, $con);
    echo json_encode($creditor_details);
}
// for view page history records
if (isset($_POST['action']) && $_POST['action'] == 'view_history') {
    $id     = $_POST['id'];
    $module = mysqli_real_escape_string($con, $_POST['module']);
    // 🔹 Module → Table Mapping
    $history_tables = [
        "BLOCKING"      => "fin_creditor_blocking_history",
        "BLACKLISTING"  => "fin_creditor_blacklisting_history"
    ];

    $query = "SELECT sts_remark, msg, approve_date, approve_by, appv_ip FROM $history_tables[$module] WHERE parent_id = '$id' ORDER BY id DESC";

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
            <td>" . getAllemployeedetails($con, $row['approve_by'], 1) . "</td>
            <td>{$row['appv_ip']}</td>
        </tr>";
    }

    $output .= '</table>';

    echo $output;
}
function getCreditorsBySubtype($type, $subtype_id, $con)
{
    $array = [
        1 => ['prj_supplier',  'supplier_name', 'sup_status', 'sup_tin_no', 'supplier_pan', 'supplier_tan'],
        2 => ['prj_vendor',    'vendor_name', 'vendor_status', 'tin_no', 'vendor_pan', 'vendor_tan'],
        3 => ['prj_transport', 'transport_name', 'tport_status', 'gstin', 'pan', 'tsnprt_tan']
    ];
    if (isset($array[$subtype_id])) {
        $table      = $array[$subtype_id][0];
        $name       = $array[$subtype_id][1];
        $apv_status = $array[$subtype_id][2];
        $gstin      = $array[$subtype_id][3];
        $pan        = $array[$subtype_id][4];
        $tan        = $array[$subtype_id][5];
    } else { // default
        $table      = 'prj_creditor';
        $name       = 'companynm';
        $apv_status = 'cred_status';
        $gstin      = 'gstin';
        $pan        = 'pan';
        $tan        = 'tan';
    }
    $opposite_type = ($type == 1) ? " AND c.status in ('1','0')" : " AND c.status = '$type'";

    $sql = mysqli_query($con, "SELECT c.id, c.$name AS name, c.$gstin AS gstin, c.$pan AS pan, c.$tan AS tan FROM `$table` c WHERE c.group_subtype = '$subtype_id' $opposite_type AND c.$apv_status = '1' AND NOT EXISTS (SELECT 1 FROM fin_creditor_blacklisting bx  WHERE bx.parent_id = c.id AND bx.type = '$subtype_id' AND bx.apv_status NOT IN (1, 6)) AND NOT EXISTS (SELECT 1 FROM fin_creditor_blocking blx WHERE blx.parent_id = c.id AND blx.type = '$subtype_id' AND blx.apv_status NOT IN (1, 6)) ORDER BY c.$name ASC");
    $creditors = [];

    while ($row = mysqli_fetch_assoc($sql)) {
        $creditors[] = $row;
    }

    return $creditors;
}
function getCreditorDetailsByCreditorId($subtype_id, $creditor_Id, $con)
{
    $array = [
        1 => [ // Supplier
            'table'      => 'prj_supplier',
            'mail'       => 'supplier_mail',
            'contact'    => 'supplier_contact',
            'dsgntn'     => 'dsgntn',
            'gsttreat'   => 'gsttreat',
            'gstin'      => 'sup_tin_no',
            'pan'        => 'supplier_pan',
            'tan'        => 'supplier_tan',
            'bilattn'    => 'bilattn',
            'country'    => 'shpcntry',
            'address'    => 'supplier_address',
            'city'       => 'bilcity',
            'state'      => 'bilstate',
            'zip_code'   => 'shpzip',
            'bill_phone' => 'bilphone'
        ],
        2 => [ // Vendor
            'table'      => 'prj_vendor',
            'mail'       => 'vendor_mail',
            'contact'    => 'vendor_contact',
            'dsgntn'     => 'desgn',
            'gsttreat'   => 'gsttreat',
            'gstin'      => 'tin_no',
            'pan'        => 'vendor_pan',
            'tan'        => 'vendor_tan',
            'bilattn'    => 'bilattn',
            'country'    => 'shpcntry',
            'address'    => 'vendor_address',
            'city'       => 'bilcity',
            'state'      => 'bilstate',
            'zip_code'   => 'shpzip',
            'bill_phone' => 'bilphone'
        ],
        3 => [ // Transport
            'table'      => 'prj_transport',
            'mail'       => 'transport_mail',
            'contact'    => 'transport_contact',
            'dsgntn'     => 'dsgntn',
            'gsttreat'   => 'gsttreat',
            'gstin'      => 'gstin',
            'pan'        => 'pan',
            'tan'        => 'tsnprt_tan',
            'bilattn'    => 'bilattn',
            'country'    => 'shpcntry',
            'address'    => 'transport_address',
            'city'       => 'bilcity',
            'state'      => 'bilstate',
            'zip_code'   => 'shpzip',
            'bill_phone' => 'bilphone'
        ]
    ];
    $default = [ //creditor
        'table'      => 'prj_creditor',
        'mail'       => 'cusmail',
        'contact'    => 'workph',
        'dsgntn'     => 'dsgntn',
        'gsttreat'   => 'gsttreat',
        'gstin'      => 'gstin',
        'pan'        => 'pan',
        'tan'        => 'tan',
        'bilattn'    => 'bilattn',
        'country'    => 'shpcntry',
        'address'    => 'biladd',
        'city'       => 'bilcity',
        'state'      => 'bilstate',
        'zip_code'   => 'shpzip',
        'bill_phone' => 'bilphone'
    ];

    $final = isset($array[$subtype_id]) ? $array[$subtype_id] : $default;

    $table      = $final['table'];
    $mail       = $final['mail'];
    $contact    = $final['contact'];
    $dsgntn     = $final['dsgntn'];
    $gsttreat   = $final['gsttreat'];
    $gstin      = $final['gstin'];
    $pan        = $final['pan'];
    $tan        = $final['tan'];
    $bilattn    = $final['bilattn'];
    $country    = $final['country'];
    $address    = $final['address'];
    $city       = $final['city'];
    $state      = $final['state'];
    $zip_code   = $final['zip_code'];
    $bill_phone = $final['bill_phone'];

    $sql = mysqli_query($con, "SELECT t.$mail AS email,t.$contact AS phone,t.$dsgntn AS designation,t.$gsttreat AS gst_treatment,t.$gstin AS gstin, t.$pan AS pan,t.$tan AS tan,t.$bilattn AS attention,t.$country AS country,t.$address AS address,t.$city AS city,s.sname AS state,t.$zip_code AS zip_code,t.$bill_phone  AS phone_number,c.accunt_type AS account_type,c.account_no AS account_no,c.banknm AS bank_name,c.branchnam AS branch_name,c.domtic_ifsc AS ifsc,c.swift_code AS swift FROM `$table` AS t LEFT JOIN prj_state AS s ON s.id = t.$state LEFT JOIN creditor_bank_details AS c ON c.parent_id = t.id AND c.subtype = $subtype_id WHERE t.id = $creditor_Id");

    if (!$sql) {
        return ['error' => mysqli_error($con)];
    }

    $creditor = mysqli_fetch_assoc($sql);

    return $creditor ?: [];
}
function getBlacklistingType($type)
{
    $allowedTypes = [
        '1' => 'Blacklisting',
        '2' => 'Whitelisting',
    ];
    return $allowedTypes[$type] ?? '';
}
function getBlockingType($type)
{
    $allowedTypes = [
        '0' => 'Unblocking',
        '1' => 'Blocking'
    ];
    return $allowedTypes[$type] ?? '';
}
function allExcelXtraRecords($con, $id)
{
    $id = intval($id);
    $query = mysqli_query($con, "SELECT b.accunt_type as account_type, b.account_no as account_no, b.banknm as bank_name, b.branchnam as branch_name, b.domtic_ifsc as ifsc, b.swift_code as swift, CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_mail WHEN 'prj_vendor' THEN v.vendor_mail WHEN 'prj_transport' THEN t.transport_mail WHEN 'prj_creditor' THEN c.cusmail END AS email, CASE g.lnkwith WHEN 'prj_supplier' THEN s.dsgntn WHEN 'prj_vendor' THEN v.desgn WHEN 'prj_transport' THEN t.dsgntn WHEN 'prj_creditor' THEN c.dsgntn END AS designation, CASE g.lnkwith WHEN 'prj_supplier' THEN s.bilattn WHEN 'prj_vendor' THEN v.bilattn WHEN 'prj_transport' THEN t.bilattn WHEN 'prj_creditor' THEN c.bilattn END AS attention, CASE g.lnkwith WHEN 'prj_supplier' THEN s.shpcntry WHEN 'prj_vendor' THEN v.shpcntry WHEN 'prj_transport' THEN t.shpcntry WHEN 'prj_creditor' THEN c.shpcntry END AS country, CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_address WHEN 'prj_vendor' THEN v.vendor_address WHEN 'prj_transport' THEN t.transport_address WHEN 'prj_creditor' THEN c.biladd END AS address, CASE g.lnkwith WHEN 'prj_supplier' THEN s.bilcity WHEN 'prj_vendor' THEN v.bilcity WHEN 'prj_transport' THEN t.bilcity WHEN 'prj_creditor' THEN c.bilcity END AS city, CASE g.lnkwith WHEN 'prj_supplier' THEN s.bilstate WHEN 'prj_vendor' THEN v.bilstate WHEN 'prj_transport' THEN t.bilstate WHEN 'prj_creditor' THEN c.bilstate END AS state, CASE g.lnkwith WHEN 'prj_supplier' THEN s.shpzip WHEN 'prj_vendor' THEN v.shpzip WHEN 'prj_transport' THEN t.shpzip WHEN 'prj_creditor' THEN c.shpzip END AS zip_code, CASE g.lnkwith WHEN 'prj_supplier' THEN s.bilphone WHEN 'prj_vendor' THEN v.bilphone WHEN 'prj_transport' THEN t.bilphone WHEN 'prj_creditor' THEN c.bilphone END AS phone_number FROM fin_creditor_blacklisting x LEFT JOIN mstr_emp m ON m.id = x.created_by LEFT JOIN fin_grouping_subtype g ON g.id = x.type LEFT JOIN prj_supplier s ON s.id = x.parent_id LEFT JOIN prj_vendor v ON v.id = x.parent_id LEFT JOIN prj_transport t ON t.id = x.parent_id LEFT JOIN prj_creditor c ON c.id = x.parent_id LEFT JOIN creditor_bank_details b ON b.parent_id = x.parent_id WHERE x.id = '$id'");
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
function fetchState($con, $state_id)
{
    if (empty($state_id)) {
        return 'Not Available';
    }
    $stmt = mysqli_prepare($con, "SELECT sname FROM prj_state WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $state_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = mysqli_fetch_assoc($result)) {
        return htmlspecialchars($row['sname']);
    }
    return 'Not Available';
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


function getMainTblData($con, $id)
{
    $sql  = mysqli_query($con, "SELECT apv_status,stage_no FROM fin_creditor_blacklisting WHERE id = '$id'");
    $data = mysqli_fetch_assoc($sql);
    return [$data['apv_status'], $data['stage_no']];
}


function formatDateTime($datetime, $format)
{
    if (empty($datetime) || $datetime === '0000-00-00 00:00:00' || $datetime === '0000-00-00') {
        return 'Not Available';
    }

    return date($format, strtotime($datetime));
}