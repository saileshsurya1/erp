<?php
require_once('../../../config.php');

global $con;
$conn = $con;
function getDtls($conn, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
	$sqlqry = mysqli_query($conn, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($conn));
	while ($fetchs = mysqli_fetch_object($sqlqry)) {
		$returnfld = $fetchs->$scrchfld;
	}
	return $returnfld;
}
function getDtlsTwo($conn, $scrchfld2, $table2, $condition)
{
	$query = mysqli_query($conn, "SELECT $scrchfld2 FROM $table2 WHERE $condition") or die(mysqli_error($conn));
	while ($row = mysqli_fetch_object($query)) {
		$returnfld2 = $row->$scrchfld2;
	}
	return $returnfld2;
}
function getdateformat($conn)
{
	$getdateformatdetails = mysqli_query($conn, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");
	$getdate = mysqli_fetch_assoc($getdateformatdetails);
	return $getdate['value'];
}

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

$query = $_POST['query'];
$pageName = $_POST['pageName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$requestfor = $_POST['requestfor'];
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
//$statement->execute();
$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";
$bnkacc = $_POST['bankaccid'];
$dataArr = [];
$page_array = [];
if ($pageName == "successpaymentlist") {
	if ($total_data > 0) {
		$i = $start + 1;
		while ($fetch = mysqli_fetch_object($statement)) {
			// For debuging purpose
			$dataArr[] = $fetch;

			$req_for         = strtolower($fetch->request_for);
			$request_for_data = $fetch->request_for;
			$batch_num       = $fetch->batch_num;
			$external_ref_no = $fetch->external_ref_no;
			$bankRef         = $fetch->bankRef;

			// Check if $batch_num exists and is not empty
			$batch_display = (!empty($batch_num)) ? '<br><span style="color: maroon; font-weight: 600;">(' . $batch_num . ')</span>' : '';

			$organ_name = !empty($fetch->organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->organisation_id) : 'Not Available';
			$req_by = !empty($fetch->request_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->request_by) : 'Not Available';
			$req_dts = date(getdateformat($con), strtotime($fetch->request_date));

			$tran_dts = date(getdateformat($con), strtotime($fetch->transaction_date));
			$payment_by = !empty($fetch->payment_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->payment_by) : 'Not Available';

			$IBLRefNo    = $fetch->IBLRefNo;
			$customer_id = $fetch->customer_id;

			$requ_num = $fetch->request_num;

			if ($req_for == 'petty_cash') {
				$fin_all_p = getDtls($con, 'payment_creditor', 'fin_patty_cash_request', 'id', $requ_num);
				$req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);
				$emergency = '0';
			} else {
				$fin_all_p = '';
				$req_for_data = '';
				$emergency = '0';
			}

			// end request to/for
			if ($emergency == '1') {
				$output .= '<tr id="transaction_' . $IBLRefNo . '" class="transaction_' . $fetch->id . '" style="background-color: ##00e5ff !important;">';
			} else {
				$output .= '<tr id="transaction_' . $IBLRefNo . '" class="transaction_' . $fetch->id . '">';
			}
			$output .= '<td class="text-center">' . $i . '</td>';
			$output .= '<td>' . $organ_name . '</td>';
			$output .= '<td class="text-center">' . $fetch->request_number . '</td>';
			$output .= '<td class="text-center">' . $req_for_data . '</td>';
			$output .= '<td class="text-center">' . $req_by . '</td>';
			$output .= '<td class="text-center">' . $req_dts . '</td>';
			$output .= '<td class="text-center" style="color:blue;font-weight: 800;">' . $fetch->request_amount . '</td>';
			$output .= '<td class="text-center">' . $fetch->bene_ficiary_name . '</td>';
			$output .= '<td class="text-center">' . $fetch->bene_ficiary_account_number . '</td>';
			$output .= '<td class="text-center" style="color:blue;font-weight: 800;">' . $fetch->debit_account . '</td>';
			$output .= '<td class="text-center" style="color:#006400;font-weight: 800;">' . $fetch->customer_refnum . '</td>';
			$output .= '<td class="text-center">' . $tran_dts . '</td>';
			$output .= '<td class="text-center" style="color:#006400;font-weight: 800;">' . $IBLRefNo . $batch_display . '</td>';
			$output .= '<td class="text-center">' . $fetch->status_code . '</td>';
			$output .= '<td class="text-center">' . $fetch->status_description . '</td>';
			$output .= '<td class="text-center">' . $fetch->payment_mode . '</td>';
			$output .= '<td class="text-center">' . $payment_by . '</td>';
			if ($fetch->debit_account == '409001644785') {
				$output .= '<td class="text-center">';
				$output .= '<a class="btn btn-warning mr-1" onclick="pettyCashRblStatusFunction(\'' . $fetch->IBLRefNo . '\',\'' . $fetch->customer_refnum . '\',\'' . $fetch->payment_mode . '\',\'' . $fetch->request_amount . '\',\'' . $fetch->id . '\')" style="cursor:pointer; font-size:12px">Check Payment Status</a>';
				$output .= '</td>';
			} else if ($fetch->debit_account == '920030057733759') {
				$output .= '<td class="text-center">';
				$output .= '<a class="btn btn-warning mr-1" onclick="pettyCashAxisStatusFunction(\'' . $fetch->customer_refnum . '\',\'' . $fetch->id . '\')" style="cursor:pointer; font-size:12px">Check Payment Status</a>';
				$output .= '</td>';
			} else if ($fetch->debit_account == '61500500000028' || $fetch->debit_account == '61500200000013') {
				$output .= '<td class="text-center">';
				$output .= '<a class="btn btn-warning mr-1" onclick="checkBobstatusfunctionPettyCash(\'' . $fetch->customer_refnum . '\',\'' . $tran_dts . '\',\'' . $fetch->id . '\')" style="cursor:pointer; font-size:12px">Check Payment Status</a>';
				$output .= '</td>';
			} else if ($fetch->debit_account == '120000122419' || $fetch->debit_account == '120001274405' || $fetch->debit_account == '125002084639') { //--canara bank
				$output .= '<td class="text-center">';
				$output .= '<a class="btn btn-warning mr-1" onclick="checkCanara_statusfunctionPettyCash(\'' . $fetch->customer_refnum . '\',\'' . $batch_num . '\',\'' . $external_ref_no . '\',\'' . $IBLRefNo . '\',\'' . $tran_dts . '\',\'' . $fetch->id . '\',\'' . $request_for_data . '\')" style="cursor:pointer; font-size:12px">Check Payment Status</a>';
				$output .= '</td>';
			} else {
				$output .= '<td class="text-center">';
				$output .= '<a class="btn btn-warning mr-1" onclick="checkstatusfunctionPettyCash(\'' . $IBLRefNo . '\',\'' . $customer_id . '\')" style="cursor:pointer; font-size:12px">Check Payment Status</a>';
				$output .= '</td>';
			}
			$output .= '</tr>';
			$i++;
		}
	} else {
		$noRes = "No Records Found";
		$output .= '<tr>';
		$output .= '<td class="text-center" colspan="9">' . $noRes . '</td>';
		$output .= '</tr>';
	}
}
//Pagination 
$end = $limit * $page;
$string = "Showing " . $start + 1 . " to " . $end . " of " . $total_data . " entries";
$output1 .= '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>';
$output1 .= '<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">';
$output1 .= '<div class="pagination-container">';
$output1 .= '<nav>';
$output1 .= '<ul class="pagination">';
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

//If any page you don't want to show pagination
if ($pageName == "") {
	$response["pgHtml"] = '';
} else {
	$response["pgHtml"] = $output1;
}
echo json_encode($response);
