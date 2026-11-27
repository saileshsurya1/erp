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
$filter_query = $query;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$output ="";
$output1 ="";

  if ($pageName == "financer_dtls") { 
    if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {
        $dtlsqry = mysqli_query($con,"SELECT count(financer_id) as financer_no FROM fin_rxil_financer_dtls WHERE financer_id=$fetch->xid");
        $fetch_dtls = mysqli_fetch_object($dtlsqry);
        $orgn_id = $fetch->orgnz_id;

        $today = date('Y-m-d');
        $orgnz_id = isset($fetch->orgnz_id) ? intval($fetch->orgnz_id) : 0;
        $financer_id = isset($fetch->xid) ? intval($fetch->xid) : 0;

        $banks = [];

        // Fetch bank details
        $bankqry = mysqli_query($con, "
            SELECT b.id AS bank_id, b.bankname 
            FROM fin_rxil_financer_dtls f 
            JOIN fin_bankname b ON f.bank_id = b.id 
            WHERE f.financer_id = $financer_id
        ");

        while ($row = mysqli_fetch_assoc($bankqry)) {
            $banks[] = $row;
        }

        $totalLimit = 0.00;

        foreach ($banks as $bank) {
            $bank_id = intval($bank['bank_id']);
            $bankname = htmlspecialchars($bank['bankname'], ENT_QUOTES, 'UTF-8');

            // Prepare and execute limit query
            $limitqry = mysqli_query($con, "
                SELECT limit_val, valid_dt, valid_upto 
                FROM fin_rxil_bnk_limit 
                WHERE bank_id = $bank_id 
                  AND orgnz_id = $orgnz_id 
                  AND status = 1 
                  AND valid_dt <= '$today' 
                  AND valid_upto >= '$today' 
                ORDER BY id DESC 
                LIMIT 1
            ");

            if ($limitqry && mysqli_num_rows($limitqry) > 0) {
                $limitdata = mysqli_fetch_assoc($limitqry);
                $limitvalue = floatval($limitdata['limit_val']);
                $valid_dt = htmlspecialchars($limitdata['valid_dt'], ENT_QUOTES, 'UTF-8');
                $valid_upto = htmlspecialchars($limitdata['valid_upto'], ENT_QUOTES, 'UTF-8');
            } else {
                $limitvalue = 0.00;
                $valid_dt = '0000-00-00';
                $valid_upto = '0000-00-00';
            }

            $totalLimit += $limitvalue;
        }

    if($tab_ID == 0){
        $url = 'finance/RXIL/financer/mng_financer.php';
        $menuid = getMenuById($con,$url);
        $stage_no=$fetch->stage_no;
        $stat = $fetch->status;
        $createddate = $fetch->created_dt;
        $created_by=$fetch->created_by;
        $requestamt = $fetch->total_amount;
        $prj_id = '';
        $subprj_id = '';
        $table = 'fin_rxil_financer_histry';
        $fieldname = 'financer_id';
        $refid = $fetch->xid;
        $refcolmn = 'app_status';
        $stage_nm = 'stage_no';
        $getfield_id ="approved_by";
        $dept_id=getdeptid($con,$created_by);
        $approver_array = [];
        $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by,$table,$fieldname,$refid,$refcolmn,$stage_nm,$getfield_id,$orgn_id);

        $approver_array[] = $approvar;
        $approver_values = explode(',', $approver_array[0]);
        if (in_array($sessionid, $approver_values)) {

        $empid     = $fetch->created_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $fetch->stage_no;
        $stat      = $fetch->status;
        $project_id = '';
        $subproj_id = '';
        $request_amount = $fetch->total_amount;
        $getfield_id = "approved_by";
        $statuscol = "app_status";
        $tblid     = 'id';
        $url       = 'finance/RXIL/financer/mng_financer.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "fin_rxil_financer_histry"; // details table name
        $fieldname = "financer_id"; // parent id column name in details table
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
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory,$orgn_id);
        }else {
            $data = statuswithother($con, 'fin_rxil_financer_histry', 'financer_id', $refid, $stat, 'approved_by');
        }
        //for status & stage color...  
        $st_style = '';
        $stg_cl = '';

        // Define styles based on status
        switch ($stat) {
            case '0':
                $st_style = '--bg-clr: #fbb10f3d; --font-clr-white-rglr: #cf8e09; --width100;';
                $stg_cl = 'color: #cf8e09;';
                break;
            case '6':
                $st_style = '--bg-clr: #f5c0cd; --font-clr-white-rglr: #ed063ed6; --width100;';
                $stg_cl = 'color: #ed063ed6;';
                break;
            case '3':
                $st_style = '--bg-clr: #ffbe93; --font-clr-white-rglr: #a74402; --width100;';
                $stg_cl = 'color: #a74402;';
                break;
            case '1':
                $st_style = '--bg-clr: #4ee1043d; --font-clr-white-rglr: #419f0f; --width100;';
                $stg_cl = 'color: #419f0f;';
                break;
            default:
                $st_style = '--bg-clr: #e7e7ff; --font-clr-white-rglr: #696cff; --width100;';
                $stg_cl = 'color: #696cff;';
                break;
        }


        //  $action_edit_all = ''; 
        //     if ($fetch->created_by == $sessionid && $stat == 0) { 
        //     $action_edit_all = '<a href="update_financer.php?id='. $refid .'"><button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
        // }

        $create = date('d-m-Y H:i:s ', strtotime($fetch->created_on));

        $arr_asset_all[] = array(
            "req_no" => " Financer Req No " . $fetch->xid,
            "created_by" =>$fetch->fullname,
            "created_on" => date('d-m-Y H:i:s', strtotime($fetch->created_dt)),
            "organisation" => $fetch->organisation,
            "banknm" => $fetch->companynm,  
            "total_amount" => '₹' . number_format($totalLimit,2),
            "no_financer" => $fetch_dtls->financer_no,
            "valid_from" => date('d-m-Y', strtotime($fetch->valid_dt)),
            "valid_upto" => date('d-m-Y', strtotime($fetch->valid_upto)),
            "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "action_html_all" => '<a href="financer_view.php?id='. $refid .'&pgnm=pending"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
        );
   }
}else{
        $empid     = $fetch->created_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $fetch->stage_no;
        $stat      = $fetch->status;
        $project_id = '';
        $subproj_id = '';
        $request_amount = $fetch->total_amount;
        $getfield_id = "approved_by";
        $statuscol = "app_status";
        $tblid     = 'id';
        $url       = 'finance/RXIL/financer/mng_financer.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "fin_rxil_financer_histry"; // details table name
        $fieldname = "financer_id"; // parent id column name in details table
        $refid     = $fetch->xid; // parent id of main table
        $refcolmn  = "app_status";
        $getfield  = "stage_remark"; // to fetch approved by id from details table
        $stageColumnHistory = "stage_no";
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
        if ($stat == 0 || $stat == 2 ) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory,$orgn_id);

        }else {
            $data = statuswithother($con, 'fin_rxil_financer_histry', 'financer_id', $refid, $stat, 'approved_by');
        }
        //for status & stage color...  
        $st_style = '';
        $stg_cl = '';

        // Define styles based on status
        switch ($stat) {
            case '0':
                $st_style = '--bg-clr: #fbb10f3d; --font-clr-white-rglr: #cf8e09; --width100;';
                $stg_cl = 'color: #cf8e09;';
                break;
            case '6':
                $st_style = '--bg-clr: #f5c0cd; --font-clr-white-rglr: #ed063ed6; --width100;';
                $stg_cl = 'color: #ed063ed6;';
                break;
            case '3':
                $st_style = '--bg-clr: #ffbe93; --font-clr-white-rglr: #a74402; --width100;';
                $stg_cl = 'color: #a74402;';
                break;
            case '1':
                $st_style = '--bg-clr: #4ee1043d; --font-clr-white-rglr: #419f0f; --width100;';
                $stg_cl = 'color: #419f0f;';
                break;
            default:
                $st_style = '--bg-clr: #e7e7ff; --font-clr-white-rglr: #696cff; --width100;';
                $stg_cl = 'color: #696cff;';
                break;
        }

        $action_edit_all = ''; // Initialize the variable
        $action_html_all = '';
     
        if ($tab_ID == 3 && $fetch->created_by == $sessionid) { 
            $action_edit_all = '<a href="update_financer.php?id='. $refid .'"><button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';

        }
        if ($tab_ID == 4) { 
            $action_view_all = '<a href="financer_view.php?id='. $refid .'&pgnm=pending"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
        }else{
            $action_view_all = '<a href="financer_view.php?id='. $refid .'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
        }

        if ($tab_ID == 11 && $fetch->status == 1) {
            $banks_id = [];
            $bankqry = mysqli_query($con, "
                SELECT bank_id 
                FROM fin_rxil_financer_dtls 
                WHERE financer_id = $financer_id
            ");

            while ($row = mysqli_fetch_assoc($bankqry)) {
                $banks_id[] = $row['bank_id'];
            }

            $bankIdsStr = !empty($banks_id) ? implode(',', $banks_id) : '0'; // fallback to 0 for safe SQL

            // First condition: Check for eligible banks not yet linked
            $limitCheckQuery = mysqli_query($con, "
                SELECT bank_id 
                FROM fin_rxil_bnk_limit 
                WHERE orgnz_id = $orgnz_id
                  AND bank_id NOT IN ($bankIdsStr) 
                  AND status = 1 
                  AND valid_dt <= '$today' 
                  AND valid_upto >= '$today'
            ");

            // Second condition: Check if financer has expired validity
            $hasExpiredFinancer = false;
            $financerValidityQuery = mysqli_query($con, "
                SELECT valid_dt, valid_upto 
                FROM fin_rxil_financer 
                WHERE id = $financer_id
            ");

            if ($financerRow = mysqli_fetch_assoc($financerValidityQuery)) {
                if ($today < $financerRow['valid_dt'] || $today > $financerRow['valid_upto']) {
                    $hasExpiredFinancer = true;
                }
            }

           if (mysqli_num_rows($limitCheckQuery) > 0 && $hasExpiredFinancer) {
                $action_edit_all = '<a href="add_bank.php?id=' . $refid . '&type=alltype">
                    <button type="button" class="btn btn-openid btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-pen-to-square"></i> Update
                    </button></a>';
            } elseif (mysqli_num_rows($limitCheckQuery) > 0) {
                $action_edit_all = '<a href="add_bank.php?id=' . $refid . '&type=bank">
                    <button type="button" class="btn btn-openid btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-pen-to-square"></i> Update
                    </button></a>';
            } elseif ($hasExpiredFinancer) {
                $action_edit_all = '<a href="add_bank.php?id=' . $refid . '&type=date">
                    <button type="button" class="btn btn-openid btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-pen-to-square"></i> Update
                    </button></a>';
            }
        }

        $qry = mysqli_query($con,"SELECT * FROM `fin_rxil_financer_histry` WHERE financer_id=$fetch->xid AND app_status != 0 ORDER BY `id` DESC LIMIT 1;");
        $qryfetch = mysqli_fetch_object($qry);
            // if ($fetch->created_by == $sessionid && $stat == 0) {
        if (($qryfetch->app_status !=99) && ($stat == 0 || $stat == 3) && $tab_ID == 10) { 
        $action_edit_all = '<a href="update_financer.php?id='. $refid .'"><button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
        }

        // $today = date('Y-m-d'); // Get today's date
        // $validUpto = $fetch->valid_upto;
        // if (strtotime($validUpto) < strtotime($today)) {
        //     $limitval = '₹0.00';
        // } else {
        //     $limitval = '₹' . number_format($fetch->total_amount, 2);
        // }
        $arr_asset_all[] = array(
            "req_no" => " Financer Req No " . $fetch->xid,
            "created_by" =>$fetch->fullname,
            "created_on" => date('d-m-Y H:i:s', strtotime($fetch->created_dt)),
            "organisation" => $fetch->organisation,
            "banknm" => $fetch->companynm,  
            "total_amount" => '₹' . number_format($totalLimit,2),
            "no_financer" => $fetch_dtls->financer_no,
            "valid_from" => date('d-m-Y', strtotime($fetch->valid_dt)),
            "valid_upto" => date('d-m-Y', strtotime($fetch->valid_upto)),
            "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "action_html_all" => $action_view_all,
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
                <td>' . $value['req_no'] . '</td>
                <td>' . $value['created_by'] . '</td>
                <td>' . $value['created_on'] . '</td>
                <td>' . $value['organisation'] . '</td>
                <td><span style="white-space: pre-wrap;">' . htmlspecialchars($value['banknm']) . '</span></td>
                <td>' . $value['total_amount'] . '</td>
                <td style="width:100px">' . $value['valid_from'] . '</td>
                <td style="width:100px">' . $value['valid_upto'] . '</td>
                <td>' . $value['status_all'].'</td>
                <td>' . $value['data_all'].'</td>
                <td class="side">'.$value['action_html_all']. '&nbsp' .$value['action_edit_all'].'</td>
                
                </tr>';
            }
            $ke++;
        }

    }
}


  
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
