<?php
    require_once('../../../config.php');
    require_once('../../../auth.php');
    include_once('../../../approvalmatrixfunction.php');
    include_once('other_function.php');
    // error_reporting(E_ALL & ~E_WARNING);
    // ini_set('display_errors', 1);
?>
<?php
    if (session_id() == "") {
        session_start();
    }
    $sessionid = $_SESSION['ERP_SESS_ID'];

    if (isset($_POST['action']) && $_POST['action'] === 'get_payment_to') {
        $dd_head = isset($_POST['dd_head']) ? mysqli_real_escape_string($con, $_POST['dd_head']) : '';
        $options = [];
        if ($dd_head !== '') {
            $rs = mysqli_query($con, "SELECT DISTINCT beneficiary_name FROM fin_payment_request_dd WHERE dd_head = '$dd_head' AND beneficiary_name IS NOT NULL AND beneficiary_name <> '' ORDER BY beneficiary_name ASC");
            if ($rs) {
                $seen = [];
                while ($r = mysqli_fetch_object($rs)) {
                    $val = $r->beneficiary_name;
                    if (isset($seen[$val])) { continue; }
                    $seen[$val] = true;
                    // Map to human-readable name based on head config
                    if (function_exists('getpartynmFromotherhead')) {
                        $label = getpartynmFromotherhead($con, $dd_head, $val);
                        if ($label === '' || $label === null) { $label = $val; }
                    } else {
                        $label = $val;
                    }
                    $options[] = ['value' => $val, 'label' => $label];
                }
            }
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['options' => $options]);
        exit;
    }

    $limit = $_POST['limit'] ?? 10;
    $query = $_POST['query'] ?? '';
    $page_type = $_POST['page_type'] ?? '';
    $pcount = $_POST['pcount'] ?? 0;
    $pageName = $_POST['pageName'] ?? '';

    $page = 1;

    if (isset($_POST['page']) && $_POST['page'] != '') {

        if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
        } else {
            $start = 0;
        }

    } else if (isset($_SESSION['pgNum'])) {

        if (isset($_POST['start']) && $_POST['start'] == 0) {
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
    $_SESSION['page_type'] = $page_type;

    $filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

    $total_query = mysqli_query($con, $query);

    if (!$total_query) {
        die(mysqli_error($con));
    }

    $total_data = mysqli_num_rows($total_query);

    $statement = mysqli_query($con, $filter_query);

    if (!$statement) {
        die(mysqli_error($con));
    }

    $total_filter_data = mysqli_num_rows($statement);

    $output = "";
    $output1 = "";
    $mArray = [];
    if ($pageName == "mngrent") {    
        $url = "finance/payment/ddPayment/pending_payment_request_dd.php";
        $menuid = getMenuById($con, $url);
        $table = "fin_payreq_aprvl_msg";
        $fieldname = "allpayreqid";
        $refcolmn = "payreq_status";
        $stage_nm = "reqaprvstg";
        $getfield_id = "stat_msg_by";
        $group_id_nm = "group_id";
        $stagenocol = "reqaprvstg";
        $statuscol = "payreq_status";
        $main_table_nm = 'fin_dd_pay_request';
        $main_table_stat_nm = 'payreq_status';
        $main_table_stg_nm = 'current_aprvl_stage';
        $tblid = 'id';
        $getfield = "stage_remark";
        $color = 'color:green';
        $hstg_nm         = "reqaprvstg";
        $dtlsapprovercol = "stat_msg_by";


        if ($page_type == 'pending') {
            if ($total_data > 0) {
                $i = $start + 1;
                $statement = mysqli_query($con, $query);
                
                while ($fetch = mysqli_fetch_object($statement)) {
                    $stat = $fetch->payreq_status;
                    $stage_no = $fetch->current_aprvl_stage;
                    $refid = $fetch->id;
                    $empid = $fetch->payreq_by_id;
                    $deptid = getdeptid($con, $empid);
                    $approver_array = [];
                    $project_id = $fetch->project_id;
                    $subproj_id = $fetch->sub_prj;
                    $orgn_id = $fetch->organisation_id;
                    $request_amount = $fetch->payreq_amt;

                    $dd_date = $fetch->payreq_dt;
                    $dd_datefomat = getdateformat($con); //D-M-Y
                    $dd_cdt = date($dd_datefomat, strtotime($dd_date));

                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                    $hist_status = getDbResult($con, $statuscol, $table, $where);
                    $group_id = getDbResult($con,$group_id_nm , $table, $where);

                    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id,$group_id_nm,$group_id);

                    $approver_array[] = $employeeid;

                    /* function to get next approver */
                    if ($stat == 1) {
                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                        $badgeClass = 'badgeapproved';
                        $bgColor = '#4ee1043d';
                        $fontColor = '#419f0f';
                        $color1 = 'primary';
                    } elseif ($stat == 0 || $stat == 2) {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id,$group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                        $badgeClass = 'badgepending';
                        $bgColor = '#fbb10f3d';
                        $fontColor = '#cf8e09';
                        $color1 = '#e8a807';
                    } elseif ($stat == 6) {
                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                        $badgeClass = 'badgecancelled';
                        $bgColor = '#f5c0cd';
                        $fontColor = '#ed063ed6';
                        $color1 = 'red';
                    } elseif ($stat == 4) {
                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                        $badgeClass = 'badgereview';
                        $bgColor = '#e7e7ff';
                        $fontColor = '#696cff';
                        $color1 = 'blue';
                    } elseif ($stat == 3) {
                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                        $badgeClass = 'badgereview';
                        $bgColor = '#ffbe93';
                        $fontColor = '#a74402';
                        $color1 = '#fc5603';
                    }
                    $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);

                    // Initialize variables for DD table
                    $cre_by = !empty($fetch->cre_by) ? getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $fetch->cre_by) : 'Not Available';
                    $cre_to = $fetch->cre_to ?? '';
                    
                    // If beneficiary_name is an ID, look up the actual creditor name using dd_head configuration
                    if (!empty($fetch->cre_to) && !empty($fetch->cre_by)) {
                        $ddHeadQry = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fetch->cre_by'");
                        if ($ddHeadQry && mysqli_num_rows($ddHeadQry) > 0) {
                            $ddHead = mysqli_fetch_object($ddHeadQry);
                            if (!empty($ddHead->lnkwith) && !empty($ddHead->col_nm)) {
                                $ddCredQry = mysqli_query($con, "SELECT `{$ddHead->col_nm}` AS creditor_name FROM `{$ddHead->lnkwith}` WHERE `id`='$fetch->cre_to'");
                                if ($ddCredQry && mysqli_num_rows($ddCredQry) > 0) {
                                    $ddCred = mysqli_fetch_object($ddCredQry);
                                    $cre_to = $ddCred->creditor_name;
                                }
                            }
                        }
                    }
                        
                    $approver_values = explode(',', $approver_array[0]);
                    $rows = [];

                    $edit_button = '';


                    $view_button = '<a href="../ddPayment/dd_payreq_view.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';
                    
                    $sPaRy = [

                                'organ_name'     => $fetch->organ_name ?? '',
                                'pr_num'         => $fetch->pr_num ?? '',
                                'c_dt'           => $dd_cdt,
                                'payreq_amnt'      => ($fetch->currency ?? '') . ' ' . ($fetch->payreq_amt ?? ''),
                                'fullname'       => $fetch->fullname ?? '',
                                'cre_by'         => $cre_by ?? '',
                                'cre_to'         => $cre_to ?? '',
                                'prjname'        => $fetch->prjname ?? '',
                                'sbprname'       => $fetch->sbprname ?? '',
                                'payment_type'   => $fetch->payment_type ?? '',

                                'status'         => '<span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span>',
                                'data'           => '<font color="' . $color1 . '">' . $data . '</font>',
                                'parallel_stageremark' => '<font color="#fc032d">' . $parallel_stageremark . '</font>',
                                'actions' => $edit_button . $view_button

                            ];
                    $i++;
                    
                    $mArray[] = $sPaRy;
                    
                }
                    // Generate output rows
                $total_data = count($mArray);
                    $l = $start + 1;
                    for ($a = $start; $a < min($start + $limit, $total_data); $a++) { // Fixed $i to $a
                    
                        $sArray = $mArray[$a];
                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $l . '</td>';
                        $output .= '<td class="text-center">' . $sArray['organ_name'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['pr_num'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['c_dt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['payreq_amnt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['fullname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['cre_by'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['cre_to'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['prjname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['sbprname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['payment_type'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['status'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['data'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['parallel_stageremark'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['actions'] . '</td>';
                        $output .= '</tr>';
                        $l++;
                    }

                
            } else {
                $noRes = "No Records Found";
                $output .= '<tr>';

                $output .= '<td class="text-center" colspan="15">' . $noRes . '</td>
            
                        </tr>';
            }
        } else {
            if ($total_data > 0) {
                $i = $start + 1;
                while ($fetch = mysqli_fetch_object($statement)) {
                    $stat = $fetch->payreq_status;
                    $stage_no = $fetch->current_aprvl_stage;
                    $refid = $fetch->id;
                    $empid = $fetch->payreq_by_id;
                    $deptid = getdeptid($con, $empid);
                    $approver_array = [];
                    $project_id = $fetch->project_id;
                    $subproj_id = $fetch->sub_prj;
                    $orgn_id = $fetch->organisation_id;
                    $request_amount = $fetch->payreq_amt;

                    $dd_date = $fetch->payreq_dt;
                    $dd_datefomat = getdateformat($con); // D-M-Y
                    $dd_cdt = date($dd_datefomat, strtotime($dd_date));

                    /* function to get status */
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                    $hist_status = getDbResult($con, $statuscol, $table, $where);
                    $group_id = getDbResult($con,$group_id_nm , $table, $where);

                    /* function to get next approver */
                    if ($stat == 1) {
                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                        $badgeClass = 'badgeapproved';
                        $bgColor = '#4ee1043d';
                        $fontColor = '#419f0f';
                        $color1 = 'primary';
                    } elseif ($stat == 0 || $stat == 2) {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id,$group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                        $badgeClass = 'badgepending';
                        $bgColor = '#fbb10f3d';
                        $fontColor = '#cf8e09';
                        $color1 = '#e8a807';
                    } elseif ($stat == 6) {
                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                        $badgeClass = 'badgecancelled';
                        $bgColor = '#f5c0cd';
                        $fontColor = '#ed063ed6';
                        $color1 = 'red';
                    } elseif ($stat == 4) {
                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                        $badgeClass = 'badgereview';
                        $bgColor = '#e7e7ff';
                        $fontColor = '#696cff';
                        $color1 = 'blue';
                    } elseif ($stat == 3) {
                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                        $badgeClass = 'badgereview';
                        $bgColor = '#ffbe93';
                        $fontColor = '#a74402';
                        $color1 = '#fc5603';
                    }
                    $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);

                    // Initialize variables for DD table
                    $cre_by = !empty($fetch->cre_by) ? getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $fetch->cre_by) : 'Not Available';
                    $cre_to = $fetch->cre_to ?? '';
                    
                    // If beneficiary_name is an ID, look up the actual creditor name using dd_head configuration
                    if (!empty($fetch->cre_to) && !empty($fetch->cre_by)) {
                        $ddHeadQry = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fetch->cre_by'");
                        if ($ddHeadQry && mysqli_num_rows($ddHeadQry) > 0) {
                            $ddHead = mysqli_fetch_object($ddHeadQry);
                            if (!empty($ddHead->lnkwith) && !empty($ddHead->col_nm)) {
                                $ddCredQry = mysqli_query($con, "SELECT `{$ddHead->col_nm}` AS creditor_name FROM `{$ddHead->lnkwith}` WHERE `id`='$fetch->cre_to'");
                                if ($ddCredQry && mysqli_num_rows($ddCredQry) > 0) {
                                    $ddCred = mysqli_fetch_object($ddCredQry);
                                    $cre_to = $ddCred->creditor_name;
                                }
                            }
                        }
                    }
                    
                    $prjname = $fetch->prjname ?? 'Not Available';
                    $sbprname = $fetch->sbprname ?? 'Not Available';
                    
                    
                    $payment_type = $fetch->payment_type ?? 'Not Available';

                        $output .= '<tr>';
                            $output .= '
                                <td class="text-center">' . $i . '</td>';
                            $output .= '
                                <td class="text-center">' . $fetch->organ_name . '</td>';
                            $output .= '
                                <td class="text-center">' . $fetch->pr_num . '</td>';
                            $output .= '
                                <td class="text-center">' . $dd_cdt . '</td>';
                            $output .= '
                                <td class="text-center">' . ($fetch->currency ?? '') . ' ' . ($fetch->payreq_amt ?? '') . '</td>';
                            $output .= '
                                <td class="text-center">' . $fetch->fullname . '</td>';
                            $output .= '
                                <td class="text-center">' . $cre_by . '</td>';
                            $output .= '
                                <td class="text-center">' . $cre_to . '</td>';
                            $output .= '
                                <td class="text-center">' . $prjname . '</td>';
                            $output .= '
                                <td class="text-center">' . $sbprname . '</td>';
                           
                            $output .= '
                                <td class="text-center">' . $payment_type . '</td>';

                            $output .= '
                                <td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>';
                            $output .= '
                                <td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
                            $output .= '
                                <td class="text-center"><font color="#fc032d">' . $parallel_stageremark . '</font></td>';
                            $output .= '
                                <td class="text-center">';
                                if (($fetch->aprvl_status == '0' || $fetch->aprvl_status == '3') && $fetch->created_by == $sessionid && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) {
                                    $edit_link = SITE_URL . '/basic/finance/payment/addpayrequest.php?id=' . $fetch->pay_request_id . '&prv=lst1';

                            $output .= '<a href="' . $edit_link . '" class="btn btn-primary btn-xs" style="text-decoration:none;" onclick="storeCurrentPageURL()"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a> ';
                                }


                            $output .= '<a href="../ddPayment/dd_payreq_view.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i><b>View</b></a>';
                            $output .= '</td>
                            
                                </tr>';
                            $i++;
                }
            } else {
                $noRes = "No Records Found";
                $output .= '<tr>';

                $output .= '<td class="text-center" colspan="15">' . $noRes . '</td>
            
                </tr>';
            }
        }
    }

        //Pagination 
        if ($page_type == 'pending') {

            $end = $limit * $page;
            $string = "Showing " . $start . " to " . $end . " of " . $pcount . " entries";
            $total_data = $pcount;
        } else {
            $end = $limit * $page;
            $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
        }


    $output1 .= '
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
            <div class="pagination-container">
                <nav>
                    <ul class="pagination">';

    $total_links = ceil($total_data / $limit);
    $sr_flink = '';
    $sa_llink = '';
    $previous_link = '';
    $next_link = '';
    $page_link = '';
    $range = 2; // Number of pages to show before and after the current page
    $page_array = [];
    if ($total_links > ($range * 2)) {
        if ($page < $range + 1) {
            for ($count = 1; $count <= ($range * 2); $count++) {
                $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
        } else {
            $end_limit = $total_links - $range;
            if ($page > $end_limit) {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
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
            for ($count = 0; $count < count($page_array); $count++) {
                if ($page == $page_array[$count]) {
                    $page_link .= '
                    <li class="page-item active">
                        <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
                    </li>
                    ';

            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                $sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
                $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                $sr_flink = '<li class="page-item disabled"> <a class="page-link" href="#">First</a></li>';
                $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
            }
            $next_id = $page_array[$count] + 1;

            if ($next_id >= $total_links) {
                $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                $sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
            } else {
                $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
                $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
        } else {
            if ($page_array[$count] == '...') {
                $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            } else {
                $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
                $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
        }
    }

    $output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
    $output1 .= '</ul>
            </nav>
        </div>
    </div>';


    $response["tbl"] = $output;
    $response["testOuput"] = count($mArray);

    //If any page you don't want to show pagination
    if ($pageName == " ") {
        $response["pgHtml"] = '';
    } else {
        $response["pgHtml"] = $output1;
    }
    echo json_encode($response);
?>