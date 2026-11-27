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
	$pg_type= $_POST['pg_type'];

	$_SESSION['maxRow']=$limit;
	$_SESSION['pgNum']=$page;
	$_SESSION['pg_type']=$pg_type;

	$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
	$statement = mysqli_query($con, $query);

	$total_data = mysqli_num_rows($statement);

	$statement = mysqli_query($con, $filter_query);

	$total_filter_data = mysqli_num_rows($statement);

	$output ="";
	$output1 ="";
	if ($pageName == "regdfd"){


		if ($total_data > 0){
			$i = $start + 1;
			$total_fd_amt = 0;
			while ($fetch = mysqli_fetch_object($statement)){
                $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                $fetchemp = mysqli_fetch_object($sqlrby);
                $name = $fetchemp->fullname;

                $orgn= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnist' AND `status` = '1' ");
                $fetchorgn = mysqli_fetch_object($orgn);
				if($fetchorgn != ""){
					$orgn_name = $fetchorgn->organisation;
					
				}else{
					$orgn_name = "NOT AVAILABLE";
				}

				$hstry_fd= mysqli_query($con, "SELECT  h.created_by as h_cby,h.created_on ,m.fullname as m_name FROM `fin_fd_enquiry_msgs` h INNER JOIN `mstr_emp` m ON h.`created_by` = m.`id`  WHERE h.`fd_id`='$fetch->id' AND h.`check_status`='1' ");
                $fd_hstry = mysqli_fetch_object($hstry_fd);
				if($fd_hstry != ''){
					$update_Date = $fd_hstry->created_on;
					$datefomat = getdateformat($con);
					$newDate = date($datefomat, strtotime($update_Date));
					$final_apr_name = $fd_hstry->m_name;
				}else{
					$newDate = "Not Available";
					$final_apr_name ="Not Available";
				}

				$fd_date = $fetch->fd_date;
				$fd_datefomat = getdateformat($con); //D-M-Y
				$fd_dt = date($fd_datefomat, strtotime($fd_date));

				$fdexp_date = $fetch->fdexpr_date;
				$fdexp_datefomat = getdateformat($con); //D-M-Y
				$fdexpr_date = date($fdexp_datefomat, strtotime($fdexp_date));

				$used_fd = mysqli_query($con, "SELECT u.type,u.security_no FROM `fin_fd_useddetail` u  WHERE u.`fd_id`='$fetch->id'");

				$total_fd_amt += $fetch->fd_amt;
				$exp_date = date('Y-m-d');

// sailesh start 25-09-2026
				$tot_approved_deductions = 0;
				$tot_interest_to_bal = 0;
				$calc_qry = mysqli_query($con, "SELECT 
					SUM(requested_principal) as tot_approved, 
					SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
					FROM fin_fd_transactions WHERE parent_fd_id = '$fetch->id' AND status = 1");
				if ($calc_row = mysqli_fetch_object($calc_qry)) {
					$tot_approved_deductions = floatval($calc_row->tot_approved);
					$tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
				}
				$cur_avail = floatval($fetch->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
				if (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null && $fetch->remaingfd_amt !== '' && $fetch->remaingfd_amt != 0) {
					$cur_avail = floatval($fetch->remaingfd_amt);
				}
				$unique_code = !empty($fetch->unique_fd_id) ? $fetch->unique_fd_id : ('FD/' . $fetch->id);
// 25-09-2026 end

// sailesh start 25-09-2026
				if($fetch->fdexpr_date <= $exp_date && $fetch->status == '1' && $fetch->status != '5' && $fetch->status != '9'){
					$status = '<span class="label label-warning" style="background:#fd7e14;">Expired</span>';
				}else if($fetch->status == '5'){
					$status = '<span class="label label-primary">Encashed</span>';
				}else if($fetch->status == '9'){
					$status = '<span class="label label-danger">Cancelled</span>';
				}else if($fetch->status == '1' && $fetch->fdexpr_date > $exp_date){
					if ($cur_avail < floatval($fetch->fd_amt) && $cur_avail > 0) {
						$status = '<span class="label label-warning">Partially Deducted</span>';
					} else if ($cur_avail <= 0) {
						$status = '<span class="label label-danger">Fully Deducted</span>';
					} else {
						$status = '<span class="label label-success">Live</span>';
					}
				} else {
					$status = '<span class="label label-default">Closed</span>';
				}
// 25-09-2026 end


				$current_date = date('Y-m-d');
				$fd_expry_date = date('Y-m-d', strtotime($fetch->fdexpr_date));
				$days_left = (strtotime($fd_expry_date) - strtotime($current_date)) / (60 * 60 * 24);
				
				$output .= '<tr>';
				$output .= '
				<td class="text-center">' . $i . '</td>';
// sailesh start 25-09-2026
				$output .= '<td class="text-center"><b>' . htmlspecialchars($unique_code) . '</b></td>';
// 25-09-2026 end
				$output .= '<td class="text-center">' . $orgn_name . '</td>
				<td class="text-center">' . $fd_dt . '</td>
				<td class="text-center">' . $fetch->fd_no . '</td>
				<td class="text-center tol">₹' . number_format($fetch->fd_amt, 2) . '</td>
				<td class="text-center font-weight-bold text-success">₹' . number_format($cur_avail, 2) . '</td>
				<td class="text-center">' . $fetch->accntno . '</td>
				<td class="text-center">' . $fetch->fd_banknm . '</td>
				<td class="text-center">' . $fdexpr_date . '</td>
				<td class="text-center">' . $fetch->fd_lien . '</td>
				<td class="text-center">' . $name . '</td>
				<td class="text-center">' . $status . '</td>
				<td class="text-center">' . $newDate . '</td>
				<td class="text-center">' . $final_apr_name . '</td>';
				$output .='<td class="p-0"><table class="table table-striped w-100 p-0 mb-0"><tr>';
				if(mysqli_num_rows($used_fd)>0){
				while($row=mysqli_fetch_object($used_fd)){
					$type=$row->type;
					$security_no =$row->security_no;
					$output .='<td>'.$type.'</td>
					<td>'.$security_no.'</tr>';}}
					else {
						$output .='<td class="text-center p-2"><p>Not Available</p></td></tr>';
					}
					$output.='</table></td>
				<td class="text-center">'; 
					$output .= '<a href="vwregstfd.php?id='. $fetch->id .'" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>';
					if ($days_left <= 7 && $sessionid == 43 && $fetch->is_renew != 1 && $fetch->status != 5 && $fetch->status != 9) {
						$output .= '<a href="renew_fd.php?id=' . $fetch->id . '" style="text-decoration: none;" class="btn btn-success btn-xs"><b>Renew</b></a>';
					}
				$output.= '</td>
				</tr>';
				
				$i++;
			}
			$output3 .= $total_fd_amt;
		}else{
			$noRes = "No Records Found";
			$output .= '<tr>';

			$output .= '<td class="text-center" colspan="17">' . $noRes . '</td>

			</tr>';
			$output3 .= 0;
		}
	}

	//Pagination 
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
	$response["toal"] = $output3;
	//If any page you don't want to show pagination
	if($pageName == " "){$response["pgHtml"] = '';}
	else{$response["pgHtml"] = $output1;}
	echo json_encode($response);
?>
