<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['id']))
{
	//$did = '';	
	$did = $_GET['id'];

	$qry_fetch = mysqli_query($con, "SELECT x.* FROM `hr_onboarding_raise_request` x  WHERE x.`status` = '1' AND x.`row_id` = '$did'");
	//echo "SELECT x.* FROM `hr_onboarding_raise_request` x WHERE x.`status` = '1' AND x.`row_id` = '$did' ORDER BY `id` DESC";
	$fetch = mysqli_fetch_object($qry_fetch);

	$pid = $fetch->id;
	$company = $fetch->companyname;
	$created_dt = $fetch->creation_date;
	$name = $fetch->reqname; 
	$post = $fetch->reqpost;
	$exp_salary = $fetch->exp_salary;
	$fnl_sal = $fetch->final_salary;
	$basic = $fetch->basic;
	$hra1 = $fetch->hra;
	$ca1 = $fetch->ca;
	$ma1 = $fetch->ma;
	$consolidated_or_nt = $fetch->consolidated_or_nt;
	$appoindfr = $fetch->appontd_fr;
	$QtrIncr = $fetch->fst_qrtr_inc;
	$deptID = $fetch->department;
	$Location = $fetch->location;
	$gross = $fetch->gross;
	$joiningdt = $fetch->joining_date;
	$aprv_stus = $fetch->apprv_status;
	$aprv_stus2 = $fetch->apprv_status2;
}?>

<?php
$approve_date = date('Y-m-d');
$prsnid = $_SESSION['ERP_SESS_ID'];

//code for 2nd approve e.g kk sir

if(isset($_POST['approve'])) 
{
  $apmsg = mysqli_real_escape_string($con, $_POST['reas']);

  //$updtapprv="UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Approved' WHERE `id`=".$aid;

  //$updsqlapprv = mysqli_query($con , $updtapprv);

  $approve_status1 = "1st Approval";	
  //if($updsqlapprv) {

  $updtapprv = "UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Approved', `apprv_status2`='Pending' WHERE `row_id`=".$did;
  $updsqlapprv = mysqli_query($con , $updtapprv);	  

  //}

  if($updsqlapprv){
		mysqli_query($con, "INSERT INTO `hr_onboarding_raisereq_apprvl`(`raise_tbl_id`,`approve_status`,`msg`,`action_by`,`action_date`,`status`) VALUES ('$pid','$approve_status1','$apmsg','$prsnid','$approve_date','1')");  
  }
  echo '<script>location.href="onboarding_process_approve.php"</script>';
}

//code for 1st approve

if(isset($_POST['sec_approve'])) 
{
  $approve_status2 = "2nd Approval";
  $apmsg = mysqli_real_escape_string($con, $_POST['reas']);

  $updtapprv1 = "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Approved' WHERE `id`=".$did;
  $updsqlapprv1 = mysqli_query($con, $updtapprv1);

  //if($updsqlapprv) {

  $updtapprv11 = "UPDATE `hr_onboarding_raise_request` SET `apprv_status2`='2ndApproved' WHERE `row_id`=".$did;
  $updsqlapprv11 = mysqli_query($con, $updtapprv11);	  

  //}

  if($updsqlapprv11){
		mysqli_query($con, "INSERT INTO `hr_onboarding_raisereq_apprvl`(`raise_tbl_id`,`approve_status`,`msg`,`action_by`,`action_date`,`status`) VALUES ('$pid','$approve_status2','$apmsg','$prsnid','$approve_date','1')");  
  }
  echo '<script>location.href="onboarding_process_approve.php"</script>';
}


//code for reject
if(isset($_POST['reject'])){
  $apmsg = mysqli_real_escape_string($con, $_POST['reas']);
  $slctqry = mysqli_query($con, "SELECT `apprv_status` FROM `hr_onboarding_raise_request` WHERE `row_id`='$did'");

  $ftch = mysqli_fetch_object($slctqry);

  $getdata = $ftch->apprv_status;

  if($getdata == 'Approved')
  {
  	$updtapprv2 = "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Rejected' WHERE `id`=".$did;
   	$updsqlapprv2 = mysqli_query($con, $updtapprv2);
   	$approve_status3 = "2nd Stage Rejection";

   	$updtapprv22 = "UPDATE `hr_onboarding_raise_request` SET `apprv_status2`='Rejected' WHERE `row_id`=".$did;
   	$updsqlapprv22 = mysqli_query($con, $updtapprv22);	  
   	$msg = "Reject Data Updated Successfully.";
  }
  else{
   	$approve_status3 = "1st Stage Rejection";	   
   	$updtapprv22 = "UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Rejected' WHERE `row_id`=".$did;
   	$updsqlapprv22 = mysqli_query($con , $updtapprv22);	  
  }

 	if($updsqlapprv22){
		mysqli_query($con, "INSERT INTO `hr_onboarding_raisereq_apprvl`(`raise_tbl_id`,`approve_status`,`msg`,`action_by`,`action_date`,`status`) VALUES ('$pid','$approve_status3','$apmsg','$prsnid','$approve_date','1')");  
  }
  echo '<script>location.href="onboarding_process_approve.php"</script>';  
}

//code for hold operation
if(isset($_POST['hold'])) 
{
  $slctqry1 = mysqli_query($con, "SELECT `apprv_status` FROM `hr_onboarding_raise_request` WHERE `row_id`='$did'");
  $ftch1 = mysqli_fetch_object($slctqry);
  $getdata1 = $ftch->apprv_status;

  if($getdata1=='Approved'){
  	$approve_status4 = '2nd Stage Hold';
   	$updtapprv3 = "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Hold' WHERE `id`=".$did;
   	$updsqlapprv3 = mysqli_query($con, $updtapprv3);

   	$updtapprv33 = "UPDATE `hr_onboarding_raise_request` SET `apprv_status2`='Hold' WHERE `row_id`=".$did;
   	$updsqlapprv33 = mysqli_query($con, $updtapprv33);	  
  }
  else{
   	$updtapprv33 = "UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Hold' WHERE `row_id`=".$did;
   	$updsqlapprv33 = mysqli_query($con, $updtapprv33);	  
    $approve_status4 = '1st Stage Hold'; 
  }

  if($updsqlapprv33){
		mysqli_query($con, "INSERT INTO `hr_onboarding_raisereq_apprvl`(`raise_tbl_id`,`approve_status`,`msg`,`action_by`,`action_date`,`status`) VALUES ('$pid','$approve_status4', '$apmsg','$prsnid','$approve_date','1')");  
  }
  echo '<script>location.href="onboarding_process_approve.php"</script>'; 
}

//Code for recheck
if(isset($_POST['recheck'])) 
{
  $slctqry1 = mysqli_query($con, "SELECT * FROM `hr_onboarding_raise_request` WHERE `row_id`='$did'");
  $ftch1 = mysqli_fetch_object($slctqry1);
  $getdata1 = $ftch1->apprv_status;
  $getdata2 = $ftch1->apprv_status2;

  $apmsg1 = mysqli_real_escape_string($con, $_POST['reas1']);
  if($getdata1 == 'Hold' || $getdata1 == 'Rejected' || $getdata2 == 'Hold' || $getdata2 == 'Rejected')
  {
  	$updtapprv3 = "UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Pending', `apprv_status2`='Pending' WHERE `row_id`=".$did;
   	//echo "UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Pending', `apprv_status2`='Pending' WHERE `id`=".$did;
   	$updsqlapprv3 = mysqli_query($con , $updtapprv3);

	  $updtapprv33 = "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Pending' WHERE `id`=".$did;
	  $updsqlapprv33 = mysqli_query($con , $updtapprv33);	  
	  $approve_status5 = "Reapply";

   	//if($updsqlapprv33){

		mysqli_query($con, "INSERT INTO `hr_onboarding_raisereq_apprvl`(`raise_tbl_id`,`approve_status`,`msg`,`action_by`,`action_date`,`status`) VALUES ('$pid','$approve_status5','$apmsg1','$prsnid','$approve_date','1')");  

  //}
  }

  else if(($getdata1=='Hold' || $getdata1=='Rejected') && ($getdata2 == 'Pending'))
  {
  	$updtapprv3 = "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Pending' WHERE `id`=".$did;
   	$updsqlapprv3 = mysqli_query($con, $updtapprv3);	

   	$updtapprv33 = "UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Pending', `apprv_status2`='Pending' WHERE `row_id`=".$did;
   	$updsqlapprv33 = mysqli_query($con, $updtapprv33);	  

   	$approve_status5 = "Reapply";  

	  if($updsqlapprv33){
			mysqli_query($con,"INSERT INTO `hr_onboarding_raisereq_apprvl`(`raise_tbl_id`,`approve_status`,`msg`,`action_by`,`action_date`,`status`) VALUES ('$pid','$approve_status5','$apmsg1','$prsnid','$approve_date','1')");  
	  }
	}

  echo '<script>location.href="req_raised_view.php"</script>'; 
}?>


<!DOCTYPE html>

<html lang="en">

<head>

<style>

td{

width:60%;	

}

.salbrkup {
  border: 1px solid black;
  font-size: 13px;
}

.alignright{
	text-align:right;
	border: 1px solid black;
	font-size: 13px;
}

.salbrkalinment{
	width:10%;
	text-align:center;
	font-size: 13px;
}

.salbrkagpercntg{
	text-align:center;
	width:12%;
	font-size: 13px;
}
</style>

	<meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Details: Suryam Group</title>

  <!-- Bootstrap Core CSS -->
  <link href="../css/bootstrap.min.css" rel="stylesheet">

  <!-- MetisMenu CSS -->

  <link href="../css/metisMenu.min.css" rel="stylesheet">

  <!-- Timeline CSS -->

  <link href="../css/timeline.css" rel="stylesheet">


  <!-- Custom CSS -->

  <link href="../css/startmin.css" rel="stylesheet">

  <!-- Morris Charts CSS -->

  <link href="../css/morris.css" rel="stylesheet">

  <!-- Custom Fonts -->

  <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->


  <!--[if lt IE 9]>

  <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
  <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

  <![endif]-->

	<!-- jQuery -->

  <script src="../js/jquery.min.js"></script>

  <!-- Bootstrap Core JavaScript -->

  <script src="../js/bootstrap.min.js"></script>

	<link rel="shortcut icon" href="../images/favicon.png" />

	<!--Clock-->

	<script src="../js/clock.js" type="text/javascript"></script>


	<!--//Clock-->

	<script>
		$(document).ready(function() { 
		  startclock ();
		});
	</script>
	<style type="text/css">table tr td{padding:10px;}</style>

</head>


<body>
	<div id="wrapper">
		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
			<?php require_once('../header.php'); // include Header Portion ?>
			<?php require_once('../menu.php'); // include Menu Portion ?>
    </nav>

    <div id="page-wrapper">
      <div class="row">
        <div class="col-lg-12">
					<h4 class="page-header">View Details</h4>
        </div>
      </div>

				<span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="previous"  title="Go Back!" style="background-color:#829990; border-radius: 50%; padding: 8px 16px; display: inline-block;">&#8249;</button>
				</span>

		  	<?php
		  	//echo "@@@@@@".$consolidated_or_nt;

			  $qrydta31 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI APPLICABLE UPTO'";
			  $qry_exc31 = mysqli_query($con, $qrydta31);
			  $fetch31 = mysqli_fetch_object($qry_exc31);
			  $amount_fr_esi = $fetch31->value; //Fetching amount upto ESI amount
		  	?>

		 		<?php 
		  	$qrydta = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYEE'";
		  	$qry_exc = mysqli_query($con, $qrydta);
		  	$fetch = mysqli_fetch_object($qry_exc);
		  	$a = $fetch->value; //12%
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
		  	$a1 = $fetch1->value; //8.33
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
			  $a2 = $fetch2->value; //3.67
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
			  $d21 = $d1 + $d2;
			  $c21 = $c1 + $c2;
			  $sal1 = $fnl_sal-$c21; //for internal calculation
			  $sal2 = $fnl_sal-$d21;

		  	//GROSS SALARY CALCULATION
		  	$qrydta4 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYER'";
		  	$qry_exc4 = mysqli_query($con, $qrydta4);
		  	$fetch4 = mysqli_fetch_object($qry_exc4);
		  	$a4 = $fetch4->value;

		  	//$amnt_to_cal_gross = round($sal1*100/(100+$a4), 2);
		  	//$amnt_to_cal_gross1 = (($sal2*100)/(100+$a4));

		  	//Modified by AMIT on 17-01-2023

				if($sal1 > $amount_fr_esi || $sal2 > $amount_fr_esi){
					//echo $sal1;
					$amnt_to_cal_gross = $sal1; 
			    $amnt_to_cal_gross1 = $sal2;
				}
				else{
					//echo "coming-2";
					$amnt_to_cal_gross = round($sal1*100/(100 + $a4), 2);
					$amnt_to_cal_gross1 = (($sal2*100)/(100 + $a4));
				}

				//echo "#######".$c21; 

		  	if($amnt_to_cal_gross > $amount_fr_esi && $consolidated_or_nt == "Yes"){
		  		//echo "coming-1";
					$gross_sal = $sal1; 
          $gross_sal1 = $sal2;			
		  	}
		  	else {
		  		//echo "coming-2";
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
		  	}

		  	//echo "Gross Sal : ".$gross_sal1;
		  	?>

			  <?php
			  $qrydta3 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYEE'";
			  $qry_exc3 = mysqli_query($con, $qrydta3);
			  $fetch3 = mysqli_fetch_object($qry_exc3);
	      $a3 = $fetch3->value; //0.75

			  if($gross_sal>$amount_fr_esi || $consolidated_or_nt == 'Yes'){
				  $c3 = 0;
				  $d3 = 0;
			  }
			  else {
					$c3 = round($gross_sal*($a3/100), 2);  
					$d3 = ($gross_sal1*($a3/100));

					//echo "$$$$$$".$d3;
			  }

			  //------------------------------------------------------------------------------------------------
			  ?>
		  	<!--to add basic details..start-->

		  <fieldset>
				<legend><h4><b>Basic Details on Employee:-</b></h4></legend>

				<div class="col-lg-12">
					<div class="col-lg-4">				
						<div class="form-group">
							<label for="creation_dt">Company : </label>
							<?php
							$companyquery = mysqli_query($con, "SELECT organisation FROM `prj_organisation` WHERE id='$company' AND status='1'");
							$company = mysqli_fetch_object($companyquery);
							if($company!=""){
								echo $company->organisation;
							}
							else{
								echo "Not Available"; 
							}?>
						</div>
					</div>

					<div class="col-lg-4">	
						<div class="form-group">
							<label for="name">Name: </label>
							<?php echo $name; ?>
						</div>
					</div>

					<div class="col-lg-4"> 
						<div class="form-group">
							<label for="post">Post: </label>
							<?php echo $post; ?>
						</div>
					</div>
				</div>

			<div class="col-lg-12">
				<div class="col-lg-4">
					<div class="form-group">
						<label for="department">Department: </label>
						<?php
						$deptqry2 = mysqli_query($con, "SELECT x.dept_name, x.id FROM `hr_department` x, `hr_onboarding_raise_request` y WHERE x.id = y.department AND x.id = '$deptID'");
						$deptq2 = mysqli_fetch_object($deptqry2);
						echo $deptq2->dept_name; 
						?>
					</div>
				</div>

				<div class="col-lg-4">
					<div class="form-group">
						<label for="location">Location: </label>
						<?php
						$locationqry = mysqli_query($con, "SELECT x.lname FROM `hr_location` x, `hr_onboarding_raise_request` y WHERE x.id = y.location AND x.id = '$Location'");
						$locationexe = mysqli_fetch_object($locationqry);
						echo $locationexe->lname;
						?>
					</div>
				</div>

				<div class="col-lg-4">
					<div class="form-group">
						<label for="expected_salary">Expected Salary: </label>
						<?php echo $exp_salary;?>
					</div>
				</div>
		  </div>	

      <div class="col-lg-12">
				<div class="col-lg-4">
					<div class="form-group">
						<label for="final_salary">Final Salary: </label>
						<?php echo $fnl_sal;?>
					</div>
				</div>

				<div class="col-lg-4">
					<div class="form-group">
						<label for="joining_date">Joining Date: </label>
						<?php echo $joiningdt;?>
					</div>
				</div>

				<div class="col-lg-4">
					<div class="form-group">
						<label for="appointed_for">Appointed For: </label>
						<?php echo $appoindfr;?>
					</div>
				</div>

				

				
				<!--<div class="col-lg-4">

					<div class="form-group">

						<label for="basic">Basic: </label>

						<?php 

						//echo $basic;

						?>

					</div>

				</div>

				<div class="col-lg-4">

					<div class="form-group">

						<label for="hra">HRA: </label>

						<?php //echo $hra1;?>

					</div>

				</div>-->

		    </div>	

			<!--<div class="col-lg-12">

				

				<div class="col-lg-4">

					<div class="form-group">

						<label for="ca">CA: </label>

						<?php //echo $ca1;?>

					</div>

				</div>

				<div class="col-lg-4">

					<div class="form-group">

						<label for="ma">MA: </label>

						<?php //echo $ma1;?>

					</div>

				</div>

				<div class="col-lg-4">

					<div class="form-group">

						<label for="gross">Gross: </label>

						<?php //echo $gross;?>

					</div>

				</div>

			</div>-->	

			<div class="col-lg-12">
		    <div class="col-lg-4">
					<label for="appointed_for">Consolidated or Not: </label>
					<?php echo $consolidated_or_nt;?>
				</div>

				<div class="col-lg-4">				
					<div class="form-group">
						<label for="creation_dt">Creation Date: </label>
						<?php echo $created_dt;?>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="form-group">
						<label for="appointed_for">1st Quarter Increment: </label>
						<?php echo $QtrIncr;?>
					</div>
				</div>
			</div>

		  </fieldset>	   

		  <!--to add basic details..end-->

		  <legend><h4><b>Salary Components:- </b></h4></legend>

		  <table class="salbrkup" style="border-collapse:collapse;" >
			  <tr style="background-color:#999;">
			  	<th colspan="4" class="salbrkup" style="text-align:center">Fixed Pay Details</th>
		  	</tr>

			  <tr style="background-color:#999;">
			  	<th colspan="4" class="salbrkup" style="text-align:center"><b>MONTHLY PAYOUT OR REIMBURSEMENTS</b></th>
			  </tr>

			  <tr class="salbrkup">
				  <td class="salbrkup">PAYOUT/REIMBURSEMENT HEAD</td>
				  <td class="salbrkup" style="text-align:center;">DESCRIPTION</td>
				  <td class="salbrkalinment" style="border:1px solid black;text-align:center;">MONTHLY</td>
				  <td class="salbrkalinment" style="border:1px solid black;text-align:center;">YEARLY</td>
			  </tr>

		  	<tr class="salbrkup">
				  <td class="salbrkup">BASIC <?php //echo $appoindfr;?></td>
				  <td class="salbrkalinment">NA</td>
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
				  <td class="salbrkup">HOUSE RENT ALLOWANCES <?php //echo $consolidated_or_nt;?></td>
				  <td class="salbrkalinment">NA</td>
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
				  <td class="salbrkup">CONVEYANCE ALLOWANCES</td>
				  <td class="salbrkalinment">REIMBURSEMENT</td>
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
				  <td class="salbrkup">MEDICAL ALLOWANCES</td>
				  <td class="salbrkalinment">REIMBURSEMENT</td>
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
		  		<td class="salbrkup">INCENTIVE</td>
		  		<td class="salbrkalinment">PAYOUT/REIMBURSEMENT</td>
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
				  <td class="salbrkup">SPECIAL ALLOWANCES</td>
				  <td class="salbrkalinment"></td>
				  <td class="alignright">
					  <?php
					  //echo "[". $d3 ."]";
					  //echo "<br/>";

						//$spclallowance = ($gross_sal1)-($bsic + $hra + $ca + $ma + $d + $d3 + $incentv1);

						/*$pfamnt = ($bsic*$a/100);
						$spclallowance = ($gross_sal1)-($bsic + $hra + $ca + $ma) - $pfamnt;*/

						//$EPF_Of_EMP = $a; //(EPF_Of_EMP = 12%)
						//$ESI_Of_EMP = 

						$spclallowance = ($gross_sal1)-($bsic + $hra + $ca + $ma) - ($incentv1);  //$d + $d3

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
				  <td class="salbrkup">GROSS SALARY</td>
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
			  	<td colspan="4" style="text-align:center;"><b>DEDUCTIONS</b></td>
			  </tr>

		  	<tr class="salbrkup">
		  		<td class="salbrkup">PROVIDENT FUND (EMPLOYEES CONTRIBUTION)</td>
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
		  		<td class="salbrkup">PROVIDENT FUND (EMPLOYER CONTRIBUTION)</td>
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
				  <td class="salbrkup">ESI (EMPLOYEES CONTRIBUTION)</td>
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
		  		<td class="salbrkup">ESI (EMPLOYERS CONTRIBUTION)</td>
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

		  	<tr>
				  <!-- <td class="salbrkup">PROFESSIONAL TAX
					  <?php 
					  //$qry_ded_mstr = mysqli_query($con,"SELECT yearly_amount, subtypenm FROM hr_tax_deduction_master a, hr_tax_deduction_master_basic_info b, fin_grouping_subtype c WHERE c.id=b.subtype AND a.unique_id=b.unique_id AND b.approve_status='1' AND '$fnl_sal' BETWEEN a.range_from AND a.range_to");
					  //$ftch_ded_mstr = mysqli_fetch_object($qry_ded_mstr);
					  //$ded_val = $ftch_ded_mstr->yearly_amount;
					  ?>
				  </td> -->

		  		<td class="salbrkup"></td>
				  <td class="alignright">
					  <?php 
					  //$prof_tax = number_format(($ded_val)/12, 2);
					  //echo $prof_tax;
					  ?>
				  </td>
		  		<td class="alignright"><?php //echo number_format($ded_val, 2);?></td>
		  	</tr>

		  	<tr class="salbrkup">
		  		<td class="salbrkup">TOTAL DEDUCTIONS</td>
		  		<td class="salbrkagpercntg"></td>
				  <td class="alignright">
					  <?php 
					  //calculating tax deduction...added newly..17/08/2022
					  //calculation of tax deduction..i.e fetch annual deduction from master/12
					  //$ttldeduction = $d+$d1+$d2+$d3+$d4+(($ded_val)/12);

					  $ttldeduction = $d + $d1 + $d2 + $d3 + $d4 ;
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
				  <td class="salbrkup">NET SALARY PAYABLE</td>
				  <td class="salbrkagpercntg"></td>
			  	<td class="alignright">
					  <?php 
					  $netsal = $fnl_sal-$ttldeduction;
					  $netsal_amount = number_format($netsal, 2);
					  echo $netsal_amount;
					  ?>
			  	</td>

			  	<td class="alignright">
			  		<?php
					  $nt_sal = ($netsal * 12);
					  $nt_sal_val = number_format($nt_sal, 2);
					  echo $nt_sal_val;
			  		?>
			  	</td>
			  </tr>

			  <tr class="salbrkup">
				  <td class="salbrkup">CTC</td>
				  <td class="salbrkagpercntg">Per Month</td>
			  	<td class="alignright">
					  <?php 
					  /*$ctc = $fnl_sal;
					  $ctc_amount = number_format($ctc, 2);
					  echo $ctc_amount;*/
					  echo $netsal_amount;
					  ?>
			  	</td>

				  <td class="alignright">
					  <?php 
					  //CTC per Yearly
					  //$ctc_yrly = $ctc * 12;
					  /*$ctc_yrly = $netsal_amount * 12;
					  $ctc_actl_val = number_format($ctc_yrly, 2);
					  echo $ctc_actl_val;*/

					  $nt_sal = ($netsal * 12);
					  $nt_sal_val = number_format($nt_sal, 2);
					  echo $nt_sal_val;
					  ?>
				  </td>
			  </tr>

			  <!-- <tr style="background-color:#999;">
			  	<td colspan="4" style="text-align:center;" class="salbrkup"><b>ANNUAl/BIANNUAL/TRIENNIAL PAYOUT OR REIMBURSEMENTS</b></td>
			  </tr> -->

			  <!-- <tr class="salbrkup">
				  <td class="salbrkup">Interim Annual Bonus*</td>
				  <td class="salbrkup">PAYBLE YEARLY (USUALY IN THE MONTH OF OCT)</td>
				  <td class="salbrkup"></td>
				  <td class="alignright">
				  	<?php
				  	//$ctcactlval = number_format($ctc, 2);
				  	//echo $ctcactlval;
				  	?>
			  	</td>
			  </tr> -->

			  <!-- <tr class="salbrkup">
				  <td class="salbrkup">LTA</td>
				  <td class="salbrkup">ELIGIBLE TO BE CLAIMED ONLY AFTER COMPLETION OF 2 YEARS OF SERVICE, PAYABLE YEARLY POST COMPLETION OF EACH YEAR</td>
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
				  <td class="salbrkup">Retention Bonus</td>
				  <td class="salbrkup">ELIGIBLE TO BE CLAIMED ONLY AFTER COMPLETION OF 3 YEARS OF SERVICE, PAYABLE YEARLY POST COMPLETION OF EACH YEAR</td>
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
			  	<td class="salbrkup">Gratuity Amount</td>
			  	<td class="salbrkup">AS PER STATUTORY NORMS</td>
			  	<td class="salbrkup"></td>
			  	<td class="alignright">
				  	<?php
		        //$bscic = $basic/2;
		        //$bsic_nfrmt = number_format($bscic, 2);		  
			  		//echo $bsic_nfrmt;
				  	?>
			  	</td>

				  <?php 
				  //$yrly_ctc = $fnl_sal*12;
				  //$ttl_ctc = $ctc+$act_val+$act_val1+$bscic+$yrly_ctc;
				  ?>
			  </tr> -->

			  <tr class="salbrkup bg-info">
				  <td class="salbrkup" colspan="2" style="font-size:14px; font-weight:bold"> TOTAL CTC </td>
				  <td class="alignright">
					  <?php 
					  /*$ttl_ctc11 = $ttl_ctc/12;
					  $ttl_ctc12_val = number_format($ttl_ctc11, 2);
					  echo $ttl_ctc12_val;*/

					  //$netsal = $fnl_sal-$ttldeduction;
					  $netsal = $fnl_sal;
					  $netsal_amount = number_format($netsal, 2);
					  echo $netsal_amount;

					  ?>
				  </td>
				  <td class="alignright">
				  	<?php 
				  	//echo number_format($ttl_ctc,2);

				  	$nt_sal = ($netsal * 12);
					  $nt_sal_val = number_format($nt_sal, 2);
					  echo $nt_sal_val;

				  	?>
				  </td>
			  </tr>

		  	<?php //$i++; }}?>

		  </table>

		  <br><br>

		  <legend><h4><b>Approval Status & Views:- </b></h4></legend>

		  <table class="table table-striped">

			  <tr>

			  <th>#</th>

			  <th>Approval Stages</th>

			  <th>Approve/Reject/Hold By</th>

			  <th>Date</th>

			  <th>Message</th>

			  </tr>

			  <?php 

			  $slctdta = mysqli_query($con,"SELECT COUNT(*) as val FROM hr_onboarding_raisereq_apprvl");

			  $gtcntval = mysqli_fetch_object($slctdta);

			  $ftchval = $gtcntval->val;

			  if($ftchval == '0'){

			  ?>

			  <tr>

				<td colspan="5">

				<center><p style="font-size:18px;"><b><i>No Approval Datas has been Updated Yet...</i></b></p></center> 	

				</td>

			  </tr>

			  <?php } else { ?>

			  <?php		

				//$prsnid = $_SESSION['ERP_SESS_ID'];

				$qry_fetch = mysqli_query($con, "SELECT x.apprv_status, x.apprv_status2, y.* FROM `hr_onboarding_raise_request` x, hr_onboarding_raisereq_apprvl y  WHERE x.`status` = '1' AND x.`id` = y.`raise_tbl_id` AND x.row_id='$did' ORDER BY `id` DESC");

				$p = 1;

				while($fch_req_qry = mysqli_fetch_object($qry_fetch))
				{?>	 
				  <tr>
					  <td style="width:6%;"><?php echo $p;?></td>
					  <td style="width:17%;"><?php echo $fch_req_qry->approve_status; ?></td>

					  <td style="width:17%;">
						  <?php
						  $gtnm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fch_req_qry->action_by'");
						  $ftchdta = mysqli_fetch_object($gtnm);
						  $gtval = $ftchdta->fullname; 	
						  echo $gtval; 
						  ?>
					  </td>

					  <td style="width:17%;"><?php echo $fch_req_qry->action_date; ?></td>
					  <td style="width:17%;"><?php echo $fch_req_qry->msg; ?></td>
				  </tr>

			  <?php $p++; } } ?>

		  </table>

		  

		  <?php if(isset($_GET['page_id']) && ($aprv_stus=='Pending' || $aprv_stus=='Approved')){?> 

		  <div class="col-sm-12">

			<div class="row">

				<div class="col-sm-7">



					<ul class="nav nav-tabs tabtop">

					<li class="active"><a href="#tab_default1" style="font-weight: bold;" data-toggle="tab">APPROVE</a></li>

					<li> <a href="#tab_default3" style="font-weight: bold;" data-toggle="tab">REJECT </a></li>

					<li> <a href="#tab_default4" style="font-weight: bold;" data-toggle="tab">HOLD </a></li>

				    </ul>



				</div>

			</div>

          </div>

		 <div class="tab-content margin-tops">

          <div class="tab-pane fade in active" id="tab_default1">

            <div class="col-lg-12">

            <form method="post" action=""> 

              <div class="col-lg-6">

                <div class="form-group"><br>

                  <label for="pname">Message</label>

                

                 <textarea required  class="form-control" name="reas"> </textarea>



                </div> 

             

            <?php 

				

			   $gtstatus = mysqli_query($con,"SELECT `apprv_status` FROM `hr_onboarding_raise_request` WHERE `row_id`='$did'");	

               $ftchstatus = mysqli_fetch_object($gtstatus);

			   $ftchval=$ftchstatus->apprv_status;

               if($ftchval == 'Approved')

               { 

                          

            ?>

           <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="sec_approve" type="submit">APPROVE</button>

                     <?php }else{ ?>

          <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit">APPROVE</button>

                     <?php 

                      }

                    ?> 

             

                              



              </div>

           </form>

            </div>

        </div>



        





         <div class="tab-pane fade in" id="tab_default3">

          <div class="col-lg-12">

             <form method="post" action="">

              <div class="col-lg-6">

                <div class="form-group"><br>

                  <label for="msg">Message</label>

                 <textarea  class="form-control" name="reas"> </textarea>

                </div>

              <button type="submit" class="btn btn-success btn-xs" style="font-weight: bold;"  name="reject" type="submit">REJECT</button>

              </div>

            </form>

            </div>

         </div>

		 

		 <div class="tab-pane fade in" id="tab_default4">

          <div class="col-lg-12">

             <form method="post" action="">

              <div class="col-lg-6">

                <div class="form-group"><br>

                  <label for="msg">Message</label>

                 <textarea  class="form-control" name="reas"> </textarea>

                </div>

              <button type="submit" class="btn btn-success btn-xs" style="font-weight: bold;"  name="hold" type="submit">HOLD</button>

              </div>

            </form>

            </div>

         </div>

       </div>  

		  

	<?php } ?>	  

	<?php if((isset($_GET['page_id2'])) && ($aprv_stus=='Hold' || $aprv_stus == 'Rejected' || $aprv_stus2 == 'Hold' || $aprv_stus2 == 'Rejected')){ ?>

		<div class="col-sm-12">

			<div class="row">

				<div class="col-sm-7">

					<ul class="nav nav-tabs tabtop">

					<li class="active"> <a href="#tab_default2" style="font-weight: bold;" data-toggle="tab">RECHECK </a></li>

				    </ul>

				</div>

			</div>

          </div>

		  

		  <div class="tab-content margin-tops">

		   <div class="tab-pane fade in active" id="tab_default2">

           <div class="col-lg-12">

            <form method="post" action=""> 

              <div class="col-lg-6">

                <div class="form-group"><br>

                  <label for="pname">Message</label>

                 <textarea class="form-control" name="reas1"> </textarea>

                </div>

                <button class="btn btn-success btn-xs" style="font-weight: bold;" name="recheck" type="submit">RECHECK</button>

              </div>

            </form>

            </div>

          </div>

		 </div>

		  <?php } ?>

		







 <!--row ends here-->



            </div>



            <!-- /# page wrapper -->



	







<?php require_once('../footer.php'); ?>







</div> 



<!-- /#wrapper -->











<!-- Metis Menu Plugin JavaScript -->



        <script src="../js/metisMenu.min.js"></script>







        <!-- Custom Theme JavaScript -->



        <script src="../js/startmin.js"></script>



</body>



</html>











         







          