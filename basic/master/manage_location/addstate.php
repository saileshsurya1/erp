<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../new_header.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<?php include_once('../../workflownotif.php'); ?>
<?php
    if(isset($_POST['statesbmt'])) // Add query
    {
        $sname = mysqli_real_escape_string($con,$_POST['sname']);
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $check=mysqli_query($con,"SELECT * from prj_state where sname='$sname' AND status != 6");
        $checkrows=mysqli_num_rows($check);
        if($checkrows > 0) {
            $msg = "State Already Exists....";
        } else {
            
            $query = "INSERT INTO `prj_state` (`sname`, `created_on`, created_by, `status`, `stage_no`) VALUES ('$sname', '$created_on', '$created_by', '0', '0')";
            $sql = mysqli_query($con, $query);
            
            
            if($sql) {
                $parent_id = mysqli_insert_id($con); 
                $message = "State Name: $sname added successfully.";
                $hold_days = 0; 
                $remark = "Request Raised"; 
                $stage_no = 0; 
                $hold_end_date = "0000-00-00";  
                $approve_status = 0; 
                $created_at = date("Y-m-d H:i:s");

                $history_query = "INSERT INTO `prj_state_history_details`(`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`) VALUES ('$parent_id', '$message', '$hold_days', '$created_at', '$created_by', '$remark', '$stage_no', '$hold_end_date', '$approve_status')";
                $history_sql = mysqli_query($con, $history_query);

                if($history_sql) {
                    ///*******notification add*********///
                    $menuurl = "master/manage_location/mngstate.php";
                    $menuid = getMenuById($con, $menuurl);
                    $dept_id = getdeptid($con, $empid);
                    $stage_no = '0';
                    $status = '0';
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, "", "", $dept_id, "");
                    $status_type = "Added";
                    $last_id = '';
                    $page_url = "master/manage_location/mngstate.php";
                    $notmsg = "State Name: $sname $status_type By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval";
                    sendWfnotification($con, $notmsg, $last_id, "Manage State Details", '', '', $employeeid, $page_url, $created_by);
                    /*notification */
                    echo "<script>alert('State Name Added Successfully.')</script>";
                    echo "<script>";
                    echo "document.location='mngstate.php'";
                    echo "</script>";
                }
            }
        }
    }
?>

<?php 
    if(isset($_POST['upstatesbmt'])) // Update query
    {
        $id = $_GET['id'];
        $sname = mysqli_real_escape_string($con, $_POST['sname']);
        
        $up_state = "UPDATE `prj_state` SET `sname`='$sname', `status`='0' WHERE `id`=".$id;
        $up_state_sql = mysqli_query($con, $up_state);
        
        $message = "State Name: ".$sname." updated successfully. ";
        $created_at = date("Y-m-d H:i:s");
        $created_by = $_SESSION['ERP_SESS_ID'];
        $stage_no = '0';
        $approve_status = '0';
        $parent_id = $id;
        $remark = "Updated"; 
        $hold_end_date = "0000-00-00"; 
        $up_state_history_details = "INSERT INTO `prj_state_history_details` (`parent_id`, `message`, `created_at`, `created_by`,`remark`, `stage_no`, `approve_status``hold_days`,`hold_end_date`) VALUES ('$parent_id', '$message', '$created_at', '$created_by','$remark', '$stage_no', '$approve_status','0','$hold_end_date')";
        $up_state_history_details_sql = mysqli_query($con, $up_state_history_details);
        
        if($up_state_sql && $up_state_history_details_sql) {
            ///*******notification add*********///
            $menuurl = "master/manage_location/mngstate.php";
            $menuid = getMenuById($con,$menuurl);
            $dept_id = getdeptid($con,$empid);
            $stage_no = '0';
            $status = '0';
            $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
            $status_type = "Updated";
            $last_id = '';
            $page_url = "master/manage_location/mngstate.php";
            $notmsg = "State Name :". $sname . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
            sendWfnotification($con,$notmsg,$last_id,"Manage State Details",'','',$employeeid,$page_url,$created_by);
            /*notification */
            echo "<script>alert('State Name Updated Successfully.')</script>";
            echo "<script>";
            echo "document.location='mngstate.php'";
            echo "</script>"; 
        } 
    }
?>

<?php
    if(isset($_GET['id'])) 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `prj_state` where `id`=".$id);
        $row = mysqli_fetch_array($fetch);
    }
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update State :"; } else { echo "Add State :" ;} ?></h4>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="list_icon text-right mt-1">
                    <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <div class="row">
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" autocomplete="off" onsubmit="return validateForm()">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="sname">State Name:</label>
                                        <input type="text" class="form-control" name="sname" id="sname" value="<?php if(isset($_GET['id'])) { echo $row['sname']; } ?>" placeholder="State Name" autocomplete='off'>
                                        <span id="snameError" class="text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upstatesbmt"; } else { echo "statesbmt" ;} ?>" id="statesbmt"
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
    function validateForm() {
        var stateName = document.getElementById("sname").value;
        var snameError = document.getElementById("snameError");
        var stateInput = document.getElementById("sname");
        
        if (stateName.trim() === "") {
            snameError.textContent = "Please enter state name....";
            snameError.style.color = "red"; 
            stateInput.style.border = "2px solid red"; 
            return false;
        } else {
            snameError.textContent = "";
            stateInput.style.border = "";
            return true;
        }
    }

    document.getElementById("sname").addEventListener("input", function() {
        var snameError = document.getElementById("snameError");
        var stateInput = document.getElementById("sname");
        
        if (this.value.trim() !== "") {
            snameError.textContent = "";
            stateInput.style.border = ""; 
        }
    });
</script>

