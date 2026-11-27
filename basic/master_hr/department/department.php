<?php
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   require_once '../../new_header.php';
?>

<?php
if(isset($_POST['deptsbmt'])) { // Add query

    //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $url = "master_hr/department/approval_mngdept.php?dept_type=pending";
    $menuid = getMenuById($con, $url);
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $stage_no = 0;
    $status = 0;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $deptid = getdeptid($con, $sessionid);
    $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '');
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

    $dept_name  = mysqli_real_escape_string($con,$_POST['dept_name']);
    $remark = mysqli_real_escape_string($con,$_POST['remark']);
    $created_on = date('Y-m-d H:i:s');
    $query      = mysqli_query($con , "INSERT INTO `hr_department`(`dept_name`, `app_status`, `stage`, `created_by`, `created_on`, `status`) VALUES ('$dept_name','0','0','$sessionid','$created_on','1')");
    $last_id = mysqli_insert_id($con);
   
    if($query) {

         $sql2 = mysqli_query($con, "INSERT INTO `hr_department_msg_dtls`(`dept_id`,`action_by`,`status`,`app_status`,`created_on`,`ip_add`,`msg`)VALUES ('$last_id','$sessionid','1','0','$created_on','$ip_address','$remark')");

       $notificationmsg = "Department Name ".$dept_name." is created by " . $created_by . "is waiting for 1st stage approval in your side."; //notification
       saveNotice($con, $last_id, "Manage Department", '', "master_hr/department/approval_mngdept.php?dept_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);

      echo "<script>alert('Department Name Added Successfully.');window.location.replace('user_department.php?dept_type=user_all');</script>";
    }
}

////////////////////////// Update query /////////////////////////////////////
if(isset($_POST['updeptsbmt'])) { 

    //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $url = "master_hr/department/approval_mngdept.php?dept_type=pending";
    $menuid = getMenuById($con, $url);
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $stage_no = 0;
    $status = 0;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $deptid = getdeptid($con, $sessionid);
    $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '');
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

    $id = $_GET['id'];
    $dept_name  = mysqli_real_escape_string($con,$_POST['dept_name']);
    $remark = mysqli_real_escape_string($con,$_POST['remark']);

    // echo $id."----".$dept_name."----".$remark;exit();


    $up = mysqli_query($con ,"UPDATE `hr_department` SET `dept_name`='$dept_name',`app_status` = '0',`stage` = '0' WHERE `id`=$id");
    
    if($up) { 

         $notificationmsg = "Role and Responsibility".$unique_id." is Edited by " . $created_by . "is waiting for 1st stage approval in your side."; //notification 
         $sql2 = mysqli_query($con, "INSERT INTO `hr_department_msg_dtls`(`dept_id`,`action_by`,`status`,`app_status`,`created_on`,`ip_add`,`msg`)VALUES ('$id','$sessionid','1','0','$created_on','$ip_address','$remark')");

         $notificationmsg = "Department Name ".$dept_name." is updated by " . $created_by . "is waiting for 1st stage approval in your side."; //notification
         saveNotice($con, $id, "Manage Department", '', "master_hr/department/approval_mngdept.php?dept_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);

       echo "<script>alert('Department Name Update Successfully.');window.location.replace('user_department.php?dept_type=user_all');</script>";
    }
}

//////////////////////// Fetch query w.r.t `id`/////////////////////////////////////////
if(isset($_GET['id'])) {  
   $id = $_GET['id'];
   $fetch = mysqli_query($con,"SELECT dept_name FROM `hr_department` where `id`=$id");
   $row = mysqli_fetch_object($fetch);
    
}

?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">
               <?php 
                   if (isset($_GET['id'])) {
                       echo "Update Department";
                   } else {
                       echo "Add Department";
                   }
               ?>
                 <span class="float-right list_icon mt-1">
                     <a href="" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
         </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form class="form-row" method="POST" action="">
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="dept_name">Department Name</label>
                                 <input type="text" class="form-control" name="dept_name" id="dept_name" value="<?php if (isset($_GET['id'])){ echo $row->dept_name; } ?>" placeholder="Department Name" autocomplete='off'>
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="remark">Remark</label>
                                 <textarea type="text" class="form-control" name="remark" id="remark" value="" placeholder="Enter Remark" autocomplete='off' required></textarea>
                              </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                               <div class="pull-right">
                                   <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updeptsbmt"; } else { echo "deptsbmt" ;} ?>" id="deptsbmt" class="btn btn-success">
                              </div>
                           </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
// Form Validation
$(document).ready(function(){
    $("#deptsbmt").click(function(){
        var dept_name = $("#dept_name").val();
        if(dept_name =='') {
            $('#dept_name').css("border","2px solid #ec1313");
            alert("Enter the Department Name");
            $('#dept_name').focus();
            return false;
        } else {
        	return true;
        }
    });
});



</script>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>