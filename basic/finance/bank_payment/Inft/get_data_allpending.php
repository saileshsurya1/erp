<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('payfunction.php');
global $con;

if (session_id() == "") {
    session_start();
}
try {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
    $page = 1;

    if (isset($_POST['page']) && $_POST['page'] > 1) {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
    } else if (isset($_SESSION['pgNum']) && isset($_POST['start']) && $_POST['start'] != 0) {
        $start = (($_SESSION['pgNum'] - 1) * $limit);
        $page = $_SESSION['pgNum'];
    } else {
        $start = 0;
    }

    // Sanitize String Values
    function clean($conn, $value)
    {
        return mysqli_escape_string($conn, $value);
    }

    $response = array();

    // Security: Escape POST variables to prevent SQL injection
    $org_name = isset($_POST['org_name']) ? clean($con, $_POST['org_name']) : '';
    $prj_project = isset($_POST['prj_project']) ? clean($con, $_POST['prj_project']) : '';
    $sub_project = isset($_POST['sub_project']) ? clean($con, $_POST['sub_project']) : '';
    $req_no = isset($_POST['req_no']) ? clean($con, $_POST['req_no']) : '';
    $pageName = isset($_POST['pageName']) ? $_POST['pageName'] : '';

    if ($pageName == '') {
        $pageName = isset($_SESSION['pageName']) ? $_SESSION['pageName'] : '';
    } else {
        $_SESSION['pageName'] = $pageName;
    }

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    // --------------- Main Query ------------------
    $query = "SELECT x.id,x.request_num,x.transfer_amt,x.respose_person,x.payment_type,x.created_by,x.created_at,x.status,x.approval_status,x.current_aprvl_stage,x.banking_status,x.banking_approval_stage,fromd.prjId AS from_project_id,fromd.subprjId AS from_sub_project_id,fromd.org_id AS from_org_id,fromd.bank_id AS from_bank_id,fromd.bank_name_id AS from_bank_name_id,fromd.acc_name_id AS from_acc_name_id,fromd.acc_number  AS from_acc_number,fromd.account_type AS fromaccount_type,fromd.avail_bal AS from_avail_bal,tod.prjId AS to_project_id,tod.subprjId AS to_sub_project_id,tod.org_id AS to_org_id,tod.bank_id AS to_bank_id,tod.bank_name_id  AS to_bank_name_id,tod.acc_name_id  AS to_acc_name_id,tod.acc_number AS to_acc_number,tod.account_type AS toaccount_type,tod.avail_bal AS to_avail_bal FROM internal_fund_transfer x LEFT JOIN internal_fund_transfer_details fromd ON fromd.parent_id = x.id AND fromd.type = 'FROM' LEFT JOIN internal_fund_transfer_details tod ON tod.parent_id = x.id AND tod.type = 'TO' WHERE x.status = '1' AND x.approval_status = '1' AND x.payment_status = 0 AND x.banking_status = 0";

    // Organization filter
    if ($org_name != '') {
        $query .= " AND (fromd.org_id = '"  . $org_name . "' OR tod.org_id = '" . $org_name . "')";
    }
    // Project filter
    if ($prj_project != '') {
        $query .= " AND (fromd.prjId = '" . $prj_project . "' OR tod.prjId = '" . $prj_project . "')";
    }
    // Subproject filter
    if ($sub_project != '') {
        $query .= " AND (fromd.subprjId = '" . $sub_project . "' OR tod.subprjId = '" . $sub_project . "')";
    }
    // Request No filter
    if ($req_no != '') {
        $query .= " AND x.id = '" . $req_no . "'";
    }

    $ascsortfield = isset($_POST['ascsortfield']) ? $_POST['ascsortfield'] : '';
    $descsortfield = isset($_POST['descsortfield']) ? $_POST['descsortfield'] : '';

    // 1. Map the frontend HTML IDs to the actual SQL columns/aliases
    $sort_mapping = [
        'req_no'         => 'x.request_num',
        'from_prj'       => 'from_project_id',
        'from_sbprj'     => 'from_sub_project_id',
        'from_org'       => 'from_org_id',
        'from_type'      => 'fromaccount_type',
        'from_bnk'       => 'from_bank_name_id',
        'from_mainbnk'   => 'from_bank_id',
        'from_bnk_acc'   => 'from_acc_name_id',
        'from_bnk_accno' => 'from_acc_number',
        'to_prj'         => 'to_project_id',
        'to_sbprj'       => 'to_sub_project_id',
        'to_org'         => 'to_org_id',
        'to_type'        => 'toaccount_type',
        'to_bnk'         => 'to_bank_name_id',
        'to_mainbnk'     => 'to_bank_id',
        'to_bnk_acc'     => 'to_acc_name_id',
        'to_bnk_accno'   => 'to_acc_number',
        'trnsf_amt'      => 'x.transfer_amt',
        'res_prsn'       => 'x.respose_person',
        'created_by'     => 'x.created_by',
        'date'           => 'x.created_at'
    ];

    // 2. Safely apply the sort ONLY if it exists in the mapping array
    if ($ascsortfield && array_key_exists($ascsortfield, $sort_mapping)) {
        $sortby = " ORDER BY " . $sort_mapping[$ascsortfield] . " ASC";
    } else if ($descsortfield && array_key_exists($descsortfield, $sort_mapping)) {
        $sortby = " ORDER BY " . $sort_mapping[$descsortfield] . " DESC";
    } else {
        $sortby = " ORDER BY x.id DESC"; // Default fallback
    }

    // Changed += to .=
    $query .= $sortby;

    $filter_query = $query . ' LIMIT ' . $start . ', ' . $limit;

    $statement = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($statement);

    $statement = mysqli_query($con, $filter_query);
    $total_filter_data = mysqli_num_rows($statement);

    $output = "";
    $output1 = "";
    $page_array = [];

    if ($pageName == "iftreq") {
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {

                $from_acc_name_id = $fetch->from_acc_name_id;
                $to_acc_name_id  = $fetch->to_acc_name_id;
                $from_acc_number = !empty($fetch->from_acc_number) ? $fetch->from_acc_number : 'Not Available';
                $to_acc_number   = !empty($fetch->to_acc_number) ? $fetch->to_acc_number : 'Not Available';

                $from_project = !empty($fetch->from_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->from_project_id) : 'Not Available';
                $to_project = !empty($fetch->to_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->to_project_id) : 'Not Available';
                $from_subproject = !empty($fetch->from_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->from_sub_project_id) : 'Not Available';
                $to_subproject = !empty($fetch->to_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->to_sub_project_id) : 'Not Available';
                $from_organ_name = !empty($fetch->from_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->from_org_id) : 'Not Available';
                $to_organ_name = !empty($fetch->to_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->to_org_id) : 'Not Available';

                // Set defaults initially to eliminate redundant 'else' blocks
                $defaultType = '<span style="color:red;">Not Available</span>';

                $accountTypes = [
                    '1' => '<span style="color:blue;">Bank</span>',
                    '2' => '<span style="color:blue;">Working Capital</span>',
                ];

                $from_type      = $accountTypes[$fetch->fromaccount_type] ?? $defaultType;
                $to_type        = $accountTypes[$fetch->toaccount_type]   ?? $defaultType;

                $from_bnk       = $from_mainBnkNm = $from_bnk_acc = $defaultType;
                $to_bnk         = $to_mainBnkNm   = $to_bnk_acc   = $defaultType;

                // ==========================================
                // 1. FROM ACCOUNT DETAILS
                // ==========================================
                if ($fetch->fromaccount_type == '1') {

                    $from_bnk       = !empty($fetch->from_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->from_bank_name_id) : 'Not Available';
                    $from_bnk_acc   = !empty($from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $from_acc_name_id) : 'Not Available';

                    $main_banknm_q = mysqli_query($con, "SELECT bankname FROM fin_bankname WHERE `status`='1' AND id = '$fetch->from_bank_id' LIMIT 1");
                    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                        $from_mainBnkNm = mysqli_fetch_object($main_banknm_q)->bankname;
                    } else {
                        $from_mainBnkNm = "Not Available";
                    }
                } else if ($fetch->fromaccount_type == '2') {

                    $sql_wc = mysqli_query($con, "SELECT x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '$fetch->from_bank_name_id' LIMIT 1");
                    if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
                        $from_bnk = mysqli_fetch_object($sql_wc)->bnkname;
                    } else {
                        $from_bnk = 'Not Available';
                    }

                    $main_banknm_q = mysqli_query($con, "SELECT alies_name FROM fin_work_capital WHERE scndstg_apv='1' AND id ='$fetch->from_bank_id' LIMIT 1");
                    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                        $from_mainBnkNm = mysqli_fetch_object($main_banknm_q)->alies_name;
                    } else {
                        $from_mainBnkNm = "Not Available";
                    }

                    $acno_sql = mysqli_query($con, "SELECT alies_name FROM fin_work_capital WHERE scndstg_apv='1' AND id ='$from_acc_name_id' LIMIT 1");
                    if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
                        $from_bnk_acc = mysqli_fetch_object($acno_sql)->alies_name;
                    } else {
                        $from_bnk_acc = "Not Available";
                    }
                }

                // ==========================================
                // 2. TO ACCOUNT DETAILS
                // ==========================================
                if ($fetch->toaccount_type == '1') {

                    $to_bnk     = !empty($fetch->to_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->to_bank_name_id) : 'Not Available';
                    $to_bnk_acc = !empty($to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $to_acc_name_id) : 'Not Available';

                    $main_banknm_q = mysqli_query($con, "SELECT bankname FROM fin_bankname WHERE `status`='1' AND id = '$fetch->to_bank_id' LIMIT 1");
                    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                        $to_mainBnkNm = mysqli_fetch_object($main_banknm_q)->bankname;
                    } else {
                        $to_mainBnkNm = "Not Available";
                    }
                } else if ($fetch->toaccount_type == '2') {

                    $sql_wc = mysqli_query($con, "SELECT x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '$fetch->to_bank_name_id' LIMIT 1");
                    if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
                        $to_bnk = mysqli_fetch_object($sql_wc)->bnkname;
                    } else {
                        $to_bnk = 'Not Available';
                    }

                    $main_banknm_q = mysqli_query($con, "SELECT alies_name FROM fin_work_capital WHERE scndstg_apv='1' AND id ='$fetch->to_bank_id' LIMIT 1");
                    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                        $to_mainBnkNm = mysqli_fetch_object($main_banknm_q)->alies_name;
                    } else {
                        $to_mainBnkNm = "Not Available";
                    }

                    $acno_sql = mysqli_query($con, "SELECT alies_name FROM fin_work_capital WHERE scndstg_apv='1' AND id ='$to_acc_name_id' LIMIT 1");
                    if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
                        $to_bnk_acc = mysqli_fetch_object($acno_sql)->alies_name;
                    } else {
                        $to_bnk_acc = "Not Available";
                    }
                }

                //////////////
                $empId = $fetch->respose_person ?? $defaultType;
                $sqlEmp = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name,d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $empId . "' UNION  SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $empId . "'";
                $empRes = mysqli_query($con, $sqlEmp);
                if ($empData = mysqli_fetch_object($empRes)) {
                    $responsible_person = $empData->name . " (" . (!empty($empData->dept_name) ? $empData->dept_name : 'NA') . ", " . (!empty($empData->desig) ? $empData->desig : 'NA') . ", " . (!empty($empData->employee_id) ? $empData->employee_id : 'NA') . ")";
                } else {
                    $responsible_person = "Not Available";
                }

                $empIds = $fetch->created_by;
                $sqlEmp1 = "SELECT x.id AS empID, x.position AS desig, y.fullname AS name,d.dept_name, x.employee_id, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.id = '" . $empIds . "' UNION  SELECT x.id AS empID,x.position AS desig, x.emp_name AS name,d.dept_name,x.employee_id,y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '" . $empIds . "'";
                $empRes1 = mysqli_query($con, $sqlEmp1);
                if ($empData1 = mysqli_fetch_object($empRes1)) {
                    $created_by = $empData1->name . " (" . (!empty($empData1->dept_name) ? $empData1->dept_name : 'NA') . ", " . (!empty($empData1->desig) ? $empData1->desig : 'NA') . ", " . (!empty($empData1->employee_id) ? $empData1->employee_id : 'NA') . ")";
                } else {
                    $created_by = "Not Available";
                }

                $dt = $fetch->created_at;
                $datefomat = getdateformat($con); //D-M-Y
                $req_dts = date($datefomat, strtotime($dt));
                $stat = $fetch->approval_status;
                $bnk_stat = $fetch->banking_status;
                $empid = $fetch->created_by;

                if ($fetch->payment_type == '1') {
                    $output .= '<tr class="text-center" style="background-color: #00e5ff !important">';
                } else {
                    $output .= '<tr class="text-center">';
                }
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td><b>' . $fetch->request_num . '</b></td>';
                $output .= '<td class="text-center wrap-text">' . $from_project . '</td>';
                $output .= '<td class="text-center wrap-text">' . $from_subproject . '</td>';
                $output .= '<td class="text-center">' . $from_organ_name . '</td>';
                $output .= '<td class="text-center">' . $from_type . '</td>';
                $output .= '<td class="text-center">' . $from_bnk . '</td>';
                $output .= '<td class="text-center">' . $from_mainBnkNm . '</td>';
                $output .= '<td class="text-center">' . $from_bnk_acc . '</td>';
                $output .= '<td class="text-center">' . $from_acc_number . '</td>';
                $output .= '<td class="text-center">' . $to_project . '</td>';
                $output .= '<td class="text-center">' . $to_subproject . '</td>';
                $output .= '<td class="text-center">' . $to_organ_name . '</td>';
                $output .= '<td class="text-center">' . $to_type . '</td>';
                $output .= '<td class="text-center">' . $to_bnk . '</td>';
                $output .= '<td class="text-center">' . $to_mainBnkNm . '</td>';
                $output .= '<td class="text-center">' . $to_bnk_acc . '</td>';
                $output .= '<td class="text-center">' . $to_acc_number . '</td>';
                $output .= '<td class="text-center"><b>' . $fetch->transfer_amt . '</b></td>';
                $output .= '<td class="text-center">' . $responsible_person . '</td>';
                $output .= '<td class="text-center">' . $created_by . '</td>';
                $output .= '<td class="text-center">' . $req_dts . '</td>';
                $output .= '<td nowrap style="vertical-align: middle;">';
                $output .= '<a class="btn btn-primary mr-1" data-toggle="modal" data-target="#payment_request_details" onclick="paymentDetailsfunction(\'' . $fetch->id . '\',\'IFT\',\'online\',\'\',\'' . $fetch->request_num . '\')" style="cursor:pointer; font-size:12px">Pay Now</a>';
                $output .= '</td></tr>';
                $i++;
            }
        }
    }

    // FIXED: Properly calculating end for pagination message
    $end = $start + $limit;
    if ($end > $total_data) {
        $end = $total_data;
    }
    if ($total_data == 0) {
        $start = 0;
        $end = 0;
    } else {
        $start = $start + 1; // Show "Showing 1 to 10" instead of "Showing 0 to 10"
    }

    $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

    // FIXED: Mangled Pagination logic fully restored
    $total_links = ceil($total_data / $limit);
    $sr_flink = '';
    $sa_llink = '';
    $previous_link = '';
    $next_link = '';
    $page_link = '';
    $range = 2; // Number of pages to show before and after the current page

    if ($total_links > ($range * 2 + 1)) {
        if ($page <= $range + 1) {
            for ($count = 1; $count <= ($range * 2 + 1); $count++) {
                $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
        } else {
            $end_limit = $total_links - $range;
            if ($page >= $end_limit) {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $total_links - ($range * 2); $count <= $total_links; $count++) {
                    $page_array[] = $count;
                }
            } else {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $page - $range; $count <= $page + $range; $count++) {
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
            $page_link .= '<li class="page-item active">';
            $page_link .= '<a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
            </li>';

            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                $sr_flink = '<li class="page-item "><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1, \'' . $pageName . '\')">First</a></li>';
                $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ' , \'' . $pageName . '\')">Previous</a></li>';
            } else {
                $sr_flink = '<li class="page-item active"> <a class="page-link" href="#">First</a></li>';
                $previous_link = '<li class="page-item disabled" ><a class="page-link" href="#">Previous</a></li>';
            }
            $next_id = $page_array[$count] + 1;

            if ($next_id > $total_links) {
                $next_link = '<li class="page-item disabled"><a class="page-link" href="">Next</a></li>';
                $sa_llink = '<li class="page-item active"><a class="page-link" href="">Last</a></li>';
            } else {
                $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $total_links . '" onClick="navPage(' . $total_links . ' , \'' . $pageName . '\')">Last</a></li>';
                $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ', \'' . $pageName . '\')">Next</a></li>';
            }
        } else {
            if ($page_array[$count] == '...') {
                $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            } else {
                $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ', \'' . $pageName . '\')">' . $page_array[$count] . '</a></li>';
            }
        }
    }

    $output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
    $output1 .= '</ul>
        </nav>
    </div>
    </div>';

    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    $response["pagneNum"] = $pageName;

    echo json_encode($response);
} catch (\Throwable $th) {
    echo json_encode(['error' => $th->getMessage()]);
}
