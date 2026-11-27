<?php
$filename = "Operator All List.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('operatorajax.php');
?>
 <?php
    if (isset($_GET['tabValue'])) {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $tabId = $_GET["tabValue"];
        $con_datefomat = getdateformat($con); // D-M-Y
        $query = base64_decode($_GET['query']);
        $search_input_all = $_GET['search_input_all'];
        $sortby =  " ORDER BY x.`id` DESC";
        $wherecon = "";
        if ($_GET["operatornm"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND x.id = '" . $_GET["operatornm"] . "' ";
        }
        if ($_GET["orgnm"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND d.orgid = '" . $_GET["orgnm"] . "' ";
        }
        if ($_GET["project"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND y.id = '" . $_GET["project"] . "' ";
        }
        if ($_GET["subprj"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND z.id = '" . $_GET["subprj"] . "' ";
        }
        if ($_GET["state"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND a.id = '" . $_GET["state"] . "' ";
        }
        if ($_GET["district"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND b.id = '" . $_GET["district"] . "' ";
        }
        if ($_GET["block"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND c.id = '" . $_GET["block"] . "' ";
        }
        if ($_GET["habitat"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND f.id = '" . $_GET["habitat"] . "' ";
        }
        if ($_GET["creatby"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND g.id = '" . $_GET["creatby"] . "' ";
        }
        if ($_GET["status"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .= " AND x.approvalstatus = '" . $_GET["status"] . "' ";
        }
        if ($_GET["fromDate"] && $_GET["toDate"]) {
            $fdate = str_replace('/', '-', $_GET["fromDate"]);
            $tdate = str_replace('/', '-', $_GET["toDate"]);
            $date1 = date("Y-m-d", strtotime($fdate));
            $date2 = date("Y-m-d", strtotime($tdate));
            $wherecon .= " AND DATE(x.createdon) BETWEEN '" . $fdate . "' AND '" . $tdate . "'";
        }

        if (!empty($search_input_all)) {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
            $is_date = false;

            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $search_input_all);
                if ($date !== false && !array_sum($date::getLastErrors())) {
                    $search_input_all1 = $date->format('Y-m-d');
                    $query .= " AND (DATE(x.createdon) = '" . $search_input_all1 . "')";

                    $is_date = true;
                    break; // Exit loop once a valid date is found
                }
            }

            if (!$is_date) {
                $query .= " AND (x.operatorname LIKE '%" . $search_input_all . "%' OR o.organisation LIKE '%" . $search_input_all . "%'
                        OR y.pname LIKE '%" . $search_input_all . "%' 
                        OR z.spname LIKE '%" . $search_input_all . "%' 
                        OR a.sname LIKE '%" . $search_input_all . "%' 
                        OR b.distname LIKE '%" . $search_input_all . "%' 
                        OR c.blockname LIKE '%" . $search_input_all . "%' 
                        OR f.habitatname LIKE '%" . $search_input_all . "%' 
                        OR g.fullname LIKE '%" . $search_input_all . "%')";
            }
        }
        $query .= $wherecon;
        $query .= $sortby;
        $result = mysqli_query($con, $query);
        $file = fopen($filename, "w");
        $lineData = array("sl no.", "Operator", "Father's Name", "Date of Birth", "Contact No", "Permanent Address", "Message", "Created By", "Cretaed On", "Organisation", "Project", "Sub Project", "State", "District", "Block", "GP", "Village", "Habitat", "Unit", "Unit Handover", "Unit Assigned", "Total Unit Assigned", "Unit Available", "From Date", "To Date", "Payment Mode", "Aadhar No", "PAN", "SubTypes", "Benificiary Name", "Account Type", "Bank A/C", "Bank Name", "Branch Name", "IFSC", "Relationship", "Payments for the Month", "Payment Rate", "Payment Status", "Payment Date", "Status", "Status Details");

        fputcsv($file, $lineData);

        $sl = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $oprtr = $fetch->operatorname;
            $org1 = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->orgid);
            $org = !empty($org1) ? htmlspecialchars($org1) : 'NA';
            $project = getDtls($con, 'pname', 'prj_project', 'id', $fetch->prjid);
            $subproject = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->subprjid);
            $state = getDtls($con, 'sname', 'prj_state', 'id', $fetch->stateid);
            $district = getDtls($con, 'distname', 'prj_district', 'id', $fetch->distid);
            $block = getDtls($con, 'blockname', 'prj_block', 'id', $fetch->blockid);
            $gpname = getDtls($con, 'gpname', 'prj_gpanchayat', 'id', $fetch->gpid);
            $villagename = getDtls($con, 'villagename', 'prj_village', 'id', $fetch->villageid);
            $habitat = getHabitatName($fetch->fId, $fetch->stateid, $fetch->distid, $fetch->blockid);
            $fullname = getemployeedetails($con, $fetch->enteredby);
            $unit = $fetch->unitid;
            $unithandover = $fetch->unithandover;
            $unitassigned = $fetch->unitassigned;
            //for Total Unit Assign & Available
            $unitdata = getTotalUnitAssignAvailable($con, $fetch->prjid, $fetch->subprjid, $fetch->stateid, $fetch->distid, $fetch->blockid, $fetch->gpid, $fetch->villageid, $fetch->habitatid);
            $fromdate = date($con_datefomat, strtotime($fetch->fromdate));
            $todate = date($con_datefomat, strtotime($fetch->todate));

            $query3 = "SELECT * FROM `prj_optr_bankdetails` WHERE optrid='$fetch->operatorid'";
            $results3 = mysqli_query($con, $query3);
            $num_rows3 = mysqli_num_rows($results3);
            if ($num_rows3 > 0) {
                while ($arrBankMaster = mysqli_fetch_object($results3)) {
                    $subtypes = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $arrBankMaster->subtype);
                    $acctype = $arrBankMaster->accunt_type;
                    $banknm = $arrBankMaster->bankname;
                    $branchnm = $arrBankMaster->branchnam;
                    $paymode = $arrBankMaster->paymentmode;
                    $aadharno = base64_decode($arrBankMaster->aadharno);
                    $panno = base64_decode($arrBankMaster->pan);
                    $bankname = $arrBankMaster->bankname;
                    $accntno = base64_decode($arrBankMaster->bankaccntno);
                    $bankifsc = $arrBankMaster->bankifsc;
                    $benefname = $arrBankMaster->beneficiaryname;
                    $relationship = $arrBankMaster->relationship;
                    $attachmentdoc = $arrBankMaster->attachment;
                    $bankdtlsattachmentdoc = $arrBankMaster->bankdetails_attach;
                    $bhimscrnshotattachmentdoc = $arrBankMaster->bhimscrnshot_attch;
                }
            }
            $orgn_id = $fetch->orgid;
            $created_by = $fetch->enteredby;
            $url = 'finance/addoperator/operator_pending.php';
            $menuid = getMenuById($con, $url);
            $dept_id = getdeptid($con, $created_by);
            $stage_no = $fetch->stage_no;
            $stat = $fetch->approvalstatus;
            $createddate = $fetch->createdon;
            $requestamt = '';
            $prj_id = $fetch->prjid;
            $subprj_id = $fetch->subprjid;
            $table = 'prj_optr_approval_details';
            $fieldname = 'optrid';
            $refid = $fetch->operatorid;
            $refcolmn = 'approvalstatus';
            $stage_nm = 'stage_no';
            $getfield_id = "approvedby";
            $tblid     = 'operatorid';
            $getfield  = "remarks";
            $group_id_name = 'group_id';
            $where         = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
            $groupid       = getDbResult($con, $group_id_name, $table, $where);

            $main_table_nm      = "prj_optr_master";
            $main_table_stat_nm = $refcolmn;
            $main_table_stg_nm  = "stage_no";
            if ($fetch->status == 1) {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

                if ($stat == 0 || $stat == 2) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $getfield_id, $refcolmn, $tblid, $refid, $stage_nm, $orgn_id, $group_id_name, $groupid, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                } else {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                }
                $statusall = $status;
            } else if ($fetch->status == 0 && $stat == 6) {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                $statusall = $status;
            } else {
                $sql = mysqli_query($con, "SELECT operatorname FROM `prj_optr_master` WHERE replacedbyid = '$fetch->operatorid'");
                $sqlfetch = mysqli_fetch_object($sql);

                $status = 'This operator has been replaced by <b>' . htmlspecialchars($sqlfetch->operatorname) . '</b>.';
                $data = '';
                $statusall = $status . '</div>';
            }
            $month = array('01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Aug', '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dec');

            if ($tabId == 0) {
                // Page A logic
                $approver_array = [];
                $approvar = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id);

                $approver_array[] = $approvar;
                $approver_values = explode(',', $approver_array[0]);

                if (in_array($sessionid, $approver_values)) {
                    $paymentInfo = getOperatorPaymentInfo($con, $fetch->operatorid);

                    $fromdateRaw   = $paymentInfo['fromdate'];
                    $todateRaw     = $paymentInfo['todate'];
                    $totalmonths   = $paymentInfo['totalmonths'];
                    $optr_rate     = $paymentInfo['operator_rate'];
                    $totpaidmonth  = $paymentInfo['paid_months'];
                    $allpaymntdate = $paymentInfo['payment_dates'];

                    $nextmonth = "";
                    // Operator main row
                    $operatorData = array($sl, $oprtr, $fetch->operatorfathername, date($con_datefomat, strtotime($fetch->operatordob)), $fetch->operatorcontact, $fetch->operatoraddrs, $fetch->operatormsg, $fullname, date($con_datefomat, strtotime($fetch->createdon)) . " " . date('h:i:s', strtotime($fetch->createdon)), $org, $project, $subproject, $state, $district, $block, $gpname, $villagename, $habitat, $unit, $unithandover, $unitassigned, $unitdata['totalUnitassgn'], $unitdata['totalUnitavlble'], $fromdate, $todate, $paymode, $aadharno, $panno, $subtypes, $benefname, $acctype, $accntno, $banknm, $branchnm, $bankifsc, $relationship);
                    $blankOperatorData = array_fill(0, count($operatorData), '');

                    for ($i = 1; $i <= $totalmonths + 1; $i++) {
                        if ($i == 1) $PaymentMonth = $fromdateRaw;
                        else $PaymentMonth = date('d-m-Y', strtotime('+1 month', strtotime($nextmonth)));
                        $nextmonth = $PaymentMonth;

                        $formateddate = explode("-", $PaymentMonth);
                        $yearname = $formateddate[0];
                        $monthname = $month[$formateddate[1]];
                        $monthLabel = $monthname . '-' . $yearname;

                        $paymentStatus = ($totpaidmonth >= $i) ? 'PAID' : 'UNPAID';
                        $paymentDate = '';
                        if ($totpaidmonth > 0 && $i <= $totpaidmonth && !empty($allpaymntdate[$i - 1])) {
                            $paymentDate = implode(',', $allpaymntdate[$i - 1]);
                        }

                        $rowData = ($i == 1) ? $operatorData : $blankOperatorData;
                        $rowData = array_merge($rowData, [$monthLabel, $optr_rate, $paymentStatus, $paymentDate ?? 'N/A', $statusall, $data]);
                        fputcsv($file, $rowData);
                    }

                    $sl++;
                }
            } else {
                $paymentInfo = getOperatorPaymentInfo($con, $fetch->operatorid);

                $fromdateRaw   = $paymentInfo['fromdate'];
                $todateRaw     = $paymentInfo['todate'];
                $totalmonths   = $paymentInfo['totalmonths'];
                $optr_rate     = $paymentInfo['operator_rate'];
                $totpaidmonth  = $paymentInfo['paid_months'];
                $allpaymntdate = $paymentInfo['payment_dates'];

                $nextmonth = "";
                $operatorData = array($sl, $oprtr, $fetch->operatorfathername, date($con_datefomat, strtotime($fetch->operatordob)), $fetch->operatorcontact, $fetch->operatoraddrs, $fetch->operatormsg, $fullname, date($con_datefomat, strtotime($fetch->createdon)) . " " . date('h:i:s', strtotime($fetch->createdon)), $org, $project, $subproject, $state, $district, $block, $gpname, $villagename, $habitat, $unit, $unithandover, $unitassigned, $unitdata['totalUnitassgn'], $unitdata['totalUnitavlble'], $fromdate, $todate, $paymode, $aadharno, $panno, $subtypes, $benefname, $acctype, $accntno, $banknm, $branchnm, $bankifsc, $relationship);
                $blankOperatorData = array_fill(0, count($operatorData), '');

                for ($i = 1; $i <= $totalmonths + 1; $i++) {
                    if ($i == 1) $PaymentMonth = $fromdateRaw;
                    else $PaymentMonth = date('d-m-Y', strtotime('+1 month', strtotime($nextmonth)));
                    $nextmonth = $PaymentMonth;

                    $formateddate = explode("-", $PaymentMonth);
                    $yearname = $formateddate[0];
                    $monthname = $month[$formateddate[1]];
                    $monthLabel = $monthname . '-' . $yearname;

                    $paymentStatus = ($totpaidmonth >= $i) ? 'PAID' : 'UNPAID';
                    $paymentDate = '';
                    if ($totpaidmonth > 0 && $i <= $totpaidmonth && !empty($allpaymntdate[$i - 1])) {
                        $paymentDate = implode(',', $allpaymntdate[$i - 1]);
                    }

                    $rowData = ($i == 1) ? $operatorData : $blankOperatorData;
                    $rowData = array_merge($rowData, [$monthLabel, $optr_rate, $paymentStatus, $paymentDate ?? 'N/A', $statusall, $data]);
                    fputcsv($file, $rowData);
                }

                $sl++;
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
function getOperatorPaymentInfo($con, $optrid)
{
    $projectid = '';
    $subprojectid = '';
    $fromdate = '';
    $todate = '';
    $totalmonths = 0;
    $optr_rate = "";
    $totpaidmonth = 0;
    $allpaymntdate = [];

    $sqlfordate = "SELECT prjid, subprjid, fromdate, todate FROM `prj_optr_prjdetails` WHERE optrid='$optrid'";

    $paydates = mysqli_query($con, $sqlfordate);

    if (mysqli_num_rows($paydates) > 0) {
        $paystartdate = mysqli_fetch_object($paydates);

        $projectid    = $paystartdate->prjid;
        $subprojectid = $paystartdate->subprjid;
        $fromdate     = $paystartdate->fromdate;
        $todate       = $paystartdate->todate;

        $ts1 = strtotime($fromdate);
        $ts2 = strtotime($todate);

        $year1  = date('Y', $ts1);
        $year2  = date('Y', $ts2);
        $month1 = date('m', $ts1);
        $month2 = date('m', $ts2);

        $totalmonths = (($year2 - $year1) * 12) + ($month2 - $month1);
    }

    if ($projectid && $subprojectid) {
        $sql2 = "SELECT optrrate FROM `prj_optr_rate` WHERE operatorid='$optrid' AND projectid='$projectid' AND subprojectid='$subprojectid' AND status='1'";

        $fetchrate2 = mysqli_query($con, $sql2);
        $total2 = mysqli_num_rows($fetchrate2);
        if ($total2 == 1) {
            $optrratedate2 = mysqli_fetch_object($fetchrate2);
            $optr_rate = $optrratedate2->optrrate;
            $totpaidmonth = optrTotalPaidMonth($optrid, $optr_rate);
            $allpaymntdate = optrPaymentDate($optrid);
        } else {
            $optr_rate = 0;
            $totpaidmonth = optrTotalPaidMonth($optrid, $optr_rate);
            if ($totpaidmonth == "" || $totpaidmonth == null || $totpaidmonth == 0) {
                $totpaidmonth = 0;
            }
        }
    }

    return [
        'fromdate'      => $fromdate,
        'todate'        => $todate,
        'totalmonths'   => $totalmonths,
        'operator_rate' => $optr_rate,
        'paid_months'   => $totpaidmonth,
        'payment_dates' => $allpaymntdate
    ];
}
?>
