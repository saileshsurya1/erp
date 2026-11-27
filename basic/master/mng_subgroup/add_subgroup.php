<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php'); //-  for header 
    include_once('../../workflownotif.php');  // Workflow Notification 
    include_once('../../approvalmatrixfunction.php'); // dynamic approval
    include_once "../../erp_reports/all_activity/function.php";

    $menulink_url = 'master/mng_subgroup/subgroup_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con, $sessionid); //- department id
    $created_on = date('Y-m-d H:i:s');
?>
<title>Add Subgroup</title>
<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $data = mysqli_query($con,"SELECT x.*,y.message,g.name AS grpname FROM prj_subgroup x LEFT JOIN prj_group g ON g.id = x.group_id LEFT JOIN prj_subgroup_message_history y ON y.parent_id = x.id WHERE x.id = '$id'");
        $fetch = mysqli_fetch_object($data);
    }
?>
<?php
    if(isset($_POST['submit'])){
        $org_id = $_POST['org'];
        $prj_id = $_POST['pid'];
        $sprj_id = $_POST['spid'];
        $sgp_nm = mysqli_real_escape_string($con, trim($_POST['sgp_nm']));
        $ugrp = mysqli_real_escape_string($con, $_POST['ugp']);
        $subcategory_id = mysqli_real_escape_string($con, $_POST['subcategory_under_name']);
        $category_id    = mysqli_real_escape_string($con, $_POST['category_under_name']);
        $code = mysqli_real_escape_string($con, $_POST['cd']);
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request Raised';
        $msg_his = mysqli_real_escape_string($con, trim($_POST['remark']));

        $chk_sql = "SELECT * FROM prj_subgroup WHERE `name`='$sgp_nm' AND `group_id` = '$ugrp' AND `status` != 6";
        $chk_qry =  mysqli_query($con,$chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("Subgroup Already Exists...."); 
                location.href="add_subgroup.php";</script>';
            exit;
        }
        

        $sql = "INSERT INTO prj_subgroup(`org_id`,`prj_id`,`sprj_id`,`name`,`group_id`,`sub_category_id`,`category_id`,`code`,`comment`,`created_by`,`created_on`,`approval_by`,`status`,`stage_no`)VALUES('$org_id','$prj_id','$sprj_id','$sgp_nm','$ugrp','$subcategory_id','$category_id','$code','$msg_his','$session_id','$created_on','$apprvl_by','$apprv_sts','$apprv_stage')";
        $sql_qry = mysqli_query($con,$sql);
        if($sql_qry){
            $last_id = mysqli_insert_id($con);
            
            $sql_his =mysqli_query($con, "INSERT INTO prj_subgroup_message_history(`parent_id`,`approve_status`,`remark`,`message_by`,`stage`,`message`,`created_on`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$last_id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        
            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "Subgroup";
            $sub_sub_module2 = "My Subgroup List"; 
            $sts_dtls = "Raised"; // put action status details
            $module_dtls = "master/mng_subgroup/view_subgroup.php?id=" . $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_subgroup_message_history";
            $frngky = "parent_id";
            $main_id = "id";
            $frntbl_app = "message_by";
            $frntbl_sts = "approve_status";
            $frntbl_stg = "stage";
            $req_amount = '';
            $group_idcol = 'group_id';
            $group_id = '1';

            $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $prj_id, $sprj_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app, $org_id,$group_idcol,$group_id);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg = " Subgroup Name - : " . $sgp_nm . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $last_id, "Subgroup", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($sql_qry) {
            
            echo '<script>  alert("Subgroup request submitted successfully ");
            location.href="subgroup_req_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in creating  Subgroup ...retry again");
            location.href="add_subgroup.php" </script>';
        }
    }
?>
<?php
    if(isset($_POST['submitupdate'])){
        $id = $_GET['id'];
        $sgp_nm = mysqli_real_escape_string($con, trim($_POST['sgp_nm']));
        $ugrp = mysqli_real_escape_string($con, $_POST['ugp']);
        $subcategory_id = mysqli_real_escape_string($con, $_POST['subcategory_under_name']);
        $category_id = mysqli_real_escape_string($con, $_POST['category_under_name']);
        $code = mysqli_real_escape_string($con, $_POST['cd']);
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request updated';
        $msg_his = mysqli_real_escape_string($con, trim($_POST['remark']));

        

        $upd_qry = mysqli_query($con,"UPDATE prj_subgroup SET `org_id`='$org_id',`prj_id`='$prj_id',`sprj_id`='$sprj_id',`name`='$sgp_nm', `group_id`='$ugrp', `sub_category_id`='$subcategory_id', `category_id`='$category_id',`code`='$code',`created_by`='$session_id',`approval_by`='$apprvl_by',`status`='$apprv_sts' WHERE `id` = '$id'");
        
        $sql_updhis = mysqli_query($con, "INSERT INTO prj_subgroup_message_history(`parent_id`,`approve_status`,`remark`,`message_by`,`stage`,`message`,`created_on`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        if ($upd_qry) {
            //- for approval statust change---
            $ordmsg_sql =  "UPDATE `prj_subgroup_message_history` SET `approve_status`='94'  WHERE `parent_id` =  '$id'";
            $sqlmsg = mysqli_query($con, $ordmsg_sql);

            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "Subgroup";
            $sub_sub_module2 = "My Subgroup List";
            $sts_dtls = "Updated"; // put action status details
            $module_dtls = "master/mng_group/view_group.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_subgroup_message_history";
            $frngky = "parent_id";
            $main_id = "id";
            $frntbl_app = "message_by";
            $frntbl_sts = "remark";
            $frntbl_stg = "stage";
            $req_amount = '';
            $group_idcol = 'group_id';
            $group_id = '1';

            $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $prj_id, $sprj_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app,$org_id,$group_idcol,$group_id);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg = " Subgroup Name - : " . $sgp_nm . " is Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, " Subgroup", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($upd_qry) {
            
            echo '<script>  alert(" Subgroup request updated successfully ");
            location.href="subgroup_req_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in updating Subgroup ...retry again");
            location.href="add_subgroup.php" </script>';
        }
    }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center">Add Subgroup
                    <span class="pull-right">
                        <a href="subgroup_req_list.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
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
                                            <strong style="color:red;font-size: 12px;" id="prjmsg"></strong>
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
                                            <strong style="color:red;font-size: 12px;" id="sprjmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="sgp_nm">Subgroup Name : <span class="text-danger">*</span></label>
                                        <input type="text" id="sgp_nm" name="sgp_nm" class="form-control" oninput="this.value = this.value.toUpperCase()" placeholder="Subcategory Name" value="<?php echo $fetch->name;?>">

                                        <div class="col-md-12" id="errorsgp" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="sgpmsg"></strong> 
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="ugp">Under Group : <span class="text-danger">*</span></label>
                                        <select name="ugp" id="ugp" class="form-control select2" >
                                            <option value="">Select Group</option>
                                            <?php
                                                if(isset($_GET['id'])){
                                                    $get_grp = mysqli_query($con,"SELECT id,`name` FROM prj_group WHERE id = $fetch->group_id");
                                                    while($ftch_grp = $get_grp->fetch_object()){
                                                        echo "<option value='".$ftch_grp->id. "'selected>".$ftch_grp->name."</option>";
                                                    }
                                                }else{
                                                    $get_grp = mysqli_query($con,"SELECT id,`name` FROM prj_group WHERE `status` = '1'");
                                                    while($ftch_grp = $get_grp->fetch_object()){
                                                        echo "<option value='".$ftch_grp->id. "'>".$ftch_grp->name."</option>";
                                                    }
                                                }
                                                
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errorugp" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="ugpmsg"></strong> 
                                        </div>
                                    </div>
                                </div>

                                <?php if ((isset($_GET['id'])  && (($fetch->sub_category_id) != 0))){?>
                                <div class="col-lg-3" id="show_under_group">  
                                <?php }else{?>    
                                    <div class="col-lg-3" id="show_under_group" style="display: none;"> 
                                    <?php }?>
                                    <div class="form-group">
                                        <label for="uom">Sub Category</label>
                                        <select name="subcategory_under_name" id="subcategory_under_name" class="form-control" >
                                        <?php
                                            if (isset($_GET['id'])){
                                                
                                                if(($fetch->sub_category_id) != 0){
                                                    if(($fetch->sub_category_id) == 'Primary'){
                                                        echo "<option value='Primary'>Primary</option>";
                                                    }else{
                                                        $fetch2 = mysqli_query($con,"SELECT * FROM `prj_subcategory` where `id`=".$fetch->sub_category_id);
                                                        $row2 = mysqli_fetch_array($fetch2); 
                                                    
                                                        echo "<option value='".$row2['id']."'>".$row2['name']."</option>";
                                                    }
                                                }
                                            }                                                                    
                                            ?>
                                            <option value="">Select Sub Category</option>
                                            <option value='Primary'>Primary</option>
                                            <?php
                                                $sqll = mysqli_query($con, "SELECT * FROM `prj_subcategory` WHERE status='1'") or die(mysqli_error($con));
                                                while($rr = mysqli_fetch_object($sqll)) {
                                                    echo "<option value='".$rr->id."'>".$rr->name."</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <?php if ((isset($_GET['id'])) && (($fetch->category_id) != 0)){?>
                                <div class="col-lg-3" id="show_under_subcategory">  
                                <?php }else{?>    
                                    <div class="col-lg-3" id="show_under_subcategory" style="display: none;"> 
                                    <?php }?>
                                    <div class="form-group">
                                        <label for="uom">Category</label>
                                        <select name="category_under_name" id="category_under_name" class="form-control" onchange="category()">
                                            <?php
                                                if (isset($_GET['id'])){

                                                    
                                                    if(($fetch->category_id) != 0){
                                                        $fetch2 = mysqli_query($con,"SELECT * FROM `prj_category` where `id`=".$fetch->category_id);
                                                        $row2 = mysqli_fetch_array($fetch2); 

                                                    echo "<option value='".$row2['id']."'>".$row2['name']."</option>";
                                                    }
                                                }                                                               
                                            ?>
                                            <option value="">Select Category</option>
                                            <option value='Primary'>Primary</option>
                                            <?php 
                                                $sqll = mysqli_query($con,"select * from `prj_category` where status='1'") or die(mysqli_error($con));
                                                while($rr = mysqli_fetch_object($sqll)) {
                                                    echo "<option value='".$rr->id."'>".$rr->name."</option>";
                                                }	
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cd">Code : <span class="text-danger">*</span></label>
                                        <input type="text" id="cd" name="cd" class="form-control" placeholder="code" oninput="this.value = this.value.toUpperCase()" value="<?php echo $fetch->code;?>"<?php if(isset($_GET['id'])){ echo 'readonly'; } ?>>

                                        <div class="col-md-12" id="errorcd" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="cdmsg"></strong> 
                                        </div>
                                    </div>
                                </div>                                
                        
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">  
                                    <div class="form-group"> 
                                        <label for="remark">Message : <span class="text-danger">*</span></label>
                                        <textarea id="remark" name="remark" class="form-control" placeholder="Enter Message"><?php echo $fetch->message;?></textarea>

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
        $("#submit").click(function(){
            var org = $("#org").val();
            var project = $("#pid").val();
            var subproject = $("#spid").val();  
            var subgroup = $("#sgp_nm").val();
            var group = $("#ugp").val();
            // var category = $("#uctg").val();
            var code = $("#cd").val();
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
            if(subgroup ==''){
                $('#spid').css("border","1px solid #D3D3D3");
                $("#sgpmsg").html("! Enter Subgroup");
                $("#errorsgp").show().delay(6000).fadeOut();
                $('#sgp_nm').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(group == ''){
                $('#sgp_nm').css("border","1px solid #D3D3D3");
                $('#ugpmsg').html("! Enter Group ");
                $("#errorugp").show().delay(6000).fadeOut();
                $('#ugp').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(code == ''){
                $('#ugp').css("border","1px solid #D3D3D3");
                $('#cdmsg').html("! Enter Code ");
                $("#errorcd").show().delay(6000).fadeOut();
                $('#cd').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(remark == ''){
                $('#cd').css("border","1px solid #D3D3D3");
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
        $('#ugp').change(function(){

            var edit_id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";

            if(edit_id != ''){
                $('#cd').prop('readonly', true);
                return false;
            }
            var group_under = $(this).val();
            if(group_under != 'Primary'){
                $.ajax({
                    url: "sbgrpcode_ajax.php",
                    method: "POST",
                    data: {group_under : group_under},
                    success: function(data){
                        $('#cd').val(data);
                        $('#cd').prop('readonly', true); // make readonly
                        $('#show_under_group').hide();
                    }
                })
            }else{
                $('#cd').val('');
                $('#cd').prop('readonly', true); // make readonly
                $('#show_under_group').hide();
            }
        });

        $('#subcategory_under_name').change(function(){
            var subcategory_under_name = $(this).val();
            if(subcategory_under_name != 'Primary'){
                $.ajax({
                    url: "get_sbctgunm.php",
                    method: "POST",
                    data: {subcategory_under_name : subcategory_under_name},
                    success: function(response){
                       var resp = $.trim(response);

                        var stringLength = resp.length;
                        var last = resp.charAt(stringLength - 1);
                        var number = parseInt(last);
                        var addnumber = number + 1;
                        var code = resp.slice(0, -1) + addnumber;

                        $('#show_under_subcategory').hide();
                        $('#cd').val(code);
                    }
                })
            }else{
                $('#show_under_subcategory').show();
                $('#cd').val('');
            }
        });
    });
</script>
