<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
?>
<?php
/*if (session_id() == "") {
      session_start();
}*/
$action = $_REQUEST['action'];
$sessionid=$_SESSION['ERP_SESS_ID'];

if($action=="procrmntReq_dtls"){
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

    $searchall = $_POST['search_input_all'];
    $tab_listdata = $_POST['tab_listdata'];
    $menuid = $_POST['menuid'];
    $col = $_POST['col'];
    $ord = $_POST['ord'];
    $wherecon = "";
    $wherecon1 = "";
    $all_data_arr = array();
    
    //- for all search
    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                // Successfully parsed the date
                $searchall1 = $date->format('Y-m-d');
                $wherecon .= " AND date(x.present_date) = '" . $searchall1 . "'";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            // Filter other fields (pname, id, ptype, organisation) if not a date
            $wherecon .= " AND (p.pname LIKE '%$searchall%' OR 
            s.spname LIKE '%$searchall%' OR 
            x.rescopr_no LIKE '%$searchall%' OR 
            o.organisation LIKE '%$searchall%' OR 
            m.fullname LIKE '%$searchall%' OR 
            c_m.fullname LIKE '%$searchall%')";
        }
    }

    if($tab_listdata =="hold_tab"){
      
        $wherecon1 .=" AND x.`approval` ='4' AND x.`approved_by`='$sessionid' ";
  
    }else{
        $wherecon1 .=" AND x.`approval` IN ('0','2') ";
        
    }
    
    /*if (empty($col) && empty($ord)) {
        $order_by = "ORDER BY x.`id` desc";
        
    } else {
        $order_by = " ORDER BY " . $col .' '. $ord;
       
    }*/
    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
        
    } else {
        $order_by = " ORDER BY " . $col .' '. $ord;
       
    }

    $query = "SELECT x.`id`,x.`unique_id`,x.`org`,x.`project_id`,x.`subprj_id`,x.`rescopr_no`, x.`placed_by`,x.`stdate`,x.`stbt`,x.`contact_person`,x.`present_date`,x.`approval`,x.`approved_by`,x.`update_date`,x.`apprv_stage`,p.`pname`,s.`spname`,o.`organisation`,m.`fullname` AS placed_byName,c_m.`fullname` AS conPersnName  FROM `resco_pr_req` x 
            LEFT JOIN `prj_project` p ON x.`project_id` = p.`id` 
            LEFT JOIN `prj_subproject` s ON x.`subprj_id` = s.`id`
            LEFT JOIN `prj_organisation` o ON x.`org`=o.id
            LEFT JOIN `mstr_emp` m ON x.`placed_by`=m.id 
            LEFT JOIN `mstr_emp` c_m ON x.`contact_person`=c_m.`id`  WHERE x.`status`='1' $wherecon $wherecon1 $order_by";
    //$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $query);
   
    $total_data = $statement->num_rows;

    //$statement = mysqli_query($con, $filter_query);
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetchp = mysqli_fetch_object($statement)) {
            $project_id = $fetchp->project_id;
            $subprj_id = $fetchp->subprj_id;
            $prj_nm = $fetchp->pname;
            $subprj_nm = $fetchp->spname;
            $main_id = $fetchp->id;
            $unique_id = $fetchp->unique_id;
            $rescopr_num = $fetchp->rescopr_no;
            $placed_by = $fetchp->placed_by;
            $placed_byName = $fetchp->placed_byName;
            $conPersnName = $fetchp->conPersnName;
            $approval = $fetchp->approval;
            $stage_no = $fetchp->apprv_stage;
            // organization
            $org_nm = $fetchp->organisation;
          
            $present_date = date('d-m-Y H:i:s A', strtotime($fetchp->present_date));
            
            $update_date = ($fetchp->update_date != '0000-00-00 00:00:00' && $fetchp->update_date != '') ? date('d-m-Y H:i:s A', strtotime($fetchp->update_date)) : '';
           
            //- status with
            $histrytable = "resco_pr_req_history"; //- history table 
            $history_fornid = "rel_id";
            //$maintbl_id = $main_id; // - main table id
            $histry_apvlid = "approve_by"; //= history table approval by id
            $histry_act_status = 'status'; //= history table where approval status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
    
            $deptid = getdeptid($con, $placed_by);
            if ($approval == '0' || $approval == '2') {
                $data =  payliststatuswith($con, $menuid, $stage_no, $approval, $main_id, '', $deptid, '', $placed_by);
                
                $labelcolor = 'style="color:#cf8e09';
                $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
            } else {
                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approval, $histry_apvlid);
                if($approval == '1'){
                    $labelcolor = 'style="color:#419f0f"';
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                }
                if($approval == '3'){
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                }
                if($approval == '6'){
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                } 
                if($approval == '4'){
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                } 
            }
           
            if($approval == '0'){
                $stat = 'Request Raised';
                $labelcolor = 'style="color:#cf8e09';
            }else{
                $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                if($approval == 1) {
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                    $labelcolor = 'style="color:#419f0f"';
                }
                if($approval == 2){
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#cf8e09';
                }
                if($approval == 3){
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                }
                if($approval == '6'){
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                } 
                if($approval == '4'){
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                } 
              
            }
            //--Approval Remark 
            if($approval == '1'){
                $approval_remark = "This stage is Approve";
            }else if($approval == '3'){
                $approval_remark = "This stage is Recheck";
            }else if($approval == '6'){
                $approval_remark = "This stage is Reject";
            }else if($approval == '4'){
                $approval_remark = "This stage is Hold";
            }else{
                $approval_remark = getapprovalremark($con,$menuid,$histrytable,$main_id,$stage_no,$history_fornid,$stagenocol,$histry_act_status);
            }
    
            $view_html = '<a href="../../basic/resco/resco_panel/mng_procurment/view_procurment_aprover.php?id='.$main_id.'&types=pending "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
    
            //- get total pending
            //-for parallel approval
            /*$approver = checkbutton($con, $menuid, $stage_no, $approval, $project_id, $subprj_id, $deptid, "", $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $placed_by);*/
            //- for non parallel approval
            $approver = checkbutton($con, $menuid, $stage_no, $approval, $project_id, $subprj_id, $deptid, "", $histrytable, $history_fornid, $main_id,$histry_apvlid, $histry_act_status, $placed_by);
            $approvers_array = explode(",", $approver);
            //print_r($approvers_array);
            $cntapprvrs = count($approvers_array);

            if($tab_listdata =="hold_tab"){
                $all_data_arr[] = array(
                    "present_date1" => $present_date,
                    "rescopr_num1" => $rescopr_num,
                    "org_nm1" => $org_nm,
                    "prj_name" => $prj_nm,
                    "subprj_name" => $subprj_nm,
                    "placed_byName1" => $placed_byName,
                    "conPersnName1" => $conPersnName,
                    "update_date1" => $update_date,
                    "status_all" => '<span '.$style.' data-toggle="tooltip" data-placement="top" title="'.$stat.'"><b>'.$stat.'</b></span>',
                    "data_all" => '<span '.$labelcolor.'"><b>'.$data.'</b></span>',
                    "approval_remark1" => $approval_remark,
                    "action_html_all" => $view_html,
                );
                $i++;
            }else{
                if (in_array($sessionid, $approvers_array)) {
                    $all_data_arr[] = array(
                        "present_date1" => $present_date,
                        "rescopr_num1" => $rescopr_num,
                        "org_nm1" => $org_nm,
                        "prj_name" => $prj_nm,
                        "subprj_name" => $subprj_nm,
                        "placed_byName1" => $placed_byName,
                        "conPersnName1" => $conPersnName,
                        "update_date1" => $update_date,
                        "status_all" => '<span '.$style.' data-toggle="tooltip" data-placement="top" title="'.$stat.'"><b>'.$stat.'</b></span>',
                        "data_all" => '<span '.$labelcolor.'"><b>'.$data.'</b></span>',
                        "approval_remark1" => $approval_remark,
                        "action_html_all" => $view_html,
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
                    <td>'.$value['present_date1'].'</td>
                    <td>'.$value['rescopr_num1'].'</td>
                    <td>'.$value['org_nm1'].'</td>
                    <td>'.$value['prj_name'].'</td>
                    <td>'.$value['subprj_name'].'</td>
                    <td>'.$value['placed_byName1'].'</td>
                    <td>'.$value['conPersnName1'].'</td>
                    <td>'.$value['update_date1'].'</td>
                    <td>'.$value['status_all'].'</td>
                    <td>'.$value['data_all'].'</td>
                    <td>'.$value['approval_remark1'].'</td>
                    <td>'.$value['action_html_all'].'</td>
                </tr>';
            }
            $ke++;
        }
        if($sl==0){
            $output .='<tr><td colspan="13" style="color:red;"><center>Record Not Found</center></td></tr>';
        } 
    }else{
        $output .='<tr><td colspan="13" style="color:red;"><center>Record Not Found</center></td></tr>';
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