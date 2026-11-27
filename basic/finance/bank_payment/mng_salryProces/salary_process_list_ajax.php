<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
//echo mysqli_error($con);
global $con;
$action = $_REQUEST['action'];

if ($action == "list_dtls") {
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

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $output       = "";
    $output1      = "";
    $wherecon     = "";
    $wherecon1    = "";

    $currMonth    = $_POST['currMonth'];
    $orgId        = $_POST['orgId'];
    // $loctonId     = $_POST['loctonId'];
    // $dptId        = $_POST['dptId'];
    $reqId        = $_POST['reqId'];
    $searchall    = trim($_POST['searchall']);

    //--Organisation
    if ($orgId != "") {
        $wherecon  .= "AND p.org_nm='$orgId' ";
    }

    // -- Filter based on Request ID/Number
    if ($reqId != '') {
        $wherecon .= "AND r.req_id='$reqId' ";
    }

    //-- Department name
    // if ($dptId != "") {
    //     $wherecon  .= "AND p.`dept_id`='$dptId' ";
    // }

    //- for all search
    // if ($searchall != '') {
    //     $wherecon .= " AND (
    //                 o.organisation LIKE '%$searchall%' OR 
    //                 l.lname LIKE '%$searchall%' OR
    //                 d.dept_name LIKE '%$searchall%' OR 
    //                 p.total_epf LIKE '%$searchall%' OR 
    //                 p.total_gross LIKE '%$searchall%' OR 
    //                 p.total_net LIKE '%$searchall%'
    //             )";
    // }

    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY p.`id` desc";
    } else {
        if ($col == 'createdDate') {
            $order_by = "ORDER BY p.created_on " . $ord;
        } else if ($col == 'o.organisation') {
            $order_by = "ORDER BY o.organisation " . $ord;
        }
        // elseif ($col == 'grass_salary') {
        //     $order_by = "ORDER BY CAST(x.total_gross AS UNSIGNED) $ord";
        // } elseif ($col == 'epf') {
        //     $order_by = "ORDER BY CAST(x.total_epf AS UNSIGNED) $ord";
        // } elseif ($col == 'netqty') {
        //     $order_by = "ORDER BY CAST(x.total_net AS UNSIGNED) $ord";
        // } 
        else {
            $order_by = " ORDER BY " . $col . ' ' . $ord;
        }
    }

    //$test = "SELECT x.* FROM  `hr_employee_salary_processing` x WHERE  x.`f_appr` = '3' AND x.`month`= '".$currMonth."' AND x.`status` = '1'";


    // $test = "SELECT x.*, o.`organisation`,l.`lname`,d.`dept_name`,(SELECT COUNT(id) FROM `hr_employee_salary_report` r WHERE r.`unique_id` = x.`id`) AS numemp,(x.`total_esi_emye` + x.`total_esi_empr`) AS total_esi_sum FROM  `hr_employee_salary_processing` x 
    //     LEFT JOIN `prj_organisation` o ON x.`org_nm`=o.`id`
    //     LEFT JOIN `hr_location` l ON x.`loc_id`=l.`id` 
    //     LEFT JOIN `hr_department` d ON x.`dept_id`=d.`id` WHERE  x.`f_appr` = '3' AND x.`status` = '1' AND x.`month`= '" . $currMonth . "' $wherecon $order_by";

    // $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
    // $result1 = mysqli_query($con, $test);
    // $total_data = mysqli_num_rows($result1);
    // $result = mysqli_query($con, $filter_query);
    // if ($total_data > 0) {
    //     $i = $start + 1;
    //     while ($fetch = mysqli_fetch_object($result)) {
    //         $main_id         = $fetch->id;
    //         $month           = explode("-", $fetch->month);
    //         $month_year      = $month[0];
    //         $mnth_Nm         = date('F', mktime(0, 0, 0, $month[1], 10));
    //         $orgNm           = $fetch->organisation;
    //         $lname           = $fetch->lname;
    //         $dept_name       = $fetch->dept_name;
    //         $numemp          = $fetch->numemp;
    //         $total_gross     = $fetch->total_gross;
    //         $total_epf       = $fetch->total_epf;
    //         $total_esi_sum   = $fetch->total_esi_sum;
    //         $total_net       = $fetch->total_net;
    //         $created_on      = ($fetch->created_on != '') ? date('d-m-Y', strtotime($fetch->created_on)) : '';

    //         //---Get all amount 
    //         $ftchamt   = mysqli_query($con, "SELECT SUM(`meta_value`) AS meta_value FROM `hr_employee_total_deduction` WHERE `req_id`='$main_id'");
    //         $ftchamtrs = mysqli_fetch_object($ftchamt);
    //         $deduction = $ftchamtrs->meta_value + $fetch->total_s_adv + $fetch->total_l_adv + $fetch->total_ast_fin;

    //         $view_html = '<a href="viewempsalarynt.php?id=' . $main_id . ' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

    //         $output .= '
    //                 <tr>';
    //         $output .= '<td>' . $i . '</td>';
    //         $output .= '<td>' . $created_on . '</td>';
    //         $output .= '<td>' . $month_year . '</td>';
    //         $output .= '<td>' . $mnth_Nm . '</td>';
    //         $output .= '<td>' . $orgNm . '</td>';
    //         $output .= '<td>' . $lname . '</td>';
    //         $output .= '<td>' . $dept_name . '</td>';
    //         $output .= '<td>' . $numemp . '</td>';
    //         $output .= '<td>' . $total_gross . '</td>';
    //         $output .= '<td>' . $total_epf . '</td>';
    //         $output .= '<td>' . $total_esi_sum . '</td>';
    //         $output .= '<td &#8377;>' . $deduction . '</td>';
    //         $output .= '<td>' . $total_net . '</td>';
    //         $output .= '<td>' . $view_html . '</td>';
    //         $output .= '</tr>';
    //         $i++;
    //     }
    // } else {
    //     $output .= '<tr><td colspan="15" style="color:red;"><center>Record Not Found</center></td></tr>';
    // }

    function getDtlsss($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
    {
        $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
        while ($fetchs = mysqli_fetch_object($sqlqry)) {
            $returnfld = $fetchs->$scrchfld;
        }
        return $returnfld;
    }

    $hrSalaryReport = "SELECT r.*, o.id AS org_id, o.organisation, p.created_on,p.month
FROM hr_employee_salary_report r
JOIN hr_employee_salary_processing p ON r.unique_id = p.id LEFT JOIN prj_organisation o ON p.org_nm=o.id
WHERE p.month = '$currMonth' AND p.status = '1' AND p.payment_status = '0' AND p.f_appr = '3' $wherecon $order_by";

    $filter_query = $hrSalaryReport . ' LIMIT ' . $start . ', ' . $limit;

    $queryResult = mysqli_query($con, $hrSalaryReport);
    // Get the total number of rows returned
    $total_data = $queryResult ? mysqli_num_rows($queryResult) : 0;
    $result = mysqli_query($con, $filter_query);

    // echo json_encode($total_data);
    // exit;

    $reports = [];
    $sl = 1;
    // Initialize output strings to prevent undefined variable warnings
    $output = '';
    $output1 = '';
    // Add && $result to ensure the paginated query also succeeded
    if ($total_data > 0 && $result) {

        $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");

        $subtypeids = [];
        // SAFETY CHECK: Only fetch if the query succeeded
        if ($subtypedetails) {
            while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
                $subtypeids[] = $fetchddd->id;
            }
        }

        while ($row = mysqli_fetch_object($result)) {
            // 1. Set default values FIRST so they always exist
            $accountNumber = 'N/A';
            $bankName = 'N/A';
            $bankBranch = 'N/A';
            $ifscCode = 'N/A';
            $accountType = 'N/A';
            $beneCode = 'N/A';
            $fin_grouping_subtype = 'N/A';
            $created_on      = ($row->created_on != '') ? date('d-m-Y', strtotime($row->created_on)) : '';

            // 2. Process beneficiary details safely
            if ($row->arrear_day == '0.00') {
                // Only proceed if we actually found subtype IDs
                if (!empty($subtypeids)) {
                    $subtypes = implode(',', $subtypeids);
                    $sql = "SELECT account_no,beneficiary_nm,banknm,branchnam,accunt_type,domtic_ifsc,subtype,benecode,subtype FROM fin_beneficiary_accuntdtls WHERE subtype IN ($subtypes) AND beneficiary_nm = '$row->emp_id' AND primry_ac_stus = '1' AND apvl_status = '1'";

                    // FIX 1: Changed $conn to $con
                    $beneficiarydetails = mysqli_query($con, $sql);

                    // FIX 2: Only fetch if the query was successful
                    if ($beneficiarydetails) {
                        $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);

                        $accountNumber = !empty($beneficiarydtls) ? $beneficiarydtls->account_no : 'N/A';
                        $bankName = !empty($beneficiarydtls) ? $beneficiarydtls->banknm : 'N/A';
                        $bankBranch = !empty($beneficiarydtls) ? $beneficiarydtls->branchnam : 'N/A';
                        $accountType = !empty($beneficiarydtls) ? $beneficiarydtls->accunt_type : 'N/A';
                        $beneCode = !empty($beneficiarydtls) ? $beneficiarydtls->benecode : 'N/A';

                        if ($accountType == 'Domestic') {
                            $ifscCode = !empty($beneficiarydtls) ? $beneficiarydtls->domtic_ifsc : 'N/A';
                        } else if ($accountType == 'International') {
                            $ifscCode = !empty($beneficiarydtls) ? $beneficiarydtls->swift_code : 'N/A';
                        }

                        // Assuming your getDtlsss function is globally defined and works safely
                        $fin_grouping_subtype = !empty($beneficiarydtls) ? getDtlsss($con, 'subtypenm', 'fin_grouping_subtype', 'id', $beneficiarydtls->subtype) : 'N/A';
                    }
                }
            }

            // 3. Process Employee Name safely
            $empName = isset($row->emp_id) ? getDtlsss($con, 'fullname', 'mstr_emp', 'id', $row->emp_id) : 'N/A';

            // 4. Process Department Name safely
            $depName = !empty($row->department_id) ? getDtlsss($con, 'dept_name', 'hr_department', 'id', $row->department_id) : 'N/A';


            $month           = explode("-", $row->month);
            $month_year      = $month[0];
            $mnth_Nm         = date('F', mktime(0, 0, 0, $month[1], 10));
            // 5. Attach all variables to the row object
            $row->year = $month_year;
            $row->month = $mnth_Nm;
            $row->created_on = $created_on;
            $row->emp_name = $empName;
            $row->department_name = $depName;
            $row->account_no = $accountNumber;
            $row->bank_name = $bankName;
            $row->bank_branch = $bankBranch;
            $row->ifsc_code = $ifscCode;
            $row->account_type = $accountType;
            $row->benecode = $beneCode;
            $row->fin_grouping_subtype = $fin_grouping_subtype;
            // $row->bdeta = $beneficiarydtls;

            // 6. Push to final array
            $reports[] = $row;
        }
    }

    if (!empty($reports)) {
        $sl = 1;
        foreach ($reports as $report) {
            $empId =  $report->employ_id ? $report->employ_id : 'N/A';
            $organisationName = $report->organisation ? $report->organisation : 'N/A';
            $orgaId = $report->org_id ? $report->org_id : 0;

            $cheboxInput = '<input type="checkbox" class="record_checkbox" name="selected_records[]" value="' . $report->id . '"
            data-org_id="' . $orgaId . '">';

            $output .= '<tr>';
            $output .= '<td>' . $cheboxInput . '</td>';
            $output .= '<td>' . $sl . '</td>';
            $output .= '<td>' . $report->created_on . '</td>';
            $output .= '<td>' . $report->year . '</td>';
            $output .= '<td>' . $report->month . '</td>';
            $output .= '<td>' . $organisationName . '</td>';
            $output .= '<td>' . $report->req_id . '</td>';
            $output .= '<td>' . $report->emp_name . '</td>';
            $output .= '<td>' . $empId . '</td>';
            $output .= '<td>' . $report->department_name . '</td>';
            $output .= '<td>' . $report->ctc . '</td>';
            $output .= '<td>' . $report->pay_days . '</td>';
            $output .= '<td>' . $report->ctc_pay . '</td>';
            $output .= '<td>' . $report->net . '</td>';
            $output .= '<td>' . $report->fooding_pay . '</td>';
            $output .= '<td>' . $report->net_pay . '</td>';
            $output .= '<td>' . $report->account_no . '</td>';
            $output .= '<td>' . $report->bank_branch . '</td>';
            $output .= '<td>' . $report->ifsc_code . '</td>';
            $output .= '<td>' . $report->fin_grouping_subtype . '</td>';
            $output .= '<td>' . $report->benecode . '</td>';
            // $output .= '<td></td>';
            $output .= '</tr>';

            $sl++;
        }
    } else {
        $output .= '<tr>';
        $output .= '<td colspan="21" class="text-center">-- No Record Found --</td>';
        $output .= '</tr>';
    }

    // FIX 2: Safely calculate the "Showing X to Y" string
    if ($total_data > 0) {
        $end = min(($start + $limit), $total_data);
        $display_start = $start + 1; // e.g. "Showing 1 to 10" instead of "0 to 10"
    } else {
        $end = 0;
        $display_start = 0;
    }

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

    //echo $total_links;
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
            $page_link .= '<li class="page-item active">';
            $page_link .= '<a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>';
            $page_link .= '</li>';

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
                                        </li>';
            } else {
                $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
        } else {
            if ($page_array[$count] == '...') {
                $page_link .= '
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">...</a>
                                    </li>';
            } else {
                $page_link .= '
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
        }
    }

    $output1 .= $previous_link . $page_link . $next_link;
    $output1 .= '
                        </ul>
                    </nav>
                </div>
            </div>
        </div>';

    //$response["tbl"] = $d;
    //$response["tbl"] = $query ;
    $response["recordCount"] = $total_data;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
