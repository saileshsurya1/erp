<?php
ob_start();
error_reporting(E_ERROR | E_PARSE);
require_once('../auth.php');
require_once('../config.php');
require_once('function.php'); 
include_once("mpdf/mpdf/mpdf.php");

$did = $_GET['did'];

//if(isset($_GET['did'])){

$a = mysqli_query($con,"SELECT x.* from hr_onboarding_cvshortlisting_walkin_merge x where x.id='$did'");	

$b = mysqli_fetch_object($a);

if($b->from_cvshrtlst_or_walkin == "from cv"){
	$result = mysqli_query($con,"SELECT x.*, z.appontd_fr, z.consolidated_or_nt, z.basic, z.hra, z.ca, z.ma, y.cur_loc, o.organisation, o.ltrhead_image, h.organisation_id, q.lname, h.created_on, h.financial_year, h.offr_ref_id_auto, z.* from hr_onboarding_cvshortlisting_walkin_merge x, hr_cv_shortlisting_format y, hr_onboarding_raise_request z, prj_organisation o, hr_onboarding_raise_offerltr h, hr_location q  where h.organisation_id = o.id AND h.row_id = x.id AND y.id = x.row_id AND x.loctn=q.id AND x.id = z.row_id AND x.id='$did'");
}

else if($b->from_cvshrtlst_or_walkin == "from walkin"){
	$result = mysqli_query($con,"SELECT x.*, z.appontd_fr, z.consolidated_or_nt, z.basic, z.hra, z.ca, z.ma, y.job_infrmton, o.organisation, o.ltrhead_image, q.lname, h.organisation_id, h.created_on, h.financial_year, h.offr_ref_id_auto, z.* from hr_onboarding_cvshortlisting_walkin_merge x, hr_walk_in_interview y, prj_organisation o, hr_onboarding_raise_offerltr h, hr_onboarding_raise_request z, hr_location q where h.organisation_id = o.id AND h.row_id = x.id AND y.id = x.row_id AND x.id = z.row_id AND x.loctn=q.id AND x.id='$did'");	
} 

while($fetch=mysqli_fetch_object($result))
{   
	if($b->from_cvshrtlst_or_walkin == "from cv"){
		$val = $fetch->cur_loc;
	}

	else if($b->from_cvshrtlst_or_walkin == "from walkin"){
		$val = $fetch->job_infrmton;
	}	

		$name = $fetch->per_name;

		$email = $fetch->email_id;

		$fnl_sal = $fetch->final_salary;

		$joining_dt = $fetch->joining_date;

		$job_title = $fetch->apply_pos;

		$location = $fetch->lname;

		$organisation_id = $fetch->organisation_id;

		$ltr_head = $fetch->ltrhead_image;

		$organisation_name = $fetch->organisation;

		$first_qrtr_incr   = $fetch->first_qrtr_incr;

		$guardian_nm = $fetch->father_spouse_name;

		$address = $fetch->address;

		$fiscal_year = $fetch->financial_year;

		$auto_inc_id = $fetch->offr_ref_id_auto;

		$current_date = date('Y-m-d');

		$appoindfr = $fetch->appontd_fr;

		$consolidated_or_nt = $fetch->consolidated_or_nt;

		//$grade = $fetch->grade;

		//$qry = "SELECT * FROM `hr_mstr_grade` WHERE `id`='$grade'";

		//$exec_qry = mysqli_query($con, $qry);

		//$ftch = mysqli_fetch_object($exec_qry);

		//$grd_name = $ftch->grade_name;

		$basic = $fetch->basic;

		$hra1 = $fetch->hra;

		$ca1 = $fetch->ca;

		$ma1 = $fetch->ma;

		$created_on = $fetch->created_on;

		$createDate = new DateTime($created_on);

		$offer_dt = $createDate->format('Y-m-d');

		//echo $current_date;

		//$data1 = getDtls($con, 'cur_loc', 'hr_cv_shortlisting_format', );
	}

	$mpdf = $mpdf = new mPDF('c',    // mode - default ''

	 '',    // format - A4, for example, default ''

	 0,     // font size - default 0

	 '',    // default font family

	 15,    // margin_left

	 15,    // margin right

	 16,    // margin top

	 16,    // margin bottom

	 9,     // margin header

	 9,     // margin footer

	 'P');  // L - landscape, P - portrait

 // Define the Header/Footer before writing anything so they appear on the first page

// Set a simple Footer including the page number

$mpdf->setFooter('{PAGENO}'); 



?>

<html lang="en">
	<head>
		<meta charset="utf-8">        
		<meta http-equiv="X-UA-Compatible" content="IE=edge">        
		<meta name="viewport" content="width=device-width, initial-scale=1">       

		<style>
			.salbrkup {
			  border: 1px solid black;
			  width:80%;
			}

			.alignright{
				text-align:right;
				border: 1px solid black;
				width:10%;
			}

			.salbrkalinment{
				width:10%;
			}

			.salbrkagpercntg{
				text-align:center;
				width:12%;
			}
		</style>
	</head>

	<body>
		<div id="page_print">
 			<div id="print_header">
 		</div>

 
	<div id="print_body">
		<div class="full_page">
			<?php 
			if($organisation_id == '1'){ ?>
		    	<div><img src="letterhead_img/image_surya.png"></img></div>
			<?php 
			} 
			else if($organisation_id == '2'){?>
		    	<div><img src="letterhead_img/image_suryam.png"></img></div>
		  	<?php 
			}
			else if($organisation_id == '4'){?>	
		    	<div><img src="letterhead_img/surya_enterprise.png"></img></div>
		  	<?php 
			}
			else if($organisation_id == '3'){?>	
		    	<div><img src="letterhead_img/wattplus.png"></img></div>
		  	<?php 
			} 
			else if($organisation_id == '7'){?>
		    	<div><img src="letterhead_img/sloartive.png"></img></div>
		  	<?php 
			}
			else{?>
				<!-- <img src="../master_fin/photo_id/<?php //echo $ltr_head; ?>" /> -->
			<?php }?>
	  	<div>
	 	
	</div>	

		<table>
		    <tr>
		 		<td width="100%">
		 	 		<b>Ref No: SI/HR-OL/BO-BBS/<?php echo $fiscal_year; ?>/<?php echo $auto_inc_id; ?></b> <br/>
				  	<?php
					$qry = mysqli_query($con, "SELECT cin_no FROM prj_organisation WHERE id='$organisation_id'");	
					$fetchdata = mysqli_fetch_object($qry);
					$cinno = $fetchdata->cin_no;
					echo "<b>CIN: $cinno </b>";
					?>
		  		</td>

			  	<td style="padding-left:20%">
			  		<b>Date: <?php echo date('jS F Y', strtotime($offer_dt));?></b>
			  	</td>
		  	</tr>
		</table>

		  <br><br>

		  <p><b>To</b></p>

		  Mr./Ms. <?php echo $name; ?>,<br>

		  C/O-<?php echo $guardian_nm;?>,

		  <div>
		  	<?php echo $address;?>,
		  </div>

		  Email: <?php echo $email; ?><br>

      <h4 style="padding-left:40%;"><b><u>OFFER LETTER</u></b></h4><br><br>

		  
			Dear Mr./Ms. <?php echo $name; ?>,<br><br>

			With reference to your application and subsequent interviews you had with us, we are pleased to offer you the post of <?php echo $job_title;?> for <?php echo $location;?> Office. Your Total CTC would be Rs. <?php echo $fnl_sal;?>/- Per Month (Rs. <?php echo AmountInWords($fnl_sal);?> per month) as per the discussion we had during the time of interview. The detailed salary breakup is provided in Salary Components sheets. Your joining date will be on <?php echo $joining_dt;?> (<?php echo date('d F Y', strtotime($joining_dt));?>) failing which the offer stands automatically cancelled. 

			Please carry along with you the following original documents (returnable) on the date of joining and two sets of photocopies of the same to submit to the personnel department, at the time of your joining.<br><br> 

			1)	Photocopies of all Educational documents &  Certificates (from 10th Std onwards till your highest qualification) and Technical Certificates<br>

			2)	Photocopies of Offer Letter, Appointment Letter, Increment Letter, Relieving Letter, Last 3 months salary slips from previous employer/employers<br>

			3)	2 Passport Size Photographs<br>

			4)	Photocopy of Adhar Card (Self & Dependants)<br>

			5)	Address Proof<br>

			6)	PAN Card<br>

			7)	Bank Pass Book Front Page (with the account number, name & IFSC Code etc)<br>

			8)	Photocopies of any extra-curricular achievement certificates<br>

			9)	Security Cheque in the name of the company<br>



			Please confirm your acceptance by signing & returning the duplicate copy of this letter.<br><br> 



			*Note: While joining the services with our company you would be required to mention immediately with details of civil or criminal cases instituted against you, in any court of law or any complaint/show cause notice/prosecution with/by any police station or by any statutory authority. Any act in breach of this term would entail initiation of appropriate action as deemed fit by the company.<br><br> 



			**Note: The first six (6) months of your employment is considered your Probation Period. During probation period the appointment may be terminated by either party by giving 15 day notice in writing to the other party or on payment of 15 days salary in lieu of notice.<br><br>



			***Note: During your Service period if the company found any type of false information which you have provided during the time of joining then the company will take any type of action without giving prior notice.<br><br>



			<?php if($first_qrtr_incr == 'Yes') { ?>

			****Note: Performance Review to be done after completion of First 3 months of job & rated into A,B,C & D Category. For Category-A increment can be done of Rs. 3000, For Category-B increment can be done of Rs. 2000, For Category-C increment can be done of Rs. 1000, For Category-D the job can be terminated or extended for further 3 months according to Management’s Decision.<br><br>

			<?php } ?>

			<?php if($first_qrtr_incr == 'No'){ ?>

			****

			<?php } else { ?>

			*****

			<?php } ?>

			Note: The Posting Location can be transferred to any place at any point of time according to management’s Decision.<br><br>

			****** Note: From the date of sending offer letter you have 2 days to accept the letter, if you are not accepting the offer it stands cancelled. After accepting the offer letter if you are denying to join then you have to pay One-month salary to the company otherwise company will take legal actions against you.<br><br>

			******* Note: In case of the change in statutory law by the Government in future the composition of offered remuneration may change as per the new laws whereas the total CTC will remain the same.<br>

		  <br></br>

		  <br></br>

		  <table>

		  <tr>

		  <td>

		  Thanking You.<br>

		  Yours sincerely,

		  </td>

		  <br></br><br></br><br></br>

		  <td style="padding-left:65%;">

		  Acceptance

		  </td>

		  </tr><br></br><br></br><br></br>

		  <br></br><br></br><br></br>

		  <tr>

		  <td style="width:100%;">

		  K.K. Singh<br>

		  For <?php echo $organisation_name; ?>

		  </td>

		  <td style="padding-left:65%;">

		 Signature 

		  </td>

		  </tr>

		  <tr>

		  <td></td>

		  </tr>

		  </table>

		  <?php

		  // Suman Changes
		$qrydta = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYEE'";
		$qry_exc = mysqli_query($con, $qrydta);
		$fetch = mysqli_fetch_object($qry_exc);
		$qrydta1 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPS'";
		$qry_exc1 = mysqli_query($con, $qrydta1);
		$fetch1 = mysqli_fetch_object($qry_exc1);
		$qrydta2 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPF'";
		$qry_exc2 = mysqli_query($con, $qrydta2);
		$fetch2 = mysqli_fetch_object($qry_exc2);	
		if($consolidated_or_nt=="Yes"){
			$a = 0;
			$b = 0;
			$c= 0;			
		} else{		
			$a = $basic*($fetch->value/100);
			$b = $basic*($fetch1->value/100);
			$c = $basic*($fetch2->value/100);
		}
		$qrydta4 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYER'";
		$qry_exc4 = mysqli_query($con, $qrydta4);
		$fetch4 = mysqli_fetch_object($qry_exc4);
		$qrydta31 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI APPLICABLE UPTO'";
		$qry_exc31 = mysqli_query($con, $qrydta31);
		$fetch31 = mysqli_fetch_object($qry_exc31);		
		$gross_sal_calc = $fnl_sal-($b+$c);
		$gross_sal_calc1 = $gross_sal_calc*100/(100 + $fetch4->value);
			if($consolidated_or_nt=="Yes"){
				$gross_sal = $fnl_sal;
			}else{
				if($gross_sal_calc>=$fetch31->value){
					$gross_sal = $gross_sal_calc;
				}else{
					$gross_sal = $gross_sal_calc1;
				}
			}
			if($appoindfr=="Office"){
				$incentive = 0;
			} else{
				$incentive = $gross_sal*0.1;			
			}
			$splallw = $gross_sal-($basic+$hra1+$ca1+$ma1+$incentive);

			$qrydta3 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYEE'";
			$qry_exc3 = mysqli_query($con, $qrydta3);
			$fetch3 = mysqli_fetch_object($qry_exc3);
			if($consolidated_or_nt=="Yes"){
				$d = 0;
				$e = 0;
			}else{
				if($gross_sal>=$fetch31->value){
					$d=0;
					$e=0;
				}else{
					$d=$gross_sal*$fetch3->value/100;
					$e=$gross_sal*$fetch4->value/100;
				}
			}
			$ded = $a+$b+$c+$d+$e;
			
			$ra = round($a);
			$rb = round($b);
			$rc = round($c);
			$rd = round($d);
			$re = round($e);			
			$rded = round($ded);	
			$netsal = $fnl_sal-$rded;	
			$rincentive=round($incentive);
			$rsplallw=round($splallw);
			$rgross_sal=round($gross_sal);
			$actc= $fnl_sal*12;
			$absic = $basic*12;
			$ahra = $hra1*12;		
			$aca = $ca1*12;		
			$ama = $ma1*12;
			$aincentive = $rincentive*12;
			$asplallw = $rsplallw*12;
			$agross_sal = $gross_sal*12;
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
   	$esiemployeryrlyamnt = round($esiempyrly1);?>

		  <h4 style="padding-left:40%;"><b><u>SALARY BREAKUP</u></b></h4><br><br>

		  <table class="salbrkup" style="margin-left:10%;border-collapse:collapse;">

		  <tr class="salbrkup">

		  <td class="salbrkup">BASIC <?php //echo $appoindfr;?></td>

		  <td class="salbrkalinment"></td>

		  <td class="alignright">

		  <?php 					 
					  $bsic_amount = round($basic);
			 echo $bsic_amount; ?>

		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">HOUSE RENT ALLOWANCES <?php //echo $consolidated_or_nt;?></td>

		  <td class="salbrkalinment"></td>

		  <td class="alignright">

		  <?php 					  
					  $hra_amount = round($hra1);
					  echo $hra_amount;
					  ?>

		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">CONVEYANCE ALLOWANCES</td>

		  <td class="salbrkalinment"></td>

		  <td class="alignright">

		  <?php 					  
					  $ca_amount = round($ca1);
					  echo $ca_amount;
					  ?>

		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">MEDICAL ALLOWANCES</td>

		  <td class="salbrkalinment"></td>

		  <td class="alignright">

		  <?php 					  
					  $ma_amount = round($ma1);
					  echo $ma_amount; 
					  ?>

		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">INCENTIVE</td>

		  <td class="salbrkalinment"></td>

		  

		  <td class="alignright">

		  <?php	
					  echo $rincentive; 
					  ?>

		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">SPECIAL ALLOWANCES</td>

		  <td class="salbrkalinment"></td>

		  <td class="alignright">

		  <?php
						echo $rsplallw;
					  ?>

		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">GROSS SALARY</td>

		  <td class="salbrkalinment"></td>

		  <td class="alignright">

		  <?php					  
					  echo round($gross_sal);
					  ?>

		  </td>

		  </tr>

		  <tr>

		  <td colspan="3" style="text-align:center;"><b>DEDUCTIONS</b></td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">PROVIDENT FUND (EMPLOYEES CONTRIBUTION)</td>

		  <td class="salbrkagpercntg"><?php			      		  
					  echo $fetch->value . "%"; 
					  ?></td>

		  <td class="alignright">

		  <?php 					 
					  echo $ra;
					  ?>

		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">PROVIDENT FUND (EMPLOYER CONTRIBUTION)</td>

		  <td class="salbrkagpercntg"><?php	          	  
			  		echo $pfemployerper; 
			  		?></td>

		  <td class="alignright">
			  <?php					  
			      echo $pfemployersmnthlyamnt;
					  ?>
		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">ESI (EMPLOYEES CONTRIBUTION)</td>

		  <td class="salbrkagpercntg"><?php echo $esipercnt; ?></td>

		  <td class="alignright">
			  <?php 					  
					  echo $esiemployeemnthlyamnt;
					  ?>
		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">ESI (EMPLOYERS CONTRIBUTION)</td>

		  <td class="salbrkagpercntg"><?php echo $esipercnt1; ?></td>

		  <td class="alignright">
			  <?php 
				   	
				  	echo $esiemployermnthlyamnt;
				   	?>
		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">TOTAL DEDUCTIONS</td>

		  <td class="salbrkagpercntg"></td>

		  <td class="alignright">

		  <?php
					  echo $rded;
					  ?>

		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">NET SALARY PAYABLE</td>

		  <td class="salbrkagpercntg"></td>

		  <td class="alignright">

		  <?php 					  
					  echo $netsal;
					  ?>

		  </td>

		  </tr>

		  <tr class="salbrkup">

		  <td class="salbrkup">CTC</td>

		  <td class="salbrkagpercntg">Per Month</td>

		  <td class="alignright">

		  <?php					  
					  echo $fnl_sal;

					  ?>

		  </td>

		  </tr>

		  <?php //$i++; }}?>

		  </table>

		  <br></br>
	</div>

 </div>

</div>

</body>

</html>

<?php //} 

$html = ob_get_contents();

ob_end_clean();

//echo $html;

// send the captured HTML from the output buffer to the mPDF class for processing.

$mpdf->WriteHTML($html);

// D is for download, I is for browser output, F is for local save, S is to return as string.

$mpdf->Output('Offer Letter-'.date("Y-m-d").'.pdf', 'D'); 
//exit;

?>