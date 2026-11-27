<?php
  require_once('../../../../auth.php');
  require_once('../../../../config.php');
  include_once('../../../../approvalmatrixfunction.php'); /// dynamic approval 
  //print_r($_POST);
  $action = $_REQUEST['action'];
?>
<?php
  if($action=="requisiton_epc_list"){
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

    $prj_id = $_POST['prj_id'];
    $subprj_id = $_POST['subprj_id'];
    $bil_milestone = $_POST['bil_milestone'];
    $place_id = $_POST['place_id'];
    $status = $_POST['status'];
    //$bms_amnt = $_POST['bms_amnt'];
    $formdate = $_POST['formdate'];
    $tdate = $_POST['tdate'];
    $menuid = $_POST['menuid'];
    
    $peding_stg = '';
    $table_data = '';
    $where_con = '';
    $output ="";
    $output1 ="";
    //===
    $maintable = "fin_beneficiary_accuntdtls";
    $histrytable = "fin_beneficiary_accunt_apvl";
    $mainstatus = "apvl_status"; //= main table
    $mainstage = "stage_no"; //= main table
    $maincreated_by = "created_by";

    /*$pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, '', $maincreated_by, $histrytable);
    if ($pending_count[0] > 0) {
      $peding_stg1 = $pending_count[0];
      $peding_stg = " AND x.`stage_no`= '$pending_count[1]' AND (x.`apvl_status`= '0' OR x.`apvl_status`= '2') ";
    } else {
      $peding_stg1=0;
      $peding_stg = " AND x.created_by='$sessionid' AND x.`apvl_status` IN ('0','2') ";
    }*/
    //===
    if($prj_id =='' || $prj_id =='NULL'){
      $where_con .= "";
    }else{
      $where_con .= " AND x.`project_name`='".$prj_id."'";
    }
    if($subprj_id =='' || $subprj_id =='NULL'){
      $where_con .= "";
    }else{
      $where_con .= " AND x.sp_id='".$subprj_id."'";
    }
    if($bil_milestone =='' || $bil_milestone =='NULL'){
      $where_con .= "";
    }else{
      $where_con .= " AND x.sub_work='".$bil_milestone."'";
    }

    if($place_id =='' || $place_id =='NULL'){
      $where_con .= "";
    }else{
      $where_con .= " AND x.placed_by='".$place_id."'";
    }
    if($status =='' || $status =='NULL'){
      $where_con .= "";
    }else{
      $where_con .= " AND a.approve='".$status."'";
    }
    if($formdate !='' && $tdate !=''){
      $date = DateTime::createFromFormat('d/m/Y', $formdate);
      $f_date = $date->format('Y-m-d');
      $date1 = DateTime::createFromFormat('d/m/Y', $tdate);
      $t_date = $date1->format('Y-m-d');
     
      $where_con .= " AND x.`req_date` BETWEEN '".$f_date."' AND '".$t_date."'";  
    }

     $query = "SELECT  x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' ".$where_con." ORDER BY x.`id` DESC";

    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $query);
   
    $total_data = $statement->num_rows;

    $statement = mysqli_query($con, $filter_query);

    //$total_data = $result->num_rows;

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
        //- billing milstone
        $alias_nm = (($fetchp->alias_name!='') ? '('.$fetchp->alias_name.')' : '');
        $billing_milestone = $fetchp->sub_bms.$alias_nm;
        //- BMS Amount 
        $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_material` y WHERE x.`unique_id` ='$unique_id' AND x.`material_name` = y.`id` AND x.`status`='1'");
        $tftch = mysqli_fetch_object($sql_fetchs);
        $bms_amount = $tftch->tlvlu;
        //- Placed By 
        $place = mysqli_query($con, "SELECT x.placed_by,b.`fullname` FROM `prj_requisition` x, `mstr_emp` b WHERE x.`reqno` = $reqno AND x.`unique_id` ='$unique_id' AND x.`placed_by` = b.`id` ");
        $placeby = mysqli_fetch_object($place);
        $place_bynm = $placeby->fullname;
        //- status with
        $histrytable = "prj_req_aprrove";
        $history_fornid = "prjm_id";
        $maintbl_id = $fetchp->req_id; // - main table id
        $histry_apvlid = "approve_by"; //= history table id
        $histry_act_status = 'status'; //= history table
        $histry_remrk = "approve_status"; //history table

        $deptid = getdeptid($con, $placeby->placed_by);

        if ($fetchp->approve == 0 || $fetchp->approve == 2) {
          $data =  payliststatuswith($con, $menuid, $fetchp->current_stage, $fetchp->approve, $fetchp->pid, $fetchp->sp_id, $deptid, '', $placeby->placed_by);
          $color = 'color:Orange';
        } else {
          $data = statuswithother($con, $histrytable, $history_fornid, $maintbl_id, $fetchp->approve, $histry_apvlid);
          $color = 'color:blue';
         
        }
        //= status
        if($fetchp->approve == '0'){
          $stat = 'Request Raised';
          $color = 'color:Orange';
        }else{
          $stat =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
          $color = 'color:Green';
          
        }
        //- approval date approval by 
        $apv_dt_by = mysqli_query($con, "SELECT x.approved_by,x.approval_date, y.fullname FROM `prj_req_approval` x LEFT JOIN `mstr_emp` y ON x.`reqno` = $reqno AND x.`approved_by` = y.`id` WHERE x.`reqno` = $reqno  and `unique_id` ='$unique_id' ");
        $ftch_apvdtby = $apv_dt_by->fetch_object();
        $approval_bynm = $ftch_apvdtby->fullname;
        if($ftch_apvdtby->approval_date ==''){
          if($fetchp->approve == 0){
            $approval_date = "<b style='color:red;'>Not Approved</b>";
          }else{
            $approval_date = '--';
          }
        }else{
          $approval_date = date('d-m-Y', strtotime($ftch_apvdtby->approval_date));
        }
          //- all tab 
          
            $output .='
              <tr '.$trcolor.'>
                <td>'.$i.'</td>
                <td>'.$reqno.'</td>
                <td>'.$req_date.'</td>
                <td>'.$req_type_view.'</td>
                <td>'.$prj_nm.'</td>
                <td>'.$sub_prjnm.'</td>
                <td>'.$billing_milestone.'</td>
                <td>'.$bms_amount.'</td>
                <td>'.$place_bynm.'</td>
                <td><span style="'.$color.'"><b>'.$stat.'</b></span></td>
                <td><span style="'.$color.'"><b>'.$data.'</b></span></td>
                <td>'.$approval_date.'</td>
                <td><a href="view_rfq.php?id='.$fetchp->req_id.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></td>
              </tr>';
          
          
          $i++;
      }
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