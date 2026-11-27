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
// if ($payreqfor != '') {
//       if ($payreqfor == 'Vendor') {
//             $output2 .= '
//           <div class="form-group mb-1">
//               <select name="cr_name" id="cr_nameVendor" class="form-control select2 " onChange="load_data(\'\', 0)">';
//             $output2 .= '<option value="">Creditor Name</option>';

//             $fetchdept = mysqli_query($con, "SELECT  y.id, y.vendor_name FROM  prj_vendor y WHERE y.status ='1'");

//             while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
//                   $vendor_name = $fetchdeptrs->vendor_name;
//                   $party_name = $fetchdeptrs->id;
//                   $selected = ($party_name == $crid) ? 'selected' : ''; // Check if this option should be selected

//                   $output2 .= '<option value="' . $party_name . '" ' . $selected . '>' . $vendor_name . '</option>';
//             }

//             $output2 .= '
//               </select>
//           </div><script>$(".select2").select2(); </script>';
//       } else if ($payreqfor == 'Supplier') {
//             $output2 .= '
//             <div class="form-group mb-1">
//                 <select name="cr_name" id="cr_nameSupplier" class="form-control select2" onChange="load_data(\'\', 0)">
//                     <option value="">Creditor Name</option>';

//             $fetchdept = mysqli_query($con, "SELECT id, supplier_name FROM `prj_supplier` WHERE `status` = '1' ORDER BY `prj_supplier`.`id` DESC ");

//             while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
//                   $vendor_name = $fetchdeptrs->supplier_name;
//                   $party_name = $fetchdeptrs->id;
//                   $selected = ($party_name == $crid) ? 'selected' : ''; // Check if this option should be selected

//                   $output2 .= '<option value="' . $party_name . '" ' . $selected . '>' . $vendor_name . '</option>';
//             }

//             $output2 .= '
//                 </select>
//             </div><script>$(".select2").select2(); ;</script>';
//       } else if ($payreqfor == 'Transporter') {
//             $output2 .= '
//             <div class="form-group mb-1">
//                 <select name="cr_name" id="cr_nameTransporter" class="form-control select2" onChange="load_data(\'\', 0)">
//                     <option value="">Creditor Name</option>';
//             $fetchdept = mysqli_query($con, "SELECT id,transport_name FROM `prj_transport` WHERE status='1' ORDER BY `prj_transport`.`id` DESC  ");
//             while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
//                   $transport_name = $fetchdeptrs->transport_name;
//                   $party_name = $fetchdeptrs->id;
//                   $selected = ($party_name == $crid) ? 'selected' : ''; // Check if this option should be selected

//                   $output2 .= '<option value="' . $party_name . '" ' . $selected . '>' . $transport_name . '</option>';
//             }
//             $output2 .= '
//                 </select>
//             </div><script>$(".select2").select2(); ;</script>';
//       } else if ($payreqfor == 'Others') {
//             $output2 .= '<div class="form-group mb-1">
//                   <select name="head" id="cr_nameHead" class="form-control select2" onChange="sreecall()">';
//             $output2 .= '<option value="">-- Select Head --</option>';
//             $getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!='' AND `subtypenm` !='GST PAYBLE'");
//             while ($fthhd = mysqli_fetch_object($getheadqr)) {
//                   $selected = ($fthhd->id == $h_nme) ? 'selected' : ''; // Check if this option should be selected
//                   $output2 .= "<option value='" . $fthhd->id . "' $selected>" . $fthhd->subtypenm . "</option>";
//             }
//             $output2 .= '</select>
//                   </div><script>$(".select2").select2();</script>';
//             if ($h_nme !== '') {
//                   $output3 .= '<div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" id="removesection">
//                   <div class="form-group mb-1">
//                   <select name="cr_otheName" id="cr_otheName" class="form-control select2" onChange="load_data(\'\', 0)">';
//                   $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$h_nme'");
//                   $res = mysqli_fetch_object($sql);
//                   $lnkwith = $res->lnkwith;
//                   $col_nm = $res->col_nm;

//                   $output3 .= "<option value=''>--- Pick A Particular Name ---</option>";

//                   if ($col_nm != '') {

//                         if ($h_nme == 1 || $h_nme == 2 || $h_nme == 3 || $h_nme == 10 || $h_nme == 38 || $h_nme == 65 || $h_nme == 66 || $h_nme == 67 || $h_nme == 78) $where = "";
//                         else $where = " WHERE group_subtype = $h_nme";

//                         $qury = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith" . $where);
//                         while ($row = mysqli_fetch_object($qury)) {
//                               $selected3 = ($row->id == $cr_otheName) ? 'selected' : '';
//                               $output3 .= "<option value='" . $row->id . "' $selected3>" . $row->$col_nm . "</option>";
//                         }
//                   } else {
//                         $output3 .= "<option value='0'>NA</option>";
//                   }
//                   $output3 .= '</select></div></div><script>$(".select2").select2();</script>';
//             }
//       }
// }
if ($payreqfor != '') {
   $tables = [
       'Vendor' => ['table' => 'prj_vendor', 'column' => 'vendor_name', 'id' => 'cr_nameVendor'],
       'Supplier' => ['table' => 'prj_supplier', 'column' => 'supplier_name', 'id' => 'cr_nameSupplier'],
       'Transporter' => ['table' => 'prj_transport', 'column' => 'transport_name', 'id' => 'cr_nameTransporter']
   ];

   if (isset($tables[$payreqfor])) {
       $table = $tables[$payreqfor]['table'];
       $column = $tables[$payreqfor]['column'];
       $selectId = $tables[$payreqfor]['id'];
       
       $output2 .= '<div class="form-group mb-1">';
       $output2 .= '<select name="cr_name" id="' . $selectId . '" class="form-control select2" onChange="load_data(\'\', 0)">';
       $output2 .= '<option value="">Creditor Name</option>';

       $query = "SELECT id, $column FROM `$table` WHERE status='1' ORDER BY id DESC";
       $fetchdept = mysqli_query($con, $query);
       
       while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
           $name = $fetchdeptrs->$column;
           $party_id = $fetchdeptrs->id;
           $selected = ($party_id == $crid) ? 'selected' : '';
           
           $output2 .= '<option value="' . $party_id . '" ' . $selected . '>' . $name . '</option>';
       }

       $output2 .= '</select></div>';
       $output2 .= '<script>$(".select2").select2();</script>';
   }
}

if ($pageName == "all") {
      $url = "finance/payment/mngpayrequest.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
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
                  // get creditor name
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
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthsplr->prjctnm);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = "PO Num : ".$fthsplr->po_num."<br>PR Num : ".$result->order_num;
                        if ($result->sub_prj == '0' || $result->sub_prj == "NA"  || $result->sub_prj == "") {
                             $subprjname = 'Not Available';
                        }else{
                            $subprjnm = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = $result->sub_prj");
                            $subprjfetch = mysqli_fetch_object($subprjnm);
                            $subprjname = $subprjfetch->spname ? $subprjfetch->spname : 'Not Available';
                        }
                  } elseif ($requestfor == "Vendor") {
                        $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$result->order_num'");
                        $jobdtls = mysqli_fetch_object($jobreqdtls);
                        $job_type = $jobdtls->joborder_type;
                        if ($job_type == 1 || $job_type == 4 || $job_type == 5 || $job_type == 7) {
                              $bmstable = 'prj_sub_bms';
                        } else {
                              $bmstable = 'prj_sub_bms_rate';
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
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthvndrs->prjnm);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = "JO Num : ".$result->order_num;
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "Transporter") {
                        //$tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        //$fthtrns = mysqli_fetch_object($tnsprtqr);
                        $tnsprtqr = mysqli_query($con, "SELECT x.*,y.*,z.* FROM fin_payment_request x JOIN fin_all_pay_request y ON x.id = y.pay_request_id JOIN fin_payment_request_transporter z ON x.id = z.payreq_id where x.id = '" . $result->pay_request_id . "'");
                        $fthtrns = mysqli_fetch_object($tnsprtqr);
                        $cre_to = getDtls($con, 'transport_name', 'prj_transport', 'id', $fthtrns->trnsprtnm);
                        $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fthtrns->prjid);
                        if ($result->organisation_id == '0') {
                              $po_num = $fthtrns->po_no;
                              $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                              $organisation_id = $result->organisation_id;
                        }
                        $url = 'finance/payapproval_transporter.php';
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->prjid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "GST") {
                        $cre_to = "Goods and Service Tax of India";
                        $prjname = "Not Available";
                        $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $result->pay_request_id);
                        $url = 'finance/payapproval_gst.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "Withdraw") {
                        $cre_to = "Not Available";
                        $prjname = "Not Available";
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_withdraw.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "Collection") {
                        $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthcln = mysqli_fetch_object($clnqr);
                        $cre_to = $fthcln->companynm;
                        $prjname = "Not Available";
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_collection.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "Rent") {
                        $returnfl = array();
                        $sqlqry = mysqli_query($con, "SELECT c.companynm FROM fin_payment_request_rent_details r 
                        INNER JOIN prj_creditor c ON r.client = c.id
                        WHERE r.payreq_id='$result->pay_request_id'") or die(mysqli_error($con));
                        while ($fetchs = mysqli_fetch_object($sqlqry)) {
                              $returnfl[] = $fetchs->companynm;
                        }
                        $clientList = implode(', ', $returnfl);
                        $cre_to = $clientList;
                        $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthtrns = mysqli_fetch_object($rentprtqr);
                        $prjname = $fthtrns->pname;
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_rent.php';
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->p_id);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "Operator") {
                        $cre_to = "Operator";
                        $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$result->sub_prj'");
                        $fthtrns = mysqli_fetch_object($prjqry);
                        $prjname = $fthtrns->spname;
                        $url = 'finance/payapproval_operator.php';
                        $projectid = getDtls($con, 'pid', 'prj_subproject', 'id', $result->sub_prj);
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id',$projectid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if ($result->organisation_id == '0' || $result->organisation_id == '') {
                              $organisation_id = getDtls($con, 'ptype_org', 'prj_project', 'id', $projectid);
                        } else {
                              $organisation_id = $result->organisation_id;
                        }
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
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
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthothr->prjid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  }
                  $organ_name = !empty($organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id): 'Not Available';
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
            if ($stat == '1'){
                $ltdate = mysqli_query($con, "SELECT x.created_on FROM `fin_payreq_aprvl_msg` x  WHERE x.`payreqid` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                        $datet = mysqli_fetch_object($ltdate);
                        $approveTime = $datet->created_on;
	                    $newapproveTime = date('h:i A', strtotime($approveTime));
	                    $newdate = date('Y:m:d', strtotime($approveTime));
                        $lastapprovedate = $newdate." ".$newapproveTime;
            }else{
                $lastapprovedate ='Not Available';
            }
            if ($bankstat == '1' && $stat == '1'){
                $btdate = mysqli_query($con, "SELECT x.created_on FROM `fin_all_payment_finapprv` x  WHERE x.`payreq_id` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                $bdatet = mysqli_fetch_object($btdate);
                $approveTime = $bdatet->created_on;
                $newapproveTime = date('h:i A', strtotime($approveTime));
                $newdate = date('Y:m:d', strtotime($approveTime));
                $blastapprovedate = $newdate." ".$newapproveTime;
            }else if ($bankstat == '1' && $result->payment_status == '2'){
                $blastapprovedate = 'Online payment';
            }else{
                $blastapprovedate ='Not Available';
            }
            $output .= '<td>' . $i . '</td>';
            $output .= '<td >' . $organ_name . '</td>
            <td>' . $result->payreqfor . '</td>
            <td>' . $pr_num . '</td>
            <td>' . $result->payreqdt . '</td>
            <td>' . $currency . " " . $result->payreq_amt . '</td>
            <td>' . $result->fullname . '</td>
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>
            <td>' . $subprjname . '</td>
            <td>' . $bussinessname . '</td>
            <td>' . $ordernumber . '</td><td>' . $lastapprovedate . '</td><td>' . $blastapprovedate . '</td>';
                $output .= '<td class="text-center">';
            //     if ($stat == '0') {
            //           $status = 'Request Raised';
            //           $color = 'color: Orange';
            //     } else {
            //           $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
            //           $color = 'color: blue';
            //     }
            if ($stat == '0' && $bankstat == '0') {
                  $status = 'Request Raised';
                  $color = 'color: Orange';
              }elseif ($stat != '1' && $bankstat == '0') {
                  $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                  $color = 'color: Red';
                  $status = $status;
              }elseif ($stat == '1' && $bankstat == '0') {
                  $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                  $color = 'color: green';
                  $status = $status ."<br><br>". " First Stage Banking approval pending"."</b>";
              } elseif ($stat != '0' && $bankstat != '0') {
                  if ($bankstat == '2') {
                        $status = 'Second Stage Banking Approval Pending';
                  }elseif ($bankstat == '3') {
                        $status = 'Third Stage Banking Approval Pending';
                  }elseif ($bankstat == '1') {
                        $status = 'Banking Approval Approved';
                  } elseif ($stat == '6' && $bankstat == '4') {
                        $status = 'Reject By First Stage Banking Approver';
                  }elseif ($bankstat == '5') {
                        $status = 'Reject By Second Stage Banking Approver';
                  }elseif ($bankstat == '6') {
                        $status = 'Reject By Third Stage Banking Approver';
                  }
                  $color = 'color: blue';
              }
                $output .= '<span style="' . $color . '">' . $status . '</span>';
                $output .= '</td>';

                $output .= '<td >';
                $empid = $result->created_by;
                if ($request == 'Vendor') {
                      $url = 'finance/payapproval_vendor.php';
                } elseif ($request == 'Supplier') {
                      $url = 'finance/payapproval_supplier.php';
                } elseif ($request == 'Transporter') {
                      $url = 'finance/payapproval_transporter.php';
                } elseif ($request == 'Rent') {
                      $url = 'finance/payapproval_rent.php';
                } elseif ($request == 'Others') {
                      $url = 'finance/payapproval_others.php';
                } elseif ($request == 'GST') {
                      $url = 'finance/payapproval_gst.php';
                } elseif ($request == 'Withdraw') {
                      $url = 'finance/payapproval_withdraw.php';
                } elseif ($request == 'Collection') {
                      $url = 'finance/payapproval_collection.php';
                }elseif ($request == 'Operator') {
                        $url = 'finance/payapproval_operator.php';
              	}
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $empid);
                $stage_no = $result->current_aprvl_stage;
                $prjid = $result->project_id ? $result->project_id : '';
                $sprjid = $result->sub_prj ? $result->sub_prj : '';
                $request_amount = $result->payreq_amt ? $result->payreq_amt : '';
                $dtlstable = "fin_payreq_aprvl_msg";// history table name
                $dtlsrefidcol = "payreqid";// history table foreign key
                $getfield_id ="stat_msg_by";// history table approval id store feild
                $dtlsstatuscol = "payreq_status";// history table approval status
                $tblid = "id";// primary key of main table
                $refid = $result->pay_request_id;
                $stageColumnHistory = "reqaprvstg";
                  if ($stat == 0 || $stat == 2) {
                      //$data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                      $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                      $color = 'color:Red';
                  } else {
                        if ($bankstat == '0' && $stat == '1') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                           $bankdatat = 'Banking Approval Pending by Rohit Mallik,Vishwajeet Kumar,Umesh Chandra Rout,Rahul Sharma';
                        }elseif ($bankstat == '2') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                        }elseif ($bankstat == '3') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = 'Banking Approval Pending by Babita Singh';
                        }elseif ($bankstat == '1') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = 'Banking Approval Approved';
                        }elseif ($stat == '6' && $bankstat == '4') {
                              $message = '';
                              $bankdatat = 'Reject By First Stage Banking Approver';
                        }elseif ($stat == '6' && $bankstat == '0') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = '';
                        }elseif ($bankstat == '5') {
                              $message = '';
                              $bankdatat = 'Reject By Samarendra Sangram Singh';
                        }elseif ($bankstat == '6') {
                              $message = '';
                              $bankdatat = 'Reject By Babita Singh';
                        }
                      $data = $message ."<br><br><b>". $bankdatat."</b>";
                      $color = 'color:Green';
                }
                $output .= '<span style="' . $color . '"><b>' . $data .'</b></span>';
                $output .= '</td>';
                
                
                $output .= '<td >';
                // $msgqr1 = mysqli_query($con, "SELECT `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` LIKE '".$result->pr_num."'");
                // ;
                // $getbank = mysqli_fetch_object($msgqr1);
                $msgqr1 = mysqli_query($con, "SELECT COUNT(*) AS total,`pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '".$result->pr_num."'");
                $getbank = mysqli_fetch_object($msgqr1);
                $totalCount = $getbank->total;
                if ($totalCount > 0) {
                    if($getbank->pay_approval_stat == '3'){
                       $status = 'payment Reject (Not Assigned)';
                    }else if($getbank->pay_approval_stat == '2'){
                        $status = 'payment completed (Assigned)';
                    }else{
                        $status = 'payment in process';
                    }
                  //$status = ($getbank->pay_approval_stat == '2') ? 'payment completed (Assigned)' : 'payment in process';
                } else {
                    $status = 'Not At Assigned';
                }
                if($result->payment_status == '2' && $result->payreq_status =='1'){
                    $output .= '<span style="color: Orange;"><b>Online</b></span></br><span style="color:Green;font-weight:800px;"><b>'.$status.' </b></span>';
                }elseif($result->bank_payment_sts  != '0' && $result->payreq_status =='1'){
                    $output .= '<span style="color: Orange;"><b>Offline</b></span></br><span style="color:Blue;font-weight:800px;"><b>'.$status.' </b></span>';
                }else{
                    $output .= '<span style="color: blue;"><b>Not Yet Started </b></span>';
                }
                $output .= '</td>';
                
                  $output .= '<td  style="vertical-align: middle;padding-left:5px;padding-right:0px">';
                  if ($result->payreqfor == 'Operator') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/operator_payment/viewoptrpayrequest.php?id=' . $result->reqid . '&type=listing" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                    } else if ($result->payreqfor == 'Supplier') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/supplierPayment/supplier_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                    } else {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/vwpayrequest.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                    }
                  $output .= '</td>
              
    </tr>';
                  $i++;
            }
      }else{
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }
} else if ($pageName == "apprv") {
      $url = "finance/payment/mngpayrequest.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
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
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthsplr->prjctnm);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = "PO Num : ".$fthsplr->po_num."<br>PR Num : ".$result->order_num;
                  } elseif ($requestfor == "Vendor") {
                        $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$result->order_num'");
                        $jobdtls = mysqli_fetch_object($jobreqdtls);
                        $job_type = $jobdtls->joborder_type;
                        if ($job_type == 1 || $job_type == 4 || $job_type == 5 || $job_type == 7) {
                              $bmstable = 'prj_sub_bms';
                        } else {
                              $bmstable = 'prj_sub_bms_rate';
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
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthvndrs->prjnm);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = "JO Num : ".$result->order_num;
                  } elseif ($requestfor == "Transporter") {
                        //$tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $tnsprtqr = mysqli_query($con, "SELECT x.*,y.*,z.* FROM fin_payment_request x JOIN fin_all_pay_request y ON x.id = y.pay_request_id JOIN fin_payment_request_transporter z ON x.id = z.payreq_id where x.id = '" . $result->pay_request_id . "'");
                        $fthtrns = mysqli_fetch_object($tnsprtqr);
                        $cre_to = getDtls($con, 'transport_name', 'prj_transport', 'id', $fthtrns->trnsprtnm);
                        $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fthtrns->prjid);
                        if ($result->organisation_id == '0') {
                              $po_num = $fthtrns->po_no;
                              $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                              $organisation_id = $result->organisation_id;
                        }
                        $url = 'finance/payapproval_transporter.php';
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->prjid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                  } elseif ($requestfor == "GST") {
                        $cre_to = "Goods and Service Tax of India";
                        $prjname = "Not Available";
                        $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $result->pay_request_id);
                        $url = 'finance/payapproval_gst.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                  } elseif ($requestfor == "Withdraw") {
                        $cre_to = "Not Available";
                        $prjname = "Not Available";
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_withdraw.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                  } elseif ($requestfor == "Collection") {
                        $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthcln = mysqli_fetch_object($clnqr);
                        $cre_to = $fthcln->companynm;
                        $prjname = "Not Available";
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_collection.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                  } elseif ($requestfor == "Rent") {
                        $returnfl = array();
                        $sqlqry = mysqli_query($con, "SELECT c.companynm FROM fin_payment_request_rent_details r 
                        INNER JOIN prj_creditor c ON r.client = c.id
                        WHERE r.payreq_id='$result->pay_request_id'") or die(mysqli_error($con));
                        while ($fetchs = mysqli_fetch_object($sqlqry)) {
                            $returnfl[] = $fetchs->companynm;
                        }
                        $clientList = implode(', ', $returnfl);
                        $cre_to = $clientList;
                        $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthtrns = mysqli_fetch_object($rentprtqr);
                        $prjname = $fthtrns->pname;
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_rent.php';
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->p_id);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                  } elseif ($requestfor == "Operator") {
                        $cre_to = "Operator";
                        $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$result->sub_prj'");
                        $fthtrns = mysqli_fetch_object($prjqry);
                        $prjname = $fthtrns->spname;
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_operator.php';
                        $projectid = getDtls($con, 'pid', 'prj_subproject', 'id', $result->sub_prj);
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id',$projectid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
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
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthothr->prjid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                  }
                  //$organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name
                  $organ_name = !empty($organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id): 'Not Available';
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
                  $subprjname = 'Not Available';
                if ($stat == '1'){
                    $ltdate = mysqli_query($con, "SELECT x.created_on FROM `fin_payreq_aprvl_msg` x  WHERE x.`payreqid` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                            $datet = mysqli_fetch_object($ltdate);
                            $approveTime = $datet->created_on;
    	                    $newapproveTime = date('h:i A', strtotime($approveTime));
    	                    $newdate = date('Y:m:d', strtotime($approveTime));
                            $lastapprovedate = $newdate." ".$newapproveTime;
                }else{
                    $lastapprovedate ='Not Available';
                }
                if ($bankstat == '1' && $stat == '1'){
                    $btdate = mysqli_query($con, "SELECT x.created_on FROM `fin_all_payment_finapprv` x  WHERE x.`payreq_id` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                    $bdatet = mysqli_fetch_object($btdate);
                    $approveTime = $bdatet->created_on;
                    $newapproveTime = date('h:i A', strtotime($approveTime));
                    $newdate = date('Y:m:d', strtotime($approveTime));
                    $blastapprovedate = $newdate." ".$newapproveTime;
                }else if ($bankstat == '1' && $result->payment_status == '2'){
                    $blastapprovedate = 'Online payment';
                }else{
                    $blastapprovedate ='Not Available';
                }
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td >' . $organ_name . '</td>
            <td>' . $result->payreqfor . '</td>
            <td>' . $pr_num . '</td>
            <td>' . $result->payreqdt . '</td>
            <td>' . $currency . " " . $result->payreq_amt . '</td>
            <td>' . $result->fullname . '</td>
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>
            <td>' . $subprjname . '</td>
            <td>' . $bussinessname . '</td>
            <td>' . $ordernumber . '</td><td>' . $lastapprovedate . '</td><td>' . $blastapprovedate . '</td>';
            
                $output .= '<td class="text-center">';
            //     if ($stat == '0') {
            //           $status = 'Request Raised';
            //           $color = 'color: Orange';
            //     } else {
            //           $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
            //           $color = 'color: blue';
            //     }
            if ($stat == '0' && $bankstat == '0') {
                  $status = 'Request Raised';
                  $color = 'color: Orange';
              } elseif ($stat != '0' && $bankstat == '0') {
                  $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                  $color = 'color: blue';
                  $status = $status ."<br><br>". " First Stage Banking approval pending";
              } elseif ($stat != '0' && $bankstat != '0') {
                  if ($bankstat == '2') {
                        $status = 'Banking Approval Pending by Samarendra Sangram Singh ';
                  }elseif ($bankstat == '3') {
                        $status = 'Banking Approval Pending by Babita Singh';
                  }elseif ($bankstat == '1') {
                        $status = 'Banking Approval Approved';
                  } elseif ($stat == '6' && $bankstat == '4') {
                        $status = 'Reject By First Stage Banking Approver';
                  }elseif ($bankstat == '5') {
                        $status = 'Reject By Second Approver';
                  }elseif ($bankstat == '6') {
                        $status = 'Reject By Third Approver';
                  }
                  $color = 'color: blue';
              }
                $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                $output .= '</td>';

                $output .= '<td >';
                $empid = $result->created_by;
                if ($request == 'Vendor') {
                      $url = 'finance/payapproval_vendor.php';
                } elseif ($request == 'Supplier') {
                      $url = 'finance/payapproval_supplier.php';
                } elseif ($request == 'Transporter') {
                      $url = 'finance/payapproval_transporter.php';
                } elseif ($request == 'Rent') {
                      $url = 'finance/payapproval_rent.php';
                } elseif ($request == 'Others') {
                      $url = 'finance/payapproval_others.php';
                } elseif ($request == 'GST') {
                      $url = 'finance/payapproval_gst.php';
                } elseif ($request == 'Withdraw') {
                      $url = 'finance/payapproval_withdraw.php';
                }elseif ($request == 'Collection') {
                      $url = 'finance/payapproval_collection.php';
                }elseif ($request == 'Operator') {
                        $url = 'finance/payapproval_operator.php';
              	}
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $empid);
                $stage_no = $result->current_aprvl_stage;
                $prjid = $result->project_id ? $result->project_id : '';
                $sprjid = $result->sub_prj ? $result->sub_prj : '';
                $request_amount = $result->payreq_amt ? $result->payreq_amt : '';
                $dtlstable = "fin_payreq_aprvl_msg";// history table name
                $dtlsrefidcol = "payreqid";// history table foreign key
                $getfield_id ="stat_msg_by";// history table approval id store feild
                $dtlsstatuscol = "payreq_status";// history table approval status
                $tblid = "id";// primary key of main table
                $refid = $result->pay_request_id;
                $stageColumnHistory = "reqaprvstg";
                if ($stat == 0 || $stat == 2) {
                  //$data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                  $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                  $color = 'color:Red';
              } else {
                    if ($bankstat == '0' && $stat == '1') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                       $bankdatat = 'Banking Approval Pending by Rohit Mallik,Vishwajeet Kumar,Umesh Chandra Rout,Rahul Sharma';
                    }elseif ($bankstat == '2') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                    }elseif ($bankstat == '3') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Pending by Babita Singh';
                    }elseif ($bankstat == '1') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Approved';
                    }elseif ($stat == '6' && $bankstat == '4') {
                          $message = '';
                          $bankdatat = 'Reject By First Stage Banking Approver';
                    }elseif ($stat == '6' && $bankstat == '0') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = '';
                    }elseif ($bankstat == '5') {
                          $message = '';
                          $bankdatat = 'Reject By Samarendra Sangram Singh';
                    }elseif ($bankstat == '6') {
                          $message = '';
                          $bankdatat = 'Reject By Babita Singh';
                    }
                  $data = $message ."<br><br><b>". $bankdatat."</b>";
                  $color = 'color:Green';
            }
                $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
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
                $output .= '</td>';
            
                  $output .= '<td  style="vertical-align: middle;padding-left:5px;padding-right:0px">';

            
                  if ($result->payreqfor == 'Operator') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/operator_payment/viewoptrpayrequest.php?id=' . $result->reqid . '&type=listing" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Supplier') {
                  $output .= '<a href="' . SITE_URL . '/basic/finance/payment/supplierPayment/supplier_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else {
                  $output .= '<a href="' . SITE_URL . '/basic/finance/payment/vwpayrequest.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                  }
                  $output .= '</td>
              
    </tr>';
                  $i++;
            }
      }else{
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }
} else if ($pageName == "reject") {
      $url = "finance/payment/mngpayrequest.php";
      $menuid = getMenuById($con, $url);
      /*if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
                  $stat = $fetch->payreq_status;
                  $bankstat = $result->bank_payment_sts;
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
                        $url = 'finance/payapproval_supplier.php';
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthsplr->prjctnm);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = "PO Num : ".$fthsplr->po_num."<br>PR Num : ".$result->order_num;
                  } elseif ($requestfor == "Vendor") {
                        $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$fetch->order_num'");
                        $jobdtls = mysqli_fetch_object($jobreqdtls);
                        $job_type = $jobdtls->joborder_type;
                        if ($job_type == 1 || $job_type == 4 || $job_type == 5 || $job_type == 7) {
                              $bmstable = 'prj_sub_bms';
                        } else {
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
                        $url = 'finance/payapproval_vendor.php';
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthvndrs->prjnm);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = "JO Num : ".$fetch->order_num;
                  } elseif ($requestfor == "Transporter") {
                        //$tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $tnsprtqr = mysqli_query($con, "SELECT x.*,y.*,z.* FROM fin_payment_request x JOIN fin_all_pay_request y ON x.id = y.pay_request_id JOIN fin_payment_request_transporter z ON x.id = z.payreq_id where x.id = '" . $fetch->pay_request_id . "'");
                        $fthtrns = mysqli_fetch_object($tnsprtqr);
                        $cre_to = getDtls($con, 'transport_name', 'prj_transport', 'id', $fthtrns->trnsprtnm);
                        $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fthtrns->prjid);
                        if ($fetch->organisation_id == '0') {
                              $po_num = $fthtrns->po_no;
                              $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                              $organisation_id = $fetch->organisation_id;
                        }
                        $url = 'finance/payapproval_transporter.php';
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->prjid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                  } elseif ($requestfor == "GST") {
                        $cre_to = "Goods and Service Tax of India";
                        $prjname = "Not Available";
                        $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $fetch->pay_request_id);
                        $url = 'finance/payapproval_gst.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                  } elseif ($requestfor == "Withdraw") {
                        $cre_to = "Not Available";
                        $prjname = "Not Available";
                        $organisation_id = $fetch->organisation_id;
                        $url = 'finance/payapproval_withdraw.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                  } elseif ($requestfor == "Collection") {
                        $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthcln = mysqli_fetch_object($clnqr);
                        $cre_to = $fthcln->companynm;
                        $prjname = "Not Available";
                        $organisation_id = $fetch->organisation_id;
                        $url = 'finance/payapproval_collection.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                  } elseif ($requestfor == "Rent") {
                        $returnfl = array();
                        $sqlqry = mysqli_query($con, "SELECT c.companynm FROM fin_payment_request_rent_details r 
                        INNER JOIN prj_creditor c ON r.client = c.id
                        WHERE r.payreq_id='$fetch->pay_request_id'") or die(mysqli_error($con));
                        while ($fetchs = mysqli_fetch_object($sqlqry)) {
                              $returnfl[] = $fetchs->companynm;
                        }
                        $clientList = implode(', ', $returnfl);
                        $cre_to = $clientList;
                        $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                        $fthtrns = mysqli_fetch_object($rentprtqr);
                        $prjname = $fthtrns->pname;
                        $organisation_id = $fetch->organisation_id;
                        $url = 'finance/payapproval_rent.php';
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->p_id);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                  } elseif ($requestfor == "Operator") {
                        $cre_to = "Operator";
                        $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                        $fthtrns = mysqli_fetch_object($prjqry);
                        $prjname = $fthtrns->spname;
                        $organisation_id = $fetch->organisation_id;
                        $url = 'finance/payapproval_operator.php';
                        $projectid = getDtls($con, 'pid', 'prj_subproject', 'id', $result->sub_prj);
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id',$projectid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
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
                        $prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
                        $organisation_id = $fetch->organisation_id;
                        $url = 'finance/payapproval_others.php';
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthothr->prjid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                  }
                  //$organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name
                  $organ_name = !empty($organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id): 'Not Available';
                  if ($fetch->is_multiple_prnum == 0) {
                        $pr_num = $fetch->pr_num;
                  } else {
                        $prnums = explode('#', $fetch->pr_num);
                        $pr_num =  $prnums[0] . ' - ' . end($prnums);
                  }

                  if ($fetch->payreqfor == "Others") {
                        $output .= '<tr class="bg-org">';
                  } else {
                        $output .= '<tr class="">';
                  }
                  $subprjname = 'Not Available';
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td >' . $organ_name . '</td>
            <td>' . $fetch->payreqfor . '</td>
            <td>' . $pr_num . '</td>
            <td>' . $fetch->payreqdt . '</td>
            <td>' . $currency . " " . $fetch->payreq_amt . '</td>
            <td>' . $fetch->fullname . '</td>
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>
            <td>' . $subprjname . '</td>
            <td>' . $bussinessname . '</td>
            <td>' . $ordernumber . '</td>';
                  $output .= '<td>';
                  if ($stat == '0' && $bankstat == '0') {
                        $status = 'Request Raised';
                        $color = 'color: Orange';
                    } elseif ($stat != '0' && $bankstat == '0') {
                        $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                        $color = 'color: blue';
                        $status = $status ."<br><br>". " First Stage Banking approval pending";
                    } elseif ($stat != '0' && $bankstat != '0') {
                        if ($bankstat == '2') {
                              $status = 'Banking Approval Pending by Samarendra Sangram Singh ';
                        }elseif ($bankstat == '3') {
                              $status = 'Banking Approval Pending by Babita Singh';
                        }elseif ($bankstat == '1') {
                              $status = 'Banking Approval Approved';
                        } elseif ($stat == '6' && $bankstat == '4') {
                              $status = 'Reject By First Stage Banking Approver';
                        }elseif ($bankstat == '5') {
                              $status = 'Reject By Second Approver';
                        }elseif ($bankstat == '6') {
                              $status = 'Reject By Third Approver';
                        }
                        $color = 'color: blue';
                    }

                  $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                  $output .= '</td>';

                  $output .= '<td>';

                  $empid = $fetch->created_by;
                  if ($request == 'Vendor') {
                        $url = 'finance/payapproval_vendor.php';
                  } elseif ($request == 'Supplier') {
                        $url = 'finance/payapproval_supplier.php';
                  } elseif ($request == 'Transporter') {
                        $url = 'finance/payapproval_transporter.php';
                  } elseif ($request == 'Rent') {
                        $url = 'finance/payapproval_rent.php';
                  } elseif ($request == 'Others') {
                        $url = 'finance/payapproval_others.php';
                  } elseif ($request == 'GST') {
                        $url = 'finance/payapproval_gst.php';
                  } elseif ($request == 'Withdraw') {
                        $url = 'finance/payapproval_withdraw.php';
                  } elseif ($request == 'Collection') {
                        $url = 'finance/payapproval_collection.php';
                  } elseif ($request == 'Operator') {
                        $url = 'finance/payapproval_operator.php';
                  }

                  $menuid = getMenuById($con, $url);
                  $deptid = getdeptid($con, $empid);
                  $stage_no = $fetch->current_aprvl_stage;
                  $prjid = $fetch->project_id ? $fetch->project_id : '';
                  $sprjid = $fetch->sub_prj ? $fetch->sub_prj : '';
                  $request_amount = $fetch->payreq_amt ? $fetch->payreq_amt : '';
                  $dtlstable = "fin_payreq_aprvl_msg";// history table name
                  $dtlsrefidcol = "payreqid";// history table foreign key
                  $getfield_id ="stat_msg_by";// history table approval id store feild
                  $dtlsstatuscol = "payreq_status";// history table approval status
                  $tblid = "id";// primary key of main table
                  $refid = $fetch->pay_request_id;
                  $stageColumnHistory = "reqaprvstg";
                  if ($stat == 0 || $stat == 2) {
                        //$data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                        $color = 'color:Red';
                    } else {
                          if ($bankstat == '0' && $stat == '1') {
                                $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                             $bankdatat = 'Banking Approval Pending by Rohit Mallik,Vishwajeet Kumar,Umesh Chandra Rout,Rahul Sharma';
                          }elseif ($bankstat == '2') {
                                $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                                $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                          }elseif ($bankstat == '3') {
                                $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                                $bankdatat = 'Banking Approval Pending by Babita Singh';
                          }elseif ($bankstat == '1') {
                                $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                                $bankdatat = 'Banking Approval Approved';
                          }elseif ($stat == '6' && $bankstat == '4') {
                                $message = '';
                                $bankdatat = 'Reject By First Stage Banking Approver';
                          }elseif ($stat == '6' && $bankstat == '0') {
                                $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                                $bankdatat = '';
                          }elseif ($bankstat == '5') {
                                $message = '';
                                $bankdatat = 'Reject By Samarendra Sangram Singh';
                          }elseif ($bankstat == '6') {
                                $message = '';
                                $bankdatat = 'Reject By Babita Singh';
                          }
                        $data = $message ."<br><br><b>". $bankdatat."</b>";
                        $color = 'color:Green';
                  }

                  $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
                  $output .= '</td>';
                  $output .= '<td>';
                        if ($stat == '0') {
                              $status = 'Request Raised';
                              $color = 'color:Orange';
                        } else {
                              $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                              $color = 'color:blue';
                        }

                        $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                  $output .= '</td>';
                  $output .= '<td nowrap style="vertical-align: middle;">';

                  if ($result->payreqfor == 'Operator') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/operator_payment/viewoptrpayrequest.php?id=' . $result->reqid . '&type=listing" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Supplier') {
                  $output .= '<a href="' . SITE_URL . '/basic/finance/payment/supplierPayment/supplier_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else {
                  $output .= '<a href="' . SITE_URL . '/basic/finance/payment/vwpayrequest.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                  }

                  $output .= '</td>
            
              
    </tr>';
                  $i++;
            }
      } else{
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }*/
      if ($total_data > 0) {
            $i = $start + 1;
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
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthsplr->prjctnm);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = "PO Num : ".$fthsplr->po_num."<br>PR Num : ".$result->order_num;
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "Vendor") {
                        $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$result->order_num'");
                        $jobdtls = mysqli_fetch_object($jobreqdtls);
                        $job_type = $jobdtls->joborder_type;
                        if ($job_type == 1 || $job_type == 4 || $job_type == 5 || $job_type == 7) {
                              $bmstable = 'prj_sub_bms';
                        } else {
                              $bmstable = 'prj_sub_bms_rate';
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
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthvndrs->prjnm);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = "JO Num : ".$result->order_num;
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "Transporter") {
                        //$tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $tnsprtqr = mysqli_query($con, "SELECT x.*,y.*,z.* FROM fin_payment_request x JOIN fin_all_pay_request y ON x.id = y.pay_request_id JOIN fin_payment_request_transporter z ON x.id = z.payreq_id where x.id = '" . $result->pay_request_id . "'");
                        $fthtrns = mysqli_fetch_object($tnsprtqr);
                        $cre_to = getDtls($con, 'transport_name', 'prj_transport', 'id', $fthtrns->trnsprtnm);
                        $prjname = getDtls($con, 'pname', 'prj_project', 'id', $fthtrns->prjid);
                        if ($result->organisation_id == '0') {
                              $po_num = $fthtrns->po_no;
                              $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                        } else {
                              $organisation_id = $result->organisation_id;
                        }
                        $url = 'finance/payapproval_transporter.php';
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->prjid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "GST") {
                        $cre_to = "Goods and Service Tax of India";
                        $prjname = "Not Available";
                        $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $result->pay_request_id);
                        $url = 'finance/payapproval_gst.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "Withdraw") {
                        $cre_to = "Not Available";
                        $prjname = "Not Available";
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_withdraw.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "Collection") {
                        $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthcln = mysqli_fetch_object($clnqr);
                        $cre_to = $fthcln->companynm;
                        $prjname = "Not Available";
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_collection.php';
                        $bussinessname = "Not Available";
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "Rent") {
                        $returnfl = array();
                        $sqlqry = mysqli_query($con, "SELECT c.companynm FROM fin_payment_request_rent_details r 
                        INNER JOIN prj_creditor c ON r.client = c.id
                        WHERE r.payreq_id='$result->pay_request_id'") or die(mysqli_error($con));
                        while ($fetchs = mysqli_fetch_object($sqlqry)) {
                            $returnfl[] = $fetchs->companynm;
                        }
                        $clientList = implode(', ', $returnfl);
                        $cre_to = $clientList;
                        $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$result->pay_request_id'");
                        $fthtrns = mysqli_fetch_object($rentprtqr);
                        $prjname = $fthtrns->pname;
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_rent.php';
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->p_id);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  } elseif ($requestfor == "Operator") {
                        $cre_to = "Operator";
                        $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$result->sub_prj'");
                        $fthtrns = mysqli_fetch_object($prjqry);
                        $prjname = $fthtrns->spname;
                        $organisation_id = $result->organisation_id;
                        $url = 'finance/payapproval_operator.php';
                        $projectid = getDtls($con, 'pid', 'prj_subproject', 'id', $result->sub_prj);
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id',$projectid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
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
                        $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthothr->prjid);
                        $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                        if($bussinesdet !=''){
                           $bussinessname = $bussinesdet;   
                        }else{
                              $bussinessname = 'Not Available';
                        }
                        $ordernumber = 'Not Available';
                        $subprjname = 'Not Available';
                  }
                  //$organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name
                  $organ_name = !empty($organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id): 'Not Available';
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
                  
                if ($stat == '1'){
                    $ltdate = mysqli_query($con, "SELECT x.created_on FROM `fin_payreq_aprvl_msg` x  WHERE x.`payreqid` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                            $datet = mysqli_fetch_object($ltdate);
                            $approveTime = $datet->created_on;
    	                    $newapproveTime = date('h:i A', strtotime($approveTime));
    	                    $newdate = date('Y:m:d', strtotime($approveTime));
                            $lastapprovedate = $newdate." ".$newapproveTime;
                }else{
                    $lastapprovedate ='Not Available';
                }
                if ($bankstat == '1' && $stat == '1'){
                    $btdate = mysqli_query($con, "SELECT x.created_on FROM `fin_all_payment_finapprv` x  WHERE x.`payreq_id` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                    $bdatet = mysqli_fetch_object($btdate);
                    $approveTime = $bdatet->created_on;
                    $newapproveTime = date('h:i A', strtotime($approveTime));
                    $newdate = date('Y:m:d', strtotime($approveTime));
                    $blastapprovedate = $newdate." ".$newapproveTime;
                }else if ($bankstat == '1' && $result->payment_status == '2'){
                    $blastapprovedate = 'Online payment';
                }else{
                    $blastapprovedate ='Not Available';
                }
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td >' . $organ_name . '</td>
            <td>' . $result->payreqfor . '</td>
            <td>' . $pr_num . '</td>
            <td>' . $result->payreqdt . '</td>
            <td>' . $currency . " " . $result->payreq_amt . '</td>
            <td>' . $result->fullname . '</td>
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>
            <td>' . $subprjname . '</td>
            <td>' . $bussinessname . '</td>
            <td>' . $ordernumber . '</td><td>' . $lastapprovedate . '</td><td>' . $blastapprovedate . '</td>';
            
                $output .= '<td class="text-center">';
            //     if ($stat == '0') {
            //           $status = 'Request Raised';
            //           $color = 'color: Orange';
            //     } else {
            //           $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
            //           $color = 'color: blue';
            //     }
            if ($stat == '0' && $bankstat == '0') {
                  $status = 'Request Raised';
                  $color = 'color: Orange';
              } elseif ($stat != '0' && $bankstat == '0') {
                  $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                  $color = 'color: blue';
                  $status = $status ."<br><br>". " First Stage Banking approval pending";
              } elseif ($stat != '0' && $bankstat != '0') {
                  if ($bankstat == '2') {
                        $status = 'Banking Approval Pending by Samarendra Sangram Singh ';
                  }elseif ($bankstat == '3') {
                        $status = 'Banking Approval Pending by Babita Singh';
                  }elseif ($bankstat == '1') {
                        $status = 'Banking Approval Approved';
                  } elseif ($stat == '6' && $bankstat == '4') {
                        $status = 'Reject By First Stage Banking Approver';
                  }elseif ($bankstat == '5') {
                        $status = 'Reject By Second Approver';
                  }elseif ($bankstat == '6') {
                        $status = 'Reject By Third Approver';
                  }
                  $color = 'color: blue';
              }
                $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                $output .= '</td>';

                $output .= '<td >';
                $empid = $result->created_by;
                if ($request == 'Vendor') {
                      $url = 'finance/payapproval_vendor.php';
                } elseif ($request == 'Supplier') {
                      $url = 'finance/payapproval_supplier.php';
                } elseif ($request == 'Transporter') {
                      $url = 'finance/payapproval_transporter.php';
                } elseif ($request == 'Rent') {
                      $url = 'finance/payapproval_rent.php';
                } elseif ($request == 'Others') {
                      $url = 'finance/payapproval_others.php';
                } elseif ($request == 'GST') {
                      $url = 'finance/payapproval_gst.php';
                } elseif ($request == 'Withdraw') {
                      $url = 'finance/payapproval_withdraw.php';
                }elseif ($request == 'Collection') {
                      $url = 'finance/payapproval_collection.php';
                }elseif ($request == 'Operator') {
                        $url = 'finance/payapproval_operator.php';
              	}
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $empid);
                $stage_no = $result->current_aprvl_stage;
                $prjid = $result->project_id ? $result->project_id : '';
                $sprjid = $result->sub_prj ? $result->sub_prj : '';
                $request_amount = $result->payreq_amt ? $result->payreq_amt : '';
                $dtlstable = "fin_payreq_aprvl_msg";// history table name
                $dtlsrefidcol = "payreqid";// history table foreign key
                $getfield_id ="stat_msg_by";// history table approval id store feild
                $dtlsstatuscol = "payreq_status";// history table approval status
                $tblid = "id";// primary key of main table
                $refid = $result->pay_request_id;
                $stageColumnHistory = "reqaprvstg";
                if ($stat == 0 || $stat == 2) {
                  //$data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                  $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                  $color = 'color:Red';
              } else {
                    if ($bankstat == '0' && $stat == '1') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                       $bankdatat = 'Banking Approval Pending by Rohit Mallik,Vishwajeet Kumar,Umesh Chandra Rout,Rahul Sharma';
                    }elseif ($bankstat == '2') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                    }elseif ($bankstat == '3') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Pending by Babita Singh';
                    }elseif ($bankstat == '1') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Approved';
                    }elseif ($stat == '6' && $bankstat == '4') {
                          $message = '';
                          $bankdatat = 'Reject By First Stage Banking Approver';
                    }elseif ($stat == '6' && $bankstat == '0') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = '';
                    }elseif ($bankstat == '5') {
                          $message = '';
                          $bankdatat = 'Reject By Samarendra Sangram Singh';
                    }elseif ($bankstat == '6') {
                          $message = '';
                          $bankdatat = 'Reject By Babita Singh';
                    }
                  $data = $message ."<br><br><b>". $bankdatat."</b>";
                  $color = 'color:Green';
            }
                $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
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
                $output .= '</td>';
            
                  $output .= '<td  style="vertical-align: middle;padding-left:5px;padding-right:0px">';

            
                  if ($result->payreqfor == 'Operator') {
                        $output .= '<a href="' . SITE_URL . '/basic/finance/payment/operator_payment/viewoptrpayrequest.php?id=' . $result->reqid . '&type=listing" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else if ($result->payreqfor == 'Supplier') {
                  $output .= '<a href="' . SITE_URL . '/basic/finance/payment/supplierPayment/supplier_view.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"> View </a>';
                  } else {
                  $output .= '<a href="' . SITE_URL . '/basic/finance/payment/vwpayrequest.php?id=' . $result->reqid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                  }
                  $output .= '</td>
              
    </tr>';
                  $i++;
            }
      }else{
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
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
