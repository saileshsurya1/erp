<?php
	require_once('../../../auth.php');
	require_once('../../../config.php');
	include_once('../../../approvalmatrixfunction.php');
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
	if ($pageName == "reqByme") {
		$url = "expense/panel/payment_reqst_by_me/payreqbyme.php";	
        $menuid = getMenuById($con, $url);	
		if ($total_data > 0) {			
			$i = $start + 1;
			while ($fetch = mysqli_fetch_object($statement)) {	
                $stat = $fetch->is_approve_show;
                $stage_no = $fetch->stg_count_progrs;
                $projectid= $fetch->project_id;
                $subprjectid= $fetch->sub_project_id;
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
                $getfield_id = 'aprvr_id';
                $stage_nm = 'aprvl_stg';
                $orgn_id = $fetch->prj_org_id;
                $group_id_nm = "group_id";
                $tblid = 'id';
                $where = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con,$group_id_nm , $table, $where);
                $statuscol = "approve_status";
                $main_table_nm = 'exp_payment_request';
                $main_table_stat_nm = 'is_approve_show';
                $main_table_stg_nm = 'stg_count_progrs';
                $hist_status = getDbResult($con, $statuscol, $table, $where);
                $approver_array=[];
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid,$table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id,$group_id_nm,$group_id);
                $approver_array[] = $employeeid;
                if ($stat == 0) {
                    $status = 'Request Raised';
                    //$color = 'color:orange';
                } else {
                    $getfield = "action";
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    //$color = 'color:green';
                }
                if ($stat == 0 || $stat == 2) {
                    
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id,$group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                    $color1 = 'color:Red';
                } else {
                    $data = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id','approve_status');
                    $color1 = 'color:Green';
                }
                //emergency request row color
				if($fetch->emergency_pay == '1'){
					$clas_egy = 'emgncy';
					$payment_type = 'Urgent';
				}else{
					$clas_egy = '';
					$payment_type = 'Normal';
				}
				if($payment_type == 'pending') {	
					//$approver_values = explode(',', $approver_array[0]);
					//if (in_array($sessionid, $approver_values)){
						$output .= '<tr class="'.$clas_egy.'">';
							$output .= '<td class="text-center">' . $i . '</td>';
							$output .= '<td class="text-center">' . (!empty($fetch->req_no) ? $fetch->req_no : 'Not Available') . '</td>';
							$output .= '<td class="text-center">';
								$sqlqwerty=mysqli_query($con,"SELECT x.`req_by`,a.`fullname`  FROM `exp_payment_request` x, `mstr_emp` a WHERE  x.req_by =a.id AND x.req_by ='$req_by'");
								$fetchqwerty = mysqli_fetch_object($sqlqwerty);
								if ($fetchqwerty){
									$output .= $fetchqwerty->fullname;
								}
							$output .= '</td>';
							$output .= '<td class="text-center">' . (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available') . '</td>';
							$output .= '<td class="text-center">' . (!empty($fetch->total_amount) ? $fetch->total_amount : 'Not Available') . '</td>';
							$output .= '<td class="text-center">' . (!empty($fetch->purpose) ? $fetch->purpose : 'Not Available') . '</td>';
							$output .= '<td class="text-center">' . (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available') . '</td>';
							$output .= '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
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
									$output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status .  '</span>';
								}
							$output .= '</td>';
							$output .= '<td class="text-center"><font color="' . $color1 . '">' . (!empty($data) ? $data : 'Not Available') . '</font></td><td class="text-center">'.$payment_type.'</td>';    
							$output .= '<td class="text-center">';
							if (($fetch->is_approve_show == '0' || $fetch->is_approve_show == '3') && $fetch->req_by == $sessionid) {
								$output .= '<a href="addpaymentrequest.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a>';
							}					
							$output .= '<a href="viewpayreq.php?id=' . $fetch->id . '&&menuid='.$menuid.'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
						$output .= '</td></tr>';
                    	$i++;	      
					//}				                  					        
                } else {				
                    $output .= '<tr class="'.$clas_egy.'">';
                        $output .= '<td class="text-center">' . $i . '</td>';
                        $output .= '<td class="text-center">' . (!empty($fetch->req_no) ? $fetch->req_no : 'Not Available') . '</td>';
                        $output .= '<td class="text-center">';
							$sqlqwerty=mysqli_query($con,"SELECT x.`req_by`,a.`fullname`  FROM `exp_payment_request` x, `mstr_emp` a WHERE  x.req_by =a.id AND x.req_by ='$req_by'");
							$fetchqwerty = mysqli_fetch_object($sqlqwerty);
							if ($fetchqwerty){
								$output .= $fetchqwerty->fullname;
							}
                        $output .= '</td>';
                        $output .= '<td class="text-center">' . (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available') . '</td>';
                        $output .= '<td class="text-center">' . (!empty($fetch->total_amount) ? $fetch->total_amount : 'Not Available') . '</td>';
                        $output .= '<td class="text-center">' . (!empty($fetch->purpose) ? $fetch->purpose : 'Not Available') . '</td>';
						$output .= '<td class="text-center">' . (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available') . '</td>';
                        $output .= '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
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
								$output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status .  '</span>';
							}
                        $output .= '</td>';
                        $output .= '<td class="text-center"><font color="' . $color1 . '">' . (!empty($data) ? $data : 'Not Available') . '</font></td><td class="text-center">'.$payment_type.'</td>';  
                        $output .= '<td class="text-center">';
						if (($fetch->is_approve_show == '0' || $fetch->is_approve_show == '3') && $fetch->req_by == $sessionid && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) {
							$output .= '<a href="addpaymentrequest.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a>';
						}					
						$output .= '<a href="viewpayreq.php?id=' . $fetch->id . '&&menuid='.$menuid.'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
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

