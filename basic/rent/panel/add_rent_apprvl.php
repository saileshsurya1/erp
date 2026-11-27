<?php 
//======================================================================================
# Module Name: Rent Module
# Page Name: add_rent_apprvl.php
# About Page: This page is used for Rent Request page.
# Creation By: *****
# Creation Date: *****
# Modification By: Gayatri Gochhayat
# Modification Date: 2022-08-11
# Linked Page(s): validationfunction.php etc
# Database Tables: rent_approval, mstr_rate_rqst_type,rent_approval_terms,prj_project,prj_subproject etc
//======================================================================================

require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('securityfunctions.php');
include('../../approvalmatrixfunction.php');
include_once "../../erp_reports/all_activity/function.php";
$db = new securityfunctions($con);

date_default_timezone_set('Asia/Kolkata');
$datetime = date('Y-m-d H:i:s');
// Add rent approval insert section
if(isset($_POST['rentaprvl'])){
  $prj_type = mysqli_real_escape_string($con,$_POST['prj_type']);
  $last_id_qry = mysqli_query($con,"SELECT `req_no_rt` FROM `rent_approval` order by `id` DESC limit 1;");
  $count = mysqli_num_rows($last_id_qry);
  if($count >= 1 ) {
    $get_last_id = mysqli_fetch_object($last_id_qry);
    $req_auto_id = $get_last_id->req_no_rt;
    $get_last = explode("/", $req_auto_id);
    $inc_id= $get_last[1]+1;
  } 
  else {
    $inc_id = '1';
  }
  $req_no_rt = 'RT/'.$inc_id;
  $req_no_rt_by = $_SESSION['ERP_SESS_ID'];      
  $rent_type = mysqli_real_escape_string($con,$_POST['rent_type']);
  $purpose = mysqli_real_escape_string($con,$_POST['purpose']);
  $prj_id = mysqli_real_escape_string($con,$_POST['prj_id']);
  $sub_prj_id = mysqli_real_escape_string($con,$_POST['sub_prj_id']);
  $rate = mysqli_real_escape_string($con,$_POST['rate']);
  $mode = mysqli_real_escape_string($con,$_POST['mode']);
  $orgnist = mysqli_real_escape_string($con,$_POST['orgnist']);

    //14-10-26 start
    $plot_no = mysqli_real_escape_string($con, $_POST['plot_no']);
    $pin = mysqli_real_escape_string($con, $_POST['pin']);
    $location = mysqli_real_escape_string($con, $_POST['location']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $state = mysqli_real_escape_string($con, $_POST['state']);
    $land_mark = mysqli_real_escape_string($con, $_POST['land_mark']);
    $owner_property_address = mysqli_real_escape_string($con, $_POST['owner_property_address']);
    //14-10-26 end

  if($rent_type == 'Machine') {
    $machine_type= mysqli_real_escape_string($con,$_POST['machine_type']);
    $house_type ='0';
    $house_position = '0';
    $locality = mysqli_real_escape_string($con,$_POST['locality']);
  }else{
    $machine_type= '0';
    $house_type = mysqli_real_escape_string($con,$_POST['house_type']); 
    $house_position = mysqli_real_escape_string($con,$_POST['house_position']);
    $locality = mysqli_real_escape_string($con,$_POST['locality']);
  }
  $owner_id = mysqli_real_escape_string($con,$_POST['owner_id']);
  $owner_cntct_no = mysqli_real_escape_string($con,$_POST['owner_cntct_no']);
  $owner_alt_no = mysqli_real_escape_string($con,$_POST['owner_alt_no']);
  $owner_email = mysqli_real_escape_string($con,$_POST['owner_email']);
  $owner_addrs = mysqli_real_escape_string($con,$_POST['owner_addrs']);
  $no_of_stgs = 0;
  $current_stage = 0;
  $next_stage = 0;
  $created_on =  date('Y-m-d H:i:s');
  $unique_id = date('Ymdhis');
  $owner_name = 0;
  $cncl_by_id = 0;
  $rejc_flag = 0;
  $rejc_by_id = 0;
  $current_no_of_stages=0;
  $apprval_flag = 0;
  $stage_no = 0;
  $check_status = 0;
  $ip_address = getUserIpAddr();
  $sql = mysqli_query($con,"INSERT INTO `rent_approval`(`req_no_rt`,`req_no_rt_by`,`prj_type`, `rent_type`, `purpose`, `prj_id`, `sub_prj_id`,`orgnist`, `rate`, `mode`, `machine_type`, `house_type`, `house_position`, `locality`, `owner_id`, `owner_cntct_no`, `owner_alt_no`, `owner_email`, `owner_addrs`,`no_of_stgs`,`current_stage`,`next_stage`,`created_on`, `unique_id`, `status`,`owner_name`,`cncl_by_id`,`rejc_flag`,`rejc_by_id`,`current_no_of_stages`,`apprval_flag`,`stage_no`,`check_status`,	`ip_address`, `plot_no`, `pin`, `location`, `city`, `state`, `land_mark`, `address`) VALUES ('$req_no_rt','$req_no_rt_by','$prj_type', '$rent_type', '$purpose', '$prj_id', '$sub_prj_id','$orgnist', '$rate', '$mode', '$machine_type', '$house_type', '$house_position', '$locality', '$owner_id', '$owner_cntct_no', '$owner_alt_no', '$owner_email', '$owner_addrs','$no_of_stgs','$current_stage','$next_stage','$created_on', '$unique_id', '1','$owner_name','$cncl_by_id','$rejc_flag','$rejc_by_id','$current_no_of_stages','$apprval_flag','$stage_no','$check_status','$ip_address','$plot_no','$pin','$location','$city','$state','$land_mark','$owner_property_address')");
   //14-10-26 added , `plot_no`, `pin`, `location`, `city`, `state`, `land_mark`, `address`
    $last_insert_id = mysqli_insert_id($con);
  if($sql) {
    $cnt = count($_POST['terms_condtn']);
    for($i=0; $i<$cnt; $i++) {
      $terms_condtn = mysqli_real_escape_string($con,$_POST['terms_condtn'][$i]);
      $trm_ins = mysqli_query($con,"INSERT INTO `rent_approval_terms`(`terms_condtn`, `status`, `unique_id`) VALUES ('$terms_condtn', '1', '$unique_id')");
    }
    // Add rent approval insert section END
  }
  if($last_insert_id){
    // Add rent approval insert history
    $field_1['rent_req_id'] = $last_insert_id ; 
    $field_1['stage_name'] = 0; 
    $field_1['stage_no'] = 0; 
    $field_1['approved_by'] = $_SESSION['ERP_SESS_ID']; 
    $field_1['created_on'] = date('Y-m-d H:i:s');  
    $field_1['status'] = 0;  
    $field_1['message'] = "Rent No: $req_no_rt Has Been Added Successfully";
    $field_1['check_status'] = 0 ; 
    $field_1['hold_days'] = 0 ; 
    $field_1['remark'] =  "Request Raised";
    $field_1['group_id'] =  1;
    $field_1['hold_end_date'] = "0000-00-00";
    $field_1['ip_address'] = getUserIpAddr();
    $rent_insert_history_id=$db->addRecordtoDatabase($field_1,"rent_apprvl_stgs");
    if($rent_insert_history_id){
          ///*******notification add*********///
          $menuurl = "rent/panel/mng_rent_apprvl.php";
          $menuid = getMenuById($con,$menuurl);
          $empid = $field_1['approved_by'];
          $dept_id = getdeptid($con,$empid);
          $stage_no = '0';
          $status = '0';
          $reqamount = $rate;
          $project_id=$prj_id;
          $subproj_id=$sub_prj_id;
          $employeeid = getapprover($con,$menuid,$stage_no,$status,$project_id,$subproj_id,$dept_id,$reqamount,$empid, 'rent_apprvl_stgs', 'rent_req_id', $last_insert_id, 'check_status', 'stage_no', 'approved_by', $orgnist, 'group_id', '1');
          $status_type = "Added";
          $last_id = '0';
          $notmsg = "Rent No:". $req_no_rt ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval In First Stage";
        //   sendWfnotification($con,$notmsg,$last_id,"RENT",'0',$rate,$employeeid,$menuurl,$empid);
        saveNotice($con, $last_id, "RENT", '0', $menuurl, $rate, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $datetime);
          $module = "Rent";
          $sub_module = "Rent Approval";
          $sub_sub_module = "";
          $sub_sub_sub_module = "";
          $sts_dtls = "Raised"; // put action status details 
          $ipaddress = $_SERVER['REMOTE_ADDR'];
          $reqbyid = $_SESSION['ERP_SESS_ID'];
          $module_dtls = "rent/panel/vw_rent_aprvl.php?id=" . $last_insert_id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
          $msg = "Rent Approval Added Successfully";
          $_SESSION['msg'] = $msg;
          echo"<script>";
          echo"window.location.href='mng_rent_apprvl.php'";
          echo"</script>";
          exit;
    }else{
      $errmsg ="Something Went Wrong.";
      $_SESSION['errmsg'] = $errmsg;
      echo"<script>";
      echo"window.location.href='add_rent_apprvl.php'";
      echo"</script>";
    }
    /*notification */
  }


}
// Update  rent approval insert section
if(isset($_POST['uprentaprvl'])) {
  $id = $_GET['id'];
  $rent_type = mysqli_real_escape_string($con,$_POST['rent_type']);
  $purpose = mysqli_real_escape_string($con,$_POST['purpose']);
  $prj_id = mysqli_real_escape_string($con,$_POST['prj_id']);
  $sub_prj_id = mysqli_real_escape_string($con,$_POST['sub_prj_id']);
  $rate = mysqli_real_escape_string($con,$_POST['rate']);
  $mode = mysqli_real_escape_string($con,$_POST['mode']);
  $req_no_rt = mysqli_real_escape_string($con,$_POST['req_no_rt']);
  $orgnist = mysqli_real_escape_string($con,$_POST['orgnist']);

  //14-10-26 start
    $plot_no = mysqli_real_escape_string($con, $_POST['plot_no']);
    $pin = mysqli_real_escape_string($con, $_POST['pin']);
    $location = mysqli_real_escape_string($con, $_POST['location']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $state = mysqli_real_escape_string($con, $_POST['state']);
    $land_mark = mysqli_real_escape_string($con, $_POST['land_mark']);
    $owner_property_address = mysqli_real_escape_string($con, $_POST['owner_property_address']);
    //14-10-26 end

  if($rent_type == 'Machine'){
    $machine_type= mysqli_real_escape_string($con,$_POST['machine_type']);
    $house_type ='0';
    $house_position = '0';
    $locality = mysqli_real_escape_string($con,$_POST['locality']);
  }else {
    $machine_type= '0';
    $house_type = mysqli_real_escape_string($con,$_POST['house_type']); 
    $house_position = mysqli_real_escape_string($con,$_POST['house_position']);
    $locality = mysqli_real_escape_string($con,$_POST['locality']);
  }
   $owner_id = mysqli_real_escape_string($con,$_POST['owner_id']);
   $owner_cntct_no = mysqli_real_escape_string($con,$_POST['owner_cntct_no']);
   $owner_alt_no = mysqli_real_escape_string($con,$_POST['owner_alt_no']);
   $owner_email = mysqli_real_escape_string($con,$_POST['owner_email']);
   $owner_addrs = mysqli_real_escape_string($con,$_POST['owner_addrs']);

   $no_of_stgs = 0;
   $current_stage = 0;
   $next_stage = 0;
   $created_on =  date('Y-m-d H:i:s');
   $unique_id = date('Ymdhis');
   $owner_name = 0;
   $cncl_by_id = 0;
   $rejc_flag = 0;
   $rejc_by_id = 0;
   $current_no_of_stages=0;
   $apprval_flag = 0;
   $stage_no = 0;
   $check_status = 0;
   $ip_address = getUserIpAddr();

  $upsql = mysqli_query($con,"UPDATE `rent_approval` SET `rent_type`='$rent_type',`purpose`='$purpose',`prj_id`='$prj_id',`sub_prj_id`='$sub_prj_id',`rate`='$rate',`mode`='$mode',`machine_type`='$machine_type',`house_type`='$house_type',`house_position`='$house_position',`locality`='$locality',`owner_id`='$owner_id',`owner_cntct_no`='$owner_cntct_no',`owner_alt_no`='$owner_alt_no',`owner_email`='$owner_email',`owner_addrs`='$owner_addrs',`no_of_stgs`= '$no_of_stgs',`current_stage`='$current_stage',`next_stage`='$next_stage',`cncl_by_id`='$cncl_by_id',`rejc_flag`='$rejc_flag',`rejc_by_id`='$rejc_by_id',`current_no_of_stages`='$current_no_of_stages',`apprval_flag`='$apprval_flag',`stage_no`='$stage_no',`check_status`='$check_status',`orgnist` = '$orgnist' ,`plot_no`='$plot_no', `pin`='$pin', `location`='$location', `city`='$city',
`state`='$state', `land_mark`='$land_mark', `address`='$owner_property_address' WHERE `id`=".$id);

// 14-10-26 Added `plot_no`='$plot_no', `pin`='$pin', `location`='$location', `city`='$city',`state`='$state', `land_mark`='$land_mark', `address`='$owner_property_address'

  if($upsql) {
    $deleteqry1 =mysqli_query($con , "DELETE FROM `rent_approval_terms` WHERE `unique_id`='$_POST[unique_id]'");
    $cnt = count($_POST['terms_condtn']);
    for($i=0; $i<$cnt; $i++) {
    $unique_id = $_POST['unique_id'];
    $terms_condtn = mysqli_real_escape_string($con,$_POST['terms_condtn'][$i]);
    $trm_ins = mysqli_query($con,"INSERT INTO `rent_approval_terms`(`terms_condtn`, `status`, `unique_id`) VALUES ('$terms_condtn', '1', '$unique_id')");
    }
  }

  if($upsql){
    $expnmsg_sql=  "UPDATE rent_apprvl_stgs SET check_status ='94'  WHERE rent_req_id = '".$id."'";
    $sql_query5 = mysqli_query($con, $expnmsg_sql);
    // Add rent approval insert history
    $field_1['rent_req_id'] = $id ; 
    $field_1['stage_name'] = 0; 
    $field_1['stage_no'] = 0; 
    $field_1['approved_by'] = $_SESSION['ERP_SESS_ID']; 
    $field_1['created_on'] = date('Y-m-d H:i:s');  
    $field_1['status'] = 0;  
    $field_1['message'] = "Rent No: $req_no_rt Has Been Update Successfully";
    $field_1['check_status'] = 0 ; 
    $field_1['hold_days'] = 0 ; 
    $field_1['remark'] =  "Updated and Request Raised";
    $field_1['group_id'] =  1;
    $field_1['hold_end_date'] = "0000-00-00";
    $field_1['ip_address'] = getUserIpAddr();
    $rent_insert_history_id=$db->addRecordtoDatabase($field_1,"rent_apprvl_stgs");
    if($rent_insert_history_id){

          ///*******notification add*********///
          $menuurl = "rent/panel/mng_rent_apprvl.php";
          $menuid = getMenuById($con,$menuurl);
          $empid = $field_1['approved_by'];
          $dept_id = getdeptid($con,$empid);
          $stage_no = '0';
          $status = '0';
          $reqamount = $rate;
          $project_id=$prj_id;
          $subproj_id=$sub_prj_id;
          $employeeid = getapprover($con,$menuid,$stage_no,$status,$project_id,$subproj_id,$dept_id,$reqamount,$empid, 'rent_apprvl_stgs', 'rent_req_id', $id, 'check_status', 'stage_no', 'approved_by', $orgnist, 'group_id', '1');
          $status_type = "Update";
          $last_id = $id;
          $notmsg = "Rent No:". $req_no_rt ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval In First Stage";
        //   sendWfnotification($con,$notmsg,$last_id,"RENT",'0',$rate,$employeeid,$menuurl,$empid);
          saveNotice($con, $last_id, "RENT", '0', $menuurl, $rate, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $datetime);
          $module = "Rent";
          $sub_module = "Rent Approval";
          $sub_sub_module = "";
          $sub_sub_sub_module = "";
          $sts_dtls = "Update"; // put action status details 
          $ipaddress = $_SERVER['REMOTE_ADDR'];
          $reqbyid = $_SESSION['ERP_SESS_ID'];
          $module_dtls = "rent/panel/vw_rent_aprvl.php?id=" . $id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
          $msg = "Rent Approval Update Successfully";
          $_SESSION['msg'] = $msg;
          echo"<script>";
          echo"window.location.href='mng_rent_apprvl.php'";
          echo"</script>";
          exit;
    }else{
        $errmsg ="Something Went Wrong.";
        $_SESSION['errmsg'] = $errmsg;
        echo"<script>";
        echo"window.location.href='add_rent_apprvl.php'";
        echo"</script>";
      exit;
    }
    /*notification */
  }
}
// fetech data for edit page 
if(isset($_GET['id'])) {
  $id = $_GET['id'];
  $up_ftch = mysqli_query($con,"SELECT x.*,y.`pname`,b.`companynm`,z.`spname`,a.`prj_type` as pt FROM `rent_approval` x,`prj_project` y,`prj_subproject` z,`mstr_rate_rqst_type` a,`prj_creditor` b WHERE x.`owner_id`=b.`id` AND x.`prj_id` = y.`id` AND x.`prj_type`=a.`id` AND x.`sub_prj_id`=z.`id` AND x.`id`='$id'");
  $fetch = mysqli_fetch_object($up_ftch);
  }  
?>
<?php require_once '../../new_header.php' ?>
<title>ADD RENT : Suryam Group</title>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
.iti {
    position: relative;
    display: block;
}
</style>
<div id="page-wrapper">
    <section class="top-sec">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                            <h4 class="alert-success fw-bolder p-3 text-center"><?php if(isset($_GET['id'])) { echo "Update Add Rent Approval "; } else { echo "Add Rent Approval " ;} ?>
                                <span class="float-right list_icon">
                                <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                                </span>
                            </h4>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                            <form name="form" method="post" class="form-row" enctype="multipart/form-data">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="prj_type">Project Type</label>
                                        <select name="prj_type" class="form-control select2" id="prj_type">
                                            <?php
                                              if(isset($_GET['id'])) {
                                              echo "<option value='" .$fetch->prj_type."'>" .$fetch->pt."</option>";
                                              }
                                              ?>
                                            <option value="">--Select--</option>
                                            <?php 
                                              $typ = "SELECT * FROM `mstr_rate_rqst_type` WHERE prj_type = 'RENT' AND status = '1' ";
                                              $typqry = mysqli_query($con,$typ);
                                              while ($typftch = mysqli_fetch_object($typqry)) { 
                                              echo "<option value='" .$typftch->id."'>" .$typftch->prj_type."</option>";
                                              }
                                              ?>
                                        </select>
                                        <div class="col-md-12" id="errorprj_type" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="prj_typemsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="rent_type">Rent Type</label>
                                        <select name="rent_type" class="form-control select2" id="rent_type">
                                            <?php
                                          if(isset($_GET['id'])) {
                                          echo "<option value='" .$fetch->rent_type."'>" .$fetch->rent_type."</option>";
                                          }
                                          ?>
                                            <option value="">--Select--</option>
                                            <option value="Machine">Machine</option>
                                            <option value="House & Building">House & Building</option>
                                        </select>
                                        <div class="col-md-12" id="errorrent_type" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="rent_typemsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="purpose">Purpose</label>
                                        <select name="purpose" class="form-control select2" id="purpose">
                                            <?php
                                            if(isset($_GET['id'])) {
                                            echo "<option value='" .$fetch->purpose."'>" .$fetch->purpose."</option>";
                                            }
                                            ?>
                                            <option value="">--Select--</option>
                                            <option value="Project Work">Project Work</option>
                                            <option value="For Office">For Office</option>
                                            <option value="For Godown">For Godown</option>
                                            <option value="For Staff room">For Staff room</option>
                                        </select>
                                        <div class="col-md-12" id="errorpurpose" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="purposemsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="prj_id">Project</label>
                                        <select name="prj_id" class="form-control select2" id="prj_id">
                                            <?php
                                                if(isset($_GET['id'])) {
                                                echo "<option value='" .$fetch->prj_id."'>" .$fetch->pname."</option>";
                                                }
                                                ?>
                                                                        <option value="">-- Select --</option>
                                                                        <?php 
                                                $prj_f = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ");
                                                while($prj_nm = mysqli_fetch_object($prj_f)) {
                                                echo "<option value='" .$prj_nm->id."'>" .$prj_nm->pname."</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorprj_id" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="prj_idmsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group" id="orgnst_id">
                                        <label for="org">Organisation</label>
                                        <select name="orgnist" id="org_name" class="form-control select2" placeholder="organisation" required>
                                            <?php
                                            if(isset($_GET['id'])) {
                                            echo "<option value='" .$fetch->orgnist."'>" .$fetch->orgnist."</option>";
                                            }
                                            ?>
                                            <option value="">--Select--</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errororg" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="orgmsg"></strong>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="sub_prj_id">Sub Project</label>
                                        <select name="sub_prj_id" class="form-control select2" id="sub_prj_id">
                                            <?php
                                            if(isset($_GET['id'])) {
                                            echo "<option value='" .$fetch->sub_prj_id."'>" .$fetch->spname."</option>";
                                            }
                                            ?>
                                            <option value="">--Select--</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorsub_prj_id" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="sub_prj_idmsg"></strong>
                                    </div>
                                </div>
                                <?php if(isset($_GET['id'])){
                                    echo "<input id='req_no_rt' type='hidden' name='req_no_rt' value='".$fetch->req_no_rt."'/>";
                                }?>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="rate">Rent Rate</label>
                                        <input type="text" name="rate" id="rate" class="form-control" placeholder="Rate"
                                            value="<?php if(isset($_GET['id'])){ echo $fetch->rate;} ?>"
                                            autocomplete="off" onkeypress="return isNumber(event)">
                                    </div>
                                    <div class="col-md-12" id="errorrate" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="ratemsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="mode">Repayment Mode</label>
                                        <select name="mode" class="form-control select2" id="mode">
                                            <?php
                                            if(isset($_GET['id'])) {
                                            echo "<option value='" .$fetch->mode."'>" .$fetch->mode."</option>";
                                            }
                                            ?>
                                            <option value="">--- Select ---</option>
                                            <option value="Hour">Hour</option>
                                            <option value="Day">Day</option>
                                            <option value="Week">Week</option>
                                            <option value="Month">Month</option>
                                            <option value="Quarterly">Quarterly</option>
                                            <option value="Half Yearly">Half Yearly</option>
                                            <option value="Annually">Annually</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errormode" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="modemsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <script>
                                    <?php if(isset($_GET['id'])) { ?>
                                    $(document).ready(function() {
                                        var c_id = $("#owner_id").val();
                                        $.ajax({
                                            url: "get_owner_dtls.php",
                                            data: {
                                                cmpny: c_id
                                            },
                                            type: 'POST',
                                            success: function(response) {
                                                var resp = $.trim(response);
                                                $("#ownr_bind").html(resp);
                                            }
                                        });
                                    });
                                    <?php } ?>
                                    </script>
                                    <div class="form-group">
                                        <label for="rate">Owner Name</label>
                                        <select name="owner_id" id="owner_id" class="form-control select2">
                                            <?php
                                    if(isset($_GET['id'])) {
                                        echo "<option value='" . $fetch->owner_id ."'>" . $fetch->companynm."</option>";
                                    }
                                    ?>
                                            <option value="">--Select--</option>
                                            <?php
                                    $prjc = mysqli_query($con, "SELECT * FROM  `prj_creditor` WHERE `group_subtype`='73' AND `cred_status`='1' AND `status` = '1' ");
                                    while ($rowt1 = mysqli_fetch_object($prjc)) {
                                        echo "<option value='" . $rowt1->id ."'>" . $rowt1->companynm."</option>";
                                    }
                                    ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorowner" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="ownermsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="display: none;"
                                    id="machine_typ">
                                    <div class="form-group">
                                        <label for="machine_type">Machine Type</label>
                                        <select name="machine_type" class="form-control" id="machine_type">
                                            <option value="">--Select--</option>
                                            <option value="BOARING">BOARING</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errormachine_typ" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="machine_typmsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display: none;" id="house_typ">
                                    <div class="form-group">
                                        <label for="house_type">House Type</label>
                                        <select name="house_type" class="form-control select2" id="house_type">
                                            <option value="">--- Select ---</option>
                                            <option value="1 BHK">1 BHK</option>
                                            <option value="2 BHK">2 BHK</option>
                                            <option value="3 BHK">3 BHK</option>
                                            <option value="1 RK">1 RK</option>
                                            <option value="1 R">1 R</option>
                                            <option value="2 R">2 R</option>
                                            <option value="3 R">3 R</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorhouse_type" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="house_typemsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="local_pos" style="display: none;">
                                    <div class="form-group">
                                        <label for="house_position">House Position</label>
                                        <select name="house_position" class="form-control select2" id="house_position">
                                            <option value="">--Select--</option>
                                            <option value="Ground Floor">Ground Floor</option>
                                            <option value="1st Floor">1st Floor</option>
                                            <option value="2nd Floor">2nd Floor</option>
                                            <option value="3rd Floor">3rd Floor</option>
                                            <option value="4th Floor">4th Floor</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorhouse_position" style="display:none;"
                                        align="center">
                                        <strong style="color:red;font-size: 14px;" id="house_positionmsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="locality">Locality</label>
                                        <select name="locality" class="form-control select2" id="locality">
                                            <option value="">--Select--</option>
                                            <option value="City Area">City Area</option>
                                            <option value="Rural Area">Rural Area</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorlocality" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="localitymsg"></strong>
                                    </div>
                                </div>

                                <div class="col-lg-12" id="ownr_bind">

                                </div>
                                <?php if(isset($_GET['id'])) { ?>
                                <input type="hidden" name="unique_id" id="unique_id"
                                    value="<?php echo $fetch->unique_id; ?>">
                                <?php } ?>

                                    <!-- 14-10-26 start -->

                                <div class="col-md-12">
                                    <div
                                        style="border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; border-radius: 5px;">
                                        <div
                                            style="width:auto; padding:0 10px; font-size:18px; font-weight:bold; margin-bottom:15px;">
                                            Property Address
                                        </div>
                                        <div class="row">

                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="plot_no">Plot No</label>
                                                    <input type="text" id="plot_no" name="plot_no" class="form-control"
                                                        placeholder="Plot No" value="<?php if (isset($_GET['id'])) {
                                                            echo htmlspecialchars($fetch->plot_no);
                                                        } ?>">
                                                </div>
                                                <div class="col-md-12" id="errorplot_no" style="display:none;"
                                                    align="center">
                                                    <strong style="color:red;font-size:14px;" id="plot_nomsg"></strong>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pin">Pin</label>
                                                    <input type="text" id="pin" name="pin" class="form-control"
                                                        placeholder="Pin" maxlength="6" inputmode="numeric"
                                                        autocomplete="off"
                                                        onkeypress="return /[0-9]/.test(String.fromCharCode(event.which || event.keyCode))"
                                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)"
                                                        value="<?php if (isset($_GET['id'])) {
                                                            echo htmlspecialchars($fetch->pin);
                                                        } ?>">
                                                </div>
                                                <div class="col-md-12" id="errorpin" style="display:none;"
                                                    align="center">
                                                    <strong style="color:red;font-size:14px;" id="pinmsg"></strong>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="location">Location</label>
                                                    <input type="text" id="location" name="location"
                                                        class="form-control" placeholder="Location" value="<?php if (isset($_GET['id'])) {
                                                            echo htmlspecialchars($fetch->location);
                                                        } ?>">
                                                </div>
                                                <div class="col-md-12" id="errorlocation" style="display:none;"
                                                    align="center">
                                                    <strong style="color:red;font-size:14px;" id="locationmsg"></strong>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="city">City</label>
                                                    <input type="text" id="city" name="city" class="form-control"
                                                        placeholder="City" value="<?php if (isset($_GET['id'])) {
                                                            echo htmlspecialchars($fetch->city);
                                                        } ?>">
                                                </div>
                                                <div class="col-md-12" id="errorcity" style="display:none;"
                                                    align="center">
                                                    <strong style="color:red;font-size:14px;" id="citymsg"></strong>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="state">State</label>
                                                    <select name="state" id="state" class="form-control">
                                                        <option value="">Select State</option>
                                                        <?php
                                                        $st_sql = "SELECT id, sname FROM main_state WHERE status = '1'";
                                                        $st_res = mysqli_query($con, $st_sql);
                                                        while ($row = mysqli_fetch_assoc($st_res)) {
                                                            $sel = (isset($_GET['id']) && $fetch->state == $row['id']) ? 'selected' : '';
                                                            echo '<option value="' . $row['id'] . '" ' . $sel . '>'
                                                                . htmlspecialchars($row['sname']) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-12" id="errorstate" style="display:none;"
                                                    align="center">
                                                    <strong style="color:red;font-size:14px;" id="statemsg"></strong>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="land_mark">Land Mark</label>
                                                    <input type="text" id="land_mark" name="land_mark"
                                                        class="form-control" placeholder="Land Mark" value="<?php if (isset($_GET['id'])) {
                                                            echo htmlspecialchars($fetch->land_mark);
                                                        } ?>">
                                                </div>
                                                <div class="col-md-12" id="errorland_mark" style="display:none;"
                                                    align="center">
                                                    <strong style="color:red;font-size:14px;"
                                                        id="land_markmsg"></strong>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                                <div class="form-group">
                                                    <label for="owner_property_address">Owner Property Address</label>
                                                    <textarea id="owner_property_address" name="owner_property_address"
                                                        class="form-control" placeholder="Enter Owner Property Address"
                                                        rows="3"><?php if (isset($_GET['id'])) {
                                                            echo htmlspecialchars($fetch->address);
                                                        } ?></textarea>
                                                </div>
                                                <div class="col-md-12" id="errorowner_property_address"
                                                    style="display:none;" align="center">
                                                    <strong style="color:red;font-size:14px;"
                                                        id="owner_property_addressmsg"></strong>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- 14-10-26 end -->

                                <div class="col-lg-12">
                                    <table class="table table-bordered table-hover table-responsive"
                                        style="border: 2px solid grey;" id="nw_tbl">
                                        <thead>
                                            <tr>
                                                <th colspan="11">Terms & Conditions</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(!isset($_GET['id'])) { ?>
                                            <tr>
                                                <td colspan="11"><input type="text" name="terms_condtn[]"
                                                        id="terms_condtn" placeholder="Terms & Conditions"
                                                        autocomplete="off" class="form-control" value=""></td>
                                                <td>
                                                    <button type="button" class="btn btn-primary btn-xs"
                                                        id="add_trms"><strong>+</strong></button>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                            <?php 
                                    if(isset($_GET['id'])) {
                                    $cndtn = mysqli_query($con,"SELECT * FROM `rent_approval_terms` WHERE `unique_id`='$fetch->unique_id' ");
                                    $k = 1;
                                    while($term_ftch= mysqli_fetch_object($cndtn)) {
                                    ?>
                                            <tr>
                                                <td colspan="11"><input type="text" name="terms_condtn[]"
                                                        id="terms_condtn" placeholder="Terms & Conditions"
                                                        autocomplete="off" class="form-control"
                                                        value="<?php echo $term_ftch->terms_condtn; ?>"></td>
                                                <td>
                                                    <?php if($k > 1) { ?>
                                                    <button type="button" class="btn btn-danger btn-xs"
                                                        id="rmv"><strong>X</strong></button>
                                                    <?php } else { ?>
                                                    <button type="button" class="btn btn-primary btn-xs"
                                                        id="add_trms"><strong>+</strong></button>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <?php $k++; } } ?>
                                        </tbody>
                                    </table>
                                    <div class="col-md-12" id="errorterms_condtn" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="terms_condtnmsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <input type="submit"
                                        name="<?php if(isset($_GET['id'])){echo "uprentaprvl";} else{echo "rentaprvl";}?>"
                                        id="rentaprvl"
                                        value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>"
                                        class="btn btn-success mr-2" style="float:right;">
                                </div>
                            </form>

                        </div>

                    </div>
                </div>
            </div>
        </div>

    </section>
</div>

<script>
//countrycode js ------------>
$(function() {
    $("#country").change(function() {
        let countryCode = $(this).find('option:selected').data('country-code');
        let value = "+" + $(this).val();
        $('#txtPhone').val(value).intlTelInput("setCountry", countryCode);
    });

    var code = "+91";
    $('#txtPhone').val(code).intlTelInput();
});

</script>
<!-- /#page-wrapper -->
<?php include("includes/validationfunction.php"); ?>
<?php require_once('../../new_footer.php'); ?>