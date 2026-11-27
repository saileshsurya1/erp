<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php'); //-  for header 
    include_once('../../workflownotif.php');  // Workflow Notification 
    include_once('../../approvalmatrixfunction.php'); // dynamic approval
    include_once "../../erp_reports/all_activity/function.php";

    $menulink_url = 'master/additional_subbms/add_subbms_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con, $sessionid); //- department id
    $created_on = date('Y-m-d H:i:s');



    if(isset($_GET['supply_id'])){
        $bm_id = $_GET['supply_id'];
        $bms = mysqli_query($con,"SELECT * FROM `prj_bms_supply_mstr_rate` WHERE `id` = $bm_id");
        $ftch_bm = mysqli_fetch_object($bms);
        $get_res = $ftch_bm->bms_supply;

    }if(isset($_GET['work_id'])){
        $bm_id = $_GET['work_id'];
        $bms = mysqli_query($con,"SELECT * FROM `prj_bms_work_mstr_rate` WHERE `id` = $bm_id");
        $ftch_bm = mysqli_fetch_object($bms);
        $get_res = $ftch_bm->bms_work;
    }
        
    if(isset($_GET['edit_supply_id'])){
        $bm_id = $_GET['edit_supply_id'];
        $bms = mysqli_query($con,"SELECT * FROM `prj_bms_supply_mstr_rate` WHERE `id` = $bm_id");
        $ftch_bm = mysqli_fetch_object($bms);
        $get_res = $ftch_bm->bms_supply;
    }if(isset($_GET['edit_work_id'])){
        $bm_id = $_GET['edit_work_id'];
        $bms = mysqli_query($con,"SELECT * FROM `prj_bms_work_mstr_rate` WHERE `id` = $bm_id");
        $ftch_bm = mysqli_fetch_object($bms);
        $get_res = $ftch_bm->bms_work;
    }
    
?>
<title> Add Sub Billing Milestone</title>
<?php
// Fetch query w.r.t ``id`
    if(isset($_GET['id'])) {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT x.*,s.dtlmsg,o.organisation FROM `prj_manpower_tow_rate` x  LEFT JOIN prj_subbms_aprrove_rate s ON s.prjm_id = x.id LEFT JOIN prj_organisation o ON o.id = x.org_id  WHERE x.`id`=".$id);
        $rows = mysqli_fetch_object($fetch);
        
    }
?>
<?php
    if (isset($_POST['submit'])) {
        $org_id = $_POST['org_id'];
        $project_id  = $_POST['project_id'];
        $sproject_id  = $_POST['spid'];
        $type = $_POST['bms_type'];
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request Raised';
        $msg_his = mysqli_real_escape_string($con, $_POST['remark']);
        $random      = rand(100000, 999999);

        if(isset($_GET['supply_id'])){
            $main_bms_id = $_GET['supply_id'];
        }else{
            $main_bms_id = $_GET['work_id'];
        }


        $nmt = count($_POST['sub_bms']);

        for ($i=0; $i <$nmt ; $i++) {  

            $sub_bms = mysqli_real_escape_string($con,$_POST['sub_bms'][$i]);
            $sub_bms_alias = mysqli_real_escape_string($con,$_POST['sub_bms_alias'][$i]);
            $code = mysqli_real_escape_string($con,$_POST['code'][$i]);
            $uom = mysqli_real_escape_string($con,$_POST['uom'][$i]);

            $new_query = "INSERT INTO `prj_sub_bms_rate` (`sub_bms`, `alias_name`, `code`, `uom`, `bms_type`, `main_bms_id`, `project_id`, `sproject_id`, `unique_id`, `created_on`,sec_stage_approve) VALUES ('$sub_bms', '$sub_bms_alias', '$code', '$uom', '$type', '$main_bms_id', '$project_id', '$sproject_id', '$random', '$created_on','$apprv_sts')";

            $new_sql = mysqli_query($con, $new_query);
        }
        $sql_his = mysqli_query($con, "INSERT INTO prj_subbms_aprrove_rate(`prjm_id`,`project_id`,`sproject_id`,`status`,`remark`,`approve_by`,`stage`,`dtlmsg`,`approve_date`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$id','$project_id','$sproject_id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        mysqli_query($con,"UPDATE `prj_manpower_tow_rate` SET `sub_sec_stage_approve`='0',sub_stage_no = '0', sub_approval_by = '0' WHERE project_id = '$project_id' AND  sproject_id ='$sproject_id' AND org_id = '$org_id'");

        $module ="Master Data";
        $sub_module = "Project"; 
        $sub_sub_module = "Additional Sub BMS";
        $sub_sub_module2 = "My Additional Sub BMS List"; 
        $sts_dtls = "Raised"; // put action status details
        $module_dtls = "master/additional_subbms/add_subbms_aprvl_list.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        //---- Notification ------
        $get_tbl = "prj_subbms_aprrove_rate";
        $frngky = "prjm_id";
        $main_id = "id";
        $frntbl_app = "approve_by";
        $frntbl_sts = "status";
        $frntbl_stg = "stage";
        $req_amount = '';
        $group_idcol = 'group_id';
        $group_id = '1';

        // $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $project_id);
        // $efq = mysqli_fetch_object($eq);
        // $prj_name = $efq->pname;

        $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $project_id, $sproject_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app, $org_id,$group_idcol,$group_id);
        $approver_ids = explode(',', $employeeid);

        $notificationmsg = " Additional SubBMS Add Under The BMS- : " . $sub_bms . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

        foreach ($approver_ids as $approver_id) {
            saveNotice($con, "$id", "Additional Sub BMS", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
        }
        if ($new_query) {
            
            echo '<script>  alert("Additional Sub BMS request submitted successfully ");
            location.href="view_additional_subbms.php?id='.$id.'" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in creating  SubBMS ...retry again");
            location.href="add_adtnl_subbms.php?supply_id='.$bm_id.'&id='.$id.'" </script>';
        }

    }
?>
<?php
    if (isset($_POST['submitupdate'])) {
        if(isset($_GET['edit_supply_id'])){
            $ed = $_GET['edit_supply_id'];
            $tp = 'Supply';
        }if(isset($_GET['edit_work_id'])){
            $ed = $_GET['edit_work_id'];
            $tp = 'Work';
        }

        $org_id = $_POST['org_id'];
        $project_id  = $_POST['project_id'];
        $sproject_id  = $_POST['spid'];
        $type = $_POST['bms_type'];
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request Update';
        $msg_his = mysqli_real_escape_string($con, $_POST['remark']);
        $random      = rand(100000, 999999);

        if(isset($_GET['edit_supply_id'])){
            $main_bms_id = $_GET['edit_supply_id'];
        }else{
            $main_bms_id = $_GET['edit_work_id'];
        }


        $nmt = count($_POST['sub_bms']);
        for ($i=0; $i <$nmt ; $i++) {  

            $sub_bms = mysqli_real_escape_string($con,$_POST['sub_bms'][$i]);
            $sub_bms_alias = mysqli_real_escape_string($con,$_POST['sub_bms_alias'][$i]);
            $code = mysqli_real_escape_string($con,$_POST['code'][$i]);
            $uom = mysqli_real_escape_string($con,$_POST['uom'][$i]);
            $sub_bms_id = mysqli_real_escape_string($con,$_POST['sub_bms_id'][$i]);
            $uid = mysqli_real_escape_string($con,$_POST['uid'][$i]);

            if($uid!=""){
                $new_sql =  mysqli_query($con , "UPDATE `prj_sub_bms_rate` SET `sub_bms`='$sub_bms', `alias_name`='$sub_bms_alias',`code`='$code',`uom`='$uom',`bms_type`='$type',`main_bms_id`='$main_bms_id',`project_id`='$project_id',`sproject_id`='$sproject_id',`created_on`='$created_on' WHERE `id`='$uid'");
            }else{
                $new_query = "INSERT INTO `prj_sub_bms_rate` (`sub_bms`, `alias_name`, `code`, `uom`, `bms_type`, `main_bms_id`, `project_id`, `sproject_id`, `unique_id`, `created_on`,`sec_stage_approve`) VALUES ('$sub_bms', '$sub_bms_alias' , '$code', '$uom', '$type', '$main_bms_id', '$project_id', '$sproject_id', '$random', '$created_on','$apprv_sts')";

                $new_sql = mysqli_query($con, $new_query);
            }
        
        }
        $sql_updhis = mysqli_query($con, "INSERT INTO prj_subbms_aprrove_rate(`prjm_id`,`project_id`,`sproject_id`,`status`,`remark`,`approve_by`,`stage`,`dtlmsg`,`approve_date`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$id','$project_id','$sproject_id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        $sql_s = mysqli_query($con, "UPDATE prj_sub_bms_rate b JOIN prj_manpower_tow_rate m ON b.sproject_id = m.sproject_id SET b.sec_stage_approve = '0' WHERE m.id = '$id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Supply'");

        $sql_w = mysqli_query($con, "UPDATE prj_sub_bms_rate b JOIN prj_manpower_tow_rate m ON b.sproject_id = m.sproject_id SET b.sec_stage_approve = '0' WHERE m.id = '$id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Work'");

        mysqli_query($con,"UPDATE `prj_manpower_tow_rate` SET `sub_sec_stage_approve`='0',sub_stage_no = '0', sub_approval_by = '0' WHERE project_id = '$project_id' AND  sproject_id ='$sproject_id' AND org_id = '$org_id'");

        //- for approval statust change---
        $ordmsg_sql =  "UPDATE `prj_subbms_aprrove_rate` SET `status`='94'  WHERE `prjm_id` =  '$id'";
        $sqlmsg = mysqli_query($con, $ordmsg_sql);

        $module ="Master Data";
        $sub_module = "Project"; 
        $sub_sub_module = "Additional Sub BMS";
        $sub_sub_module2 = "My Additional Sub BMS List"; 
        $sts_dtls = "Update"; // put action status details
        $module_dtls = "master/additional_subbms/add_subbms_aprvl_list.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        //---- Notification ------
        $get_tbl = "prj_subbms_aprrove_rate";
        $frngky = "prjm_id";
        $main_id = "id";
        $frntbl_app = "approve_by";
        $frntbl_sts = "status";
        $frntbl_stg = "stage";
        $req_amount = '';
        $group_idcol = 'group_id';
        $group_id = '1';

        // $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $project_id);
        // $efq = mysqli_fetch_object($eq);
        // $prj_name = $efq->pname;

        $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $project_id, $sproject_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app, $org_id,$group_idcol,$group_id);
        $approver_ids = explode(',', $employeeid);

        $notificationmsg = " Additional Sub BMS Add Under The BMS- : " . $sub_bms . " is UPdated By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

        foreach ($approver_ids as $approver_id) {
            saveNotice($con, "$id", "Sub BMS", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
        }
        if ($new_sql) {
            
            echo '<script>  alert("Additional Sub BMS request Updated successfully ");
            location.href="view_additional_subbms.php?id='.$id.'" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in Updating  SubBMS ...retry again");
            location.href="add_adtnl_subbms.php?supply_id='.$bm_id.'&id='.$id.'" </script>';
        }
    }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center">Additional SubBMS
                    <span class="pull-right">
                        <a href="javascript: history.go(-1)"><i class="fa-lg fa-duotone fa-square-left "></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm()">                     
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="org">Organisation : <span class="text-danger">*</span></label>
                                    <input type="text" id="org" name="org" class="form-control" placeholder="Organisation Name" value="<?php echo $rows->organisation ?>" readonly>
                                    <input type="hidden" id="org_id" name="org_id" value="<?php echo $rows->org_id ?>">
                                    <div class="col-md-12" id="errororg" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="orgmsg"></strong>
                                    </div>
                                </div>
                                
                            </div>  
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="project_name">Project Name : <span class="text-danger">*</span></label>
                                    <?php
                                        if(isset($_GET['supply_id'])){
                                            $pi = $_GET['supply_id'];
                                            $pid = mysqli_query($con,"SELECT y.`project_id`,z.`pname` FROM `prj_bms_supply_mstr_rate` x LEFT JOIN `prj_manpower_tow_rate` y ON  x.`unique_id` = y.`unique_id` LEFT JOIN `prj_project` z ON  y.`project_id` = z.`id` WHERE x.`id` = $pi ");
                                            $ftchpr = mysqli_fetch_object($pid);
                                        } if(isset($_GET['work_id'])){
                                            $pi = $_GET['work_id'];
                                            $pid = mysqli_query($con,"SELECT y.`project_id`,z.`pname` FROM `prj_bms_work_mstr_rate` x LEFT JOIN `prj_manpower_tow_rate` y ON x.`unique_id` = y.`unique_id` LEFT JOIN `prj_project` z ON y.`project_id` = z.`id` WHERE x.`id` = $pi");
                                            $ftchpr = mysqli_fetch_object($pid);    
                                        } if(isset($_GET['edit_supply_id'])){
                                            $pi = $_GET['edit_supply_id'];
                                            $pid = mysqli_query($con,"SELECT y.`project_id`,z.`pname` FROM `prj_bms_supply_mstr_rate` x LEFT JOIN `prj_manpower_tow_rate` y ON  x.`unique_id` = y.`unique_id` LEFT JOIN `prj_project` z ON  y.`project_id` = z.`id` WHERE x.`id` = $pi");
                                            $ftchpr = mysqli_fetch_object($pid);
                                        }if(isset($_GET['edit_work_id'])){
                                            $pi = $_GET['edit_work_id'];
                                            $pid = mysqli_query($con,"SELECT y.`project_id`,z.`pname` FROM `prj_bms_work_mstr_rate` x LEFT JOIN `prj_manpower_tow_rate` y ON x.`unique_id` = y.`unique_id` LEFT JOIN `prj_project` z ON y.`project_id` = z.`id` WHERE x.`id` = $pi");
                                            $ftchpr = mysqli_fetch_object($pid);
                                        }
                                    ?>
                                    <input type="text" name="project_name" id="project_name" class="form-control" value="<?php echo $ftchpr->pname; ?>" readonly>
                                    <input type="hidden" name="project_id" id="project_id" class="form-control" value="<?php echo $ftchpr->project_id; ?>" readonly>
                                </div>
                                <div class="col-md-12" id="errorp" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="pmsg"></strong> 
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <?php
                                        if(isset($_GET['supply_id'])){
                                            $pi = $_GET['supply_id'];
                                            $subqry = mysqli_query($con,"SELECT y.`project_id`, y.`sproject_id` ,z.`pname` FROM `prj_bms_supply_mstr_rate` x LEFT JOIN `prj_manpower_tow_rate` y ON x.`unique_id` = y.`unique_id` LEFT JOIN `prj_project` z ON y.`project_id` = z.`id` WHERE x.`id` = $pi");
                                            $ftchsb = mysqli_fetch_object($subqry);
                                        } if(isset($_GET['work_id'])){
                                            $pi = $_GET['work_id'];
                                            $subqry = mysqli_query($con,"SELECT y.`project_id`, y.`sproject_id` ,z.`pname` FROM `prj_bms_work_mstr_rate` x LEFT JOIN  `prj_manpower_tow_rate` y ON x.`unique_id` = y.`unique_id` LEFT JOIN `prj_project` z ON y.`project_id` = z.`id` WHERE x.`id` = $pi");
                                            $ftchsb = mysqli_fetch_object($subqry);    
                                        } if(isset($_GET['edit_supply_id'])){
                                            $pi = $_GET['edit_supply_id'];
                                            $subqry = mysqli_query($con,"SELECT y.`project_id`, y.`sproject_id` ,z.`pname` FROM `prj_bms_supply_mstr_rate` x LEFT JOIN `prj_manpower_tow_rate` y ON x.`unique_id` = y.`unique_id` LEFT JOIN `prj_project` z ON y.`project_id` = z.`id` WHERE x.`id` = $pi");
                                            $ftchsb = mysqli_fetch_object($subqry);
                                        }if(isset($_GET['edit_work_id'])){
                                            $pi = $_GET['edit_work_id'];
                                            $subqry = mysqli_query($con,"SELECT y.`project_id`, y.`sproject_id` ,z.`pname` FROM `prj_bms_work_mstr_rate` x LEFT JOIN  `prj_manpower_tow_rate` y ON x.`unique_id` = y.`unique_id` LEFT JOIN `prj_project` z ON y.`project_id` = z.`id` WHERE x.`id` = $pi");
                                            $ftchsb = mysqli_fetch_object($subqry);
                                        }
                                    ?>
                                    <label for="spid">Sproject Name : <span class="text-danger">*</span></label>
                                    
                                    <select name="spid" id="spid" class="form-control select2" disabled>
                                        <option value="">Select Subproject</option>

                                        <?php
                                            if(isset($ftchsb->project_id))
                                            {
                                                $sql = "SELECT * FROM `prj_subproject` WHERE `pid` = '$ftchsb->project_id'";
                                                $res = mysqli_query($con, $sql);

                                                while($row = mysqli_fetch_object($res))
                                                {
                                                    $selected = ($row->id == $ftchsb->sproject_id) ? "selected" : "";

                                                    echo "<option value='".$row->id."' ".$selected.">".$row->spname."</option>";
                                                }
                                            }
                                        ?>
                                    </select>
                                    <input type="hidden" name="spid" value="<?php echo $ftchsb->sproject_id; ?>">
                                </div>
                                <div class="col-md-12" id="errorsp" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="spmsg"></strong> 
                                </div>
                            </div> 
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">  
                                <div class="form-group"> 
                                    <label for="remark">Message : <span class="text-danger">*</span></label>
                                    <textarea id="remark" name="remark" class="form-control" placeholder="Enter Message" ><?php echo $rows->dtlmsg;?></textarea>
                                    <div class="col-md-12" id="errormessage" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="addmessage"></strong>  
                                    </div>
                                </div>
                                
                            </div>

                            <div class="clearfix"></div>

                            <fieldset style="margin-top: 20px;">
                                <!-- <legend><h5><b>Sub Billing Milestone</b></h5></legend> -->
                                
                                    <?php if(!isset($_GET['edit_supply_id']) && !isset($_GET['edit_work_id'])){ ?>
                                    <div class="col-lg-12">
                                        <div class="col-lg-3">              
                                            <div class="form-group">
                                                <label for="bms_supply">Main BMS <span class="text-danger">*</span></label>
                                                <?php
                                                    if(isset($_GET['supply_id'])){
                                                        $bm_id = $_GET['supply_id'];
                                                        $bms = mysqli_query($con,"SELECT * FROM `prj_bms_supply_mstr_rate` WHERE `id` = $bm_id");
                                                        $ftch_bm = mysqli_fetch_object($bms);
                                                    }else{
                                                        $bm_id = $_GET['work_id'];
                                                        $bms = mysqli_query($con,"SELECT * FROM `prj_bms_work_mstr_rate` WHERE `id` = $bm_id");
                                                        $ftch_bm = mysqli_fetch_object($bms);
                                                    }
                                                ?>
                                                <input type="text" class="form-control" name="bms_supply" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>" readonly>

                                                <input type="hidden" class="form-control" name="bms_supply_id" id="bms_supply_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['supply_id'])){ echo $ftch_bm->id; }else{echo $ftch_bm->id;} ?>" readonly>

                                                <input type="hidden" class="form-control" name="bms_type" id="bms_type" autocomplete="off" value="<?php if(isset($_GET['supply_id'])){ echo "Supply"; }else{echo "Work";} ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="bms_supply">
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_desc">Sub BMS <span class="text-danger">*</span></label>
                                                    <input type="text" name="sub_bms[]" id="sub_bms" class="form-control" placeholder="Enter Sub BMS" value="<?php if(isset($_GET['supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>1" readonly>

                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="bms_desc">Alias <span class="text-danger">*</span></label>
                                                    <input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="code">Code <span class="text-danger">*</span></label>
                                                    <input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <div class="form-group">
                                                    <label for="uom">UOM <span class="text-danger">*</span></label>
                                                    <input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-1" style="margin-top: 8px;">
                                                <div class="form-group"><br>
                                                    <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                                </div><br>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>

                                    <?php if(isset($_GET['edit_supply_id'])){ ?>
                                    <div class="col-lg-12">
                                        <div class="col-lg-3">              
                                            <div class="form-group">
                                                <label for="bms_supply">Main BMS <span class="text-danger">*</span></label>
                                                <?php
                                                    if(isset($_GET['edit_supply_id'])){
                                                        $bm_id = $_GET['edit_supply_id'];
                                                        $bms = mysqli_query($con,"SELECT * FROM `prj_bms_supply_mstr_rate` WHERE `id` = $bm_id");
                                                        $ftch_bm = mysqli_fetch_object($bms);
                                                    }else{
                                                        $bm_id = $_GET['edit_work_id'];
                                                        $bms = mysqli_query($con,"SELECT * FROM `prj_bms_work_mstr_rate` WHERE `id` = $bm_id");
                                                        $ftch_bm = mysqli_fetch_object($bms);
                                                    }
                                                ?>
                                                <input type="text" class="form-control" name="bms_supply" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>" readonly>

                                                <input type="hidden" class="form-control" name="bms_supply_id" id="bms_supply_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->id; }else{echo $ftch_bm->id;} ?>" readonly>

                                                <input type="hidden" class="form-control" name="bms_type" id="bms_type" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo "Supply"; }else{echo "Work";} ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="bms_supply">
                                            <?php if(!isset($_GET['edit_supply_id'])){ ?>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_desc">Sub BMS <span class="text-danger">*</span></label>
                                                    <input type="text" name="sub_bms[]" id="sub_bms" class="form-control"  value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>1" placeholder="Enter Sub BMS" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="bms_desc">Alias <span class="text-danger">*</span></label>
                                                    <input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias">
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="code">Code <span class="text-danger">*</span></label>
                                                    <input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code">
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="uom">UOM <span class="text-danger">*</span></label>
                                                    <input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM">
                                                </div>
                                            </div>
                                            <div class="col-lg-1" style="margin-top: 8px;">
                                                <div class="form-group"><br>
                                                    <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                                </div><br>
                                            </div>
                                            <?php } ?>

                                            <?php if(isset($_GET['edit_supply_id'])){ ?>

                                                <div class="col-lg-3" style="margin-top: 8px;">
                                                    <div class="form-group"><br>
                                                        <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                                    </div><br>
                                                </div>

                                                <?php
                                                    $uni_id = $_GET['edit_supply_id'];
                                                    $plan_add = mysqli_query($con, "SELECT * FROM `prj_sub_bms_rate` WHERE `main_bms_id` = $uni_id AND bms_type = 'Supply'");
                                                    $n = 1;
                                                    $cntplan = mysqli_num_rows($plan_add);
                                                    }
                                                    ?>
                                            <input type="hidden" id="contw" value="<?=$cntplan;?>">
                                            <?php
                                                    if (isset($_GET['edit_supply_id'])){for ($j=0; $j<$cntplan; $j++) {
                                                        $fetchplan = mysqli_fetch_object($plan_add); 
                                                    

                                                ?>
                                                
                                                <input type="hidden" name="uid[]" value="<?=$fetchplan->id?>">
                                            
                                                <div class="col-lg-12 appendv">
                                                    <div class="col-lg-2">
                                                        <div class="form-group">
                                                            <label for="bms_desc">Sub BMS <span class="text-danger">*</span></label>
                                                            <input type="text" name="sub_bms[]" id="sub_bms" class="form-control" placeholder="Enter Sub BMS" value="<?php echo $fetchplan->sub_bms; ?>" readonly>
                                                            <input type="hidden" name="sub_bms_id[]" id="sub_bms_id" class="form-control" placeholder="Enter Sub BMS" value="<?php echo $fetchplan->id; ?>1">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="form-group">
                                                            <label for="bms_desc">Alias <span class="text-danger">*</span></label>
                                                            <input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias" value="<?php echo $fetchplan->alias_name; ?>"<?php  if($fetchplan->sec_stage_approve == '3'){?> <?php }else{?> readonly <?php }?> >
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="form-group">
                                                            <label for="code">Code <span class="text-danger">*</span></label>
                                                            <input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code" value="<?php echo $fetchplan->code; ?>"<?php  if($fetchplan->sec_stage_approve == '3'){?> <?php }else{?> readonly <?php }?> >
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="uom">UOM <span class="text-danger">*</span></label>
                                                            <input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM" value="<?php echo $fetchplan->uom; ?>"<?php  if($fetchplan->sec_stage_approve == '3'){?> <?php }else{?> readonly <?php }?> >
                                                        </div>
                                                    </div>
                                                    <?php if($n>1) { ?>
                                                        
                                                    <?php } ?>
                                                </div>
                                            <?php $n++; } ?>
                                        </div>
                                    </div>
                                    <?php } } ?>

                                    <?php if(isset($_GET['edit_work_id'])){ ?>
                                    <div class="col-lg-12">
                                        <div class="col-lg-3">              
                                            <div class="form-group">
                                                <label for="bms_supply">Main BMS <span class="text-danger">*</span></label>
                                                <?php
                                                    if(isset($_GET['edit_supply_id'])){
                                                        $bm_id = $_GET['edit_supply_id'];
                                                        $bms = mysqli_query($con,"SELECT * FROM `prj_bms_supply_mstr_rate` WHERE `id` = $bm_id");
                                                        $ftch_bm = mysqli_fetch_object($bms);
                                                    }else{
                                                        $bm_id = $_GET['edit_work_id'];
                                                        $bms = mysqli_query($con,"SELECT * FROM `prj_bms_work_mstr_rate` WHERE `id` = $bm_id");
                                                        $ftch_bm = mysqli_fetch_object($bms);
                                                    }
                                                ?>
                                                <input type="text" class="form-control" name="bms_supply" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>" readonly>

                                                <input type="hidden" class="form-control" name="bms_supply_id" id="bms_supply_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->id; }else{echo $ftch_bm->id;} ?>" readonly>

                                                <input type="hidden" class="form-control" name="bms_type" id="bms_type" autocomplete="off" value="<?php if(isset($_GET['edit_supply_id'])){ echo "Supply"; }else{echo "Work";} ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="bms_supply">
                                            <?php if(!isset($_GET['edit_work_id'])){ ?>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_desc">Sub BMS <span class="text-danger">*</span></label>
                                                    <input type="text" name="sub_bms[]" id="sub_bms" class="form-control" placeholder="Enter Sub BMS"  value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>1" readonly >
                                                    <input type="hidden" name="sub_bms[]" id="sub_bmss" class="form-control" placeholder="Enter Sub BMS"  value="<?php if(isset($_GET['edit_supply_id'])){ echo $ftch_bm->bms_supply; }else{echo $ftch_bm->bms_work;} ?>1" readonly >
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="bms_desc">Alias <span class="text-danger">*</span></label>
                                                    <input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias">
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="code">Code <span class="text-danger">*</span></label>
                                                    <input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code">
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <div class="form-group">
                                                    <label for="uom">UOM <span class="text-danger">*</span></label>
                                                    <input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM">
                                                </div>
                                            </div>
                                            <div class="col-lg-1" style="margin-top: 8px;">
                                                <div class="form-group"><br>
                                                    <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                                </div><br>
                                            </div>
                                            <?php } ?>

                                            <?php if(isset($_GET['edit_work_id'])){ ?>

                                                <div class="col-lg-3" style="margin-top: 8px;">
                                                    <div class="form-group"><br>
                                                        <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                                    </div><br>
                                                </div>

                                                <?php
                                                    $uni_id = $_GET['edit_work_id'];
                                                    $plan_add = mysqli_query($con, "SELECT * FROM `prj_sub_bms_rate` WHERE `main_bms_id` = $uni_id AND bms_type = 'Work'");
                                                    $n = 1;
                                                    $cntplan = mysqli_num_rows($plan_add);
                                                    }
                                                    ?>
                                            <input type="hidden" id="contw" value="<?=$cntplan;?>">
                                            <?php

                                                    if (isset($_GET['edit_work_id'])){for ($j=0; $j<$cntplan; $j++) {
                                                        $fetchplan = mysqli_fetch_object($plan_add);
                                                ?>

                                                <input type="hidden" name="uid[]" value="<?=$fetchplan->id?>">


                                                <div class="col-lg-12 appendv">
                                                    <div class="col-lg-2">
                                                        <div class="form-group">
                                                            <label for="bms_desc">Sub BMS <span class="text-danger">*</span></label>
                                                            <input type="text" name="sub_bms[]" id="sub_bms" class="form-control" placeholder="Enter Sub BMS" value="<?php echo $fetchplan->sub_bms; ?>" readonly>
                                                            <input type="hidden" name="sub_bms_id[]" id="sub_bms_id" class="form-control" placeholder="Enter Sub BMS" value="<?php echo $fetchplan->id?>1" >
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="form-group">
                                                            <label for="bms_desc">Alias <span class="text-danger">*</span></label>
                                                            <input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias" value="<?php echo $fetchplan->alias_name; ?>" <?php  if($fetchplan->sec_stage_approve == '3'){?> <?php }else{?> readonly <?php }?> >
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="form-group">
                                                            <label for="code">Code <span class="text-danger">*</span></label>
                                                            <input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code" value="<?php echo $fetchplan->code; ?>" <?php  if($fetchplan->sec_stage_approve == '3'){?> <?php }else{?> readonly <?php }?> >
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="uom">UOM <span class="text-danger">*</span></label>
                                                            <input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM" value="<?php echo $fetchplan->uom; ?>" <?php  if($fetchplan->sec_stage_approve == '3'){?> <?php }else{?> readonly <?php }?> >
                                                        </div>
                                                    </div>
                                                    <?php if($n>1) { ?>
                                                        
                                                    <?php } ?>
                                                </div>
                                            <?php $n++; } ?>
                                        </div>
                                    </div>
                                    <?php } } ?>
                                
                            </fieldset>
                            
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="form-group">
                                    <?php if(isset($_GET['edit_supply_id']) || isset($_GET['supply_id'])){ ?>
                                        <input type="submit" name="<?php if(isset($_GET['edit_supply_id'])) { echo "submitupdate"; } else { echo "submit" ;} ?>" id="submit" value="<?php if(isset($_GET['edit_supply_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
                                    <?php } ?>
                                    <?php if(isset($_GET['edit_work_id']) || isset($_GET['work_id'])){ ?>
                                        <input type="submit" name="<?php if(isset($_GET['edit_work_id'])) { echo "submitupdate"; } else { echo "submit" ;} ?>" id="submit" value="<?php if(isset($_GET['edit_work_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
                                    <?php } ?>
                                </div>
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
    // Form Validation
    $(document).ready(function(){
    	
        $("#submit").click(function(){
            
            var sub_bms = $("#sub_bms").val();
            // Checking for Blank Fields.

            if(sub_bms ==''){
                $('#sub_bms').css("border","2px solid #ec1313");
                alert("Enter Sub BMS");
                $('#sub_bms').focus();
                return false;
            }
            else {
                return true;
            }

        });
    });

</script>

<script>
    $(document).ready(function() {
        var max_fields      = 100; //Maximum input boxes allowed
        var wrapper         = $(".bms_supply"); //Fields wrapper
        var add_button      = $(".addv"); 

        var subbms          = "<?php  echo substr("$get_res",0,4);   ?>"; //Add button ID
    <?php if((isset($_GET['edit_supply_id'])) || (isset($_GET['edit_work_id']))) // Fetch query w.r.t `id` 
        {
        ?>
        var x = $("#contw").val(); //initlal text box count
        <?php
        }else{
    ?>
        var x = 1;
    <?php  
        }
    ?> 
    //initlal text box count
        $(add_button).click(function(e){ //on add input button click
            e.preventDefault();
            if(x < max_fields){

                //max input box allowed
                x++; //text box increment
                
            $(wrapper).append('<div class="col-lg-12 appendv"><?php if(isset($_GET['edit_supply_id']) || isset($_GET['edit_work_id'])) {?><?php } else {?><div class="col-lg-3"></div><?php }?><div class="col-lg-2"><div class="form-group"><input type="text" name="sub_bms[]" id="sub_bms" class="form-control" placeholder="Enter Sub BMS" value="'+subbms+''+x +'" required readonly></div></div><div class="col-lg-3"><div class="form-group"><input type="text" name="sub_bms_alias[]" id="sub_bms_alias" class="form-control" placeholder="Enter Alias" required></div></div><div class="col-lg-2"><div class="form-group"><input type="number" name="code[]" id="code" class="form-control" placeholder="Enter Code" required></div></div><div class="col-lg-1"><div class="form-group"><input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM" required></div></div><button id="remove_fieldv" class="btn btn-danger btn-xs remove_fieldv">X</button></div>');
            
            }else{
                alert('Maximum '+max_fields+' groups are allowed.');
            }
            $("#countw").val(x);
        });
    
        $(wrapper).on("click","#remove_fieldv", function(e){ //user click on remove text
            e.preventDefault(); 
            $(this).parent('.appendv').remove(); x--;
            $("#countw").val(x);
        });
    });
</script>
<script>
    $(document).ready(function(){
        $("#submit").click(function(){  
            var organisation = $("#org").val(); 
            var remark = $("#remark").val();

            if (organisation == '') {
                $("#orgmsg").html("! Organisation is required");
                $("#errororg").show().delay(6000).fadeOut();
                $('#org').css("border", "2px solid #ec1313").focus();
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