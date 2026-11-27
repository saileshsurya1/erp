<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php //require_once('../new_header.php');?>

<?php
   if(isset($_POST['sbmtenqry'])){
   //echo 'hi';
   	$reqname = mysqli_real_escape_string($con, $_POST['reqname']);
   
   	$reqpost = mysqli_real_escape_string($con, $_POST['reqpost']);
   
   	$reqdept = mysqli_real_escape_string($con, $_POST['reqdept']);
   
   	$reqlocn = mysqli_real_escape_string($con, $_POST['reqlocn']);
   
   	$expsal = mysqli_real_escape_string($con, $_POST['expsal']);
   
   	$fnlsal = mysqli_real_escape_string($con, $_POST['fnlsal']);
   
   	$new_joiningdt = mysqli_real_escape_string($con, $_POST['new_joiningdt']);
   
   	$ftchid = $_POST['ftchid'];
   
   	$created_on = date('Y-m-d H:i:s');
   
   	//$grade =  mysqli_real_escape_string($con, $_POST['grd']);
   
   	$appntd_fr =  mysqli_real_escape_string($con, $_POST['appntd_fr']);
   
   	$consolidted = mysqli_real_escape_string($con, $_POST['consolidted']);
   
   	$company_name = mysqli_real_escape_string($con, $_POST['companyname']);
   
   	$fst_qtr_inc = mysqli_real_escape_string($con, $_POST['fst_qtr_inc']);
   
   	$basic = $_POST['basic'];
   
   	$hra = $_POST['hra'];
   
   	$ca = $_POST['ca'];
   
   	$ma = $_POST['ma'];
   
   	$gross = $_POST['gross'];
   
   	//additional components...added on 21/09/2022...
   
   	$bsicyrly = $_POST['basicyrly'];
   
   	$hrayrly = $_POST['hrayrly'];
   
   	$cayrly = $_POST['cayrly'];
   
   	$mayrly = $_POST['mayrly'];
   
   	$grossyrly = $_POST['grossyrly'];
   
   	$incentvmnthly = $_POST['incentv'];
   
   	$incentvyrly = $_POST['incentvyrly'];
   
   	$spclallowncmnthly = $_POST['spal'];
   
   	$spclallowncyrly = $_POST['spalyrly'];
   
   	$pfemployeemnthly = $_POST['pfemp'];
   
   	$pfemployeeyrly = $_POST['pfempyrly'];
   
   	$pfemployeeper =  $_POST['pfempyrly1'];
   
   	$pfemployermnthly = $_POST['pfemplor'];
   
   	$pfemployeryrly = $_POST['pfemploryrly'];
   
   	$pfemployerper =  $_POST['pfemploryrly1'];
   
   	$esiemployeemnthly = $_POST['esiemp'];
   
   	$esiemployeeyrly =  $_POST['esiempyrly'];
   
   	$esiemployeeper =  $_POST['esiempyrly1'];
   
   	$esiemployermnthly = $_POST['esiemplor'];
   
   	$esiemployeryrly =  $_POST['esiemploryrly'];
   
   	$esiemployerper =  $_POST['esiemploryrly1'];
   
   	/*$proftaxmnthly = $_POST['ptax'];
   	$proftaxyrly = $_POST['ptaxyrly'];*/
   
   	$ttldeductmnthly = $_POST['ttldeductn'];
   	$ttldeductyrly = $_POST['ttldeductnyrly'];
   
   	$ntsalmnthly = $_POST['ntsal'];
   	$ntsalyrly = $_POST['ntsalyrly'];
   
   	$ctcmnthly = $_POST['ctc'];
   	$ctcyrly = $_POST['ctcyrly'];
   	
   	$prfrmncpay = $_POST['prfrmncpay'];
   
   	/*$interimbonus = $_POST['intrmyrly'];
   	$lta = $_POST['ltayrly'];
   	$retentionbonous = $_POST['retentionyrly'];
   	$gratuity = $_POST['gratuityyrly'];
   
   	$ttlanualctcmnthly = $_POST['ttlanulctc'];
   	$ttlanualctcyrly = $_POST['ttlanulctc1'];*/
   
   	//Old Code to Insert Data, by Smita
   	//$query = "INSERT INTO hr_onboarding_raise_request (row_id, reqname, reqpost, department, location, exp_salary, final_salary, basic, hra, ca, ma, gross, joining_date, status, creation_date, apprv_status, apprv_status2, appontd_fr, consolidated_or_nt, basic_yrly, hra_yrly, ca_yrly, ma_yrly, gross_yrly, incentv_mnthly, incentv_yrly, spclalownc_mnthly, spclalownc_yrly, pf_employee_mnthly, pf_employee_yrly, pf_employee_per, pf_employer_mnthly, pf_employer_yrly, pf_employer_per, esi_employee_mnthly, esi_employee_yrly, esi_employee_per, esi_employer_mnthly, esi_employer_yrly, esi_employer_per, proftax_mnthly, proftax_yrly, ttldeduct_mnthly, ttldeduct_yrly, ntsal_mnthly, ntsal_yrly, ctc_mnthly, ctc_yrly, interimbonus, lta, retentionbonous, gratuity, ttlanualctcmnthly, ttlanualctcyrly) VALUES ('$ftchid', '$reqname', '$reqpost', '$reqdept', '$reqlocn', '$expsal', '$fnlsal', '$basic', '$hra', '$ca', '$ma', '$gross', '$new_joiningdt', '1', '$created_on', 'Pending', 'Not Raised', '$appntd_fr', '$consolidted', '$bsicyrly', '$hrayrly', '$cayrly', '$mayrly', '$grossyrly', '$incentvmnthly', '$incentvyrly', '$spclallowncmnthly', '$spclallowncyrly', '$pfemployeemnthly', '$pfemployeeyrly', '$pfemployeeper', '$pfemployermnthly', '$pfemployeryrly', '$pfemployerper', '$esiemployeemnthly', '$esiemployeeyrly', '$esiemployeeper', '$esiemployermnthly', '$esiemployeryrly', '$esiemployerper', '$proftaxmnthly', '$proftaxyrly', '$ttldeductmnthly', '$ttldeductyrly', '$ntsalmnthly', '$ntsalyrly', '$ctcmnthly', '$ctcyrly', '$interimbonus', '$lta', '$retentionbonous', '$gratuity', '$ttlanualctcmnthly', '$ttlanualctcyrly')";
   
   	$query = "INSERT INTO hr_onboarding_raise_request (row_id, reqname, reqpost, companyname, fst_qrtr_inc, department, location, exp_salary, final_salary, basic, hra, ca, ma, gross, joining_date, status, creation_date, apprv_status, apprv_status2, appontd_fr, consolidated_or_nt, basic_yrly, hra_yrly, ca_yrly, ma_yrly, gross_yrly, incentv_mnthly, incentv_yrly, spclalownc_mnthly, spclalownc_yrly, pf_employee_mnthly, pf_employee_yrly, pf_employee_per, pf_employer_mnthly, pf_employer_yrly, pf_employer_per, esi_employee_mnthly, esi_employee_yrly, esi_employee_per, esi_employer_mnthly, esi_employer_yrly, esi_employer_per, ttldeduct_mnthly, ttldeduct_yrly, ntsal_mnthly, ntsal_yrly, ctc_mnthly, ctc_yrly, pp_amount) VALUES ('$ftchid', '$reqname', '$reqpost', '$company_name', '$fst_qtr_inc', '$reqdept', '$reqlocn', '$expsal', '$fnlsal', '$basic', '$hra', '$ca', '$ma', '$gross', '$new_joiningdt', '1', '$created_on', 'Pending', 'Not Raised', '$appntd_fr', '$consolidted', '$bsicyrly', '$hrayrly', '$cayrly', '$mayrly', '$grossyrly', '$incentvmnthly', '$incentvyrly', '$spclallowncmnthly', '$spclallowncyrly', '$pfemployeemnthly', '$pfemployeeyrly', '$pfemployeeper', '$pfemployermnthly', '$pfemployeryrly', '$pfemployerper', '$esiemployeemnthly', '$esiemployeeyrly', '$esiemployeeper', '$esiemployermnthly', '$esiemployeryrly', '$esiemployerper', '$ttldeductmnthly', '$ttldeductyrly', '$ntsalmnthly', '$ntsalyrly', '$ctcmnthly', '$ctcyrly','$prfrmncpay')";
   	$sql = mysqli_query($con, $query);
   	echo mysqli_query($con);
  
   
   	if($sql){
   		$msg = "Request Data Updated Successfully."; 
   		$qryupd3 = "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `req_raise` = 'Completed', `apprv_status` = 'Pending' WHERE `id` = $ftchid";
   		//echo "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `req_raise` = 'Completed', `apprv_status` = 'Pending' WHERE `id` = $ftchid";
   		$updqry3 = mysqli_query($con, $qryupd3);
   		echo mysqli_query($con);
   	
   	
   	}
   	//echo "INSERT INTO hr_onboarding_raise_request (row_id, reqname, reqpost, department, location, exp_salary, final_salary ,joining_date , status , creation_date) VALUES ('$ftchid', '$reqname', '$reqpost', '$reqdept', '$reqlocn', '$expsal', '$fnlsal', '$new_joiningdt', '1', '$created_on')";
   }?>