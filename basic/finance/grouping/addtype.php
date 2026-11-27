<?php
    require_once('../../auth.php');
    require_once('../../authadmin.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    include_once("../../erp_reports/all_activity/function.php");
?>
<?php
    if(isset($_POST['grpsbmt']))// Add query
    {
        $headid = mysqli_real_escape_string($con, $_POST['headid']);
        $groupid = mysqli_real_escape_string($con, $_POST['groupid']);
        $subgrpid = mysqli_real_escape_string($con, $_POST['subgrpid']);
        $type_nm = mysqli_real_escape_string($con, $_POST['type_nm']);
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $check=mysqli_query($con,"SELECT `typenm`,`status` FROM fin_grouping_type WHERE typenm ='$type_nm' AND status != 6");
        $checkrows=mysqli_num_rows($check);
        if($checkrows>0) {
            $msg="Type Already Exists....";
        }else{
            $query="INSERT INTO `fin_grouping_type` (`headid`, `groupid`, `subgrpid`, `typenm`, `created_by`, `created_on`, `status`, `stage_no`) VALUES ('$headid', '$groupid','$subgrpid','$type_nm', '$created_by', '$created_on','0','0')";
            $sql = mysqli_query($con , $query);
            if($sql){
                $last_inserted_id = mysqli_insert_id($con);
                $message = "Type Name: $type_nm added successfully.";
                $hold_days = 0; 
                $remark = "Request Raised"; 
                $stage_no = 0; 
                $hold_end_date = "0000-00-00"; 
                $approve_status = 0; 
                $created_at = date("Y-m-d H:i:s");
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $history_query = "INSERT INTO `fin_grouping_type_hstry_dtls`(`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$last_inserted_id','$message','$hold_days','$created_at','$created_by','$remark','$stage_no','$hold_end_date','$approve_status','$ip_address')";
                $history_sql = mysqli_query($con, $history_query); 
                if($history_sql){
                    ///*******notification add*********///
                    $page_url = "finance/grouping/mngtype.php";
                    $menuid = getMenuById($con,$page_url); 
                    $empid = $_SESSION['ERP_SESS_ID']; 
                    $dept_id = getdeptid($con,$empid);
                    $stage_no = '0';
                    $status = '0';
                    $projectid = '';
                    $subprojectid = '';
                    $reqstamnt = '';
                    $refdata1 = $last_inserted_id;
                    $approval_date = date("Y-m-d H:i:s");
                    $employeeid = getapprover($con,$menuid,$stage_no ,$status ,$projectid,$subprojectid,$dept_id,$reqstamnt,$empid);
                    $status_type = "Added";
                    $notmsg = "Type Name :". $type_nm ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." is awaiting for First Stage Approval";
                    saveNotice($con, $refdata1, "New Type ", '', $page_url, $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
                    // All Activity Details Santosh
                    $module = "Finance";
                    $sub_module = "Grouping";
                    $sub_sub_module = "Manage Type";
                    $sub_sub_module2 = "Add Type Details";
                    $sts_dtls = "Raised"; // put action status details
                    $module_dtls = "finance/grouping/vw_type.php?id=" . $last_inserted_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
                    // End of all activity
                    echo "<script>alert('Type Name Added Successfully.')</script>";
                    echo "<script>window.location='mngtype.php';</script>";
                }
            }
        }
    }
?>
<?php
    if($_POST['upgrpsbmt'])// Update query
    {
        $id = mysqli_real_escape_string($con, $_GET['id']);
        $headid = mysqli_real_escape_string($con, $_POST['headid']);
        $groupid = mysqli_real_escape_string($con, $_POST['groupid']);
        $subgrpid = mysqli_real_escape_string($con, $_POST['subgrpid']);
        $type_nm = mysqli_real_escape_string($con, $_POST['type_nm']);
        $check=mysqli_query($con,"SELECT `typenm`,`status` FROM fin_grouping_type WHERE typenm ='$type_nm' AND status != 6");
        $checkrows=mysqli_num_rows($check);
        if($checkrows>0) {
            $msg="Type Already Exists....";
        }else{
            $up_type= "UPDATE `fin_grouping_type` SET `headid`='$headid', `groupid`='$groupid',`subgrpid` ='$subgrpid',`typenm`='$type_nm', `status`='0',`stage_no`='0' WHERE `id`='$id'";
            $up_type_sql = mysqli_query($con, $up_type);

            if($up_type_sql){
                $last_inserted_id =$id;
                $message = "Type Name: ".$type_nm." updated successfully. ";
                $created_at = date("Y-m-d H:i:s");
                $created_by = $_SESSION['ERP_SESS_ID'];
                $stage_no = '0';
                $approve_status = '0';
                $parent_id = $id;
                $remark = "Updated"; 
                $created_by = $_SESSION['ERP_SESS_ID'];
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $hold_end_date = "0000-00-00"; 
                $hold_days = 0; 

                $up_type_history_details = "INSERT INTO `fin_grouping_type_hstry_dtls`(`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$last_inserted_id','$message','$hold_days','$created_at','$created_by','$remark','$stage_no','$hold_end_date','$approve_status','$ip_address')";
                $up_type_history_details_sql = mysqli_query($con, $up_type_history_details);
                
                if($up_type_sql && $up_type_history_details_sql) {
                    ///*******notification add*********///
                    $page_url = "finance/grouping/mngtype.php";
                    $menuid = getMenuById($con,$page_url); 
                    $empid = $_SESSION['ERP_SESS_ID']; 
                    $dept_id = getdeptid($con,$empid);
                    $stage_no = '0';
                    $status = '0';
                    $projectid = '';
                    $subprojectid = '';
                    $reqstamnt = '';
                    $refdata1 = $last_inserted_id;
                    $approval_date = date("Y-m-d H:i:s");
                    $employeeid = getapprover($con,$menuid,$stage_no ,$status ,$projectid,$subprojectid,$dept_id,$reqstamnt,$empid);
                    $status_type = "Updated";
                    $notmsg = "Type Name :". $type_nm ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." is awaiting for First Stage Approval";
                    saveNotice($con, $refdata1, "New Type ", '', $page_url, $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
                     // All Activity Details Santosh
                    $module = "Finance";
                    $sub_module = "Grouping";
                    $sub_sub_module = "Manage Type";
                    $sub_sub_module2 = "Update Type Details";
                    $sts_dtls = "Updated"; // put action status details
                    $module_dtls = "finance/grouping/vw_type.php?id=" . $last_inserted_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
                    //End of all activity

                    echo "<script>alert('Type Name Updated Successfully.')</script>";
                    echo "<script>window.location='mngtype.php';</script>";
                }
            }
        }
    }
?>
<?php
    if(isset($_GET['id'])) 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT `id`, `headid`, `groupid`, `subgrpid`, `typenm` FROM `fin_grouping_type` where `id`=".$id);
        $row = mysqli_fetch_array($fetch);
    }
?>
<title><?php if(isset($_GET['id'])) { echo "Update Type Details"; } else { echo "Add Type Details" ;} ?> : Suryam Group</title>
<script>
    $(document).ready(function() {
        $("#headid").change(function() {
            var hdid = $(this).val();
            if(hdid != '') {
                $.ajax({
                    url:"get_groups.php",
                    data:{headid:hdid},
                    type:'POST',
                    success:function(response) {
                        var resp = $.trim(response);
                        $("#groupid").html(resp);
                    }
                });
            }
            else {
                $("#groupid").html('<option value="">--- Select The Group Name ---</option>');
            }
        });
    });
    $(document).ready(function() {
        $("#groupid").change(function() {
            var grpid = $(this).val();
            if(grpid != '') {
                $.ajax({
                    url:"get_subgroups.php",
                    data:{groupid:grpid},
                    type:'POST',
                    success:function(response) {
                        var resp = $.trim(response);
                        $("#subgrpid").html(resp);
                    }
                });
            }
            else {
                $("#subgrpid").html('<option value="">--- Select The Sub Group Name ---</option>');
            }
        });
    });
</script>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?php if(isset($_GET['id'])) { echo "Update Type Details"; } else { echo "Add Type Details" ;} ?>
                    <span class="float-right list_icon mt-1">
                        <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" autocomplete="off" onsubmit="return validateForm();">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="headid">Name of The Head:</label>
                                        <select name="headid" id="headid" class="form-control select2">
                                            <option value="">--- Select Head ---</option>
                                            <?php
                                                $prjqry = "SELECT `id`,`headnm`,`status` FROM `fin_grouping_head` WHERE `status`='1'"; 
                                                $fetprjqry=mysqli_query($con,$prjqry);
                                                if(mysqli_num_rows($fetprjqry) > 0){
                                                    while ($getprj = mysqli_fetch_object($fetprjqry)){
                                                        if(isset($_GET['id'])){
                                                            ?>
                                                            <option value="<?php echo $getprj->id ; ?>" <?php if($getprj->id == $row['headid']){ echo "selected";}?> ><?php echo $getprj->headnm; ?></option>
                                                            <?php
                                                        }else{
                                                            echo '<option value="'. $getprj->id . '">' . $getprj->headnm .'</option>';
                                                        }
                                                    }
                                                }else{
                                                    echo "<option value=''>Data Not Available</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="groupid">Name of The Group:</label>
                                        <select class="form-control" name="groupid" id="groupid">
                                            <option value="">--- Select The Group Name ---</option>
                                            <?php
                                                $prjqry = "SELECT `id`,`groupnm`,`status` FROM `fin_grouping_group` WHERE  `status`='1'";
                                                $fetprjqry=mysqli_query($con,$prjqry);
                                                if(mysqli_num_rows($fetprjqry) > 0){
                                                    while ($getprj = mysqli_fetch_object($fetprjqry)){
                                                        if(isset($_GET['id'])){
                                                            ?>
                                                            <option value="<?php echo $getprj->id ; ?>" <?php if($getprj->id == $row['groupid']){ echo "selected";}?> ><?php echo $getprj->groupnm; ?></option>
                                                            <?php
                                                        }else{
                                                            echo '<option value="'. $getprj->id . '">' . $getprj->groupnm .'</option>';
                                                        }
                                                    }
                                                }else{
                                                    echo "<option value=''>Data Not Available</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="subgrpid">Name of The Sub Group:</label>
                                        <select class="form-control" name="subgrpid" id="subgrpid">
                                            <option value="">--- Select The Sub Group Name ---</option>
                                            <?php
                                                $prjqry = "SELECT `id`,`subgrpnm`,`status` FROM `fin_grouping_subgroup` WHERE  `status`='1'";
                                                $fetprjqry=mysqli_query($con,$prjqry);
                                                if(mysqli_num_rows($fetprjqry) > 0){
                                                    while ($getprj = mysqli_fetch_object($fetprjqry)){
                                                        if(isset($_GET['id'])){
                                                            ?>
                                                            <option value="<?php echo $getprj->id ; ?>" <?php if($getprj->id == $row['subgrpid']){ echo "selected";}?> ><?php echo $getprj->subgrpnm; ?></option>
                                                            <?php
                                                        }else{
                                                            echo '<option value="'. $getprj->id . '">' . $getprj->subgrpnm .'</option>';
                                                        }
                                                    }
                                                }else{
                                                    echo "<option value=''>Data Not Available</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>     
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="type_nm">Type Name:</label>
                                        <input type="text" class="form-control" name="type_nm" id="type_nm" value="<?php if (isset($_GET['id'])) { echo $row['typenm']; } ?>" placeholder="Enter the type name..." autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upgrpsbmt"; } else { echo "grpsbmt" ;} ?>" id="grpsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px;">
                                    </div>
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
    function validateForm(){
        var headid = document.getElementById('headid').value;
        var groupid = document.getElementById('groupid').value;
        var subgrpid = document.getElementById('subgrpid').value;
        var type_nm = document.getElementById('type_nm').value;
        var alphaRegex = /^[a-zA-Z0-9\s\-\(\)&\/',\.\*\[\]\{\}\_\+\=\!\@\#\$\%\^\:\;\?\>\<\|]+$/;

        if (headid == '') {
            showError('headid', 'Please fill in the Select Head field.');
            return false;
        }
        if(groupid ==''){
            showError('groupid', 'Please fill in the Select Group field.');
            return false;
        }
        if(subgrpid == ''){
            showError('subgrpid', 'Please fill in the Select Group field.');
            return false;
        }
        if(!alphaRegex.test(type_nm)){
            showError('type_nm', 'Please enter type name.');
            return false;
        }
        return true;
    }
    function showError(fieldId, errorMessage) {
        var field = document.getElementById(fieldId);
        field.style.borderColor = 'red';
        field.focus();
        
        var errorContainer = field.parentNode.querySelector('.error-message');
        if (errorContainer) {
            field.parentNode.removeChild(errorContainer);
        }
        
        errorContainer = document.createElement('span');
        errorContainer.className = 'error-message';
        errorContainer.style.color = 'red';
        errorContainer.innerHTML = errorMessage;
        field.parentNode.appendChild(errorContainer);
    }
    function clearError(fieldId) {
        var field = document.getElementById(fieldId);
        field.style.borderColor = '';
        
        
        var errorContainer = field.parentNode.querySelector('.error-message');
        if (errorContainer) {
            field.parentNode.removeChild(errorContainer);
        }
    }

    $('#headid,#groupid, #subgrpid,#type_nm').on('input', function() {
        var fieldId = $(this).attr('id');
        clearError(fieldId);
    });
</script>