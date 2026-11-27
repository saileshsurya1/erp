<?php
require_once('../../../auth.php');
require_once('../../../config.php');

include('../../../approvalmatrixfunction.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

?>
<?php
function getDtlsMc($con, $scrchfld, $table, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $srchcndtn") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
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
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
//$statement->execute();
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
if ($pageName == "unassignedlist") {
    if ($total_data > 0) {
        $i = $start + 1;
        $column = '';
        while ($fetch = mysqli_fetch_object($statement)) {
            $bankresult = mysqli_query($con, "SELECT * FROM `fin_bankaccount` x WHERE `id`= " . $fetch->bnkacc_id);
            $fetchbank = mysqli_fetch_object($bankresult);
            if ($fetchbank->acc_type == '1') {
                $tablename = "fin_bank";
                $column = "x.orgname";
            } else if ($fetchbank->acc_type == '2') {
                $tablename = "fin_work_capital";
                $column = "x.org_id";
            }
            // echo "SELECT x.*, y.organisation FROM " . $tablename . " x, `prj_organisation` y WHERE x.`orgname`=y.`id` AND x.`id`= '" . $fetchbank->bnkname . "'";
            $bnkqr = mysqli_query($con, "SELECT x.*, y.organisation FROM " . $tablename . " x, `prj_organisation` y WHERE ".$column."=y.`id` AND x.`id`= '" . $fetchbank->bnkname . "'");
            $bankdetails = mysqli_fetch_object($bnkqr);
            $orgns = $bankdetails->organisation ? $bankdetails->organisation : 'Not Available';
            $bnkname = $bankdetails->bnkname ? $bankdetails->bnkname : 'Not Available';
            $branchname = $bankdetails->branch ? $bankdetails->branch : 'Not Available';
            $accntname = $fetchbank->accnm ? $fetchbank->accnm : 'Not Available'; //account name
            $accntnumber = $fetchbank->accntnum ? $fetchbank->accntnum : 'Not Available'; //account name
            if ($fetch->transac_type == 'Credit') {
                $credit = $fetch->transac_amt;
            } else {
                $credit = '0.00';
            }
            if ($fetch->transac_type == 'Debit') {
                $debit = $fetch->transac_amt;
            } else {
                $debit = '0.00';
            }
            
            $empresult = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`= " . $fetch->upload_by);
            $empdetails = mysqli_fetch_object($empresult);
            // $initial_approver = getDtlsMc($con, 'employees', 'fin_payment_access', "payment='initial payment assign' AND type='0'"); // get supplier id
            // $str = str_replace(' ', '', $initial_approver);
            // $array = explode(',', $str);
            // $inAppID = array_map('trim', $array);
            // $entry_qry = mysqli_query($con, "SELECT * FROM fin_payment_entry WHERE bnkimprt_id = '$fetch->paymntid'");
            // $entry_qry_result = mysqli_fetch_object($entry_qry);
            // $empid = $_SESSION['ERP_SESS_ID'];
            // $stat = $entry_qry_result->confirmation_status;
            // $url = "finance/bankassign/confirmation_approval.php";
            // $menuid = getMenuById($con, $url);
            // $deptid = getdeptid($con, $empid);
            // $stage_no = $entry_qry_result->confirmation_stage;
            // $prjid = '';
            // $sprjid = '';
            // $request_amount = '';
            // $dtlstable = "payment_assign_cnfm_htry"; // history table name
            // $dtlsrefidcol = "parent_id"; // history table foreign key
            // $getfield_id = "stat_msg_by"; // history table approval id store feild
            // $dtlsstatuscol = "status"; // history table approval status
            // $tblid = "id"; // primary key of main table
            // $refid = $entry_qry_result->id;
            // $stageColumnHistory = "aprvstg";
            // $org_id = '';

            // if ($stat == 0 || $stat == 2) {
            //     $pending_data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
            // } else {
            //     $pending_data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $entry_qry_result->id, $stat, 'stat_msg_by');
            // }
            
            // if ($fetch->is_pay_aprvd == '0') {
            //     $names = [];
            //     foreach ($inAppID as $apid) {
            //         $emp_qry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$apid'");
            //         if ($emp_qry && mysqli_num_rows($emp_qry) > 0) {
            //             $pnd_nm = mysqli_fetch_object($emp_qry);
            //             $names[] = $pnd_nm->fullname;
            //         }
            //     }
            //     $pending_with_data = 'Pending With ' . implode(', ', $names);
            //     $stage = 'Initial Stage';
            //     $mstrcolor = 'color:green';
            // } else if ($fetch->is_pay_aprvd != '0' && $entry_qry_result->pay_approval_stat != '0' && $entry_qry_result->pay_approval_stat != '2') {
            //     $pending_with_data = $pending_data;
            //     if ($stat == '0') {
            //         $status = 'Confirmation Stage (Request Raised)';
            //         $color = 'Orange';
            //     } elseif ($stat != '1') {
            //         // $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $entry_qry_result->id, 'stage_remark', 'status');
            //         $status = 'Approved';
            //         $color = 'Red';
            //         $status = 'Confirmation Stage ('.$status.')';
            //     }
            //     $mstrcolor = 'color:blue';
            //     $stage = $status;
            // }

           
            $qry = mysqli_query($con, "SELECT employees FROM fin_payment_access WHERE payment = 'initial payment assign' AND type = '0'");
            $resultqry = mysqli_fetch_object($qry);

            $initial_approver = $resultqry->employees;
            $str = str_replace(' ', '', $initial_approver);
            $array = explode(',', $str);
            $inAppID = array_map('trim', $array);
            $ids = implode(',', array_map('intval', $inAppID));

            $approverNames = [];
            if (!empty($ids)) {
                $empQry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id IN ($ids) ORDER BY FIELD(id, $ids)");
                while ($emp = mysqli_fetch_object($empQry)) {
                    $approverNames[] = $emp->fullname;
                }
            }
            $pending_with_data = implode(',', $approverNames);
            
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i .'</td>';
            $output .= '<td class="text-center">' . $orgns . '</td>';
            $output .= '<td class="text-center">' . $accntname . '</td>';
            $output .= '<td class="text-center wrap-text">' . $accntnumber . '</td>';
            $output .= '<td class="text-center wrap-text">' . $bnkname . '</td>';
            $output .= '<td class="text-center">' . $branchname . '</td>';
            $output .= '<td class="text-center">' . $empdetails->fullname . '</td>';
            $output .= '<td class="text-center">' . $fetch->transac_dt. '</td>';
            $output .= '<td class="text-center">' . ($fetch->pr_num ? $fetch->pr_num : "Not Given") . '</td>';
            $output .= '<td class="text-center">' . ($fetch->payee_name ? $fetch->payee_name : "Not Given") . '</td>';
            $output .= '<td class="text-center">' . ($fetch->transac_type ? $fetch->transac_type : "Not Given") . '</td>';
            $output .= '<td class="text-center">' . $credit . '</td>';
            $output .= '<td class="text-center">' . $debit . '</td>';
            // $output .= '<td class="text-center" style="'.$mstrcolor.'"><strong>' . $stage . '</strong></td>';
            $output .= '<td class="text-center" style="color:red; white-space: normal; overflow-wrap: anywhere; word-break: break-word; min-width: 200px; max-width: 250px;">' . $pending_with_data . '</td>';
            $output .= '</tr>';
            $i++;
        }
    } else {
        $noRes = "No Records Found";
        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="9">' . $noRes . '</td>
         </tr>';
    }
}
//Pagination 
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
for ($count = 0; $count < count($page_array ?? []); $count++) {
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

//If any page you don't want to show pagination
if ($pageName == "") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>