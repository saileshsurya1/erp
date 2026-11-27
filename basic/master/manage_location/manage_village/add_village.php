<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../new_header.php'); //-  for header 
    include_once('../../../workflownotif.php');  // Workflow Notification 
    include_once('../../../approvalmatrixfunction.php'); // dynamic approval
    include_once "../../../erp_reports/all_activity/function.php";

    $menulink_url = 'master/manage_location/manage_village/village_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con, $sessionid); //- department id
    $created_on = date('Y-m-d H:i:s');
?>
<title>Add Village</title>
<?php
   if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    $data = mysqli_query($con,"SELECT x.*,y.message FROM prj_village x LEFT JOIN prj_gpanchayat g ON g.id = x.gid LEFT JOIN prj_block b ON b.id = x.bid LEFT JOIN prj_village_history_details y ON y.parent_id = x.id LEFT JOIN prj_state z ON z.id = x.sid LEFT JOIN prj_district d ON d.id = x.did  WHERE x.id = '$id'");
    $fetch = mysqli_fetch_object($data);
}
?>
<?php
    if(isset($_POST['submit'])){
        $org_id = $_POST['org'];
        $prj_id = $_POST['pid'];
        $sprj_id = $_POST['spid'];
        $state_nm = $_POST['st_nm'];
        $dist_nm = $_POST['dist'];
        $blk_nm = $_POST['blk'];
        $gp_nm = $_POST['gp'];
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request Raised';
        $msg_his =  mysqli_real_escape_string($con, $_POST['remark']);
        $vilage = count($_POST['vilg']);

        for ($i = 0; $i < $vilage; $i++) {
            $vlg_nm = mysqli_real_escape_string($con, trim($_POST['vilg'][$i]));

            $chk_sql = "SELECT * FROM prj_village WHERE `sid`='$state_nm' AND `did`='$dist_nm' AND `bid`= '$blk_nm' AND `gid`= '$gp_nm' AND villagename='$vlg_nm' AND `status` != 6";
            $chk_qry =  mysqli_query($con,$chk_sql);
            if(mysqli_num_rows($chk_qry)> 0){
                // echo '<script>alert("Village Already Exists...."); 
                // location.href="add_village.php";</script>';
                // exit;
                continue ;
            }

            $sql = "INSERT INTO prj_village(`org_id`,`prj_id`,`sprj_id`,`sid`,`did`,`bid`,`gid`,`villagename`,`created_by`,`created_on`,`approval_by`,`status`,`stage_no`)VALUES('$org_id','$prj_id','$sprj_id','$state_nm','$dist_nm','$blk_nm','$gp_nm','$vlg_nm','$session_id','$created_on','$apprvl_by','$apprv_sts','$apprv_stage')";

            $sql_qry = mysqli_query($con,$sql);
            if($sql_qry){
                $last_id = mysqli_insert_id($con);
                
                $req_no = "Vill-" . $last_id;
                mysqli_query($con, "UPDATE prj_village SET unique_id='$req_no' WHERE id='$last_id'");
                $sql_his =mysqli_query($con, "INSERT INTO prj_village_history_details(`parent_id`,`approve_status`,`remark`,`created_by`,`stage_no`,`message`,`created_at`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$last_id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

            
                $module ="Master Data";
                $sub_module = "Project"; 
                $sub_sub_module = "Village";
                $sub_sub_module2 = "My Village List"; 
                $sts_dtls = "Raised"; // put action status details
                $module_dtls = "master/manage_location/manage_village/viw_village.php?id=" . $last_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

                //---- Notification ------
                $get_tbl = "prj_village_history_details";
                $frngky = "parent_id";
                $main_id = "id";
                $frntbl_app = "created_by";
                $frntbl_sts = "approve_status";
                $frntbl_stg = "stage_no";
                $req_amount = '';
                $group_idcol = 'group_id';
                $group_id = '1';

                $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $prj_id, $sprj_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app, $org_id,$group_idcol,$group_id);
                $approver_ids = explode(',', $employeeid);

                $notificationmsg = " Village Name - : " . $vlg_nm . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $last_id, "Village", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
                }
            }
        }  
       
        if ($sql_qry) {
            
            echo '<script>  alert("Village request submitted successfully ");
            location.href="village_req_list.php" </script>';
        } else {
            echo '<script>  alert("Duplicate village Unsuccessful in creating  village ...retry again");
            location.href="add_village.php" </script>';
        }
    }
?>
<?php
    if(isset($_POST['submitupdate'])){
        $id = $_GET['id'];
        $org_id = $_POST['org'];
        $prj_id = $_POST['pid'];
        $sprj_id = $_POST['spid'];
        $state_nm = $_POST['st_nm'];
        $dist_nm = $_POST['dist'];
        $blk_nm = $_POST['blk'];
        $gp_nm = $_POST['gp'];
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request updated';
        $msg_his =  mysqli_real_escape_string($con, $_POST['remark']);
        $vilage = count($_POST['vilg']);

        for ($i = 0; $i < $vilage; $i++) {
            $vid = $_POST['vid'][$i];
            $vlg_nm = mysqli_real_escape_string($con, trim($_POST['vilg'][$i]));

            // $chk_sql = "SELECT * FROM prj_village WHERE `sid`='$state_nm' AND `did`='$dist_nm' AND `bid`= '$blk_nm' AND `gid`= '$gp_nm' AND villagename='$vlg_nm' AND `status` != 6";
            // $chk_qry =  mysqli_query($con,$chk_sql);
            // if(mysqli_num_rows($chk_qry)> 0){
            //     continue ;
            // }

            if($vid  != ''){
                $upd_qry = mysqli_query($con,"UPDATE prj_village SET `org_id`='$org_id',`prj_id`='$prj_id',`sprj_id`='$sprj_id',`sid`='$state_nm',`did`='$dist_nm',`bid`='$blk_nm',`gid`='$gp_nm', villagename='$vlg_nm',`created_by`='$session_id',`approval_by`='$apprvl_by',`status`='$apprv_sts' WHERE `id` = '$vid'");
            }else{
               
                $upd_qry = mysqli_query($con,"INSERT INTO prj_village(`org_id`,`prj_id`,`sprj_id`,`sid`,`did`,`bid`,`gid`,`villagename`,`created_by`,`created_on`,`approval_by`,`status`,`stage_no`)VALUES('$org_id','$prj_id','$sprj_id','$state_nm','$dist_nm','$blk_nm','$gp_nm','$vlg_nm','$session_id','$created_on','$apprvl_by','$apprv_sts','$apprv_stage')");
                $id = mysqli_insert_id($con);

                $req_no = "Vill-" . $id;
                mysqli_query($con, "UPDATE prj_village SET unique_id='$req_no' WHERE id='$id'");
            }  
        }

        $sql_updhis = mysqli_query($con, "INSERT INTO prj_village_history_details(`parent_id`,`approve_status`,`remark`,`created_by`,`stage_no`,`message`,`created_at`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        if ($upd_qry) {
            //- for approval statust change---
            $ordmsg_sql =  "UPDATE `prj_village_history_details` SET `approve_status`='94'  WHERE `parent_id` =  '$id'";
            $sqlmsg = mysqli_query($con, $ordmsg_sql);

            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "Village";
            $sub_sub_module2 = "My Village List";
            $sts_dtls = "Updated"; // put action status details
            $module_dtls = "master/manage_location/manage_village/viw_village.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_village_history_details";
            $frngky = "parent_id";
            $main_id = "id";
            $frntbl_app = "created_by";
            $frntbl_sts = "remark";
            $frntbl_stg = "stage_no";
            $req_amount = '';
            $group_idcol = 'group_id';
            $group_id = '1';

            $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $prj_id, $sprj_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app,$org_id,$group_idcol,$group_id);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg = " Village Name - : " . $vlg_nm . " is Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, " Village", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($upd_qry) {
            
            echo '<script>  alert(" Village request updated successfully ");
            location.href="village_req_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in updating  village ...retry again");
            location.href="add_village.php?id='. $id .'" </script>';
        }
    }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center">Add Village
                    <span class="pull-right">
                        <a href="village_req_list.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">             
                <div class="panel-body p-1">
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm()">                    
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
                                <label for="st_nm">State Name :<span class="text-danger"> *</span></label>
                                <select name="st_nm" id="st_nm" class="form-control select2">
                                    <option value="">Select State</option>
                                    <?php
                                        $getst = mysqli_query($con, "SELECT id,sname FROM prj_state WHERE `status` = '1'");
                                        while ($ftch_st = $getst->fetch_object()) {
                                            $select = ($ftch_st->id == $fetch->sid) ? "selected" : "";
                                            echo "<option value='" . $ftch_st->id . "'$select>" . $ftch_st->sname. "</option>";
                                        }
                                    ?>
                                </select>
                                <div class="col-md-12" id="errorst" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="stmsg"></strong> 
                                </div>
                            </div>
                            
                        </div>
                     
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="dist">District Name :<span class="text-danger"> *</span></label>
                                <select name="dist" id="dist" class="form-control select2">
                                    <option value="">Select District</option>
                                    <?php
                                        if (isset($_GET['id'])) {
                                            $getdt = mysqli_query($con,"SELECT id,distname FROM prj_district WHERE `sid`= '$fetch->sid'");
                                            while($ftch_dt = $getdt->fetch_object()){
                                                $select = ($ftch_dt->id == $fetch->did) ? "selected" : "";
                                                echo "<option value='" . $ftch_dt->id ."'$select>" . $ftch_dt->distname. "</option>";
                                            }
                                        }
                                    ?>
                                </select>
                                <div class="col-md-12" id="errordt" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="dtmsg"></strong> 
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="blk">Block Name :<span class="text-danger"> *</span></label>
                                <select name="blk" id="blk" class="form-control select2">
                                    <option value="">Select Block</option>
                                    <?php
                                        if (isset($_GET['id'])) {
                                            $getbk = mysqli_query($con,"SELECT id,blockname FROM prj_block WHERE `did`= '$fetch->did'");
                                            while($ftch_bk = $getbk->fetch_object()){
                                                $select = ($ftch_bk->id == $fetch->bid) ? "selected" : "";
                                                echo "<option value='" . $ftch_bk->id ."'$select>" . $ftch_bk->blockname. "</option>";
                                            }
                                        }
                                    ?>
                                </select>
                                <div class="col-md-12" id="errorblk" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="blkmsg"></strong> 
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="gp">Gramapanchayat Name :<span class="text-danger"> *</span></label>
                                <select name="gp" id="gp" class="form-control select2">
                                    <option value="">Select GP</option>
                                    <?php
                                        if (isset($_GET['id'])) {
                                            $getgp = mysqli_query($con,"SELECT id,gpname FROM prj_gpanchayat WHERE `bid`= '$fetch->bid'");
                                            while($ftch_gp = $getgp->fetch_object()){
                                                $select = ($ftch_gp->id == $fetch->gid) ? "selected" : "";
                                                echo "<option value='" . $ftch_gp->id ."'$select>" . $ftch_gp->gpname. "</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-12" id="errorgp" style="display:none;" align="center">
                                <strong style="color:red;font-size: 14px;" id="gpmsg"></strong> 
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">  
                            <div class="form-group"> 
                                <label for="remark">Message :<span class="text-danger"> *</span></label>
                                <textarea id="remark" name="remark" class="form-control" placeholder="Enter Message"><?php echo $fetch->message;?></textarea>

                                <div class="col-md-12" id="errormessage" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="addmessage"></strong>  
                                </div>
                            </div>
                            
                        </div>
                        <div id="field_app">
                            <input type="hidden" name="vid[]" value="<?php echo $fetch->id; ?>">
                            <div class="col-lg-3 col-md-3 col-sm-5 col-xs-12">
                                <div class="form-group">
                                    <label for="vilg">Village Name :<span class="text-danger"> *</span></label>
                                    <input type="text" id="vilg" name="vilg[]" class="form-control" placeholder="Enter Village Name" value="<?php echo $fetch->villagename;?>">

                                    <div class="col-md-12" id="errorvlg" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="vlgmsg"></strong> 
                                    </div>
                                </div>
                                
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">                              
                                <button class="btn btn-primary btn-xs add_feild_button mt-4" id="add_field">+</button>                            
                            </div>
                        
                        </div>
                        <div class="col-lg-12">
                            <input type="submit" name="<?php if (isset($_GET['id'])) { echo "submitupdate"; } else { echo "submit";} ?>" id="submit" value="<?php if (isset($_GET['id'])) { echo "UPDATE";} else { echo "SUBMIT";} ?>" class="btn btn-success mr-2" style="float: right; margin-right: 20px;">
                        </div>
                    </form>
                </div>               
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    
    $(document).ready(function () {
        $('#add_field').on('click', function (e) {
            e.preventDefault();
            var fieldHTML = `
            <div class="row">
                <div class="field-group">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-3 col-md-3 col-sm-5 col-xs-12">
                            <div class="form-group">                      
                                <input type="text" name="vilg[]" class="form-control village-input" placeholder="Enter Village Name">
                            </div>
                            <div class="dup-error" style="display:none; color:red; font-size:14px; font-weight:bold;"></div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                            <button class="btn btn-danger btn-xs remove_field">x</button>
                        </div>
                    </div>
                </div>
            </div>`;
            $('#field_app').append(fieldHTML);
        });

        $('#field_app').on('click', '.remove_field', function () {
            $(this).closest('.field-group').remove();
        });

        // Duplicate check on typing
        $('#field_app').on('input', '.village-input', function () {
            var typed = $(this).val().trim().toLowerCase();
            var $error = $(this).closest('.col-lg-3').find('.dup-error');
            var isDuplicate = false;

            $("input[name='vilg[]']").not($(this)).each(function () {
                if ($(this).val().trim().toLowerCase() === typed && typed !== '') {
                    isDuplicate = true;
                }
            });

            if (isDuplicate) {
                $error.text('! Village already exists').show();
                $(this).css("border", "2px solid red");
            } else {
                $error.hide();
                $(this).css("border", "1px solid #D3D3D3");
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
            var state = $("#st_nm").val();
            var dist = $("#dist").val();
            var block = $("#blk").val();
            var gp_nm = $('#gp').val();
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
            if( state ==''){
                $('#spid').css("border","1px solid #D3D3D3");
                $("#stmsg").html("! Select State");
                $("#errorst").show().delay(6000).fadeOut();
                $('#st_nm').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(dist == ''){
                $('#st_nm').css("border","1px solid #D3D3D3");
                $('#dtmsg').html("! Select District ");
                $("#errordt").show().delay(6000).fadeOut();
                $('#dist').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(block == ''){
                $('#dist').css("border","1px solid #D3D3D3");
                $('#blkmsg').html("! Select Block ");
                $("#errorblk").show().delay(6000).fadeOut();
                $('#blk').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(gp_nm == ''){
                $('#blk').css("border","1px solid #D3D3D3");
                $('#gpmsg').html("! Enter Gramapanchayat ");
                $("#errorgp").show().delay(6000).fadeOut();
                $('#gp').css("border","2px solid #ec1313").focus();
                return false;
            }

            var village_error = false;

            $("input[name='vilg[]']").each(function(){
                if($(this).val().trim() == ''){
                    village_error = true;
                    $(this).css("border","2px solid #ec1313");
                }else{
                    $(this).css("border","1px solid #D3D3D3");
                }
            });

            if(village_error){
                $("#vlgmsg").html("! Enter Village Name");
                $("#errorvlg").show().delay(6000).fadeOut();
                return false;
            }
            if(remark == ''){
                $('#gp').css("border","1px solid #D3D3D3");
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
    $(document).ready(function(){
        $('#st_nm').change(function(){
            var st_id = $(this).val();
            if(st_id !=''){
                $.ajax({
                    url:'get_dist.php',
                    method: 'POST',
                    data: {state : st_id},
                    success: function(data){
                       $('#dist').html(data);
                    }
                });
            }else{
                $('#dist').html('<option value="">Select District</option>');
            }
        });

        $('#dist').change(function(){
            var dt_id = $(this).val();
            if(dt_id !=''){
                $.ajax({
                    url: 'get_block.php',
                    method: 'POST',
                    data: {dist : dt_id},
                    success: function(data){
                      $('#blk').html(data);
                    }
                });
            }else{
                $('#blk').html('<option value="">Select Block</option>');
            }
        });

        $('#blk').change(function(){
            var blk_id = $(this).val();
            if(blk_id !=''){
                $.ajax({
                    url: 'get_gp.php',
                    method: 'POST',
                    data: {block : blk_id},
                    success: function(data){
                      $('#gp').html(data);
                    }
                });
            }else{
                $('#gp').html('<option value="">Select GP</option>');
            }
        });
    });
</script>
