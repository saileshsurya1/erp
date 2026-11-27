<?php
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
?>
<?php
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}

function getDtlsTwo($con, $scrchfld2, $table2, $condition)
{
    $query = mysqli_query($con, "SELECT $scrchfld2 FROM $table2 WHERE $condition") or die(mysqli_error($con));
    while ($row = mysqli_fetch_object($query)) {
        $returnfld2 = $row->$scrchfld2;
    }
    return $returnfld2;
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
if ($pageName == "InternalFundTransfer") {
    if ($total_data > 0) {
        $i = $start + 1;

        //------------- rani 22-09-2026
        $histrytable = "internal_fund_aprvl_msg";
        $history_stage = "reqaprvstg";
        $maxStage= getmaxStage($con,$histrytable,$history_stage);
        //--------------- rani 22-09-2026


        while ($fetch = mysqli_fetch_object($statement)) {
            $from_acc_name_id= $fetch->from_acc_name_id;
            $to_acc_name_id  = $fetch->to_acc_name_id;
            $from_acc_number = !empty($fetch->from_acc_number) ? $fetch->from_acc_number : 'Not Available';
            $to_acc_number   = !empty($fetch->to_acc_number) ? $fetch->to_acc_number : 'Not Available';

            $from_project = !empty($fetch->from_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->from_project_id) : 'Not Available';
            $to_project = !empty($fetch->to_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->to_project_id) : 'Not Available';
            $from_subproject = !empty($fetch->from_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->from_sub_project_id) : 'Not Available';
            $to_subproject = !empty($fetch->to_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->to_sub_project_id) : 'Not Available';
            $from_organ_name = !empty($fetch->from_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->from_org_id) : 'Not Available';
            $to_organ_name = !empty($fetch->to_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->to_org_id) : 'Not Available';
            //---Get From type and to type
            $accountTypes = [
                '1' => '<span style="color:blue;">Bank</span>',
                '2' => '<span style="color:blue;">Working Capital</span>',
            ];

            $defaultType = '<span style="color:red;">Not Available</span>';

            $from_type = $accountTypes[$fetch->fromaccount_type] ?? $defaultType;
            $to_type   = $accountTypes[$fetch->toaccount_type] ?? $defaultType;

            //===== Get From Bank Name
            if ($fetch->fromaccount_type == '1') {
                $from_bnk = !empty($fetch->from_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->from_bank_name_id) : 'Not Available';
            } else if ($fetch->fromaccount_type == '2') {
                $sql_wc = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '$fetch->from_bank_name_id' LIMIT 1");
                if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
                    $row = mysqli_fetch_object($sql_wc);
                    $from_bnk = $row->bnkname;
                } else {
                    $from_bnk = 'Not Available';
                }
            }

            //==== Get To Bank Name
            if ($fetch->toaccount_type == '1') {
                $to_bnk = !empty($fetch->to_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->to_bank_name_id) : 'Not Available';
            } else if ($fetch->toaccount_type == '2') {
                $sql_wc = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '$fetch->to_bank_name_id' LIMIT 1");
                if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
                    $row = mysqli_fetch_object($sql_wc);
                    $to_bnk = $row->bnkname;
                } else {
                    $to_bnk = 'Not Available';
                }
            }
            //==== Get From main Bank name
            if ($fetch->fromaccount_type == '1') {
                $main_banknm_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$fetch->from_bank_id'");
                if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                    $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q); 
                    $from_mainBnkNm = $ftch_mnbnknm->bankname;
                } else {
                    $mainBnkNm = "Not Available";
                }
            } else if ($fetch->fromaccount_type == '2') {
                $main_banknm_q = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x WHERE x.scndstg_apv='1' AND x.id ='$fetch->from_bank_id' ");
                if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                    $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q);
                    $from_mainBnkNm = $ftch_mnbnknm->alies_name;
                } else {
                    $from_mainBnkNm = "Not Available";
                }
            }
            //==== Get to main Bank name
            if ($fetch->toaccount_type == '1') {
                $main_banknm_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$fetch->to_bank_id'");
                if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                    $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q); 
                    $to_mainBnkNm = $ftch_mnbnknm->bankname;
                } else {
                    $to_mainBnkNm = "Not Available";
                }
            } else if ($fetch->toaccount_type == '2') {
                $main_banknm_q = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$fetch->to_bank_id' ");
                if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                    $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q);
                    $to_mainBnkNm = $ftch_mnbnknm->alies_name;
                } else {
                    $to_mainBnkNm = "Not Available";
                }
            }
            //==== Get From Account Name
            if ($fetch->fromaccount_type == '1') {
                $from_bnk_acc = !empty($from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $from_acc_name_id) : 'Not Available';
            } else if ($fetch->fromaccount_type == '2') {
                $acno_sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$from_acc_name_id' ");
                if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
                    $row = mysqli_fetch_object($acno_sql); 
                    $from_bnk_acc = $row->alies_name;
                }else {
                    $from_bnk_acc = "Not Available";
                }
            }
            //==== Get To Account Name
            if ($fetch->toaccount_type == '1') {
                $to_bnk_acc = !empty($to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $to_acc_name_id) : 'Not Available';
            } else if ($fetch->toaccount_type == '2') {
                $acno_sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE x.scndstg_apv='1' AND x.id ='$to_acc_name_id' ");
                if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
                    $row = mysqli_fetch_object($acno_sql); 
                    $to_bnk_acc = $row->alies_name;
                }else {
                    $to_bnk_acc = "Not Available";
                }
            }
            
            //---From Account Name and to account name
            //$from_bnk_acc = !empty($fetch->from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->from_acc_name_id) : 'Not Available';
            //$to_bnk_acc = !empty($fetch->to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->to_acc_name_id) : 'Not Available';

            $empId = $fetch->respose_person;
            $sqlEmp = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name,d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $empId . "' UNION  SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $empId . "'";
            $empRes = mysqli_query($con, $sqlEmp);
            if ($empData = mysqli_fetch_object($empRes)) {
                $responsible_person = $empData->name . " (" . (!empty($empData->dept_name) ? $empData->dept_name : 'NA') . ", " . (!empty($empData->desig) ? $empData->desig : 'NA') . ", " . (!empty($empData->employee_id) ? $empData->employee_id : 'NA') . ")";
            } else {
                $responsible_person = "Not Available";
            }
            //$responsible_person = !empty($fetch->respose_person) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->respose_person) : 'Not Available';
            $empIds = $fetch->created_by;
            $sqlEmp1 = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name,d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $empIds . "' UNION  SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $empIds . "'";
            $empRes1 = mysqli_query($con, $sqlEmp1);
            if ($empData1 = mysqli_fetch_object($empRes1)) {
                $created_by = $empData1->name . " (" . (!empty($empData1->dept_name) ? $empData1->dept_name : 'NA') . ", " . (!empty($empData1->desig) ? $empData1->desig : 'NA') . ", " . (!empty($empData1->employee_id) ? $empData1->employee_id : 'NA') . ")";
            } else {
                $created_by = "Not Available";
            }
            //$created_by = !empty($fetch->created_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->created_by) : 'Not Available';
            $dt = $fetch->created_at;
            $datefomat = getdateformat($con); //D-M-Y
            $req_dts = date($datefomat, strtotime($dt));
            $stat = $fetch->approval_status;
            $bnk_stat = $fetch->banking_status;
            $empid = $fetch->created_by;
            if ($stat == '0') {
                $status = 'Request Raised';
                $color = 'color: Orange';
            } elseif ($stat == '6') {
                $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                $color = 'color: red';
                $status = $status;
            } elseif ($stat != '1') {
                $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                $color = 'color: purple';
                $status = $status;
            } elseif ($stat == '1') {
                $status = 'Approved';
                $color = 'color: green';
            }

            // request approval
            $url = 'finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php';
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $empid);
            $stage_no = $fetch->current_aprvl_stage;
            $prjid = $fetch->from_project_id;
            $sprjid = $fetch->from_sub_project_id;
            $request_amount = $fetch->transfer_amt;
            $dtlstable = "internal_fund_aprvl_msg"; // history table name
            $dtlsrefidcol = "request_id"; // history table foreign key
            $getfield_id = "stat_msg_by"; // history table approval id store feild
            $dtlsstatuscol = "req_status"; // history table approval status
            $tblid = "id"; // primary key of main table
            $refid = $fetch->id;
            $stageColumnHistory = "reqaprvstg";
            $orgn_id = $fetch->from_org_id;
            if ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id);
            } else {
                $data = statuswithother($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
            }

            //---------rani 22-09-2026
            $approver_array=getApprover_delay($con, $dtlstable, $dtlsrefidcol, $dtlsstatuscol, $stageColumnHistory, $getfield_id, 'created_on', $refid);
            //---------rani 22-09-2026


            // end approval
            // bank approval
            if ($stat == '1') {
                if ($bnk_stat == '0') {
                    $bnk_status = 'Pending';
                    $bnk_color = 'color: Orange';
                } elseif ($bnk_stat == '6') {
                    $bnk_status = getstatus($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                    $bnk_color = 'color: red';
                } elseif ($bnk_stat != '1') {
                    $bnk_status = getstatus($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                    $bnk_color = 'color: purple';
                } elseif ($bnk_stat == '1') {
                    $bnk_status = 'Approved';
                    $bnk_color = 'color: green';
                }
                $bnk_url = 'finance/payment/inbnk_fund_transefer/banking_approval_list.php';
                $bnk_menuid = getMenuById($con, $bnk_url);
                $bnk_deptid = getdeptid($con, $empid);
                $bnk_stage_no = $fetch->banking_approval_stage;
                $bnk_dtlstable = "internal_fund_bnk_aprvl_msg"; // history table name
                $bnk_dtlsrefidcol = "request_id"; // history table foreign key
                $bnk_getfield_id = "stat_msg_by"; // history table approval id store feild
                $bnk_dtlsstatuscol = "req_status"; // history table approval status
                $bnk_stageColumnHistory = "reqaprvstg";
                if ($bnk_stat == 0 || $bnk_stat == 2) {
                    $bnk_data =  payliststatuswith($con, $bnk_menuid, $bnk_stage_no, $bnk_stat, $prjid, $sprjid, $bnk_deptid, $request_amount, $empid, $bnk_dtlstable, $bnk_dtlsrefidcol, $bnk_getfield_id, $bnk_dtlsstatuscol, $tblid, $refid, $bnk_stageColumnHistory, $orgn_id);
                } else {
                    $bnk_data = statuswithother($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, $bnk_stat, 'stat_msg_by');
                }
            } else {
                $bnk_status = '';
                $bnk_color = '';
                $bnk_data = '';
            }
            // end bank approval
            if ($fetch->payment_type == '1') {
                $output .= '<tr class="text-center" style="background-color: #00e5ff !important">';
            } else {
                $output .= '<tr class="text-center">';
            }
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td><b>' . $fetch->request_num . '</b></td>';
            $output .= '<td class="text-center wrap-text">' . $from_project . '</td>
                   <td class="text-center wrap-text">' . $from_subproject . '</td>
                   <td class="text-center">' . $from_organ_name . '</td>
                   <td class="text-center">' . $from_type . '</td>
                   <td class="text-center">' . $from_bnk . '</td>
                   <td class="text-center">' . $from_mainBnkNm . '</td>
                   <td class="text-center">' . $from_bnk_acc . '</td>
                   <td class="text-center">' . $from_acc_number . '</td>
                   <td class="text-center">' . $to_project . '</td>
                   <td class="text-center">' . $to_subproject . '</td>
                   <td class="text-center">' . $to_organ_name . '</td>
                   <td class="text-center">' . $to_type . '</td>
                   <td class="text-center">' . $to_bnk . '</td>
                   <td class="text-center">' . $to_mainBnkNm . '</td>
                   <td class="text-center">' . $to_bnk_acc . '</td>
                   <td class="text-center">' . $to_acc_number . '</td>
                   <td class="text-center"><b>' . $fetch->transfer_amt . '</b></td>
                   <td class="text-center">' . $responsible_person . '</td>
                   <td class="text-center">' . $created_by . '</td>
                   <td class="text-center">' . $req_dts . '</td>';
            $output .= '<td class="text-center"><span style="' . $color . ';font-weight:600;">' .
                $status;
            if (!empty($bnk_status) && !empty($bnk_color)) {
                $output .= '<br><span style="' . $bnk_color . ';font-weight:600;">Banking Approval ' . $bnk_status . '</span>';
            }

            $output .= '</span></td>';
            $output .= '<td class="text-center">' . $data . 
           (!empty($bnk_data) ? '<br><b>Banking Approval ' . $bnk_data : '') . 
           '</b></td>'. getApprover_delay_dynamic_td($approver_array, $maxStage) . ''; // rani addd 23-09-2026
            $output .= '<td style="vertical-align: middle; padding-left:5px; padding-right:0px">';
            $output .= '<div style="display:flex; gap:5px; align-items:center;">';

            if ($stat == 0 || $stat == 3) {
                $output .= '<a href="edit_form.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs">Edit</a>';
            }

            $output .= '<a href="view.php?id=' . $fetch->id . '" class="btn btn-primary btn-xs">View</a>';

            $output .= '</div>';
            $output .= '</td></tr>';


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