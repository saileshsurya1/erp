<?php
$filename="Requisition_office_ListAll".date("Y-m-d").".csv"; 
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once('../../../../approvalmatrixfunction.php'); /// dynamic approval 
?>
<?php
  $action = $_REQUEST['action'];

  //== Requisition EPC Details list filter Excel
  if($action == "requisiton_officeapvl_list"){
    //print_r($_GET); exit;
    $file = fopen($filename,"w");

    $sessionid = $_SESSION['ERP_SESS_ID']; //- session id 
    $org_id = $_GET['org_id'];
    $prj_id = $_GET['prj_id'];
    //$subprj_id = $_GET['subprj_id'];
    $subprj_id = ($_GET['subprj_id']!='null') ? $_GET['subprj_id'] : '';
    $bil_milestone = $_GET['bil_milestone'];
    $place_id = $_GET['place_id'];
    $req_no = $_GET['req_no'];
    $status = $_GET['status'];
    $formdate = $_GET['formdate'];
    $tdate = $_GET['tdate'];
    $menuid = $_GET['menuid'];
    $tab_listdata = $_GET['tab_listdata'];
    $search_input_all = $_GET['search_input_all'];

    $where_con = '';
    $where_data = '';
    
    if($org_id !=''){
      $where_con .= " AND x.org_id='".$org_id."'";
    }
    if($prj_id!=""){
      $where_con .= " AND x.`project_name`='".$prj_id."'";
    }
    if($subprj_id!=""){
      $where_con .= " AND x.sp_id='".$subprj_id."' ";
    }
    if($bil_milestone !=''){
      $where_con .= " AND c.sub_bms ='".$bil_milestone."'";
    }

    if($place_id !=''){
      $where_con .= " AND x.placed_by='".$place_id."'";
    }
    if($status !=''){
      if($status =='0'){
        $where_con .= " AND a.approve IN ('0','2')";
      }else{
        $where_con .= " AND a.approve='".$status."'";
      }
      
    }
    if($req_no !=''){
      $where_con .= " AND x.reqno LIKE '%".$req_no."%'";
    }
    if($formdate !='' && $tdate !=''){
      $date = DateTime::createFromFormat('d/m/Y', $formdate);
      $f_date = $date->format('Y-m-d');
      $date1 = DateTime::createFromFormat('d/m/Y', $tdate);
      $t_date = $date1->format('Y-m-d');
     
      $where_con .= " AND x.`req_date` BETWEEN '".$f_date."' AND '".$t_date."'";  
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
          $where_con .= " AND date(x.created_on) = '" . $search_input_all1 . "'";
          $is_date = true;
          break;
        }
      }
      if (!$is_date) {
        // Filter other fields (pname, id, ptype, organisation) if not a date
        $where_con .= " AND (y.`pname` LIKE '%" . $search_input_all . "%' || z.`spname` LIKE '%" . $search_input_all . "%' || c.`sub_bms` LIKE '%" . $search_input_all . "%' || m.`fullname` LIKE '%" . $search_input_all . "%' || x.`reqno` LIKE '%" . $search_input_all . "%' || o.`organisation` LIKE '%" . $search_input_all . "%')";
      }
    }
    
    if($tab_listdata == "hold_tab"){  

      $where_data .=" AND a.`approve` IN ('4') AND  a.`approved_by`='$sessionid' ";

    }else{
      $where_data .= " AND a.`approve` IN ('0','2') ";
    }
    
    $column_header = array("Sl.No.","Req No","Req Date","Organisation","Project Name","Sub Project","Billing Milestone","Total Amount","Placed By","Billing Address","Billing Details","Shipping Adress","Shipping Details","Contact Person","Contact No","Delivery Address","Status","Status With","Approval Remark","Placed Date");
    fputcsv($file,$column_header);

    $i = 0;
    $query = "SELECT x.*,x.`id` as req_id,y.`pname`,z.`spname`, c.`sub_bms`,a.`approve`,y.id as pid,a.`current_stage`,m.`fullname`,o.organisation FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c,`mstr_emp` m,`prj_organisation` o WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`placed_by` = m.`id` AND x.org_id=o.id AND x.`project_type` = 'Office' $where_data $where_con ORDER BY x.`created_on` DESC";
    $statement = $statement = mysqli_query($con,$query); 
    $total_data = $statement->num_rows;
    if($total_data > 0){
      while($fetchp = $statement->fetch_object()){
        $i++;
        $reqno = $fetchp->reqno;
        $unique_id = $fetchp->unique_id;
        $req_date= date('d-m-Y',strtotime($fetchp->req_date));
        $prj_nm = $fetchp->pname;
        $sub_prjnm = $fetchp->spname;
        //- orgnization name
        $org_nm = $fetchp->organisation;
        //- billing milstone
        $billing_milestone = $fetchp->sub_bms;
        //- BMS Amount 
        $sql_fetchm = mysqli_query($con,"SELECT SUM(y.total_value) as tlvlu FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_sub_bms` z, `mstr_emp` b, `prj_material` c WHERE x.reqno= '$reqno' AND x.unique_id = y.unique_id AND x.sub_work = z.id AND x.req_person = b.id AND y.material_name = c.id AND x.status='1'");
        $tftch = mysqli_fetch_object($sql_fetchm);

        $bms_amount = round($tftch->tlvlu, 2);

        $approve = $fetchp->approve; //-approve
        //- Placed By 
        $placed_by = $fetchp->placed_by;
        $place_bynm = $fetchp->fullname;
        //- stage no 
        $stage_no = $fetchp->current_stage;

        //--billing address
        $bil_add = mysqli_query($con,"SELECT z.`sname`FROM `prj_requisition` x, `pur_address` y, `prj_state` z WHERE x.`unique_id` = $unique_id AND x.`billing_address_name` = y.`id` AND y.`sid` = z.`id` AND x.`status`= '1' ");
        $ftch_bil_add = mysqli_fetch_object($bil_add);
        $billing_address = $ftch_bil_add->sname;

        //-billing dtails
        $billing_dtls = $fetchp->billing_address;
        //---Shipping Adress
        $ship_add = mysqli_query($con,"SELECT z.`sname` FROM `prj_requisition` x, `pur_address` y, `prj_state` z, mstr_emp a WHERE x.`unique_id` = $unique_id AND x.req_person = a.id AND x.`shipping_address_name` = y.`id` AND y.`sid` = z.`id` AND x.`status`= '1'  ");
        $ftch_ship_add = mysqli_fetch_object($ship_add);
        $shipping_address = $ftch_ship_add->sname;
        //--shiping details
        $shipping_dtls = $fetchp->shipping_address;
        //--- contact person 
        $gtemp = mysqli_query($con,"SELECT m.`fullname` FROM `prj_requisition` x 
                  LEFT JOIN `mstr_emp` m ON x.req_person=m.id WHERE x.id = '$fetchp->req_id' ");
        $ftch_emp = mysqli_fetch_object($gtemp);
        $contact_persn = $ftch_emp->fullname;
        //-- contact no 
        $contact_no = $fetchp->req_phone;
        //--delivery address
        $delivery_addrs = $fetchp->req_address;

        //- status with
        $histrytable = "prj_req_aprrove";
        $history_fornid = "prjm_id";
        $maintbl_id = $fetchp->req_id; // - main table id
        $histry_apvlid = "approve_by"; //= history table id
        $histry_act_status = 'status'; //= history table
        $histry_remrk = "approve_status"; //history table
        $stagenocol = "apprvstage_no"; //- history table stage no

        $deptid = getdeptid($con, $placed_by);
        //-status with 
        $resultapp = mysqli_query($con,"SELECT * from prj_req_aprrove where prjm_id='$fetchp->req_id' ORDER BY id DESC LIMIT 1");
        if($resultapp->num_rows == 0){
          if($approve == 0)$data = "Raised";
          if($approve == 1)$data = "Approved";
          if($approve == 2 || $approve == 6)$data = "Reject";
        }else{
          if ($approve == 0 || $approve == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, '', $placed_by);
          } else {
            
            $data = statuswithother($con, $histrytable, $history_fornid, $maintbl_id, $approve, $histry_apvlid);
            
          }
        }
        //= status
        if($approve == '0'){
          $stat = 'Request Raised';
        }else{
          if($resultapp->num_rows == 0){
            if($approve == 0)$stat = "Raised";
            if($approve == 1)$stat = "Approved";
            if($approve == 2 || $approve == 6)$stat = "Reject";
          }else{
          $stat =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
          }
        }
        //- Place date 
        $place_dt = date('d-m-Y', strtotime($fetchp->created_on));

        //--Approval Remark 
        if($approve == '3'){
          $approval_remark = "This stage is Recheck";
        }else if($approve == '1'){
          $approval_remark = "This stage is Approved";
        }else if($approve == '6'){
          $approval_remark = "This stage is Reject";
        }else if($approve == '4'){
          $approval_remark = "This stage is Hold";
        }else{
          $approval_remark = getapprovalremark($con,$menuid,$histrytable,$maintbl_id,$stage_no,$history_fornid,$stagenocol,$histry_act_status);
        }
        

        //- get only for pending
        $approver =  checkbutton($con, $menuid, $stage_no, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, "", $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $placed_by);
        $approvers_array = explode(",", $approver);
        if($tab_listdata == "hold_tab"){
          $all_prj_arr[] = array(
            "slno"=>$i,
            "req_numbr"=>$reqno,
            "req_dt"=>$req_date,
            "org_name"=>$org_nm,
            "projct_name"=>$prj_nm,
            "sub_projct_name"=>$sub_prjnm,
            "billing_milestone"=>$billing_milestone,
            "bms_amnt"=>$bms_amount,
            "place_byname"=>$place_bynm,
            "billing_address1"=>$billing_address,
            "billing_dtls1"=>$billing_dtls,
            "shipping_address1"=>$shipping_address,
            "shipping_dtls1"=>$shipping_dtls,
            "contact_persn1"=>$contact_persn,
            "contact_no1"=>$contact_no,
            "delivery_addrs1"=>$delivery_addrs,
            "status_all"=>$stat,
            "data_all"=>$data,
            "approval_remark_1"=>$approval_remark,
            "place_date"=>$place_dt,
          );
          $i++;
        }else{
          if (in_array($sessionid, $approvers_array)) {
            $all_prj_arr[] = array(
              "slno"=>$i,
              "req_numbr"=>$reqno,
              "req_dt"=>$req_date,
              "org_name"=>$org_nm,
              "projct_name"=>$prj_nm,
              "sub_projct_name"=>$sub_prjnm,
              "billing_milestone"=>$billing_milestone,
              "bms_amnt"=>$bms_amount,
              "place_byname"=>$place_bynm,
              "billing_address1"=>$billing_address,
              "billing_dtls1"=>$billing_dtls,
              "shipping_address1"=>$shipping_address,
              "shipping_dtls1"=>$shipping_dtls,
              "contact_persn1"=>$contact_persn,
              "contact_no1"=>$contact_no,
              "delivery_addrs1"=>$delivery_addrs,
              "status_all"=>$stat,
              "data_all"=>$data,
              "approval_remark_1"=>$approval_remark,
              "place_date"=>$place_dt,
            );
            $i++;
          }

        }
        /*$Data = array($i,$reqno,$req_date,$prj_nm,$sub_prjnm,$billing_milestone,$bms_amount,$place_bynm,$stat,$data,$approval_remark,$approval_date);
        fputcsv($file,$Data);*/


        
      }
    }
    $ke = $sl = 0;
      if($total_data > 0){
        foreach ($all_prj_arr as $key => $value) {
          $sl++;
          
          $Data = array($sl,$value['req_numbr'],$value['req_dt'],$value['org_name'],$value['projct_name'],$value['sub_projct_name'],$value['billing_milestone'],$value['bms_amnt'],$value['place_byname'],$value['billing_address1'],$value['billing_dtls1'],$value['shipping_address1'],$value['shipping_dtls1'],$value['contact_persn1'],$value['contact_no1'],$value['delivery_addrs1'],$value['status_all'],$value['data_all'],$value['approval_remark_1'],$value['place_date']);
          fputcsv($file,$Data);
        } 
      }

    //=after loop close
    fclose($file);

    

    readfile($filename);
    unlink($filename);
    exit();

  }
?>