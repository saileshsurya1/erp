<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
?>
<?php

if (session_id() == ""){
      session_start(); 
    }
$sessionid = $_SESSION['ERP_SESS_ID'];

$tabValue = $_POST['tabValue'];
$tab_ID = $_POST['tab_ID'];
$tab_listdata = $_POST['action'];
// echo "$tabValue";exit;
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
} 
else if(isset($_SESSION['pgNum'])){

  if($_POST['start']==0){
    $start = 0;
  }else{
  $start = (($_SESSION['pgNum'] - 1) * $limit);
  $page = $_SESSION['pgNum'];
}
  
}
else{
  $start = 0;
}

$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];

$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

//$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
$filter_query = $query;
// echo $filter_query;
// exit();

$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

//$statement = mysqli_query($con, $filter_query);
//$statement->execute();

//$total_filter_data = mysqli_num_rows($statement);

$output ="";
$output1 ="";

//From here changes start as per requirment
//From here changes start as per requirment

 


if ($tab_listdata == "pending_tab") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
        $empid     = $fetch->created_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $fetch->stage;
        $stat      = $fetch->appr_status;
        $url       = 'master/manage_godown/pendinggodown.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "prj_inventory_histry"; // details table name
        $fieldname = "inventory_id"; // parent id column name in details table
        $refid     = $fetch->xid; // parent id of main table
        $refcolmn  = "app_status";
        $getfield  = "stage_remark"; // to fetch approved by id from details table

        if ($stat == '0') {
            $status = 'Raised';
        } else {
            $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);   
        }

        if ($stat == 0 || $stat == 2 ) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
        }else {
            $data = statuswithother($con, 'prj_inventory_histry', 'inventory_id', $fetch->xid, $stat, 'approved_by');
        }
            //for status color...  
         $st_style = '';

            switch ($stat) {
                case '0':
                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    break;
                case '6':
                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                    break;
                case '3':
                    $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                    break;
                case '1':
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                default:
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
                  //for stage color...  

            $stg_cl = '';
            switch ($stat) {
                case '0':
                    $stg_cl .= 'color:#cf8e09';
                    break;
                case '6':
                    $stg_cl .= 'color:#ed063ed6';
                    break;
                case '3':
                    $stg_cl .= 'color:#a74402';
                    break;
                case '1':
                    $stg_cl .= 'color:#419f0f';
                    break;
                default:
                    $stg_cl .= 'color:#696cff';
                    break;
            }

            $godown_type=$fetch->godown_type;
            if($godown_type!=0){
                $master_type_dtls_sql=mysqli_query($con,"SELECT id,mstr_type_name FROM master_type_dtls WHERE id='$godown_type'");
                $mstr_type_dtls_num=mysqli_num_rows($master_type_dtls_sql);
                if($mstr_type_dtls_num>0){
                    $mstr_type_dtls_row=mysqli_fetch_object($master_type_dtls_sql);
                    $godown = $mstr_type_dtls_row->mstr_type_name;
                } 
            }else{
                $godown =  "EPC";
            }

            $id = $fetch->xid;
            $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_incharge = y.id");
            $fetch_name = mysqli_fetch_object($query1);
            $godown_in = $fetch_name->fullname;

            $id = $fetch->xid;
            $query = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_mngr = y.id");

            $fetch_name = mysqli_fetch_object($query);
            $godown_man = $fetch_name->fullname;

            $id = $fetch->xid;
            $query = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_keeper = y.id");

            $fetch_name = mysqli_fetch_object($query);
            $godown_keep = $fetch_name->fullname;

            $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));

             $url = 'master/manage_godown/pendinggodown.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->stage;
            $stat = $fetch->appr_status;
            $createddate = $fetch->created_on;
            $created_by=$fetch->created_by;
            $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
            $getapproval=mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

            $stage_number = mysqli_num_rows($approval_sqrydtls1);
            if($stage_number==0){
                $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                $dtls_emp_type = $getapproval_final->emp_type;
            }else{
                $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $getapproval_emp=mysqli_fetch_object($approval_emp);
                $dtls_emp_type = $getapproval_emp->emp_type;

            }
            $dept_id=getdeptid($con,$created_by);
            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
            $appr_arr=explode(",",$approvar);
            $emp_id = $_SESSION['ERP_SESS_ID'];
            if(in_array($emp_id,$appr_arr)){

        $arr_asset_all[] = array(
            "godown" => $fetch->inventory_name,  
            "godown_type" => $godown,  
            "godown_in" => $godown_in,  
            "godown_man" => $godown_man,  
            "godown_keep" => $godown_keep,  
            "created_by" => $fetch->created,
            "created_on" => $create,
            "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
            
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "action_html_all" => '<a href="../approvals/project/godown_mstr/godown_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
            "action_edit_all" => $action_edit_all,
        );
    }
}
}
$ke = $sl = 0;
    $end = $limit * $page;
    if ($total_data > 0) {
        foreach ($arr_asset_all as $key => $value) {
            $sl++;
            if($ke>=$start && $ke<$end){
                $output .= '<tr>
                <td>' . $sl . '</td>
                <td>' . $value['godown'] . '</td>
                <td>' . $value['godown_type'] . '</td>
                <td>' . $value['godown_in'] . '</td>
                <td>' . $value['godown_man'] . '</td>
                <td>' . $value['godown_keep'] . '</td>
                <td>' . $value['created_by'] . '</td>
                <td>' . $value['created_on'] . '</td>
                <td>' . $value['status_all'].'</td>
                <td>' . $value['data_all'].'</td>
                <td class="side">'.$value['action_html_all']. '&nbsp' .$value['action_edit_all'].'</td>
                
                </tr>';
            }
            $ke++;
        }
        if($sl==0){
            $output .= '<tr><td colspan="17" style="text-align: center; color: red;"><b>!! Record Not Found</b></td></tr>';
          }
    }else{
          $output .= '<tr><td colspan="17" style="text-align: center; color: red;"><b>!! Record Not Found</b></td></tr>';
        }
    }


if ($tab_listdata == "hold_tab") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
        $empid     = $fetch->created_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $fetch->stage;
        $stat      = $fetch->appr_status;
        $url       = 'master/manage_godown/pendinggodown.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "prj_inventory_histry"; // details table name
        $fieldname = "inventory_id"; // parent id column name in details table
        $refid     = $fetch->xid; // parent id of main table
        $refcolmn  = "app_status";
        $getfield  = "stage_remark"; // to fetch approved by id from details table

        if ($stat == '0') {
            $status = 'Raised';
        } else {
            $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);   
        }

        if ($stat == 0 || $stat == 2 ) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
        }else {
            $data = statuswithother($con, 'prj_inventory_histry', 'inventory_id', $fetch->xid, $stat, 'approved_by');
        }
            //for status color...  
         $st_style = '';

            switch ($stat) {
                case '0':
                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    break;
                case '6':
                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                    break;
                case '3':
                    $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                    break;
                case '1':
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                default:
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
                  //for stage color...  

            $stg_cl = '';
            switch ($stat) {
                case '0':
                    $stg_cl .= 'color:#cf8e09';
                    break;
                case '6':
                    $stg_cl .= 'color:#ed063ed6';
                    break;
                case '3':
                    $stg_cl .= 'color:#a74402';
                    break;
                case '1':
                    $stg_cl .= 'color:#419f0f';
                    break;
                default:
                    $stg_cl .= 'color:#696cff';
                    break;
            }

        $godown_type=$fetch->godown_type;
            if($godown_type!=0){
                $master_type_dtls_sql=mysqli_query($con,"SELECT id,mstr_type_name FROM master_type_dtls WHERE id='$godown_type'");
                $mstr_type_dtls_num=mysqli_num_rows($master_type_dtls_sql);
                if($mstr_type_dtls_num>0){
                    $mstr_type_dtls_row=mysqli_fetch_object($master_type_dtls_sql);
                    $godown = $mstr_type_dtls_row->mstr_type_name;
                } 
        }else{
            $godown =  "EPC";
        }    

        $id = $fetch->xid;
        $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_incharge = y.id");
        $fetch_name = mysqli_fetch_object($query1);
        $godown_in = $fetch_name->fullname;

        $id = $fetch->xid;
        $query = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_mngr = y.id");

        $fetch_name = mysqli_fetch_object($query);
        $godown_man = $fetch_name->fullname;

        $id = $fetch->xid;
        $query = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_keeper = y.id");

        $fetch_name = mysqli_fetch_object($query);
        $godown_keep = $fetch_name->fullname;

           $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));

            $arr_asset_all[] = array(
            "godown" => $fetch->inventory_name,  
            "godown_type" => $godown,  
            "godown_in" => $godown_in,  
            "godown_man" => $godown_man,  
            "godown_keep" => $godown_keep,  
            "created_by" => $fetch->created,
            "created_on" => $create,
            "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
            
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "action_html_all" => '<a href="../approvals/project/godown_mstr/godown_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
            "action_edit_all" => $action_edit_all,
        );
        }
    }
    $ke = $sl = 0;
    $end = $limit * $page;
    if ($total_data > 0) {
        foreach ($arr_asset_all as $key => $value) {
            $sl++;
            if($ke>=$start && $ke<$end){
                $output .= '<tr>
                <td>' . $sl . '</td>
                <td>' . $value['godown'] . '</td>
                <td>' . $value['godown_type'] . '</td>
                <td>' . $value['godown_in'] . '</td>
                <td>' . $value['godown_man'] . '</td>
                <td>' . $value['godown_keep'] . '</td>
                <td>' . $value['created_by'] . '</td>
                <td>' . $value['created_on'] . '</td>
                <td>' . $value['status_all'].'</td>
                <td>' . $value['data_all'].'</td>
                <td class="side">'.$value['action_html_all']. '&nbsp' .$value['action_edit_all'].'</td>
                
                </tr>';
            }
            $ke++;
        }
        if($sl==0){
            $output .= '<tr><td colspan="17" style="text-align: center; color: red;"><b>!! Record Not Found</b></td></tr>';
          }
    }else{
          $output .= '<tr><td colspan="17" style="text-align: center; color: red;"><b>!! Record Not Found</b></td></tr>';
        }
    }




   
   
//changes end here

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
    }
    else
    {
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
    </li>
    ';

    $previous_id = $page_array[$count] - 1;
    if($previous_id > 0)
    {
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
    }
    else
    {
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
      </li>
        ';
    }
    else
    {
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
    }
  }
  else
  {
    if($page_array[$count] == '...')
    {
      $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
    }
    else
    {
      $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>
      ';
    }
  }  
}

$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;

//If any page you don't want to show pagination
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>
