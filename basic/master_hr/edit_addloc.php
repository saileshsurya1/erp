<?php
   require_once('../auth.php');
   require_once('../config.php');
   require_once '../new_header.php';
   include('../approvalmatrixfunction.php');
   include_once('../workflownotif.php'); 
?>


<?php 
    if(isset($_POST['uplocsbmt'])) // Update query
    {
    $id = $_GET['id'];
    $lname = $_POST['lname'];
    $loc_type = $_POST['loc_type'];
    $created_on = date('Y-m-d H:i:s');
    $created_by=$_SESSION['ERP_SESS_ID'];
    $ip_address = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];

    $up="UPDATE `hr_location` SET `lname`='$lname',`loc_type`='$loc_type',`app_status`='0',`stage`='0' WHERE `id`=".$id;

    $upsql = mysqli_query($con , $up);

    $upsql2 = mysqli_query($con , "INSERT INTO `hr_location_history` (`lo_id`, `action_by`, `status`, `app_status`, `created_on`,`ip_add`) 
           VALUES ('$id', '$created_by', '1', '0', '$created_on','$ip_address')");



    if($upsql) 
    {       //=========Work Flow Notification============
             $created_on = date('Y-m-d H:i:s');
             $page_url = "master_hr/new_mngloc.php?lo_type=all";
             $menuid = getMenuById($con,$page_url);
             $sessionid = $_SESSION['ERP_SESS_ID'];
             $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
             $efqcr = mysqli_query($con, $eqcr);
             $egqcr = mysqli_fetch_object($efqcr);
             $created_by = $egqcr->fullname;
             $stage_no = 0;
             $status = 0;
             $sessionid = $_SESSION['ERP_SESS_ID'];
             $deptid = getdeptid($con,$sessionid);
             $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
             
             $notificationmsg = " Location name ".$lname." is created by ".$created_by." under Location details waiting for 1st stage approval in your side."; //notification msg
      
             // sendWfnotification($con, $notificationmsg, $last_id, "Location Details", '', '',  $reciever, "master_hr/approval_mngloc.php", $sessionid);
             saveNotice($con, $id, "Location Details", '',"master_hr/approval_mngloc.php?lo_type=pending",'', $notificationmsg, $reciever, $sessionid, $created_on);
             //=========Work Flow Notification============
             
           
             echo "<script>alert('Manage Place updated and notification send Successfully.');window.location.replace('user_mngloc.php?lo_type=user_all');</script>";
         
      } 
    }
?>

<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT lname,loc_type FROM `hr_location` where `id`=".$id);
    $row = mysqli_fetch_array($fetch);
    }
?>

  <div id="page-wrapper">
      <section class="top-sec">
         <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Update Location
                 <span class="float-right list_icon mt-1">
                     <a href="new_mngloc.php" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
         </div>
         <div class="row">
            <form name="form" method="post" class="forms-sample">
               <div class="form-row">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group ">
                           <label for="pname">Location Name</label>
                           <input type="text" class="form-control" name="lname" id="lname" value="<?php if(isset($_GET['id'])) { echo $row['lname']; } ?>" placeholder="Location Name" autocomplete='off'>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="pname">Location Type</label>
                           <select name="loc_type" id="loc_type" class="form-control select2">
                              <?php if(isset($_GET['id'])) {   ?>
                              <option value="<?php  echo $row['loc_type']; ?>" ><?php  echo $row['loc_type']; ?></option>
                              <?php }?>
                              <option value="">SELECT LOCTION TYPE</option>
                              <option value="office">Office</option>
                              <option value="project">Project</option>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-md-6">    
                        <div class="form-group mb-0 mt-3">
                            <input type="submit" name="uplocsbmt" id="locsbmt" value="UPDATE" class="btn btn-primary btn-xs fw-bolder"> 
                             
                        </div>
                     </div>
               </div>
            </form>
         </div>
      </section>           
  </div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>
<script>
    // Form Validation
    $(document).ready(function(){
        
    $("#locsbmt").click(function(){
        
    var lname = $("#lname").val();
    var loc_type = $("#loc_type").val();
    // Checking for Blank Fields.

    if(lname ==''){
    $('#lname').css("border","1px solid #ec1313");
    alert("Enter the Location Name");
    $('#lname').focus();
    return false;
    } 

    if(loc_type ==''){
        $('#lname').css("border","1px solid #D3D3D3");
        $('#loc_type').css("border","1px solid #ec1313");
            alert("Enter the Location Type");
            $('#loc_type').focus();
            return false;
    }
    else {
        return true;
    }

    });
    });
</script>


   
  




