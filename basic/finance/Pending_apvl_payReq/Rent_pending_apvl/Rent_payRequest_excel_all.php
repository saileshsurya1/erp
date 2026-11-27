<?php
$filename = "Rent Payrequest.csv";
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
        OR a.amt_type LIKE '%" . $search_input_all . "%')";
            }
        }
        $query .= $wherecon;
        $query .= $sortby;
        $result = mysqli_query($con, $query);
        $file = fopen($filename, "w");

        $lineData = array("sl no.", "Request No", "Organisation", "Request By", "Request For", "Emp code", "Request Date", "Request Amount(In Words)", "Amount Type", "Status", "Status Details", "Year", "Payment Month", "Payment For Month", "Type", "Purpose", "Message", "Created On", "Rent Code", "Rent EMI Code", "Payment Date", "Client", "Project", "Sub Project", "Amount");

        fputcsv($file, $lineData);

        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {

            $getempcodedtls = mysqli_query($con, "SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch->empid' UNION (SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->empid')");
            $getempcode = mysqli_fetch_object($getempcodedtls);
            $empcode = $getempcode->empcode ? $getempcode->empcode : "Not Available";
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $pay_request_id = $fetch->pay_request_id;
            $amt_type = $fetch->amt_type;
            $organ = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id);
            $fullname = getemployeedetails($con, $fetch->payreq_by_id);
            // $prj = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
            // $sub_prj = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sub_prj);

            $rentqry = mysqli_query($con, "SELECT * FROM fin_payment_request_rent WHERE payreq_id=$pay_request_id");
            $rentfetch = mysqli_fetch_object($rentqry);
            $year = $rentfetch->year;
            $month = getMonthName($rentfetch->month);
            $prevmonth = getPreviousMonth($rentfetch->month);
            $type = $rentfetch->type;
            $purpose = $rentfetch->purpose;

            $amount = preg_replace("/[^0-9.]/", "", $fetch->payreq_amt);
            $amountinwords = convertToIndianCurrency((float)$amount);
            $reqamount =  $fetch->payreq_amt . " (" . $amountinwords . " Only /-) ";

            $created = mysqli_query($con, "SELECT created_on FROM fin_payment_request WHERE id='$fetch->pay_request_id'");
            $created_fetch = mysqli_fetch_object($created);
            $date_format = getDateFormat($con);
            $payreq_dt = date($date_format, strtotime($fetch->payreq_dt));
            $newapproveTime = date('h:i:s', strtotime($created_fetch->created_on));
            $con_dt = date($date_format, strtotime($created_fetch->created_on));
            $created_on = $con_dt . " " . $newapproveTime;


            if ($tabId == '10') {
                $url = "finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php";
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
                    $dtls_qry = mysqli_query($con, "SELECT x.*,y.`pname`,z.`spname`,a.`year`,a.`month` FROM `fin_payment_request_rent_details` x,`prj_project` y,`prj_subproject` z,`fin_payment_request_rent` a WHERE x.`p_id`=y.`id` AND x.`sp_id`=z.`id` AND x.`payreq_id`='$pay_request_id' AND a.`payreq_id`='$pay_request_id' ");

                    while ($rn_f = mysqli_fetch_object($dtls_qry)) {
                        $ownerdetaisl = mysqli_query($con, "SELECT * FROM `prj_creditor` WHERE id = " . $rn_f->client);
                        $ownerdet = mysqli_fetch_object($ownerdetaisl);
                        $rentdetaisl = mysqli_query($con, "SELECT * FROM `rent_entry_details` WHERE rent_code = '" . $rn_f->rnt_code . "'");
                        $rentdet = mysqli_fetch_object($rentdetaisl);
                        $paydate = $rentdet->pymnt_dt;
                        $paydate = explode("-", $paydate);
                        $date_format = getDateFormat($con);
                        $paymentdate = date($date_format, strtotime($rn_f->rnt_pymnt_dt));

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

                        $lineData = array($i, $fetch->pr_num, $organ, $fullname, $fetch->request_for, $empcode, $payreq_dt, $reqamount, $amt_type, $status, $statusdetail, $year, $month, $prevmonth, $type, $purpose, $rentfetch->reqmsg, $created_on, $rn_f->rnt_code, $rn_f->rent_emi_code, $paymentdate, $ownerdet->companynm, $rn_f->pname, $rn_f->spname, $rn_f->rate);

                        fputcsv($file, $lineData);
                    }
                    $i++;
                }
            } else {
                $dtls_qry = mysqli_query($con, "SELECT x.*,y.`pname`,z.`spname`,a.`year`,a.`month` FROM `fin_payment_request_rent_details` x,`prj_project` y,`prj_subproject` z,`fin_payment_request_rent` a WHERE x.`p_id`=y.`id` AND x.`sp_id`=z.`id` AND x.`payreq_id`='$pay_request_id' AND a.`payreq_id`='$pay_request_id' ");

                while ($rn_f = mysqli_fetch_object($dtls_qry)) {
                    $ownerdetaisl = mysqli_query($con, "SELECT * FROM `prj_creditor` WHERE id = " . $rn_f->client);
                    $ownerdet = mysqli_fetch_object($ownerdetaisl);
                    $rentdetaisl = mysqli_query($con, "SELECT * FROM `rent_entry_details` WHERE rent_code = '" . $rn_f->rnt_code . "'");
                    $rentdet = mysqli_fetch_object($rentdetaisl);
                    $paydate = $rentdet->pymnt_dt;
                    $paydate = explode("-", $paydate);
                    $date_format = getDateFormat($con);
                    $paymentdate = date($date_format, strtotime($rn_f->rnt_pymnt_dt));

                    $table = "fin_payreq_aprvl_msg";
                    $fieldname = "allpayreqid";
                    $refid = $fetch->id;
                    $stage_no = $fetch->current_aprvl_stage;
                    $stat = $fetch->payreq_status;
                    $status = ($stat == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');
                    $statusdetail = statuswithother($con, $table, $fieldname, $refid, $stat, 'stat_msg_by');

                    $lineData = array($i, $fetch->pr_num, $organ, $fullname, $fetch->request_for, $empcode, $payreq_dt, $reqamount, $amt_type, $status, $statusdetail, $year, $month, $prevmonth, $type, $purpose, $rentfetch->reqmsg, $created_on, $rn_f->rnt_code, $rn_f->rent_emi_code, $paymentdate, $ownerdet->companynm, $rn_f->pname, $rn_f->spname, $rn_f->rate);
                    fputcsv($file, $lineData);
                }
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
function getMonthName($monthNumber)
{
    $months = [
        '01' => 'January',
        '02' => 'February',
        '03' => 'March',
        '04' => 'April',
        '05' => 'May',
        '06' => 'June',
        '07' => 'July',
        '08' => 'August',
        '09' => 'September',
        '10' => 'October',
        '11' => 'November',
        '12' => 'December'
    ];

    return $months[$monthNumber];
}


function getPreviousMonth($month)
{
    if (!is_numeric($month) || $month < 1 || $month > 12) {
        return "Invalid month";
    }
    $dateString = "2024-" . str_pad($month, 2, "0", STR_PAD_LEFT) . "-01";
    $previousMonth = date("F", strtotime("-1 month", strtotime($dateString)));

    return $previousMonth;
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