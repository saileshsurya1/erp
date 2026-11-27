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

    //$result = $this->con->query($sql);
    $resp = mysqli_fetch_object($result);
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
        $sql2 = "SELECT DISTINCT x.sp_name,y.spname FROM `prj_order_details` x,`prj_subproject` y WHERE x.`unique_id` IN ($unique_ids_str) AND x.sp_name=y.id AND x.status='1'";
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

#new code for get district name according to subproject | santosh
if (isset($_GET['dist_stid']) && $_GET['dist_stid'] != '' && isset($_GET['dist_subprj']) && $_GET['dist_subprj'] != '') {
    $subprjid = mysqli_real_escape_string($con, $_GET['dist_subprj']);
    $stateid  = mysqli_real_escape_string($con, $_GET['dist_stid']);

    // Query subprojects with matching unique_ids
    echo $sql2 = "SELECT DISTINCT z.did, y.distname FROM prj_order_details x INNER JOIN prj_order_add z ON x.unique_id = z.unique_id INNER JOIN prj_district y ON z.did = y.id WHERE x.sp_name LIKE '%$subprjid%' AND y.sid = '$stateid' AND x.status = '1'";

    $result2 = mysqli_query($con, $sql2);

    if (mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";

        while ($distdata = mysqli_fetch_object($result2)) {
            echo "<option value='{$distdata->did}'>{$distdata->distname}</option>";
        }
    } else {
        echo "<option value=''>Not Available</option>";
    }
}

#new code block name according to subproject | santosh
if (isset($_GET['blk_subprj'] , $_GET['blk_stateid'] , $_GET['blk_distictid'] ) && $_GET['blk_subprj'] !== '' && $_GET['blk_stateid'] !== '' && $_GET['blk_distictid'] !== '') {
    $subprjid = mysqli_real_escape_string($con, $_GET['blk_subprj']);
    $stateid  = mysqli_real_escape_string($con, $_GET['blk_stateid']);
    $distid   = mysqli_real_escape_string($con, $_GET['blk_distictid']);

    // Query subprojects with matching unique_ids
    $sql2 = "SELECT DISTINCT z.bid, y.blockname FROM prj_order_details x INNER JOIN prj_order_add z ON x.unique_id = z.unique_id INNER JOIN prj_block y ON z.bid = y.id WHERE x.sp_name LIKE '%$subprjid%' AND y.sid = '$stateid' AND y.did = '$distid' AND x.status = '1'";

    $result2 = mysqli_query($con, $sql2);

    if (mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";

        while ($distdata = mysqli_fetch_object($result2)) {
            echo "<option value='{$distdata->bid}'>{$distdata->blockname}</option>";
        }
    } else {
        echo "<option value=''>Not Available</option>";
    }
    exit;
}

#new code GP name according to subproject | santosh
if (isset($_GET['gp_subprj'] , $_GET['gp_stateid'] , $_GET['gp_distictid'] , $_GET['gp_blockid']) && $_GET['gp_subprj'] !== '' && $_GET['gp_stateid'] !== '' && $_GET['gp_distictid'] !== '' && $_GET['gp_blockid'] !== '') {
    $subprjid  = mysqli_real_escape_string($con, $_GET['gp_subprj']);
    $stateid   = mysqli_real_escape_string($con, $_GET['gp_stateid']);
    $distid    = mysqli_real_escape_string($con, $_GET['gp_distictid']);
    $blockid   = mysqli_real_escape_string($con, $_GET['gp_blockid']);

    echo $sql2 = "SELECT DISTINCT z.gid, y.gpname FROM prj_order_details x INNER JOIN prj_order_add z ON x.unique_id = z.unique_id INNER JOIN prj_gpanchayat y ON z.gid = y.id WHERE x.sp_name LIKE '%$subprjid%' AND y.sid = '$stateid' AND y.did = '$distid' AND y.bid = '$blockid' AND x.status = '1'";

    $result2 = mysqli_query($con, $sql2);

    if ($result2 && mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";
        while ($gpdata = mysqli_fetch_object($result2)) {
            echo "<option value='{$gpdata->gid}'>{$gpdata->gpname}</option>";
        }
    } else {
        echo "<option value=''>Not Available</option>";
    }exit;
}

#new code Village name according to subproject | santosh
if (isset($_GET['vlg_subprj'] , $_GET['vlg_stateid'] , $_GET['vlg_distictid'] , $_GET['vlg_blockid'] , $_GET['vlg_gpid']) && $_GET['vlg_subprj'] !== '' && $_GET['vlg_stateid'] !== '' && $_GET['vlg_distictid'] !== '' && $_GET['vlg_blockid'] !== '' && $_GET['vlg_gpid'] !== '') {
    $subprjid  = mysqli_real_escape_string($con, $_GET['vlg_subprj']);
    $stateid   = mysqli_real_escape_string($con, $_GET['vlg_stateid']);
    $distid    = mysqli_real_escape_string($con, $_GET['vlg_distictid']);
    $blkid     = mysqli_real_escape_string($con, $_GET['vlg_blockid']);
    $gpid      = mysqli_real_escape_string($con, $_GET['vlg_gpid']);

    // Query subprojects with matching unique_ids
    $sql2 = "SELECT DISTINCT z.vid, y.villagename FROM prj_order_details x INNER JOIN prj_order_add z ON x.unique_id = z.unique_id INNER JOIN prj_village y ON z.vid = y.id WHERE x.sp_name LIKE '%$subprjid%' AND y.sid = '$stateid' AND y.did = '$distid' AND y.bid = '$blkid' AND y.gid = '$gpid' AND x.status = '1'";

    $result2 = mysqli_query($con, $sql2);

    if (mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";

        while ($vlgdata = mysqli_fetch_object($result2)) {
            echo "<option value='{$vlgdata->vid}'>{$vlgdata->villagename}</option>";
        }
    } else {
        echo "<option value=''>Not Available</option>";
    }
}

#new code Habitat name according to subproject | santosh
if (isset($_GET['hbit_subprj'] , $_GET['hbit_stateid'] , $_GET['hbit_distictid'] , $_GET['hbit_blockid'] , $_GET['hbit_gpid'] , $_GET['hbit_vlgid']) && $_GET['hbit_subprj'] !== '' && $_GET['hbit_stateid'] !== '' && $_GET['hbit_distictid'] !== '' && $_GET['hbit_blockid'] !== '' && $_GET['hbit_gpid'] !== '' && $_GET['hbit_vlgid'] !== '') {
    $subprjid  = mysqli_real_escape_string($con, $_GET['hbit_subprj']);
    $stateid   = mysqli_real_escape_string($con, $_GET['hbit_stateid']);
    $distid    = mysqli_real_escape_string($con, $_GET['hbit_distictid']);
    $blkid     = mysqli_real_escape_string($con, $_GET['hbit_blockid']);
    $gpid      = mysqli_real_escape_string($con, $_GET['hbit_gpid']);
    $vlgid     = mysqli_real_escape_string($con, $_GET['hbit_vlgid']);

    // Query subprojects with matching unique_ids
    $sql2 = "SELECT DISTINCT z.id, z.habitatname FROM prj_order_details x INNER JOIN prj_order_add z ON x.unique_id = z.unique_id WHERE x.sp_name LIKE '%$subprjid%' AND z.sid = '$stateid' AND z.did = '$distid' AND z.bid = '$blkid' AND z.gid = '$gpid' AND z.vid = '$vlgid' AND x.status = '1'";
    $result2 = mysqli_query($con, $sql2);

    if (mysqli_num_rows($result2) > 0) {
        echo "<option value=''>--Select--</option>";

        while ($blockdata = mysqli_fetch_object($result2)) {
            echo "<option value='{$blockdata->id}'>{$blockdata->habitatname}</option>";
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
    $habitatname = $habitatarr[1];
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
} ?>