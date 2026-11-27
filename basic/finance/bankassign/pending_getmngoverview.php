<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>
<?php
//=======add by rani =======================
function breakWords($text, $limit = 2){
    $words = explode(' ', $text);
    return implode('<br>', array_map(function($chunk){
        return implode(' ', $chunk);
    }, array_chunk($words, $limit)));
}

function breakLetters($text, $limit = 15) {
    $text = trim($text ?? '');
    if ($text === '') {
        return 'Not Given';
    }
    return implode('<br>', str_split($text, $limit));
}
//===========================================
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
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
$tabName = $_POST['tabName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
//    echo $query;
//    exit;
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
//$bnkacc = $_POST['bankaccid'];
if ($pageName == "PendingConfirmation") {
    if ($tabName == 'all') {
        if ($total_data > 0) {
            $url = "finance/bankassign/confirmation_approval.php";
            $menuid = getMenuById($con, $url);
            $i = $start + 1;
            $mArray = [];
            $statement = mysqli_query($con, $query);
            if (!$statement) {
                die("Error executing query: " . mysqli_error($con));
            }
            while ($fetch = mysqli_fetch_object($statement)) {
                $stage_no = $fetch->confirmation_stage; //stage no 
                $stat = $fetch->confirmation_status;
                $request_amount = '';
                $gettable = 'payment_assign_cnfm_htry';
                $colfield1 = 'parent_id';
                $colfield2 = 'stat_msg_by';
                $colfield3 = 'status';
                $stageColumnHistory = 'aprvstg';
                $created_by = $fetch->frst_apprv;
                $dept_id = getdeptid($con, $created_by);
                $project_id = '';
                $subproj_id = '';
                $cre_to = "";
                $refid = $fetch->payentid;
                $org_id = '';               
                $approvar = checkbutton($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refid, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id);
                $approverIds = explode(',', $approvar);
                //   echo $approvar;
                //   exit;
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $fullname = $fetch->fullname;
                if (in_array($sessionid, $approverIds)) {
                    if ($fetch->trnscto == 'Others') {
                        $resultd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_others` WHERE  `payent_id`='" . $fetch->payentid . "'");
                        $fetcho = mysqli_fetch_object($resultd);
                        $subgroupingtype = $fetcho->othrhd;
                        $beneresult = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE  `id`='" . $subgroupingtype . "'");
                        $fetchor = mysqli_fetch_object($beneresult);
                        $sub_type = !empty($fetchor->subtypenm) ? $fetchor->subtypenm : 'Not Available';
                    }else{
                        $sub_type = 'Not Available';
                    }
                    $tdt          = !empty($fetch->transac_dt)? date('d-m-Y', strtotime($fetch->transac_dt)): "Not Given";                    $trnsc_to     = $fetch->trnscto ? $fetch->trnscto : "Not Given";
                    $prnum        = $fetch->pr_num ? $fetch->pr_num : "Not Given";
                    $pynm         = $fetch->payee_name ? $fetch->payee_name : "Not Given";
                    $accnum       = $fetch->account_num ? $fetch->account_num : "Not Given";
                    $trtype       = $fetch->transac_type ? $fetch->transac_type : "Not Given";
                    $organisation = $fetch->organisation ? $fetch->organisation : "Not Given";
                    $reference    = !empty($fetch->reference) ? $fetch->reference : "Not Given";
                    $dscrptn      = !empty($fetch->dscrptn) ? $fetch->dscrptn : "Not Given";
                    if ($fetch->transac_type == "Credit") {
                        $amt = "&#8377; " . $fetch->transac_amt;
                        $amt2 = "&#8377; " . "0.00";
                    } else {
                        $amt = "&#8377; " . "0.00";
                        $amt2 = "&#8377; " . $fetch->transac_amt;
                    }
                    $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `status`='1'");
                    $fthpay = mysqli_fetch_object($chckqr);
                    $empid = $empid = $fetch->frst_apprv;;
                    /* for temporary expense section*/
                    if ($fthpay->trnscto == 'Expense' || $fthpay->trnscto == 'expense') {
                        $tablenmmm = 'exp_payment_request';
                        $reqnum = 'req_no';
                    } elseif ($fthpay->trnscto == 'Supplier' || $fthpay->trnscto == 'Transporter' || $fthpay->trnscto == 'Vendor' || $fthpay->trnscto == 'Others') {
                        $tablenmmm = 'fin_all_pay_request';
                        $reqnum = 'pr_num';
                    } elseif ($fthpay->trnscto == 'HR' || $fthpay->trnscto == 'Hr') {
                        $tablenmmm = 'hr_employee_salary_report';
                        $reqnum = 'req_id';
                    }
                    $prnumber = mysqli_query($con, "SELECT * FROM $tablenmmm WHERE `payment_status` ='2' AND $reqnum = '" . $prnum . "'");

                    // $fin_payment = mysqli_query($con, "SELECT * FROM fin_payment_entry WHERE preqnum = '" . $prnum . "' AND pay_approval_stat !='1'");
                    $prcount = mysqli_num_rows($prnumber);
                    // $fincount = mysqli_num_rows($fin_payment);
                    if ($prcount == 0) {
                    //     if ($fincount == 0) {
                            $btn = "<a href='vwpaydetails.php?bimpid={$fetch->bnkimpid}&peid={$fetch->payentid}&accid=$fetch->bankacc_id&rvw&pndcnf' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>View</b></a>";
                    //     } else {
                    //         $btn = 'Offline payment Done';
                    //     }
                    } else {
                        $btn = 'Online payment Done';
                    }

                    if ($stat == '0') {
                        $status = 'Request Raised';
                        $color = 'color: Orange';
                    } elseif ($stat != '1') {
                        $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, 'stage_remark', 'status');
                        $color = 'color: Red';
                        $status = $status;
                    } elseif ($stat == '1') {
                        $status = 'Approved';
                        $color = 'color: green';
                    }
                    //$message = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                    $deptid = getdeptid($con, $empid);
                    $stage_no = $fetch->confirmation_stage;
                    $prjid = '';
                    $sprjid = '';
                    $request_amount = '';
                    $dtlstable = "payment_assign_cnfm_htry"; // history table name
                    $dtlsrefidcol = "parent_id"; // history table foreign key
                    $getfield_id = "stat_msg_by"; // history table approval id store feild
                    $dtlsstatuscol = "status"; // history table approval status
                    $tblid = "id"; // primary key of main table
                    $refid = $fetch->payentid;
                    $stageColumnHistory = "aprvstg";
                    $org_id = '';
                    if ($stat == 0 || $stat == 2) {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                    } else {
                        $data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, $stat, 'stat_msg_by');
                    }
                    $bnk_qry = mysqli_query($con,"SELECT accnm FROM fin_bankaccount WHERE id='$fetch->bankacc_id'");
                    $bnk_rlt = mysqli_fetch_object($bnk_qry);
                    $sPaRy = [
                        'sl'           => $i,
                        'id'           => $fetch->payentid,
                        'accnm'        => $bnk_rlt->accnm,
                        'organisation' => $organisation,
                        'reference'    => $reference,
                        'dscrptn'      => $dscrptn,
                        'tdt'          => $tdt,
                        'trnsc_to'     => $trnsc_to,
                        'prnum'        => $prnum,
                        'subtypenm'    => $sub_type,
                        'pynm'         => $pynm,
                        'accnum'       => $accnum,
                        'trtype'       => $trtype,
                        'amt'          => $amt,
                        'amt2'         => $amt2,
                        'status'       => $status,
                        'color'          => $color,
                        'status_details' => $data,
                        'btn' => $btn
                    ];
                    $mArray[] = $sPaRy;
                    $i++;
                }
            }
            // Generate output rows
            $total_data = count($mArray);
            $l = $start + 1;
            for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
                $sArray = $mArray[$i];
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $l . '</td>';
                $output .= '<td class="text-center">' . breakWords($sArray['organisation'], 2) . '</td>
                <td class="text-center">' .  breakWords($sArray['accnm'], 2) . '</td>
                <td class="text-center">' . $sArray['accnum'] . '</td>
                <td class="text-center">' . $sArray['tdt'] . '</td>
                <td class="text-center">' . breakLetters($sArray['reference'], 15) . '</td>
                <td class="text-center">' . $sArray['trnsc_to'] . '</td>
                <td class="text-center">' . $sArray['prnum'] . '</td>
                <td class="text-center">' . breakLetters($sArray['dscrptn'], 15) . '</td>
                <td class="text-center">' . breakWords($sArray['subtypenm'], 2) . '</td>
                <td class="text-center">' . breakWords($sArray['pynm'], 2) . '</td>
                
                <td class="text-center">' . $sArray['trtype'] . '</td>
                <td class="text-center">' . $sArray['amt'] . '</td>
                <td class="text-center">' . $sArray['amt2'] . '</td>
                <td class="text-center"><span style="' . $sArray['color'] . ';font-weight:600;">' .  breakWords($sArray['status'], 2) . '</span></td>
                <td class="text-center">' . breakWords($sArray['status_details'], 2) . '</td>
                <td class="text-center">' . $sArray['btn'] . '</td>
                </tr>';
                $l++;
            }
            if ($total_data == 0) {
                $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
            }
        } else {
            $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"No data was found. Please try your request again!"</b></td></tr>';
        }
    } else if ($tabName == 'hld') {
        if ($total_data > 0) {
            $url = 'finance/bankassign/confirmation_approval.php';
            $menuid = getMenuById($con, $url);

            $i = $start + 1;

            $statement = mysqli_query($con, $filter_query);
            if (!$statement) {
                die("Error executing query: " . mysqli_error($con));
            }
            while ($fetch = mysqli_fetch_object($statement)) {
                $stat = $fetch->confirmation_status;

                if ($fetch->trnscto == 'Others') {
                    $resultd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_others` WHERE  `payent_id`='" . $fetch->payentid . "'");
                    $fetcho = mysqli_fetch_object($resultd);
                    $subgroupingtype = $fetcho->othrhd;
                    $beneresult = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE  `id`='" . $subgroupingtype . "'");
                    $fetchor = mysqli_fetch_object($beneresult);
                    $sub_type = !empty($fetchor->subtypenm) ? $fetchor->subtypenm : 'Not Available';
                }else{
                    $sub_type = 'Not Available';
                }

                $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
                $trnsc_to = $fetch->trnscto ? $fetch->trnscto : "Not Given";
                $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given";
                $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
                $accnum = $fetch->account_num ? $fetch->account_num : "Not Given";
                $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";
                if ($fetch->transac_type == "Credit") {
                    $amt = "&#8377; " . $fetch->transac_amt;
                    $amt2 = "&#8377; " . "0.00";
                } else {
                    $amt = "&#8377; " . "0.00";
                    $amt2 = "&#8377; " . $fetch->transac_amt;
                }
                $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `status`='1'");
                $fthpay = mysqli_fetch_object($chckqr);
                $empid = $fetch->frst_apprv;
                /* for temporary expense section*/
                if ($fthpay->trnscto == 'Expense' || $fthpay->trnscto == 'expense') {
                    $tablenmmm = 'exp_payment_request';
                    $reqnum = 'req_no';
                } elseif ($fthpay->trnscto == 'Supplier' || $fthpay->trnscto == 'Transporter' || $fthpay->trnscto == 'Vendor' || $fthpay->trnscto == 'Others') {
                    $tablenmmm = 'fin_all_pay_request';
                    $reqnum = 'pr_num';
                } elseif ($fthpay->trnscto == 'HR' || $fthpay->trnscto == 'Hr') {
                    $tablenmmm = 'hr_employee_salary_report';
                    $reqnum = 'req_id';
                }
                $prnumber = mysqli_query($con, "SELECT * FROM $tablenmmm WHERE `payment_status` ='2' AND $reqnum = '" . $prnum . "'");

                // $fin_payment = mysqli_query($con, "SELECT * FROM fin_payment_entry WHERE preqnum = '" . $prnum . "' AND pay_approval_stat !='1'");
                $prcount = mysqli_num_rows($prnumber);
                // $fincount = mysqli_num_rows($fin_payment);
                if ($prcount == 0) {
                //     if ($fincount == 0) {
                        $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid&accid=" .$fetch->bankacc_id. "&rvw&pndcnf' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>View</b></a>";
                //     } else {
                //         $btn = 'Offline payment Done';
                //     }
                } else {
                   $btn = ' Online payment Done';
                }
                $bnk_qry = mysqli_query($con,"SELECT accnm FROM fin_bankaccount WHERE id='$fetch->bankacc_id'");
                $bnk_rlt = mysqli_fetch_object($bnk_qry);
                if ($stat == '0') {
                    $status = 'Request Raised';
                    $color = 'color: Orange';
                } elseif ($stat != '1') {
                    $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, 'stage_remark', 'status');
                    $color = 'color: Red';
                    $status = $status;
                } elseif ($stat == '1') {
                    $status = 'Approved';
                    $color = 'color: green';
                }
                //$message = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                $deptid = getdeptid($con, $empid);
                $stage_no = $fetch->confirmation_stage;
                $prjid = '';
                $sprjid = '';
                $request_amount = '';
                $dtlstable = "payment_assign_cnfm_htry"; // history table name
                $dtlsrefidcol = "parent_id"; // history table foreign key
                $getfield_id = "stat_msg_by"; // history table approval id store feild
                $dtlsstatuscol = "status"; // history table approval status
                $tblid = "id"; // primary key of main table
                $refid = $fetch->payentid;
                $stageColumnHistory = "aprvstg";
                $org_id = '';
                if ($stat == 0 || $stat == 2) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                } else {
                    $data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, $stat, 'stat_msg_by');
                }
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td class="text-center">' . $bnk_rlt->accnm . '</td><td class="text-center">' . $tdt . '</td>
                <td class="text-center">' . $trnsc_to . '</td>
               <td class="text-center">' . $prnum . '</td>
               <td class="text-center">' . $sub_type . '</td>
               <td class="text-center">' . $pynm . '</td>
               <td class="text-center">' . $accnum . '</td>
               <td class="text-center">' . $trtype . '</td>
               <td class="text-center">' . $amt . '</td>
               <td class="text-center">' . $amt2 . '</td>
               <td class="text-center"><span style="' . $color . ';font-weight:600;">' . $status . '</span></td>
               <td class="text-center">' . $data . '</td>
               <td class="text-center">' . $btn . '</td>
               </tr>';

                $i++;
            }

            if ($total_data == 0) {
                $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"There is no data available at this time. Please try again later!!"</b></td></tr>';
            }
        } else {
            $output .= '<tr align="center"><td colspan="13"><b style="color:red;">"No data was found. Please try your request again!"</b></td></tr>';
        }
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
$page_array = [];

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

//If any page you don't want to show pagination
if ($pageName == "") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>