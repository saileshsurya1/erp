<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
    require_once(__DIR__ . '/manufacturing_debtor_calculation_ajax.php');

    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

    if ($action == 'list_dtls') {
        $limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
        if ($limit <= 0) {
            $limit = 10;
        }

        $page = 1;
        if (!empty($_POST['page'])) {
            if ((int)$_POST['page'] > 1) {
                $start = (((int)$_POST['page'] - 1) * $limit);
                $page = (int)$_POST['page'];
            } else {
                $start = 0;
            }
        } else if (isset($_SESSION['pgNum'])) {
            if ((int)$_POST['start'] == 0) {
                $start = 0;
            } else {
                $start = (($_SESSION['pgNum'] - 1) * $limit);
                $page = $_SESSION['pgNum'];
            }
        } else {
            $start = 0;
        }

        $response  = array();
        $_SESSION['maxRow'] = $limit;
        $_SESSION['pgNum']  = $page;

        $output    = '';
        $output1   = '';
        $wherecon  = '';
        $havingcon = '';
        $havingArr = [];

        $orgid     = isset($_POST['orgid']) ? $_POST['orgid'] : '';
        $prjId     = isset($_POST['prjId']) ? $_POST['prjId'] : '';
        $prj_type  = isset($_POST['prj_type']) ? $_POST['prj_type'] : '';
        $prj_val   = isset($_POST['prj_val']) ? $_POST['prj_val'] : '';
        $prj_crdit = isset($_POST['prj_crdit']) ? $_POST['prj_crdit'] : '';
        $from_dt   = isset($_POST['from_dt']) ? $_POST['from_dt'] : '';
        $to_dt     = isset($_POST['to_dt']) ? $_POST['to_dt'] : '';
        $searchall = isset($_POST['searchall']) ? trim($_POST['searchall']) : '';

        if ($orgid != '') {
            $wherecon .= " AND fob.`orgnsn`='$orgid' ";
        }
        if ($prjId != '') {
            $wherecon .= " AND fob.`prj_name`='$prjId' ";
        }
        if ($prj_type != '') {
            $wherecon .= " AND p.`ptype`='$prj_type' ";
        }
        if ($prj_val != '') {
            $havingArr[] = "opnbalamt = '$prj_val'";
        }
        if ($prj_crdit != '') {
            $havingArr[] = "total_credit = '$prj_crdit'";
        }

        if ($from_dt != '' && $to_dt != '') {
            $fdt = date('Y-m-d', strtotime($from_dt)) . ' 00:00:00';
            $tdt = date('Y-m-d', strtotime($to_dt)) . ' 23:59:59';
            $wherecon .= " AND fob.created_on BETWEEN '$fdt' AND '$tdt' ";
        } else if ($from_dt != '') {
            $fdt = date('Y-m-d', strtotime($from_dt)) . ' 00:00:00';
            $wherecon .= " AND fob.created_on >= '$fdt' ";
        } else if ($to_dt != '') {
            $tdt = date('Y-m-d', strtotime($to_dt)) . ' 23:59:59';
            $wherecon .= " AND fob.created_on <= '$tdt' ";
        }

        if ($searchall != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $searchall);
                if ($date !== false) {
                    $searchall1 = $date->format('Y-m-d');
                    $wherecon .= " AND (date(fob.created_on) = '" . $searchall1 . "') ";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                $clean_search = str_replace(',', '', $searchall);
                if (is_numeric($clean_search)) {
                    $havingArr[] = "(
                        opnbalamt = '$clean_search' OR
                        total_credit = '$clean_search' OR
                        total_debit = '$clean_search'
                    )";
                } else {
                    $wherecon .= " AND (
                        p.`pname` LIKE '%$searchall%' OR
                        fc.`companynm` LIKE '%$searchall%' OR
                        fgs.`subtypenm` LIKE '%$searchall%' OR
                        o.`organisation` LIKE '%$searchall%'
                    )";
                }
            }
        }

        if (!empty($havingArr)) {
            $havingcon = ' HAVING ' . implode(' AND ', $havingArr);
        }

        $col = isset($_POST['col']) ? $_POST['col'] : '';
        $ord = isset($_POST['ord']) ? $_POST['ord'] : 'desc';
        $allowedCols = ['o.organisation', 'p.pname', 'fc.companynm', 'fgs.subtypenm'];
        if ($col != '' && in_array($col, $allowedCols, true)) {
            $order_by = ' ORDER BY ' . $col . ' ' . ($ord === 'asc' ? 'asc' : 'desc');
        } else {
            $order_by = ' ORDER BY fc.`id` DESC';
        }

        $test = "SELECT 
                    fc.id AS fob_id,
                    fc.id AS customer_id,
                    COALESCE(o.organisation, '') AS organisation,
                    COALESCE(p.pname, '') AS prj_nm,
                    COALESCE(fc.companynm, '') AS customer_nm,
                    COALESCE(fgs.subtypenm, '') AS ptype,
                    COALESCE(fob.opnbalamt, 0) AS opnbalamt,
                    fob.created_on,
                    COALESCE(SUM(CASE WHEN aed.dc_typ = '1' THEN aed.dbt ELSE 0 END), 0) AS total_debit,
                    COALESCE(SUM(CASE WHEN aed.dc_typ = '2' THEN aed.crdt ELSE 0 END), 0) AS total_credit
                FROM fin_customers fc
                INNER JOIN fin_opening_balance fob ON fob.seltypname = fc.id AND fob.status = '1'
                LEFT JOIN prj_organisation o ON o.id = fob.orgnsn
                LEFT JOIN prj_project p ON p.id = fob.prj_name
                LEFT JOIN fin_grouping_subtype fgs ON fgs.id = fc.group_subtype
                LEFT JOIN adjustment_entry_details aed ON aed.nm = CONCAT(fob.id, '') AND aed.status = 1
                WHERE fc.cust_status = '1' AND fc.group_subtype = 11
                $wherecon
                GROUP BY fc.id, fc.companynm, fc.group_subtype, fgs.subtypenm, o.organisation, p.pname, fob.opnbalamt, fob.opnbal_date, fob.created_on
                $havingcon
                $order_by";

        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1 = mysqli_query($con, $test);
        $total_data = $result1 ? mysqli_num_rows($result1) : 0;
        $result = mysqli_query($con, $filter_query);

        if ($total_data > 0 && $result) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($result)) {
                $fob_id      = $fetch->fob_id;
                $customer_id = $fetch->customer_id;
                $orgNm       = $fetch->organisation;
                $prj_nm      = $fetch->prj_nm;
                $customer_nm = $fetch->customer_nm;
                $ptype       = $fetch->ptype;
                $customer_nm_attr = htmlspecialchars($customer_nm, ENT_QUOTES);

                $output .= '
                    <tr class="export-project-row" data-project-id="' . $fob_id . '" data-customer-id="' . $customer_id . '" data-customer-name="' . $customer_nm_attr . '">
                        <td>'.$i.'</td>
                        <td>'.$orgNm.'</td>
                        <td>'.$prj_nm.'</td>
                        <td>'.$customer_nm.'</td>
                        <td><b style="color:brown">'.$ptype.'</b></td>
                        <td class="text-center debtor-credit-limit-cell"><i class="fa fa-spinner fa-spin text-muted"></i></td>
                        <td class="text-center debit-credit-balance-cell"><i class="fa fa-spinner fa-spin text-muted"></i></td>
                        <td class="text-center inprocess-amount-cell"><i class="fa fa-spinner fa-spin text-muted"></i></td>
                        <td class="text-center customer-balance-cell"><i class="fa fa-spinner fa-spin text-muted"></i></td>
                        <td class="text-center"><button class="btn btn-success btn-sm" onclick="openDebtorLedger(\'' . $customer_id . '\')"><i class="fa fa-eye"></i> View</button></td>
                    </tr>';
                $i++;
            }
        } else {
            $output .= '<tr><td colspan="10" style="color:red;"><center>Record Not Found</center></td></tr>';
        }

        $end = $limit * $page;
        $string = 'Showing ' . $start . ' to ' . $end . ' of ' . $total_data . ' entries';

        $output1 .= '
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
            <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                <div class="pagination-container">
                    <nav>
                        <ul class="pagination">';

        $total_links = $limit > 0 ? ceil($total_data / $limit) : 0;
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
                      <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
                    </li>';

                $previous_id = $page_array[$count] - 1;
                if ($previous_id > 0) {
                    $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                } else {
                    $previous_link = '
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Previous</a>
                        </li>';
                }

                $next_id = $page_array[$count] + 1;
                if ($next_id >= $total_links) {
                    $next_link = '
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Next</a>
                        </li>';
                } else {
                    $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                }
            } else {
                if ($page_array[$count] == '...') {
                    $page_link .= '
                    <li class="page-item disabled">
                        <a class="page-link" href="#">...</a>
                    </li>';
                } else {
                    $page_link .= '
                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>';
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

        $response['tbl'] = $output;
        $response['pgHtml'] = $output1;
        echo json_encode($response);
        exit();
    }
?>