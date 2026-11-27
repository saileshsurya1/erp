<?php
$filename="Project_List".date("Y-m-d").".csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
?>
<?php
  $action = $_REQUEST['action'];
  //== Project Details list filter Excel
  if($action == "prj_list"){
    //print_r($_GET); exit;
    $file = fopen($filename,"w");

    $prj_id = $_GET['prj_id'];
    $type = $_GET['type'];
    $org_id = $_GET['org_id'];
    $status = $_GET['status'];
    $formdate = $_GET['formdate'];
    $tdate = $_GET['tdate'];
    $tab_listdata = $_GET['tab_listdata'];
    $search_input_all = $_GET['search_input_all'];
    $menuid = $_GET['menuid'];

    $where_con = '';
    $filter_where_con ='';

    if($prj_id!=""){
      $filter_where_con .= " AND (x.pname LIKE '%".$prj_id."%' || x.id LIKE '%".$prj_id."%')";
      //$filter_where_con .= " AND (pname='".$prj_id."' || id='".$prj_id."')";
    }
    if($type !=''){
      $filter_where_con .= " AND x.`ptype`='".$type."'";
    }

    if($org_id !=''){
      $filter_where_con .= " AND x.`ptype_org` ='".$org_id."'";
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
            $filter_where_con .= " AND (x.pname LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%' || x.ptype LIKE '%" . $search_input_all . "%' || y.organisation LIKE '%" . $search_input_all . "%')";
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
    
    $column_header = array("Sl.No.","Project Name","Project ID","Type","Organization","Created On","Status","Status Details");
    fputcsv($file,$column_header);

    $i = 0;
    $statement = mysqli_query($con,"SELECT x.*, CASE WHEN x.ptype_org <> '' THEN y.organisation ELSE '' END AS organisation FROM `prj_project` x LEFT JOIN `prj_organisation` y ON x.`ptype_org`=y.id $where_con $filter_where_con ORDER BY x.`id` DESC ");

    while($fetch = $statement->fetch_object()){
      $i++;
      $prj_nm = $fetch->pname;
      $project_id = $fetch->id;
      $prj_type = $fetch->ptype;
      $created_by = $fetch->created_by;
      $status = $fetch->status;
      $stage_no = $fetch->stage_no;
      // organization
      $org_nm = $fetch->organisation; 
      $creatn_dt = date('d-m-Y H:i:sa', strtotime($fetch->created_on));

      //- status with
      $histrytable = "prj_project_apvl_histry"; //- history table 
      $history_fornid = "prj_id";
      $maintbl_id = $project_id; // - main table id
      $histry_apvlid = "apvl_id"; //= history table approval by id
      $histry_act_status = 'approve_status'; //= history table where approval status store
      $histry_remrk = "remark"; //history table 

      $deptid = getdeptid($con, $created_by);
      
      $resultapp = mysqli_query($con,"SELECT * FROM `prj_project_apvl_histry` WHERE prj_id='$fetch->id' ORDER BY id DESC LIMIT 1");
      /*if($resultapp->num_rows == '0'){
        if($fetch->status == '1')$data = "Approved";
        if($fetch->status == '1')$color = 'color:Green';
      }else {*/
        if ($status == '0' || $status == '2') {
          $data =  payliststatuswith($con, $menuid, $stage_no, $status, $project_id, '', $deptid, '', $created_by);
          
        } else {
          $data = statuswithother($con, $histrytable, $history_fornid, $maintbl_id, $status, $histry_apvlid);
          
        }
      //}
      //= status
      if($status == '0'){
        $stat = 'Request Raised';
        
      }else{
        if($resultapp->num_rows == 0){
          if($status == 1)$stat = "Approved";
        }else {
          $stat =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
          
        }
      }
      $Data = array($i,$prj_nm,$project_id,$prj_type,$org_nm,$creatn_dt,$stat,$data);
      fputcsv($file,$Data);

      
    }

    //=after loop close
    fclose($file);

    readfile($filename);
    unlink($filename);
    exit();

  }
?>