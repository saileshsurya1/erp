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

	$_SESSION['maxRow']=$limit;
	$_SESSION['pgNum']=$page;

	$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
	$statement = mysqli_query($con, $query);
	//$statement->execute(); 
	$total_data = mysqli_num_rows($statement);

	$statement = mysqli_query($con, $filter_query);
	//$statement->execute();
	$total_filter_data = mysqli_num_rows($statement);

	$output ="";
	$output1 ="";
	if ($pageName == "journallist_report" ){
		if ($total_data > 0){
			
			$i = $start + 1;
			while ($fetch = mysqli_fetch_object($statement)){
                if($fetch->finl_aprvl=='1'){
                    $approvalStatus = "<span style='color: ##10e034f7;'>Approved</span>";
                }
				
				$column=$fetch->col_nm;
				if($fetch->expense_reasons_subgroup==0){
				$subrsn='NA';
				}else{
				$subqry=mysqli_query($con,"SELECT $column  from $fetch->lnkwith WHERE id='$fetch->expense_reasons_subgroup'");
				$submitdt=mysqli_fetch_object($subqry);
				$subrsn=$submitdt->$column;
				}
				$deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetch->employee_name' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->employee_name')");
				$fetchdept = mysqli_fetch_object($deptquery);
				$dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
				$fetchdptnm = mysqli_fetch_object($dptnmquery);
				if ($fetch->subproject=='0') {
					$subprj = "NA";
				}else{
					$subprj = $fetch->spname;
				}
				$datefomat = getdateformat($con); //D-M-Y
				$expdts = date($datefomat, strtotime($fetch->exp_dt));
				$created_on = date($datefomat, strtotime($fetch->created_on));
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td class="text-center">' . $fetch->ref_no . '</td>';
                $output .= '<td class="text-center">' . $expdts . '</td>';
                $output .= '<td class="text-center">' . $fetch->fullname . '</td>';
                $output .= '<td class="text-center">' . $fetch->subtypenm . '</td>';
                $output .= '<td class="text-center">' . $subrsn . '</td>';
                $output .= '<td class="text-center">' . $fetch->pname . '</td>';
                $output .= '<td class="text-center">' . $subprj . '</td>';
                $output .= '<td class="text-center">' . $fetch->orgname . '</td>';
                $output .= '<td class="text-center">&#x20B9; ' . $fetch->amount . '</td>';
                $output .= '<td class="text-center">' . $fetchdptnm->dept_name . '</td>';
                $output .= '<td class="text-center">' . $approvalStatus . '</td>';
                $output .= '<td class="text-center">' . $created_on . '</td>';	
               
                $output .= '</tr>';

                $i++;
			}
		}else{
			$output .='<tr><td colspan="9"><center>No Records Found</center></td></tr>';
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

	//If any page you don't want to show pagination
	if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
	else{$response["pgHtml"] = $output1;}
	echo json_encode($response);
?>