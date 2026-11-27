<?php 
$filename = 'SubProject_List.csv';
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
$action = $_REQUEST['action'];
 //== Project Details list filter Excel
if($action == "subprj_list"){
  //print_r($_GET); exit;  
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
  $search_input_all = $_GET['search_input_all'];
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
    //- for all search
    if ($search_input_all != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date !== false) {
                // Successfully parsed the date
                $search_input_all1 = $date->format('Y-m-d');
                $filter_where_con .= " AND date(x.created_on) = '" . $search_input_all1 . "'";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            // Filter other fields (pname, id, ptype, organisation) if not a date
            $filter_where_con .= " AND (y.pname LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%' || x.spname LIKE '%" . $search_input_all . "%'|| m.fullname LIKE '%" . $search_input_all . "%')";
        }
    }
    
    if($col == "" && $ord == "desc"){
      $order_by = "ORDER BY x.`id` desc";
    }else{
      $order_by = " ORDER BY " .$col ." ". $ord;
    }

    if($tab_listdata =="pending_tab"){

      $where_con .=" WHERE x.`status` IN ('0','2')";

    }else if($tab_listdata=="approval_tab"){

      $where_con .=" WHERE x.`status`='1' ";

    }else if($tab_listdata == "recheck_tab"){

      $where_con .=" WHERE x.`status`='3' AND x.`created_by`='$sessionid' ";

    }else if($tab_listdata =="reject_tab"){

      $where_con .=" WHERE x.`status`='6' ";

    }else{
      $where_con .=" WHERE x.`status` NOT IN ('11') ";
      
    } 

  $i = 0;
  $statement = mysqli_query($con,"SELECT x.*,y.pname,CASE WHEN x.created_by <> '' THEN m.fullname ELSE '' END AS fullname FROM `prj_subproject` x LEFT JOIN `prj_project` y ON x.`pid` = y.`id` LEFT JOIN `mstr_emp` m ON x.created_by=m.id $where_con  $filter_where_con ORDER BY x.`id` DESC ");
  if($statement->num_rows  > 0){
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
      $emp_nm = $fetch->fullname;
      
      /*if($created_by=='0'){
        $emp_nm = '';
      }else{
        $get_emp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `status`='1'  AND id ='$created_by' ");
        $ftch_emp = $get_emp->fetch_object();
        $emp_nm = $ftch_emp->fullname;
      }*/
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
  readfile($filename);
  unlink($filename);
  exit();
}

?>