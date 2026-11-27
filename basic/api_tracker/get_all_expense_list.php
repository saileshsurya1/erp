<?php
	//Include database connection details
	require_once('../config.php');
	$json = file_get_contents("php://input");
	$encodeddt=json_decode($json);
	$auth_key = $encodeddt->auth_key;
	require_once('checkautharr.php');   //Auth key check exist or not

	 $jourid = $encodeddt->exp_id; 
		$response=array();
		$response1=array();
	$qury = mysqli_query($con,"SELECT u.*, p.`pname`,y.id as yid,y.col_nm ,y.lnkwith, b.id as bid, b.ref_no, b.employee_name, b.organisation, b.shtno, b.dt, b.entered_by, b.project FROM exp_journal_expenditure u, `prj_project` p,fin_grouping_subtype y , exp_journal_entry b WHERE u.`journal_id` = b.`id` AND u.`journal_id`='$jourid' AND y.`id`=u.`expense_reasons` AND b.`project`=p.`id`");

		$expdt=mysqli_fetch_object($qury);
		$emp_name=$expdt->employee_name; 
		$sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$expdt->employee_name'");
		$fetchqwerty=mysqli_fetch_object($sqlqwerty);
		$sqlentqwerty=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$expdt->entered_by'");
		$entfetchqwerty=mysqli_fetch_object($sqlentqwerty); 
		$sql = "SELECT `fullname` FROM mstr_emp	WHERE `id`='$emp_name'";
		$res = mysqli_query($con, $sql);
		$fthsplr = mysqli_fetch_object($res);
		$orgsql = "select * from prj_organisation where `status`='1' and id='$expdt->organisation'";
		$orgres = mysqli_query($con, $orgsql);
		$orgfthsplr = mysqli_fetch_object($orgres);

		$refno = $expdt->ref_no;
		$exp_dt = $expdt->dt;
		$orgnm = $orgfthsplr->organisation;
		$project = $expdt->pname;
		$exp_for = $fetchqwerty->fullname;

		$allqury = mysqli_query($con,"SELECT * FROM exp_journal_expenditure WHERE journal_id='$jourid'");
		if(mysqli_num_rows($qury) > 0) 
	{
		$st=1;
		while($row = mysqli_fetch_object($allqury)){

			$subqry1=mysqli_query($con,"SELECT `subtypenm`,`col_nm`,`lnkwith`  FROM fin_grouping_subtype WHERE id='$row->expense_reasons'");
			$submitdt=mysqli_fetch_object($subqry1);
			$headname=$submitdt->subtypenm; 
			$col_nm=$submitdt->col_nm; 
			$lnkwith=$submitdt->lnkwith; 

			if ($col_nm!=="") {
			$subqry=mysqli_query($con,"SELECT $col_nm  from $lnkwith WHERE id='$expdt->expense_reasons_subgroup'");
			$submitdt1=mysqli_fetch_object($subqry);
			$user_name=$submitdt1->$col_nm; 
			}else{
			$user_name=$headname;
			}
			$user_name=ucwords(strtolower($user_name));				    		
			$headname=ucwords(strtolower($headname));

			if($row->attachment!=''){
				$attch_url = "http://dev-test-erp.co.in/basic/expense/panel/uploads/exp_journal/".$row->attachment; 
				$attch_file = $row->attachment;
			}else{
 				$attch_url="";
 				$attch_file = "NA";
			}

			$response['exp_dt']= $row->exp_dt;
			$response['head_rsn']=$headname;
			$response['sub_rsn']= $user_name;
			$response['exp_dt']=$row->exp_dt;
			$response['attachment']=$attch_file;
			$response['amount']=$row->amount;
			$response['remark']=$row->remark;
			$records[] = $response;

		}
		$journal_list = array("RefNo" => "$expdt->ref_no", "ExpenseDate" =>"$expdt->dt", "OrgNm" =>"$orgfthsplr->organisation", "ExpenseFor" =>"$fetchqwerty->fullname", "Project" =>"$expdt->pname", "expdtls" => $records);

$new = array_merge($journal_list,$records);
		$response1['status'] = 'success';
		$response1["expenses"]= $journal_list;
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'User Data not found';
	}
echo  json_encode($response1);
?>