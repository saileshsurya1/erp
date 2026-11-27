<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
?>
<?php
if (session_id() == "") {
      session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;
if ($_POST['page']) {
      if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
      } else {
            $start = 0;
      }
} else if (isset($_SESSION['pgNum'])) {
      if ($_POST['start'] == 0) {
            $start = 0;
      } else {
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
      }
} else {
      $start = 0;
}
$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$tab_listdata = $_POST['tab_listdata'];

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['tab_listdata'] = $tab_listdata;

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";

if ($tab_listdata == "pending_tab") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
        $empid     = $fetch->req_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $fetch->stage_no;
        $stat      = $fetch->xstatus;
        $url       = 'asset/asset_panel/procurement_new/procurement_list.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "aset_pr_req_to"; // details table name
        $fieldname = "pr_id"; // parent id column name in details table
        $refid     = $fetch->xid; // parent id of main table
        $refcolmn  = "status";
        $getfield  = "stage_remark"; // to fetch approved by id from details table

        if ($stat == '0') {
            $status = 'Raised';
        } else {
            $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);   
        }

        if ($stat == 0 || $stat == 2 ) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
        }else {
            $data = statuswithother($con, 'aset_pr_req_to', 'pr_id', $refid, $stat, 'req_to');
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

            $id = $fetch->xid;
            $query1 = mysqli_query($con, "SELECT x.id,x.req_by,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
            $fetch_name = mysqli_fetch_object($query1);
            $req_by = $fetch_name->fullname;

            $id = $fetch->xid;
            $query = mysqli_query($con, "SELECT x.id,x.last_id,x.req_for,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");

            $fetch_name = mysqli_fetch_object($query);
            $req_for = $fetch_name->fullname;

            $id = $fetch->xid;
            $qry = "SELECT x.id,x.aset_name,x.last_id, y.name, z.pr_id, z.amount FROM aset_pr_detail as x 
                    LEFT JOIN aset_item_creation as y ON x.aset_name = y.id 
                    LEFT JOIN aset_pr_req_to as z ON x.last_id = z.pr_id 
                    WHERE z.pr_id = '$id' GROUP BY x.id";
            $query2 = mysqli_query($con, $qry);
            $j = 1;
            $item = '';

            while ($ftch_dtl = mysqli_fetch_object($query2)) {
                $item .= '<b>' . $j++ . '.</b> ' . $ftch_dtl->name . '<br>';
            }

                
            $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
            $query = mysqli_query($con,"SELECT x.id,x.pr_id,x.req_to,x.date,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");
            $fetch_position = mysqli_fetch_object( $query);
            
            $date = date('d-m-Y',strtotime($fetch_position->date));
           
            $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
            
            $id = $fetch->xid;
            $query = mysqli_query($con,"SELECT x.id,x.status,x.created_on FROM aset_pr x WHERE x.id = '$id' AND x.status = 1 ORDER BY x.id DESC LIMIT 1");
            $fetch_position = mysqli_fetch_object( $query);
            if($fetch->xstatus == 1){
            $date = date('d-m-Y',strtotime($fetch_position->created_on));
            }else{
                $date = '';
            }


            $url = 'asset/asset_panel/procurement/procurement_list.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->xstage;
            $stat = $fetch->xstatus;
            $createddate = $fetch->created_on;
            $created_by=$fetch->req_by;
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
            "aset_pr_no" => $fetch->aset_pr_no, 
            "create" => $create, 
            "req_by" => $req_by,
            "req_for" => $req_for,
            "item" => $item,
            "pname" => $fetch->pname,
            "spname" => $fetch->spname,
            "godown" => $fetch->godown,
            "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "status" => $date,
            "action_html_all" => '<a href="../../basic/asset/asset_panel/procurement/procurement_view.php?id=' . $fetch->xid .'&ex=1">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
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
                <td>' . $value['aset_pr_no'] . '</td>
                <td>' . $value['create'] . '</td>
                <td>' . $value['req_by'] . '</td>
                <td>'.$value['req_for'].'</td>
                <td>'.$value['item'].'</td>
                <td>'.$value['pname'].'</td>
                <td>'.$value['spname'].'</td>
                <td>'.$value['godown'].'</td>
                
                 <td>'.$value['status_all'].'</td>
                <td>'.$value['data_all'].'</td>
                <td>'.$value['status'].'</td>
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
        $empid     = $fetch->req_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $fetch->xstage;
        $stat      = $fetch->xstatus;
        $url       = 'asset/asset_panel/procurement/procurement_list.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "aset_pr_req_to"; // details table name
        $fieldname = "pr_id"; // parent id column name in details table
        $refid     = $fetch->xid; // parent id of main table
        $refcolmn  = "status";
        $getfield  = "stage_remark"; // to fetch approved by id from details table

        if ($stat == '0') {
            $status = 'Raised';
        } else {
            $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);   
        }

        if ($stat == 0 || $stat == 2 ) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
        }else {
            $data = statuswithother($con, 'aset_pr_req_to', 'pr_id', $refid, $stat, 'req_to');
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

        $id = $fetch->xid;
        $query1 = mysqli_query($con, "SELECT x.id,x.req_by,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
        $fetch_name = mysqli_fetch_object($query1);
        $req_by = $fetch_name->fullname;

        $id = $fetch->xid;
        $query = mysqli_query($con, "SELECT x.id,x.last_id,x.req_for,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");

        $fetch_name = mysqli_fetch_object($query);
        $req_for = $fetch_name->fullname;

        $id = $fetch->xid;
        $qry = "SELECT x.id,x.aset_name,x.last_id, y.name, z.pr_id, z.amount FROM aset_pr_detail as x 
                LEFT JOIN aset_item_creation as y ON x.aset_name = y.id 
                LEFT JOIN aset_pr_req_to as z ON x.last_id = z.pr_id 
                WHERE z.pr_id = '$id' GROUP BY x.id";
        $query2 = mysqli_query($con, $qry);
        $j = 1;
        $item = '';

        while ($ftch_dtl = mysqli_fetch_object($query2)) {
            $item .= '<b>' . $j++ . '.</b> ' . $ftch_dtl->name . '<br>';
        }

            
        $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
        $id = $fetch->xid;
        $query = mysqli_query($con,"SELECT x.* FROM aset_pr x WHERE x.id = '$id' AND x.status = 1 ORDER BY x.id DESC LIMIT 1");
        $fetch_position = mysqli_fetch_object( $query);
        
        // if($fetch->xstatus == 1){
        // $date = date('d-m-Y');
        // }else{
        //     $date = '';
        // }

        $query = mysqli_query($con,"SELECT x.id,x.pr_id,x.req_to,x.date,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");
        $fetch_position = mysqli_fetch_object( $query);
        if($fetch->xstatus == 1){
        $date = date('d-m-Y',strtotime($fetch_position->date));
        }else{
            $date = '';
        }

        

            $arr_asset_all[] = array(
            "aset_pr_no" => $fetch->aset_pr_no, 
            "create" => $create, 
            "req_by" => $req_by,
            "req_for" => $req_for,
            "item" => $item,
            "pname" => $fetch->pname,
            "spname" => $fetch->spname,
            "godown" => $fetch->godown,
            "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "status" => $date,
            "action_html_all" => '<a href="../../basic/asset/asset_panel/procurement/procurement_view.php?id=' . $fetch->xid .'&ex=1">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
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
                <td>' . $value['aset_pr_no'] . '</td>
                <td>' . $value['create'] . '</td>
                <td>' . $value['req_by'] . '</td>
                <td>'.$value['req_for'].'</td>
                <td>'.$value['item'].'</td>
                <td>'.$value['pname'].'</td>
                <td>'.$value['spname'].'</td>
                <td>'.$value['godown'].'</td>
                
                 <td>'.$value['status_all'].'</td>
                <td>'.$value['data_all'].'</td>
                <td>'.$value['status'].'</td>
                <td class="side">'.$value['action_html_all']. '</td>
                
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