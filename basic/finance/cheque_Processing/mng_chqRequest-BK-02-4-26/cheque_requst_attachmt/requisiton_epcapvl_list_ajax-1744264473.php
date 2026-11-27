<?php
  require_once('../../../../auth.php');
  require_once('../../../../config.php');
  include_once('../../../../approvalmatrixfunction.php'); /// dynamic approval 
  //print_r($_POST);
  $action = $_REQUEST['action'];
?>
<?php
  if($action=="requisiton_epc_apvllist"){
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
    
    $sessionid=$_SESSION['ERP_SESS_ID']; //- session id
    $org_id = $_POST['org_id'];
    $prj_id = $_POST['prj_id'];
    $subprj_id = ($_POST['subprj_id']!='' || $_POST['subprj_id']!='null') ? $_POST['subprj_id'] : '';
    $bil_milestone = $_POST['bil_milestone'];
    $place_id = $_POST['place_id'];
    $status = $_POST['status'];
    $req_no = $_POST['req_no'];
    $formdate = $_POST['formdate'];
    $tdate = $_POST['tdate'];
    $menuid = $_POST['menuid'];
    $tab_listdata = $_POST['tab_listdata'];
    $search_input_all = $_POST['search_input_all'];
    $col = $_POST['col'];
    $ord = $_POST['ord'];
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
      $where_con .= " AND y.`id`='".$prj_id."'";
    }
    if($subprj_id!=""){
      $where_con .= " AND x.sp_id='".$subprj_id."' ";
      
    }
    if($bil_milestone !=''){
      $where_con .= " AND x.sub_work='".$bil_milestone."'";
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
            $where_con .= " AND (y.`pname` LIKE '%" . $search_input_all . "%' || z.`spname` LIKE '%" . $search_input_all . "%' || c.`sub_bms` LIKE '%" . $search_input_all . "%' || c.`alias_name` LIKE '%" . $search_input_all . "%' || m.`fullname` LIKE '%" . $search_input_all . "%' || x.`reqno` LIKE '%" . $search_input_all . "%'|| x.`req_type` LIKE '%" . $search_input_all . "%' || o.`organisation` LIKE '%" . $search_input_all . "%')";
        }
    }

    if($col == "" && $ord == "desc"){
      $order_by = " ORDER BY x.`id` desc ";
    }else{
      $order_by = "ORDER BY ".$col." ".$ord ;
    }
    if($tab_listdata == "hold_tab"){  

      $where_data .=" AND a.`approve` IN ('4') AND  a.`approved_by`='$sessionid' ";

    }else{
      $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
        $res = mysqli_query($con, $sql);
        $stage_details = mysqli_fetch_object($res);
        $stage_no = $stage_details->stage_no;
        $prllel_id = $stage_details->is_parallel;
        $min_amnt = $stage_details->min_amt;
        $max_amnt = $stage_details->max_amt;
        $totalapprovalstage =  getTotalapprovalstage($con, $menuid,$min_amnt,$max_amnt);
          if ($stage_no == 0) {
        
        if($prllel_id == '1'){
            $stagevalue = $totalapprovalstage - 1;
            $where_data .=" AND a.`approve` IN ('0','2') AND (a.current_stage = '" . $stagevalue . "' OR a.current_stage < '" . $stagevalue . "')";
        }else{
            $where_data .=" AND a.`approve` IN ('0','2') ";
        }
      }
      else {  
            if($prllel_id == '1'){
                $stagevalue = $stage_no - 1;
                $stageval = $totalapprovalstage - 1;
                $where_data .=" AND a.`approve` IN ('0','2') AND (a.current_stage = '" . $stagevalue . "' OR a.current_stage = '" . $stageval . "')";
            }else{
                
                $where_data .=" AND a.`approve` IN ('0','2') ";
            }       
        }
      //$where_data .= " AND a.`approve` IN ('0','2') ";
    }

    $query = "SELECT x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, x.org_id,y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id`,x.placed_by,x.`created_on`,m.`fullname`,o.organisation FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m,`prj_organisation` o WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`placed_by` = m.`id` AND x.org_id=o.id  AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' $where_data $where_con $order_by ";

    //$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $query);
   
    $total_data = $statement->num_rows;
    if($total_data > 0){
      $i= $start + 1;
      while($fetchp = $statement->fetch_object()){
        if($fetchp->req_type=='Additional')$trcolor ="style='background-color:#ff6f005e;'";
        else if($fetchp->req_type=='Manually' )$trcolor ="style='background-color:#FAFAD2;'";  
        else $trcolor ='';
        $reqno = $fetchp->reqno;
        $unique_id = $fetchp->unique_id;
        $req_date= date('d-m-Y',strtotime($fetchp->req_date));
        //- requsiton type
        $req_type = $fetchp->req_type;
        if($req_type == 'Additional')$req_type_view = "<b style='color:red;'>Additional</b>";
        else if($req_type == 'Manually')$req_type_view ="<b style='color:red;'>Loose</b>";
        else $req_type_view =$req_type;

        $prj_nm = $fetchp->pname;
        $sub_prjnm = $fetchp->spname;
        //- orgnization name
        $org_nm = $fetchp->organisation;
        //- billing milstone
        $alias_nm = (($fetchp->alias_name!='') ? '('.$fetchp->alias_name.')' : '');
        $billing_milestone = $fetchp->sub_bms.$alias_nm;
        //- BMS Amount 
        $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_material` y WHERE x.`unique_id` ='$unique_id' AND x.`material_name` = y.`id` AND x.`status`='1'");
        $tftch = mysqli_fetch_object($sql_fetchs);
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
        $main_id_name='id';
        $deptid = getdeptid($con, $placed_by);

        if ($approve == 0 || $approve == 2) {
          //$data =  payliststatuswith($con, $menuid, $stage_no, $approve,$fetchp->pid,$fetchp->sp_id, $deptid,$request_amount,$created_by,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$main_id,$stagenocol);
//          echo "#1#" . $menuid . "#2#" . $stage_no . "#3#" . $approve . "#4#" . $fetchp->pid . "#5#" . $fetchp->sp_id . "#6#" . $deptid . "#7#" . $placed_by . "#8#" . $histrytable . "#9#" . $history_fornid . "#10#" . $histry_apvlid . "#11#" . $histry_act_status . "#12#" . $maintbl_id . "#13#" . $main_id_name . "#14#" . $stagenocol;
// exit();#1#1197 #2#0 #3#0 #4#231 #5#573 #6#1 #7#74 #8#prj_req_aprrove #9#prjm_id #10#approve_by #11#status #12#2204 #13#id #14#apprvstage_no


          $data =  payliststatuswith($con, $menuid, $stage_no, $approve, $fetchp->pid,$fetchp->sp_id, $deptid, '', $placed_by,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$maintbl_id,$stagenocol);
          $stg_cl = 'color:#cf8e09';
        } else {
          $data = statuswithother($con, $histrytable, $history_fornid, $maintbl_id, $approve, $histry_apvlid,$histry_act_status);
          if($approve ==4)$stg_cl = 'color:#696cff';
        }
        //= status
        if($approve == '0'){
          $stat = 'Request Raised';
          $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
        }else{
          $stat =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
          if($approve ==2)$st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
          if($approve ==4)$st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
        }
        //- approval date approval by 
        /*$apv_dt_by = mysqli_query($con, "SELECT x.approved_by,x.approval_date, y.fullname FROM `prj_req_approval` x LEFT JOIN `mstr_emp` y ON x.`reqno` = $reqno AND x.`approved_by` = y.`id` WHERE x.`reqno` = $reqno  and `unique_id` ='$unique_id' ");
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
        }*/
        //- Place date 
        $place_dt = date('d-m-Y', strtotime($fetchp->created_on));

        $emplyID = array("316");
        if(in_array($_SESSION['ERP_SESS_ID'], $emplyID)){
          //$delhtml = '<a href="epc_requisition_list.php?rid='.$fetchp->req_id.'" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm(`Are you sure to Delete?`);"><b>Delete</b></a>';
          $delhtml = '';
        }else{
           $delhtml = ''; 
        }
        $action_html = '<a href="view_requisition.php?id='.$fetchp->req_id.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i>View</a></td>';
        $all_action = $action_html .''.$delhtml;

        //--Approval Remark 
        $approval_remark = getapprovalremark($con,$menuid,$histrytable,$maintbl_id,$stage_no,$history_fornid,$stagenocol,$histry_act_status);
        //- get only for pending

        $approver =  checkbutton($con, $menuid, $stage_no, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, "", $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $placed_by);

        $approvers_array = explode(",", $approver);
        $cntapprvrs = count($approvers_array);

        if($tab_listdata =="hold_tab"){
          $all_prj_arr[] = array(
            "slno"=>$i,
            "trcolor1"=>$trcolor,
            "req_numbr"=>$reqno,
            "req_dt"=>$req_date,
            "req_type_view"=>$req_type_view,
            "org_name"=>$org_nm,
            "projct_name"=>$prj_nm,
            "sub_projct_name"=>$sub_prjnm,
            "billing_milestone"=>$billing_milestone,
            "bms_amnt"=>$bms_amount,
            "place_byname"=>$place_bynm,
            "status_all"=>'<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
            "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
            "approval_remark_1"=>$approval_remark,
            "place_date"=>$place_dt,
            "action_html_all"=>$all_action,
          );
          $i++;
         

        }else{
          if (in_array($sessionid, $approvers_array)) {
            $all_prj_arr[] = array(
              "slno"=>$i,
              "trcolor1"=>$trcolor,
              "req_numbr"=>$reqno,
              "req_dt"=>$req_date,
              "req_type_view"=>$req_type_view,
              "org_name"=>$org_nm,
              "projct_name"=>$prj_nm,
              "sub_projct_name"=>$sub_prjnm,
              "billing_milestone"=>$billing_milestone,
              "bms_amnt"=>$bms_amount,
              "place_byname"=>$place_bynm,
              /*"status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$stat.'</span>',
              "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',*/
              "status_all"=>'<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
              "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
              "approval_remark_1"=>$approval_remark,
              "place_date"=>$place_dt,
              "action_html_all"=>$all_action,
            );
            $i++;
          }
        }
        
      }
    }
    $ke = $sl = 0;
    $end = $limit * $page;
    if($total_data > 0){
        foreach ($all_prj_arr as $key => $value) {
            $sl++;  
            if($ke>=$start && $ke<$end){
                $output .='
                <tr '.$value['trcolor1'].'>
                    <td>'.$sl.'</td>
                    <td>'.$value['req_numbr'].'</td>
                    <td>'.$value['req_dt'].'</td>
                    <td>'.$value['req_type_view'].'</td>
                    <td>'.$value['org_name'].'</td>
                    <td>'.$value['projct_name'].'</td>
                    <td>'.$value['sub_projct_name'].'</td>
                    <td>'.$value['billing_milestone'].'</td>
                    <td>'.$value['bms_amnt'].'</td>
                    <td>'.$value['place_byname'].'</td>
                    <td>'.$value['status_all'].'</td>
                    <td>'.$value['data_all'].'</td>
                    <td>'.$value['approval_remark_1'].'</td>
                    <td>'.$value['place_date'].'</td>
                    <td>'.$value['action_html_all'].'</td>
                    
                </tr>';
            }
            $ke++;
        }
        if($sl==0){
            $output .='<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
        } 
    }else{
        $output .='<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
    }             
                                
    
    //echo $table_data;
    //echo $count_num ;
    //changes end here 

    $end = $limit * $page;
    $string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";

    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
      <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
          <nav>
            <ul class="pagination">';

              $total_links = ceil($sl/$limit);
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
