<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'witness_all_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Case Number", "Case Id", "Case Type", "State", "Court", "Party Name", "Registration Date", "Party Type", "Responsible Person", "Party Phone Number", "Party Email Id", "Party Address", "Witness Type", "Witness Name", "Witness Phone Number", "Witness Email Id", "Witness Address", "Created By", "Creation Date", "Status", "Status Details");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$wtness_type = $_POST['wtness_type'];
$_SESSION['wtness_type'] = $wtness_type;
$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "apprv_wtnss") {
    $url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = 1;

        while ($fetch = mysqli_fetch_object($statement)) {
            $stat = $fetch->status;
            $stage_no = $fetch->stage_no;
            $dt1 = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt1));
            $dtntm = explode(" ", $dt1);
            $histry_dtls = "leg_crt_wtnss_history_dtls";
            $refcol_nm = "crt_wtnss_id";
            $refid = $fetch->id;
            $refcolmn = "check_status";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $tblid = "id";
            $approver_array = [];
            $dtlsapprovercol = "created_by";
            $hstg_nm = "stage_no";
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $histry_dtls, $refcol_nm, $refid, $refcolmn, $hstg_nm);
			$approver_array[] = $employeeid;

            if ($stat == 0) {
                $status = 'Request Raised';
                $color = 'color:orange';
            } else {
                $getfield = "remarks";
                $status = getstatus($con, $histry_dtls, $refcol_nm, $refid, $getfield, $refcolmn);
                $color = 'color:green';
            }
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $histry_dtls, $refcol_nm, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'leg_crt_wtnss_history_dtls', 'crt_wtnss_id', $refid, $stat, 'created_by', 'check_status');
                $color1 = 'color:Green';
            }

            $prtytp = mysqli_query($con, "SELECT DISTINCT f.id AS witness_id, m.id AS case_detail_id, m.prty_type AS crtid, d.party_type FROM leg_crt_witness AS f INNER JOIN leg_create_party AS m ON f.party_nm = m.id INNER JOIN leg_party_type AS d ON m.prty_type = d.id WHERE f.id = $refid ");

            if (mysqli_num_rows($prtytp) > 0) {
                $fetche_prtytp = mysqli_fetch_object($prtytp);
                $prty_tp = $fetche_prtytp->party_type;
            } else {
                $prty_tp = "No data found.";
            }

            $emps = mysqli_query($con, "SELECT DISTINCT f.id AS prtrspnblprsn, m.id, m.rspnsble_prsn FROM leg_crt_witness as f INNER JOIN leg_create_party as m on f.party_nm = m.id WHERE f.id = $refid ");

            if ($emps && mysqli_num_rows($emps) > 0) {
                $fetche = mysqli_fetch_object($emps);
                $rspnsbl_prsn = $fetche->rspnsble_prsn;
            } else {
                $rspnsbl_prsn = "No data found.";
            }

            $emps = mysqli_query($con, "SELECT DISTINCT f.id AS prtphno, m.id, m.phone_no FROM leg_crt_witness as f INNER JOIN leg_create_party as m on f.party_nm = m.id WHERE f.id = $refid ");

            if ($emps && mysqli_num_rows($emps) > 0) {
                $fetche = mysqli_fetch_object($emps);
                $prty_phno = $fetche->phone_no;
            } else {
                $prty_phno = "No data found.";
            }

            $emps = mysqli_query($con, "SELECT DISTINCT f.id AS prtmlid, m.id, m.prty_email_id FROM leg_crt_witness as f INNER JOIN leg_create_party as m on f.party_nm = m.id WHERE f.id = $refid ");

            if ($emps && mysqli_num_rows($emps) > 0) {
                $fetche = mysqli_fetch_object($emps);
                $prty_emlid = $fetche->prty_email_id;
            } else {
                $prty_emlid = "No data found.";
            }

            $emps = mysqli_query($con, "SELECT DISTINCT f.id AS prtyaddrss, m.id, m.prty_addrss FROM leg_crt_witness as f INNER JOIN leg_create_party as m on f.party_nm = m.id WHERE f.id = $refid ");

            if ($emps && mysqli_num_rows($emps) > 0) {
                $fetche = mysqli_fetch_object($emps);
                $prty_addrs = $fetche->prty_addrss;
            } else {
                $prty_addrs = "No data found.";
            }

            $wtnssqry = "SELECT DISTINCT f.wtnss_name, f.wtnss_ph_no, f.wtnss_email_id, f.wtnss_addrss, m.witness_type FROM leg_crt_witness_dtls AS f INNER JOIN leg_witness_type AS m ON f.wtnss_type = m.id WHERE f.wtnss_dtls_id  = $refid";

            $wtnssdtls = mysqli_query($con, $wtnssqry);

            $witness_types = [];
            $witness_names = [];
            $witness_phone_numbers = [];
            $witness_emails = [];
            $witness_addresses = [];

            if ($wtnssdtls && mysqli_num_rows($wtnssdtls) > 0) {
                while ($fetche = mysqli_fetch_object($wtnssdtls)) {  // Fetch multiple rows
                    $witness_types[] = isset($fetche->witness_type) ? $fetche->witness_type : "N/A";
                    $witness_names[] = isset($fetche->wtnss_name) ? $fetche->wtnss_name : "N/A";
                    $witness_phone_numbers[] = isset($fetche->wtnss_ph_no) ? $fetche->wtnss_ph_no : "N/A";
                    $witness_emails[] = isset($fetche->wtnss_email_id) ? $fetche->wtnss_email_id : "N/A";
                    $witness_addresses[] = isset($fetche->wtnss_addrss) ? $fetche->wtnss_addrss : "N/A";
                }
            } else {
                $witness_types[] = $witness_names[] = $witness_phone_numbers[] = $witness_emails[] = $witness_addresses[] = "No data found.";
            }

            // Convert arrays to comma-separated strings
            $wtnsstp = implode(", ", $witness_types);
            $wtnss_nm = implode(", ", $witness_names);
            $wtnss_ph_no = implode(", ", $witness_phone_numbers);
            $wtnss_email_id = implode(", ", $witness_emails);
            $wtnss_addrss = implode(", ", $witness_addresses);

            if ($wtness_type == 'pending') {
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values)) {
                    $data = array($i, $fetch->case_no, $fetch->case_id, $fetch->case_type, $fetch->sname, $fetch->court_name, $fetch->party_name, $fetch->regd_date, $prty_tp, $rspnsbl_prsn, $prty_phno, $prty_emlid, $prty_addrs, $wtnsstp, $wtnss_nm, $wtnss_ph_no, $wtnss_email_id, $wtnss_addrss, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1], $status, $data);
                    fputcsv($file, $data);
                    $i++;
                }
            } else {
                $data = array($i, $fetch->case_no, $fetch->case_id, $fetch->case_type, $fetch->sname, $fetch->court_name, $fetch->party_name, $fetch->regd_date, $prty_tp, $rspnsbl_prsn, $prty_phno, $prty_emlid, $prty_addrs, $wtnsstp, $wtnss_nm, $wtnss_ph_no, $wtnss_email_id, $wtnss_addrss, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1], $status, $data);
                fputcsv($file, $data);
                $i++;
            }
        }
    }
}

fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();
