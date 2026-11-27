<?php 
require_once('../../auth.php');
require_once('../../config.php'); 

$session_id = $_SESSION['ERP_SESS_ID'];
   // Business Unit Insert-qry
     if((isset($_POST['rasbmt']))){
       $emp_ids = $_POST['emp_id'];
       $authority = $_POST['authority'];
       $auth_dept =  $_POST['auth_dept'];
       $created_by = $_SESSION['ERP_SESS_ID'];// Created by
       $created_on = date('Y-m-d H:i:s');// Created On
       $emp_id_cnt = count($emp_ids);
       for($i=0;$i<$emp_id_cnt;$i++){
         $emp_id=$emp_ids[$i];
         $auth_emp_id=$authority[$i];
         $dupcheck = mysqli_query($con, "SELECT * FROM module_set_reporting_auth WHERE abbreviation='RA' AND emp_id = '$emp_id' AND auth_dept='$auth_dept'");
         if ((mysqli_num_rows($dupcheck)) > 0) {
            $updt_reporting_auth = mysqli_query($con,"UPDATE module_set_reporting_auth SET auth_emp_id='$auth_emp_id' WHERE abbreviation='RA' AND emp_id = '$emp_id' AND auth_dept='$auth_dept'");
            if($updt_reporting_auth){
              $mstrdtls = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '".$emp_id."'");
              $fetchemp = mysqli_fetch_object($mstrdtls);
              if($fetchemp->mstr_ref_id == 0){
                $mstrdetails = mysqli_query($con, "SELECT * FROM hr_employee_service_register WHERE emp_name = '".$fetchemp->id."'");
                $fetchdetails = mysqli_fetch_object($mstrdetails);
              }else{
                $mstrdetails = mysqli_query($con, "SELECT * FROM hr_employee_service_register WHERE ref_id = '".$fetchemp->mstr_ref_id."'");
                $fetchdetails = mysqli_fetch_object($mstrdetails);
              }
              $updt_reporting_auth = mysqli_query($con,"UPDATE hr_employee_service_register SET reporting_person ='".$auth_emp_id."' WHERE id ='".$fetchdetails->id."'");
              
                $updt_reporting_auth_new = mysqli_query($con, "UPDATE hr_assignment_promotion_archive_new t1 INNER JOIN (SELECT row_id, MAX(id) AS max_id FROM hr_assignment_promotion_archive_new WHERE status = '1' AND status_action <> '6' AND status_action <> '' AND row_id = ".$fetchemp->id." GROUP BY row_id ) t2 ON t1.row_id = t2.row_id AND t1.id = t2.max_id SET t1.reporting_auth = '".$auth_emp_id."' WHERE t1.row_id = ".$fetchdetails->id." ");
            }
         } else {
            $insert = mysqli_query($con,"INSERT INTO module_set_reporting_auth(type,abbreviation,emp_id,auth_emp_id,auth_dept,status,created_on,created_by) VALUES('reporting_authority','RA','$emp_id','$auth_emp_id','$auth_dept','1',NOW(),'$created_by')");
            if($insert){
              $mstrdtls = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$emp_id'");
              $fetchemp = mysqli_fetch_object($mstrdtls);
              if($fetchemp->mstr_ref_id == 0){
                $mstrdetails = mysqli_query($con, "SELECT * FROM hr_employee_service_register WHERE emp_name = '$fetchemp->id'");
                $fetchdetails = mysqli_fetch_object($mstrdetails);
              }else{
                $mstrdetails = mysqli_query($con, "SELECT * FROM hr_employee_service_register WHERE ref_id = '".$fetchemp->mstr_ref_id."'");
                $fetchdetails = mysqli_fetch_object($mstrdetails);
              }
              $updt_reporting_auth = mysqli_query($con,"UPDATE hr_employee_service_register SET reporting_person ='".$auth_emp_id."' WHERE id ='".$fetchdetails->id."'");
              
              $updt_reporting_auth_new = mysqli_query($con, "UPDATE hr_assignment_promotion_archive_new t1 INNER JOIN (SELECT row_id, MAX(id) AS max_id FROM hr_assignment_promotion_archive_new WHERE status = '1' AND status_action <> '6' AND status_action <> '' AND row_id = ".$fetchdetails->id." GROUP BY row_id ) t2 ON t1.row_id = t2.row_id AND t1.id = t2.max_id SET t1.reporting_auth = '".$auth_emp_id."' WHERE t1.row_id = ".$fetchdetails->id." ");
            }
            
         }
      }

      $existmsg = "Set Reporting Authority Successfully";
      echo"<script>";
      echo"document.location='set_position.php?cust_type=reprt_auth&existmsg=".$existmsg."&tab=7'";
      echo"</script>";
      //exit;
  }
?>