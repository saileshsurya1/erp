<?php 
    /* if (ob_get_level()) {
        ob_end_clean();
    }  */
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once("../../../mpdf/mpdf/mpdf.php");
    include_once('../../../approvalmatrixfunction.php');
    
    // Disable error display to prevent output corruption
    /* ini_set('display_errors', 1);
    error_reporting(E_ALL);  */
    
   function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn){
        $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
        while ($fetchs = mysqli_fetch_object($sqlqry)) {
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

    $sessionid = $_SESSION['ERP_SESS_ID'];
        
    $query      = $_POST['query'];
    $pageName   = $_POST['pageName'];
    $tab_list    = $_POST['requestfor'];
    $statement  = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($statement);
    $data = "";
    $html = '
    <h2>Expired Online Payment</h2>
    
    <table> 
        <thead>
            <tr>
                <th>Sl. No.</th>
                <th>Organization Name</th>
                <th>Request Type</th>
                <th>Request Number</th>
                <th>Request To/For</th>
                <th>Request By</th>
                <th>Request Date</th>
                <th>Request Amount</th>
                <th>Beneficiary Name</th>
                <th>Beneficiary Account</th>
                <th>Demant Account</th>
                <th>Customer Refnum</th>
                <th>Transaction Date</th>
                <th>IBL Ref No</th>
                <th>Status Description</th>
                <th>Payment By</th>
                <th>Status</th>
                <th>Status Details</th>
                <th>Stage Remark</th>
                <th>Release Status</th>
            </tr>
        </thead>
        <tbody>';

        if ($total_data > 0) {
            $menulink_url = 'finance/bank_payment/mng_releasePaymnt/expired_payment.php';
            $menuid       = getMenuById($con,$menulink_url);// provide menu id
            $i = 1;
            while ($fetch = mysqli_fetch_object($statement)) {
                $main_id          = $fetch->id;
				$orgId           = $fetch->organisation_id;
				$request_by      = $fetch->request_by;
				$payment_by      = $fetch->payment_by;
                $IBLRefNo        = $fetch->IBLRefNo;
                $requestType     = $fetch->request_for;
				$req_for         = strtolower($fetch->request_for);
                $requ_num        = $fetch->request_num;
				$request_number  = $fetch->request_number;
				$request_amount  = $fetch->request_amount; //--amount 
				$bene_ficiary_name = $fetch->bene_ficiary_name;
				$bene_ficiary_account_number = $fetch->bene_ficiary_account_number;
				$debit_account      = $fetch->debit_account;
				$customer_refnum    = $fetch->customer_refnum;
				$status_description = $fetch->status_description;

                $organ_name = !empty($orgId) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $orgId): 'Not Available'; 
                $req_by     = (!empty($request_by)) ? getAllemployeedetails($con, $request_by) : 'Not Available';
                $payment_by = (!empty($payment_by)) ? getAllemployeedetails($con, $payment_by) : 'Not Available';
                //$req_by     = !empty($request_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $request_by): 'Not Available';
                //$payment_by = !empty($payment_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $payment_by): 'Not Available';

                $dt         = $fetch->request_date;
                $datefomat  = getdateformat($con); //D-M-Y
                $req_dts    = date($datefomat, strtotime($dt));
                $trandt     = $fetch->transaction_date;
                $tran_dts   = date($datefomat, strtotime($trandt));

				if($req_for == 'supplier'){
					$condtn = "pay_request_id = $requ_num AND request_for = 'Supplier'";
					$fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
					
					$req_for_data = getDtls($con, 'supplier_name', 'prj_supplier', 'id', $fin_all_p);

				} else if($req_for == 'transporter') {
					$condtn = "pay_request_id = $requ_num AND request_for = 'Transporter'";
					$fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);                  
					$req_for_data = getDtls($con, 'transport_name', 'prj_transport', 'id', $fin_all_p);

				} else if($req_for == 'vendor') {

					$condtn = "pay_request_id = $requ_num AND request_for = 'Vendor'";
					$fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
					$req_for_data = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $fin_all_p);

				} else if($req_for == 'operator') {
					$opr_qry = mysqli_query($con, "SELECT p.operatorid FROM fin_all_pay_request f LEFT JOIN prj_optr_payrqst p ON f.pay_request_id = p.pay_request_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Operator'");
					$opr_result = mysqli_fetch_object($opr_qry);
					$req_for_data = getDtls($con, 'operatorname', 'prj_optr_master', 'operatorid', $opr_result->operatorid);

				} else if($req_for == 'expense') {
					$fin_all_p = getDtls($con, 'req_for', 'exp_payment_request', 'id', $requ_num);
					$req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);

				} else if($req_for == 'rent') {
					$fin_all_p = getDtls($con, 'client', 'fin_payment_request_rent_details', 'payreq_id', $requ_num);
					$req_for_data = getDtls($con, 'companynm', 'prj_creditor', 'id', $fin_all_p);

				} else if($req_for == 'others') {
					
					$oth_qry = mysqli_query($con, "SELECT p.othrhead,p.prtclr FROM fin_all_pay_request f LEFT JOIN fin_payment_request_others p ON f.pay_request_id = p.payreq_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Others'");
					$oth_result = mysqli_fetch_object($oth_qry);
					$gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm`,`lnkwith` FROM `fin_grouping_subtype` WHERE `id`='$oth_result->othrhead' AND `status`='1'");
					$fchhd = mysqli_fetch_object($gethdqr);
					if($fchhd->lnkwith == 'Indivisual' && $fchhd->lnkwith == ''){
						$req_for_data = $fchhd->subtypenm;
					} else {
						$sql2 = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$oth_result->othrhead'");
						$result1 = mysqli_fetch_object($sql2);
						$col_nm  = $result1->col_nm;
						$lnkwith = $result1->lnkwith;
						$gtprtclr= mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$oth_result->prtclr'");
						$fthprtclr= mysqli_fetch_object($gtprtclr);
						$req_for_data = $fthprtclr->$col_nm;
					}   
				} else if($req_for == 'hr') {
					$fin_all_p    = getDtls($con, 'emp_id', 'hr_employee_salary_report', 'id', $requ_num);
					$req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);
				} else{
					$req_for_data = '';
				}
				// check request number is assigned 
				$gethdqr = mysqli_query($con, "SELECT `preqnum`,`pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum`='".$request_number."' AND `pay_approval_stat`='2'");
				$assignedcount = mysqli_num_rows($gethdqr);


				//======== for Approval related details =====
                $prj_id        = '';
				$subprj_id     = '';

				$apvl_stage_no  = $fetch->apvl_stage_no;
				$aproval_status = $fetch->aproval_status;
				$deptid         = getdeptid($con, $request_by);

				//- status with
				$main_id_name      = "id";
				$histrytable       = "fin_online_payment_details_release_histry"; //- history table 
				$history_fornid    = "payreq_id"; //-- history table foreign id 
				$histry_apvlid     = "apprv_by"; //= history table aproval_status by id
				$histry_act_status = 'act_status'; //= history table where aproval_status status store
				$histry_remrk      = "remarks"; //history table 
				$stageColumnHistory= "act_stageno"; //- history table stage no
				$group_id_name     = 'group_id';   //-- history table column
				
				$maintable         = 'fin_online_payment_details';
				$maintbl_status    = 'aproval_status';
				$maintbl_stage     = 'apvl_stage_no';

				$where             = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
				$group_id          = getDbResult($con, 'group_id', $histrytable, $where);
                
                //--------------------------------------------------------------------
				$release_status = 'Pending';
				$processStatus  = true;
				if ($tab_list == 'released') {

					$release_status = 'Released';

					$check_his = mysqli_query($con, "SELECT id FROM fin_online_payment_details_release_histry WHERE payreq_id='$main_id'"
					);

					if (mysqli_num_rows($check_his) == 0) {
						$stat = 'Approved';
						$data = 'Approved';
						$parallel_stageremark = 'Approved';
						$processStatus = false;
					}
				}
				if ($processStatus) {
					//--- For status
					if($aproval_status == '0'){
						$stat = 'Request Raised';
					}else{
						$stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
					}
					
					//--- Status Details
					if ($aproval_status == '0' || $aproval_status == '2') {
						$data =  payliststatuswith($con, $menuid, $apvl_stage_no, $aproval_status,$prj_id,$subprj_id, $deptid,$request_amount,$request_by,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$main_id,$stageColumnHistory,$orgId,$group_id_name,$group_id); 
					} else {
						$data = statuswithother($con, $histrytable, $history_fornid, $main_id, $aproval_status, $histry_apvlid, $stageColumnHistory);
					}

					//--- Stage Remark
					$parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid,$stageColumnHistory, $histry_act_status, $request_amount);

					//for status color...  
					$st_style = '';

					switch ($aproval_status) {
						case '0':
							$st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
							break;
						case '6':
							$st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
							break;
						case '3':
							$st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
							break;
						case '1':
							$st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
							break;
						default:
							$st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
					}
					//for stage color...  

					$stg_cl = '';
					switch ($aproval_status) {
						case '0':
							$stg_cl .= 'color:#cf8e09';
							break;
						case '6':
							$stg_cl .= 'color:#ed063ed6';
							break;
						case '3':
							$stg_cl .= 'color:#a74402';
							break;
						case '1':
							$stg_cl .= 'color:#419f0f';
							break;
						default:
							$stg_cl .= 'color:#696cff';
							break;
					}
				}
                
                $html .= '<tr>
                    <td>' . $i . '</td>
                    <td>' . htmlspecialchars($organ_name) . '</td>
                    <td>' . htmlspecialchars($requestType) . '</td>
                    <td>' . htmlspecialchars($request_number) . '</td>
                    <td>' . htmlspecialchars($req_for_data) . '</td>
                    <td>' . htmlspecialchars($req_by) . '</td>
                    <td>' . $req_dts . '</td>
                    <td>' . number_format($request_amount, 2) . '</td>
                    <td>' . htmlspecialchars($bene_ficiary_name) . '</td>
                    <td>' . htmlspecialchars($bene_ficiary_account_number) . '</td>
                    <td>' . htmlspecialchars($debit_account) . '</td>
                    <td>' . htmlspecialchars($customer_refnum) . '</td>
                    <td>' . $tran_dts . '</td>
                    <td>' . htmlspecialchars($IBLRefNo) . '</td>
                    <td>' . htmlspecialchars($status_description) . '</td>
                    <td>' . htmlspecialchars($payment_by) . '</td>
                    <td>' . strip_tags($stat) . '</td>
                    <td>' . strip_tags($data) . '</td>
                    <td>' . strip_tags($parallel_stageremark) . '</td>
                    <td>' . strip_tags($release_status) . '</td>
                </tr>';
                $i++;
                
            }
        }else {
            $html .= '<tr><td colspan="19" style="text-align:center;">No records found</td></tr>';
        }
    


    
    
    $html .= '</tbody></table>';
    //echo $html;
    // Clear output buffer
    ob_end_clean();
    
    // Create PDF using mPDF
    try {
        $mpdf = new mPDF('c', 'A4-L', 0, 'Arial', 10, 10, 10, 10, 9, 9, 'L');
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->setFooter('{PAGENO}');
        
        $customCss = '
            body {
                font-family: Arial, sans-serif;
            }
            h2 {
                text-align: center;
                margin-bottom: 20px;
                color: #333;
            }
            table {
                width: 100%;
                border: 1px solid black;
                border-collapse: collapse;
                margin-top: 10px;
            }
            th, td {
                border: 1px solid black;
                padding: 5px;
                font-size: 9px;
            }
            th {
                background-color: #d9e7f0;
                color: #333;
                font-weight: bold;
            }
            tr:nth-child(even) {
                background-color: #f2f2f2;
            }
        ';
        
        $mpdf->WriteHTML($customCss, 1);
        $mpdf->WriteHTML($html, 2);
        
        $mpdf->Output('expiry_payment_All.pdf', 'D');
        
    } catch (Exception $e) {
        // If PDF generation fails, output error
        header('Content-Type: text/plain');
        echo 'Error generating PDF: ' . $e->getMessage();
    }
    
    exit(); 
?>