<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../new_header.php'); //-  for header 
    include_once('../../../workflownotif.php');  // Workflow Notification 
    include_once('../../../approvalmatrixfunction.php'); // dynamic approval
    include_once "../../../erp_reports/all_activity/function.php";

    $menulink_url = 'master/manage_location/manage_dist/dist_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con, $sessionid); //- department id
    $created_on = date('Y-m-d H:i:s');
?>
<title>Add District</title>
<?php
   if(isset($_GET['id'])){
    $id = $_GET['id'];
    $data = mysqli_query($con,"SELECT x.*,y.message FROM prj_district x LEFT JOIN prj_district_history_details y ON y.parent_id = x.id LEFT JOIN prj_state z ON z.id = x.sid   WHERE x.id = '$id'");
    $fetch = mysqli_fetch_object($data);
}
?>
<?php
    if(isset($_POST['submit'])){
        $org_id = $_POST['org'];
        $prj_id = $_POST['pid'];
        $sprj_id = $_POST['spid'];
        $state_nm = $_POST['st_nm'];
        $dist_nm = mysqli_real_escape_string($con, trim($_POST['dist']));
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request Raised';
        $msg_his = mysqli_real_escape_string($con, $_POST['remark']);

        $chk_sql = "SELECT * FROM prj_district WHERE `sid`='$state_nm' AND distname='$dist_nm' AND `status` != 6";
        $chk_qry =  mysqli_query($con,$chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("District Already Exists...."); 
              location.href="add_dist.php";</script>';
            exit;
        }
        

        $sql = "INSERT INTO prj_district(`org_id`,`prj_id`,`sprj_id`,`sid`,`distname`,`created_by`,`created_on`,`approval_by`,`status`,`stage_no`)VALUES('$org_id','$prj_id','$sprj_id','$state_nm','$dist_nm','$session_id','$created_on','$apprvl_by','$apprv_sts','$apprv_stage')";
        $sql_qry = mysqli_query($con,$sql);
        if($sql_qry){
            $last_id = mysqli_insert_id($con);

            $req_no = "Dist-" . $last_id;
            mysqli_query($con, "UPDATE prj_district SET unique_id='$req_no' WHERE id='$last_id'");

            $sql_his =mysqli_query($con, "INSERT INTO prj_district_history_details(`parent_id`,`approve_status`,`remark`,`created_by`,`stage_no`,`message`,`created_at`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$last_id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        
            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "District";
            $sub_sub_module2 = "My District List"; 
            $sts_dtls = "Raised"; // put action status details
            $module_dtls = "master/manage_location/manage_dist/view_district.php?id=" . $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_district_history_details";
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

            $notificationmsg = " District Name - : " . $dist_nm . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $last_id, "District", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($sql_qry) {
            
            echo '<script>  alert("District request submitted successfully ");
            location.href="dist_req_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in creating  District ...retry again");
            location.href="add_dist.php" </script>';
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
        $dist_nm = mysqli_real_escape_string($con, trim($_POST['dist']));
        $session_id = $_SESSION['ERP_SESS_ID'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request updated';
        $msg_his = mysqli_real_escape_string($con, $_POST['remark']);

        $upd_qry = mysqli_query($con,"UPDATE prj_district SET `org_id`='$org_id',`prj_id`='$prj_id',`sprj_id`='$sprj_id',`sid`='$state_nm',`distname` = '$dist_nm',`created_by`='$session_id',`approval_by`='$apprvl_by',`status`='$apprv_sts' WHERE `id` = '$id'");
        
        $sql_updhis = mysqli_query($con, "INSERT INTO prj_district_history_details(`parent_id`,`approve_status`,`remark`,`created_by`,`stage_no`,`message`,`created_at`,`ip_address`,`hold_days`,`hold_end_date`,`group_id`)VALUES('$id','$apprv_sts','$remark','$session_id','$apprv_stage','$msg_his','$created_on','$ip_address','','',1)");

        if ($upd_qry) {
            //- for approval statust change---
            $ordmsg_sql =  "UPDATE `prj_district_history_details` SET `approve_status`='94'  WHERE `parent_id` =  '$id'";
            $sqlmsg = mysqli_query($con, $ordmsg_sql);

            $module ="Master Data";
            $sub_module = "Project"; 
            $sub_sub_module = "District";
            $sub_sub_module2 = "My District List";
            $sts_dtls = "Updated"; // put action status details
            $module_dtls = "master/manage_location/manage_dist/view_district.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //---- Notification ------
            $get_tbl = "prj_district_history_details";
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

            $notificationmsg = " District Name - : " . $dist_nm . " is Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, " District", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
            }
        }
        if ($upd_qry) {
            
            echo '<script>  alert(" District request updated successfully ");
            location.href="dist_req_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in updating  District ...retry again");
            location.href="add_dist.php" </script>';
        }
    }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center">Add District
                    <span class="pull-right">
                        <a href="dist_req_list.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm()">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
                                    </div>
                                    <div class="col-md-12" id="errororg" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="orgmsg"></strong>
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
                                    </div>
                                    <div class="col-md-12" id="errorprj" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="prjmsg"></strong>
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
                                    </div>
                                    <div class="col-md-12" id="errorsprj" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="sprjmsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="st_nm">State Name :<span class="text-danger"> *</span></label>
                                        <select name="st_nm" id="st_nm" class="form-control select2"readonly>
                                            <option value="">Select State</option>
                                            <?php
                                                $getst = mysqli_query($con, "SELECT id,sname FROM prj_state WHERE `status`  ='1'");
                                                while ($ftch_st = $getst->fetch_object()) {
                                                    $select = ($ftch_st->id == $fetch->sid) ? "selected" : "";
                                                    echo "<option value='" . $ftch_st->id . "'$select>" . $ftch_st->sname. "</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorst" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="stmsg"></strong> 
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="dist">District Name :<span class="text-danger"> *</span></label>
                                        <input type="text" id="dist" name="dist" class="form-control" placeholder="District Name" value="<?php echo $fetch->distname;?>">
                                    </div>
                                    <div class="col-md-12" id="errordt" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="dtmsg"></strong> 
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">  
                                    <div class="form-group"> 
                                        <label for="remark">Message :<span class="text-danger"> *</span></label>
                                        <textarea id="remark" name="remark" class="form-control" placeholder="Enter Message"><?php echo $fetch->message;?></textarea>
                                    </div>
                                    <div class="col-md-12" id="errormessage" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="addmessage"></strong>  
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
<?php require_once('../../../new_footer.php'); ?>
<script>
    $(document).ready(function(){
        $("#submit").click(function(){ 
            var org = $("#org").val();
            var project = $("#pid").val();
            var subproject = $("#spid").val(); 
            var state = $("#st_nm").val();
            var dist = $("#dist").val();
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
                $('#stmsg').html("! Select State ");
                $("#errorst").show().delay(6000).fadeOut();
                $('#st_nm').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(dist == ''){
                $('#st_nm').css("border","1px solid #D3D3D3");
                $('#dtmsg').html("! Enter District ");
                $("#errordt").show().delay(6000).fadeOut();
                $('#dist').css("border","2px solid #ec1313").focus();
                return false;
            }
            if(remark == ''){
                $('#dist').css("border","1px solid #D3D3D3");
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
