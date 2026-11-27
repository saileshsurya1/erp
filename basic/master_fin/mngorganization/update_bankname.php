<?php
echo "hiii";exit;
require_once('../../auth.php');

require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
echo "<pre>"; print_r($_POST);exit;
if ($_POST['action'] === 'updatesbmt') {
    $id=$_GET['id'];
    $organisation =  mysqli_real_escape_string($con, $_POST['organisation']);
    $description =  mysqli_real_escape_string($con, $_POST['description']);
    $cin_no =  mysqli_real_escape_string($con, $_POST['cin_no']);

    $sql = mysqli_query($con,"SELECT `id` FROM `prj_organisation` WHERE `organisation` LIKE '$organisation' AND `id`!='$id' ");
    $count = mysqli_num_rows($sql);
    if ($count > 0 ) {
      echo "2"; 
    }else{
      if($_POST['fa_id_pic_u']!='' && $_FILES['fa_id_pic']['name']== FALSE)
      {
        $fa_id = $_POST['fa_id_pic_u']; // hidden value
      } else {
        if($_FILES['fa_id_pic']['name'] != ''){
          $exto = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_EXTENSION);    
          $fname = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_FILENAME);
          $fa_id = $fname.'-'.time().rand(1000,9999).'.'.$exto;
          $faupl = move_uploaded_file($_FILES["fa_id_pic"]["tmp_name"], '../photo_id/'.$fa_id);
        } else {
          $fa_id = '';    
        }
      } 
      if($_POST['stmp_id_pic']!='' && $_FILES['stmp_id_pic']['name']== FALSE)
      {
        $sfa_id = $_POST['stmp_id_pic']; // hidden value
      } else {
        if($_FILES['stmp_id_pic']['name'] != ''){
          $stexto = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_EXTENSION);    
          $sfname = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_FILENAME);
          $sfa_id = $sfname.'-'.time().rand(1000,9999).'.'.$stexto;
          $sfaupl = move_uploaded_file($_FILES["stmp_id_pic"]["tmp_name"], '../photo_id/'.$sfa_id);
        } else {
          $sfa_id = '';    
        }
      }   

      $updqry = "UPDATE `prj_organisation` SET `organisation`='$organisation',`ltrhead_image`='$fa_id',`stmp_id_pic`='$sfa_id',`description`='$description',`cin_no`='$cin_no', `status` ='0',`stage_no`= '0' WHERE `id`=".$id;
      $updsql = mysqli_query($con, $updqry);
      $message = "Organization Name: ".$organisation." updated successfully. ";
      $created_at = date("Y-m-d H:i:s");
      $created_by = $_SESSION['ERP_SESS_ID'];
      $stage_no = '0';
      $approve_status = '0';
      $parent_id = $id;
      $remark = "Rechecked"; 
      $up_state_history_details = "INSERT INTO `prj_organization_history_details` (`parent_id`, `message`, `created_at`, `created_by`,`remark`, `stage_no`, `approve_status`) VALUES ('$parent_id', '$message', '$created_at', '$created_by','$remark', '$stage_no', '$approve_status')";
      $up_state_history_details_sql = mysqli_query($con, $up_state_history_details);

      if($updsql && $up_state_history_details_sql) {
      ///*******notification add*********///
        $menuurl = "master_fin/mngorganization/mngorg.php";
        $menuid = getMenuById($con,$menuurl);
        $dept_id = getdeptid($con,$empid);
        $stage_no = '0';
        $status = '0';
        $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
        // echo $employeeid;exit;
        $status_type = "Updated";
        $last_id = '';
        $page_url = "master_fin/mngorganization/mngorg.php";
        $notmsg = "Organization Name :". $organisation . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
        sendWfnotification($con,$notmsg,$last_id,"Manage Organization Details",'','',$employeeid,$page_url,$created_by);
        /*notification */                            
          echo "1"; 
      } else {
        echo "0"; // Error indicator
      }
    }
}
?>