<?php
    require_once('../../auth.php');
    require_once('../../authadmin.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    include_once ("../../erp_reports/all_activity/function.php");
?>
<?php
    if(isset($_POST['grpsbmt']))// Add query
    {
        $headid = mysqli_real_escape_string($con, $_POST['headid']);
        $groupnm = mysqli_real_escape_string($con, $_POST['groupnm']);
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $check=mysqli_query($con,"SELECT `groupnm`,`status` FROM fin_grouping_group WHERE groupnm ='$groupnm' AND status != 6");
        $checkrows=mysqli_num_rows($check);
        if($checkrows>0) {
            $msg="Group Already Exists....";
        }else{
            $query="INSERT INTO `fin_grouping_group` (`headid`, `groupnm`, `created_by`, `created_on`, `status`,`stage_no`) VALUES ('$headid', '$groupnm', '$created_by', '$created_on','0','0')";
            $sql = mysqli_query($con , $query);
            if($sql){
                $last_inserted_id = mysqli_insert_id($con);
                $message = "Group Name: $groupnm added successfully.";
                $hold_days = 0; 
                $remark = "Request Raised"; 
                $stage_no = 0; 
                $hold_end_date = "0000-00-00"; 
                $approve_status = 0; 
                $created_at = date("Y-m-d H:i:s");
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $history_query = "INSERT INTO `fin_grouping_group_hstry_dtls`(`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$last_inserted_id','$message','$hold_days','$created_at','$created_by','$remark','$stage_no','$hold_end_date','$approve_status','$ip_address')";
                $history_sql = mysqli_query($con, $history_query); 
                if($history_sql){
                    // ///*******notification add*********///
                    $page_url = "finance/grouping/mnggroup.php";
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
                    //$employeeid =checkbutton($con, $menuid, $stage_no, $status, $projectid, $subprojectid, $deptid, $reqstamnt, $gettable, $colfield1, $refdata1, $created_by);
                    $employeeid = getapprover($con,$menuid,$stage_no ,$status ,$projectid,$subprojectid,$dept_id,$reqstamnt,$empid);
                    $status_type = "Added";
                    $notmsg = "New Group Name :". $groupnm ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." is awaiting for First Stage Approval";
                    //sendWfnotification($con,$notmsg,$refdata1,"Infra Payment Request",$rqno,$reqstamnt,$employeeid,"expense/panel/infra_paymentreq/payreqbyme.php",$createdby);
                    saveNotice($con, $refdata1, "New Group ", '', $page_url, $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
                    // All Activity Details Santosh
                    $module = "Finance";
                    $sub_module = "Grouping";
                    $sub_sub_module = "Manage Group";
                    $sub_sub_module2 = "Add Group Details";
                    $sts_dtls = "Raised"; // put action status details
                    $module_dtls = "finance/grouping/view_group.php?id=" . $last_inserted_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
                    // End of all activity

                    echo "<script>alert('Group Name Added Successfully.')</script>";
                    echo "<script>window.location='mnggroup.php';</script>";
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
        $groupnm = mysqli_real_escape_string($con, $_POST['groupnm']);
        $check=mysqli_query($con,"SELECT `groupnm`,`status` FROM fin_grouping_group WHERE groupnm ='$groupnm' AND status != 6");
        $checkrows=mysqli_num_rows($check);
        if($checkrows>0) {
            $msg="Group Already Exists....";
        }else{
            $up_group= "UPDATE `fin_grouping_group` SET `headid`='$headid', `groupnm`='$groupnm', `status`='0',`stage_no`='0' WHERE `id`='$id'";
            $up_group_sql = mysqli_query($con, $up_group);

            if($up_group_sql){
                $last_inserted_id =$id;
                $message = "Group Name: ".$groupnm." updated successfully. ";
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

                $up_group_history_details = "INSERT INTO `fin_grouping_group_hstry_dtls`(`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$last_inserted_id','$message','$hold_days','$created_at','$created_by','$remark','$stage_no','$hold_end_date','$approve_status','$ip_address')";
                $up_group_history_details_sql = mysqli_query($con, $up_group_history_details);
                
                if($up_group_sql && $up_group_history_details_sql) {
                    ///*******notification add*********///
                    $page_url = "finance/grouping/mnggroup.php";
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
                    //$employeeid =checkbutton($con, $menuid, $stage_no, $status, $projectid, $subprojectid, $deptid, $reqstamnt, $gettable, $colfield1, $refdata1, $created_by);
                    $employeeid = getapprover($con,$menuid,$stage_no ,$status ,$projectid,$subprojectid,$dept_id,$reqstamnt,$empid);
                    $status_type = "Updated";
                    $notmsg = "New Group Name :". $groupnm ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." is awaiting for First Stage Approval";
                    //sendWfnotification($con,$notmsg,$refdata1,"Infra Payment Request",$rqno,$reqstamnt,$employeeid,"expense/panel/infra_paymentreq/payreqbyme.php",$createdby);
                    saveNotice($con, $parent_id, "New Group ", '', $page_url, $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
                    // All Activity Details Santosh
                    $module = "Finance";
                    $sub_module = "Grouping";
                    $sub_sub_module = "Manage Group";
                    $sub_sub_module2 = "Update Group Details";
                    $sts_dtls = "Updated"; // put action status details
                    $module_dtls = "finance/grouping/view_group.php?id=" . $last_inserted_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
                    //End of all activity
    
                    echo "<script>alert('Group Name Updated Successfully.')</script>";
                    echo "<script>window.location='mnggroup.php';</script>";
                }
            }
        }
    }
?>
<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT headid,groupnm FROM `fin_grouping_group` WHERE `id`='$id'");
        $row = mysqli_fetch_object($fetch);
    }
?>
<title><?php if(isset($_GET['id'])) { echo "Update Group Details"; } else { echo "Add Group Details" ;} ?> : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?php if(isset($_GET['id'])) { echo "Update Group Details"; } else { echo "Add Group Details" ;} ?>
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
                                            <?php
                                                if (isset($_GET['id'])) {
                                                    $hid = $row->headid;
                                                    $gethead = mysqli_query($con, "SELECT `id`,`headnm` FROM `fin_grouping_head` WHERE `id`='$hid'");
                                                    $gthd = mysqli_fetch_object($gethead);
                                                    echo "<option value='$gthd->id'>".$gthd->headnm."</option>";
                                                }
                                            ?>
                                            <option value="">--- Select Head ---</option>
                                            <?php
                                                $hdqr = mysqli_query($con, "SELECT `id`,`headnm`,`status` FROM `fin_grouping_head` WHERE `status`='1'");
                                                while ($fthhead = mysqli_fetch_object($hdqr)) {
                                                    echo "<option value='".$fthhead->id."'>".$fthhead->headnm."</option>";
                                                }
                                            ?>     
                                        </select>
                                        <span id="headid_nameError" class="text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="groupnm">Group Name:</label>
                                        <input type="text" class="form-control" name="groupnm" id="groupnm" value="<?php if (isset($_GET['id'])) { echo $row->groupnm; } ?>" placeholder="Enter the group name..." autocomplete="off">
                                        <span id="group_nameError" class="text-danger"></span>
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
        var headid = document.getElementById("headid").value;
        var groupnm = document.getElementById("groupnm").value;

        var headid_nameError = document.getElementById("headid_nameError");
        var group_nameError = document.getElementById("group_nameError");

        var headidInput = document.getElementById("headid");
        var groupnmInput = document.getElementById("groupnm");
        var alphaRegex = /^[a-zA-Z0-9\s\-\(\)&\/',\.\*\[\]\{\}\_\+\=\!\@\#\$\%\^\:\;\?\>\<\|]+$/;
        if (headid.trim() === "" ) {
            headid_nameError.textContent = "Please Select Head field.";
            headid_nameError.style.color = "red";
            headidInput.style.border = "2px solid red";
            return false;
        } else {
            headid_nameError.textContent = "";
            headidInput.style.border = "";
        }
        if (groupnm.trim() === "" || !alphaRegex.test(groupnm)) {
            group_nameError.textContent = "Please enter a group name.";
            group_nameError.style.color = "red";
            groupnmInput.style.border = "2px solid red";
            return false;
        } else {
            group_nameError.textContent = "";
            groupnmInput.style.border = "";
        }
        return true;
    }
    document.getElementById("headid").addEventListener("input", function() {
        var headid_nameError = document.getElementById("headid_nameError");
        var headidInput = document.getElementById("headid");
        
        if (this.value.trim() !== "") {
            headid_nameError.textContent = "";
            headidInput.style.border = ""; 
        }
    });
    document.getElementById("groupnm").addEventListener("input", function() {
        var group_nameError = document.getElementById("group_nameError");
        var groupnmInput = document.getElementById("groupnm");
        
        if (this.value.trim() !== "") {
            group_nameError.textContent = "";
            groupnmInput.style.border = ""; 
        }
    });
</script>