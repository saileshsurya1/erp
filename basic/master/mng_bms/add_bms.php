<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php'); //-  for header 
    include_once('../../workflownotif.php');  // Workflow Notification 
    include_once('../../approvalmatrixfunction.php'); // dynamic approval
    include_once "../../erp_reports/all_activity/function.php";

    $menulink_url = 'master/mng_bms/bms_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con, $sessionid); //- department id
    $created_on = date('Y-m-d H:i:s');
?>
<title>Add BMS</title>
<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $data = mysqli_query($con,"SELECT x.*,s.*,w.*,a.dtlmsg,o.organisation FROM prj_manpower_tow x LEFT JOIN prj_bms_supply_mstr s ON s.unique_id = x.unique_id LEFT JOIN prj_bms_work_mstr w ON w.unique_id = x.unique_id LEFT JOIN prj_bms_billing b ON b.bmsid = s.id LEFT JOIN prj_bms_aprrove a ON a.prjm_id = x.id LEFT JOIN prj_organisation o ON o.id = x.org_id  WHERE x.id = '$id'");
        $fetch = mysqli_fetch_object($data);

        // Count supply rows
        $plan_add = mysqli_query($con, "SELECT x.`unique_id` as unid, y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`id` = '$id' AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
        $cntplan = mysqli_num_rows($plan_add);

        // Count work rows
        $plan_chng = mysqli_query($con, "SELECT x.`unique_id` as unid, y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`id` = '$id' AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
        $cntchng = mysqli_num_rows($plan_chng);

        $get_suplycost = $fetch->suply_cost;
    }
?>
<?php
    if (isset($_POST['submit'])) {
        $org_id = $_POST['org_id'];
        $project_id  = $_POST['pid_display'];
        $sproject_id = $_POST['spid'];
        $suply_cost  = $_POST['supp'];
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request Raised';
        $msg_his = $_POST['remark'];
        $random      = rand(100000, 999999);

        $chk_sql = "SELECT id FROM prj_manpower_tow WHERE project_id='$project_id' AND sproject_id='$sproject_id'";
        $chk_qry =  mysqli_query($con,$chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("BMS Already Exists...."); 
                location.href="add_bms.php";</script>';
            exit;
        }

        $sql = "INSERT INTO prj_manpower_tow(`unique_id`,`org_id`,`project_id`,`sproject_id`,`suply_cost`,`status`,`created_by`,`created_on`,`approval_by`,`sec_stage_approve`,`stage_no`)VALUES('$random','$org_id','$project_id','$sproject_id','$suply_cost','1','$session_id','$created_on','$apprvl_by','$apprv_sts','$apprv_stage')";
        $sql_qry = mysqli_query($con,$sql);
        if($sql_qry){
            $last_id = mysqli_insert_id($con);
            /* ── Supply rows ── */
            $nmt = count($_POST['bms_supply']);
            for ($i = 0; $i < $nmt; $i++) {

                $chk_val          = $_POST['all_checkdata'][$i];
                $bms_supply       = mysqli_real_escape_string($con, $_POST['bms_supply'][$i]);
                $bms_supply_desc  = mysqli_real_escape_string($con, $_POST['bms_supply_desc'][$i]);
                $bms_supply_alias = mysqli_real_escape_string($con, $_POST['bms_supply_alias'][$i]);
                $bms_supply_ssc   = mysqli_real_escape_string($con, $_POST['bms_supply_ssc'][$i]);
                $bms_supply_uom   = mysqli_real_escape_string($con, $_POST['bms_supply_uom'][$i]);
                $bms_mulbill      = mysqli_real_escape_string($con, $_POST['bms_mulbill'][$i]);
                
                mysqli_query($con,"INSERT INTO `prj_bms_supply_mstr`(`bms_supply`,`bms_supply_desc`,`bms_supply_alias`,`bms_supply_ssc`,`bms_supply_uom`,`unique_id`,`multiple_bill`,`supply_bill`) VALUES('$bms_supply','$bms_supply_desc','$bms_supply_alias','$bms_supply_ssc','$bms_supply_uom','$random','$bms_mulbill','$chk_val')");
                $supply_id  = mysqli_insert_id($con);

                if ($bms_mulbill == 'Yes') {
                    $stcnt        = $i + 1;
                    $bms_bill_key = 'bms_billsupply' . $stcnt;
                    $per_key      = 'per' . $stcnt;
                    $cnt          = count($_POST[$bms_bill_key]);
                    for ($k = 0; $k < $cnt; $k++) {
                        $bn  = mysqli_real_escape_string($con, $_POST[$bms_bill_key][$k]);
                        $per = mysqli_real_escape_string($con, $_POST[$per_key][$k]);
                       
                        mysqli_query($con,"INSERT INTO `prj_bms_billing` (`bmsid`,`type`,`billing_nam`,`billing_per`,`status`)VALUES ('$supply_id','2','$bn','$per','1')");
                    }
                } else {
                    $bn = $bms_supply . "A";
                    mysqli_query($con,"INSERT INTO `prj_bms_billing` (`bmsid`,`type`,`billing_nam`,`billing_per`,`status`)VALUES ('$supply_id','2','$bn','100','1')");
                }
            }

            /* ── WORK rows ── */
            $nmt1 = count($_POST['bms_work']);
            for ($j = 0; $j < $nmt1; $j++) {

                $bms_work       = mysqli_real_escape_string($con, $_POST['bms_work'][$j]);
                $bms_work_desc  = mysqli_real_escape_string($con, $_POST['bms_work_desc'][$j]);
                $bms_work_alias = mysqli_real_escape_string($con, $_POST['bms_work_alias'][$j]);
                $bms_work_ssc   = mysqli_real_escape_string($con, $_POST['bms_work_ssc'][$j]);
                $bms_work_uom   = mysqli_real_escape_string($con, $_POST['bms_work_uom'][$j]);
                $bms_mulbillw   = mysqli_real_escape_string($con, $_POST['bms_billwork'][$j]);

                mysqli_query($con,"INSERT INTO `prj_bms_work_mstr`(`bms_work`,`bms_supply`,`bms_work_desc`,`bms_work_alias`,`bms_work_ssc`,`bms_work_uom`,`unique_id`,`multiple_bill`)VALUES('$bms_work','$supply_id','$bms_work_desc','$bms_work_alias','$bms_work_ssc','$bms_work_uom','$random','$bms_mulbillw')");
                $work_id = mysqli_insert_id($con);

                if ($bms_mulbillw == 'Yes') {
                    $stcntw       = $j + 1;
                    $bms_billsw   = 'bms_billswork' . $stcntw;
                    $perwsup      = 'perw' . $stcntw;
                    $cntwork      = count($_POST[$bms_billsw]);
                    for ($z = 0; $z < $cntwork; $z++) {
                        $bw  = mysqli_real_escape_string($con, $_POST[$bms_billsw][$z]);
                        $pw  = mysqli_real_escape_string($con, $_POST[$perwsup][$z]);
                        mysqli_query($con,"INSERT INTO `prj_bms_billing` (`bmsid`,`type`,`billing_nam`,`billing_per`,`status`)VALUES ('$work_id','1','$bw','$pw','1')");
                    }
                } else {
                    $bw = $bms_work . "A";
                    mysqli_query($con,"INSERT INTO `prj_bms_billing` (`bmsid`,`type`,`billing_nam`,`billing_per`,`status`)VALUES ('$work_id','1','$bw','100','1')");
                }
            }

            $sql_his = mysqli_query($con, "INSERT INTO prj_bms_aprrove(`prjm_id`,`status`,`remark`,`approve_by`,`stage`,`dtlmsg`,`approve_date`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$last_id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "BMS";
            $sub_sub_module2 = "My BMS List"; 
            $sts_dtls = "Raised"; // put action status details
            $module_dtls = "master/mng_bms/view_bms.php?id=" . $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_bms_aprrove";
            $frngky = "prjm_id";
            $main_id = "id";
            $frntbl_app = "approve_by";
            $frntbl_sts = "status";
            $frntbl_stg = "stage";
            $req_amount = '';
            $group_idcol = 'group_id';
            $group_id = '1';

            $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $project_id);
            $efq = mysqli_fetch_object($eq);
            $prj_name = $efq->pname;

            $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $project_id, $sproject_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app, $org_id,$group_idcol,$group_id);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg = " BMS Add Under The Project- : " . $prj_name . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $last_id, "BMS", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($sql_qry) {
            
            echo '<script>  alert("BMS request submitted successfully ");
            location.href="bms_req_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in creating  BMS ...retry again");
            location.href="add_bms.php" </script>';
        }
    }
?>

<?php
    if(isset($_POST['submitupdate'])){
        $id = $_GET['id'];
        $org_id = $_POST['org_id'];
        $project_id  = $_POST['pid'];
        $sproject_id = $_POST['spid'];
        $suply_cost  = $_POST['supp'];
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request updated';
        $msg_his = $_POST['remark'];
        $random = $_POST['unq'];

        $new_sql_result = false;
        $new_sql1_result = false;
       
        $upd_qry = mysqli_query($con,"UPDATE prj_manpower_tow SET `unique_id`='$random',`org_id`='$org_id',`project_id`='$project_id',`sproject_id`='$sproject_id',`suply_cost`='$suply_cost',`created_by`='$session_id',`approval_by`='$apprvl_by',`sec_stage_approve`='$apprv_sts',`stage_no`='$apprv_stage' WHERE `id` = '$id'");
        
        $sql_updhis = mysqli_query($con, "INSERT INTO prj_bms_aprrove (`prjm_id`,`status`,`remark`,`approve_by`,`stage`,`dtlmsg`,`approve_date`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        $sql_s = mysqli_query($con, "UPDATE prj_bms_supply_mstr b JOIN prj_manpower_tow m ON b.unique_id = m.unique_id SET b.sec_stage_approve = '0' WHERE m.id = '$id' AND b.sec_stage_approve NOT IN ('1','6') ");

        $sql_w = mysqli_query($con,"UPDATE prj_bms_work_mstr w JOIN prj_manpower_tow m ON w.unique_id = m.unique_id  SET w.sec_stage_approve = '0' WHERE m.id = '$id' AND w.sec_stage_approve NOT IN ('1','6')");

        if($upd_qry){
            $nmt = count($_POST['bms_supply']);
            for ($i = 0; $i < $nmt; $i++) {

                $chk             = $_POST['all_checkdata'][$i];
                $bms_supply      = mysqli_real_escape_string($con, $_POST['bms_supply'][$i]);
                $bms_supply_desc = mysqli_real_escape_string($con, $_POST['bms_supply_desc'][$i]);
                $bms_supply_alias= mysqli_real_escape_string($con, $_POST['bms_supply_alias'][$i]);
                $bms_supply_ssc  = mysqli_real_escape_string($con, $_POST['bms_supply_ssc'][$i]);
                $bms_supply_uom  = mysqli_real_escape_string($con, $_POST['bms_supply_uom'][$i]);
                $sid             = mysqli_real_escape_string($con, $_POST['sid'][$i]);
                $bms_mulbill     = mysqli_real_escape_string($con, $_POST['bms_mulbill'][$i]);
                $bmsbill         = mysqli_real_escape_string($con, $_POST['bmsbill'][$i]);

                if ($sid != '') {
                    /* existing supply row — UPDATE */
                    mysqli_query($con,"UPDATE `prj_bms_supply_mstr` SET `bms_supply`='$bms_supply',`bms_supply_desc`='$bms_supply_desc',`bms_supply_alias`='$bms_supply_alias',`bms_supply_ssc`='$bms_supply_ssc',`bms_supply_uom`='$bms_supply_uom', `multiple_bill`='$bms_mulbill',`supply_bill`='$chk' WHERE `id`='$sid'");

                    if ($bmsbill != '') {
                        /* billing rows already exist — UPDATE percentages */
                        $count          = $i + 1;
                        $bill_mill_Sid  = 'bill_mill_Sid' . $count;
                        $persup         = 'per' . $count;
                        $count_supp     = count($_POST[$bill_mill_Sid]);
                        for ($k = 0; $k < $count_supp; $k++) {
                            $prj_billmill_id = mysqli_real_escape_string($con, $_POST[$bill_mill_Sid][$k]);
                            $per_sup         = mysqli_real_escape_string($con, $_POST[$persup][$k]);
                            mysqli_query($con,"UPDATE `prj_bms_billing`SET `billing_per`='$per_sup' WHERE `id`='$prj_billmill_id'");
                        }
                    } else {
                        /* no existing billing rows — INSERT new ones */
                        $stcntsupp     = $i + 1;
                        $bms_billsupply= 'bms_billsupply' . $stcntsupp;
                        $persup        = 'per' . $stcntsupp;
                        if (isset($_POST[$bms_billsupply])) {
                            $cntsupp = count($_POST[$bms_billsupply]);
                            for ($k = 0; $k < $cntsupp; $k++) {
                                $bn  = mysqli_real_escape_string($con, $_POST[$bms_billsupply][$k]);
                                $per = mysqli_real_escape_string($con, $_POST[$persup][$k]); 
                                mysqli_query($con,"INSERT INTO `prj_bms_billing`(`bmsid`,`type`,`billing_nam`,`billing_per`,`status`)VALUES ('$sid','2','$bn','$per','1')");
                            }
                        }
                    }
                }else{
                    /* new supply row — INSERT */
                    
                    $new_sql_result = mysqli_query($con,"INSERT INTO `prj_bms_supply_mstr`(`bms_supply`,`bms_supply_desc`,`bms_supply_alias`,`bms_supply_ssc`,`bms_supply_uom`,`unique_id`,`multiple_bill`,`supply_bill`) VALUES ('$bms_supply','$bms_supply_desc','$bms_supply_alias','$bms_supply_ssc','$bms_supply_uom','$random','$bms_mulbill','$chk')");
                    
                    $last_supply = mysqli_insert_id($con);

                    if ($bms_mulbill == 'Yes') {
                        $stcntsupp     = $i + 1;
                        $bms_billsupply= 'bms_billsupply' . $stcntsupp;
                        $persup        = 'per' . $stcntsupp;
                        if (isset($_POST[$bms_billsupply])) {
                            $cntsupp = count($_POST[$bms_billsupply]);
                            for ($k = 0; $k < $cntsupp; $k++) {
                                $bn  = mysqli_real_escape_string($con, $_POST[$bms_billsupply][$k]);
                                $per = mysqli_real_escape_string($con, $_POST[$persup][$k]);
                                mysqli_query($con,"INSERT INTO `prj_bms_billing`(`bmsid`,`type`,`billing_nam`,`billing_per`,`status`)VALUES ('$last_supply','2','$bn','$per','1')");
                            }
                        }
                    } else {
                        $bn = $bms_supply . "A";
                        mysqli_query($con,"INSERT INTO `prj_bms_billing`(`bmsid`,`type`,`billing_nam`,`billing_per`,`status`)VALUES ('$last_supply','2','$bn','100','1')"
                        );
                    }
                }
            } 
            
            /* ════ WORK rows ════ */
            $nmt1    = count($_POST['bms_work']);
            // $new_sql1= false;
            for ($j = 0; $j < $nmt1; $j++) {

                $bms_work       = mysqli_real_escape_string($con, $_POST['bms_work'][$j]);
                $bms_work_desc  = mysqli_real_escape_string($con, $_POST['bms_work_desc'][$j]);
                $bms_work_alias = mysqli_real_escape_string($con, $_POST['bms_work_alias'][$j]);
                $bms_work_ssc   = mysqli_real_escape_string($con, $_POST['bms_work_ssc'][$j]);
                $bms_work_uom   = mysqli_real_escape_string($con, $_POST['bms_work_uom'][$j]);
                $wid            = mysqli_real_escape_string($con, $_POST['wid'][$j]);
                $bms_mulbillwork= mysqli_real_escape_string($con, $_POST['bms_billwork'][$j]);
                $bmsworkbill    = mysqli_real_escape_string($con, $_POST['bmsworkbill'][$j]);

                if ($wid != '') {
                    /* existing work row — UPDATE */
                    mysqli_query($con,"UPDATE `prj_bms_work_mstr` SET `bms_work`='$bms_work',`bms_work_desc`='$bms_work_desc',`bms_work_alias`='$bms_work_alias',`bms_work_ssc`='$bms_work_ssc',`bms_work_uom`='$bms_work_uom',`multiple_bill`='$bms_mulbillwork'WHERE `id`='$wid'"
                    );

                    if ($bmsworkbill != '') {
                        /* billing rows already exist — UPDATE percentages */
                        $cntw          = $j + 1;
                        $bill_mill_Wid = 'bill_mill_Wid' . $cntw;
                        $perwsup       = 'perw' . $cntw;
                        $cnt_work      = count($_POST[$bill_mill_Wid]);
                        for ($z = 0; $z < $cnt_work; $z++) {
                            $prj_billmill_id = mysqli_real_escape_string($con, $_POST[$bill_mill_Wid][$z]);
                            $perwork         = mysqli_real_escape_string($con, $_POST[$perwsup][$z]);
                            mysqli_query($con,"UPDATE `prj_bms_billing` SET `billing_per`='$perwork' WHERE `id`='$prj_billmill_id'"
                            );
                        }
                    } else {
                        /* no existing billing rows — INSERT new ones */
                        $stcntwork   = $j + 1;
                        $bms_billswork= 'bms_billswork' . $stcntwork;
                        $perwsup     = 'perw' . $stcntwork;
                        if (isset($_POST[$bms_billswork])) {
                            $cntwork = count($_POST[$bms_billswork]);
                            for ($z = 0; $z < $cntwork; $z++) {
                                $bw = mysqli_real_escape_string($con, $_POST[$bms_billswork][$z]);
                                $pw = mysqli_real_escape_string($con, $_POST[$perwsup][$z]);
                                mysqli_query($con,"INSERT INTO `prj_bms_billing`(`bmsid`,`type`,`billing_nam`,`billing_per`,`status`)VALUES ('$wid','1','$bw','$pw','1')"
                                );
                            }
                        }
                    }

                } else {
                    /* new work row — INSERT */
                    $new_sql1_result = mysqli_query($con,"INSERT INTO `prj_bms_work_mstr`(`bms_work`,`bms_supply`,`bms_work_desc`,`bms_work_alias`,`bms_work_ssc`,`bms_work_uom`,`unique_id`,`multiple_bill`) VALUES ('$bms_work','$last_supply','$bms_work_desc','$bms_work_alias','$bms_work_ssc','$bms_work_uom','$random','$bms_mulbillwork')"
                    );
                    // $new_sql1   = true;
                    $last_work  = mysqli_insert_id($con);

                    if ($bms_mulbillwork == 'Yes') {
                        $stcntwork   = $j + 1;
                        $bms_billswork= 'bms_billswork' . $stcntwork;
                        $perwsup     = 'perw' . $stcntwork;
                        if (isset($_POST[$bms_billswork])) {
                            $cntwork = count($_POST[$bms_billswork]);
                            for ($z = 0; $z < $cntwork; $z++) {
                                $bw = mysqli_real_escape_string($con, $_POST[$bms_billswork][$z]);
                                $pw = mysqli_real_escape_string($con, $_POST[$perwsup][$z]);
                                mysqli_query($con,"INSERT INTO `prj_bms_billing`(`bmsid`,`type`,`billing_nam`,`billing_per`,`status`)VALUES ('$last_work','1','$bw','$pw','1')");
                            }
                        }
                    } else {
                        $bw = $bms_work . "A";
                        mysqli_query($con,"INSERT INTO `prj_bms_billing`(`bmsid`,`type`,`billing_nam`,`billing_per`,`status`)VALUES ('$last_work','1','$bw','100','1')"
                        );
                    }
                }
            } 

            if ($new_sql_result || $new_sql1_result) {
                mysqli_query($con,"UPDATE `prj_manpower_tow` SET `sec_stage_approve`='0' WHERE `id`=" . $id);
            } else {
                mysqli_query($con,"UPDATE `prj_manpower_tow` SET `sec_stage_approve`='0' WHERE `id`=" . $id);
            }

            //- for approval statust change---
            $ordmsg_sql =  "UPDATE `prj_bms_aprrove` SET `status`='94'  WHERE `prjm_id` =  '$id'";
            $sqlmsg = mysqli_query($con, $ordmsg_sql);

            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "BMS";
            $sub_sub_module2 = "My BMS List"; 
            $sts_dtls = "Update"; // put action status details
            $module_dtls = "master/mng_bms/view_bms.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_bms_aprrove";
            $frngky = "prjm_id";
            $main_id = "id";
            $frntbl_app = "approve_by";
            $frntbl_sts = "status";
            $frntbl_stg = "stage";
            $req_amount = '';
            $group_idcol = 'group_id';
            $group_id = '1';

            $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $project_id);
            $efq = mysqli_fetch_object($eq);
            $prj_name = $efq->pname;

            $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $project_id, $sproject_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app, $org_id,$group_idcol,$group_id);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg = " BMS Add Under The Project- : " . $prj_name . " is Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, "BMS", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($upd_qry) {
            echo '<script>  alert("BMS request updated successfully ");
            location.href="bms_req_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in updating  BMS ...retry again");
            location.href="add_bms.php?id='. $id .'" </script>';
        }
    }
?>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center">Add Billing Milestone
                    <span class="pull-right">
                        <a href="bms_req_list.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm()">                     
                            <div class="col-lg-6 mb-2">
                                <div class="alert-info notes p-1 px-2">
                                   <h6 class="fw-bolder">If Supply Cost 'No', In this case work bms must be same with supply bms. </h6>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="org">Organisation : <span class="text-danger">*</span></label>
                                    <input type="text" id="org" name="org" class="form-control" placeholder="Organisation Name" value="<?php echo $fetch->organisation ?>" readonly>
                                    <input type="hidden" id="org_id" name="org_id" value="<?= $fetch->org_id ?>">

                                    <!-- <div class="col-md-12" id="errororg" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="orgmsg"></strong>
                                    </div> -->
                                </div>
                                
                            </div> 
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pid">Project Name : <span class="text-danger">*</span></label>
                                    <select name="pid_display" id="pid" class="form-control select2" <?php echo isset($_GET['id']) ? 'disabled' : ''; ?>>
                                        <option value="">Select Project</option>
                                        <?php
                                            
                                                $get_prj = mysqli_query($con,"SELECT id,`pname` FROM prj_project WHERE `status`= '1' GROUP BY `pname`");
                                                while($ftch_prj = $get_prj->fetch_object()){
                                                    $select = ($ftch_prj->id == $fetch->project_id) ? 'selected' : '';
                                                    echo "<option value='".$ftch_prj->id. "'$select>".$ftch_prj->pname."</option>";
                                                }
                                            
                                        ?>
                                    </select>
                                    <?php if(isset($_GET['id'])) { ?>
                                        <input type="hidden" name="pid" value="<?php echo $fetch->project_id; ?>">
                                        <input type="hidden" name="unq" id="unq" value="<?php echo $fetch->unique_id; ?>">
                                    <?php } ?>
                                    <div class="col-md-12" id="errorp" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="pmsg"></strong> 
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="<?php echo isset($_GET['id']) ? 'display:block;' : 'display:none;'; ?>" id="show_flid">
                                <div class="form-group">
                                    <label for="spid">Sproject Name : <span class="text-danger">*</span></label>
                                    <select name="spid" id="spid" class="form-control select2">
                                        <option value="">Select Subproject</option>
                                        <?php
                                              
                                            $get_sprj = mysqli_query($con,"SELECT id,`spname` FROM prj_subproject WHERE pid ='$fetch->project_id'");
                                            while($ftch_sprj = $get_sprj->fetch_object()){
                                                $select = ($ftch_sprj->id == $fetch->sproject_id) ? 'selected' : '';
                                                echo "<option value='".$ftch_sprj->id. "'$select>".$ftch_sprj->spname."</option>";
                                            }
                                            
                                        ?>
                                    </select>
                                    <div class="col-md-12" id="errorsp" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="spmsg"></strong> 
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-1">
                                <div class="form-group">
                                    <label for="spjct">Supply Cost : <span class="text-danger">*</span></label></br>
                                    <label for="spjct">Yes</label>
                                    <input type="radio" name="supp" id="supyes" value="Yes" <?php echo ($fetch->suply_cost == 'Yes') ?  "checked" : "" ;  ?>>
                                    
                                    <label for="spjct">No</label>
                                    <input type="radio" name="supp" id="supno" value="No" <?php echo ($fetch->suply_cost == 'No') ?  "checked" : "" ;  ?>>
                                </div> 
                            </div> 
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mr-1">  
                                <div class="form-group"> 
                                    <label for="remark">Message : <span class="text-danger">*</span></label>
                                    <textarea id="remark" name="remark" class="form-control" placeholder="Enter Message"><?php echo $fetch->dtlmsg;?></textarea>
                                    <div class="col-md-12" id="errormessage" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="addmessage"></strong>  
                                    </div>
                                </div>
                                
                            </div>

                            <div class="clearfix"></div>

                            <!-- ══ SUPPLY FIELDSET ══ -->
                            <fieldset style="margin-top:20px; ">
                                <legend><h5><b>Supply</b></h5></legend>
                                <div class="bms_supply">

                                    <?php if (!isset($_GET['id'])) { ?>
                                    <!-- First static Supply row (Add mode) -->
                                    <div class="col-lg-12">
                                        <div class="col-lg-2 p-0">
                                            <input type="checkbox" id="chk1" name="chk[]" value="0" class="chk3 mt-2">
                                            <input type="hidden"   name="all_checkdata[]" value="0" id="hidden_chk1">
                                            <div class="form-group" style="float:right;">
                                                <label for="bms_supply">BMS Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control px-2 mr-1" name="bms_supply[]" id="bms_supply"
                                                       placeholder="Enter BMS Name" autocomplete="off" value="BM1S" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>Description <span class="text-danger">*</span></label>
                                                <textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control" placeholder="Enter Description" autocomplete="off"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>Alias <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>HSN Code <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" name="bms_supply_ssc[]" id="bms_supply_ssc" placeholder="Enter HSN Code" autocomplete="off" >
                                            </div>
                                        </div>
                                        <div class="col-lg-1">
                                            <div class="form-group">
                                                <label>UOM <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="bms_supply_uom[]" id="bms_supply_uom" placeholder="Enter UOM" autocomplete="off" >
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>Having multiple billing <span class="text-danger">*</span></label>
                                                <select class="form-control" id="bms_mulbill" name="bms_mulbill[]" 
                                                        onchange="bms_mulbill_supply(1, this.value, event);">
                                                    <option value=''>Select</option>
                                                    <option value='Yes'>Yes</option>
                                                    <option value='No'>No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1" style="margin-top:8px;">
                                            <div class="form-group"><br>
                                                <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                            </div><br>
                                        </div>
                                    </div>
                                    <div id="getinnerdiv1"></div>
                                    <?php } /* end !isset id */ ?>

                                    <?php if (isset($_GET['id'])) { ?>
                                    <!-- Add-more button (Edit mode) -->
                                    <div class="col-lg-1" style="margin-top:8px;">
                                        <div class="form-group"><br>
                                            <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                        </div><br>
                                    </div>
                                    <?php } ?>

                                    <!-- Hidden counters -->
                                    <input type="hidden" id="conts" value="<?php echo isset($_GET['id']) ? $cntplan : 1; ?>">

                                    <?php
                                    /* ── Edit mode: render existing supply rows ── */
                                    if (isset($_GET['id'])) {
                                        $m = 1;
                                        for ($i = 0; $i < $cntplan; $i++) {
                                            $fetchplan = mysqli_fetch_object($plan_add);
                                            ?>
                                            <div class="col-lg-12 appendv">
                                                <div class="col-lg-2 p-0">
                                                    <?php if ($get_suplycost == 'No') { ?>
                                                        <script>$(document).ready(function(){ $("#chk<?=$i+1?>").hide(); });</script>
                                                    <?php } ?>
                                                    <input type="checkbox" id="chk<?=$i+1?>" name="chk[]"
                                                           value="<?=$fetchplan->supply_bill?>"
                                                           <?php echo ($fetchplan->supply_bill == '1') ? 'checked' : ''; ?>
                                                           class="chk3 mt-2" disabled>
                                                    <input type="hidden" name="all_checkdata[]" value="<?=$fetchplan->supply_bill?>" id="hidden_chk<?=$i+1?>">
                                                    <script>
                                                        $(document).ready(function(){
                                                            $("#chk<?=$i+1?>").change(function(){
                                                                var hid = "#hidden_chk<?=$i+1?>";
                                                                $(hid).val($(this).is(":checked") ? "1" : "0");
                                                            });
                                                        });
                                                    </script>
                                                    <div class="form-group" style="float:right;">
                                                        <label>BMS Name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control px-2 mr-1" name="bms_supply[]"
                                                               value="<?=$fetchplan->bms_supply?>" readonly>
                                                        <input type="hidden" name="bms_supply_id[]" value="<?=$fetchplan->id?>">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>Description <span class="text-danger">*</span></label>
                                                        <textarea name="bms_supply_desc[]" class="form-control"
                                                            <?php echo ($fetchplan->sec_stage_approve == '2') ? '' : 'readonly'; ?>
                                                        ><?=$fetchplan->bms_supply_desc?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>Alias <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="bms_supply_alias[]"
                                                               value="<?=$fetchplan->bms_supply_alias?>"
                                                               <?php echo ($fetchplan->sec_stage_approve == '2') ? '' : 'readonly'; ?>>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1">
                                                    <div class="form-group">
                                                        <label>HSN Code <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="bms_supply_ssc[]"
                                                               value="<?=$fetchplan->bms_supply_ssc?>"
                                                               <?php echo ($fetchplan->sec_stage_approve == '2') ? '' : 'readonly'; ?>>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>UOM <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="bms_supply_uom[]"
                                                               value="<?=$fetchplan->bms_supply_uom?>"
                                                               <?php echo ($fetchplan->sec_stage_approve == '2') ? '' : 'readonly'; ?>>
                                                    </div>
                                                </div>
                                                <?php
                                                $ro  = ($fetchplan->multiple_bill != '') ? 'readonly' : '';
                                                $css = ($fetchplan->multiple_bill != '') ? 'pointer-events:none;' : '';
                                                ?>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>Having multiple billing <span class="text-danger">*</span></label>
                                                        <input type="hidden" name="bmsbill[]" value="<?=$fetchplan->multiple_bill?>">
                                                        <select class="form-control" name="bms_mulbill[]"
                                                                onchange="bms_mulbill_supply(<?=$i+1?>, this.value, event);"
                                                                <?=$ro?> style="<?=$css?>">
                                                            <option value=''>Select</option>
                                                            <option value='Yes' <?php echo ($fetchplan->multiple_bill=='Yes') ? 'selected' : ''; ?>>Yes</option>
                                                            <option value='No'  <?php echo ($fetchplan->multiple_bill=='No')  ? 'selected' : ''; ?>>No</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1">
                                                    <div class="form-group">
                                                        <label>Status</label><br>
                                                        <input type="hidden" name="sid[]" value="<?=$fetchplan->id?>">
                                                        <?php
                                                            if($fetchplan->sec_stage_approve == '1'){
                                                                echo "<b style='color:green;'>Approved</b>";
                                                            } 
                                                            if($fetchplan->sec_stage_approve == '3'){
                                                                echo "<b style='color:orange;'>Recheck</b>";
                                                            } 
                                                            if($fetchplan->sec_stage_approve == '0'){
                                                                echo "<b style='color:orange;'>Pending</b>";
                                                            } 
                                                            if($fetchplan->sec_stage_approve == '4'){
                                                                echo "<b style='color:blue;'>hold</b>";
                                                            } 
                                                            if($fetchplan->sec_stage_approve == '6'){
                                                               echo "<b style='color:red;'>Rejected</b>";
                                                            } 
                                                        ?>
                                                    </div>
                                                </div>

                                                <?php
                                                $prj_bms_billing = mysqli_query($con,
                                                    "SELECT * FROM prj_bms_billing WHERE bmsid='{$fetchplan->id}' AND type='2'"
                                                );
                                                ?>
                                                <div id="getinnerdiv<?=$m?>">
                                                    <?php
                                                    if ($prj_bms_billing->num_rows > 0) {
                                                        foreach ($prj_bms_billing as $key => $fetch_bms_bill) {
                                                            ?>
                                                            <div class="col-lg-12 appe" id="myDIV<?=$m?>"
                                                                 data-char="<?=substr($fetch_bms_bill['billing_nam'], -1)?>">
                                                                <div class="col-lg-2">
                                                                    <div class="form-group">
                                                                        <label>BMS billing Name <span class="text-danger">*</span></label>
                                                                        <input type="text" class="form-control"
                                                                               name="bms_billsupply<?=$m?>[]"
                                                                               value="<?=$fetch_bms_bill['billing_nam']?>" readonly>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-2">
                                                                    <div class="form-group">
                                                                        <label>Percentage <span class="text-danger">*</span></label>
                                                                        <input type="text" class="form-control gep<?=$m?>"
                                                                               name="per<?=$m?>[]"
                                                                               pattern="[0-9]+(\.[0-9]+)?" required
                                                                               onkeyup="calculateSum(<?=$m?>)"
                                                                               value="<?=$fetch_bms_bill['billing_per']?>" readonly>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="bill_mill_Sid<?=$m?>[]"
                                                                       value="<?=$fetch_bms_bill['id']?>">
                                                            </div>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <?php
                                            $m++;
                                        } /* end supply loop */
                                    } /* end isset id */
                                    ?>

                                </div><!-- /.bms_supply -->
                            </fieldset>
                            <!-- WORK FIELDSET -->
                            <fieldset style="margin-top:20px;">
                                <legend><h5><b>Work</b></h5></legend>
                                <div class="bms_work">

                                    <?php if (!isset($_GET['id'])) { ?>
                                    <!-- First static Work row (Add mode) -->
                                    <div class="col-lg-12">
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>BMS Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="bms_work[]" id="bms_work"
                                                       placeholder="Enter BMS Name" autocomplete="off" value="BM1W" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>Description <span class="text-danger">*</span></label>
                                                <textarea name="bms_work_desc[]" id="bms_work_desc" class="form-control"
                                                          placeholder="Enter Description" autocomplete="off"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>Alias <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="bms_work_alias[]" id="bms_work_alias"
                                                       placeholder="Enter Alias" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>SAC Code <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" name="bms_work_ssc[]" id="bms_work_ssc"
                                                       placeholder="Enter SAC Code" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-1">
                                            <div class="form-group">
                                                <label>UOM <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="bms_work_uom[]" id="bms_work_uom"
                                                       placeholder="Enter UOM" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label>Having multiple billing <span class="text-danger">*</span></label>
                                                <select class="form-control" id="bms_billwork" name="bms_billwork[]" 
                                                        onchange="bms_mulbill_work(1, this.value, event);">
                                                    <option value=''>Select</option>
                                                    <option value='Yes'>Yes</option>
                                                    <option value='No'>No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1" style="margin-top:8px;">
                                            <div class="form-group"><br>
                                                <button id="addrem" class="btn btn-primary btn-xs addp">+</button>
                                            </div><br>
                                        </div>
                                    </div>
                                    <div id="getinnerdivwork1"></div>
                                    <?php } /* end !isset id */ ?>

                                    <?php if (isset($_GET['id'])) { ?>
                                    <div class="col-lg-1" style="margin-top:8px;">
                                        <div class="form-group"><br>
                                            <button id="addrem" class="btn btn-primary btn-xs addp">+</button>
                                        </div><br>
                                    </div>
                                    <?php } ?>

                                    <input type="hidden" id="contw" value="<?php echo isset($_GET['id']) ? $cntchng : 1; ?>">

                                    <?php
                                    /* ── Edit mode: render existing work rows ── */
                                    if (isset($_GET['id'])) {
                                        $w = 1;
                                        for ($i = 0; $i < $cntchng; $i++) {
                                            $fetchchng = mysqli_fetch_object($plan_chng);
                                            ?>
                                            <div class="col-lg-12 appendp">
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>BMS Name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="bms_work[]"
                                                               value="<?=$fetchchng->bms_work?>" readonly>
                                                        <input type="hidden" name="bms_work_id[]" value="<?=$fetchchng->id?>">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>Description <span class="text-danger">*</span></label>
                                                        <textarea name="bms_work_desc[]" class="form-control"
                                                            <?php echo ($fetchchng->sec_stage_approve == '2') ? '' : 'readonly'; ?>
                                                        ><?=$fetchchng->bms_work_desc?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>Alias <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="bms_work_alias[]"
                                                               value="<?=$fetchchng->bms_work_alias?>"
                                                               <?php echo ($fetchchng->sec_stage_approve == '2') ? '' : 'readonly'; ?>>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1">
                                                    <div class="form-group">
                                                        <label>SAC Code <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="bms_work_ssc[]"
                                                               value="<?=$fetchchng->bms_work_ssc?>"
                                                               <?php echo ($fetchchng->sec_stage_approve == '2') ? '' : 'readonly'; ?>>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>UOM <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="bms_work_uom[]"
                                                               value="<?=$fetchchng->bms_work_uom?>"
                                                               <?php echo ($fetchchng->sec_stage_approve == '2') ? '' : 'readonly'; ?>>
                                                    </div>
                                                </div>
                                                <?php
                                                $row  = ($fetchchng->multiple_bill != '') ? 'readonly' : '';
                                                $cssw = ($fetchchng->multiple_bill != '') ? 'pointer-events:none;' : '';
                                                ?>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>Having multiple billing <span class="text-danger">*</span></label>
                                                        <input type="hidden" name="bmsworkbill[]" value="<?=$fetchchng->multiple_bill?>">
                                                        <select class="form-control" name="bms_billwork[]"
                                                                onchange="bms_mulbill_work(<?=$i+1?>, this.value, event);"
                                                                <?=$row?> style="<?=$cssw?>">
                                                            <option value=''>Select</option>
                                                            <option value='Yes' <?php echo ($fetchchng->multiple_bill=='Yes') ? 'selected' : ''; ?>>Yes</option>
                                                            <option value='No'  <?php echo ($fetchchng->multiple_bill=='No')  ? 'selected' : ''; ?>>No</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1">
                                                    <div class="form-group">
                                                        <label>Status</label><br>
                                                        <input type="hidden" name="wid[]" value="<?=$fetchchng->id?>">
                                                        <?php
                                                            if($fetchchng->sec_stage_approve == '1'){
                                                                echo "<b style='color:green;'>Approved</b>";
                                                            } 
                                                            if($fetchchng->sec_stage_approve == '3'){
                                                                echo "<b style='color:orange;'>Recheck</b>";
                                                            } 
                                                            if($fetchchng->sec_stage_approve == '0'){
                                                                echo "<b style='color:orange;'>Pending</b>";
                                                            } 
                                                            if($fetchchng->sec_stage_approve == '4'){
                                                                echo "<b style='color:blue;'>hold</b>";
                                                            } 
                                                            if($fetchchng->sec_stage_approve == '6'){
                                                               echo "<b style='color:red;'>Rejected</b>";
                                                            }
                                                        ?>
                                                    </div>
                                                </div>

                                                <?php
                                                $prj_bms_billing = mysqli_query($con,
                                                    "SELECT * FROM prj_bms_billing WHERE bmsid='{$fetchchng->id}' AND type='1'"
                                                );
                                                ?>
                                                <div id="getinnerdivwork<?=$w?>">
                                                    <?php
                                                    if ($prj_bms_billing->num_rows > 0) {
                                                        foreach ($prj_bms_billing as $key => $fetch_bms_bill) {
                                                            ?>
                                                            <div class="col-lg-12 appew" id="myDIVwork<?=$w?>"
                                                                 data-char="<?=substr($fetch_bms_bill['billing_nam'], -1)?>">
                                                                <div class="col-lg-2">
                                                                    <div class="form-group">
                                                                        <label>BMS billing Name <span class="text-danger">*</span></label>
                                                                        <input type="text" class="form-control"
                                                                               name="bms_billswork<?=$w?>[]"
                                                                               value="<?=$fetch_bms_bill['billing_nam']?>" readonly>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-2">
                                                                    <div class="form-group">
                                                                        <label>Percentage <span class="text-danger">*</span></label>
                                                                        <input type="text" class="form-control gepw<?=$w?>"
                                                                               name="perw<?=$w?>[]"
                                                                               pattern="[0-9]+(\.[0-9]+)?" required
                                                                               onkeyup="calculateSumw(<?=$w?>)"
                                                                               value="<?=$fetch_bms_bill['billing_per']?>" readonly>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="bill_mill_Wid<?=$w?>[]"
                                                                       value="<?=$fetch_bms_bill['id']?>">
                                                            </div>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <?php
                                            $w++;
                                        } /* end work loop */
                                    } /* end isset id */
                                    ?>

                                </div><!-- /.bms_work -->
                            </fieldset>
                            
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                <input type="submit" name="<?php if (isset($_GET['id'])) { echo "submitupdate"; } else { echo "submit";} ?>" id="submit" value="<?php if (isset($_GET['id'])) { echo "UPDATE";} else { echo "SUBMIT";} ?>" class="btn btn-success mr-2" style="float: right; margin-right: 20px;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function(){
        $('#pid').change(function(){
            var prj_id = $(this).val();
            if(prj_id !=''){
                $.ajax({
                    url:  'get_subproject.php',
                    method: 'POST',
                    data: {project : prj_id },
                    dataType: 'json',
                    success: function(data){
                        $('#show_flid').show();
                        $('#spid').html(data.subproject);
                        $('#org').val(data.organisation);
                        $('#org_id').val(data.org_id);
                    }
                });
            }else{
                $('#show_flid').show();
                $('#spid').html('<option value="">Select Subproject</option>');
                $('#org').val('');
                $('#org_id').val('');
            }
        });
    });
</script>
<script>
    $(document).ready(function(){
        $("#supno").click(function() {
            if($(this).val() === "No") {
                $(".chk3").hide(200);
            } else {
                $(".chk3").show(300);
            }
        });
        $("#supyes").click(function() {
            if($(this).val() === "Yes") {
                $(".chk3").show(300);
            } else {
                $(".chk3").hide(200);
            }
        });
    });
</script>

<!-- First static row checkbox handler (Add mode) -->
<script>
    $(document).ready(function(){
        $("#chk1").change(function() {
            var checkboxId = $(this).attr('id');
            var hiddenChkId = checkboxId.replace('chk', 'hidden_chk');
            if ($(this).is(":checked")) {
                $("#" + hiddenChkId).val("1");
            } else {
                $("#" + hiddenChkId).val("0");
            }
        });
    });
</script>


<style>
    .field-error {
        color: red;
        font-weight: bold;
        display: block;
        margin-top: 3px;
    }
    .input-error {
        border: 2px solid #ec1313 !important;
    }
</style>

<script>
    function setError(fieldSelector, msg) {
        $(fieldSelector).addClass('input-error');
        $(fieldSelector).closest('.form-group').find('.field-error').remove();
        $(fieldSelector).closest('.form-group').append('<span class="field-error">' + msg + '</span>');
        $(fieldSelector).focus();
    }

    function clearErrors() {
        $('.field-error').remove();
        $('.input-error').removeClass('input-error');
        $('#errororg,#errorp,#errorsp,#errormessage').hide();
    }

    function validateForm() {
        clearErrors();

        var project     = $("#pid").val();
        var subproject  = $("#spid").val();
        

        var sup_cost_checked = $("input[name='supp']:checked");
        var sup_cost         = sup_cost_checked.val();
        var remark      = $("#remark").val().trim();

        var bms_supply_desc  = $("textarea[name='bms_supply_desc[]']").first().val().trim();
        var bms_supply_alias = $("input[name='bms_supply_alias[]']").first().val().trim();
        var bms_supply_ssc   = $("input[name='bms_supply_ssc[]']").first().val().trim();
        var bms_supply_uom   = $("input[name='bms_supply_uom[]']").first().val().trim();
        var bms_mulbill      = $("select[name='bms_mulbill[]']").first().val();

        var bms_work_desc    = $("textarea[name='bms_work_desc[]']").first().val().trim();
        var bms_work_alias   = $("input[name='bms_work_alias[]']").first().val().trim();
        var bms_work_ssc     = $("input[name='bms_work_ssc[]']").first().val().trim();
        var bms_work_uom     = $("input[name='bms_work_uom[]']").first().val().trim();
        var bms_billwork     = $("select[name='bms_billwork[]']").first().val();

        var counts  = parseInt($("#conts").val());
        var countw  = parseInt($("#contw").val());
        var checked = $(".chk3:checked").length > 0;

        if (project == '') {
            $("#pmsg").html("! Please Select The Project");
            $("#errorp").show().delay(1000).fadeOut();
            $('#pid').addClass('input-error').focus();
            return false;
        }

        if (subproject == '') {
            $('#pid').removeClass('input-error');
            $("#spmsg").html("! Please Select The Sub Project");
            $("#errorsp").show().delay(1000).fadeOut();
            $('#spid').addClass('input-error').focus();
            return false;
        }

        if (sup_cost_checked.length == 0) {
            if ($('#supply-cost-error').length == 0) {
                $("input[name='supp']").last().closest('.form-group').append(
                    '<span class="field-error" id="supply-cost-error">Please select Supply Cost type</span>'
                );
            }
            $("input[name='supp']").first().focus();
            return false;
        }

        if (remark == '') {
            $("#addmessage").html("! Enter Message");
            $("#errormessage").show().delay(1000).fadeOut();
            $('#remark').addClass('input-error').focus();
            return false;
        }

        if (bms_supply_desc == '') {
            $("textarea[name='bms_supply_desc[]']").first().addClass('input-error')
                .closest('.form-group').append('<span class="field-error">Please enter Supply Description</span>');
            $("textarea[name='bms_supply_desc[]']").first().focus();
            return false;
        }

        if (bms_supply_alias == '') {
            $("input[name='bms_supply_alias[]']").first().addClass('input-error')
                .closest('.form-group').append('<span class="field-error">Please enter Supply Alias</span>');
            $("input[name='bms_supply_alias[]']").first().focus();
            return false;
        }

        if (bms_supply_ssc == '') {
            $("input[name='bms_supply_ssc[]']").first().addClass('input-error')
                .closest('.form-group').append('<span class="field-error">Please enter HSN Code</span>');
            $("input[name='bms_supply_ssc[]']").first().focus();
            return false;
        }

        if (bms_supply_uom == '') {
            $("input[name='bms_supply_uom[]']").first().addClass('input-error')
                .closest('.form-group').append('<span class="field-error">Please enter Supply UOM</span>');
            $("input[name='bms_supply_uom[]']").first().focus();
            return false;
        }

        if (bms_mulbill == '' || bms_mulbill == null) {
            $("select[name='bms_mulbill[]']").first().addClass('input-error')
                .closest('.form-group').append('<span class="field-error">Please select having multiple billing</span>');
            $("select[name='bms_mulbill[]']").first().focus();
            return false;
        }

        if (bms_work_desc == '') {
            $("textarea[name='bms_work_desc[]']").first().addClass('input-error')
                .closest('.form-group').append('<span class="field-error">Please enter Work Description</span>');
            $("textarea[name='bms_work_desc[]']").first().focus();
            return false;
        }

        if (bms_work_alias == '') {
            $("input[name='bms_work_alias[]']").first().addClass('input-error')
                .closest('.form-group').append('<span class="field-error">Please enter Work Alias</span>');
            $("input[name='bms_work_alias[]']").first().focus();
            return false;
        }

        if (bms_work_ssc == '') {
            $("input[name='bms_work_ssc[]']").first().addClass('input-error')
                .closest('.form-group').append('<span class="field-error">Please enter SAC Code</span>');
            $("input[name='bms_work_ssc[]']").first().focus();
            return false;
        }

        if (bms_work_uom == '') {
            $("input[name='bms_work_uom[]']").first().addClass('input-error')
                .closest('.form-group').append('<span class="field-error">Please enter Work UOM</span>');
            $("input[name='bms_work_uom[]']").first().focus();
            return false;
        }

        if (bms_billwork == '' || bms_billwork == null) {
            $("select[name='bms_billwork[]']").first().addClass('input-error')
                .closest('.form-group').append('<span class="field-error">Please select having multiple billing</span>');
            $("select[name='bms_billwork[]']").first().focus();
            return false;
        }

        if (sup_cost === 'No' && counts !== countw) {
            if ($('#work-count-error').length == 0) {
                $(".bms_work").prepend(
                    '<span class="field-error" id="work-count-error" style="margin-bottom:8px;display:block;">'
                    + 'Work count must match Supply count (Supply: ' + counts + ', Work: ' + countw + ')'
                    + '</span>'
                );
            }
            return false;
        }

        if (sup_cost === 'Yes' && !checked) {
            if ($('#chk-error').length == 0) {
                $(".chk3").first().closest('.col-lg-2')
                    .append('<span class="field-error" id="chk-error">Please check at least one checkbox</span>');
            }
            return false;
        }

        return true;
    }

    $(document).ready(function () {

        $("input[name='supp']").on('change', function () {
            $('#supply-cost-error').remove();
        });

        $(document).on('input change',
            "textarea[name='bms_supply_desc[]'], " +
            "input[name='bms_supply_alias[]'], " +
            "input[name='bms_supply_ssc[]'], " +
            "input[name='bms_supply_uom[]'], " +
            "select[name='bms_mulbill[]'], " +
            "textarea[name='bms_work_desc[]'], " +
            "input[name='bms_work_alias[]'], " +
            "input[name='bms_work_ssc[]'], " +
            "input[name='bms_work_uom[]'], " +
            "select[name='bms_billwork[]']",
            function () {
                $(this).removeClass('input-error');
                $(this).closest('.form-group').find('.field-error').remove();
                $('#work-count-error').remove();
                $('#chk-error').remove();
            }
        );

        $('#pid').on('change', function () {
            $(this).removeClass('input-error');
        });

        $('#spid').on('change', function () {
            $(this).removeClass('input-error');
        });

        $('#remark').on('input', function () {
            $(this).removeClass('input-error');
            $("#errormessage").hide();
        });

        $(".chk3").on('change', function () {
            $('#chk-error').remove();
        });
    });
</script>
<script>
    $(document).ready(function(){
        $("#submit").click(function(){  
            // var organisation = $("#org").val();   
            var project = $("#pid").val();
            var subproject = $("#spid").val();
            var remark = $("#remark").val();

            // if (organisation == '') {
            //     $("#orgmsg").html("! Organisation is required");
            //     $("#errororg").show().delay(6000).fadeOut();
            //     $('#org').css("border", "2px solid #ec1313");
            //     $('#org').focus();
            //     return false;
            // }
            if( project ==''){
                $("#pmsg").html("! Please Select The Project");
                $("#errorp").show().delay(1000).fadeOut();
                $('#pid').css("border","2px solid #ec1313").focus();
                return false;
            }
            if( subproject ==''){
                $('#pid').css("border","1px solid #D3D3D3");
                $("#spmsg").html("! Please Select The Sub Project");
                $("#errorsp").show().delay(1000).fadeOut();
                $('#spid').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(remark == ''){
                // $('#spid').css("border","1px solid #D3D3D3");
                $("#addmessage").html("! Enter Message ");
                $("#errormessage").show().delay(1000).fadeOut();
                // $('#remark').css("border","2px solid #ec1313").focus();
                return false;
            }
            else {
                return true;
            }
    
        });
    });
</script>

<script>
    /* -- SUPPLY  –  dynamic row append/remove-- */
    $(document).ready(function(){
        var max_fields = 1000;
        var wrapper    = $(".bms_supply");
        var add_btn    = $(".addv");
        var x = parseInt($("#conts").val());
        var y = x + 1;

        add_btn.click(function(e){
            e.preventDefault();
            if(x < max_fields){
                x++;
                $(wrapper).append(
                    '<div class="col-lg-12 appendv" id="supp'+x+'" data-id="'+y+'">'
                    +'<div class="col-lg-2 p-0">'
                        +'<input type="checkbox" id="chk'+y+'" name="chk[]" value="0" class="chk3">'
                        +'<input type="hidden" name="all_checkdata[]" value="0" id="hidden_chk'+y+'">'
                        +'<div class="form-group" style="float:right;">'
                            +'<input type="text" class="form-control px-2 mr-1" name="bms_supply[]" placeholder="Enter BMS Name" autocomplete="off" value="BM'+x+'S" required readonly>'
                        +'</div>'
                    +'</div>'
                    +'<div class="col-lg-2"><div class="form-group">'
                        +'<textarea name="bms_supply_desc[]" class="form-control mx-2" placeholder="Enter Description" autocomplete="off" required></textarea>'
                    +'</div></div>'
                    +'<div class="col-lg-2"><div class="form-group">'
                        +'<input type="text" class="form-control" name="bms_supply_alias[]" placeholder="Enter Alias" autocomplete="off" required>'
                    +'</div></div>'
                    +'<div class="col-lg-2"><div class="form-group">'
                        +'<input type="number" class="form-control" name="bms_supply_ssc[]" placeholder="Enter HSN Code" autocomplete="off" required>'
                    +'</div></div>'
                    +'<div class="col-lg-1"><div class="form-group">'
                        +'<input type="text" class="form-control" name="bms_supply_uom[]" placeholder="Enter UOM" autocomplete="off" required>'
                    +'</div></div>'
                    +'<div class="col-lg-2">'
                        +'<select class="form-control" data-id="'+y+'" name="bms_mulbill[]" id="bms_mulbill'+x+'" required onchange="bms_mulbill_supply('+x+', this.value, event);">'
                            +'<option value="">Select</option><option value="Yes">Yes</option><option value="No">No</option>'
                        +'</select>'
                    +'</div>'
                    +'<button id="remove_fieldv" style="margin-left:10px;" class="btn btn-danger btn-xs remove_fieldv">X</button>'
                    +'<div id="getinnerdiv'+x+'" data-id="'+y+'"></div>'
                    +'</div>'
                );

                /* hide checkbox if Supply Cost = No */
                if($("input[name='supp']:checked").val() === 'No'){
                    $("#chk"+y).hide();
                }

                /* sync hidden checkbox input */
                $("#chk"+y).change(function(){
                    var hid = $(this).attr('id').replace('chk','hidden_chk');
                    $("#"+hid).val($(this).is(":checked") ? "1" : "0");
                });
            } else {
                alert('Maximum '+max_fields+' groups are allowed.');
            }
            $("#conts").val(x);
            y++;
        });

        wrapper.on("click","#remove_fieldv", function(e){
            e.preventDefault();
            $(this).parent('.appendv').remove();
            x--;
            $("#conts").val(x);
        });
    });

    /* ---WORK  –  dynamic row append/remove--- */
    $(document).ready(function(){
        var max_fields = 1000;
        var wrapper    = $(".bms_work");
        var add_btn    = $(".addp");
        var x = parseInt($("#contw").val());
        var y = x + 1;

        add_btn.click(function(e){
            e.preventDefault();
            if(x < max_fields){
                x++;
                $(wrapper).append(
                    '<div class="col-lg-12 appendp">'
                    +'<div class="col-lg-2"><div class="form-group">'
                        +'<input type="text" class="form-control" name="bms_work[]" placeholder="Enter BMS Name" autocomplete="off" value="BM'+x+'W" required readonly>'
                    +'</div></div>'
                    +'<div class="col-lg-2"><div class="form-group">'
                        +'<textarea name="bms_work_desc[]" class="form-control" placeholder="Enter Description" autocomplete="off" required></textarea>'
                    +'</div></div>'
                    +'<div class="col-lg-2"><div class="form-group">'
                        +'<input type="text" class="form-control" name="bms_work_alias[]" placeholder="Enter Alias" autocomplete="off" required>'
                    +'</div></div>'
                    +'<div class="col-lg-2"><div class="form-group">'
                        +'<input type="number" class="form-control" name="bms_work_ssc[]" placeholder="Enter SAC Code" autocomplete="off" required>'
                    +'</div></div>'
                    +'<div class="col-lg-1"><div class="form-group">'
                        +'<input type="text" class="form-control" name="bms_work_uom[]" placeholder="Enter UOM" autocomplete="off" required>'
                    +'</div></div>'
                    +'<div class="col-lg-2">'
                        +'<select class="form-control" data-id="'+y+'" name="bms_billwork[]" id="bms_billwork'+x+'" required onchange="bms_mulbill_work('+x+', this.value, event);">'
                            +'<option value="">Select</option><option value="Yes">Yes</option><option value="No">No</option>'
                        +'</select>'
                    +'</div>'
                    +'<button id="remove_fieldp" style="margin-left:10px;" class="btn btn-danger btn-xs remove_fieldp">X</button>'
                    +'<div id="getinnerdivwork'+x+'" data-id="'+y+'"></div>'
                    +'</div>'
                );
            } else {
                alert('Maximum '+max_fields+' groups are allowed.');
            }
            $("#contw").val(x);
            y++;
        });

        wrapper.on("click","#remove_fieldp", function(e){
            e.preventDefault();
            $(this).parent('.appendp').remove();
            x--;
            $("#contw").val(x);
        });
    });

    /* ---SUPPLY  –  multiple billing toggle---*/
    function bms_mulbill_supply(i, get_bms, e){
        e.preventDefault();
        if(get_bms === "Yes"){
            $('#getinnerdiv'+i).html(
                '<div class="col-lg-12 appe" id="myDIV'+i+'" data-char="A">'
                +'<div class="col-lg-2"><div class="form-group"><label>BMS billing Name <span class="text-danger">*</span></label>'
                +'<input type="text" class="form-control" name="bms_billsupply'+i+'[]" autocomplete="off" value="BM'+i+'SA" readonly>'
                +'</div></div>'
                +'<div class="col-lg-2"><div class="form-group"><label>Percentage <span class="text-danger">*</span></label>'
                +'<input type="text" pattern="[0-9]+(\\.[0-9]+)?" name="per'+i+'[]" id="per'+i+'" required onkeyup="calculateSum('+i+')" class="form-control gep'+i+'">'
                +'</div></div>'
                +'<div class="col-lg-1" style="margin-top:10px;">'
                +'<button id="subaddrem'+i+'" class="btn btn-primary btn-xs subaddv" onclick="show_supply_indiv('+i+',event)">+</button>'
                +'</div></div>'
            );
        } else if(get_bms === "No"){
            $('#getinnerdiv'+i).html(
                '<div class="col-lg-12 appe" id="myDIV'+i+'">'
                +'<div class="col-lg-2"><div class="form-group"><label>BMS billing Name <span class="text-danger">*</span></label>'
                +'<input type="text" class="form-control" name="bms_billsupply'+i+'[]" autocomplete="off" value="BM'+i+'SA" readonly>'
                +'</div></div>'
                +'<div class="col-lg-2"><div class="form-group"><label>Percentage <span class="text-danger">*</span></label>'
                +'<input type="text" pattern="[0-9]+(\\.[0-9]+)?" name="per'+i+'[]" class="form-control" value="100" readonly>'
                +'</div></div></div>'
            );
        } else {
            $('#getinnerdiv'+i).html('');
        }
    }

    function show_supply_indiv(in_i, e){
        e.preventDefault();
        var last_char = $('#getinnerdiv'+in_i+' .appe:last').attr('data-char');
        var charS = String.fromCharCode(last_char.charCodeAt(0) + 1);
        $('#getinnerdiv'+in_i).append(
            '<div class="col-lg-12 appe" id="myDIV'+in_i+'" data-char="'+charS+'">'
            +'<div class="col-lg-2"><div class="form-group"><label>BMS billing Name <span class="text-danger">*</span></label>'
            +'<input type="text" class="form-control" name="bms_billsupply'+in_i+'[]" autocomplete="off" value="BM'+in_i+'S'+charS+'" readonly>'
            +'</div></div>'
            +'<div class="col-lg-2"><div class="form-group"><label>Percentage <span class="text-danger">*</span></label>'
            +'<input type="text" name="per'+in_i+'[]" id="per'+in_i+'" required onkeyup="calculateSum('+in_i+')" pattern="[0-9]+(\\.[0-9]+)?" class="form-control gep'+in_i+'">'
            +'</div></div>'
            +'<div class="col-lg-1" style="margin-top:10px;">'
            +'<button class="btn btn-danger btn-xs" id="rmv_empe">X</button>'
            +'</div></div>'
        );
        $(document).on("click","#rmv_empe", function(e){
            e.preventDefault();
            $(this).parent().parent('.appe').remove();
        });
    }

    /* ---WORK  –  multiple billing toggle--- */
    function bms_mulbill_work(i, get_bmw, e){
        e.preventDefault();
        if(get_bmw === "Yes"){
            $('#getinnerdivwork'+i).html(
                '<div class="col-lg-12 appew" id="myDIVwork'+i+'" data-char="A">'
                +'<div class="col-lg-2"><div class="form-group"><label>BMS billing Name <span class="text-danger">*</span></label>'
                +'<input type="text" class="form-control" name="bms_billswork'+i+'[]" autocomplete="off" value="BM'+i+'WA" readonly>'
                +'</div></div>'
                +'<div class="col-lg-2"><div class="form-group"><label>Percentage</label>'
                +'<input type="text" pattern="[0-9]+(\\.[0-9]+)?" required class="form-control gepw'+i+'" name="perw'+i+'[]" onkeyup="calculateSumw('+i+')" autocomplete="off" value="">'
                +'</div></div>'
                +'<div class="col-lg-1" style="margin-top:10px;">'
                +'<button id="subaddrem'+i+'" class="btn btn-primary btn-xs subaddv" onclick="show_work_indiv('+i+',event)">+</button>'
                +'</div></div>'
            );
        } else if(get_bmw === "No"){
            $('#getinnerdivwork'+i).html(
                '<div class="col-lg-12 appew" id="myDIVwork'+i+'">'
                +'<div class="col-lg-2"><div class="form-group"><label>BMS billing Name <span class="text-danger">*</span></label>'
                +'<input type="text" class="form-control" name="bms_billswork'+i+'[]" autocomplete="off" value="BM'+i+'WA" readonly>'
                +'</div></div>'
                +'<div class="col-lg-2"><div class="form-group"><label>Percentage <span class="text-danger">*</span></label>'
                +'<input type="text" name="perw'+i+'[]" pattern="[0-9]+(\\.[0-9]+)?" class="form-control" value="100" readonly>'
                +'</div></div></div>'
            );
        } else {
            $('#getinnerdivwork'+i).html('');
        }
    }

    function show_work_indiv(inw_i, e){
        e.preventDefault();
        var last_char = $('#getinnerdivwork'+inw_i+' .appew:last').attr('data-char');
        var charW = String.fromCharCode(last_char.charCodeAt(0) + 1);
        $('#getinnerdivwork'+inw_i).append(
            '<div class="col-lg-12 appew" id="myDIVwork'+inw_i+'" data-char="'+charW+'">'
            +'<div class="col-lg-2"><div class="form-group"><label>BMS billing Name <span class="text-danger">*</span></label>'
            +'<input type="text" class="form-control" name="bms_billswork'+inw_i+'[]" autocomplete="off" value="BM'+inw_i+'W'+charW+'" readonly>'
            +'</div></div>'
            +'<div class="col-lg-2"><div class="form-group"><label>Percentage <span class="text-danger">*</span></label>'
            +'<input type="text" pattern="[0-9]+(\\.[0-9]+)?" name="perw'+inw_i+'[]" required autocomplete="off" value="" onkeyup="calculateSumw('+inw_i+')" class="form-control gepw'+inw_i+'">'
            +'</div></div>'
            +'<div class="col-lg-1" style="margin-top:10px;">'
            +'<button class="btn btn-danger btn-xs" id="rmv_empw">X</button>'
            +'</div></div>'
        );
        $(document).on("click","#rmv_empw", function(e){
            e.preventDefault();
            $(this).parent().parent('.appew').remove();
        });
    }

    /* -- Percentage sum validators (max 100) --*/
    function calculateSum(get_id){
        var sum = 0;
        $(".gep"+get_id).each(function(){
            var v = parseFloat($(this).val());
            if(!isNaN(v)) sum += v;
        });
        if(sum > 100){
            alert("Percentage should not be greater than 100");
            $(".gep"+get_id).val("");
        }
    }

    function calculateSumw(get_id){
        var sum = 0;
        $(".gepw"+get_id).each(function(){
            var v = parseFloat($(this).val());
            if(!isNaN(v)) sum += v;
        });
        if(sum > 100){
            alert("Percentage should not be greater than 100");
            $(".gepw"+get_id).val("");
        }
    }
</script>