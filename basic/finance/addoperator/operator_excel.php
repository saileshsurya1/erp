<?php
$filename = "Operator List.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
//include_once('ajaxprojdetails.php');
?>
 <?php
    if (isset($_GET['tabValue'])) {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $tabId = $_GET["tabValue"];
        $query = base64_decode($_GET['query']);
        $search_input_all = $_GET['search_input_all'];
        $sortby =  " ORDER BY x.`id` DESC";
        $wherecon = "";
        if ($_GET["operatornm"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND x.id = '" . $_GET["operatornm"] . "' ";
        }
        if ($_GET["orgnm"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND d.orgid = '" . $_GET["orgnm"] . "' ";
        }
        if ($_GET["project"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND y.id = '" . $_GET["project"] . "' ";
        }
        if ($_GET["subprj"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND z.id = '" . $_GET["subprj"] . "' ";
        }
        if ($_GET["state"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND a.id = '" . $_GET["state"] . "' ";
        }
        if ($_GET["district"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND b.id = '" . $_GET["district"] . "' ";
        }
        if ($_GET["block"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND c.id = '" . $_GET["block"] . "' ";
        }
        if ($_GET["habitat"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND f.id = '" . $_GET["habitat"] . "' ";
        }
        if ($_GET["creatby"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND g.id = '" . $_GET["creatby"] . "' ";
        }
        if ($_GET["status"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND x.approvalstatus = '" . $_GET["status"] . "' ";
        }
        if ($_GET["fromDate"] && $_GET["toDate"]) {
            $fdate = str_replace('/', '-', $_GET["fromDate"]);
            $tdate = str_replace('/', '-', $_GET["toDate"]);
            $date1 = date("Y-m-d", strtotime($fdate));
            $date2 = date("Y-m-d", strtotime($tdate));
            $wherecon .= " AND DATE(x.createdon) BETWEEN '" . $fdate . "' AND '" . $tdate . "'";
        }

        if (!empty($search_input_all)) {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
            $is_date = false;

            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $search_input_all);
                if ($date !== false && !array_sum($date::getLastErrors())) {
                    $search_input_all1 = $date->format('Y-m-d');
                    $query .= " AND (DATE(x.createdon) = '" . $search_input_all1 . "')";

                    $is_date = true;
                    break; // Exit loop once a valid date is found
                }
            }

            if (!$is_date) {
                $query .= " AND (x.operatorname LIKE '%" . $search_input_all . "%' OR o.organisation LIKE '%" . $search_input_all . "%'
                        OR y.pname LIKE '%" . $search_input_all . "%' 
                        OR z.spname LIKE '%" . $search_input_all . "%' 
                        OR a.sname LIKE '%" . $search_input_all . "%' 
                        OR b.distname LIKE '%" . $search_input_all . "%' 
                        OR c.blockname LIKE '%" . $search_input_all . "%' 
                        OR f.habitatname LIKE '%" . $search_input_all . "%' 
                        OR g.fullname LIKE '%" . $search_input_all . "%')";
            }
        }
        $query .= $wherecon;
        $query .= $sortby;
        $result = mysqli_query($con, $query);
        $file = fopen($filename, "w");
        $lineData = array("sl no.", "Operator", "Organisation", "Project", "Sub Project", "State", "District", "Block", "Village", "Gp", "Habitat", "Created By", "Created On", "Status", "Status Details");

        fputcsv($file, $lineData);

        $sl = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $oprtr = $fetch->operatorname;
            $org1  = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->orgid);
            $org   = !empty($org1) ? htmlspecialchars($org1) : 'NA';

            $project    = getDtls($con, 'pname', 'prj_project', 'id', $fetch->prjid);
            $subproject = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->subprjid);
            $state      = getDtls($con, 'sname', 'prj_state', 'id', $fetch->stateid);

            $district = getDtls($con, 'distname', 'prj_district', 'id', $fetch->distid);
            $block    = getDtls($con, 'blockname', 'prj_block', 'id', $fetch->blockid);
            $village  = getDtls($con, 'villagename', 'prj_village', 'id', $fetch->villageid);

            $gp       = getDtls($con, 'gpname', 'prj_gpanchayat', 'id', $fetch->gpid);
            $habitat  = getHabitatName($fetch->fId, $fetch->stateid, $fetch->distid, $fetch->blockid);
            $fullname = getemployeedetails($con, $fetch->enteredby);

            $orgn_id    = $fetch->orgid;
            $created_by = $fetch->enteredby;
            $url        = 'finance/addoperator/operator_pending.php';

            $menuid   = getMenuById($con, $url);
            $dept_id  = getdeptid($con, $created_by);
            $stage_no = $fetch->stage_no;

            $stat        = $fetch->approvalstatus;
            $createddate = $fetch->createdon;
            $requestamt  = '';

            $prj_id    = $fetch->prjid;
            $subprj_id = $fetch->subprjid;
            $table     = 'prj_optr_approval_details';

            $fieldname = 'optrid';
            $refid     = $fetch->operatorid;
            $refcolmn  = 'approvalstatus';

            $stage_nm    = 'stage_no';
            $getfield_id = "approvedby";
            $tblid       = 'operatorid';

            $getfield      = "remarks";
            $group_id_name = 'group_id';
            $where         = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
            $groupid       = getDbResult($con, $group_id_name, $table, $where);

            $main_table_nm      = "prj_optr_master";
            $main_table_stat_nm = $refcolmn;
            $main_table_stg_nm  = "stage_no";

            if ($fetch->status == 1) {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

                if ($stat == 0 || $stat == 2) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $getfield_id, $refcolmn, $tblid, $refid, $stage_nm, $orgn_id, $group_id_name, $groupid, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                } else {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                }
                $statusall = '<span class= "badgereview" style="' . $st_style . '"><b>' . $status . '</b></span>';
            } else if ($fetch->status == 0 && $stat == 6) {
                $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                $data      = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                $statusall = '<span class= "badgereview" style="' . $st_style . '"><b>' . $status . '</b></span>';
            } else {
                $sql = mysqli_query($con, "SELECT operatorname FROM `prj_optr_master` WHERE replacedbyid = '$fetch->operatorid'");
                $sqlfetch = mysqli_fetch_object($sql);

                $status = 'This operator has been replaced by <b>' . htmlspecialchars($sqlfetch->operatorname) . '</b>.';
                $data = '';
                $statusall = '<div style="padding:10px; border:1px solid #f5c2c7; background-color:#f8d7da; color:#842029; border-radius:5px; font-family:Arial, sans-serif;">
                ' . $status . '
            </div>';
            }

            if ($tabId == 0) {
                $approver_array = [];
                $approvar = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_name, $groupid);

                $approver_array[] = $approvar;
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values)) {

                    $lineData = array($sl, $oprtr, $org, $project, $subproject, $state, $district, $block, $village, $gp, $habitat, $fullname, date('d-m-Y H:i:s', strtotime($fetch->createdon)), $status, $data);

                    fputcsv($file, $lineData);
                    $sl++;
                }
            } else {
                $lineData = array($sl, $oprtr, $org, $project, $subproject, $state, $district, $block, $village, $gp, $habitat, $fullname, date('d-m-Y H:i:s', strtotime($fetch->createdon)), $status, $data);
                fputcsv($file, $lineData);
                $sl++;
            }
        }
    }
    fclose($file);
    readfile($filename);

    // deleting file
    unlink($filename);
    exit();
    ?>
<?php
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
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
?>
