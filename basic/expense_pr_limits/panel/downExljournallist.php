<?php
require_once('../../config.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Journal Expense List excel downlod. By Sreedhar Panigrahi
# About Page: This page is used for .
# Creation By: Sreedhar Panigrahi
# Creation Date: 21-12-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 21-12-2024 
# Database Tables: 
//======================================================================================
header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=JournalExpenseEntryReports.csv");
header("Pragma: no-cache");
header("Expires: 0");
$output = fopen("php://output", "w");

if (session_id() == "") {
      session_start();
}
$query = $_POST['query'];
$startdate = $_POST['startdate'];
$todate = $_POST['todate'];

$stme12 = mysqli_query($con, $query);
$total_data = mysqli_num_rows($stme12);


function shownamefromidAlt($con, $fieldname, $table, $where)
{
      $qry = "SELECT $fieldname FROM $table WHERE $where ";
      $result = $con->query($qry);
      if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                  $fieldname = $row[$fieldname];
            }
            return $fieldname;
      }
}

fputcsv($output, array('Sl.No', 'Ref No.', 'Expense Entry Date.', 'Expense Sheet Number', 'Expense For (Employee Code)', 'Expense For', 'Organisatoin', 'Project', 'Sub Project', 'Total Amount', 'Bill Milestone', 'Expense Info Date.', 'Expense Head', 'Sub Category', 'Amount', 'Remarks', 'Status', 'Status Details', 'Created By', 'Expsene Created On',));
if ($total_data > 0) {

      $i = $start + 1;
      while ($fetch = mysqli_fetch_object($stme12)) {
            $req_for = $fetch->employee_name;
            $empname = mysqli_query($con, "SELECT fullname from `mstr_emp` where id = '$fetch->entered_by'");
            $fetchempname = mysqli_fetch_object($empname);

            $qry = mysqli_query($con, "SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
            $res = mysqli_fetch_object($qry);
            if (mysqli_num_rows($qry) > 0) {
                  $prj_co = $res->fullname;
            } else {
                  $qry = mysqli_query($con, "SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                  $res = mysqli_fetch_object($qry);
                  $prj_co = $res->emp_name;
            }
            $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
            $mstrdata = mysqli_fetch_object($expfordetail);
            $emp_type = $mstrdata->emp_type;
            $prj_co = $mstrdata->prj_co;
            $dept_head = $mstrdata->dept_head;

            $approvalStatusDtls = '';
            $approvalStatus = '';
            if ($fetch->is_new == '1') {
                  $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$fetch->id' ORDER BY `id` DESC LIMIT 1");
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
                        $approvalStatus = 'Pending';
                        $approvalStatusDtls = 'Pending with ' . $frstapprvr;
                  }
                  if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $fetch->finl_aprvl == '0') {
                        $approvalStatus = 'Pending';
                        $approvalStatusDtls = 'Pending with ' . $sectapprvr;
                  }
                  if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                        $approvalStatus = 'Pending';
                        $approvalStatusDtls = 'Pending with ' . $sectapprvr;
                  }
                  if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                        $approvalStatus = 'Pending';
                        $approvalStatusDtls = 'Pending with ' . $sectapprvr;
                  }
                  if ($fetch->organisation != "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                        $approvalStatus = 'Pending';
                        $approvalStatusDtls = 'Pending with Sasmita Pradhan';
                  }
                  if ($fetch->organisation == "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                        $approvalStatus = 'Pending';
                        $approvalStatusDtls = 'Pending with Rahul Sharma';
                  }
                  //#sree   // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024
                  if ($fetchqapprv->aprvl_stg == "9" && $fetch->finl_aprvl == '9') {
                        $approvalStatus = 'Pending';
                        $approvalStatusDtls .= 'Pending with Kamlesh K Singh ';
                  }

                  if ($fetch->finl_aprvl == '1') {
                        $approvalStatus = "Approved";
                        $aprvl_stg = $fetchqapprv->aprvl_stg;
                        if ($aprvl_stg == '3') {
                              $aprvl_id = $fetchqapprv->aprvl_id;
                              $aprvl_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$aprvl_id'");
                              $approvalStatusDtls = 'Approved By ' . $aprvl_id_name;
                        } else {
                              $aprvl_id = $fetchqapprv->aprvl_id;
                              $aprvl_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$aprvl_id'");
                              $approvalStatusDtls = 'Approved By ' . $aprvl_id_name;
                        }
                  } else if ($fetch->finl_aprvl == '2') {
                        $approvalStatus = "Cancelled";
                        $aprvl_id = $fetchqapprv->aprvl_id;
                        $aprvl_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$aprvl_id'");
                        $approvalStatusDtls = 'Cancelled By ' . $aprvl_id_name;
                  } else if ($fetch->finl_aprvl == '3') {
                        $approvalStatus = "Rechecked";
                        $aprvl_id = $fetchqapprv->aprvl_id;
                        $aprvl_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$aprvl_id'");
                        $approvalStatusDtls = 'Rechecked By ' . $aprvl_id_name;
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
                        $approvalStatusDtls = 'Pending with ' . $frstapprvr;
                  }
                  if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                        $approvalStatusDtls = 'Pending with ' . $sectapprvr;
                  }
                  if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                        $approvalStatusDtls = 'Pending with ' . $sectapprvr;
                  }
                  if ($fetch->organisation != "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                        $approvalStatusDtls = 'Pending with Sasmita Pradhan';
                  }
                  if ($fetch->organisation == "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                        $approvalStatusDtls = 'Pending with Rahul Sharma';
                  }
                  //#sree   // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024
                  if ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "1" && $fetch->finl_aprvl == '9') {
                        $approvalStatusDtls .= 'Pending with Kamlesh K Singh ';
                  }
                  if ($fetch->finl_aprvl == '1') {
                        $approvalStatus = "Approved";
                        $final_apv_id = $fetchqapprv->final_apv_id;
                        $comm_emp_id = $fetchqapprv->comm_emp_id;
                        if ($final_apv_id === null || $final_apv_id == 0 || $final_apv_id == '') {
                              $comm_emp_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$comm_emp_id'");
                              $approvalStatusDtls = 'Approved By ' . $comm_emp_id_name;
                        } else {
                              $final_apv_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$final_apv_id'");
                              $approvalStatusDtls = 'Approved By ' . $final_apv_id_name;
                        }
                  } else if ($fetch->finl_aprvl == '2') {
                        $final_apv_id = $fetchqapprv->final_apv_id;
                        $comm_emp_id = $fetchqapprv->comm_emp_id;
                        $depthd_id = $fetchqapprv->depthd_id;
                        $pro_co_id = $fetchqapprv->pro_co_id;
                        if ($final_apv_id === null || $final_apv_id == 0 || $final_apv_id == '') {
                              $comm_emp_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$comm_emp_id'");
                              $approvalStatusDtls = 'Cancelled By ' . $comm_emp_id_name;
                        } else if ($comm_emp_id === null || $comm_emp_id == 0 || $comm_emp_id == '') {
                              $depthd_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$depthd_id'");
                              $approvalStatusDtls = 'Cancelled By ' . $depthd_id_name;
                        } else if ($depthd_id === null || $depthd_id == 0 || $depthd_id == '') {
                              $pro_co_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$pro_co_id'");
                              $approvalStatusDtls = 'Cancelled By ' . $pro_co_id_name;
                        }else {
                              $final_apv_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$final_apv_id'");
                              $approvalStatusDtls = 'Cancelled By ' . $final_apv_id_name;
                        }
                        $approvalStatus = "Cancelled";
                  } else if ($fetch->finl_aprvl == '3') {
                        $final_apv_id = $fetchqapprv->final_apv_id;
                        $comm_emp_id = $fetchqapprv->comm_emp_id;
                        $depthd_id = $fetchqapprv->depthd_id;
                        $pro_co_id = $fetchqapprv->pro_co_id;
                        if ($final_apv_id === null || $final_apv_id == 0 || $final_apv_id == '') {
                              $comm_emp_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$comm_emp_id'");
                              $approvalStatusDtls = 'Rechecked By ' . $comm_emp_id_name;
                        } else if ($comm_emp_id === null || $comm_emp_id == 0 || $comm_emp_id == '') {
                              $depthd_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$depthd_id'");
                              $approvalStatusDtls = 'Rechecked By ' . $depthd_id_name;
                        } else if ($depthd_id === null || $depthd_id == 0 || $depthd_id == '') {
                              $pro_co_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$pro_co_id'");
                              $approvalStatusDtls = 'Rechecked By ' . $pro_co_id_name;
                        }else {
                              $final_apv_id_name = shownamefromidAlt($con, "fullname", "mstr_emp", "id = '$final_apv_id'");
                              $approvalStatusDtls = 'Rechecked By ' . $final_apv_id_name;
                        }
                        $approvalStatus = "Rechecked";
                  }
            }

            $orgisatn = $fetch->organisation;
            if ($orgisatn == '' || $orgisatn == 0) {
                  echo "NA";
            } else {
                  $orgnm = mysqli_query($con, "SELECT * FROM prj_organisation WHERE `status`='1' AND id='$orgisatn'");
                  $orgdetl = mysqli_fetch_object($orgnm);
                  $organisation = $orgdetl->organisation;
            }

            $sqlqwerty = mysqli_query($con, "SELECT x.ref_id,x.employee_id, x.position, y.id,y.fullname AS name, y.status, d.dept_name, p.employee_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN exp_journal_entry p ON p.employee_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name ='$req_for' UNION SELECT x.ref_id,x.employee_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, p.employee_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN exp_journal_entry p ON p.employee_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id ='$req_for'");
            $fetchqwerty = mysqli_fetch_object($sqlqwerty);

            if ($fetchqwerty) {
                  if ($req_for == '0') {
                        $name_ExpFor = 'Other';
                        $employee_id = 'NA';
                  } else {
                        $employee_id = $fetchqwerty->employee_id;
                        $name_ExpFor = $fetchqwerty->name . ' (' . $fetchqwerty->position . ', ' . $fetchqwerty->dept_name . ')';
                  }
            }

            $expJournalEntryId = $fetch->id;

            $i;
            $ref_no =  $fetch->ref_no;
            $dt =  $fetch->dt;
            $shtno =  $fetch->shtno;
            $pname =  $fetch->pname;
            $spname =  $fetch->spname;
            $total_amount = $fetch->total_amount;

            $fullname =  $fetchempname->fullname;
            $created_on =  date("Y-m-d", strtotime($fetch->created_on));
            $billmilestoneid = $fetch->billing_milestone;


            if ($billmilestoneid == 0) {
                  $sub_bms =  "NA";
            } else {
                  $sqlbill = mysqli_query($con, "SELECT sub_bms from `prj_sub_bms` WHERE id=$billmilestoneid");
                  $fetchbillmilestone = mysqli_fetch_object($sqlbill);
                  $sub_bms =  $fetchbillmilestone->sub_bms;
            }

            $expenditure = mysqli_query($con, "SELECT x.`id` AS expid,x.`journal_id`,x.`amount`,x.`expense_reasons`,x.`expense_reasons_subgroup`,x.`attachment`,x.`exp_dt`,x.`remark`,y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE journal_id='$expJournalEntryId' AND y.`id`=x.`expense_reasons` ORDER BY x.`id` ");

            while ($expendituredata = mysqli_fetch_object($expenditure)) {
                  $date = $expendituredata->exp_dt;
                  $pattern = "/[-\s:]/";
                  $components = preg_split($pattern, $date);


                  $column = $expendituredata->col_nm;
                  if ($expendituredata->expense_reasons_subgroup == 0) {
                        $subrsn = 'NA';
                  } else {
                        $subqry = mysqli_query($con, "SELECT $column  from $expendituredata->lnkwith WHERE id='$expendituredata->expense_reasons_subgroup'");

                        $submitdt = mysqli_fetch_object($subqry);
                        $subrsn = $submitdt->$column;
                  }
                  $exp_dt =  $expendituredata->exp_dt;
                  $subtypenm = $expendituredata->subtypenm;
                  $amount = $expendituredata->amount;
                  $remark = $expendituredata->remark;

                  fputcsv($output, array($i, $ref_no, $dt, $shtno, $employee_id, $name_ExpFor, $organisation, $pname, $spname, $total_amount, $sub_bms, $exp_dt, $subtypenm, $subrsn, $amount,$remark, $approvalStatus, $approvalStatusDtls, $fullname, $created_on));
            }
            $i++;
      }
} else {
      fputcsv($output, array('No Data Found please check with listing or Any Error Occurred'));
}


fclose($output);
