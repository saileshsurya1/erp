<?php
  require_once('../../../../auth.php');
  require_once('../../../../config.php');
  include_once('../../../../approvalmatrixfunction.php'); /// dynamic approval 
  //print_r($_POST);
  $action = $_REQUEST['action'];
?>
<?php
  if($action=="requisiton_office_list"){
    //print_r($_POST); exit;
    $limit = $_POST['limit'];
    $page = 1;
    if($_POST['page']){
      if($_POST['page'] > 1)
      {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
      }else{
        $start = 0;
      }
    } else if(isset($_SESSION['pgNum'])){
      if($_POST['start']==0){
        $start = 0;
      }else{
        $start = (($_SESSION['pgNum'] - 1) * $limit);
        $page = $_SESSION['pgNum'];
      }
    }else{
      $start = 0;
    }

    $response = array();

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $limit = $_POST['limit'];
    $page = 1;
    if($_POST['page']){
      if($_POST['page'] > 1)
      {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
      }else{
        $start = 0;
      }
    } else if(isset($_SESSION['pgNum'])){
      if($_POST['start']==0){
        $start = 0;
      }else{
        $start = (($_SESSION['pgNum'] - 1) * $limit);
        $page = $_SESSION['pgNum'];
      }
    }else{
      $start = 0;
    }

    $response = array();

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $org_id = $_POST['org_id'];
    $prj_id = $_POST['prj_id'];
    //$subprj_id = $_POST['subprj_id'];
    $subprj_id = ($_POST['subprj_id']!='null') ? $_POST['subprj_id'] : '';
    $bil_milestone = $_POST['bil_milestone'];
    $place_id = $_POST['place_id'];
    $status = $_POST['status'];
    $req_no = $_POST['req_no'];
    $formdate = $_POST['formdate'];
    $tdate = $_POST['tdate'];
    $menuid = $_POST['menuid'];
    $col = $_POST['col'];
    $ord = $_POST['ord'];
    $tab_listdata = $_POST['tab_listdata'];
    $search_input_all = $_POST['search_input_all'];

    $peding_stg = '';
    $table_data = '';
    $where_con = '';
    $where_data = '';
    $output ="";
    $output1 ="";
    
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
            $where_con .= " AND (y.`pname` LIKE '%" . $search_input_all . "%' || z.`spname` LIKE '%" . $search_input_all . "%' || c.`sub_bms` LIKE '%" . $search_input_all . "%' || m.`fullname` LIKE '%" . $search_input_all . "%' || x.`reqno` LIKE '%" . $search_input_all . "%'|| o.`organisation` LIKE '%" . $search_input_all . "%')";
        }
    }

    if($col == "" && $ord == "desc"){
      $order_by = " ORDER BY x.`created_on` desc ";
      //$query = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id`,m.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`placed_by` = m.`id` AND x.`project_type` = 'Office' ".$where_con." ORDER BY x.`created_on` DESC";
    }else{
      $order_by = " ORDER BY ".$col." ".$ord;
      //$query = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id`,m.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`placed_by` = m.`id` AND x.`project_type` = 'Office' ".$where_con." ORDER BY ".$col." ".$ord;
      
    }
    if($tab_listdata=="approval_tab"){

      $where_data .=" AND a.`approve` IN ('1')  ";

    }else if($tab_listdata == "reject_tab"){  

      $where_data .=" AND a.`approve` IN ('6') ";

    }else if($tab_listdata == "hold_tab"){  

      $where_data .=" AND a.`approve` IN ('4') ";

    }else{
      $where_data .= " ";
    }
    $query = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id,x.org_id, y.`pname`,z.`spname`, c.`sub_bms`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id`,m.`fullname`,x.`placed_by`,o.organisation FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c,`mstr_emp` m,`prj_organisation` o WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`placed_by` = m.`id` AND x.org_id=o.id AND x.`project_type` = 'Office' $where_data $where_con $order_by ";

    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $query);
   
    $total_data = $statement->num_rows;

    $statement = mysqli_query($con, $filter_query);

    //$total_data = $result->num_rows;

    if($total_data > 0){
      $i= $start + 1;
      while($fetchp = $statement->fetch_object()){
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

        $approve = $fetchp->approve; //- approve
        //- Placed By 
        $placed_by = $fetchp->placed_by;
        $place_bynm = $fetchp->fullname;
        //- stage no 
        $stage_no = $fetchp->current_stage;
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
          if($approve == 1)$stg_cl = 'color:#419f0f';
          if($approve == 0)$stg_cl = 'color:#cf8e09';
          if($approve == 2 || $approve == 6)$stg_cl = 'color:#ed063ed6';
        }else{
          if ($approve == 0 || $approve == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, '', $placed_by);
            $stg_cl = 'color:#cf8e09';
          } else {
            
            $data = statuswithother($con, $histrytable, $history_fornid, $maintbl_id, $approve, $histry_apvlid);
              if($approve ==1)$stg_cl = 'color:#419f0f';
              if($approve ==3)$stg_cl = 'color:#a74402';
              if($approve ==4)$stg_cl = 'color:#696cff';
              if($approve ==6)$stg_cl = 'color:#ed063ed6';
          }
        }
        //= status
        if($approve == '0'){
          $stat = 'Request Raised';
          $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
        }else{
          if($resultapp->num_rows == 0){
            if($approve == 0)$stat = "Raised";
            if($approve == 1)$stat = "Approved";
            if($approve == 2 || $approve == 6)$stat = "Reject";
            if($approve == 1)$st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
            if($approve == 0)$st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
            if($approve == 2 || $approve == 6)$st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
          }else{
          $stat =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
            if($approve ==2)$st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
            if($approve ==6)$st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
            if($approve ==3)$st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
            if($approve ==1)$st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
            if($approve ==4)$st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
          }
        }
        //- approval date approval by 
        $apv_dt_by = mysqli_query($con, "SELECT x.approved_by,x.approval_date, y.fullname FROM `prj_req_approval` x LEFT JOIN `mstr_emp` y ON x.`approved_by` = y.`id` WHERE x.`reqno` = '$reqno' ");
        $ftch_apvdtby = $apv_dt_by->fetch_object();
        $approval_bynm = $ftch_apvdtby->fullname;
        if($ftch_apvdtby->approval_date ==''){
          if($approve == 0){
            $approval_date = "<b style='color:red;'>Not Approved</b>";
          }else{
            $approval_date = '--';
          }
        }else{
          $approval_date = date('d-m-Y', strtotime($ftch_apvdtby->approval_date));
        }
        //-View Part
        /*$emplyID = array("1","2","16","215","90","74");
        if(in_array($_SESSION['ERP_SESS_ID'], $emplyID)){
          $delhtml = '<a href="office_requsition_list.php?rid='.$fetchp->req_id.'&uni_id='.$fetchp->unique_id.'" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm(`Are you sure to Delete?`);"><b>Delete</b></a>';
        }else{
           $delhtml = ''; 
        }*/
        $delhtml = ''; 
        $action_html = '<a href="view_epc_office_req.php?id='.$maintbl_id.'&uni_id='.$unique_id.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> View</a>';
        $all_action = $action_html .''.$delhtml;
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
        
        $output .='
          <tr>
            <td>'.$i.'</td>
            <td>'.$reqno.'</td>
            <td>'.$req_date.'</td>
            <td>'.$org_nm.'</td>
            <td>'.$prj_nm.'</td>
            <td>'.$sub_prjnm.'</td>
            <td>'.$billing_milestone.'</td>
            <td>'.$bms_amount.'</td>
            <td>'.$place_bynm.'</td>
            <td><span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span></td>
            <td><span style="'.$stg_cl .'"><b>'.$data.'</b></span></td>
            <td>'.$approval_remark.'</td>
            <td>'.$approval_date.'</td>
            <td>'.$all_action.'</td>
          </tr>';
        $i++;
      }
    }else{
      $output .='<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
    }
                 
                                
    
    //echo $table_data;
    //echo $count_num ;
    //changes end here 

    $end = $limit * $page;
    $string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";

    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
      <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
          <nav>
            <ul class="pagination">';

              $total_links = ceil($total_data/$limit);
              $previous_link = '';
              $next_link = '';
              $page_link = '';

              //echo $total_links;

              if($total_links > 4)
              {
                if($page < 5)
                {
                  for($count = 1; $count <= 5; $count++)
                  {
                      $page_array[] = $count;
                  }
                  $page_array[] = '...';
                  $page_array[] = $total_links;
                }
                else
                {
                  $end_limit = $total_links - 5;
                  if($page > $end_limit)
                  {
                    $page_array[] = 1;
                    $page_array[] = '...';
                    for($count = $end_limit; $count <= $total_links; $count++)
                    {
                      $page_array[] = $count;
                    }
                  }else{
                    $page_array[] = 1;
                    $page_array[] = '...';
                    for($count = $page - 1; $count <= $page + 1; $count++)
                    {
                      $page_array[] = $count;
                    }
                    $page_array[] = '...';
                    $page_array[] = $total_links;
                  }
                }
              }
              else
              {  
                for($count = 1; $count <= $total_links; $count++)
                {
                  $page_array[] = $count;
                }
              }

              for($count = 0; $count < count($page_array); $count++)
              { 
                if($page == $page_array[$count])
                {
                    $page_link .= '
                    <li class="page-item active">
                      <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
                    </li>';

                    $previous_id = $page_array[$count] - 1;
                    if($previous_id > 0)
                    {
                        $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                    }else{
                        $previous_link = '
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Previous</a>
                        </li>
                      ';
                    }
                    $next_id = $page_array[$count] + 1;
                    if($next_id >= $total_links)
                    {
                        $next_link = '
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Next</a>
                        </li>';
                    }
                    else
                    {
                        $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                    }
                }else{
                  if($page_array[$count] == '...')
                  {
                    $page_link .= '
                    <li class="page-item disabled">
                        <a class="page-link" href="#">...</a>
                    </li>';
                  }
                  else
                  {
                    $page_link .= '
                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>';
                  }
                }  
              }

              $output1 .= $previous_link . $page_link . $next_link;
              $output1 .= '
            </ul>
          </nav>
        </div>
      </div>';

    //$response["tbl"] = $query ;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
?>