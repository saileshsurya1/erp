<?php
require_once('../../config.php');
   // function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
   // {
   //    $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
   //    while ($fetchs = mysqli_fetch_object($sqlqry)) 
   //    {
   //       $returnfld = $fetchs->$scrchfld;
   //    }
   //    return $returnfld;
   // }

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $returnfld = 'Not Available';

    $sqlqry = mysqli_query(
        $con,
        "SELECT $scrchfld FROM $table WHERE $tblcndtion='$srchcndtn'"
    );

    if ($sqlqry && mysqli_num_rows($sqlqry) > 0) {
        $fetchs = mysqli_fetch_object($sqlqry);

        if (isset($fetchs->$scrchfld) && $fetchs->$scrchfld !== '') {
            $returnfld = $fetchs->$scrchfld;
        }
    }

    return $returnfld;
}
   function getDtlsTwo($con, $scrchfld2, $table2, $condition) {
      $query = mysqli_query($con,"SELECT $scrchfld2 FROM $table2 WHERE $condition") or die(mysqli_error($con));  
      while ($row = mysqli_fetch_object($query)) {
          $returnfld2 = $row->$scrchfld2;
      }
      return $returnfld2;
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
$filename = 'online_payment_excel_download.csv';
$file = fopen($filename, 'w');
// $column_headers = array("Sl.No.", "Organization Name", "Request Number", "Request To/For", "Request BY", "Request Date", "Request Amount", "Beneficiary Name", "Beneficiary Account", "Demant Account", "Customer Refnum", "Transaction Date", "IBLRefNo", "Status Description", "Payment By","Pending Status","Pending Code","Payment Code","Status Code");

$column_headers = array("Sl.No.", "Organization Name", "Debit Account", "Debit Account Name", "Transaction Date", "Customer Refnum", "IBLRefNo/UTR", "Payment Mode", "Payment By", "Request Number", "Request To/For", "Request BY", "Request Amount", "Beneficiary Name", "Beneficiary Account", "API Status", "API Status Code", "Status Code", "Status Description", "Payment Status", "Pending With");


fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
//$cust_type = $_POST['cust_type'];
$requestfor = $_POST['requestfor'];
// $_SESSION['pgNum'] = $page;
//$_SESSION['cust_type'] = $cust_type;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "onlinepaymentList") {

	if ($total_data > 0) {
		$i = 1;

		while ($fetch = mysqli_fetch_object($statement)) {

			$organ_name = !empty($fetch->organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id): 'Not Available'; 
                $req_by = !empty($fetch->request_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->request_by): 'Not Available';
                $dt = $fetch->request_date;
                $datefomat = getdateformat($con); //D-M-Y
                $req_dts = date($datefomat, strtotime($dt));
                $trandt = $fetch->transaction_date;
                $tran_dts = date($datefomat, strtotime($trandt));
                $payment_by = !empty($fetch->payment_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->payment_by): 'Not Available';
                $ref = $fetch->IBLRefNo;
                //  request to/for
               $req_for = strtolower($fetch->request_for);
               $debit_bankname = !empty($fetch->debit_account) ? getDtls($con, 'accnm', 'fin_bankaccount', 'accntnum', $fetch->debit_account): 'Not Available'; 
               $requ_num = $fetch->request_num;
               // echo $requ_num;
               //    die();
               if($req_for == 'supplier')
               {
                  $condtn = "pay_request_id = $requ_num AND request_for = 'Supplier'";
                  $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
                  
                  $req_for_data = getDtls($con, 'supplier_name', 'prj_supplier', 'id', $fin_all_p);
               }
               else if($req_for == 'transporter')
               {
                  $condtn = "pay_request_id = $requ_num AND request_for = 'Transporter'";
                  $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);                  
                  $req_for_data = getDtls($con, 'transport_name', 'prj_transport', 'id', $fin_all_p);
               }
               else if($req_for == 'vendor')
               {
                  $condtn = "pay_request_id = $requ_num AND request_for = 'Vendor'";
                  $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
                  $req_for_data = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $fin_all_p);
               }
               else if($req_for == 'operator')
               {
                  $opr_qry = mysqli_query($con, "SELECT p.operatorid FROM fin_all_pay_request f LEFT JOIN prj_optr_payrqst p ON f.pay_request_id = p.pay_request_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Operator'");
                  $opr_result = mysqli_fetch_object($opr_qry);
                  $req_for_data = getDtls($con, 'operatorname', 'prj_optr_master', 'operatorid', $opr_result->operatorid);
               }
               else if($req_for == 'expense')
               {
                  $fin_all_p = getDtls($con, 'req_for', 'exp_payment_request', 'id', $requ_num);
                  $req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);
               }
               else if($req_for == 'rent')
               {
                  $fin_all_p = getDtls($con, 'client', 'fin_payment_request_rent_details', 'payreq_id', $requ_num);
                  $req_for_data = getDtls($con, 'companynm', 'prj_creditor', 'id', $fin_all_p);
               }
               else if($req_for == 'others')
               {
                   
                $oth_qry = mysqli_query($con, "SELECT p.othrhead,p.prtclr FROM fin_all_pay_request f LEFT JOIN fin_payment_request_others p ON f.pay_request_id = p.payreq_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Others'");
                $oth_result = mysqli_fetch_object($oth_qry);
                $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm`,`lnkwith` FROM `fin_grouping_subtype` WHERE `id`='$oth_result->othrhead' AND `status`='1'");
                $fchhd = mysqli_fetch_object($gethdqr);
                  if($fchhd->lnkwith == 'Indivisual' && $fchhd->lnkwith == '')
                  {
                     $req_for_data = $fchhd->subtypenm;
                  }
                  else
                  {
                    $sql2 = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$oth_result->othrhead'");
                    $result1 = mysqli_fetch_object($sql2);
                    $col_nm = $result1->col_nm;
                    $lnkwith = $result1->lnkwith;
                     $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$oth_result->prtclr'");
                     $fthprtclr = mysqli_fetch_object($gtprtclr);
                     $req_for_data = $fthprtclr->$col_nm;
                  }   
               }
               else if($req_for == 'hr')
               {
                  $fin_all_p = getDtls($con, 'emp_id', 'hr_employee_salary_report', 'id', $requ_num);
                  $req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);
               }
               else{
                  $req_for_data = '';
               }
			
				// $data = array($i, $organ_name, $fetch->request_number, $req_for_data, $req_by, $req_dts, $fetch->request_amount, $fetch->bene_ficiary_name, $fetch->bene_ficiary_account_number, $fetch->debit_account, $fetch->customer_refnum, $tran_dts, $fetch->IBLRefNo, $fetch->status_description, $payment_by,$fetch->pending_status,$fetch->pending_code, $fetch->payment_mode,$fetch->status_code);
            $data = array($i, $organ_name, $fetch->debit_account, $debit_bankname, $tran_dts, $fetch->customer_refnum, $fetch->IBLRefNo, $fetch->payment_mode, $payment_by, $fetch->request_number, $req_for_data, $req_by, $fetch->request_amount, $fetch->bene_ficiary_name, $fetch->bene_ficiary_account_number, $fetch->api_status, $fetch->api_status_code, $fetch->status_code, $fetch->status_description, $fetch->payment_status, $fetch->pending_with);
            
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
