<?php
	require_once('../../config.php');
	require_once('../../auth.php');
	include_once('../../approvalmatrixfunction.php');
?>
<?php
	header('Content-Type: application/json');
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
	$pg_type= $_POST['pg_type'];
	$pcount = $_POST['pcount'];

	$_SESSION['maxRow']=$limit;
	$_SESSION['pgNum']=$page;
	$_SESSION['pg_type']=$pg_type;

	$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
	$statement = mysqli_query($con, $query);
	if ($statement === false) {
		error_log('get_dd_table_data.php query failed: ' . mysqli_error($con) . ' SQL: ' . $query);
		echo json_encode(array('tbl' => '<tr><td class="text-center" colspan="14">No Records Found</td></tr>', 'pgHtml' => ''));
		exit;
	}
	//$statement->execute(); 
	$total_data = mysqli_num_rows($statement);

	$statement = mysqli_query($con, $filter_query);
	if ($statement === false) {
		error_log('get_dd_table_data.php filter query failed: ' . mysqli_error($con) . ' SQL: ' . $filter_query);
		echo json_encode(array('tbl' => '<tr><td class="text-center" colspan="14">No Records Found</td></tr>', 'pgHtml' => ''));
		exit;
	}
	//$statement->execute();
	$total_filter_data = mysqli_num_rows($statement);

	$output ="";
	$output1 ="";
	if ($pageName == "mngdd"){
		$url = "finance/security/alldd.php";
  		$menuid = getMenuById($con, $url);

		if ($total_data > 0 ){
			$i = $start + 1;
			 //------------- rani 24-09-2026
			$histrytable   = "fin_dd_enquiry_msgs";
			$history_stage = "stage_no";
			$maxStage      = getmaxStage($con,$histrytable,$history_stage);
			//--------------- rani 24-09-2026


			while ($fetch = mysqli_fetch_object($statement)){
				$stat = $fetch->status;
				$stage_no = $fetch->stage_no;
				$table = "fin_dd_enquiry_msgs";
				$fieldname = "dd_id";
				$refid = $fetch->id;
				$refcolmn = "check_status";
				$dtlsapprovercol = "created_by";
				$tblid = "id";
				$empid = $fetch->created_by;
				$deptid = getdeptid($con, $empid);
				$approver_array=[];	
				$project_id = '';
				$subproj_id = '';
				$request_amount = $fetch->dd_amt;
				$status = 'Request Raised';
				$data = '';
				$color = 'color:green';
				if ($stat == 0 || $stat == 2) {
					$employeeid = getapprover($con, $menuid, $stage_no, $stat,$project_id, $subproj_id, $deptid,$request_amount, $empid);
					$approver_array[] = $employeeid;
					$getfield = "remark";
					$status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
					$data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid);
					$badgeClass = 'badgepending';
					$bgColor = '#fbb10f3d';
					$fontColor = '#cf8e09';
					$color1 = '#e8a807';
				} elseif ($stat == 1) {
					$status = 'Approved';
					$data = statuswithother($con, 'fin_dd_enquiry_msgs', 'dd_id', $fetch->id, $stat, 'created_by', 'check_status');
					$badgeClass = 'badgeapproved';
					$bgColor = '#4ee1043d';
					$fontColor = '#419f0f';
					$color1 = 'primary';
			    } elseif ($stat == 6) {
					$status = 'Reject';
					$data = statuswithother($con,'fin_dd_enquiry_msgs', 'dd_id', $fetch->id, $stat, 'created_by', 'check_status');
					$badgeClass = 'badgecancelled';
					$bgColor = '#f5c0cd';
					$fontColor = '#ed063ed6';
					$color1 = 'red';
			    }
			    elseif ($stat == 4) {
					$status = 'Hold';
					$data = statuswithother($con, 'fin_dd_enquiry_msgs', 'dd_id', $fetch->id, $stat, 'created_by', 'check_status');
					$badgeClass = 'badgereview';
					$bgColor = '#e7e7ff';
					$fontColor = '#696cff';
					$color1 = 'blue';
			    }
			    elseif ($stat == 3) {
					$status = 'Recheck';
					$data = statuswithother($con, 'fin_dd_enquiry_msgs', 'dd_id', $fetch->id, $stat, 'created_by', 'check_status');
					$badgeClass = 'badgereview';
					$bgColor = '#ffbe93';
					$fontColor = '#a74402';
					$color1 = '#fc5603';
			    }
				if ($pg_type == 'pending') {
					$dd_date = $fetch->dd_date;
					$dd_datefomat = getdateformat($con); //D-M-Y
					$dd_dt = date($dd_datefomat, strtotime($dd_date));

					$ddexp_date = $fetch->ddexpr_date;
					$ddexp_datefomat = getdateformat($con); //D-M-Y
					$ddexpr_date = date($ddexp_datefomat, strtotime($ddexp_date));

					$approver_values = explode(',', $approver_array[0]);
					if (in_array($sessionid, $approver_values)) {
						$output .= '<tr>';
                        $output .= '
                        <td class="text-center">' . $i . '</td>';
                        $output .= '<td class="text-center">' . $fetch->pname . '</td>
                        <td class="text-center">' . $fetch->dd_no . '</td>
                        <td class="text-center">' . $dd_dt . '</td>
                        <td class="text-center">' . $ddexpr_date . '</td>
                        <td class="text-center">' . $fetch->dd_amt . '</td>
                        <td class="text-center">' . $fetch->benfry_dd . '</td>
                        <td class="text-center">' . $fetch->pbranch_dd . '</td>
                        <td class="text-center">' . $fetch->dd_banknm . '</td>
                        <td class="text-center">' . $fetch->dd_accntno . '</td>
                        <td class="text-center">' . $fetch->mname . '</td>
                        <td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>
                        <td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>
                        <td class="text-center">';
                        if (($fetch->status == '0' || $fetch->status == '3') && $fetch->created_by == $sessionid) {
							$output .= '<a href="add_dd.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs  mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
						}

						$output .= '<a href="viewdd.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs  mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';

                        $output.= '</td>

                        </tr>';
						
						$i++;
					}
				}else{

					$dd_date = $fetch->dd_date;
					$dd_datefomat = getdateformat($con); //D-M-Y
					$dd_dt = date($dd_datefomat, strtotime($dd_date));

					$ddexp_date = $fetch->ddexpr_date;
					$ddexp_datefomat = getdateformat($con); //D-M-Y
					$ddexpr_date = date($ddexp_datefomat, strtotime($ddexp_date));

					//---------rani 24-09-2026
					$approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $history_stage, $dtlsapprovercol, 'created_on', $refid);
					//---------rani 24-09-2026

					$output .= '<tr>';
                    $output .= '
                    <td class="text-center">' . $i . '</td>';
                    $output .= '<td class="text-center">' . $fetch->pname . '</td>
                    <td class="text-center">' . $fetch->dd_no . '</td>
                    <td class="text-center">' . $dd_dt. '</td>
                    <td class="text-center">' . $ddexpr_date . '</td>
                    <td class="text-center">' . $fetch->dd_amt . '</td>
                    <td class="text-center">' . $fetch->benfry_dd . '</td>
                    <td class="text-center">' . $fetch->pbranch_dd . '</td>
                    <td class="text-center">' . $fetch->dd_banknm . '</td>
                    <td class="text-center">' . $fetch->dd_accntno . '</td>
                    <td class="text-center">' . $fetch->mname . '</td>
                                <td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>
                                <td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
								$output .= getApprover_delay_dynamic_td($approver_array, $maxStage); // rani 24-09-2026
                    $output .= '<td class="text-center">';
                    if (($fetch->status == '0' || $fetch->status == '3') && $fetch->created_by == $sessionid) {
                        $output .= '<a href="add_dd.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs  mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                    }

                    $output .= '<a href="viewdd.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs  mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';

                    $output.= '</td>

                    </tr>';
					
					$i++;
				}
				
			}
		}else{
			$noRes = "No Records Found";
			$output .= '<tr>';
	
			$output .= '<td class="text-center" colspan="13">' . $noRes . '</td>
	
			</tr>';
			
		}
	}
	//Pagination 
	if($pg_type == 'pending'){
		$display_total = (int)$pcount;
		$display_start = $display_total > 0 ? ($start + 1) : 0;
		$end = min($limit * $page, $display_total);
		$string = "Showing ". $display_start ." to ". $end ." of ". $display_total ." entries";
		$total_data = $pcount;
	}else{
		$display_total = (int)$total_data;
		$display_start = $display_total > 0 ? ($start + 1) : 0;
		$end = min($limit * $page, $display_total);
		$string = "Showing ". $display_start ." to ". $end ." of ". $display_total ." entries";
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
	$page_array = array();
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
	$output1 .= '</ul>
			</nav>
		</div>
	</div>';
	$response["tbl"] = $output;

	//If any page you don't want to show pagination
	if($pageName == " "){$response["pgHtml"] = '';}
	else{$response["pgHtml"] = $output1;}
	echo json_encode($response);
?>