<?php
	require_once('../../config.php');
	require_once('../../auth.php');

	// ===== Get Running Balance start=====
	function getRunningBalance($con, $bankacc_id) {
		// Base opening balance
		$accAmtQry = mysqli_query($con, "SELECT accamount FROM fin_bankaccount WHERE id = '$bankacc_id' LIMIT 1");
		$accAmtRow = mysqli_fetch_object($accAmtQry);

		if (!$accAmtRow) return '0.00';

		$running_balance = floatval($accAmtRow->accamount);

		// Every Transaction in asc order
		$asc_stmt = mysqli_query($con,"SELECT y.transac_type, y.transac_amt FROM fin_payment_entry x JOIN fin_banking_imports y ON x.bnkimprt_id = y.id WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id = '$bankacc_id' ORDER BY y.transac_dt ASC, y.id ASC"
		);

		if (!$asc_stmt || mysqli_num_rows($asc_stmt) == 0) {
			return number_format($running_balance, 2, '.', '');
		}

		while ($arow = mysqli_fetch_object($asc_stmt)) {
			if ($arow->transac_type == 'Credit') {
				$running_balance += floatval($arow->transac_amt);
			} else {
				$running_balance -= floatval($arow->transac_amt);
			}
		}

		return number_format($running_balance, 2, '.', '');
    }

	// ===== Get Running Balance End =====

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
	$_SESSION['maxRow'] = $limit;
	$_SESSION['pgNum'] = $page;
	$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
	$statement = mysqli_query($con, $query);
	$total_data = mysqli_num_rows($statement);
	$statement = mysqli_query($con, $filter_query);
	$total_filter_data = mysqli_num_rows($statement);
	$output = "";
	$output1 = "";
	if ($pageName == "mngfd") {
		if ($total_data > 0) {
				$i = $start + 1;
				while ($fetch = mysqli_fetch_object($statement)) {
					$bnkid = $fetch->bnkname;
					//acc_type=='1'(bank) and acc_type=='2'(working capital)
					if ($fetch->acc_type == '1') {
						$table = 'fin_bank';
						$queryfetch1 = mysqli_query($con, "SELECT x.* FROM `" . $table . "` x WHERE  x.`id`='$bnkid'");
						$res_1 = mysqli_fetch_object($queryfetch1);
						$bankname = $res_1->bnkname ? $res_1->bnkname : 'Not Available';
						$branch_name = $res_1->branch ? $res_1->branch : 'Not Available';
						$acctype = 'Bank';
					} elseif ($fetch->acc_type == '2') {
						$table = 'fin_work_capital';
						$queryfetch1 = mysqli_query($con, "SELECT x.* FROM `" . $table . "` x WHERE  x.`id`='$bnkid'");
						$res_1 = mysqli_fetch_object($queryfetch1);
						$bankname = $res_1->alies_name ? $res_1->alies_name : 'Not Available';
						$branch_name = $res_1->bnkloc ? $res_1->bnkloc : 'Not Available';
						$acctype = 'Working Capital';
					}

					$sql = mysqli_query($con, "SELECT value FROM `site_setting_tbl` WHERE code = 'df'");
					$drRes1 = mysqli_fetch_object($sql);

					$dateFromat = 'd-m-Y';
					if ($drRes1 && !empty($drRes1->value)) {
						$dateFromat = $drRes1->value;
					}
					$dateTimeFromat = $dateFromat . ' h:i:s A';
					$timestamp = strtotime($fetch->created_on);
					$formattedDate = date($dateTimeFromat, $timestamp);
					
					// Get running balance for this account according to function getRunningBalance()
					$latestBal = getRunningBalance($con, $fetch->id);
					$latestBalFormatted = '&#8377; ' . $latestBal;
					/*<td>' . $latestBalFormatted . '</td>*/
				    //<td>&#8377;' . $fetch->running_balance . '</td>
			    	/*<td class="running_amt_cell" data-id="' . $fetch->id . '">
					     <span id="running_amt_' . $fetch->id . '"><i class="fa fa-spinner fa-spin text-info"></i> </span>
                    </td>*/
                    /*<td class="running_amt_cell" data-id="' . $fetch->id . '"><span id="running_amt_' . $fetch->id . '"> &#8377; ' . $fetch->running_amount . '</span>*/
					$output .= '<tr>';
					$output .= '<td class="text-center">' . $i . '</td>
								<td><strong><a href="' . SITE_URL . '/basic/finance/bankassign/mngpayoverview.php?accid=' . $fetch->id . '">' . $fetch->accnm . '</a></strong></td>
								<td>' . $fetch->accntnum . '</td>
								<td>' . $bankname . '<br><strong><small>' . $branch_name . '</small></strong></td>
								<td>' . $fetch->organisation . '</td>
								<td>' . $acctype . '</td>
								<td>' . $fetch->accdesc . '</td>
								<td>&#8377;' . $fetch->accamount . '</td>
							    <td>&#8377;' . $fetch->running_balance . '</td>
                                </td>
								<td>' . $fetch->fullname . '</td>
								<td>' . $formattedDate . '</td>
							</tr>';

					$i++;
				}
		} else {
			$noRes = "No Records Found1";
			$output .= '<tr><td class="text-center" colspan="12">' . $noRes . '</td></tr>';
		}
	}
	//Pagination 
	if ($pg_type == 'pending') {

		$end = $limit * $page;
		$string = "Showing " . $start . " to " . $end . " of " . $pcount . " entries";
		$total_data = $pcount;
	} else {
		$end = $limit * $page;
		$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
	}


    $output1 .= '
		<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
		<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
			<div class="pagination-container">
				<nav>
					<ul class="pagination">';

						$total_links = ceil($total_data / $limit);
						$page_array = []; // add by rani
						$sr_flink = '';
						$sa_llink = '';
						$previous_link = '';
						$next_link = '';
						$page_link = '';
						$range = 2; // Number of pages to show before and after the current page

						if ($total_links > ($range * 2)) {
							if ($page < $range + 1) {
								for ($count = 1; $count <= ($range * 2); $count++) {
									$page_array[] = $count;
								}
								$page_array[] = '...';
								$page_array[] = $total_links;
							} else {
								$end_limit = $total_links - $range;
								if ($page > $end_limit) {
									$page_array[] = 1;
									$page_array[] = '...';
									for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
											$page_array[] = $count;
									}
								} else {
									$page_array[] = 1;
									$page_array[] = '...';
									for ($count = $page - $range; $count <= $page + $range; $count++) {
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
									$sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
									$previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
								} else {
									$sr_flink = '<li class="page-item disabled"> <a class="page-link" href="#">First</a></li>';
									$previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
								}
								$next_id = $page_array[$count] + 1;

								if ($next_id >= $total_links) {
									$next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
									$sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
								} else {
									$sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
									$next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
								}
							} else {
								if ($page_array[$count] == '...') {
									$page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
								} else {
									$sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
									$page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
								}
							}
						}

						$output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
						$output1 .= '
					</ul>
				</nav>
			</div>
		</div>';



		$response["tbl"] = $output;

		//If any page you don't want to show pagination
		if ($pageName == " ") {
			$response["pgHtml"] = '';
		} else {
			$response["pgHtml"] = $output1;
		}
		echo json_encode($response);
?>