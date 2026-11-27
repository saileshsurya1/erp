<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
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

            $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->stage;
            $stat = $fetch->status;
            $createddate = $fetch->created_on;
            $created_by=$fetch->created_by;
            $requestamt = $fetch->value;
            $prj_id = '';
            $subprj_id = '';
            $table = 'fin_rxil_bankerupdate_histry';
            $fieldname = 'bankerupdate_id';
            $refid = $fetch->xid;
            $refcolmn = 'app_status';
            $stage_nm = 'stage_no';
            $getfield_id = 'approved_by';
            $dept_id=getdeptid($con,$created_by);
            $approver_array = [];
            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by,$table,$fieldname,$refid,$refcolmn,$stage_nm,$getfield_id);

            $approver_array[] = $approvar;
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {

            $empid     = $fetch->created_by;
            $deptid    = getdeptid($con, $empid);
            $stage_no  = $fetch->stage;
            $stat      = $fetch->status;
            $project_id = '';
            $subproj_id = '';
            $request_amount = $fetch->value;
            $getfield_id = "approved_by";
            $statuscol = "app_status";
            $tblid     = 'id';
            $url       = 'finance/RXIL/banker_update/pending_bnk_update.php';
            $menuid    = getMenuById($con, $url); // provide menu id
            $table     = "fin_rxil_bankerupdate_histry"; // details table name
            $fieldname = "bankerupdate_id"; // parent id column name in details table
            $refid     = $fetch->xid; // parent id of main table
            $refcolmn  = "app_status";
            $getfield  = "stage_remark"; // to fetch approved by id from details table
            $stageColumnHistory = "stage_no";

            // if ($stat == '0') {
            //     $status = 'Raised';
            // } else {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
            //}

            if ($stat == 0 || $stat == 2 ) {
                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory);
            }else {
                $data = statuswithother($con, 'fin_rxil_bankerupdate_histry', 'bankerupdate_id', $refid, $stat, 'approved_by');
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
        $create = date('d-m-Y H:i:s ', strtotime($fetch->created_on));

        // $action_html_all = '';
        // $action_html_all = '<a href="../../basic/it_development/erp_tables/table_view.php?id='.$fetch->xid.'&ex=1"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-regular fa-eye"></i> View</button></a>';

        $arr_asset_all[] = array(
            "created_by" => $fetch->fullname,  
            "created_on" => $create,
            "financer" => $fetch->companynm,  
            "banker" => $fetch->bankname,
            "request_amount" => '₹' . number_format($fetch->value,2),
            "doa" => date('d-m-Y', strtotime($fetch->date_of_aprve)),
            "credit_days" =>$fetch->credit_days,
            "due_date" => date('d-m-Y', strtotime($fetch->due_date)),
            "rate_of_int" =>$fetch->rate_of_interest,
            "int_amount" => '₹' . number_format($fetch->interest_amount,2),
            "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "action_html_all" => '<a href="../../basic/finance/RXIL/banker_update/bankerupdate_view.php?id='.$fetch->xid.'&ex=1"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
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
                <td>' . $value['created_by'] . '</td>
                <td>' . $value['created_on'] . '</td>
                <td><span style="white-space: pre-wrap;">' . htmlspecialchars($value['financer']) . '</span></td>
                <td>' . $value['banker'] . '</td>
                <td>' . $value['request_amount'] . '</td>
                <td>' . $value['doa'] . '</td>
                <td>' . $value['credit_days'] . '</td>
                <td>' . $value['due_date'] . '</td>
                <td>' . $value['rate_of_int'] . '</td>
                <td>' . $value['int_amount'] . '</td>
                <td>'.$value['status_all'].'</td>
                <td>'.$value['data_all'].'</td>
                <td class="side">'.$value['action_html_all'].' </td>
                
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
            $stat      = $fetch->status;
            $project_id = '';
            $subproj_id = '';
            $request_amount = $fetch->value;
            $getfield_id = "approved_by";
            $statuscol = "app_status";
            $tblid     = 'id';
            $url       = 'finance/RXIL/banker_update/pending_bnk_update.php';
            $menuid    = getMenuById($con, $url); // provide menu id
            $table     = "fin_rxil_bankerupdate_histry"; // details table name
            $fieldname = "bankerupdate_id"; // parent id column name in details table
            $refid     = $fetch->xid; // parent id of main table
            $refcolmn  = "app_status";
            $getfield  = "stage_remark"; // to fetch approved by id from details table
            $stageColumnHistory = "stage_no";

            // if ($stat == '0') {
            //     $status = 'Raised';
            // } else {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
            //}

            if ($stat == 0 || $stat == 2 ) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory);

            }else {
                $data = statuswithother($con, 'fin_rxil_bankerupdate_histry', 'bankerupdate_id', $refid, $stat, 'approved_by');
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
            $create = date('d-m-Y H:i:s ', strtotime($fetch->created_on));

            $arr_asset_all[] = array(
            "created_by" => $fetch->fullname,  
            "created_on" => $create,
            "financer" => $fetch->companynm,  
            "banker" => $fetch->bankname,
            "request_amount" => '₹' . number_format($fetch->value,2),
            "doa" => date('d-m-Y', strtotime($fetch->date_of_aprve)),
            "credit_days" =>$fetch->credit_days,
            "due_date" => date('d-m-Y', strtotime($fetch->due_date)),
            "rate_of_int" =>$fetch->rate_of_interest,
            "int_amount" => '₹' . number_format($fetch->interest_amount,2),
            "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "action_html_all" => '<a href="../../basic/finance/RXIL/banker_update/bankerupdate_view.php?id='.$fetch->xid.'&ex=1"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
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
                <td>' . $value['created_by'] . '</td>
                <td>' . $value['created_on'] . '</td>
                <td><span style="white-space: pre-wrap;">' . htmlspecialchars($value['financer']) . '</span></td>
                <td>' . $value['banker'] . '</td>
                <td>' . $value['request_amount'] . '</td>
                <td>' . $value['doa'] . '</td>
                <td>' . $value['credit_days'] . '</td>
                <td>' . $value['due_date'] . '</td>
                <td>' . $value['rate_of_int'] . '</td>
                <td>' . $value['int_amount'] . '</td>
                <td>'.$value['status_all'].'</td>
                <td>'.$value['data_all'].'</td>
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