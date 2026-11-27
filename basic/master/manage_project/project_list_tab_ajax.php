<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
  
  $action = $_REQUEST['action'];
?>
<?php
  if($action=="proj_list_tabdata"){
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
    
    $sessionid=$_SESSION['ERP_SESS_ID'];

    $prj_id = $_POST['prj_id'];
    $type = $_POST['type'];
    $org_id = $_POST['org_id'];
    $status = $_POST['status'];
    $formdate = $_POST['formdate'];
    $tdate = $_POST['tdate'];
    $tab_listdata = $_POST['tab_listdata'];
    $search_input_all = $_POST['search_input_all'];
    $menuid = $_POST['menuid'];
    $col = $_POST['col'];
    $ord = $_POST['ord'];

    $peding_stg = '';
    $table_data = '';
    $where_con = '';
    $where_con1 = '';
    $filter_where_con ='';
    $output ="";
    $output1 ="";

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

    
    /*$query = "SELECT x.*, CASE WHEN x.ptype_org <> '' THEN y.organisation ELSE '' END AS organisation FROM `prj_project` x LEFT JOIN `prj_organisation` y ON x.`ptype_org`=y.id $where_con $filter_where_con $order_by ";
    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';*/

    $query = "SELECT x.*, CASE WHEN x.ptype_org <> '' THEN y.organisation ELSE '' END AS organisation FROM `prj_project` x LEFT JOIN `prj_organisation` y ON x.`ptype_org`=y.id $where_con $filter_where_con $order_by ";
    //$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

    $statement = mysqli_query($con, $query);
   
    $total_data = $statement->num_rows;

    if($total_data > 0){
      $i= $start + 1;
      while($fetch = $statement->fetch_object()){

        $prj_nm = $fetch->pname;
        $project_id = $fetch->id;
        $prj_type = $fetch->ptype;
        $created_by = $fetch->created_by;
        $status = $fetch->status;
        $stage_no = $fetch->stage_no;
        // organization
        $org_nm = $fetch->organisation; 
        $ptype_org = $fetch->ptype_org; 
        /*if($ptype_org!=''){
          $sorg = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE status='1' AND id='$ptype_org' ");
          $ftchorg = $sorg->fetch_object();
          $org_nm = $ftchorg->organisation;  
        }else{
          $org_nm= " ";
        }*/

               $creatn_dt = date('d-m-Y H:i:s A', strtotime($fetch->created_on));

                //- status with
                $histrytable = "prj_project_apvl_histry"; //- history table 
                $history_fornid = "prj_id";
                $maintbl_id = $project_id; // - main table id
                $histry_apvlid = "apvl_id"; //= history table approval by id
                $histry_act_status = 'approve_status'; //= history table where approval status store
                $histry_remrk = "remark"; //history table 
                $deptid = getdeptid($con, $created_by);
                $stagenocol        = "apvl_stage";
                $request_amount    = "";
                $main_id_name      = 'id';
                $maintable         = "prj_project";
                $maintable_status  = "status";
                $maintable_stage   = "stage_no";
        $resultapp = mysqli_query($con,"SELECT * FROM `prj_project_apvl_histry` WHERE prj_id='$fetch->id' ORDER BY id DESC LIMIT 1");
        /*if($resultapp->num_rows == '0'){
          if($fetch->status == '1')$data = "Approved";
          if($fetch->status == '1')$color = 'color:Green';
        }else {*/
          if ($status == '0' || $status == '2') {
            $data = payliststatuswith(
                        $con, $menuid, $stage_no, $status,
                        $prj_id, $sprj_id, $deptid, $request_amount, $created_by,
                        $histrytable, $history_fornid, $histry_apvlid, $histry_act_status,
                        $main_id_name, $project_id, $stagenocol,
                        $ptype_org, '', '',
                        $maintable, $maintable_status, $maintable_stage
                    );
            $color = 'color:Orange';
          } else {
            $data = statuswithother( $con, $histrytable, $history_fornid, $project_id,
                        $status, $histry_apvlid, $histry_act_status);
            if($status == '1')$color = 'color:Green';
            if($status == '3')$color = 'color:blue';
            if($status == '6')$color = 'color:red';
          }
        //}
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
        if($tab_listdata == "recheck_tab"){
          $edit_html = (($fetch->status=='3') ) ? '<a href="addproject.php?id='.$project_id.' "><button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>' : '' ;
        }else{
          $edit_html = ( ($sessionid==$created_by) && ($status=='0') ) ? '<a href="addproject.php?id='.$project_id.' "><button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>' : '' ;
        }

        $view_html = '<a href="view_proj.php?id='.$project_id.' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

        //- get total pending
         $approver = checkbutton(
        $con, $menuid, $stage_no, $status,
        $project_id, '', $deptid, '',
        $histrytable, $history_fornid, $maintbl_id,
        $histry_apvlid, $histry_act_status,
        $created_by, $stagenocol,
        $ptype_org, '', ''
    );
       // $approver =  checkbutton($con, $menuid, $stage_no, $status, $project_id, "", $deptid, "", $histrytable='', $history_fornid='', $maintbl_id='', $histry_apvlid='', $histry_act_status='', $created_by);

        $approvers_array = explode(",", $approver);
        $cntapprvrs = count($approvers_array);

        if($tab_listdata =="pending_tab"){
          if (in_array($sessionid, $approvers_array) && ($status == 0 || $status == 2)) {
            $all_prj_arr[] = array(
              "slno"=>$i,
              "prj_name"=>$prj_nm,
              "prj_nameid"=>$project_id,
              "proj_type"=>$prj_type,
              "org_name"=>$org_nm,
              "creatn_date"=>$creatn_dt,
              "status_all"=>'<span style="'.$color.'"><b>'.$stat.'</b></span>',
              "data_all"=>'<span style="'.$color.'"><b>'.$data.'</b></span>',
              "action_html_all"=>$view_html.''.$edit_html,
            );
            $i++;
          }

        }else{
            $all_prj_arr[] = array(
              "slno"=>$i,
              "prj_name"=>$prj_nm,
              "prj_nameid"=>$project_id,
              "proj_type"=>$prj_type,
              "org_name"=>$org_nm,
              "creatn_date"=>$creatn_dt,
              "status_all"=>'<span style="'.$color.'"><b>'.$stat.'</b></span>',
              "data_all"=>'<span style="'.$color.'"><b>'.$data.'</b></span>',
              "action_html_all"=>$view_html.''.$edit_html,
            );
          $i++;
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
          <tr>
            <td>'.$sl.'</td>
            <td>'.$value['prj_name'].'</td>
            <td>'.$value['prj_nameid'].'</td>
            <td>'.$value['proj_type'].'</td>
            <td>'.$value['org_name'].'</td>
            <td>'.$value['creatn_date'].'</td>
            <td>'.$value['status_all'].'</td>
            <td>'.$value['data_all'].'</td>
            <td><span style="'.$color.'"><b>'.$value['action_html_all'].'</b></span></td>
          </tr>';
        }
        $ke++;
      }
      if($sl==0){
        $output .='<tr><td colspan="9" style="color:red;"><center>Record Not Found</center></td></tr>';
      } 
    }else{
      $output .='<tr><td colspan="9" style="color:red;"><center>Record Not Found</center></td></tr>';
    }
               
                                
    
    //echo $table_data;
    //echo $count_num ;
    //changes end here 

    //$end = $limit * $page;
    $string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";
    if($sl > 0){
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
    }
    //$response["tbl"] = $d;
    //$response["tbl"] = $query ;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
?>