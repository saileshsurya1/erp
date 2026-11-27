<?php
require_once('../../config.php');
session_start();

date_default_timezone_set('Asia/Kolkata');
$sesid = $_SESSION['ERP_SESS_ID'];
?>

<?php

// Multiple File upload functions
function handleFileUploads($file_input_name, $upload_dir, &$uploaded_files, &$errors)
{
    if (!isset($_FILES[$file_input_name])) return;
    $allowed_extensions = ["jpeg", "jpg", "png", "pdf"];
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    foreach ($_FILES[$file_input_name]['name'] as $key => $file_name) {
        if (empty($file_name)) continue;
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        if (!in_array($file_ext, $allowed_extensions)) {
            $errors[] = "Invalid extension for file $file_name.";
            continue;
        }
        if ($_FILES[$file_input_name]['size'][$key] > 5242880) {
            $errors[] = "File size must be 5MB or less: $file_name.";
            continue;
        }
        $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
        $upload_path = $upload_dir . $new_file_name;
        if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'][$key], $upload_path)) {
            $uploaded_files[] = $new_file_name;
        } else {
            $errors[] = "Failed to upload $file_name.";
        }
    }
}
// Single File upload functions
function handleSingleFileUpload($file_input_name, $upload_dir, &$uploaded_file, &$error)
{
    if (!isset($_FILES[$file_input_name]) || empty($_FILES[$file_input_name]['name'])) return;
    $file_name = $_FILES[$file_input_name]['name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_extensions = ["jpeg", "jpg", "png"];
    if (!in_array($file_ext, $allowed_extensions)) {
        $error = "Invalid extension for $file_name.";
        return;
    }
    if ($_FILES[$file_input_name]['size'] > 5242880) {
        $error = "$file_name exceeds 5MB limit.";
        return;
    }
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
    if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $upload_dir . $new_file_name)) {
        $uploaded_file = $new_file_name;
    } else {
        $error = "Upload failed for $file_name.";
    }
}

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

# Calculation of Operator Total Paid Month
function optrTotalPaidMonth($optrid, $optcost)
{
    $sql = mysqli_query($con, "SELECT SUM(amountpaid) AS totalpaid FROM `fin_payment_entry_operator` WHERE `operatorid`='$optrid' AND `aprovalstate`=1");

    // $result = $this->con->query($sql);
    $resp = mysqli_fetch_object($sql);
    $totpaid = $resp->totalpaid;
    if ($totpaid > 0) {
        $totpaid = $totpaid;
        $paidmonth = ($totpaid / $optcost);
    } else {
        $totpaid = 0;
        $paidmonth = 0;
    }

    return $paidmonth;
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
    $sql2 = "SELECT DISTINCT x.project_name,y.pname FROM `prj_order` x JOIN `prj_project` y ON x.project_name = y.id  WHERE x.`orgn_name` = '$orgid' AND x.approve_status !=6 AND y.status='1' ORDER BY y.pname";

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

#Code for fetching Village name according to GP name

if (isset($_GET['vlg_gpid']) && $_GET['vlg_gpid'] != '') {
    $gpid = mysqli_real_escape_string($con, $_GET['vlg_gpid']);

    $sql2 = "SELECT DISTINCT id,villagename FROM `prj_village` WHERE `gid` = '$gpid' AND status='1' ORDER BY villagename";

    $result2 = mysqli_query($con, $sql2);

    if (mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";

        while ($villagedata = mysqli_fetch_object($result2)) {
            echo "<option value='{$villagedata->id}'>{$villagedata->villagename}</option>";
        }
    } else {
        echo "<option value=''>Not Available</option>";
    }
}

# Code for fetching Habitat name from Village name
if (isset($_GET['hbit_villageid']) && $_GET['hbit_villageid'] != '') {
    $villageid = mysqli_real_escape_string($con, $_GET['hbit_villageid']);

    $sql2 = "SELECT DISTINCT id,habitatname FROM `prj_order_add` WHERE `vid` = '$villageid' AND status='1' ORDER BY habitatname";

    $result2 = mysqli_query($con, $sql2);

    if (mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";

        while ($habitatData = mysqli_fetch_object($result2)) {
            echo "<option value='{$habitatData->id}'>{$habitatData->habitatname}</option>";
        }
    } else {
        echo "<option value=''>Not Available</option>";
    }
}

# Calculating Total number of UNIT and Unit Handover According to Project and Sub-project name

if (isset($_POST['post_data']) && $_POST['post_data'] != '' && isset($_POST['habitatdetails']) && $_POST['habitatdetails'] != '') {
    $getStr = $_POST['post_data'];
    $habitatdtls = $_POST['habitatdetails'];

    $dataArray = explode('&', $getStr);
    $getData = explode('=', $dataArray[0]);
    $projectname = $getData[1];


    $getData = explode('=', $dataArray[1]);
    $subproject = $getData[1];

    $getData = explode('=', $dataArray[2]);

    $state = $getData[1];


    $getData = explode('=', $dataArray[3]);

    $district = $getData[1];


    $getData = explode('=', $dataArray[4]);

    $block = $getData[1];


    $getData = explode('=', $dataArray[5]);

    $panchayat = $getData[1];


    $getData = explode('=', $dataArray[6]);

    $village = $getData[1];


    /*$getData = explode('=', $dataArray[7]);

  $habitat = $getData[1];*/


    $habitatarr = explode('#', $habitatdtls);

    $habitatid = $habitatarr[0];
    $habitatname = getHabitatNameForUnit($con, $habitatdtls);
    $sql2 = "SELECT raised, accept FROM `main_accept` WHERE `p_id`='$projectname' AND `s_id`='$subproject' AND `status`='1' AND `habitat` LIKE '%$habitatname%'";

    $result2 = mysqli_query($con, $sql2);

    $numrows = mysqli_num_rows($result2);

    if ($numrows > 0) {

        $fetchhandoverqnty = mysqli_fetch_object($result2);

        $totalunit = $fetchhandoverqnty->raised;

        $totalhandoverunit = $fetchhandoverqnty->accept;


        if ($totalunit == 0) {
            $totalunit = 0;
        } else {
            $totalunit = $totalunit;
        }


        if ($totalhandoverunit == 0) {
            $totalhandoverunit = 0;
        } else {
            $totalhandoverunit = $totalhandoverunit;
        }
    } else {
        $sqlqry3 = "SELECT qty FROM `prj_order_add` WHERE `sid`='" . $state . "' AND `did`='" . $district . "' AND `bid`='" . $block . "' AND `gid`='" . $panchayat . "' AND `vid`='" . $village . "' AND `habitatname` LIKE '%$habitatname%' AND `status`='1'";
        $result21 = mysqli_query($con, $sqlqry3);
        $num_rows = mysqli_num_rows($result21);
        if ($num_rows == "" || $num_rows == 0) {
            $totalunit = 0;
        } else {
            $totqnty = mysqli_fetch_object($result21);
            $totalunit = $totqnty->qty;
        }
        // for hand over 
        $sql2 = "SELECT raised, accept FROM `main_accept` WHERE `p_id`='$projectname' AND `s_id`='$subproject' AND `status`='1' AND `habitat` LIKE '%$habitatname%'";
        $result2 = mysqli_query($con, $sql2);
        $numrows = mysqli_num_rows($result2);
        if ($numrows > 0) {
            $fetchhandoverqnty = mysqli_fetch_object($result2);
            $totalhandoverunit = $fetchhandoverqnty->accept;
        } else {
            $totalhandoverunit = 0;
        }
    }


    //for total unit assigned
    $sql3 = "SELECT x.unitassigned FROM `prj_optr_prjdetails` x JOIN `prj_optr_master` y WHERE x.optrmstrid=y.id AND x.prjid = '$projectname' AND x.subprjid = '$subproject' AND x.stateid = '$state' AND x.distid = '$district' AND x.blockid = '$block' AND x.gpid = '$panchayat' AND x.villageid = '$village' AND x.habitatid = '$habitatdtls' AND y.approvalstatus = '1'";
    $result = mysqli_query($con, $sql3);

    $totalUnitassgn = 0;
    $totalUnitavlble = 0;
    if ($result) {
        while ($row = mysqli_fetch_object($result)) {
            $totalUnitassgn += $row->unitassigned;
        }
    }
    $totalUnitavlble = $totalunit - $totalUnitassgn;

    echo $totalunit . "#" . $totalhandoverunit . "#" . $totalUnitassgn . "#" . $totalUnitavlble;
}

function getTotalUnitAssignAvailable($con, $projectname, $subproject, $state, $district, $block, $panchayat, $village, $habitatdtls)
{
    $habitatname = getHabitatNameForUnit($con, $habitatdtls);
    $totalunit = 0;
    $sql = mysqli_query($con, "SELECT raised FROM `main_accept` WHERE `p_id`='$projectname' AND `s_id`='$subproject' AND `status`='1' AND `habitat` LIKE '%$habitatname%'");
    if (mysqli_num_rows($sql) > 0) {

        $fetch = mysqli_fetch_object($sql);
        $totalunit = $fetch->raised;
        if ($totalunit == 0) {
            $totalunit = 0;
        } else {
            $totalunit = $totalunit;
        }
    } else {
        $sqlqry = mysqli_query($con, "SELECT qty FROM `prj_order_add` WHERE `sid`='" . $state . "' AND `did`='" . $district . "' AND `bid`='" . $block . "' AND `gid`='" . $panchayat . "' AND `vid`='" . $village . "' AND `habitatname` LIKE '%$habitatname%' AND `status`='1'");
        $num_rows = mysqli_num_rows($sqlqry);
        if ($num_rows == "" || $num_rows == 0) {
            $totalunit = 0;
        } else {
            $totqnty = mysqli_fetch_object($sqlqry);
            $totalunit = $totqnty->qty;
        }
    }

    //for total unit assigned
    $sql3 = "SELECT x.unitassigned FROM `prj_optr_prjdetails` x JOIN `prj_optr_master` y WHERE x.optrmstrid=y.id AND x.prjid = '$projectname' AND x.subprjid = '$subproject' AND x.stateid = '$state' AND x.distid = '$district' AND x.blockid = '$block' AND x.gpid = '$panchayat' AND x.villageid = '$village' AND x.habitatid = '$habitatdtls' AND y.approvalstatus = '1'";
    $result = mysqli_query($con, $sql3);

    $totalUnitassgn = 0;
    $totalUnitavlble = 0;
    if ($result) {
        while ($row = mysqli_fetch_object($result)) {
            $totalUnitassgn += $row->unitassigned;
        }
    }
    $totalUnitavlble = $totalunit - $totalUnitassgn;
    if ($totalUnitavlble < 0) $totalUnitavlble = 0;

    return [
        'totalUnitassgn' => $totalUnitassgn,
        'totalUnitavlble' => $totalUnitavlble
    ];
}

function getHabitatNameForUnit($con, $hid)
{
    $sql = mysqli_query($con, "SELECT habitatname FROM prj_order_add WHERE id='$hid' AND status='1' LIMIT 1");

    if ($sql && mysqli_num_rows($sql) > 0) {
        $habitatdata = mysqli_fetch_object($sql);
        return $habitatdata->habitatname;
    }

    return "NA";
}
// for PAN , ADDHAR , ACCOUNT Number Validation
if (isset($_POST['action_validaion']) && $_POST['action_validaion'] == "check_exists") {

    $fieldname  = $_POST['field_name'];
    $fieldvalue = base64_encode($_POST['value']);
    $edit_id    = isset($_POST['optrid']) ? mysqli_real_escape_string($con, $_POST['optrid']) : null;

    $column_name = [
        'txtaadharno'           => ['aadharno', 'Aadhar'],
        'txtpanno'              => ['pan', 'PAN'],
        'acc_num_masked'        => ['bankaccntno', 'Account Number'],
        'intrntnal_account_no'  => ['bankaccntno', 'Account Number']
    ];

    $response = ['status' => 'error', 'message' => 'Invalid input'];

    if (!empty($fieldvalue) && !empty($fieldname) && array_key_exists($fieldname, $column_name)) {

        $column = $column_name[$fieldname][0];
        $label  = $column_name[$fieldname][1];

        $query = "SELECT COUNT(id) as count FROM prj_optr_bankdetails WHERE `$column` = '$fieldvalue'";
        if ($edit_id) {
            $query .= " AND optrid != '$edit_id'";
        }
        $result = mysqli_query($con, $query);

        if ($result) {

            $data = mysqli_fetch_assoc($result);

            if ($data['count'] > 0) {
                $response = ['status' => 'errorMsg', 'message' => $label . ' already exists.'];
            } else {
                $response = ['status' => 'success', 'message' => $label . ' is available.'];
            }
        } else {
            $response = ['status' => 'error', 'message' => 'Database query failed.'];
        }
    }

    echo json_encode($response);
}
?>