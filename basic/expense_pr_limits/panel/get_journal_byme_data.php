<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

if (session_id() == "") {
      session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;

if ($_POST['page']) {
      if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
      } else {
            $start = 0;
      }
} elseif (isset($_SESSION['pgNum'])) {
      if ($_POST['start'] == 0) {
            $start = 0;
      } else {
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
      }
} else {
      $start = 0;
}

$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$journal_type = $_POST['journal_type'];

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['journal_type'] = $journal_type;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

if ($pageName == "reqforme") {

      if ($total_data > 0) {

            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
                  $dt = $fetch->created_on;
                  $datefomat = getdateformat($con); //D-M-Y
                  $dts = date($datefomat, strtotime($dt));
                  if ($journal_type == 'pending') {

                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $i . '</td>';
                        $output .= '<td class="text-center">' . $fetch->ref_no . '</td>';
                        $output .= '<td class="text-center">' . $fetch->dt . '</td>';
                        $output .= '<td class="text-center">' . $fetch->shtno . '</td>';
                        $output .= '<td class="text-center">';
                        $qry = mysqli_query($con, "SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                        $res = mysqli_fetch_object($qry);
                        if (mysqli_num_rows($qry) > 0) {
                              //$prj_co = "mstr_emp";  
                              $prj_co = $res->fullname;
                        } else {
                              $qry = mysqli_query($con, "SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                              $res = mysqli_fetch_object($qry);
                              $prj_co = $res->emp_name;
                        }
                        $output .= $prj_co;
                        $output .= '</td>';
                        $output .= '<td class="text-center">' . $fetch->total_amount . '</td>';

                        $output .= '<td class="text-center">';
                        $empname = mysqli_query($con, "select fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
                        $fetchempname = mysqli_fetch_object($empname);
                        $output .=  $fetchempname->fullname;
                        $output .= '</td>';

                        $output .= '<td class="text-center">' . $dts . '</td>';

                        $output .= '<td>';
                        $sessionid = $_SESSION['ERP_SESS_ID']; // $_SESSION['ERP_SESS_ID'];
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
                                    
	    // 	Sreedhar Addedn on 23-01-2026
				    if ($dept_head == '1') {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id IN (1,42)");
                    } else {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                    }
                              } else {
                                   	// 	Sreedhar Addedn on 23-01-2026
				    if ($dept_head == '1') {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id IN (1,42)");
                    } else {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                    }
                              }
                              
                              
                              $sectapprvr = '';
                $approvers = [];
                while ($secfetchqwerty = mysqli_fetch_object($secsqlqwerty)) {
                    $approvers[] = $secfetchqwerty->fullname;
                }
                $sectapprvr = implode('  ,  ', $approvers);

                              if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with ' . $frstapprvr . '</span>';
                              }
                              if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $fetch->finl_aprvl == '0') {

                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $sectapprvr . '</span>';
                              }
                              if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $sectapprvr . '</span>';
                              }
                              if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $sectapprvr . '</span>';
                              }
                              if ($fetch->organisation != "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with Sasmita Pradhan AND Suchismita Swain</span>';
                              }
                              if ($fetch->organisation == "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with Rahul Sharma</span>';
                              }
                              //#sree   // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024
					if ($fetchqapprv->aprvl_stg == "9" && $fetch->finl_aprvl == '9') {
						$output .= '<span style="color:red">Pending with Kamlesh K Singh </span>';
					}


                              if ($fetch->finl_aprvl == '1') {
                                    $output .= '<span style="color:green"><b>Approved</b></span>';
                              } else if ($fetch->finl_aprvl == '2') {
                                    $output .= '<span style="color:red"><b>Cancelled</b></span>';
                              } else if ($fetch->finl_aprvl == '3') {
                                    $output .= '<span style="color:red"><b>Rechecked</b></span>';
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
                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $frstapprvr . '</span>';
                              }
                              if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $sectapprvr . '</span>';
                              }

                              if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $sectapprvr . '</span>';
                              }
                              if ($fetch->organisation != "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with Sasmita Pradhan AND Suchismita Swain</span>';
                              }
                              if ($fetch->organisation == "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with Rahul Sharma</span>';
                              }
                              //#sree   // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024
					if ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "1" && $fetch->finl_aprvl == '9') {
						$output .= '<span style="color:red">Pending with Kamlesh K Singh </span>';
					}

                              if ($fetch->finl_aprvl == '1') {
                                    $output .= '<span style="color:green"><b>Approved</b></span>';
                              } else if ($fetch->finl_aprvl == '2') {
                                    $output .= '<span style="color:red"><b>Cancelled</b></span>';
                              } else if ($fetch->finl_aprvl == '3') {
                                    $output .= '<span style="color:red"><b>Rechecked</b></span>';
                              }
                        }
                        $output .= '</td>';


                        $output .= '<td class="text-center">';

                        $output .= '<a href="../JournalExpense/vwJournalExpenseEntry.php?id=' . $fetch->id . '&prv=lst1" style="text-decoration:none;" class="btn btn-primary btn-xs m-1" onclick="storeCurrentPageURL()"><b>View</b></a>';

                        if ($fetch->is_new == '1') {
                              $nsql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$fetch->id' ORDER BY `id` DESC");
                              $nfetchqapprv = mysqli_fetch_object($nsql);

                              if (($nfetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $fetch->finl_aprvl == '0') ||
                                    ($nfetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $fetch->finl_aprvl == '0') ||
                                    ($nfetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $fetch->finl_aprvl == '0') ||
                                    ($fetch->finl_aprvl == '3')
                              ) {
                                    $output .= '<a href="../JournalExpense/vwJournalExpenseEntry.php?id=' . $fetch->id . '&prv=lst1" style="text-decoration:none;" class="btn btn-warning btn-xs m-1" onclick="storeCurrentPageURL()"><b>Edit</b></a>';
                              }
                        } else {
                              $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id' AND `pro_co_status`='0'");
                              $cnt = mysqli_num_rows($sql);

                              if (
                                    $emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0' ||
                                    $emp_type == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0' ||
                                    $fetch->finl_aprvl == '3'
                              ) {
                                    $output .= '<a href="../JournalExpense/EditJournalExpenseEntry.php?id=' . $fetch->id . '&prv=lst1" style="text-decoration:none;" class="btn btn-warning btn-xs m-1" onclick="storeCurrentPageURL()"><b>Edit</b></a>';
                              }
                        }

                        $output .= '</td></tr>';
                        $i++;
                  } else {

                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $i . '</td>';
                        $output .= '<td class="text-center">' . $fetch->ref_no . '</td>';
                        $output .= '<td class="text-center">' . $fetch->dt . '</td>';
                        $output .= '<td class="text-center">' . $fetch->shtno . '</td>';
                        $output .= '<td class="text-center">';
                        $qry = mysqli_query($con, "SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                        $res = mysqli_fetch_object($qry);
                        if (mysqli_num_rows($qry) > 0) {
                              //$prj_co = "mstr_emp";  
                              $prj_co = $res->fullname;
                        } else {
                              $qry = mysqli_query($con, "SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                              $res = mysqli_fetch_object($qry);
                              $prj_co = $res->emp_name;
                        }
                        $output .= $prj_co;
                        $output .= '</td>';
                        $output .= '<td class="text-center">' . $fetch->total_amount . '</td>';

                        $output .= '<td class="text-center">';
                        $empname = mysqli_query($con, "select fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
                        $fetchempname = mysqli_fetch_object($empname);
                        $output .=  $fetchempname->fullname;
                        $output .= '</td>';

                        $output .= '<td class="text-center">' . $dts . '</td>';

                        $output .= '<td>';
                        $sessionid = $_SESSION['ERP_SESS_ID']; // $_SESSION['ERP_SESS_ID'];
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
                                    
	    // 	Sreedhar Addedn on 23-01-2026
				    if ($dept_head == '1') {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id IN (1,42)");
                    } else {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                    }
                              } else {
                                   	// 	Sreedhar Addedn on 23-01-2026
				    if ($dept_head == '1') {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id IN (1,42)");
                    } else {
                        $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                    }
                              }
                              
                              
                              
                              $sectapprvr = '';
                $approvers = [];
                while ($secfetchqwerty = mysqli_fetch_object($secsqlqwerty)) {
                    $approvers[] = $secfetchqwerty->fullname;
                }
                $sectapprvr = implode('  ,  ', $approvers);

                              if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with ' . $frstapprvr . '</span>';
                              }
                              if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $fetch->finl_aprvl == '0') {

                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $sectapprvr . '</span>';
                              }
                              if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $sectapprvr . '</span>';
                              }
                              if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $sectapprvr . '</span>';
                              }
                              if ($fetch->organisation != "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with Sasmita Pradhan AND Suchismita Swain</span>';
                              }
                              if ($fetch->organisation == "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with Rahul Sharma</span>';
                              }
                              //#sree   // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024
					if ($fetchqapprv->aprvl_stg == "9" && $fetch->finl_aprvl == '9') {
						$output .= '<span style="color:red">Pending with Kamlesh K Singh </span>';
					}

                              if ($fetch->finl_aprvl == '1') {
                                    $output .= '<span style="color:green"><b>Approved</b></span>';
                              } else if ($fetch->finl_aprvl == '2') {
                                    $output .= '<span style="color:red"><b>Cancelled</b></span>';
                              } else if ($fetch->finl_aprvl == '3') {
                                    $output .= '<span style="color:red"><b>Rechecked</b></span>';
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
                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $frstapprvr . '</span>';
                              }
                              if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $sectapprvr . '</span>';
                              }

                              if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with </b>' .
                                          $sectapprvr . '</span>';
                              }
                              if ($fetch->organisation != "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with Sasmita Pradhan AND Suchismita Swain</span>';
                              }
                              if ($fetch->organisation == "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                                    $output .= '<span style="color:red">Pending with Rahul Sharma</span>';
                              }
                              //#sree   // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024
					if ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "1" && $fetch->finl_aprvl == '9') {
						$output .= '<span style="color:red">Pending with Kamlesh K Singh </span>';
					}

                              if ($fetch->finl_aprvl == '1') {
                                    $output .= '<span style="color:green"><b>Approved</b></span>';
                              } else if ($fetch->finl_aprvl == '2') {
                                    $output .= '<span style="color:red"><b>Cancelled</b></span>';
                              } else if ($fetch->finl_aprvl == '3') {
                                    $output .= '<span style="color:red"><b>Rechecked</b></span>';
                              }
                        }
                        $output .= '</td>';


                        $output .= '<td class="text-center">';

                        // $output .= '<a href="viewjournalentry.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                        $output .= '<a href="../JournalExpense/vwJournalExpenseEntry.php?id=' . $fetch->id . '&prv=lst1" style="text-decoration:none;" class="btn btn-primary btn-xs" onclick="storeCurrentPageURL()"><b>View</b></a>';

                        if ($fetch->is_new == '1') {
                              $nsql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$fetch->id' ORDER BY `id` DESC");
                              $nfetchqapprv = mysqli_fetch_object($nsql);

                              if (($nfetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $fetch->finl_aprvl == '0') ||
                                    ($nfetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $fetch->finl_aprvl == '0') ||
                                    ($nfetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $fetch->finl_aprvl == '0') ||
                                    ($fetch->finl_aprvl == '3')
                              ) {
                                    // $output .= '<a href="journalentry.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>';
                                    $output .= '<a href="../JournalExpense/EditJournalExpenseEntry.php?id=' . $fetch->id . '&prv=lst1" style="text-decoration:none;" class="btn btn-warning btn-xs" onclick="storeCurrentPageURL()"><b>Edit</b></a>';
                              }
                        } else {
                              $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id' AND `pro_co_status`='0'");
                              $cnt = mysqli_num_rows($sql);

                              if (
                                    $emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0' ||
                                    $emp_type == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0' ||
                                    $fetch->finl_aprvl == '3'
                              ) {
                                    // $output .= '<a href="journalentry.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>';
                                    $output .= '<a href="../JournalExpense/EditJournalExpenseEntry.php?id=' . $fetch->id . '&prv=lst1" style="text-decoration:none;" class="btn btn-warning btn-xs" onclick="storeCurrentPageURL()"><b>Edit</b></a>';
                              }
                        }

                        $output .= '</td></tr>';
                        $i++;
                  }
            }
            if ($i == 1 || $i == 0) {
                  $output .= '<tr>';
                  $output .= '<td class="text-center"  colspan="6"><b style="color:red;">No Record Found</b></td>';
                  $output .= '</tr>';
            }
      } else {
            $output .= '<tr>';
            $output .= '<td class="text-center"  colspan="8"><b style="color:red;>No Record Found</b></td>';
            $output .= '</tr>';
      }
}
//Pagination  
if ($payment == 'pending') {
      $end = $limit * $page;
      $string = "Showing " . $start . " to " . $end . " of " . $pcount . " entries";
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
$previous_link = '';
$next_link = '';
$page_link = '';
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
                <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
                </li>
                ';
            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                  $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                  $previous_link = '
                    <li class="page-item disabled">
                        <a class="page-link" href="#">Previous</a>
                    </li>
                ';
            }
            $next_id = $page_array[$count] + 1;
            if ($next_id >= $total_links) {
                  $next_link = '
                    <li class="page-item disabled">
                        <a class="page-link" href="#">Next</a>
                    </li>
                ';
            } else {
                  $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
      } else {
            if ($page_array[$count] == '...') {
                  $page_link .= '
                    <li class="page-item disabled">
                        <a class="page-link" href="#">...</a>
                    </li>
                ';
            } else {
                  $page_link .= '
                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
      }
}

$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>				
                </nav>
            </div>
        </div>';

$response["tbl"] = $output;
// If any page you don't want to show pagination	
if ($pageName == "PTI Apprv") {
      $response["pgHtml"] = '';
} else {
      $response["pgHtml"] = $output1;
}
echo json_encode($response);
