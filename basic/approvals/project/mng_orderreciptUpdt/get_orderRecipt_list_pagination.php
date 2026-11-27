<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
?>
<?php
/*if (session_id() == "") {
      session_start();
}*/
$action = $_REQUEST['action'];
$sessionid=$_SESSION['ERP_SESS_ID'];

if($action=="OrdrReciptList_dtls"){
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

    $search_input_all = $_POST['search_input_all'];
    $tab_listdata = $_POST['tab_listdata'];
    $menuid = $_POST['menuid'];
    $col = $_POST['col'];
    $ord = $_POST['ord'];
    $where_con = '';
    $filter_where_con = '';
 
    $output ="";
    $output1 ="";
    $all_data_arr = array();
    
    //- for all search
    if ($search_input_all != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date !== false) {
                // Successfully parsed the date
                $search_input_all1 = $date->format('Y-m-d');
                //$filter_where_con .= " AND date(x.close_date) = '" . $search_input_all1 . "'";
                $filter_where_con .= " AND (date(x.close_date) = '" . $search_input_all1 . "' OR date(x.created_on) = '" . $search_input_all1 . "')";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            // Filter other fields (pname, id, ptype, organisation) if not a date
            $filter_where_con .= " AND (p.pname LIKE '%$search_input_all%' OR 
                s.spname LIKE '%$search_input_all%' OR 
                f.companynm LIKE '%$search_input_all%' OR 
                o.organisation LIKE '%$search_input_all%' OR 
                x.pono LIKE '%$search_input_all%' OR 
                x.client_mail LIKE '%$search_input_all%' OR 
                x.client_contact LIKE '%$search_input_all%' OR 
                m.fullname LIKE '%$search_input_all%')";
        }
    }

    if($tab_listdata =="hold_tab"){
  
        $where_con .=" AND x.`approve_status`='4' AND x.`approv_by`='$sessionid'";
  
    }else{
        $where_con .=" AND x.`approve_status` IN ('0','2') ";
        
    }
    
    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
        
    } else {
        $order_by = " ORDER BY " . $col .' '. $ord;
       
    }

    $query = "SELECT x.id, x.project_name, x.client_name,x.`apprv_stage`,x.approve_status,x.client_mail,x.client_contact,x.created_by,x.created_on,x.pono, CASE WHEN x.created_by <> '0' THEN m.fullname ELSE '' END AS createdbyFulnm,x.close_date, y.sp_name, p.pname, f.companynm,s.spname, CASE WHEN x.orgn_name <> '0' THEN o.organisation ELSE '' END AS organisation FROM `prj_order` x 
            INNER JOIN `prj_order_details` y ON x.`unique_id` = y.`unique_id` 
            LEFT JOIN `prj_project` p ON x.`project_name` = p.`id` 
            INNER JOIN `prj_subproject` s ON y.`sp_name` = s.`id` 
            LEFT JOIN `fin_customers` f ON (x.`client_name`=f.`id` OR x.`client_name`=f.`companynm`)
            LEFT JOIN `prj_organisation` o ON x.`orgn_name`=o.id
            LEFT JOIN `mstr_emp` m ON x.`created_by`=m.id
            WHERE x.status ='1' $filter_where_con $where_con $order_by";
    //$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $query);
   
    $total_data = $statement->num_rows;

    //$statement = mysqli_query($con, $filter_query);
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {
            $project_id = $fetchp->project_name;
            $subproject_id = $fetchp->sp_name;
            $prj_nm = $fetchp->pname;
            $main_id = $fetchp->id;
            $pono = $fetchp->pono;
            $created_by = $fetchp->created_by;
            $createdbyFulnm = $fetchp->createdbyFulnm;
            $client_mail = $fetchp->client_mail;
            $client_contact = $fetchp->client_contact;
            $status = $fetchp->approve_status;
            $stage_no = $fetchp->apprv_stage;
            // organization
            $org_nm = $fetchp->organisation;
                
            $client_name = isset($fetchp->companynm) ? $fetchp->companynm : '';
            $close_date = date('d-m-Y', strtotime($fetchp->close_date));

            $creatn_dt = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
    
            //- status with
            $histrytable = "prj_orderdetail_aprrove"; //- history table 
            $history_fornid = "prod_id";
            //$maintbl_id = $main_id; // - main table id
            $histry_apvlid = "approve_by"; //= history table approval by id
            $histry_act_status = 'approve_status'; //= history table where approval status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
    
            $deptid = getdeptid($con, $created_by);
            if ($status == '0' || $status == '2') {
                $data =  payliststatuswith($con, $menuid, $stage_no, $status, $main_id, '', $deptid, '', $created_by);
                
                $labelcolor = 'style="color:#cf8e09';
                $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
            } else {
                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $status, $histry_apvlid);
                if($status == '1'){
                    $labelcolor = 'style="color:#419f0f"';
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                }
                if($status == '3'){
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                }
                if($status == '6'){
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                } 
                if($status == '4'){
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                } 
            }
           
            if($status == '0'){
                $stat = 'Request Raised';
                $labelcolor = 'style="color:#cf8e09';
            }else{
                $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                if($status == 1) {
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                    $labelcolor = 'style="color:#419f0f"';
                }
                if($status == 2){
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#cf8e09';
                }
                if($status == 3){
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                }
                if($status == '6'){
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                } 
                if($status == '4'){
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                } 
              
            }
            //--Approval Remark 
            /*if($status == '3'){
                $approval_remark = "This stage is Recheck";
            }else if($status == '6'){
                $approval_remark = "This stage is Reject";
            }else if($status == '4'){
                $approval_remark = "This stage is Hold";
            }else{
                $approval_remark = getapprovalremark($con,$menuid,$histrytable,$main_id,$stage_no,$history_fornid,$stagenocol,$histry_act_status);
            }*/
    
            $view_html = '<a href="../../basic/project/panel/orderReceipt/view_orderReciptapvl.php?id='.$main_id.'&types=pending "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
    
            //- get total pending
            //- for parallel approval
            /*$approver =  checkbutton($con, $menuid, $stage_no, $status, $project_id, $subproject_id, $deptid, "", $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by);*/
            //-- for non parallel approval
            $approver =  checkbutton($con, $menuid, $stage_no, $status, $project_id, $subproject_id, $deptid, "", $histrytable, $history_fornid,$main_id,$histry_apvlid, $histry_act_status, $created_by);
            $approvers_array = explode(",", $approver);
            //print_r($approvers_array); exit();
            $cntapprvrs = count($approvers_array);

            if($tab_listdata =="hold_tab"){
                $all_data_arr[] = array(
                    "slno"=>$i,
                    "org_name"=>$org_nm,
                    "prj_name"=>$prj_nm,
                    "subprjnm"=>$fetchp->spname,
                    "pono_no"=>$pono,
                    "clientnm"=>$client_name,
                    "client_mail_id"=>$client_mail,
                    "client_contactNo"=>$client_contact,
                    "ord_close_dt"=>$close_date,
                    "createdbyFul_name"=>$createdbyFulnm,
                    "creatn_date"=>$creatn_dt,
                    "status_all"=>'<span '.$style.' data-toggle="tooltip" data-placement="top" title="'.$stat.'"><b>'.$stat.'</b></span>',
                    "data_all"=>'<span '.$labelcolor.'"><b>'.$data.'</b></span>',
                    "approval_remark1"=>$approval_remark,
                    "action_html_all"=>$view_html,
                );
                $i++;
            }else{
                if (in_array($sessionid, $approvers_array)) {
                    $all_data_arr[] = array(
                        "slno"=>$i,
                        "org_name"=>$org_nm,
                        "prj_name"=>$prj_nm,
                        "subprjnm"=>$fetchp->spname,
                        "pono_no"=>$pono,
                        "clientnm"=>$client_name,
                        "client_mail_id"=>$client_mail,
                        "client_contactNo"=>$client_contact,
                        "ord_close_dt"=>$close_date,
                        "createdbyFul_name"=>$createdbyFulnm,
                        "creatn_date"=>$creatn_dt,
                        "status_all"=>'<span '.$style.' data-toggle="tooltip" data-placement="top" title="'.$stat.'"><b>'.$stat.'</b></span>',
                        "data_all"=>'<span '.$labelcolor.'"><b>'.$data.'</b></span>',
                        "approval_remark1"=>$approval_remark,
                        "action_html_all"=>$view_html,
                    );
                    $i++;
                }
            }
        }
    }
    
    $ke = $sl = 0;
    $end = $limit * $page;
    if($total_data > 0){
        foreach ($all_data_arr as $key => $value) {
            $sl++;  
            if($ke>=$start && $ke<$end){
                $output .='
                <tr>
                    <td>'.$sl.'</td>
                    <td>'.$value['org_name'].'</td>
                    <td>'.$value['prj_name'].'</td>
                    <td>'.$value['subprjnm'].'</td>
                    <td>'.$value['pono_no'].'</td>
                    <td>'.$value['clientnm'].'</td>
                    <td>'.$value['client_mail_id'].'</td>
                    <td>'.$value['client_contactNo'].'</td>
                    <td>'.$value['ord_close_dt'].'</td>
                    <td>'.$value['createdbyFul_name'].'</td>
                    <td>'.$value['creatn_date'].'</td>
                    <td>'.$value['status_all'].'</td>
                    <td>'.$value['data_all'].'</td>
                    
                    <td>'.$value['action_html_all'].'</td>
                </tr>';
            }
            $ke++;
        }
        if($sl==0){
            /*<td>'.$value['approval_remark1'].'</td>*/
            $output .='<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
        } 
    }else{
        $output .='<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
    }
                  
                                
    
    //echo $table_data;
    //echo $count_num ;
    //changes end here 

    //$end = $limit * $page;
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

    //$response["tbl"] = $query;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
?>