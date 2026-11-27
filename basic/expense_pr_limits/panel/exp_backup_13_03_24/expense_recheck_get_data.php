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
	$status_type = $_POST['status_type'];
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
				$empname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->entered_by'");
				$fetchempname=mysqli_fetch_object($empname);

				$qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
				$res = mysqli_fetch_object($qry);
				if($fetch->spname!=""){
				    $subprjnm = $fetch->spname;
				}else{
				    $subprjnm = "NA";
				}
				if(mysqli_num_rows($qry) > 0){
					$prj_co = $res->fullname;
				}else{
					$qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
					$res = mysqli_fetch_object($qry);
					$prj_co = $res->emp_name;
				}
				$expfordetail=mysqli_query($con,"SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
                $mstrdata=mysqli_fetch_object($expfordetail);
                $emp_type=$mstrdata->emp_type; 
                $prj_co=$mstrdata->prj_co; 
                $dept_head=$mstrdata->dept_head;

                $approvalStatus = '';
				if ($fetch->is_new=='1') {
                    $sql=mysqli_query($con,"SELECT * FROM exp_journal_approval_new WHERE `jrnl_id`='$fetch->id' AND  `action`='Recheck' ORDER BY `id` DESC");
                    $fetchqapprv=mysqli_fetch_object($sql);
                    if($fetch->finl_aprvl=='3'){
                        $approvalStatus = "<span style='color: #ff0000f7;'>Rechecked</span>";
                    }
                    $rechekby = $fetchqapprv->aprvl_id;
                $recksqlqwerty=mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE id='$rechekby'");
                $rekfetchqwerty=mysqli_fetch_object($recksqlqwerty);
                $rechekpers = $rekfetchqwerty->fullname;
                }else{
                    $sql=mysqli_query($con,"SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id'");
                    $fetchqapprv=mysqli_fetch_object($sql);
                    if ($emp_type=="0") {
                        $sqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                        $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                        $frstapprvrid = $fetchqwerty->id;
                        $frstapprvr = $fetchqwerty->fullname;
                        $secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                        $secfetchqwerty=mysqli_fetch_object($secsqlqwerty);
                        $sectapprvrid = $secfetchqwerty->id;
                        $sectapprvr = $secfetchqwerty->fullname;
                    }else{
                        $secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                        $secfetchqwerty=mysqli_fetch_object($secsqlqwerty);
                        $sectapprvrid = $secfetchqwerty->id;
                        $sectapprvr = $secfetchqwerty->fullname;
                    }
                    if($fetch->finl_aprvl=='3'){
                        $approvalStatus = "<span style='color: #ff0000f7;'>Rechecked</span>";
                    }
                    $rejsql=mysqli_query($con,"SELECT * FROM exp_journal_approval_rej WHERE journal_id='$fetch->id'");
                    $fetchqrej=mysqli_fetch_object($rejsql);

                    if($fetchqrej->pro_co_status=='3'){
                      	$rechekby = $fetchqrej->pro_co_id;
                    }
                    if($fetchqrej->depthd_status=='3'){
                    	$rechekby = $fetchqrej->depthd_id;
                    }
                    if($fetchqrej->comm_emp_status=='3'){
                    	$rechekby = $fetchqrej->comm_emp_id;
                    }
                    if($fetchqrej->comm_hd_status=='3'){
                    	$rechekby = $fetchqrej->comm_hd_id;
                    }
                    if($fetchqrej->fin_emp_status=='3'){
                    	$rechekby = $fetchqrej->fin_emp_id;
                    }
                    if($fetchqrej->fin_hd_status=='3'){
                    	$rechekby = $fetchqrej->fin_hd_id;
                    }
                $recksqlqwerty=mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE id='$rechekby'");
                $rekfetchqwerty=mysqli_fetch_object($recksqlqwerty);
                $rechekpers = $rekfetchqwerty->fullname;
                }
				$datefomat = getdateformat($con); //D-M-Y
				$expdts = date($datefomat, strtotime($fetch->dt));
				$crtdts = date($datefomat, strtotime($fetch->created_on));

                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td class="text-center">' . $fetch->ref_no . '</td>';
                $output .= '<td class="text-center">' . $expdts . '</td>';
                $output .= '<td class="text-center">' . $fetch->fullname . '</td>';
                $output .= '<td class="text-center">' . $fetch->pname . '</td>';
                $output .= '<td class="text-center">' . $subprjnm . '</td>';
                $output .= '<td class="text-center">&#x20B9; ' . $fetch->total_amount . '</td>';
                $output .= '<td class="text-center">' . $rechekpers . '</td>';
                $output .= '<td class="text-center">' . $approvalStatus . '</td>';
                $output .= '<td class="text-center">' . $fetchempname->fullname . '</td>';
                $output .= '<td class="text-center">' . $crtdts . '</td>';	
                $output .= '<td class="text-center"><a href="viewjournalentry.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a></td>';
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
				$previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">First</a></li><li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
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
				$next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li><li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Last</a></li>';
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