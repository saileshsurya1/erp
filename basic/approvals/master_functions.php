<?php include_once('../download_right_function.php'); ?>
<?php include_once('../approvalmatrixfunction.php'); ?>
<?php
function Total_dwnld_right_hold($con,$sessionid){
  $total_download_right=0;
  $dwnld_access_sql=mysqli_query($con,"SELECT * FROM module_download_access GROUP BY appr_menu_id");
  if(mysqli_num_rows($dwnld_access_sql)>0){
    While($da_row=mysqli_fetch_object($dwnld_access_sql)){
    $menu_id=$da_row->appr_menu_id;
    $total_download_right_access = total_download_right_hold_menu($con,$sessionid,$menu_id);
    $total_download_right=$total_download_right+$total_download_right_access;
    }
  }
  
  $count = $total_download_right;
  return $count;
}

function total_download_right_hold_menu($con,$sessionid,$menu_id) {
  //$stage_no=Getappr_stage_menu($con,$sessionid,$menu_id);

  $approval_munu_sql=mysqli_query($con,"SELECT * FROM module_download_access WHERE  approve_status!='1' AND approve_status!='5' AND approve_status='4' AND appr_menu_id='$menu_id'");

  $access_cnt=mysqli_num_rows($approval_munu_sql);
  $cnt=0;
  if($access_cnt>0){
    while ($access_row=mysqli_fetch_object( $approval_munu_sql)) {
      $creator=$access_row->request_by;
      $emp_details_sql=mysqli_query($con,"SELECT * FROM hr_employee_service_register WHERE emp_name='$access_row->request_by'");
      if(mysqli_num_rows($emp_details_sql)>0){
      $emp_details_res=mysqli_fetch_object($emp_details_sql);
      $dept_id=$emp_details_res->department_id;
      }else{
      $dept_id="";
      }
      $status=$access_row->approve_status;
      $currentstage=$access_row->currentapprovalstage;

      if($dept_id!=""){
      $emp_ids = checkbutton($con,$menu_id,$currentstage,$status,$dept_id);

        if($emp_ids!=0){
        $emp_array=explode(",", $emp_ids);

        }else{
        $emp_array=array();
        }
      }else{
      $emp_ids=0;
      $emp_array=array();
      }
      if($emp_ids!=0 && in_array($sessionid, $emp_array)) {
        $cnt=$cnt+1;
      }
    }
  }

  return $cnt;
}

function Totaldwnld_hold($con,$sessionid,$menu_id){
  $total_download_right_hold_menu = total_download_right_hold_menu($con,$sessionid,$menu_id);

  $count = $total_download_right_hold_menu;
  return $count;
}
?>