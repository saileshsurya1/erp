<?php require_once('../../config.php'); ?>
<?php require_once('../../workflownotif.php'); ?>
 <?php 
  $approve_id = $_POST['approve_data'];
  $unik_id = $_POST['unik_id'];
  $stage = $_POST['stage'];
  
  $query_main_data = mysqli_query($con, "SELECT * FROM `tend_orderentry` WHERE `unique_code` = '$unik_id'");
  $main_data = mysqli_fetch_object($query_main_data);
  ?>

  <?php if($stage == 'loi'){
    
    
    $loi_update="UPDATE `tend_loi` SET `status_loi` = '$approve_id'  WHERE `order_entry_id`='$unik_id'";

    $sql2 = mysqli_query($con , $loi_update);

    $query_loi = mysqli_query($con, "SELECT * FROM `tend_loi` WHERE `order_entry_id` = '$unik_id'");
    $loi_data = mysqli_fetch_object($query_loi);

    // Notification send code
    
  $dte  = date('Y-m-d');     
  $result1 = mysqli_query($con,"SELECT * FROM hr_employee_service_register WHERE department_id= '3' AND (addnl_lst_wrking_dt>'$dte' OR addnl_lst_wrking_dt = '0000-00-00' OR addnl_lst_wrking_dt!='$dte')");
  $emp_list =array();
  while($prfq=mysqli_fetch_object($result1)){
  if($prfq->ref_id==0) {
    $emp_id = $prfq->emp_name;                          
    $bidqry = mysqli_query($con, "SELECT * FROM mstr_emp  WHERE status='1' AND id= '$emp_id' ORDER BY fullname ASC");
    $results = mysqli_fetch_assoc($bidqry);
    $id_list = $results['id'];
    if (!empty($id_list)) {
      $emp_list[] = $id_list;       
    }
  
    } else {
      $bidqry = mysqli_query($con, "SELECT * FROM mstr_emp  WHERE status='1' AND mstr_ref_id = '$prfq->ref_id' ORDER BY fullname ASC");   
      $results = mysqli_fetch_assoc($bidqry);
      $id_list = $results['id'];
      if (!empty($id_list)) {
        $emp_list[] = $id_list;       
      }
                  
    }                     
  
  
  }
  // echo '<pre>';print_r($emp_list);exit;
  $created_by = $loi_data->created_by;
  $req_no = $main_data->otndrname;
  // $amount = "";
  $apprv_id = implode(',',$emp_list);
  $created_id = $loi_data->created_by;
  $stge = '';
  if($approve_id == 1){
     $stge = '2nd Stage';
  }
  else if($approve_id == 2){
    $stge = 'All LOI Stage';
  }
  $type_name = "Tender Order Entry LOI";
  $amount = "NA";
  $last_id = 0;
  
  // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
  $msg = "New Order Entry added by ".$_SESSION['ERP_SESS_FULLNAME']." with tender no:- ".$req_no." for ".$stge."LOI approval";
  // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
  $page_url = "tender/oder_entry_new.php";

  sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
  
  
  // Notification send code
    
  }
    ?>

<?php if($stage == 'loa'){
    
    
    $loa_update="UPDATE `tend_loa` SET `status` = '$approve_id'  WHERE `order_entry_id`='$unik_id'";

    $sql2 = mysqli_query($con , $loa_update);


    $query_loa = mysqli_query($con, "SELECT * FROM `tend_loa` WHERE `order_entry_id` = '$unik_id'");
    $loa=mysqli_fetch_object($query_loa);


     // Notification send code
    
     $dte  = date('Y-m-d');     
     $result1 = mysqli_query($con,"SELECT * FROM hr_employee_service_register WHERE department_id= '3' AND (addnl_lst_wrking_dt>'$dte' OR addnl_lst_wrking_dt = '0000-00-00' OR addnl_lst_wrking_dt!='$dte')");
     $emp_list =array();
     while($prfq=mysqli_fetch_object($result1)){
     if($prfq->ref_id==0) {
       $emp_id = $prfq->emp_name;                          
       $bidqry = mysqli_query($con, "SELECT * FROM mstr_emp  WHERE status='1' AND id= '$emp_id' ORDER BY fullname ASC");
       $results = mysqli_fetch_assoc($bidqry);
       $id_list = $results['id'];
       if (!empty($id_list)) {
         $emp_list[] = $id_list;       
       }
     
       } else {
         $bidqry = mysqli_query($con, "SELECT * FROM mstr_emp  WHERE status='1' AND mstr_ref_id = '$prfq->ref_id' ORDER BY fullname ASC");   
         $results = mysqli_fetch_assoc($bidqry);
         $id_list = $results['id'];
         if (!empty($id_list)) {
           $emp_list[] = $id_list;       
         }
                     
       }                     
     
     
     }
     // echo '<pre>';print_r($emp_list);exit;
     $created_by = $loa->created_by;
     $req_no = $main_data->otndrname;
     // $amount = "";
     $apprv_id = implode(',',$emp_list);
     $created_id = $loa->created_by;
     $stge = '';
       if($approve_id == 1){
          $stge = '2nd Stage';
       }
      
       $type_name = "Tender Order Entry LOA";
       $amount = "NA";
       $last_id = 0;
       
       // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
       $msg = "New Order Entry added by ".$_SESSION['ERP_SESS_FULLNAME']." with tender no:- ".$req_no." for ".$stge."LOA approval";
       // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
       $page_url = "tender/oder_entry_new.php";
  
       sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
     
     
     // Notification send code
    
  }
    ?>

<?php if($stage == 'ga'){
    
    
    $ga_update="UPDATE `tend_ga` SET `approval_status` = '$approve_id'  WHERE `order_entry_id`='$unik_id'";

    $sql2 = mysqli_query($con , $ga_update);

    $query_ga = mysqli_query($con, "SELECT * FROM `tend_ga` WHERE `order_entry_id` = '$unik_id'");
    $ga=mysqli_fetch_object($query_ga);


    // Notification send code
    
   $dte  = date('Y-m-d');     
   $result1 = mysqli_query($con,"SELECT * FROM hr_employee_service_register WHERE department_id= '3' AND (addnl_lst_wrking_dt>'$dte' OR addnl_lst_wrking_dt = '0000-00-00' OR addnl_lst_wrking_dt!='$dte')");
   $emp_list =array();
   while($prfq=mysqli_fetch_object($result1)){
   if($prfq->ref_id==0) {
     $emp_id = $prfq->emp_name;                          
     $bidqry = mysqli_query($con, "SELECT * FROM mstr_emp  WHERE status='1' AND id= '$emp_id' ORDER BY fullname ASC");
     $results = mysqli_fetch_assoc($bidqry);
     $id_list = $results['id'];
     if (!empty($id_list)) {
       $emp_list[] = $id_list;       
     } 
   
     } else {
       $bidqry = mysqli_query($con, "SELECT * FROM mstr_emp  WHERE status='1' AND mstr_ref_id = '$prfq->ref_id' ORDER BY fullname ASC");   
       $results = mysqli_fetch_assoc($bidqry);
       $id_list = $results['id'];
       if (!empty($id_list)) {
         $emp_list[] = $id_list;       
       }
                   
     }                     
   
   
   }

  $created_by = $ga->created_by;
  $req_no = $main_data->otndrname;
  // $amount = "";
  $apprv_id = implode(',',$emp_list);
  $created_id = $ga->created_by; 
  $stge = 'All Stage Approved';
  $type_name = "Tender Order Entry All Approve Done";
  $amount = "NA";
  $last_id = 0;
  
  // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
  $msg = "New Order Entry added by ".$_SESSION['ERP_SESS_FULLNAME']." with tender no:- ".$req_no." for ".$stge."stage approval";
  // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
  $page_url = "tender/oder_entry_new.php";
  
  sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
 
  // Notification send code



    if($approve_id == 2){

    $final_update="UPDATE `tend_orderentry` SET `status` = '1'  WHERE `unique_code`='$unik_id'";

    $sql_final = mysqli_query($con , $final_update);


     // Notification send code
    
$dte  = date('Y-m-d');     
$result1 = mysqli_query($con,"SELECT * FROM hr_employee_service_register WHERE department_id= '3' AND (addnl_lst_wrking_dt>'$dte' OR addnl_lst_wrking_dt = '0000-00-00' OR addnl_lst_wrking_dt!='$dte')");
$emp_list =array();
while($prfq=mysqli_fetch_object($result1)){
if($prfq->ref_id==0) {
  $emp_id = $prfq->emp_name;                          
  $bidqry = mysqli_query($con, "SELECT * FROM mstr_emp  WHERE status='1' AND id= '$emp_id' ORDER BY fullname ASC");
  $results = mysqli_fetch_assoc($bidqry);
  $id_list = $results['id'];
  if (!empty($id_list)) {
    $emp_list[] = $id_list;       
  } 

  } else {
    $bidqry = mysqli_query($con, "SELECT * FROM mstr_emp  WHERE status='1' AND mstr_ref_id = '$prfq->ref_id' ORDER BY fullname ASC");   
    $results = mysqli_fetch_assoc($bidqry);
    $id_list = $results['id'];
    if (!empty($id_list)) {
      $emp_list[] = $id_list;       
    }
                
  }                     


}
// echo '<pre>';print_r($emp_list);exit;
$created_by = $ga->created_by;
$req_no = $main_data->otndrname;
// $amount = "";
$apprv_id = implode(',',$emp_list);
$created_id = $ga->created_by; 
$stge = 'All Stage Approved';
$type_name = "Tender Order Entry All Approve Done";
$amount = "NA";
$last_id = 0;

// New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
$msg = "New Order Entry added by ".$_SESSION['ERP_SESS_FULLNAME']." with tender no:- ".$req_no." for ".$stge."stage approval";
// $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
$page_url = "tender/oder_entry_new.php";

sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);


// Notification send code


    }
    
  }
    ?>
    <!-- 
            ::Page Nomenclature::

            # Module Name: Tender
            # Page Name: aprove_order_entry.php
            # About Page: Approve ajax.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-12-12 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: tend_orderentry,tend_ga,tend_loa,tend_loi.
        -->