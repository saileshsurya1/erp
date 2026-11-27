<?php

require_once('../../config.php');
$filename = 'Journal_byme_excelAll.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Ref No.", "Entered By Empcode", "Employee Type", "Project Coordinator",  "Organisation", "Project Name", "Message", "Expense For Employee Code", "Department Head", "Bill Milestone", "Expense Date", "Expense Sheet No.", "Expense For", "Total amount", "Created By", "Created On", "Status Details");
fputcsv($file, $column_headers);

$tabid = $_GET['id'];

$sessionid = $_GET['empid'];

$statusMapping = array(
      '0' => 'Pending',
      '1' => 'approval',
      '2' => 'cancel',
      '3' => 'recheck'
);

if (($_GET['from_date'] != '' || $_GET['to_date'] != '' || $_GET['rqst_fr'] != '' || $_GET['rqst_by'] != '' || $_GET['shtno'] != '' || $_GET['req_no'] != '' || $_GET['searchTamnt'] != '' || $_GET['altbsurch'] != '')) {
      $rqst_fr = mysqli_real_escape_string($con, $_GET['rqst_fr']);
      $rqst_by = mysqli_real_escape_string($con, $_GET['rqst_by']);
      $req_no = mysqli_real_escape_string($con, $_GET['req_no']);
      $shtno = mysqli_real_escape_string($con, $_GET['shtno']);
      $total_amount = mysqli_real_escape_string($con, $_GET['searchTamnt']);
      $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);

      $query = " AND (created_on LIKE '%" . $altbsurch . "%' OR created_on LIKE '%" . $altbsurch .
            "%' OR employee_name LIKE '%" . $altbsurch . "%' OR shtno LIKE '%" . $altbsurch . "%' OR total_amount LIKE '%" . $altbsurch . "%' OR entered_by LIKE '%" . $altbsurch . "%' OR ref_no LIKE '%" . $altbsurch . "%')";

      if (isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != '') {

            $date1 = date("Y-m-d", strtotime($_GET['from_date']));
            $date2 = date("Y-m-d", strtotime($_GET['to_date']));
            $dates .= " AND CAST(`created_on` AS DATE) >= '$date1' AND CAST(`created_on` AS DATE) <= '$date2'";
      } else {
            $dates = "";
      }
      if ($tabid == '10') {

            $result = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `employee_name` LIKE '%$rqst_fr%' AND `entered_by` LIKE '%$rqst_by%' AND `ref_no` LIKE '%$req_no%' AND `shtno` LIKE '%$shtno%' $dates AND `status` = '1' AND `entered_by` ='$sessionid' $query ORDER BY id DESC");
      } else if ($tabid == '2' || $tabid == '0' || $tabid == '3') {

            $result = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `employee_name` LIKE '%$rqst_fr%' AND `entered_by` LIKE '%$rqst_by%' AND `ref_no` LIKE '%$req_no%' AND `shtno` LIKE '%$shtno%' $dates AND `status` = '1' AND `entered_by` ='$sessionid' $query ORDER BY id DESC");
      } else {

            $result = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `employee_name` LIKE '%$rqst_fr%' AND `entered_by` LIKE '%$rqst_by%' AND `ref_no` LIKE '%$req_no%' AND `shtno` LIKE '%$shtno%' $dates AND `status` = '1' AND `entered_by` ='$sessionid' $query ORDER BY id DESC");
      }
} else {
      if ($tabid == '10') {

            $result = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `status` = '1' and `entered_by`='$sessionid' ORDER BY `id` DESC");
      } else if ($tabid == '1') {
            $result = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `status`='1'  and `entered_by`='$sessionid' AND `finl_aprvl`='1'");
      } else if ($tabid == '0') {
            $result = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `status`='1'  and `entered_by`='$sessionid' AND `finl_aprvl` IN ('0','9')");
      } else if ($tabid == '2') {
            $result = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `entered_by` = '$sessionid' AND `finl_aprvl` = '2'");
      } else if ($tabid == '3') {
            $result = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `status`='1'  and `entered_by`='$sessionid' AND `finl_aprvl`='3'");
      } else {

            $result = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `status` = '1'
    ORDER BY `id` DESC");
      }
}
$total_results = mysqli_num_rows($result);
if ($total_results == 0) {
      $Error_message = "NO RECORDS FOUND.";
} else {
      $i = 1;
      while ($fetch = mysqli_fetch_object($result)) {
            $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` where id='$sessionid' and status='1'");
            $fetchqwerty = mysqli_fetch_object($sqlqwerty);

            $statusdetails = '';
            $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
            $mstrdata = mysqli_fetch_object($expfordetail);
            $emp_type = $mstrdata->emp_type;
            $prj_co = $mstrdata->prj_co;
            $dept_head = $mstrdata->dept_head;
            if ($fetch->is_new == '1') {
                  $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$fetch->id' ORDER BY `id` DESC");
                  $fetchqapprv = mysqli_fetch_object($sql);
                  if ($emp_type == "0") {
                        $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                        $frstapprvrid = $fetchqwerty->id;
                        $frstapprvr = $fetchqwerty->fullname;
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                        $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                        $sectapprvrid = $secfetchqwerty->id;
                        $sectapprvr = $secfetchqwerty->fullname;
                  } else {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                        $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                        $sectapprvrid = $secfetchqwerty->id;
                        $sectapprvr = $secfetchqwerty->fullname;
                  }

                  if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $fetch->finl_aprvl == '0') {
                        $statusdetails .= 'Pending with ' . $frstapprvr;
                  }
                  if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $fetch->finl_aprvl == '0') {

                        $statusdetails .= 'Pending with' .
                              $sectapprvr;
                  }
                  if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                        $statusdetails .= 'Pending with ' .
                              $sectapprvr;
                  }
                  if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                        $statusdetails .= 'Pending with ' .
                              $sectapprvr;
                  }

                  // Wrong code below one #sree // 05-11-2024
                  // if ($fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                  //      $statusdetails .= 'Pending with Sasmita Pradhan';
                  // }
                  if ($fetch->organisation != "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                        $statusdetails .= 'Pending with Sasmita Pradhan';
                  }
                  if ($fetch->organisation == "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                        $statusdetails .= 'Pending with Rahul Sharma';
                  }
                  //   // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024
                  if ($fetchqapprv->aprvl_stg == "9" && $fetch->finl_aprvl == '9') {
                        $statusdetails .= '<span style="color:red">Pending with Kamlesh K Singh </span>';
                  }

                  if ($fetch->finl_aprvl == '1') {
                        $statusdetails .= 'Approved';
                  } else if ($fetch->finl_aprvl == '2') {
                        $statusdetails .= 'Cancelled';
                  } else if ($fetch->finl_aprvl == '3') {
                        $statusdetails .= 'Rechecked';
                  }
            } else {

                  $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id'");
                  $fetchqapprv = mysqli_fetch_object($sql);
                  if ($emp_type == "0") {
                        $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                        $frstapprvrid = $fetchqwerty->id;
                        $frstapprvr = $fetchqwerty->fullname;
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                        $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                        $sectapprvrid = $secfetchqwerty->id;
                        $sectapprvr = $secfetchqwerty->fullname;
                  } else {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                        $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                        $sectapprvrid = $secfetchqwerty->id;
                        $sectapprvr = $secfetchqwerty->fullname;
                  }

                  if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetch->finl_aprvl == '0') {
                        $statusdetails .= 'Pending with ' .
                              $frstapprvr;
                  }
                  if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                        $statusdetails .= 'Pending with ' .
                              $sectapprvr;
                  }

                  if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                        $statusdetails .= 'Pending with' .
                              $sectapprvr;
                  }
                  // Wrong code below one #sree // 05-11-2024
                  // if ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                  //      $statusdetails .= 'Pending with Sasmita Pradhan';
                  // }
                  if ($fetch->organisation != "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                        $statusdetails .= 'Pending with Sasmita Pradhan';
                  }
                  if ($fetch->organisation == "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                        $statusdetails .= 'Pending with Rahul Sharma';
                  }
                  //   // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024
                  if ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "1" && $fetch->finl_aprvl == '9') {
                        $statusdetails .= '<span style="color:red">Pending with Kamlesh K Singh </span>';
                  }
                  
                  if ($fetch->finl_aprvl == '1') {
                        $statusdetails .= 'Approved';
                  } else if ($fetch->finl_aprvl == '2') {
                        $statusdetails .= 'Cancelled';
                  } else if ($fetch->finl_aprvl == '3') {
                        $statusdetails .= 'Rechecked';
                  }
            }
            if (isset($_GET['empid'])) {
                  $orgisatn = $fetch->organisation;
                  if ($orgisatn != '' || $orgisatn != 0) {
                        $orgnm = mysqli_query($con, "select * from prj_organisation where `status`='1' and id='$orgisatn'");
                        $orgdetl = mysqli_fetch_object($orgnm);
                        $orgname = $orgdetl->organisation;
                  } else {
                        $orgname = "N/A";
                  }
            }

            if (isset($_GET['empid'])) {
                  $projectid = $fetch->project;
                  $sqlprojnm = mysqli_query($con, "select pname,id from `prj_project` where id='$projectid' and status='1'");
                  $fetchprojnm = mysqli_fetch_object($sqlprojnm);
                  $pname = $fetchprojnm->pname;
            }

            if (isset($_GET['empid'])) {
                  if ($dept_head != 0) {
                        $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$dept_head'");
                        $deptheadname = mysqli_fetch_object($sqlqwerty);
                        $dept_headnm = $deptheadname->fullname;
                  } else {
                        $dept_headnm = "NA";
                  }
            }


            $data = array(
                  $i,
                  $fetch->ref_no,
                  $fetch->entered_by_empcode,
                  $mstrdata->emp_type,
                  $mstrdata->prj_co,
                  $orgdetl->organisation,
                  $fetchprojnm->pname,
                  $fetch->msg,
                  $fetch->enteredfor_empcode,
                  $dept_headnm,
                  $fetch->billing_milestone,
                  $fetch->dt,
                  $fetch->shtno,
                  $fetchqwerty->fullname,
                  $fetch->total_amount,
                  $fetchqwerty->fullname,
                  $fetch->created_on,
                  $statusdetails
            );
            fputcsv($file, $data);
            $i++;
      }

      // Sl.No.", "Ref No.", "Entered By Empcode", "Employee Type", "Project Coordinator",  "Organisation","Message","Expense For Employee Code","Department Head","Bill Milestone","Expense Date", "Expense Sheet No.", "Expense For", "Total amount", "Created By", "Created On", "Status Details
}
fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();
