<?php
require_once('../../auth.php');
require_once('../../config.php');
error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
include('../commonFunctReflctLedger.php');
include "../dbFunctions.php";
$db = new Dbfunctions($con);

if (session_id() == "") {
      session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
// START: 19-09-2026
if (isset($_POST['action']) && $_POST['action'] === 'get_approval_history') {
      $tableName = $_POST['tableName'] ?? '';
      $foreignKeyName = $_POST['foreignKeyName'] ?? '';
      $created_on = $_POST['created_on'] ?? '';
      $id = $_POST['id'] ?? 0;
      $order = $_POST['order'] ?? 'DESC';
      echo getApprovalHistoryTable($con, $tableName, $foreignKeyName, $id,$created_on, $order);
      exit;
}
// END: 19-09-2026
$limit = $_POST['limit'];
$page = 1;
if ($_POST['page']) {
      if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
      } else {
            $start = 0;
      }
} else if (isset($_SESSION['pgNum'])) {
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
$payreqfor = $_POST['payreqfor'];
$crid = $_POST['crid'];
$h_nme = $_POST['headname'];
$cr_otheName = $_POST['cr_otheName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
$output2 = "";
$output3 = "";
$datefomat = getdateformat($con); //D-M-Y

if ($payreqfor != '') {
      if ($payreqfor == 'Vendor') {
            $output2 .= '
          <div class="form-group mb-1">
              <select name="cr_name" id="cr_nameVendor" class="form-control select2 " onChange="load_data(\'\', 0)">';
            $output2 .= '<option value="">Creditor Name</option>';

            $fetchdept = mysqli_query($con, "SELECT  y.id, y.vendor_name FROM  prj_vendor y WHERE y.status ='1'");
            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                  $vendor_name = $fetchdeptrs->vendor_name;
                  $party_name = $fetchdeptrs->id;
                  $selected = ($party_name == $crid) ? 'selected' : ''; // Check if this option should be selected

                  $output2 .= '<option value="' . $party_name . '" ' . $selected . '>' . $vendor_name . '</option>';
            }
            $output2 .= '
              </select>
          </div><script>$(".select2").select2(); </script>';
      } else if ($payreqfor == 'Supplier') {
            $output2 .= '
            <div class="form-group mb-1">
                <select name="cr_name" id="cr_nameSupplier" class="form-control select2" onChange="load_data(\'\', 0)">
                    <option value="">Creditor Name</option>';
            $fetchdept = mysqli_query($con, "SELECT id, supplier_name FROM `prj_supplier` WHERE `status` = '1' ORDER BY `prj_supplier`.`id` DESC ");
            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                  $vendor_name = $fetchdeptrs->supplier_name;
                  $party_name = $fetchdeptrs->id;
                  $selected = ($party_name == $crid) ? 'selected' : ''; // Check if this option should be selected

                  $output2 .= '<option value="' . $party_name . '" ' . $selected . '>' . $vendor_name . '</option>';
            }
            $output2 .= '
                </select>
            </div><script>$(".select2").select2(); ;</script>';
      } else if ($payreqfor == 'Transporter') {
            $output2 .= '
            <div class="form-group mb-1">
                <select name="cr_name" id="cr_nameTransporter" class="form-control select2" onChange="load_data(\'\', 0)">
                    <option value="">Creditor Name</option>';
            $fetchdept = mysqli_query($con, "SELECT id,transport_name FROM `prj_transport` WHERE status='1' ORDER BY `prj_transport`.`id` DESC  ");
            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                  $transport_name = $fetchdeptrs->transport_name;
                  $party_name = $fetchdeptrs->id;
                  $selected = ($party_name == $crid) ? 'selected' : ''; // Check if this option should be selected

                  $output2 .= '<option value="' . $party_name . '" ' . $selected . '>' . $transport_name . '</option>';
            }
            $output2 .= '
                </select>
            </div><script>$(".select2").select2(); ;</script>';
      } else if ($payreqfor == 'Others') {
            $output2 .= '<div class="form-group mb-1">
                  <select name="head" id="cr_nameHead" class="form-control select2" onChange="sreecall()">';
            $output2 .= '<option value="">-- Select Head --</option>';
            $getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!='' AND `subtypenm` !='GST PAYBLE'");
            while ($fthhd = mysqli_fetch_object($getheadqr)) {
                  $selected = ($fthhd->id == $h_nme) ? 'selected' : ''; // Check if this option should be selected
                  $output2 .= "<option value='" . $fthhd->id . "' $selected>" . $fthhd->subtypenm . "</option>";
            }
            $output2 .= '</select>
                  </div><script>$(".select2").select2();</script>';
            if ($h_nme !== '') {
                  $output3 .= '<div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" id="removesection">
                  <div class="form-group mb-1">
                  <select name="cr_otheName" id="cr_otheName" class="form-control select2" onChange="load_data(\'\', 0)">';
                  $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$h_nme'");
                  $res = mysqli_fetch_object($sql);
                  $lnkwith = $res->lnkwith;
                  $col_nm = $res->col_nm;

                  $output3 .= "<option value=''>--- Pick A Particular Name ---</option>";

                  if ($col_nm != '') {

                        if ($h_nme == 1 || $h_nme == 2 || $h_nme == 3 || $h_nme == 10 || $h_nme == 38 || $h_nme == 65 || $h_nme == 66 || $h_nme == 67 || $h_nme == 78) $where = "";
                        else $where = " WHERE group_subtype = $h_nme";

                        $qury = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith" . $where);
                        while ($row = mysqli_fetch_object($qury)) {
                              $selected3 = ($row->id == $cr_otheName) ? 'selected' : '';
                              $output3 .= "<option value='" . $row->id . "' $selected3>" . $row->$col_nm . "</option>";
                        }
                  } else {
                        $output3 .= "<option value='0'>NA</option>";
                  }
                  $output3 .= '</select></div></div><script>$(".select2").select2();</script>';
            }
      }
}
if ($pageName == "allpayreq") {
      if ($total_data > 0) {
            $i = $start + 1;
            $url = "finance/payment/mngpayrequest.php";
            $menuid = getMenuById($con, $url);
                              $stageColumnHistory = "reqaprvstg";
                  $dtlstable = "fin_payreq_aprvl_msg";
            $maxStage=getmaxStage($con,$dtlstable,$stageColumnHistory);  //   21/09/2026 sailesh
            while ($result = mysqli_fetch_object($statement)) {
                  $stat = $result->payreq_status;
                  $bankstat = $result->bank_payment_sts;
                  $requestfor = $result->payreqfor;
                  if ($result->currency == '' || $result->currency == 'INR') {
                        $currency =  'Rs';
                  } else if ($result->currency == 'USD') {
                        $currency =  '$';
                  } else if ($result->currency == 'EURO') {
                        $currency = '€';
                  } else if ($result->currency == 'GBP') {
                        $currency = '£';
                  } else if ($result->currency == 'CNY') {
                        $currency = '¥';
                  }

                //   $reflectLedger = getBobPendingPayments($result->payreqfor, $con, $result->pay_request_id); //-- Reflect in Ledger
                  $payment_res = mysqli_fetch_object(mysqli_query($con, "SELECT id FROM `fin_payment_entry` WHERE `preqnum` = '$result->pr_num'"));
            $payentid = $payment_res->id;
            $reflectLedger = getBobPendingPayments($result->payreqfor, $con,$payentid);

                  // get creditor name
                  switch ($requestfor) {
                        case "Supplier":
                              $splrqr = mysqli_query($con, "SELECT x.*, y.supplier_name, z.pname FROM fin_payment_request_supplier x LEFT JOIN prj_supplier y ON x.splrnm = y.id LEFT JOIN prj_project z ON x.prjctnm = z.id WHERE x.payreq_id = '$result->pay_request_id'");
                              $fthsplr = mysqli_fetch_object($splrqr);
                              $cre_to = $fthsplr->supplier_name;
                              $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                              $sbprname = (!is_numeric($result->sub_prj) || empty($result->sub_prj) || $result->sub_prj === 'NA' || $result->sub_prj === '0') ? 'Not Available' : getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj);
                              $organisation_id = ($result->organisation_id === '0') ? getDtls($con, 'org_id', 'prj_po_order', 'po_no', $fthsplr->po_num) : $result->organisation_id;
                              $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                              $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthsplr->prjctnm)) ?: 'Not Available';
                              $ordernumber = "PO Num : {$fthsplr->po_num}<br>PR Num : {$result->order_num}";
                              $cre_by = 'Supplier';
                              break;
                        case "Vendor":
                              $jobdtls = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM prj_joborder_req WHERE jon = '$result->order_num'"));
                              $bmstable = in_array($jobdtls->joborder_type, [1, 4, 5, 7]) ? 'prj_sub_bms' : 'prj_sub_bms_rate';

                              $vnqr = mysqli_query($con, "SELECT x.*, y.*, z.vendor_name, a.pname, b.spname, c.sub_bms FROM fin_payment_request_vendor x LEFT JOIN fin_payment_request_vendor_subprj y ON x.id = y.vndr_req_id LEFT JOIN prj_vendor z ON x.vendornm = z.id LEFT JOIN prj_project a ON x.prjnm = a.id LEFT JOIN prj_subproject b ON y.subprjid = b.id LEFT JOIN $bmstable c ON y.bmsid = c.id WHERE x.payreq_id = '$result->pay_request_id'");
                              $fthvndrs = mysqli_fetch_object($vnqr);

                              $cre_to = $fthvndrs->vendor_name;
                              $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                              $sbprname = (!is_numeric($result->sub_prj) || empty($result->sub_prj) || $result->sub_prj === 'NA' || $result->sub_prj === '0') ? 'Not Available' : getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj);

                              $organisation_id = $result->organisation_id;
                              $url = 'finance/Pending_apvl_payReq/Vendor_payRequest.php';
                              $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthvndrs->prjnm)) ?: 'Not Available';
                              $ordernumber = "JO Num : {$result->order_num}";
                              $cre_by = 'Vendor';
                              break;
                        case "Transporter":
                              $tnsprtqr = mysqli_query($con, "SELECT x.*, y.*, z.* FROM fin_payment_request x LEFT JOIN fin_all_pay_request y ON x.id = y.pay_request_id LEFT JOIN fin_payment_request_transporter z ON x.id = z.payreq_id WHERE x.id = '{$result->pay_request_id}'");
                              $fthtrns = mysqli_fetch_object($tnsprtqr);

                              $cre_to = getDtls($con, 'transport_name', 'prj_transport', 'id', $fthtrns->trnsprtnm);
                              $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                              $sbprname = (!is_numeric($result->sub_prj) || empty($result->sub_prj) || $result->sub_prj === 'NA' || $result->sub_prj === '0') ? 'Not Available' : getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj);

                              $organisation_id = ($result->organisation_id === '0') ? getDtls($con, 'org_id', 'prj_po_order', 'po_no', $fthtrns->po_no) : $result->organisation_id;
                              $url = 'finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php';
                              $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->prjid)) ?: 'Not Available';
                              $ordernumber = !empty($result->order_num) ? "PO Num : {$result->order_num}" : 'Not Available';
                              $cre_by = 'Transporter';
                              break;

                        case "GST":
                              $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                              $sbprname = (!is_numeric($result->sub_prj) || empty($result->sub_prj) || $result->sub_prj === 'NA' || $result->sub_prj === '0') ? 'Not Available' : getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj);

                              $cre_to = $bussinessname = $ordernumber = 'Not Available';
                              $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $result->pay_request_id);
                              $url = 'finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php';
                              $cre_by = '';
                              break;

                        case "Withdraw":
                              $cre_to = $bussinessname = $ordernumber = 'Not Available';
                              $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                              $sbprname = (!is_numeric($result->sub_prj) || empty($result->sub_prj) || $result->sub_prj === 'NA' || $result->sub_prj === '0') ? 'Not Available' : getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj);

                              $organisation_id = $result->organisation_id;
                              $url = 'finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php';
                              $cre_by = '';
                              break;

                        case "Collection":
                              $clnqr = mysqli_query($con, "SELECT y.companynm FROM fin_payment_request_collection x LEFT JOIN fin_customers y ON x.client_nm = y.id LEFT JOIN fin_grouping_subtype z ON x.dbtr_typ = z.id WHERE x.payreq_id = '$result->pay_request_id'");
                              $fthcln = mysqli_fetch_object($clnqr);

                              $cre_to = $fthcln->companynm;
                              $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                              $sbprname = (!is_numeric($result->sub_prj) || empty($result->sub_prj) || $result->sub_prj === 'NA' || $result->sub_prj === '0') ? 'Not Available' : getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj);

                              $organisation_id = $result->organisation_id;
                              $url = 'finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php';
                              $bussinessname = $ordernumber = 'Not Available';
                              $cre_by = 'Debtor';
                              break;

                        case "Advance Rent":

                              $returncre = [];
                              $returnprj = [];
                              $returnsprj = [];

                              $sqlqry = mysqli_query($con, " SELECT y.id, y.companynm, z.pname, q.spname FROM fin_payment_request_Advance_rentdtls x INNER JOIN fin_payment_request_Advance_rent a ON (a.id = x.AdvnceRentPay) INNER JOIN prj_creditor y ON (a.rentVendor = y.id) INNER JOIN prj_project z ON (x.prjId = z.id) INNER JOIN prj_subproject q ON (x.sprjId = q.id) WHERE a.payreqid = '" . $result->pay_request_id . "'");
                              $viewUrl = SITE_URL . "/basic/finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?prv=lst2&id=" . urlencode($result->reqid);
                              $url = 'finance/Pending_apvl_payReq/payapproval_AdvanceRent.php';

                              while ($fetch = mysqli_fetch_object($sqlqry)) {
                                    $returnprj[] = $fetch->pname; // Always add the project
                                    $returnsprj[] = $fetch->spname; // Always add the project
                                    if (!in_array($fetch->companynm, $returncre)) {
                                          $returncre[] = $fetch->companynm;
                                    }
                              }

                              $clientList = '';
                              $prjList = '';
                              $sprjList = '';
                              $totalClients = count($returncre);
                              $totalProjects = count($returnprj);
                              $totalSProjects = count($returnsprj);

                              if ($totalClients > 2) {
                                    $clientList = implode('<b> , </b>', array_slice($returncre, 0, 2));
                                    $cre_to .= ' <a href="' . $viewUrl . '" style="color:blue;"><b>View more..</b></a>';
                              } else {
                                    $cre_to = implode('<b> , </b>', $returncre);
                              }

                              if ($totalProjects > 2) {
                                    $prjList = implode('<b> , </b>', array_slice($returnprj, 0, 2));
                                    $prjname .= ' <a href="' . $viewUrl . '" style="color:blue;"><b>View more..</b></a>';
                              } else {
                                    $prjname = implode('<b> , </b>', $returnprj);
                              }
                              if ($totalSProjects > 2) {
                                    $prjList = implode('<b> , </b>', array_slice($returnsprj, 0, 2));
                                    $sbprname .= ' <a href="' . $viewUrl . '" style="color:blue;"><b>View more..</b></a>';
                              } else {
                                    $sbprname = implode('<b> , </b>', $returnsprj);
                              }
                              $prjid = '';
                              $sprjid = '';


                              $organisation_id = $result->organisation_id;
                              $url = 'finance/Pending_apvl_payReq/payapproval_AdvanceRent.php';
                              $bussinessname = $ordernumber = 'Not Available';
                              $cre_by = 'Rent Vendor';
                              break;

                        case "Operator":
                              $cre_to = "Operator";
                              $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                              $sbprname = (!is_numeric($result->sub_prj) || empty($result->sub_prj) || $result->sub_prj === 'NA' || $result->sub_prj === '0') ? 'Not Available' : getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj);

                              $organisation_id = $result->organisation_id;
                              $url = 'finance/Pending_apvl_payReq/Operator_payRequest.php';
                              $bussinessname = $ordernumber = 'Not Available';
                              $cre_by = 'Operator';
                              break;

                        case "Others":
                              $othrqr = mysqli_query($con, "SELECT x.*, z.pname, y.subtypenm FROM fin_payment_request_others x LEFT JOIN fin_grouping_subtype y ON x.othrhead = y.id LEFT JOIN prj_project z ON x.prjid = z.id WHERE x.payreq_id = '$result->pay_request_id'");
                              $fthothr = mysqli_fetch_object($othrqr);

                              if ($fthothr->prtclr != 0) {
                                    $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$fthothr->othrhead'");
                                    $res = mysqli_fetch_object($sql);
                                    $gtprtclr = mysqli_fetch_object(mysqli_query($con, "SELECT id, {$res->col_nm} FROM {$res->lnkwith} WHERE id = '{$fthothr->prtclr}'"));
                                    // $cre_to = $gtprtclr->{$res->col_nm};
                                    $cre_to = $db->getGroupingSubtypeName($fthothr->othrhead, $fthothr->prtclr);;
                              } else {
                                    $cre_to = 'Not Available';
                              }
                              

                              $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                              $sbprname = (!is_numeric($result->sub_prj) || empty($result->sub_prj) || $result->sub_prj === 'NA' || $result->sub_prj === '0') ? 'Not Available' : getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj);

                              $organisation_id = $result->organisation_id;
                              $url = 'finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php';
                              $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthothr->prjid)) ?: 'Not Available';
                              $ordernumber = 'Not Available';
                              $cre_by = $fthothr->subtypenm;
                              break;
                  }

                  $organ_name = !empty($organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id) : 'Not Available';
                  //   if ($result->is_multiple_prnum == 0) {
                  //         $pr_num = $result->pr_num;
                  //   } else {
                  //         $prnums = explode('#', $result->pr_num);
                  //         $pr_num =  $prnums[0] . ' - ' . end($prnums);
                  //   }
                  $pr_num = $result->pr_num;
                  if ($result->payreqfor != "Others" && $result->emergency_pay == '1') {
                        $output .= '<tr class="emgncy">';
                        $payment_type = 'Urgent';
                  } else if ($result->payreqfor == "Others" && $result->emergency_pay == '1') {
                        $output .= '<tr class="emgncyoth">';
                        $payment_type = 'Quick';
                  } else if ($result->payreqfor == "Others" && $result->emergency_pay != '1') {
                        $output .= '<tr class="bg-org">';
                        $payment_type = 'Normal';
                  } else {
                        $output .= '<tr class="">';
                        $payment_type = 'Normal';
                  }
                  if ($stat == '1') {
                        $ltdate = mysqli_query($con, "SELECT x.created_on FROM `fin_payreq_aprvl_msg` x  WHERE x.`payreqid` = '" . $result->pay_request_id . "' ORDER BY x.ID DESC LIMIT 1");
                        $datet = mysqli_fetch_object($ltdate);
                        $approveTime = $datet->created_on;
                        $newapproveTime = date('h:i A', strtotime($approveTime));
                        $newdate = date($datefomat, strtotime($approveTime));
                        $lastapprovedate = $newdate . " " . $newapproveTime;
                  } else {
                        $lastapprovedate = 'Not Available';
                  }
                  if ($bankstat == '1' && $stat == '1') {
                        $btdate = mysqli_query($con, "SELECT x.created_on FROM `fin_all_payment_finapprv` x  WHERE x.`payreq_id` = '" . $result->pay_request_id . "' ORDER BY x.ID DESC LIMIT 1");
                        $bdatet = mysqli_fetch_object($btdate);
                        $approveTime = $bdatet->created_on;
                        $newapproveTime = date('h:i A', strtotime($approveTime));
                        $newdate = date($datefomat, strtotime($approveTime));
                        $blastapprovedate = $newdate . " " . $newapproveTime;
                  } else if ($bankstat == '1' && $result->payment_status == '2') {
                        $blastapprovedate = 'Online payment';
                  } else {
                        $blastapprovedate = 'Not Available';
                  }
                  //--------------
                  $payreqStatus = $result->payreq_status;
                  $paymentStatus = $result->payment_status;
                  $bankPaymentStatus = $result->bank_payment_sts;
                  //--------------
                  
                    //16-9-26 start

        
                    //16-9-26 end   <td>' . $lastapprovedate . '</td><td>' . $blastapprovedate . '</td>
                  
                  
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td >' . $organ_name . '</td>
            <td>' . $result->payreqfor . '</td>
            <td>' . $pr_num . '</td>
            <td>' . date($datefomat, strtotime($result->payreqdt)) . '</td>
            <td>' . $currency . " " . $result->payreq_amt . '</td>
            <td>' . $result->fullname . '</td>
            <td>' . $cre_by . '</td>
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>
            <td>' . $sbprname . '</td>
            <td>' . $bussinessname . '</td>
            <td>' . $ordernumber . '</td>

            <td>' . $payment_type . '</td>';
                  $output .= '<td class="text-center">';
                  $color = 'color: blue'; // default
                  $status = '';
                  if ($stat == '0' && $bankstat == '0') {
                        $status = 'Request Raised';
                        $color = 'color: orange';
                  } elseif ($stat != '0' && $bankstat == '0') {
                        $status = getstatus($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->reqid, 'stage_remark', 'payreq_status');
                        if ($stat != '1' && $bankstat == '0') {
                              $color = 'color: red';
                        } else {
                              $color = 'color: green';
                        }
                        if ($stat == '1' && $bankstat == '0') {
                              if ($paymentStatus != '2' && $payreqStatus != '1') {
                                    $status .= "<br><br><b>First Stage Banking approval pending</b>";
                              }
                        }
                  } elseif ($stat != '0' && $bankstat != '0') {
                        if ($stat == '6' && $bankstat == '4') {
                              $status = 'Reject By First Stage Banking Approver';
                        } else {
                              $statusMap = [
                                    '1' => 'Banking Approval Approved',
                                    '2' => 'Second Stage Banking Approval Pending',
                                    '3' => 'Third Stage Banking Approval Pending',
                                    '5' => 'Reject By Second Stage Banking Approver',
                                    '6' => 'Reject By Third Stage Banking Approver',
                              ];
                              $status = $statusMap[$bankstat] ? $statusMap[$bankstat] : 'Unknown Banking Status';
                        }
                        $color = 'color: blue';
                  }
                  $output .= '<span style="' . $color . '">' . $status . '</span>';
                  $output .= '</td>';
                  $output .= '<td>';
                  $empid   = $result->payreq_by_id;
                  $menuid  = getMenuById($con, $url);
                  $deptid  = getdeptid($con, $empid);
                  $stage_no = $result->current_aprvl_stage;
                  $prjid   = $result->project_id ?: '';
                  $sprjid  = $result->sub_prj ?: '';
                  $request_amount = $result->payreq_amt ?: '';
                  $refid   = $result->pay_request_id;
                  $tblid = "id";
                  $stageColumnHistory = "reqaprvstg";
                  $dtlstable = "fin_payreq_aprvl_msg";
                  $dtlsrefidcol = "payreqid";
                  $getfield_id = "stat_msg_by";
                  $dtlsstatuscol = "payreq_status";
                  $orgn_id = $result->organisation_id;
                  $group_id_nm = "group_id";
                  $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                  $group_id = getDbResult($con, $group_id_nm, $dtlstable, $where);
                  $main_table_nm = "fin_all_pay_request";
                  $main_table_stat_nm = "payreq_status";
                  $main_table_stg_nm = "current_aprvl_stage";
                  $color = 'color:Red';
                  $data = '';
                  $approver_array = getApprover_delay($con,$dtlstable,$dtlsrefidcol,$dtlsstatuscol,$stageColumnHistory,$getfield_id,'created_on',$refid); //   21/09/2026  sailesh

                  if ($stat == 0 || $stat == 2) {
                        $request_types = ['Supplier', 'Vendor', 'Transporter', 'Withdraw', 'GST', 'Collection', 'Others', 'Advance Rent', 'Operator'];
                        if (in_array($result->payreqfor, $request_types)) {
                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                        } else {
                              // fallback
                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                        }
                  } else {
                        if ($bankstat == '0' && $stat == '1') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by', 'payreq_status');
                              $bankdatat = 'Banking Approval Pending by Rohit Mallik,Vishwajeet Kumar,Umesh Chandra Rout,Rahul Sharma';
                        } elseif ($bankstat == '2') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by', 'payreq_status');
                              $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                        } elseif ($bankstat == '3') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by', 'payreq_status');
                              $bankdatat = 'Banking Approval Pending by Babita Singh';
                        } elseif ($bankstat == '1') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by', 'payreq_status');
                              $bankdatat = 'Banking Approval Approved';
                        } elseif ($stat == '6' && $bankstat == '4') {
                              $message = '';
                              $bankdatat = 'Reject By First Stage Banking Approver';
                        } elseif ($stat == '6' && $bankstat == '0') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by', 'payreq_status');
                              $bankdatat = '';
                        } elseif ($bankstat == '5') {
                              $message = '';
                              $bankdatat = 'Reject By Samarendra Sangram Singh';
                        } elseif ($bankstat == '6') {
                              $message = '';
                              $bankdatat = 'Reject By Babita Singh';
                        } elseif ($stat == '6' && $bankstat == '6') {
                              $message = '';
                              $bankdatat = 'Reject By Babita Singh';
                        } elseif ($bankstat == '0' && $stat == '3') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by', 'payreq_status');
                              //$bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh2';
                        } elseif ($bankstat == '2' && $stat == '4') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by', 'payreq_status');
                              $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                        } else {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by', 'payreq_status');
                              $bankdatat = '';
                        }
                         

                        if ($paymentStatus == '2' && $payreqStatus == '1') {
                              $data = $message;
                              $color = 'color:Green';
                        } else {
                              $data = $message . "<br><br><b>" . $bankdatat . "</b>";
                              $color = 'color:Green';
                        }
                  }
                  $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
                //   21/09/2026 start sailesh
                  $output .= '</td>
                  ' . getApprover_delay_dynamic_td($approver_array, $maxStage) . '
                  ';
                //   21/09/2026 end sailesh
                  $output .= '<td>';
                  $prNum = mysqli_real_escape_string($con, $result->pr_num); // Safe DB access
                  $msgqr1 = mysqli_query($con, "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$prNum'");
                  $getbank = mysqli_fetch_object($msgqr1);
                  $status = 'Not At Assigned';
                  if ($getbank->total > 0) {
                        switch ($getbank->pay_approval_stat) {
                              case '3':
                                    $status = 'Payment Reject (Not Assigned)';
                                    break;
                              case '2':
                                    $status = 'Payment Completed (Assigned)';
                                    break;
                              default:
                                    $status = 'Payment In Process';
                                    break;
                        }
                  }

                    /*$payreqStatus = $result->payreq_status;
                    $paymentStatus = $result->payment_status;
                    $bankPaymentStatus = $result->bank_payment_sts;*/

                  if ($paymentStatus == '2' && $payreqStatus == '1') {
                        $output .= '<span style="color: Orange;"><b>Online</b></span><br>';
                        $output .= '<span style="color: Green; font-weight: bold;"><b>' . $status . '</b></span>';
                  } elseif ($bankPaymentStatus != '0' && $payreqStatus == '1') {
                        $output .= '<span style="color: Orange;"><b>Offline</b></span><br>';
                        $output .= '<span style="color: Blue; font-weight: bold;"><b>' . $status . '</b></span>';
                  } else {
                        $output .= '<span style="color: Blue;"><b>Not Yet Started</b></span>';
                  }
                  $output .= '</td>';
                  $output .= '<td>' . $reflectLedger . '</td>';
                  // START: 19-09-2026 
                  $hist_refid = !empty($result->pay_request_id) ? $result->pay_request_id : (!empty($refid) ? $refid : $result->reqid);
                  $hist_tbl = !empty($dtlstable) ? $dtlstable : 'fin_payreq_aprvl_msg';
                  $hist_col = !empty($dtlsrefidcol) ? $dtlsrefidcol : 'payreqid';
                  $output .= '<td class="text-center" style="vertical-align: middle;">
                        <button type="button" class="btn btn-warning btn-xs" onclick="getApprovalHistoryTable(\'' . $hist_tbl . '\', \'' . $hist_col . '\', \'' . $hist_refid . '\', \'created_on\', \'ASC\')" title="View Approval History"><i class="fa fa-history"></i> History</button>
                  </td>';
                  // END: 19-09-2026
                  $output .= '<td style="vertical-align: middle; padding-left:5px; padding-right:0px;">';
                  $baseUrl = SITE_URL . '/basic/finance/payment/';
                  $reqid = $result->reqid;
                  $payreqfor = $result->payreqfor;
                  switch ($payreqfor) {
                        case 'Supplier':
                              $link = $baseUrl . 'supplierPayment/supplier_view.php?id=' . $reqid;
                              break;
                        case 'Transporter':
                              $link = $baseUrl . 'transporterPayment/transporter_view.php?id=' . $reqid;
                              break;
                        case 'GST':
                              $link = $baseUrl . 'gstPayment/gstdtls_view.php?id=' . $reqid;
                              break;
                        case 'Withdraw':
                              $link = $baseUrl . 'withdrawPayment/withdraw_view.php?id=' . $reqid;
                              break;
                        case 'Collection':
                              $link = $baseUrl . 'collectionPayment/collection_view.php?id=' . $reqid;
                              break;
                        case 'Vendor':
                              $link = $baseUrl . 'VendorPayreq/VwvendorPayrqst.php?id=' . $reqid . '&prv=lst2';
                              $onclick = 'onclick="storeCurrentPageURL()"';
                              break;
                        case 'Advance Rent':
                              $link = $baseUrl . 'AdvanceRentPayment/AdvanceRentPayment_view.php?id=' . $reqid . '&prv=lst2';
                              $onclick = 'onclick="storeCurrentPageURL()"';
                              break;
                        case 'Others':
                              $link = $baseUrl . 'otherPayment/otherpayreq_view.php?id=' . $reqid;
                              break;
                        case 'Operator':
                              $link = $baseUrl . 'operator_payment/viewoptrpayrequest.php?id=' . $reqid . '&type=listing';
                              break;
                        default:
                              $link = $baseUrl . 'vwpayrequest.php?id=' . $reqid;
                              break;
                  }
                  // Default if not set above
                  $onclick = isset($onclick) ? $onclick : '';
                  $output .= '<a href="' . $link . '" class="btn btn-primary btn-xs" style="text-decoration:none;" ' . $onclick . '><b>View</b></a>';
                  $output .= '</td>
                  
            </tr>';
                  $i++;
            }
      } else {
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }
} else if ($pageName == "overseas") {
      if ($total_data > 0) {

            $i = $start + 1;

            while ($result = mysqli_fetch_object($statement)) {

                  $requestfor = $result->payreqfor;
                  $refid      = $result->id;

                  $table      = 'fin_payreq_aprvl_msg';
                  $fieldname  = 'payreqid';
                  $hempid     = 'stat_msg_by';
                  $hstg       = 'reqaprvstg';

                  $getfield   = "stage_remark";
                  $statuscol  = 'payreq_status';

                  $url        = "finance/Pending_apvl_payReq/Supplier_payRequest.php";
                  $menuid     = getMenuById($con, $url);

                  $stage_no   = $result->current_aprvl_stage;
                  $stat       = $result->payreq_status;

                  $empid      = $result->reqbyid;
                  $deptid     = getdeptid($con, $empid);

                  $prj_id     = $result->project_id;
                  $subprj_id  = $result->sub_prj;
                  $org_id     = $result->organisation_id;

                  $request_amt = $result->payreq_amt;
                  $tblid       = 'id';

                  $group_id_name = 'group_id';
                  $where = "$fieldname='$refid' ORDER BY id DESC LIMIT 1";
                  $groupid = getDbResult($con, 'group_id', $table, $where);

                  $maintable      = 'fin_all_pay_request';
                  $maintbl_status = 'payreq_status';
                  $maintbl_stage  = 'current_aprvl_stage';

                  $cre_by = "Supplier";

                  // Currency Symbol
                  $currencyMap = [
                        "USD"  => "$",
                        "EURO" => "€",
                        "GBP"  => "£",
                        "CNY"  => "¥"
                  ];

                  $currency = isset($currencyMap[$result->supplier_currency]) ? $currencyMap[$result->supplier_currency] : "Rs";

                  // Default values
                  $cre_to        = '';
                  $prjname       = '';
                  $organisation  = $result->organisation;

                  $cre_to  = $result->supplier_name;
                  $prjname = $result->pname;
                  $srjname = $result->spname;

                  $bussinessname = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $result->prjctnm));
                  if ($bussinessname == "") {
                        $bussinessname = "Not Available";
                  }

                  $ordernumber   = "PO Num : {$fthsplr->po_num}<br>PR Num : {$result->order_num}";

                  $bankstat      = $result->bank_payment_sts;
                  $paymentStatus = $result->payment_status;

                  $reflectLedger = getBobPendingPayments($requestfor, $con, $refid); //-- Reflect in Ledger

                  // ============== Last Approve Date ===============
                  if ($stat == '1' && !empty($result->last_approval_date)) {
                        $lastapprovedate = date($datefomat . " h:i A", strtotime($result->last_approval_date));
                  } else {
                        $lastapprovedate = 'Not Available';
                  }

                  // ============== Last Banking Approve Date =============
                  if ($bankstat == '1' && $stat == '1' && !empty($result->bank_approval_date)) {
                        $blastapprovedate = date($datefomat . " h:i A", strtotime($result->bank_approval_date));
                  } elseif ($bankstat == '1' && $result->payment_status == '2') {
                        $blastapprovedate = 'Online payment';
                  } else {
                        $blastapprovedate = 'Not Available';
                  }

                  if ($result->payreqfor != "Others" && $result->emergency_pay == '1') {
                        $output .= '<tr class="emgncy">';
                        $payment_type = 'Urgent';
                  } else if ($result->payreqfor == "Others" && $result->emergency_pay == '1') {
                        $output .= '<tr class="emgncyoth">';
                        $payment_type = 'Quick';
                  } else if ($result->payreqfor == "Others" && $result->emergency_pay != '1') {
                        $output .= '<tr class="bg-org">';
                        $payment_type = 'Normal';
                  } else {
                        $output .= '<tr class="">';
                        $payment_type = 'Normal';
                  }

                  if ($result->organisation_id == '0') {

                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $result->po_num);

                        $organisation = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id);
                  }

                  if ($result->is_multiple_prnum == 0) {
                        $pr_num = $result->pr_num;
                  } else {
                        $prnums = explode('#', $result->pr_num);
                        $pr_num = $prnums[0] . ' - ' . end($prnums);
                  }

                  $output .= ($requestfor == "Others") ? '<tr class="bg-org">' : '<tr>';

                  $output .= '
                <td>' . $i . '</td>
                <td>' . $organisation . '</td>
                <td>' . $requestfor . '</td>
                <td>' . $pr_num . '</td>
                <td>' . $result->payreqdt . '</td>
                <td>' . $currency . ' ' . $request_amt . '</td>
                <td>' . $result->fullname . '</td>
                <td>' . $cre_by . '</td>
                <td>' . $cre_to . '</td>
                <td>' . $prjname . '</td>
                <td>' . $srjname . '</td>
                <td>' . $bussinessname . '</td>
                <td>' . $ordernumber . '</td>
                <td>' . $lastapprovedate . '</td>
                <td>' . $blastapprovedate . '</td>
                <td>' . $payment_type . '</td>';

                  // Status
                  $output .= '<td class="text-center">';

                  $color = 'color: blue';
                  $status = '';

                  if ($stat == '0' && $bankstat == '0') {

                        $status = 'Request Raised';
                        $color = 'color: orange';
                  } elseif ($stat != '0' && $bankstat == '0') {

                        $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                        if ($stat != '1') {
                              $color = 'color: red';
                        } else {
                              $color = 'color: green';

                              if ($paymentStatus != '2' && $stat != '1') {
                                    $status .= "<br><br><b>First Stage Banking Approval Pending</b>";
                              }
                        }
                  } elseif ($stat != '0' && $bankstat != '0') {

                        if ($stat == '6' && $bankstat == '4') {

                              $status = 'Reject By First Stage Banking Approver';
                        } else {

                              $statusMap = [
                                    '1' => 'Banking Approval Approved',
                                    '2' => 'Second Stage Banking Approval Pending',
                                    '3' => 'Third Stage Banking Approval Pending',
                                    '4' => 'Reject By First Stage Banking Approver',
                                    '5' => 'Reject By Second Stage Banking Approver',
                                    '6' => 'Reject By Third Stage Banking Approver',
                              ];

                              $status = isset($statusMap[$bankstat])
                                    ? $statusMap[$bankstat]
                                    : 'Unknown Banking Status';
                              // or: $status = $statusMap[$bankstat] ?? 'Unknown Banking Status';
                        }

                        $color = 'color: blue';
                  }

                  $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                  $output .= '</td>';

                  // Status With
                  $output .= '<td>';

                  if ($stat == 0 || $stat == 2) {

                        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $hempid, $statuscol, $tblid, $refid, $hstg, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);

                        $color = 'Red';
                  } else {

                        $message = statuswithother($con, $table, $fieldname, $refid, $stat, $hempid);
                        $bankdatat = '';

                        if ($bankstat == '0' && $stat == '1') {

                              $bankdatat = 'Banking Approval Pending by Rohit Mallik, Vishwajeet Kumar, Umesh Chandra Rout, Rahul Sharma';
                        } elseif ($bankstat == '1') {

                              $bankdatat = 'Banking Approval Approved';
                        } elseif ($bankstat == '2') {

                              $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                        } elseif ($bankstat == '3') {

                              $bankdatat = 'Banking Approval Pending by Babita Singh';
                        } elseif ($stat == '6' && $bankstat == '4') {

                              $bankdatat = 'Reject By First Stage Banking Approver';
                        } elseif ($bankstat == '5') {

                              $bankdatat = 'Reject By Samarendra Sangram Singh';
                        } elseif ($bankstat == '6') {

                              $bankdatat = 'Reject By Babita Singh';
                        }

                        if ($paymentStatus == '2' && $stat == '1') {

                              $data = $message;
                        } else {

                              $data = $message;

                              if (!empty($bankdatat)) {
                                    $data .= "<br><br><b>{$bankdatat}</b>";
                              }
                        }

                        $color = 'Green';
                  }

                  $output .= '<span style="color:' . $color . '"><b>' . $data . '</b></span>';
                  $output .= '</td>';

                  $output .= '<td>';

                  $prNum = mysqli_real_escape_string($con, $result->pr_num);

                  $msgqr1 = mysqli_query($con, "SELECT pay_approval_stat FROM fin_payment_entry WHERE preqnum = '$prNum' LIMIT 1");

                  $pmt_mode = 'Not At Assigned';

                  if (mysqli_num_rows($msgqr1) > 0) {

                        $getbank = mysqli_fetch_object($msgqr1);

                        switch ($getbank->pay_approval_stat) {

                              case '3':
                                    $pmt_mode = 'Payment Reject (Not Assigned)';
                                    break;

                              case '2':
                                    $pmt_mode = 'Payment Completed (Assigned)';
                                    break;

                              default:
                                    $pmt_mode = 'Payment In Process';
                                    break;
                        }
                  }

                  if ($paymentStatus == '2' && $stat == '1') {

                        $output .= '<span style="color:orange;"><b>Online</b></span><br>
                        <span style="color:green;font-weight:bold;"><b>' . $pmt_mode . '</b></span>';
                  } elseif ($bankstat != '0' && $stat == '1') {

                        $output .= '<span style="color:orange;"><b>Offline</b></span><br>
                        <span style="color:blue;font-weight:bold;"><b>' . $pmt_mode . '</b></span>';
                  } else {

                        $output .= '<span style="color:blue;"><b>Not Yet Started</b></span>';
                  }

                  $output .= '</td><td>' . $reflectLedger . '</td>';
                  /* View */
                  // START: 19-09-2026
                  $output .= '<td class="text-center" style="vertical-align: middle;">
                        <button type="button" class="btn btn-warning btn-xs" onclick="getApprovalHistoryTable(\'' . $table . '\', \'' . $fieldname . '\', \'' . $refid . '\', \'created_on\', \'ASC\')" title="View Approval History"><i class="fa fa-history"></i> History</button>
                  </td>';
                  // END: 19-09-2026
                  $output .= '<td style="vertical-align:middle">
            <a href="' . SITE_URL . '/basic/finance/payment/supplierPayment/supplier_view.php?id=' . $refid . '" class="btn btn-primary btn-xs">
                <b>View</b>
            </a>
        </td></tr>';

                  $i++;
            }
      } else {

            $output .= '<tr>
            <td colspan="12" class="text-center">
                <b style="color:red">No Data Found</b>
            </td>
        </tr>';
      }
}
$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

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
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
      ';
            }
      }
}

$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
        </nav>
    </div>
</div>';
$response["tbl"] = $output;
$response["creditors"] = $output2;
$response["Othercreditors"] = $output3;
if ($pageName == "PTI Apprv") {
      $response["pgHtml"] = '';
} else {
      $response["pgHtml"] = $output1;
}
echo json_encode($response);
