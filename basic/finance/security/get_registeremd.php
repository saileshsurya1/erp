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

	// $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
	$statement = mysqli_query($con, $query);

	$total_data = mysqli_num_rows($statement);

	// $statement = mysqli_query($con, $filter_query);

	$total_filter_data = mysqli_num_rows($statement);

	$output ="";
	$output3 ="";
	if ($pageName == "regdfd"){


		if ($total_data > 0){
			$i = $start + 1;
			$total_emd_amt = 0;
			while ($fetch = mysqli_fetch_object($statement)){
				$orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
				$ftporg= mysqli_fetch_object($orgp);
				$org =  $ftporg->organisation; 
				$tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->emd_tender_no'");
				$tendorg= mysqli_fetch_object($tend);
				if(!empty($tendorg->tndrnum)){
					$tenderno = $tendorg->tndrnum;
				}else{
					$tenderno = "Not Available";
				} 
				$bds=$fetch->state_emd;
				$sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
				$fetchst = mysqli_fetch_object($sqry);
				$state = $fetchst->sname;
				$emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
				$fetche= mysqli_fetch_object($emps);
				$preby = $fetche->fullname;
				$getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$fetch->dept_emd'");
				$getnmdprts = mysqli_fetch_object($getdpr);
				$dept = $getnmdprts->department;
				$total_emd_amt = $total_emd_amt + $fetch->emd_amnt;
                                

                if($pg_type == "live"){
                    $status = "Live";
                }else if($pg_type == "closed"){
                    $status = "Closed";
                }else{
                    $status = "Live";
                }
				$output .= '<tr>';
				$output .= '
				
				<td class="text-center"> EMD'.$fetch->id . '</td>
				<td class="text-center">' . $org . '</td>
				<td class="text-center">' . $fetch->emdpreprd_dt . '</td>
				<td class="text-center tol">' . $fetch->emd_amnt . '</td>
				<td class="text-center">' . $tenderno . '</td>
				<td class="text-center">' . $state . '</td>
				<td class="text-center">' . $preby . '</td>
				<td class="text-center">' . $dept . '</td>
				<td class="text-center">' . $status . '</td>
				<td class="text-center"><a href="viewreg_emd.php?id='.  $fetch->id .'" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a></td>';
				$output.= '</tr>';
				
				$i++;
			}
			 $output3 .= $total_emd_amt;
		}else{
			$noRes = "No Records Found";
			$output .= '<tr>';

			$output .= '<td class="text-center" colspan="15">' . $noRes . '</td>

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