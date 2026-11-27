<?php
// Set CORS headers to allow cross-origin requests
if (isset($_SERVER['HTTP_ORIGIN'])) {
    header("Access-Control-Allow-Origin: " . $_SERVER['HTTP_ORIGIN']);
    header("Access-Control-Allow-Credentials: true");
} else {
    header("Access-Control-Allow-Origin: *");
}
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle preflight OPTIONS request
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once('../../config.php');
session_start();

date_default_timezone_set('Asia/Kolkata');
$sesid = $_SESSION['ERP_SESS_ID'];
?>

<?php


function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $returnfld = 'NA'; // Default value

    $sqlqry = mysqli_query($con, "SELECT $scrchfld FROM $table WHERE $tblcndtion='$srchcndtn'") or die(mysqli_error($con));

    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }

    return $returnfld;
}

function getHabitatName($habid, $stateid, $distid, $blkid)
{
    global $con;

    $habid = mysqli_real_escape_string($con, $habid);
    $distid = mysqli_real_escape_string($con, $distid);
    $blkid = mysqli_real_escape_string($con, $blkid);

    $sql = mysqli_query($con, "SELECT habitatname FROM prj_order_add WHERE id='$habid' AND did='$distid' AND bid='$blkid' AND status='1'");

    if ($sql && mysqli_num_rows($sql) > 0) {
        $habitatdata = mysqli_fetch_object($sql);
        return $habitatdata->habitatname;
    } else {
        return "NA";
    }
}



# Fetch all Payment Date of an Operator
function optrPaymentDate($optrid)
{
    global $con;

    $sql = mysqli_query($con, "SELECT `aprvldate` 
                               FROM `fin_payment_entry_operator` 
                               WHERE `operatorid` = '$optrid' 
                               AND `aprovalstate` = '1' 
                               ORDER BY `aprvldate`");

    if ($sql && mysqli_num_rows($sql) > 0) {
        $data = array();
        while ($arrData = mysqli_fetch_assoc($sql)) {
            $data[] = $arrData;
        }
        return $data;
    } else {
        return false;
    }
}

//for word wraping
function customWrap($text, $limit = 15)
{
    $text  = strip_tags($text);
    $words = explode(' ', $text);
    $lines       = [];
    $currentLine = '';
    foreach ($words as $word) {
        if (strlen($currentLine . ' ' . $word) > $limit) {
            if (!empty($currentLine)) {
                $lines[] = trim($currentLine);
            }
            $currentLine = $word;
        } else {
            $currentLine .= ' ' . $word;
        }
    }
    if (!empty($currentLine)) {
        $lines[] = trim($currentLine);
    }

    return implode('<br>', $lines);
}


// GET MAIN TABLE DATA
function getMainTblData($con, $id)
{
    $sql  = mysqli_query($con, "SELECT approvalstatus,stage_no FROM prj_optr_master WHERE operatorid = '$id'");
    $data = mysqli_fetch_assoc($sql);
    return [$data['approvalstatus'], $data['stage_no']];
}

#Code for fetching project name from organisation

if (isset($_GET['org_id']) && $_GET['org_id'] != '') {
    $orgid = mysqli_real_escape_string($con, $_GET['org_id']);
    $sql2 = "SELECT DISTINCT x.project_name,y.pname FROM `prj_order` x JOIN `prj_project` y ON x.project_name = y.id  WHERE x.`orgn_name` = '$orgid' AND x.approve_status !=6 AND y.status='1' OR y.ptype = 'Corporate' ORDER BY y.pname";
    

    $result2 = mysqli_query($con, $sql2);

    if (mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";

        while ($prjdata = mysqli_fetch_object($result2)) {
            echo "<option value='{$prjdata->project_name}'>{$prjdata->pname}</option>";
        }
    } else {
        echo "<option value=''>Not Available</option>";
    }
}

#Code for fetching sub-project name

if (isset($_GET['proj_id']) && $_GET['proj_id'] != '') {
    $projid = mysqli_real_escape_string($con, $_GET['proj_id']); // sanitize input

    // Fetch all unique_ids for the given project
    $unqidsql = mysqli_query($con, "SELECT unique_id FROM `prj_order` WHERE project_name = '$projid'");
    $unique_ids = [];
    while ($row = mysqli_fetch_assoc($unqidsql)) {
        $unique_ids[] = "'" . mysqli_real_escape_string($con, $row['unique_id']) . "'";
    }

    if (!empty($unique_ids)) {
        $unique_ids_str = implode(",", $unique_ids);

        // Query subprojects with matching unique_ids
        $sql2 = "SELECT DISTINCT x.sp_name,y.spname FROM `prj_order_details` x,`prj_subproject` y WHERE x.`unique_id` IN ($unique_ids_str) AND x.sp_name=y.id AND x.status='1' ORDER BY y.spname";
        $result2 = mysqli_query($con, $sql2);

        if (mysqli_num_rows($result2) > 0) {
            echo "<option value=''>--Select--</option>";

            while ($subprojdata = mysqli_fetch_object($result2)) {
                echo "<option value='{$subprojdata->sp_name}'>{$subprojdata->spname}</option>";
            }
        } else {
            echo "<option value=''>Not Available</option>";
        }
    } else {
        echo "<option value=''>No Unique IDs Found</option>";
    }
}

#Code for fetching state name from subproject

if (isset($_GET['subproj_id']) && $_GET['subproj_id'] != '') {
    $subprojid = mysqli_real_escape_string($con, $_GET['subproj_id']);

    $unqidsql = mysqli_query($con, "SELECT unique_id FROM `prj_order_details` WHERE sp_name = '$subprojid'");

    $unique_ids = [];
    while ($row = mysqli_fetch_assoc($unqidsql)) {
        $unique_ids[] = "'" . mysqli_real_escape_string($con, $row['unique_id']) . "'";
    }

    if (!empty($unique_ids)) {
        $unique_ids_str = implode(",", $unique_ids);

        // Query subprojects with matching unique_ids
        $sql2 = "SELECT DISTINCT x.sid,y.sname FROM `prj_order_add` x,`prj_state` y WHERE x.`unique_id` IN ($unique_ids_str) AND x.sid=y.id AND x.status='1'";
        $result2 = mysqli_query($con, $sql2);

        if (mysqli_num_rows($result2) > 0) {
            echo "<option value=''>--Select--</option>";

            while ($statedata = mysqli_fetch_object($result2)) {
                echo "<option value='{$statedata->sid}'>{$statedata->sname}</option>";
            }
        } else {
            echo "<option value=''>Not Available</option>";
        }
    } else {
        echo "<option value=''>No Unique IDs Found</option>";
    }
}

#Code for fetching district name according to state name

if (isset($_GET['dist_stid']) && $_GET['dist_stid'] != '') {
    $stateid = mysqli_real_escape_string($con, $_GET['dist_stid']);

    $sql2 = "SELECT DISTINCT id,distname FROM `prj_district` WHERE `sid` = '$stateid' AND status='1' ORDER BY distname";

    $result2 = mysqli_query($con, $sql2);

    if (mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";

        while ($distdata = mysqli_fetch_object($result2)) {
            echo "<option value='{$distdata->id}'>{$distdata->distname}</option>";
        }
    } else {
        echo "<option value=''>Not Available</option>";
    }
}

#Code for fetching block name according to distict name

if (isset($_GET['blk_distid']) && $_GET['blk_distid'] != '') {
    $distid = mysqli_real_escape_string($con, $_GET['blk_distid']);

    $sql2 = "SELECT DISTINCT id,blockname FROM `prj_block` WHERE `did` = '$distid' AND status='1' ORDER BY blockname";

    $result2 = mysqli_query($con, $sql2);

    if (mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";

        while ($blockdata = mysqli_fetch_object($result2)) {
            echo "<option value='{$blockdata->id}'>{$blockdata->blockname}</option>";
        }
    } else {
        echo "<option value=''>Not Available</option>";
    }
}

#Code for fetching GP name according block name

if (isset($_GET['gp_blkid']) && $_GET['gp_blkid'] != '') {
    $blkid = mysqli_real_escape_string($con, $_GET['gp_blkid']);

    $sql2 = "SELECT DISTINCT id,gpname FROM `prj_gpanchayat` WHERE `bid` = '$blkid' AND status='1' ORDER BY gpname";

    $result2 = mysqli_query($con, $sql2);

    if (mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";

        while ($gpdata = mysqli_fetch_object($result2)) {
            echo "<option value='{$gpdata->id}'>{$gpdata->gpname}</option>";
        }
    } else {
        echo "<option value=''>Not Available</option>";
    }
}

#Code for fetching operator name according GP name

if (isset($_GET['selgp']) && $_GET['selgp'] != '') {
    $gpid = mysqli_real_escape_string($con, $_GET['selgp']);

    $sql2 = "SELECT DISTINCT a.id, a.operatorname, a.operatorid FROM `prj_optr_master` a INNER JOIN `prj_optr_prjdetails` b ON a.id = b.optrmstrid WHERE b.gpid = '$gpid' AND a.status='1' AND a.approvalstatus = '1' ORDER BY a.operatorname";

    $result2 = mysqli_query($con, $sql2);

    if (mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";

        while ($oprdata = mysqli_fetch_object($result2)) {
            echo "<option value='{$oprdata->id}' data-optrid='{$oprdata->operatorid}'>{$oprdata->operatorname} ({$oprdata->operatorid})</option>";
        }
    } else {
        echo "<option value=''>Not Available</option>";
    }
}

#Code for fetching operator rate according operator name

if (isset($_GET['seloptrate']) && $_GET['seloptrate'] != '') {
    $optrid = mysqli_real_escape_string($con, $_GET['seloptrate']);

    $sql2 = "SELECT a.id, a.optrrate, a.uniqueid 
             FROM `prj_optr_rate` a 
             WHERE (a.operatorid = '$optrid' OR a.operatorid = (SELECT operatorid FROM prj_optr_master WHERE id = '$optrid' LIMIT 1)) 
             AND a.status = '1' 
             ORDER BY a.id DESC LIMIT 1";

    $result2 = mysqli_query($con, $sql2);

    if ($result2 && mysqli_num_rows($result2) > 0) {
        $oprdata = mysqli_fetch_object($result2);
        if ($oprdata->optrrate !== null && $oprdata->optrrate !== '' && (float)$oprdata->optrrate > 0) {
            echo json_encode([
                'status' => 'success',
                'found' => true,
                'rate' => $oprdata->optrrate
            ]);
            exit;
        }
    }

    echo json_encode([
        'status' => 'success',
        'found' => false,
        'rate' => ''
    ]);
    exit;
}

#Code for fetching approval history of an individual operator rate
if (isset($_GET['get_rate_history']) && $_GET['get_rate_history'] != '') {
    $req_id = (int)$_GET['get_rate_history'];
    $sql = mysqli_query($con, "SELECT h.*, e.fullname as approver_name 
                               FROM fin_individual_operator_rate_approval_details h 
                               LEFT JOIN mstr_emp e ON h.approvedby = e.id 
                               WHERE h.rate_req_id = '$req_id' 
                               ORDER BY h.id ASC");
    $history = [];
    if ($sql && mysqli_num_rows($sql) > 0) {
        while ($row = mysqli_fetch_assoc($sql)) {
            $history[] = $row;
        }
    }
    echo json_encode(['status' => 'success', 'data' => $history]);
    exit;
}

?>