<?php
    require_once('../../auth.php');
    require_once('../../authadmin.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    include_once "../../erp_reports/all_activity/function.php";
?>
<?php
    if(isset($_POST['grphdsbmt'])) // Add query
    {
        $headname = mysqli_real_escape_string($con, $_POST['headname']);
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $check=mysqli_query($con,"SELECT `headnm`,`status` FROM fin_grouping_head WHERE headnm ='$headname' AND status != 6");
        $checkrows=mysqli_num_rows($check);
        if($checkrows>0) {
            $msg="Head Already Exists....";
        }else{
            //echo "INSERT INTO `fin_grouping_head` (`headnm`, `created_by`, `created_on`, `status` `stage_no`) VALUES ('$headname', '$created_by' ,'$created_on','0','0')";
            $query="INSERT INTO `fin_grouping_head` (`headnm`, `created_by`, `created_on`, `status` ,`stage_no`) VALUES ('$headname', '$created_by' ,'$created_on','0','0')";
            $sql = mysqli_query($con , $query);
            if($sql) {
                $last_inserted_id = mysqli_insert_id($con);
                $message = "Head Name: $headname added successfully.";
                $hold_days = 0; 
                $remark = "Request Raised"; 
                $stage_no = 0; 
                $hold_end_date = "0000-00-00"; 
                $approve_status = 0; 
                $created_at = date("Y-m-d H:i:s");
                $ip_address = getenv("REMOTE_ADDR");
                $history_query = "INSERT INTO `fin_grouping_head_hstry_dtls`(`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$last_inserted_id','$message','$hold_days','$created_at','$created_by','$remark','$stage_no','$hold_end_date','$approve_status','$ip_address')";
                $history_sql = mysqli_query($con, $history_query); 
                if($history_sql){
                    // ///*******notification add*********//

                    $page_url = "finance/grouping/mnghead.php";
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
                    $notmsg = "Head Name :". $headname ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." is awaiting for First Stage Approval";
                    //sendWfnotification($con,$notmsg,$refdata1,"Infra Payment Request",$rqno,$reqstamnt,$employeeid,"expense/panel/infra_paymentreq/payreqbyme.php",$createdby);
                    saveNotice($con, $refdata1, "New Head ", '', $page_url, $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
                    // All Activity Details Santosh
                    $module = "Finance";
                    $sub_module = "Grouping";
                    $sub_sub_module = "Manage Head";
                    $sub_sub_module2 = "Add Head Details";
                    $sts_dtls = "Raised"; // put action status details
                    $module_dtls = "finance/grouping/vw_grphead.php?id=" . $last_inserted_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
                    //End of all activity

                    echo "<script>alert('Head Name Added Successfully.')</script>";
                    echo "<script>window.location='mnghead.php';</script>"; 
                }
            }
        }
    }
?>
<?php
    if(isset($_POST['upgrphdsbmt'])) {
        $id = mysqli_real_escape_string($con, $_GET['id']);
        $headname = mysqli_real_escape_string($con, $_POST['headname']);
        $check = mysqli_query($con, "SELECT `headnm`,`status` FROM fin_grouping_head WHERE headnm ='$headname' AND status != 6");
        $checkrows = mysqli_num_rows($check);
        if($checkrows > 0) {
            $msg = "Head Already Exists....";
        } else {
            $up_head = "UPDATE `fin_grouping_head` SET `headnm`='$headname', `status`='0',`stage_no`='0' WHERE `id`='$id'";
            $up_head_sql = mysqli_query($con, $up_head);

            if($up_head_sql) {
                $message = "Head Name: ".$headname." updated successfully. ";
                $created_at = date("Y-m-d H:i:s");
                $created_by = $_SESSION['ERP_SESS_ID'];
                $stage_no = '0';
                $approve_status = '0';
                $remark = "Updated"; 
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $hold_end_date = "0000-00-00"; 
                $hold_days = 0; 
                
                $up_head_history_details = "INSERT INTO `fin_grouping_head_hstry_dtls`(`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$id','$message','$hold_days','$created_at','$created_by','$remark','$stage_no','$hold_end_date','$approve_status','$ip_address')";
                $up_head_history_details_sql = mysqli_query($con, $up_head_history_details);
                if($up_head_history_details_sql) {
                    // Notification
                    $page_url = "finance/grouping/mnghead.php";
                    $menuid = getMenuById($con,$page_url); 
                    $empid = $_SESSION['ERP_SESS_ID']; 
                    $dept_id = getdeptid($con,$empid);
                    $stage_no = '0';
                    $status = '0';
                    $projectid = '';
                    $subprojectid = '';
                    $reqstamnt = '';
                    $refdata1 = $id;
                    $approval_date = date("Y-m-d H:i:s");
                    //$employeeid =checkbutton($con, $menuid, $stage_no, $status, $projectid, $subprojectid, $deptid, $reqstamnt, $gettable, $colfield1, $refdata1, $created_by);
                    $employeeid = getapprover($con,$menuid,$stage_no ,$status ,$projectid,$subprojectid,$dept_id,$reqstamnt,$empid);
                    $status_type = "Updated";
                    $notmsg = "Head Name :". $headname ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." is awaiting for First Stage Approval";
                    //sendWfnotification($con,$notmsg,$refdata1,"Infra Payment Request",$rqno,$reqstamnt,$employeeid,"expense/panel/infra_paymentreq/payreqbyme.php",$createdby);
                    saveNotice($con, $refdata1, "New Head ", '', $page_url, $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
                    // All Activity Details Santosh
                    $module = "Finance";
                    $sub_module = "Grouping";
                    $sub_sub_module = "Manage Head";
                    $sub_sub_module2 = "Update Head Details";
                    $sts_dtls = "Updated"; // put action status details
                    $module_dtls = "finance/grouping/vw_grphead.php?id=" . $id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
                    //End of all activity
                    
                    echo "<script>alert('Head Name Updated Successfully.')</script>";
                    echo "<script>window.location='mnghead.php';</script>";
                
                }
            }
        }
    }
?>

<?php
    if(isset($_GET['id'])) 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT `headnm` FROM `fin_grouping_head` where `id`=".$id);
        $row = mysqli_fetch_array($fetch);
    }
?>
<title><?php if(isset($_GET['id'])) { echo "Update Head Details"; } else { echo "Add Head Details" ;} ?> : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?php if(isset($_GET['id'])) { echo "Update Head Details"; } else { echo "Add Head Details" ;} ?>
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
                                        <label for="headname">Head Name:</label>
                                        <input type="text" class="form-control" name="headname" id="headname" value="<?php if(isset($_GET['id'])) { echo $row['headnm']; } ?>" placeholder="Enter Head Name..." autocomplete='off'>
                                        <span id="head_nameError" class="text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upgrphdsbmt"; } else { echo "grphdsbmt" ;} ?>" id="grphdsbmt"
						                value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px;">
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
        var headname = document.getElementById("headname").value;
        var head_nameError = document.getElementById("head_nameError");
        var headInput = document.getElementById("headname");
        var alphaRegex = /^[a-zA-Z0-9\s\-\(\)&\/',\.\*\[\]\{\}\_\+\=\!\@\#\$\%\^\:\;\?\>\<\|]+$/;
        if (headname.trim() === "" || !alphaRegex.test(headname)) {
            head_nameError.textContent = "Please enter a head name.";
            head_nameError.style.color = "red";
            headInput.style.border = "2px solid red";
            return false;
        } else {
            head_nameError.textContent = "";
            headInput.style.border = "";
        }
        return true;
    }
    document.getElementById("headname").addEventListener("input", function() {
        var head_nameError = document.getElementById("head_nameError");
        var headInput = document.getElementById("headname");
        
        if (this.value.trim() !== "") {
            head_nameError.textContent = "";
            headInput.style.border = ""; 
        }
    });
</script>