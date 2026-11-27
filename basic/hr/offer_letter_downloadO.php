<?php
require_once('../auth.php');
require_once('../config.php');
require_once('function.php'); 

include_once("mpdf/mpdf/mpdf.php");

$did = $_GET['did'];

//if(isset($_GET['did'])){

$a = mysqli_query($con,"select x.* from hr_onboarding_cvshortlisting_walkin_merge x where x.id='$did'");	

$b = mysqli_fetch_object($a);

if($b->from_cvshrtlst_or_walkin == "from cv"){
	$result = mysqli_query($con,"select x.*, z.appontd_fr, z.consolidated_or_nt, z.basic, z.hra, z.ca, z.ma, y.cur_loc, o.organisation, o.ltrhead_image, h.organisation_id, q.lname, h.created_on, h.financial_year, h.offr_ref_id_auto, z.* from hr_onboarding_cvshortlisting_walkin_merge x, hr_cv_shortlisting_format y, hr_onboarding_raise_request z, prj_organisation o, hr_onboarding_raise_offerltr h, hr_location q  where h.organisation_id = o.id AND h.row_id = x.id AND y.id = x.row_id AND x.loctn=q.id AND x.id = z.row_id AND x.id='$did'");
}

else if($b->from_cvshrtlst_or_walkin == "from walkin"){
	$result = mysqli_query($con,"select x.*, z.appontd_fr, z.consolidated_or_nt, z.basic, z.hra, z.ca, z.ma, y.job_infrmton, o.organisation, o.ltrhead_image, q.lname, h.organisation_id, h.created_on, h.financial_year, h.offr_ref_id_auto, z.* from hr_onboarding_cvshortlisting_walkin_merge x, hr_walk_in_interview y, prj_organisation o, hr_onboarding_raise_offerltr h, hr_onboarding_raise_request z, hr_location q where h.organisation_id = o.id AND h.row_id = x.id AND y.id = x.row_id AND x.id = z.row_id AND x.loctn=q.id AND x.id='$did'");	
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

$mpdf = $mpdf = new mPDF('c', // mode - default ''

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
ob_start();
?>

<html lang="en">
	<head>
		<meta charset="utf-8">        
		<meta http-equiv="X-UA-Compatible" content="IE=edge">        
		<meta name="viewport" content="width=device-width, initial-scale=1">       

		<style>
			.salbrkup {
			  border: 1px solid black;
			}

			.alignright{
				text-align:right;
				border: 1px solid black;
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
			<div id="print_header"></div>

 			<div id="print_body">
				<div class="full_page"><div>
	 				<img src="../master_fin/photo_id/<?php echo $ltr_head; ?>"></img>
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

		  	<br>

		  	<p><b>To</b></p>

			  Mr./Ms. <?php echo $name; ?>,<br>
			  C/O-<?php echo $guardian_nm;?>,
		  <div>

		  <?php echo $address;?>,

		  </div>

		  Email: <?php echo $email; ?><br>

      <h4 style="padding-left:40%;"><b><u>OFFER LETTER</u></b></h4><br><br>

		  <div style="text-align: justify;">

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

				* Note: While joining the services with our company you would be required to mention immediately with details of civil or criminal cases instituted against you, in any court of law or any complaint/show cause notice/prosecution with/by any police station or by any statutory authority. Any act in breach of this term would entail initiation of appropriate action as deemed fit by the company.<br><br> 

				** Note: The first six (6) months of your employment is considered your Probation Period. During probation period the appointment may be terminated by either party by giving 15 day notice in writing to the other party or on payment of 15 days salary in lieu of notice.<br><br>

				*** Note: During your Service period if the company found any type of false information which you have provided during the time of joining then the company will take any type of action without giving prior notice.<br><br>


				<?php if($first_qrtr_incr == 'Yes')
				{ ?>
					**** Note: Performance Review to be done after completion of First 3 months of job & rated into A,B,C & D Category. For Category-A increment can be done of Rs. 3000, For Category-B increment can be done of Rs. 2000, For Category-C increment can be done of Rs. 1000, For Category-D the job can be terminated or extended for further 3 months according to Management’s Decision.<br><br>
				<?php 
				} ?>

				<?php if($first_qrtr_incr == 'No'){ ?>

				****

				<?php }
				else { ?>

				*****

				<?php } ?>

				Note: The Posting Location can be transferred to any place at any point of time according to management’s Decision.<br><br>

				****** Note: From the date of sending offer letter you have 2 days to accept the letter, if you are not accepting the offer it stands cancelled. After accepting the offer letter if you are denying to join then you have to pay One-month salary to the company otherwise company will take legal actions against you.<br><br>

				******* Note: In case of the change in statutory law by the Government in future the composition of offered remuneration may change as per the new laws whereas the total CTC will remain the same.<br>
			</div>

		  <br>
		  <table>
		  	<tr>
		  		<td>
					  Thanking You.<br>

					  Yours sincerely,
		  		</td>

		  		<br><br><br>

		  		<td style="padding-left:65%;"> Acceptance </td>

		  	</tr><br><br><br>

		  	<br><br>

		  	<tr>
		  		<td style="width:100%;">
					  K.K. Singh<br>

					  For <?php echo $organisation_name; ?>
		  		</td>

		  		<td style="padding-left:65%;"> Signature </td>
		  	</tr>

		  	<tr>
		  		<td></td>
		  	</tr>
		  </table>

		  <?php
		  /*$qry = "SELECT * FROM `hr_mstr_sal_component` WHERE `grade` = '$grd_name'";
		  $exec_qry = mysqli_query($con, $qry);
		  $ftch = mysqli_fetch_object($exec_qry);*/
		  ?>

		  <?php 
		  $qrydta31 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI APPLICABLE UPTO'";
		  $qry_exc31 = mysqli_query($con, $qrydta31);
		  $fetch31 = mysqli_fetch_object($qry_exc31);
		  $amount_fr_esi = $fetch31->value;
		  ?>

		  <?php 
		  $qrydta = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYEE'";
		  $qry_exc = mysqli_query($con, $qrydta);
		  $fetch = mysqli_fetch_object($qry_exc);
		  $a = $fetch->value;
		  $b = $basic;

		  if($consolidated_or_nt == 'No'){
			  $c = round($b*($a/100), 2);
			  $d = ($b*($a/100));
		  }
		  else {
			  $c = 0;
			  $d = 0;
		  }?>

		  <?php 
		  $qrydta1 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPS'";
		  $qry_exc1 = mysqli_query($con, $qrydta1);
		  $fetch1 = mysqli_fetch_object($qry_exc1); 
		  $a1 = $fetch1->value;
		  $b1 = $basic;

		  if($consolidated_or_nt == 'No'){
			  $c1 = round($b1*($a1/100), 2);
			  $d1 = ($b1*($a1/100));
		  }
		  else {
				$c1 = 0; 
        $d1 = 0;			
		  }?>

		  <?php 
		  $qrydta2 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPF'";
		  $qry_exc2 = mysqli_query($con, $qrydta2);
		  $fetch2 = mysqli_fetch_object($qry_exc2); 
		  $a2 = $fetch2->value;
		  $b2 = $basic;

		  if($consolidated_or_nt == 'No'){
			  $c2 = $b2*($a2/100);
			  $d2 = $b2*($a2/100);
		  }
		  else {
				$c2 = 0; 
				$d2 = 0;	
		  }?>

		  <?php
		  $d21 = $d1+$d2;
		  $c21 = $c1+$c2;
		  $sal1 = $fnl_sal-$c21;//for internal calculation
		  $sal2 = $fnl_sal-$d21;

		  //gross calculation

		  $qrydta4 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYER'";
		  $qry_exc4 = mysqli_query($con, $qrydta4);
		  $fetch4 = mysqli_fetch_object($qry_exc4);
		  $a4 = $fetch4->value;
		  $amnt_to_cal_gross = round($sal1*100/(100+$a4), 2);
		  $amnt_to_cal_gross1 = (($sal2*100)/(100+$a4));

		  if($amnt_to_cal_gross > $amount_fr_esi || $consolidated_or_nt == "Yes"){
				$gross_sal = $sal1; 
        $gross_sal1 = $sal2;			
		  }
		  else {
				$gross_sal =  $amnt_to_cal_gross;
			 	$gross_sal1 = $amnt_to_cal_gross1;
		  }		  

		  if($gross_sal>$amount_fr_esi || $consolidated_or_nt == 'Yes'){
			  $c4 = 0;
			  $d4 = 0;
		  }
		  else {
				$c4 = round($gross_sal*($a4/100), 2); 
				$d4 = ($gross_sal1*($a4/100));
		  }?>

		  <?php
		  $qrydta3 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYEE'";
		  $qry_exc3 = mysqli_query($con, $qrydta3);
		  $fetch3 = mysqli_fetch_object($qry_exc3);
      $a3 = $fetch3->value;

		  if($gross_sal>$amount_fr_esi || $consolidated_or_nt == 'Yes'){
			  $c3 = 0;
			  $d3 = 0;
		  }
		  else {
				$c3 = round($gross_sal*($a3/100), 2);  
				$d3 = ($gross_sal1*($a3/100));
		  }?>

		  <h4 style="padding-left:40%;"><b><u>SALARY COMPONENTS</u></b></h4><br>

		  <table class="salbrkup" style="border-collapse:collapse;">

			  <tr style="background-color:#999;">
			  	<th colspan="4" class="salbrkup">Fixed Pay Details</th>
			  </tr>

			  <tr style="background-color:#999;">
			  	<th colspan="4" class="salbrkup"><b>MONTHLY PAYOUT OR REIMBURSEMENTS</b></th>
			  </tr>

			  <tr class="salbrkup">
				  <td class="salbrkup" style="text-align:center;font-size:12px;"><b>PAYOUT/REIMBURSEMENT HEAD</b></td>
				  <td class="salbrkup"  style="text-align:center;font-size:12px;"><b>DESCRIPTION</b></td>
				  <td class="salbrkalinment" style="border:1px solid black;text-align:center;font-size:12px;"><b>MONTHLY</b></td>
				  <td class="salbrkalinment" style="border:1px solid black;text-align:center;font-size:12px;"><b>YEARLY</b></td>
			  </tr>

		  	<tr class="salbrkup">
				  <td class="salbrkup" style="font-size:12px;">BASIC <?php //echo $appoindfr;?></td>
				  <td class="salbrkalinment" style="font-size:12px;">NA</td>
				  <td class="alignright">
					  <?php 
					  $bsic = $basic;
					  $bsic_amount = number_format($bsic, 2);?>
					  <?php echo $bsic_amount; ?>
		  		</td>

				  <td class="alignright">
					  <?php 
					  $bsic_amnt_agg = $basic * 12;
					  $actl_bsic_amnt = number_format($bsic_amnt_agg, 2);
					  echo $actl_bsic_amnt;
					  ?>
				  </td>
		  	</tr>

		  	<tr class="salbrkup">
				  <td class="salbrkup" style="font-size:12px;">HOUSE RENT ALLOWANCES <?php //echo $consolidated_or_nt;?></td>
				  <td class="salbrkalinment" style="font-size:12px;">NA</td>
		  		<td class="alignright">
					  <?php 
					  $hra = $hra1;
					  $hra_amount = number_format($hra, 2);
					  echo $hra_amount;
					  ?>
		  		</td>

		  		<td class="alignright">
					  <?php 
					  $hra_amnt_agg = $hra * 12;
					  $actl_hra_amnt = number_format($hra_amnt_agg, 2);
					  echo $actl_hra_amnt;
					 	?>
		  		</td>
		  	</tr>

		  	<tr class="salbrkup">
				  <td class="salbrkup" style="font-size:12px;">CONVEYANCE ALLOWANCES</td>
				  <td class="salbrkalinment" style="font-size:12px;">REIMBURSEMENT</td>
				  <td class="alignright">
					  <?php 
					  $ca = $ca1;
					  $ca_amount = number_format($ca, 2);
					  echo $ca_amount;
					  ?>
		  		</td>

		  		<td class="alignright">
					  <?php 
					  $ca_amnt_agg = $ca * 12;
					  $actl_ca_amnt = number_format($ca_amnt_agg, 2);
					  echo $actl_ca_amnt;
					  ?>
		  		</td>
		  	</tr>

		  	<tr class="salbrkup">
				  <td class="salbrkup" style="font-size:12px;">MEDICAL ALLOWANCES</td>
				  <td class="salbrkalinment" style="font-size:12px;">REIMBURSEMENT</td>
				  <td class="alignright">
					  <?php 
					  $ma = $ma1;
					  $ma_amount = number_format($ma, 2);
					  echo $ma_amount; 
					  ?>
		  		</td>

				  <td class="alignright">
					  <?php 
					  $ma_amnt_agg = $ma * 12;
					  $actl_ma_amnt = number_format($ma_amnt_agg, 2);
					  echo $actl_ma_amnt;
					  ?>
				  </td>
		  	</tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="font-size:12px;">INCENTIVE</td>
			  <td class="salbrkup" style="font-size:12px;">PAYOUT/REIMBURSEMENT</td>
				  <?php 
				  if($appoindfr == 'Site') { 
					  $incentv = $gross_sal*(10/100);
					  $incentv1 = ($gross_sal1)*(10/100);
				  }
				  else {
				   	$incentv = 0;
		        $incentv1 = 0;		   
				  }?>

		  		<td class="alignright">
					  <?php
					  $incentv_amount = number_format($incentv, 2);
					  echo $incentv_amount; 
					  ?>
		  		</td>

				  <td class="alignright">
					  <?php 
					  $incentv_amnt_agg = $incentv * 12;
					  $actl_incentv_amnt = number_format($incentv_amnt_agg, 2);
					  echo $actl_incentv_amnt;
					  ?>
				  </td>
		  	</tr>

		  	<tr class="salbrkup">
				  <td class="salbrkup" style="font-size:12px;">SPECIAL ALLOWANCES</td>
				  <td class="salbrkalinment"></td>
				  <td class="alignright">
					  <?php
						$spclallowance = ($gross_sal1)-($bsic+$hra+$ca+$ma+$d+$d3+$incentv1);
						$spclallowance_amount = number_format($spclallowance, 2);
						echo $spclallowance_amount;
					  ?>
				  </td>

				  <td class="alignright">
					  <?php 
					  $spclallowance_amnt_agg = $spclallowance * 12;
					  $actl_spclallowance_amnt = number_format($spclallowance_amnt_agg, 2);
					  echo $actl_spclallowance_amnt;
					  ?>
				  </td>
		  	</tr>

		  	<tr class="salbrkup">
				  <td class="salbrkup" style="font-size:12px;">GROSS SALARY</td>
				  <td class="salbrkalinment"></td>
				  <td class="alignright">
					  <?php
					  $gross_amount = number_format($gross_sal, 2);
					  echo $gross_amount;
					  ?>
		  		</td>

		  		<td class="alignright">
					  <?php 
					  $gross_amnt_agg = $gross_sal1 * 12;
					  $actl_gross_amnt = number_format($gross_amnt_agg, 2);
					  echo $actl_gross_amnt;
					  ?>
		  		</td>
		  	</tr>

		  	<tr style="background-color:#999;">
		  		<td colspan="4" style="text-align:center;font-size:12px;"><b>DEDUCTIONS</b></td>
		  	</tr>

		  	<tr class="salbrkup">
					<td class="salbrkup" style="font-size:12px;">PROVIDENT FUND (EMPLOYEES CONTRIBUTION)</td>
				  <td class="salbrkagpercntg">
					  <?php
			      $nft = number_format($a, 2);		  
					  echo $nft . "%"; 
					  ?>
				  </td>

		  		<td class="alignright">
			  		<?php 
			  		$c_amount = number_format($c, 2);
			  		echo $c_amount;
			  		?>
		  		</td>

				  <td class="alignright">
					  <?php
					  $c_yrly = $c * 12;
					  $c_nbrfrmt = number_format($c_yrly, 2);
					  echo $c_nbrfrmt;
					  ?>
				  </td>
		  	</tr>

		  	<tr class="salbrkup">
		  		<td class="salbrkup" style="font-size:12px;">PROVIDENT FUND (EMPLOYER CONTRIBUTION)</td>
		  		<td class="salbrkagpercntg">
		  			<?php
          	$nft_ttl = number_format($a1+$a2, 2);		  
		  			echo  $nft_ttl . "%"; 
		  			?>
		  		</td>

		  		<td class="alignright">
					  <?php
					  $c12_amount = number_format(($c1+$c2), 2);
			      echo $c12_amount;
					  ?>
		  		</td>

			   	<td class="alignright">
				  	<?php 
				   	$nbr_frmt = ($c1+$c2) * 12;
				   	$nbr_frmt_showval = number_format($nbr_frmt, 2);
				   	echo $nbr_frmt_showval;
				   	?>
			   	</td>
		  	</tr>

		  	<tr class="salbrkup">
		  		<td class="salbrkup" style="font-size:12px;">ESI (EMPLOYEES CONTRIBUTION)</td>
		  		<td class="salbrkagpercntg"><?php echo $a3 . "%"; ?></td>

		  		<td class="alignright">
					  <?php 
					  $c3_amount = number_format($c3, 2);
					  echo $c3_amount;
					  ?>
		  		</td>

			   	<td class="alignright">
			   		<?php
			   		$c3_nbrfrmt = $d3*12;
			   		$c3_nbrfrmt_show_val = number_format($c3_nbrfrmt, 2);
			   		echo $c3_nbrfrmt_show_val;
			   		?>
			   </td>
		  	</tr>

		  	<tr class="salbrkup">
				  <td class="salbrkup" style="font-size:12px;">ESI (EMPLOYERS CONTRIBUTION)</td>
				  <td class="salbrkagpercntg"><?php echo $a4 . "%"; ?></td>
		  		<td class="alignright">
		  			<?php 
		  			$c4_amount = number_format($c4, 2);
		  			echo $c4_amount;
		  			?>
		  		</td>

				  <td class="alignright">
				  	<?php 
				   	$c4_nbrfrmt = $d4*12;
				   	$c4_nbrfrmt_show_val = number_format($c4_nbrfrmt, 2);
				   	echo $c4_nbrfrmt_show_val;
				   	?>
				  </td>
		  	</tr>

		  	<!-- <tr>
		  		<td class="salbrkup" style="font-size:12px;">PROFESSIONAL TAX
					  <?php 
					  //$qry_ded_mstr = mysqli_query($con,"SELECT yearly_amount,subtypenm FROM hr_tax_deduction_master a, hr_tax_deduction_master_basic_info b, fin_grouping_subtype c WHERE c.id=b.subtype AND a.unique_id=b.unique_id AND b.approve_status='1' AND '$fnl_sal' BETWEEN a.range_from AND a.range_to");
					  //$ftch_ded_mstr = mysqli_fetch_object($qry_ded_mstr);
					  //$ded_val = $ftch_ded_mstr->yearly_amount;
					  ?>
		  		</td>

		  		<td class="salbrkup"></td>
		  		<td class="alignright">
					  <?php
					  //$prof_tax = number_format(($ded_val)/12, 2);
					  //echo $prof_tax;
					  ?>
		  		</td>

		  		<td class="alignright"><?php //echo number_format($ded_val, 2);?></td>
		  	</tr> -->

		  	<tr class="salbrkup">
		  		<td class="salbrkup" style="font-size:12px;">TOTAL DEDUCTIONS</td>
		  		<td class="salbrkagpercntg"></td>
		  		<td class="alignright">
		  		<?php 
		  		//calculating tax deduction...added newly..17/08/2022
				  //calculation of tax deduction..i.e fetch annual deduction from master/12

				  $ttldeduction = $d+$d1+$d2+$d3+$d4+(($ded_val)/12);
				  $ttldeduction_amount = number_format($ttldeduction, 2);
				  echo $ttldeduction_amount;
				  ?>
		  	</td>

		  	<td class="alignright">
				  <?php
				  $ttldeductionval = $ttldeduction*12;
				  $show_ttldedcnt_nfrmt = number_format($ttldeductionval, 2);
				  echo $show_ttldedcnt_nfrmt;
				  ?>
				</td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="font-size:12px;">NET SALARY PAYABLE</td>
			  <td class="salbrkagpercntg"></td>
		  	<td class="alignright">
			  	<?php 
			  	$netsal = $fnl_sal-$ttldeduction;
			  	$netsal_amount = number_format($netsal, 2);
			  	echo $netsal_amount;
			  	?>
		  	</td>

		  	<td class="alignright"><?php
				  $nt_sal = ($netsal * 12);
				  $nt_sal_val = number_format($nt_sal, 2);
				  echo $nt_sal_val;
				  ?>
				</td>
		  </tr>

		  <!--<tr class="salbrkup">

		  <td class="salbrkup" style="font-size:12px;">CTC</td>

		  <td class="salbrkagpercntg" style="font-size:12px;">Per Month</td>

		  <td class="alignright">

		  <?php 

		  $ctc = $fnl_sal;

		  $ctc_amount = number_format($ctc, 2);

		  //echo $ctc_amount;

		  ?>

		  </td>

		  <td class="alignright">

		  <?php 

		  $ctc_yrly = $ctc * 12;

		  $ctc_actl_val = number_format($ctc_yrly, 2);

		  //echo $ctc_actl_val;

		  ?>

		  </td>

		  </tr>-->

		  <!-- <tr style="background-color:#999;">
		  	<td colspan="4" style="text-align:center;font-size:12px;" class="salbrkup"><b>ANNUAl/BIANNUAL/TRIENNIAL PAYOUT OR REIMBURSEMENTS</b></td>
		  </tr> -->

		  <!-- <tr class="salbrkup">
			  <td class="salbrkup" style="font-size:12px;">Interim Annual Bonus*</td>
			  <td class="salbrkup" style="font-size:12px;">PAYBLE YEARLY (USUALY IN THE MONTH OF OCT)</td>
			  <td class="salbrkup"></td>
		  	<td class="alignright">
				  <?php
				  //$ctcactlval = number_format($ctc, 2);
				  //echo $ctcactlval;
		  		?>
		  	</td>
		  </tr> -->

		  <!-- <tr class="salbrkup">
			  <td class="salbrkup" style="font-size:12px;">LTA</td>
			  <td class="salbrkup" style="font-size:12px;">ELIGIBLE TO BE CLAIMED ONLY AFTER COMPLETION OF 2 YEARS OF SERVICE, PAYABLE YEARLY POST COMPLETION OF EACH YEAR</td>
			  <td class="salbrkup"></td>
		  	<td class="alignright">
		  		<?php
		  		//$yrly_amount = $netsal*12;
		  		//$act_val = $yrly_amount*(5/100);
		  		//$act_vl_nft = number_format($act_val, 2);
		  		//echo $act_vl_nft;
		  		?>
		  	</td>
		  </tr> -->

		  <!-- <tr class="salbrkup">
			  <td class="salbrkup" style="font-size:12px;">Retention Bonus</td>
			  <td class="salbrkup" style="font-size:12px;">ELIGIBLE TO BE CLAIMED ONLY AFTER COMPLETION OF 3 YEARS OF SERVICE, PAYABLE YEARLY POST COMPLETION OF EACH YEAR</td>
			  <td class="salbrkup"></td>
			  <td class="alignright">
				  <?php 
				  //$yrly_amount1 = $netsal*12;
				  //$act_val1 = $yrly_amount1*(7.5/100);
				  //$act_val_nft1 = number_format($act_val1, 2);
				  //echo $act_val_nft1;
				  ?>
			  </td>
		  </tr> -->

		  <!-- <tr class="salbrkup">
				<td class="salbrkup" style="font-size:12px;">Gratuity Amount</td>
			  <td class="salbrkup" style="font-size:12px;">AS PER STATUTORY NORMS</td>
			  <td class="salbrkup"></td>
		  	<td class="alignright">
		  		<?php
          //$bscic = $basic/2;
          //$bsic_nfrmt = number_format($bscic, 2);		  
		  		//echo $bsic_nfrmt;
		  		?>
		  	</td>
			  <?php 
			  $yrly_ctc = $fnl_sal*12;
			  $ttl_ctc = $ctc+$act_val+$act_val1+$bscic+$yrly_ctc;
			  ?>
		  </tr> -->

		  <tr class="salbrkup">
			  <td class="salbrkup" colspan="2" style="font-size:14px;"><b>TOTAL ANNUAL CTC</b></td>
			  <td class="alignright">
				  <?php 
				  $ttl_ctc11 = $ttl_ctc/12;
				  $ttl_ctc12_val = number_format($ttl_ctc11, 2);
				  echo $ttl_ctc12_val;
				  ?>
			  </td>

		  	<td class="alignright">
		  		<?php echo number_format($ttl_ctc,2);?>
		  	</td>
		  </tr>

		  <tr class="salbrkup">
		  	<td class="salbrkup" colspan="4" style="font-size:15px;"><b>REMARKS:-</b></td>
		  </tr>

		  <tr class="salbrkup">
		  	<td class="salbrkup" colspan="4" style="font-size:12px;"><b>All Business travel is reimbursed as per travel policy and apart from the salary.			
          </b>
        </td>
		  </tr>

		  <tr class="salbrkup">
		  	<td class="salbrkup" colspan="4" style="font-size:12px;"><b>As per ESIC policy of the Govt applicable cost will be deducted from CTC.</b></td>
		  </tr>

		  <tr class="salbrkup">
		  	<td class="salbrkup" colspan="4" style="font-size:12px;"><b>Any case the IT slab as per the Govt law the IT may be deducted at sources.			
		  	</b></td>
		  </tr>

		  <tr class="salbrkup">
		  	<td class="salbrkup" colspan="4" style="font-size:12px;"><b>Total CTC is fixed and final, in case of any statutory deduction it will be deducted from CTC only.			
		  	</b></td>
		  </tr>

		  <tr class="salbrkup">
		  	<td class="salbrkup" colspan="4" style="font-size:12px;"><b>* Interim Annual Bonus will be paid one time on an annual basis as decided by the management and statutory norms.			
		  	</b></td>
		  </tr>

		  <tr class="salbrkup">
		  	<td class="salbrkup" colspan="4" style="font-size:12px;"><b>** LTA and Retention Bonus will be reimbursed in the following manner	
		  	</b></td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;">YEAR</td>
			  <td class="salbrkup" style="text-align:center;">LTA</td>
			  <td class="salbrkup" colspan="2" style="text-align:center;">RETENTION BONUS</td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;font-size:12px;">1st Year</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">0</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;" colspan="2">0</td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;font-size:12px;">2nd Year</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">0</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;" colspan="2">0</td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;font-size:12px;">3rd Year</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;"><?php echo number_format($act_val, 2); ?></td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;" colspan="2">0</td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;font-size:12px;">4th Year</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;"><?php echo number_format($act_val, 2); ?></td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;" colspan="2"><?php echo number_format($act_val1, 2); ?></td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;font-size:12px;">5th Year</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;"><?php echo number_format($act_val, 2); ?></td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;" colspan="2"><?php echo number_format($act_val1, 2); ?></td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;font-size:12px;">To be continued</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;"><?php echo number_format($act_val, 2); ?></td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;" colspan="2"><?php echo number_format($act_val1, 2); ?></td>
		  </tr>

		  <tr class="salbrkup" style="background-color:#999;">
		  	<td class="salbrkup" style="text-align:center;" colspan="4"><b>PERFORMANCE PAY</b></td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;">SCALE</td>
			  <td class="salbrkup" style="text-align:center;">PERFORMANCE GRADE</td>
			  <td class="salbrkup" style="text-align:center;">REWARD</td>
			  <td class="salbrkup" style="text-align:center;">DECISION AUTHORITY</td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" width="10%;" style="text-align:center;font-size:12px;">A</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">EXTRA ORDINARY</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">Performance Pay  + 40% </td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">Partners , or directors</td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;font-size:12px;">B</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">GOOD</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">Performance Pay  + 20%</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">DH /PM + HR plus Rating Committee</td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;font-size:12px;">C</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">AVERAGE</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">Performance Pay</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">DH+ HR plus rating committee</td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;font-size:12px;">D</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">BELOW AVERAGE</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">PERFROMANCE PAY -20%</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">DH+ HR plus rating committee</td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;font-size:12px;">E</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">POOR</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">Performance Pay-50%</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">CORRECTIVE ACTION-DH AND PIP TO BE IMPLEMENTED</td>
		  </tr>

		  <tr class="salbrkup">
			  <td class="salbrkup" style="text-align:center;font-size:12px;">F</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">VERY POOR</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">ZERO PERFORMANCE PAY, IF SAME RATING FOR 3 CONSEQUETIVE MONTH TO BE TERMINATED</td>
			  <td class="salbrkup" style="text-align:center;font-size:12px;">DH/HR</td>
		  </tr>

		  <tr class="salbrkup">
		  	<td class="salbrkup" colspan="4" style="font-size:12px;">Performance pay included in the CTC is for the  default grade i.e C Grade and it is subject to performance appraisal by the management.</td>
		  </tr>

		  <tr class="salbrkup">
		  	<td class="salbrkup" colspan="4" style="font-size:12px;">In last 3 year (19-20, 20-21,21-22) all the employees has been rated in default grade.</td>
		  </tr>

		  <tr class="salbrkup">
		  	<td class="salbrkup" colspan="4" style="font-size:12px;">MEDICLAIM FOR SELF , SPOUSE( NON WORKING), 2 KIDS.</td>
		  </tr>

		  <?php //$i++; }}?>
		</table>
		<br></br>
	</div>
</div>

</div>

</body>

</html>

<?php //} ?>

<?php
$html = ob_get_contents();
ob_end_clean();

//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.

$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Offer Letter-'.date("Y-m-d").'.pdf', 'D');
//exit;
?>
