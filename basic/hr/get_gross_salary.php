<?php include("../config.php"); ?>
<?php  
if(isset($_POST['ctc']) && isset($_POST['basic']) && isset($_POST['appoindfr']) && isset($_POST['hra']) && isset($_POST['ca']) && isset($_POST['ma']) && isset($_POST['consoidt'])) {
		$consoidt = $_POST['consoidt'];
		$bsic = $_POST['basic'];	
		$ctc = $_POST['ctc'];	
		$appointedfr = $_POST['appoindfr'];		
		$hra = $_POST['hra'];		
		$ca = $_POST['ca'];		
		$ma = $_POST['ma'];	
		$qrydta = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYEE'";
		$qry_exc = mysqli_query($con, $qrydta);
		$fetch = mysqli_fetch_object($qry_exc);
		$qrydta1 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPS'";
		$qry_exc1 = mysqli_query($con, $qrydta1);
		$fetch1 = mysqli_fetch_object($qry_exc1);
		$qrydta2 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPF'";
		$qry_exc2 = mysqli_query($con, $qrydta2);
		$fetch2 = mysqli_fetch_object($qry_exc2);	
		if($consoidt=="Yes"){
			$a = 0;
			$b = 0;
			$c= 0;			
		} else{		
			$a = $bsic*($fetch->value/100);
			$b = $bsic*($fetch1->value/100);
			$c = $bsic*($fetch2->value/100);
		}
		$qrydta4 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYER'";
		$qry_exc4 = mysqli_query($con, $qrydta4);
		$fetch4 = mysqli_fetch_object($qry_exc4);
		$qrydta31 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI APPLICABLE UPTO'";
		$qry_exc31 = mysqli_query($con, $qrydta31);
		$fetch31 = mysqli_fetch_object($qry_exc31);		
		$gross_sal_calc = $ctc-($b+$c);
		$gross_sal_calc1 = $gross_sal_calc*100/(100 + $fetch4->value);
			if($consoidt=="Yes"){
				$gross_sal = $ctc;
			}else{
				if($gross_sal_calc>=$fetch31->value){
					$gross_sal = $gross_sal_calc;
					
				}else{
					$gross_sal = $gross_sal_calc1;
					
				}
			}
			$loctn = strtolower($appointedfr);
			if($loctn=="office"){
				$incentive = 0;
			} else{
				$incentive = $gross_sal*0.1;			
			}
			$splallw = $gross_sal-($bsic+$hra+$ca+$ma+$incentive);

			$qrydta3 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYEE'";
			$qry_exc3 = mysqli_query($con, $qrydta3);
			$fetch3 = mysqli_fetch_object($qry_exc3);
			if($consoidt=="Yes"){
				$d = 0;
				$e = 0;
				$esi_appli = 'No';
				$epf_appli = 'No';
			}else{
				if($gross_sal>=$fetch31->value){
					$d=0;
					$e=0;
					$esi_appli = 'No';
				}else{
					$d=$gross_sal*$fetch3->value/100;
					$e=$gross_sal*$fetch4->value/100;
					$esi_appli = 'Yes';
				}
				$epf_appli = 'Yes';
			}
			$ded = $a+$b+$c+$d+$e;
			
			$ra = round($a);
			$rb = round($b);
			$rc = round($c);
			$rd = round($d);
			$re = round($e);			
			$rded = round($ded);	
			$netsal = $ctc-$rded;	
			$rincentive=round($incentive);
			$rsplallw=round($splallw);
			$rgross_sal=round($gross_sal);
			$actc= $ctc*12;
			$absic = $bsic*12;
			$ahra = $hra*12;		
			$aca = $ca*12;		
			$ama = $ma*12;
			$aincentive = $rincentive*12;
			$asplallw = $rsplallw*12;
			$agross_sal = round($gross_sal*12);
			$aa=$ra*12; //EPF EMPLOYEE
			$ab=$rb*12; //EPF EMPLOYER EPS
			$ac=$rc*12; //EPF EMPLOYER EPF
			$ad=$rd*12; //ESI EMPLOYEE
			$ae=$re*12; //ESI EMPLOYER
			$aded= $rded*12;
			$anetsal=$netsal*12;
			$pfpercnt = round($fetch->value);
  	$pfemployeeper =  $pfpercnt . "%";
  	$pfemployeesmnthlyamnt = round($a);
  	$c_yrly = $a * 12;
  	$pfemployeesyrlyamnt = round($c_yrly);

  	//DEDUCTION CALCULATIONS...PF EMPLOYERS...
  	$pfpercnt1 = round($fetch1->value+$fetch2->value);
  	$pfemployerper = $pfpercnt1 . "%";
  	$pfemployersmnthlyamnt = round($b+$c);

  	$c_yrly1 =($b+$c)*12;
  	$pfemployersyrlyamnt = round($c_yrly1);

  	//DEDUCTION CALCULATIONS...ESI EMPLOYEES...

  	$esipercnt = $fetch3->value . "%";
  	$esiemployeemnthlyamnt = round($d);

	$esiempyrly = $ad;
	$esiemployeeyrlyamnt = round($esiempyrly);

   	//DEDUCTION CALCULATIONS...ESI EMPLOYER...

   	$esipercnt1 = $fetch4->value . "%";
   	$esiemployermnthlyamnt = round($e);

   	$esiempyrly1 = $ae;
   	$esiemployeryrlyamnt = round($esiempyrly1);

  	echo $rgross_sal.'*'.$rincentive.'*'.$rsplallw.'*'.$aincentive.'*'.$asplallw.'*'.$agross_sal.'*'.$pfemployeeper.'*'.$pfemployeesmnthlyamnt.'*'.$pfemployeesyrlyamnt.'*'.$pfemployersmnthlyamnt.'*'.$pfemployersyrlyamnt.'*'.$pfemployerper.'*'.$esiemployeemnthlyamnt.'*'.$esiemployeeyrlyamnt.'*'.$esipercnt.'*'.$esiemployermnthlyamnt.'*'.$esiemployeryrlyamnt.'*'.$esipercnt1.'*'.$rded.'*'.$aded.'*'.$netsal.'*'.$anetsal.'*'.$ctc.'*'.$actc.'*'.$esi_appli.'*'.$epf_appli;  
}?>