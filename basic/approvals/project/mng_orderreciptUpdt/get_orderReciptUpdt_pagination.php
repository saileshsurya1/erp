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

if($action=="OrdrReciptUpdt_dtls"){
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
    $client_nm = $_POST['client_nm'];
    $search_input_all = $_POST['search_input_all'];
    $tab_listdata = $_POST['tab_listdata'];
    $menuid = $_POST['menuid'];
    //$col = $_POST['col'];
    //$ord = $_POST['ord'];
    $where_con = '';
    $filter_where_con = '';
 
    $output ="";
    $output1 ="";
    $all_data_arr = array();
    /*if($prj_id!=""){
        $filter_where_con .= " AND x.`project_name`='".$prj_id."'";
    }
    if($subprj_id!=""){
        $filter_where_con .= " AND y.`sp_name`='".$subprj_id."' ";
    }
    if($client_nm !=''){ 
        $filter_where_con .= " AND x.`client_name`='".$client_nm."'";
    }*/
    if($search_input_all !=''){
        $filter_where_con .= " AND (p.pname LIKE '%".$search_input_all."%' || s.spname LIKE '%".$search_input_all."%' || f.companynm LIKE '%".$search_input_all."%' || o.organisation LIKE '%".$search_input_all."%')";
    }
    /*if($col == "" && $ord == "desc"){
        $order_by = 'ORDER BY t.`id` desc';
    }else{
        $order_by = " ORDER BY " .$col ." ". $ord;
    }*/

    if($tab_listdata == "hold_tab"){

        $where_con .=" AND x.`approval_status`='4' AND x.`approve_by`='$sessionid' ";

    }else{
        $where_con .=" AND x.`approval_status` IN ('0','2')";
    }

   $query = "SELECT t.* FROM ( 
                (SELECT x.prj_order_id AS id, x.prj_id, x.client_id, x.subprj_id, p.pname, f.companynm,s.spname,o.organisation FROM `prj_order_update_dtls` x 
                LEFT JOIN `prj_project` p ON x.`prj_id` = p.`id` 
                INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` 
                LEFT JOIN `fin_customers` f ON x.`client_id`=f.`id`
                LEFT JOIN `prj_organisation` o ON x.`org_id` = o.`id`
                WHERE x.status ='1' $search_input_all $where_con 
                )
                UNION
                (SELECT x.prj_order_id AS id, x.prj_id, x.client_id, x.subprj_id, p.pname, f.companynm,s.spname,o.organisation FROM `prj_order_update_dtls_replecement` x 
                LEFT JOIN `prj_project` p ON x.`prj_id` = p.`id` 
                INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` 
                LEFT JOIN `fin_customers` f ON x.`client_id`=f.`id`
                LEFT JOIN `prj_organisation` o ON x.`org_id` = o.`id` 
                WHERE x.status ='1' $search_input_all $where_con 
                )
            ) AS t 
            ORDER BY t.id DESC";
    //$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $query);
   
    $total_data = $statement->num_rows;

    //$statement = mysqli_query($con, $filter_query);
    if($total_data > 0){
        $i= $start + 1;
        while($fetch = $statement->fetch_object()){
            $main_id = $fetch->id;
            $org_nm = $fetch->organisation;
            $prj_name = $fetch->pname;
            $subprj_name = $fetch->spname;
            $client_name = $fetch->companynm;

            $project_id = $fetch->prj_id;
            $sub_project_id= $fetch->subprj_id;

            //- status with 
            $histrytable = "prj_order_updatedtls_apvl_histry"; //- history table 
            $history_fornid = "prj_order_id"; //- history table foreign id 
            //$maintbl_id = $main_id; // - main table id
            $histry_apvlid = "apvl_id"; //= history table approval by id
            $histry_act_status = 'approve_status'; //= history table where approval status store
            $histry_remrk = "remark"; //history table 

            $action_html = '<a href="../../basic/project/panel/mange_orderRececipt/view_order_dtls_updtapvl.php?id='.$main_id.'&menuid='.$menuid.'&types=pending" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> View</a>';
            $all_action = $action_html ;

            $get_pend1 = mysqli_query($con, "SELECT COUNT(id) AS total_records FROM `prj_order_update_dtls` WHERE `prj_order_id`='$main_id' AND `approval_status` NOT IN('1', '6') ");
            $row = mysqli_fetch_object($get_pend1);
            $total_records = $row->total_records;

            if ($total_records > 0) {
                // Data exists in the second table
                $get_pend2 = mysqli_query($con, "SELECT approval_status, stage_no, created_by FROM `prj_order_update_dtls` WHERE `prj_order_id`='$main_id' ORDER BY id DESC LIMIT 1 ");
                $ftch_pend = mysqli_fetch_object($get_pend2);
                $approval_status = $ftch_pend->approval_status;
                $stage_no = $ftch_pend->stage_no;
                $created_by = $ftch_pend->created_by;
                $deptid = getdeptid($con, $created_by); //- department id 

                //- status with  
                if ($approval_status == '0' || $approval_status == '2') {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $approval_status, $project_id, $sub_project_id, $deptid, '', $created_by);
                    $stg_cl = 'color:#cf8e09';
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approval_status, $histry_apvlid);
                    if($approval_status ==3)$stg_cl = 'color:#a74402';
                    if($approval_status ==4)$stg_cl = 'color:#696cff';
                }
                //= status
                if($approval_status == '0'){
                    $stat = 'Request Raised';
                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                }else{
                    $stat =  getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                    if($approval_status ==2)$st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    if($approval_status ==3)$st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                    if($approval_status ==4)$st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                }
                // Display data from the second table
                /*$output .= '
                    <tr '.$trcolor.'>
                        <td>'.$main_id.'</td>
                        <td>'.$prj_name.'</td>
                        <td>'.$subprj_name.'</td>
                        <td>'.$client_name.'</td>
                        <td><span class="badgepending" style="'.$st_style.'">'.$stat.'</span></td>
                        <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                        <td>'.$all_action.'</td>
                    </tr>';*/
            }else {
                //- third table data check 
                $get_pend1 = mysqli_query($con, "SELECT COUNT(id) AS total_records FROM `prj_order_update_dtls_replecement` WHERE `prj_order_id`='$main_id' AND approval_status!='1' ");
                $row = mysqli_fetch_object($get_pend1);
                $total_records = $row->total_records;
                if ($total_records > 0) {

                    // Data exists in the second table
                    $get_pend2 = mysqli_query($con, "SELECT approval_status, stage_no, created_by FROM `prj_order_update_dtls_replecement` WHERE `prj_order_id`='$main_id' AND approval_status!='6' ORDER BY id DESC LIMIT 1 ");
                    $ftch_pend = mysqli_fetch_object($get_pend2);
                    $approval_status = $ftch_pend->approval_status;
                    $stage_no = $ftch_pend->stage_no;
                    $created_by = $ftch_pend->created_by;
                    $deptid = getdeptid($con, $created_by); //- department id 

                    if ($approval_status == '0' || $approval_status == '2') {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $approval_status, $project_id, $sub_project_id, $deptid, '', $created_by);
                        $stg_cl = 'color:#cf8e09';
                    } else {
                        $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approval_status, $histry_apvlid);
                        if($approval_status ==3)$stg_cl = 'color:#a74402';
                        if($approval_status ==4)$stg_cl = 'color:#696cff';
                    }
                    //= status
                    if($approval_status == '0'){
                        $stat = 'Request Raised';
                        $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    }else{
                        $stat =  getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                        if($approval_status ==2)$st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                        if($approval_status ==3)$st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                        if($approval_status ==4)$st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    }
                    
                }
            }
            //- get total pending  project_id
            //-- for parallel approval
            /*$approver =  checkbutton($con, $menuid, $stage_no, $approval_status, $project_id, $sub_project_id, $deptid, "", $histrytable='', $history_fornid='', $main_id='', $histry_apvlid='', $histry_act_status='', $created_by);*/
            //---for non parallel approval
            $approver =  checkbutton($con, $menuid, $stage_no, $approval_status, $project_id, $sub_project_id, $deptid, "", $histrytable='', $history_fornid='',$main_id='',$histry_apvlid='', $histry_act_status='', $created_by);

            $approvers_array = explode(",", $approver);
            $cntapprvrs = count($approvers_array);

            if($tab_listdata =="hold_tab"){
                $all_data_arr[] = array(
                    "slno"=>$i,
                    "org_name"=>$org_nm,
                    "prj_nm"=>$prj_name,
                    "subproject_name"=>$subprj_name,
                    "client_nm"=>$client_name,
                    "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$stat.'</span>',
                    "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                    "action_html_all"=>$all_action,
                );
                $i++;

            }else{
                if (in_array($sessionid, $approvers_array) && ($approval_status == 0 || $approval_status == 2)) {
                    $all_data_arr[] = array(
                        "slno"=>$i,
                        "org_name"=>$org_nm,
                        "prj_nm"=>$prj_name,
                        "subproject_name"=>$subprj_name,
                        "client_nm"=>$client_name,
                        "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$stat.'</span>',
                        "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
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
        foreach ($all_data_arr as $key => $value) {
            $sl++;  
            if($ke>=$start && $ke<$end){
                $output .='
                <tr>
                    <td>'.$sl.'</td>
                    <td>'.$value['org_name'].'</td>
                    <td>'.$value['prj_nm'].'</td>
                    <td>'.$value['subproject_name'].'</td>
                    <td>'.$value['client_nm'].'</td>
                    <td>'.$value['status_all'].'</td>
                    <td>'.$value['data_all'].'</td>
                    <td>'.$value['action_html_all'].'</td>
                    
                </tr>';
            }
            $ke++;
        }
        if($sl==0){
            $output .='<tr><td colspan="8" style="color:red;"><center>Record Not Found</center></td></tr>';
        } 
    }else{
        $output .='<tr><td colspan="8" style="color:red;"><center>Record Not Found</center></td></tr>';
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