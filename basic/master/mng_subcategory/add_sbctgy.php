<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php'); //-  for header 
    include_once('../../workflownotif.php');  // Workflow Notification 
    include_once('../../approvalmatrixfunction.php'); // dynamic approval
    include_once "../../erp_reports/all_activity/function.php";

    $menulink_url = 'master/mng_subcategory/subcategory_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con, $sessionid); //- department id
    $created_on = date('Y-m-d H:i:s');
?>
<title>Add Subcategory</title>
<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $data = mysqli_query($con,"SELECT x.*,y.message FROM prj_subcategory x LEFT JOIN prj_subcategory_message_history y ON y.parent_id = x.id LEFT JOIN prj_category z ON z.id = x.category_id  WHERE x.id = '$id'");
        $fetch = mysqli_fetch_object($data);
    }
?>
<?php
    if(isset($_POST['submit'])){
        $org_id = $_POST['org'];
        $prj_id = $_POST['pid'];
        $sprj_id = $_POST['spid'];
        $sctg_nm = mysqli_real_escape_string($con, trim($_POST['sctg_nm']));
        $uctg = $_POST['uctg'];
        $code = mysqli_real_escape_string($con, trim($_POST['cd']));
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request Raised';
        $msg_his = mysqli_real_escape_string($con, trim($_POST['remark']));

        $chk_sql = "SELECT * FROM prj_subcategory WHERE `name`='$sctg_nm' AND `status` != 6";
        $chk_qry =  mysqli_query($con,$chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("Subcategory Already Exists...."); 
              location.href="add_sbctgy.php";</script>';
            exit;
        }
        

        $sql = "INSERT INTO prj_subcategory(`org_id`,`prj_id`,`sprj_id`,`name`,`category_id`,`code`,`comment`,`created_by`,`created_on`,`approval_by`,`status`,`stage_no`)VALUES('$org_id','$prj_id','$sprj_id','$sctg_nm','$uctg','$code','$msg_his','$session_id','$created_on','$apprvl_by','$apprv_sts','$apprv_stage')";
        $sql_qry = mysqli_query($con,$sql);
        if($sql_qry){
            $last_id = mysqli_insert_id($con);

            $req_no = "subcategory-" . $last_id;
            mysqli_query($con, "UPDATE prj_subcategory SET unique_id='$req_no' WHERE id='$last_id'");

            $sql_his =mysqli_query($con, "INSERT INTO prj_subcategory_message_history(`parent_id`,`approve_status`,`remark`,`message_by`,`stage`,`message`,`created_on`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$last_id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        
            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "Subcategory";
            $sub_sub_module2 = "My Subcategory List"; 
            $sts_dtls = "Raised"; // put action status details
            $module_dtls = "master/mng_subcategory/view_subcategory.php?id=" . $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_subcategory_message_history";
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

            $notificationmsg = " Subcategory Name - : " . $sctg_nm . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $last_id, "Subcategory", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($sql_qry) {
            
            echo '<script>  alert("Subcategory request submitted successfully ");
            location.href="subcategory_req_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in creating  subcategory ...retry again");
            location.href="add_sbctgy.php" </script>';
        }
    }
?>
<?php
    if(isset($_POST['submitupdate'])){
        $id = $_GET['id'];
        $org_id = $_POST['org'];
        $prj_id = $_POST['pid'];
        $sprj_id = $_POST['spid'];
        $sctg_nm = mysqli_real_escape_string($con, trim($_POST['sctg_nm']));
        $uctg = $_POST['uctg'];
        $code = mysqli_real_escape_string($con, trim($_POST['cd']));
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request updated';
        $msg_his = mysqli_real_escape_string($con, trim($_POST['remark']));


        $upd_qry = mysqli_query($con,"UPDATE prj_subcategory SET `org_id`='$org_id',`prj_id`='$prj_id',`sprj_id`='$sprj_id',`name`='$sctg_nm',`category_id`='$uctg',`code`='$code',`created_by`='$session_id',`approval_by`='$apprvl_by',`status`='$apprv_sts' WHERE `id` = '$id'");
        
        $sql_updhis = mysqli_query($con, "INSERT INTO prj_subcategory_message_history(`parent_id`,`approve_status`,`remark`,`message_by`,`stage`,`message`,`created_on`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        if ($upd_qry) {
            //- for approval statust change---
            $ordmsg_sql =  "UPDATE `prj_subcategory_message_history` SET `approve_status`='94'  WHERE `parent_id` =  '$id'";
            $sqlmsg = mysqli_query($con, $ordmsg_sql);

            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "Subcategory";
            $sub_sub_module2 = "My Subcategory List";
            $sts_dtls = "Updated"; // put action status details
            $module_dtls = "master/mng_subcategory/view_subcategory.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_subcategory_message_history";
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

            $notificationmsg = " Subcategory Name - : " . $sctg_nm . " is Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, " Subcategory", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($upd_qry) {
            
            echo '<script>  alert(" Subcategory request updated successfully ");
            location.href="subcategory_req_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in updating subcategory ...retry again");
            location.href="add_sbctgy.php" </script>';
        }
    }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center">Add Subcategory
                    <span class="pull-right">
                        <a href="subcategory_req_list.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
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
                                        <label for="sctg_nm">Subcategory Name : <span class="text-danger">*</span></label>
                                        <input type="text" id="sctg_nm" name="sctg_nm" class="form-control" oninput="this.value = this.value.toUpperCase()" placeholder="Subcategory Name" value="<?php echo $fetch->name;?>">
                                        
                                        <div class="col-md-12" id="errorsct" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="sctmsg"></strong> 
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="uctg">Under Category : <span class="text-danger">*</span></label>
                                        <select name="uctg" id="uctg" class="form-control select2" onchange="sub_category_action()">
                                            <option value="">Select Category</option>
                                            <?php
                                                if(isset($_GET['id'])){
                                                    if($fetch->category_id == 'Primary'){
                                                        echo "<option value='Primary' selected>Primary</option>";
                                                    }else{
                                                        $get_ct = mysqli_query($con,"SELECT id,`name` FROM prj_category WHERE id = $fetch->category_id");
                                                        while($ftch_ct = $get_ct->fetch_object()){
                                                            echo "<option value='".$ftch_ct->id. "'selected>".$ftch_ct->name."</option>";
                                                        }
                                                    }
                                                }else{
                                                    $get_ct = mysqli_query($con,"SELECT id,`name` FROM prj_category WHERE `status` = '1'");
                                                    while($ftch_ct = $get_ct->fetch_object()){
                                                        echo "<option value='".$ftch_ct->id. "'>".$ftch_ct->name."</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="erroruc" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="ucmsg"></strong> 
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cd">Code : <span class="text-danger">*</span></label>
                                        <input type="text" id="cd" name="cd" class="form-control" oninput="this.value = this.value.toUpperCase()" placeholder="code" value="<?php echo $fetch->code;?>" <?php if(isset($_GET['id'])){ echo 'readonly'; } ?>>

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
            var subcategory = $("#sctg_nm").val();
            var category = $("#uctg").val();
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
            if( subcategory ==''){
                $('#spid').css("border","1px solid #D3D3D3");
                $("#sctmsg").html("! Enter Subcategory");
                $("#errorsct").show().delay(6000).fadeOut();
                $('#sctg_nm').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(category == ''){
                $('#sctg_nm').css("border","1px solid #D3D3D3");
                $('#ucmsg').html("! Enter Category ");
                $("#erroruc").show().delay(6000).fadeOut();
                $('#uctg').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(code == ''){
                $('#uctg').css("border","1px solid #D3D3D3");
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
    function sub_category_action() {
        var editId = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";

        if(editId != ''){
            document.getElementById("cd").readOnly = true;
            return false;
        }

        var category_under = $('#uctg').val();
        if(category_under != 'Primary'){
            $.ajax({    
                url:"addsctg_code.php",
                data:{category_under : category_under },
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);  
                    var numericPart = resp.match(/\d+/)[0]; // This extracts the first number found in the string
                    // Convert the numeric part to an integer, increment it, and convert it back to a string
                    var incrementedNumericPart = (parseInt(numericPart) + 1).toString();
                    // Combine the prefix ("p") with the incremented numeric part
                    var code = resp.replace(numericPart, incrementedNumericPart);
                    document.getElementById("cd").value = code;
                    document.getElementById("cd").readOnly = true;
                    }
                });
        }else{
            document.getElementById("cd").value = '';
        }              
    } 
</script>

