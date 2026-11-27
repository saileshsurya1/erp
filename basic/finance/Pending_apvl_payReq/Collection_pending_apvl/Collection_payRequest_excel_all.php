<?php
$filename = "Collection Payrequest.csv";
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
        if ($_GET["partynm"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND a.party_name = '" . $_GET["partynm"] . "' ";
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
            $wherecon .= " AND x.dbtr_typ = '" . $_GET["debtor"] . "' ";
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
        OR f.companynm LIKE '%" . $search_input_all . "%' 
        OR a.amt_type LIKE '%" . $search_input_all . "%'
        OR y.subtypenm LIKE '%" . $search_input_all . "%')";
            }
        }
        $query .= $wherecon;
        $query .= $sortby;
        $result = mysqli_query($con, $query);
        $file = fopen($filename, "w");
        $lineData = array("sl no.", "Request No", "Organisation", "Request By", "Request Date", "Request Amount(in words)", "Emp code", "Request For", "Amount Type", "Debtor type", "client Name", "Debit/Credit Balanace", "Project Name", "Sub-Project Name", "Status", "Status Details", "Message", "Created On", "Beneficiary Name", "Sub Type", "Account Type", "Account Number", "Bank Name", "IFSC/SWIFT Code", "Branch Name");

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
            $amt_type = $fetch->amt_type;
            $id = $fetch->id;

            $orgnm = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id);
            $date_format = getDateFormat($con);
            $payreq_dt = date($date_format, strtotime($fetch->payreq_dt));

            $fullname = getemployeedetails($con, $fetch->payreq_by_id);
            $prj = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
            $sub_prj = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sub_prj);

            $subtype = mysqli_query($con, "SELECT x.subtypenm,y.reqmsg,y.crdtbal,y.client_nm,y.dbtr_typ FROM fin_grouping_subtype x,fin_payment_request_collection y WHERE y.`dbtr_typ` = x.`id` AND y.`payreq_id`=$pay_request_id");
            $sutypefetch = mysqli_fetch_object($subtype);
            $subtypenm = $sutypefetch->subtypenm;

            $amount = preg_replace("/[^0-9.]/", "", $fetch->payreq_amt);
            $amountinwords = convertToIndianCurrency((float)$amount);
            $reqamount =  $fetch->payreq_amt . " (" . $amountinwords . " Only /-) ";
            $created = mysqli_query($con, "SELECT created_on FROM fin_payment_request WHERE id='$fetch->pay_request_id'");
            $created_fetch = mysqli_fetch_object($created);
            $created_on = date('d-m-Y H:i:s', strtotime($created_fetch->created_on));

            $id = $sutypefetch->client_nm;
            $partynm = 'companynm';
            $pancol = 'pan';
            $tancol = 'tan';
            $lnkwith = 'fin_customers';
            $debtor_type =  $sutypefetch->dbtr_typ;
            $cre_to = getDebtorTypeDetailsId($con, $id, $partynm, $pancol, $tancol, $lnkwith, $debtor_type);

            $bene_id = $sutypefetch->client_nm;
            $lnkwith = 'fin_customers';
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
                $url = "finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php";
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

                    $lineData = array($slno, $fetch->pr_num, $orgnm, $fullname, $payreq_dt, $reqamount, $empcode, $fetch->request_for, $amt_type, $subtypenm, $cre_to, $sutypefetch->crdtbal, $prj, $sub_prj, $status, $statusdetail, $sutypefetch->reqmsg, $created_on, $benenm, $subnm, $accty, $accnm, $bnknm, $ifsc, $branch);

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

                $lineData = array($slno, $fetch->pr_num, $orgnm, $fullname, $payreq_dt, $reqamount, $empcode, $fetch->request_for, $amt_type, $subtypenm, $cre_to, $sutypefetch->crdtbal, $prj, $sub_prj, $status, $statusdetail, $sutypefetch->reqmsg, $created_on, $benenm, $subnm, $accty, $accnm, $bnknm, $ifsc, $branch);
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
function getDebtorTypeDetailsId($con, $id, $partyColumn, $panColumn, $tanColumn, $lnkwith, $dbtrtype = '')
{
    $table = mysqli_real_escape_string($con, $lnkwith);

    $query_str = "SELECT id, `$partyColumn`, `$panColumn`, `$tanColumn`, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt FROM `$table` WHERE `status`='1' AND `id` = $id";

    if ($dbtrtype) {
        $query_str .= " AND group_subtype='" . mysqli_real_escape_string($con, $dbtrtype) . "'";
    }

    $query = mysqli_query($con, $query_str);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $pan = '';
            if ($row['pan_or_tan_prefer'] == 0) {
                $pan = $row[$panColumn];
            } elseif ($row['pan_or_tan_prefer'] == 1) {
                $pan = $row[$tanColumn];
            }

            // Get state name
            $state = '';
            $getstate = mysqli_query($con, "SELECT sname FROM prj_state WHERE id='" . mysqli_real_escape_string($con, $row['supplyplace']) . "'");
            if ($statede = $getstate->fetch_object()) {
                $state = $statede->sname;
            }

            $phone = htmlspecialchars($row['bilphone']);
            $depart = htmlspecialchars($row['dprtmnt']);
            $partyName = htmlspecialchars($row[$partyColumn]);

            $employeedetails = $partyName . "(" . $pan . "," . $state . "," . $phone . "," . $depart . ")";
            return $employeedetails;
        }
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