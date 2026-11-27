<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php'); //-  for header 
    include_once('../../workflownotif.php');  // Workflow Notification 
    include_once('../../approvalmatrixfunction.php'); // dynamic approval
    include_once "../../erp_reports/all_activity/function.php";

    $menulink_url = 'master/additional_bms/add_bms_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con, $sessionid); //- department id
    $created_on = date('Y-m-d H:i:s');
?>
<title>Edit Additional BMS</title>
<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        
        $data = mysqli_query($con,"SELECT x.*,s.*,w.*,a.dtlmsg FROM prj_manpower_tow_rate x LEFT JOIN prj_bms_supply_mstr_rate s ON s.unique_id = x.unique_id LEFT JOIN prj_bms_work_mstr_rate w ON w.unique_id = x.unique_id LEFT JOIN prj_bms_aprrove_rate a ON a.prjm_id = x.id  WHERE x.id = '$id'");
        $fetch = mysqli_fetch_object($data);

        // Count supply rows
        $plan_add = mysqli_query($con, "SELECT x.`unique_id` as unid, y.* FROM `prj_manpower_tow_rate` x, `prj_bms_supply_mstr_rate` y WHERE x.`id` = '$id' AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
        $cntplan = mysqli_num_rows($plan_add);

        // Count work rows
        $plan_chng = mysqli_query($con, "SELECT x.`unique_id` as unid, y.* FROM `prj_manpower_tow_rate` x, `prj_bms_work_mstr_rate` y WHERE x.`id` = '$id' AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
        $cntchng = mysqli_num_rows($plan_chng);

    }
?>
<?php 
    if(isset($_POST['submitupdate'])){
        $id = $_GET['id'];
        $orgn = $_POST['org'];
        $project_id  = $_POST['pid'];
        $sproject_id = $_POST['spid'];
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request updated';
        $msg_his = $_POST['remark'];
        $random = $_POST['unq'];

        $upd_qry = mysqli_query($con,"UPDATE prj_manpower_tow_rate SET `unique_id`='$random',`org_id`='$orgn',`project_id`='$project_id',`sproject_id`='$sproject_id',`created_by`='$session_id',`approval_by`='$apprvl_by',`sec_stage_approve`='$apprv_sts',`stage_no`='$apprv_stage' WHERE `id` = '$id'");

        
        $sql_updhis = mysqli_query($con, "INSERT INTO prj_bms_aprrove_rate (`prjm_id`,`status`,`remark`,`approve_by`,`stage`,`dtlmsg`,`approve_date`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        $sql_s = mysqli_query($con, "UPDATE prj_bms_supply_mstr_rate b JOIN prj_manpower_tow_rate m ON b.unique_id = m.unique_id SET b.sec_stage_approve = '0' WHERE m.id = '$id' AND b.sec_stage_approve NOT IN ('1','6') ");

        $sql_w = mysqli_query($con,"UPDATE prj_bms_work_mstr_rate w JOIN prj_manpower_tow_rate m ON w.unique_id = m.unique_id  SET w.sec_stage_approve = '0' WHERE m.id = '$id' AND w.sec_stage_approve NOT IN ('1','6')");

        // Notification Arrays
        $supply_names = array();
        $work_names = array();

        if($upd_qry){
            $nmt = count($_POST['bms_supply']);
                for ($i=0; $i <$nmt ; $i++) {  

                    $bms_supply = $_POST['bms_supply'][$i];
                    $bms_supply_id = $_POST['bms_supply_id'][$i];
                    $bms_supply_desc = $_POST['bms_supply_desc'][$i];
                    $bms_supply_alias = $_POST['bms_supply_alias'][$i];
                    $bms_supply_ssc = $_POST['bms_supply_ssc'][$i];
                    $bms_supply_uom = $_POST['bms_supply_uom'][$i];
                    $sid = $_POST['sid'][$i];

                    if(!empty($bms_supply)){
                        $supply_names[] = $bms_supply;
                    }

                if($sid!=""){
                    mysqli_query($con , "UPDATE `prj_bms_supply_mstr_rate` SET `bms_supply`='$bms_supply', `bms_supply_desc`='$bms_supply_desc',`bms_supply_alias`='$bms_supply_alias',`bms_supply_ssc`='$bms_supply_ssc',`bms_supply_uom`='$bms_supply_uom',`created_date`='$created_on' WHERE `id`='$sid'");
                }else{
                    
                    $new_query = mysqli_query($con , "INSERT INTO `prj_bms_supply_mstr_rate`(`bms_supply`, `id`, `bms_supply_desc`, `bms_supply_alias`, `bms_supply_ssc`, `bms_supply_uom`, `unique_id`,`created_date`) VALUES ('$bms_supply' , '$bms_supply_id', '$bms_supply_desc', '$bms_supply_alias', '$bms_supply_ssc', '$bms_supply_uom', '$random','$created_on')");
                }
            }

            $nmt1 = count($_POST['bms_work']);
                for ($j=0; $j <$nmt1 ; $j++) {  

                    $bms_work = $_POST['bms_work'][$j];
                    $bms_work_id = $_POST['bms_work_id'][$j];
                    $bms_work_desc = $_POST['bms_work_desc'][$j];
                    $bms_work_alias = $_POST['bms_work_alias'][$j];
                    $bms_work_ssc = $_POST['bms_work_ssc'][$j];
                    $bms_work_uom = $_POST['bms_work_uom'][$j];
                    $wid = $_POST['wid'][$j];

                    if(!empty($bms_work)){
                        $work_names[] = $bms_work;
                    }

                if($wid!=""){
                    mysqli_query($con , "UPDATE `prj_bms_work_mstr_rate` SET `bms_work`='$bms_work', `bms_work_desc`='$bms_work_desc',`bms_work_alias`='$bms_work_alias',`bms_work_ssc`='$bms_work_ssc',`bms_work_uom`='$bms_work_uom',`created_date`='$created_on' WHERE `id`='$wid'");

                }else{
                    
                    $new_query1 = mysqli_query($con, "INSERT INTO `prj_bms_work_mstr_rate`(`bms_work`, `id`, `bms_work_desc`, `bms_work_alias`, `bms_work_ssc`, `bms_work_uom`, `unique_id`,`created_date`) VALUES ('$bms_work' , '$bms_work_id', '$bms_work_desc', '$bms_work_alias', '$bms_work_ssc', '$bms_work_uom', '$random','$created_on')");

                }
            }

            if($new_query){
                mysqli_query($con,"UPDATE `prj_manpower_tow_rate` SET  `sec_stage_approve`='0' WHERE `id`=".$id);
            }
            if($new_query1){
                mysqli_query($con,"UPDATE `prj_manpower_tow_rate` SET `sec_stage_approve`='0' WHERE `id`=".$id); 
            }
            
            $ordmsg_sql =  "UPDATE `prj_bms_aprrove_rate` SET `status`='94'  WHERE `prjm_id` =  '$id'";
            $sqlmsg = mysqli_query($con, $ordmsg_sql);

            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "Additional BMS";
            $sub_sub_module2 = "My Additional BMS List"; 
            $sts_dtls = "Update"; // put action status details
            $module_dtls = "master/additional_bms/view_additional_bms.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_bms_aprrove_rate";
            $frngky = "prjm_id";
            $main_id = "id";
            $frntbl_app = "approve_by";
            $frntbl_sts = "status";
            $frntbl_stg = "stage";
            $req_amount = '';
            $group_idcol = 'group_id';
            $group_id = '1';

            $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $project_id, $sproject_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app, $orgn,$group_idcol,$group_id);
            $approver_ids = explode(',', $employeeid);

            

            $notificationmsg = " Additional BMS- : " . $bms_supply . " and " .$bms_work. " is Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, "Additional BMS", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($upd_qry) {
            echo '<script>  alert("Additional BMS request updated successfully ");
            location.href="add_bms_req_list.php" </script>';
        } else {
            echo "<script>alert('Unsuccessful in updating Additional BMS ... retry again');
                location.href='edit_additional_bms.php?id=".$id."';
            </script>";
        }
    }
?>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center">Update Additional Billing Milestone
                    <span class="pull-right">
                        <a href="add_bms_req_list.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm()">                     
                            <div class="form-row"> 
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="org">Organisation Name :<span class="text-danger"> *</span></label>
                                        <select name="org" id="org" class="form-control"readonly>
                                            <?php
                                               $getorg = mysqli_query($con,"SELECT x.org_nm,o.id,o.organisation FROM hr_employee_service_register x JOIN mstr_emp y ON (x.ref_id = 0 AND x.emp_name = y.id) OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id) JOIN prj_organisation o ON o.id = x.org_nm WHERE y.id = '$sessionid' AND y.status = '1' LIMIT 1");
                                                while ($ftch_org = $getorg->fetch_object()) {
                                                    echo "<option value='" . $ftch_org->id . "'>" . $ftch_org->organisation. "</option>";
                                                }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errororg" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="orgmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="pid">Project Name :<span class="text-danger"> *</span></label>
                                        <select name="pid" id="pid" class="form-control"readonly>
                                            <?php
                                                $getprj = mysqli_query($con, "SELECT x.prj_id,p.id,p.pname FROM hr_employee_service_register x JOIN mstr_emp y ON (x.ref_id = 0 AND x.emp_name = y.id) OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id) JOIN prj_project p ON p.id = x.prj_id WHERE y.id = '$sessionid' AND y.status = '1' LIMIT 1");

                                                while ($ftch_prj = $getprj->fetch_object()) {
                                                    echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->pname. "</option>";
                                                }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errorprj" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="prjmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="spid">Subproject Name :<span class="text-danger"> *</span></label>
                                        <select name="spid" id="spid" class="form-control"readonly>
                                            <?php
                                                $getsprj = mysqli_query($con, "SELECT x.subprj_id,sp.id,sp.spname FROM hr_employee_service_register x JOIN mstr_emp y ON (x.ref_id = 0 AND x.emp_name = y.id) OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id) JOIN prj_subproject sp ON sp.id = x.subprj_id WHERE y.id = '$sessionid' AND y.status = '1' LIMIT 1");
                                                while ($ftch_sprj = $getsprj->fetch_object()) {
                                                    echo "<option value='" . $ftch_sprj->id . "'>" . $ftch_sprj->spname. "</option>";
                                                }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errorsprj" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="sprjmsg"></strong>
                                        </div>
                                    </div>
                                </div>  
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">  
                                    <div class="form-group"> 
                                        <label for="remark">Message : <span class="text-danger">*</span></label>
                                        <textarea id="remark" name="remark" class="form-control" placeholder="Enter Message"><?php echo $fetch->dtlmsg;?></textarea>
                                    </div>
                                    <div class="col-md-12" id="errormessage" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="addmessage"></strong>  
                                    </div>
                                </div>  
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <?php if(isset($_GET['id'])) { ?>
                                        <input type="hidden" name="unq" id="unq" value="<?php echo $fetch->unique_id; ?>">
                                    <?php } ?> 
                                </div>
                                
                            </div>
                            <div class="clearfix"></div>

                            <!-- SUPPLY FIELDSET  -->
                            <fieldset class="border rounded p-3 mb-4">
                                <legend class="w-auto px-2 fw-bold text-primary">Supply</legend>
                                <div class="bms_supply">
                                    <?php 
                                        if (isset($_GET['id'])) { 
                                            ?>
                                                <div class="row mb-3">
                                                    <div class="col-lg-1 col-md-2 col-sm-3 col-4">
                                                        <button id="addrem" class="btn btn-primary btn-xs addv ">+</button>
                                                    </div>
                                                </div>
                                            <?php 
                                        } 
                                    ?>

                                    <!-- Hidden counters -->
                                    <input type="hidden" id="conts" value="<?php echo isset($_GET['id']) ? $cntplan : 1; ?>">

                                    <?php
                                    /*  Edit mode: render existing supply rows  */
                                    if (isset($_GET['id'])) {
                                        $m = 1;
                                        for ($i = 0; $i < $cntplan; $i++) {
                                            $fetchplan = mysqli_fetch_object($plan_add);
                                            ?>
                                            <div class="row  p-3 mb-3  appendv">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                    <label class="fw-bold">BMS Name</label>
                                                    <input type="text" class="form-control" name="bms_supply[]" value="<?php echo $fetchplan->bms_supply?>" readonly>
                                                    <input type="hidden" name="bms_supply_id[]" value="<?php echo $fetchplan->id?>">
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                    <label class="fw-bold">Description</label>
                                                    <textarea name="bms_supply_desc[]" class="form-control" <?php echo ($fetchplan->sec_stage_approve == '3') ? '' : 'readonly'; ?>> <?php echo $fetchplan->bms_supply_desc?></textarea>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                    
                                                    <label class="fw-bold">Alias</label>
                                                    <input type="text" class="form-control" name="bms_supply_alias[]" value="<?php echo $fetchplan->bms_supply_alias?>"
                                                     <?php echo ($fetchplan->sec_stage_approve == '3') ? '' : 'readonly'; ?>>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                    <label class="fw-bold">HSN Code</label>
                                                    <input type="text" class="form-control" name="bms_supply_ssc[]" value="<?php echo $fetchplan->bms_supply_ssc?>"           <?php echo ($fetchplan->sec_stage_approve == '3') ? '' : 'readonly'; ?>>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                    <label class="fw-bold">UOM</label>
                                                    <input type="text" class="form-control" name="bms_supply_uom[]" value="<?php echo $fetchplan->bms_supply_uom?>"
                                                    <?php echo ($fetchplan->sec_stage_approve == '3') ? '' : 'readonly'; ?>>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                    <label class="fw-bold">Status</label><br>
                                                    <input type="hidden" name="sid[]" value="<?php echo $fetchplan->id?>">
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
                                            $m++;
                                        } 
                                    } 
                                    ?>
                                </div>
                            </fieldset>
                            <!--  WORK FIELDSET -->
                            <fieldset class="border rounded p-3 mb-4">
                                <legend class="w-auto px-2 fw-bold text-primary">Work</legend>
                                <div class="bms_work">
                                    
                                    <?php 
                                        if (isset($_GET['id'])) { 
                                            ?>
                                                <div class="row mb-3">
                                                    <div class="col-lg-1 col-md-2 col-sm-3 col-4">
                                                        <button id="addrem" class="btn btn-primary btn-xs addp ">+</button>
                                                    </div>
                                                </div>
                                            <?php 
                                        } 
                                    ?>
                                    <input type="hidden" id="contw" value="<?php echo isset($_GET['id']) ? $cntchng : 1; ?>">

                                    <?php
                                    /*  Edit mode: render existing work rows  */
                                        if (isset($_GET['id'])) {
                                            $w = 1;
                                            for ($i = 0; $i < $cntchng; $i++) {
                                                $fetchchng = mysqli_fetch_object($plan_chng);
                                                ?>
                                                <div class="row p-3 mb-3 appendp">
                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                        <label class="fw-bold">BMS Name</label>
                                                        <input type="text" class="form-control" name="bms_work[]" value="<?php echo $fetchchng->bms_work?>" readonly>
                                                        <input type="hidden" name="bms_work_id[]" value="<?php echo $fetchchng->id?>">
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                        <label class="fw-bold">Description</label>
                                                        <textarea name="bms_work_desc[]" class="form-control" <?php echo ($fetchchng->sec_stage_approve == '3') ? '' : 'readonly'; ?>> <?php echo $fetchchng->bms_work_desc?></textarea>
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                        <label class="fw-bold">Alias</label>
                                                        <input type="text" class="form-control" name="bms_work_alias[]" value="<?php echo $fetchchng->bms_work_alias?>"
                                                        <?php echo ($fetchchng->sec_stage_approve == '3') ? '' : 'readonly'; ?>>
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                        <label class="fw-bold">SAC Code</label>
                                                        <input type="text" class="form-control" name="bms_work_ssc[]" value="<?php echo $fetchchng->bms_work_ssc?>"
                                                        <?php echo ($fetchchng->sec_stage_approve == '3') ? '' : 'readonly'; ?>>
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                        <label class="fw-bold">UOM</label>
                                                        <input type="text" class="form-control" name="bms_work_uom[]" value="<?php echo $fetchchng->bms_work_uom?>"
                                                        <?php echo ($fetchchng->sec_stage_approve == '3') ? '' : 'readonly'; ?>>
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-12 mt-1">
                                                        <label class="fw-bold">Status</label><br>
                                                        <input type="hidden" name="wid[]" value="<?php echo $fetchchng->id?>">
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
                                                $w++;
                                            } 
                                        }
                                    ?>
                                </div>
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
    $(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".bms_supply"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   <?php if(isset($_GET['id'])) // Fetch query w.r.t `id` 
     {
    ?>
    var x = $("#conts").val(); //initlal text box count
    <?php
    }else{
   ?>
    var x = 1;
   <?php
    }
   ?>
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="row p-3 mb-3 appendv"><div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-3"><div class="form-group"><input type="text" class="form-control" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="BM'+x+'S" required readonly></div></div><div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-3"><div class="form-group"><textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control" placeholder="Enter Description" autocomplete="off" required></textarea></div></div><div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-3"><div class="form-group"><input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off" required></div></div><div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-3"><div class="form-group"><input type="text" class="form-control" name="bms_supply_ssc[]" id="bms_supply_ssc" placeholder="Enter HSN Code" autocomplete="off" required></div></div><div class="col-lg-1"><div class="form-group"><input type="text" class="form-control" name="bms_supply_uom[]" id="bms_supply_uom" placeholder="Enter UOM" autocomplete="off" required></div></div><div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-3"><div class="form-group"><input type="text" class="form-control" name="bms_supply_date[]" id="bms_supply_date" autocomplete="off" value="<?php echo date('d-m-Y H:i:s');?>" readonly></div></div><button id="remove_fieldv" style="margin-left:10px;" class="btn btn-danger btn-xs remove_fieldv">X</button></div>');
          
        }else{
            alert('Maximum '+max_fields+' groups are allowed.');
        }
    });
   
    $(wrapper).on("click","#remove_fieldv", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('.appendv').remove(); x--;
    });
});
    
</script>

<script>
    $(document).ready(function() {
        var max_fields      = 100; //Maximum input boxes allowed
        var wrapper         = $(".bms_work"); //Fields wrapper
        var add_button      = $(".addp"); //Add button ID
    
    <?php if(isset($_GET['id'])) // Fetch query w.r.t `id` 
        {
        ?>
        var x = $("#contw").val(); //initlal text box count
        <?php
        }else{
    ?>
        var x = 1;
    <?php  
        }
    ?> //initlal text box count
        $(add_button).click(function(e){ //on add input button click
            e.preventDefault();
            if(x < max_fields){ //max input box allowed
                x++; //text box increment
                
            $(wrapper).append('<div class="row p-3 mb-3 appendp"><div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-3"><div class="form-group"> <input type="text" class="form-control" name="bms_work[]" id="bms_work" placeholder="Enter BMS Name" autocomplete="off" value="BM'+x+'W" required readonly></div></div><div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-3"><div class="form-group"><textarea name="bms_work_desc[]" id="bms_work_desc" class="form-control" placeholder="Enter Description" autocomplete="off" required></textarea></div></div><div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-3"><div class="form-group"><input type="text" class="form-control" name="bms_work_alias[]" id="bms_work_alias" placeholder="Enter Alias" autocomplete="off" required></div></div><div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-3"><div class="form-group"><input type="text" class="form-control" name="bms_work_ssc[]" id="bms_work_ssc" placeholder="Enter SAC Code" autocomplete="off" required></div></div><div class="col-lg-1"><div class="form-group"><input type="text" class="form-control" name="bms_work_uom[]" id="bms_work_uom" placeholder="Enter UOM" autocomplete="off" required></div></div><div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-3"><div class="form-group"><input type="text" class="form-control" name="bms_work_date[]" id="bms_work_date" autocomplete="off" value="<?php echo date('d-m-Y H:i:s');?>" readonly></div></div><button style="margin-left:10px;" id="remove_fieldp" class="btn btn-danger btn-xs remove_fieldp">X</button></div>');
            
            }else{
                alert('Maximum '+max_fields+' groups are allowed.');
            }
        });
    
        $(wrapper).on("click","#remove_fieldp", function(e){ //user click on remove text
            e.preventDefault(); 
            $(this).parent('.appendp').remove(); x--;
        });
    });
    
</script>
