<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php'); //-  for header 
    include_once('../../workflownotif.php');  // Workflow Notification 
    include_once('../../approvalmatrixfunction.php'); // dynamic approval
    include_once "../../erp_reports/all_activity/function.php";

    $menulink_url = 'master/manage_material/mtrl_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con, $sessionid); //- department id
    $created_on = date('Y-m-d H:i:s');
?>
<title>Add Material</title>
<style>
   
    .readonly {
        pointer-events: none;
        background-color: #e9ecef;
    }

    /* ── Material Name Autocomplete ── */
    .mat-suggestion-item {
        padding: 8px 12px;
        cursor: pointer;
        font-size: 13px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .mat-suggestion-item:last-child { border-bottom: none; }
    .mat-suggestion-item:hover,
    .mat-suggestion-item.active { background-color: #e8f4fd; }

    .mat-suggestion-item .mat-name { font-weight: 600; color: #333; }
    .mat-suggestion-item .mat-meta { font-size: 11px; color: #888; }
    .mat-suggestion-item mark {
        background: #fff3cd;
        padding: 0;
        font-weight: 700;
        color: #d63031;
    }

    .mat-no-result {
        padding: 10px 12px;
        color: #555;
        font-size: 13px;
    }
    .mat-no-result span {
        color: #28a745;
        font-weight: 600;
        cursor: pointer;
        text-decoration: underline;
    }
    .mat-searching {
        padding: 10px 12px;
        color: #888;
        font-size: 12px;
        font-style: italic;
    }
</style>
<?php
   if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    $data = mysqli_query($con,"SELECT x.*,d.dept_name,m.fullname,h.position,h.employee_id FROM prj_material x LEFT JOIN hr_department d ON x.dept_id = d.id LEFT JOIN mstr_emp m ON m.id = x.ra_id LEFT JOIN hr_employee_service_register h ON h.emp_name = x.emp_id  WHERE x.id = '$id'");
    $fetch = mysqli_fetch_object($data);
    
}
?>
<?php
    if(isset($_POST['submit'])){
        $org_id = mysqli_real_escape_string($con, $_POST['org']);
        $prj_id = mysqli_real_escape_string($con, $_POST['pid']);
        $sprj_id = mysqli_real_escape_string($con, $_POST['spid']);
        $mtrl_nm = mysqli_real_escape_string($con, trim($_POST['mtrl']));
        $hsn_cd = mysqli_real_escape_string($con, trim($_POST['hsn']));
        $lpprice = mysqli_real_escape_string($con, $_POST['lpp']);
        $lpdate = mysqli_real_escape_string($con, $_POST['lpd']);
        $uom = mysqli_real_escape_string($con, $_POST['uom']);
        $lpvndor = mysqli_real_escape_string($con, trim($_POST['lpv']));
        $emp_nm = mysqli_real_escape_string($con, $_POST['emp_nm']);
        $dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);
        $ra_id = mysqli_real_escape_string($con, $_POST['ra_id']);
        $category = mysqli_real_escape_string($con, $_POST['ctg']);
        $sbctgory = mysqli_real_escape_string($con, $_POST['sbctg']);
        $group = mysqli_real_escape_string($con, $_POST['grp']);
        $sbgroup = mysqli_real_escape_string($con, $_POST['sbgrp']);
        $code = mysqli_real_escape_string($con, $_POST['cd']);
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request Raised';
        $msg_his = mysqli_real_escape_string($con, trim($_POST['remark']));

        $chk_sql = "SELECT * FROM `prj_material` WHERE material_name= '$mtrl_nm' AND `uom` = '$uom'  AND status != 6";
        $chk_qry =  mysqli_query($con,$chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("Material Already Exists...."); 
             location.href="add_material.php";</script>';
            exit;
        }
        

        $sql = "INSERT INTO prj_material(`org_id`,`prj_id`,`sprj_id`,`material_name`,`uom`,`hsn_code`,`lpp`,`lpd`,`lpv`,`emp_id`,`dept_id`,`ra_id`,`comment`,`code`,`subcategory_id`,`category_id`,`subgroup_id`,`group_id`,`created_by`,`created_on`,`approval_by`,`status`,`stage_no`,`update_status`)VALUES('$org_id','$prj_id','$sprj_id','$mtrl_nm','$uom','$hsn_cd','$lpprice','$lpdate','$lpvndor','$emp_nm','$dept_id','$ra_id','$msg_his','$code','$sbctgory','$category','$sbgroup','$group','$session_id','$created_on','$apprvl_by','$apprv_sts','$apprv_stage','0')";
        $sql_qry = mysqli_query($con,$sql);
        if($sql_qry){
            $last_id = mysqli_insert_id($con);
            
            $req_no = "Mtrl-" . $last_id;
            mysqli_query($con, "UPDATE prj_material SET unique_id='$req_no' WHERE id='$last_id'");

            $sql_his =mysqli_query($con, "INSERT INTO prj_material_message_history(`meterial_id`,`approve_status`,`remark`,`message_by`,`stage`,`message`,`created_on`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$last_id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        
            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "Manage Material";
            $sub_sub_module2 = "My Material List"; 
            $sts_dtls = "Raised"; // put action status details
            $module_dtls = "master/manage_material/view_mtrl.php?id=" . $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_material_message_history";
            $frngky = "meterial_id";
            $main_id = "id";
            $frntbl_app = "message_by";
            $frntbl_sts = "approve_status";
            $frntbl_stg = "stage";
            $req_amount = '';
            $group_idcol = 'group_id';
            $group_id = '1';

            $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $prj_id, $sprj_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id, $frntbl_sts, $frntbl_stg, $frntbl_app, $org_id,$group_idcol,$group_id);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg = " Material Name - : " . $mtrl_nm . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $last_id, "Material", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($sql_qry) {
            $msg = " Material request created successfully";
            echo '<script>  alert("Material request submitted successfully ");
            location.href="mtrl_req_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in creating  material ...retry again");
            location.href="add_material.php" </script>';
        }
    }
?>
<?php
    if(isset($_POST['submitupdate'])){
        $id = mysqli_real_escape_string($con, $_GET['id']);
        $org_id = mysqli_real_escape_string($con, $_POST['org']);
        $prj_id = mysqli_real_escape_string($con, $_POST['pid']);
        $sprj_id = mysqli_real_escape_string($con, $_POST['spid']);
        $mtrl_nm = mysqli_real_escape_string($con, trim($_POST['mtrl']));
        $hsn_cd = mysqli_real_escape_string($con, trim($_POST['hsn']));
        $lpprice = mysqli_real_escape_string($con, $_POST['lpp']);
        $lpdate = mysqli_real_escape_string($con, $_POST['lpd']);
        $emp_nm = mysqli_real_escape_string($con, $_POST['emp_nm']);
        $dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);
        $ra_id = mysqli_real_escape_string($con, $_POST['ra_id']);
        $uom = mysqli_real_escape_string($con, $_POST['uom']);
        $lpvndor = mysqli_real_escape_string($con, trim($_POST['lpv']));
        $category = mysqli_real_escape_string($con, $_POST['ctg']);
        $sbctgory = mysqli_real_escape_string($con, $_POST['sbctg']);
        $group = mysqli_real_escape_string($con, $_POST['grp']);
        $sbgroup = mysqli_real_escape_string($con, $_POST['sbgrp']);
        $code = mysqli_real_escape_string($con, $_POST['cd']);
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request updated';
        $msg_his = mysqli_real_escape_string($con, trim($_POST['remark']));

        $upd_qry = mysqli_query($con,"UPDATE prj_material SET `org_id`='$org_id',`prj_id`='$prj_id',`sprj_id`='$sprj_id',`material_name`='$mtrl_nm',`uom`='$uom',`hsn_code`='$hsn_cd',`lpp`='$lpprice',`lpd`='$lpdate',`lpv`=' $lpvndor',`emp_id`='$emp_nm',`dept_id`='$dept_id',`ra_id`='$ra_id',`code`='$code',`subcategory_id`='$sbctgory',`category_id`='$category',`subgroup_id`='$sbgroup',`group_id`='$group',`created_by`='$session_id',`approval_by`='$apprvl_by',`status`='$apprv_sts',`update_status`='0' WHERE `id` = '$id'");
        
        $sql_updhis = mysqli_query($con, "INSERT INTO prj_material_message_history(`meterial_id`,`approve_status`,`remark`,`message_by`,`stage`,`message`,`created_on`,`ip_address`,`hold_days`,`hold_end_date`)VALUES('$id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','')");

        if ($upd_qry) {
            //- for approval statust change---
            $ordmsg_sql =  "UPDATE `prj_material_message_history` SET `approve_status`='94'  WHERE `meterial_id` =  '$id'";
            $sqlmsg = mysqli_query($con, $ordmsg_sql);

            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "Manage Material";
            $sub_sub_module2 = "My Material List";
            $sts_dtls = "Updated"; // put action status details
            $module_dtls = "master/manage_material/view_mtrl.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_material_message_history";
            $frngky = "meterial_id";
            $main_id = "id";
            $frntbl_app = "message_by";
            $frntbl_sts = "remark";
            $frntbl_stg = "stage";
            $req_amount = '';
            $group_idcol = 'group_id';
            $group_id = '1';

            $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $prj_id, $sprj_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app,$org_id,$group_idcol,$group_id);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg = " Material Name - : " . $mtrl_nm . " is Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, " Material", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($upd_qry) {
            $msg = "Base Material request updated successfully";
            echo '<script>  alert(" Material request updated successfully ");
            location.href="mtrl_req_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in updating  material ...retry again");
            location.href="add_material.php" </script>';
        }
    }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center">Add Material
                    <span class="pull-right">
                        <a href="mtrl_req_list.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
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
                                        <div id="errororg" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="orgmsg"></strong>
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
                                        <label for="mtrl">Material Name :<span class="text-danger"> *</span></label>
                                        <input type="text" id="mtrl" name="mtrl" class="form-control" placeholder="Material Name" value="<?php echo $fetch->material_name;?>" <?php if(isset($_GET['id']) && empty($fetch->code)) { echo 'readonly'; } ?>>

                                        <!-- Autocomplete dropdown -->
                                        <div id="material_dropdown"
                                            style="display:none; position:absolute; z-index:9999; width:91%;
                                                    background:#fff; border:1px solid #ccc; border-top:none;
                                                    border-radius:0 0 4px 4px; max-height:220px; overflow-y:auto;
                                                    box-shadow:0 4px 8px rgba(0,0,0,0.12);">
                                        </div>

                                        <div class="col-md-12" id="errormtrl" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="mtrlmsg"></strong>
                                        </div>
                                    </div>
                                </div>  
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <?php if(isset($_GET['id']) && empty($row['code'])) { ?>
                                     <div class="form-group">
                                        <label for="uom">Unit Of Measurement :</label>
                                        <select name="uom" id="uom" class="form-control "  <?php if(isset($_GET['id']) && empty($fetch->code)) { echo ' readonly'; } ?>>
                                            <?php
                                                if(isset($_GET['id'])) { // Only for Update Purpose

                                                $unit=mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id` = ".$_GET['id']);
                                                $getunit = mysqli_fetch_object($unit);

                                                echo '<option value="'. $getunit->uom . '">' . $getunit->uom .'</option>';
                                                }
                                            ?>
                                         
                                            
                                        </select>
                                        <div class="col-md-12" id="erroruom" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="uommsg"></strong>
                                        </div>
                                    </div>
                                    <?php } else {?>
                                    <div class="form-group">
                                        <label for="uom">Unit Of Measurement :</label>
                                        <select name="uom" id="uom" class="form-control select2" >
                                            <?php
                                                if(isset($_GET['id'])) { // Only for Update Purpose

                                                $unit=mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id` = ".$_GET['id']);
                                                $getunit = mysqli_fetch_object($unit);

                                                echo '<option value="'. $getunit->uom . '">' . $getunit->uom .'</option>';
                                                }
                                            ?>
                                         
                                            <option value="">Select Measurement Unit</option>
                                            <option value="KG">KG</option>
                                            <option value="Nos">Nos</option>
                                            <option value="Mtr">Mtr</option>
                                            <option value="Ltr">Ltr</option>
                                            <option value="Set">Set</option>
                                            <option value="Bag">Bag</option>
                                            <option value="Pcs">Pcs</option>
                                            <option value="Ft">Ft</option>
                                            <option value="Roll">Roll</option>
        									<option value="Cum">Cum</option>
                                            <option value="Sqft">Sqft</option>
                                            <option value="Cft">Cft</option>
                                            <option value="Ton">Ton</option>
                                            <option value="Trip">Trip</option>
                                            <option value="Box">Box</option>
                                            <option value="Sqmtr">Sqmtr</option>
                                            <option value="ML">ML</option>
                                            <option value="Ha">Ha</option>
                                            <option value="Wt">Wt</option>
                                            <option value="KWP">KWP</option>
                                            <option value="Wp">Wp</option>
                                            <option value="Acre">Acre</option>
                                            <option value="Pkt">Pkt</option>
                                        </select>
                                        <div class="col-md-12" id="erroruom" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="uommsg"></strong>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div> 
                                <!--<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="uom">UOM :<span class="text-danger"> *</span></label>-->
                                <!--        <select name="uom" id="uom" class="form-control select2" <?php if(isset($_GET['id']) && empty($fetch->code)) { echo 'disabled'; } ?>>-->
                                <!--            <option value="">Select Measurement Unit</option>-->
                                <!--            <option value="KG" <?= ($fetch->uom == "KG") ? "selected" : "" ?>>KG</option>-->
                                <!--            <option value="Nos" <?= ($fetch->uom == "Nos") ? "selected" : "" ?>>Nos</option>-->
                                <!--            <option value="Mtr" <?= ($fetch->uom == "Mtr") ? "selected" : "" ?>>Mtr</option>-->
                                <!--            <option value="Ltr" <?= ($fetch->uom == "Ltr") ? "selected" : "" ?>>Ltr</option>-->
                                <!--            <option value="Set" <?= ($fetch->uom == "Set") ? "selected" : "" ?>>Set</option>-->
                                <!--            <option value="Bag" <?= ($fetch->uom == "Bag") ? "selected" : "" ?>>Bag</option>-->
                                <!--            <option value="Pcs" <?= ($fetch->uom == "Pcs") ? "selected" : "" ?>>Pcs</option>-->
                                <!--            <option value="Ft" <?= ($fetch->uom == "Ft") ? "selected" : "" ?>>Ft</option>-->
                                <!--            <option value="Roll" <?= ($fetch->uom == "Roll") ? "selected" : "" ?>>Roll</option>-->
                                <!--            <option value="Cum" <?= ($fetch->uom == "Cum") ? "selected" : "" ?>>Cum</option>-->
                                <!--            <option value="Sqft" <?= ($fetch->uom == "Sqft") ? "selected" : "" ?>>Sqft</option>-->
                                <!--            <option value="Cft" <?= ($fetch->uom == "Cft") ? "selected" : "" ?>>Cft</option>-->
                                <!--            <option value="Ton" <?= ($fetch->uom == "Ton") ? "selected" : "" ?>>Ton</option>-->
                                <!--            <option value="Trip" <?= ($fetch->uom == "Trip") ? "selected" : "" ?>>Trip</option>-->
                                <!--            <option value="Box" <?= ($fetch->uom == "Box") ? "selected" : "" ?>>Box</option>-->
                                <!--            <option value="Sqmtr" <?= ($fetch->uom == "Sqmtr") ? "selected" : "" ?>>Sqmtr</option>-->
                                <!--            <option value="ML" <?= ($fetch->uom == "ML") ? "selected" : "" ?>>ML</option>-->
                                <!--            <option value="Ha" <?= ($fetch->uom == "Ha") ? "selected" : "" ?>>Ha</option>-->
                                <!--            <option value="Wt" <?= ($fetch->uom == "Wt") ? "selected" : "" ?>>Wt</option>-->
                                <!--            <option value="KWP" <?= ($fetch->uom == "KWP") ? "selected" : "" ?>>KWP</option>-->
                                <!--            <option value="Wp" <?= ($fetch->uom == "Wp") ? "selected" : "" ?>>Wp</option>-->
                                <!--            <option value="Acre" <?= ($fetch->uom == "Acre") ? "selected" : "" ?>>Acre</option>-->
                                <!--            <option value="Pkt" <?= ($fetch->uom == "Pkt") ? "selected" : "" ?>>Pkt</option>-->
                                <!--        </select>-->
                                <!--        <div class="col-md-12" id="erroruom" style="display:none;" align="center">-->
                                <!--            <strong style="color:red;font-size: 12px;" id="uommsg"></strong>-->
                                <!--        </div>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="hsn">HSN Code :<span class="text-danger"> *</span></label>
                                        <input type="text" id="hsn" name="hsn" class="form-control" placeholder="hsn code" value="<?php echo $fetch->hsn_code;?>" <?php if(isset($_GET['id']) && empty($fetch->code)) { echo 'readonly'; } ?>>

                                        <div class="col-md-12" id="errorhsn" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="hsnmsg"></strong>
                                        </div>
                                    </div>
                                </div>                             
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpp">Last Purchased Price :<span class="text-danger"> *</span></label>
                                        <input type="number" id="lpp" name="lpp" class="form-control" placeholder="Enter lpp" min="0" onkeydown="return !['e','E','+','-'].includes(event.key)" value="<?php echo $fetch->lpp;?>" <?php if(isset($_GET['id']) && empty($fetch->code)) { echo 'readonly'; } ?>>

                                        <div class="col-md-12" id="errorlpp" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="lppmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpd">Last Purchased Date :<span class="text-danger"> *</span></label>
                                        <input type="date" id="lpd" name="lpd" class="form-control" value="<?php echo $fetch->lpd;?>" max="<?php echo date('Y-m-d'); ?>" <?php if(isset($_GET['id']) && empty($fetch->code)) { echo 'readonly'; } ?>>

                                        <div class="col-md-12" id="errorlpd" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="lpdmsg"></strong> 
                                        </div>
                                    </div>
                                </div>                    
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">  
                                    <div class="form-group"> 
                                        <label for="lpv">Last Purchased Vendor :<span class="text-danger"> *</span></label>
                                        <input type="text" id="lpv" name="lpv" class="form-control" placeholder="Enter lpv" value="<?php echo $fetch->lpv;?>" <?php if(isset($_GET['id']) && empty($fetch->code)) { echo 'readonly'; } ?>>

                                        <div class="col-md-12" id="errorlpv" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="lpvmsg"></strong>  
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">  
                                    <div class="form-group"> 
                                        <label for="emp_nm">Who recommended adding the material :<span class="text-danger"> *</span></label>
                                        <select name="emp_nm" id="emp_nm" class="form-control select2">
                                            <option value="">Select Emp Name</option>
                                            <?php
                                                echo getallEmployeeselectOption($con);
                                            ?>
                                        </select>
                                        <?php if(isset($_GET['id'])){ ?>
                                            <script>
                                                $(document).ready(function(){
                                                    $('#emp_nm').val('<?php echo $fetch->emp_id; ?>').trigger('change');
                                                });
                                            </script>
                                        <?php } ?>
                                        <div class="col-md-12" id="errorenm" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="enmmsg"></strong>  
                                        </div>
                                    </div>
                                </div> 
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="<?php echo isset($_GET['id']) ? 'display:block;' : 'display:none;'; ?>" id="show_field">  
                                    <div class="form-group" > 
                                        <label for="dept">Responsible Person Department :<span class="text-danger"> *</span></label>
                                        <input type="text" id="dept" name="dept" class="form-control" value="<?php echo $fetch->dept_name ; ?>" readonly>
                                        <input type="hidden" id="dept_id" name="dept_id" value="<?php echo $fetch->dept_id?>">
                                    </div>
                                    <div class="col-md-12" id="errordept" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="deptmsg"></strong>  
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="<?php echo isset($_GET['id']) ? 'display:block;' : 'display:none;'; ?>" id="show_field1">  
                                    <div class="form-group"> 
                                        <label for="ra">RA (Responsible Authority) :<span class="text-danger"> *</span></label>
                                        <input type="text" id="ra" name="ra" class="form-control" value="<?php echo $fetch->fullname?>" readonly>
                                        <input type="hidden" id="ra_id" name="ra_id" value="<?php echo $fetch->ra_id?>">
                                    </div>
                                    <div class="col-md-12" id="errorra" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="ramsg"></strong>  
                                    </div>
                                </div>                                                    
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="ctg">Category :<span class="text-danger"> *</span></label>
                                        <select name="ctg" id="ctg" class="form-control select2">
                                            <option value="">Select Category</option>
                                            <?php 
                                                $getctg = mysqli_query($con, "SELECT id,`name` FROM `prj_category` WHERE status ='1'");
                                                while ($ftch_ctg = $getctg->fetch_object()) {
                                                    $select = ($ftch_ctg->id == $fetch->category_id) ? "selected" : "";
                                                    echo "<option value='" . $ftch_ctg->id . "'$select>" . $ftch_ctg->name. "</option>";
                                                }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errorctg" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="ctgmsg"></strong> 
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="sbctg">Sub Category :<span class="text-danger"> *</span></label>
                                        <select name="sbctg" id="sbctg" class="form-control select2">
                                            <option value="">Select Sub Category</option>
                                            <?php 
                                                if (isset($_GET['id'])) {
                                                    $getsbctg = mysqli_query($con, "SELECT id,`name` FROM `prj_subcategory` WHERE `category_id` = '$fetch->category_id'");
                                                    while ($ftch_sbctg = $getsbctg->fetch_object()) {
                                                        $select = ($ftch_sbctg->id == $fetch->subcategory_id) ? "selected" : "";
                                                        echo "<option value='" . $ftch_sbctg->id . "'$select>" . $ftch_sbctg->name. "</option>";
                                                    }
                                                }
                                                
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errorsbctg" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="sbctgmsg"></strong> 
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="grp">Group :<span class="text-danger"> *</span></label>
                                        <select name="grp" id="grp" class="form-control select2">
                                            <option value="">Select Group</option>
                                            <?php 
                                                if (isset($_GET['id'])) {
                                                    $getgp = mysqli_query($con, "SELECT id,`name` FROM `prj_group` WHERE `subcategory_id` = '$fetch->subcategory_id'");
                                                    while ($ftch_gp = $getgp->fetch_object()) {
                                                        $select = ($ftch_gp->id == $fetch->group_id) ? "selected" : "";
                                                        echo "<option value='" . $ftch_gp->id . "'$select>" . $ftch_gp->name. "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errorgrp" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="grpmsg"></strong> 
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="sbgrp">Sub Group :<span class="text-danger"> *</span></label>
                                        <select name="sbgrp" id="sbgrp" class="form-control select2">
                                            <option value="">Select Sub Group</option>
                                            <?php 
                                                if (isset($_GET['id'])) {
                                                    $getsgp = mysqli_query($con, "SELECT id,`name` FROM `prj_subgroup` WHERE `group_id` = '$fetch->group_id'");
                                                    while ($ftch_sgp = $getsgp->fetch_object()) {
                                                        $select = ($ftch_sgp->id == $fetch->subgroup_id) ? "selected" : "";
                                                        echo "<option value='" . $ftch_sgp->id . "'$select>" . $ftch_sgp->name. "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errorsbgrp" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="sbgrpmsg"></strong> 
                                        </div>
                                    </div>
                                </div>                          
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cd">Code :<span class="text-danger"> *</span></label>
                                        <input type="text" id="cd" name="cd" class="form-control" placeholder=" code" value="<?php echo $fetch->code;?>" readonly>

                                        <div class="col-md-12" id="errorcd" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="cdmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">  
                                    <div class="form-group"> 
                                        <label for="remark">Message :<span class="text-danger"> *</span></label>
                                        <textarea id="remark" name="remark" class="form-control" placeholder="Enter Message"><?php echo $fetch->comment;?></textarea>

                                        <div class="col-md-12" id="errormessage" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="addmessage"></strong>  
                                        </div>
                                    </div>
                                </div> 
                            </div>                        
                            <div class="col-lg-12">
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
        $('#ctg').change(function(){
            var ctg_id = $(this).val();
            if(ctg_id !=''){
                $.ajax({
                    url:  'get_subctgory.php',
                    method: 'POST',
                    data: {ctgory : ctg_id },
                    success: function(data){
                        $('#sbctg').html(data);
                    }
                });
            }else{
              $('#sbctg').html('<option value="">Select SubCategory</option>');
            }
        });

        $('#sbctg').change(function(){
            var sbctg_id = $(this).val();
            if(sbctg_id !=''){
                $.ajax({
                    url:  'get_group.php',
                    method: 'POST',
                    data: {sbctgory : sbctg_id },
                    success: function(data){
                        $('#grp').html(data);
                    }
                });
            }else{
              $('#grp').html('<option value="">Select Group</option>');
            }
        });

        $('#grp').change(function(){
            var grp_id = $(this).val();
            if(grp_id !=''){
                $.ajax({
                    url:  'get_sbgroup.php',
                    method: 'POST',
                    data: {grp : grp_id },
                    success: function(data){
                        $('#sbgrp').html(data);
                    }
                });
            }else{
              $('#sbgrp').html('<option value="">Select Subgroup</option>');
            }
        });

        $('#sbgrp').change(function(){
            var sbgrp_id = $(this).val();
            if(sbgrp_id !='Primary'){
                $.ajax({
                    url:  'get_code.php',
                    method: 'POST',
                    data: {sbgrp : sbgrp_id },
                    success: function(data){
                        $('#cd').val(data);
                    }
                });
            }else{
              $('#cd').val('');
            }
        });
    });
</script>
<script>
    $(document).ready(function(){
        $("#submit").click(function(){  
            var org = $("#org").val();
            var project = $("#pid").val();
            var subproject = $("#spid").val(); 
            var material = $("#mtrl").val();
            var uom = $("#uom").val();
            var hsn = $("#hsn").val();
            var lpprice = $("#lpp").val();
            var lpdt = $("#lpd").val();
            var lpvd = $("#lpv").val(); 
            var emp_nm = $("#emp_nm").val();
            var ctgy = $("#ctg").val();
            var remark = $("#remark").val();
 
            if( org ==''){
                $("#orgmsg").html("! Please Select Organisation");
                $("#errororg").show().delay(6000).fadeOut();
                $('#org').css("border","2px solid #ec1313").focus();
                return false;
            }
            if( project ==''){
                $('#org').css("border","1px solid #D3D3D3");
                $("#prjmsg").html("! Please Select Project");
                $("#errorprj").show().delay(6000).fadeOut();
                $('#pid').css("border","2px solid #ec1313").focus();
                return false;
            }
            if( subproject ==''){
                $('#pid').css("border","1px solid #D3D3D3");
                $("#sprjmsg").html("! Please Select Subproject");
                $("#errorsprj").show().delay(6000).fadeOut();
                $('#spid').css("border","2px solid #ec1313").focus();
                return false;
            }
            if( material ==''){
                $('#spid').css("border","1px solid #D3D3D3");
                $("#mtrlmsg").html("! Enter Material");
                $("#errormtrl").show().delay(6000).fadeOut();
                $('#mtrl').css("border","2px solid #ec1313").focus();
                return false;
            }
            if( uom ==''){
                $('#mtrl').css("border","1px solid #D3D3D3");
                $("#uommsg").html("! Please Select uom");
                $("#erroruom").show().delay(6000).fadeOut();
                $('#uom').css("border","2px solid #ec1313").focus();
                return false;
            }
            if( hsn ==''){
                $('#uom').css("border","1px solid #D3D3D3");
                $("#hsnmsg").html("! Enter hsn code");
                $("#errorhsn").show().delay(6000).fadeOut();
                $('#hsn').css("border","2px solid #ec1313").focus();
                return false;
            }
            if( lpprice ==''){
                $('#hsn').css("border","1px solid #D3D3D3");
                $("#lppmsg").html("! Please Enter Price");
                $("#errorlpp").show().delay(6000).fadeOut();
                $('#lpp').css("border","2px solid #ec1313").focus();
                return false;
            }
            if( lpdt ==''){
                $('#lpp').css("border","1px solid #D3D3D3");
                $("#lpdmsg").html("! Please Select The Date");
                $("#errorlpd").show().delay(6000).fadeOut();
                $('#lpd').css("border","2px solid #ec1313").focus();
                return false;
            }
            if( lpvd ==''){
                $('#lpd').css("border","1px solid #D3D3D3");
                $("#lpvmsg").html("! Please Enter Vendor Name");
                $("#errorlpv").show().delay(6000).fadeOut();
                $('#lpv').css("border","2px solid #ec1313").focus();
                return false;
            }
            if( emp_nm ==''){
                $('#lpv').css("border","1px solid #D3D3D3");
                $("#enmmsg").html("! SELECT EmpName");
                $("#errorenm").show().delay(6000).fadeOut();
                $('#emp_nm').css("border","2px solid #ec1313").focus();
                return false;
            }
            if( ctgy ==''){
                $('#emp_nm').css("border","1px solid #D3D3D3");
                $("#ctgmsg").html("! SELECT Category");
                $("#errorctg").show().delay(6000).fadeOut();
                $('#ctg').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(remark == ''){
                $('#ctg').css("border","1px solid #D3D3D3");
                $('#addmessage').html("! Enter Message ");
                $("#errormessage").show().delay(6000).fadeOut();
                $('#remark').css("border","2px solid #ec1313").focus();
            return false;
            }else {
                return true;
            }
        
        });
    });
</script>
<script>
/* ════════════════════════════════════════════
Material Name — Live Autocomplete
════════════════════════════════════════════ */
    (function () {
        var $input      = $('#mtrl');
        var $dropdown   = $('#material_dropdown');
        var activeIndex = -1;
        var searchTimer = null;
        var lastQuery   = '';

        // Skip autocomplete in edit-mode when field is readonly
        if ($input.prop('readonly')) return;

        /* ── Highlight matched text ── */
        function highlight(text, term) {
            if (!term) return $('<span>').text(text).html();
            var escaped = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            return text.replace(new RegExp('(' + escaped + ')', 'gi'),
                                '<mark>$1</mark>');
        }

        /* ── Render dropdown ── */
        function renderDropdown(items, query) {
            $dropdown.empty();
            activeIndex = -1;

            if (items.length === 0) {
                // Not found — offer to add new
                $dropdown.html(
                    '<div class="mat-no-result">' +
                    '  No match for <strong>"' + $('<span>').text(query).html() + '"</strong>. ' +
                    '  <span id="mat_use_new">Use as new material</span>' +
                    '</div>'
                );
                $('#mat_use_new').on('click', function () {
                    // Keep whatever the user typed — just close the dropdown
                    closeDropdown();
                });
            } else {
                $.each(items, function (i, item) {
                    var $li = $('<div class="mat-suggestion-item" tabindex="-1">' +
                        '<span class="mat-name">' + highlight(item.material_name, query) + '</span>' +
                        '<span class="mat-meta">' +
                            (item.uom  ? 'UOM: ' + item.uom  + '&nbsp;&nbsp;' : '') +
                            (item.code ? 'Code: ' + item.code : '') +
                        '</span>' +
                    '</div>');

                    $li.data('item', item);

                    $li.on('mousedown', function (e) {
                        e.preventDefault(); // prevent blur before click fires
                        selectItem($(this).data('item'));
                    });

                    $dropdown.append($li);
                });
            }

            $dropdown.show();
        }

        /* ── Select an item from the dropdown ── */
        function selectItem(item) {
            $input.val(item.material_name);
            lastQuery = item.material_name;
            closeDropdown();

            // Auto-fill UOM if empty
            if (item.uom && $('#uom').val() === '') {
                $('#uom').val(item.uom).trigger('change');
            }
        }

        /* ── Close dropdown ── */
        function closeDropdown() {
            $dropdown.hide().empty();
            activeIndex = -1;
        }

        /* ── Keyboard navigation ── */
        $input.on('keydown', function (e) {
            var $items = $dropdown.find('.mat-suggestion-item');
            if (!$dropdown.is(':visible') || $items.length === 0) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIndex = Math.min(activeIndex + 1, $items.length - 1);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIndex = Math.max(activeIndex - 1, 0);
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (activeIndex >= 0) {
                    selectItem($items.eq(activeIndex).data('item'));
                }
                return;
            } else if (e.key === 'Escape') {
                closeDropdown();
                return;
            }

            $items.removeClass('active');
            if (activeIndex >= 0) {
                $items.eq(activeIndex).addClass('active');
            }
        });

        /* ── Input event — debounced search ── */
        $input.on('input', function () {
            var query = $.trim($(this).val());

            if (query.length < 1) { closeDropdown(); return; }
            if (query === lastQuery) return;

            $dropdown.html('<div class="mat-searching">Searching...</div>').show();

            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                lastQuery = query;
                $.ajax({
                    url  : 'material_search_ajax.php',
                    type : 'POST',
                    data : { search_term: query },
                    dataType: 'json',
                    success: function (data) {
                        renderDropdown(data, query);
                    },
                    error: function () {
                        $dropdown.html(
                            '<div class="mat-no-result">Search failed. Try again.</div>'
                        ).show();
                    }
                });
            }, 280); // 280 ms debounce — feels instant
        });

        /* ── Close when clicking outside ── */
        $(document).on('click', function (e) {
            if (!$(e.target).closest('#mtrl, #material_dropdown').length) {
                closeDropdown();
            }
        });

        /* ── Reopen on focus if already has text ── */
        $input.on('focus', function () {
            var query = $.trim($(this).val());
            if (query.length >= 1 && !$dropdown.is(':visible')) {
                $input.trigger('input');
            }
        });
    })();
</script>
<script>
    $(document).ready(function(){
        $('#emp_nm').change(function(){
            var emp_nm = $(this).val();
            if(emp_nm != ''){
                $.ajax({
                    url: 'get_deptartment.php',
                    method: 'POST',
                    data: {emp_nm : emp_nm},
                    dataType: 'json',
                    success: function(response){
                        // console.log(response.ra_nm);
                        $('#show_field').show();
                        $('#show_field1').show();
                        $('#dept').val(response.dept_nm);
                        $('#dept_id').val(response.dept_id);
                        $('#ra').val(response.ra_nm);
                        $('#ra_id').val(response.ra_id);
                       
                    }
                });
            }else{
                $('#show_field').hide();
                $('#show_field1').hide(); 
                $('#dept').val();
                $('#dept_id').val();
                $('#ra').val();
                $('#ra_id').val();
            }
        });
    });
</script>
