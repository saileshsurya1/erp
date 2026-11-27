<?php 
    ob_start();
    $filename = "payment_approval_List.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    require_once('../../auth.php');
    require_once('../../config.php'); 
    

    error_reporting(E_ALL);
    $output = fopen('php://output', 'w');
    $lineData = ["Sl. No.", "Organization Name", "Request Number", "Request To/For", "Request BY", "Request Date", "Request Amount", "Beneficiary Name", "Beneficiary Account", "Debit Account", "Customer Refnum", "Transaction Date", "IBLRefNo", "Status Code", "Status Description", "Payment Mode", "Payment By"];
    fputcsv($output, $lineData);
    
    function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn){
		$sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
		while ($fetchs = mysqli_fetch_object($sqlqry)){
			$returnfld = $fetchs->$scrchfld;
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
    function getdateformat($con){ // get currency form dynamic table

		$getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

		$getdate = mysqli_fetch_assoc($getdateformatdetails);

		return $getdate['value'];
	}
	
	$sessionid = $_SESSION['ERP_SESS_ID'];
	
	$query = $_REQUEST['query'];
	//echo $query;exit;
    $requestfor = $_REQUEST['requestfor'];
    $statement = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($statement);
    //$bnkacc = $_POST['bankaccid'];
    if ($total_data > 0) {
        
        $i = 1;
        while ($fetch = mysqli_fetch_object($statement)) {
			$organ_name = !empty($fetch->organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id): 'Not Available'; 
			$req_by = !empty($fetch->request_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->request_by): 'Not Available';
			if($req_for != 'hr'){
			$req_dts = date(getdateformat($con), strtotime($fetch->request_date));
			$tran_dts = date(getdateformat($con), strtotime($fetch->transaction_date));
			}else{
				$req_dts = 'Not Available';
				$tran_dts = 'Not Available';
			}
			$payment_by = !empty($fetch->payment_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->payment_by): 'Not Available';
			$IBLRefNo = $fetch->IBLRefNo;
			$customer_id =$fetch->customer_id;
				//  request to/for
			$req_for = strtolower($fetch->request_for);
			
			$requ_num = $fetch->request_num;
			// echo $requ_num;
			//    die();
			if($req_for == 'supplier')
			{
				$condtn = "pay_request_id = $requ_num AND request_for = 'Supplier'";
				$fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
				
				$req_for_data = getDtls($con, 'supplier_name', 'prj_supplier', 'id', $fin_all_p);
				$emergency = getDtls($con, 'emergency_pay', 'fin_all_pay_request', 'pay_request_id ', $requ_num);
			}
			else if($req_for == 'transporter')
			{
				$condtn = "pay_request_id = $requ_num AND request_for = 'Transporter'";
				$fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);                  
				$req_for_data = getDtls($con, 'transport_name', 'prj_transport', 'id', $fin_all_p);
				$emergency = getDtls($con, 'emergency_pay', 'fin_all_pay_request', 'pay_request_id ', $requ_num);
			}
			else if($req_for == 'vendor')
			{
				$condtn = "pay_request_id = $requ_num AND request_for = 'Vendor'";
				$fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
				$req_for_data = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $fin_all_p);
				$emergency = getDtls($con, 'emergency_pay', 'fin_all_pay_request', 'pay_request_id ', $requ_num);
			}
			else if($req_for == 'operator')
			{
				$opr_qry = mysqli_query($con, "SELECT p.operatorid FROM fin_all_pay_request f LEFT JOIN prj_optr_payrqst p ON f.pay_request_id = p.pay_request_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Operator'");
				$opr_result = mysqli_fetch_object($opr_qry);
				$req_for_data = getDtls($con, 'operatorname', 'prj_optr_master', 'operatorid', $opr_result->operatorid);
				$emergency = getDtls($con, 'emergency_pay', 'fin_all_pay_request', 'pay_request_id ', $requ_num);
			}
			else if($req_for == 'expense')
			{
				$fin_all_p = getDtls($con, 'req_for', 'exp_payment_request', 'id', $requ_num);
				$req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);
				$emergency = '0';
			}
			else if($req_for == 'rent')
			{
				$fin_all_p = getDtls($con, 'client', 'fin_payment_request_rent_details', 'id', $requ_num);
				$req_for_data = getDtls($con, 'companynm', 'prj_creditor', 'id', $fin_all_p);
				$emergency = '0';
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
				$emergency = getDtls($con, 'emergency_pay', 'fin_all_pay_request', 'pay_request_id ', $requ_num);
			}
			else{
				$req_for_data = '';
				$emergency = '0';
			}

			
			$lineData = [
                $i,
                $organ_name,
                $fetch->request_number,
                $req_for_data,
                $req_by,
                $req_dts,
                $fetch->request_amount,
                $fetch->bene_ficiary_name,
                $fetch->bene_ficiary_account_number,
                $fetch->debit_account,
                $fetch->customer_refnum,
                $tran_dts,
                $IBLRefNo,
                $fetch->status_code,
                $fetch->status_description,
                $fetch->payment_mode,
                $payment_by
            ];
        
            fputcsv($output, $lineData);
            $i++;

		}
    }
    fclose($output);
    ob_end_flush();
    exit();
?>