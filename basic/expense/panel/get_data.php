<?php
// Your code goes here...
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
	$payment_type= $_POST['payment_type'];	
	$pcount = $_POST['pcount'];

	$_SESSION['maxRow']=$limit;	
	$_SESSION['pgNum']=$page;
	$_SESSION['payment_type']=$payment_type;

	$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
	$statement = mysqli_query($con, $query);	
	//$statement->execute(); 
	$total_data = mysqli_num_rows($statement);
	$statement = mysqli_query($con, $filter_query);
	// $statement->execute();
	$total_filter_data = mysqli_num_rows($statement);		
	$output ="";
	$output1 ="";

	if ($pageName == "reqforme") {
		// $url = "expense/panel/payreqforme.php";	
        // $menuid = getMenuById($con, $url);	
		
		
		$url1="expense/panel/payreqforme.php";
		$menuid1 = getMenuById($con, $url1);	
		//$menuid = getMenuById($con, $url);
		if ($total_data > 0) {			
			$i = $start + 1;
			while ($fetch = mysqli_fetch_object($statement)) {
				if ($fetch->pay_type == 'Infra') {
					$url = "expense/panel/payment_reqst_by_me/infrapayreqbyme.php";
					$menuid = getMenuById($con, $url);	
				} else if($fetch->pay_type == 'Payment'){
					$url2 = "expense/panel/payment_reqst_by_me/payreqbyme.php";	
					$menuid = getMenuById($con, $url2);
				}	
                $stat = $fetch->is_approve_show;
                $stage_no = $fetch->stg_count_progrs;
                $projectid= $fetch->project_id;
                $subprjectid= $fetch->sub_project_id;
                $requestamt = $fetch->total_amount;
				$payment_mode_status = $fetch->payment_status;
				$bankstats = $fetch->bank_payment_sts;
                $dt = $fetch->created_on;
                $datefomat = getdateformat($con); //D-M-Y
                $dts = date($datefomat, strtotime($dt));
                $table = "exp_pyrq_aprvl_rcrd";
                $fieldname = "exp_pyrq_id";
                $refid = $fetch->id;
                $refcolmn = "approve_status";
                $empid = $fetch->created_by;
				$req_by = $fetch->req_by;
				$req_for = $fetch->req_for;
                $deptid = getdeptid($con, $empid);
                $approver_array=[];
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                $approver_array[] = $employeeid;
                $refid = $fetch->id;
                

				if($payment_type == 'pending') {	
					//$approver_values = explode(',', $approver_array[0]);
					//if (in_array($sessionid, $approver_values)){
						$output .= '<tr>';
							$output .= '<td class="text-center">' . $i . '</td>';
							$output .= '<td class="text-center">' . (!empty($fetch->req_no) ? $fetch->req_no : 'Not Available') . '</td>';
							$output .= '<td class="text-center">';
							$output .= getAllemployeedetails($con, $req_by);
							$output .= '</td>';
							$output .= '<td class="text-center">';
							$output .= getAllemployeedetails($con, $req_for);
							$output .= '</td>';
							$output .= '<td class="text-center">' . (!empty($fetch->total_amount) ? $fetch->total_amount : 'Not Available') . '</td>';
							$output .= '<td class="text-center">' . (!empty($fetch->purpose) ? $fetch->purpose : 'Not Available') . '</td>';
							$output .= '<td class="text-center">' . (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available') . '</td>';
							$output .= '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
							$output .= '<td class="text-center">';
								if ($stat == '0' && $bankstats == '0') {
									$status = 'Request Raised';
									$color = 'color: Orange';
									$output .= '<span style="' . $color . '">' . $status . '</span>';
								} elseif ($stat != '1' && $bankstats == '0') {
									$getfield = "action";
									$status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
									$color = 'color: Red';
									$output .= '<span style="' . $color . '">' . $status . '</span>';
								} elseif ($stat == '1' && $bankstats == '0') {
									$getfield = "action";
									$status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
									$color = 'color: green';
									$status .= "<br><br> First Stage Banking approval pending";
									$output .= '<span style="' . $color . '">' . $status . '</span>';
								} elseif ($stat != '0' && $bankstats != '0') {
									if ($bankstats == '2') {
										$status = 'Second Stage Banking Approval Pending';
									} elseif ($bankstats == '3') {
										$status = 'Third Stage Banking Approval Pending';
									} elseif ($bankstats == '1') {
										$status = 'Banking Approval Approved';
									} elseif ($stat == '6' && $bankstats == '4') {
										$status = 'Reject By First Stage Banking Approver';
									} elseif ($bankstats == '5') {
										$status = 'Reject By Second Stage Banking Approver';
									} elseif ($bankstats == '6') {
										$status = 'Reject By Third Stage Banking Approver';
									}
									$color = 'color: blue';
									$output .= '<span style="' . $color . '">' . $status . '</span>';
								}
							$output .= '</td>';
							$output .= '<td class="text-center">';
								$color = ''; 

								if ($stat == 0 || $stat == 2) {
									$data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid, $table, $fieldname,"aprvr_id", "approve_status", "id", $refid, 'aprvl_stg');
									$color = 'color:Red';
								} else {
									$message = ''; 
									$bankdatat = ''; 

									if ($bankstats == '0' && $stat == '1') {
										$message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
										$bankdatat = 'Banking Approval Pending by Rohit Mallik, Vishwajeet Kumar, Umesh Chandra Rout, Rahul Sharma';
									} elseif ($bankstats == '2') {
										$message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
										$bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
									} elseif ($bankstats == '3') {
										$message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
										$bankdatat = 'Banking Approval Pending by Babita Singh';
									} elseif ($bankstats == '1') {
										$message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
										$bankdatat = 'Banking Approval Approved';
									} elseif ($stat == '6' && $bankstats == '4') {
										$message = '';
										$bankdatat = 'Reject By First Stage Banking Approver';
									} elseif ($stat == '6' && $bankstats == '0') {
										$message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
										$bankdatat = '';
									} elseif ($bankstats == '5') {
										$message = '';
										$bankdatat = 'Reject By Samarendra Sangram Singh';
									} elseif ($bankstats == '6') {
										$message = '';
										$bankdatat = 'Reject By Babita Singh';
									}

									$data = $message . "<br><br><b>" . $bankdatat . "</b>";
									$color = 'color:Green';
								}

								$output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
							$output .= '</td>';
							$output .= '<td class="text-center">';
							// echo $bankstats;exit;
								if ($payment_mode_status!= 0 && $bankstats == 0 && $fetch->is_approve_show == 1){
									//echo "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$fetch->req_no'";
									$msgqr1 = mysqli_query($con, "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$fetch->req_no'");
									$getbank = mysqli_fetch_object($msgqr1);
									$totalCount = $getbank->total;

									if ($totalCount > 0) {
										$status = ($getbank->pay_approval_stat == '2') ? 'payment completed (Assigned)' : (($getbank->pay_approval_stat == '3') ? 'payment in process rejected' : 'payment in process');
										$output .= '<span style="color: Orange;"><b>Online</b></span></br><span style="color: Green; font-weight:800px;"><b>' . $status . '</b></span>';
									} else {
										$output .= '<span style="color: Orange;"><b>Online</b></span></br><span style="color: blue;"><b>Not Yet Started</b></span>';
									}
								} elseif ($payment_mode_status == 0 && $bankstats != 0 && $fetch->is_approve_show == 1) {
									$msgqr2 = mysqli_query($con, "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$fetch->req_no'");
									$getbank2 = mysqli_fetch_object($msgqr2);
									$totalCount2 = $getbank2->total;
								
									if ($totalCount2 > 0) {
										$status = ($getbank2->pay_approval_stat == '2') ? 'payment completed (Assigned)' : 'payment in process';
										$output .= '<span style="color: Orange;"><b>Offline</b></span></br><span style="color: Green; font-weight:800px;"><b>' . $status . '</b></span>';
									} else {
										$output .= '<span style="color: Orange;"><b>Offline</b></span></br><span style="color: blue;"><b>Not Yet Started</b></span>';
									}
								} else {
									$output .= '<span style="color: blue;"><b>Not Yet Started</b></span>';
								}
							$output .= '</td>';    
							$output .= '<td class="text-center">';
							if ($fetch->pay_type == 'Infra') {
								$output .= '<a href="'.SITE_URL.'/basic/expense/panel/payment_reqst_by_me/infraviewpayreq.php?id=' . $fetch->id . '&&menuid='.$menuid1.'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
							} else {
								$output .= '<a href="'.SITE_URL.'/basic/expense/panel/payment_reqst_by_me/viewpayreq.php?id=' . $fetch->id . '&&menuid='.$menuid1.'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
							}     
						$output .= '</td></tr>';
                    	$i++;	      
					//}				                  					        
                } else {				
                    $output .= '<tr>';
                        $output .= '<td class="text-center">' . $i . '</td>';
                        $output .= '<td class="text-center">' . (!empty($fetch->req_no) ? $fetch->req_no : 'Not Available') . '</td>';
                        $output .= '<td class="text-center">';
						$output .= getAllemployeedetails($con, $req_by);
						$output .= '</td>';
						$output .= '<td class="text-center">';
						$output .= getAllemployeedetails($con, $req_for);
						$output .= '</td>';
                        $output .= '<td class="text-center">' . (!empty($fetch->total_amount) ? $fetch->total_amount : 'Not Available') . '</td>';
                        $output .= '<td class="text-center">' . (!empty($fetch->purpose) ? $fetch->purpose : 'Not Available') . '</td>';
						$output .= '<td class="text-center">' . (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available') . '</td>';
                        $output .= '<td class="text-center">' . (!empty( $dts) ?  $dts : 'Not Available') . '</td>';
                        $output .= '<td class="text-center">';
							if ($stat == '0' && $bankstats == '0') {
								$status = 'Request Raised';
								$color = 'color: Orange';
								$output .= '<span style="' . $color . '">' . $status . '</span>';
							} elseif ($stat != '1' && $bankstats == '0') {
								$getfield = "action";
								$status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
								$color = 'color: Red';
								$output .= '<span style="' . $color . '">' . $status . '</span>';
							} elseif ($stat == '1' && $bankstats == '0') {
								$getfield = "action";
								$status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
								$color = 'color: green';
								$status .= "<br><br> First Stage Banking approval pending";
								$output .= '<span style="' . $color . '">' . $status . '</span>';
							} elseif ($stat != '0' && $bankstats != '0') {
								if ($bankstats == '2') {
									$status = 'Second Stage Banking Approval Pending';
								} elseif ($bankstats == '3') {
									$status = 'Third Stage Banking Approval Pending';
								} elseif ($bankstats == '1') {
									$status = 'Banking Approval Approved';
								} elseif ($stat == '6' && $bankstats == '4') {
									$status = 'Reject By First Stage Banking Approver';
								} elseif ($bankstats == '5') {
									$status = 'Reject By Second Stage Banking Approver';
								} elseif ($bankstats == '6') {
									$status = 'Reject By Third Stage Banking Approver';
								}
								$color = 'color: blue';
								$output .= '<span style="' . $color . '">' . $status . '</span>';
							}
						$output .= '</td>';
                        $output .= '<td class="text-center">';
							$color = ''; 

							if ($stat == 0 || $stat == 2) {
								$data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid, $table, $fieldname,"aprvr_id", "approve_status", "id", $refid, 'aprvl_stg');
								
								$color = 'color:Red';
							} else {
								$message = ''; 
								$bankdatat = ''; 

								if ($bankstats == '0' && $stat == '1') {
									$message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
									$bankdatat = 'Banking Approval Pending by Rohit Mallik, Vishwajeet Kumar, Umesh Chandra Rout, Rahul Sharma';
								} elseif ($bankstats == '2') {
									$message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
									$bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
								} elseif ($bankstats == '3') {
									$message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
									$bankdatat = 'Banking Approval Pending by Babita Singh';
								} elseif ($bankstats == '1') {
									$message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
									$bankdatat = 'Banking Approval Approved';
								} elseif ($stat == '6' && $bankstats == '4') {
									$message = '';
									$bankdatat = 'Reject By First Stage Banking Approver';
								} elseif ($stat == '6' && $bankstats == '0') {
									$message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
									$bankdatat = '';
								} elseif ($bankstats == '5') {
									$message = '';
									$bankdatat = 'Reject By Samarendra Sangram Singh';
								} elseif ($bankstats == '6') {
									$message = '';
									$bankdatat = 'Reject By Babita Singh';
								}

								$data = $message . "<br><br><b>" . $bankdatat . "</b>";
								$color = 'color:Green';
							}

							$output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
						$output .= '</td>';
						$output .= '<td class="text-center">';
						// echo $bankstats;exit;
							if ($payment_mode_status!= 0 && $bankstats == 0 && $fetch->is_approve_show == 1){
								//echo "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$fetch->req_no'";
								$msgqr1 = mysqli_query($con, "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$fetch->req_no'");
								$getbank = mysqli_fetch_object($msgqr1);
								$totalCount = $getbank->total;

								if ($totalCount > 0) {
									$status = ($getbank->pay_approval_stat == '2') ? 'payment completed (Assigned)' : (($getbank->pay_approval_stat == '3') ? 'payment in process rejected' : 'payment in process');
									$output .= '<span style="color: Orange;"><b>Online</b></span></br><span style="color: Green; font-weight:800px;"><b>' . $status . '</b></span>';
								} else {
									$output .= '<span style="color: Orange;"><b>Online</b></span></br><span style="color: blue;"><b>Not Yet Started</b></span>';
								}
							} elseif ($payment_mode_status == 0 && $bankstats != 0 && $fetch->is_approve_show == 1) {
								$msgqr2 = mysqli_query($con, "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$fetch->req_no'");
								$getbank2 = mysqli_fetch_object($msgqr2);
								$totalCount2 = $getbank2->total;
							
								if ($totalCount2 > 0) {
									$status = ($getbank2->pay_approval_stat == '2') ? 'payment completed (Assigned)' : 'payment in process';
									$output .= '<span style="color: Orange;"><b>Offline</b></span></br><span style="color: Green; font-weight:800px;"><b>' . $status . '</b></span>';
								} else {
									$output .= '<span style="color: Orange;"><b>Offline</b></span></br><span style="color: blue;"><b>Not Yet Started</b></span>';
								}
							} else {
								$output .= '<span style="color: blue;"><b>Not Yet Started</b></span>';
							}
						$output .= '</td>';  
                        $output .= '<td class="text-center">';
						if ($fetch->pay_type == 'Infra') {
							$output .= '<a href="'.SITE_URL.'/basic/expense/panel/payment_reqst_by_me/infraviewpayreq.php?id=' . $fetch->id . '&&menuid='.$menuid1.'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
						} else {
							$output .= '<a href="'.SITE_URL.'/basic/expense/panel/payment_reqst_by_me/viewpayreq.php?id=' . $fetch->id . '&&menuid='.$menuid1.'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
						}                   
                    $output .= '</td></tr>';
                    $i++;	
                }                                
			}
			if ($i == 1 || $i == 0 ) {
				$output .= '<tr>';
				$output .= '<td class="text-center"  colspan="6"><b style="color:red;">No Record Found</b></td>';
				$output .= '</tr>';
			}
        } else {
			
            $output .= '<tr>';
            $output .= '<td class="text-center" colspan="8"><b style="color:red;text-align:center">No Record Found</b></td>';
            $output .= '</tr>';
        }
	}
	//Pagination  
	if($payment_type == 'pending'){
		$end = $limit * $page;
		$string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";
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
	if($pageName == "PTI Apprv")
	{
		$response["pgHtml"] = '';
	}
	else{$response["pgHtml"] = $output1;}
	echo json_encode($response);
?>