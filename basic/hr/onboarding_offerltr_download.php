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
$result = mysqli_query($con,"select x.*, z.appontd_fr, z.consolidated_or_nt, y.cur_loc, o.organisation, h.organisation_id, h.financial_year, h.offr_ref_id_auto, z.* from hr_onboarding_cvshortlisting_walkin_merge x, hr_cv_shortlisting_format y, hr_onboarding_raise_request z, prj_organisation o, hr_onboarding_raise_offerltr h where h.organisation_id = o.id AND h.row_id = x.id AND y.id = x.row_id AND x.id = z.row_id AND x.id='$did'");
}
else if($b->from_cvshrtlst_or_walkin == "from walkin"){
$result = mysqli_query($con,"select x.*, z.appontd_fr, z.consolidated_or_nt, y.job_infrmton, o.organisation, h.organisation_id, h.financial_year, h.offr_ref_id_auto, z.* from hr_onboarding_cvshortlisting_walkin_merge x, hr_walk_in_interview y, prj_organisation o, hr_onboarding_raise_offerltr h, hr_onboarding_raise_request z where h.organisation_id = o.id AND h.row_id = x.id AND y.id = x.row_id AND x.id = z.row_id AND x.id='$did'");	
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
			$location = $fetch->loctn;
			$organisation_id = $fetch->organisation_id;
			$organisation_name = $fetch->organisation;
			$first_qrtr_incr   = $fetch->first_qrtr_incr;
			$guardian_nm = $fetch->father_spouse_name;
			$address = $fetch->address;
			$fiscal_year = $fetch->financial_year;
			$auto_inc_id = $fetch->offr_ref_id_auto;
			$current_date = date('Y-m-d');
			$appoindfr = $fetch->appontd_fr;
			$consolidated_or_nt = $fetch->consolidated_or_nt;
			$grade = $fetch->grade;
			$qry = "SELECT * FROM `hr_mstr_grade` WHERE `id`='$grade'";
			$exec_qry = mysqli_query($con, $qry);
			$ftch = mysqli_fetch_object($exec_qry);
			$grd_name = $ftch->grade_name;
			
			
			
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
	<?php if($organisation_id == '1'){ ?>
	      <div>
		  <img src="letterhead_img/image_surya.png"></img>
		  </div>
	<?php } if($organisation_id == '2'){?>
           <div>
		  <img src="letterhead_img/image_suryam.png"></img>
		  </div>
    <?php } if($organisation_id == '4'){?>	
          <div>
		 <img src="letterhead_img/surya_enterprise.png"></img>
		  </div>
    <?php } ?>		  
		  <table>
		  <tr>
		  <td width="100%">
		  <b>Ref No: SI/HR-OL/BO-BBS/<?php echo $fiscal_year; ?>/<?php echo $auto_inc_id; ?></b>
		  </td>
		  <td style="padding-left:20%">
		  <b>Date: <?php echo date('jS F Y', strtotime($current_date));?></b>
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
		  
		  $qry = "SELECT * FROM `hr_mstr_sal_component` WHERE `grade` = '$grd_name'";
		  $exec_qry = mysqli_query($con, $qry);
		  $ftch = mysqli_fetch_object($exec_qry);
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
		  $b = $ftch->basic;
		  if($consolidated_or_nt == 'No'){
		  $c = round($b*($a/100), 2);
		  } else {
			  $c = 0;
		  }?>
		  
		  <?php 
		  $qrydta1 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPS'";
		  $qry_exc1 = mysqli_query($con, $qrydta1);
		  $fetch1 = mysqli_fetch_object($qry_exc1); 
		  $a1 = $fetch1->value;
		  $b1 = $ftch->basic;
		  if($consolidated_or_nt == 'No'){
		  $c1 = round($b1*($a1/100), 2);
		  } else {
			$c1 = 0;  
		  }
		  ?>
		  <?php 
		  $qrydta2 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPF'";
		  $qry_exc2 = mysqli_query($con, $qrydta2);
		  $fetch2 = mysqli_fetch_object($qry_exc2); 
		  $a2 = $fetch2-> value;
		  $b2 = $ftch->basic;
		  if($consolidated_or_nt == 'No'){
		  $c2 = $b2*($a2/100);
		  } else {
			$c2 = 0;  
		  }
		  ?>
		  
		  <?php
		  $c21 = $c1+$c2;
		  $sal1 = $fnl_sal-$c21;//for internal calculation
		  //gross calculation
		  $qrydta4 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYER'";
		  $qry_exc4 = mysqli_query($con, $qrydta4);
		  $fetch4 = mysqli_fetch_object($qry_exc4);
		  $a4 = $fetch4->value;
		  $amnt_to_cal_gross = round($sal1*100/(100+$a4), 2);
		  if($amnt_to_cal_gross > $amount_fr_esi || $consolidated_or_nt == "Yes"){
			$gross_sal = $sal1;  
		  } else {
			 $gross_sal =  $amnt_to_cal_gross;
		  }		  
		  if($gross_sal>$amount_fr_esi || $consolidated_or_nt == 'Yes'){
		  $c4 = 0;
		  } else {
			$c4 = round($gross_sal*($a4/100), 2);  
		  }
		  ?>
		  <?php
		  $qrydta3 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYEE'";
		  $qry_exc3 = mysqli_query($con, $qrydta3);
		  $fetch3 = mysqli_fetch_object($qry_exc3);
          $a3 = $fetch3->value;
		  if($gross_sal>$amount_fr_esi || $consolidated_or_nt == 'Yes'){
		  $c3 = 0;
		  } else {
			$c3 = round($gross_sal*($a3/100), 2);  
		  }
		  ?>
		  
		  
		  <h4 style="padding-left:40%;"><b><u>SALARY BREAKUP</u></b></h4><br><br>
		  <table class="salbrkup" style="margin-left:10%;border-collapse:collapse;">
		  <tr class="salbrkup">
		  <td class="salbrkup">BASIC <?php //echo $appoindfr;?></td>
		  <td class="salbrkalinment"></td>
		  <td class="alignright">
		  <?php 
		  $bsic = $ftch->basic;
		  $bsic_amount = number_format($bsic, 2);?>
		  <?php 
		  echo $bsic_amount; 
		  ?>
		  </td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">HOUSE RENT ALLOWANCES <?php //echo $consolidated_or_nt;?></td>
		  <td class="salbrkalinment"></td>
		  <td class="alignright">
		  <?php 
		  $hra = $ftch->hra;
		  $hra_amount = number_format($hra, 2);
		  echo $hra_amount;
		  ?>
		  </td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">CONVEYANCE ALLOWANCES</td>
		  <td class="salbrkalinment"></td>
		  <td class="alignright">
		  <?php 
		  $ca = $ftch->ca;
		  $ca_amount = number_format($ca, 2);
		  echo $ca_amount;
		  ?>
		  </td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">MEDICAL ALLOWANCES</td>
		  <td class="salbrkalinment"></td>
		  <td class="alignright">
		  <?php 
		  $ma = $ftch->ma;
		  $ma_amount = number_format($ma, 2);
		  echo $ma_amount; 
		  ?>
		  </td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">INCENTIVE</td>
		  <td class="salbrkalinment"></td>
		  <?php if($appoindfr == 'Site') { 
		  $incentv = $gross_sal*(10/100);
		  } else {
		   $incentv = 0; 
		  }
		  ?>
		  <td class="alignright">
		  <?php
		  $incentv_amount = number_format($incentv, 2);
		  echo $incentv_amount; 
		  ?>
		  </td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">SPECIAL ALLOWANCES</td>
		  <td class="salbrkalinment"></td>
		  <td class="alignright">
		  <?php
			$spclallowance = $gross_sal-($bsic+$hra+$ca+$ma+$c+$c3+$incentv);
			$spclallowance_amount = number_format($spclallowance, 2);
			echo $spclallowance_amount;
		  ?>
		  </td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">GROSS SALARY</td>
		  <td class="salbrkalinment"></td>
		  <td class="alignright">
		  <?php
		   $gross_amount = number_format($gross_sal, 2);
		   echo $gross_amount;
		  ?>
		  </td>
		  </tr>
		  <tr>
		  <td colspan="3" style="text-align:center;"><b>DEDUCTIONS</b></td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">PROVIDENT FUND (EMPLOYEES CONTRIBUTION)</td>
		  <td class="salbrkagpercntg"><?php echo $a . "%"; ?></td>
		  <td class="alignright">
		  <?php 
		  $c_amount = number_format($c, 2);
		  echo $c_amount;
		  ?>
		  </td>
		  </tr>
		  
		  <tr class="salbrkup">
		  <td class="salbrkup">PROVIDENT FUND (EMPLOYER CONTRIBUTION)</td>
		  <td class="salbrkagpercntg"><?php echo ($a1+$a2) . "%"; ?></td>
		  <td class="alignright">
		  <?php
		  $c12_amount = number_format(($c1+$c2), 2);
            echo $c12_amount;
		  ?>
		  </td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">ESI (EMPLOYEES CONTRIBUTION)</td>
		  <td class="salbrkagpercntg"><?php echo $a3 . "%"; ?></td>
		  <td class="alignright">
		  <?php 
		  $c3_amount = number_format($c3, 2);
		  echo $c3_amount;
		  ?>
		  </td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">ESI (EMPLOYERS CONTRIBUTION)</td>
		  <td class="salbrkagpercntg"><?php echo $a4 . "%"; ?></td>
		  <td class="alignright">
		  <?php 
		  $c4_amount = number_format($c4, 2);
		  echo $c4_amount;
		  ?>
		  </td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">TOTAL DEDUCTIONS</td>
		  <td class="salbrkagpercntg"></td>
		  <td class="alignright">
		  <?php 
		  $ttldeduction = $c+$c1+$c2+$c3+$c4+$c5;
		  $ttldeduction_amount = number_format($ttldeduction, 2);
		  echo $ttldeduction_amount;
		  ?>
		  </td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">NET SALARY PAYABLE</td>
		  <td class="salbrkagpercntg"></td>
		  <td class="alignright">
		  <?php 
		  $netsal = $fnl_sal-$ttldeduction;
		  $netsal_amount = number_format($netsal, 2);
		  echo $netsal_amount;
		  ?>
		  </td>
		  </tr>
		  <tr class="salbrkup">
		  <td class="salbrkup">CTC</td>
		  <td class="salbrkagpercntg">Per Month</td>
		  <td class="alignright">
		  <?php 
		  $ctc = $fnl_sal;
		  $ctc_amount = number_format($ctc, 2);
		  echo $ctc_amount;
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
<?php //} ?>
<?php
$html = ob_get_contents();
ob_end_clean();
//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Offer Letter-'.date("Y-m-d").'.pdf', 'D'); 
exit;

?>
