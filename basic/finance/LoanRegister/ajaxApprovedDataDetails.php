<?php
	require_once('../../config.php');
	include_once('../../approvalmatrixfunction.php');
	include "clsLoan.php";
	$objLoan = new clsLoan($con);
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
	//$statement->execute(); 
	$total_data = mysqli_num_rows($statement);

	$statement = mysqli_query($con, $filter_query);
	//$statement->execute();
	$total_filter_data = mysqli_num_rows($statement);

	$output ="";
	$output1 ="";
	if ($pageName == "regdloan"){


		if ($total_data > 0){
			$i = $start + 1;
		
			while ($fetch = mysqli_fetch_object($statement)){

                $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->userid'");
                $fetchemp = mysqli_fetch_object($sqlrby);
                $name = $fetchemp->fullname;

                $orgn= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgid' AND `status` = '1' ");
                $fetchorgn = mysqli_fetch_object($orgn);
				if($fetchorgn != ""){
					$orgn_name = $fetchorgn->organisation;
					
				}else{
					$orgn_name = "NOT AVAILABLE";
				}

				$insttype = $fetch->inst_type;
                if($insttype=='NBFC'){
                    $instName = $objLoan->getNBFCName($fetch->nbfcname);
                    $bname = $instName->nbfcname;
                }
                if($insttype=='BANK'){
                    $instName = $objLoan->getBankName($fetch->bankname);
                    $bname = $instName->bankname;
                }

                if($pg_type == "live"){
                    $status = "Live";
                }else if($pg_type == "closed"){
                    $status = "Closed";
                }else{
                    $status = "Live";
                }
				$rowid=$fetch->id;
				$noRec = "--";

				$category = $fetch->loan_category;
                                                   
				if($category=='SECURED'){
				
					$key = 'sec';
				
				}
				
				if($category=='UNSECURED'){
				
					$key = 'usec';
				
				}
			
				

				$output .= '<tr>';
				$output .= '
				<td class="text-center">' . $i . '</td>';
				$output .= '<td class="text-center">' . $orgn_name . '</td>
				<td class="text-center">' . $fetch->reffno . '</td>
				<td class="text-center">' . $fetch->loan_type . '</td>
				<td class="text-center">' . $fetch->inst_type . '</td>
				<td class="text-center tol">' . $bname . '</td>
				<td class="text-center">' . $fetch->loan_accntno . '</td>
				<td class="text-center">' . $fetch->sancdate . '</td>
				<td class="text-center">' . $fetch->loanamnt . '</td>
				<td class="text-center">' . $fetch->intrst_rate . '</td>
				<td class="text-center">' . $fetch->noofemi . '</td>
				<td class="text-center">' . $fetch->emi_amount . '</td>
				<td class="text-center">' . $noRec . '</td>
				<td class="text-center">' . $noRec . '</td>
				<td class="text-center">' . $name . '</td>
				<td class="text-center">' . $status . '</td>
				<td class="text-center">' . $noRec . '</td>
				<td class="text-center">';
															  
				$output .= '<a class="btn btn-xs btn-success" href="register_view_loandetails.php?id='.$rowid.'+&key='.$key.'+&s=maprv"> Details </a>';

				$output.= '</td>
				
				
				</tr>';
				
				$i++;
			}
			
		}else{
			$noRes = "No Records Found";
			$output .= '<tr>';

			$output .= '<td class="text-center" colspan="15">' . $noRes . '</td>

			</tr>';
			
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
	if($pageName == " "){$response["pgHtml"] = '';}
	else{$response["pgHtml"] = $output1;}
	echo json_encode($response);
?>

