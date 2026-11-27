<?php
require_once('index.php');
session_start();

// Enable error reporting (REMOVE in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get input (assuming JSON input)
$input_files = json_decode(file_get_contents("php://input"));

 $id   = isset($input_files->id) ? mysqli_real_escape_string($con, $input_files->id) : '';
 $a_id = isset($input_files->a_id) ? mysqli_real_escape_string($con, $input_files->a_id) : '';

if (empty($id) || empty($a_id)) {
    echo json_encode(["error" => "Invalid input"]);
    exit;
}

// Check DB connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Initialize arrays
$reqfrdtl = [];
$vhclmaindtl = [];
$mainactndtl = [];
$mainacpthistdtl = [];
$mainapprvldtl = [];

/* ================= MAIN QUERY ================= */
 $query = mysqli_query($con, "SELECT x.id as xid, x.asset_id, x.asset_req_no, x.req_by, x.organization, x.project, x.sub_project, x.created_on, x.appr_status, x.stage_no, x.created_on, x.total_amount, x.maintenance_status, y.description, y.serial_no, y.auto_serial, y.asset_type, y.warrenty, m.fullname, m.id AS mid, a.feild_name, a.aset_id, o.organisation, p.pname, sp.spname FROM aset_req_details AS x LEFT JOIN mstr_emp AS m ON x.req_by = m.id LEFT JOIN prj_organisation o ON x.organization = o.id LEFT JOIN prj_project p ON x.project = p.id LEFT JOIN prj_subproject sp ON x.sub_project = sp.id LEFT JOIN aset_stock_entry AS y ON x.asset_id = y.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id LEFT JOIN aset_stock_assaignment AS b ON x.asset_id = b.asset_no AND b.assaign_to = m.id WHERE x.id = '$id' AND y.auto_serial = x.asset_id AND y.auto_serial = '$a_id'");

 //echo "SELECT x.id as xid, x.asset_id, x.asset_req_no, x.req_by, x.organization, x.project, x.sub_project, x.created_on, x.appr_status, x.stage_no, x.created_on, x.total_amount, x.maintenance_status, y.description, y.serial_no, y.auto_serial, y.asset_type, y.warrenty, m.fullname, m.id AS mid, a.feild_name, a.aset_id, o.organisation, p.pname, sp.spname FROM aset_req_details AS x LEFT JOIN mstr_emp AS m ON x.req_by = m.id LEFT JOIN prj_organisation o ON x.organization = o.id LEFT JOIN prj_project p ON x.project = p.id LEFT JOIN prj_subproject sp ON x.sub_project = sp.id LEFT JOIN aset_stock_entry AS y ON x.asset_id = y.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id LEFT JOIN aset_stock_assaignment AS b ON x.asset_id = b.asset_no AND b.assaign_to = m.id WHERE x.id = '$id' AND y.auto_serial = x.asset_id AND y.auto_serial = '$a_id'";

if (!$query) {
    die("Query Error: " . mysqli_error($con));
}

$q_fatch = mysqli_fetch_object($query);

if (!$q_fatch) {
    echo json_encode(["error" => "No data found"]);
    exit;
}

/* ================= BASIC DETAILS ================= */
$req_by = getAllemployeedetails($con, $q_fatch->mid);

switch ($q_fatch->maintenance_status) {
    case 1:
        $maintenance_status = "Pending With Admin";
        break;
    case 2:
        $maintenance_status = "Pending With User";
        break;
    case 3:
        $maintenance_status = "Recheck";
        break;
    default:
        $maintenance_status = "Not Started";
}

$basic_details = [
    'maintenance_req_no' => $q_fatch->asset_req_no,
    'req_dt' => date('d-m-Y H:i:s', strtotime($q_fatch->created_on)),
    'req_by' => $req_by,
    'asset_name' => $q_fatch->description,
    'sralno' => $q_fatch->serial_no,
    'warnt' => $q_fatch->warrenty,
    'used_by' => $req_by,
    'organisation' => $q_fatch->organisation,
    'project_nm' => $q_fatch->pname,
    'subproj_nm' => $q_fatch->spname,
    'asset_typ' => $q_fatch->asset_type
];

/* ================= MESSAGE ================= */
$msg_qry = mysqli_query($con, "SELECT message FROM aset_req_msg WHERE req_id='$id'");
if ($msg_qry && mysqli_num_rows($msg_qry) > 0) {
    $msg = mysqli_fetch_object($msg_qry);
    $basic_details['message'] = $msg->message;
} else {
    $basic_details['message'] = '';
}

/* ================= REQUIRED DETAILS ================= */
$query1 = mysqli_query($con, "SELECT feild_name, amount 
FROM aset_feild_entry_maintain WHERE aset_id = '$id'");

if ($query1) {
    while ($row = mysqli_fetch_object($query1)) {
        $reqfrdtl[] = [
            'feild_name' => $row->feild_name,
            'amount' => $row->amount
        ];
    }
}

/* ================= VEHICLE ================= */
$dueryer = mysqli_query($con, "SELECT x.*, y.sub_type 
FROM aset_stock_entry x
JOIN aset_item_creation y ON x.item_name = y.id
WHERE x.auto_serial = '$a_id'");

$ftch_aset_no = mysqli_fetch_object($dueryer);

if ($ftch_aset_no && $ftch_aset_no->sub_type == '6') {

    $veh_qry = mysqli_query($con, "SELECT * FROM aset_maintainance_req 
    WHERE asset_id = '$id' AND status = '1'");

    $i = 1;
    while ($row = mysqli_fetch_object($veh_qry)) {

        $chngtyp = ($row->change_type == 1) ? "Oil Change" : "Tyre Change";

        $vhclmaindtl[] = [
            'slnoreq' => $i++,
            'chngtyp' => $chngtyp,
            'kmreading' => $row->reading_km,
            'reading_dt' => date('d-m-Y', strtotime($row->reading_dt)),
            'amount' => $row->amount_dt
        ];
    }
}

/* ================= TOTAL ================= */
$amount_fetch = mysqli_query($con, "SELECT total_amount FROM aset_req_details WHERE id = '$id'");

$ftch = mysqli_fetch_object($amount_fetch);
$total_amount = $ftch ? convertToIndianCurrency($ftch->total_amount) : "0";


/* ================= APPROVAL TRAILS ========== */
$query_action = mysqli_query($con, "SELECT id,stage_remark,req_by,date,message,ip_addrs,app_status FROM aset_req_to  WHERE req_id = '$id' ORDER BY `id` DESC");

 $at = 1;
 while ($fatch = mysqli_fetch_object($query_action)) {
     
     $sl_no = $at; 
     $stgrmrk = $fatch->stage_remark;
     $actnby = getAllemployeedetails($con, $fatch->req_by);
     $created_on = $create = date('d-m-Y h:i:s', strtotime($fatch->date));
      if ($fatch->message == '') {
         $qry = mysqli_query($con, "SELECT message FROM aset_req_msg WHERE req_id='$id'");
         $msg = mysqli_fetch_object($qry);
         $msg = $msg->message;
      } else {
         $msg = $fatch->message;
      }
         $ip = $fatch->ip_addrs; 
         $code = $fatch->app_status;
        $action_trail[] = [
            'at' => $at,
            'stgrmrk' => $stgrmrk,
            'actnby' => $actnby,
            'created_on' => $created_on,
            'msg' => $msg,
            'ip' => $ip,
            'code' => $code
        ];                          
                                          
    $at++;
 }

/* ================= RESPONSE ================= */
$result = [
    "basic_details" => $basic_details,
    "required_for" => $reqfrdtl,
    "veichile_details" => $vhclmaindtl,
    "total_amount" => $total_amount,
    "actn_trail" => $action_trail
];

echo json_encode($result);
?>