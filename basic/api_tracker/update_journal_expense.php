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
	$id = $encodeddt->id;
	$enteredby = $encodeddt->user_id;
	$projectnm = $encodeddt->projectnm;
	$subproject = $encodeddt->subproject;
	$bmsnm = $encodeddt->bmsnm;
	$total_amnt = 0;
	$records=$encodeddt->serviceData;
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

	$request = $encodeddt->serviceData;
	for($x = 0; $x < count($request); $x++)
		{
			if(isset($request[$x]))
			{

				$exp_id = $request[$x]->exp_id;
				$org_exp_id = $request[$x]->org_exp_id;
				$amount = $request[$x]->amount;
				$expres = $request[$x]->expense_reasons;
				$expresdts = $request[$x]->expense_reasons_subgroup;
				$file_type = $request[$x]->file_type;
				$attachment = $request[$x]->attachment;
				$exp_dt = $request[$x]->exp_dt;
				$remark = $request[$x]->remark;

				$sqlchk = mysqli_query($con,"SELECT u.*, b.* FROM exp_journal_expenditure u, exp_journal_entry b WHERE u.`journal_id` = b.`id` AND `exp_dt`='$exp_dt' AND `expense_reasons`='$expres' AND `expense_reasons_subgroup`='$expresdts' AND b.employee_name='$enteredby' AND b.project='$projectnm' AND b.subproject='$subproject' AND b.`id`!='$id' ");
				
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
			$response[]=$response1;
  			$checkval = "duplicates";
		}else{
			$datamove=mysqli_query($con,"UPDATE exp_journal_entry SET `dt`='$dt', `project` = '$projectnm', `subproject` = '$subproject ', `billing_milestone` = '$bmsnm' ,`total_amount` = '$total_amnt', organisation='$org' , msg='$mssg' WHERE `id`='$id'");
	$sqlmove=mysqli_query($con,"SELECT * FROM exp_journal_entry WHERE `id`='$id' and status='1'"); 
	$expenseid=mysqli_fetch_object($sqlmove);     
	if($datamove)
	{
		$request = $encodeddt->serviceData;
		for($x = 0; $x < count($request); $x++)
		{
			if(isset($request[$x]))
			{
				$exp_id = $request[$x]->exp_id;
				$org_exp_id = $request[$x]->org_exp_id;
				$amount = $request[$x]->amount;
				$expres = $request[$x]->expense_reasons;
				$expresdts = $request[$x]->expense_reasons_subgroup;
				$file_type = $request[$x]->file_type;
				$attachment = $request[$x]->attachment;
				$exp_dt = $request[$x]->exp_dt;
				$remark = $request[$x]->remark;

				if($exp_id!="NA"){
					$delquery1=mysqli_query($con,"SELECT * FROM `exp_journal_expenditure_orginal` WHERE `attachment`='$attachment' AND `id`='$org_exp_id'");
					$fch=mysqli_fetch_object($delquery1);
					if(mysqli_num_rows($delquery1) > 0){
						$appendentry=mysqli_query($con,"UPDATE exp_journal_expenditure SET `amount` = ".$amount.", `expense_reasons` = ".$expres.", `expense_reasons_subgroup` = ".$expresdts.", `exp_dt` = '".$exp_dt."', `remark` = '".$remark."' WHERE id= ".$exp_id); 
						$appendentry1=mysqli_query($con,"UPDATE exp_journal_expenditure_orginal SET `amount` = ".$amount.", `expense_reasons` = ".$expres.", `expense_reasons_subgroup` = ".$expresdts.", `exp_dt` = '".$exp_dt."', `remark` = '".$remark."' WHERE id= ".$org_exp_id);
					}else{
					    
					    
					  if($org_exp_id  == 1)    
                     {
					    
					    	$appendentry=mysqli_query($con,"INSERT INTO exp_journal_expenditure(`journal_id`,`amount`,`expense_reasons`,`expense_reasons_subgroup`,`attachment`,`exp_dt`,`remark`) VALUES ('$id','$amount','$expres','$expresdts','','$exp_dt','$remark')");
					$resultlast_id = mysqli_query($con,"SELECT MAX(`id`) AS lastid FROM `exp_journal_expenditure`");
					    $fetchlast_id = mysqli_fetch_object($resultlast_id);
					    $exp_id = $fetchlast_id->lastid;

					$appendentry1=mysqli_query($con,"INSERT INTO exp_journal_expenditure_orginal(`journal_id`,`amount`,`expense_reasons`,`expense_reasons_subgroup`,`attachment`,`exp_dt`,`remark`) VALUES ('$id','$amount','$expres','$expresdts','','$exp_dt','$remark')");
					$iniresultlast_id = mysqli_query($con,"SELECT MAX(`id`) AS lastid FROM `exp_journal_expenditure_orginal`");
					    $inifetchlast_id = mysqli_fetch_object($iniresultlast_id);
					    $org_exp_id = $inifetchlast_id->lastid;
					}
					    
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
							$file = $folderPath . uniqid() .'_'.$z. '.png';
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
								$file = $folderPath . uniqid() .'_'.$z. '.pdf';
								$newfilenm = basename($file);
								file_put_contents($file, $image_base64);
							}
							if ($file_type=="NA") {
								$newfilenm="";
							}
							
						}

						$appendentry=mysqli_query($con,"UPDATE exp_journal_expenditure SET `amount` = '".$amount."', `expense_reasons` = '".$expres."', `expense_reasons_subgroup` = '".$expresdts."', `exp_dt` = '".$exp_dt."', `remark` = '".$remark."' WHERE id= ".$exp_id);
						$appendentry1=mysqli_query($con,"UPDATE exp_journal_expenditure_orginal SET `amount` = '".$amount."', `expense_reasons` = '".$expres."', `expense_reasons_subgroup` = '".$expresdts."', `exp_dt` = '".$exp_dt."', `remark` = '".$remark."' WHERE id= ".$org_exp_id);                                     
					}
					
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
							$file = $folderPath . uniqid().'_'.$z.'_'.'.png';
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
								$file = $folderPath . uniqid().'_'.$z.'_'.'.pdf';
								$newfilenm = basename($file);
								file_put_contents($file, $image_base64);
							}
							if ($file_type=="NA") {
								$newfilenm="";
							}
						 	$appendentry=mysqli_query($con,"INSERT INTO exp_journal_attachment(`journal_id`,`expenditure_id`,`attachment`) VALUES ('$id','$exp_id','$newfilenm')");
         					$appendentry1=mysqli_query($con,"INSERT INTO exp_journal_attachment(`journal_id`,`expenditure_id`,`attachment`) VALUES ('$id','$org_exp_id','$newfilenm')");
						}
				}else{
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
					}

					$appendentry=mysqli_query($con,"INSERT INTO exp_journal_expenditure(`journal_id`,`amount`,`expense_reasons`,`expense_reasons_subgroup`,`attachment`,`exp_dt`,`remark`) VALUES ('$id','$amount','$expres','$expresdts','','$exp_dt','$remark')");
					$resultlast_id = mysqli_query($con,"SELECT MAX(`id`) AS lastid FROM `exp_journal_expenditure`");
					    $fetchlast_id = mysqli_fetch_object($resultlast_id);
					    $explast_id = $fetchlast_id->lastid;

					$appendentry1=mysqli_query($con,"INSERT INTO exp_journal_expenditure_orginal(`journal_id`,`amount`,`expense_reasons`,`expense_reasons_subgroup`,`attachment`,`exp_dt`,`remark`) VALUES ('$id','$amount','$expres','$expresdts','','$exp_dt','$remark')");
					$iniresultlast_id = mysqli_query($con,"SELECT MAX(`id`) AS lastid FROM `exp_journal_expenditure_orginal`");
					    $inifetchlast_id = mysqli_fetch_object($iniresultlast_id);
					    $iniexplast_id = $inifetchlast_id->lastid;
					    for($z = 0; $z < count($attachment); $z++)
						{ 
						$file_type = $attachment[$x]->file_type;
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
		}
		$response['status'] = 'success';
		$response['message'] = "Journal expense updated with Reference Number $expenseid->ref_no";
	}else{
		$response['status'] = 'failed';
		$response['message'] = 'Journal Entry failed Successfully';
	}
		}
	echo  json_encode($response);
?>