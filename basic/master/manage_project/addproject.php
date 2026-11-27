<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  require_once('../../new_header.php');
  include('../../approvalmatrixfunction.php');
  include_once('../../workflownotif.php');
  include_once("../../erp_reports/all_activity/function.php");
?>
  <title><?php if(isset($_GET['id'])) { echo "Update Project :"; } else { echo "Add Project :" ;} ?> : Suryam Group</title>
<?php
  $module = "Master Project";
  $sub_module = "Add Project";
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $menuid = $_GET['menuid']; //- get meni id 

  if(isset($_POST['prjsbmt'])){ // Add query

    $pname = mysqli_real_escape_string($con,$_POST['pname']);
    $ptype = $_POST['ptype'];
    $ptype_org = $_POST['ptype_org'];
    $created_on = date('Y-m-d H:i:s');
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $check=mysqli_query($con,"SELECT * from prj_project where pname='$pname' and ptype='$ptype'");
    $checkrows=mysqli_num_rows($check);
    if($checkrows>0) {
    $msg="Project Already Exists....";
    } else {  

      $query="INSERT INTO `prj_project` (`pname`, `ptype`, `ptype_org`,`created_on`, `created_by`,`status`,`stage_no`,`approv_by`) VALUES ('$pname', '$ptype', '$ptype_org','$created_on', '$sessionid', '0', '0', '0')";

      $sql = mysqli_query($con , $query);
      //- insert history table-
      if($sql) {
        $last_id = mysqli_insert_id($con);                
        $message = "Project Name: $pname added successfully."; 
        $apvl_stage = 0;  
        $remark = 'Request Raised'; 
        $approve_status = 0;

        $histry_sql = mysqli_query($con, "INSERT INTO `prj_project_apvl_histry`(`prj_id`, `apvl_stage`, `message`, `apvl_id`, `ip_address`,`remark`, `approve_status`, `created_on`) VALUES ('$last_id','$apvl_stage','$message','$sessionid','$ip_address','$remark','$approve_status','$created_on')" );

        //$msg="Project Name Added Successfully."; 
        if($histry_sql) {
          //- notification --//
              $get_tbl = "prj_project_apvl_histry";
              $frngky = "prj_id";
              $main_id = "id";
              $frntbl_app = "apvl_id";
              $frntbl_sts = "approve_status";
              $frntbl_stg = "apvl_stage";
              $req_amount = '';
            $page_url = "master/manage_project/mngproject.php";
            $dept_id = getdeptid($con,$sessionid);
            $stage_no = '0';
            $status = '0';
            //$employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
            $employeeid = getapprover($con, $menuid, $stage_no, $status, "", "", $dept_id, $req_amount, $sessionid, $get_tbl, $frngky, $main_id, $frntbl_sts, $frntbl_stg, $frntbl_app, $ptype_org,'','');
            $status_type = "Added";
            $notmsg = "Project Name :". $pname ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
            sendWfnotification($con,$notmsg,$last_id,"Manage Project Details",'','',$employeeid,$page_url,$sessionid);
            //-- notification --/
            echo "<script>alert('Project Details Submitted Successfully.');window.location.replace('mngproject.php');</script>";
            $sts_dtls = "Raised"; 
            $module_dtls = "master/manage_project/view_proj.php?id=" . $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
            
        }
      }
    }
  }
?>

<?php 
  if(isset($_POST['upprjsbmt'])){ // Update query
  
    $id = $_GET['id'];
    $pname = mysqli_real_escape_string($con,$_POST['pname']);
    $ptype = $_POST['ptype'];
    if($ptype == "Corporate")$ptype_org ="";
    else $ptype_org = $_POST['ptype_org'];

    $ip_address = $_SERVER['REMOTE_ADDR'];
    $created_on = date('Y-m-d H:i:s');
    //$updt_prj="UPDATE `prj_project` SET `pname`='$pname',`ptype`='$ptype', `ptype_org`='$ptype_org'WHERE `id` = $id";
    $updt_prj="UPDATE `prj_project` SET `pname`='$pname',`ptype`='$ptype',`ptype_org`='$ptype_org',`status`='0',`stage_no`='0',`approv_by`='0' WHERE `id` = '$id' ";

    $upsql = mysqli_query($con , $updt_prj);
    if($upsql) { 
      //$msg="Project Name Updated Successfully.";
      $last_id = $id;                
      $message = "Project Name: $pname Updated successfully."; 
      $apvl_stage = 0;  
      $remark = 'Updated'; 
      $approve_status = 7;

      $histry_sql = mysqli_query($con, "INSERT INTO `prj_project_apvl_histry`(`prj_id`, `apvl_stage`, `message`, `apvl_id`, `ip_address`,`remark`, `approve_status`, `created_on`) VALUES ('$last_id','$apvl_stage','$message','$sessionid','$ip_address','$remark','$approve_status','$created_on')" );

      //$msg="Project Name Added Successfully."; 
      if($histry_sql) {
        //- notification --//
          $get_tbl = "prj_project_apvl_histry";
          $frngky = "prj_id";
          $main_id = "id";
          $frntbl_app = "apvl_id";
          $frntbl_sts = "approve_status";
          $frntbl_stg = "apvl_stage";
          $req_amount = '';
          $page_url = "master/manage_project/mngproject.php";
          $dept_id = getdeptid($con,$sessionid);
          $stage_no = '0';
          $status = '0';
          //$employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
          $employeeid = getapprover($con, $menuid, $stage_no, $status, "", "", $dept_id, $req_amount, $sessionid, $get_tbl, $frngky, $main_id, $frntbl_sts, $frntbl_stg, $frntbl_app, $ptype_org,'','');
          $status_type = "Updated";
          $notmsg = "Project Name :". $pname ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
          sendWfnotification($con,$notmsg,$last_id,"Manage Project Details",'','',$employeeid,$page_url,$sessionid);
          //-- notification --/
          echo "<script>alert('Project Details Submitted Successfully.');window.location.replace('mngproject.php');</script>";
          $sts_dtls = "Updated"; 
            $module_dtls = "master/manage_project/view_proj.php?id=" . $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
          
      }
    }
  }
?>


<?php
  if(isset($_GET['id'])){ // Fetch query w.r.t `id` 
  
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `prj_project` where `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

  <script>
    // Form Validation
    $(document).ready(function(){
      
      $("#prjsbmt").click(function(){
        
      var pname = $("#pname").val();
      var ptype = $("#ptype").val();
      var ptype_org = $("#ptype_org").val();

      // Checking for Blank Fields.

      if(pname ==''){
      $('#pname').css("border","2px solid #ec1313");
      alert("Enter the Project Name");
      $('#pname').focus();
      return false;
      } else if(ptype ==''){
      $('#pname').css("border","1px solid #D3D3D3");
      $('#ptype').css("border","2px solid #ec1313");
      alert("Enter Project Type");
      $('#ptype').focus();
      return false;
      }
      else if(ptype =='RESCO' && ptype_org==''){
      $('#pname,#ptype').css("border","1px solid #D3D3D3");
      $('#ptype_org').css("border","2px solid #ec1313");
      alert("Select Organization");
      $('#ptype').focus();
      return false;
      }
      else {
        return true;
      }

      });
    });
  </script>
  <script>
    $(function() {
      $('#orgdiv').hide();
      $('#ptype').change(function(){
        if(($('#ptype').val()=='RESCO') || ($('#ptype').val()=='EPC')){
          $('#orgdiv').show();
        }else{
          $('#orgdiv').hide();
        }
      });
    });
    <?php 
    if(isset($_GET['id'])) 
    {
      ?>
      $(function() {
        //$('#orgdiv1').hide();
        if(($('#ptype').val()=='RESCO') || ($('#ptype').val()=='EPC'))
        {
          $('#orgdiv').show();
        }else{
          $('#orgdiv').hide();
        }
      });
      <?php
    }
    ?>
  </script>
  <div id="page-wrapper">
    <section class="top-sec">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3 class="alert-success p-3"><?php if(isset($_GET['id'])) { echo "Update Project :"; } else { echo "Add Project :" ;} ?></h3>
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
                        <input type="text" class="form-control" name="pname" id="pname" value="<?php if(isset($_GET['id'])) { echo $row->pname; } ?>" placeholder="Project Name" autocomplete='off'>
                      </div>
                    </div>
                    <div class="col-lg-3">              
                      <div class="form-group">
                        <label for="ptype">Project Type</label>
                        <select name="ptype" id="ptype" class="form-control">
                          <?php
                          if(isset($_GET['id'])){ 
                            echo "<option value='$row->ptype'>$row->ptype</option>";
                          }
                          ?>
                          <option value="">Select Type</option>
                          <option value="EPC">EPC</option>
                          <option value="RESCO">RESCO</option>
                          <option value="Corporate">Corporate</option>
                          <option value="Sales">Sales</option>
                        </select>
                      </div>
                    </div>
                    <!-- <div class="col-lg-4" id="<?php if(!isset($_GET['id'])){ echo 'orgdiv';} else{ echo 'orgdiv1'; } ?>"> -->    
                    <div class="col-lg-4" id="orgdiv">    
                      <div class="form-group">
                        <label for="Organization">Organization:</label>
                        <select name="ptype_org" id="ptype_org" class="form-control">
                          <option value="">---Select Org---</option>
                            <?php
                            $sorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status='1'") or die(mysqli_error($con));
                            $selected = "selected";
                            while($ftchorg = mysqli_fetch_object($sorg))
                            {
                              if(isset($_GET['id']))
                              {
                                ?>
                                <option value="<?php echo $ftchorg->id; ?>" <?php if($row->ptype_org == $ftchorg->id){ echo $selected;}?> ><?php echo $ftchorg->organisation;?></option>
                                <?php
                              }else{
                                echo "<option value='".$ftchorg->id."'>".$ftchorg->organisation."</option>";
                              }
                            } ?>

                          </select>
                      </div>
                    </div>
                    <div class="col-lg-12"> 
                      <div class="form-group">
                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjsbmt"; } else { echo "prjsbmt" ;} ?>" id="prjsbmt"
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
     
 