<?php

require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');

if ($_POST['action'] === 'editbgsbmt') {
    $id=$_GET['id']; 
    $orgnstion = mysqli_real_escape_string($con, $_POST['orgnstion']);
    $bgpreprd_dt = mysqli_real_escape_string($con, $_POST['bgpreprd_dt']);
    $bgdoc_no = mysqli_real_escape_string($con, $_POST['bgdoc_no']);
    $bgd_dt = mysqli_real_escape_string($con, $_POST['bgd_dt']);
    $bg_bnknm = mysqli_real_escape_string($con, $_POST['bg_bnknm']);
    $bg_amnt = mysqli_real_escape_string($con, $_POST['bg_amnt']);
    $bgexpr_dt = mysqli_real_escape_string($con, $_POST['bgexpr_dt']);
    $dept_bg = mysqli_real_escape_string($con, $_POST['dept_bg']);
    $isuedto = mysqli_real_escape_string($con, $_POST['isuedto']);
    $state_bg = mysqli_real_escape_string($con, $_POST['state_bg']);
    $purpose_bg = mysqli_real_escape_string($con, $_POST['purpose_bg']);
    $in_favour_of = mysqli_real_escape_string($con, $_POST['in_favour_of']);
    $bgclaim_dt = mysqli_real_escape_string($con, $_POST['bgclaim_dt']);  
    if ($_FILES['bg_attch']['name'] != '' || !empty($_FILES['bg_attch']['name'])) {
      $image = $_FILES['bg_attch']['name'];
      $filename = $image;
      $attach_file = "images/" . $filename;
      $isUploaded = move_uploaded_file($_FILES["bg_attch"]["tmp_name"], $attach_file);
  } else {
      $filename = "";
  }
  $totl_amnt = mysqli_real_escape_string($con, $_POST['totl_amnt']);
  $sanction_name = mysqli_real_escape_string($con, $_POST['sanction_name']);
  $created_by = $_SESSION['ERP_SESS_ID'];
  $created_on = date('Y-m-d H:i:s');

    $sql = mysqli_query($con,"SELECT `id` FROM `fin_bgdtls` WHERE `bgdoc_no` LIKE '$bgdoc_no' AND `id`!='$id' ");
    $count = mysqli_num_rows($sql);

    if ($count > 0 ){
      echo "2";
    }else{

      $up_bg = "UPDATE `fin_bgdtls` SET `orgnstion`='$orgnstion',`bgpreprd_dt`='$bgpreprd_dt',`bgdoc_no`='$bgdoc_no',`bgd_dt`='$bgd_dt',`bg_bnknm`='$bg_bnknm',`bg_amnt`='$bg_amnt',`bgexpr_dt`='$bgexpr_dt',`dept_bg`='$dept_bg',`isuedto`='$isuedto',`state_bg`='$state_bg',`purpose_bg`='$purpose_bg',`in_favour_of`='$in_favour_of',`bgclaim_dt`='$bgclaim_dt',`bg_attch`='$filename',`totl_amnt`='$totl_amnt',`status`='0', `sanction_name`='" . $sanction_name . "', `stage_no`= '0' WHERE `id`=".$id;
      $up_bg_sql = mysqli_query($con, $up_bg);   
      $message = $_POST['bg_bnknm'] . " BG Number:" . $_POST['bgdoc_no'] . " updated successfully. ";
     
      $created_at = date("Y-m-d H:i:s");
      $created_by = $_SESSION['ERP_SESS_ID'];
      $stage_no = '0';
      $approve_status = '0';
      $fin_bg_id = $id;
      $remark = "Rechecked"; 
      $up_bg_history_details = "INSERT INTO `fin_bg_enquiry_msgs` (`fin_bg_id`, `message`, `hold_days`, `created_at`, `hold_end_date`, `created_by`, `remarks`, `stage_no`,  `bg_status`) VALUES ('$fin_bg_id', '$message', '', '$created_at', '', '$created_by', '$remark', '$stage_no', '$approve_status')";      
      $up_bg_history_details_sql = mysqli_query($con, $up_bg_history_details);
      
      if($up_bg_sql && $up_bg_history_details_sql) {
       
      ///*******notification add*********///
        $menuurl = "finance/security/allbg.php";
        
        $menuid = getMenuById($con,$menuurl);
        
        $dept_id = getdeptid($con,$empid);
        $stage_no = '0';
        $status = '0';
        $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");       
        $status_type = "Updated";
        $last_id = '';
        $page_url = "finance/security/allbg.php";
        $notmsg = $_POST['bg_bnknm'] . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
        sendWfnotification($con,$notmsg,$last_id,"BG Details",'','',$employeeid,$page_url,$created_by);
        /*notification */                            
          echo "1"; 
      } else {
        echo "0"; // Error indicator
      }
    } 
}
?>