<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  include "securityfunctions.php";
  $db = new securityfunctions($con);
  include('../../workflownotif.php');
  include('../../approvalmatrixfunction.php'); 
  require_once('../../new_header.php');
  include("securityvalidation.php"); 
  include_once ("../../erp_reports/all_activity/function.php");
  ?>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>ADD FD : Suryam Group</title>
<?php
    $history="-1";
    date_default_timezone_set('Asia/Kolkata');
    $datetime = date('Y-m-d H:i:s');
   
    // used for all activity report Santosh
    $module = "Finance";
    $sub_module = "All Security Type";
    $sub_sub_module = "FD";
    $ip_addrs = getUserIpAddr();
    $created_by = $_SESSION['ERP_SESS_ID'];
?>
<?php
    if(isset($_POST['usrsbmt'])){ //add Fd Section
      $field['orgnist'] = $_POST['orgnist']; //organisation name
      $field['prj_id'] = $_POST['prj_id']; //project name
      $field['sprj_id'] = $_POST['sprj_id']; //sub project
      $field['accntno'] = $_POST['accntno']; // based on organisation bank account number
      $field['fd_banknm'] = $_POST['fd_banknm']; // based on organisation bank name
      $field['bank_ifsc'] = $_POST['bank_ifsc']; // based on organisation bank ifsc code
      $field['ciforcrn_no'] = $_POST['ciforcrn_no']; // based on organisation bank cif number
      $field['fd_no'] = $_POST['fd_no']; //FD Number 
      $field['fd_amt'] = $_POST['fd_amt']; //FD Amount 
      $field['fd_date'] = $_POST['fd_date']; //FD Start Date   
      $field['fdexpr_date'] = $_POST['fdexpr_date']; //FD End Date   
      $field['fd_days'] = $_POST['fd_days']; //Fd Number of days 
      $field['instcrdfq'] = $_POST['instcrdfq']; // interest credit based on duration like monthly etc
      $field['matr_amt'] = $_POST['matr_amt']; //Maturity Amount
      $field['autornw_fd'] = $_POST['autornw_fd']; //Auto Renewal or not
      $field['fb_rateint'] = $_POST['fb_rateint']; // rate of interest
      $field['fd_lien'] = $_POST['fd_lien']; 
      $field['stage_no'] = 0 ;  
      $field['status'] = 0 ; 
      $field['remaingfd_amt'] = $_POST['fd_amt']; //Initially remaining amount is same as fd amount
      if($_FILES['fd_attch']['name']!= '' && !empty($_FILES['fd_attch']['name'])){
          $fua = pathinfo($_FILES['fd_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
          $uaext = pathinfo($_FILES['fd_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
          $field['fd_attch'] = $fua.'-'.time().'.'.$uaext;
          $fd_attch = $field['fd_attch'];
          $tempname = $_FILES["fd_attch"]["tmp_name"]; 
          $folder = "../images/fdattch/".$fd_attch;
          move_uploaded_file($tempname, $folder);  
      }else{
          $field['fd_attch'] = "";
      }
      $field['created_by'] = $_SESSION['ERP_SESS_ID'];// Created by
      $field['created_on'] = date('Y-m-d H:i:s');// Created On
      $field['ip_address'] = getUserIpAddr();
      $results = mysqli_query($con, "SELECT `id` FROM `fin_fddtls`  WHERE fd_no LIKE '".$_POST['fd_no']."'");
      if ((mysqli_num_rows($results)) > 0) {
          $existmsg = "FD Number Already Exits.";
          $_SESSION['existmsg'] = $existmsg;
          echo"<script>";
          echo"document.location='allfd.php'";
          echo"</script>";
      } else {
        $fd_insert_id=$db->addRecordtoDatabase($field,"fin_fddtls"); 
        $fdno = $_POST['fd_no'];
        if($fd_insert_id > 0) {
            // sailesh start 25-09-2026
            $unique_fd_id = 'FD/' . $fd_insert_id;
            mysqli_query($con, "UPDATE `fin_fddtls` SET `unique_fd_id` = '$unique_fd_id' WHERE `id` = '$fd_insert_id'");
            // 25-09-2026 end
            $field_1['fd_id'] = $fd_insert_id ; 
            $field_1['message'] = "FD NO: $fdno Has Been Added Successfully" ; 
            $field_1['hold_days'] = 0 ; 
            $field_1['remark'] =  "Request Raised" ;  
            $field_1['stage_no'] = 0 ;  
            $field_1['status'] = 0 ;  
            $field_1['hold_end_date'] = "0000-00-00" ; 
            $field_1['check_status'] = 0 ; 
            $field_1['created_by'] = $_SESSION['ERP_SESS_ID'];
            $field_1['created_on'] = date('Y-m-d H:i:s');
            $field_1['ip_address'] = getUserIpAddr();
            $fd_insert_history_id=$db->addRecordtoDatabase($field_1,"fin_fd_enquiry_msgs"); 
            if($fd_insert_history_id){
                 ///*******notification add*********///
                 $menuurl = "finance/security/allfd.php";
                 $menuid = getMenuById($con,$menuurl);
                 $empid = $_SESSION['ERP_SESS_ID'];
                 $dept_id = getdeptid($con,$empid);
                 $stage_no = '0';
                 $status = '0';
                 $reqamount = $field['fd_amt'];
                 $project_id='';
                 $subproj_id='';
                 $employeeid = getapprover($con,$menuid,$stage_no,$status,$project_id,$subproj_id,$dept_id,$reqamount,$empid);
                 $status_type = "Added";
                 $last_id = '0';
                 $notmsg = "FD NO :". $fdno ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
                //  sendWfnotification($con,$notmsg,$last_id,"FD",'0',$field['fd_amt'],$employeeid,$menuurl,$empid);
                 saveNotice($con, $last_id, "FD", '0', $menuurl, $reqamount, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $datetime);
                                    
            }
            // All Activity Details Santosh
            $sts_dtls = "Raised"; // put action status details
            $sub_sub_module2 = "ADD FD";
            $module_dtls = "finance/security/viewfd.php?id=" . $fd_insert_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $created_by, $sub_sub_module, $sub_sub_module2);
            // End
            
            $msg = "FD NO: $fdno Has Been Added Successfully";
            $_SESSION['msg'] = $msg;
        }else{
            $existmsg = "FD Data Can't Be Added";
            $_SESSION['existmsg'] = $existmsg;
        }
        
        echo"<script>";
        echo"document.location='allfd.php'";
        echo"</script>";
    }
        
    }
?>
<?php
    if(isset($_POST['upusrsbmt'])){ // Update
      $fd_id= $_GET['id'];
      $orgnist = mysqli_real_escape_string($con, $_POST['orgnist']);
      $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
      $sprj_id = mysqli_real_escape_string($con, $_POST['sprj_id']);
      $cifno = mysqli_real_escape_string($con, $_POST['ciforcrn_no']);
      $fd_no = mysqli_real_escape_string($con, $_POST['fd_no']);
      $fd_amt = mysqli_real_escape_string($con, $_POST['fd_amt']);
      $accntno = mysqli_real_escape_string($con, $_POST['accntno']);
      $fd_banknm = mysqli_real_escape_string($con, $_POST['fd_banknm']);
      $bank_ifsc = mysqli_real_escape_string($con, $_POST['bank_ifsc']);
      $fd_date = mysqli_real_escape_string($con, $_POST['fd_date']);
      $fdexpr_date = mysqli_real_escape_string($con, $_POST['fdexpr_date']);
      $autornw_fd = mysqli_real_escape_string($con, $_POST['autornw_fd']);
      $fd_days = mysqli_real_escape_string($con, $_POST['fd_days']); 
      $fb_rateint = mysqli_real_escape_string($con, $_POST['fb_rateint']); 
      $instcrdfq = mysqli_real_escape_string($con, $_POST['instcrdfq']);
      $matr_amt = mysqli_real_escape_string($con, $_POST['matr_amt']); 
      $fd_lien = mysqli_real_escape_string($con, $_POST['fd_lien']);
      $remaingfd_amt = mysqli_real_escape_string($con, $_POST['fd_amt']);
      if($_POST['oldfd_attch']!='' && $_FILES['fd_attch']['name']== FALSE) {
        $fd_attch = $_POST['oldfd_attch']; // old value
      }else if($_FILES['fd_attch']['name'] !='') {
        $fjvf = pathinfo($_FILES['fd_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
        $jvfext = pathinfo($_FILES['fd_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
        $fd_attch = $fjvf.'-'.time().'.'.$jvfext;
        move_uploaded_file($_FILES["fd_attch"]["tmp_name"], '../images/fdattch/'.$fd_attch);
      }else{
        $fd_attch='';
      }
      $updtmn = mysqli_query($con, "UPDATE `fin_fddtls` SET `orgnist`='$orgnist',`prj_id`='$prj_id',`sprj_id`='$sprj_id',`fd_date`='$fd_date',`fdexpr_date`='$fdexpr_date',`fd_no`='$fd_no',`fd_amt`='$fd_amt',`accntno`='$accntno',`fd_banknm`='$fd_banknm',`bank_ifsc`='$bank_ifsc',`ciforcrn_no`='$cifno',`autornw_fd`='$autornw_fd',`fd_days`='$fd_days',`fb_rateint`='$fb_rateint',`instcrdfq`='$instcrdfq',`matr_amt`='$matr_amt',`fd_lien`='$fd_lien',`fd_attch`='$fd_attch',`remaingfd_amt`='$fd_amt',`status`='0',`stage_no` = '0' WHERE `id`='$fd_id'");
        if($updtmn){
            $fdno = $_POST['fd_no'];
            $field_1['fd_id'] = $fd_id ; 
            $field_1['message'] = "FD NO: $fdno Has Been Update Successfully" ; 
            $field_1['hold_days'] = 0 ; 
            $field_1['remark'] =  "Updated and Request Raised" ;  
            $field_1['stage_no'] = 0 ; 
            $field_1['status'] = 0 ;   
            $field_1['hold_end_date'] = "0000-00-00" ; 
            $field_1['check_status'] = 0 ; 
            $field_1['created_by'] = $_SESSION['ERP_SESS_ID'];
            $field_1['created_on'] = date('Y-m-d H:i:s');
            $field_1['ip_address'] = getUserIpAddr();
            $fd_insert_history_id=$db->addRecordtoDatabase($field_1,"fin_fd_enquiry_msgs"); 
            
            if($fd_insert_history_id){
                 ///*******notification add*********///
                 $menuurl = "finance/security/allfd.php";
                 $menuid = getMenuById($con,$menuurl);
                 $empid = $field_1['created_by'];
                 $dept_id = getdeptid($con,$empid);
                 $stage_no = '0';
                 $status = '0';
                 $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
                 $status_type = "Update";
                 $last_id = $_GET['id'];
                 $notmsg = "FD NO :". $fdno ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
                 // sendWfnotification($con,$notmsg,$last_id,"FD",'0',$fd_amt,$employeeid,$menuurl,$empid);
                 saveNotice($con, $last_id, "FD", '0', $menuurl, $fd_amt, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $datetime);
            }
            
            // All Activity Details Santosh
            $sts_dtls = "Updated"; // put action status details
            $sub_sub_module2 = "Update FD";
            $module_dtls = "finance/security/viewfd.php?id=" . $fd_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $created_by, $sub_sub_module, $sub_sub_module2);
            // End
            
            $msg = "FD NO: $fdno Has Been Update Successfully";
            $_SESSION['msg'] = $msg;
        }else{
            $existmsg = "FD Data Can't Be Update";
            $_SESSION['existmsg'] = $existmsg;
        }


        echo"<script>";
        echo"document.location='allfd.php'";
        echo"</script>";
    }

    if(isset($_GET['id'])){
      $fd_id= $_GET['id'];
      $sqlctqu= mysqli_query($con, "SELECT `id`,`orgnist`,`prj_id`,`sprj_id`,`accntno`,`bank_ifsc`,`fd_banknm`,`ciforcrn_no`,`fd_no`,`fd_amt`,`fd_date`,`fdexpr_date`,`fd_days`,`instcrdfq`,`fb_rateint`,`matr_amt`, `autornw_fd`,`fd_lien`,`fd_attch` FROM `fin_fddtls` WHERE `id`='$fd_id'");
      $row = mysqli_fetch_object($sqlctqu);
    }
?>


<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row mt-2">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                <div class="panel tabbed-panel panel-info">
                    <div class="clearfix panel-heading px-2">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
                            <h4 class="text-center fw-bolder">
                                <?php if(isset($_GET['id'])) { echo "Update FD "; } else { echo "ADD FD " ;} ?>
                            </h4>

                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <?php 
                                if(isset($_GET['msg'])) {
                                    $msg = $_GET['msg'];
                                    echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
                                } 
                                if(isset($_GET['existmsg'])) {
                                    $existmsg = $_GET['existmsg'];
                                    echo "<center><i style=color:Red;font-weight:bold><strong>".$existmsg."</strong></i></center>";
                                } 
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 panel-title pull-right mt-1">
                            <div class="list_icon text-right">
                                <a href="javascript: history.go(-1)"><i
                                        class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="row mt-4 ">
                            <!-- Body Starts Here -->
                            <?php if(isset($msg)) { echo "<p style=color:#33D15B;>".$msg."</p>"; } ?>
                            <form name="form" method="post" class="forms-sample  p-2 " enctype="multipart/form-data">
                                <div class="col-lg-12">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="orgnist">Organisation</label>
                                            <select name="orgnist" id="orgnist" class="form-control select2">
                                                <?php
                                                    if(isset($_GET['id'])){
                                                    if($row->orgnist !=0){
                                                    $getbc = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE `status`='1' AND `id`='$row->orgnist'");
                                                    $fthbc = mysqli_fetch_object($getbc);
                                                    echo '<option value="'. $fthbc->id . '">' . $fthbc->organisation .'</option>';
                                                    }
                                                    }
                                                
                                                ?>
                                                <option value="">---Select---</option>
                                                <?php
                                                $sqlforg = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE `status`='1'");
                                                while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                    echo "<option value='$fthorg->id'>".$fthorg->organisation."</option>";
                                                }                        
                                                ?>
                                            </select>
                                            <div class="col-md-12" id="errororg" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 11px;" id="orgmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="prj_id">Project</label>
                                            <select name="prj_id" id="prj_id" class="form-control select2">
                                                <?php
                                                    if(isset($_GET['id'])){
                                                    if($row->prj_id !=0){
                                                    $getbc = mysqli_query($con, "SELECT id,pname FROM `prj_project` WHERE `status`='1' AND `id`='$row->prj_id'");
                                                    $fthbc = mysqli_fetch_object($getbc);
                                                    echo '<option value="'. $fthbc->id . '">' . $fthbc->pname .'</option>';
                                                    }
                                                    }
                                                
                                                ?>
                                                <option value="">---Select---</option>
                                            </select>
                                            <div class="col-md-12" id="errorprj" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 11px;" id="prjmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="sprj_id">Sub Project</label>
                                            <select name="sprj_id" id="sprj_id" class="form-control select2">
                                                <?php
                                                    if(isset($_GET['id'])){
                                                    if($row->sprj_id !=0){
                                                    $getbc = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE `status`='1' AND `id`='$row->sprj_id'");
                                                    $fthbc = mysqli_fetch_object($getbc);
                                                    echo '<option value="'. $fthbc->id . '">' . $fthbc->spname .'</option>';
                                                    }
                                                    }
                                                
                                                ?>
                                                <option value="">---Select---</option>
                                            </select>
                                            <div class="col-md-12" id="errorsprj" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 11px;" id="sprjmsg"></strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="accntno">Account No</label>
                                            <select name="accntno" id="accntno" class="form-control accntno select2">
                                                <?php
                                      if(isset($_GET['id'])){
                                          if($row->accntno !=''){
                                          
                                          echo '<option value="'. $row->accntno . '">' . $row->accntno .'</option>';
                                          }
                                          }
                                      ?>
                                                <option value="">---Select ---</option>
                                            </select>
                                            <div class="col-md-12" id="erroracc" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 11px;" id="accmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="fd_banknm">Bank Name</label>
                                            <input type="text" name="fd_banknm" id="fd_banknm" class="form-control"
                                                placeholder="Bank Name"
                                                value="<?php if(isset($_GET['id'])) { echo $row->fd_banknm; } ?>"
                                                autocomplete="off" readonly>
                                            <div class="col-md-12" id="errorbank" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 11px;" id="bankmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="bank_ifsc">Bank IFSC</label>
                                            <input type="text" name="bank_ifsc" id="bank_ifsc" class="form-control"
                                                placeholder="Bank IFSC"
                                                value="<?php if(isset($_GET['id'])) { echo $row->bank_ifsc; } ?>"
                                                autocomplete="off" readonly>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="ciforcrn_no">CIF No/ CRN No</label>
                                            <input type="text" name="ciforcrn_no" id="ciforcrn_no" class="form-control"
                                                placeholder="CIF No/ CRN No"
                                                value="<?php if(isset($_GET['id'])) { echo $row->ciforcrn_no; } ?>"
                                                autocomplete="off" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="fd_no">FD No</label>
                                            <input type="text" name="fd_no" id="fd_no" class="form-control"
                                                placeholder="FD No"
                                                value="<?php if(isset($_GET['id'])) { echo $row->fd_no; } ?>"
                                                autocomplete="off" onkeypress="allowAlphaNumericSpace(event)">
                                            <div class="col-md-12" id="errorfdno" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 11px;" id="fdnomsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">


                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="fd_amt">FD Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="text" name="fd_amt" id="fd_amt" class="form-control"
                                                    placeholder="FD Amount"
                                                    value="<?php if(isset($_GET['id'])) { echo $row->fd_amt; } ?>"
                                                    onkeyup="getMatureFDAmt();" autocomplete="off"
                                                    onkeypress="return isNumber(event)">
                                            </div>
                                            <div class="col-md-12" id="errorfdamm" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 11px;" id="fdammmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="fd_date">FD Date</label>
                                            <div class='input-group date' id='datetimepicker'>
                                                <input type="text" name="fd_date" id="fd_date" class="form-control"
                                                    placeholder="YYYY-MM-DD"
                                                    value="<?php if(isset($_GET['id'])) { echo $row->fd_date; } ?>"
                                                    autocomplete="off">
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>
                                            <div class="col-md-12" id="errorfddate" style="display:none;"
                                                align="center">
                                                <strong style="color:red;font-size: 11px;" id="fddatemsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="fdexpr_date">FD Exp Date</label>
                                            <div class='input-group date' id='datetimepicker'>
                                                <input type="text" name="fdexpr_date" id="fdexpr_date"
                                                    class="form-control" placeholder="YYYY-MM-DD"
                                                    value="<?php if(isset($_GET['id'])) { echo $row->fdexpr_date; } ?>"
                                                    autocomplete="off" onblur="dayD();">
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>
                                            <div class="col-md-12" id="errorexpdate" style="display:none;"
                                                align="center">
                                                <strong style="color:red;font-size: 11px;" id="expdatemsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="fd_days">Days</label>
                                            <input type="text" name="fd_days" id="fd_days" class="form-control"
                                                value="<?php if(isset($_GET['id'])) { echo $row->fd_days; } ?>"
                                                autocomplete="off" readonly>
                                        </div>
                                        <div class="col-md-12" id="errorfdday" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 11px;" id="fddaymsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="col-lg-2">
                                        <label for="instcrdfq">Interest Credit Frequency</label>
                                        <select name="instcrdfq" id="instcrdfq" class="form-control select2">
                                            <?php
                                            if(isset($_GET['id'])){
                                                if($row->instcrdfq !=''){
                                                    
                                                    echo '<option value="'. $row->instcrdfq . '">' . $row->instcrdfq .'</option>';
                                                }
                                                }
                                            ?>
                                            <option value="">-- Select--</option>
                                            <option value="Monthly">Monthly</option>
                                            <option value="Quarterly">Quarterly</option>
                                            <option value="Half yearly">Half yearly</option>
                                            <option value="Annually">Annually</option>
                                            <option value="On Expiry">On Expiry</option>
                                        </select>
                                        <div class="col-md-12" id="errorinstcrdfq" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 11px;" id="instcrdfqmsg"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label for="fb_rateint">Annual Rate Of Interest</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                                <input type="text" name="fb_rateint" id="fb_rateint"
                                                    class="form-control" onkeyup="getMatureAmt();"
                                                    placeholder="Rate Of INT"
                                                    value="<?php if(isset($_GET['id'])) { echo $row->fb_rateint; } ?>"
                                                    autocomplete="off" onkeypress="return isNumber(event)">
                                            </div>
                                        </div>
                                        <div class="col-md-12" id="errorfbrateint" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 11px;" id="fbrateintmsg"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label for="matr_amt">Maturity Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="text" name="matr_amt" id="matr_amt" class="form-control"
                                                    placeholder="Maturity Amount"
                                                    value="<?php if(isset($_GET['id'])) { echo $row->matr_amt; } ?>"
                                                    autocomplete="off" readonly>
                                            </div>
                                            <div class="col-md-12" id="errormatramt" style="display:none;"
                                                align="center">
                                                <strong style="color:red;font-size: 11px;" id="matramtintmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label for="autornw_fd">Auto Renew</label>
                                            <select name="autornw_fd" id="autornw_fd" class="form-control select2">
                                                <?php
                                      if(isset($_GET['id'])){
                                          if($row->autornw_fd !=''){
                                          
                                          echo '<option value="'. $row->autornw_fd . '">' . $row->autornw_fd .'</option>';
                                          }
                                          }
                                      ?>
                                                <option value="">---Select---</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                            <div class="col-md-12" id="errorautornwfd" style="display:none;"
                                                align="center">
                                                <strong style="color:red;font-size: 11px;" id="autornwfdmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label for="fd_lien">Lien</label>
                                            <select name="fd_lien" id="fd_lien" class="form-control select2">
                                                <?php
                                      if(isset($_GET['id'])){
                                          if($row->fd_lien !=''){
                                          
                                          echo '<option value="'. $row->fd_lien . '">' . $row->fd_lien .'</option>';
                                          }
                                          }
                                      ?>
                                                <option value="">---Select ---</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                            <div class="col-md-12" id="errorfdlien" style="display:none;"
                                                align="center">
                                                <strong style="color:red;font-size: 11px;" id="fdlienmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label for="fd_attch">Attachment</label>
                                            <?php if(isset($_GET['id'])){ ?>
                                            <input type="hidden" class="form-control" name="oldfd_attch"
                                                id="oldfd_attch" value="<?php echo $row->fd_attch; ?>" readonly>
                                            <strong><a style="text-decoration: none;"
                                                    href="<?php echo SITE_URL; ?>/basic/finance/dwnldfdatt.php?id=<?php echo $row->id; ?>&&download_file=<?php echo $row->fd_attch; ?>"
                                                    target="_blank"><?php echo $row->fd_attch; ?></a></strong>
                                            <?php } ?>
                                            <input type="file" name="fd_attch" id="fd_attch" class="form-control"
                                                autocomplete="off">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">


                                </div>
                                <input type="submit"
                                    name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt"; } ?>"
                                    id="fdrsbmt"
                                    value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "Submit";} ?>"
                                    class="btn btn-success mr-2 mb-2" style="float:right; ">
                            </form>
                            <p style="padding-top:20px;">&nbsp;</p>
                            <!-- //Body Ends Here -->
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
</div>