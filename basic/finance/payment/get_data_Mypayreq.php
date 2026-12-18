<?php

require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
if (session_id() == "") {
      session_start();
}

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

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
      } else if ($payreqfor == 'Test_supplier') {
            $output2 .= '
            <div class="form-group mb-1">
                <select name="cr_name" id="cr_nameTest_Supplier" class="form-control select2" onChange="load_data(\'\', 0)">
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
      } else if ($payreqfor == 'oldTransporter') {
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
      } else if ($payreqfor == 'Transporter') {
            $output2 .= '
            <div class="form-group mb-1">
                <select name="cr_name" id="cr_nameTestTransporter" class="form-control select2" onChange="load_data(\'\', 0)">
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

if ($pageName == "all") {
      $url = "finance/payment/mngpayrequest.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
            // santosh new modification
            $maxStage = getmaxStage($con, "fin_payreq_aprvl_msg", "reqaprvstg");
            // end santosh
            while ($result = mysqli_fetch_object($statement)) {
                  $stat = $result->payreq_status;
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
                  // get creditor name
                  if ($requestfor == "Supplier") {
                        $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthsplr = mysqli_fetch_object($splrqr);
                        $cre_to  = $fthsplr->supplier_name;
                        $prjname = $fthsplr->pname;
                        $prjid   = $fthsplr->prjctnm;
                        $sprjid  = $fthsplr->sprjctnm;
                        if ($result->organisation_id == '0') {
                              $po_num = $fthsplr->po_num;
                              $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                              $organisation_id = $result->organisation_id;
                        }
                        $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  } elseif ($requestfor == "Vendor") {
                        $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$result->order_num'");
                        $jobdtls = mysqli_fetch_object($jobreqdtls);
                        $job_type = $jobdtls->joborder_type;
                        if ($job_type == 2 || $job_type == 3 || $job_type == 6) {
                              $bmstable = 'prj_sub_bms_rate';
                        } else {
                              $bmstable = 'prj_sub_bms';
                        }
                        $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthvndrs = mysqli_fetch_object($vnqr);
                        $cre_to = $fthvndrs->vendor_name;
                        $prjname = $fthvndrs->pname;
                        if ($result->organisation_id == '0') {
                              $organisation_id = getDtls($con, 'orgn', 'prj_joborder_req', 'jon', $result->order_num);
                        } else {
                              $organisation_id = $result->organisation_id;
                        }
                        $url = 'finance/Pending_apvl_payReq/Vendor_payRequest.php';
                  } elseif ($requestfor == "Transporter") {
                        $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x LEFT JOIN `prj_transport` y ON x.`trnsprtnm`=y.`id` LEFT JOIN `prj_project` z ON x.`prjid`=z.`id` LEFT JOIN `prj_subproject` a ON x.`subprj_id`=a.`id` LEFT JOIN `prj_sub_bms` b ON x.`bms_id`=b.`id` WHERE x.`payreq_id`='$result->pay_request_id'");
                        $fthtrns = mysqli_fetch_object($tnsprtqr);
                        $cre_to = $fthtrns->transport_name;
                        $prjname = $fthtrns->pname;
                        $prjid = $fthtrns->prjid;
                        $sprjid = $fthtrns->subprj_id;
                        if ($result->organisation_id == '0') {
                              $po_num = $fthtrns->po_no;
                              $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                              $organisation_id = $result->organisation_id;
                        }
                        $url = 'finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php';
                  } elseif ($requestfor == "GST") {
                        $prjname = getDtls($con, 'pname', 'prj_project', 'id', $result->project_id);
                        $prjid = $result->project_id;
                        $sprjid = $result->sub_prj;
                        $cre_to = "Not Available";
                        $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $result->pay_request_id);
                        $url = 'finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php';
                  } elseif ($requestfor == "Withdraw") {
                        $prjname = getDtls($con, 'pname', 'prj_project', 'id', $result->project_id);
                        $prjid = $result->project_id;
                        $sprjid = $result->sub_prj;
                        $cre_to = "Not Available";
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php';
                  } elseif ($requestfor == "Collection") {
                        // $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $clnqr           = mysqli_query($con, "SELECT y.companynm FROM `fin_payment_request_collection` x, `fin_customers` y WHERE x.`client_nm`=y.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthcln          = mysqli_fetch_object($clnqr);
                        $cre_to          = $fthcln->companynm;
                        $prjname         = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                        $prjid           = $result->project_id;
                        $org_id          = $result->organisation_id;
                        $sprjid          = $result->sub_prj;
                        $organisation_id = $result->organisation_id;
                        $url             = 'finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php';
                  } elseif ($requestfor == "Rent" || $requestfor == "Advance Rent") {  // Sreedhar changed on 16-02-2026
                        $returncre = [];
                        $returnprj = [];

                        if ($requestfor == "Rent") {
                              $sqlqry = mysqli_query($con, " SELECT y.id,y.companynm, z.pname FROM fin_payment_request_rent_details x INNER JOIN prj_creditor y ON x.client = y.id INNER JOIN prj_project z ON x.p_id = z.id WHERE x.payreq_id = '" . $result->pay_request_id . "'");
                              $viewUrl = SITE_URL . "/basic/finance/payment/rentPayment/rentpayreq_view.php?id=" . urlencode($result->reqid);
                        } else {
                              $sqlqry = mysqli_query($con, " SELECT y.id, y.companynm, z.pname FROM fin_payment_request_Advance_rentdtls x INNER JOIN fin_payment_request_Advance_rent a ON (a.id = x.AdvnceRentPay) INNER JOIN prj_creditor y ON (a.rentVendor = y.id) INNER JOIN prj_project z ON (x.prjId = z.id) WHERE a.payreqid = '" . $result->pay_request_id . "'");
                              $viewUrl = SITE_URL . "/basic/finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?prv=lst1&id=" . urlencode($result->reqid);
                        }
                        while ($fetch = mysqli_fetch_object($sqlqry)) {
                              $returnprj[] = $fetch->pname; // Always add the project
                              if (!in_array($fetch->companynm, $returncre)) {
                                    $returncre[] = $fetch->companynm;
                              }
                        }

                        $clientList = '';
                        $prjList = '';
                        $totalClients = count($returncre);
                        $totalProjects = count($returnprj);

                        if ($totalClients > 2) {
                              $clientList = implode('<b> , </b>', array_slice($returncre, 0, 2));
                              $clientList .= ' <a href="' . $viewUrl . '" style="color:blue;"><b>View more..</b></a>';
                        } else {
                              $clientList = implode('<b> , </b>', $returncre);
                        }
                        $cre_to = $clientList;

                        if ($totalProjects > 2) {
                              $prjList = implode('<b> , </b>', array_slice($returnprj, 0, 2));
                              $prjList .= ' <a href="' . $viewUrl . '" style="color:blue;"><b>View more..</b></a>';
                        } else {
                              $prjList = implode('<b> , </b>', $returnprj);
                        }
                        $prjname = $prjList;
                        $prjid = '';
                        $sprjid = '';
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                  } elseif ($requestfor == "Operator") {
                        $cre_to = "Operator";
                        $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$result->sub_prj'");
                        $fthtrns = mysqli_fetch_object($prjqry);
                        $prjname = $fthtrns ? $fthtrns->spname : 'Not Available';
                        $prjid = $result->project_id;
                        $sprjid = $result->sub_prj;
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/Pending_apvl_payReq/Operator_payRequest.php';
                  } elseif ($requestfor == "Others" || $requestfor == "Security") {
                        $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthothr = mysqli_fetch_object($othrqr);
                        if ($fthothr->prtclr != 0) {
                              $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                              $res = mysqli_fetch_object($sql);
                              $lnkwith = $res->lnkwith;
                              $col_nm = $res->col_nm;

                              $prclrid = $fthothr->prtclr;
                              $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                              $fthprtclr = mysqli_fetch_object($gtprtclr);
                              $cre_to = $fthprtclr->$col_nm;
                        } else {
                              $cre_to = "Not Available";
                        }
                        //$prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
                        $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : (!empty($fthothr->pname) ? $fthothr->pname : "Not Available");
                        $prjid = $result->project_id;
                        $sprjid = $result->sub_prj;
                        $organisation_id = $result->organisation_id;
                        $payment_type = $result->payment_type;
                        if ($payment_type == '1') {
                              $url = 'finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php';
                        } else {
                              $url = 'finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php';
                        }
                  }

                  $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name

                  // if ($result->is_multiple_prnum == 0) {
                  //     $pr_num = $result->pr_num;
                  // } else {
                  //     $prnums = explode('#', $result->pr_num);
                  //     $pr_num =  $prnums[0] . ' - ' . end($prnums);
                  // }
                  $pr_num = $result->pr_num;
                  if ($result->payreqfor == "Others") {
                        $output .= '<tr class="bg-org">';
                  } else {
                        $output .= '<tr class="">';
                  }


                  //16-9-26 start
                  $maintable = "fin_payreq_aprvl_msg";

                  $dtlsrefidcol = "payreqid";

                  $dtlsapprovercol = "stat_msg_by";

                  $dtlsstatuscol = "stage_remark";


                  $field4 = $result->created_on;

                  $tblid = $result->pay_request_id;


                  // santosh comment on 10-10-2026
                  //$approvalTrail = getApprovalTrail($con, $maintable,  $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $field4, $tblid);
                  // $approvalStageHtml = array();
                  // for ($stage = 1; $stage <= 11; $stage++) {
                  //       $html = '';
                  //       if (!empty($approvalTrail[$stage])) {

                  //             foreach ($approvalTrail[$stage] as $approver) {

                  //                   $html .= '<div style="margin-bottom:8px;">';

                  //                   $html .= '<b>' .

                  //                         htmlspecialchars(
                  //                               $approver['name'],
                  //                               ENT_QUOTES,
                  //                               'UTF-8'
                  //                         ) .

                  //                         '</b>';

                  //                   $html .= '<br>';

                  //                   $html .= '(' .

                  //                         htmlspecialchars(
                  //                               $approver['date'],
                  //                               ENT_QUOTES,
                  //                               'UTF-8'
                  //                         ) .

                  //                         ')';

                  //                   $html .= '</div>';
                  //             }
                  //       } else {

                  //             $html = 'Not Available';
                  //       }

                  //       $approvalStageHtml[$stage] = $html;
                  // }
                  //16-9-26 end  

                  // santosh 12-10-2026
                  $approver_delay_array = getApprover_delay($con, $maintable, $dtlsrefidcol, 'payreq_status', 'reqaprvstg', 'stat_msg_by', 'created_on', $tblid);
                  // end

                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td >' . ($organ_name ?: "Not Available") . '</td>
            <td>' . $result->payreqfor . '</td>
            <td>' . $pr_num . '</td>
            <td>' . $result->payreqdt . '</td>
            <td>' . $currency . " " . $result->payreq_amt . '</td>
            <td>' . $result->fullname . '</td>';

                  /*
            $output .= '
            <td>' . $approvalStageHtml[1] . '</td>
            <td>' . $approvalStageHtml[2] . '</td>
            <td>' . $approvalStageHtml[3] . '</td>
            <td>' . $approvalStageHtml[4] . '</td>
            <td>' . $approvalStageHtml[5] . '</td>
            <td>' . $approvalStageHtml[6] . '</td>
            <td>' . $approvalStageHtml[7] . '</td>
            <td>' . $approvalStageHtml[8] . '</td>
            <td>' . $approvalStageHtml[9] . '</td>
            <td>' . $approvalStageHtml[10] . '</td>
            <td>' . $approvalStageHtml[11] . '</td>';
            */

                  $output .= '
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>';

                  $output .= '<td class="text-center">';
                  if ($stat == '0') {
                        $status = 'Request Raised';
                        $color = 'color: Orange';
                  } else {
                        $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                        $color = 'color: blue';
                  }
                  $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                  $output .= '</td>';

                  $output .= '<td >';
                  $empid = $result->payreq_by_id;
                  $payment_type = $result->payment_type;
                  if ($requestfor == 'Vendor') {
                        $url = 'finance/Pending_apvl_payReq/Vendor_payRequest.php';
                  } elseif ($requestfor == 'Supplier') {
                        $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  } elseif ($requestfor == 'Test_supplier') {
                        $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  } elseif ($requestfor == 'Transporter') {
                        $url = 'finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php';
                  } elseif ($requestfor == 'Rent') {
                        $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                  } elseif ($requestfor == 'Advance Rent') {
                        $url = 'finance/Pending_apvl_payReq/payapproval_AdvanceRent.php';
                  } elseif ($requestfor == 'Others' && $payment_type == '1') {
                        $url = 'finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php';
                  } elseif (($requestfor == 'Others' || $requestfor == 'Security') && $payment_type == '2') {
                        $url = 'finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php';
                  } elseif ($requestfor == 'GST') {
                        $url = 'finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php';
                  } elseif ($requestfor == 'Withdraw') {
                        $url = 'finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php';
                  } elseif ($requestfor == 'Collection') {
                        $url = 'finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php';
                  } elseif ($requestfor == 'Operator') {
                        $url = 'finance/Pending_apvl_payReq/Operator_payRequest.php';
                  }
                  $menuid = getMenuById($con, $url);
                  $deptid = getdeptid($con, $empid);
                  $stage_no = $result->current_aprvl_stage;

                  $qry = mysqli_query($con, "SELECT payreq_status FROM `fin_payreq_aprvl_msg` WHERE payreqid=$result->reqid AND payreq_status != 0 ORDER BY `id` DESC LIMIT 1;");
                  $qryfetch = mysqli_fetch_object($qry);

                  if ($stat == 0 || $stat == 2) {
                        if ($result->payreqfor == 'Supplier' || $result->payreqfor == 'Vendor' || $result->payreqfor == 'Transporter') {
                              $tblid = "id";
                              $stageColumnHistory  = "reqaprvstg";
                              $dtlstable = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol = "payreqid";
                              $refid = $result->pay_request_id;
                              $dtlsstatuscol = "payreq_status";
                              $getfield_id = "stat_msg_by";
                              $request_amount = $result->payreq_amt;
                              $orgn_id = $result->organisation_id;
                              $group_id_nm = "group_id";
                              $main_table_nm = "fin_all_pay_request";
                              $main_table_stat_nm = "payreq_status";
                              $main_table_stg_nm = "current_aprvl_stage";
                              $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                              $group_id = getDbResult($con, $group_id_nm, $dtlstable, $where);
                              $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                              $color = 'color:Red';
                        } else if ($result->payreqfor == 'GST') {
                              $tblid = "id";
                              $stageColumnHistory  = "reqaprvstg";
                              $dtlstable = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol = "payreqid";
                              $refid = $result->pay_request_id;
                              $dtlsstatuscol = "payreq_status";
                              $getfield_id = "stat_msg_by";
                              $request_amount = $result->payreq_amt;
                              $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                              $color = 'color:Red';
                        } else if ($result->payreqfor == 'Withdraw') {
                              $tblid = "id";
                              $stageColumnHistory  = "reqaprvstg";
                              $dtlstable = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol = "payreqid";
                              $refid = $result->pay_request_id;
                              $dtlsstatuscol = "payreq_status";
                              $getfield_id = "stat_msg_by";
                              $request_amount = $result->payreq_amt;
                              $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                              $color = 'color:Red';
                        } else if ($result->payreqfor == 'Collection') {
                              $tblid              = "id";
                              $stageColumnHistory = "reqaprvstg";
                              $dtlstable          = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol       = "payreqid";
                              $refid              = $result->pay_request_id;
                              $dtlsstatuscol      = "payreq_status";
                              $getfield_id        = "stat_msg_by";
                              $request_amount     = $result->payreq_amt;
                              $group_id_name      = 'group_id';
                              $where              = "$dtlsrefidcol = '$refid' ORDER BY `id` DESC LIMIT 1";
                              $groupid            = getDbResult($con, $group_id_name, $dtlstable, $where);
                              $maintable          = "fin_all_pay_request";
                              $maintbl_status     = "payreq_status";
                              $maintbl_stage      = "current_aprvl_stage";

                              $data               = payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
                              $color               = 'color:Red';
                        } else if ($result->payreqfor == 'Rent') {
                              $tblid = "id";
                              $stageColumnHistory  = "reqaprvstg";
                              $dtlstable = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol = "payreqid";
                              $refid = $result->pay_request_id;
                              $dtlsstatuscol = "payreq_status";
                              $getfield_id = "stat_msg_by";
                              $request_amount = $result->payreq_amt;
                              $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                              $color = 'color:Red';
                        } else if ($result->payreqfor == 'Advance Rent') {
                              $tblid = "id";
                              $stageColumnHistory  = "reqaprvstg";
                              $dtlstable = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol = "payreqid";
                              $refid = $result->pay_request_id;
                              $dtlsstatuscol = "payreq_status";
                              $getfield_id = "stat_msg_by";
                              $request_amount = $result->payreq_amt;
                              $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                              $color = 'color:Red';
                        } else if ($result->payreqfor == 'Others' || $result->payreqfor == 'Security' || $result->payreqfor == 'Operator') {
                              $tblid = "id";
                              $stageColumnHistory  = "reqaprvstg";
                              $dtlstable = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol = "payreqid";
                              $refid = $result->pay_request_id;
                              $dtlsstatuscol = "payreq_status";
                              $getfield_id = "stat_msg_by";
                              $request_amount = $result->payreq_amt;
                              $group_id_nm = "group_id";
                              $main_table_nm = "fin_all_pay_request";
                              $main_table_stat_nm = "payreq_status";
                              $main_table_stg_nm = "current_aprvl_stage";
                              $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                              $group_id = getDbResult($con, $group_id_nm, $dtlstable, $where);
                              $group_id = !empty($group_id) ? $group_id : '1';
                              $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $organisation_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                              $color = 'color:Red';
                        } else {
                              $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                              $color = 'color:Red';
                        }
                        $color = 'color:Red';
                  } else {
                        $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by', 'payreq_status');
                        $color = 'color:Green';
                  }
                  $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
                  $output .= '</td>';
                  $output .= getApprover_delay_dynamic_td($approver_delay_array, $maxStage);
                  $output .= '<td  style="vertical-align: middle;padding-left:5px;padding-right:0px">';

                  if ($result->payreqfor == 'Operator') {
                        if ($result->payreq_status == 0 || $result->payreq_status == 3) {
                              $output .= '<a href="operator_payment/optr_payreq_edit.php?id=' . $result->reqid . '&prid=' . 'Operator' . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> ';
                        }
                  } else if ($result->payreqfor == 'Supplier') {
                        if ($result->payreq_status == 0 || $result->payreq_status == 3) {
                              $output .= '<a href="supplierPayment/suplr_edit.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> ';
                        }
                  } else if ($result->payreqfor == 'Vendor') {
                        if (($result->payreq_status == 0 || $result->payreq_status == 3)) {
                              $output .= '<a href="../payment/VendorPayreq/EditVendorPayrqst.php?id=' . $result->reqid . '&prv=lst1" style="text-decoration:none;" class="btn btn-warning btn-xs" onclick="storeCurrentPageURL()"><b>Edit</b></a> ';
                        }
                  } else if ($result->payreqfor == 'Rent') {
                        if (($qryfetch->payreq_status != 99) && ($result->payreq_status == 0 || $result->payreq_status == 3)) {
                              $output .= '<a href="../payment/rentPayment/rentpayreq_edit.php?id=' . $result->reqid . '&prv=lst1" style="text-decoration:none;" class="btn btn-warning btn-xs" onclick="storeCurrentPageURL()"><b>Edit</b></a> ';
                        }
                  } else if ($result->payreqfor == 'Advance Rent') {
                        if (($qryfetch->payreq_status != 99) && ($result->payreq_status == 0 || $result->payreq_status == 3)) {
                              $output .= '<a href="../payment/AdvanceRentPayment/AdvanceRentPayment_edit.php?id=' . $result->reqid . '&prv=lst1" style="text-decoration:none;" class="btn btn-warning btn-xs" onclick="storeCurrentPageURL()"><b>Edit</b></a> ';
                        }
                  } else if ($result->payreqfor == 'Collection' || $result->payreqfor == 'GST' || $result->payreqfor == 'Transporter' || $result->payreqfor == 'Withdraw' || $result->payreqfor == 'Others') {

                        if (($qryfetch->payreq_status != 99) && ($result->payreq_status == 0 || $result->payreq_status == 3)) {
                              $output .= '<a href="addpayrequest.php?id=' . $result->reqid . '&prv=lst1" style="text-decoration:none;" class="btn btn-warning btn-xs" onclick="storeCurrentPageURL()"><b>Edit</b></a> ';
                        }
                  } else {
                        if (($result->payreq_status == 0 || $result->payreq_status == 3)) {
                              $output .= '<a href="addpayrequest.php?id=' . $result->reqid . '&prv=lst1" style="text-decoration:none;" class="btn btn-warning btn-xs" onclick="storeCurrentPageURL()"><b>Edit</b></a> ';
                        }
                  }
                  if ($result->payreqfor == 'Operator') {
                        $output .= '<a href="operator_payment/viewoptrpayrequest.php?id=' . $result->reqid . '&type=mylisting" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Supplier') {
                        $output .= "<a href='supplierPayment/supplier_view.php?id=$result->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                  } else if ($result->payreqfor == 'Vendor') {
                        $output .= '<a href="../payment/VendorPayreq/VwvendorPayrqst.php?id=' . $result->reqid . '&prv=lst1" style="text-decoration:none;" class="btn btn-primary btn-xs" onclick="storeCurrentPageURL()"><b>View</b></a>';
                  } else if ($result->payreqfor == 'Transporter') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/transporterPayment/transporter_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'GST') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/gstPayment/gstdtls_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Withdraw') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/withdrawPayment/withdraw_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Collection') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/collectionPayment/collection_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Rent') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/rentPayment/rentpayreq_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Advance Rent') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=' . $result->reqid . '&prv=lst1" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Others' && $result->payment_type == '1') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/otherPayment/otherpayreq_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if (($result->payreqfor == 'Others' || $result->payreqfor == 'Security') && $result->payment_type == '2') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/securityPayment/security_payreq_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else {
                        $output .= '<a href="vwpayrequest.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                  }
                  $output .= '</td>
              
    </tr>';
                  $i++;
            }
      } else {
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }
} else if ($pageName == "apprv") {
      $url = "finance/payment/mngpayrequest.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
            // santosh new modification
            $maxStage = getmaxStage($con, "fin_payreq_aprvl_msg", "reqaprvstg");
            // end santosh
            while ($result = mysqli_fetch_object($statement)) {

                  $stat = $result->payreq_status;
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
                  if ($requestfor == "Supplier") {
                        $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthsplr = mysqli_fetch_object($splrqr);
                        $cre_to = $fthsplr->supplier_name;
                        $prjname = $fthsplr->pname;
                        if ($result->organisation_id == '0') {
                              $po_num = $fthsplr->po_num;
                              $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                              $organisation_id = $result->organisation_id;
                        }
                        $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  } elseif ($requestfor == "Vendor") {
                        $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$result->order_num'");
                        $jobdtls = mysqli_fetch_object($jobreqdtls);
                        $job_type = $jobdtls->joborder_type;
                        if ($job_type == 2 || $job_type == 3 || $job_type == 6) {
                              $bmstable = 'prj_sub_bms_rate';
                        } else {
                              $bmstable = 'prj_sub_bms';
                        }
                        $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthvndrs = mysqli_fetch_object($vnqr);
                        $cre_to = $fthvndrs->vendor_name;
                        $prjname = $fthvndrs->pname;
                        if ($result->organisation_id == '0') {
                              $organisation_id = getDtls($con, 'orgn', 'prj_joborder_req', 'jon', $result->order_num);
                        } else {
                              $organisation_id = $result->organisation_id;
                        }
                        $url = 'finance/Pending_apvl_payReq/Vendor_payRequest.php';
                  } elseif ($requestfor == "Transporter") {
                        $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthtrns = mysqli_fetch_object($tnsprtqr);
                        $cre_to = $fthtrns->transport_name;
                        $prjname = $fthtrns->pname;
                        if ($result->organisation_id == '0') {
                              $po_num = $fthtrns->po_no;
                              $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                              $organisation_id = $result->organisation_id;
                        }
                        $url = 'finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php';
                  } elseif ($requestfor == "GST") {
                        $prjname = getDtls($con, 'pname', 'prj_project', 'id', $result->project_id);
                        $cre_to = "Not Available";
                        $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $result->pay_request_id);
                        $url = 'finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php';
                  } elseif ($requestfor == "Withdraw") {
                        $prjname = getDtls($con, 'pname', 'prj_project', 'id', $result->project_id);
                        $cre_to = "Not Available";
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php';
                  } elseif ($requestfor == "Collection") {
                        // $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $clnqr = mysqli_query($con, "SELECT y.companynm FROM `fin_payment_request_collection` x, `fin_customers` y WHERE x.`client_nm`=y.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthcln = mysqli_fetch_object($clnqr);
                        $cre_to = $fthcln->companynm;
                        $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php';
                  } elseif ($requestfor == "Rent" || $requestfor == "Advance Rent") {  // Sreedhar changed on 16-02-2026
                        $returncre = [];
                        $returnprj = [];

                        if ($requestfor == "Rent") {
                              $sqlqry = mysqli_query($con, " SELECT y.id,y.companynm, z.pname FROM fin_payment_request_rent_details x INNER JOIN prj_creditor y ON x.client = y.id INNER JOIN prj_project z ON x.p_id = z.id WHERE x.payreq_id = '" . $result->pay_request_id . "'");
                              $viewUrl = SITE_URL . "/basic/finance/payment/rentPayment/rentpayreq_view.php?id=" . urlencode($result->reqid);
                              $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                        } else {
                              $sqlqry = mysqli_query($con, " SELECT y.id, y.companynm, z.pname FROM fin_payment_request_Advance_rentdtls x INNER JOIN fin_payment_request_Advance_rent a ON (a.id = x.AdvnceRentPay) INNER JOIN prj_creditor y ON (a.rentVendor = y.id) INNER JOIN prj_project z ON (x.prjId = z.id) WHERE a.payreqid = '" . $result->pay_request_id . "'");
                              $viewUrl = SITE_URL . "/basic/finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?prv=lst1&id=" . urlencode($result->reqid);
                              $url = 'finance/Pending_apvl_payReq/payapproval_AdvanceRent.php';
                        }
                        while ($fetch = mysqli_fetch_object($sqlqry)) {
                              $returnprj[] = $fetch->pname; // Always add the project
                              if (!in_array($fetch->companynm, $returncre)) {
                                    $returncre[] = $fetch->companynm;
                              }
                        }

                        $clientList = '';
                        $prjList = '';
                        $totalClients = count($returncre);
                        $totalProjects = count($returnprj);

                        if ($totalClients > 2) {
                              $clientList = implode('<b> , </b>', array_slice($returncre, 0, 2));
                              $clientList .= ' <a href="' . $viewUrl . '" style="color:blue;"><b>View more..</b></a>';
                        } else {
                              $clientList = implode('<b> , </b>', $returncre);
                        }
                        $cre_to = $clientList;

                        if ($totalProjects > 2) {
                              $prjList = implode('<b> , </b>', array_slice($returnprj, 0, 2));
                              $prjList .= ' <a href="' . $viewUrl . '" style="color:blue;"><b>View more..</b></a>';
                        } else {
                              $prjList = implode('<b> , </b>', $returnprj);
                        }
                        $prjname = $prjList;
                        $prjid = '';
                        $sprjid = '';
                        $organisation_id = $result->organisation_id;
                  } elseif ($requestfor == "Operator") {
                        $cre_to = "Operator";
                        $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$result->sub_prj'");
                        $fthtrns = mysqli_fetch_object($prjqry);
                        $prjname = $fthtrns ? $fthtrns->spname : 'Not Available';
                        $prjid = $result->project_id;
                        $sprjid = $result->sub_prj;
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/Pending_apvl_payReq/Operator_payRequest.php';
                  } elseif ($requestfor == "Others") {
                        $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthothr = mysqli_fetch_object($othrqr);
                        if ($fthothr->prtclr != 0) {
                              $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                              $res = mysqli_fetch_object($sql);
                              $lnkwith = $res->lnkwith;
                              $col_nm = $res->col_nm;

                              $prclrid = $fthothr->prtclr;
                              $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                              $fthprtclr = mysqli_fetch_object($gtprtclr);
                              $cre_to = $fthprtclr->$col_nm;
                        } else {
                              $cre_to = "Not Available";
                        }
                        $prjname = !empty($fetch->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id) : (!empty($fthothr->pname) ? $fthothr->pname : "Not Available");
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php';
                  }
                  $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name

                  // if ($result->is_multiple_prnum == 0) {
                  //     $pr_num = $result->pr_num;
                  // } else {
                  //     $prnums = explode('#', $result->pr_num);
                  //     $pr_num =  $prnums[0] . ' - ' . end($prnums);
                  // }
                  $pr_num = $result->pr_num;


                  if ($result->payreqfor == "Others") {
                        $output .= '<tr class="bg-org">';
                  } else {
                        $output .= '<tr class="">';
                  }

                  //   16-09-2026
                  $maintable = "fin_payreq_aprvl_msg";

                  $dtlsrefidcol = "payreqid";

                  $dtlsapprovercol = "stat_msg_by";

                  $dtlsstatuscol = "stage_remark";


                  $field4 = $result->created_on;

                  $tblid = $result->pay_request_id;


                  // santosh comment on 10-10-2026
                  // $approvalTrail = getApprovalTrail($con, $maintable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $field4, $tblid);
                  // $approvalStageHtml = array();
                  // for ($stage = 1; $stage <= 11; $stage++) {

                  //       $html = '';

                  //       if (!empty($approvalTrail[$stage])) {

                  //             foreach ($approvalTrail[$stage] as $approver) {

                  //                   $html .= '<div style="margin-bottom:8px;">';

                  //                   $html .= '<b>' .

                  //                         htmlspecialchars(
                  //                               $approver['name'],
                  //                               ENT_QUOTES,
                  //                               'UTF-8'
                  //                         ) .

                  //                         '</b>';

                  //                   $html .= '<br>';

                  //                   $html .= '(' .

                  //                         htmlspecialchars(
                  //                               $approver['date'],
                  //                               ENT_QUOTES,
                  //                               'UTF-8'
                  //                         ) .

                  //                         ')';

                  //                   $html .= '</div>';
                  //             }
                  //       } else {

                  //             $html = 'Not Available';
                  //       }

                  //       $approvalStageHtml[$stage] = $html;
                  // }
                  //16-9-26 end  

                  // santosh 12-10-2026
                  $approver_delay_array = getApprover_delay($con, $maintable, $dtlsrefidcol, 'payreq_status', 'reqaprvstg', 'stat_msg_by', 'created_on', $tblid);
                  // end

                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td >' . ($organ_name ?: "Not Available") . '</td>
            <td>' . $result->payreqfor . '</td>
            <td>' . $pr_num . '</td>
            <td>' . $result->payreqdt . '</td>
            <td>' . $currency . " " . $result->payreq_amt . '</td>
            <td>' . $result->fullname . '</td>';

                  /*
            $output .= '<td>' . $approvalStageHtml[1] . '</td>
            <td>' . $approvalStageHtml[2] . '</td>
            <td>' . $approvalStageHtml[3] . '</td>
            <td>' . $approvalStageHtml[4] . '</td>
            <td>' . $approvalStageHtml[5] . '</td>
            <td>' . $approvalStageHtml[6] . '</td>
            <td>' . $approvalStageHtml[7] . '</td>
            <td>' . $approvalStageHtml[8] . '</td>
            <td>' . $approvalStageHtml[9] . '</td>
            <td>' . $approvalStageHtml[10] . '</td>
            <td>' . $approvalStageHtml[11] . '</td>';
            */

                  $output .= '<td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>';
                  $output .= '<td class="text-center">';
                  if ($stat == '0') {
                        $status = 'Request Raised';
                        $color = 'color: Orange';
                  } else {
                        $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                        $color = 'color: blue';
                  }
                  $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                  $output .= '</td>';

                  $output .= '<td >';
                  $empid = $result->payreq_by_id;
                  if ($requestfor == 'Vendor') {
                        $url = 'finance/Pending_apvl_payReq/Vendor_payRequest.php';
                  } elseif ($requestfor == 'Supplier') {
                        $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  } elseif ($requestfor == 'Test_supplier') {
                        $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  } elseif ($requestfor == 'Transporter') {
                        $url = 'finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php';
                  } elseif ($requestfor == 'Rent') {
                        $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                  } elseif ($requestfor == 'Advance Rent') {
                        $url = 'finance/Pending_apvl_payReq/payapproval_AdvanceRent.php';
                  } elseif ($requestfor == 'Others') {
                        $url = 'finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php';
                  } elseif ($requestfor == 'GST') {
                        $url = 'finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php';
                  } elseif ($requestfor == 'Withdraw') {
                        $url = 'finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php';
                  } elseif ($requestfor == 'Collection') {
                        $url = 'finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php';
                  } elseif ($requestfor == 'Operator') {
                        $url = 'finance/Pending_apvl_payReq/Operator_payRequest.php';
                  }
                  $menuid = getMenuById($con, $url);
                  $deptid = getdeptid($con, $empid);
                  $stage_no = $result->current_aprvl_stage;
                  if ($stat == 0 || $stat == 2) {
                        if ($result->payreqfor == 'Operator') {
                              $tblid = "id";
                              $stageColumnHistory = "reqaprvstg";
                              $dtlstable = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol = "payreqid";
                              $refid = $result->pay_request_id;
                              $dtlsstatuscol = "payreq_status";
                              $getfield_id = "stat_msg_by";
                              $request_amount = $result->payreq_amt;
                              $group_id_nm = "group_id";
                              $main_table_nm = "fin_all_pay_request";
                              $main_table_stat_nm = "payreq_status";
                              $main_table_stg_nm = "current_aprvl_stage";
                              $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                              $group_id = getDbResult($con, $group_id_nm, $dtlstable, $where);
                              $group_id = !empty($group_id) ? $group_id : '1';
                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $organisation_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                        } else {
                              $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                        }
                        $color = 'color:Red';
                  } else {
                        $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by', 'payreq_status');
                        $color = 'color:Green';
                  }
                  $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
                  $output .= '</td>';
                  $output .= getApprover_delay_dynamic_td($approver_delay_array, $maxStage);
                  $output .= '<td  style="vertical-align: middle;padding-left:5px;padding-right:0px">';

                  if ($result->payreqfor == 'Operator') {
                        if ($result->payreq_status == 0 || $result->payreq_status == 3) {
                              $output .= '<a href="operator_payment/optr_payreq_edit.php?id=' . $result->reqid . '&prid=' . 'Operator' . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> ';
                        }
                  } else if ($result->payreq_status == 0) {
                        $output .= '<a href="addpayrequest.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> ';
                  }
                  if ($result->payreqfor == 'Operator') {
                        $output .= '<a href="operator_payment/viewoptrpayrequest.php?id=' . $result->reqid . '&type=mylisting" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Supplier') {
                        $output .= "<a href='supplierPayment/supplier_view.php?id=$result->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                  } else if ($result->payreqfor == 'Vendor') {
                        $output .= '<a href="../payment/VendorPayreq/VwvendorPayrqst.php?id=' . $result->reqid . '&prv=lst1" style="text-decoration:none;" class="btn btn-primary btn-xs" onclick="storeCurrentPageURL()"><b>View</b></a>';
                  } else if ($result->payreqfor == 'Transporter') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/transporterPayment/transporter_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'GST') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/gstPayment/gstdtls_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Withdraw') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/withdrawPayment/withdraw_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Collection') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/collectionPayment/collection_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Rent') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/rentPayment/rentpayreq_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Advance Rent') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=' . $result->reqid . '&prv=lst1" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Others') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/otherPayment/otherpayreq_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else {
                        $output .= '<a href="vwpayrequest.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                  }
                  $output .= '</td>
              
    </tr>';
                  $i++;
            }
      } else {
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }
} else if ($pageName == "reject") {
      $url = "finance/payment/mngpayrequest.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
            // santosh new modification
            $maxStage = getmaxStage($con, "fin_payreq_aprvl_msg", "reqaprvstg");
            // end santosh
            while ($fetch = mysqli_fetch_object($statement)) {
                  $stat = $fetch->payreq_status;
                  $requestfor = $fetch->payreqfor;
                  if ($requestfor == "Supplier") {
                        $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthsplr = mysqli_fetch_object($splrqr);
                        $cre_to = $fthsplr->supplier_name;
                        $prjname = $fthsplr->pname;
                        if ($fetch->organisation_id == '0') {
                              $po_num = $fthsplr->po_num;
                              $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                              $organisation_id = $fetch->organisation_id;
                        }
                        $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  } elseif ($requestfor == "Test_supplier") {
                        $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthsplr = mysqli_fetch_object($splrqr);
                        $cre_to = $fthsplr->supplier_name;
                        $prjname = $fthsplr->pname;
                        if ($fetch->organisation_id == '0') {
                              $po_num = $fthsplr->po_num;
                              $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                              $organisation_id = $fetch->organisation_id;
                        }
                        $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  } elseif ($requestfor == "Vendor") {
                        $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$fetch->order_num'");
                        $jobdtls = mysqli_fetch_object($jobreqdtls);
                        $job_type = $jobdtls->joborder_type;
                        if ($job_type == 1) {
                              $bmstable = 'prj_sub_bms';
                        } elseif ($job_type == 2 || $job_type == 3) {
                              $bmstable = 'prj_sub_bms_rate';
                        }
                        $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthvndrs = mysqli_fetch_object($vnqr);
                        $cre_to = $fthvndrs->vendor_name;
                        $prjname = $fthvndrs->pname;
                        if ($fetch->organisation_id == '0') {
                              $organisation_id = getDtls($con, 'orgn', 'prj_joborder_req', 'jon', $fetch->order_num);
                        } else {
                              $organisation_id = $fetch->organisation_id;
                        }
                        $url = 'finance/Pending_apvl_payReq/Vendor_payRequest.php';
                  } elseif ($requestfor == "Transporter") {
                        $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthtrns = mysqli_fetch_object($tnsprtqr);
                        $cre_to = $fthtrns->transport_name;
                        $prjname = $fthtrns->pname;
                        if ($fetch->organisation_id == '0') {
                              $po_num = $fthtrns->po_no;
                              $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                              $organisation_id = $fetch->organisation_id;
                        }
                        $url = 'finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php';
                  } elseif ($requestfor == "GST") {
                        $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                        $cre_to = "Not Available";
                        $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $fetch->pay_request_id);
                        $url = 'finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php';
                  } elseif ($requestfor == "Withdraw") {
                        $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id);
                        $cre_to = "Not Available";
                        $organisation_id = $fetch->organisation_id;
                        $url = 'finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php';
                  } elseif ($requestfor == "Collection") {
                        // $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $clnqr = mysqli_query($con, "SELECT y.companynm FROM `fin_payment_request_collection` x, `fin_customers` y WHERE x.`client_nm`=y.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthcln = mysqli_fetch_object($clnqr);
                        $cre_to = $fthcln->companynm;
                        $prjname = !empty($fetch->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id) : 'Not Available';
                        $organisation_id = $fetch->organisation_id;
                        $url = 'finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php';
                  } elseif ($requestfor == "Rent" || $requestfor == "Advance Rent") {  // Sreedhar changed on 16-02-2026
                        $returncre = [];
                        $returnprj = [];

                        if ($requestfor == "Rent") {
                              $sqlqry = mysqli_query($con, " SELECT y.id,y.companynm, z.pname FROM fin_payment_request_rent_details x INNER JOIN prj_creditor y ON x.client = y.id INNER JOIN prj_project z ON x.p_id = z.id WHERE x.payreq_id = '" . $result->pay_request_id . "'");
                              $viewUrl = SITE_URL . "/basic/finance/payment/rentPayment/rentpayreq_view.php?id=" . urlencode($result->reqid);
                              $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                        } else {
                              $sqlqry = mysqli_query($con, " SELECT y.id, y.companynm, z.pname FROM fin_payment_request_Advance_rentdtls x INNER JOIN fin_payment_request_Advance_rent a ON (a.id = x.AdvnceRentPay) INNER JOIN prj_creditor y ON (a.rentVendor = y.id) INNER JOIN prj_project z ON (x.prjId = z.id) WHERE a.payreqid = '" . $result->pay_request_id . "'");
                              $viewUrl = SITE_URL . "/basic/finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?prv=lst1&id=" . urlencode($result->reqid);
                              $url = 'finance/Pending_apvl_payReq/payapproval_AdvanceRent.php';
                        }
                        while ($fetch = mysqli_fetch_object($sqlqry)) {
                              $returnprj[] = $fetch->pname; // Always add the project
                              if (!in_array($fetch->companynm, $returncre)) {
                                    $returncre[] = $fetch->companynm;
                              }
                        }

                        $clientList = '';
                        $prjList = '';
                        $totalClients = count($returncre);
                        $totalProjects = count($returnprj);

                        if ($totalClients > 2) {
                              $clientList = implode('<b> , </b>', array_slice($returncre, 0, 2));
                              $clientList .= ' <a href="' . $viewUrl . '" style="color:blue;"><b>View more..</b></a>';
                        } else {
                              $clientList = implode('<b> , </b>', $returncre);
                        }
                        $cre_to = $clientList;

                        if ($totalProjects > 2) {
                              $prjList = implode('<b> , </b>', array_slice($returnprj, 0, 2));
                              $prjList .= ' <a href="' . $viewUrl . '" style="color:blue;"><b>View more..</b></a>';
                        } else {
                              $prjList = implode('<b> , </b>', $returnprj);
                        }
                        $prjname = $prjList;
                        $prjid = '';
                        $sprjid = '';
                        $organisation_id = $result->organisation_id;
                  } elseif ($requestfor == "Operator") {
                        $cre_to = "Operator";
                        $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                        $fthtrns = mysqli_fetch_object($prjqry);
                        $prjname = $fthtrns ? $fthtrns->spname : 'Not Available';
                        $prjid = $fetch->project_id;
                        $sprjid = $fetch->sub_prj;
                        $organisation_id = $fetch->organisation_id;
                        $url = 'finance/Pending_apvl_payReq/Operator_payRequest.php';
                  } elseif ($requestfor == "Others") {
                        $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthothr = mysqli_fetch_object($othrqr);
                        if ($fthothr->prtclr != 0) {
                              $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                              $res = mysqli_fetch_object($sql);
                              $lnkwith = $res->lnkwith;
                              $col_nm = $res->col_nm;

                              $prclrid = $fthothr->prtclr;
                              $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                              $fthprtclr = mysqli_fetch_object($gtprtclr);
                              $cre_to = $fthprtclr->$col_nm;
                        } else {
                              $cre_to = "Not Available";
                        }
                        $prjname = !empty($fetch->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id) : (!empty($fthothr->pname) ? $fthothr->pname : "Not Available");
                        $organisation_id = $fetch->organisation_id;
                        $url = 'finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php';
                  }
                  $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name

                  // if ($fetch->is_multiple_prnum == 0) {
                  //     $pr_num = $fetch->pr_num;
                  // } else {
                  //     $prnums = explode('#', $fetch->pr_num);
                  //     $pr_num =  $prnums[0] . ' - ' . end($prnums);
                  // }
                  $pr_num = $fetch->pr_num;
                  if ($fetch->payreqfor == "Others") {
                        $output .= '<tr class="bg-org">';
                  } else {
                        $output .= '<tr class="">';
                  }

                  $maintable = "fin_payreq_aprvl_msg";

                  $dtlsrefidcol = "payreqid";

                  $dtlsapprovercol = "stat_msg_by";

                  $dtlsstatuscol = "stage_remark";


                  $field4 = $fetch->created_on;

                  $tblid = $fetch->pay_request_id;


                  // santosh on 10-10-2026
                  // $approvalTrail = getApprovalTrail(

                  //       $con,

                  //       $maintable,

                  //       $dtlsrefidcol,

                  //       $dtlsapprovercol,

                  //       $dtlsstatuscol,

                  //       $field4,

                  //       $tblid

                  // );
                  // $approvalStageHtml = array();
                  // for ($stage = 1; $stage <= 11; $stage++) {

                  //       $html = '';

                  //       if (!empty($approvalTrail[$stage])) {

                  //             foreach ($approvalTrail[$stage] as $approver) {

                  //                   $html .= '<div style="margin-bottom:8px;">';

                  //                   $html .= '<b>' .

                  //                         htmlspecialchars(
                  //                               $approver['name'],
                  //                               ENT_QUOTES,
                  //                               'UTF-8'
                  //                         ) .

                  //                         '</b>';

                  //                   $html .= '<br>';

                  //                   $html .= '(' .

                  //                         htmlspecialchars(
                  //                               $approver['date'],
                  //                               ENT_QUOTES,
                  //                               'UTF-8'
                  //                         ) .

                  //                         ')';

                  //                   $html .= '</div>';
                  //             }
                  //       } else {

                  //             $html = 'Not Available';
                  //       }

                  //       $approvalStageHtml[$stage] = $html;
                  // }

                  // santosh 12-10-2026
                  $approver_delay_array = getApprover_delay($con, $maintable, $dtlsrefidcol, 'payreq_status', 'reqaprvstg', 'stat_msg_by', 'created_on', $tblid);
                  // end


                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td >' . ($organ_name ?: "Not Available") . '</td>
            <td>' . $fetch->payreqfor . '</td>
            <td>' . $pr_num . '</td>
            <td>' . $fetch->payreqdt . '</td>
            <td>' . $currency . " " . $fetch->payreq_amt . '</td>
            <td>' . $fetch->fullname . '</td>';

                  /*
            $output .= '
            
            <td>' . $approvalStageHtml[1] . '</td>
            <td>' . $approvalStageHtml[2] . '</td>
            <td>' . $approvalStageHtml[3] . '</td>
            <td>' . $approvalStageHtml[4] . '</td>
            <td>' . $approvalStageHtml[5] . '</td>
            <td>' . $approvalStageHtml[6] . '</td>
            <td>' . $approvalStageHtml[7] . '</td>
            <td>' . $approvalStageHtml[8] . '</td>
            <td>' . $approvalStageHtml[9] . '</td>
            <td>' . $approvalStageHtml[10] . '</td>
            <td>' . $approvalStageHtml[11] . '</td>';
            */

                  $output .= '
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>';

                  $output .= '<td>';

                  if ($stat == '0') {
                        $status = 'Request Raised';
                        $color = 'color:Orange';
                  } else {
                        $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $fetch->id, 'stage_remark', 'payreq_status');
                        $color = 'color:blue';
                  }

                  $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                  $output .= '</td>';

                  $output .= '<td>';

                  $empid = $fetch->payreq_by_id;
                  if ($requestfor == 'Vendor') {
                        $url = 'finance/Pending_apvl_payReq/Vendor_payRequest.php';
                  } elseif ($requestfor == 'Supplier') {
                        $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  } elseif ($requestfor == 'Test_supplier') {
                        $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                  } elseif ($requestfor == 'Transporter') {
                        $url = 'finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php';
                  } elseif ($requestfor == 'Rent') {
                        $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                  } elseif ($requestfor == 'Advance Rent') {
                        $url = 'finance/Pending_apvl_payReq/payapproval_AdvanceRent.php';
                  } elseif ($requestfor == 'Others') {
                        $url = 'finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php';
                  } elseif ($requestfor == 'GST') {
                        $url = 'finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php';
                  } elseif ($requestfor == 'Withdraw') {
                        $url = 'finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php';
                  } elseif ($requestfor == 'Collection') {
                        $url = 'finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php';
                  } elseif ($requestfor == 'Operator') {
                        $url = 'finance/Pending_apvl_payReq/Operator_payRequest.php';
                  }

                  $menuid = getMenuById($con, $url);
                  $deptid = getdeptid($con, $empid);
                  $stage_no = $fetch->current_aprvl_stage;

                  if ($stat == 0 || $stat == 2) {
                        if ($fetch->payreqfor == 'Operator') {
                              $tblid = "id";
                              $stageColumnHistory = "reqaprvstg";
                              $dtlstable = "fin_payreq_aprvl_msg";
                              $dtlsrefidcol = "payreqid";
                              $refid = $fetch->pay_request_id;
                              $dtlsstatuscol = "payreq_status";
                              $getfield_id = "stat_msg_by";
                              $request_amount = $fetch->payreq_amt;
                              $group_id_nm = "group_id";
                              $main_table_nm = "fin_all_pay_request";
                              $main_table_stat_nm = "payreq_status";
                              $main_table_stg_nm = "current_aprvl_stage";
                              $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                              $group_id = getDbResult($con, $group_id_nm, $dtlstable, $where);
                              $group_id = !empty($group_id) ? $group_id : '1';
                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $organisation_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                        } else {
                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                        }
                        $color = 'color:Red';
                  } else {
                        $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $fetch->pay_request_id, $stat, 'stat_msg_by', 'payreq_status');
                        $color = 'color:Green';
                  }

                  $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
                  $output .= '</td>';
                  $output .= getApprover_delay_dynamic_td($approver_delay_array, $maxStage);
                  $output .= '<td nowrap style="vertical-align: middle;">';

                  if ($fetch->payreq_status == 0) {
                        $output .= '<a href="addpayrequest.php?id=' . $fetch->reqid . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>';
                  }

                  if ($fetch->payreqfor == 'Operator') {
                        $output .= '<a href="operator_payment/viewoptrpayrequest.php?id=' . $fetch->reqid . '&type=mylisting" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($fetch->payreqfor == 'Supplier') {
                        $output .= "<a href='supplierPayment/supplier_view.php?id=$fetch->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                  } else if ($fetch->payreqfor == 'Vendor') {
                        $output .= '<a href="../payment/VendorPayreq/VwvendorPayrqst.php?id=' . $fetch->reqid . '&prv=lst1" style="text-decoration:none;" class="btn btn-primary btn-xs" onclick="storeCurrentPageURL()"><b>View</b></a>';
                  } else if ($fetch->payreqfor == 'Transporter') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/transporterPayment/transporter_view.php?id=' . $fetch->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($fetch->payreqfor == 'GST') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/gstPayment/gstdtls_view.php?id=' . $fetch->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($fetch->payreqfor == 'Withdraw') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/withdrawPayment/withdraw_view.php?id=' . $fetch->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($fetch->payreqfor == 'Collection') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/collectionPayment/collection_view.php?id=' . $fetch->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($fetch->payreqfor == 'Rent') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/rentPayment/rentpayreq_view.php?id=' . $fetch->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Advance Rent') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=' . $result->reqid . '&prv=lst1" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($fetch->payreqfor == 'Others') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/otherPayment/otherpayreq_view.php?id=' . $fetch->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else {
                        $output .= '<a href="vwpayrequest.php?id=' . $fetch->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                  }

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
            // santosh new modification
            $maxStage = getmaxStage($con, "fin_payreq_aprvl_msg", "reqaprvstg");
            // end santosh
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

                  $group_id_name  = 'group_id';
                  $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                  $groupid        = getDbResult($con, 'group_id', $table, $where);

                  $maintable      = 'fin_all_pay_request';
                  $maintbl_status = 'payreq_status';
                  $maintbl_stage  = 'current_aprvl_stage';

                  // Default values
                  $cre_to        = '';
                  $prjname       = '';
                  $organisation  = $result->organisation;

                  $cre_to  = $result->supplier_name;
                  $prjname = $result->pname;

                  if ($result->organisation_id == '0') {

                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $result->po_num);

                        $organisation = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id);
                  }

                  $url = "finance/payapproval_supplier.php";

                  if ($result->is_multiple_prnum == 0) {
                        $pr_num = $result->pr_num;
                  } else {
                        $prnums = explode('#', $result->pr_num);
                        $pr_num = $prnums[0] . ' - ' . end($prnums);
                  }

                  // santosh new modification
                  $approver_delay_array = getApprover_delay($con, 'fin_payreq_aprvl_msg', 'payreqid', 'payreq_status', 'reqaprvstg', 'stat_msg_by', 'created_on', $refid);
                  // end

                  $output .= ($requestfor == "Others") ? '<tr class="bg-org">' : '<tr>';

                  $output .= '
                <td>' . $i . '</td>
                <td>' . $organisation . '</td>
                <td>' . $requestfor . '</td>
                <td>' . $pr_num . '</td>
                <td>' . $result->payreqdt . '</td>
                <td>' . $result->supplier_currency . '</td>
                <td>' . $result->ex_rate . '</td>
                <td>' . $request_amt . '</td>
                <td>' . $result->fullname . '</td>
                <td>' . $cre_to . '</td>
                <td>' . $prjname . '</td>';

                  // Status
                  $output .= '<td class="text-center">';

                  if ($stat == 0) {
                        $status = 'Request Raised';
                        $color = 'Orange';
                  } else {
                        $status = getstatus($con, $table, $fieldname, $result->id, $getfield, $statuscol);
                        $color = 'Blue';
                  }

                  $output .= '<span style="color:' . $color . '"><b>' . $status . '</b></span>';
                  $output .= '</td>';

                  // Status With
                  $output .= '<td>';

                  $deptid = getdeptid($con, $empid);

                  if ($stat == 0 || $stat == 2) {
                        // echo "<pre>";

                        // print_r([
                        //     'menuid'          => $menuid,
                        //     'stage_no'        => $stage_no,
                        //     'stat'            => $stat,
                        //     'prj_id'          => $prj_id,
                        //     'subprj_id'       => $subprj_id,
                        //     'deptid'          => $deptid,
                        //     'request_amt'     => $request_amt,
                        //     'empid'           => $empid,
                        //     'table'           => $table,
                        //     'fieldname'       => $fieldname,
                        //     'hempid'          => $hempid,
                        //     'statuscol'       => $statuscol,
                        //     'tblid'           => $tblid,
                        //     'refid'           => $refid,
                        //     'hstg'            => $hstg,
                        //     'org_id'          => $org_id,
                        //     'group_id_name'   => $group_id_name,
                        //     'groupid'         => $groupid,
                        //     'maintable'       => $maintable,
                        //     'maintbl_status'  => $maintbl_status,
                        //     'maintbl_stage'   => $maintbl_stage
                        // ]);

                        // echo "</pre>";
                        // exit;
                        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $hempid, $statuscol, $tblid, $refid, $hstg, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
                        $color = 'Red';
                        // exit($data);
                  } else {
                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $hempid);
                        $color = 'Green';
                  }

                  $output .= '<span style="color:' . $color . '"><b>' . $data . '</b></span>';
                  $output .= '</td>';
                  $output .= getApprover_delay_dynamic_td($approver_delay_array, $maxStage);
                  // View Button
                  $output .= '<td style="vertical-align:middle">';

                  if ($result->payreq_status == 0 || $result->payreq_status == 3) {
                        $output .= '<a href="supplierPayment/suplr_edit.php?id=' . $result->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> ';
                  }

                  $output .= '<a href="supplierPayment/supplier_view.php?id=' . $result->id . '" 
                        class="btn btn-primary btn-xs">
                        <b>View</b>
                        </a>';

                  $output .= '</td></tr>';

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
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mt-1">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right mt-1">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
$page_array = [];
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

//======================================================================================
# Module Name: Finance Module
# Page Name: ALL paymnet request. By Sreedhar Panigrahi
# About Page: This page is used for All payment request php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Linked Page(s): mngpayrequest.php
# Database Tables: 
//======================================================================================
