<?php
   require_once('../../config.php');
?>
<?php
   function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
   {
      $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
      while ($fetchs = mysqli_fetch_object($sqlqry)) 
      {
         $returnfld = $fetchs->$scrchfld;
      }
      return $returnfld;
   }
   function getdateformat($con)
{ // get currency form dynamic table

    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

    $getdate = mysqli_fetch_assoc($getdateformatdetails);

    return $getdate['value'];
}
if (session_id() == "") {
	session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'manual_pending.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Organization Name", "Request Number", "Request To/For", "Request BY", "Request Date", "Request Amount", "Project Name", "Sub Project Name");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
//$cust_type = $_POST['cust_type'];
$requestfor = $_POST['requestfor'];
$_SESSION['pgNum'] = $page;
//$_SESSION['cust_type'] = $cust_type;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "Manualpendinglist") {

	if ($total_data > 0) {
		$i = 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $organ_name = !empty($fetch->organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id): 'Not Available'; 
              $req_by = !empty($fetch->payreq_by_id) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->payreq_by_id): 'Not Available';
              $dt = $fetch->payreq_dt;
              $datefomat = getdateformat($con); //D-M-Y
              $req_dts = date($datefomat, strtotime($dt));
              $projectname = !empty($fetch->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->project_id): 'Not Available';
              $subprojectname = !empty($fetch->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sub_prj): 'Not Available';
              switch ($requestfor) {
                  case 'Supplier':
                      $tablename = "prj_supplier";
                      $columnname = "supplier_name";
                      $request_num = $fetch->pr_num;
                      $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/supplierPayment/supplier_view.php?id=' . 
                      htmlspecialchars($fetch->pay_request_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                      <i class="fa-solid fa-eye"></i> View </a>';
                      $splrqr = mysqli_query($con, "SELECT z.pname FROM `fin_payment_request_supplier` x, `prj_project` z WHERE x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                      $fthsplr = mysqli_fetch_object($splrqr);
                      $projectname = $fthsplr->pname;
                      break;
                  case 'Vendor':
                      $tablename = "prj_vendor";
                      $columnname = "vendor_name";
                      $request_num = $fetch->pr_num;
                      if ($result->organisation_id == '0') {
                         $po_num = $fthsplr->po_num;
                         $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                      } else {
                         $organisation_id = $result->organisation_id;
                      }
                      $vnqr = mysqli_query($con, "SELECT a.pname FROM `fin_payment_request_vendor` x, `prj_project` a WHERE x.`prjnm`=a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                      $fthvndrs = mysqli_fetch_object($vnqr);
                      $projectname = $fthvndrs->pname;
                      $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/vwpayrequest.php?id=' . 
                      htmlspecialchars($fetch->pay_request_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                      <i class="fa-solid fa-eye"></i> View </a>';
                      break;
                  case 'Transporter':
                      $tablename = "prj_transport";
                      $columnname = "transport_name";
                      $request_num = $fetch->pr_num;
                      $tnsprtqr = mysqli_query($con, "SELECT p.pname FROM fin_payment_request_transporter z LEFT JOIN prj_project p ON p.id = z.prjid where z.payreq_id = '" . $fetch->pay_request_id . "'");
                      $fthtrns = mysqli_fetch_object($tnsprtqr);
                      $projectname = $fthtrns->pname;
                      $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/vwpayrequest.php?id=' . 
                      htmlspecialchars($fetch->pay_request_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                      <i class="fa-solid fa-eye"></i> View </a>';
                      break;
                  case 'Rent':
                      $tablename = "fin_payment_request_rent_details";
                      $columnname = "client";
                      if ($fetch->is_multiple_prnum == 0){
                          $pr_num = $fetch->pr_num;
                      }else{
                            $prnums = explode('#', $fetch->pr_num);
                            $pr_num =  $prnums[0] . ' - ' . end($prnums);
                      }
                      $request_num = $fetch->rnt_rqst_num.'('.$pr_num.')';
                      $returnfl = array();
                      $sqlqry = mysqli_query($con, "SELECT c.companynm FROM fin_payment_request_rent_details r 
                      INNER JOIN prj_creditor c ON r.client = c.id
                      WHERE r.payreq_id='$fetch->pay_request_id' AND r.id = '$fetch->rnt_id'") or die(mysqli_error($con));
                      while ($fetchs = mysqli_fetch_object($sqlqry)) {
                            $returnfl[] = $fetchs->companynm;
                      }
                      $clientList = implode(', ', $returnfl);
                      $rent_party_name = $clientList;
                      $rentprtqr = mysqli_query($con, "SELECT z.pname FROM `fin_payment_request_rent_details` x, `prj_project` z WHERE  x.`p_id`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                      $fthtrns = mysqli_fetch_object($rentprtqr);
                      $projectname = $fthtrns->pname;
                      $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/vwpayrequest.php?id=' . 
                      htmlspecialchars($fetch->pay_request_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                      <i class="fa-solid fa-eye"></i> View </a>';
                      break;
                  case 'Operator':
                      $tablename = "prj_optr_master";
                      $columnname = "operatorname";
                      if ($fetch->is_multiple_prnum == 0){
                          $pr_num = $fetch->pr_num;
                      }else{
                            $prnums = explode('#', $fetch->pr_num);
                            $pr_num =  $prnums[0] . ' - ' . end($prnums);
                      }
                      $request_num = $fetch->rqstno.'('.$pr_num.')';
                      $oprfl = array();
                      $sqlqryop = mysqli_query($con, "SELECT c.operatorname FROM prj_optr_payrqst o 
                        INNER JOIN prj_optr_master c ON o.operatorid = c.operatorid
                        WHERE o.pay_request_id = '$fetch->pay_request_id' AND o.id='$fetch->op_id'") or die(mysqli_error($con));
                      while ($fetchop = mysqli_fetch_object($sqlqryop)) {
                            $oprfl[] = $fetchop->operatorname;
                      }
                      $opList = implode(', ', $oprfl);
                      $opr_party_name = $opList;
                      $oprprtqr = mysqli_query($con, "SELECT z.pname FROM `prj_optr_payrqst` x LEFT JOIN `prj_project` z ON x.`projectid`= z.`id` WHERE x.`pay_request_id`='$fetch->pay_request_id'");
                      $fthopr = mysqli_fetch_object($oprprtqr);
                      $projectname = $fthopr->pname;
                      $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/operator_payment/viewoptrpayrequest.php?id=' . 
                      htmlspecialchars($fetch->pay_request_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                      <i class="fa-solid fa-eye"></i> View </a>';
                      break;
                  case 'Others':
                      $tablename = "prj_creditor";
                      $columnname = "";
                      $request_num = $fetch->pr_num;
                      $othrqr = mysqli_query($con, "SELECT x.prtclr,x.othrhead,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                      $fthothr = mysqli_fetch_object($othrqr);
                      if ($fthothr->prtclr != 0) {
                            $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                            $res = mysqli_fetch_object($sql);
                            $lnkwith = $res->lnkwith;
                            $col_nm = $res->col_nm;
                            $prclrid = $fthothr->prtclr;
                            $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                            $fthprtclr = mysqli_fetch_object($gtprtclr);
                            $ot_party_name = $fthprtclr->$col_nm;
                      }
                      else{
                         $ot_party_name = "Not available";
                      }
                      $projectname = !empty($fetch->p_id) ? getDtls($con,'pname', 'prj_project', 'id', $fetch->p_id) : 'Not Available';
                      $subprojectname = !empty($fetch->sp_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sp_id): 'Not Available';
                      $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/finance/payment/vwpayrequest.php?id=' . 
                      htmlspecialchars($fetch->pay_request_id) . '" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                      <i class="fa-solid fa-eye"></i> View </a>';
                      break;
                    case 'Expense':
                        $tablename = "mstr_emp";
                        $columnname = "fullname";
                        $projectname = !empty($fetch->project_id) ? getDtls($con,'pname', 'prj_project', 'id', $fetch->project_id) : 'Not Available';
                        $subprojectname = !empty($fetch->sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sub_project_id): 'Not Available';
                        $request_num = $fetch->req_no;
                        $btn = '<a href="' . htmlspecialchars(SITE_URL) . '/basic/expense/panel/payment_reqst_by_me/viewpayreq.php?id=' . 
                        htmlspecialchars($fetch->exp_id).'" target="_blank" style="text-decoration:none" class="btn btn-success btn-xs mb-1 mr-1">
                        <i class="fa-solid fa-eye"></i> View </a>';
                        break;
                  default:
                      $tablename = "";
                      $columnname = "";
                      $btn = "";
              }
              if($requestfor == "Others"){
                $partyname = $ot_party_name;
              }else if($requestfor == "Rent"){
                $partyname = $rent_party_name;
              }else if($requestfor == "Operator"){
                $partyname = $opr_party_name;
              }
              else{
                $partyname = (!empty($fetch->party_name) && !empty($tablename) && !empty($columnname)) ? getDtls($con, $columnname, $tablename, 'id', $fetch->party_name) : 'Not Available';
              }

              $data = array($i, $organ_name, $request_num, $partyname, $req_by, $req_dts, $fetch->payreq_amt, $projectname, $subprojectname);
			  fputcsv($file, $data);
			  $i++;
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
