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

if ($pageName == "invoice") {
      $url = "crmwtp/do_factory/invoiceing_pending.php?lo_type=pending";
      $menuid = getMenuById($con, $url);
     if ($total_data > 0) {
            $i = $start + 1;
             $sl = 0;
             while ($fetch = mysqli_fetch_object($statement)) {
                $sessionid = $_SESSION['ERP_SESS_ID'];
                  $stat = $fetch->dispatch_status;
                  $stage_no = $fetch->stage;
                  $dt = $fetch->created_on;
                  $datefomat = getdateformat($con); //D-M-Y
                  $dts = date($datefomat, strtotime($dt));
                  $table = "crmwtp_dispatch_details_history";
                  $fieldname = "do_id";
                  $refid = $fetch->id;
                  $refcolmn = "app_status";
                  $getfield = "stage_remark";
                  $empid = $fetch->created_by;
                  $deptid = getdeptid($con, $empid);
                  $approver_array = array();
                  $project_id = '';
                  $subproj_id = '';
                  $request_amount ='';
                  $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                  $approver_array[] = $employeeid;
                  //for status...                            
                    if ($stat == '0') {
                        $status = 'Raised';
                    } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    }
                  //for stage...
                     if ($stat == 0 || $stat == 2) {
                          $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                      } else {
                          $data = statuswithother($con,'crmwtp_dispatch_details_history','do_id',$fetch->id, $stat, 'action_by');
                      }
                    //for data fetching...
                                               
                    $doFactoryRaisedBy = $fetch->fct_by;
                    $doFactoryRaisedDt = date('d-m-Y H:i:s', strtotime($fetch->created_at));
                    $chalanDate = date('d-m-Y', strtotime($fetch->challan_date)); 
                    $chalanNo= $fetch->challan_no;
                    $chalanAmount = $fetch->challan_amount;
                    $doRaisedBy = $fetch->do_by;
                    $doRaiseDate = date('d-m-Y', strtotime($fetch->so_date));
                    $doNo = $fetch->do_no;
                    $soNo = $fetch->ref_id;
                    $soDate = date('d-m-Y', strtotime($fetch->po_date));
                    $organization = $fetch->organisation;
                    $customer = $fetch->companynm;
                    $totalAmount = $fetch->po_amount;
                    $transporterName = $fetch->transporter;
                    $lrNo = $fetch->lr_no;
                    $vehicleNo = $fetch->vehicle_no;
                    $driverName = $fetch->driver_name;
                    $driverNo = $fetch->driver_contno;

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


              $i =1;
             if ($tab_listdata == 'pending_tab'){
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values) ) {
                 $all_prj_arr[] = array(
                    "slno"=>$i,
                    "doFactoryRaisedBy"=>$doFactoryRaisedBy,
                    "doFactoryRaisedDt"=>$doFactoryRaisedDt,
                    "chalanDate"=>$chalanDate,
                    "chalanNo"=>$chalanNo,
                    "chalanAmount"=>$chalanAmount,
                    "doRaisedBy"=>$doRaisedBy,
                    "doRaiseDate"=>$doRaiseDate,
                    "doNo"=>$doNo,
                    "soNo"=>$soNo,
                    "soDate"=>$soDate,
                    "organization"=>$organization,
                    "customer"=>$customer,
                    "totalAmount"=>$totalAmount,
                    "transporterName"=>$transporterName,
                    "lrNo"=>$lrNo,
                    "vehicleNo"=>$vehicleNo,
                    "driverName"=>$driverName,
                    "driverNo"=>$driverNo,
                    "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                    "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                    "action_html_all" =>'<a href="'. SITE_URL .'/basic/crmwtp/do_factory/view_dispatch_details.php?view_id='.$fetch->id.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
                  );
                  $i++;
                }

              }else {
                $all_prj_arr[] = array(
                    "slno"=>$i,
                    "doFactoryRaisedBy"=>$doFactoryRaisedBy,
                    "doFactoryRaisedDt"=>$doFactoryRaisedDt,
                    "chalanDate"=>$chalanDate,
                    "chalanNo"=>$chalanNo,
                    "chalanAmount"=>$chalanAmount,
                    "doRaisedBy"=>$doRaisedBy,
                    "doRaiseDate"=>$doRaiseDate,
                    "doNo"=>$doNo,
                    "soNo"=>$soNo,
                    "soDate"=>$soDate,
                    "organization"=>$organization,
                    "customer"=>$customer,
                    "totalAmount"=>$totalAmount,
                    "transporterName"=>$transporterName,
                    "lrNo"=>$lrNo,
                    "vehicleNo"=>$vehicleNo,
                    "driverName"=>$driverName,
                    "driverNo"=>$driverNo,
                    "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                    "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                    "action_html_all" =>'<a href="'. SITE_URL .'/basic/crmwtp/do_factory/view_dispatch_details.php?view_id='.$fetch->id.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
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
              $output .='<tr class="text-center">
                            <td>'.$sl.'</td>
                            <td>'.$value['doFactoryRaisedBy'].'</td>
                            <td>'.$value['doFactoryRaisedDt'].'</td>
                            <td>'.$value['chalanDate'].'</td>
                            <td>'.$value['chalanNo'].'</td>
                            <td>'.$value['chalanAmount'].'</td>
                            <td>'.$value['doRaisedBy'].'</td>
                            <td>'.$value['doRaiseDate'].'</td>
                            <td>'.$value['doNo'].'</td>
                            <td>'.$value['soNo'].'</td>
                            <td>'.$value['soDate'].'</td>
                            <td>'.$value['organization'].'</td>
                            <td>'.$value['customer'].'</td>
                            <td>'.$value['totalAmount'].'</td>
                            <td>'.$value['transporterName'].'</td>
                            <td>'.$value['lrNo'].'</td>
                            <td>'.$value['vehicleNo'].'</td>
                            <td>'.$value['driverName'].'</td>
                            <td>'.$value['driverNo'].'</td>
                            <td >'.$value['status_all'].'</td>
                            <td class="text-left">'.$value['data_all'].'</td>
                            <td class="side">'.$value['action_html_all'].'</td>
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
               
  }                             
    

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