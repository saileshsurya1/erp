<?php include("../config.php"); ?>

<?php

	if(isset($_POST['consoidt'])) {

		$consoidt = $_POST['consoidt'];
		
		if(isset($_POST['basic'])) {
			$basic = $_POST['basic'];
		}
		
		if(isset($_POST['ctc'])) {
			$ctc = $_POST['ctc'];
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
		  $b = $basic;
		  //if($consolidated_or_nt == 'No'){
		  $c = round($b*($a/100), 2);
		  //} else {
			  //$c = 0;
		  //}
		  
		  
		  $qrydta1 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPS'";
		  $qry_exc1 = mysqli_query($con, $qrydta1);
		  $fetch1 = mysqli_fetch_object($qry_exc1); 
		  $a1 = $fetch1->value;
		  $b1 = $basic;
		  //if($consolidated_or_nt == 'No'){
		  $c1 = round($b1*($a1/100), 2);
		  //} else {
			//$c1 = 0;  
		  //}
		  
		  $qrydta2 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPF'";
		  $qry_exc2 = mysqli_query($con, $qrydta2);
		  $fetch2 = mysqli_fetch_object($qry_exc2); 
		  $a2 = $fetch2-> value;
		  $b2 = $basic;
		  //if($consolidated_or_nt == 'No'){
		  $c2 = $b2*($a2/100);
		  //} else {
			//$c2 = 0;  
		  //}
		  
		  
		  $fnl_sal=$ctc;
		  $c21 = $c1+$c2;
		  $sal1 = $fnl_sal-$c21;//for internal calculation
		  //gross calculation
		  $qrydta4 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYER'";
		  $qry_exc4 = mysqli_query($con, $qrydta4);
		  $fetch4 = mysqli_fetch_object($qry_exc4);
		  $a4 = $fetch4->value;
		  $amnt_to_cal_gross = round($sal1*100/(100+$a4), 2);
		  if($amnt_to_cal_gross<=$amount_fr_esi){
			  $esi = 'Yes';
		  }else{
			  $esi = 'No';
		  }
		  /*if($amnt_to_cal_gross > $amount_fr_esi || $consolidated_or_nt == "Yes"){
			$gross_sal = $sal1;  
		  } else {
			 $gross_sal =  $amnt_to_cal_gross;
		  }		  
		  if($gross_sal>$amount_fr_esi || $consolidated_or_nt == 'Yes'){
		  $c4 = 0;
		  } else {
			$c4 = round($gross_sal*($a4/100), 2);  
		  }*/
		echo $esi.'*'.$basic;  
	}
		  ?>