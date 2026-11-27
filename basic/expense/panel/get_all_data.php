<?php
    require_once('../../auth.php');
	require_once('../../config.php');
	include_once('../../approvalmatrixfunction.php');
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
    $paymentaprl_type = $_POST['paymentaprl_type'];
    $pcount = $_POST['pcount'];

	$_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;
    $_SESSION['paymentaprl_type'] = $paymentaprl_type;


	$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
    $statement = mysqli_query($con, $query);
    //$statement->execute(); 
    $total_data = mysqli_num_rows($statement);

    $statement = mysqli_query($con, $filter_query);
    //$statement->execute();
    $total_filter_data = mysqli_num_rows($statement);

    $output = "";
    $output1 = "";

	if ($pageName == "paymentappr"){
		if($paymentaprl_type == 'hold'){
			$url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
			$menuid = getMenuById($con, $url);
			
			$menuurl2 = 'expense/panel/exp_payapproval.php';
			$menuid2 = getMenuById($con, $menuurl2);

			if ($total_data > 0){
				$i = $start + 1;
				$payAry = array();
				$statement = mysqli_query($con, $query);
				while ($fetch = mysqli_fetch_object($statement)){
					$stat = $fetch->is_approve_show;
					$stage_no = $fetch->stg_count_progrs;
					$projectid = $fetch->project_id;
					$subprjectid = $fetch->sub_project_id;
					$requestamt = $fetch->total_amount;
					$dt = $fetch->created_on;
					$datefomat = getdateformat($con); //D-M-Y
					$dts = date($datefomat, strtotime($dt));
					$table = "exp_pyrq_aprvl_rcrd";
					$fieldname = "exp_pyrq_id";
					$refid = $fetch->id;
					$refcolmn = "approve_status";
					$empid = $fetch->created_by;
					$req_by = $fetch->req_by;
					$deptid = getdeptid($con, $empid);
					
					$stage_nm = "aprvl_stg";
                    $getfield_id = "aprvr_id";
                    $orgn_id = "prj_org_id";
                    $group_id_nm = "group_id";
                    $tblid = 'id';
                    $main_table_nm = 'exp_payment_request'; // main
                    $main_table_stat_nm = 'is_approve_show'; // main
                    $main_table_stg_nm = 'stg_count_progrs'; // main
                    
                    $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                    $hist_status = getDbResult($con, $refcolmn, $table, $where);
                    $group_id = getDbResult($con,$group_id_nm , $table, $where);
					
					$approver_array = [];
					$employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id,$group_id_nm,$group_id);
					$approver_array[] = $employeeid;

					$sqlqwerty = mysqli_query($con, "SELECT x.`req_by`, a.`fullname` FROM `exp_payment_request` x, `mstr_emp` a WHERE x.req_by = a.id AND x.req_by = '$req_by'");
					$fetchqwerty = mysqli_fetch_object($sqlqwerty);
					$req_by_name = $fetchqwerty ? $fetchqwerty->fullname : 'Not Available';
					if ($stat == 0) {
						$status = 'Request Raised';
					} else {
						$getfield = "action";
						$status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
					}
					if ($stat == 0 || $stat == 2) {
						$data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid,'exp_pyrq_aprvl_rcrd','exp_pyrq_id','aprvr_id','approve_status','id',$fetch->id, $stage_nm, $orgn_id,$group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
						$color1 = 'color:Red';
					} else {
						$data = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
						$color1 = 'color:Green';
					}

					$SpStatusFun = getStsandStsdtlsStyle($status);
					$ststyle = $SpStatusFun['ststyle'];
					$stsbatch = $SpStatusFun['stsbatch'];
					$detststyle = $SpStatusFun['detststyle'];

					$payapaRy = array(
						'sl' => $i,
						'reqno' => !empty($fetch->req_no) ? $fetch->req_no : 'Not Available',
						'req_by' => $req_by_name,
						'req_for' => !empty($fetch->fullname) ? $fetch->fullname : 'Not Available',
						'total_amount' => !empty($fetch->total_amount) ? $fetch->total_amount : 'Not Available',
						'pname' => !empty($fetch->pname) ? $fetch->pname : 'Not Available',
						'organisation' => !empty($fetch->organisation) ? $fetch->organisation : 'Not Available',
						'dept_name' => !empty($fetch->dept_name) ? $fetch->dept_name : 'Not Available',
						'purpose' => !empty($fetch->purpose) ? $fetch->purpose : 'Not Available',
						'dts' => !empty($dts) ? $dts : 'Not Available',
						'stname' => $status,
						'ststyle' => $ststyle,
						'stsbatch' => $stsbatch,
						'detststyle' => $detststyle,
						'data' => !empty($data) ? $data : 'Not Available',
						'payid' => $fetch->id
					);
	
					$output .= '<tr>';
						$output .= '<td class="text-center">' . $i . '</td>';
						$output .= '<td class="text-center">' . $payapaRy['reqno'] . '</td>';
						$output .= '<td class="text-center">' . $payapaRy['req_by'] . '</td>';
						$output .= '<td class="text-center">' . $payapaRy['req_for'] . '</td>';
						$output .= '<td class="text-center">' . $payapaRy['total_amount'] . '</td>';
						$output .= '<td class="text-center">' . $payapaRy['pname'] . '</td>';
						$output .= '<td class="text-center">' . $payapaRy['organisation'] . '</td>';
						$output .= '<td class="text-center">' . $payapaRy['dept_name'] . '</td>';
						$output .= '<td class="text-center">' . $payapaRy['purpose'] . '</td>';
						$output .= '<td class="text-center">' . $payapaRy['dts'] . '</td>';
						$output .= '<td class="text-center fw-bold"><span class="' . $payapaRy['stsbatch'] . ' ' . $payapaRy['ststyle'] . '" style="width:100%">'  . $payapaRy['stname'] . '</span></td>';
						$output .= '<td class="text-center ' . $payapaRy['detststyle'] . '">' . $payapaRy['data'] . '</td>';
						$output .= '<td class="text-center">';
						$output .= '<a href="'.SITE_URL.'/basic/expense/panel/payment_reqst_by_me/viewpayreq.php?id=' . $pay['payid'] . '&&menuid='.$menuid2.'" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i>View</a>';
						$output .= '</td>';
					$output .= '</tr>';
					$i++;
				}
			}else {
				$output .= '<tr align="center"><td colspan="10"><b style="color:red;">" No Record Found! "</b></td></tr>';
			}
		}else{
			$url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
			$menuid = getMenuById($con, $url);
			
			$menuurl2 = 'expense/panel/exp_payapproval.php';
			$menuid2 = getMenuById($con, $menuurl2);
			if ($total_data > 0) {
				$i = $start + 1;
				$payAry = array();
				$statement = mysqli_query($con, $query);
				while ($fetch = mysqli_fetch_object($statement)) {
					$stat = $fetch->is_approve_show;
					$stage_no = $fetch->stg_count_progrs;
					$projectid = $fetch->project_id;
					$subprjectid = $fetch->sub_project_id;
					$requestamt = $fetch->total_amount;
					$dt = $fetch->created_on;
					$datefomat = getdateformat($con); //D-M-Y
					$dts = date($datefomat, strtotime($dt));
					$table = "exp_pyrq_aprvl_rcrd";
					$fieldname = "exp_pyrq_id";
					$refid = $fetch->id;
					$refcolmn = "approve_status";
					$empid = $fetch->created_by;
					$req_by = $fetch->req_by;
					$deptid = getdeptid($con, $empid);
					
    				$stage_nm = "aprvl_stg";
                    $getfield_id = "aprvr_id";
                    $orgn_id = "prj_org_id";
                    $group_id_nm = "group_id";
                    $tblid = 'id';
                    $main_table_nm = 'exp_payment_request'; // main
                    $main_table_stat_nm = 'is_approve_show'; // main
                    $main_table_stg_nm = 'stg_count_progrs'; // main 
                    
                    $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                    $hist_status = getDbResult($con, $refcolmn, $table, $where);
                    $group_id = getDbResult($con,$group_id_nm , $table, $where);
					
					$approver_array = [];
					$employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id,$group_id_nm,$group_id);
					$approver_array[] = $employeeid;
					
					
					$sqlqwerty = mysqli_query($con, "SELECT x.`req_by`, a.`fullname` FROM `exp_payment_request` x, `mstr_emp` a WHERE x.req_by = a.id AND x.req_by = '$req_by'");
					$fetchqwerty = mysqli_fetch_object($sqlqwerty);
					$req_by_name = $fetchqwerty ? $fetchqwerty->fullname : 'Not Available';
		
					if ($stat == 0) {
						$status = 'Request Raised';
					} else {
						$getfield = "action";
						$status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
					}
					if ($stat == 0 || $stat == 2) {
						$data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid,'exp_pyrq_aprvl_rcrd','exp_pyrq_id','aprvr_id','approve_status','id',$fetch->id, $stage_nm, $orgn_id,$group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
						$color1 = 'color:Red';
					} else {
						$data = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
						$color1 = 'color:Green';
					}
		
					$SpStatusFun = getStsandStsdtlsStyle($status);
					$ststyle = $SpStatusFun['ststyle'];
					$stsbatch = $SpStatusFun['stsbatch'];
					$detststyle = $SpStatusFun['detststyle'];
					
					// if ($_POST['tab_tabid'] == 'pending') {
						$approver_values = explode(',', $approver_array[0]);
						if (in_array($sessionid, $approver_values)) {
							$payapaRy = array(
								'sl' => $i,
								'reqno' => !empty($fetch->req_no) ? $fetch->req_no : 'Not Available',
								'req_by' => $req_by_name,
								'req_for' => !empty($fetch->fullname) ? $fetch->fullname : 'Not Available',
								'total_amount' => !empty($fetch->total_amount) ? $fetch->total_amount : 'Not Available',
								'pname' => !empty($fetch->pname) ? $fetch->pname : 'Not Available',
								'organisation' => !empty($fetch->organisation) ? $fetch->organisation : 'Not Available',
								'dept_name' => !empty($fetch->dept_name) ? $fetch->dept_name : 'Not Available',
								'purpose' => !empty($fetch->purpose) ? $fetch->purpose : 'Not Available',
								'dts' => !empty($dts) ? $dts : 'Not Available',
								'stname' => $status,
								'ststyle' => $ststyle,
								'stsbatch' => $stsbatch,
								'detststyle' => $detststyle,
								'data' => !empty($data) ? $data : 'Not Available',
								'payid' => $fetch->id
							);
							$payAry[] = $payapaRy;
						}
					//}
					$i++;
				}
				$total_data = count($payAry);
				$ir = ($start + 1);
				for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
					$pay = $payAry[$i];
					$output .= '<tr>';
						$output .= '<td class="text-center">' . $ir . '</td>';
						$output .= '<td class="text-center">' . $pay['reqno'] . '</td>';
						$output .= '<td class="text-center">' . $pay['req_by'] . '</td>';
						$output .= '<td class="text-center">' . $pay['req_for'] . '</td>';
						$output .= '<td class="text-center">' . $pay['total_amount'] . '</td>';
						$output .= '<td class="text-center">' . $pay['pname'] . '</td>';
						$output .= '<td class="text-center">' . $pay['organisation'] . '</td>';
						$output .= '<td class="text-center">' . $pay['dept_name'] . '</td>';
						$output .= '<td class="text-center">' . $pay['purpose'] . '</td>';
						$output .= '<td class="text-center">' . $pay['dts'] . '</td>';
						$output .= '<td class="text-center fw-bold"><span class="' . $pay['stsbatch'] . ' ' . $pay['ststyle'] . '" style="width:100%">'  . $pay['stname'] . '</span></td>';
						$output .= '<td class="text-center ' . $pay['detststyle'] . '">' . $pay['data'] . '</td>';
						$output .= '<td class="text-center">';
						$output .= '<a href="'.SITE_URL.'/basic/expense/panel/payment_reqst_by_me/viewpayreq.php?id=' . $pay['payid'] . '&&menuid='.$menuid2.'" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i>View</a>';
						$output .= '</td>';
					$output .= '</tr>';
					$ir++;
				}
				if (count($payAry) == 0) {
					$output .= '<tr align="center"><td colspan="10"><b style="color:red;">" No Record Found! "</b></td></tr>';
				}
			}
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
	$response["pgHtml"] = $output1;
	echo json_encode($response);
?>
