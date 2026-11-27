<?php
  require_once('../../../../auth.php');
  require_once('../../../../config.php');
  //include_once('../../../../approvalmatrixfunction.php'); /// dynamic approval 
  
  $action = $_REQUEST['action'];
?>
<?php
  if($action=="pr_statsepc_listtab"){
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
    $req_no = $_POST['req_no'];
    $formdate = $_POST['formdate'];
    $tdate = $_POST['tdate'];
    $col = $_POST['col'];
    $ord = $_POST['ord'];
    $tab_listdata = $_POST['tab_listdata'];
    $peding_stg = '';
    $table_data = '';
    $where_con = '';
    $output ="";
    $output1 ="";
    $al_status ='';
    if($prj_id=="" || $prj_id=="null"){
      if($subprj_id=="" || $subprj_id=="null"){
      $wherecon .="";
      }else{
        $where_con .= " AND x.sp_id='".$subprj_id."' ";
      }
      $wherecon .="";
    }else{
      if($subprj_id=="" || $subprj_id=="null"){
      $wherecon .="";
      }else{
        $where_con .= " AND x.sp_id='".$subprj_id."' ";
      }   
      $where_con .= " AND b.`project_name`='".$prj_id."'";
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
    
    if($req_no =='' || $req_no =='NULL'){
      $where_con .= "";
    }else{
      $where_con .= " AND x.reqno LIKE '%".$req_no."%'";
    }
    if($formdate !='' && $tdate !=''){
      $date = DateTime::createFromFormat('d/m/Y', $formdate);
      $f_date = $date->format('Y-m-d');
      $date1 = DateTime::createFromFormat('d/m/Y', $tdate);
      $t_date = $date1->format('Y-m-d');
     
      $where_con .= " AND x.`req_date` BETWEEN '".$f_date."' AND '".$t_date."'";  
    }


    if($col == "" && $ord == "desc"){
      $query = "SELECT x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,a.`status_with`,y.id as pid,a.`current_stage`,x.`sp_id`,x.placed_by AS placed_bynm FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' AND a.`approve`='1' ".$where_con." ORDER BY x.`id` desc";

      
      /*if($tab_listdata == 'inprogress_tab'){
        $query = "SELECT n.* FROM (SELECT x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id`,x.placed_by AS placed_bynm FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' AND a.`approve`='1' ".$where_con." ORDER BY x.`id` desc) AS n JOIN (SELECT  Count(x.po_no),x.follow_up_status,y.pr_no FROM `prj_po_order` x LEFT JOIN `prj_quote_material_vitual_table` y ON x.unique_id=y.unique_id WHERE x.ptrm_type='EPC' AND x.follow_up_status IN ('3','4','7') GROUP BY y.`pr_no`) AS m ON n.reqno=m.pr_no";
      }if($tab_listdata == 'complete_tab'){
        $query = "SELECT n.* FROM (SELECT x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id`,x.placed_by AS placed_bynm FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' AND a.`approve`='1' ".$where_con." ORDER BY x.`id` desc) AS n JOIN (SELECT  Count(x.po_no),x.follow_up_status,y.pr_no FROM `prj_po_order` x LEFT JOIN `prj_quote_material_vitual_table` y ON x.unique_id=y.unique_id WHERE x.ptrm_type='EPC' AND x.follow_up_status NOT IN ('3','7','8','4') GROUP BY y.`pr_no`) AS m ON n.reqno=m.pr_no";
      }else{
        $query = "SELECT x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id`,x.placed_by AS placed_bynm FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' AND a.`approve`='1' ".$where_con." ORDER BY x.`id` desc";
      }*/
    }else{
      $query = "SELECT x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,a.`status_with`,y.id as pid,a.`current_stage`,x.`sp_id`,x.placed_by AS placed_bynm FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' AND a.`approve`='1' ".$where_con." ORDER BY ".$col." ".$ord;
    }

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
        $approve_apvlreslt = $fetchp->approve;
        $approve_status_with = $fetchp->status_with;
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
        $action_html = '<a href="prj_pr_statsview.php?id='.$fetchp->req_id.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
        /////- for status close complete cancle inprogress
        
        $get_dtls = mysqli_query($con,"SELECT y.*,x.po_no,x.ptrm_type FROM `prj_po_order` x  LEFT JOIN `prj_quote_material_vitual_table` y ON x.unique_id=y.unique_id WHERE y.`pr_no`='$reqno' GROUP BY x.po_no,y.`pr_no`");
        $count_pr_to_po = mysqli_num_rows($get_dtls);
        //-for Additional 
        if($fetchp->req_type=='Additional'){
          $chck_com_po1 = mysqli_query($con, "SELECT y.*,x.po_no,x.ptrm_type,x.follow_up_status FROM `prj_po_order` x LEFT JOIN `prj_quote_material_vitual_table` y ON x.unique_id=y.unique_id WHERE y.`pr_no`='$reqno' AND x.follow_up_status IN ('5') GROUP BY x.po_no,y.`pr_no`");
          $cunt_com_po1 = mysqli_num_rows($chck_com_po1);
          if($count_pr_to_po == $cunt_com_po1){
            $follow_up_status ="<b style='color:green'>Completed</b>";
          }else{
            $follow_up_status = "<b style='color:#46b8da'>Inprogress</b>";
          }
        }else{
          //- for manual or bm wise 
          if($get_dtls->num_rows == 0){
            if( $approve_apvlreslt=='1' && $approve_status_with=='2'){
              $follow_up_status = "<b style='color:red'>Cancelled</b>";
            }else{
              $follow_up_status = "<b style='color:orange'>Pending</b>";
            }
          }else{
            $check_po = mysqli_query($con, "SELECT y.*,x.po_no,x.ptrm_type,x.follow_up_status FROM `prj_po_order` x LEFT JOIN `prj_quote_material_vitual_table` y ON x.unique_id=y.unique_id WHERE y.`pr_no`='$reqno' AND x.follow_up_status='4' GROUP BY x.po_no,y.`pr_no` ");
                    $cunt_po = $check_po->num_rows;

            if($count_pr_to_po == $cunt_po){
              if( $approve_apvlreslt=='1' && $approve_status_with=='2'){
                $follow_up_status = "<b style='color:red'>Cancelled</b>";
              }else{
                $follow_up_status = "<b style='color:red'>To be Cancel</b>";
              }
            }
            //- for close
            $chck_clos_po = mysqli_query($con, "SELECT y.*,x.po_no,x.ptrm_type,x.follow_up_status FROM `prj_po_order` x LEFT JOIN `prj_quote_material_vitual_table` y ON x.unique_id=y.unique_id WHERE y.`pr_no`='$reqno' AND x.follow_up_status IN ('4','5') GROUP BY x.po_no,y.`pr_no` ");
            $cunt_clos_po = mysqli_num_rows($chck_clos_po);
            while($ftch_clos_po = mysqli_fetch_object($chck_clos_po)){
              $clos_po[] = $ftch_clos_po->follow_up_status;
            }
            if($cunt_clos_po == $count_pr_to_po){
              if( $approve_apvlreslt=='1' && $approve_status_with=='3'){
                $follow_up_status = "<b style='color:red'>Closed</b>";
              }else{
                if( in_array(4,$clos_po) && in_array(5,$clos_po) ){
                  $follow_up_status = "<b style='color:red'>To be Close</b>";
                }
              }
            }
            //- for inprogress
            $chck_inpog_po = mysqli_query($con, "SELECT y.*,x.po_no,x.ptrm_type,x.follow_up_status FROM `prj_po_order` x LEFT JOIN `prj_quote_material_vitual_table` y ON x.unique_id=y.unique_id WHERE y.`pr_no`='$reqno' AND x.follow_up_status IN ('3','8','7') GROUP BY x.po_no,y.`pr_no` ");
            
            $cunt_inprog_po = $chck_inpog_po->num_rows;
            if($cunt_inprog_po)$follow_up_status ="<b style='color:#46b8da'>Inprogress</b>";

            //- for Pending 
            /*$chck_pend_po = mysqli_query($con, "SELECT y.*,x.po_no,x.ptrm_type,x.follow_up_status FROM `prj_po_order` x LEFT JOIN `prj_quote_material_vitual_table` y ON x.unique_id=y.unique_id WHERE y.`pr_no`='$reqno' AND x.follow_up_status IN ('7') GROUP BY x.po_no,y.`pr_no`");
            $cunt_pend_po = $chck_pend_po->num_rows;
            $ftch_pend_po = mysqli_fetch_object($chck_pend_po);
            if($count_pr_to_po == $cunt_pend_po){
              $follow_up_status ="<b style='color:orange'>Pending</b>";
            }else{
              if($ftch_pend_po->follow_up_status =='7')$follow_up_status ="<b style='color:#46b8da'>Inprogress</b>";
            }*/

            //- for Completed
            $chck_com_po = mysqli_query($con, "SELECT y.*,x.po_no,x.ptrm_type,x.follow_up_status FROM `prj_po_order` x LEFT JOIN `prj_quote_material_vitual_table` y ON x.unique_id=y.unique_id WHERE y.`pr_no`='$reqno' AND x.follow_up_status IN ('5') GROUP BY x.po_no,y.`pr_no`");
            $cunt_com_po = mysqli_num_rows($chck_com_po);
            if($count_pr_to_po == $cunt_com_po)$follow_up_status ="<b style='color:green'>Complete</b>";
            
          }
        }
        /////////////////////////////////////////////////////////////////////////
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
            <td>'.$approval_date.'</td>
            <td>'.$follow_up_status.'</td>
            <td>'.$action_html.'</td>
          </tr>';
        $i++;
      }
    }else{
      $output .='<tr><td colspan="13" style="color:red;"><center>Record Not Found</center></td></tr>';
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