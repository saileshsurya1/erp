<?php include("../config.php"); ?>
<?php
if(isset($_POST['ctc'])) {
	$consoidt = $_POST['consoidt'];

	if(isset($_POST['basic'])) {
		$bsic = $_POST['basic'];
	}

	if(isset($_POST['ctc'])) {
		$ctc = $_POST['ctc'];
	}

	if(isset($_POST['appoindfr'])){
		$appointedfr = $_POST['appoindfr'];	
	}

	if(isset($_POST['hra'])){
		$hra = $_POST['hra'];	
	}

	if(isset($_POST['ca'])){
		$ca = $_POST['ca'];	
	}

	if(isset($_POST['ma'])){
		$ma = $_POST['ma'];	
	}

	$t = $consoidt;

	//$u = $grd;

  	/*$qrydta = "SELECT * FROM `hr_mstr_grade` WHERE `id`='$grd'";

  	$exec_qry = mysqli_query($con, $qrydta);

  	$ftchdta = mysqli_fetch_object($exec_qry);

  	$grd_name = $ftchdta->grade_name;

	$qry = "SELECT * FROM `hr_mstr_sal_component` WHERE `grade` = '$grd_name'";

	$exec_qry = mysqli_query($con, $qry);

	$ftch = mysqli_fetch_object($exec_qry);*/

	$qrydta31 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI APPLICABLE UPTO'";
	$qry_exc31 = mysqli_query($con, $qrydta31);
	$fetch31 = mysqli_fetch_object($qry_exc31);
	$amount_fr_esi = $fetch31->value;

	$qrydta = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYEE'";
	$qry_exc = mysqli_query($con, $qrydta);
	$fetch = mysqli_fetch_object($qry_exc);

	$a = $fetch->value;
	$b = $bsic;

	if($consoidt == 'No'){
		$c = round($b*($a/100), 2);
	  	$d = ($b*($a/100));
	}
	else {
		$c = 0;
		$d = 0;
	} //$d : EPF of EMPLOYEE (12%)
  
	$qrydta1 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPS'";
	$qry_exc1 = mysqli_query($con, $qrydta1);
	$fetch1 = mysqli_fetch_object($qry_exc1); 

	$a1 = $fetch1->value;
	$b1 = $bsic;

	if($consoidt == 'No'){
		$c1 = round($b1*($a1/100), 2);
		$d1 = ($b1*($a1/100));
	}
	else {
		$c1 = 0; 
       	$d1 = 0;			
	}

	$qrydta2 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPF'";
	$qry_exc2 = mysqli_query($con, $qrydta2);
	$fetch2 = mysqli_fetch_object($qry_exc2); 
	$a2 = $fetch2-> value;

	$b2 = $bsic;

	if($consoidt == 'No'){
		$c2 = $b2*($a2/100);
	  	$d2 = $b2*($a2/100);
	}
	else {
		$c2 = 0;
       	$d2 = 0;			
	}

	$d21 = $d1 + $d2;
	$fnl_sal = $ctc;

	$c21 = $c1 + $c2;
	$sal1 = $fnl_sal-$c21; //for internal calculation
	$sal2 = $fnl_sal-$d21;

	//GROSS SALARY CALCULATION PROCESS
	//------------------------------------------------------------------------------------------
	$qrydta4 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYER'";
	$qry_exc4 = mysqli_query($con, $qrydta4);
	$fetch4 = mysqli_fetch_object($qry_exc4);
	$a4 = $fetch4->value; // ESI EMPLOYER Value = 3.25

	//$amnt_to_cal_gross = round($sal1*100/(100+$a4), 2);
	//$amnt_to_cal_gross1 = (($sal2*100)/(100+$a4));

	//Modified by AMIT on 10-01-2023
	if($sal1 > $amount_fr_esi || $sal2 > $amount_fr_esi){
		$amnt_to_cal_gross = $sal1; 
       	$amnt_to_cal_gross1 = $sal2;
	}
	else{
		$amnt_to_cal_gross = round($sal1*100/(100 + $a4), 2);
		$amnt_to_cal_gross1 = (($sal2*100)/(100 + $a4));
	}

	if($amnt_to_cal_gross<=$amount_fr_esi){
		$esi = 'Yes';
	}
	else{
		$esi = 'No';
	}

	if($amnt_to_cal_gross > $amount_fr_esi || $consoidt == "Yes"){
		$gross_sal = $sal1; 
       	$gross_sal1 = $sal2;			
	}
	else {
		$gross_sal =  $amnt_to_cal_gross;
		$gross_sal1 = $amnt_to_cal_gross1;
	}	

	//$gross_sal1 = round($gross_sal, 3);	

	if($gross_sal>$amount_fr_esi || $consoidt == 'Yes'){
		$c4 = 0;
	  	$d4 = 0;
	}
	else {
		$c4 = round($gross_sal*($a4/100), 2);
       	$d4 = ($gross_sal1*($a4/100));			
	}

	$qrydta3 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYEE'";
	$qry_exc3 = mysqli_query($con, $qrydta3);
	$fetch3 = mysqli_fetch_object($qry_exc3);
    $a3 = $fetch3->value;

	if($gross_sal>$amount_fr_esi || $consoidt == 'Yes'){
		$c3 = 0;
	  	$d3 = 0;
	}
	else {
		$c3 = round($gross_sal*($a3/100), 2);  
		$d3 = ($gross_sal1*($a3/100));
	}

	//------------------------------------------------------------------------------------------------

	//get incentive amount according to appointed_for location...

	if(isset($appointedfr) == 'Site') { 
		$incentvv = $gross_sal*(10/100);
	  	$incentv  = round($incentvv, 2);
	  	$incentv1 = ($gross_sal1)*(10/100);
	}
	else {
		$incentvv = 0;
	   	$incentv =  0;
      	$incentv1 = 0;		   
	}

	//gross amount yearly

	$gross_amnt_agg = $gross_sal1 * 12;
	$gross_yrly = round($gross_amnt_agg, 2);

	// echo $gross_yrly;

   	//incentive amount yearly	

    $incentv_amnt_agg = $incentvv * 12;
	$yrlyincentv = round($incentv_amnt_agg, 2);

   	//get special allowance amount to show in form
   	# Here d:12% of EMP EPF, d3: 0.75% of EMPLOYEE ESI

    //$spclallowance = ($gross_sal1)-($bsic + $hra + $ca + $ma + $d + $d3 + $incentv1);
    $spclallowance = ($gross_sal1)-($bsic + $hra + $ca + $ma) - ($incentv1);
	$spclallowance_amount = round($spclallowance, 2);

   	//special allowance amount yearly
    $spclallowance_amnt_agg = $spclallowance * 12;
	$spclallowance_yrly = round($spclallowance_amnt_agg, 2);

  	//DEDUCTION CALCULATIONS...PF EMPLOYEES...

 	$pfpercnt = round($a, 2);
  	$pfemployeeper =  $pfpercnt . "%";
  	$pfemployeesmnthlyamnt = round($c, 2);
  	$c_yrly = $c * 12;
  	$pfemployeesyrlyamnt = round($c_yrly, 2);

  	//DEDUCTION CALCULATIONS...PF EMPLOYERS...
  	$pfpercnt1 = round($a1+$a2, 2);
  	$pfemployerper = $pfpercnt1 . "%";
  	$pfemployersmnthlyamnt = round(($c1+$c2), 2);

  	$c_yrly1 =($c1+$c2) * 12;
  	$pfemployersyrlyamnt = round($c_yrly1, 2);

  	//DEDUCTION CALCULATIONS...ESI EMPLOYEES...

  	$esipercnt = $a3 . "%";
  	$esiemployeemnthlyamnt = round($c3, 2);

	$esiempyrly = $d3*12;
	$esiemployeeyrlyamnt = round($esiempyrly, 2);

   	//DEDUCTION CALCULATIONS...ESI EMPLOYER...

   	$esipercnt1 = $a4 . "%";
   	$esiemployermnthlyamnt = round($c4, 2);

   	$esiempyrly1 = $d4*12;
   	$esiemployeryrlyamnt = round($esiempyrly1, 2);

  	//PROFESSIONAL TAX

  	$qry_ded_mstr = mysqli_query($con,"SELECT yearly_amount, subtypenm FROM hr_tax_deduction_master a, hr_tax_deduction_master_basic_info b, fin_grouping_subtype c WHERE c.id=b.subtype AND a.unique_id=b.unique_id AND b.approve_status='1' AND '$fnl_sal' BETWEEN a.range_from AND a.range_to");
	$ftch_ded_mstr = mysqli_fetch_object($qry_ded_mstr);
	$ded_val = $ftch_ded_mstr->yearly_amount;
	$ded_val = 0;

	//$prof_tax_mnthly = round(($ded_val)/12, 2);//monthly tax	
    //$proftaxyrly = round($ded_val, 2);//yearly tax

	$prof_tax_mnthly = 0;
	$proftaxyrly = 0;

	//TOTAL DEDUCTION

    $ttldeduction = $d + $d1 + $d2 + $d3 + $d4 + (($ded_val)/12);
	$ttldeductionmnthly = round($ttldeduction, 2);//monthly	

	$ttldeductionval = $ttldeduction*12;
	$ttldeductionyrly = round($ttldeductionval, 2);//yearly

	//NET SALARY PAYABLE

	$netsal = $fnl_sal-$ttldeduction;
	$netsalmnthly = round($netsal, 2);//monthly

	$nt_sal = ($netsal * 12);
	$ntsalyrly = round($nt_sal, 2);//yearly

	//CTC MONTHLY/YEARLY

	$ctcmnthly = round($fnl_sal, 2);//monthly
	$ctc_yrly = $fnl_sal * 12;
	$ctcyrly = round($ctc_yrly, 2);//yearly


	//INTERIM ANNUAL BONOUS

    $intrmanulbonous = round($fnl_sal, 2);//yearly

	 
	//LTA
	$yrly_amount = $netsal*12;
	$act_val = $yrly_amount*(5/100);
	$ltayearly = round($act_val, 2);//yearly

	 
	//RETENTION BONOUS

    $yrly_amount1 = $netsal*12;
	$act_val1 = $yrly_amount1*(7.5/100);
	$retentionbonousyrly = round($act_val1, 2);//yearly


	//GRATUITY

	$bscic = $bsic/2;
	$gratuityrly = round($bscic, 2);//yearly


	//TOTAL MONTHLY CTC 

   	$yrly_ctc = $fnl_sal*12;
   	$ttl_ctc = $ctc + $act_val + $act_val1 + $bscic + $yrly_ctc;
   	$ttl_ctc11 = $ttl_ctc/12;
   	//$ttlctcyrly = round($ttl_ctc11, 2);

	//TOTAL ANNUAL CTC 

 	//$ttlctcyrly1 = round($ttl_ctc,2);

   	$ttlctcyrly = round($fnl_sal, 2); //monthly
   	$ctc_yrly = $fnl_sal * 12;
   	$ttlctcyrly1 = round($ctc_yrly, 2); //yearly

  	//echo $gross_sal.'*'.$incentv.'*'.$spclallowance_amount.'*'.$yrlyincentv.'*'.$spclallowance_yrly.'*'.$gross_yrly.'*'.$pfemployeeper.'*'.$pfemployeesmnthlyamnt.'*'.$pfemployeesyrlyamnt.'*'.$pfemployersmnthlyamnt.'*'.$pfemployersyrlyamnt.'*'.$pfemployerper.'*'.$esiemployeemnthlyamnt.'*'.$esiemployeeyrlyamnt.'*'.$esipercnt.'*'.$esiemployermnthlyamnt.'*'.$esiemployeryrlyamnt.'*'.$esipercnt1.'*'.$prof_tax_mnthly.'*'.$proftaxyrly.'*'.$ttldeductionmnthly.'*'.$ttldeductionyrly.'*'.$netsalmnthly.'*'.$ntsalyrly.'*'.$ctcmnthly.'*'.$ctcyrly.'*'.$intrmanulbonous.'*'.$ltayearly.'*'.$retentionbonousyrly.'*'.$gratuityrly.'*'.$ttlctcyrly.'*'.$ttlctcyrly1;  

  	echo $gross_sal.'*'.$incentv.'*'.$spclallowance_amount.'*'.$yrlyincentv.'*'.$spclallowance_yrly.'*'.$gross_yrly.'*'.$pfemployeeper.'*'.$pfemployeesmnthlyamnt.'*'.$pfemployeesyrlyamnt.'*'.$pfemployersmnthlyamnt.'*'.$pfemployersyrlyamnt.'*'.$pfemployerper.'*'.$esiemployeemnthlyamnt.'*'.$esiemployeeyrlyamnt.'*'.$esipercnt.'*'.$esiemployermnthlyamnt.'*'.$esiemployeryrlyamnt.'*'.$esipercnt1.'*'.$prof_tax_mnthly.'*'.$proftaxyrly.'*'.$ttldeductionmnthly.'*'.$ttldeductionyrly.'*'.$netsalmnthly.'*'.$ntsalyrly.'*'.$ctcmnthly.'*'.$ctcyrly.'*'.$ttlctcyrly.'*'.$ttlctcyrly1;  
}?>