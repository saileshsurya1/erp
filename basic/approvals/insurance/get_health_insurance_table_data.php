<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
?>

<?php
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
    $response = array();
	$query = $_POST['query'];			
	$pageName = $_POST['pageName'];	
	$health_type= $_POST['health_type'];	
	$pcount = $_POST['pcount'];

    $_SESSION['maxRow']=$limit;	
	$_SESSION['pgNum']=$page;
	$_SESSION['health_type']=$health_type;

    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
	$statement = mysqli_query($con, $query);	
	//$statement->execute(); 
	$total_data = mysqli_num_rows($statement);
	$statement = mysqli_query($con, $filter_query);
	// $statement->execute();
	$total_filter_data = mysqli_num_rows($statement);		
	$output ="";
	$output1 ="";

    if ($health_type == 'pending_tab'){
        $url = "master/insurance/mng_health_ince.php";	
        $menuid = getMenuById($con, $url);

        $menuurl1 = 'approvals/pendingapprovals.php';
    	$menuid1 = getMenuById($con, $menuurl1);

		if ($total_data > 0){
			$i = $start + 1;
			$payAry = array();
			$statement = mysqli_query($con, $query);
			while ($fetch = mysqli_fetch_object($statement)){
				$stat = $fetch->status;
                $stage_no = $fetch->stage_no;
                $uniqueid = $fetch->unique_id;
                $projectid= '';
                $subprjectid= '';
                $requestamt = '';
                $dt = $fetch->created_on;
                $datefomat = getdateformat($con); //D-M-Y
                $dts = date($datefomat, strtotime($dt));
                $table = "health_insurance_hstry_dtls";
                $fieldname = "parent_id";
                $refid = $fetch->id;
                $refcolmn = "approve_status";
                $emply_id = $fetch->emply_id;
                $empid = $fetch->crated_by;
                $deptid = getdeptid($con, $empid);
                $approver_array=[];
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                $approver_array[] = $employeeid;

                if ($stat == 0) {
                    $status = 'Request Raised';
                    //$color = 'color:orange';
                } else {
                    $getfield = "remark";
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    //$color = 'color:green';
                }
                if ($stat == 0 || $stat == 2) {
                    
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                    $color1 = 'color:Red';
                } else {
                    $data = statuswithother($con, 'health_insurance_hstry_dtls', 'parent_id', $fetch->id, $stat, 'created_by');
                    $color1 = 'color:Green';
                }

				$SpStatusFun = getStsandStsdtlsStyle($stat);
				$ststyle = $SpStatusFun['ststyle'];
				$stsbatch = $SpStatusFun['stsbatch'];
				$detststyle = $SpStatusFun['detststyle'];

                $incCompanyId = $fetch->inc_compy_nm; 
                $companyTypeQuery = "SELECT `company_type` FROM `insurance_company_mstr` WHERE `company_id` = $incCompanyId";
                $companyTypeResult = mysqli_query($con, $companyTypeQuery);
        
                $companyName = 'Not Available';  
                if ($companyTypeResult && mysqli_num_rows($companyTypeResult) > 0) {
                    $companyTypeRow = mysqli_fetch_assoc($companyTypeResult);
                    $companyType = $companyTypeRow['company_type'];
        
                    switch ($companyType) {
                        case 'supplier':
                            $tableName = 'prj_supplier';
                            $nameColumn = 'supplier_name';
                            $statusColumn = 'sup_status';
                            break;
                        case 'vendor':
                            $tableName = 'prj_vendor';
                            $nameColumn = 'vendor_name';
                            $statusColumn = 'vendor_status';
                            break;
                        case 'transport':
                            $tableName = 'prj_transport';
                            $nameColumn = 'transport_name';
                            $statusColumn = 'tport_status';
                            break;
                        case 'other':
                            $tableName = 'prj_creditor';
                            $nameColumn = 'companynm';
                            $statusColumn = 'cred_status';
                            break;
                        default:
                            $tableName = '';
                            $nameColumn = '';
                            $statusColumn = '';
                    }
        
                    if (!empty($tableName) && !empty($nameColumn)) {
                        $companyNameQuery = "SELECT `$nameColumn` FROM `$tableName` WHERE `id` = $incCompanyId AND `$statusColumn` = '1'";
                        $companyNameResult = mysqli_query($con, $companyNameQuery);
                        if ($companyNameResult && mysqli_num_rows($companyNameResult) > 0) {
                            $nameRow = mysqli_fetch_assoc($companyNameResult);
                            $companyName = $nameRow[$nameColumn];
                        }
                    }
                }
					
                $sqlqwerty = mysqli_query($con, "SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, p.emply_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN health_insurance p ON p.emply_id = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name = '$emply_id' AND y.status = '1' UNION SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, p.emply_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN health_insurance p ON p.emply_id = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = '$emply_id' AND y.status = '1'");
                $employeeDeptAndPosition = 'Not Available';
                if ($sqlqwerty) {
                    $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                    if ($fetchqwerty) {
                        $employeeDeptAndPosition = $fetchqwerty->name . ' (' . $fetchqwerty->position . ', ' . $fetchqwerty->dept_name . ')';
                    }
                }

				$approver_values = explode(',', $approver_array[0]);
				if (in_array($sessionid, $approver_values)){
					$payapaRy = array(
						'sl' => $i,
                        'emply_id' => $employeeDeptAndPosition,
                        'numof_insuper' => !empty($fetch->numof_insuper) ? $fetch->numof_insuper : 'Not Available',
                        'total_insured_amnt' => !empty($fetch->total_insured_amnt) ? $fetch->total_insured_amnt : 'Not Available',
                        'inc_compy_nm' => $companyName,
                        'incs_num' => !empty($fetch->incs_num) ? $fetch->incs_num : 'Not Available',
                        'incs_st_dt' => !empty($fetch->incs_st_dt) ? $fetch->incs_st_dt : 'Not Available',
                        'incs_exp_dt' => !empty($fetch->incs_exp_dt) ? $fetch->incs_exp_dt : 'Not Available',
                        'dts' => !empty($dts) ? $dts : 'Not Available',
                        'crtby' =>$empid,
                        'created_by' => !empty($fetch->created_by_fullname) ? $fetch->created_by_fullname : 'Not Available',
                        'sts' => $stat,
                        'stname' => $status,
                        'ststyle' => $ststyle,
                        'stsbatch' => $stsbatch,
                        'detststyle' => $detststyle,
                        'data' => !empty($data) ? $data : 'Not Available',
                        'payid' => $fetch->id,
                        'uniqueid_Demo' => $fetch->unique_id
					);
					$payAry[] = $payapaRy;
				}
				$i++;
			}
			$total_data = count($payAry);
			$ir = ($start + 1);
			for ($i = $start; $i < min($start + $limit, $total_data); $i++){
				$pay = $payAry[$i];
				$output .= '<tr>';
                    $output .= '<td class="text-center">' . $ir . '</td>';
                    $output .= '<td class="text-center">' . $pay['emply_id'] . '</td>';
                    $output .= '<td class="text-center">' . $pay['numof_insuper'] . '</td>';
                    $output .= '<td class="text-center">' . $pay['total_insured_amnt'] . '</td>';
                    $output .= '<td class="text-center">' . $pay['inc_compy_nm'] . '</td>';
                    $output .= '<td class="text-center">' . $pay['incs_num'] . '</td>';
                    $output .= '<td class="text-center">' . date('d-m-Y', strtotime($pay['incs_st_dt'])) . '</td>';
                    $output .= '<td class="text-center">' . date('d-m-Y', strtotime($pay['incs_exp_dt'])) . '</td>';
                    $output .= '<td class="text-center">' . $pay['dts'] . '</td>';
                    $output .= '<td class="text-center">' . $pay['created_by'] . '</td>';
                    $output .= '<td class="text-center fw-bold"><span class="' . $pay['stsbatch'] . ' ' . $pay['ststyle'] . '" style="width:100%">'  . $pay['stname'] . '</span></td>';
                    $output .= '<td class="text-center ' . $pay['detststyle'] . '">' . $pay['data'] . '</td>';
					$output .= '<td class="text-center">';
						$output .= '<a href="'.SITE_URL.'/basic/master/insurance/vw_healthincs.php?id=' . $pay['payid'] . '&&menuid='.$menuid1.'&&uniqueid=' . $pay['uniqueid_Demo'] .'" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i>View</a>';
					$output .= '</td>';
				$output .= '</tr>';
				$ir++;

			}
			if (count($payAry) == 0) {
				$output .= '<tr align="center"><td colspan="10"><b style="color:red;">" No Record Found! "</b></td></tr>';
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