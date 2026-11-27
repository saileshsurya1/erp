<?php
	require_once('../../../auth.php');
	require_once('../../../config.php');
	include_once('../../../approvalmatrixfunction.php');
?>
<?php
    function getSubtypelinkid($con, $lnkwith)
    {
        // Prepare the query
        $stmt = $con->prepare("SELECT id FROM fin_grouping_subtype WHERE lnkwith LIKE ?");
        if (!$stmt) {
            // Log or handle prepare error
            die("Prepare failed: " . $con->error);
        }

        $stmt->bind_param("s", $lnkwith);
    
        if (!$stmt->execute()) {
            die("Execute failed: " . $stmt->error);
        }

        $stmt->bind_result($id);
        $subtypeIds = [];
        while ($stmt->fetch()) {
            $subtypeIds[] = $id;
        }
        $stmt->close();
    
        // Convert the array of IDs to a comma-separated string
        return implode(',', $subtypeIds);
    }

    function formatIndianCurrency($amount) {
        $total_amount_str = number_format($amount, 2, '.', '');
        $decimal_part = substr($total_amount_str, -3);
        $num = substr($total_amount_str, 0, -3); 
    
        // Apply Indian numbering format manually
        $last3 = substr($num, -3); 
        $rest_units = substr($num, 0, -3);
        if ($rest_units != '') {
            $last3 = ',' . $last3;
        }
        return preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest_units) . $last3 . $decimal_part;
    }
?>
<?php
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
    $emppay_type = $_POST['emppay_type'];

	$_SESSION['maxRow']=$limit;
	$_SESSION['pgNum']=$page;
	$_SESSION['emppay_type']=$emppay_type;

	$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
    $statement = mysqli_query($con, $query);
    //$statement->execute(); 
    $total_data = mysqli_num_rows($statement);

    $statement = mysqli_query($con, $filter_query);
    //$statement->execute();
    $total_filter_data = mysqli_num_rows($statement);

    $output = "";
    $output1 = "";

    if ($pageName == "emppaylyfcyc"){
        if ($total_data > 0){
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)){
                $bene_id = $refid;
                $lnkwith = 'mstr_emp';
                $subtypes = getSubtypelinkid($con, $lnkwith);
                $refid = $fetch->id;

                // Pending Payment Amounts Details Calculation
                $req_pendamtemp = 0;
                $req_apprvamtemp = 0;
                $assign_pendamtemp = 0;
                $assign_apprvamtemp = 0;

                $sqlexpense =  mysqli_query($con,"SELECT x.`req_for`,SUM(x.`total_amount`) AS TotalpendAmtexp FROM `exp_payment_request` x WHERE x.is_approve_show IN ('0','2','4','3')  AND x.req_for='$refid' GROUP BY x.req_for");
                $sqlexpense_result1 = mysqli_fetch_object($sqlexpense);
                $TotalpendAmtexp = $sqlexpense_result1->TotalpendAmtexp;
                if ($TotalpendAmtexp == '') $TotalpendAmtexp = 0;

                $sqladjust =  mysqli_query($con,"SELECT  a.id,SUM(b.crdt) AS TotalpendAmtadj,b.inv_typ,b.nm,a.status FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id  WHERE a.status IN ('0','2','4','3') AND b.dc_typ = 2 AND a.id IN (SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = 78 AND dc_typ = 1  AND nm = $refid) GROUP BY b.nm");
                $sqladjust_result1 = mysqli_fetch_object($sqladjust);
                $TotalpendAmtadj = $sqladjust_result1->TotalpendAmtadj;
                if ($TotalpendAmtadj == '') $TotalpendAmtadj = 0;

                $sqlOtherpay =  mysqli_query($con,"SELECT  a.id,SUM(a.payreq_amt) AS TotalpendAmtOther,b.othrhead,b.prtclr,a.payreq_status FROM fin_all_pay_request a INNER JOIN fin_payment_request_others b ON b.payreq_id = a.pay_request_id   WHERE a.request_for LIKE 'Others' AND b.prtclr = '$refid' AND a.payreq_status IN ('0','2','4','3') AND FIND_IN_SET(b.`othrhead`, '$subtypes') GROUP BY b.prtclr");
                $sqlOtherpay_result1 = mysqli_fetch_object($sqlOtherpay);
                $TotalpendAmtOther = $sqlOtherpay_result1->TotalpendAmtOther;
                if ($TotalpendAmtOther == '') $TotalpendAmtOther = 0;
                

                $req_pendamtemp = ($TotalpendAmtexp + $TotalpendAmtadj + $TotalpendAmtOther);
                $req_pendamtemp = formatIndianCurrency($req_pendamtemp);
                // Pending Payment Amounts Details Calculation End

                // Approve Payment Amounts Details Calculation End
                $sqlexpenseapp =  mysqli_query($con,"SELECT x.`req_for`,SUM(x.`total_amount`) AS TotalappAmtexp FROM `exp_payment_request` x WHERE x.is_approve_show ='1' AND x.req_for='$refid' GROUP BY x.req_for");
                $sqlexpenseapp_result1 = mysqli_fetch_object($sqlexpenseapp);
                $TotalappAmtexp = $sqlexpenseapp_result1->TotalappAmtexp;
                if ($TotalappAmtexp == '') $TotalappAmtexp = 0;

                $sqladjustapp =  mysqli_query($con,"SELECT  a.id,SUM(b.crdt) AS TotalappAmtadj,b.inv_typ,b.nm,a.status FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id  WHERE a.status ='1' AND b.dc_typ = 2 AND a.id IN (SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = 78 AND dc_typ = 1  AND nm = $refid) GROUP BY b.nm");
                $sqladjustapp_result1 = mysqli_fetch_object($sqladjustapp);
                $TotalappAmtadj = $sqladjustapp_result1->TotalappAmtadj;
                if ($TotalappAmtadj == '') $TotalappAmtadj = 0;

                $sqlOtherpayapp =  mysqli_query($con,"SELECT  a.id,SUM(a.payreq_amt) AS TotalappAmtOther,b.othrhead,b.prtclr,a.payreq_status FROM fin_all_pay_request a INNER JOIN fin_payment_request_others b ON b.payreq_id = a.pay_request_id   WHERE a.request_for LIKE 'Others' AND b.prtclr = '$refid' AND a.payreq_status = '1' AND FIND_IN_SET(b.`othrhead`, '$subtypes') GROUP BY b.prtclr");
                $sqlOtherpayapp_result1 = mysqli_fetch_object($sqlOtherpayapp);
                $TotalappAmtOther = $sqlOtherpayapp_result1->TotalappAmtOther;
                if ($TotalappAmtOther == '') $TotalappAmtOther = 0;

                $req_apprvamtemp = ($TotalappAmtexp + $TotalappAmtadj + $TotalappAmtOther);
                $req_apprvamtemp = formatIndianCurrency($req_apprvamtemp);
                // Approve Payment Amounts Details Calculation End


                // Pending Assign Payment Amount Details Calculation
                $sqlassignpenexp = mysqli_query($con,"SELECT x.payee_nm,y.expns_for,SUM(y.paid_exp_amt) AS TotalpenassignAmtexp FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_expense` y ON (x.id = y.payent_id) WHERE x.pay_approval_stat IN ('1','0') AND x.trnsc_type='Debit' AND y.expns_for='$refid' AND x.trnscto = 'Expense' GROUP BY y.expns_for");
                $sqlassignpenexp_result1 = mysqli_fetch_object($sqlassignpenexp);
                $TotalpenassignAmtexp = $sqlassignpenexp_result1->TotalpenassignAmtexp;
                if ($TotalpenassignAmtexp == '') $TotalpenassignAmtexp = 0;

                $sqlassignpenOth = mysqli_query($con,"SELECT x.id, SUM(x.paid_othr_amt) AS TotalpenassignAmtOtr, y.preqnum , x.pay_rqst_id, y.pay_approval_stat, r.transac_dt FROM fin_payment_entry_others x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id WHERE x.particlr='$refid' AND y.trnscto = 'Others' AND x.othrhd='$subtypes' AND y.trnsc_type = 'Debit' AND y.pay_approval_stat IN ('1','0') GROUP BY x.particlr");
                $sqlassignpenOtr_result1 = mysqli_fetch_object($sqlassignpenOtr);
                $TotalpenassignAmtOtr = $sqlassignpenOtr_result1->TotalpenassignAmtOtr;
                if ($TotalpenassignAmtOtr == '') $TotalpenassignAmtOtr = 0;
                
                $assign_pendamtemp = ($TotalpenassignAmtexp + $TotalpenassignAmtOtr);
                $assign_pendamtemp = formatIndianCurrency($assign_pendamtemp);
                
                // Pending Assign Payment Amount Details Calculation End

                // Approve Assign Payment Amount Details Calculation
                $sqlassignappexp = mysqli_query($con,"SELECT x.payee_nm,y.expns_for,SUM(y.paid_exp_amt) AS TotalappassignAmtexp FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_expense` y ON (x.id = y.payent_id) WHERE x.pay_approval_stat ='2' AND x.trnsc_type='Debit' AND y.expns_for='$refid' AND x.trnscto = 'Expense' GROUP BY y.expns_for");
                $sqlassignappexp_result1 = mysqli_fetch_object($sqlassignappexp);
                $TotalappassignAmtexp = $sqlassignappexp_result1->TotalappassignAmtexp;
                if ($TotalappassignAmtexp == '') $TotalappassignAmtexp = 0;

                $sqlassignappOth = mysqli_query($con,"SELECT x.id, SUM(x.paid_othr_amt) AS TotalappassignAmtOtr, y.preqnum , x.pay_rqst_id, y.pay_approval_stat, r.transac_dt FROM fin_payment_entry_others x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id WHERE x.particlr='$refid' AND y.trnscto = 'Others' AND x.othrhd='$subtypes' AND y.trnsc_type = 'Debit' AND y.pay_approval_stat IN ('1','0') GROUP BY x.particlr");
                $sqlassignappOth_result1 = mysqli_fetch_object($sqlassignappOth);
                $TotalappassignAmtOtr = $sqlassignappOth_result1->TotalappassignAmtOtr;
                if ($TotalappassignAmtOtr == '') $TotalappassignAmtOtr = 0;

                $assign_apprvamtemp = ($TotalappassignAmtexp + $TotalappassignAmtOtr);
                $assign_apprvamtemp = formatIndianCurrency($assign_apprvamtemp);
                // Approve Assign Payment Amount Details Calculation
                $empName_Details = getAllemployeedetails($con, $refid,$isExcelExport = false); 
                $output .= '<tr>';
                    $output .= '<td class="text-center">' . $i . '</td>';
                    $output .= '<td class="text-center">' . $empName_Details . '</td>';
                    $output .= '<td class="text-right" style="font-weight: bold; color: #DC1010;">&#8377; ' . $req_pendamtemp . '</td>';
                    $output .= '<td class="text-right" style="font-weight: bold; color: #047e04;">&#8377; ' . $req_apprvamtemp . '</td>';
                    $output .= '<td class="text-right" style="font-weight: bold; color: #DC1010;">&#8377; ' . $assign_pendamtemp . '</td>';
                    $output .= '<td class="text-right" style="font-weight: bold; color: #047e04;">&#8377; ' . $assign_apprvamtemp . '</td>';
                    $output .= '<td class="text-center">';
                    $output .= '<a href="viewemppaylyfcycl.php?empid=' . $refid .'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
                $output .= '</td></tr>';
				$i++;	
            }
        }
    }

    $end = $limit * $page;
	$string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";
	$output1 .= '
	<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
	<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
		<div class="pagination-container">
			<nav>
				<ul class="pagination">';
					$total_links = ceil($total_data/$limit);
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
								<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
						}
					}
				}				
			    $output1 .= $previous_link . $page_link . $next_link; 
				$output1 .= '</ul>				
			</nav>
		</div>
	</div>';	
	$response["tbl"] = $output;
	//If any page you don't want to show pagination	
	if($pageName == "PTI Apprv")
	{
		$response["pgHtml"] = '';
	}
	else{$response["pgHtml"] = $output1;}
	echo json_encode($response);
?>