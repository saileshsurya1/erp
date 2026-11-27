<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php'); 
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
include_once "../../../erp_reports/all_activity/function.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

$menulink_url = 'maintenance/manage_complaints/sitereport/approval_sitereport.php';
$menuid = getMenuById($con, $menulink_url);
$empid = $_SESSION['ERP_SESS_ID'];
$deptid     = getdeptid($con, $empid);
$ip_address = $_SERVER['REMOTE_ADDR'];
$created_on = date('Y-m-d H:i:s');
$approve_datess = date('d-m-Y');

// PHP 5.5 compatible — no ?? operator
$id       = isset($_GET['id'])       ? $_GET['id']       : 0;
$sub_proj = isset($_GET['sub_proj']) ? $_GET['sub_proj'] : '';
$edit_id  = isset($_GET['edit_id'])  ? $_GET['edit_id']  : null;
$is_edit  = !empty($edit_id);

// ─── Fetch complaint (readonly base data) ───────────────────────────────────
if(isset($_GET['sub_proj']) && $_GET['sub_proj'] == $sub_proj) {
  $qry = mysqli_query($con,"SELECT 
    a.*,
    b.pname,
    b.id AS pid,
    c.spname,
    d.sname AS status,
    e.sname,
    f.distname,
    g.blockname,
    h.gpname,
    i.villagename,
    a.created_on AS created_dt
FROM main_complaints a
LEFT JOIN prj_project b
    ON a.costcent = b.id
LEFT JOIN prj_subproject c
    ON a.sub_proj = c.id
LEFT JOIN mstr_status d
    ON a.complaint_status = d.id
LEFT JOIN prj_state e
    ON a.sid = e.id
LEFT JOIN prj_district f
    ON a.did = f.id
LEFT JOIN prj_block g
    ON a.bid = g.id
LEFT JOIN prj_gpanchayat h
    ON a.gpid = h.id
LEFT JOIN prj_village i
    ON a.vid = i.id
WHERE a.status = '1' AND a.`id`=".$id);
} else {
  $qry = mysqli_query($con,"SELECT a.*,b.sname,c.*,a.created_on as created_dt,c.id as pid,e.distname,f.blockname,g.gpname,h.villagename FROM `main_complaints` a,`prj_state` b,`prj_project` c,`prj_district` e,`prj_block` f,`prj_gpanchayat` g,`prj_village` h WHERE a.`costcent`=c.`id` AND a.`sid`=b.`id` AND a.`did`=e.`id` AND a.`bid`=f.`id` AND a.`gpid`=g.`id` AND a.`vid`=h.`id` AND a.`status`='1' AND a.`id`=".$id);
}
$fetch = mysqli_fetch_object($qry);

if (!$fetch) {
    die("Error: No data found or query failed");
}

$prj_id = $fetch->pid;
$ticket_number    = $fetch->ticket_number;
$orgId = '';
$orgName = 'No Organisation Found';
$prj_qry_result = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='".$prj_id."'");
while ($row = mysqli_fetch_assoc($prj_qry_result)) { $prj_org = $row['ptype_org']; }
$subprj_result = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$prj_org'");
while ($row = mysqli_fetch_assoc($subprj_result)) { $orgId = $row['id']; $orgName = $row['organisation']; }

$qry1 = mysqli_query($con,"SELECT a.*,b.pname,c.spname,d.sname as status,e.sname,f.distname,g.blockname,h.gpname,i.villagename,a.created_on as created_dt,j.habitatname FROM `main_complaints` a,`prj_project` b,`prj_subproject` c,`mstr_status` d,`prj_state` e,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`prj_order_add` j WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`sid`=e.`id` AND a.`did`=f.`id` AND a.`bid`=g.`id` AND a.`gpid`=h.`id` AND a.`vid`=i.`id` AND a.`complaint_status`=d.`id` AND a.`status`='1' AND a.`hid`=j.`id` AND a.`id`=".$id);
$fetch1 = mysqli_fetch_object($qry1);

// ─── Fetch existing site report for edit pre-fill ───────────────────────────
$er = array(); // PHP 5.5 compatible array()
$edit_problems = array();
$edit_materials = array();
if ($is_edit) {
  $er_qry = mysqli_query($con, "SELECT * FROM `main_sitereports` WHERE `unique_id`='".mysqli_real_escape_string($con,$edit_id)."' AND `status`='1' LIMIT 1");
  if ($er_qry && mysqli_num_rows($er_qry) > 0) {
    $er = mysqli_fetch_assoc($er_qry);
  } else {
    $is_edit = false;
  }
  $ep_qry = mysqli_query($con, "SELECT * FROM `main_problems` WHERE `unique_id`='".mysqli_real_escape_string($con,$edit_id)."' AND `status`='1'");
  while($ep = mysqli_fetch_assoc($ep_qry)) { $edit_problems[] = $ep; }
  $em_qry = mysqli_query($con, "SELECT mmr.*,pi.inventory_name FROM `main_materials_replaced` mmr LEFT JOIN `prj_inventory` pi ON mmr.godown=pi.id WHERE mmr.`unique_id`='".mysqli_real_escape_string($con,$edit_id)."' AND mmr.`status`='1'");
  while($em = mysqli_fetch_assoc($em_qry)) { $edit_materials[] = $em; }
}

// Helper: safe edit value — PHP 5.5 compatible (no ??)
function ev($er, $key, $default='') {
  return htmlspecialchars(isset($er[$key]) ? $er[$key] : $default);
}

$history = "-1";

// ─── File upload helper ─────────────────────────────────────────────────────
function uploadImage($file, $folderpath)
{
    if (empty($file['name'])) {
        return null;
    }

    $allowed_types = array(
        'image/jpeg'                                                     => 'jpg',
        'image/jpg'                                                      => 'jpg',
        'image/png'                                                      => 'png',
        'application/pdf'                                                => 'pdf',
        'application/msword'                                             => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-excel'                                       => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx'
    );

    $mime_type = mime_content_type($file['tmp_name']);

    if (!array_key_exists($mime_type, $allowed_types)) {
        return "Only JPG, JPEG, PNG, PDF, DOC, DOCX, XLS, XLSX files are allowed";
    }

    $extension = $allowed_types[$mime_type];
    $file_name = time() . '_' . rand(1000, 9999) . '.' . $extension;
    $output_path = $folderpath . $file_name;

    // Compress only image files
    if (in_array($mime_type, array('image/jpeg', 'image/jpg', 'image/png'))) {

        if ($mime_type == 'image/png') {
            $img = imagecreatefrompng($file['tmp_name']);
        } else {
            $img = imagecreatefromjpeg($file['tmp_name']);
        }

        imagejpeg($img, $output_path, 40);
        imagedestroy($img);

    } else {

        move_uploaded_file($file['tmp_name'], $output_path);
    }

    return $file_name;
}

// ═══════════════════════════════════════════════════════════════
// EDIT SUBMIT
// ═══════════════════════════════════════════════════════════════
if (isset($_POST['usrsbmt_edit'])) {
  $edit_uid         = mysqli_real_escape_string($con, $_POST['edit_unique_id']);
  $complaint_status = $_POST['complaint_status'];
  $geoloc           = mysqli_real_escape_string($con, $_POST['geoloc']);
  $geotime          = date("Y-m-d H:i:s", strtotime($_POST['geotime']));
  $sitereachtime    = date("Y-m-d H:i:s", strtotime($_POST['sitereachtime']));
  $lstloc           = mysqli_real_escape_string($con, $_POST['lstloc']);
  $comptime         = date("Y-m-d H:i:s", strtotime($_POST['comptime']));
  $discvr           = mysqli_real_escape_string($con, $_POST['discvr']);
  $wrntclm = isset($_POST['edit_wrntclm']) ? mysqli_real_escape_string($con, $_POST['edit_wrntclm']) : '';
  $nowrntclm        = mysqli_real_escape_string($con, $_POST['nowrntclm']);
  $dmgmatloc        = mysqli_real_escape_string($con, $_POST['dmgmatloc']);
  $lbrexp           = mysqli_real_escape_string($con, $_POST['lbrexp']);
  $fuelexp          = mysqli_real_escape_string($con, $_POST['fuelexp']);
  $otherexp         = mysqli_real_escape_string($con, $_POST['otherexp']);
  $otherexpdtls     = mysqli_real_escape_string($con, $_POST['otherexpdtls']);
  $wrkdtls          = mysqli_real_escape_string($con, $_POST['wrkdtls']);
  $message          = 'Please approve my sitereport update.';
  $approve_status   = 0;
  $apprv_stage      = 0;
  $old_row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `main_sitereports` WHERE `unique_id`='$edit_uid' LIMIT 1"));

  $sitepic_name = (!empty($_FILES['sitepic']['name'])) ? uploadImage($_FILES['sitepic'], '../../images/sites/')       : $old_row['sitepic'];
  $befrpic_name = (!empty($_FILES['befrpic']['name'])) ? uploadImage($_FILES['befrpic'], '../../images/beforewrk/')  : $old_row['befrpic'];
  $wrkpic_name  = (!empty($_FILES['wrkpic']['name']))  ? uploadImage($_FILES['wrkpic'],  '../../images/works/')       : $old_row['wrkpic'];
  $aftrpic_name = (!empty($_FILES['aftrpic']['name'])) ? uploadImage($_FILES['aftrpic'], '../../images/afterwrk/')   : $old_row['aftrpic'];
  $lbrpic_name  = (!empty($_FILES['lbrpic']['name']))  ? uploadImage($_FILES['lbrpic'],  '../../images/labourpics/') : $old_row['lbrpic'];
  $fuelpic_name = (!empty($_FILES['fuelpic']['name'])) ? uploadImage($_FILES['fuelpic'], '../../images/fuelpics/')   : $old_row['fuelpic'];
    $insertValuesSQL = uploadImage($_FILES['othrpics'],'../../images/otherpics/');
    if (!empty($_FILES['othrpics']['name'])) {
        $othrpics_name = uploadImage($_FILES['othrpics'], '../../images/otherpics/');
        if ($othrpics_name) {
            $chk = mysqli_query($con, "SELECT id FROM main_sitereports_otherpics WHERE unique_id='$edit_uid' LIMIT 1");
            if (mysqli_num_rows($chk) > 0) {
                mysqli_query($con, "UPDATE main_sitereports_otherpics SET othrpics='$othrpics_name', created_on='$created_on' WHERE unique_id='$edit_uid'");
            } else {
                mysqli_query($con, "INSERT INTO main_sitereports_otherpics (unique_id, ticket_number, othrpics, created_on, status) VALUES ('$edit_uid', '$ticket_number', '$othrpics_name', '$created_on', '1')");
            }
        }
    }
$upd = "UPDATE `main_sitereports` SET
    `geoloc`='$geoloc', `geotime`='$geotime', `sitereachtime`='$sitereachtime',
    `lstloc`='$lstloc', `comptime`='$comptime', `discvr`='$discvr',
    `wrntclm`='$wrntclm', `nowrntclm`='$nowrntclm', `dmgmatloc`='$dmgmatloc',
    `lbrexp`='$lbrexp', `fuelexp`='$fuelexp', `otherexp`='$otherexp',
    `otherexpdtls`='$otherexpdtls', `wrkdtls`='$wrkdtls',
    `sitepic`='$sitepic_name', `befrpic`='$befrpic_name', `wrkpic`='$wrkpic_name',
    `aftrpic`='$aftrpic_name', `lbrpic`='$lbrpic_name', `fuelpic`='$fuelpic_name',
    `complaint_status`='$complaint_status',`apprv_status`='0',`apprv_stage`='0'
    WHERE `unique_id`='$edit_uid'";
  $upd_sql = mysqli_query($con, $upd);

  mysqli_query($con, "UPDATE `main_complaints` SET `complaint_status`='$complaint_status' WHERE `id`=".$id);

  mysqli_query($con, "UPDATE `main_problems` SET `status`='0' WHERE `unique_id`='$edit_uid'");
  if (!empty($_POST['prblm'])) {
    foreach ($_POST['prblm'] as $k => $prblm_val) {
      $prblm_v  = mysqli_real_escape_string($con, $prblm_val);
      $action_v = mysqli_real_escape_string($con, $_POST['actiontkn'][$k]);
      // Skip blank rows on server side as well
      if (trim($prblm_v) === '' && trim($action_v) === '') continue;
      mysqli_query($con, "INSERT INTO `main_problems` (`prblm`,`actiontkn`,`unique_id`,`created_on`,`status`) VALUES ('$prblm_v','$action_v','$edit_uid','$created_on','1')");
    }
  }
// Handle othrpics update
if (!empty($_FILES['othrpics']['name'])) {
    $othrpics_name = uploadImage($_FILES['othrpics'], '../../images/otherpics/');
    if ($othrpics_name) {
        // Check if a record already exists for this unique_id
        $chk = mysqli_query($con, "SELECT id FROM main_sitereports_otherpics WHERE unique_id='$edit_uid' LIMIT 1");
        if (mysqli_num_rows($chk) > 0) {
            mysqli_query($con, "UPDATE main_sitereports_otherpics SET othrpics='$othrpics_name', created_on='$created_on' WHERE unique_id='$edit_uid'");
        } else {
            mysqli_query($con, "INSERT INTO main_sitereports_otherpics (unique_id, ticket_number, othrpics, created_on, status) VALUES ('$edit_uid', '$ticket_number', '$othrpics_name', '$created_on', '1')");
        }
    }
}
  mysqli_query($con, "UPDATE `main_materials_replaced` SET `status`='0' WHERE `unique_id`='$edit_uid'");
  $sitereport = mysqli_fetch_assoc(
    mysqli_query($con,
    "SELECT id FROM main_sitereports
     WHERE unique_id='$edit_uid'")
);

$sitereport_id = $sitereport['id'];

mysqli_query($con,
"INSERT INTO main_sitereports_history
(
    sitereport_id,
    approve_by,
    approve_date,
    status,
    remark,
    apvl_stage,
    ip_address,
    dtlmsg
)
VALUES
(
    '$sitereport_id',
    '$empid',
    '$created_on',
    '0',
    'Request Updated',
    '0',
    '$ip_address',
    '$message'
)");
   $ordmsg_sql =  "UPDATE main_sitereports_history
SET status='94'
WHERE sitereport_id='$sitereport_id'";
            $sqlmsg = mysqli_query($con, $ordmsg_sql);
            /* ==============================
       Activity Log
    ============================== */

    $module          = "Maintenance";
    $sub_module      = "Complaint Management";
    $sub_sub_module  = "Site Report";
    $sub_sub_module2 = "My Site Report";
    $sts_dtls        = "Updated";
    $module_dtls     = "maintenance/manage_complaints/sitereport/view_sitereport.php?id=".$id;

    storeAllActivity(
        $con,
        $module,
        $sub_module,
        $module_dtls,
        $sts_dtls,
        $ip_address,
        $empid,
        $sub_sub_module,
        $sub_sub_module2
    );


    /* ==============================
       Approval Matrix
    ============================== */

    $get_tbl      = "main_sitereports_history";
    $frngky       = "sitereport_id";
    $main_id      = "id";
    $frntbl_app   = "approve_by";
    $frntbl_sts   = "status";
    $frntbl_stg   = "apvl_stage";

    $req_amount   = '';

    $group_idcol  = '';
    $group_id     = '';

    $employeeid = getapprover(
        $con,
        $menuid,
        $apprv_stage,
        $approve_status,
        $prj_id,
        $sub_proj,
        $deptid,
        $req_amount,
        $empid,
        $get_tbl,
        $frngky,
        $main_id,
        $frntbl_sts,
        $frntbl_stg,
        $frntbl_app,
        $orgId,
        $group_idcol,
        $group_id
    );

    $approver_ids = explode(',', $employeeid);
    $notificationmsg =
        "Site Report for Ticket No : ".$ticket_number.
        " updated by ".$_SESSION['ERP_SESS_FULLNAME'].
        " and is pending for approval.";

    foreach($approver_ids as $approver_id){

        saveNotice(
            $con,
            $sitereport_id,
            "Site Report",
            "",
            $menulink_url,
            "",
            $notificationmsg,
            trim($approver_id),
            $empid,
            $created_on
        );
    }
  if (!empty($_POST['materials'])) {
    $prj_id_post    = $_POST['prj_id'];
    $subPrj_id_post = $_POST['subPrj_id'];
    $url       = $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
    $createdBy = $_SESSION['ERP_SESS_ID'];
    $transacDate = date('Y-m-d');
    $createdAt   = date("Y-m-d h:i:sa");
    foreach ($_POST['materials'] as $j => $mat) {
      $org   = mysqli_real_escape_string($con, $_POST['organisation'][$j]);
      $gdwn  = mysqli_real_escape_string($con, $_POST['godown'][$j]);
      $mat_v = mysqli_real_escape_string($con, $mat);
      $lpp_v = mysqli_real_escape_string($con, $_POST['lpp'][$j]);
      $qty_v = mysqli_real_escape_string($con, $_POST['matslno'][$j]);
      $dmg_v = mysqli_real_escape_string($con, $_POST['damage'][$j]);
      $thf_v = mysqli_real_escape_string($con, $_POST['theft'][$j]);
      mysqli_query($con, "INSERT INTO `main_materials_replaced` (`organisation`,`godown`,`materials`,`lpp`,`matslno`,`unique_id`,`created_on`,`status`) VALUES ('$org','$gdwn','$mat_v','$lpp_v','$qty_v','$edit_uid','$created_on','1')");
      mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`,`transac_date`,`transac_receivedQty`,`transac_issuedQty`,`transac_with`,`transac_withType`,`transac_withProject`,`transac_withSubProject`,`transac_withOrganisation`,`transac_store`,`transac_organisation`,`transac_project`,`transac_subProject`,`transac_refNo`,`transac_category`,`transac_raisedBy`,`transac_approvedBy`,`transac_createdBy`,`transac_createdAt`,`transac_createdFrom`) VALUES ('$mat_v','$transacDate','0','$qty_v','Use','Maintenance Complaint','NA','NA','NA','$gdwn','$org','$prj_id_post','$subPrj_id_post','$edit_uid','Material Used in Maintenance Complaint','$createdBy','NA','$createdBy','$createdAt','$url')");
      mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`,`transac_date`,`transac_receivedQty`,`transac_issuedQty`,`transac_with`,`transac_withType`,`transac_withProject`,`transac_withSubProject`,`transac_withOrganisation`,`transac_store`,`transac_organisation`,`transac_project`,`transac_subProject`,`transac_refNo`,`transac_category`,`transac_raisedBy`,`transac_approvedBy`,`transac_createdBy`,`transac_createdAt`,`transac_createdFrom`) VALUES ('$mat_v','$transacDate','0','$dmg_v','Damage','Maintenance Complaint','NA','NA','NA','$gdwn','$org','$prj_id_post','$subPrj_id_post','$edit_uid','Material Damage in Maintenance Complaint','$createdBy','NA','$createdBy','$createdAt','$url')");
      mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`,`transac_date`,`transac_receivedQty`,`transac_issuedQty`,`transac_with`,`transac_withType`,`transac_withProject`,`transac_withSubProject`,`transac_withOrganisation`,`transac_store`,`transac_organisation`,`transac_project`,`transac_subProject`,`transac_refNo`,`transac_category`,`transac_raisedBy`,`transac_approvedBy`,`transac_createdBy`,`transac_createdAt`,`transac_createdFrom`) VALUES ('$mat_v','$transacDate','0','$thf_v','Theft','Maintenance Complaint','NA','NA','NA','$gdwn','$org','$prj_id_post','$subPrj_id_post','$edit_uid','Material Theft in Maintenance Complaint','$createdBy','NA','$createdBy','$createdAt','$url')");
    }
  }

  if ($upd_sql) {
    $msg = "<p style='color:green;'><strong>Site report updated successfully.</strong></p>";
  } else {
    $msg = "<p style='color:red;'><strong>Update failed. Please try again.</strong></p>";
  }
  echo '<script>location.href="user_sitereport.php"</script>';
}

// ═══════════════════════════════════════════════════════════════
// ADD SUBMIT
// ═══════════════════════════════════════════════════════════════
if(isset($_POST['usrsbmt'])) {
  $ticket_number    = $fetch->ticket_number;
  $complaint_by     = $fetch->complaintby_id;
  $empid            = $_SESSION['ERP_SESS_ID'];
  $empfname         = $_SESSION['ERP_SESS_FULLNAME'];
  $costcent         = $_POST['costcent'];
  $sub_proj         = $_POST['sub_proj'];
  $sid              = $_POST['sid'];
  $did              = $_POST['did'];
  $bid              = $_POST['bid'];
  $gpid             = $_POST['gpid'];
  $vid              = $_POST['vid'];
  $hid              = $_POST['hid'];
  $approve_status   = 0;
  $apprv_stage      = 0;
  $remarkss         = 'Request Raised';
  $message          = 'Please approve my sitereport update.';
  $geoloc           = mysqli_real_escape_string($con,$_POST['geoloc']);
  $geotime          = date("Y-m-d H:i:s", strtotime($_POST['geotime']));
  $sitereachtime    = date("Y-m-d H:i:s", strtotime($_POST['sitereachtime']));
  $lstloc           = mysqli_real_escape_string($con,$_POST['lstloc']);
  $comptime         = date("Y-m-d H:i:s", strtotime($_POST['comptime']));
  $discvr           = mysqli_real_escape_string($con,$_POST['discvr']);
  $wrntclm          = mysqli_real_escape_string($con,$_POST['wrntclm']);
  $nowrntclm        = mysqli_real_escape_string($con, $_POST['nowrntclm']);
  $dmgmatloc        = mysqli_real_escape_string($con, $_POST['dmgmatloc']);
  $lbrexp           = mysqli_real_escape_string($con, $_POST['lbrexp']);
  $fuelexp          = mysqli_real_escape_string($con, $_POST['fuelexp']);
  $otherexp         = mysqli_real_escape_string($con, $_POST['otherexp']);
  $otherexpdtls     = mysqli_real_escape_string($con, $_POST['otherexpdtls']);
  $wrkdtls          = mysqli_real_escape_string($con, $_POST['wrkdtls']);
  $complaint_status = $_POST['complaint_status'];
  $created_on       = date('Y-m-d H:i:s');
  $unique_id        = rand(10000,1000000);
  $sitepic_name     = uploadImage($_FILES['sitepic'],'../../images/sites/');
  $befrpic_name     = uploadImage($_FILES['befrpic'],'../../images/beforewrk/');
  $wrkpic_name      = uploadImage($_FILES['wrkpic'],'../../images/works/');
  $aftrpic_name     = uploadImage($_FILES['aftrpic'],'../../images/afterwrk/');
  $lbrpic_name      = uploadImage($_FILES['lbrpic'],'../../images/labourpics/');
  $fuelpic_name     = uploadImage($_FILES['fuelpic'],'../../images/fuelpics/');
  $orgId            = mysqli_real_escape_string($con, $_POST['orgId']);
  $insquery = "INSERT INTO `main_sitereports` (`unique_id`,`complaint_id`,`complaint_by`,`ticket_number`,`empid`,`empfname`,`costcent`,`sub_proj`,`sid`,`did`,`bid`,`gpid`,`vid`,`hid`,`geoloc`,`geotime`,`sitereachtime`,`lstloc`,`comptime`,`discvr`,`wrntclm`,`nowrntclm`,`dmgmatloc`,`lbrexp`,`fuelexp`,`otherexp`,`otherexpdtls`,`sitepic`,`befrpic`,`wrkpic`,`aftrpic`,`lbrpic`,`fuelpic`,`wrkdtls`,`cuscntct`,`created_on`,`complaint_status`,`status`,`apprv_status`,`approved_by`,`apprv_stage`,`orgId`) VALUES ('$unique_id','$id','$complaint_by','$ticket_number','$empid','$empfname','$costcent','$sub_proj','$sid','$did','$bid','$gpid','$vid','$hid','$geoloc','$geotime','$sitereachtime','$lstloc','$comptime','$discvr','$wrntclm','$nowrntclm','$dmgmatloc','$lbrexp','$fuelexp','$otherexp','$otherexpdtls','$sitepic_name','$befrpic_name','$wrkpic_name','$aftrpic_name','$lbrpic_name','$fuelpic_name','$wrkdtls','','$created_on','$complaint_status','1','0','0','0','$orgId')";
  $sql = mysqli_query($con, $insquery);
  $last_id = mysqli_insert_id($con);

  mysqli_query($con, "INSERT INTO main_sitereports_history (sitereport_id,approve_by,approve_date,status,remark,apvl_stage,ip_address,dtlmsg) VALUES ('$last_id','$empid','$created_on','$approve_status','$remarkss','$apprv_stage','$ip_address','$message')");
    /* ==============================
       Activity Log
    ============================== */

    $module          = "Maintenance";
    $sub_module      = "Complaint Management";
    $sub_sub_module  = "Site Report";
    $sub_sub_module2 = "My Site Report";
    $sts_dtls        = "Raised";
    $module_dtls     = "maintenance/manage_complaints/sitereport/view_sitereport.php?id=".$last_id;

    storeAllActivity(
        $con,
        $module,
        $sub_module,
        $module_dtls,
        $sts_dtls,
        $ip_address,
        $empid,
        $sub_sub_module,
        $sub_sub_module2
    );


    /* ==============================
       Approval Matrix
    ============================== */

    $get_tbl      = "main_sitereports_history";
    $frngky       = "sitereport_id";
    $main_id      = "id";
    $frntbl_app   = "approve_by";
    $frntbl_sts   = "status";
    $frntbl_stg   = "apvl_stage";

    $req_amount   = '';

    $group_idcol  = '';
    $group_id     = '';

    $employeeid = getapprover(
        $con,
        $menuid,
        $apprv_stage,
        $approve_status,
        $prj_id,
        $sub_proj,
        $deptid,
        $req_amount,
        $empid,
        $get_tbl,
        $frngky,
        $main_id,
        $frntbl_sts,
        $frntbl_stg,
        $frntbl_app,
        $orgId,
        $group_idcol,
        $group_id
    );

    $approver_ids = explode(',', $employeeid);
    $notificationmsg =
        "Site Report for Ticket No : ".$ticket_number.
        " submitted by ".$_SESSION['ERP_SESS_FULLNAME'].
        " and is pending for approval.";

    foreach($approver_ids as $approver_id){

        saveNotice(
            $con,
            $last_id,
            "Site Report",
            "",
            $menulink_url,
            "",
            $notificationmsg,
            trim($approver_id),
            $empid,
            $created_on
        );
    }
  $insertValuesSQL = uploadImage($_FILES['othrpics'],'../../images/otherpics/');
  $insert = mysqli_query($con,"INSERT INTO main_sitereports_otherpics (unique_id,ticket_number,othrpics,created_on,status) VALUES ('$unique_id','$ticket_number','$insertValuesSQL','$created_on','1')");

  if ($sql) {
    if (!empty($_POST['prblm'])) {
      foreach ($_POST['prblm'] as $i => $prblm_val) {
        $prblm     = mysqli_real_escape_string($con, $prblm_val);
        $actiontkn = mysqli_real_escape_string($con, $_POST['actiontkn'][$i]);
        // Skip completely blank rows on server side as well
        if (trim($prblm) === '' && trim($actiontkn) === '') continue;
        mysqli_query($con, "INSERT INTO `main_problems` (`prblm`,`actiontkn`,`unique_id`,`created_on`,`status`) VALUES ('$prblm','$actiontkn','$unique_id','$created_on','1')");
      }
    }
    if ($sql && ($_POST['materials'] != '')) {
      $numresults     = count($_POST['materials']);
      $url            = $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
      $createdBy      = $_SESSION['ERP_SESS_ID'];
      $transacDate    = date('Y-m-d');
      $createdAt      = date("Y-m-d h:i:sa");
      $prj_id_post    = $_POST['prj_id'];
      $subPrj_id_post = $_POST['subPrj_id'];
      for($j = 0; $j < $numresults; $j++) {
        $organisation = $_POST['organisation'][$j];
        $godown       = $_POST['godown'][$j];
        $materials    = $_POST['materials'][$j];
        $matslno      = $_POST['matslno'][$j];
        $damage       = $_POST['damage'][$j];
        $theft        = $_POST['theft'][$j];
        $lpp          = $_POST['lpp'][$j];
        mysqli_query($con, "INSERT INTO `main_materials_replaced` (`organisation`,`godown`,`materials`,`lpp`,`matslno`,`unique_id`,`created_on`,`status`) VALUES ('$organisation','$godown','$materials','$lpp','$matslno','$unique_id','$created_on','1')");
        mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`,`transac_date`,`transac_receivedQty`,`transac_issuedQty`,`transac_with`,`transac_withType`,`transac_withProject`,`transac_withSubProject`,`transac_withOrganisation`,`transac_store`,`transac_organisation`,`transac_project`,`transac_subProject`,`transac_refNo`,`transac_category`,`transac_raisedBy`,`transac_approvedBy`,`transac_createdBy`,`transac_createdAt`,`transac_createdFrom`) VALUES ('$materials','$transacDate','0','$matslno','Use','Maintenance Complaint','NA','NA','NA','$godown','$organisation','$prj_id_post','$subPrj_id_post','$unique_id','Material Used in Maintenance Complaint','$createdBy','NA','$createdBy','$createdAt','$url')");
        mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`,`transac_date`,`transac_receivedQty`,`transac_issuedQty`,`transac_with`,`transac_withType`,`transac_withProject`,`transac_withSubProject`,`transac_withOrganisation`,`transac_store`,`transac_organisation`,`transac_project`,`transac_subProject`,`transac_refNo`,`transac_category`,`transac_raisedBy`,`transac_approvedBy`,`transac_createdBy`,`transac_createdAt`,`transac_createdFrom`) VALUES ('$materials','$transacDate','0','$damage','Damage','Maintenance Complaint','NA','NA','NA','$godown','$organisation','$prj_id_post','$subPrj_id_post','$unique_id','Material Damage in Maintenance Complaint','$createdBy','NA','$createdBy','$createdAt','$url')");
        mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`,`transac_date`,`transac_receivedQty`,`transac_issuedQty`,`transac_with`,`transac_withType`,`transac_withProject`,`transac_withSubProject`,`transac_withOrganisation`,`transac_store`,`transac_organisation`,`transac_project`,`transac_subProject`,`transac_refNo`,`transac_category`,`transac_raisedBy`,`transac_approvedBy`,`transac_createdBy`,`transac_createdAt`,`transac_createdFrom`) VALUES ('$materials','$transacDate','0','$theft','Theft','Maintenance Complaint','NA','NA','NA','$godown','$organisation','$prj_id_post','$subPrj_id_post','$unique_id','Material Theft in Maintenance Complaint','$createdBy','NA','$createdBy','$createdAt','$url')");
      }

    }
    mysqli_query($con, "UPDATE `main_complaints` SET `complaint_status`='$complaint_status' WHERE `id`=".$id);
    mysqli_query($con, "UPDATE `mstr_au_hi_pfr` SET `status`='1' WHERE `request_noId`=".$id);
    $msg = "<p style='color:#1578a5;'><strong>Report submitted & Complaint status updated successfully</strong></p>";
  } else {
    $msg = "<p style='color:#1578a5;'><strong>Report can't be submitted</strong></p>";
  }
  echo '<script>location.href="add_sitereport.php"</script>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $is_edit ? 'Edit' : 'Add'; ?> Site Report : Suryam Group</title>

<script>
// ── Shared datetime validation helper ──────────────────────────────────────
function parseCustomDateTime(str) {
  var parts = str.trim().split(' ');
  var datePart = parts[0], timePart = parts[1], ampm = parts[2];
  var dp = datePart.split('-').map(Number);
  var tp = timePart.split(':').map(Number);
  var day=dp[0], month=dp[1], year=dp[2], hours=tp[0], minutes=tp[1];
  if (ampm.toLowerCase()==='pm' && hours<12) hours+=12;
  if (ampm.toLowerCase()==='am' && hours===12) hours=0;
  return new Date(year, month-1, day, hours, minutes);
}

// ── Shared helper: filter blank problem rows from a wrapper ────────────────
// Removes DOM rows where BOTH fields are blank.
// Returns false (block submit) if:
//   - procheck is Yes but zero filled rows remain after cleanup
//   - any row has only one field filled (partial)
function validateProblemRows(wrapperSel, radioBtnSel) {
  var checkedVal = $(radioBtnSel + ':checked').val();
  if (checkedVal !== 'Yes') return true; // No validation needed

  // Step 1: Remove all blank append-rows (dynamically added rows)
  $(wrapperSel + ' .append-row').each(function () {
    var pVal = $.trim($(this).find("textarea[name='prblm[]']").val());
    var aVal = $.trim($(this).find("textarea[name='actiontkn[]']").val());
    if (pVal === '' && aVal === '') {
      $(this).remove();
    }
  });

  // Step 2: Collect ALL remaining rows (static first row + any leftover append-rows)
  var allRows = $(wrapperSel).find("textarea[name='prblm[]']").closest('.col-lg-12');
  var hasPartial  = false;
  var filledCount = 0;

  allRows.each(function () {
    var pVal = $.trim($(this).find("textarea[name='prblm[]']").val());
    var aVal = $.trim($(this).find("textarea[name='actiontkn[]']").val());

    if (pVal === '' && aVal === '') {
      // Fully blank — skip (static row stays in DOM but won't submit if blank)
      return;
    }

    if (pVal !== '' && aVal !== '') {
      filledCount++;
    } else {
      // Partial fill
      if (pVal !== '' && aVal === '') {
        $(this).find("textarea[name='actiontkn[]']").css('border', '2px solid #ec1313');
      } else {
        $(this).find("textarea[name='prblm[]']").css('border', '2px solid #ec1313');
      }
      hasPartial = true;
    }
  });

  if (hasPartial) {
    alert('Some problem rows are partially filled. Please complete both "Problem" and "Action Taken" fields, or leave both blank.');
    return false;
  }

  if (filledCount === 0) {
    alert('You selected "Yes" for problems but left all fields blank. Please fill in at least one problem and action taken, or select "No".');
    $(wrapperSel).find("textarea[name='prblm[]']").first().css('border', '2px solid #ec1313').focus();
    return false;
  }

  return true;
}

// ── SERVER-SIDE SAFETY: disable blank textarea submission ──────────────────
// Before form submits, clear the name attribute on fully-blank static rows
// so they are NOT posted. This is a secondary safety net alongside JS removal.
function disableBlankStaticProblemRow(wrapperSel) {
  var $firstRow = $(wrapperSel).find("textarea[name='prblm[]']").first().closest('.col-lg-12');
  var pVal = $.trim($firstRow.find("textarea[name='prblm[]']").val());
  var aVal = $.trim($firstRow.find("textarea[name='actiontkn[]']").val());
  if (pVal === '' && aVal === '') {
    // Temporarily remove name so blank values don't POST
    $firstRow.find("textarea[name='prblm[]']").removeAttr('name');
    $firstRow.find("textarea[name='actiontkn[]']").removeAttr('name');
  }
}

$(document).ready(function(){

  // ── ADD form validation ────────────────────────────────────────────────
  $("#usrsbmt").click(function(){
    var geoloc=$("#geoloc").val(), geotime=$("#geotime").val(),
        sitereachtime=$("#sitereachtime").val(), lstloc=$("#lstloc").val(),
        comptime=$("#comptime").val(), discvr=$("#discvr").val(),
        sitepic=$("#sitepic").val(), befrpic=$("#befrpic").val(),
        wrkpic=$("#wrkpic").val(), aftrpic=$("#aftrpic").val(),
        wrkdtls=$("#wrkdtls").val(), complaint_status=$("#complaint_status").val();

    if(geoloc==''){$('#geoloc').css("border","2px solid #ec1313");alert("Provide the location where you started your work");$('#geoloc').focus();return false;}
    if(geotime==''){$('#geoloc').css("border","1px solid #D3D3D3");$('#geotime').css("border","2px solid #ec1313");alert("Provide the exact time when you started your journey");$('#geotime').focus();return false;}
    if(sitereachtime==''){$('#geotime').css("border","1px solid #D3D3D3");$('#sitereachtime').css("border","2px solid #ec1313");alert("Provide the exact time when you reached the site");$('#sitereachtime').focus();return false;}
    if(parseCustomDateTime(sitereachtime)<=parseCustomDateTime(geotime)){$('#sitereachtime').css("border","2px solid #ec1313");alert("Site reach time must be later than journey start time");$('#sitereachtime').focus();return false;}
    if(lstloc==''){$('#sitereachtime').css("border","1px solid #D3D3D3");$('#lstloc').css("border","2px solid #ec1313");alert("Provide the last location");$('#lstloc').focus();return false;}
    if(comptime==''){$('#lstloc').css("border","1px solid #D3D3D3");$('#comptime').css("border","2px solid #ec1313");alert("Provide completion time");$('#comptime').focus();return false;}
    if(discvr===''||isNaN(discvr)||Number(discvr)<=0){$('#comptime').css("border","1px solid #D3D3D3");$('#discvr').css("border","2px solid #ec1313");alert("Enter a valid distance in km");$('#discvr').focus();return false;}
    if(sitepic==''){$('#discvr').css("border","1px solid #D3D3D3");$('#sitepic').css("border","2px solid #ec1313");alert("Provide a site photo");$('#sitepic').focus();return false;}
    if(befrpic==''){$('#sitepic').css("border","1px solid #D3D3D3");$('#befrpic').css("border","2px solid #ec1313");alert("Provide a before-repair photo");$('#befrpic').focus();return false;}
    if(wrkpic==''){$('#befrpic').css("border","1px solid #D3D3D3");$('#wrkpic').css("border","2px solid #ec1313");alert("Provide a photo during work");$('#wrkpic').focus();return false;}
    if(aftrpic==''){$('#wrkpic').css("border","1px solid #D3D3D3");$('#aftrpic').css("border","2px solid #ec1313");alert("Provide an after-repair photo");$('#aftrpic').focus();return false;}
    if(wrkdtls==''){$('#aftrpic').css("border","1px solid #D3D3D3");$('#wrkdtls').css("border","2px solid #ec1313");alert("Describe today's work details");$('#wrkdtls').focus();return false;}
    if(complaint_status==''){$('#wrkdtls').css("border","1px solid #D3D3D3");$('#complaint_status').css("border","2px solid #ec1313");alert("Select complaint status");$('#complaint_status').focus();return false;}

    // ── Validate problem rows (ADD) ────────────────────────────────────
    if (!validateProblemRows('.addProblem', 'input[name="procheck"]')) {
      return false;
    }
    // Disable blank static row from posting
    disableBlankStaticProblemRow('.addProblem');

    return true;
  });

  // ── Reset red borders on problem textareas when user types ────────────
  $(document).on("input", ".addProblem textarea, .edit_addProblem textarea", function () {
    $(this).css("border", "");
  });

  // ── EDIT form validation ───────────────────────────────────────────────
  $("#usrsbmt_edit").click(function(){
    var geoloc=$("#edit_geoloc").val(), geotime=$("#edit_geotime").val(),
        sitereachtime=$("#edit_sitereachtime").val(), lstloc=$("#edit_lstloc").val(),
        comptime=$("#edit_comptime").val(), discvr=$("#edit_discvr").val(),
        wrkdtls=$("#edit_wrkdtls").val(), complaint_status=$("#edit_complaint_status").val();

    if(geoloc==''){alert("Provide journey start location");$('#edit_geoloc').focus();return false;}
    if(geotime==''){alert("Provide journey start time");$('#edit_geotime').focus();return false;}
    if(sitereachtime==''){alert("Provide site reach time");$('#edit_sitereachtime').focus();return false;}
    if(parseCustomDateTime(sitereachtime)<=parseCustomDateTime(geotime)){alert("Site reach time must be later than journey start time");$('#edit_sitereachtime').focus();return false;}
    if(lstloc==''){alert("Provide last location");$('#edit_lstloc').focus();return false;}
    if(comptime==''){alert("Provide completion time");$('#edit_comptime').focus();return false;}
    if(discvr===''||isNaN(discvr)||Number(discvr)<=0){alert("Enter a valid distance in km");$('#edit_discvr').focus();return false;}
    if(wrkdtls==''){alert("Describe work details");$('#edit_wrkdtls').focus();return false;}
    if(complaint_status==''){alert("Select complaint status");$('#edit_complaint_status').focus();return false;}

    // ── Validate problem rows (EDIT) ───────────────────────────────────
    if (!validateProblemRows('.edit_addProblem', 'input[name="edit_procheck"]')) {
      return false;
    }
    // Disable blank static row from posting
    disableBlankStaticProblemRow('.edit_addProblem');

    return true;
  });

  // ── Godown → Materials (ADD form) ─────────────────────────────────────
  $("#godown").change(function(){
    var gdwn_id=$(this).val();
    if(gdwn_id!=""){
      $.ajax({url:"../get_materials.php",data:{godown_id:gdwn_id},type:'POST',success:function(r){$("#materials").html($.trim(r));}});
    } else { $("#materials").html("<option value=''>Select A Godown First</option>"); }
  });
  $("#materials").change(function(){
    var mat=$(this).val();
    if(mat!=""){
      $.ajax({url:"../get_lpp.php",data:{materials:mat},type:'POST',success:function(r){$("#lpp").val($.trim(r));}});
    }
  });

  // ── Godown → Materials (EDIT form) ────────────────────────────────────
  $("#edit_godown").change(function(){
    var gdwn_id=$(this).val();
    if(gdwn_id!=""){
      $.ajax({url:"../get_materials.php",data:{godown_id:gdwn_id},type:'POST',success:function(r){$("#edit_materials").html($.trim(r));}});
    }
  });
  $("#edit_materials").change(function(){
    var mat=$(this).val();
    if(mat!=""){
      $.ajax({url:"../get_lpp.php",data:{materials:mat},type:'POST',success:function(r){$("#edit_lpp").val($.trim(r));}});
    }
  });

  // ── Cascading location dropdowns ──────────────────────────────────────
  function bindCascade(sidId, didId, bidId, gpidId, vidId){
    $(sidId).change(function(){ if($(this).val()!=""){ $.ajax({url:"../../district.php",data:{sid:$(this).val()},type:'POST',success:function(r){$(didId).html($.trim(r));}}); }});
    $(didId).change(function(){ if($(this).val()!=""){ $.ajax({url:"../../block.php",data:{did:$(this).val()},type:'POST',success:function(r){$(bidId).html($.trim(r));}}); }});
    $(bidId).change(function(){  if($(this).val()!=""){ $.ajax({url:"../../gp.php",data:{bid:$(this).val()},type:'POST',success:function(r){$(gpidId).html($.trim(r));}}); }});
    $(gpidId).change(function(){ if($(this).val()!=""){ $.ajax({url:"../../village.php",data:{gpid:$(this).val()},type:'POST',success:function(r){$(vidId).html($.trim(r));}}); }});
  }
  bindCascade('#sid','#did','#bid','#gpid','#vid');

  // ── Add/Remove Problem rows ───────────────────────────────────────────
  function bindProblemRows(wrapper, addBtn){
    var x=1;
    $(addBtn).click(function(e){
      e.preventDefault();
      if(x<10){ x++;
        $(wrapper).append('<div class="col-lg-12 append-row" style="margin-top:20px;"><div class="col-lg-4"><div class="form-group"><label>Problem</label><textarea name="prblm[]" class="form-control" rows="3" style="resize:none;"></textarea></div></div><div class="col-lg-6"><div class="form-group"><label>Action Taken</label><textarea name="actiontkn[]" class="form-control" rows="3" style="resize:none;"></textarea></div></div><div class="col-lg-2"><label>Action</label><br><button class="btn btn-danger remove-row" style="margin-top:5px;">Remove</button></div></div>');
      }
    });
    $(wrapper).on("click",".remove-row",function(e){ e.preventDefault(); $(this).closest('.append-row').remove(); x--; });
  }
  bindProblemRows('.addProblem',      '.AddPrblm');
  bindProblemRows('.edit_addProblem', '.edit_AddPrblm');

  // ── Add/Remove Material rows (ADD form) ───────────────────────────────
  var matCount=1;
  $(".Add").click(function(e){
    e.preventDefault();
    if(matCount<10){ matCount++;
      var n=matCount;
      $(".addMaterial").append('<div class="col-lg-12 append-row" style="margin-top:20px;"><div class="col-lg-2"><div class="form-group"><label>Organisation</label><select class="form-control" name="organisation[]"><option value="<?php echo $orgId; ?>"><?php echo $orgName; ?></option></select></div></div><div class="col-lg-2"><div class="form-group"><label>Godown</label><select class="form-control select2" name="godown[]" id="godown'+n+'" data-id="'+n+'"><option value="">-- SELECT --</option><?php $gqry = mysqli_query($con, "SELECT * FROM prj_inventory WHERE status='1'"); while ($gr = mysqli_fetch_object($gqry)) { echo '<option value="'.$gr->id.'">' .$gr->inventory_name .'</option>'; } ?></select></div></div><div class="col-lg-2"><div class="form-group"><label>Material</label><select class="form-control select2" name="materials[]" id="materials'+n+'" data-id="'+n+'"><option value="">-- No Data --</option></select></div></div><div class="col-lg-1"><div class="form-group"><label>LPP</label><input type="text" name="lpp[]" id="lpp'+n+'" class="form-control" readonly></div></div><div class="col-lg-1"><div class="form-group"><label>Use</label><input type="number" name="matslno[]" class="form-control"></div></div><div class="col-lg-1"><div class="form-group"><label>Damage</label><input type="number" name="damage[]" class="form-control"></div></div><div class="col-lg-1"><div class="form-group"><label>Theft</label><input type="number" name="theft[]" class="form-control"></div></div><div class="col-lg-2"><label>Action</label><br><button class="btn btn-danger remove-row">Remove</button></div></div>');
      $("#godown"+n).change(function(){
        var dId=$(this).attr("data-id"), gId=$(this).val();
        if(gId!=""){ $.ajax({url:"../get_materials.php",data:{godown_id:gId},type:'POST',success:function(r){$("#materials"+dId).html($.trim(r));}}); }
      });
      $("#materials"+n).change(function(){
        var dId=$(this).attr("data-id"), mId=$(this).val();
        if(mId!=""){ $.ajax({url:"../get_lpp.php",data:{materials:mId},type:'POST',success:function(r){$("#lpp"+dId).val($.trim(r));}}); }
      });
      if(typeof $.fn.select2==='function'){ $("#godown"+n+",#materials"+n).select2(); }
    }
  });
  $(".addMaterial").on("click",".remove-row",function(e){ e.preventDefault(); $(this).closest('.append-row').remove(); matCount--; });

  // ── Add/Remove Material rows (EDIT form) ──────────────────────────────
  var editMatCount=1;
  $(".edit_Add").click(function(e){
    e.preventDefault();
    if(editMatCount<10){ editMatCount++;
      var n=editMatCount;
      $(".edit_addMaterial").append('<div class="col-lg-12 append-row" style="margin-top:20px;"><div class="col-lg-2"><div class="form-group"><label>Organisation</label><select class="form-control" name="organisation[]"><option value="<?php echo $orgId; ?>"><?php echo $orgName; ?></option></select></div></div><div class="col-lg-2"><div class="form-group"><label>Godown</label><select class="form-control select2" name="godown[]" id="edit_godown'+n+'" data-id="'+n+'"><option value="">-- SELECT --</option><?php $gqry2=mysqli_query($con,"SELECT * FROM prj_inventory WHERE status='1'"); while($gr2=mysqli_fetch_object($gqry2)){ echo '<option value="'.$gr2->id.'">' .$gr2->inventory_name .'</option>'; } ?></select></div></div><div class="col-lg-2"><div class="form-group"><label>Material</label><select class="form-control select2" name="materials[]" id="edit_materials'+n+'" data-id="'+n+'"><option value="">-- No Data --</option></select></div></div><div class="col-lg-1"><div class="form-group"><label>LPP</label><input type="text" name="lpp[]" id="edit_lpp'+n+'" class="form-control" readonly></div></div><div class="col-lg-1"><div class="form-group"><label>Use</label><input type="number" name="matslno[]" class="form-control"></div></div><div class="col-lg-1"><div class="form-group"><label>Damage</label><input type="number" name="damage[]" class="form-control"></div></div><div class="col-lg-1"><div class="form-group"><label>Theft</label><input type="number" name="theft[]" class="form-control"></div></div><div class="col-lg-2"><label>Action</label><br><button class="btn btn-danger remove-row">Remove</button></div></div>');
      $("#edit_godown"+n).change(function(){
        var dId=$(this).attr("data-id"), gId=$(this).val();
        if(gId!=""){ $.ajax({url:"../get_materials.php",data:{godown_id:gId},type:'POST',success:function(r){$("#edit_materials"+dId).html($.trim(r));}}); }
      });
      $("#edit_materials"+n).change(function(){
        var dId=$(this).attr("data-id"), mId=$(this).val();
        if(mId!=""){ $.ajax({url:"../get_lpp.php",data:{materials:mId},type:'POST',success:function(r){$("#edit_lpp"+dId).val($.trim(r));}}); }
      });
    }
  });
  $(".edit_addMaterial").on("click",".remove-row",function(e){ e.preventDefault(); $(this).closest('.append-row').remove(); editMatCount--; });

  // ── Toggle panels ─────────────────────────────────────────────────────
  $(".details").hide();
  $("#btndlt").click(function(){ $(".details").toggle(); });
  $(".addbtndlts").hide();
  $("#btndlts").click(function(){ $(".addbtndlts").toggle(); });
  $(".statusdetails").hide();
  $("#stacheck").click(function(){ $(".statusdetails").toggle(); });

  // ── Warranty / storage toggles ────────────────────────────────────────
  $("input[name='wrntclm']").change(function(){
    if($(this).val()=="No"){ $("#nowrntclm").attr("required",true); $("#displayreason").show(); }
    else { $("#displayreason").hide(); $("#nowrntclm").removeAttr("required"); }
  });
  $("input[name='storlclm']").change(function(){
    if($(this).val()=="Yes"){ $("#dmgmatloc").attr("required",true); $("#displaysloc").show(); }
    else { $("#displaysloc").hide(); $("#dmgmatloc").removeAttr("required"); }
  });
  $("input[name='procheck']").change(function(){
    if($(this).val()=="Yes"){ $(".addProblem").show(); }
    else { $(".addProblem").hide(); }
  });
  $("input[name='matcheck']").change(function(){
    if($(this).val()=="Yes"){ $(".addMaterials").show(); }
    else { $(".addMaterials").hide(); }
  });
  $("input[name='edit_wrntclm']").change(function(){
    if($(this).val()=="No"){ $("#edit_displayreason").show(); }
    else { $("#edit_displayreason").hide(); }
  });
  $("input[name='edit_storlclm']").change(function(){
    if($(this).val()=="Yes"){ $("#edit_displaysloc").show(); }
    else { $("#edit_displaysloc").hide(); }
  });
  $("input[name='edit_procheck']").change(function(){
    if($(this).val()=="Yes"){ $(".edit_addProblem").show(); }
    else { $(".edit_addProblem").hide(); }
  });
  $("input[name='edit_matcheck']").change(function(){
    if($(this).val()=="Yes"){ $(".edit_addMaterials").show(); }
    else { $(".edit_addMaterials").hide(); }
  });

  // ── Datetime pickers ──────────────────────────────────────────────────
  $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({format:'DD-MM-YYYY LT'});
  $('#edit_datetimepicker1,#edit_datetimepicker2,#edit_datetimepicker3').datetimepicker({format:'DD-MM-YYYY LT'});

  // ── Distance validation ───────────────────────────────────────────────
  $("#discvr,#edit_discvr").on("input",function(){
    var v=$(this).val();
    if(v!=='' && !/^[1-9]\d*$/.test(v)){ alert('Enter a valid positive distance in km'); $(this).val(''); $(this).focus(); }
  });

});

function validateNumber(event){
  var key=window.event?event.keyCode:event.which;
  if(event.keyCode===8||event.keyCode===46) return true;
  if(key<48||key>57) return false;
  return true;
}
</script>
</head>
<body>
<div id="page-wrapper">
<section class="top-sec" id="pageContent">
  <div class="row">
    <div class="col-lg-12">
      <h4 class="alert-success my-1 p-1 text-center">
        <?php echo $is_edit ? 'Edit' : 'Add'; ?> Site Report For Complaint Ticket: <?php echo $fetch->ticket_number; ?>
        <span class="float-right list_icon mt-1">
          <a href="#" onclick="javascript:location.href=document.referrer;return false;"><i class="fa-solid fa-square-left fa-xl"></i></a>
        </span>
      </h4>
    </div>
  </div>

  <?php if(isset($statusMsg)){ echo "<i style='color:#33D15B;'>".$statusMsg."</i>"; } ?>
  <?php if(isset($msg)){        echo "<i style='color:#33D15B;'>".$msg."</i>"; } ?>

<?php if(!$is_edit): ?>
<!-- ═══════════════════════════════════════════════════════════════════════
     ADD FORM
════════════════════════════════════════════════════════════════════════ -->
<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

  <legend><h5><b style="color:#ce2727;">Projects &amp; Site Details: <input type="checkbox" name="btndlt" id="btndlt"></b></h5></legend>
  <div class="details">
    <fieldset style="margin-left:10px;">
      <div class="col-lg-12">
        <div class="col-lg-6"><div class="form-group"><label>Project Name</label>
          <select name="costcent" id="costcent" class="form-control" readonly><option value="<?php echo $fetch->costcent; ?>"><?php echo $fetch->pname; ?></option></select></div></div>
          <input type="hidden" class="form-control" name="orgId" id="orgId" value="<?php echo $orgId; ?>">
        <div class="col-lg-6"><div class="form-group"><label>SubProject Name</label>
          <select name="sub_proj" id="sub_proj" class="form-control" readonly><option value="<?php echo $fetch->sub_proj; ?>"><?php echo $fetch->spname; ?></option></select></div></div>
      </div>
      <div class="col-lg-12">
        <div class="col-lg-4"><div class="form-group"><label>State</label>
          <select name="sid" id="sid" class="form-control" readonly><option value="<?php echo $fetch->sid; ?>"><?php echo $fetch->sname; ?></option></select></div></div>
        <div class="col-lg-4"><div class="form-group"><label>District</label>
          <select name="did" id="did" class="form-control" readonly><option value="<?php echo $fetch->did; ?>"><?php echo $fetch->distname; ?></option></select></div></div>
        <div class="col-lg-4"><div class="form-group"><label>Block</label>
          <select name="bid" id="bid" class="form-control" readonly><option value="<?php echo $fetch->bid; ?>"><?php echo $fetch->blockname; ?></option></select></div></div>
      </div>
      <div class="col-lg-12">
        <div class="col-lg-4"><div class="form-group"><label>Gram Panchayat</label>
          <select name="gpid" id="gpid" class="form-control" readonly><option value="<?php echo $fetch->gpid; ?>"><?php echo $fetch->gpname; ?></option></select></div></div>
        <div class="col-lg-4"><div class="form-group"><label>Village</label>
          <select name="vid" id="vid" class="form-control" readonly><option value="<?php echo $fetch->vid; ?>"><?php echo $fetch->villagename; ?></option></select></div></div>
        <div class="col-lg-4"><div class="form-group"><label>Habitat</label>
          <select name="hid" id="hid" class="form-control" readonly><option value="<?php echo $fetch->hid; ?>"><?php echo isset($fetch1->habitatname) ? $fetch1->habitatname : $fetch->hid; ?></option></select></div></div>
      </div>
    </fieldset>
  </div>

  <fieldset style="margin-left:10px;">
    <legend><h5><b style="color:#ce2727;">Work Details:</b></h5></legend>
    <div class="col-lg-12">
      <div class="col-lg-4"><div class="form-group"><label>Journey Started From <span class="text-danger">*</span></label>
        <input type="text" name="geoloc" id="geoloc" class="form-control" placeholder="Location" autocomplete="off"></div></div>
      <div class="col-lg-4"><div class="form-group"><label>Starting Time With Date<span class="text-danger">*</span></label>
        <div class="input-group date" id="datetimepicker1">
          <input type="text" class="form-control" name="geotime" id="geotime" autocomplete="off">
          <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
        </div></div></div>
      <div class="col-lg-4"><div class="form-group"><label>Reached Site At<span class="text-danger">*</span></label>
        <div class="input-group date" id="datetimepicker2">
          <input type="text" class="form-control" name="sitereachtime" id="sitereachtime" autocomplete="off">
          <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
        </div></div></div>
    </div>
    <div class="col-lg-12">
      <div class="col-lg-4"><div class="form-group"><label>Last Location<span class="text-danger">*</span></label>
        <input type="text" name="lstloc" id="lstloc" class="form-control" placeholder="Last Worked Place" autocomplete="off"></div></div>
      <div class="col-lg-4"><div class="form-group"><label>Closure/Completion Time<span class="text-danger">*</span></label>
        <div class="input-group date" id="datetimepicker3">
          <input type="text" class="form-control" name="comptime" id="comptime" autocomplete="off">
          <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
        </div></div></div>
      <div class="col-lg-4"><div class="form-group"><label>Distance Covered<span class="text-danger">*</span></label>
        <div class="input-group">
          <input type="number" name="discvr" id="discvr" class="form-control" placeholder="in kms" autocomplete="off">
          <span class="input-group-addon"><b>KMs</b></span>
        </div></div></div>
    </div>

    <div class="col-lg-12"><div class="col-lg-12">
      <fieldset><legend><h6><b style="color:#ce2727;">Work Details In Brief <span class="text-danger">*</span>: <input type="checkbox" name="btndlts" id="btndlts"></b></h6></legend>
        <div class="addbtndlts" style="display:none;">
          <div class="col-lg-12"><div class="col-lg-8"><div class="form-group"><label>Work Details In Brief<span class="text-danger">*</span></label>
            <textarea class="form-control" rows="3" name="wrkdtls" id="wrkdtls" style="resize:none;" placeholder="Describe your today's work in details"></textarea>
          </div></div></div>
        </div>
      </fieldset>
    </div></div>

    <div class="col-lg-12"><div class="col-lg-12">
      <fieldset>
        <legend><h6><b style="color:#ce2727;">Problems Faced During Work &nbsp;
          <input type="radio" name="procheck" value="Yes"> Yes &nbsp;
          <input type="radio" name="procheck" value="No"> No</b></h6></legend>
        <div class="addProblem" style="display:none;">
          <!-- Static first row — stays in DOM; blank name attrs disabled before POST if empty -->
          <div class="col-lg-12">
            <div class="col-lg-4"><div class="form-group"><label>Problem</label>
              <textarea name="prblm[]" id="prblm" class="form-control" rows="3" style="resize:none;"></textarea></div></div>
            <div class="col-lg-6"><div class="form-group"><label>Action Taken</label>
              <textarea name="actiontkn[]" id="actiontkn" class="form-control" rows="3" style="resize:none;"></textarea></div></div>
            <div class="col-lg-2"><div class="form-group"><label>Add More</label>
              <div><button class="btn btn-primary AddPrblm">Add</button></div></div></div>
          </div>
          <!-- Dynamically added rows go here as .append-row divs -->
        </div>
      </fieldset>
    </div></div>

    <div class="col-lg-12"><div class="col-lg-12">
      <fieldset><legend><h6><b style="color:#ce2727;">Expenses Made:</b></h6></legend>
        <div class="col-lg-12">
          <div class="col-lg-6"><div class="form-group"><label>Labour Expenses</label>
            <div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" name="lbrexp" id="lbrexp" class="form-control" onkeypress="return validateNumber(event);" placeholder="9699.99" autocomplete="off"></div></div></div>
          <div class="col-lg-6"><div class="form-group"><label>Photo With All Labours</label>
            <input type="file" name="lbrpic" id="lbrpic" class="form-control"></div></div>
        </div>
        <div class="col-lg-12">
          <div class="col-lg-6"><div class="form-group"><label>Fuel Expenses</label>
            <div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" name="fuelexp" id="fuelexp" class="form-control" onkeypress="return validateNumber(event);" placeholder="9699.99" autocomplete="off"></div></div></div>
          <div class="col-lg-6"><div class="form-group"><label>Photo Proof of Fuel Expenses</label>
            <input type="file" name="fuelpic" id="fuelpic" class="form-control"></div></div>
        </div>
        <div class="col-lg-12">
          <div class="col-lg-3"><div class="form-group"><label>Other Expenses</label>
            <div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" name="otherexp" id="otherexp" class="form-control" onkeypress="return validateNumber(event);" placeholder="9699.99" autocomplete="off"></div></div></div>
          <div class="col-lg-3"><div class="form-group"><label>Photo Proofs of Other Expenses</label>
            <input type="file" name="othrpics" id="othrpics" class="form-control"></div></div>
          <div class="col-lg-6"><div class="form-group"><label>Mention Briefly About Other Expenses</label>
            <textarea class="form-control" rows="3" name="otherexpdtls" id="otherexpdtls" style="resize:none;"></textarea></div></div>
        </div>
      </fieldset>
    </div></div>

    <div class="col-lg-12"><div class="col-lg-12">
      <fieldset><legend><h6><b style="color:#ce2727;">Photos Gallery:</b> <small style="color:#ce2727; font-weight:bolder; font-size:11px;">(*Each photo &lt; 1MB)</small></h6></legend>
        <div class="col-lg-12">
          <div class="col-lg-3"><div class="form-group"><label>Site Photo<span class="text-danger">*</span></label><input type="file" name="sitepic" id="sitepic" class="form-control"></div></div>
          <div class="col-lg-3"><div class="form-group"><label>Before Repair Photo<span class="text-danger">*</span></label><input type="file" name="befrpic" id="befrpic" class="form-control"></div></div>
          <div class="col-lg-3"><div class="form-group"><label>Photo During Work/Repair<span class="text-danger">*</span></label><input type="file" name="wrkpic" id="wrkpic" class="form-control"></div></div>
          <div class="col-lg-3"><div class="form-group"><label>After Repair Photo<span class="text-danger">*</span></label><input type="file" name="aftrpic" id="aftrpic" class="form-control"></div></div>
        </div>
      </fieldset>
    </div></div>
  </fieldset>

  <fieldset style="margin-left:10px;">
    <legend><h5><b style="color:#ce2727;">Current Status<span class="text-danger">*</span>:</b></h5></legend>
    <div class="col-lg-12"><div class="col-lg-4"><div class="form-group">
      <label>Complaint Status By End Of Day</label>
      <select class="form-control" name="complaint_status" id="complaint_status" required>
        <option value="">Select Status</option>
        <?php
        $sql_status = mysqli_query($con, "SELECT * FROM mstr_status WHERE id=2 OR id=3 OR id=4 OR id=5 OR id=8");
        while ($result = mysqli_fetch_object($sql_status)) {
          echo '<option value="'.$result->id.'">'.$result->sname.'</option>';
        }
        ?>
      </select>
    </div></div></div>
  </fieldset>

  <fieldset style="margin-left:10px;">
    <legend><h5><b style="color:#ce2727;">Closure Status: <input type="checkbox" name="stacheck" id="stacheck" value="check"> Check If Work Completed/Closed</b></h5></legend>
    <div class="statusdetails">
      <div class="col-lg-12"><div class="col-lg-12">
        <fieldset><legend><h6><b style="color:#ce2727;">Material Replaced?
          <input type="radio" name="matcheck" id="matcheck" value="Yes"> Yes &nbsp;
          <input type="radio" name="matcheck" id="matcheck" value="No"> No</b></h6></legend>
          <div class="addMaterials" style="display:none;">
            <input type="hidden" name="prj_id" value="<?php echo $prj_id; ?>">
            <input type="hidden" name="subPrj_id" value="<?php echo isset($_GET['sub_proj']) ? $_GET['sub_proj'] : ''; ?>">
            <div class="addMaterial">
              <div class="col-lg-12">
                <div class="col-lg-2"><div class="form-group"><label>Organisation</label>
                  <select name="organisation[]" id="organisation" class="form-control"><option value="<?php echo $orgId; ?>"><?php echo $orgName; ?></option></select></div></div>
                <div class="col-lg-2"><div class="form-group"><label>Godown</label>
                  <select name="godown[]" id="godown" class="form-control select2">
                    <option value="">Select Godown</option>
                    <?php $qryorg=mysqli_query($con,"SELECT * FROM prj_inventory WHERE status='1'"); while($rorg=mysqli_fetch_object($qryorg)){ echo "<option value='".$rorg->id."'>".$rorg->inventory_name."</option>"; } ?>
                  </select></div></div>
                <div class="col-lg-2"><div class="form-group"><label>Material</label>
                  <select name="materials[]" id="materials" class="form-control select2"><option value="">---No Data---</option></select></div></div>
                <div class="col-lg-1"><div class="form-group"><label>LPP</label><input type="text" name="lpp[]" id="lpp" class="form-control" readonly></div></div>
                <div class="col-lg-1"><div class="form-group"><label>Use</label><input type="number" name="matslno[]" id="qty" class="form-control" placeholder="Qty"></div></div>
                <div class="col-lg-1"><div class="form-group"><label>Damage</label><input type="number" name="damage[]" id="qty_d" class="form-control" placeholder="Qty"></div></div>
                <div class="col-lg-1"><div class="form-group"><label>Theft</label><input type="number" name="theft[]" id="qty_t" class="form-control" placeholder="Qty"></div></div>
                <div class="col-lg-2"><div class="form-group"><label>Add More</label><a href="javascript:void(0)" class="btn btn-primary Add">Add</a></div></div>
              </div>
            </div>
          </div>
        </fieldset>
      </div></div>

      <div class="col-lg-12"><div class="col-lg-12">
        <fieldset><legend><h6><b style="color:#ce2727;">Warranty Claimed?
          <input type="radio" name="wrntclm" id="wrntclm" value="Yes"> Yes &nbsp;
          <input type="radio" name="wrntclm" id="wrntclm" value="No"> No</b></h6></legend>
          <div class="col-lg-12"><div class="col-lg-10" id="displayreason" style="display:none;">
            <div class="form-group"><label>If No, Mention Why?</label>
              <textarea name="nowrntclm" id="nowrntclm" class="form-control" rows="2" style="resize:none;"></textarea></div></div></div>
        </fieldset>
      </div></div>

      <div class="col-lg-12"><div class="col-lg-12">
        <fieldset><legend><h6><b style="color:#ce2727;">Damaged Material Storage:
          <input type="radio" name="storlclm" id="storlclm" value="Yes"> Yes &nbsp;
          <input type="radio" name="storlclm" id="storlclm" value="No"> No</b></h6></legend>
          <div class="col-lg-12"><div class="col-lg-6" id="displaysloc" style="display:none;">
            <div class="form-group"><label>Storage Location</label>
              <select name="dmgmatloc" id="dmgmatloc" class="form-control select2">
                <option value="">Select Godown</option>
                <?php $qryorg2=mysqli_query($con,"SELECT * FROM prj_inventory WHERE status='1'"); while($rorg2=mysqli_fetch_object($qryorg2)){ echo "<option value='".$rorg2->id."'>".$rorg2->inventory_name."</option>"; } ?>
              </select></div></div></div>
        </fieldset>
      </div></div>
    </div>
  </fieldset>

  <div class="col-lg-12">
    <input type="submit" name="usrsbmt" id="usrsbmt" value="ADD REPORT" class="btn btn-success mr-2" style="float:right;">
  </div>
  <p style="padding-top:20px;">&nbsp;</p>
</form>

<?php else: ?>
<!-- ═══════════════════════════════════════════════════════════════════════
     EDIT FORM
════════════════════════════════════════════════════════════════════════ -->
<form name="edit_form" method="post" class="forms-sample" enctype="multipart/form-data">
  <input type="hidden" name="edit_unique_id" value="<?php echo htmlspecialchars($er['unique_id']); ?>">
  <input type="hidden" name="prj_id"    value="<?php echo $prj_id; ?>">
  <input type="hidden" name="subPrj_id" value="<?php echo htmlspecialchars(isset($_GET['sub_proj']) ? $_GET['sub_proj'] : ''); ?>">

  <legend><h5><b style="color:#ce2727;">Projects &amp; Site Details (Read-Only): <input type="checkbox" name="btndlt" id="btndlt"></b></h5></legend>
  <div class="details">
    <fieldset style="margin-left:10px;">
      <div class="col-lg-12">
        <div class="col-lg-6"><div class="form-group"><label>Project Name</label>
          <input type="text" class="form-control" value="<?php echo htmlspecialchars($fetch->pname); ?>" readonly></div></div>
        <div class="col-lg-6"><div class="form-group"><label>SubProject Name</label>
          <input type="text" class="form-control" value="<?php echo htmlspecialchars($fetch->spname); ?>" readonly></div></div>
      </div>
      <div class="col-lg-12">
        <div class="col-lg-4"><div class="form-group"><label>State</label>
          <input type="text" class="form-control" value="<?php echo htmlspecialchars($fetch->sname); ?>" readonly></div></div>
        <div class="col-lg-4"><div class="form-group"><label>District</label>
          <input type="text" class="form-control" value="<?php echo htmlspecialchars($fetch->distname); ?>" readonly></div></div>
        <div class="col-lg-4"><div class="form-group"><label>Block</label>
          <input type="text" class="form-control" value="<?php echo htmlspecialchars($fetch->blockname); ?>" readonly></div></div>
      </div>
      <div class="col-lg-12">
        <div class="col-lg-4"><div class="form-group"><label>Gram Panchayat</label>
          <input type="text" class="form-control" value="<?php echo htmlspecialchars($fetch->gpname); ?>" readonly></div></div>
        <div class="col-lg-4"><div class="form-group"><label>Village</label>
          <input type="text" class="form-control" value="<?php echo htmlspecialchars($fetch->villagename); ?>" readonly></div></div>
        <div class="col-lg-4"><div class="form-group"><label>Habitat</label>
          <input type="text" class="form-control" value="<?php echo htmlspecialchars(isset($fetch1->habitatname) ? $fetch1->habitatname : ''); ?>" readonly></div></div>
      </div>
    </fieldset>
  </div>

  <fieldset style="margin-left:10px;">
    <legend><h5><b style="color:#ce2727;">Work Details:</b></h5></legend>
    <div class="col-lg-12">
      <div class="col-lg-4"><div class="form-group"><label>Journey Started From</label>
        <input type="text" name="geoloc" id="edit_geoloc" class="form-control" value="<?php echo ev($er,'geoloc'); ?>" autocomplete="off"></div></div>
      <div class="col-lg-4"><div class="form-group"><label>Starting Time With Date</label>
        <div class="input-group date" id="edit_datetimepicker1">
          <input type="text" class="form-control" name="geotime" id="edit_geotime" autocomplete="off"
            value="<?php echo !empty($er['geotime']) ? date('d-m-Y h:i A', strtotime($er['geotime'])) : ''; ?>">
          <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
        </div></div></div>
      <div class="col-lg-4"><div class="form-group"><label>Reached Site At</label>
        <div class="input-group date" id="edit_datetimepicker2">
          <input type="text" class="form-control" name="sitereachtime" id="edit_sitereachtime" autocomplete="off"
            value="<?php echo !empty($er['sitereachtime']) ? date('d-m-Y h:i A', strtotime($er['sitereachtime'])) : ''; ?>">
          <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
        </div></div></div>
    </div>
    <div class="col-lg-12">
      <div class="col-lg-4"><div class="form-group"><label>Last Location</label>
        <input type="text" name="lstloc" id="edit_lstloc" class="form-control" value="<?php echo ev($er,'lstloc'); ?>" autocomplete="off"></div></div>
      <div class="col-lg-4"><div class="form-group"><label>Closure/Completion Time</label>
        <div class="input-group date" id="edit_datetimepicker3">
          <input type="text" class="form-control" name="comptime" id="edit_comptime" autocomplete="off"
            value="<?php echo !empty($er['comptime']) ? date('d-m-Y h:i A', strtotime($er['comptime'])) : ''; ?>">
          <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
        </div></div></div>
      <div class="col-lg-4"><div class="form-group"><label>Distance Covered</label>
        <div class="input-group">
          <input type="number" name="discvr" id="edit_discvr" class="form-control" value="<?php echo ev($er,'discvr'); ?>">
          <span class="input-group-addon"><b>KMs</b></span>
        </div></div></div>
    </div>

    <div class="col-lg-12"><div class="col-lg-12">
      <fieldset><legend><h6><b style="color:#ce2727;">Work Details In Brief: <input type="checkbox" name="btndlts" id="btndlts" checked></b></h6></legend>
        <div class="addbtndlts">
          <div class="col-lg-12"><div class="col-lg-8"><div class="form-group"><label>Work Details In Brief</label>
            <textarea class="form-control" rows="3" name="wrkdtls" id="edit_wrkdtls" style="resize:none;"><?php echo ev($er,'wrkdtls'); ?></textarea>
          </div></div></div>
        </div>
      </fieldset>
    </div></div>

    <div class="col-lg-12"><div class="col-lg-12">
      <fieldset><legend><h6><b style="color:#ce2727;">Problems Faced During Work &nbsp;
        <input type="radio" name="edit_procheck" value="Yes" <?php echo !empty($edit_problems) ? 'checked' : ''; ?>> Yes &nbsp;
        <input type="radio" name="edit_procheck" value="No"  <?php echo empty($edit_problems)  ? 'checked' : ''; ?>> No</b></h6></legend>
        <div class="edit_addProblem" <?php echo !empty($edit_problems) ? '' : 'style="display:none;"'; ?>>
          <?php if(!empty($edit_problems)): foreach($edit_problems as $ep): ?>
          <div class="col-lg-12 append-row" style="margin-top:10px;">
            <div class="col-lg-4"><div class="form-group"><label>Problem</label>
              <textarea name="prblm[]" class="form-control" rows="3" style="resize:none;"><?php echo htmlspecialchars($ep['prblm']); ?></textarea></div></div>
            <div class="col-lg-6"><div class="form-group"><label>Action Taken</label>
              <textarea name="actiontkn[]" class="form-control" rows="3" style="resize:none;"><?php echo htmlspecialchars($ep['actiontkn']); ?></textarea></div></div>
            <div class="col-lg-2"><label>Action</label><br>
              <button class="btn btn-danger remove-row" style="margin-top:5px;">Remove</button></div>
          </div>
          <?php endforeach; else: ?>
          <!-- Static first row for edit form -->
          <div class="col-lg-12 append-row" style="margin-top:10px;">
            <div class="col-lg-4"><div class="form-group"><label>Problem</label>
              <textarea name="prblm[]" class="form-control" rows="3" style="resize:none;"></textarea></div></div>
            <div class="col-lg-6"><div class="form-group"><label>Action Taken</label>
              <textarea name="actiontkn[]" class="form-control" rows="3" style="resize:none;"></textarea></div></div>
            <div class="col-lg-2"><label>&nbsp;</label></div>
          </div>
          <?php endif; ?>
          <div class="col-lg-12"><div class="col-lg-2">
            <button class="btn btn-primary edit_AddPrblm">+ Add More</button>
          </div></div>
        </div>
      </fieldset>
    </div></div>

    <div class="col-lg-12"><div class="col-lg-12">
      <fieldset><legend><h6><b style="color:#ce2727;">Expenses Made:</b></h6></legend>
        <div class="col-lg-12">
          <div class="col-lg-6"><div class="form-group"><label>Labour Expenses</label>
            <div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" name="lbrexp" id="edit_lbrexp" class="form-control" onkeypress="return validateNumber(event);" value="<?php echo ev($er,'lbrexp'); ?>"></div></div></div>
          <div class="col-lg-6"><div class="form-group"><label>Photo With All Labours <?php if(!empty($er['lbrpic'])): ?><small>(Current: <?php echo htmlspecialchars($er['lbrpic']); ?>)</small><?php endif; ?></label>
            <input type="file" name="lbrpic" id="lbrpic" class="form-control"></div></div>
        </div>
        <div class="col-lg-12">
          <div class="col-lg-6"><div class="form-group"><label>Fuel Expenses</label>
            <div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" name="fuelexp" id="edit_fuelexp" class="form-control" onkeypress="return validateNumber(event);" value="<?php echo ev($er,'fuelexp'); ?>"></div></div></div>
          <div class="col-lg-6"><div class="form-group"><label>Fuel Photo <?php if(!empty($er['fuelpic'])): ?><small>(Current: <?php echo htmlspecialchars($er['fuelpic']); ?>)</small><?php endif; ?></label>
            <input type="file" name="fuelpic" id="fuelpic" class="form-control"></div></div>
        </div>
        <div class="col-lg-12">
          <div class="col-lg-3"><div class="form-group"><label>Other Expenses</label>
            <div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span>
              <input type="text" name="otherexp" id="edit_otherexp" class="form-control" onkeypress="return validateNumber(event);" value="<?php echo ev($er,'otherexp'); ?>"></div></div></div>
          <div class="col-lg-3"><div class="form-group"><label>Other Expense Photos <?php if(!empty($er['othrpics'])): ?><small>(Uploaded)</small><?php endif; ?></label>
            <input type="file" name="othrpics" id="othrpics" class="form-control"></div></div>
          <div class="col-lg-6"><div class="form-group"><label>Other Expense Details</label>
            <textarea class="form-control" rows="3" name="otherexpdtls" id="edit_otherexpdtls" style="resize:none;"><?php echo ev($er,'otherexpdtls'); ?></textarea></div></div>
        </div>
      </fieldset>
    </div></div>

    <div class="col-lg-12"><div class="col-lg-12">
      <fieldset><legend><h6><b style="color:#ce2727;">Photos Gallery:</b> <small style="color:#ce2727; font-weight:bolder; font-size:11px;">(*Leave blank to keep existing photo)</small></h6></legend>
        <div class="col-lg-12">
          <div class="col-lg-3"><div class="form-group"><label>Site Photo <?php if(!empty($er['sitepic'])): ?><small class="text-success">(&#10003; Existing)</small><?php endif; ?></label>
            <input type="file" name="sitepic" id="sitepic" class="form-control"></div></div>
          <div class="col-lg-3"><div class="form-group"><label>Before Repair Photo <?php if(!empty($er['befrpic'])): ?><small class="text-success">(&#10003; Existing)</small><?php endif; ?></label>
            <input type="file" name="befrpic" id="befrpic" class="form-control"></div></div>
          <div class="col-lg-3"><div class="form-group"><label>During Work Photo <?php if(!empty($er['wrkpic'])): ?><small class="text-success">(&#10003; Existing)</small><?php endif; ?></label>
            <input type="file" name="wrkpic" id="wrkpic" class="form-control"></div></div>
          <div class="col-lg-3"><div class="form-group"><label>After Repair Photo <?php if(!empty($er['aftrpic'])): ?><small class="text-success">(&#10003; Existing)</small><?php endif; ?></label>
            <input type="file" name="aftrpic" id="aftrpic" class="form-control"></div></div>
        </div>
      </fieldset>
    </div></div>
  </fieldset>

  <fieldset style="margin-left:10px;">
    <legend><h5><b style="color:#ce2727;">Current Status:</b></h5></legend>
    <div class="col-lg-12"><div class="col-lg-4"><div class="form-group">
      <label>Complaint Status</label>
      <select class="form-control" name="complaint_status" id="edit_complaint_status">
        <?php
        $sql_s = mysqli_query($con,"SELECT * FROM mstr_status WHERE id=2 OR id=3 OR id=4 OR id=5 OR id=8");
        while($rs = mysqli_fetch_object($sql_s)){
          $sel = ($rs->id == $er['complaint_status']) ? 'selected' : '';
          echo '<option value="'.$rs->id.'" '.$sel.'>'.$rs->sname.'</option>';
        }
        ?>
      </select>
    </div></div></div>
  </fieldset>

  <fieldset style="margin-left:10px;">
    <legend><h5><b style="color:#ce2727;">Closure Status:
      <input type="checkbox" name="stacheck" id="stacheck" value="check" <?php echo (!empty($er['wrntclm']) || !empty($edit_materials)) ? 'checked' : ''; ?>>
      Check If Work Completed/Closed</b></h5></legend>
    <div class="statusdetails" <?php echo (!empty($er['wrntclm']) || !empty($edit_materials)) ? '' : 'style="display:none;"'; ?>>

      <div class="col-lg-12"><div class="col-lg-12">
        <fieldset><legend><h6><b style="color:#ce2727;">Material Replaced?
          <input type="radio" name="edit_matcheck" value="Yes" <?php echo !empty($edit_materials) ? 'checked' : ''; ?>> Yes &nbsp;
          <input type="radio" name="edit_matcheck" value="No"  <?php echo empty($edit_materials)  ? 'checked' : ''; ?>> No</b></h6></legend>
          <input type="hidden" name="prj_id"    value="<?php echo $prj_id; ?>">
          <input type="hidden" name="subPrj_id" value="<?php echo htmlspecialchars(isset($_GET['sub_proj']) ? $_GET['sub_proj'] : ''); ?>">
          <div class="edit_addMaterials" <?php echo !empty($edit_materials) ? '' : 'style="display:none;"'; ?>>
            <div class="edit_addMaterial">
              <?php if(!empty($edit_materials)): foreach($edit_materials as $em): ?>
              <div class="col-lg-12 append-row" style="margin-top:10px;">
                <div class="col-lg-2"><div class="form-group"><label>Organisation</label>
                  <select name="organisation[]" class="form-control"><option value="<?php echo $orgId; ?>"><?php echo $orgName; ?></option></select></div></div>
                <div class="col-lg-2"><div class="form-group"><label>Godown</label>
                  <select name="godown[]" id="edit_godown" class="form-control select2">
                    <option value="">-- SELECT --</option>
                    <?php $gqe=mysqli_query($con,"SELECT * FROM prj_inventory WHERE status='1'"); while($rge=mysqli_fetch_object($gqe)){ $sel=($rge->id==$em['godown'])?'selected':''; echo "<option value='".$rge->id."' ".$sel.">".$rge->inventory_name."</option>"; } ?>
                  </select></div></div>
                <div class="col-lg-2"><div class="form-group"><label>Material</label>
                  <select name="materials[]" id="edit_materials" class="form-control select2">
                    <option value="<?php echo htmlspecialchars($em['materials']); ?>"><?php echo htmlspecialchars($em['materials']); ?></option>
                  </select></div></div>
                <div class="col-lg-1"><div class="form-group"><label>LPP</label>
                  <input type="text" name="lpp[]" id="edit_lpp" class="form-control" value="<?php echo htmlspecialchars($em['lpp']); ?>" readonly></div></div>
                <div class="col-lg-1"><div class="form-group"><label>Use</label>
                  <input type="number" name="matslno[]" class="form-control" value="<?php echo htmlspecialchars($em['matslno']); ?>"></div></div>
                <div class="col-lg-1"><div class="form-group"><label>Damage</label>
                  <input type="number" name="damage[]" class="form-control" value="0"></div></div>
                <div class="col-lg-1"><div class="form-group"><label>Theft</label>
                  <input type="number" name="theft[]" class="form-control" value="0"></div></div>
                <div class="col-lg-2"><label>Action</label><br>
                  <button class="btn btn-danger remove-row" style="margin-top:5px;">Remove</button></div>
              </div>
              <?php endforeach; endif; ?>
            </div>
            <div class="col-lg-12" style="margin-top:10px;">
              <a href="javascript:void(0)" class="btn btn-primary edit_Add">+ Add Material</a>
            </div>
          </div>
        </fieldset>
      </div></div>

      <div class="col-lg-12"><div class="col-lg-12">
        <fieldset><legend><h6><b style="color:#ce2727;">Warranty Claimed?
          <input type="radio" name="edit_wrntclm" id="edit_wrntclm" value="Yes" <?php echo (isset($er['wrntclm']) && $er['wrntclm']=='Yes') ? 'checked' : ''; ?>> Yes &nbsp;
          <input type="radio" name="edit_wrntclm" id="edit_wrntclm" value="No"  <?php echo (isset($er['wrntclm']) && $er['wrntclm']=='No')  ? 'checked' : ''; ?>> No</b></h6></legend>
          <div class="col-lg-12"><div class="col-lg-10" id="edit_displayreason" style="<?php echo (isset($er['wrntclm']) && $er['wrntclm']=='No') ? '' : 'display:none;'; ?>">
            <div class="form-group"><label>If No, Mention Why?</label>
              <textarea name="nowrntclm" class="form-control" rows="2" style="resize:none;"><?php echo ev($er,'nowrntclm'); ?></textarea>
            </div></div></div>
        </fieldset>
      </div></div>

      <div class="col-lg-12"><div class="col-lg-12">
        <fieldset><legend><h6><b style="color:#ce2727;">Damaged Material Storage:
          <input type="radio" name="edit_storlclm" value="Yes" <?php echo !empty($er['dmgmatloc']) ? 'checked' : ''; ?>> Yes &nbsp;
          <input type="radio" name="edit_storlclm" value="No"  <?php echo empty($er['dmgmatloc'])  ? 'checked' : ''; ?>> No</b></h6></legend>
          <div class="col-lg-12"><div class="col-lg-6" id="edit_displaysloc" style="<?php echo !empty($er['dmgmatloc']) ? '' : 'display:none;'; ?>">
            <div class="form-group"><label>Storage Location</label>
              <select name="dmgmatloc" id="edit_dmgmatloc" class="form-control select2">
                <option value="">Select Godown</option>
                <?php $qryorg3=mysqli_query($con,"SELECT * FROM prj_inventory WHERE status='1'"); while($rorg3=mysqli_fetch_object($qryorg3)){ $sel=($rorg3->id==$er['dmgmatloc'])?'selected':''; echo "<option value='".$rorg3->id."' ".$sel.">".$rorg3->inventory_name."</option>"; } ?>
              </select></div></div></div>
        </fieldset>
      </div></div>

    </div>
  </fieldset>

  <div class="col-lg-12">
    <input type="submit" name="usrsbmt_edit" id="usrsbmt_edit" value="UPDATE REPORT" class="btn btn-warning mr-2" style="float:right;">
    <a href="?id=<?php echo $id; ?>&sub_proj=<?php echo $sub_proj; ?>" class="btn btn-default mr-2" style="float:right; margin-right:10px;">Cancel Edit</a>
  </div>
  <p style="padding-top:20px;">&nbsp;</p>
</form>
<?php endif; ?>

</section>
</div>
</body>
</html>
<?php require_once('../../../new_footer.php'); ?>