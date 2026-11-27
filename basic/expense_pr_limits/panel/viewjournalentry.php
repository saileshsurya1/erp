<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification 
?>
<?php
if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
      $ip = $_SERVER['HTTP_CLIENT_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
      $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
} else {
      $ip = $_SERVER['REMOTE_ADDR'];
}
$ipaddr = $ip;
?>
<?php
$referrer = basename($_SERVER['HTTP_REFERER']);

$dt = date("Y-m-d H:i:s");
if (isset($_POST['updatesbmt'])) // Add query      
{
      
      $referrer = $_POST['referrer'];
      $id = $_GET['id'];
      $jrnlid = $id;
      $modify_by = $_SESSION['ERP_SESS_ID'];
      $dt = date("Y-m-d H:i:s");
      $designation = mysqli_real_escape_string($con, $_POST['designation']);
      $totlamnt = mysqli_real_escape_string($con, $_POST['total_amount']);
      $aprvstatus = mysqli_real_escape_string($con, $_POST['aprvstatus']);
      $organstn = mysqli_real_escape_string($con, $_POST['organstn']);
      $empnm = mysqli_real_escape_string($con, $_POST['empnm']);
      $created_by = mysqli_real_escape_string($con, $_POST['created_by']);
      $created_on = mysqli_real_escape_string($con, $_POST['created_on']);
      $project = mysqli_real_escape_string($con, $_POST['project']);
      $dte = mysqli_real_escape_string($con, $_POST['dt']);
      $dte = date('Y-m-d', strtotime($dte));
      $appv_res = mysqli_real_escape_string($con, $_POST['appv_res']);
      if ($organstn == "5") {
            $commempid = array("740");   // Commercial Dept Approval IDs
      } else {
            $commempid = array("536");   // Commercial Dept Approval IDs
      }
      if ($data->organisation == "5") {
            $comempid = "740";   // Commercial Dept Approval IDs
      } else {
            $comempid = "536";   // Commercial Dept Approval IDs
      }
      $expjrnlexpndtre = mysqli_query($con, "SELECT expense_reasons FROM exp_journal_expenditure WHERE journal_id='$jrnlid'");
      $countexpndtre = mysqli_num_rows($expjrnlexpndtre);
      $rsn = 0;
      $designation = mysqli_real_escape_string($con, $_POST['designation']);
      for ($i = 0; $i < $countexpndtre; $i++) {
            $exp_dt =  mysqli_real_escape_string($con, $_POST['exp_dt'][$i]);
            $expresrsn =  mysqli_real_escape_string($con, $_POST['expres'][$i]);  //1 //3 expresdt 
            $expresrsndt =  mysqli_real_escape_string($con, $_POST['expresdt'][$i]);
            $expjrnlexpndtre1 = mysqli_query($con, "SELECT expense_reasons,expense_reasons_subgroup FROM exp_journal_expenditure WHERE `journal_id`='$jrnlid' AND `expense_reasons` = '$expresrsn' AND expense_reasons_subgroup='$expresrsndt'");
            $cnt = mysqli_num_rows($expjrnlexpndtre1);
            if ($cnt == 1) {
                  $rsn = 0;
            } else {
                  $rsn = 1;
                  break;
            }
      }

      $totlamnt = mysqli_real_escape_string($con, $_POST['total_amount']);
      $appendentry = mysqli_query($con, "INSERT INTO exp_jrnl_hstry(`journal_id`,`total_amount`,`modify_by`,`designation`,`updt_on`) VALUES ('$jrnlid','$totlamnt','$modify_by','$designation','$dt')");
      $last_id = mysqli_insert_id($con);
      $cntamount = count($_POST['amount']); //
      if ($rsn == 1) {
            for ($i = 0; $i < $cntamount; $i++) {
                  $exporg_id =  mysqli_real_escape_string($con, $_POST['exporg_id'][$i]);
                  $exp_dt1 =  mysqli_real_escape_string($con, $_POST['exp_dt'][$i]);
                  $amount1 =  mysqli_real_escape_string($con, $_POST['amount'][$i]);
                  $expresdt1 =  mysqli_real_escape_string($con, $_POST['expresdt'][$i]);
                  $expres1 =  mysqli_real_escape_string($con, $_POST['expres'][$i]);
                  $attach1 =  mysqli_real_escape_string($con, $_POST['attach'][$i]);
                  $remark1 =  mysqli_real_escape_string($con, $_POST['remark'][$i]);
                  $appendentry = mysqli_query($con, "INSERT INTO exp_journal_append_hstry(`jid`,`jrnl_hsty_id`,`expn_dt`,`amnt`,`sub_rsn`,`rsn`) VALUES ('$jrnlid','$last_id','$exp_dt1','$amount1','$expresdt1','$expres1')");
                  $amntupdt = mysqli_query($con, "UPDATE exp_journal_expenditure SET `amount`='$amount1',`expense_reasons`='$expres1',`expense_reasons_subgroup`='$expresdt1',`exp_dt`='$exp_dt1',`remark`='$remark1' WHERE id='$exporg_id' AND journal_id='$jrnlid'");
            }
      } else {
            for ($i = 0; $i < $cntamount; $i++) {
                  // new data after modification----- 
                  $exporg_id =  mysqli_real_escape_string($con, $_POST['exporg_id'][$i]);
                  $exp_dt1 =  mysqli_real_escape_string($con, $_POST['exp_dt'][$i]);
                  $amount1 =  mysqli_real_escape_string($con, $_POST['amount'][$i]);
                  $expresdt1 =  mysqli_real_escape_string($con, $_POST['expresdt'][$i]);
                  $expres1 =  mysqli_real_escape_string($con, $_POST['expres'][$i]);
                  $attach1 =  mysqli_real_escape_string($con, $_POST['attach'][$i]);
                  $remark1 =  mysqli_real_escape_string($con, $_POST['remark'][$i]);
                  $appendentry = mysqli_query($con, "INSERT INTO exp_journal_append_hstry(`jid`,`jrnl_hsty_id`,`expn_dt`,`amnt`,`sub_rsn`,`rsn`) VALUES ('$jrnlid','$last_id','$exp_dt1','$amount1','$expresdt1','$expres1')");
                  $amntupdt = mysqli_query($con, "UPDATE exp_journal_expenditure SET `amount`='$amount1',`expense_reasons`='$expres1',`expense_reasons_subgroup`='$expresdt1',`exp_dt`='$exp_dt1',`remark`='$remark1' WHERE id='$exporg_id' AND journal_id='$jrnlid'");
            }
      }
      $amntupdt = mysqli_query($con, "UPDATE `exp_journal_entry` SET `total_amount`='$totlamnt' WHERE id='$jrnlid'");
      $sessionid = $_SESSION['ERP_SESS_ID'];
      $mainchk = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `status`='1'  AND id='$id'");
      $data = mysqli_fetch_object($mainchk);
      $approv = $data->apprvl_stg;
      $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$data->employee_name'");
      $mstrdata = mysqli_fetch_object($expfordetail);
      $emp_type = $mstrdata->emp_type;
      $prj_co = $mstrdata->prj_co;
      $dept_head = $mstrdata->dept_head;
      $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id'");
      $fetchqapprv = mysqli_fetch_object($sql);
      $nsql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$id' ORDER BY `id` DESC");
      $nfetchqapprv = mysqli_fetch_object($nsql);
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
      if ($data->is_new == '1') {
            if ($nfetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $frstapprvrid == $modify_by) {
                  // $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 1, 'Modified and Approved', '$modify_by','$created_on')");  #Wrong codding for created on date #sree changed 07-11-2024
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 1, 'Modified and Approved', '$modify_by','$dt')");
                  $status_type = "Modified and Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $dept_head, "expense/panel/journalrequest.php", $modify_by);
            }
            if ($nfetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $sectapprvrid == $modify_by) {
                  // $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 2, 'Modified and Approved', '$modify_by','$created_on')"); #Wrong codding for created on date #sree changed 07-11-2024
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 2, 'Modified and Approved', '$modify_by','$dt')");
                  $status_type = "Modified and Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, "536", "expense/panel/journalrequest.php", $modify_by);
            }
            if ($nfetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $sectapprvrid == $modify_by) {
                  // $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 2, 'Modified and Approved', '$modify_by','$created_on')"); #Wrong codding for created on date #sree changed 07-11-2024
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 2, 'Modified and Approved', '$modify_by','$dt')");
                  $status_type = "Modified and Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $comempid, "expense/panel/journalrequest.php", $modify_by);
            }
            if ($nfetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $sectapprvrid == $modify_by) {
                  // $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 2, 'Modified and Approved', '$modify_by','$created_on')"); #Wrong codding for created on date #sree changed 07-11-2024
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 2, 'Modified and Approved', '$modify_by','$dt')");
                  $status_type = "Modified and Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $comempid, "expense/panel/journalrequest.php", $modify_by);
            }

            // if ($nfetchqapprv->aprvl_stg == "2" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
            //       $comm = 1;
            //       $orgn = $_POST['orgnstn'];
            //       $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 3, 'Modified and Approved', '$modify_by','$created_on')");
            //       $query = mysqli_query($con, "SELECT * from `exp_journal_entry` WHERE `id`='$id'");
            //       $fetch = mysqli_fetch_object($query);
            //       $dt = $fetch->dt;
            //       $employee_name = $fetch->employee_name;
            //       $typ = 'credit';
            //       $tblename = 'exp_journal_entry';
            //       $organisation = $fetch->organisation;
            //       $project = $fetch->project;
            //       $created_by = $fetch->created_by;
            //       $created_on = $fetch->created_on;

            //       //for head statement...
            //       $hdstmt_employeefor_code = $fetch->enteredfor_empcode;
            //       $hdstmt_dt = $fetch->dt;
            //       $hdstmt_employee_name = $fetch->employee_name;
            //       $hdstmt_typ = 'credit';
            //       $hdstmt_tblename = 'exp_journal_entry';
            //       $hdstmt_organisation = $fetch->organisation;
            //       $hdstmt_project = $fetch->project;
            //       $hdstmt_subproject = $fetch->subproject;
            //       $hdstmt_created_by = $fetch->created_by;
            //       $hdstmt_created_on = $fetch->created_on;

            //       $query = mysqli_query($con, "SELECT * from `exp_journal_expenditure` WHERE `journal_id`='$id'");
            //       while ($fetch = mysqli_fetch_object($query)) {
            //             $amount = $fetch->amount;
            //             $expense_reason = $fetch->expense_reasons;
            //             $expredt = $fetch->expense_reasons_subgroup;

            //             //for head statement
            //             $hdstmt_amount = $fetch->amount;
            //             $hdstmt_expense_reason = $fetch->expense_reasons;

            //             $appendentry = mysqli_query($con, "INSERT INTO exp_employee_ledger(`dt`,`empname`,`amount`,`amnttyp`,`tblnm`,`refid`,`org`,`projectnm`,`expense_reasons`,`expense_reasons_subgroup`,`created_by`,`created_on`) VALUES ('$dt','$employee_name','$amount','credit','$tblename','$id','$organisation','$project','$expense_reason','$expredt','$created_by','$created_on')");
            //             $appendentry = mysqli_query($con, "INSERT INTO `exp_head_stmt` (`refid`, `enteredfor`, `enteredfor_empcode`, `project`, `subproject`, `expense_reasons`, `dt`, `organisation`, `amount`, `amnttyp`, `tblnm`, `created_by`, `created_on`) VALUES ('$id', '$hdstmt_employee_name', '$hdstmt_employeefor_code', '$hdstmt_project', '$hdstmt_subproject', '$hdstmt_expense_reason', '$hdstmt_dt', '$hdstmt_organisation', '$hdstmt_amount', '$hdstmt_typ', '$hdstmt_tblename', '$hdstmt_created_by', '$hdstmt_created_on')");
            //       }
            //       $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1' WHERE `status`='1'  AND id='$id'");
            //       $status_type = "Modified and Approved";
            //       $notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
            //       sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, $data->created_by, "expense/panel/journalrequest.php", $sessionid);
            // }  // Old Code commented as new one is below update code #sree

            //#sree Need modify hear 29-10-2024
		if ($nfetchqapprv->aprvl_stg == "2" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
			$comm = 1;
			$orgn = $_POST['orgnstn'];
			// $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 9, 'Modified and Approved', '$modify_by','$created_on')"); #Wrong codding for created on date #sree changed 07-11-2024
			$datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 9, 'Modified and Approved', '$modify_by','$dt')");

			$jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='9' WHERE `status`='1'  AND id='$id'");
			$status_type = "Modified and Approved";
			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, 1, "expense/panel/journalrequest.php", $sessionid);
		}
		if ($nfetchqapprv->aprvl_stg == "9" && ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '895')) { // Created a new statge for Final Approve K.K sir (29-10-2024 Sree)
			$test = 3;

			// $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 3, 'Modified and Approved', '$sid','$created_on')"); #Wrong codding for created on date #sree changed 07-11-2024
			$datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 3, 'Modified and Approved', '$sid','$dt')");

			$jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1' WHERE `status`='1'  AND id='$id'");

			$query = mysqli_query($con, "SELECT * from `exp_journal_entry` WHERE `id`='$id'");
                  $fetch = mysqli_fetch_object($query);
                  $dt = $fetch->dt;
                  $employee_name = $fetch->employee_name;
                  $typ = 'credit';
                  $tblename = 'exp_journal_entry';
                  $organisation = $fetch->organisation;
                  $project = $fetch->project;
                  $created_by = $fetch->created_by;
                  // $created_on = $fetch->created_on;    // this is again assigned as same varible old query #sree Changed on 07-11-2024
                  $Reqst_created_on = $fetch->created_on; 

                  //for head statement...
                  $hdstmt_employeefor_code = $fetch->enteredfor_empcode;
                  $hdstmt_dt = $fetch->dt;
                  $hdstmt_employee_name = $fetch->employee_name;
                  $hdstmt_typ = 'credit';
                  $hdstmt_tblename = 'exp_journal_entry';
                  $hdstmt_organisation = $fetch->organisation;
                  $hdstmt_project = $fetch->project;
                  $hdstmt_subproject = $fetch->subproject;
                  $hdstmt_created_by = $fetch->created_by;
                  $hdstmt_created_on = $fetch->created_on;

                  $query = mysqli_query($con, "SELECT * from `exp_journal_expenditure` WHERE `journal_id`='$id'");
                  while ($fetch = mysqli_fetch_object($query)) {
                        $amount = $fetch->amount;
                        $expense_reason = $fetch->expense_reasons;
                        $expredt = $fetch->expense_reasons_subgroup;

                        //for head statement
                        $hdstmt_amount = $fetch->amount;
                        $hdstmt_expense_reason = $fetch->expense_reasons;

                        $appendentry = mysqli_query($con, "INSERT INTO exp_employee_ledger(`dt`,`empname`,`amount`,`amnttyp`,`tblnm`,`refid`,`org`,`projectnm`,`expense_reasons`,`expense_reasons_subgroup`,`created_by`,`created_on`) VALUES ('$dt','$employee_name','$amount','credit','$tblename','$id','$organisation','$project','$expense_reason','$expredt','$created_by','$Reqst_created_on')");
                        $appendentry = mysqli_query($con, "INSERT INTO `exp_head_stmt` (`refid`, `enteredfor`, `enteredfor_empcode`, `project`, `subproject`, `expense_reasons`, `dt`, `organisation`, `amount`, `amnttyp`, `tblnm`, `created_by`, `created_on`) VALUES ('$id', '$hdstmt_employee_name', '$hdstmt_employeefor_code', '$hdstmt_project', '$hdstmt_subproject', '$hdstmt_expense_reason', '$hdstmt_dt', '$hdstmt_organisation', '$hdstmt_amount', '$hdstmt_typ', '$hdstmt_tblename', '$hdstmt_created_by', '$hdstmt_created_on')");
                  }
			$status_type = "Modify & Approved";
			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, $data->created_by, "expense/panel/journalrequest.php", $sid);
		}

      } else {
            if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetchqapprv->depthd_status == "0" && $frstapprvrid == $modify_by) {
                  $prjco = 1;
                  $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `pro_co_status`='0'");
                  $cnt = mysqli_num_rows($sql);
                  if ($cnt == 1) {
                        $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `pro_co_status`='1',`pro_co_id`='$sessionid',`pro_co_appv_dt`='$dt',`pro_co_apprv_rsn`='$appv_res',prjcr_ipaddr='$ipaddr' WHERE journal_id='$id' AND `pro_co_status`='0'");
                  }
                  $status_type = "Modified and Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, $dept_head, "expense/panel/journalrequest.php", $sessionid);
            } else if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $modify_by) {
                  $depthead = 1;
                  $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `pro_co_status`='1' AND `depthd_status`='0'");
                  $cnt = mysqli_num_rows($sql);
                  if ($cnt == 1) {
                        $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `depthd_status`='1',`depthd_id`='$sessionid',`depthd_appv_dt`='$dt',`depthd_apprv_rsn`='$appv_res',dpthd_ipaddr='$ipaddr' WHERE journal_id='$id' AND `pro_co_status`='1' AND `depthd_status`='0'");
                  }

                  $status_type = "Modified and Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, "536", "expense/panel/journalrequest.php", $sessionid);
            } else if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $modify_by) {
                  $depthead = 1;
                  $orgn = $_POST['orgnstn'];
                  $qry = mysqli_query($con, "UPDATE exp_journal_entry SET organisation='$orgn' WHERE `status`='1'  AND id='$id'");
                  $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id'");
                  $cnt = mysqli_num_rows($sql);
                  if ($cnt == 1) {
                        $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `depthd_status`='1',`depthd_id`='$sessionid',`depthd_appv_dt`='$dt',`depthd_apprv_rsn`='$appv_res',dpthd_ipaddr='$ipaddr' WHERE journal_id='$id' AND `depthd_status`='0'");
                  }

                  $status_type = "Modified and Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, "536", "expense/panel/journalrequest.php", $sessionid);
            } 
            
            // else if ($fetchqapprv->depthd_status == "1" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
            //       $comm = 1;
            //       $orgn = $_POST['orgnstn'];
            //       $qry = mysqli_query($con, "UPDATE exp_journal_entry SET organisation='$orgn' WHERE `status`='1'  AND id='$id'");
            //       $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");
            //       $cnt = mysqli_num_rows($sql);
            //       if ($cnt == 1) {
            //             $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `comm_emp_status`='1',`comm_emp_id`='$sessionid',`comm_emp_appv_dt`='$dt',`comm_emp_apprv_rsn`='$appv_res',comemp_ipaddr='$ipaddr'  WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");
            //             $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1' WHERE `status`='1'  AND id='$id'");
            //       }

            //       // for employee ledger...
            //       $query = mysqli_query($con, "SELECT * from `exp_journal_entry` WHERE `id`='$id'");
            //       $fetch = mysqli_fetch_object($query);
            //       $dt = $fetch->dt;
            //       $employee_name = $fetch->employee_name;
            //       $typ = 'credit';
            //       $tblename = 'exp_journal_entry';
            //       $organisation = $fetch->organisation;
            //       $project = $fetch->project;
            //       $created_by = $fetch->created_by;
            //       $created_on = $fetch->created_on;

            //       //for head statement...
            //       $hdstmt_employeefor_code = $fetch->enteredfor_empcode;
            //       $hdstmt_dt = $fetch->dt;
            //       $hdstmt_employee_name = $fetch->employee_name;
            //       $hdstmt_typ = 'credit';
            //       $hdstmt_tblename = 'exp_journal_entry';
            //       $hdstmt_organisation = $fetch->organisation;
            //       $hdstmt_project = $fetch->project;
            //       $hdstmt_subproject = $fetch->subproject;
            //       $hdstmt_created_by = $fetch->created_by;
            //       $hdstmt_created_on = $fetch->created_on;

            //       $query = mysqli_query($con, "SELECT * from `exp_journal_expenditure` WHERE `journal_id`='$id'");
            //       while ($fetch = mysqli_fetch_object($query)) {
            //             $amount = $fetch->amount;
            //             $expense_reason = $fetch->expense_reasons;
            //             $expredt = $fetch->expense_reasons_subgroup;

            //             //for head statement
            //             $hdstmt_amount = $fetch->amount;
            //             $hdstmt_expense_reason = $fetch->expense_reasons;

            //             $appendentry = mysqli_query($con, "INSERT INTO exp_employee_ledger(`dt`,`empname`,`amount`,`amnttyp`,`tblnm`,`refid`,`org`,`projectnm`,`expense_reasons`,`expense_reasons_subgroup`,`created_by`,`created_on`) VALUES ('$dt','$employee_name','$amount','credit','$tblename','$id','$organisation','$project','$expense_reason','$expredt','$created_by','$created_on')");
            //             $appendentry = mysqli_query($con, "INSERT INTO `exp_head_stmt` (`refid`, `enteredfor`, `enteredfor_empcode`, `project`, `subproject`, `expense_reasons`, `dt`, `organisation`, `amount`, `amnttyp`, `tblnm`, `created_by`, `created_on`) VALUES ('$id', '$hdstmt_employee_name', '$hdstmt_employeefor_code', '$hdstmt_project', '$hdstmt_subproject', '$hdstmt_expense_reason', '$hdstmt_dt', '$hdstmt_organisation', '$hdstmt_amount', '$hdstmt_typ', '$hdstmt_tblename', '$hdstmt_created_by', '$hdstmt_created_on')");
            //       }
            //       $status_type = "Modified and Approved";
            //       $notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
            //       sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, $data->created_by, "expense/panel/journalrequest.php", $sessionid);
            // } // Old Code commented as new one is below update code #sree

            //#sree Need modify hear 29-10-2024
            else if ($fetchqapprv->depthd_status == "1" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {  // Need modify hear 29-10-224
			$comm = 1;
			$orgn = $_POST['orgnstn'];
			$qry = mysqli_query($con, "UPDATE exp_journal_entry SET organisation='$orgn' WHERE `status`='1'  AND id='$id'");
			$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");
			$cnt = mysqli_num_rows($sql);
			if ($cnt == 1) {
				$sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `comm_emp_status`='1',`comm_emp_id`='$sessionid',`comm_emp_appv_dt`='$dt',`comm_emp_apprv_rsn`='$appv_res',comemp_ipaddr='$ipaddr'  WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");
				$jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='9' WHERE `status`='1'  AND id='$id'");
			}

			$status_type = "Modified and Approved";
			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, '1', "expense/panel/journalrequest.php", $sessionid);
		} else if ($data->finl_aprvl == "9" && $fetchqapprv->comm_emp_status == "1"  && ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '895')) {  // Created a new statge for Final Approve K.K sir (24-10-2024 Sree)
                  $comm = 1;
                  $orgn = $_POST['orgnstn'];
			$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='1'");
			$cnt = mysqli_num_rows($sql);
			if ($cnt == 1) {
				$sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `final_apv_status`='1',`final_apv_id`='$modify_by',`final_apv_dt`='$dt',`final_apv_msg`='$appv_res',final_apv_ipadrs='$ipaddr'  WHERE journal_id='$id' AND `comm_emp_status`='1'");

				$jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1' WHERE `status`='1'  AND id='$id'");

				$query = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `id`='$id'");
				$fetch = mysqli_fetch_object($query);

				// for employee ledger...
                        $query = mysqli_query($con, "SELECT * from `exp_journal_entry` WHERE `id`='$id'");
                        $fetch = mysqli_fetch_object($query);
                        $dt = $fetch->dt;
                        $employee_name = $fetch->employee_name;
                        $typ = 'credit';
                        $tblename = 'exp_journal_entry';
                        $organisation = $fetch->organisation;
                        $project = $fetch->project;
                        $created_by = $fetch->created_by;
                        // $created_on = $fetch->created_on;    // this is again assigned as same varible old query #sree Changed on 07-11-2024
                        $Reqst_created_on = $fetch->created_on; 
      
                        //for head statement...
                        $hdstmt_employeefor_code = $fetch->enteredfor_empcode;
                        $hdstmt_dt = $fetch->dt;
                        $hdstmt_employee_name = $fetch->employee_name;
                        $hdstmt_typ = 'credit';
                        $hdstmt_tblename = 'exp_journal_entry';
                        $hdstmt_organisation = $fetch->organisation;
                        $hdstmt_project = $fetch->project;
                        $hdstmt_subproject = $fetch->subproject;
                        $hdstmt_created_by = $fetch->created_by;
                        $hdstmt_created_on = $fetch->created_on;
      
                        $query = mysqli_query($con, "SELECT * from `exp_journal_expenditure` WHERE `journal_id`='$id'");
                        while ($fetch = mysqli_fetch_object($query)) {
                              $amount = $fetch->amount;
                              $expense_reason = $fetch->expense_reasons;
                              $expredt = $fetch->expense_reasons_subgroup;
      
                              //for head statement
                              $hdstmt_amount = $fetch->amount;
                              $hdstmt_expense_reason = $fetch->expense_reasons;
      
                              $appendentry = mysqli_query($con, "INSERT INTO exp_employee_ledger(`dt`,`empname`,`amount`,`amnttyp`,`tblnm`,`refid`,`org`,`projectnm`,`expense_reasons`,`expense_reasons_subgroup`,`created_by`,`created_on`) VALUES ('$dt','$employee_name','$amount','credit','$tblename','$id','$organisation','$project','$expense_reason','$expredt','$created_by','$Reqst_created_on')");
                              $appendentry = mysqli_query($con, "INSERT INTO `exp_head_stmt` (`refid`, `enteredfor`, `enteredfor_empcode`, `project`, `subproject`, `expense_reasons`, `dt`, `organisation`, `amount`, `amnttyp`, `tblnm`, `created_by`, `created_on`) VALUES ('$id', '$hdstmt_employee_name', '$hdstmt_employeefor_code', '$hdstmt_project', '$hdstmt_subproject', '$hdstmt_expense_reason', '$hdstmt_dt', '$hdstmt_organisation', '$hdstmt_amount', '$hdstmt_typ', '$hdstmt_tblename', '$hdstmt_created_by', '$hdstmt_created_on')");
                        }

				$status_type = "Modified & Approved";
				$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
				sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, $data->created_by, "expense/panel/journalrequest.php", $sid);
			}
		}
      }
      $msg = " Journal Expense modified ";
      //=======Dynamic redirect=========
      if ($referrer == "pendingapprovals.php") {
            echo '<script>alert("' . $msg . '"); window.location.replace("../../approvals/' . $referrer . '");</script>';
            exit();
      } else {
            echo "<script>";
            echo "window.history.go(-2)";
            echo "</script>";
      }
      //=======Dynamic redirect=========
}
?>
<!--  Approval  without modifications -->
<?php
if (isset($_POST['fapprv'])) {
      $created_on = date('Y-m-d H:i:s');
      $referrer = base64_decode($_POST['referrer']);
      $id = $_GET['id'];
      $sid = $_SESSION['ERP_SESS_ID'];
      $appv_res = mysqli_real_escape_string($con, $_POST['appv_res']);
      $modify_by = $_SESSION['ERP_SESS_ID'];
      $mainchk = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `status`='1'  AND id='$id'");
      $data = mysqli_fetch_object($mainchk);
      $approv = $data->apprvl_stg;

      if ($data->organisation == "5") {
            $commempid = array("740");   // Commercial Dept Approval IDs
      } else {
            $commempid = array("536");   // Commercial Dept Approval IDs
      }
      $mainchkch = mysqli_query($con, "SELECT h.id AS hid, h.emp_name,h.department_id, h.dept_head, h.ref_id, h.location_id,h.hierarchy_level, e.id, e.fullname, e.mstr_ref_id FROM `hr_employee_service_register` h, `mstr_emp` e WHERE e.`id` = h.`emp_name` AND h.`status`='1' AND `department_id`='9' AND h.hierarchy_level='1'");
      $datach = mysqli_fetch_object($mainchkch);
      if ($datach->ref_id == "0") {
            $comhid = $datach->id;
      } else if ($datach->ref_id != "0") {
            $mainchkch = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE `mstr_ref_id`='$datach->ref_id'");
            $datach = mysqli_fetch_object($mainchkch);
            $comhid = $datach->id;
      }
      $dt = date("Y-m-d H:i:s");
      $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$data->employee_name'");
      $mstrdata = mysqli_fetch_object($expfordetail);
      $emp_type = $mstrdata->emp_type;
      $prj_co = $mstrdata->prj_co;
      $dept_head = $mstrdata->dept_head;
      $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id'");
      $fetchqapprv = mysqli_fetch_object($sql);

      $nsql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$id' ORDER BY `id` DESC");
      $nfetchqapprv = mysqli_fetch_object($nsql);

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
      if ($data->organisation == "5") {
            $comempid = "740";   // Commercial Dept Approval IDs
      } else {
            $comempid = array("536");   // Commercial Dept Approval IDs
      }
      if ($data->is_new == '1') {
            if ($nfetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $frstapprvrid == $sid) {
                  $test = 1;
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 1, 'Approved', '$sid','$created_on')");
                  $status_type = "Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $dept_head, "expense/panel/journalrequest.php", $sid);
            }
            if ($nfetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $sectapprvrid == $sid) {
                  $test = 2;
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 2, 'Approved', '$sid','$created_on')");
                  $status_type = "Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $comempid, "expense/panel/journalrequest.php", $sid);
            }
            if ($nfetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $sectapprvrid == $sid) {
                  $test = 2;
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 2, 'Approved', '$sid','$created_on')");
                  $status_type = "Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $comempid, "expense/panel/journalrequest.php", $sid);
            }
            if ($nfetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $sectapprvrid == $sid) {
                  $test = 2;
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 2, 'Approved', '$sid','$created_on')");
                  $status_type = "Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $comempid, "expense/panel/journalrequest.php", $sid);
            }
            // if ($nfetchqapprv->aprvl_stg == "2" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
            //       $test = 3;
            //       $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 3, 'Approved', '$sid','$created_on')");
            //       $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `comm_emp_status`='1',`comm_emp_id`='$sid',`comm_emp_appv_dt`='$dt',`comm_emp_apprv_rsn`='$appv_res',comemp_ipaddr='$ipaddr'  WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");
            //       $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1' WHERE `status`='1'  AND id='$id'");

            //       $query = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `id`='$id'");
            //       $fetch = mysqli_fetch_object($query);

            //       //for exp_employee_expenditure
            //       $dt = $fetch->dt;
            //       $employee_name = $fetch->employee_name;
            //       $typ = 'credit';
            //       $tblename = 'exp_journal_entry';
            //       $organisation = $fetch->organisation;
            //       $project = $fetch->project;
            //       $created_by = $fetch->created_by;
            //       $created_on = $fetch->created_on;

            //       //for head statement
            //       $hdstmt_employeefor_code = $fetch->enteredfor_empcode;
            //       $hdstmt_dt = $fetch->dt;
            //       $hdstmt_employee_name = $fetch->employee_name;
            //       $hdstmt_typ = 'credit';
            //       $hdstmt_tblename = 'exp_journal_entry';
            //       $hdstmt_organisation = $fetch->organisation;
            //       $hdstmt_project = $fetch->project;
            //       $hdstmt_subproject = $fetch->subproject;
            //       $hdstmt_created_by = $fetch->created_by;
            //       $hdstmt_created_on = $fetch->created_on;

            //       $query = mysqli_query($con, "SELECT * FROM `exp_journal_expenditure` WHERE `journal_id`='$id'");
            //       while ($fetch = mysqli_fetch_object($query)) {
            //             // for employee ledger
            //             $amount = $fetch->amount;
            //             $expense_reason = $fetch->expense_reasons;
            //             $expredt = $fetch->expense_reasons_subgroup;

            //             //for head statement
            //             $hdstmt_amount = $fetch->amount;
            //             $hdstmt_expense_reason = $fetch->expense_reasons;

            //             $appendentry = mysqli_query($con, "INSERT INTO exp_employee_ledger(`dt`,`empname`,`amount`,`amnttyp`,`tblnm`,`refid`,`org`,`projectnm`,`expense_reasons`,`expense_reasons_subgroup`,`created_by`,`created_on`) VALUES ('$dt','$employee_name','$amount','credit','$tblename','$id','$organisation','$project','$expense_reason','$expredt','$created_by','$created_on')");
            //             $appendentry = mysqli_query($con, "INSERT INTO `exp_head_stmt` (`refid`, `enteredfor`, `enteredfor_empcode`, `project`, `subproject`, `expense_reasons`, `dt`, `organisation`, `amount`, `amnttyp`, `tblnm`, `created_by`, `created_on`) VALUES ('$id', '$hdstmt_employee_name', '$hdstmt_employeefor_code', '$hdstmt_project', '$hdstmt_subproject', '$hdstmt_expense_reason', '$hdstmt_dt', '$hdstmt_organisation', '$hdstmt_amount', '$hdstmt_typ', '$hdstmt_tblename', '$hdstmt_created_by', '$hdstmt_created_on')");
            //       }
            //       $status_type = "Approved";
            //       $notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
            //       sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, $data->created_by, "expense/panel/journalrequest.php", $sid);
            // } // // Old Code commented as new one is below update code #sree

            //#sree Need modify hear 29-10-2024
            if ($nfetchqapprv->aprvl_stg == "2" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {     //  Code changed hear #24-10-2024 Sreedhar  # aprvl_stg = 3 but now 9
			$test = 3;

			$datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 9, 'Approved', '$sid','$created_on')");
                  $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `comm_emp_status`='1',`comm_emp_id`='$sid',`comm_emp_appv_dt`='$dt',`comm_emp_apprv_rsn`='$appv_res',comemp_ipaddr='$ipaddr'  WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");

			$jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='9' WHERE `status`='1'  AND id='$id'");

			$status_type = "Intial Approved";
			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, '1', "expense/panel/journalrequest.php", $sid);
		}
		if ($nfetchqapprv->aprvl_stg == "9" && ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '895')) { // Created a new statge for Final Approve K.K sir (24-10-2024 Sree)
			$test = 3;

			$datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 3, 'Approved', '$sid','$created_on')");

                  $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `final_apv_status`='1',`final_apv_id`='$modify_by',`final_apv_dt`='$dt',`final_apv_msg`='$appv_res',final_apv_ipadrs='$ipaddr'  WHERE journal_id='$id' AND `comm_emp_status`='1'");
			$jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1' WHERE `status`='1'  AND id='$id'");

			$query = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `id`='$id'");
                  $fetch = mysqli_fetch_object($query);

                  //for exp_employee_expenditure
                  $dt = $fetch->dt;
                  $employee_name = $fetch->employee_name;
                  $typ = 'credit';
                  $tblename = 'exp_journal_entry';
                  $organisation = $fetch->organisation;
                  $project = $fetch->project;
                  $created_by = $fetch->created_by;
                  // $created_on = $fetch->created_on;    // this is again assigned as same varible old query #sree Changed on 07-11-2024
                  $Reqst_created_on = $fetch->created_on;    

                  //for head statement
                  $hdstmt_employeefor_code = $fetch->enteredfor_empcode;
                  $hdstmt_dt = $fetch->dt;
                  $hdstmt_employee_name = $fetch->employee_name;
                  $hdstmt_typ = 'credit';
                  $hdstmt_tblename = 'exp_journal_entry';
                  $hdstmt_organisation = $fetch->organisation;
                  $hdstmt_project = $fetch->project;
                  $hdstmt_subproject = $fetch->subproject;
                  $hdstmt_created_by = $fetch->created_by;
                  $hdstmt_created_on = $fetch->created_on;

                  $query = mysqli_query($con, "SELECT * FROM `exp_journal_expenditure` WHERE `journal_id`='$id'");
                  while ($fetch = mysqli_fetch_object($query)) {
                        // for employee ledger
                        $amount = $fetch->amount;
                        $expense_reason = $fetch->expense_reasons;
                        $expredt = $fetch->expense_reasons_subgroup;

                        //for head statement
                        $hdstmt_amount = $fetch->amount;
                        $hdstmt_expense_reason = $fetch->expense_reasons;

                        $appendentry = mysqli_query($con, "INSERT INTO exp_employee_ledger(`dt`,`empname`,`amount`,`amnttyp`,`tblnm`,`refid`,`org`,`projectnm`,`expense_reasons`,`expense_reasons_subgroup`,`created_by`,`created_on`) VALUES ('$dt','$employee_name','$amount','credit','$tblename','$id','$organisation','$project','$expense_reason','$expredt','$created_by','$Reqst_created_on')");
                        $appendentry = mysqli_query($con, "INSERT INTO `exp_head_stmt` (`refid`, `enteredfor`, `enteredfor_empcode`, `project`, `subproject`, `expense_reasons`, `dt`, `organisation`, `amount`, `amnttyp`, `tblnm`, `created_by`, `created_on`) VALUES ('$id', '$hdstmt_employee_name', '$hdstmt_employeefor_code', '$hdstmt_project', '$hdstmt_subproject', '$hdstmt_expense_reason', '$hdstmt_dt', '$hdstmt_organisation', '$hdstmt_amount', '$hdstmt_typ', '$hdstmt_tblename', '$hdstmt_created_by', '$hdstmt_created_on')");
                  }

			$status_type = "Approved";
			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, $data->created_by, "expense/panel/journalrequest.php", $sid);
		}
            
      } else {
            if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetchqapprv->depthd_status == "0" && $frstapprvrid == $modify_by) {
                  $test = 1;
                  $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval set `pro_co_status`='1',`pro_co_id`='$modify_by',`pro_co_appv_dt`='$dt',`pro_co_apprv_rsn`='$appv_res',prjcr_ipaddr='$ipaddr' WHERE journal_id='$id' ");

                  $status_type = "Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $dept_head, "expense/panel/journalrequest.php", $modify_by);
            }
            if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $modify_by) {
                  $test = 2;
                  $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval set `depthd_status`='1',`depthd_id`='$modify_by',`depthd_appv_dt`='$dt',`depthd_apprv_rsn`='$appv_res',dpthd_ipaddr='$ipaddr' WHERE journal_id='$id' AND `pro_co_status`='1'");

                  $status_type = "Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $comempid, "expense/panel/journalrequest.php", $modify_by);
            }
            if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $modify_by) {
                  $test = 2;
                  $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval set `depthd_status`='1',`depthd_id`='$modify_by',`depthd_appv_dt`='$dt',`depthd_apprv_rsn`='$appv_res',dpthd_ipaddr='$ipaddr' WHERE journal_id='$id'");

                  $status_type = "Approved";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $comempid, "expense/panel/journalrequest.php", $modify_by);
            }
            // if ($fetchqapprv->depthd_status == "1" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
            //       $test = 3;
            //       $designation = "Commercial Executive";
            //       $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");
            //       $cnt = mysqli_num_rows($sql);
            //       if ($cnt == 1) {
            //             $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `comm_emp_status`='1',`comm_emp_id`='$modify_by',`comm_emp_appv_dt`='$dt',`comm_emp_apprv_rsn`='$appv_res',comemp_ipaddr='$ipaddr'  WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");
            //             $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1' WHERE `status`='1'  AND id='$id'");

            //             $query = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `id`='$id'");
            //             $fetch = mysqli_fetch_object($query);

            //             //for exp_employee_expenditure
            //             $dt = $fetch->dt;
            //             $employee_name = $fetch->employee_name;
            //             $typ = 'credit';
            //             $tblename = 'exp_journal_entry';
            //             $organisation = $fetch->organisation;
            //             $project = $fetch->project;
            //             $created_by = $fetch->created_by;
            //             $created_on = $fetch->created_on;

            //             //for head statement
            //             $hdstmt_employeefor_code = $fetch->enteredfor_empcode;
            //             $hdstmt_dt = $fetch->dt;
            //             $hdstmt_employee_name = $fetch->employee_name;
            //             $hdstmt_typ = 'credit';
            //             $hdstmt_tblename = 'exp_journal_entry';
            //             $hdstmt_organisation = $fetch->organisation;
            //             $hdstmt_project = $fetch->project;
            //             $hdstmt_subproject = $fetch->subproject;
            //             $hdstmt_created_by = $fetch->created_by;
            //             $hdstmt_created_on = $fetch->created_on;

            //             $query = mysqli_query($con, "SELECT * FROM `exp_journal_expenditure` WHERE `journal_id`='$id'");
            //             while ($fetch = mysqli_fetch_object($query)) {
            //                   // for employee ledger
            //                   $amount = $fetch->amount;
            //                   $expense_reason = $fetch->expense_reasons;
            //                   $expredt = $fetch->expense_reasons_subgroup;

            //                   //for head statement
            //                   $hdstmt_amount = $fetch->amount;
            //                   $hdstmt_expense_reason = $fetch->expense_reasons;

            //                   $appendentry = mysqli_query($con, "INSERT INTO exp_employee_ledger(`dt`,`empname`,`amount`,`amnttyp`,`tblnm`,`refid`,`org`,`projectnm`,`expense_reasons`,`expense_reasons_subgroup`,`created_by`,`created_on`) VALUES ('$dt','$employee_name','$amount','credit','$tblename','$id','$organisation','$project','$expense_reason','$expredt','$created_by','$created_on')");
            //                   $appendentry = mysqli_query($con, "INSERT INTO `exp_head_stmt` (`refid`, `enteredfor`, `enteredfor_empcode`, `project`, `subproject`, `expense_reasons`, `dt`, `organisation`, `amount`, `amnttyp`, `tblnm`, `created_by`, `created_on`) VALUES ('$id', '$hdstmt_employee_name', '$hdstmt_employeefor_code', '$hdstmt_project', '$hdstmt_subproject', '$hdstmt_expense_reason', '$hdstmt_dt', '$hdstmt_organisation', '$hdstmt_amount', '$hdstmt_typ', '$hdstmt_tblename', '$hdstmt_created_by', '$hdstmt_created_on')");
            //             }
            //       }
            //       $status_type = "Approved";
            //       $notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
            //       sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, $data->created_by, "expense/panel/journalrequest.php", $sessionid);
            // }// Old Code commented as new one is below update code #sree
            
            //#sree Need modify hear 29-10-2024
            if ($fetchqapprv->depthd_status == "1" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {  // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024
			$test = 3;
			$designation = "Commercial Executive";

			$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");
			$cnt = mysqli_num_rows($sql);
			if ($cnt == 1) {
				$sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `comm_emp_status`='1',`comm_emp_id`='$modify_by',`comm_emp_appv_dt`='$dt',`comm_emp_apprv_rsn`='$appv_res',comemp_ipaddr='$ipaddr'  WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");

				//  Code changed hear #24-10-2024 Sreedhar  # finl_aprvl = 1 but now 9
				$jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='9' WHERE `status`='1'  AND id='$id'");

				$status_type = "Approved";
				$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
				sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, '1', "expense/panel/journalrequest.php", $sessionid);  // update only on Sucess of approve it will send the notificaiton   # 24-10-2024 (sree)
			}
		}
		if ($data->finl_aprvl == "9" && $fetchqapprv->comm_emp_status == "1"  && ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '895')) {  // Created a new statge for Final Approve K.K sir (24-10-2024 Sree)
			$test = 3;
			$designation = "Commercial Executive";
			$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='1'");
			$cnt = mysqli_num_rows($sql);
			if ($cnt == 1) {
				$sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `final_apv_status`='1',`final_apv_id`='$modify_by',`final_apv_dt`='$dt',`final_apv_msg`='$appv_res',final_apv_ipadrs='$ipaddr'  WHERE journal_id='$id' AND `comm_emp_status`='1'");

				$jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1' WHERE `status`='1'  AND id='$id'");

				$query = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `id`='$id'");
                        $fetch = mysqli_fetch_object($query);

                        //for exp_employee_expenditure
                        $dt = $fetch->dt;
                        $employee_name = $fetch->employee_name;
                        $typ = 'credit';
                        $tblename = 'exp_journal_entry';
                        $organisation = $fetch->organisation;
                        $project = $fetch->project;
                        $created_by = $fetch->created_by;
                        // $created_on = $fetch->created_on;    // this is again assigned as same varible old query #sree Changed on 07-11-2024
                        $Reqst_created_on = $fetch->created_on; 

                        //for head statement
                        $hdstmt_employeefor_code = $fetch->enteredfor_empcode;
                        $hdstmt_dt = $fetch->dt;
                        $hdstmt_employee_name = $fetch->employee_name;
                        $hdstmt_typ = 'credit';
                        $hdstmt_tblename = 'exp_journal_entry';
                        $hdstmt_organisation = $fetch->organisation;
                        $hdstmt_project = $fetch->project;
                        $hdstmt_subproject = $fetch->subproject;
                        $hdstmt_created_by = $fetch->created_by;
                        $hdstmt_created_on = $fetch->created_on;

                        $query = mysqli_query($con, "SELECT * FROM `exp_journal_expenditure` WHERE `journal_id`='$id'");
                        while ($fetch = mysqli_fetch_object($query)) {
                              // for employee ledger
                              $amount = $fetch->amount;
                              $expense_reason = $fetch->expense_reasons;
                              $expredt = $fetch->expense_reasons_subgroup;

                              //for head statement
                              $hdstmt_amount = $fetch->amount;
                              $hdstmt_expense_reason = $fetch->expense_reasons;

                              $appendentry = mysqli_query($con, "INSERT INTO exp_employee_ledger(`dt`,`empname`,`amount`,`amnttyp`,`tblnm`,`refid`,`org`,`projectnm`,`expense_reasons`,`expense_reasons_subgroup`,`created_by`,`created_on`) VALUES ('$dt','$employee_name','$amount','credit','$tblename','$id','$organisation','$project','$expense_reason','$expredt','$created_by','$Reqst_created_on')");
                              $appendentry = mysqli_query($con, "INSERT INTO `exp_head_stmt` (`refid`, `enteredfor`, `enteredfor_empcode`, `project`, `subproject`, `expense_reasons`, `dt`, `organisation`, `amount`, `amnttyp`, `tblnm`, `created_by`, `created_on`) VALUES ('$id', '$hdstmt_employee_name', '$hdstmt_employeefor_code', '$hdstmt_project', '$hdstmt_subproject', '$hdstmt_expense_reason', '$hdstmt_dt', '$hdstmt_organisation', '$hdstmt_amount', '$hdstmt_typ', '$hdstmt_tblename', '$hdstmt_created_by', '$hdstmt_created_on')");
                        }
                  }
			$status_type = "Approved";
			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $totlamnt, $data->created_by, "expense/panel/journalrequest.php", $sid);
		}


      }
      $msg = "Journal Expense Approved.";

      //=======Dynamic redirect=========
      if ($referrer == "pendingapprovals.php") {
            echo '<script>alert("' . $msg . '"); window.location.replace("../../approvals/' . $referrer . '");</script>';
            exit();
      } else {
            echo "<script>";
            echo "window.history.go(-2)";
            echo "</script>";
      }
      //=======Dynamic redirect=========
}
?>
<?php
if (isset($_POST['freject'])) {
      $referrer = base64_decode($_POST['referrer']);
      $id = $_GET['id'];
      $sid = $_POST['sessid'];

      $dt = date("Y-m-d H:i:s");

      $mainchk = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `status`='1' AND id='$id'");
      $data = mysqli_fetch_object($mainchk);
      $approv = $data->apprvl_stg;
      if ($data->organisation == "5") {
            $commempid = array("740");   // Commercial Dept Approval IDs
      } else {
            $commempid = array("536");   // Commercial Dept Approval IDs
      }
      $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$data->employee_name'");
      $mstrdata = mysqli_fetch_object($expfordetail);
      $emp_type = $mstrdata->emp_type;
      $prj_co = $mstrdata->prj_co;
      $dept_head = $mstrdata->dept_head;

      $appv_res = mysqli_real_escape_string($con, $_POST['reject_res']);
      $modify_by = $_SESSION['ERP_SESS_ID'];

      $nsql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$id' ORDER BY `id` DESC");
      $nfetchqapprv = mysqli_fetch_object($nsql);

      $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id'");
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

      if ($data->is_new == '1') {
            if ($nfetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $frstapprvrid == $sid) {
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Recheck', '$modify_by','$dt')");
            }
            if ($nfetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $sectapprvrid == $sid) {
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Recheck', '$modify_by','$dt')");
            }
            if ($nfetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $sectapprvrid == $sid) {
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Recheck', '$modify_by','$dt')");
            }
            if ($nfetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $sectapprvrid == $sid) {
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Recheck', '$modify_by','$dt')");
            }
            if ($nfetchqapprv->aprvl_stg == "2" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Recheck', '$modify_by','$dt')");
            }

		// Added Hear for the Final Aprover k.k sir $_POST['freject'] entry // 24-10-2024 #sree
		if ($nfetchqapprv->aprvl_stg == "9" && ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '895')) {
			$datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Recheck', '$modify_by','$dt')");
		}

            $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='3' WHERE `status`='1' AND id='$id'");
      } else {
            if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetchqapprv->depthd_status == "0" && $frstapprvrid == $modify_by) {
                  $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `pro_co_status`='3',`pro_co_id`='$modify_by',`pro_co_appv_dt`='$dt',`pro_co_apprv_rsn`='$appv_res',`prjcr_ipaddr`='$ipaddr' WHERE journal_id='$id' ");

                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " Rechecked By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/journalrequest.php", $modify_by);
            }
            if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $modify_by) {
                  $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `depthd_status`='3',`depthd_id`='$modify_by',`depthd_appv_dt`='$dt',`depthd_apprv_rsn`='$appv_res',`dpthd_ipaddr`='$ipaddr' WHERE journal_id='$id' AND `pro_co_status`='1'");

                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " Rechecked By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/journalrequest.php", $modify_by);
            }
            if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $modify_by) {
                  $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `depthd_status`='3',`depthd_id`='$modify_by',`depthd_appv_dt`='$dt',`depthd_apprv_rsn`='$appv_res',`dpthd_ipaddr`='$ipaddr' WHERE journal_id='$id'");

                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " Rechecked By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/journalrequest.php", $modify_by);
            }
            if ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                  $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `comm_emp_status`='3',`comm_emp_id`='$modify_by',`comm_emp_appv_dt`='$dt',`comm_emp_apprv_rsn`='$appv_res',`comemp_ipaddr`='$ipaddr' WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");

                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " Rechecked By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/journalrequest.php", $modify_by);
            }

            // Added Hear for the Final Aprover k.k sir $_POST['freject'] entry // 24-10-2024 #sree
		if ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "1" && ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '895')) {

			$sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `final_apv_status`='3',`final_apv_id`='$modify_by',`final_apv_dt`='$dt',`final_apv_msg`='$appv_res',`final_apv_ipadrs`='$ipaddr' WHERE journal_id='$id' AND  `comm_emp_status`='1'");

			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " Rechecked By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/journalrequest.php", $modify_by);
		}

            $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='3' WHERE `status`='1' AND id='$id'");

            $query = mysqli_query($con, "INSERT INTO exp_journal_approval_rej
     (`journal_id`,`pro_co_status`,`pro_co_id`,`pro_co_appv_dt`,`pro_co_apprv_rsn`,`prjcr_ipaddr`,`depthd_status`,`depthd_id`,`depthd_appv_dt`,`depthd_apprv_rsn`,`dpthd_ipaddr`,`comm_emp_status`,`comm_emp_id`,`comm_emp_appv_dt`,`comm_emp_apprv_rsn`,`comemp_ipaddr`,`comm_hd_status`,`comm_hd_id`,`comm_hd_appv_dt`,`comm_hd_apprv_rsn`,`comhd_ipaddr`,`fin_emp_status`,`fin_emp_id`,`fin_emp_appv_dt`,`fin_emp_apprv_rsn`,`finemp_ipaddr`,`fin_hd_status`,`fin_hd_id`,`fin_hd_appv_dt`,`fin_hd_apprv_rsn`,`finhd_ipaddr`)
     SELECT `journal_id`,`pro_co_status`,`pro_co_id`,`pro_co_appv_dt`,`pro_co_apprv_rsn`,`prjcr_ipaddr`,`depthd_status`,`depthd_id`,`depthd_appv_dt`,`depthd_apprv_rsn`,`dpthd_ipaddr`,`comm_emp_status`,`comm_emp_id`,`comm_emp_appv_dt`,`comm_emp_apprv_rsn`,`comemp_ipaddr`,`comm_hd_status`,`comm_hd_id`,`comm_hd_appv_dt`,`comm_hd_apprv_rsn`,`comhd_ipaddr`,`fin_emp_status`,`fin_emp_id`,`fin_emp_appv_dt`,`fin_emp_apprv_rsn`,`finemp_ipaddr`,`fin_hd_status`,`fin_hd_id`,`fin_hd_appv_dt`,`fin_hd_apprv_rsn`,`finhd_ipaddr` FROM exp_journal_approval WHERE `journal_id`='$id'");
            $emptype = $_POST['emptyp'];
            $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='3' WHERE `status`='1' AND id='$id'");
            $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `pro_co_status`='',`pro_co_id`='',`pro_co_appv_dt`='',`pro_co_apprv_rsn`='',`prjcr_ipaddr`='',`depthd_status`='',`depthd_id`='',`depthd_appv_dt`='',`depthd_apprv_rsn`='',`dpthd_ipaddr`='',`comm_emp_status`='',`comm_emp_id`='',`comm_emp_appv_dt`='',`comm_emp_apprv_rsn`='',`comemp_ipaddr`='',`comm_hd_status`='',`comm_hd_id`='',`comm_hd_appv_dt`='',`comm_hd_apprv_rsn`='',`comhd_ipaddr`='',`fin_emp_status`='',`fin_emp_id`='',`fin_emp_appv_dt`='',`fin_emp_apprv_rsn`='',`finemp_ipaddr`='',`fin_hd_status`='',`fin_hd_id`='',`fin_hd_appv_dt`='',`fin_hd_apprv_rsn`='',`finhd_ipaddr`='' WHERE journal_id='$id' ");
      }
      //=======Dynamic redirect=========
      if ($referrer == "pendingapprovals.php") {
            echo '<script>alert("' . $msg . '"); window.location.replace("../../approvals/' . $referrer . '");</script>';
            exit();
      } else {
            echo "<script>";
            echo "window.history.go(-2)";
            echo "</script>";
      }
      //=======Dynamic redirect=========
}
?>
<!--  Cancel  -->
<?php
if (isset($_POST['fcancel'])) {
      $referrer = base64_decode($_POST['referrer']);
      $id = $_GET['id'];
      $sid = $_POST['sessid'];
      $mainchk = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `status`='1' AND id='$id'");
      $data = mysqli_fetch_object($mainchk);
      $approv = $data->apprvl_stg;
      if ($data->organisation == "5") {
            $commempid = array("740");   // Commercial Dept Approval IDs
      } else {
            $commempid = array("536");   // Commercial Dept Approval IDs
      }

      $mainchkch = mysqli_query($con, "SELECT h.id AS hid, h.emp_name,h.department_id, h.dept_head, h.ref_id, h.location_id,h.hierarchy_level, e.id, e.fullname, e.mstr_ref_id FROM `hr_employee_service_register` h, `mstr_emp` e WHERE e.`id` = h.`emp_name` AND h.`status`='1' AND `department_id`='9' AND h.hierarchy_level='1'");
      $datach = mysqli_fetch_object($mainchkch);
      if ($datach->ref_id == "0") {
            $comhid = $datach->id;
      } else if ($datach->ref_id != "0") {
            $mainchkch = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE `mstr_ref_id`='$datach->ref_id'");
            $datach = mysqli_fetch_object($mainchkch);
            $comhid = $datach->id;
      }
      $dt = date("Y-m-d H:i:s");

      $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$data->employee_name'");
      $mstrdata = mysqli_fetch_object($expfordetail);
      $emp_type = $mstrdata->emp_type;
      $prj_co = $mstrdata->prj_co;
      $dept_head = $mstrdata->dept_head;

      $appv_res = mysqli_real_escape_string($con, $_POST['cancel_res']);
      $modify_by = $_SESSION['ERP_SESS_ID'];
      $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id'");
      $fetchqapprv = mysqli_fetch_object($sql);
      $nsql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$id' ORDER BY `id` DESC");
      $nfetchqapprv = mysqli_fetch_object($nsql);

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
      if ($data->is_new == '1') {
            if ($nfetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $frstapprvrid == $sid) {

                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Recheck', '$modify_by','$dt')");
            }
            if ($nfetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $sectapprvrid == $sid) {
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Recheck', '$modify_by','$dt')");
            }
            if ($nfetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $sectapprvrid == $sid) {
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Recheck', '$modify_by','$dt')");
            }
            if ($nfetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $sectapprvrid == $sid) {
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Recheck', '$modify_by','$dt')");
            }
            if ($nfetchqapprv->aprvl_stg == "2" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                  $datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Cancelled', '$modify_by','$dt')");
            }
            // Added Hear for the Final Aprover k.k sir $_POST['fcancel'] entry // 24-10-2024 #sree
		if ($nfetchqapprv->aprvl_stg == "9" && ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '895')) {
			$datamove1 = mysqli_query($con, "INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$appv_res','$ipaddr', 0, 'Rejected', '$modify_by','$dt')");
		}

            $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='2' WHERE `status`='1' AND id='$id'");

            // Previously ther is no notificaiton for the this condition added notificion for this type #sree (24-10-2024)
		$status_type = "Rejected";
		$notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
		sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/canceljournallist.php", $modify_by);

      } else {
            if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetchqapprv->depthd_status == "0" && $frstapprvrid == $modify_by) {
                  $test = 1;
                  $designation = "Project Coordinator";
                  $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `pro_co_status`='0'");
                  $cnt = mysqli_num_rows($sql);
                  if ($cnt == 1) {
                        $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `pro_co_status`='2',`pro_co_id`='$modify_by',`pro_co_appv_dt`='$dt',`pro_co_apprv_rsn`='$appv_res',`prjcr_ipaddr`='$ipaddr' WHERE journal_id='$id' ");
                        $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='2' WHERE `status`='1' AND id='$id'");
                  }
                  $status_type = "Cancelled";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/canceljournallist.php", $modify_by);
            }
            if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $modify_by) {
                  $test = 2;
                  $designation = "Department head";
                  $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `pro_co_status`='1' AND `depthd_status`='0'");
                  $cnt = mysqli_num_rows($sql);
                  if ($cnt == 1) {
                        $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval set `depthd_status`='2',`depthd_id`='$modify_by',`depthd_appv_dt`='$dt',`depthd_apprv_rsn`='$appv_res',`dpthd_ipaddr`='$ipaddr' WHERE journal_id='$id' AND `pro_co_status`='1'");
                        $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='2' WHERE `status`='1' AND id='$id'");
                  }
                  $status_type = "Cancelled";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/canceljournallist.php", $modify_by);
            }
            if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $modify_by) {
                  $test = 2;
                  $designation = "Department head";
                  $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `pro_co_status`='0' AND `depthd_status`='0'");
                  $cnt = mysqli_num_rows($sql);
                  if ($cnt == 1) {
                        $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval set `depthd_status`='2',`depthd_id`='$modify_by',`depthd_appv_dt`='$dt',`depthd_apprv_rsn`='$appv_res',`dpthd_ipaddr`='$ipaddr' WHERE journal_id='$id'");
                        $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='2' WHERE `status`='1' AND id='$id'");
                  }
                  $status_type = "Cancelled";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/canceljournallist.php", $modify_by);
            }
            if ($fetchqapprv->depthd_status == "1" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                  $test = 3;
                  $designation = "Commercial Employee";
                  $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");
                  $cnt = mysqli_num_rows($sql);
                  if ($cnt == 1) {
                        $sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval set `comm_emp_status`='2',`comm_emp_id`='$modify_by',`comm_emp_appv_dt`='$dt',`comm_emp_apprv_rsn`='$appv_res',`comemp_ipaddr`='$ipaddr' WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='0'");
                        $jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='2' WHERE `status`='1' AND id='$id'");
                  }
                  $status_type = "Cancelled";
                  $notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
                  sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/canceljournallist.php", $modify_by);
            }
            // Added Hear for the Final Aprover k.k sir $_POST['fcancel'] entry // 24-10-2024 #sree
		if ($fetchqapprv->comm_emp_status == "1" && ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '895')) {
			$test = 3;
			$designation = "Finall Approver Employee";
			$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='1'");
			$cnt = mysqli_num_rows($sql);
			if ($cnt == 1) {
				$sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval set `final_apv_status`='2',`final_apv_id`='$modify_by',`final_apv_dt`='$dt',`final_apv_msg`='$appv_res',`final_apv_ipadrs`='$ipaddr' WHERE journal_id='$id' AND `depthd_status`='1' AND `comm_emp_status`='1'");

				$jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='2' WHERE `status`='1' AND id='$id'");
			}
			$status_type = "Rejected";
			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $id, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/canceljournallist.php", $modify_by);
		}
      }


      $msg = "Journal Expense Cancelled.";

      //=======Dynamic redirect=========
      if ($referrer == "pendingapprovals.php") {
            echo '<script>alert("' . $msg . '"); window.location.replace("../../approvals/' . $referrer . '");</script>';
            exit();
      } else {
            echo "<script>";
            echo "window.history.go(-2)";
            echo "</script>";
      }
      //=======Dynamic redirect=========
}
?>
<?php require_once '../../new_header.php' ?>
<?php
//$com_empid = '536';
$com_empid = array('536');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Expenses : Suryam Group</title>
<!-- DATETIMEPICKER CDNs -->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->

<script>
      $(document).ready(function() {
            startclock();
      })
</script>
<script type="text/javascript">
      function calc() {
            var totalsum = 0;
            $(".sum").each(function() {
                  totalsum += +$(this).val();
            });
            $("#total_amount").val(totalsum);
      }
</script>
<script>
      // Form Validation
      $(document).ready(function() {
            $("#updatesbmt").click(function() {
                  var empnm = $("#orgnstn").val();
                  // Checking for Blank Fields.
                  if (empnm == '') {
                        $('#orgnstn').css("border", "2px solid red");
                        alert("Choose Organisation");
                        $('#orgnstn').focus();
                        return false;
                  }

            });
      });
</script>

<div id="page-wrapper">
      <section class="top-sec">
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h4 class="page-header alert-success p-3 fw-bolder">View Details</h4>
                  </div>
                  <!-- 
                     <?php //if(isset($msg)) { echo $msg; } 
                        ?> sd-->
            </div>
            <?php $id = $_GET['id'];
            // echo "$id";
            $query = mysqli_query($con, "SELECT x.*, b.`pname` from `exp_journal_entry` x, `prj_project` b WHERE x.`project`=b.`id` AND x.`id`='$id'");
            $fetch = mysqli_fetch_object($query); ?>
            <div class="row">
                  <div class="col-lg-10 col-md-12 col-sm-6 col-xs-6">
                        <h4 class="float-left"><b>Basic Info :-</b></h4>
                  </div>
                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                        <div class="float-right mb-2">
                              <?php if (isset($msg)) {
                                    echo "<i style=color:#33D15B;>" . $msg . "</i>";
                              } ?>
                              <!--myexpensereport.php-->
                              <?php if (isset($_GET['fdt']) && isset($_GET['emplyid']) && isset($_GET['tdt']) && isset($_GET['org'])) {
                              ?>
                                    <a href="myexpensereport.php?org=<?php $org = $_GET['org'];
                                                                        echo $org; ?>&fdt=<?php $fdt = $_GET['fdt'];
                                                                                                                  echo $fdt; ?>&tdt=<?php $tdt = $_GET['tdt'];
                                                                                                                                                            echo $tdt; ?>&emplyid=<?php $emplyid = $_GET['emplyid'];
                                                                                                                                                                                                            echo $emplyid; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;"><?php //echo "org = $org emplyid = $emplyid fdt = $fdt tdt = $tdt"; 
                                                                                                                                                                                                                                                                                                                        ?>BACK</a>
                              <?php
                              } else if (isset($_GET['fdt']) && isset($_GET['empid']) && isset($_GET['tdt']) && isset($_GET['org'])) { ?>
                                    <a href="empstmtreport.php?org=<?php $org = $_GET['org'];
                                                                        echo $org; ?>&fdt=<?php $fdt = $_GET['fdt'];
                                                                                                                  echo $fdt; ?>&tdt=<?php $tdt = $_GET['tdt'];
                                                                                                                                                            echo $tdt; ?>&empid=<?php $empid = $_GET['empid'];
                                                                                                                                                                                                            echo $empid; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;"><?php //echo "org = $org empid = $empid fdt = $fdt tdt = $tdt"; 
                                                                                                                                                                                                                                                                                                                  ?>BACK</a>
                              <?php } else if (isset($_GET['fdt']) && isset($_GET['prid']) && isset($_GET['tdt']) && isset($_GET['org'])) { ?>
                                    <a href="particularsdetails.php?org=<?php $org = $_GET['org'];
                                                                        echo $org; ?>&fdt=<?php $fdt = $_GET['fdt'];
                                                                                                                        echo $fdt; ?>&tdt=<?php $tdt = $_GET['tdt'];
                                                                                                                                                                  echo $tdt; ?>&prid=<?php $prid = $_GET['prid'];
                                                                                                                                                                                                            echo $prid; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;"><?php //echo "org = $org prid=$prid fdt = $fdt tdt = $tdt"; 
                                                                                                                                                                                                                                                                                                                  ?>BACK</a>
                              <?php } else if (isset($msg)) { ?>
                                    <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                              <?php } else { ?>
                                    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                              <?php } ?>
                              <div class="d-inline-block">
                                    <form method="post" class="form-inline" action="journalentrypdf.php?id=<?php echo $_GET['id']; ?>">
                                          <input type="submit" name="smtdown_treport" value="PDF" class="btn btn-danger btn-xs" style="font-weight: bold;">
                                    </form>
                              </div>
                        </div>
                  </div>
            </div>
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <?php if (isset($msg)) {
                              echo "<i style=color:#33D15B;>" . $msg . "</i>";
                        } ?>
                        <div class="panel-body">
                              <div class="table-responsive pt-2">
                                    <form class="form">
                                          <div class="form-body">
                                                <div class="form-row">
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Reference No. : </label>
                                                                  <?php echo $fetch->ref_no; ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Created On. : </label>
                                                                  <?php $crtd = $fetch->created_on;
                                                                  echo date('Y-m-d', strtotime($crtd)); ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Entered by : </label>
                                                                  <?php
                                                                  $sqlqwerty = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
                                                                  $fetchqwerty = mysqli_fetch_object($sqlqwerty);   ?>
                                                                  <?php echo "$fetchqwerty->fullname"; ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Entered By Empcode : </label>
                                                                  <?php if ($fetch->entered_by_empcode == '0') {
                                                                        echo "NA";
                                                                  } else {
                                                                        echo "$fetch->entered_by_empcode";
                                                                  } ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Expense For : </label>
                                                                  <?php
                                                                  $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$fetch->employee_name'");
                                                                  $fetchqwerty = mysqli_fetch_object($sqlqwerty);   ?>
                                                                  <?php echo "$fetchqwerty->fullname"; ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Expense For Employee Code : </label>
                                                                  <?php if ($fetch->enteredfor_empcode == '0') {
                                                                        echo "NA";
                                                                  } else {
                                                                        echo "$fetch->enteredfor_empcode";
                                                                  } ?>
                                                            </div>
                                                      </div>
                                                </div>
                                                <div class="form-row">
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Employee Type : </label>
                                                                  <?php $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
                                                                  $mstrdata = mysqli_fetch_object($expfordetail);
                                                                  $emp_type = $mstrdata->emp_type;
                                                                  $prj_co = $mstrdata->prj_co;
                                                                  $dept_head = $mstrdata->dept_head;
                                                                  if ($emp_type == '0') {
                                                                        echo "Site Employee";
                                                                  } else {
                                                                        echo "Office Employee";
                                                                  } ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Project Coordinator: </label>
                                                                  <?php
                                                                  if ($prj_co != 0) {
                                                                        $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$prj_co'");
                                                                        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                        echo "$fetchqwerty->fullname";
                                                                  } else {
                                                                        echo "NA";
                                                                  }  ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Department Head : </label>
                                                                  <?php
                                                                  if ($dept_head != 0) {
                                                                        $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$dept_head'");
                                                                        $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                        echo "$fetchqwerty->fullname";
                                                                  } else {
                                                                        echo "NA";
                                                                  }  ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Project name : </label>
                                                                  <?php echo $fetch->pname; ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label> Sub Project Name : </label>
                                                                  <?php $subprojectid = $fetch->subproject;
                                                                  if ($subprojectid == 0) { ?>
                                                                        <td> <?php echo "NA"; ?></td>
                                                                  <?php       } else {
                                                                        $sqlsubprojnm = mysqli_query($con, "SELECT spname from `prj_subproject` WHERE id=$subprojectid");
                                                                        $fetchsubprojnm = mysqli_fetch_object($sqlsubprojnm);
                                                                  ?>
                                                                        <?php echo $fetchsubprojnm->spname; ?>
                                                                  <?php } ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Bill Milestone : </label>
                                                                  <?php
                                                                  $billmilestoneid = $fetch->billing_milestone;
                                                                  if ($billmilestoneid == 0) { ?>
                                                                        <?php echo "NA"; ?>
                                                                  <?php       } else {
                                                                        $sqlbill = mysqli_query($con, "SELECT sub_bms from `prj_sub_bms` WHERE id=$billmilestoneid");
                                                                        $fetchbillmilestone = mysqli_fetch_object($sqlbill); ?>
                                                                        <?php echo $fetchbillmilestone->sub_bms; ?>
                                                                  <?php } ?>
                                                            </div>
                                                      </div>
                                                </div>
                                                <div class="form-row">
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label>Status : </label>
                                                                  <?php
                                                                  $sid = $_SESSION['ERP_SESS_ID']; // $_SESSION['ERP_SESS_ID'];
                                                                  $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
                                                                  $mstrdata = mysqli_fetch_object($expfordetail);
                                                                  $emp_type = $mstrdata->emp_type;
                                                                  $prj_co = $mstrdata->prj_co;
                                                                  $dept_head = $mstrdata->dept_head;
                                                                  if ($fetch->is_new == '1') {
                                                                        $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$id' ORDER BY `id` DESC");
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
                                                                              echo '<span style="color:red">Pending with </b>';
                                                                              echo $frstapprvr;
                                                                        }
                                                                        if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $fetch->finl_aprvl == '0') {

                                                                              echo '<span style="color:red">Pending with </b>';
                                                                              echo $sectapprvr;
                                                                        }
                                                                        if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                                                                              echo '<span style="color:red">Pending with </b>';
                                                                              echo $sectapprvr;
                                                                        }
                                                                        if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                                                                              echo '<span style="color:red">Pending with </b>';
                                                                              echo $sectapprvr;
                                                                        }
                                                                        if ($fetch->organisation != "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                                                                              echo '<span style="color:red">Pending with Sasmita Pradhan</b>';
                                                                        }
                                                                        if ($fetch->organisation == "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                                                                              echo '<span style="color:red">Pending with Rahul Sharma</b>';
                                                                        }
                                                                        if ($fetchqapprv->aprvl_stg == "9" && $fetch->finl_aprvl == '9') { #sree udpate 05-11-2024
													echo '<span style="color:red">Pending with Kamlesh K Singh</b>';
												}

                                                                        if ($fetch->finl_aprvl == '1') {
                                                                              echo "<b>Approved</b>";
                                                                        }
                                                                        if ($fetch->finl_aprvl == '2') {
                                                                              echo "<b>Cancelled</b>";
                                                                        }
                                                                        if ($fetch->finl_aprvl == '3') {
                                                                              echo "<b>Recheck</b>";
                                                                        }
                                                                  } else {
                                                                        $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id'");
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

                                                                        if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                                                                              echo '<span style="color:red">Pending with </b>';
                                                                              echo $frstapprvr;
                                                                        }
                                                                        if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                                                                              echo '<span style="color:red">Pending with </b>';
                                                                              echo $sectapprvr;
                                                                        }

                                                                        if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                                                                              echo '<span style="color:red">Pending with </b>';
                                                                              echo $sectapprvr;
                                                                        }
                                                                        if ($fetch->organisation != "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                                                                              echo '<span style="color:red">Pending with Sasmita Pradhan</b>';
                                                                        }
                                                                        if ($fetch->organisation == "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                                                                              echo '<span style="color:red">Pending with Rahul Sharma</b>';
                                                                        }
                                                                        // #sree update 05-11-2024
                                                                        if ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "1" && $fetch->finl_aprvl == '9') {
                                                                              echo '<span style="color:red">Pending With Kamlesh K Sign</b>';
                                                                        }

                                                                        if ($fetch->finl_aprvl == '1') {
                                                                              echo "<b>Approved</b>";
                                                                        }
                                                                        if ($fetch->finl_aprvl == '2') {
                                                                              echo "<b>Cancelled</b>";
                                                                        }
                                                                        if ($fetch->finl_aprvl == '3') {
                                                                              echo "<b>Recheck</b>";
                                                                        }
                                                                  }
                                                                  ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label> Organisation : </label>
                                                                  <?php
                                                                  $orgisatn = $fetch->organisation;
                                                                  if ($orgisatn == '' || $orgisatn == 0) {
                                                                        echo "NA";
                                                                  } else {
                                                                        $orgnm = mysqli_query($con, "SELECT * FROM prj_organisation WHERE `status`='1' AND id='$orgisatn'");
                                                                        $orgdetl = mysqli_fetch_object($orgnm);
                                                                        echo $orgdetl->organisation;
                                                                  } ?>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label> Expense Date : </label>
                                                                  <?php $dt = $fetch->dt;
                                                                  echo $dt; ?>
                                                            </div>
                                                      </div>
                                                      <?php if ($fetch->shtno != '0') { ?>
                                                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                                  <div class="form-group">
                                                                        <label> Expense Sheet Number : </label>
                                                                        <?php echo $fetch->shtno; ?>
                                                                  </div>
                                                            </div>
                                                      <?php } ?>
                                                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                  <label> Message : </label>
                                                                  <?php echo $fetch->msg; ?>
                                                            </div>
                                                      </div>
                                                      <?php if ($fetch->sht_attch != '') { ?>
                                                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                                  <div class="form-group">
                                                                        <label> Expense Sheet Attachment : </label>
                                                                        <a class="Update" href="#"><?php echo $fetch->sht_attch; ?></a>
                                                                  </div>
                                                            </div>
                                                      <?php } ?>
                                                </div>
                                          </div>
                                    </form>
                                    <div id="MyPopup" class="modal fade" id="myExpModal" role="dialog">
                                          <div class="modal-dialog">
                                                <div class="modal-content">
                                                      <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal">
                                                                  &times;</button>
                                                            <h4 class="modal-title">
                                                                  Expense Sheet Attachment
                                                            </h4>
                                                      </div>
                                                      <div class="expmodal-body">
                                                            <embed src="uploads/exp_journal/<?php echo $fetch->sht_attch; ?>" style="width:500px; height:500px;padding-left:20px;">
                                                            <a href="dwnload_file.php?download_file=<?php echo $fetch->sht_attch; ?>">Download</a>
                                                      </div>
                                                      <div class="modal-footer">
                                                            <input type="button" id="btnClosePopup" value="Close" class="btn btn-danger" data-dismiss="modal" />
                                                      </div>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                              <!---table-responsive---->
                              <!-- Modal HTML -->
                              <div class="modal fade" id="myModal" role="dialog">
                                    <div class="modal-dialog modal-lg">
                                          <div class="modal-content">
                                                <div class="modal-header">
                                                      <h5 class="modal-title"></h5>
                                                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                </div>
                                                <div class="modal-footer">
                                                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                              <!-- End Modal HTML -->
                              <div class="modal fade" id="myModal3" role="dialog">
                                    <div class="modal-dialog modal-lg">
                                          <div class="modal-content">
                                                <div class="modal-header">
                                                      <h5 class="modal-title"></h5>
                                                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body3">
                                                </div>
                                                <div class="modal-footer">
                                                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                              <!-- End myModal3 -->
                              <legend>
                                    <h5 class="px-2"><b>Expense Info:-</b></h5>
                              </legend>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="table-responsive">
                                          <table class="table table-bordered">
                                                <tr class="success">
                                                      <th><label>Date :</label></th>
                                                      <th><label>Expense Head :</label></th>
                                                      <th><label>Sub Category :</label></th>
                                                      <th><label>Attachment :</label></th>
                                                      <th><label>Amount : </label></th>
                                                      <th><label>Remark :</label></th>
                                                      <th><label>Details :</label></th>
                                                </tr>
                                                <?php
                                                $jrnlid = $fetch->id;
                                                $expenditure = mysqli_query($con, "SELECT x.`id` AS expid,x.`journal_id`,x.`amount`,x.`expense_reasons`,x.`expense_reasons_subgroup`,x.`attachment`,x.`exp_dt`,x.`remark`,y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE journal_id='$jrnlid' AND y.`id`=x.`expense_reasons` ORDER BY x.`id` ");
                                                $y = 1;
                                                while ($expendituredata = mysqli_fetch_object($expenditure)) {
                                                      $date = $expendituredata->exp_dt;
                                                      $pattern = "/[-\s:]/";
                                                      $components = preg_split($pattern, $date);

                                                      $querydup = mysqli_query($con, "SELECT count(*) as count FROM exp_journal_expenditure_orginal WHERE journal_id='$jrnlid' AND expense_reasons='$expendituredata->expense_reasons' AND expense_reasons_subgroup='$expendituredata->expense_reasons_subgroup' AND exp_dt='$expendituredata->exp_dt'");

                                                      $fetchdup = mysqli_fetch_object($querydup);
                                                      if ($fetchdup->count > 1) {
                                                            $styl = "cursor: pointer";
                                                      } else if ($fetchdup->count = 1) {
                                                            $styl = "cursor: pointer;";
                                                      }

                                                ?>
                                                      <tr style="<?php echo $styl; ?>">
                                                            <?php
                                                            $column = $expendituredata->col_nm;
                                                            if ($expendituredata->expense_reasons_subgroup == 0) {
                                                                  $subrsn = 'NA';
                                                            } else {
                                                                  $subqry = mysqli_query($con, "SELECT $column  from $expendituredata->lnkwith WHERE id='$expendituredata->expense_reasons_subgroup'");

                                                                  $submitdt = mysqli_fetch_object($subqry);
                                                                  $subrsn = $submitdt->$column;
                                                            } ?>
                                                            <td> <?php echo $expendituredata->exp_dt; ?></td>
                                                            <td> <?php echo $expendituredata->subtypenm; ?></td>
                                                            <td> <?php echo $subrsn; ?></td>
                                                            <td>
                                                                  <?php
                                                                  $queryimg = mysqli_query($con, "SELECT * FROM `exp_journal_attachment` WHERE `journal_id`='$jrnlid' AND `expenditure_id`='$expendituredata->expid'");
                                                                  while ($fetchimg = mysqli_fetch_object($queryimg)) {
                                                                        $path = $fetchimg->attachment;
                                                                        $extension = pathinfo($path, PATHINFO_EXTENSION);
                                                                  ?>
                                                                        <?php if ($extension == 'xlsx' ||  $extension == 'csv') { ?>
                                                                              <a href="dwnload_file.php?download_file=<?php echo $fetchimg->attachment; ?>"><?php echo $fetchimg->attachment; ?></a>
                                                                        <?php } else { ?>
                                                                              <a href="viewjournalimg.php?id=<?php echo $fetchimg->id; ?>&nmg=<?php echo "new"; ?>&imgid=<?php echo $fetchimg->attachment; ?>" target="_blank"><?php echo $fetchimg->attachment; ?></a>
                                                                        <?php } ?>

                                                                  <?php echo "</br>";
                                                                  }
                                                                  //$fetchimg = mysqli_fetch_object($queryimg);

                                                                  if ($expendituredata->attachment != '') { ?>
                                                                        <a href="viewjournalimg.php?id=<?php echo $expendituredata->expid; ?>&nmg=<?php echo "old"; ?>&imgid=<?php echo $expendituredata->attachment; ?>" target="_blank"><?php echo $expendituredata->attachment; ?></a>
                                                                        <!-- <a class="Update<?php //echo $y; 
                                                                                                ?>" href="#"><?php  //echo $fetchimg->attachment; 
                                                                                                                              ?></a>   -->
                                                                  <?php } else {
                                                                        // echo "NA";
                                                                  } ?>
                                                                  <div id="MyPopupattach<?php echo $y; ?>" class="modal fade" id="myExpModal" role="dialog">
                                                                        <div class="modal-dialog">
                                                                              <div class="modal-content">
                                                                                    <div class="modal-header">
                                                                                          <button type="button" class="close" data-dismiss="modal">
                                                                                                ×</button>
                                                                                          <h4 class="modal-title">
                                                                                                Expense Sheet Attachment
                                                                                          </h4>
                                                                                    </div>
                                                                                    <div class="expmodal-body">
                                                                                          <?php
                                                                                          $path = $expendituredata->attachment;
                                                                                          $extension = pathinfo($path, PATHINFO_EXTENSION);
                                                                                          if ($extension == 'pdf' || $extension == 'xlsx') { ?>
                                                                                                <embed src="uploads/exp_journal/<?php echo $expendituredata->attachment; ?>" style="width:500px; height:500px;padding-left:20px;">
                                                                                          <?php } else { ?>
                                                                                                <div id="imgDiv">
                                                                                                      <img src="uploads/exp_journal/<?php echo $expendituredata->attachment; ?>" style="width:500px; height:500px;padding-left:20px;" />
                                                                                                </div>
                                                                                          <?php } ?>
                                                                                          <a href="dwnload_file.php?download_file=<?php echo $expendituredata->attachment; ?>">Download</a>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                          <input type="button" id="btnClosePopup" value="Close" class="btn btn-danger" data-dismiss="modal">
                                                                                    </div>
                                                                              </div>
                                                                        </div>
                                                                  </div>
                                                                  <script type="text/javascript">
                                                                        $(function() {
                                                                              $("a[class='Update<?php echo $y; ?>']").click(function() {
                                                                                    $("#MyPopupattach<?php echo $y; ?>").modal("show");
                                                                                    return false;
                                                                              });
                                                                        });
                                                                  </script>
                                                            </td>
                                                            <td>&#x20B9; <?php echo $expendituredata->amount; ?></td>
                                                            <td><?php echo $expendituredata->remark; ?></td>
                                                            <td><button onclick="showdtls(<?php echo $components[0] . ',' .  $components[1] . ',' .  $components[2] . ',' .  $fetch->employee_name . ',' . $expendituredata->expense_reasons . ',' . $expendituredata->expense_reasons_subgroup; ?>)" class="btn-primary">Show</button></td>
                                                      </tr>
                                                <?php $y++;
                                                } ?>
                                                <tr>
                                                      <th colspan="4"> <?php echo "Total Amount" ?></th>
                                                      <?php
                                                      $jrnlid = $fetch->id;
                                                      $expenditure = mysqli_query($con, "SELECT sum(`amount`) as ttalamount from exp_journal_expenditure WHERE journal_id='$jrnlid' ");
                                                      $expendituredata = mysqli_fetch_object($expenditure);  ?>
                                                      <th colspan="2"> &#x20B9; <?php echo $expendituredata->ttalamount; ?></td>
                                                </tr>
                                          </table>
                                    </div>
                              </div>
                              <legend>
                                    <h5 class="px-2"><b>Initial Expense Info:-</b></h5>
                              </legend>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="table-responsive">
                                          <table class="table table-bordered">
                                                <tr>
                                                      <th><label>Date :</label></th>
                                                      <th><label>Expense Head :</label></th>
                                                      <th><label>Sub Category :</label></th>
                                                      <th><label>Attachment :</label></th>
                                                      <th><label>Amount : </label></th>
                                                      <th><label>Remark :</label></th>
                                                      <th><label>Details :</label></th>
                                                </tr>
                                                <?php
                                                $jrnlid = $fetch->id;
                                                $expenditure = mysqli_query($con, "SELECT x.`id` AS expid,x.`journal_id`,x.`amount`,x.`expense_reasons`,x.`expense_reasons_subgroup`,x.`attachment`,x.`exp_dt`,x.`remark`,y.* FROM exp_journal_expenditure_orginal x ,fin_grouping_subtype y WHERE journal_id='$jrnlid' AND y.`id`=x.`expense_reasons` ORDER BY x.id ");
                                                $y = 1;
                                                while ($expendituredata = mysqli_fetch_object($expenditure)) {
                                                      $date = $expendituredata->exp_dt;
                                                      $pattern = "/[-\s:]/";
                                                      $components = preg_split($pattern, $date);
                                                ?>
                                                      <tr>
                                                            <?php
                                                            $column = $expendituredata->col_nm;
                                                            if ($expendituredata->expense_reasons_subgroup == 0) {
                                                                  $subrsn = 'NA';
                                                            } else {
                                                                  $subqry = mysqli_query($con, "SELECT $column  from $expendituredata->lnkwith WHERE id='$expendituredata->expense_reasons_subgroup'");
                                                                  $submitdt = mysqli_fetch_object($subqry);
                                                                  $subrsn = $submitdt->$column;
                                                            }
                                                            ?>
                                                            <td> <?php echo $expendituredata->exp_dt; ?></td>
                                                            <td> <?php echo $expendituredata->subtypenm; ?></td>
                                                            <td><?php echo $subrsn; ?></td>
                                                            <td>
                                                                  <?php
                                                                  $queryimg = mysqli_query($con, "SELECT * FROM `exp_journal_attachment` WHERE `journal_id`='$jrnlid' AND `expenditure_id`='$expendituredata->expid'");
                                                                  while ($fetchimg = mysqli_fetch_object($queryimg)) {
                                                                        $path = $fetchimg->attachment;
                                                                        $extension = pathinfo($path, PATHINFO_EXTENSION);
                                                                  ?>
                                                                        <?php if ($extension == 'xlsx' ||  $extension == 'csv') { ?>
                                                                              <a href="dwnload_file.php?download_file=<?php echo $fetchimg->attachment; ?>"><?php echo $fetchimg->attachment; ?></a>
                                                                        <?php } else { ?>
                                                                              <a href="viewjournalimg.php?id=<?php echo $fetchimg->id; ?>&nmg=<?php echo "new"; ?>&imgid=<?php echo $fetchimg->attachment; ?>" target="_blank"><?php echo $fetchimg->attachment; ?></a>
                                                                        <?php } ?>

                                                                  <?php echo "</br>";
                                                                  }
                                                                  if ($expendituredata->attachment != '') { ?>
                                                                        <a href="viewjournalimg.php?imgid=<?php echo $expendituredata->attachment; ?>" target="_blank"><?php echo $expendituredata->attachment; ?></a>
                                                                  <?php } else {
                                                                  } ?>
                                                                  <div id="MyPopupattach<?php echo $y; ?>" class="modal fade" id="myExpModal" role="dialog">
                                                                        <div class="modal-dialog">
                                                                              <div class="modal-content">
                                                                                    <div class="modal-header">
                                                                                          <button type="button" class="close" data-dismiss="modal">
                                                                                                ×</button>
                                                                                          <h4 class="modal-title">
                                                                                                Expense Sheet Attachment
                                                                                          </h4>
                                                                                    </div>
                                                                                    <div class="expmodal-body">
                                                                                          <embed src="uploads/exp_journal/<?php echo $expendituredata->attachment; ?>" style="width:500px; height:500px;padding-left:20px;">
                                                                                          </embed>
                                                                                          <a href="dwnload_file.php?download_file=<?php echo $expendituredata->attachment; ?>">Download</a>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                          <input type="button" id="btnClosePopup" value="Close" class="btn btn-danger" data-dismiss="modal">
                                                                                    </div>
                                                                              </div>
                                                                        </div>
                                                                  </div>
                                                                  <script type="text/javascript">
                                                                        $(function() {
                                                                              $("a[class='Update<?php echo $y; ?>']").click(function() {
                                                                                    $("#MyPopupattach<?php echo $y; ?>").modal("show");
                                                                                    return false;
                                                                              });
                                                                        });
                                                                  </script>
                                                            </td>
                                                            <td>&#x20B9; <?php echo $expendituredata->amount; ?></td>
                                                            <td><?php echo $expendituredata->remark; ?></td>
                                                            <td><button onclick="showdtls(<?php echo $components[0] . ',' .  $components[1] . ',' .  $components[2] . ',' .  $fetch->employee_name . ',' . $expendituredata->expense_reasons . ',' . $expendituredata->expense_reasons_subgroup; ?>)" class="btn-primary">Show</button></td>
                                                      </tr>
                                                <?php $y++;
                                                } ?>
                                                <?php
                                                $jrnlid = $fetch->id;
                                                $expenditure = mysqli_query($con, "SELECT sum(`amount`) as ttalamount from exp_journal_expenditure_orginal WHERE journal_id='$jrnlid' ");
                                                $expendituredata = mysqli_fetch_object($expenditure);  ?>
                                                <tr>
                                                      <th colspan="4"> <?php echo "Total Amount" ?></th>
                                                      <th colspan="2"> &#x20B9; <?php echo $expendituredata->ttalamount; ?></td>
                                                </tr>
                                          </table>
                                    </div>
                              </div>
                              <legend>
                                    <h5 class="px-2"><b>Modification Details :</b></h5>
                              </legend>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="table-responsive">
                                          <table class="table table-bordered">
                                                <thead>
                                                      <tr>
                                                            <th>Designation</th>
                                                            <th>Modify By</th>
                                                            <th>Expense Date</th>
                                                            <th>Expense Head</th>
                                                            <th>Sub Category</th>
                                                            <th>Amount</th>
                                                            <th>Total Amount</th>
                                                            <th>Modify On</th>
                                                      </tr>
                                                </thead>
                                                <tbody>
                                                      <?php
                                                      $hstry_details = mysqli_query($con, "SELECT * FROM exp_jrnl_hstry WHERE journal_id='$id'");
                                                      $cnthsty = mysqli_num_rows($hstry_details);
                                                      if ($cnthsty != 0) {
                                                            $hstry_details = mysqli_query($con, "SELECT x.*,y.`fullname` from exp_jrnl_hstry x, mstr_emp y WHERE x.`journal_id`='$id' AND x.`modify_by`=y.`id`");
                                                            while ($hstydata = mysqli_fetch_object($hstry_details)) {
                                                      ?>
                                                                  <tr>
                                                                        <td><?php echo $hstydata->designation; ?></td>
                                                                        <td><?php echo $hstydata->fullname; ?></td>
                                                                        <td><?php
                                                                              $hstry_append = mysqli_query($con, "SELECT x.*,y.* FROM exp_journal_append_hstry x,fin_grouping_subtype y WHERE x.jid='$id' AND x.jrnl_hsty_id='$hstydata->id' AND  x.rsn=y.id");
                                                                              while ($appenddata = mysqli_fetch_object($hstry_append)) {
                                                                                    echo "<li>" . $appenddata->expn_dt . "</li>";
                                                                              } ?>
                                                                        </td>
                                                                        <?php
                                                                        $hstry_append = mysqli_query($con, "SELECT x.*,y.* FROM exp_journal_append_hstry x,fin_grouping_subtype y WHERE x.`jid`='$id' AND x.`jrnl_hsty_id`='$hstydata->id' AND  x.`rsn`=y.`id`");
                                                                        ?>
                                                                        <td><?php while ($appenddata = mysqli_fetch_object($hstry_append)) {
                                                                                    echo "<li>" . $appenddata->subtypenm . "</li>";
                                                                              } ?>
                                                                        </td>
                                                                        <td>
                                                                              <?php
                                                                              $hstry_append = mysqli_query($con, "SELECT x.*,y.* FROM exp_journal_append_hstry x,fin_grouping_subtype y WHERE x.jid='$id' AND x.jrnl_hsty_id='$hstydata->id' AND  x.rsn=y.id");

                                                                              while ($appenddata = mysqli_fetch_object($hstry_append)) {
                                                                                    $column = $appenddata->col_nm;
                                                                                    // echo $column.$appenddata->lnkwith.$hstydata->expense_reasons_subgroup;
                                                                                    if ($appenddata->sub_rsn == 0) {
                                                                                          echo "<li> NA </li>";
                                                                                    } else {
                                                                                          $subqry = mysqli_query($con, "SELECT $column  from $appenddata->lnkwith WHERE id='$appenddata->sub_rsn'");
                                                                                          $submitdt = mysqli_fetch_object($subqry);
                                                                                          echo "<li>" . $submitdt->$column . "</li>"; ?>
                                                                              <?php }
                                                                              } ?>
                                                                        </td>
                                                                        <td><?php
                                                                              $hstry_append = mysqli_query($con, "SELECT x.*,y.* FROM exp_journal_append_hstry x,fin_grouping_subtype y WHERE x.jid='$id' AND x.jrnl_hsty_id='$hstydata->id' AND  x.rsn=y.id");
                                                                              while ($appenddata = mysqli_fetch_object($hstry_append)) {
                                                                                    echo "<li>" . $appenddata->amnt . "</li>";
                                                                              } ?></td>
                                                                        <td><?php echo $hstydata->total_amount; ?></td>
                                                                        <td><?php echo $hstydata->updt_on; ?></td>
                                                                  </tr>
                                                            <?php }
                                                      } else { ?>
                                                            <tr>
                                                                  <td colspan="7" align='center'><b>No Modification Made Yet !!!</b></td>
                                                            </tr>
                                                      <?php }
                                                      ?>
                                                </tbody>
                                          </table>
                                    </div>
                                    <!------table-responsive-------->
                              </div>
                              <!-- only when approval needed ... !!! -->
                              <?php
                              $sessionid = $_SESSION['ERP_SESS_ID'];
                              $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$id' ORDER BY `id` DESC");
                              $fetchqapprv = mysqli_fetch_object($sql);
                              if ($fetch->is_new == '1') {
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
                                    if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $frstapprvrid == $sessionid) {
                                          $test = 1;
                                          $ncnt = "1";
                                    }
                                    if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $sectapprvrid == $sessionid) {
                                          $test = 2;
                                          $ncnt = "1";
                                    }
                                    if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $sectapprvrid == $sessionid) {
                                          $test = 2;
                                          $ncnt = "1";
                                    }
                                    if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $sectapprvrid == $sessionid) {
                                          $test = 2;
                                          $ncnt = "1";
                                    }
                                    if ($fetch->organisation != "5" && $fetchqapprv->aprvl_stg == "2" && ($sessionid == "536")) {
                                          $test = 3;
                                          $ncnt = "1";
                                    }
                                    if ($fetch->organisation == "5" && $fetchqapprv->aprvl_stg == "2" && $sessionid == "740") {
                                          $test = 3;
                                          $ncnt = "1";
                                    }
                                    if ($fetchqapprv->aprvl_stg == "9" && ($sessionid == "1" || $sessionid == "895")) {  //  Code Added hear for new finl approver #24-10-2024 Sreedhar  # k.k sir
							$test = 3;
							$ncnt = "1";
						}
                              }
                              ?>
                              <?php
                              if ($fetch->organisation == "5") {
                                    $commempid = array('740'); //740: Rahul sharma
                              } else {
                                    $commempid = array('536'); //536: Sasmita Pradhan
                              }

                              $sessionid = $_SESSION['ERP_SESS_ID'];
                              $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$id'");
                              $fetchqapprv = mysqli_fetch_object($sql);

                              $prjcnt = mysqli_num_rows($sql);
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
                              if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $frstapprvrid == $sessionid) {
                                    $cnt = "1";
                                    $test = 1;
                              }
                              if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $sessionid) {
                                    $test = 2;
                                    $cnt = "1";
                              }

                              if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $sessionid) {
                                    $test = 2;
                                    $cnt = "1";
                              }
                              if ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && in_array($sessionid, $commempid)) {
                                    $test = 3;
                                    $cnt = "1";
                              }if ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "1" && ($sessionid == "1" || $sessionid == "895")) { // Code Added hear for new finl approver #24-10-2024 Sreedhar  # k.k sir
						$test = 3;
						$ncnt = "1";
					} ?>
                              <?php if ($cnt == 1 || $ncnt == 1) {  ?>
                                    <div style="margin-right:100px" align="center">
                                          <button id="track<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs"><strong>Modify</strong></button>
                                          <button type="button" class="btn btn-success btn-xs" name="apprvstg" id="apprvstg<?php echo $id; ?>">APPROVE</button>
                                          &nbsp;&nbsp;&nbsp;&nbsp;
                                          <?php if ($approv != 3) { ?>
                                                <!-- <a href="viewjournalentry.php?id=<?= $id ?>&sessionid=<?= $sessionid ?>&referrer=<?= base64_encode($referrer) ?>" onClick="return confirm('Are You Sure You Want to Approve?');"><button class="btn btn-success btn-xs"><strong>APPROVE</strong></button></a> -->
                                          <?php } ?>
                                          <!--<a href="viewjournalentry.php?cid=<?= $id ?>&sessionid=<?= $sessionid ?>&referrer=<?= base64_encode($referrer) ?>" onClick="return confirm('Are You Sure You Want to Cancel?');"><button class="btn btn-danger btn-xs"><strong>Cancel</strong></button></a>-->
                                          <button type="button" class="btn btn-danger btn-xs" name="cancelstg" id="cancelstg<?php echo $id; ?>">Cancel</button>
                                          <button type="button" class="btn btn-warning btn-xs" name="rejectstg" id="rejectstg<?php echo $id; ?>">Recheck</button>
                                    </div>
                                    <div id="apprvdje<?php echo $id; ?>" style="display: none;">
                                          <form method="post" class="forms-sample">
                                                <div class="row">
                                                      <div class="col-lg-2" style="float: right;">
                                                            <input type="hidden" name="referrer" id="referrer" value="<?php echo base64_encode($referrer) ?>">
                                                            <input type="hidden" name="sessid" id="sessid" value="<?php echo $sessionid; ?>">
                                                            <input type="hidden" name="vid" id="vid" value="<?php echo $id; ?>">
                                                            <input type="submit" name="fapprv" id="fapprv" value="Submit & Approve" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder; ">
                                                      </div>
                                                      <div class="col-lg-6" style="float: right;">
                                                            <div class="form-group">
                                                                  <label for="cncl_res" style="color: #de140e;">Reason</label>
                                                                  <textarea class="form-control" name="appv_res" id="appv_res" rows="3" style="resize: none;" required placeholder=""></textarea>
                                                            </div>
                                                      </div>
                                                </div>
                                          </form>
                                    </div>
                                    <div id="canceldje<?php echo $id; ?>" style="display: none;">
                                          <form method="post" class="forms-sample">
                                                <div class="row">
                                                      <div class="col-lg-2" style="float: right;">
                                                            <input type="hidden" name="referrer" id="referrer" value="<?php echo base64_encode($referrer) ?>">
                                                            <input type="hidden" name="sessid" id="sessid" value="<?php echo $sessionid; ?>">
                                                            <input type="hidden" name="vid" id="vid" value="<?php echo $id; ?>">
                                                            <input type="submit" name="fcancel" id="fcancel" value="Submit & Cancel" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder; ">
                                                      </div>
                                                      <div class="col-lg-6" style="float: right;">
                                                            <div class="form-group">
                                                                  <label for="cncl_res" style="color: #de140e;">Cancel Reason</label>
                                                                  <textarea class="form-control" name="cancel_res" id="cancel_res" rows="3" style="resize: none;" required placeholder=""></textarea>
                                                            </div>
                                                      </div>
                                                </div>
                                          </form>
                                    </div>
                                    <div id="rejectdje<?php echo $id; ?>" style="display: none;">
                                          <form method="post" class="forms-sample">
                                                <div class="row">
                                                      <div class="col-lg-2" style="float: right;">
                                                            <input type="hidden" name="referrer" id="referrer" value="<?php echo base64_encode($referrer) ?>">
                                                            <input type="hidden" name="sessid" id="sessid" value="<?php echo $sessionid; ?>">
                                                            <input type="hidden" name="vid" id="vid" value="<?php echo $id; ?>">
                                                            <input type="submit" name="freject" id="freject" value="Submit & Recheck" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder; ">
                                                      </div>
                                                      <div class="col-lg-6" style="float: right;">
                                                            <div class="form-group">
                                                                  <?php $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
                                                                  $mstrdata = mysqli_fetch_object($expfordetail);
                                                                  $emp_type = $mstrdata->emp_type;
                                                                  $prj_co = $mstrdata->prj_co;
                                                                  $dept_head = $mstrdata->dept_head;
                                                                  ?>
                                                                  <input type="hidden" name="emptyp" id="emptyp" value="<?php echo $emp_type; ?>">
                                                                  <label for="cncl_res" style="color: #de140e;">Recheck Reason</label>
                                                                  <textarea class="form-control" name="reject_res" id="reject_res" rows="3" style="resize: none;" required placeholder=""></textarea>
                                                            </div>
                                                      </div>
                                                </div>
                                          </form>
                                    </div>
                                    <script type="text/javascript">
                                          jQuery(document).ready(function() {
                                                jQuery('#apprvstg<?php echo $id; ?>').on('click', function(event) {
                                                      jQuery('#apprvdje<?php echo $id; ?>').toggle('show');
                                                });
                                          });
                                    </script>
                                    <script type="text/javascript">
                                          jQuery(document).ready(function() {
                                                jQuery('#cancelstg<?php echo $id; ?>').on('click', function(event) {
                                                      jQuery('#canceldje<?php echo $id; ?>').toggle('show');
                                                });
                                          });
                                    </script>
                                    <script type="text/javascript">
                                          jQuery(document).ready(function() {
                                                jQuery('#rejectstg<?php echo $id; ?>').on('click', function(event) {
                                                      jQuery('#rejectdje<?php echo $id; ?>').toggle('show');
                                                });
                                          });
                                    </script>
                                    <script>
                                          // This Script is Dynamic Hide/Show for "Tracking Report" Table.
                                          $(document).ready(function() {
                                                $("#showtrack<?php echo $fetch->id; ?>").hide();
                                                $("#track<?php echo $fetch->id; ?>").click(function() {
                                                      $("#showtrack<?php echo $fetch->id; ?>").show();
                                                });
                                                $("#ctrack<?php echo $fetch->id; ?>").click(function() {
                                                      $("#showtrack<?php echo $fetch->id; ?>").hide();
                                                });
                                          });
                                    </script>
                                    <table class="table table-bordered" border='1' id="showtrack<?php echo $fetch->id; ?>" style="margin-top: 10px">
                                          <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
                                                <!-- for designation   -->
                                                <?php
                                                if ($test == '1') { ?>
                                                      <input type="hidden" id="" name="designation" value="<?php echo "Project Coordinator"; ?>">
                                                <?php } else if ($test == '2') { ?>
                                                      <input type="hidden" id="designation" name="designation" value="<?php echo "Department head"; ?>">
                                                <?php } else if ($test == '3') { ?>
                                                      <input type="hidden" id="designation" name="designation" value="<?php echo "Commercial Employee"; ?>">
                                                <?php } else if ($test == '4') { ?>
                                                      <input type="hidden" id="designation" name="designation" value="<?php echo "Commercial Head"; ?>">
                                                <?php }
                                                if ($test == '5') { ?>
                                                      <input type="hidden" id="designation" name="designation" value="<?php echo "Financial Employee"; ?>">
                                                <?php } else if ($test == '6') { ?>
                                                      <input type="hidden" id="designation" name="designation" value="<?php echo "Financial Employee"; ?>">
                                                <?php } ?>
                                                <thead>
                                                      <?php if ($com_empid == $sessionid) { ?>
                                                            <tr>
                                                                  <td colspan="2" style="text-align: center;"><label>Select Organisation</label></td>
                                                                  <td colspan="5">
                                                                        <select class="form-control" name="orgnstn" id='orgnstn' required>
                                                                              <?php
                                                                              if ($com_empid == $sessionid) {
                                                                                    $orgns = mysqli_query($con, "SELECT organisation FROM exp_journal_entry WHERE `status`='1' AND id='$id'");
                                                                                    $sd = mysqli_fetch_object($orgns);
                                                                                    $orgid = $sd->organisation;
                                                                                    echo $orgid;
                                                                                    $orgnm = mysqli_query($con, "SELECT * FROM prj_organisation WHERE `status`='1' AND id='$orgid'");
                                                                                    $orgdetl = mysqli_fetch_object($orgnm);
                                                                                    echo "<option value='" . $orgdetl->id . "'>" . $orgdetl->organisation . "</option>";
                                                                              } ?>
                                                                              <option value='' style="text-align: center;">--Select Organisation--</option>
                                                                              <?php $orgns = mysqli_query($con, "SELECT * FROM prj_organisation WHERE `status`='1'");
                                                                              while ($orgdata = mysqli_fetch_object($orgns)) {
                                                                                    echo "<option value='" . $orgdata->id . "'>" . $orgdata->organisation . "</option>";
                                                                              } ?>
                                                                        </select>
                                                                  </td>
                                                            </tr>
                                                      <?php } ?>
                                                      <tr>
                                                            <th>#</th>
                                                            <th><label>Date </label></th>
                                                            <th><label>Expense Reasons </label></th>
                                                            <th><label>Reason Sub Category</label></th>
                                                            <th><label>Amount </label></th>
                                                            <th><label>Attachment </label></th>
                                                            <th><label>Remarks </label></th>
                                                      </tr>
                                                </thead>
                                                <?php
                                                $jrnlid = $fetch->id;
                                                $k = 1;
                                                $expenditure = mysqli_query($con, "SELECT x.`id` AS expid, x.`journal_id`, x.`amount`, x.`expense_reasons`, x.`expense_reasons_subgroup`, x.`attachment`, x.`exp_dt`, x.`remark`,y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE journal_id='$jrnlid' AND y.`id`=x.`expense_reasons` ORDER BY x.`id` ");
                                                $t = 200;
                                                while ($expendituredata = mysqli_fetch_object($expenditure)) { ?>
                                                      <script type="text/javascript">
                                                            $(document).ready(function() {
                                                                  $("#expres<?php echo $t; ?>").change(function() {
                                                                        // var did = $(this).attr("data-id");
                                                                        var expres = $("#expres<?php echo $t; ?>").val();
                                                                        if (expres != '') {
                                                                              $.ajax({
                                                                                    url: "expres.php",
                                                                                    data: {
                                                                                          exp: expres
                                                                                    },
                                                                                    type: 'POST',
                                                                                    success: function(hulk) {
                                                                                          var pd = $.trim(hulk);
                                                                                          $("#expresdt<?php echo $t; ?>").html(pd);
                                                                                    }
                                                                              });
                                                                        } else {
                                                                              $("#expresdt<?php echo $t; ?>").html('<option value="">Select Expense Reason</option>');
                                                                        }
                                                                  });
                                                            });
                                                      </script>
                                                      <tbody>
                                                            <tr>
                                                                  <td><?php echo $k; ?></td>
                                                                  <input type="hidden" name="exporg_id[]" id="exporg_id" value="<?php echo $expendituredata->expid; ?>">
                                                                  <td><input type="text" class="form-control dtt validchk1" name="exp_dt[]" id="exp_dt1" data-id="1" placeholder="Enter Date" value="<?php echo $expendituredata->exp_dt; ?>"></td>
                                                                  <td>
                                                                        <select class="form-control" name="expres[]" id='expres<?php echo $t; ?>' data-id='<?php echo $t; ?>' required>
                                                                              <option value='<?php echo $expendituredata->expense_reasons; ?>'><?php echo $expendituredata->subtypenm; ?></option>
                                                                              <option value=''>--select expense reason--</option>
                                                                              <?php
                                                                              $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype`  WHERE `status`='1'");
                                                                              while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                                                    echo "<option value='" . $fthbms->id . "'>" . $fthbms->subtypenm . "</option>";
                                                                              } ?>
                                                                        </select>
                                                                  </td>
                                                                  <td>
                                                                        <?php  // echo "expresdt$i".$i;
                                                                        ?>
                                                                        <select class="form-control" name="expresdt[]" id='<?php echo "expresdt$t"; ?>' required>
                                                                              <?php
                                                                              $column = $expendituredata->col_nm;
                                                                              if ($expendituredata->expense_reasons_subgroup == 0) {
                                                                                    echo "<option value='0'>NA</option>";
                                                                              } else {
                                                                                    $subqry = mysqli_query($con, "SELECT $column  from $expendituredata->lnkwith WHERE id='$expendituredata->expense_reasons_subgroup'");
                                                                                    $submitdt = mysqli_fetch_object($subqry);
                                                                                    echo "<option value='" . $expendituredata->expense_reasons_subgroup . "'>" . $submitdt->$column . "</option>";
                                                                              }  ?>
                                                                        </select>
                                                                  </td>
                                                                  <td>
                                                                        <div class="input-group">
                                                                              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                              <input type="number" step="0.01" class="form-control sum" id="amnt" name="amount[]" value="<?php echo $expendituredata->amount; ?>" placeholder="Amount Expense for " autocomplete="off" onkeyup="calc();">
                                                                        </div>
                                                                  </td>
                                                                  <td>
                                                                        <input type="text" class="form-control" name="attach[]" id="attach" value="<?php echo $expendituredata->attachment; ?>" placeholder="attachment" readonly>
                                                                  </td>
                                                                  <td>
                                                                        <input type="text" class="form-control" name="remark[]" id="remark" value="<?php echo $expendituredata->remark; ?>" placeholder="Remarks">
                                                                  </td>
                                                            </tr>
                                                      <?php $k++;
                                                      $t++;
                                                } ?>
                                                      <tr>
                                                            <th colspan="3">Total Amount</th>
                                                            <th>
                                                                  <div class="form-group">
                                                                        <div class="input-group">
                                                                              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                              <?php
                                                                              $jrnlid = $fetch->id;
                                                                              //echo $jrnlid;
                                                                              $expenditure = mysqli_query($con, "SELECT sum(`amount`) as ttalamount from exp_journal_expenditure WHERE journal_id='$jrnlid'");
                                                                              $expendituredata = mysqli_fetch_object($expenditure);
                                                                              ?>
                                                                              <input type="text" class="form-control" name="total_amount" id="total_amount" placeholder="Total amount here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                            echo $expendituredata->ttalamount;
                                                                                                                                                                                                      } ?>" readonly>
                                                                        </div>
                                                                  </div>
                                                                  <input type="hidden" name="aprvstatus" id="aprvstatus" value="<?php echo $fetch->apprvl_stg; ?>">
                                                                  <input type="hidden" name="organstn" id="organstn" value="<?php echo $fetch->organisation; ?>">
                                                                  <input type="hidden" name="empnm" id="empnm" value="<?php echo $fetch->employee_name; ?>">
                                                                  <input type="hidden" name="created_by" id="created_by" value="<?php echo $fetch->created_by; ?>">
                                                                  <input type="hidden" name="created_on" id="created_on" value="<?php echo $fetch->created_on; ?>">
                                                                  <input type="hidden" name="project" id="project" value="<?php echo $fetch->project; ?>">
                                                                  <input type="hidden" name="dt" id="dt" value="<?php echo $fetch->dt; ?>">
                                                                  <input type="hidden" name="referrer" value="<?= $referrer ?>">
                                                            </th>
                                                            <td>
                                                                  <div class="form-group">
                                                                        <textarea class="form-control" name="appv_res" id="appv_res" rows="3" style="resize: none;" required placeholder="Remarks..."></textarea>
                                                                  </div>
                                                            </td>
                                                            <td><input type="submit" name="updatesbmt" id="updatesbmt" value="SUBMIT AND APPROVE" class="btn btn-primary btn-xs">&nbsp;&nbsp;<button id="ctrack<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></td>
                                                      </tr>
                                                      </tbody>
                                          </form>
                                    </table>
                              <?php } ?>
                              </table>
                              <legend>
                                    <h5 class="px-2"><b>Expense Approval Status Info:- </b></h5>
                              </legend>
                              <div class="col-lg-12 col-md-12">
                                    <div class="table-responsive">
                                          <?php if ($fetch->is_new == '1') { ?>
                                                <table class="table table-bordered">
                                                      <tr>
                                                            <th width="10%" style="background-color: #85929E;color: white;">Status :</th>
                                                            <th width="25%" style="background-color: #85929E;color: white;">Approval Stage Status :</th>
                                                            <th width="25%" style="background-color: #85929E;color: white;">Message :</th>
                                                            <th width="15%" style="background-color: #85929E;color: white;">Date :</th>
                                                            <th width="25%" style="background-color: #85929E;color: white;">Status By:</th>
                                                      </tr>
                                                      <?php
                                                      $enteredid = $_SESSION['ERP_SESS_ID'];
                                                      $result = mysqli_query($con, "SELECT * FROM `exp_journal_approval_new` WHERE `jrnl_id`='$jrnlid'");
                                                      $st = 1;
                                                      while ($fetch = mysqli_fetch_object($result)) { ?>
                                                            <tr>
                                                                  <td><?php echo $st; ?></td>
                                                                  <td><?php echo $fetch->action; ?></td>
                                                                  <td><?php echo $fetch->aprvl_msg; ?></td>
                                                                  <td><?php echo $fetch->created_on; ?></td>
                                                                  <td>
                                                                        <?php
                                                                        $sqlqwerty = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$fetch->aprvl_id'");
                                                                        $fetchqwerty = mysqli_fetch_object($sqlqwerty);   ?>
                                                                        <?php echo "$fetchqwerty->fullname"; ?>
                                                                  </td>
                                                            </tr>
                                                      <?php $st++;
                                                      } ?>
                                                </table>
                                          <?php  } else {  ?>
                                                <table class="table table-bordered">
                                                      <tr>
                                                            <th width="10%" style="background-color: #85929E;color: white;">Status :</th>
                                                            <th width="25%" style="background-color: #85929E;color: white;">Approval Stage Status :</th>
                                                            <th width="25%" style="background-color: #85929E;color: white;">Message :</th>
                                                            <th width="15%" style="background-color: #85929E;color: white;">Date :</th>
                                                            <th width="25%" style="background-color: #85929E;color: white;">Status By:</th>
                                                      </tr>
                                                      <tr>
                                                            <td>Raised</td>
                                                            <td>Raised by
                                                                  <?php
                                                                  $sqlqwerty = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
                                                                  $fetchqwerty = mysqli_fetch_object($sqlqwerty);   ?>
                                                                  <?php echo "$fetchqwerty->fullname"; ?>
                                                            </td>
                                                            <td><?php echo $fetch->msg; ?></td>
                                                            <td><?php $crtd = $fetch->created_on;
                                                                  echo date('Y-m-d', strtotime($crtd)); ?></td>
                                                            <td>
                                                                  <?php
                                                                  $sqlqwerty = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
                                                                  $fetchqwerty = mysqli_fetch_object($sqlqwerty);   ?>
                                                                  <?php echo "$fetchqwerty->fullname"; ?>
                                                            </td>
                                                      </tr>
                                                      <?php
                                                      $rsqlquery = mysqli_query($con, "SELECT * FROM `exp_journal_approval_rej` WHERE `journal_id`='$jrnlid'");
                                                      $rcnt = mysqli_num_rows($rsqlquery);
                                                      while ($rdata = mysqli_fetch_object($rsqlquery)) {
                                                            if ($rcnt > 0) {
                                                                  // $rdata=mysqli_fetch_object($rsqlquery)
                                                      ?>
                                                                  <?php if ($rdata->pro_co_id != "0") { ?>
                                                                        <tr>
                                                                              <td>
                                                                                    <?php
                                                                                    if ($rdata->pro_co_status == "1") {
                                                                                          $status = "Approved";
                                                                                    } elseif ($rdata->pro_co_status == "2") {
                                                                                          $status = "Cancelled";
                                                                                    } elseif ($rdata->pro_co_status == "3") {
                                                                                          $status = "Rechecked";
                                                                                    }
                                                                                    echo $status;
                                                                                    ?>
                                                                              </td>
                                                                              <td>Project Coordinator</td>
                                                                              <td><?php echo $rdata->pro_co_apprv_rsn; ?></td>
                                                                              <td><?php echo $rdata->pro_co_appv_dt; ?></td>
                                                                              <td>
                                                                                    <?php
                                                                                    $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$rdata->pro_co_id'");
                                                                                    $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                                    echo $empnm = $fetchqwerty->fullname;
                                                                                    ?>
                                                                              </td>
                                                                        </tr>
                                                            <?php }
                                                            } ?>
                                                            <?php
                                                            if ($rcnt > 0) {
                                                                  if ($rdata->depthd_id != "0") { ?>
                                                                        <tr>
                                                                              <td>
                                                                                    <?php
                                                                                    if ($rdata->depthd_status == "1") {
                                                                                          $status = "Approved";
                                                                                    } elseif ($rdata->depthd_status == "2") {
                                                                                          $status = "Cancelled";
                                                                                    } elseif ($rdata->depthd_status == "3") {
                                                                                          $status = "Rechecked";
                                                                                    }
                                                                                    echo $status;
                                                                                    ?>
                                                                              </td>
                                                                              <td>Department Head</td>
                                                                              <td><?php echo $rdata->depthd_apprv_rsn; ?></td>
                                                                              <td><?php echo $rdata->depthd_appv_dt; ?></td>
                                                                              <td>
                                                                                    <?php
                                                                                    $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$rdata->depthd_id'");
                                                                                    $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                                    echo $empnm = $fetchqwerty->fullname;
                                                                                    ?>
                                                                              </td>
                                                                        </tr>
                                                            <?php }
                                                            } ?>
                                                            <?php
                                                            if ($rcnt > 0) {
                                                                  if ($rdata->comm_emp_id != "0") { ?>
                                                                        <tr>
                                                                              <td>
                                                                                    <?php
                                                                                    if ($rdata->comm_emp_status == "1") {
                                                                                          $status = "Approved";
                                                                                    } elseif ($rdata->comm_emp_status == "2") {
                                                                                          $status = "Cancelled";
                                                                                    } elseif ($rdata->comm_emp_status == "3") {
                                                                                          $status = "Rechecked";
                                                                                    }
                                                                                    echo $status;
                                                                                    ?>
                                                                              </td>
                                                                              <td>Commercial employee</td>
                                                                              <td><?php echo $rdata->comm_emp_apprv_rsn; ?></td>
                                                                              <td><?php echo $rdata->comm_emp_appv_dt; ?></td>
                                                                              <td>
                                                                                    <?php
                                                                                    $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$rdata->comm_emp_id'");
                                                                                    $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                                    echo $empnm = $fetchqwerty->fullname;
                                                                                    ?>
                                                                              </td>
                                                                        </tr>
                                                            <?php }
                                                            } ?>
                                                            <?php
                                                            if ($rcnt > 0) {
                                                                  if ($rdata->comm_hd_id != "0") { ?>
                                                                        <tr>
                                                                              <td>
                                                                                    <?php
                                                                                    if ($rdata->comm_hd_status == "1") {
                                                                                          $status = "Approved";
                                                                                    } elseif ($rdata->comm_hd_status == "2") {
                                                                                          $status = "Cancelled";
                                                                                    } elseif ($rdata->comm_hd_status == "3") {
                                                                                          $status = "Rechecked";
                                                                                    }
                                                                                    echo $status;
                                                                                    ?>
                                                                              </td>
                                                                              <td>Commercial Head</td>
                                                                              <td><?php echo $rdata->comm_hd_apprv_rsn; ?></td>
                                                                              <td><?php echo $rdata->comm_hd_appv_dt; ?></td>
                                                                              <td>
                                                                                    <?php
                                                                                    $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$rdata->comm_hd_id'");
                                                                                    $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                                    echo $empnm = $fetchqwerty->fullname;
                                                                                    ?>
                                                                              </td>
                                                                        </tr>
                                                            <?php }
                                                            } ?>
                                                            <?php
                                                            if ($rcnt > 0) {
                                                                  if ($rdata->fin_emp_id != "0") { ?>
                                                                        <tr>
                                                                              <td>
                                                                                    <?php
                                                                                    if ($rdata->fin_emp_status == "1") {
                                                                                          $status = "Approved";
                                                                                    } elseif ($rdata->fin_emp_status == "2") {
                                                                                          $status = "Cancelled";
                                                                                    } elseif ($rdata->fin_emp_status == "3") {
                                                                                          $status = "Rechecked";
                                                                                    }
                                                                                    echo $status;
                                                                                    ?>
                                                                              </td>
                                                                              <td>Finance Employee</td>
                                                                              <td><?php echo $rdata->fin_emp_apprv_rsn; ?></td>
                                                                              <td><?php echo $rdata->fin_emp_appv_dt; ?></td>
                                                                              <td>
                                                                                    <?php
                                                                                    $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$rdata->fin_emp_id'");
                                                                                    $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                                    echo $empnm = $fetchqwerty->fullname;
                                                                                    ?>
                                                                              </td>
                                                                        </tr>
                                                            <?php }
                                                            } ?>
                                                            <?php
                                                            if ($rcnt > 0) {
                                                                  if ($rdata->fin_hd_id != "0") { ?>
                                                                        <tr>
                                                                              <td>
                                                                                    <?php
                                                                                    if ($rdata->fin_hd_status == "1") {
                                                                                          $status = "Approved";
                                                                                    } elseif ($rdata->fin_hd_status == "2") {
                                                                                          $status = "Cancelled";
                                                                                    } elseif ($rdata->fin_hd_status == "3") {
                                                                                          $status = "Rechecked";
                                                                                    }
                                                                                    echo $status;
                                                                                    ?>
                                                                              </td>
                                                                              <td>Finance Head</td>
                                                                              <td><?php echo $rdata->fin_hd_apprv_rsn; ?></td>
                                                                              <td><?php echo $rdata->fin_hd_appv_dt; ?></td>
                                                                              <td>
                                                                                    <?php
                                                                                    $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$rdata->fin_hd_id'");
                                                                                    $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                                    echo $empnm = $fetchqwerty->fullname;
                                                                                    ?>
                                                                              </td>
                                                                        </tr>
                                                            <?php }
                                                            } ?>
                                                            <?php
                                                            if ($rcnt > 0) {
                                                            ?>
                                                                  <tr>
                                                                        <td>Raised</td>
                                                                        <td>Raised by
                                                                              <?php
                                                                              $sqlqwerty = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
                                                                              $fetchqwerty = mysqli_fetch_object($sqlqwerty);   ?>
                                                                              <?php echo "$fetchqwerty->fullname"; ?>
                                                                        </td>
                                                                        <td><?php echo $fetch->msg; ?></td>
                                                                        <td><?php $crtd = $fetch->created_on;
                                                                              echo date('Y-m-d', strtotime($crtd)); ?></td>
                                                                        <td>
                                                                              <?php
                                                                              $sqlqwerty = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
                                                                              $fetchqwerty = mysqli_fetch_object($sqlqwerty);   ?>
                                                                              <?php echo "$fetchqwerty->fullname"; ?>
                                                                        </td>
                                                                  </tr>
                                                            <?php } ?>
                                                      <?php } ?>
                                                      <?php
                                                      $sqlquery = mysqli_query($con, "SELECT * FROM `exp_journal_approval` WHERE `journal_id`='$jrnlid'");

                                                      $cnt = mysqli_num_rows($sqlquery);
                                                      if ($cnt > 0) {
                                                            $data = mysqli_fetch_object($sqlquery) ?>
                                                            <?php if ($data->pro_co_id != "0") { ?>
                                                                  <tr>
                                                                        <td>
                                                                              <?php
                                                                              if ($data->pro_co_status == "1") {
                                                                                    $status = "Approved";
                                                                              } elseif ($data->pro_co_status == "2") {
                                                                                    $status = "Cancelled";
                                                                              }
                                                                              echo $status;
                                                                              ?>
                                                                        </td>
                                                                        <td>Project Coordinator</td>
                                                                        <td><?php echo $data->pro_co_apprv_rsn; ?></td>
                                                                        <td><?php echo $data->pro_co_appv_dt; ?></td>
                                                                        <td>
                                                                              <?php
                                                                              $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$data->pro_co_id'");
                                                                              $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                              echo $empnm = $fetchqwerty->fullname;
                                                                              ?>
                                                                        </td>
                                                                  </tr>
                                                            <?php  } ?>
                                                            <?php
                                                            if ($data->depthd_id != "0") { ?>
                                                                  <tr>
                                                                        <td>
                                                                              <?php
                                                                              if ($data->depthd_status == "1") {
                                                                                    $status = "Approved";
                                                                              } elseif ($data->depthd_status == "2") {
                                                                                    $status = "Cancelled";
                                                                              }
                                                                              echo $status;
                                                                              ?>
                                                                        </td>
                                                                        <td>Department Head</td>
                                                                        <td><?php echo $data->depthd_apprv_rsn; ?></td>
                                                                        <td><?php echo $data->depthd_appv_dt; ?></td>
                                                                        <td>
                                                                              <?php
                                                                              $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$data->depthd_id'");
                                                                              $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                              echo $empnm = $fetchqwerty->fullname;
                                                                              ?>
                                                                        </td>
                                                                  </tr>
                                                            <?php  } ?>
                                                            <?php
                                                            if ($data->comm_emp_id != "0") { ?>
                                                                  <tr>
                                                                        <td>
                                                                              <?php
                                                                              if ($data->comm_emp_status == "1") {
                                                                                    $status = "Approved";
                                                                              } elseif ($data->comm_emp_status == "2") {
                                                                                    $status = "Cancelled";
                                                                              }
                                                                              echo $status;
                                                                              ?>
                                                                        </td>
                                                                        <td>Commercial employee</td>
                                                                        <td><?php echo $data->comm_emp_apprv_rsn; ?></td>
                                                                        <td><?php echo $data->comm_emp_appv_dt; ?></td>
                                                                        <td>
                                                                              <?php
                                                                              $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$data->comm_emp_id'");
                                                                              $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                              echo $empnm = $fetchqwerty->fullname;
                                                                              ?>
                                                                        </td>
                                                                  </tr>
                                                            <?php  } ?>
                                                            <?php
                                                            if ($data->comm_hd_id != "0") { ?>
                                                                  <tr>
                                                                        <td>
                                                                              <?php
                                                                              if ($data->comm_hd_status == "1") {
                                                                                    $status = "Approved";
                                                                              } elseif ($data->comm_hd_status == "2") {
                                                                                    $status = "Cancelled";
                                                                              }
                                                                              echo $status;
                                                                              ?>
                                                                        </td>
                                                                        <td>Commercial Head</td>
                                                                        <td><?php echo $data->comm_hd_apprv_rsn; ?></td>
                                                                        <td><?php echo $data->comm_hd_appv_dt; ?></td>
                                                                        <td>
                                                                              <?php
                                                                              $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$data->comm_hd_id'");
                                                                              $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                              echo $empnm = $fetchqwerty->fullname;
                                                                              ?>
                                                                        </td>
                                                                  </tr>
                                                            <?php  } ?>
                                                            <?php
                                                            if ($data->fin_emp_id != "0") { ?>
                                                                  <tr>
                                                                        <td>
                                                                              <?php
                                                                              if ($data->fin_emp_status == "1") {
                                                                                    $status = "Approved";
                                                                              } elseif ($data->fin_emp_status == "2") {
                                                                                    $status = "Cancelled";
                                                                              }
                                                                              echo $status;
                                                                              ?>
                                                                        </td>
                                                                        <td>Finance Employee</td>
                                                                        <td><?php echo $data->fin_emp_apprv_rsn; ?></td>
                                                                        <td><?php echo $data->fin_emp_appv_dt; ?></td>
                                                                        <td>
                                                                              <?php
                                                                              $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$data->fin_emp_id'");
                                                                              $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                              echo $empnm = $fetchqwerty->fullname;
                                                                              ?>
                                                                        </td>
                                                                  </tr>
                                                            <?php  } ?>
                                                            <?php
                                                            if ($data->fin_hd_id != "0") { ?>
                                                                  <tr>
                                                                        <td>
                                                                              <?php
                                                                              if ($data->fin_hd_status == "1") {
                                                                                    $status = "Approved";
                                                                              } elseif ($data->fin_hd_status == "2") {
                                                                                    $status = "Cancelled";
                                                                              }
                                                                              echo $status;
                                                                              ?>
                                                                        </td>
                                                                        <td>Finance Head</td>
                                                                        <td><?php echo $data->fin_hd_apprv_rsn; ?></td>
                                                                        <td><?php echo $data->fin_hd_appv_dt; ?></td>
                                                                        <td>
                                                                              <?php
                                                                              $sqlqwerty = mysqli_query($con, "SELECT fullname from `mstr_emp` WHERE id='$data->fin_hd_id'");
                                                                              $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                                                                              echo $empnm = $fetchqwerty->fullname;
                                                                              ?>
                                                                        </td>
                                                                  </tr>
                                                            <?php  } ?>
                                                      <?php
                                                      } else { ?>
                                                            <tr>
                                                                  <th colspan="4" class="text-center"> No Records Found...</th>
                                                            </tr>
                                                      <?php } ?>
                                                </table>
                                          <?php } ?>
                                    </div>
                              </div><!-- col-lg-12 col-md-12 -->
                        </div>
                        <!-- /.panel-body -->
                  </div>
                  <!-- col-lg-12 col-md-12 -->
            </div>
      </section>
</div>
<!-- page-wrapper-->
</div>
<!-- wrapper-->
<?php require_once('../../new_footer.php'); ?>
<script type="text/javascript">
      function showdtls(exp_yr, exp_mnt, exp_date, empid, headid, subproid) {
            var exp_yr = exp_yr;
            var exp_mnt = exp_mnt;
            var exp_date = exp_date;
            var exp_dt = exp_yr + '-' + exp_mnt + '-' + exp_date;
            var empid = empid;
            var headid = headid;
            var subproid = subproid;
            var empnm = empid;
            var expres = headid;
            var expresdt = subproid;
            if (empid == '') {
                  $('#empnm').css("border", "2px solid #ec1313");
                  alert("Enter Request For Name");
                  $('#empnm').focus();
                  return false;
            }
            $.ajax({
                  url: "ajaxchkdup.php",
                  type: "POST",
                  data: {
                        action: "empdtls",
                        empnm: empnm,
                        exp_dt: exp_dt,
                        expres: expres,
                        expresdt: expresdt
                  },
                  success: function(res) {
                        // document.getElementById("emplist").style.display = "block";

                        $("#myModal").modal('show');
                        var pd = $.trim(res);
                        $(".modal-body").html(pd);
                  }
            });
      }

      function alldetails(jourid, headid, subproid) {
            var jourid = jourid;
            var headid = headid;
            var subproid = subproid;
            var headname = $("#headname1").val();
            var subname = $("#subname1").val();
            $.ajax({
                  url: "ajaxchkdup.php",
                  type: "POST",
                  data: {
                        action: "expdtls",
                        jourid: jourid,
                        headid: headid,
                        subproid: subproid
                  },
                  success: function(res) {
                        // document.getElementById("emplist").style.display = "block";

                        $("#myModal3").modal('show');
                        var pd = $.trim(res);
                        $(".modal-body3").html(pd);
                  }
            });
      }
</script>
<script>
      $(function() {
            $('#dt').datetimepicker({
                  format: 'DD-MM-YYYY'
            });
            $('#exp_dt1').datetimepicker({
                  format: 'YYYY-MM-DD'
            });
      });
</script>
<script type="text/javascript">
      $(function() {
            $("a[class='Update']").click(function() {
                  $("#MyPopup").modal("show");
                  return false;
            });
      });
</script>