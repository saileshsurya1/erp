<?php 
    if (ob_get_level()) {
        ob_end_clean();
    }
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php'); 
    include_once("../../mpdf/mpdf/mpdf.php");
    
    // Disable error display to prevent output corruption
    ini_set('display_errors', 0);
    error_reporting(0);
    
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
    
    $html = '
    <h2>Payment Approval List</h2>
    
    <table>
        <thead>
            <tr>
                <th>Sl. No.</th>
                <th>Organization</th>
                <th>Request Number</th>
                <th>Request To/For</th>
                <th>Request BY</th>
                <th>Request Date</th>
                <th>Amount</th>
                <th>Beneficiary Name</th>
                <th>Beneficiary Account</th>
                <th>Debit Account</th>
                <th>Customer Refnum</th>
                <th>Transaction Date</th>
                <th>IBLRefNo</th>
                <th>Status Code</th>
                <th>Status</th>
                <th>Payment Mode</th>
                <th>Payment By</th>
            </tr>
        </thead>
        <tbody>';
        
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

			
			// Add row to HTML - ensure all values are set
            $html .= '<tr>
                <td>' . $i . '</td>
                <td>' . htmlspecialchars($organ_name) . '</td>
                <td>' . htmlspecialchars(isset($fetch->request_number) ? $fetch->request_number : '') . '</td>
                <td>' . htmlspecialchars($req_for_data) . '</td>
                <td>' . htmlspecialchars($req_by) . '</td>
                <td>' . htmlspecialchars($req_dts) . '</td>
                <td>' . htmlspecialchars(isset($fetch->request_amount) ? $fetch->request_amount : '') . '</td>
                <td>' . htmlspecialchars(isset($fetch->bene_ficiary_name) ? $fetch->bene_ficiary_name : '') . '</td>
                <td>' . htmlspecialchars(isset($fetch->bene_ficiary_account_number) ? $fetch->bene_ficiary_account_number : '') . '</td>
                <td>' . htmlspecialchars(isset($fetch->debit_account) ? $fetch->debit_account : '') . '</td>
                <td>' . htmlspecialchars(isset($fetch->customer_refnum) ? $fetch->customer_refnum : '') . '</td>
                <td>' . htmlspecialchars($tran_dts) . '</td>
                <td>' . htmlspecialchars($IBLRefNo) . '</td>
                <td>' . htmlspecialchars(isset($fetch->status_code) ? $fetch->status_code : '') . '</td>
                <td>' . htmlspecialchars(isset($fetch->status_description) ? $fetch->status_description : '') . '</td>
                <td>' . htmlspecialchars(isset($fetch->payment_mode) ? $fetch->payment_mode : '') . '</td>
                <td>' . htmlspecialchars($payment_by) . '</td>
            </tr>';
            
            $i++;
        }
    } else {
        $html .= '<tr><td colspan="17" style="text-align:center;">No records found</td></tr>';
    }
    
    $html .= '</tbody></table>';
    // Clear output buffer
    ob_end_clean();
    
    // Create PDF using mPDF
    try {
        $mpdf = new mPDF('c', 'A4-L', 0, 'Arial', 10, 10, 10, 10, 9, 9, 'L');
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->setFooter('{PAGENO}');
        
        $customCss = '
            table, th, td {
                border: 1px solid black;
                border-collapse: collapse;
            }
            th {
                background-color: #4CAF50;
                color: white;
            }
            .table td, .table th {
                font-size: 9px;
            }
            .h2 {
                text-align:center;
            }
        ';
        
        $mpdf->WriteHTML($customCss, 1);
        $mpdf->WriteHTML($html, 2);
        
        $mpdf->Output('payment_approval_List.pdf', 'D');
        
    } catch (Exception $e) {
        // If PDF generation fails, output error
        header('Content-Type: text/plain');
        echo 'Error generating PDF: ' . $e->getMessage();
    }
    
    exit();
?>