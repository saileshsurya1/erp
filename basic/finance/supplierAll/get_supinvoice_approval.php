<?php
require_once('../../config.php');
require_once('../dbFun.php');
include('../../approvalmatrixfunction.php');
if (session_id() == "") {
      session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$db = new Dbfun($con);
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
$avq = $_POST['avq'];
$aq = $_POST['aq'];

$pageName = $_POST['pageName'];
if ($pageName == 'png') {
      $start = 0;
}
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$output = "";
$output1 = "";

$c = mysqli_query($con, $avq);
$a = mysqli_query($con, $aq);

$sriputc = mysqli_num_rows($c);
$supifnfi = mysqli_num_rows($a);

if ($pageName == "png") {
      $output = '<table class="table table table-striped table-bordered table-hover w-100" id="mytblid" style="overflow-x:auto">';
      $output .= '<thead style="background-color: antiquewhite; position: sticky; top: 0; z-index: 1;">';
      $output .= '<tr>';
      $output .= '<th>#</th>';
      $output .= '<th class="text-center">Supplier</th>';
      $output .= '<th class="text-center pi">Invoice No</th>';
      $output .= '<th class="text-center invoicenum">Invoice Date</th>';
      $output .= '<th class="text-center piinvoicedate">Organisation</th>';
      $output .= '<th class="text-center status">Dispatch Date</th>';
      $output .= '<th class="text-center operations">Status</th>';
      $output .= '<th class="text-center viewp">Status Details</th>';
      $output .= '<th>Operations</th>';
      $output .= '</tr>';
      $output .= '</thead>';
      $output .= '<tbody>';


      $url = "finance/supplierAll/mngsplrinvproc.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
            $statement = mysqli_query($con, $query);
            while ($fet = mysqli_fetch_object($statement)) {
                  $ide = $fet->id;
                  $mrnid = $fet->mrnid;
                  $suplr_id = $fet->suplr_id;
                  $challan_no = $fet->challan_no;
                  $challan_dt = $fet->challan_dt;
                  $dispatch_dt = $fet->dispatch_dt;
                  $descp_commer_dt = $fet->descp_commer_dt;
                  $descp_finance_dt = $fet->descp_finance_dt;
                  $status = $fet->status;
                  $organisation = $fet->organisation;
                  $stmsg = "<strong style='color:orange;'>Raised </strong>";
                  $stat = $fet->apv_status;
                  $stage_no = $fet->curent_aprvl_stage;
                  $created_by = $fet->created_by;
                  $squery = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = $created_by");
                  $sres = mysqli_fetch_assoc($squery);
                  $creatorname = $sres['fullname'];
                  $supplier_name = $fet->supplier_name;
                  $deptid = getdeptid($con, $created_by);
                  $approver_ary = [];
                  $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $created_by);
                  $approver_ary[] = $employeeid;
                  $approver_values = explode(',', $approver_ary[0]);


                  if (in_array($sessionid, $approver_values)) {


                        $sname = ucwords(strtolower($supplier_name));
                        $chn = $challan_no;
                        $dt = date('d-m-Y', strtotime($challan_dt));
                        $org = ucwords(strtolower($organisation));
                        $ddt = date('d-m-Y', strtotime($dispatch_dt));
                        $table = "fin_inv_proc_supplier_history";
                        $fieldname = "fin_inv_sup_id";
                        $refid = $ide;
                        $refcolmn = "act_status";
                        if ($stat == 0) {
                              $status = 'Request Raised';
                              $color = 'color:#b77b08';
                        } else if ($stat == 2) {
                              $color = 'color:darkblue';
                        } else if ($stat == 1) {
                              $color = 'color:green';
                        } else if ($stat == 4) {
                              $color = 'color:#fb506e';
                        } else {
                              $color = 'color:darkred';
                        }
                        if ($stat == 2) {
                              $getfield = "remarks";
                              $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                              if ($status === 'Not Available') $status = 'Passed';
                        }
                        // 2nd
                        if ($stat == 0 || $stat == 2) {
                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $created_by);
                              if ($stat == 0) $clr = 'color:#b77b08';
                              else $clr = 'color:darkblue';
                        } else if ($stat == 1) {
                              $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');

                              $clr = 'color:Green';
                        } else if ($stat == 4) {
                              $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
                              $clr = 'color:#fb506e';
                        } else {
                              $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
                              $clr = 'color:darkred';
                        }
                        $output .= '<tr>';
                        $output .= '<td>' . $i . '</td>';
                        $output .= '<td>' . ucwords(strtolower($supplier_name)) . '</td>';
                        $output .= '<td>' . $challan_no . '</td>';
                        $output .= '<td style="text-align:center">' . date('d-m-Y', strtotime($challan_dt)) . '</td>';
                        $output .= '<td>' . ucwords(strtolower($organisation)) . '</td>';
                        $output .= '<td style="text-align:center">' . date('d-m-Y', strtotime($dispatch_dt)) . '</td>';
                        $output .= '<td style="text-align: center;">';
                        $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                        $output .= '</td>';
                        $output .= '<td style="text-align: center;">';
                        $output .= '<span style="color:black"><b>Request Raised by ' . $creatorname . '</b></span><br>';
                        $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
                        $output .= '</td>';
                        $output .= '<td align="center">';
                        $output .= '<a href="supenvedt_fin.php?id=' . $ide . '&prv=lst2" class="text-decoration-none" onclick="storeCurrentPageURL()">';
                        $output .= '<button type="button" class="btn btn-success btn-xs mb-1"><i class="fa fa-check-square-o"></i> Action </button>';
                        $output .= '</a>';
                        $output .= '</td>';
                        $output .= '</tr>';
                        $i++;
                  }
            }
            $response["sri_cntc"] = ($i - 1);
            $total_data = $i;
      }
      $output .= '</tbody>';
      $output .= '</table>';
} else if ($pageName == "al") {
      $url = "finance/supplierAll/mngsplrinvproc.php";
      $menuid = getMenuById($con, $url);

      $table = 'fin_inv_proc_supplier';  // main table
      $field = 'apv_status'; // main table approval status filed name
      $field2 = 'curent_aprvl_stage'; // main table curent approval status filed name
      $crt_empid = 'created_by';  // creator employee id   // not necessarily
      $historytable = 'fin_inv_proc_supplier_history';  // history table name 

      $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
      $response["sri_cntc"] = $ld[0];

      if ($total_data > 0) {
            $i = $start + 1;
            while ($fet = mysqli_fetch_object($statement)) {
                  $ide = $fet->id;
                  $mrnid = $fet->mrnid;
                  $suplr_id = $fet->suplr_id;
                  $challan_no = $fet->challan_no;
                  $challan_dt = $fet->challan_dt;
                  $dispatch_dt = $fet->dispatch_dt;
                  $descp_commer_dt = $fet->descp_commer_dt;
                  $descp_finance_dt = $fet->descp_finance_dt;
                  $status = $fet->status;
                  $organisation = $fet->organisation;

                  $stmsg = "<strong style='color:orange;'>Raised </strong>";
                  $stat = $fet->apv_status;
                  $stage_no = $fet->curent_aprvl_stage;
                  $created_by = $fet->created_by;
                  $squery = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = $created_by");
                  $sres = mysqli_fetch_assoc($squery);
                  $creatorname = $sres['fullname'];
                  $supplier_name = $fet->supplier_name;
                  $cust_status = $stat;
                  $created_by = $created_by;
                  $stage_no = $stage_no;
                  $deptid = getdeptid($con, $created_by);
                  $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, '', '', $deptid, '', $created_by);
                  
                  if ($cust_status == '1') {
                      $FnlApvDt = $db->shownamefromidAlt('created_at','fin_inv_proc_supplier_history',"fin_inv_sup_id ='$ide' AND act_status='1'");
                    if (empty($FnlApvDt)) {
                        $FnlApvDt = isset($fet->descp_finance_dt) ? $fet->descp_finance_dt : 'Not Available';
                        $FnlApvDt = date('d-m-Y H:i:s', strtotime($FnlApvDt));
                    } elseif (!empty($FnlApvDt)) {
                        $FnlApvDt = date('d-m-Y H:i:s', strtotime($FnlApvDt));
                    } else {
                        $FnlApvDt = 'Not Available';
                    }
                } elseif ($cust_status == '0') {
                    $FnlApvDt = '<i class="fa-solid fa-hourglass-start fa-lg" style="color: #000205;"></i>';
                } elseif ($cust_status == '2') {
                    $FnlApvDt = '<i class="fa-regular fa-hourglass-half fa-lg" style="color:#696cff;"></i>';
                } else {
                    $FnlApvDt = '<i class="fa-regular fa-hourglass fa-lg" style="color: #ff0000;"></i>';
                }

                  $output .= '<tr >';
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td>' . ucwords(strtolower($supplier_name)) . '</td>';
                  $output .= '<td>' . $challan_no . '</td>';
                  $output .= '<td style="text-align:center">' . date('d-m-Y', strtotime($challan_dt)) . '</td>';
                  $output .= '<td>' . ucwords(strtolower($organisation)) . '</td>';
                  $output .= '<td style="text-align:center">' . date('d-m-Y', strtotime($dispatch_dt)) . '</td>';
                  $output .= '<td style="text-align: center;">';
                  $table = "fin_inv_proc_supplier_history";
                  $fieldname = "fin_inv_sup_id";
                  $refid = $ide;
                  $refcolmn = "act_status";

                  if ($stat == 0) {
                        $status = 'Request Raised';
                        $color = 'color:#b77b08';
                  } else if ($stat == 2) {
                        $color = 'color:darkblue';
                  } else if ($stat == 1) {
                        $color = 'color:green';
                  } else if ($stat == 4) {
                        $color = 'color:#fb506e';
                  } else {
                        $color = 'color:darkred';
                  }
                  if ($stat != 0) {
                        $getfield = "remarks";
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        if ($stat == 1 && $status === 'Not Available') {
                              $status = 'Final Approved';
                        } else if($status === 'Not Available' && $stage_no == '1') {
                              $status = 'Passed';
                        }
                        $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                  } else {
                        $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                  }
                  $output .= '</td>';
                  $output .= '<td style="text-align:center">';
                  if ($stat == 0 || $stat == 2) {
                        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $created_by);
                        if ($stat == 0) $color = 'color:#b77b08';
                        else $color = 'color:darkblue';
                  } else if ($stat == 1) {
                        $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');

                        $color = 'color:Green';
                  } else if ($stat == 4) {
                        $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
                        $color = 'color:#fb506e';
                  } else {
                        $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
                        $color = 'color:darkred';
                  }
                  $output .= '<span style="color:black"><b>Request Raised by ' . $creatorname . '</b></span><br>';
                  $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
                  $output .= '</td>';
                  $output .= '<td class="text-center" style="' . $color . '">' .$FnlApvDt. '</td>';
                  $output .= '<td align="center">';
                  $output .= '<a href="../vw_supplier.php?id=' . $ide . '&prv=lst02" class="text-decoration-none" onclick="storeCurrentPageURL()">';
                  $output .= '<button type="button" class="btn btn-success btn-xs mb-1"><i class="fa fa-check-square-o"></i> Details</button>';
                  $output .= '</a>';
                  $output .= '</td>';
                  $output .= '</tr>';
                  $i++;
            }
      } else {
            $output .= '<tr align="center"><td colspan="8"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
      }
} else {
      $output .= '"We could not find any data. Please check again." ';
}


$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
if ($total_links > 4) {
      if ($page < 5) {
            for ($count = 1; $count <= 5; $count++) {
                  $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
      } else {
            $end_limit = $total_links - 5;
            if ($page > $end_limit) {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $end_limit; $count <= $total_links; $count++) {
                        $page_array[] = $count;
                  }
            } else {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $page - 1; $count <= $page + 1; $count++) {
                        $page_array[] = $count;
                  }
                  $page_array[] = '...';
                  $page_array[] = $total_links;
            }
      }
} else {
      for ($count = 1; $count <= $total_links; $count++) {
            $page_array[] = $count;
      }
}
for ($count = 0; $count < count($page_array); $count++) {
      if ($page == $page_array[$count]) {
            $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
    </li>
    ';

            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                  $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                  $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
            }
            $next_id = $page_array[$count] + 1;
            if ($next_id >= $total_links) {
                  $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
            } else {
                  $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
      } else {
            if ($page_array[$count] == '...') {
                  $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
            } else {
                  $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
      ';
            }
      }
}
$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
        </nav>
    </div>
</div>';
$response["pgHtml"] = $output1;


$response["tbl"] = $output;


$response["sri_cnta"] = $supifnfi;
echo json_encode($response);
//======================================================================================
# Module Name: Finance Module
# Page Name: ALL paymnet request. By Sreedhar Panigrahi
# About Page: This page is used for All payment request php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Database Tables: 
//======================================================================================
