<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
if(isset($_REQUEST['action']) && ($_REQUEST['action'] == "subprj_list")){ 
  $filename = 'SubProject_List.csv';
  $file = fopen($filename, 'w');
  $column_headers = array("Sl No.", "Project Name","Sub Project Name", "Sub Project ID", "Created By","Created On","Status","Status Details");
  fputcsv($file, $column_headers);
  $sessionid=$_SESSION['ERP_SESS_ID']; //- session id 
  $prj_id = $_GET['prj_id'];
  $subprj_nmid = $_GET['subprj_nmid'];
  $status = $_GET['status'];
  $formdate = $_GET['formdate'];
  $tdate = $_GET['tdate'];
  $tab_listdata = $_GET['tab_listdata'];
  $menuid = $_GET['menuid'];
  
  $where_con = '';
  $filter_where_con ='';

  if($prj_id!=""){
    $filter_where_con .=" AND x.pid ='".$prj_id."' ";
  }
  if($subprj_nmid !=''){
    $filter_where_con .= " AND (x.spname LIKE '%".$subprj_nmid."%' || x.id LIKE '%".$subprj_nmid."%')";
  }
  if($status !=''){
    if($status =='0'){
      $filter_where_con .= " AND x.`status` IN ('0','2')";
    }else{
      $filter_where_con .= " AND x.`status`='".$status."'";
    }
  }  
  if($formdate !='' && $tdate !=''){
    $date = DateTime::createFromFormat('d/m/Y', $formdate);
    $f_date = $date->format('Y-m-d');
    $date1 = DateTime::createFromFormat('d/m/Y', $tdate);
    $t_date = $date1->format('Y-m-d');
   
    $filter_where_con .= " AND date(x.created_on) BETWEEN '".$f_date."' AND '".$t_date."'";  
  }
  
  //- get tab wise data 
  if($tab_listdata =="pending_tab"){
    $where_con .=" WHERE x.`status` IN ('0','2')";
  }else if($tab_listdata=="approval_tab"){
    $where_con .=" WHERE x.`status`='1' ";
  }else if($tab_listdata == "recheck_tab"){
    $where_con .=" WHERE x.`status`='3' AND created_by='$sessionid' ";
  }else if($tab_listdata =="reject_tab"){
    $where_con .=" WHERE x.`status`='6' ";
  }else{
    $where_con .=" WHERE x.`status` NOT IN ('11') ";
  } 

  $i = 0;
  $statement = mysqli_query($con,"SELECT x.*,y.pname FROM `prj_subproject` x 
                                    LEFT JOIN `prj_project` y ON x.`pid` = y.`id` 
                                    $where_con  $filter_where_con ORDER BY x.`id` DESC ");
  if($statement->num_rows > 0){
    while($fetch = $statement->fetch_object()){
      $projct_id = $fetch->pid;
      $prj_nm = $fetch->pname;
      $subprj_nm = $fetch->spname;
      $subproject_id = $fetch->id;
      $created_by = $fetch->created_by;
      $status = $fetch->status;
      $stage_no = $fetch->stage_no;
      $creatn_dt = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
      // created by Name
      if($created_by=='0'){
        $emp_nm = '';
      }else{
        $get_emp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `status`='1'  AND id ='$created_by' ");
        $ftch_emp = $get_emp->fetch_object();
        $emp_nm = $ftch_emp->fullname;
      }
      //- status with
      $histrytable = "prj_subproject_apvl_histry"; //- history table 
      $history_fornid = "subprjid"; //- history table foreign id
      $maintbl_id = $subproject_id; // - main table id
      $histry_apvlid = "apvl_id"; //= history table approval by id
      $histry_act_status = 'approve_status'; //= history table where approval status store
      $histry_remrk = "remark"; //history table 

      $deptid = getdeptid($con, $created_by);
     
      $resultapp = mysqli_query($con,"SELECT id FROM `prj_subproject_apvl_histry` WHERE subprjid='$subproject_id' ORDER BY id DESC LIMIT 1");
      if($resultapp->num_rows == '0'){
        if($fetch->status == '1')$data = "Approved";
        if($fetch->status == '1')$color = 'color:Green';
      }else {
        if ($status == '0' || $status == '2') {
          $data =  payliststatuswith($con, $menuid, $stage_no, $status, $subproject_id, '', $deptid, '', $created_by);
          $color = 'color:Orange';
        } else {
          $data = statuswithother($con, $histrytable, $history_fornid, $maintbl_id, $status, $histry_apvlid);
          if($status == '1')$color = 'color:Green';
          if($status == '3')$color = 'color:blue';
          if($status == '6')$color = 'color:red';
        }
      }
      //= status
      if($status == '0'){
        $stat = 'Request Raised';
        $color = 'color:Orange';
      }else{
        if($resultapp->num_rows == 0){
          if($status == 1)$stat = "Approved";
          if($status == 1)$color = 'color:Green';
        }else {
          $stat =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
          if($status == 1)$color = 'color:Green';
          if($status == 2)$color = 'color:Orange';
          if($status == 3)$color = 'color:blue';
          if($status == 6)$color = 'color:red';
        }
      }
      //- get total pending
      $approver =  checkbutton($con, $menuid, $stage_no, $status, $projct_id, $subproject_id, $deptid, "", $histrytable='', $history_fornid='', $maintbl_id='', $histry_apvlid='', $histry_act_status='', $created_by);

      $approvers_array = explode(",", $approver);
      $cntapprvrs = count($approvers_array);
      if($tab_listdata =="pending_tab"){
        if (in_array($sessionid, $approvers_array) && ($status == 0 || $status == 2)) {
          $i++;
          $data1 = array($i, $prj_nm,$subprj_nm, $subproject_id, $emp_nm,$creatn_dt,$stat,$data);
        }
      }else{
        $i++;
        $data1 = array($i, $prj_nm,$subprj_nm, $subproject_id, $emp_nm,$creatn_dt,$stat,$data);
      }
      // Only write the row if it contains data
      if (array_filter($data1)) {
        fputcsv($file, $data1);
      }
    }
  }
  fclose($file);
  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=" . $filename);
  header("Content-Type: application/csv");
  header("Content-Type: text/html");
  readfile($filename);
  unlink($filename);
  exit();
}
?>