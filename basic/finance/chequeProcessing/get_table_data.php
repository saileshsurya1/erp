<?php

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
	$cheque_type= $_POST['cheque_type'];	
	$pcount = $_POST['pcount'];
	$_SESSION['maxRow']=$limit;
	$_SESSION['pgNum']=$page;
	$_SESSION['cheque_type']=$cheque_type;
	$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
	$statement = mysqli_query($con, $query);
	//$statement->execute(); 
	$total_data = mysqli_num_rows($statement);
	$statement = mysqli_query($con, $filter_query);
	// $statement->execute();
	$total_filter_data = mysqli_num_rows($statement);	
	$output ="";
	$output1 ="";

	if ($pageName == "chequerequest") {
		$url = "finance/chequeProcessing/cheqrequestlist.php";
		$menuid = getMenuById($con, $url);		
		if ($total_data > 0) {
			$i = $start + 1;
			while ($fetch = mysqli_fetch_object($statement)) {
				$stat = $fetch->aprvl_status;				
				$stage_no = $fetch->stage_no;				
				$dt = $fetch->created_on;				
				$datefomat = getdateformat($con); //D-M-Y
				$dts = date($datefomat, strtotime($dt));
				$table = "chq_rqentry_aprvl";
				$fieldname = "parent_id";
				$refid = $fetch->id;				
				$refcolmn = "approve_status";				
				$empid = $fetch->created_by;
				$deptid = getdeptid($con, $empid);
				$approver_array=[];	
				$employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
				
				$approver_array[] = $employeeid;				
				if ($stat == 0) {
					$status = 'Request Raised';					
				} else {
					$getfield = "remark";
					$status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
				}
				if ($stat == 0 || $stat == 2) {
					$data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
					$color1 = 'color:Red';
				} else {
					$data = statuswithother($con, 'chq_rqentry_aprvl', 'parent_id', $fetch->id, $stat, 'created_by');
					$color1 = 'color:Green';
				}				
				if ($cheque_type == 'pending') {					
					$approver_values = explode(',', $approver_array[0]);					
					if (in_array($sessionid, $approver_values)) {						
						$output .= '<tr>';
						$output .= '<td class="text-center">' . $i . '</td>';
						$output .= '<td class="text-center">' . (!empty($fetch->entrydate) ? $fetch->entrydate : 'Not Available') . '</td>';
						$output .= '<td class="text-center">' . (!empty($fetch->chquniqnm) ? $fetch->chquniqnm : 'Not Available') . '</td>';
						$output .= '<td class="text-center">' . (!empty($fetch->propstyp) && $fetch->propstyp == '1' ? "SUPPLY" : (
						$fetch->prpsnm == 0 ? "OTHERS(SPECIFY DETAILS)" :
						($fetch->prpsnm == 2 ? "Insurance" :
						($fetch->prpsnm == 3 ? "Finance" :
						($fetch->prpsnm == 4 ? "New account Opening" :
						($fetch->prpsnm == 5 ? "For Unsecured Loan" :
						($fetch->prpsnm == 6 ? "DD" :
						($fetch->prpsnm == 7 ? "FD" :
						($fetch->prpsnm == 8 ? "Vendor" :
						($fetch->prpsnm == 9 ? "Transporter" :
						($fetch->prpsnm == 10 ? "Employee" : ""))))))))))) . '</td>';

						$output .= '<td class="text-center">';

							if ($fetch->propstyp == '1') {
								$prjnm = mysqli_query($con, "SELECT x.chq_rqentryid, x.project, y.id, y.pname FROM chq_rqentry_apnd x, prj_project y WHERE x.project = y.id AND x.chq_rqentryid = '$fetch->id' ORDER BY x.project ASC ");
								if ($prjnm) {
									if (mysqli_num_rows($prjnm) > 0) {
										$output .= '<ul>'; // Start the list
										while ($row = mysqli_fetch_object($prjnm)) { 
											$output .= '<li>' . $row->pname . '</li>';
										}
										$output .= '</ul>'; // End the list
									} else {
										$output .= 'Not Available';
									}
								} else {
									$output .= 'Query Failed';
								}
							} elseif ($fetch->propstyp != '1' && $fetch->id == "") {
								$output .= 'NA';
							} else {
								$prjnm = mysqli_query($con, "SELECT pname FROM prj_project WHERE id='$fetch->prjct'");
								if ($prjnm) {
									if (mysqli_num_rows($prjnm) > 0) {
										$prjdetl = mysqli_fetch_object($prjnm);
										$output .= $prjdetl->pname;
									} else {
										$output .= 'Not Available'; // Display "Not Available" if no project data is found
									}
								} else {
									$output .= 'Query Failed';
								}
							}

						$output .= '</td>';


						$output .= '<td class="text-center">'; 

						if ($fetch->propstyp != '1') {
							$output .= $fetch->prtyother;
						} else { 
							$splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
							$fthsplr = mysqli_fetch_object($splrqr);
							$output .= $fthsplr->supplier_name;
						} 

						$output .= '</td>';
						$output .= '<td class="text-center">' . (!empty($fetch->chqtyp) ? $fetch->chqtyp : 'Not Available') . '</td>';						

						$output .= '<td class="text-center">' . (!empty($fetch->amount) ? $fetch->amount : 'Not Available') . '</td>'; 

						$output .= '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';

						$output .= '<td class="text-center">' . (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available') . '</td>';
						$output .= '<td class="text-center">';

							if ($stat == '0') {
								$output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100; padding: 3px; display: inline-block; max-width: 100px; overflow: hidden; text-overflow: ellipsis;">' . $status . '</span>';
							} elseif ($stat == '6') {
								$output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';
							} elseif ($stat == '3') {
								$output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';
							} elseif ($stat == '1') {
								$output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';
							} else {
								$output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';
							}

							$output .= '</td>';
						$output .= '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
						$output .= '<td class="text-center">';
					
						if (($fetch->aprvl_status == '0' || $fetch->aprvl_status == '3') && $fetch->created_by == $sessionid) {
							$output .= '<a href="cheqrequestentry.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a>';
						}					
						$output .= '<a href="chqentryview.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
						$output .= '</td></tr>';		
						$i++;
					}
				} else {
					$output .= '<tr>';
						$output .= '<td class="text-center">' . $i . '</td>';
						$output .= '<td class="text-center">' . (!empty($fetch->entrydate) ? $fetch->entrydate : 'Not Available') . '</td>';
						$output .= '<td class="text-center">' . (!empty($fetch->chquniqnm) ? $fetch->chquniqnm : 'Not Available') . '</td>';

						$output .= '<td class="text-center">' . (!empty($fetch->propstyp) && $fetch->propstyp == '1' ? "SUPPLY" : (
						$fetch->prpsnm == 0 ? "OTHERS(SPECIFY DETAILS)" :
						($fetch->prpsnm == 2 ? "Insurance" :
						($fetch->prpsnm == 3 ? "Finance" :
						($fetch->prpsnm == 4 ? "New account Opening" :
						($fetch->prpsnm == 5 ? "For Unsecured Loan" :
						($fetch->prpsnm == 6 ? "DD" :
						($fetch->prpsnm == 7 ? "FD" :
						($fetch->prpsnm == 8 ? "Vendor" :
						($fetch->prpsnm == 9 ? "Transporter" :
						($fetch->prpsnm == 10 ? "Employee" : ""))))))))))) . '</td>';

						$output .= '<td class="text-center">';

							if ($fetch->propstyp == '1') {
								$prjnm = mysqli_query($con, "SELECT x.chq_rqentryid, x.project, y.id, y.pname FROM chq_rqentry_apnd x, prj_project y WHERE x.project = y.id AND x.chq_rqentryid = '$fetch->id' ORDER BY x.project ASC ");
								if ($prjnm) {
									if (mysqli_num_rows($prjnm) > 0) {
										$output .= '<ul>'; // Start the list
										while ($row = mysqli_fetch_object($prjnm)) { 
											$output .= '<li>' . $row->pname . '</li>';
										}
										$output .= '</ul>'; // End the list
									} else {
										$output .= 'Not Available';
									}
								} else {
									$output .= 'Query Failed';
								}
							} elseif ($fetch->propstyp != '1' && $fetch->id == "") {
								$output .= 'NA';
							} else {
								$prjnm = mysqli_query($con, "SELECT pname FROM prj_project WHERE id='$fetch->prjct'");
								if ($prjnm) {
									if (mysqli_num_rows($prjnm) > 0) {
										$prjdetl = mysqli_fetch_object($prjnm);
										$output .= $prjdetl->pname;
									} else {
										$output .= 'Not Available'; // Display "Not Available" if no project data is found
									}
								} else {
									$output .= 'Query Failed';
								}
							}

						$output .= '</td>';

						$output .= '<td class="text-center">'; 

						if ($fetch->propstyp != '1') {
							$output .= $fetch->prtyother;
						} else { 
							$splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
							$fthsplr = mysqli_fetch_object($splrqr);
							$output .= $fthsplr->supplier_name;
						} 

						$output .= '</td>';
						$output .= '<td class="text-center">' . (!empty($fetch->chqtyp) ? $fetch->chqtyp : 'Not Available') . '</td>';						

						$output .= '<td class="text-center">' . (!empty($fetch->amount) ? $fetch->amount : 'Not Available') . '</td>';

						$output .= '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';

						$output .= '<td class="text-center">' . (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available') . '</td>';
						$output .= '<td class="text-center">';

							if ($stat == '0') {
								$output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100; padding: 3px; display: inline-block; max-width: 100px; overflow: hidden; text-overflow: ellipsis;">' . $status . '</span>';
							} elseif ($stat == '6') {
								$output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';
							} elseif ($stat == '3') {
								$output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';
							} elseif ($stat == '1') {
								$output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';
							} else {
								$output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';
							}

							$output .= '</td>';
						$output .= '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
						$output .= '<td class="text-center">';
					
						if (($fetch->aprvl_status == '0' || $fetch->aprvl_status == '3') && $fetch->created_by == $sessionid) {
							$output .= '<a href="cheqrequestentry.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a>';
						}					
						$output .= '<a href="chqentryview.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
						$output .= '</td></tr>';	
						$i++;
				}
	
			}
			if ($i == 1 || $i == 0 ) {
				$output .= '<tr>';
				$output .= '<td class="text-center"  colspan="6"><b style="color:red;">No Record Found</b></td>';
				$output .= '</tr>';
			}
		}
		else  {
			$output .= '<tr>';
			$output .= '<td class="text-center"  colspan="8"><b style="color:red;>No Record Found</b></td>';
			$output .= '</tr>';
		}

	}
	
	//Pagination 
	if($cheque_type == 'pending'){
		$end = $limit * $page;
		$string = "Showing ". $start ." to ". $end ." of ". $pcount ." entries";
	}else{
		$end = $limit * $page;	
		$string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";
	}
	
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
	if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
	else{$response["pgHtml"] = $output1;}
	echo json_encode($response);
?>