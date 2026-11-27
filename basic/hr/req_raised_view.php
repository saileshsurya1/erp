<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../new_header.php'); ?>
<title>View Details: Suryam Group</title>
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
      <style type="text/css">table tr td{padding:10px;}</style>
      


         <div id="page-wrapper">
            <section class="top-sec">
                  <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <h4 class="alert-success p-3 fw-bolder">View Details</h4>
                        <div class="list_icon text-right mb-2">
                           <a onClick='javascript:history.go(-1)'><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                        </div>

                    </div>
                  </div>

              


            
               <?php
                  //echo "@@@@@@".$consolidated_or_nt;
                  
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
                  $esiemployeryrlyamnt = round($esiempyrly1);
                  
                  
                  //------------------------------------------------------------------------------------------------
                  ?>

            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  
                     <!--to add basic details..start-->
                     <div class="col-lg-12 col-md-12 col-sm-12">
                        <h4 class="border-bottom"><b>Basic Details on Employee:-</b></h4>
                     </div>
                      
                        <div class="form-row">
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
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
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="name">Name: </label>
                                 <?php echo $name; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="post">Post: </label>
                                 <?php echo $post; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="department">Department: </label>
                                 <?php
                                    $deptqry2 = mysqli_query($con, "SELECT x.dept_name, x.id FROM `hr_department` x, `hr_onboarding_raise_request` y WHERE x.id = y.department AND x.id = '$deptID'");
                                    $deptq2 = mysqli_fetch_object($deptqry2);
                                    echo $deptq2->dept_name; 
                                    ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="location">Location: </label>
                                 <?php
                                    $locationqry = mysqli_query($con, "SELECT x.lname FROM `hr_location` x, `hr_onboarding_raise_request` y WHERE x.id = y.location AND x.id = '$Location'");
                                    $locationexe = mysqli_fetch_object($locationqry);
                                    echo $locationexe->lname;
                                    ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="expected_salary">Expected Salary: </label>
                                 <?php echo $exp_salary;?>
                              </div>
                           </div>
                       
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="final_salary">Final Salary: </label>
                                 <?php echo $fnl_sal;?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="joining_date">Joining Date: </label>
                                 <?php echo $joiningdt;?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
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

                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <label for="appointed_for">Consolidated or Not: </label>
                              <?php echo $consolidated_or_nt;?>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="creation_dt">Creation Date: </label>
                                 <?php echo $created_dt;?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="appointed_for">1st Quarter Increment: </label>
                                 <?php echo $QtrIncr;?>
                              </div>
                           </div>
                        </div>

                     <!--to add basic details..end-->


                     <legend>
                        <h4><b>Salary Components:- </b></h4>
                     </legend>
                     <div class="table-responsive">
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
                                    $bsic_amount = round($basic);?>
                                 <?php echo $bsic_amount; ?>
                              </td>
                              <td class="alignright">
                                 <?php 
                                    $bsic_amnt_agg = $basic * 12;					  
                                    echo $bsic_amnt_agg;
                                    ?>
                              </td>
                           </tr>
                           <tr class="salbrkup">
                              <td class="salbrkup">HOUSE RENT ALLOWANCES <?php //echo $consolidated_or_nt;?></td>
                              <td class="salbrkalinment">NA</td>
                              <td class="alignright">
                                 <?php 					  
                                    $hra_amount = round($hra1);
                                    echo $hra_amount;
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php 
                                    $hra_amnt_agg = $hra1 * 12;
                                    
                                    echo $hra_amnt_agg;
                                    ?>
                              </td>
                           </tr>
                           <tr class="salbrkup">
                              <td class="salbrkup">CONVEYANCE ALLOWANCES</td>
                              <td class="salbrkalinment">REIMBURSEMENT</td>
                              <td class="alignright">
                                 <?php 					  
                                    $ca_amount = round($ca1);
                                    echo $ca_amount;
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php 
                                    $ca_amnt_agg = $ca1 * 12;					 
                                    echo $ca_amnt_agg;
                                    ?>
                              </td>
                           </tr>
                           <tr class="salbrkup">
                              <td class="salbrkup">MEDICAL ALLOWANCES</td>
                              <td class="salbrkalinment">REIMBURSEMENT</td>
                              <td class="alignright">
                                 <?php 					  
                                    $ma_amount = round($ma1);
                                    echo $ma_amount; 
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php 
                                    $ma_amnt_agg = $ma1 * 12;					  
                                    echo $ma_amnt_agg;
                                    ?>
                              </td>
                           </tr>
                           <tr class="salbrkup">
                              <td class="salbrkup">INCENTIVE</td>
                              <td class="salbrkalinment">PAYOUT/REIMBURSEMENT</td>
                              <td class="alignright">
                                 <?php	
                                    echo $rincentive; 
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php					  
                                    echo $aincentive;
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
                              <td class="alignright">
                                 <?php 					   					 
                                    echo $asplallw;
                                    ?>
                              </td>
                           </tr>
                           <tr class="salbrkup">
                              <td class="salbrkup">GROSS SALARY</td>
                              <td class="salbrkalinment"></td>
                              <td class="alignright">
                                 <?php					  
                                    echo $gross_sal;
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php 					  
                                    echo $agross_sal;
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
                                    echo $fetch->value . "%"; 
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php 					 
                                    echo $ra;
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php					 
                                    echo $aa;
                                    ?>
                              </td>
                           </tr>
                           <tr class="salbrkup">
                              <td class="salbrkup">PROVIDENT FUND (EMPLOYER CONTRIBUTION)</td>
                              <td class="salbrkagpercntg">
                                 <?php	          	  
                                    echo $pfemployerper; 
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php					  
                                    echo $pfemployersmnthlyamnt;
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php 				   
                                    echo $pfemployersyrlyamnt;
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
                              <td class="alignright">
                                 <?php				   	
                                    echo $esiemployeeyrlyamnt;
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
                              <td class="alignright">
                                 <?php 
                                    echo 	$esiemployeryrlyamnt;
                                    	?>
                              </td>
                           </tr>
                           <tr>
                              <td class="salbrkup"></td>
                              <td class="alignright">
                              </td>
                              <td class="alignright"></td>
                           </tr>
                           <tr class="salbrkup">
                              <td class="salbrkup">TOTAL DEDUCTIONS</td>
                              <td class="salbrkagpercntg"></td>
                              <td class="alignright">
                                 <?php
                                    echo $rded;
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php					  
                                    echo $aded;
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
                              <td class="alignright">
                                 <?php					  
                                    echo $anetsal;
                                    ?>
                              </td>
                           </tr>
                           <tr class="salbrkup">
                              <td class="salbrkup">CTC</td>
                              <td class="salbrkagpercntg">Per Month</td>
                              <td class="alignright">
                                 <?php 					  
                                    echo $netsal;
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php
                                    echo $anetsal;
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
                              	
                              </td>
                              </tr> -->
                           <!-- <tr class="salbrkup">
                              <td class="salbrkup">LTA</td>
                              <td class="salbrkup">ELIGIBLE TO BE CLAIMED ONLY AFTER COMPLETION OF 2 YEARS OF SERVICE, PAYABLE YEARLY POST COMPLETION OF EACH YEAR</td>
                              <td class="salbrkup"></td>
                              <td class="alignright">
                               
                              </td>
                              </tr> -->	
                           <!-- <tr class="salbrkup">
                              <td class="salbrkup">Retention Bonus</td>
                              <td class="salbrkup">ELIGIBLE TO BE CLAIMED ONLY AFTER COMPLETION OF 3 YEARS OF SERVICE, PAYABLE YEARLY POST COMPLETION OF EACH YEAR</td>
                              <td class="salbrkup"></td>
                              <td class="alignright">
                              	
                              </td>
                              </tr> -->
                           <!-- <tr class="salbrkup">
                              <td class="salbrkup">Gratuity Amount</td>
                              <td class="salbrkup">AS PER STATUTORY NORMS</td>
                              <td class="salbrkup"></td>
                              <td class="alignright">
                              	
                              </td>
                              
                              
                              </tr> -->
                           <tr class="salbrkup bg-info">
                              <td class="salbrkup" colspan="2" style="font-size:14px; font-weight:bold"> TOTAL CTC </td>
                              <td class="alignright">
                                 <?php					  
                                    echo $fnl_sal;
                                    
                                    ?>
                              </td>
                              <td class="alignright">
                                 <?php 				  	
                                    echo $actc;
                                    ?>
                              </td>
                           </tr>
                        </table>
                     </div>
                     <br><br>
                     <legend>
                        <h4><b>Approval Status & Views:- </b></h4>
                     </legend>
                     <div class="table-responsive">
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
                                 <center>
                                    <p style="font-size:18px;"><b><i>No Approval Datas has been Updated Yet...</i></b></p>
                                 </center>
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
                     </div>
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
                </div>
            </div>
                  <!--row ends here-->
            </section>
         </div>


         <!-- /# page wrapper -->
         <?php require_once('../new_footer.php'); ?>
 