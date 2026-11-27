<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  require_once('../../new_header.php');
  include('../../approvalmatrixfunction.php');
  include_once('../../workflownotif.php');
  include_once("../../erp_reports/all_activity/function.php");
?>
  <title><?php if(isset($_GET['id'])) { echo "Update Sub-Project :"; } else { echo "Add Sub-Project :" ;} ?> : Suryam Group</title>
<?php
   $module = "Master Project";
  $sub_module = "Add SubProject";
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $menuid = $_GET['menuid']; //- get meni id 
  $ip_address = $_SERVER['REMOTE_ADDR']; //- ip address 

  if(isset($_POST['subprjsbmt'])){ // Add query

    $pid = $_POST['pid'];
    $spname = mysqli_real_escape_string($con,$_POST['spname']);
    $created_on = date('Y-m-d H:i:s');
    $check=mysqli_query($con,"SELECT * FROM prj_subproject WHERE `spname`='$spname' and `pid`='$pid'");
    $checkrows=mysqli_num_rows($check);
    if($checkrows>0) {
        $msg="Sub Project Already Exists....";
    } else { 
        $query="INSERT INTO `prj_subproject` (`pid`, `spname`, `created_on`, `created_by`,`status`,`stage_no`,`approv_by`) VALUES ('$pid', '$spname', '$created_on', '$sessionid', '0', '0', '0')";

      $sql = mysqli_query($con , $query);
      //- insert history table-
      if($sql) {
        $last_id = mysqli_insert_id($con);                
        $message = "Sub Project Name: $spname added successfully."; 
        $apvl_stage = 0;  
        $remark = 'Request Raised'; 
        $approve_status = 0;

        $histry_sql = mysqli_query($con, "INSERT INTO `prj_subproject_apvl_histry`(`subprjid`, `apvl_stage`, `message`, `apvl_id`, `ip_address`,`remark`, `approve_status`, `created_on`) VALUES ('$last_id','$apvl_stage','$message','$sessionid','$ip_address','$remark','$approve_status','$created_on')" );

        //$msg="Sub Project Name Added Successfully."; 
        if($histry_sql) {
          //- notification --//
          $get_tbl = "prj_subproject_apvl_histry";
          $frngky = "subprjid";
          $main_id = "id";
          $frntbl_app = "apvl_id";
          $frntbl_sts = "approve_status";
          $frntbl_stg = "apvl_stage";
            $page_url = "master/manage_project/mngsubproject.php";
            $dept_id = getdeptid($con,$sessionid);
            $stage_no = '0';
            $status = '0';
            $employeeid = getapprover($con,$menuid,$stage_no,$status,$pid,$last_id,$dept_id,"",$sessionid,$get_tbl, $frngky, $main_id, $frntbl_sts, $frntbl_stg, $frntbl_app, '','','');
            $status_type = "Added";
            $notmsg = "Sub Project Name :". $spname ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
            sendWfnotification($con,$notmsg,$last_id,"Manage Sub Project Details",'','',$employeeid,$page_url,$sessionid);
            $sts_dtls = "Raised"; 
           $module_dtls = "master/manage_project/view_subproject.php?id=" . $last_id . " " . $menuid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
            //-- notification --/
            echo "<script>alert('Sub-Project Name Added Successfully.');window.location.replace('mngsubproject.php');</script>";
            
        }
      }
    }
  }
?>

<?php 
  if(isset($_POST['upsubprjsbmt'])){ // Update query
  
    $id = $_GET['id'];
    $pid = $_POST['pid'];
    $spname = mysqli_real_escape_string($con,$_POST['spname']);
    $created_on = date('Y-m-d H:i:s');

    $updt_prj="UPDATE `prj_subproject` SET `pid`='$pid',`spname`='$spname',`status`='0',`stage_no`='0',`approv_by`='0' WHERE `id` = '$id' ";

    $upsql = mysqli_query($con , $updt_prj);
    if($upsql) { 
      //$msg="Sub Project Name Updated Successfully.";
      $last_id = $id;                
      $message = "Sub Project Name: $spname Updated successfully."; 
      $apvl_stage = 0;  
      $remark = 'Updated'; 
      $approve_status = 7;

      $histry_sql = mysqli_query($con, "INSERT INTO `prj_subproject_apvl_histry`(`subprjid`, `apvl_stage`, `message`, `apvl_id`, `ip_address`,`remark`, `approve_status`, `created_on`) VALUES ('$last_id','$apvl_stage','$message','$sessionid','$ip_address','$remark','$approve_status','$created_on')" );

      //$msg="Sub Project Name Added Successfully."; 
      if($histry_sql) {
          $get_tbl = "prj_subproject_apvl_histry";
          $frngky = "subprjid";
          $main_id = "id";
          $frntbl_app = "apvl_id";
          $frntbl_sts = "approve_status";
          $frntbl_stg = "apvl_stage";
        //- notification --//
          $page_url = "master/manage_project/mngsubproject.php";
          $dept_id = getdeptid($con,$sessionid);
          $stage_no = '0';
          $status = '0';
          $employeeid = getapprover($con,$menuid,$stage_no,$status,$pid,$last_id,$dept_id,"",$sessionid,$get_tbl, $frngky, $main_id, $frntbl_sts, $frntbl_stg, $frntbl_app, '','','');
          $status_type = "Updated";
          $notmsg = "Sub Project Name :". $pname ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
          sendWfnotification($con,$notmsg,$last_id,"Manage Sub Project Details",'','',$employeeid,$page_url,$sessionid);
          //-- notification --/
          echo "<script>alert('Sub-Project Name Updated Successfully.');window.location.replace('mngsubproject.php');</script>";
             $sts_dtls = "Updated"; 
            $module_dtls = "master/manage_project/view_subproject.php?id=" . $last_id . " " . $menuid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
          
      }
    }
  }
?>


<?php
  if(isset($_GET['id'])){ // Fetch query w.r.t `id` 
  
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `prj_subproject` where `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

  <script>
    // Form Validation
    $(document).ready(function(){
      
      $("#subprjsbmt").click(function(){
        
      var pid = $("#pid").val();
      var spname = $("#spname").val();

      // Checking for Blank Fields.
      if(pid ==''){
        $("#errormsg").text("! Please Select the Project Name.");
        $("#errormsg").show().delay(6000).fadeOut();
        $("#pid").focus();
      return false;
      } else if(spname ==''){
        $("#errormsgsub").text("! Please Enter Sub-Project Name.");
        $("#errormsgsub").show().delay(6000).fadeOut();
        $("#spname").focus();
        return false;
      }
      else {
        return true;
      }

      });
    });
  </script>
  <div id="page-wrapper">
    <section class="top-sec">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3 class="alert-success p-3"><?php if(isset($_GET['id'])) { echo "Update Sub Project :"; } else { echo "Add Sub Project :" ;} ?></h3>
        <div class="list_icon text-right mb-2">
          <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
        </div>
      </div>
      <!-- /.row -->
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
            <div class="panel-body p-1">
              <form name="form" method="post" class="forms-sample">
                <fieldset>
                  <legend><h5><b><?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?></b></h5></legend>  
                  <div class="col-lg-12">
                    <div class="col-lg-5">        
                      <div class="form-group">
                        <label for="pname">Project Name</label>
                          <select name="pid" class="form-control select2" id="pid" required>
                            <?php
                              $prjqry = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE `status`='1' ORDER BY `id` ASC");
                              echo '<option value="">--Select Project--</option>';  
                              if($prjqry->num_rows > 0){
                                while ($getprj = $prjqry->fetch_object()){ 
                                  $selected = ( ($row->pid == $getprj->id) ) ? 'selected' : '';
                                  echo '<option value="'. $getprj->id.'" '.$selected.'>' . $getprj->pname .'</option>';
                                }
                              }
                            ?>
                          </select>
                      </div>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" align="center">
                        <strong id="errormsg" style="color:red;font-size: 12px;display:none;"></strong>
                      </div>
                    </div>
                    <div class="col-lg-5">              
                      <div class="form-group">
                        <label for="pname">Sub-Project Name</label>
                        <input type="text" class="form-control" name="spname" id="spname" value="<?php if(isset($_GET['id'])) { echo $row->spname; } ?>" placeholder="Sub-Project Name" autocomplete='off'>
                      </div>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" align="center">
                        <strong id="errormsgsub" style="color:red;font-size: 12px;display:none;"></strong>
                      </div>
                    </div> 
                    <div class="col-lg-12"> 
                      <div class="form-group">
                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upsubprjsbmt"; } else { echo "subprjsbmt" ;} ?>" id="subprjsbmt"
                        value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
                      </div>
                    </div>
                  </div>
                </fieldset> 
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
     
 