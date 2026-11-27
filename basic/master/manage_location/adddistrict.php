<?php
    require_once('../../auth.php');
    require_once('../../authadmin.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
?>
<?php
    if(isset($_POST['districtsbmt'])) {
        $sid = $_POST['sid'];
        $distname = mysqli_real_escape_string($con,$_POST['distname']);
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        
        $check=mysqli_query($con,"SELECT * FROM prj_district WHERE sid='$sid' AND distname='$distname' AND status != 6");
        $checkrows=mysqli_num_rows($check);
        
        if($checkrows>0) {
            $msg="District Already Exists....";
        } else { 
            //echo "INSERT INTO `prj_district`(`sid`,`distname`, `created_on`,created_by, `status`,`stage_no`) VALUES ('$sid','$distname','$created_on','$created_by','0','0')";exit;
            $query="INSERT INTO `prj_district`(`sid`,`distname`, `created_on`,`created_by`, `status`,`stage_no`) VALUES ('$sid','$distname','$created_on','$created_by','0','0')";
            $sql = mysqli_query($con , $query);
            
            if($sql) { 
                $last_inserted_id = mysqli_insert_id($con);
                // Insert data into prj_district_history_details
                $message = "District Name: $distname added successfully.";
                $hold_days = 0; 
                $remark = "Request Raised"; 
                $stage_no = 0; 
                $hold_end_date = "NULL";  
                $approve_status = 0; 
                $created_at = date("Y-m-d H:i:s");
                $history_query = "INSERT INTO `prj_district_history_details`(`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`) VALUES ('$last_inserted_id', '$message', '0', '$created_at', '$created_by', '$remark', '$stage_no', '$hold_end_date', '$approve_status')";
                
                $history_sql = mysqli_query($con, $history_query);
                
                if($history_sql) {
                    ///*******notification add*********///
                    $menuurl = "master/manage_location/mngdistrict.php";
                    $menuid = getMenuById($con,$menuurl);
                    $dept_id = getdeptid($con,$empid);
                    $stage_no = '0';
                    $status = '0';
                    $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
                    $status_type = "Added";
                    $last_id = '';
                    $page_url = "master/manage_location/mngdistrict.php";
                    $notmsg = "District Name: $distname $status_type By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
                    sendWfnotification($con,$notmsg,$last_id,"Manage District Details",'','',$employeeid,$page_url,$created_by);
                    /*notification */
                    echo "<script>alert('District Name Added Successfully.')</script>";
                    echo "<script>";
                    echo "document.location='mngdistrict.php'";
                    echo "</script>";  
                } 
            }
        }
    }
?>

<?php
    if(isset($_POST['updistrictsbmt'])) 
    {
        $id = $_GET['id'];
        $sid = $_POST['sid'];
        
        $distname = mysqli_real_escape_string($con,$_POST['distname']);
        
        $up_district = "UPDATE `prj_district` SET `sid`='$sid', `distname`='$distname', `status`='0' WHERE `id`='$id'";
        $up_district_sql = mysqli_query($con , $up_district);

        $message = "District Name: ".$distname." updated successfully. ";
        $created_at = date("Y-m-d H:i:s");
        $created_by = $_SESSION['ERP_SESS_ID'];
        $stage_no = '0';
        $approve_status = '0';
        $parent_id = $id;
        $remark = "Updated"; 
        
        $up_district_history_details = "INSERT INTO `prj_district_history_details` (`parent_id`, `message`, `created_at`, `created_by`,`remark`, `stage_no`, `approve_status`) VALUES ('$parent_id', '$message', '$created_at', '$created_by','$remark', '$stage_no', '$approve_status')";
        $up_district_history_details_sql = mysqli_query($con, $up_district_history_details);
        if($up_district_sql && $up_district_history_details_sql) {
            ///*******notification add*********///
            $menuurl = "master/manage_location/mngdistrict.php";
            $menuid = getMenuById($con,$menuurl);
            $dept_id = getdeptid($con,$empid);
            $stage_no = '0';
            $status = '0';
            $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
            $status_type = "Updated";
            $last_id = '';
            $page_url = "master/manage_location/mngdistrict.php";
            $notmsg = "District Name :". $distname . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
            sendWfnotification($con,$notmsg,$last_id,"Manage District Details",'','',$employeeid,$page_url,$created_by);
            /*notification */
            echo "<script>alert('District Name Updated Successfully.')</script>";
            echo "<script>";
            echo "document.location='mngdistrict.php'";
            echo "</script>";  
        }
    }
?>

<?php
    if(isset($_GET['id'])) 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `prj_district` WHERE `id`=".$id);
        $row = mysqli_fetch_array($fetch);
    }
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update District :"; } else { echo "Add District :" ;} ?></h4>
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
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" autocomplete="off" onsubmit="return validateForm();">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="pname">State Name:</label>
                                        <select name="sid" id="sid" class="form-control select2">
                                            <option value="">--Select State--</option>
                                            <?php
                                            $prjqry = "SELECT * FROM prj_state WHERE `status`  ='1' ORDER BY id ASC"; 
                                            $fetprjqry=mysqli_query($con,$prjqry);
                                            
                                            if(mysqli_num_rows($fetprjqry) > 0){
                                                while ($getprj = mysqli_fetch_object($fetprjqry)){
                                                    if(isset($_GET['id'])){
                                                        ?>
                                                        <option value="<?php echo $getprj->id ; ?>" <?php if($getprj->id == $row['sid']){ echo "selected";}?> ><?php echo $getprj->sname; ?></option>
                                                        <?php
                                                    }else{
                                                        echo '<option value="'. $getprj->id . '">' . $getprj->sname .'</option>';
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
                                        <label for="distname">District Name:</label>
                                        <input type="text" class="form-control" name="distname" id="distname" value="<?php if(isset($_GET['id'])) { echo $row['distname']; } ?>" placeholder="District Name" autocomplete='off'>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updistrictsbmt"; } else { echo "districtsbmt" ;} ?>" id="districtsbmt"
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
        var sid = document.getElementById('sid').value;
        var distname = document.getElementById('distname').value;
        if (sid == '') {
            showError('sid', 'Please fill in the Select State field.');
            return false;
        }

        if (distname == '') {
            showError('distname', 'Please enter District name.');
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

    $('#sid, #distname').on('input', function() {
        var fieldId = $(this).attr('id');
        clearError(fieldId);
    });
</script>