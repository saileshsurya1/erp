<?php
	require_once('../../../config.php');
	include_once('../../../approvalmatrixfunction.php');

	function getDtls_DataDitails($con , $scrchfld , $table , $tblcndtion , $srchcndtn){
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
	/* function getdateformat($con){ 
		// get currency form dynamic table

		$getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

		$getdate = mysqli_fetch_assoc($getdateformatdetails);

		return $getdate['value'];
	} */
	if (session_id() == ""){
		session_start(); 
	}
	$sessionid = $_SESSION['ERP_SESS_ID'];
	$limit = $_POST['limit'];
	$page = 1;
	if($_POST['page']){
		if($_POST['page'] > 1){
			$start = (($_POST['page'] - 1) * $limit);
			$page = $_POST['page'];
		}else{
			$start = 0;
		}
	}else if(isset($_SESSION['pgNum'])){
		if($_POST['start']==0){
			$start = 0;
		}else{
			$start = (($_SESSION['pgNum'] - 1) * $limit);
			$page = $_SESSION['pgNum'];
		}
	}else{
		$start = 0;
	}

	$_SESSION['maxRow']= $limit;
	$_SESSION['pgNum'] = $page;
	
	$output      = "";
	$output1     = "";
	$query       = $_POST['query'];
	$pageName    = $_POST['pageName'];  
	$requestfor  = $_POST['requestfor'];
	$filter_query= $query . ' LIMIT '.$start.', '.$limit.'';
	$statement   = mysqli_query($con, $query);
	//$statement->execute(); 
	$total_data  = mysqli_num_rows($statement);
	$statement   = mysqli_query($con, $filter_query);
	//$statement->execute();
	$total_filter_data = mysqli_num_rows($statement);
	
	$bnkacc       = $_POST['bankaccid'];

    if ($pageName == "expirepaymentlist") {

		$menulink_url = 'finance/bank_payment/mng_releasePaymnt/expired_payment.php';
        $menuid       = getMenuById($con,$menulink_url);// provide menu id

        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
				$main_id          = $fetch->id;
				$orgId           = $fetch->organisation_id;
				$request_by      = $fetch->request_by;
				$payment_by      = $fetch->payment_by;
                $IBLRefNo        = $fetch->IBLRefNo;
				$req_for         = strtolower($fetch->request_for);
                $requ_num        = $fetch->request_num;
				$request_number  = $fetch->request_number;
				$request_amount  = $fetch->request_amount; //--amount 
				$bene_ficiary_name = $fetch->bene_ficiary_name;
				$bene_ficiary_account_number = $fetch->bene_ficiary_account_number;
				$debit_account      = $fetch->debit_account;
				$customer_refnum    = $fetch->customer_refnum;
				$status_description = $fetch->status_description;

                $organ_name = !empty($orgId) ? getDtls_DataDitails($con, 'organisation', 'prj_organisation', 'id', $orgId): 'Not Available'; 
                $req_by     = !empty($request_by) ? getDtls_DataDitails($con, 'fullname', 'mstr_emp', 'id', $request_by): 'Not Available';

                $dt         = $fetch->request_date;
                $datefomat  = getdateformat($con); //D-M-Y
                $req_dts    = date($datefomat, strtotime($dt));
                $trandt     = $fetch->transaction_date;
                $tran_dts   = date($datefomat, strtotime($trandt));

                $payment_by = !empty($payment_by) ? getDtls_DataDitails($con, 'fullname', 'mstr_emp', 'id', $payment_by): 'Not Available';

				if($req_for == 'supplier'){
					$condtn = "pay_request_id = $requ_num AND request_for = 'Supplier'";
					$fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
					
					$req_for_data = getDtls_DataDitails($con, 'supplier_name', 'prj_supplier', 'id', $fin_all_p);

				} else if($req_for == 'transporter') {
					$condtn = "pay_request_id = $requ_num AND request_for = 'Transporter'";
					$fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);                  
					$req_for_data = getDtls_DataDitails($con, 'transport_name', 'prj_transport', 'id', $fin_all_p);

				} else if($req_for == 'vendor') {

					$condtn = "pay_request_id = $requ_num AND request_for = 'Vendor'";
					$fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
					$req_for_data = getDtls_DataDitails($con, 'vendor_name', 'prj_vendor', 'id', $fin_all_p);

				} else if($req_for == 'operator') {
					$opr_qry = mysqli_query($con, "SELECT p.operatorid FROM fin_all_pay_request f LEFT JOIN prj_optr_payrqst p ON f.pay_request_id = p.pay_request_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Operator'");
					$opr_result = mysqli_fetch_object($opr_qry);
					$req_for_data = getDtls_DataDitails($con, 'operatorname', 'prj_optr_master', 'operatorid', $opr_result->operatorid);

				} else if($req_for == 'expense') {
					$fin_all_p = getDtls_DataDitails($con, 'req_for', 'exp_payment_request', 'id', $requ_num);
					$req_for_data = getDtls_DataDitails($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);

				} else if($req_for == 'rent') {
					$fin_all_p = getDtls_DataDitails($con, 'client', 'fin_payment_request_rent_details', 'payreq_id', $requ_num);
					$req_for_data = getDtls_DataDitails($con, 'companynm', 'prj_creditor', 'id', $fin_all_p);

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
					$fin_all_p    = getDtls_DataDitails($con, 'emp_id', 'hr_employee_salary_report', 'id', $requ_num);
					$req_for_data = getDtls_DataDitails($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);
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
				$histrytable       = "fin_all_payment_finapprv"; //- history table 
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

				//--- Get approver wise 
				$approverarray = [];
				$approver = getapprover($con, $menuid, $apvl_stage_no, $aproval_status, $prj_id, $subprj_id, $deptid, $request_amount, $request_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stageColumnHistory, $histry_apvlid, $orgId, $group_id_name, $group_id);
				if (strpos($approver, ',') !== false) {
					$approverarray = array_map('trim', explode(',', $approver));
				} else {
					$approverarray = [$approver];
				}

				//---
				/* if($sessionid == '43' || $sessionid == '520'){ 
					$output .= '<td class="text-center"><a class="btn btn-primary mr-1" onclick="confirmRelease(\''.$request_number.'\', \''.$fetch->request_for.'\', \''.$requ_num.'\', \''.$IBLRefNo.'\', \''.$main_id.'\')" style="cursor:pointer; font-size:12px">Release</a></td>';
				}else{
					$output .= '<td class="text-center">Service Not available</td>';
				} */
			    /* $operationdtls = '<a class="btn btn-primary mr-1" onclick="confirmRelease(\''.addslashes($request_number).'\',\''.addslashes($fetch->request_for).'\',\''.addslashes($requ_num).'\',\''.addslashes($IBLRefNo).'\',\''.addslashes($main_id).'\',\''.addslashes($organ_name).'\',\''.addslashes($bene_ficiary_name).'\',\''.addslashes($bene_ficiary_account_number).'\',\''.addslashes($customer_refnum).'\',\''.addslashes($debit_account).'\',\''.addslashes($tran_dts).'\')" style="cursor:pointer; font-size:12px">Release</a>'; */

				$operationdtls = '
					<a class="btn btn-primary btn-release mr-1"
						data-request_number="'. htmlspecialchars($request_number,ENT_QUOTES) . '"
						data-request_for="'. htmlspecialchars($fetch->request_for,ENT_QUOTES) . '"
						data-requ_num="'. htmlspecialchars($requ_num, ENT_QUOTES) . '"
						data-iblrefno="' . htmlspecialchars($IBLRefNo,ENT_QUOTES) . '"
						data-main_id="'. htmlspecialchars($main_id,ENT_QUOTES) . '"
						data-organ_name="' . htmlspecialchars($organ_name,ENT_QUOTES) . '"
						data-bene_ficiary_name="'. htmlspecialchars($bene_ficiary_name,ENT_QUOTES) . '"
						data-bene_ficiary_account_number="'. htmlspecialchars($bene_ficiary_account_number, ENT_QUOTES) . '"
						data-customer_refnum="'. htmlspecialchars($customer_refnum,ENT_QUOTES) . '"
						data-debit_account="' . htmlspecialchars($debit_account,ENT_QUOTES) . '"
						data-tran_dts="'. htmlspecialchars($tran_dts,ENT_QUOTES) . '"
						data-orgid="' . htmlspecialchars($orgId,ENT_QUOTES) . '"
						data-apvl_stage_no="' . htmlspecialchars($apvl_stage_no,ENT_QUOTES) . '"
						data-aproval_status="' . htmlspecialchars($aproval_status,ENT_QUOTES) . '"
						data-request_by="' . htmlspecialchars($request_by,ENT_QUOTES) . '"
						data-request_amount="' . htmlspecialchars($request_amount,ENT_QUOTES) . '"
						data-group_id="' . htmlspecialchars($group_id,ENT_QUOTES) . '"
						data-menuid="' . htmlspecialchars($menuid,ENT_QUOTES) . '"
						style="cursor:pointer; font-size:12px">
						Release
					</a>';

				if (in_array($sessionid, $approverarray)) {
					$all_data_arr[] = array(
						"id"          => $main_id,
						"organ_name"  => $organ_name,
						"request_number" => $request_number,
						"req_for_data"   => $req_for_data,
						"req_by"         => $req_by,
						"req_dts"        => $req_dts,
						"request_amount" => $request_amount,
						"bene_ficiary_name"=> $bene_ficiary_name,
						"bene_ficiary_account_number" => $bene_ficiary_account_number,
						"debit_account"   => $debit_account,
						"customer_refnum" => $customer_refnum,
						"tran_dts"        => $tran_dts,
						"IBLRefNo"        => $IBLRefNo,
						"status_description"=> $status_description,
						"payment_by"        => $payment_by,
						"status_all"        => '<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
						"data_all"          => '<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
						"parallel_stageremark"      => '<font color="#057c87">' . $parallel_stageremark . '</font>',
						"operationdetals" => $operationdtls,
						//"operationdetals" => '<a class="btn btn-primary mr-1" onclick="confirmRelease(\''.$request_number.'\', \''.$fetch->request_for.'\', \''.$requ_num.'\', \''.$IBLRefNo.'\', \''.$main_id.'\')" style="cursor:pointer; font-size:12px">Release</a>',
					);
				}
			}
        } 

		$ke = $sl = 0;
        $end = $limit * $page;
        if($total_data > 0){
            foreach ($all_data_arr as $key => $value) {
                $sl++;  
                if($ke>=$start && $ke<$end){
                    $output .='
                    <tr>
						<td class="text-center">'.$sl.'</td>
						<td class="text-center">'.$value['organ_name'].'</td>
						<td class="text-center">'.$value['request_number'].'</td>
						<td class="text-center">'.$value['req_for_data'].'</td>
						<td class="text-center">'.$value['req_by'].'</td>
						<td class="text-center">'.$value['req_dts'].'</td>
						<td class="text-center">'.$value['request_amount'].'</td>
						<td class="text-center">'.$value['bene_ficiary_name'].'</td>
						<td class="text-center">'.$value['bene_ficiary_account_number'].'</td>
						<td class="text-center">'.$value['debit_account'].'</td>
						<td class="text-center">'.$value['customer_refnum'].'</td>
						<td class="text-center">'.$value['tran_dts'].'</td>
						<td class="text-center" style="color:blue;font-weight:800;">
							'.$value['IBLRefNo'].'
						</td>
						<td class="text-center">'.$value['status_description'].'</td>
						<td class="text-center">'.$value['payment_by'].'</td>
						<td class="text-center">'.$value['status_all'].'</td>
						<td class="text-center">'.$value['data_all'].'</td>
						<td class="text-center">'.$value['parallel_stageremark'].'</td>
						<td class="text-center">'.$value['operationdetals'].'</td>
					</tr>';
                }
                $ke++;
            }
            if($sl==0){
                $output .='<tr><td colspan="19" style="color:red;"><center>Record Not Found</center></td></tr>';
            }
        }else{
            $output .='<tr><td colspan="19" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
    }
   //Pagination 
   //$end = $limit * $page;
   $string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";
   $output1 .= '
   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
	<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
		<div class="pagination-container">
			<nav>
				<ul class="pagination">';
					$total_links = ceil($sl/$limit);
					$previous_link = '';
					$next_link = '';
					$page_link = '';
					if($total_links > 4){
						if($page < 5){
							for($count = 1; $count <= 5; $count++){
								$page_array[] = $count;
							}
							$page_array[] = '...';
							$page_array[] = $total_links;
						}else{
							$end_limit = $total_links - 5;
							if($page > $end_limit){
								$page_array[] = 1;
								$page_array[] = '...';
								for($count = $end_limit; $count <= $total_links; $count++){
								$page_array[] = $count;
								}
							}else{
								$page_array[] = 1;
								$page_array[] = '...';
								for($count = $page - 1; $count <= $page + 1; $count++){
								$page_array[] = $count;
								}
								$page_array[] = '...';
								$page_array[] = $total_links;
							}
						}
					}else{
						for($count = 1; $count <= $total_links; $count++)
						{
							$page_array[] = $count;
						}
					}
					for($count = 0; $count < count($page_array); $count++){
						if($page == $page_array[$count]){
							$page_link .= '
							<li class="page-item active">
							<a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
							</li>
							';
							$previous_id = $page_array[$count] - 1;
							if($previous_id > 0){
								$previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
							}else{
								$previous_link = '
								<li class="page-item disabled">
								<a class="page-link" href="#">Previous</a>
								</li>
								';
							}
							$next_id = $page_array[$count] + 1;
							if($next_id >= $total_links){
								$next_link = '
								<li class="page-item disabled">
								<a class="page-link" href="#">Next</a>
								</li>
								';
							}else{
								$next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
							}
						}else{
							if($page_array[$count] == '...'){
								$page_link .= '
								<li class="page-item disabled">
								<a class="page-link" href="#">...</a>
								</li>
								';
							}else{
								$page_link .= '
								<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>
								';
							}
						}
					}
					$output1 .= $previous_link . $page_link . $next_link;
	                $output1 .= '
				</ul>
			</nav>
		</div>
	</div>';
    $response["tbl"] = $output;

	//If any page you don't want to show pagination
	if($pageName == ""){$response["pgHtml"] = '';}
	else{$response["pgHtml"] = $output1;}
	echo json_encode($response);
?>
