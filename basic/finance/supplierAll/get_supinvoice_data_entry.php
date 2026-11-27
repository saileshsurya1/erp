<?php
require_once('../../config.php');
require_once('../dbFun.php');
include('../../approvalmatrixfunction.php');
$db = new Dbfun($con);
if (session_id() == "") {
      session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$sql = mysqli_query($con, "SELECT y.id as ref_id, y.fullname as emp_name ,x.department_id as dep FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='10' UNION (SELECT y.id as ref_id, y.fullname as emp_name ,x.department_id as dep FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='10')");  // This query for the only Department  type == 10

$sql2 = mysqli_query($con, "SELECT y.id as ref_id, y.fullname as emp_name ,x.department_id as dep, z.dept_name,u.lname,u.loc_type FROM hr_employee_service_register x, mstr_emp y , hr_department z, hr_location u WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND z.id = x.department_id AND x.department_id='6' AND u.id= x.location_id AND u.loc_type='office' UNION (SELECT y.id as ref_id, y.fullname as emp_name ,x.department_id as dep, z.dept_name,u.lname,u.loc_type FROM hr_employee_service_register x, mstr_emp y , hr_department z , hr_location u WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND u.id= x.location_id AND y.status='1' AND z.id = x.department_id AND x.department_id='6' AND u.loc_type='office') ");// This query for the only Department  type == 6 with office employee
$fin_ids = array();
if (mysqli_num_rows($sql) > 0) {
    while ($row = mysqli_fetch_assoc($sql)) {
        $ref_id = $row['ref_id'];
        $emp_name = $row['emp_name'];
        if ($ref_id == 0) {
            $fin_ids[] = $emp_name;
        } else {
            $fin_ids[] = $ref_id;
        }
    }
}
if (mysqli_num_rows($sql2) > 0) {
    while ($row = mysqli_fetch_assoc($sql2)) {
        $ref_id = $row['ref_id'];
        $emp_name = $row['emp_name'];
        if ($ref_id == 0) {
            $fin_ids[] = $emp_name;
        } else {
            $fin_ids[] = $ref_id;
        }
    }
}
$fin_ids[] = 853; 
$fin_ids[] = 776; 
$fin_ids[] = 769;
$fin_ids[] = 948;
$fin_ids[] = 564;
$fin_ids[] = 664;  //Sreedhar for testing excess
$fin_ids[] = 272;  //Amit Amit Baral added 27-07-2024 by  
$fin_ids[] = 320;  //Pritiranjan added 27-07-2024 by  
$fin_ids[] = 544;  //Soudamini added 27-07-2024 by  
$fin_ids[] = 1075;  //Rajesh Prasad Burman added 18-11-2024 by  
$fin_ids[] = 859;  //Swadhin Panigrahi added 22.11.2024  
$fin_ids[] = 664;  //Sreedhar Panigrahi added 23.12.2024(for testing purpose)  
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
$rjq = $_POST['rjq'];
$pnq = $_POST['pnq'];
$pageName = $_POST['pageName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";

$p = mysqli_query($con, $pnq);
$r = mysqli_query($con, $rjq);
$c = mysqli_query($con, $avq);
$a = mysqli_query($con, $aq);
$sriputp = mysqli_num_rows($p);
$sriputr = mysqli_num_rows($r);
$sriputc = mysqli_num_rows($c);
$sriputa = mysqli_num_rows($a);

if ($pageName == "png") {
      if ($total_data > 0) {
            $i = $start + 1;
            while ($result = mysqli_fetch_object($statement)) {
                  $idm = $result->id;
                  $supplier_name = $result->supplier_name;
                  $challan_no = $result->inv_no;
                  $challan_dt = $result->invc_dte;
                  $dispatch_dt = $result->dispatch_date;
                  $unique_id = $result->unique_id;
                  $mrn_dte = $result->mrn_dte;
                  $organisation = $result->organisation;
                  $stmsg = "<strong style='color:orange;'>Not Assigned</strong>";
                  $output .= '<tr>';
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td >' . ucwords(strtolower($supplier_name)) . '</td>
            <td>' . $challan_no . '</td>
            <td style="text-align:center">' . date('d-m-Y', strtotime($challan_dt)) . '</td>
            <td>' . ucwords(strtolower($organisation)) . '</td>
            <td style="text-align:center">' . date('d-m-Y', strtotime($mrn_dte)) . '</td>
            <td class="text-center">' . $stmsg . '</td>';
                  $output .= '<td style="text-align:center">';
                  if (in_array($sessionid, $fin_ids)) {
                        $output .= '<a href="../supenvedt.php?mrnid=' . $idm . '&prv=lst01" class="text-decoration-none" onclick="storeCurrentPageURL()">';
                        $output .= '<button type="button" class="btn btn-success btn-xs mb-1"><i class="fa fa-check-square-o"></i> Assign</button>';
                        $output .= '</a>';
                  } else {
                        $output .= '<button type="button" class="btn btn-dark btn-xs mb-1 disabled" ><i class="fa fa-check-square-o"></i> Not Autorized</button>';
                  }
                  $output .= '</td>';
                  $output .= '</tr>';
                  $i++;
            }
      } else {
            $output .= '<tr align="center"><td colspan="8"><b style="color:red;">No data found OR Nothing Matched Data ! please check it again</b></td></tr>';
      }
} else if ($pageName == "rt") {
      $url = "finance/supplierAll/mngsplrinvproc.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
            while ($fet = mysqli_fetch_object($statement)) {
                  $idm = $fet->id;
                  $supplier_name = $fet->supplier_name;
                  $challan_no = $fet->inv_no;
                  $challan_dt = date('d-m-Y', strtotime($fet->invc_dte));
                  $dispatch_dt = $fet->dispatch_date;
                  $unique_id = $fet->unique_id;
                  $mrn_dte = date('d-m-Y', strtotime($fet->mrn_dte));
                  $organisation = $fet->organisation;
                  $stat = $fet->apv_status;
                  $parentid = $fet->pid;
                  $billed_tot = $fet->billed_tot;
                  $po_no = $fet->po_no;
                  
                  $stmsg = "<strong style='color:orange;'>Not Assigned";
                  $output .= '<tr >';
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td>' . ucwords(strtolower($supplier_name)) . '</td>';
                  $output .= '<td>' . $challan_no . '</td>';
                  $output .= '<td>' .  formatPoNumbers($po_no) . '</td>';
                  $output .= '<td style="text-align:center">' . date('d-m-Y', strtotime($mrn_dte)) . '</td>';
                  $output .= '<td>' . ucwords(strtolower($organisation)) . '</td>';
                  $output .= '<td style="text-align:center">' . date('d-m-Y', strtotime($mrn_dte)) . '</td>';
                  $output .= '<td class="text-right"><span style="color:darkred">' . $billed_tot . '</span></td>';
                  $output .= '<td><span style="color:darkred"><b>Rechecked</b></span></td>';
                  $output .= '<td>';
                  $empid =  $fet->creator; //11032023
                  $deptid = getdeptid($con, $empid);
                  $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $parentid, $stat, 'created_by');
                  $color = 'color:darkred';
                  $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
                  $output .= '</td>';
                  $output .= '<td class="text-center" style="' . $color . '"><i class="fa-regular fa-hourglass fa-lg" style="color: #ff0000;"></i></span></td>';
                  $output .= '<td align="center">';
                  if (in_array($sessionid, $fin_ids)) {
                        $output .= '<a href="../editsupenvedt.php?mrnid=' . $idm . '&prv=lst01" class="text-decoration-none" onclick="storeCurrentPageURL()">';
                        $output .= '<button type="button" class="btn btn-success btn-xs mb-1"><i class="fa fa-check-square-o"></i> Assign</button>';
                        $output .= '</a>';
                  } else {
                        $output .= '<button type="button" class="btn btn-dark btn-xs mb-1 disabled" ><i class="fa fa-check-square-o"></i> Not Autorized</button>';
                  }
                  $output .= '</td>';
                  $output .= '</tr>';
                  $i++;
            }
      } else {
            $output .= '<tr align="center"><td colspan="8"><b style="color:red;">No data found OR Nothing Matched Data ! please check it again</b></td></tr>';
      }
} else if ($pageName == "av") {
      $url = "finance/supplierAll/mngsplrinvproc.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = 0 + 1;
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
                  $totAmount = $fet->billed_tot;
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
                  $po_no = $fet->po_no;
                  $deptid = getdeptid($con, $created_by);
                  $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, '', '', $deptid, '', $created_by);
                
                  $FnlApvDt = $db->shownamefromidAlt('created_at','fin_inv_proc_supplier_history',"fin_inv_sup_id ='$ide' AND act_status='1'");
                    if (empty($FnlApvDt)) {
                        $FnlApvDt = isset($fet->descp_finance_dt) ? $fet->descp_finance_dt : 'Not Available';
                        $FnlApvDt = date('d-m-Y H:i:s', strtotime($FnlApvDt));
                    } elseif (!empty($FnlApvDt)) {
                        $FnlApvDt = date('d-m-Y H:i:s', strtotime($FnlApvDt));
                    } else {
                        $FnlApvDt = 'Not Available';
                    }
            
                  $output .= '<tr >';
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td>' . ucwords(strtolower($supplier_name)) . '</td>';
                  $output .= '<td>' . $challan_no . '</td>';
                  $output .= '<td>' .  formatPoNumbers($po_no) . '</td>';
                  $output .= '<td style="text-align:center">' . date('d-m-Y', strtotime($challan_dt)) . '</td>';
                  $output .= '<td style="text-align:center">' . ucwords(strtolower($organisation)) . '</td>';
                  $output .= '<td style="text-align:center">' . date('d-m-Y', strtotime($dispatch_dt)) . '</td>';
                  $output .= '<td style="text-align:right">' . $totAmount . '</td>';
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
                        if ($status === 'Not Available') $status = 'Final Approved';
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

                  // if (in_array($sessionid, $fin_ids)) {
                  $output .= '<a href="../vw_supplier.php?id=' . $ide . '&prv=lst01" class="text-decoration-none" onclick="storeCurrentPageURL()">';
                  $output .= '<button type="button" class="btn btn-success btn-xs mb-1"><i class="fa fa-check-square-o"></i> Details</button>';
                  $output .= '</a>';
                  // }

                  $output .= '</td>';

                  $output .= '</tr>';

                  $i++;
            }
      } else {
            $output .= '<tr align="center"><td colspan="8"><b style="color:red;">No data found OR Nothing Matched Data ! please check it again</b></td></tr>';
      }
} else if ($pageName == "al") {
      $url = "finance/supplierAll/mngsplrinvproc.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = 0 + 1;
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
                  $totAmount = $fet->billed_tot;
                  $stmsg = "<strong style='color:orange;'>Raised </strong>";
                  $stat = $fet->apv_status;
                  $stage_no = $fet->curent_aprvl_stage;
                  $created_by = $fet->created_by;
                  $squery = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = $created_by");
                  $sres = mysqli_fetch_assoc($squery);
                  $creatorname = $sres['fullname'];
                  $supplier_name = $fet->supplier_name;
                  $po_no = $fet->po_no;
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
                  $output .= '<td>' . formatPoNumbers($po_no) . '</td>';
                  $output .= '<td style="text-align:center">' . date('d-m-Y', strtotime($challan_dt)) . '</td>';
                  $output .= '<td>' . ucwords(strtolower($organisation)) . '</td>';
                  $output .= '<td style="text-align:center">' . date('d-m-Y', strtotime($dispatch_dt)) . '</td>';
                  $output .= '<td style="text-align:right">' . $totAmount . '</td>';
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
                        } else if ($status === 'Not Available' && $stage_no == '1') {
                              $status = 'Passed';
                        }
                        $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                  } else {
                        $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                  }
                  $output .= '</td>';
                  $output .= '<td style="text-align:center">';
                  // $empid = $sessionid;
                  // $deptid = getdeptid($con, $empid);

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

                  // if (in_array($sessionid, $fin_ids)) {
                  $output .= '<a href="../vw_supplier.php?id=' . $ide . '&prv=lst01" class="text-decoration-none" onclick="storeCurrentPageURL()">';
                  $output .= '<button type="button" class="btn btn-success btn-xs mb-1"><i class="fa fa-check-square-o"></i> Details</button>';
                  $output .= '</a>';
                  // }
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
$response["tbl"] = $output;
$response["pgHtml"] = $output1;
$response["sri_cntp"] = $sriputp;
$response["sri_cntr"] = $sriputr;
$response["sri_cntc"] = $sriputc;
$response["sri_cnta"] = $sriputa;
echo json_encode($response);




// Funcation area  by Sreedhar
function formatPoNumbers($poNumbers)
{
      $poArray = explode(',', $poNumbers);
      $formattedPoNumbers = [];
      for ($i = 0; $i < count($poArray); $i++) {
            $formattedPoNumbers[] = $poArray[$i];
            if (($i + 1) % 3 == 0 && ($i + 1) != count($poArray)) {
                  $formattedPoNumbers[] = '<br>';
            }
      }
      return implode(',', $formattedPoNumbers);
}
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
