<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   require_once '../../new_header.php'; 
   include('../../approvalmatrixfunction.php');
   date_default_timezone_set("Asia/Kolkata");
   include_once('../../workflownotif.php');
?>

<?php                           //Insert query for store data.

  if (isset($_POST['advloanreq'])) { //insert query
        // $name_id = $_SESSION['ERP_SESS_ID'];$_SESSION['ERP_SESS_FULLNAME']
      $emp_srvc_reg_id = mysqli_real_escape_string($con, $_POST['emp_srvc_reg_id']);
         $name_id = mysqli_real_escape_string($con, $_POST['fullname_id']);
      $department_id = mysqli_real_escape_string($con, $_POST['department_id']);
      $location_id = mysqli_real_escape_string($con, $_POST['location_id']);
         $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
         $doj = mysqli_real_escape_string($con, $_POST['doj']);

         $salary = mysqli_real_escape_string($con, $_POST['salary']);
         $l_amount = $_POST['l_amount'];
        $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
        $message= mysqli_real_escape_string($con, $_POST['message']);
         $created_on = date('Y-m-d H:i:s');
         $sessionid = $_SESSION['ERP_SESS_ID'];
         $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
     
     
      $req = mysqli_query($con,"SELECT `id` FROM `hr_advanceloan_request` order by `id` DESC limit 1;");
     $count = mysqli_num_rows($req);
          if($count >= 1) {
          $get_last_id = mysqli_fetch_object($req);
              //echo $get_last_id->id;
              $digitc = $get_last_id->id+1;
              //echo $digitc.'<br>';
          $req_id = 'LAREQ/'.$digitc;
              //echo $req_id;
          } else {
          $req_id = 'LAREQ/1';
          }
      $insqry = "INSERT INTO hr_advanceloan_request (emp_srvc_reg_id, req_id,  fullname_id, org_id, department_id, location_id, doj, salary, l_amount, purpose, message, created_on, status,app_status,stage) VALUES('$emp_srvc_reg_id', '$req_id', '$name_id', '$org_id', '$department_id', '$location_id', '$doj', '$salary', '$l_amount', '$purpose', '$message','$created_on','1','0','0')";
      $sql=mysqli_query($con, $insqry);
    
        $last_id = mysqli_insert_id($con);
        
        $sql2 = mysqli_query($con , "INSERT INTO `hr_advanceloan_request_history` (`lo_id`, `action_by`, `status`, `app_status`,`created_on`,`msg`,`ip_add`) VALUES ('$last_id', '$sessionid', '1', '0', '$created_on','$message','$ip_address')");
        
        if ($sql) {
                //=========Work Flow Notification============
             $created_on = date('Y-m-d H:i:s');
             $page_url = "hr/loan_advance/loan_listing_approve_user.php?lo_type=pending";
             $menuid = getMenuById($con,$page_url);
             $sessionid = $_SESSION['ERP_SESS_ID'];
             $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
             $efqcr = mysqli_query($con, $eqcr);
             $egqcr = mysqli_fetch_object($efqcr);
             $created_by = $egqcr->fullname;
             $stage_no = 0;
             $status = 0;
             $deptid = getdeptid($con,$sessionid);
             $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
             
             $notificationmsg = " Loan Request ".$req_id." is created by ".$created_by." waiting for 1st stage approval in your side."; //notification msg
      
             sendWfnotification($con, $notificationmsg, $last_id, "Loan Request", '', '',  $reciever, "hr/loan_advance/viewadvanceloan.php?id=".$req_id." &view_id=". $last_id . "&menuid=" . $menuid . "", $sessionid);
             //saveNotice($con, $tar_id, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
             //=========Work Flow Notification============
             
               echo "<script>alert('Loan Apply Successfully.');window.location.replace('loan_listing_add_user.php');</script>";
           
        } else {
            echo "<script>
                    alert('something is wrong try agian ');
                    window.location.href = 'advanceloanrequest.php';
                  </script>";
        }

  }
?>
<?php                                                      // query for update  edited data.
  if(isset($_POST['upadvloan'])){ //update query   
    $req_id=$_POST['req_id'];
    $last_id=$_GET['view_id'];
    $l_amount = $_POST['l_amount'];
    $purpose = mysqli_real_escape_string($con, $_POST['purpose']); 
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

      $upsql = mysqli_query($con, "UPDATE `hr_advanceloan_request` SET `l_amount`='$l_amount',`purpose`='$purpose',`message`='$message',`app_status`='0',`stage`='0' WHERE req_id='$req_id'");
      $sql2 = mysqli_query($con , "INSERT INTO `hr_advanceloan_request_history` (`lo_id`, `action_by`, `status`, `app_status`,`created_on`,`msg`,`ip_add`) VALUES ('$last_id', '$sessionid', '1', '0', '$created_on','$message','$ip_address')");

     if ($upsql) {
                //=========Work Flow Notification============
             $created_on = date('Y-m-d H:i:s');
             $page_url = "hr/loan_advance/loan_listing_approve_user.php?lo_type=pending";
             $menuid = getMenuById($con,$page_url);
             $sessionid = $_SESSION['ERP_SESS_ID'];
             $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
             $efqcr = mysqli_query($con, $eqcr);
             $egqcr = mysqli_fetch_object($efqcr);
             $created_by = $egqcr->fullname;
             $stage_no = 0;
             $status = 0;
             $deptid = getdeptid($con,$sessionid);
             $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
             
             $notificationmsg = " Loan Request ".$req_id." is UPDATE by ".$created_by." waiting for 1st stage approval in your side."; //notification msg
      
             sendWfnotification($con, $notificationmsg, $last_id, "Loan Request", '', '',  $reciever, "hr/loan_advance/viewadvanceloan.php?id=".$req_id." &view_id=". $last_id . "&menuid=" . $menuid . "", $sessionid);
             //saveNotice($con, $tar_id, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
             //=========Work Flow Notification============
             
               echo "<script>alert('Loan UPDATE Successfully.');window.location.replace('loan_listing_add_user.php');</script>";
           
        } else {
            echo "<script>
                    alert('something is wrong try agian ');
                    window.location.href = 'advanceloanrequest.php';
                  </script>";
        }
  }

?>
<?php                         //fetch query for edit record.
  if(isset($_GET['id'])){ 
      $req_id=$_GET['id'];
      $ftqry = mysqli_query($con, "SELECT x.*,y.organisation FROM hr_advanceloan_request x, prj_organisation y  WHERE req_id='$req_id' AND x.org_id=y.id ");
      echo "SELECT x.*,y.organisation FROM hr_advanceloan_request x, prj_organisation y  WHERE req_id='$req_id' AND x.org_nm=y.id ";
      $result =mysqli_fetch_object($ftqry);
  }
?>

<?php
  if(isset($_SESSION['ERP_SESS_ID'])){
      $session_id = $_SESSION['ERP_SESS_ID'];
      $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
      $res = mysqli_fetch_object($qry);
      $a = $res->mstr_ref_id;
    if($a == 0){
      $ftchfrmdata = mysqli_query($con, "SELECT x.id, x.fullname,y.id,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, z.organisation FROM mstr_emp x, hr_employee_service_register y, prj_organisation z WHERE x.id=y.emp_name AND y.org_nm= z.id AND x.id='$session_id'");
      $mstrdata =mysqli_fetch_object($ftchfrmdata);
      
    }else{
      $ftchfrmdata = mysqli_query($con, "SELECT x.id, x.mstr_ref_id, x.fullname, y.id,y.emp_name,y.date_of_joining, y.org_nm, y.total_ctc,y.department_id,y.location_id, z.organisation FROM mstr_emp x, hr_employee_service_register y, prj_organisation z WHERE x.mstr_ref_id=y.ref_id AND y.org_nm= z.id AND y.ref_id='$a'");
      $mstrdata =mysqli_fetch_object($ftchfrmdata);
    }
  }
    //query to fetch master data
?>

  <div id="page-wrapper">
      <section class="top-sec">
         <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center"><?php if(isset($_GET['id'])) { echo "Edit Loan Details :"; } else { echo "Advance Loan Request :" ;} ?>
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
                        <div class="form-group">
                           <label for="name">Name</label>
                                <!--Hidden Input for edit request id.-->
                               <input type="hidden" name="req_id" id="" value="<?php if(isset($_GET['id'])){echo $result ->req_id ;}?>" class="form-control" autocomplete="off" readonly> 
                                <!--Hidden Input for name_id id.-->
                               <input type="hidden" name="emp_srvc_reg_id" id="" value="<?php if(isset($_GET['id'])){echo $result ->emp_srvc_reg_id ;}else{ echo $mstrdata->id;} ?>" class="form-control" autocomplete="off" readonly> 
                                                
                                <!--Hidden Input for name_id id.-->
                               <input type="hidden" name="fullname_id" id="" value="<?php if(isset($_GET['id'])){echo $result ->fullname_id ;}else{ echo $_SESSION['ERP_SESS_ID'];} ?>" class="form-control" autocomplete="off"  readonly> 
                               
                                <!--Hidden Input for department id.-->
                               <input type="hidden" name="department_id" id="" value="<?php if(isset($_GET['id'])){echo $result ->department_id ;}else{ echo $mstrdata->department_id;} ?>" class="form-control" autocomplete="off"  readonly> 
                                <!--Hidden Input for location id.-->
                               <input type="hidden" name="location_id" id="" value="<?php if(isset($_GET['id'])){echo $result ->location_id ;}else{ echo $mstrdata->location_id;} ?>" class="form-control" autocomplete="off"  readonly> 

                            <input type="text" name="fullname" id="name_id" value="<?php if(isset($_GET['id'])){echo $_SESSION['ERP_SESS_FULLNAME'];}else{ echo $mstrdata->fullname;} ?>" class="form-control" autocomplete="off" placeholder="Name" readonly> 
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="org">Organisation</label>
                           <select name="org_id" id="organisation" class="form-control" autocomplete="off" readonly >
                              <option value="<?php if(isset($_GET['id'])){echo $result ->org_id ;}else{ echo $mstrdata->org_nm;} ?>">
                                <?php if(isset($_GET['id'])){echo $result ->organisation ;}else{ echo $mstrdata->organisation;}?>
                                </option>
                            </select>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="doj">DOJ</label>
                              <input type="text" name="doj" id="doj" value="<?php if(isset($_GET['id'])){ echo date('d-m-Y', strtotime($result->doj));}else{ echo date('d-m-Y', strtotime($mstrdata->date_of_joining));} ?>" class="form-control"  autocomplete="off" placeholder="DOJ" readonly>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="salary">Salary</label>
                            <input type="text" name="salary" id="salary"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->salary;}else{ echo $mstrdata->total_ctc;} ?>" autocomplete="off" placeholder="Salary" readonly>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="purpose">Purpose</label>
                           <input type="text" name="purpose" id="purpose"  value="<?php if(isset($_GET['id'])){ echo $result->purpose;} ?>" class="form-control" autocomplete="off" placeholder="Purpose"> 
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="amount">Need(Amount)</label>
                             <input type="text" name="l_amount" id="l_amount"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->l_amount;} ?>" autocomplete="off" placeholder="Loan Amount"> </div>
                        </div>
                     </div>
                     
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="msg">Message</label>
                           <textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" ><?php if(isset($_GET['id'])){ echo $result->message;} ?></textarea>
                        </div>
                     </div>
                     <div class="col-lg-12 col-md-12 col-md-12 col-xs-12">    
                        <div class="form-group mb-0 mt-3">
                            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upadvloan"; } else { echo "advloanreq" ;} ?>" id="advloanreq" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">   
                        </div>
                     </div>
               </div>
            </form>
         </div>
      </section>           
  </div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<!------------------------------------------------Validation Script-------------------------------------------------------------->
<script type="text/javascript">      
    $(document).ready(function(){
      $("#advloanreq").click(function(){
          var l_amount = $("#l_amount").val();
          var purpose = $("#purpose").val();
          var message = $("#message").val();
          var no = /^[0-9]+\.?[0-9]*$/;

           // alert(loan_amt);
          if (l_amount == ''){
            $('#l_amount').css("border","1px solid #ec1313");
            alert("Enter Loan Amount.");
            $('#l_amount').focus();
              return false;
          }else if (!l_amount.match(no)){
            $('#l_amount').css("border","1px solid #ec1313");
            alert("Enter Digit.");
            $('#l_amount').focus();
              return false;
          }else if (purpose == ''){
            $('#l_amount').css("border","1px solid #D3D3D3");
            $('#purpose').css("border","1px solid #ec1313");
            alert("Enter Purpose.");
            $('#purpose').focus();
              return false;
          }else if (message == ''){
            $('#l_amount, #purpose').css("border","1px solid #D3D3D3");
            $('#message').css("border","1px solid #ec1313");
            alert("Enter Any Message");
            $('#message').focus();
              return false;
          }else{
              return true;
          }

      });
    });
</script>

   
  




