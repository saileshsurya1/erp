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
	if ($pageName == "regdwrkcptl"){


		if ($total_data > 0){
			$i = $start + 1;
			$total_emd_amt = 0;
			while ($fetch = mysqli_fetch_object($statement)){
				$getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
				$fthorg = mysqli_fetch_object($getorg);
				$org = $fthorg->organisation;
				
				$getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
				$ftch_crtby = mysqli_fetch_object($getcretby);
				$creator = $ftch_crtby->fullname;

				$primary_limit = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$fetch->loan_sanc_ID' AND  loan_type='".$fetch->loansub_typ."' ");
				$res_primary_limit = mysqli_fetch_object($primary_limit);
				$get_bank_id = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE `accntnum` = '".$fetch->bnkaccno."' ");
				$ftch_bank_id = mysqli_fetch_object($get_bank_id);

				if ($get_bank_id->num_rows>0) 
				{
				  $running_bal = mysqli_query($con, "SELECT P_Entry.*, Bnk_imprt.*, Stmt_prvw.* 
								  FROM `fin_payment_entry` AS P_Entry
								  LEFT JOIN `fin_banking_imports` AS Bnk_imprt ON P_Entry.`bnkimprt_id`=Bnk_imprt.`id`
								  LEFT JOIN `fin_statement_preview` AS Stmt_prvw ON P_Entry.`statement_id`=Stmt_prvw.`id` 
								  WHERE  P_Entry.`pay_approval_stat`='2' AND Stmt_prvw.`status`='1' AND Stmt_prvw.`bnkacc_id`='".$ftch_bank_id->id."' ORDER BY Bnk_imprt.`transac_dt` ASC");

				  $curr_amt=0;
				  $open_bal = $ftch_bank_id->accamount;

				  while ($res_running_bal = mysqli_fetch_object($running_bal))
				  {
					if ($res_running_bal->transac_type == "Credit") 
					{
					  $curr_amt = $open_bal + $res_running_bal->transac_amt; 
					  $open_bal = $curr_amt;
					}
					else 
					{
					  $curr_amt = $open_bal - $res_running_bal->transac_amt; 
					  $open_bal = $curr_amt;
					}
				  }

				  $utilized_limit = number_format( abs($curr_amt),2 ); 
				}
				else
				{
				  $utilized_limit = "<b style='color:red;'>yet the account need to be added</b>";
				}

				$available=0;
                  if ($get_bank_id->num_rows>0) 
                  {
                    if ( $curr_amt <= 0 ) 
                    {
                      $available= ($res_primary_limit->loan_limit) + $curr_amt;
                    }

                    if ( $curr_amt > 0 ) 
                    {
                      $available=0;
                    }
                  }

                  if( $available < 0 )
                  {
                    $available=0;
                  }

                if($pg_type == "live"){
                    $status = "Live";
                }else if($pg_type == "closed"){
                    $status = "Closed";
                }else{
                    $status = "Live";
                }
				$output .= '<tr>';
				$output .= '
				
				<td class="text-center"> '.$i . '</td>
				<td class="text-center">' . $org . '</td>
				<td class="text-center">' . $fetch->loantype . '</td>
				<td class="text-center">' . $fetch->intitnfrom_typ . '</td>
				<td class="text-center">' . $fetch->bnkname . '</td>
				<td class="text-center">' . $fetch->sanc_id . '</td>
				<td class="text-center">' . $fetch->bnkaccno . '</td>
				<td class="text-center">' . $fetch->loansub_typ . '</td>
				<td class="text-center">' . $res_primary_limit->loan_limit . '</td>
				<td class="text-center">' . $fetch->sanc_amt . '</td>
				<td class="text-center">' . $utilized_limit . '</td>
				<td class="text-center">' . number_format( $available,2 ) . '</td>
				<td class="text-center">' . $fetch->rtofintrst . '</td>
				<td class="text-center">' . $creator . '</td>
				<td class="text-center">' . $status . '</td>
				';
				$output.= '</tr>';
				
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
	// $response["toal"] = $output3;
	//If any page you don't want to show pagination
	if($pageName == " "){$response["pgHtml"] = '';}
	else{$response["pgHtml"] = $output1;}
	echo json_encode($response);
?>