<?php
   require_once('../auth.php');
   require_once('../config.php');
   require_once '../new_header.php'; 
   include('../approvalmatrixfunction.php');
   include_once('../workflownotif.php');
?>

<?php
    if(isset($_POST['locsbmt'])) // Add query
    {
      $lname = $_POST['lname'];
      $loc_type = $_POST['loc_type'];
      $created_on = date('Y-m-d H:i:s');
      $created_by=$_SESSION['ERP_SESS_ID'];
      $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

      $query = "INSERT INTO `hr_location` (`lname`, `created_on`, `created_by`,`app_status`, `stage`, `loc_type`, `status`) VALUES ('$lname', '$created_on', '$created_by', '0', '0', '$loc_type', '1')";
        $sql = mysqli_query($con , $query);

          $last_id = mysqli_insert_id($con);

        $sql2 = mysqli_query($con , "INSERT INTO `hr_location_history` (`lo_id`, `action_by`, `status`, `app_status`, `created_on`,`ip_add`) 
             VALUES ('$last_id', '$created_by', '1', '0', '$created_on','$ip_address')");
       

        if ($sql) {
                //=========Work Flow Notification============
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
             saveNotice($con, $last_id, "Location Details", '',"master_hr/approval_mngloc.php?lo_type=pending",'', $notificationmsg, $reciever, $sessionid, $created_on);
             //=========Work Flow Notification============
             
               echo "<script>alert('Manage Place Added and notification send Successfully.');window.location.replace('user_mngloc.php?lo_type=user_all');</script>";
           
        } else {
            echo "<script>
                    alert('Location Name is Already Exist');
                    window.location.href = 'new_addloc.php';
                  </script>";
        }
    } 

?>

  <div id="page-wrapper">
      <section class="top-sec">
         <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Add Location 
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
                           <input type="text" class="form-control" name="lname" id="lname" value="" placeholder="Location Name" autocomplete='off'>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="pname">Location Type</label>
                           <select name="loc_type" id="loc_type" class="form-control select2">
                              <option value="">SELECT LOCTION TYPE</option>
                              <option value="office">Office</option>
                              <option value="project">Project</option>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-md-6">    
                        <div class="form-group mb-0 mt-3">
                            <input type="submit" name="locsbmt" id="locsbmt" value="ADD" class="btn btn-primary btn-xs fw-bolder">   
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


   
  




