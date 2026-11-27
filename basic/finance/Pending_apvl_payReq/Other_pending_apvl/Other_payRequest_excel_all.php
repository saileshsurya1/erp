<?php
$filename = "Other Payrequest.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
?>
 <?php
    if (isset($_GET['tabValue'])) {
        $tabId = $_GET["tabValue"];
        $query = $_GET['query'];
        $search_input_all = $_GET['search_input_all'];
        $sortby =  " ORDER BY a.`id` DESC";
        $wherecon = "";
        if ($_GET["req_no"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND a.pr_num = '" . $_GET["req_no"] . "' ";
        }
        if ($_GET["organisation"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND a.organisation_id = '" . $_GET["organisation"] . "' ";
        }
        if ($_GET["reqby"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND a.payreq_by_id = '" . $_GET["reqby"] . "' ";
        }
        if ($_GET["project"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND a.project_id = '" . $_GET["project"] . "' ";
        }
        if ($_GET["subproj"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND a.sub_prj = '" . $_GET["subproj"] . "' ";
        }
        if ($_GET["debtor"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND y.id = '" . $_GET["debtor"] . "' ";
        }
        if ($_GET["reqamnt"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND a.payreq_amt = '" . $_GET["reqamnt"] . "' ";
        }

        // Sreedhar newly added on 21-08-2026
        if ($_GET["prtculrsNM"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND x.prtclr = '" . $_GET["prtculrsNM"] . "' ";
        }

        if ($_GET["fromDate"] && $_GET["toDate"]) {
            $fdate = str_replace('/', '-', $_GET["fromDate"]);
            $tdate = str_replace('/', '-', $_GET["toDate"]);
            $date1 = date("Y-m-d", strtotime($fdate));
            $date2 = date("Y-m-d", strtotime($tdate));
            $wherecon .= " AND DATE(a.payreq_dt) BETWEEN '" . $fdate . "' AND '" . $tdate . "'";
        }

        if (!empty($search_input_all)) {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
            $is_date = false;

            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $search_input_all);
                if ($date !== false && !array_sum($date::getLastErrors())) {
                    $search_input_all1 = $date->format('Y-m-d');
                    $query .= " AND (DATE(a.payreq_dt) = '" . $search_input_all1 . "')";

                    $is_date = true;
                    break; // Exit loop once a valid date is found
                }
            }

            if (!$is_date) {
                $query .= " AND (e.organisation LIKE '%" . $search_input_all . "%' 
        OR d.fullname LIKE '%" . $search_input_all . "%' 
        OR a.payreq_amt LIKE '%" . $search_input_all . "%' 
        OR b.pname LIKE '%" . $search_input_all . "%' 
        OR c.spname LIKE '%" . $search_input_all . "%' 
        OR a.order_num LIKE '%" . $search_input_all . "%' 
        OR a.pr_num LIKE '%" . $search_input_all . "%' 
        OR y.subtypenm LIKE '%" . $search_input_all . "%')";
            }
        }
        $query .= $wherecon;
        $query .= $sortby;
        $result = mysqli_query($con, $query);
        $file = fopen($filename, "w");
        $lineData = array("sl no.", "Request No", "Organisation", "Request By", "Request Date", "Request Amount(in words)", "Emp code", "Request For", "Head", "Payment to be credit to", "PFR Completion Time", "Responsible Person", "Project Name", "Sub-Project Name", "Status", "Status Details", "Message", "Created On", "Beneficiary Name", "Sub Type", "Account Type", "Account Number", "Bank Name", "IFSC/SWIFT Code", "Branch Name");

        fputcsv($file, $lineData);

        $sl = 1;
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $getempcodedtls = mysqli_query($con, "SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->empid' UNION (SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->empid')");
            $getempcode = mysqli_fetch_object($getempcodedtls);
            $empcode = $getempcode->empcode ? $getempcode->empcode : "Not Available";
            $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
            $sessionid = $_SESSION['ERP_SESS_ID'];

            $slno = $i;
            $pay_request_id = $fetch->pay_request_id;
            $id = $fetch->id;

            $orgnm = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id);
            $date_format = getDateFormat($con);
            $payreq_dt = date($date_format, strtotime($fetch->payreq_dt));

            $fullname = getemployeedetails($con, $fetch->payreq_by_id);
            // $prj = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
            // $sub_prj = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sub_prj);

            $subtype = mysqli_query($con, "SELECT x.subtypenm,y.reqmsg,y.pfr_comp_time,y.res_person,y.othrhead,y.prtclr,z.pname,a.spname FROM fin_grouping_subtype x,fin_payment_request_others y,prj_project z,prj_subproject a WHERE y.`othrhead` = x.`id` AND y.prjid=z.id AND y.subprj_id=a.id AND y.`payreq_id`=$pay_request_id");

            $sutypefetch = mysqli_fetch_object($subtype);
            $prj = !empty($sutypefetch->pname) ? $sutypefetch->pname : "Not Available";
            $sub_prj = !empty($sutypefetch->spname) ? $sutypefetch->spname : "Not Available";
            $subtypenm = $sutypefetch->subtypenm;
            $comp_date = $sutypefetch->pfr_comp_time;
            $respperson = getemployeedetails($con, $sutypefetch->res_person);
            $amount = preg_replace("/[^0-9.]/", "", $fetch->payreq_amt);
            $amountinwords = convertToIndianCurrency((float)$amount);
            $reqamount =  $fetch->payreq_amt . " (" . $amountinwords . " Only /-) ";
            $created = mysqli_query($con, "SELECT created_on FROM fin_payment_request WHERE id='$fetch->pay_request_id'");
            $created_fetch = mysqli_fetch_object($created);
            $created_on = date('d-m-Y H:i:s', strtotime($created_fetch->created_on));

            $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$sutypefetch->othrhead'");

            $res = mysqli_fetch_object($sql);
            $lnkwith = $res->lnkwith;
            $col_nm = $res->col_nm;
            $prclrid = $sutypefetch->prtclr;
            $gtprtclr = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$prclrid'");
            $fthprtclr = mysqli_fetch_object($gtprtclr);
            $bene_id = $fthprtclr->id;
            //$cre_to = $fthprtclr->$col_nm;
            $othrhead = $sutypefetch->othrhead;
            $particular = $sutypefetch->prtclr;
            $cre_to = getpartynmFromotherhead($con, $othrhead, $particular);
            $subtypes = getSubtypeIds($con, $lnkwith);
            $details = getBeneficiaryDetails($con, $subtypes, $bene_id);
            $benenm = $details['beneficiary_name'];
            $subnm = $details['subtype_name'];
            $accty = $details['accunt_type'];
            $accnm = $details['account_no'];
            $bnknm = $details['bankname'];
            $ifsc = $details['ifsccode'];
            $branch = $details['branchname'];

            if ($tabId == '10') {
                $url = "finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php";
                $menuid = getMenuById($con, $url);
                $stage_no = $fetch->current_aprvl_stage;
                $stat = $fetch->payreq_status;
                $created_by = $fetch->payreq_by_id;
                $requestamt = $fetch->payreq_amt;
                $prj_id = $fetch->project_id;
                $subprj_id = $fetch->sub_prj;
                $table = 'fin_payreq_aprvl_msg';
                $fieldname = 'payreqid';
                $refid = $fetch->pay_request_id;
                $refcolmn = 'payreq_status';
                $stage_nm = 'reqaprvstg';
                $getfield_id = "stat_msg_by";
                $dept_id = getdeptid($con, $created_by);
                $approver_array = [];
                $approvar = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id);

                $approver_array[] = $approvar;
                $approver_values = explode(',', $approver_array[0]);

                if (in_array($sessionid, $approver_values)) {
                    $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');

                    $tblid = "id";
                    $stageColumnHistory = "reqaprvstg";
                    $dtlstable = "fin_payreq_aprvl_msg";
                    $dtlsrefidcol = "payreqid";
                    $refid = $fetch->pay_request_id;
                    $dtlsstatuscol = "payreq_status";
                    $getfield_id = "stat_msg_by";
                    $project_id = $fetch->project_id;
                    $subproj_id = $fetch->sub_prj;
                    $statusdetail = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $requestamt, $created_by, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);

                    $lineData = array($slno, $fetch->pr_num, $orgnm, $fullname, $payreq_dt, $reqamount, $empcode, $fetch->request_for, $subtypenm, $cre_to, $comp_date, $respperson, $prj, $sub_prj, $status, $statusdetail, $sutypefetch->reqmsg, $created_on, $benenm, $subnm, $accty, $accnm, $bnknm, $ifsc, $branch);

                    fputcsv($file, $lineData);
                    $i++;
                }
            } else if ($tabId == '9') {
                $url = "finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php";
                $menuid = getMenuById($con, $url);
                $stage_no = $fetch->current_aprvl_stage;
                $stat = $fetch->payreq_status;
                $created_by = $fetch->payreq_by_id;
                $requestamt = $fetch->payreq_amt;
                $prj_id = $fetch->project_id;
                $subprj_id = $fetch->sub_prj;
                $table = 'fin_payreq_aprvl_msg';
                $fieldname = 'payreqid';
                $refid = $fetch->pay_request_id;
                $refcolmn = 'payreq_status';
                $stage_nm = 'reqaprvstg';
                $getfield_id = "stat_msg_by";
                $dept_id = getdeptid($con, $created_by);
                $approver_array = [];
                $approvar = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id);

                $approver_array[] = $approvar;
                $approver_values = explode(',', $approver_array[0]);

                if (in_array($sessionid, $approver_values)) {
                    $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');

                    $tblid = "id";
                    $stageColumnHistory = "reqaprvstg";
                    $dtlstable = "fin_payreq_aprvl_msg";
                    $dtlsrefidcol = "payreqid";
                    $refid = $fetch->pay_request_id;
                    $dtlsstatuscol = "payreq_status";
                    $getfield_id = "stat_msg_by";
                    $project_id = $fetch->project_id;
                    $subproj_id = $fetch->sub_prj;
                    $statusdetail = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $requestamt, $created_by, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);

                    $lineData = array($slno, $fetch->pr_num, $orgnm, $fullname, $payreq_dt, $reqamount, $empcode, $fetch->request_for, $subtypenm, $cre_to, $comp_date, $respperson, $prj, $sub_prj, $status, $statusdetail, $sutypefetch->reqmsg, $created_on, $benenm, $subnm, $accty, $accnm, $bnknm, $ifsc, $branch);

                    fputcsv($file, $lineData);
                    $i++;
                }
            } else {
                $slno = $i;
                $table = "fin_payreq_aprvl_msg";
                $fieldname = "allpayreqid";
                $refid = $fetch->id;
                $stage_no = $fetch->current_aprvl_stage;
                $stat = $fetch->payreq_status;
                $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');
                $statusdetail = statuswithother($con, $table, $fieldname, $refid, $stat, 'stat_msg_by');

                $lineData = array($slno, $fetch->pr_num, $orgnm, $fullname, $payreq_dt, $reqamount, $empcode, $fetch->request_for, $subtypenm, $cre_to, $comp_date, $respperson, $prj, $sub_prj, $status, $statusdetail, $sutypefetch->reqmsg, $created_on, $benenm, $subnm, $accty, $accnm, $bnknm, $ifsc, $branch);
                fputcsv($file, $lineData);
                $i++;
            }
        }
    }
    fclose($file);
    readfile($filename);

    // deleting file
    unlink($filename);
    exit();
    ?>

<?php
// for details of pan,department of party name
function getpartynmFromotherhead($con, $othrhead, $particular)
{

    // Step 1: Fetch the lnkwith and col_nm
    $subtype_query = mysqli_query($con, "
        SELECT lnkwith, col_nm 
        FROM fin_grouping_subtype 
        WHERE id = '$othrhead'
    ");

    $subtype = mysqli_fetch_object($subtype_query);

    if (!$subtype) {
        return 'Subtype not found';
    }

    $lnkwith = $subtype->lnkwith;
    $col_nm = $subtype->col_nm;

    // Step 2: Special case: fin_gst_slab
    if ($lnkwith === 'fin_gst_slab') {
        $query = mysqli_query($con, "
            SELECT id, `$col_nm` 
            FROM `$lnkwith` 
            WHERE status = '1' AND id = '$particular'
        ");

        if ($row = mysqli_fetch_assoc($query)) {
            return htmlspecialchars($row[$col_nm]);
        } else {
            return 'No record found in fin_gst_slab';
        }
    }

    // Step 3: Special case: mstr_emp
    if ($lnkwith === 'mstr_emp') {
        return getemployeedetails($con, $particular); // Assuming it returns a string
    }

    // Step 4: Find PAN, TAN, and TIN columns
    $pan_col = '';
    $tan_col = '';
    $tin_col = '';

    $columns = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");
    while ($col = mysqli_fetch_assoc($columns)) {
        $colname = strtolower($col['Field']);
        if (in_array($colname, ['pan', 'supplier_pan', 'vendor_pan']) && !$pan_col) {
            $pan_col = $col['Field'];
        }
        if (in_array($colname, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan']) && !$tan_col) {
            $tan_col = $col['Field'];
        }
        if (in_array($colname, ['gstin', 'sup_tin_no', 'tin_no']) && !$tin_col) {
            $tin_col = $col['Field'];
        }
    }

    if (!$pan_col || !$tan_col) {
        return 'PAN/TAN columns not found in the linked table';
    }

    // Optional filtering by group_subtype
    $where = "";
    $ids_query = mysqli_query($con, "
        SELECT id 
        FROM fin_grouping_subtype 
        WHERE col_nm LIKE '%$col_nm%'
    ");
    $ids = [];
    while ($id_row = mysqli_fetch_assoc($ids_query)) {
        $ids[] = $id_row['id'];
    }
    if (!empty($ids) && in_array($othrhead, $ids)) {
        $where = "AND group_subtype = '$othrhead'";
    }

    // Step 5: Final query to fetch party data
    $query = mysqli_query($con, "
        SELECT id, `$col_nm` AS name, `$pan_col` AS pan, `$tan_col` AS tan, 
               `$tin_col` AS tin, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt 
        FROM `$lnkwith` 
        WHERE status = '1' AND id = '$particular' $where
    ");

    if ($row = mysqli_fetch_assoc($query)) {
        $state = '';
        $state_id = mysqli_real_escape_string($con, $row['supplyplace']);
        $state_query = mysqli_query($con, "SELECT sname FROM prj_state WHERE id = '$state_id'");
        if ($state_row = mysqli_fetch_object($state_query)) {
            $state = $state_row->sname;
        }
        return $row['name'] . " (" . $row['pan'] . ", " . $row['tin'] . ", " . $state . ", " . $row['bilphone'] . ", " . $row['dprtmnt'] . ")";
    } else {
        return 'Party not found';
    }
}

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
?>