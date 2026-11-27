<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: dbFunctions.php
# About Page: This page is used for DB  Functions.
# Creation By: Sreedhar Panigrahi
# Creation Date: 16-08-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 16-08-2023
# Linked Page(s): pfrrport.php,dbFuncations.php,util1.php
# Database Tables: fin_all_pay_request, fin_payment_request,fin_payment_request_other, etc
//======================================================================================

require_once 'dbFuncation.php';
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
$db = new dbFuncation($con);

$action = $_POST['action'];
if (isset($action) && $action == "getFltrList") {
    $crname = $_POST['crname'];
    $pnam = $_POST['pnam'];
    $spnam = $_POST['spnam'];
    $reqby = $_POST['reqby'];
    $resperson = $_POST['resperson'];
    $reqnumber = $_POST['reqnumber'];
    $sessionid = $_POST['sessionid'];
    $id_0 = $_POST['id_0'];
    $id_1 = $_POST['id_1'];
   

    $whe  = $_POST['whe'];
    $left = $_POST['left'];



    if ($crname != '') {
        $crnamestmt = "AND a.organisation_id='$crname'";
    } else $crnamestmt = "";

    if ($pnam != '') {
        $pnamstmt = " AND b.prjid='$pnam'";
    } else $pnamstmt = '';

    if ($spnam != '') {
        $spnamstmt = "AND b.subprj_id='$spnam'";
    } else $spnamstmt = '';

    if ($reqby != '') {
        $reqbystmt = "AND a.payreq_by_id='$reqby'";
    } else $reqbystmt = '';

    if ($resperson != '') {
        $respersonstmt = " AND b.res_person='$resperson'";
    } else $respersonstmt = '';

    if ($reqnumber != '') {
        $reqnumberstmt = " AND a.pay_request_id='$reqnumber'";
    } else $reqnumberstmt = '';

    if ($id_1 != '' && $id_0 != '') {
        $dateCondition = " AND a.payreq_dt BETWEEN '$id_1' AND '$id_0'";
    } else $dateCondition = '';

    if ($whe != '') {
        $limit = " $whe ";
    } else $limit = '';

    if ($left != '') {
        $left = " $left ";
    } else $left = '';

    $whereClause = $crnamestmt . $pnamstmt . $spnamstmt . $reqbystmt . $respersonstmt . $reqnumberstmt  . $dateCondition . $limit ;
    
?>
    <thead class="" style="background-color:wheat;">
        <tr>
            <th class="sorting" style="width: 40px;">SN</th>
            <th class="text-center sorting">Req. No.</th>
            <th class="text-center sorting">Req. Dt.</th>
            <th class="text-center sorting">Creditor Name</th>
            <th class="text-center sorting">Project</th>
            <th class="text-center sorting">Sub Project</th>
            <th class="text-center sorting">Reqest Amount</th>
            <th class="text-center sorting">Amount Assigned.</th>
            <th class="text-center sorting">Assignment Pending</th>
            <th class="text-center sorting">PFR Time</th>
            <th class="text-center sorting">Req. By</th>
            <th class="text-center sorting">Responsible Person</th>
            <th class="text-center sorting">Update</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = $db->getRecordsfromDatabase('', "$left", "$whereClause");

        $sl = 0;
        while ($row = mysqli_fetch_assoc($query)) {
            $pay_request_id = $row['pay_request_id'];
            $payreq_dt = $row['payreq_dt'];
            $org_id = $row['organisation_id'];
            $orgn_name = $db->ShowNamefromid("organisation", "prj_organisation", "id='$org_id'");
            $prjid = $row['prjid'];
            $project_name = $db->ShowNamefromid("pname", "prj_project", "id='$prjid'");
            $subprj_id = $row['subprj_id'];
            $sub_prj_name = $db->ShowNamefromid("spname", "prj_subproject", "id='$subprj_id'");
            $payreq_amt = $row['payreq_amt'];
            $pfr_comp_time = $row['pfr_comp_time'];
            $payreq_by_id = $row['payreq_by_id'];
            $payreq_by_name = $db->getFullName("mstr_emp", "id='$payreq_by_id'");
            $res_person_id = $row['res_person'];
            $res_person_name = $db->getFullName("mstr_emp", "id='$res_person_id'");
            $otherid = $row['otherid'];
            $pr_num = $row['pr_num'];
            $sl++;
        ?>
            <tr>
                <td>
                    <?php echo !empty($sl) ? $sl : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($pay_request_id) ? $pay_request_id : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($payreq_dt) ? $payreq_dt : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($orgn_name) ? $orgn_name : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($project_name) ? $project_name : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($sub_prj_name) ? $sub_prj_name : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($payreq_amt) ? $payreq_amt : 'Not available'; ?>
                </td>
                <td>
                    <?php
                    if ($asignamnt = $db->ShowNamefromid('total_amnt', 'pfr', "pr_num = '$pr_num'"))
                        echo $asignamnt;
                    else echo '0.00';
                    ?>
                </td>
                <td>
                    <?php echo !empty($payreq_amt - $asignamnt) ? ($payreq_amt - $asignamnt) : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($pfr_comp_time) ? $pfr_comp_time : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($payreq_by_name) ? $payreq_by_name : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($res_person_name) ? $res_person_name : 'Not available'; ?>
                </td>
                <td> <a class="btn btn-primary" style="font-weight: 600;" href="update_pfr_details.php?id=<?php echo $otherid ?>">Details</a></td>
            </tr>
        <?php
        }
        ?>
    </tbody>
<?php
} else if (isset($action) && $action == "getFltrList1") {
    $crname = $_POST['crname1'];
    $pnam = $_POST['pnam1'];
    $spnam = $_POST['spnam1'];
    $reqby = $_POST['reqby1'];
    $resperson = $_POST['resperson1'];
    $reqnumber = $_POST['reqnumber1'];
    $sessionid = $_POST['sessionid1'];
    $id_0 = $_POST['id_01'];
    $id_1 = $_POST['id_11'];

    $whe  = $_POST['whe'];
    $left = $_POST['left'];


    if ($crname != '') {
        $crnamestmt = "AND a.organisation_id='$crname'";
    } else $crnamestmt = "";

    if ($pnam != '') {
        $pnamstmt = " AND b.prjid='$pnam'";
    } else $pnamstmt = '';

    if ($spnam != '') {
        $spnamstmt = "AND b.subprj_id='$spnam'";
    } else $spnamstmt = '';

    if ($reqby != '') {
        $reqbystmt = "AND a.payreq_by_id='$reqby'";
    } else $reqbystmt = '';

    if ($resperson != '') {
        $respersonstmt = " AND b.res_person='$resperson'";
    } else $respersonstmt = '';

    if ($reqnumber != '') {
        $reqnumberstmt = " AND a.pay_request_id='$reqnumber'";
    } else $reqnumberstmt = '';

    if ($id_1 != '' && $id_0 != '') {
        $dateCondition = " AND a.payreq_dt BETWEEN '2021-08-18' and '2023-01-5'";
    } else $dateCondition = '';

    $sessionwise = "AND a.payreq_by_id='$sessionid'";

    if ($whe != '') {
        $limit = " $whe ";
    } else $limit = '';

    if ($left != '') {
        $left = " $left ";
    } else $left = '';

    $whereClause =  $crnamestmt . $pnamstmt . $spnamstmt . $reqbystmt . $respersonstmt . $reqnumberstmt  . $dateCondition . $sessionwise . $limit;

   // echo $whereClause;

?>
    <thead class="" style="background-color:wheat;">
        <tr>
            <th class="sorting" style="width: 40px;">SN</th>
            <th class="text-center sorting">Req. No.</th>
            <th class="text-center sorting">Req. Dt.</th>
            <th class="text-center sorting">Creditor Name</th>
            <th class="text-center sorting">Project</th>
            <th class="text-center sorting">Sub Project</th>
            <th class="text-center sorting">Reqest Amount</th>
            <th class="text-center sorting">Amount Assigned.</th>
            <th class="text-center sorting">Assignment Pending</th>
            <th class="text-center sorting">PFR Time</th>
            <th class="text-center sorting">Req. By</th>
            <th class="text-center sorting">Responsible Person</th>
            <th class="text-center sorting">Update</th>
        </tr>
    </thead>
    <tbody>
        <?php

        $query12 = $db->getRecordsfromDatabase('', "$left", "$whereClause");
        $sl = 0;
        while ($row12 = mysqli_fetch_assoc($query12)) {
            $pay_request_id = $row12['pay_request_id'];
            $payreq_dt = $row12['payreq_dt'];
            $org_id = $row12['organisation_id'];
            $orgn_name = $db->ShowNamefromid("organisation", "prj_organisation", "id='$org_id'");
            $prjid = $row12['prjid'];
            $project_name = $db->ShowNamefromid("pname", "prj_project", "id='$prjid'");
            $subprj_id = $row12['subprj_id'];
            $sub_prj_name = $db->ShowNamefromid("spname", "prj_subproject", "id='$subprj_id'");
            $payreq_amt = $row12['payreq_amt'];
            $pfr_comp_time = $row12['pfr_comp_time'];
            $payreq_by_id = $row12['payreq_by_id'];
            $payreq_by_name = $db->getFullName("mstr_emp", "id='$payreq_by_id'");
            $res_person_id = $row12['res_person'];
            $res_person_name = $db->getFullName("mstr_emp", "id='$res_person_id'");
            $otherid = $row12['otherid'];
            $pr_num = $row12['pr_num'];
            $sl++;
        ?>
            <tr>
                <td>
                    <?php echo !empty($sl) ? $sl : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($pay_request_id) ? $pay_request_id : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($payreq_dt) ? $payreq_dt : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($orgn_name) ? $orgn_name : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($project_name) ? $project_name : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($sub_prj_name) ? $sub_prj_name : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($payreq_amt) ? $payreq_amt : 'Not available'; ?>
                </td>
                <td>
                    <?php
                    if ($asignamnt = $db->ShowNamefromid('total_amnt', 'pfr', "pr_num = '$pr_num'"))
                        echo $asignamnt;
                    else echo '0.00';
                    ?>
                </td>
                <td>
                    <?php echo !empty($payreq_amt - $asignamnt) ? ($payreq_amt - $asignamnt) : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($pfr_comp_time) ? $pfr_comp_time : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($payreq_by_name) ? $payreq_by_name : 'Not available'; ?>
                </td>
                <td>
                    <?php echo !empty($res_person_name) ? $res_person_name : 'Not available'; ?>
                </td>
                <td> <a class="btn btn-primary" style="font-weight: 600;" href="update_pfr_details.php?id=<?php echo $otherid ?>">Details</a></td>
            </tr>
        <?php
        }
        ?>
    </tbody>
<?php
} else if (isset($action) && $action == "getFltrList_approval") {
    $crname = $_POST['crname'];
    $pnam = $_POST['pnam'];
    $spnam = $_POST['spnam'];
    $reqby = $_POST['reqby'];
    $resperson = $_POST['resperson'];
    $reqnumber = $_POST['reqnumber'];
    $sessionid = $_POST['sessionid'];
    $id_0 = $_POST['id_0'];
    $id_1 = $_POST['id_1'];
    $status = $_POST['status'];
    $whe  = $_POST['whe'];
    $left = $_POST['left'];


    if ($crname != '') {
        $crnamestmt = "AND a.organisation_id='$crname'";
    } else $crnamestmt = ""; 

    if ($pnam != '') {
        $pnamstmt = " AND b.prjid='$pnam'";
    } else $pnamstmt = '';

    if ($spnam != '') {
        $spnamstmt = "AND b.subprj_id='$spnam'";
    } else $spnamstmt = '';

    if ($reqby != '') {
        $reqbystmt = "AND a.payreq_by_id='$reqby'";
    } else $reqbystmt = '';

    if ($resperson != '') {
        $respersonstmt = " AND b.res_person='$resperson'";
    } else $respersonstmt = '';

    if ($reqnumber != '') {
        $reqnumberstmt = " AND a.pay_request_id='$reqnumber'";
    } else $reqnumberstmt = '';

    if ($id_1 != '' && $id_0 != '') {
        $dateCondition = " AND a.payreq_dt BETWEEN '2021-08-18' and '2023-01-5'";
    } else $dateCondition = '';

    //$sessionwise = "AND a.payreq_by_id='$sessionid'";

    if ($whe != '') {
        $limit = " $whe";
    } else $limit = '';

    if ($left != '') {
        $left = " $left ";
    } else $left = '';

    if ($status != '') {
        $statusstmt = " AND c.apv_status = $status ";
    } else $statusstmt = '';

    $whereClause =  $crnamestmt . $pnamstmt . $spnamstmt . $reqbystmt . $respersonstmt . $reqnumberstmt  . $dateCondition  . $limit . $statusstmt;
    echo $whereClause;

?>
    <thead class="" style="background-color:wheat;top:0px;">
        <tr>
            <th class="sorting" style="width: 40px;">SN</th>
            <th class="text-center sorting">Req. No.</th>
            <th class="text-center sorting">Req. Dt.</th>
            <th class="text-center sorting">Creditor Name</th>
            <th class="text-center sorting">Project</th>
            <th class="text-center sorting">Sub Project</th>
            <th class="text-center sorting">Amount Assigned.</th>
            <th class="text-center sorting">Created By</th>
            <th class="text-center sorting">Responsible Person</th>
            <th class="text-center sorting">Status</th>
            <th class="text-center sorting">Status Details</th>
            <th class="text-center sorting">Update</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = $db->getRecordsfromDatabase('', "$left", "$whereClause");

        $sl = 0;
        while ($row = mysqli_fetch_assoc($query)) {
            $pay_request_id = $row['pay_request_id'];
            $payreq_dt = $row['payreq_dt'];
            $org_id = $row['organisation_id'];
            $orgn_name = $db->ShowNamefromid("organisation", "prj_organisation", "id='$org_id'");
            $prjid = $row['prjid'];
            $project_name = $db->ShowNamefromid("pname", "prj_project", "id='$prjid'");
            $subprj_id = $row['subprj_id'];
            $sub_prj_name = $db->ShowNamefromid("spname", "prj_subproject", "id='$subprj_id'");
            $payreq_amt = $row['payreq_amt'];
            $pfr_comp_time = $row['pfr_comp_time'];
            $payreq_by_id = $row['payreq_by_id'];
            $payreq_by_name = $db->getFullName("mstr_emp", "id='$payreq_by_id'");
            $res_person_id = $row['res_person'];
            $res_person_name = $db->getFullName("mstr_emp", "id='$res_person_id'");
            $otherid = $row['otherid'];
            $pr_num = $row['pr_num'];
            $stat = $db->ShowNamefromid('apv_status', 'pfr', "fin_oth_req_id = $otherid");
            $pfr_id = $db->ShowNamefromid('id', 'pfr', "fin_oth_req_id = $otherid");
            $stage_no = $db->ShowNamefromid('current_aprvl_stage', 'pfr', "fin_oth_req_id = $otherid");
            $sl++;
        
        ?>
            <tr>
                <td>
                    <?php echo $sl; ?>
                </td>
                <td>
                    <?php echo $pay_request_id; ?>
                </td>
                <td>
                    <?php echo $payreq_dt; ?>
                </td>
                <td>
                    <?php echo $orgn_name; ?>
                </td>
                <td>
                    <?php echo $project_name; ?>
                </td>
                <td>
                    <?php echo $sub_prj_name; ?>
                </td>
                <td>
                    <?php if ($asignamnt = $db->ShowNamefromid('total_amnt', 'pfr', "pr_num = '$pr_num'")) echo $asignamnt;
                    else echo  '0.00'; ?>
                </td>
                <td>
                    <?php echo !empty($payreq_by_name) ? $payreq_by_name : 'Not available'; ?>
                </td>
                <td>
                    <?php echo $res_person_name; ?>
                </td>
                <td>
                    <?php
                    $table = "pfr_history"; //details table name
                    $fieldname = "pfr_id"; // parent id coulmn name in details table
                    $refid = $pfr_id; //parent id of main table
                    $refcolmn = "act_status";
                    if ($stat == 0) {
                        $status = 'Request Raised';
                        $color = 'color:orange';
                    } else if ($stat == 2) {
                        $getfield = "remarks"; //to fetch approved by id from details table
                        $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $color = 'color:darkblue';
                    } else if ($stat == 1) {
                        $getfield = "remarks"; //to fetch approved by id from details table
                        $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $color = 'color:green';
                    } else if ($stat == 4) {
                        $getfield = "remarks"; //to fetch approved by id from details table
                        $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $color = 'color:#fb506e';
                    } else {
                        $getfield = "remarks"; //to fetch approved by id from details table
                        $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $color = 'color:darkred';
                    }
                    ?>
                    <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                </td>
                <td>
                    <?php
                    $stat = $db->ShowNamefromid('apv_status', 'pfr', "fin_oth_req_id = $otherid");
                    $empid = $res_person_id;
                    $url = "finance/pfr/pfrapproval.php";
                    $menuid = getMenuById($con, $url);
                    $deptid = getdeptid($con, $empid);
                    $stage_no = $stage_no;
                    if ($stat == 0 || $stat == 2) {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                        if ($stat == 0) $color = 'color:orange';
                        else $color = 'color:darkblue';
                    } else if ($stat == 1) {
                        $data = statuswithother($con, 'pfr_history', 'pfr_id', $pfr_id, $stat, 'created_by');
                        $color = 'color:Green';
                    } else if ($stat == 4) {
                        $data = statuswithother($con, 'pfr_history', 'pfr_id', $pfr_id, $stat, 'created_by');
                        $color = 'color:#fb506e';
                    } else {
                        $data = statuswithother($con, 'pfr_history', 'pfr_id', $pfr_id, $stat, 'created_by');
                        $color = 'color:darkred';
                    }
                    ?>
                    <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                </td>
                <td> <a class="btn btn-primary" style="font-weight: 600;" href="appv_pfr_report.php?id=<?php echo $otherid ?>">Details</a></td>
            </tr>
        <?php
        }
        ?>
    </tbody>
<?php
}
?>