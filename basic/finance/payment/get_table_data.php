<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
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
      if ($_POST['page'] = '') {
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

$datefomat = getdateformat($con); //D-M-Y

$query = $_POST['query'];
//echo $gettab = $_POST['gettab'];
//echo $query = $_POST['query'];exit;
$pageName = $_POST['pageName'];
$payreqfor = $_POST['payreqfor'];
$crid = $_POST['crid'];
$h_nme = $_POST['headname'];
$gettab = $_POST['gettab'];
$cr_otheName = $_POST['cr_otheName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
//echo $filter_query;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
$output2 = "";
$output3 = "";
$sql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver` FROM`fin_payment_reqst_aprv` WHERE id='1'");
$fetchqapprv1 = mysqli_fetch_object($sql1);
$fetchqapprv1->first_approver;
$first = explode(",", $fetchqapprv1->first_approver);

$fetchqapprv1->sec_approver;
$second = explode(",", $fetchqapprv1->sec_approver);

$fetchqapprv1->third_approver;
$third = explode(",", $fetchqapprv1->third_approver);

if (in_array($sessionid, $first)) {
      $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($fetchqapprv1->first_approver)");
      $apprvdata = mysqli_fetch_object($apprvchk);
      $apprver = $apprvdata->frstemp;
}
if (in_array($sessionid, $second)) {
      $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($fetchqapprv1->first_approver)");
      $apprvdata = mysqli_fetch_object($apprvchk);
}
if (in_array($sessionid, $third)) {
      $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($fetchqapprv1->third_approver)");
      $apprvdata = mysqli_fetch_object($apprvchk);
      $apprver = $apprvdata->frstemp;
}

if ($payreqfor != '') {
      if ($payreqfor == 'Vendor') {
            $output2 .= '<div class="form-group mb-1"> <select name="cr_name" id="cr_nameVendor" class="form-control select2 " onChange="load_data(\'\', 0)">';
            $output2 .= '<option value="">Creditor Name</option>';

            $fetchdept = mysqli_query($con, "SELECT  y.id, y.vendor_name FROM  prj_vendor y WHERE y.status ='1'");

            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                  $vendor_name = $fetchdeptrs->vendor_name;
                  $party_name = $fetchdeptrs->id;
                  $selected = ($party_name == $crid) ? 'selected' : ''; // Check if this option should be selected

                  $output2 .= '<option value="' . $party_name . '" ' . $selected . '>' . $vendor_name . '</option>';
            }

            $output2 .= '</select> </div><script>$(".select2").select2(); </script>';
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
      } else if ($payreqfor == 'Advance Rent') {
            $output2 .= '<div class="form-group mb-1"> <select name="cr_name" id="cr_nameAdvanceRent" class="form-control select2 " onChange="load_data(\'\', 0)">';
            $output2 .= '<option value="">Creditor Name</option>';

            $fetchdept = mysqli_query($con, "SELECT  y.id, y.companynm FROM  prj_creditor y WHERE y.cred_status ='1' AND y.group_subtype = '73'");

            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                  $companynm = $fetchdeptrs->companynm;
                  $party_name = $fetchdeptrs->id;
                  $selected = ($party_name == $crid) ? 'selected' : ''; // Check if this option should be selected

                  $output2 .= '<option value="' . $party_name . '" ' . $selected . '>' . $companynm . '</option>';
            }

            $output2 .= '</select> </div><script>$(".select2").select2(); </script>';
      }
}
if ($pageName == "all") {
      $url = "finance/payment/mngpayrequest.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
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
                        $url = 'finance/payapproval_supplier.php';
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
                        $url = 'finance/payapproval_vendor.php';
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
                        $url = 'finance/payapproval_transporter.php';
                  } elseif ($requestfor == "GST") {
                        $cre_to = "Not Available";
                        $prjname = "Not Available";
                        $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $result->pay_request_id);
                        $url = 'finance/payapproval_gst.php';
                  } elseif ($requestfor == "Withdraw") {
                        $cre_to = "Not Available";
                        $prjname = "Not Available";
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_withdraw.php';
                  } elseif ($requestfor == "Collection") {
                        $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthcln = mysqli_fetch_object($clnqr);
                        $cre_to = $fthcln->companynm;
                        $prjname = "Not Available";
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_collection.php';
                  } elseif ($requestfor == "Rent") {
                        $cre_to = "Show In View Section";
                        $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthtrns = mysqli_fetch_object($rentprtqr);
                        $prjname = $fthtrns->pname;
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_rent.php';
                  } elseif ($requestfor == "Operator") {
                        $cre_to = "Operator";
                        $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$result->sub_prj'");
                        $fthtrns = mysqli_fetch_object($prjqry);
                        $prjname = $fthtrns->spname;
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_operator.php';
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
                        $prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_others.php';
                  } else if ($requestfor == 'Advance Rent') {
                        $returncre = [];
                        $returnprj = [];

                        $sqlqry = mysqli_query($con, " SELECT y.id, y.companynm, z.pname, q.spname FROM fin_payment_request_Advance_rentdtls x INNER JOIN fin_payment_request_Advance_rent a ON (a.id = x.AdvnceRentPay) INNER JOIN prj_creditor y ON (a.rentVendor = y.id) INNER JOIN prj_project z ON (x.prjId = z.id) INNER JOIN prj_subproject q ON (x.sprjId = q.id) WHERE a.payreqid = '" . $result->pay_request_id . "'");


                        while ($fetch = mysqli_fetch_object($sqlqry)) {
                              $returnprj[] = $fetch->pname; // Always add the project
                              $returnsprj[] = $fetch->spname; // Always add the project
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
                              $cre_to .= ' <span style="color:blue;"><b>View more on View page</b></span>';
                        } else {
                              $cre_to = implode('<b> , </b>', $returncre);
                        }

                        if ($totalProjects > 2) {
                              $prjList = implode('<b> , </b>', array_slice($returnprj, 0, 2));
                              $prjname .= ' <span style="color:blue;"><b>View more on View page</b></a>';
                        } else {
                              $prjname = implode('<b> , </b>', $returnprj);
                        }

                        $organisation_id = $result->organisation_id;
                  }
                  $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name

                  if ($result->is_multiple_prnum == 0) {
                        $pr_num = $result->pr_num;
                  } else {
                        $prnums = explode('#', $result->pr_num);
                        $pr_num =  $prnums[0] . ' - ' . end($prnums);
                  }


                  if ($result->payreqfor == "Others") {
                        $output .= '<tr class="bg-org">';
                  } else {
                        $output .= '<tr class="">';
                  }

                  $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $pr_num . "'");
                  $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $pr_num . "'");
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td >' . $organ_name . '</td>
            <td>' . $result->payreqfor . '</td>
            <td>' . $pr_num . '</td>
            <td>' . date($datefomat, strtotime($result->payreqdt)) . '</td>
            <td>' . $currency . " " . $result->payreq_amt . '</td>
            <td>' . $result->fullname . '</td>
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>
            <td>' . date($datefomat, strtotime($result->finaldt)) . '</td>';

                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $aapsql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver` FROM`fin_payment_reqst_aprv` WHERE id='1'");
                  $appfetchqapprv1 = mysqli_fetch_object($aapsql1);
                  if ($result->bank_payment_sts == "0") {
                        $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->first_approver)");
                        $apprvdata = mysqli_fetch_object($apprvchk);
                        $apprversts = "Pending With " . $apprvdata->frstemp;
                  }
                  if ($result->bank_payment_sts == "2") {
                        $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->sec_approver)");
                        $apprvdata = mysqli_fetch_object($apprvchk);
                        $apprversts = "Pending With " . $apprvdata->frstemp;
                  }
                  if ($result->bank_payment_sts == "3") {
                        $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->third_approver)");
                        $apprvdata = mysqli_fetch_object($apprvchk);
                        $apprversts = "Pending With " . $apprvdata->frstemp;
                  }
                  if ($result->bank_payment_sts == "1") {
                        $apprversts = "approved";
                  }
                  if ($result->bank_payment_sts == "4" || $result->bank_payment_sts == "5" || $result->bank_payment_sts == "6") {
                        $apprversts = "Rechecked";
                  }

                  $aapsql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver` FROM`fin_payment_reqst_aprv` WHERE id='1'");
                  $appfetchqapprv1 = mysqli_fetch_object($aapsql1);
                  if ($result->bank_payment_sts == "0") {
                        $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->first_approver)");
                        $apprvdata = mysqli_fetch_object($apprvchk);
                        $apprversts = "Pending With " . $apprvdata->frstemp;
                  }
                  if ($result->bank_payment_sts == "2") {
                        $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->sec_approver)");
                        $apprvdata = mysqli_fetch_object($apprvchk);
                        $apprversts = "Pending With " . $apprvdata->frstemp;
                  }
                  if ($result->bank_payment_sts == "3") {
                        $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->third_approver)");
                        $apprvdata = mysqli_fetch_object($apprvchk);
                        $apprversts = "Pending With " . $apprvdata->frstemp;
                  }
                  if ($result->bank_payment_sts == "1") {
                        $apprversts = "approved";
                  }
                  if ($result->bank_payment_sts == "4" || $result->bank_payment_sts == "5" || $result->bank_payment_sts == "6") {
                        $apprversts = "Rechecked";
                  }

                  $output .= '<td>' . $apprversts . '</td>';
                  $output .= '<td  style="vertical-align: middle;padding-left:5px;padding-right:0px">';
                  /*if ($result->payreq_status == 0) {
                        $output .= '<a href="addpayrequest.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> ';
                  }*/
                  if (mysqli_num_rows($detaisl) == '0' && mysqli_num_rows($detais2) == '0') {
                        if ($result->payreqfor == 'Operator') {
                              $output .= "<a href='operator_payment/viewoptrpayrequest.php?id=$result->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                        } else if ($result->payreqfor == 'Supplier') {
                              $output .= '<a href="supplierPayment/supplier_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>&nbsp;';
                        } else if ($result->payreqfor == 'Transporter') {
                              $output .= '<a href="' . SITE_URL . '/basic/finance/payment/transporterPayment/transporter_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                        } else if ($result->payreqfor == 'Withdraw') {
                              $output .= '<a href="' . SITE_URL . '/basic/finance/payment/withdrawPayment\withdraw_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                        } else if ($result->payreqfor == 'Vendor') {
                              $output .= '<a href="' . SITE_URL . '/basic/finance/payment/VendorPayreq/VwvendorPayrqst.php?id=' . $result->reqid . '&prv=lst2" style="text-decoration:none;" class="btn btn-primary btn-xs" onclick="storeCurrentPageURL()"><b>View</b></a>';
                        } else if ($result->payreqfor == 'Others') {
                              $output .= '<a href="' . SITE_URL . '/basic/finance/payment/otherPayment/otherpayreq_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                        } else if ($result->payreqfor == 'Advance Rent') {
                              $output .= '<a href="' . SITE_URL . '/basic/finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?prv=lst9&id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                        } else {
                              $output .= '<a href="vwpayrequest.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>&nbsp;';
                        }
                  } else {
                        $output .= '<span>Offine payment done</span>';
                  }
                  $output .= '</td> </tr>';
                  $i++;
            }
      } else {
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }
} else if ($pageName == "expense") {
      //$output .= 'test';
      if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
                  $requestno = $fetch->req_no;
                  $sqlqwerty = mysqli_query($con, "SELECT x.fullname from `mstr_emp` x ,`infra_exp_payment_request` y where x.id=y.req_by and y.req_no='$requestno' and x.status='1'");
                  $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                  $sessionid = $_SESSION['ERP_SESS_ID'];

                  $aapsql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver` FROM`fin_payment_reqst_aprv` WHERE id='1'");
                  $appfetchqapprv1 = mysqli_fetch_object($aapsql1);
                  if ($fetch->bank_payment_sts == "0") {
                        $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->first_approver)");
                        $apprvdata = mysqli_fetch_object($apprvchk);
                        $apprversts = "Pending With " . $apprvdata->frstemp;
                  }
                  if ($fetch->bank_payment_sts == "2") {
                        $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->sec_approver)");
                        $apprvdata = mysqli_fetch_object($apprvchk);
                        $apprversts = "Pending With " . $apprvdata->frstemp;
                  }
                  if ($fetch->bank_payment_sts == "3") {
                        $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($appfetchqapprv1->third_approver)");
                        $apprvdata = mysqli_fetch_object($apprvchk);
                        $apprversts = "Pending With " . $apprvdata->frstemp;
                  }
                  if ($fetch->bank_payment_sts == "1") {
                        $apprversts = "approved";
                  }
                  if ($fetch->bank_payment_sts == "4" || $fetch->bank_payment_sts == "5" || $fetch->bank_payment_sts == "6") {
                        $apprversts = "Rechecked";
                  }


                  $orgQuery = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id` = '$fetch->prj_org_id'");
                  $orgFetch = mysqli_fetch_object($orgQuery);

                  if ($orgFetch->organisation == "Surya Infrastructure Pvt Ltd") {
                        $viewLink = '<a href="../../expense/panel/payment_reqst_by_me/infraviewpayreq.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';
                  } else {
                        $viewLink = '<a href="../../expense/panel/payment_reqst_by_me/viewpayreq.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';
                  }


                  $output .= '<tr>';
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td>' . $fetch->fullname . '</td>';
                  $output .= '<td>' . $fetch->cr_full . '</td>';
                  $output .= '<td>' . $fetch->req_no . '</td>';
                  $output .= '<td>' . date($datefomat, strtotime($fetch->created_on)) . '</td>';
                  $output .= '<td>&#x20B9; ' . $fetch->total_amount . '</td>';

                  $output .= '<td>' . $fetch->pname . '</td>';
                  $output .= '<td>' . $fetch->spname . '</td>';
                  // $output .= '<td>' . $fetch->organisation . '</td>';
                  $output .= '<td>' . date($datefomat, strtotime($fetch->apprvdt)) . '</td>';
                  $output .= '<td>' . $apprversts . ' </td>';
                  $output .= '<td>' . $viewLink . '</td>';
                  $output .= '</tr>';

                  $i++;
            }
      } else {
            $output .= '<tr><td colspan="9"><center>No Records Found</center></td></tr>';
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
