<?php
	//Include database connection details
	require_once('../config.php');
	$ch = curl_init();
	$json = file_get_contents("php://input");
	$encodeddt=json_decode($json);
	//print_r($encodeddt);
	$auth_key = $encodeddt->auth_key;
	require_once('checkautharr.php');   //Auth key check exist or not
	$response=array(); 
	$enteredby = $encodeddt->user_id;
	$projectnm = $encodeddt->projectnm;
	$subproject = $encodeddt->subproject;
	$bmsnm = $encodeddt->bmsnm;
	$total_amnt = 0;
	$records=$encodeddt->serviceData;
	for($x = 0; $x < count($records); $x++)
	{
		$total_amount = $records[$x]->amount;
		$total_amnt += $records[$x]->amount;
	}
	$dt = $encodeddt->dt;
	$dt =date('Y-m-d',strtotime($dt));	
	$mssg = $encodeddt->mssg;
	$org = $encodeddt->org;  
	if($encodeddt->empcode=='NA')
	{
		$empcode=0;
	}
	$entbyempcod=0;	
	$current_date = date("Y-m-d H:i:s");
	$prrecd=mysqli_query($con,"SELECT ref_no FROM `exp_journal_entry` WHERE status='1' ORDER BY `id` DESC LIMIT 1");  // used for generating refence number
	$cntrd=mysqli_num_rows($prrecd);
	if($cntrd>0)
	{
		$rqnodata=mysqli_fetch_object($prrecd);
		$pr_reqno = $rqnodata->ref_no;
		$get=explode("-",$pr_reqno);
		$incr=$get[1]+1;
		$str='Exp-';
		$str.=$incr;
		$refno=$str;
	}
	else{
		$refno='Exp-1';
	}
	$emptyp=mysqli_query($con,"SELECT * from `mstr_emp_type` where status='1' and emp_id='$encodeddt->empnm'");
	//echo "SELECT * from `mstr_emp_type` where status='1' and emp_id='$encodeddt->empnm'";
	$getdata=mysqli_fetch_object($emptyp);
	@$prj_co = $getdata->prj_co;
	@$dept_head = $getdata->dept_head;
	if($prj_co==0){
		$apprvl_stg=2;
	}else{
		$apprvl_stg=1;
	}
	$request = $encodeddt->serviceData;
	for($x = 0; $x < count($request); $x++)
		{
			if(isset($request[$x]))
			{
				$amount = $request[$x]->amount;
				$expres = $request[$x]->expense_reasons;
				$expresdts = $request[$x]->expense_reasons_subgroup;
				$file_type = $request[$x]->file_type;
				$attachment = $request[$x]->attachment;
				$exp_dt = $request[$x]->exp_dt;
				$remark = $request[$x]->remark;

				$sqlchk = mysqli_query($con,"SELECT u.*, b.* FROM exp_journal_expenditure u, exp_journal_entry b WHERE u.`journal_id` = b.`id` AND `exp_dt`='$exp_dt' AND `expense_reasons`='$expres' AND `expense_reasons_subgroup`='$expresdts' AND b.`employee_name`='$enteredby' AND b.`project`='$projectnm' AND b.`subproject`='$subproject'");
				
				 if(mysqli_num_rows($sqlchk) != 0) {
					$submitdt = mysqli_fetch_object($sqlchk);
					$getexp_dt= $submitdt->exp_dt;
					$exp_reasons=$submitdt->expense_reasons; 
					$exp_reasons_subgroup = $submitdt->expense_reasons_subgroup; 
					$exphdqry=mysqli_query($con,"SELECT `subtypenm`,`col_nm`,`lnkwith` FROM fin_grouping_subtype WHERE id='$exp_reasons'");
					$expendituredata=mysqli_fetch_object($exphdqry);
					$exphd=$expendituredata->subtypenm;
					$column=$expendituredata->col_nm;
					$subqry=mysqli_query($con,"SELECT $column FROM $expendituredata->lnkwith where id='$exp_reasons_subgroup'");
					$submitdt=mysqli_fetch_object($subqry);
					$subrsn=$submitdt->$column;
					if ($subrsn=="") {
						$subrsn = "NA";
					}else{
						$subrsn = $subrsn;
					}
					$array = array("exp_dt"=>$getexp_dt, "exp_reasons"=>$exphd, "exp_reasons_subgroup"=>$subrsn);
					$response1[]=$array;
				}else{
					$array = [];
				}
			}
		}
		if (count($array)>=1) {
			$response['status'] = 'duplicate';
			$response["duplicate"]= $array;
		}else{
		 $datamove=mysqli_query($con,"INSERT INTO exp_journal_entry(ref_no,entered_by,entered_by_empcode,employee_name,enteredfor_empcode,project,subproject,billing_milestone,total_amount,dt,apprvl_stg,created_by,created_on,organisation,msg) VALUES ('$refno','$enteredby','$entbyempcod','$encodeddt->empnm','$empcode','$projectnm','$subproject','$bmsnm','$total_amnt','$dt','$apprvl_stg','$enteredby','$current_date','$org','$mssg')");

		$last_id = mysqli_insert_id($con);
		if($prj_co==0){
			$projstatus=1;
			$datamove=mysqli_query($con,"INSERT INTO exp_journal_approval (journal_id,pro_co_status) VALUES ('$last_id',' $projstatus')");
		}else{
			$datamove=mysqli_query($con,"INSERT INTO exp_journal_approval (journal_id) VALUES ('$last_id')");
		}
		$expquery=mysqli_query($con,"SELECT * FROM `exp_journal_entry` WHERE `id`='$last_id' AND status='1'");
		$dataexpquery=mysqli_fetch_object($expquery);
		$exp_id=$dataexpquery->id;
		$ref_nodataexpquery=$dataexpquery->ref_no;  
			if($datamove)
			{
				$request = $encodeddt->serviceData;
				
				for($x = 0; $x < count($request); $x++)
				{
					if(isset($request[$x]))
					{
						$amount = $request[$x]->amount;
						$expres = $request[$x]->expense_reasons;
						$expresdts = $request[$x]->expense_reasons_subgroup;
						$imgcnt = $request[$x]->imgcnt;
						$exp_dt = $request[$x]->exp_dt;
						$remark = $request[$x]->remark;
						$attachment = $request[$x]->attachment;
						$file_type = $request[$x]->file_type;

						$appendentry=mysqli_query($con,"INSERT INTO exp_journal_expenditure(`journal_id`,`amount`,`expense_reasons`,`expense_reasons_subgroup`,`attachment`,`exp_dt`,`remark`) VALUES ('$last_id','$amount','$expres','$expresdts','','$exp_dt','$remark')");
						$resultlast_id = mysqli_query($con,"SELECT MAX(`id`) AS lastid FROM `exp_journal_expenditure`");
					    $fetchlast_id = mysqli_fetch_object($resultlast_id);
					    $explast_id = $fetchlast_id->lastid;
						$appendentry1=mysqli_query($con,"INSERT INTO exp_journal_expenditure_orginal(`journal_id`,`amount`,`expense_reasons`,`expense_reasons_subgroup`,`attachment`,`exp_dt`,`remark`) VALUES ('$last_id','$amount','$expres','$expresdts','','$exp_dt','$remark')");
						$iniresultlast_id = mysqli_query($con,"SELECT MAX(`id`) AS lastid FROM `exp_journal_expenditure_orginal`");
					    $inifetchlast_id = mysqli_fetch_object($iniresultlast_id);
					    $iniexplast_id = $inifetchlast_id->lastid;
						for($z = 0; $z < count($attachment); $z++)
						{ 
						$expenseimg = $attachment[$z]->expenseimg;
							if ($file_type=="img") {
							$img="data:image/png;base64,".$expenseimg;
							$folderPath = "../expense/panel/uploads/exp_journal/";
							$image_parts = explode(";base64,", $img);
							$image_type_aux = explode("image/", $image_parts[0]);
							$image_type = $image_type_aux[1];
							$image_base64 = base64_decode($image_parts[1]);
							$file = $folderPath . uniqid() . '.png';
							$newfilenm = basename($file);
							file_put_contents($file, $image_base64);
							}
							if ($file_type=="pdf") {
								$img="data:application/pdf;base64,".$expenseimg;
								$folderPath = "../expense/panel/uploads/exp_journal/";
								$image_parts = explode(";base64,", $img);
								$image_type_aux = explode("application/", $image_parts[0]);
								$image_type = $image_type_aux[1];
								$image_base64 = base64_decode($image_parts[1]);
								$file = $folderPath . uniqid() . '.pdf';
								$newfilenm = basename($file);
								file_put_contents($file, $image_base64);
							}
							if ($file_type=="NA") {
								$newfilenm="";
							}
						 	$appendentry=mysqli_query($con,"INSERT INTO exp_journal_attachment(`journal_id`,`expenditure_id`,`attachment`) VALUES ('$last_id','$explast_id','$newfilenm')");
         					$appendentry1=mysqli_query($con,"INSERT INTO exp_journal_attachment(`journal_id`,`expenditure_id`,`attachment`) VALUES ('$last_id','$iniexplast_id','$newfilenm')");
						}
					} 
				}
				$response['status'] = 'success';
				$response['message'] = "Journal expense updated with Reference Number $refno";
			}else{
				$response['status'] = 'failed';
				$response['message'] = 'Journal Entry failed Successfully';
			}
		}
	echo  json_encode($response);
?>