<?php
	require_once('../../../auth.php');
	require_once('../../../config.php');
	error_reporting(E_ALL);
    ini_set('display_errors', 1);
	//require_once('../../../approvalmatrixfunction.php');
	require_once('../payfunction.php');
	
    
	function breakWords($text, $limit = 2){
		$words = explode(' ', $text);
		return implode('<br>', array_map(function($chunk){
			return implode(' ', $chunk);
		}, array_chunk($words, $limit)));
	}

    if(session_id() == ""){
      session_start(); 
    }
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $limit     = $_POST['limit'];
    $page      = 1;
    if($_POST['page']){
		if($_POST['page'] > 1){
			$start = (($_POST['page'] - 1) * $limit);
			$page  = $_POST['page'];
		}else{
		    $start = 0;
		}
    } else if(isset($_SESSION['pgNum'])){
		if($_POST['start']==0){
			$start = 0;
		}else{
			$start = (($_SESSION['pgNum'] - 1) * $limit);
			$page  = $_SESSION['pgNum'];
		}
    }else{
        $start = 0;
    }

    $response = array();
    $query    = $_POST['query'];
    $pageName = $_POST['pageName'];
    $pg_type  = isset($_POST['pg_type']) ? $_POST['pg_type'] : '';

    //error_log("Received pg_type: " . $pg_type);


    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

    $statement = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($statement);

    $statement = mysqli_query($con, $filter_query);
    //$statement->execute();

    $total_filter_data = mysqli_num_rows($statement);
    $output  = "";
    $output1 = "";     

    //From here changes start as per requirment
    if ($pageName == "all_bank") {   
        if ($total_data > 0) {
			$i = $start + 1;
			while ($fetch = mysqli_fetch_object($statement)) {
       
				$settlement_unique_id = $fetch->settlement_unique_id ?: 'NA';
				$organisation         = $fetch->organisation ?: 'NA';
				$pname                = $fetch->pname ?: 'NA';
				$spname               = $fetch->spname ?: 'NA';
				$final_amount         = $fetch->final_amount ?: 'NA';
				$settlement_remark    = $fetch->settlement_remark ?: 'NA';
				$bene_id              = mysqli_real_escape_string($con, $fetch->emp_id);
				
				$reqst_To      = !empty(getAllemployeedetails($con, $fetch->emp_id, true)) ? getAllemployeedetails($con, $fetch->emp_id, true) : "Not Available";
				$createdby     = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
				$created_on    = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
                
				//Beneficiary details
				$benedeatils    = getBeneficiaryDetails($con, $bene_id, "mstr_emp");
				$bene_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
				$bene_bankname   = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
				$bene_ifsccode   = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
				$bene_branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
				$bene_subtyname  = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);
				$bene_subtyname  = $bene_subtyname ? $bene_subtyname : 'Not Available';
				//== Benificiary name
				$benificiary_name= getBeneficiaryName($con, $benedeatils);
				
				$all_menu      = ['all','all_inprogress','all_approve','all_pending','all_recheck','all_hold','all_reject'];
				$approval_menu = ['pending','recheck','hold'];
				$report_menu   = ['auto_matching', 'manual_matching'];
				$my_menu       = ['my', 'my_approve','my_recheck','my_hold','my_reject','my_pending'];

        
				$org_formatted         = breakWords($organisation, 2);
				$pname_formatted       = breakWords($pname, 2);
				$createdby_formatted   = breakWords($createdby, 3);
				$created_on_formatted  = breakWords($created_on, 1);
				$reqst_To_formatted    = breakWords($reqst_To, 3);

                $output .= '<tr>                     
                    <td class="text-center">' . $i++ . '</td>
                    <td class="text-center">' . $org_formatted . '</td>
                    <td class="text-center textb">' . $settlement_unique_id . '</td>
                    <td class="text-center">' . $createdby_formatted . '</td>  
                    <td class="text-center">' . $created_on_formatted . '</td>
                    <td class="text-center">' . $settlement_remark . '</td>
                    <td class="text-center textb">' . $reqst_To_formatted . '</td>                     
                    <td class="text-center">' . $pname_formatted . '</td>
                    <td class="text-center textb">' . $final_amount . '</td>
                    <td class="text-center textb">' . $bene_account_no . '</td>
					<td class="text-center textb">' . $benificiary_name . '</td> 
					<td class="text-center ">' . $bene_bankname . '</td>
					<td class="text-center">' . $bene_branchname . '</td>
					<td class="text-center">' . $bene_ifsccode . '</td>
					<td class="text-center textb">' . $bene_subtyname . '</td>';
                                          
                    //===========================================================
                    //$manualCheck = mysqli_query($con, "SELECT 1 FROM fin_payment_entry fpe INNER JOIN fin_banking_imports fbi ON fpe.bankingimpid = fbi.id WHERE fpe.preqnum = '".$fetch->settlement_unique_id."' AND fpe.pay_approval_stat != '6' LIMIT 1");
                    $manualCheck = mysqli_query($con, "SELECT 1 FROM fin_payment_entry fpe INNER JOIN fin_banking_imports fbi ON fpe.bnkimprt_id = fbi.id WHERE fpe.preqnum = '".$fetch->settlement_unique_id."' AND fpe.pay_approval_stat != '6' LIMIT 1");
                    $hasManualAssignment = mysqli_num_rows($manualCheck) > 0;
                    
                    $output .= '<td class="text-center">';

					if ($hasManualAssignment) {
						$output .= '<span style="color:red;font-size:12px">Manual Assignment Done</span>';
					} elseif ( $fetch->payment_status == '0' && ($sessionid == '520' || $sessionid == '514' || $sessionid == '87') ) {
						$output .= '<a class="btn btn-primary mr-1" data-toggle="modal" data-target="#payment_request_details" onclick="paymentDetailsfunction(\''.$fetch->setid.'\',\'FNF\',\'online\',\'\',\''.$fetch->settlement_unique_id.'\')"  style="cursor:pointer;font-size:12px"> Pay Now </a>';

						$output .= '<a class="btn btn-danger mr-1" onclick="reject_Detailsfunction(\''.$fetch->setid.'\',\'FNF\',\''.$fetch->settlement_unique_id.'\')" style="cursor:pointer;font-size:12px"> Reject </a>';
					}
					$output .= '</td>
				</tr>';
				$i++;
            }    
		}else{
			$output .= '<tr><td colspan="15" class="text-center">No record found</td></tr>';
		}
    }
    //changes end here 
    $end = min($start + $limit, $total_data);
    $string = "Showing " . ($total_data > 0 ? ($start + 1) : 0) . " to $end of $total_data entries";

    $output1 = '
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
		<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
			<div class="pagination-container">
				<nav>
					<ul class="pagination">';

						$total_links = ceil($total_data / $limit);
						$page_array = [];
						$page_link = $previous_link = $next_link = '';

						if ($total_links > 4) {
							if ($page < 5) {
								for ($count = 1; $count <= 5; $count++)
									$page_array[] = $count;
								$page_array[] = '...';
								$page_array[] = $total_links;
							} elseif ($page > $total_links - 4) {
								$page_array[] = 1;
								$page_array[] = '...';
								for ($count = $total_links - 4; $count <= $total_links; $count++)
									$page_array[] = $count;
							} else {
								$page_array[] = 1;
								$page_array[] = '...';
								for ($count = $page - 1; $count <= $page + 1; $count++)
									$page_array[] = $count;
								$page_array[] = '...';
								$page_array[] = $total_links;
							}
						} else {
							for ($count = 1; $count <= $total_links; $count++)
								$page_array[] = $count;
						}

						foreach ($page_array as $p) {
							if ($page == $p) {
								$page_link .= '<li class="page-item active"><a class="page-link" href="#">' . $p . ' <span class="sr-only">(current)</span></a></li>';
								$prev_id = $p - 1;
								$next_id = $p + 1;
								$previous_link = ($prev_id > 0) ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $prev_id . ')">Previous</a></li>' : '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
								$next_link = ($next_id > $total_links) ? '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>' : '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $next_id . ')">Next</a></li>';
							} elseif ($p === '...') {
								$page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
							} else {
								$page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
							}
						}

						$output1 .= $previous_link . $page_link . $next_link;
						$output1 .= '
					</ul>
				</nav>
			</div>
		</div>';

    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
    exit;   
?>
