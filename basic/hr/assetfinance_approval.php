<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: assetfinance_approval.php
            # About Page: This page is used for approvl of asset finance request .
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 

            # Modification By: Sradha Suman Behera
            # Modification Date:2022-02-11 

            # Linked Page(s): viewassetfinancedetails.php
            # Database Tables: hr_assetfinance_request,hr_assetfinance_cheque_details,hr_assetfinance_emi_month_details
        -->

<?php

//Fetching data for dynamic access.

$slid = $_SESSION['ERP_SESS_ID'];

               $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");

               $res = mysqli_fetch_object($qry);
               $m_ref = $res->mstr_ref_id;
               if($m_ref == 0){
			
               $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$slid'");
                                                           
                       
               } else {
          
               $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
                                                               
               }
               $afmstrdata =mysqli_fetch_object($ftchmstrdata);

                $loc_id = $afmstrdata->location_id;
                $loc_type = $afmstrdata->loc_type;
                $dept_id = $afmstrdata->department_id;
                $hlevel = $afmstrdata->hierarchy_level;
             



             //Approval Update
             if(isset($_POST['afaddapproval'])){    

             $af_req_id = $_POST['af_req_id'];
             //echo $af_req_id.'<br>';
             $afemp_srvc_reg_id = $_POST['emp_srvc_reg_id'];
             //echo $afemp_srvc_reg_id.'<br>';
             $remark = mysqli_real_escape_string($con, $_POST['remark']);
	         // echo $remark.'<br>';
             $superadminID = array("1","12","42","215"); //-------------- Setting Up the user id's for Super Admins.
             if (in_array($_SESSION['ERP_SESS_ID'], $superadminID))  
   
              {
$afapprovalquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET sa_appr = '2', sa_remark = '$remark' WHERE af_req_id='$af_req_id'");
   }
    
            //-------------------------- Setting Up the user id's for Finance Head.
            /*$fID = array("8","216","13"); 
            if (in_array($_SESSION['ERP_SESS_ID'], $fID))*/
            else if($dept_id == '2' && $hlevel == '1')
            {
	        $af_req_id = $_POST['af_req_id'];
	  
            /*-----------Setting line for Dept head.
            $ftchtlappf = mysqli_query($con, "SELECT department_id,tl_app FROM hr_advanceloan_request WHERE req_id='$req_id'");
            $ftchtlappf_result =mysqli_fetch_object($ftchtlappf);
	 
            if($ftchtlappf_result->tl_app=='0' && $ftchtlappf_result->department_id=='2')*/
	                           //-------------------------------checking TL Approval(Finance) Exist or Not
            $ftchtlapprf = mysqli_query($con, "SELECT dept_id,tl_appr FROM hr_assetfinance_request WHERE af_req_id='$af_req_id'");
            $ftchtlapprf_result =mysqli_fetch_object($ftchtlapprf);
	 
            if($ftchtlapprf_result->tl_appr =='0' && $ftchtlapprf_result->dept_id=='2')
	            {                                 //-------------------------------Update TL Approval(Finance).
		    $afapprovalquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET tl_appr = '1', tl_remark = '$remark' WHERE af_req_id='$af_req_id'");
	           }
	        else{
		       //-------------------------------Loan ID and Loan date Calculation Part.
		           $astfinl_date = date('Y-m-d H:i:s');
	                //$astfinl_id = date("Ymdsih");          //-------------------------------Calculating Loan Id
	                /*$afid = mysqli_query($con,"SELECT `id` FROM `hr_assetfinance_request` WHERE af_req_id='$af_req_id'");
                     $count = mysqli_num_rows($afid);
                     if($count ==1) {
                     $faflid = mysqli_fetch_object($afid);
                    $lid = $faflid->id;
                        
                     $astfinl_id = 'AF/PR'.$lid;
                     } else {
                     $astfinl_id = 'AF/PR1';
                     }*/
                
                
                  $astid = mysqli_query($con,"SELECT MAX(astfinl_id) as id FROM hr_assetfinance_request WHERE f_appr='4'");
                  $count = mysqli_num_rows($astid);
                  $get_last_id = mysqli_fetch_object($astid);
                 if($get_last_id->id != NULL) {
                  $astlid = $get_last_id->id;
                   //echo $lloanid.'<br>';
                   $num=explode('PR', $astlid);
                   if(isset($num[1]) || !empty($num[1]))
                     {
                      $nwno = $num[1]+1;
                      $astfinl_id = 'AF/PR'.$nwno;
                      //echo $nwno;
                     }}
                   else{
                      $astfinl_id = 'AF/PR1';
                     }
               
               
				//-------------------------------.
				
				//-------------------------------Update Finance Approval Approval
		      $afapprovalquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET f_appr = '4' , f_remark = '$remark', astfinl_id='$astfinl_id', astfinl_date='$astfinl_date' WHERE af_req_id='$af_req_id'");
                 
	          if($afapprovalquery){//-------------------------------Fetching bank details.
		           $fetchdateqry = mysqli_query($con, "SELECT x.`emi`, x.`start_month`, x.`end_month`, y.name_id FROM `hr_assetfinance_cheque_details` x, `hr_assetfinance_request` y WHERE x.af_req_id='$af_req_id' AND x.af_req_id=y.af_req_id");
                    $fetchdate =mysqli_fetch_object($fetchdateqry);
                    
	                $emi=$fetchdate->emi;
				  //-------------------------------Calculating the months in between dates
	                $sdate=$fetchdate->start_month;
                    $edate=$fetchdate->end_month;
				  
	                $pay_tatus='';
                    $startDate = new DateTime($sdate);
                    $endDate = new DateTime($edate);
				    $endDate = $endDate->modify( '+1 month' );
				    
                    $dateInterval = new DateInterval('P1M');
                    $datePeriod   = new DatePeriod($startDate, $dateInterval, $endDate);
                     
                   $monthCount = 0;
                         //-------------------------------	Loop for inserting Month.
                          foreach ($datePeriod as $date) {
                                   $month=$date->format('F');
	                               $my_details=$date->format('Y-m');
	                               $created_on = date('Y-m-d H:i:s');
	                               $update_on = '';
    
                                   $emp_id = $fetchdate->name_id;
                                   $chkpa = mysqli_query($con,"SELECT * FROM hr_employee_salary_processing x ,hr_employee_salary_report y WHERE x.month='$my_details' AND x.id = y.unique_id AND y.emp_id='$emp_id' AND x.f_appr = '3'");
                                   $chkparw = mysqli_num_rows($chkpa);
                                   if($chkparw>0)
                                     {
                                       $pay_status = '2';
        
                                     }
                                   else{
                                       $pay_status = '0';
                                       }
	       
	                               $update_on = '';
    
	                               //-------------------------------Insert Emi Details.
                                  $insert_month_details = mysqli_query($con, "INSERT INTO `hr_assetfinance_emi_month_details` (`af_req_id`, `astfinl_id`,`my_details`, `months`, `emi_amount`,`amount_paid`, `pay_status`, `created_on`, `update_on`, `status`) VALUES ('$af_req_id','$astfinl_id','$my_details', '$month', '$emi','0','$pay_status', '$created_on', '$update_on', '1')");
                                  $monthCount++;
                            }
                  
                  
                  
                               //CHECKING NUMBER OF CANCELLED MONTHS.
                                $chkcnclmnth = mysqli_query($con,"SELECT COUNT(my_details) AS num FROM `hr_assetfinance_emi_month_details` WHERE `af_req_id`='$af_req_id' AND `pay_status`='2'");
                                $chkcnclmnthrs = mysqli_fetch_object($chkcnclmnth);
                              //echo $chkcnclmnthrs->num;
                                  if($chkcnclmnthrs->num>0)
                                    {
                                        $count = $chkcnclmnthrs->num;
                                        for($i=0;$i<=$count;$i++){
                                     //fetching last month of loan id.
                                        $ftchlstmnth = mysqli_query($con,"SELECT * FROM `hr_assetfinance_emi_month_details` where af_req_id= '$af_req_id'AND id IN ( SELECT max(id) FROM `hr_assetfinance_emi_month_details` group by astfinl_id)");
                                         $ftchlstmnthdata=mysqli_fetch_object($ftchlstmnth);
	                                     $req_id=$ftchlstmnthdata->af_req_id;
	                                     $loan_id2=$ftchlstmnthdata->astfinl_id;
		                                 //echo $loan_id2;
	                                     $my_details1=$ftchlstmnthdata->my_details;
	                                     $my_details=date('Y-m', strtotime($my_details1. ' + 1 month')); // adding one more month to the cancellec month
	                                     $months=date('F', strtotime($my_details));
	                                     $emi_amount=$ftchlstmnthdata->emi_amount;
	 
	                                     $pay_status='0';
	                                     $created_on=date('Y-m-d H:i:s');
	                                       $status='1';
                                           //------------insert new month for the cancelation of emi
		                               $addrowal=mysqli_query($con,"INSERT INTO `hr_assetfinance_emi_month_details` (af_req_id, astfinl_id, my_details, months, emi_amount, amount_paid, pay_status, created_on,update_on,status) VALUES('$af_req_id','$loan_id2','$my_details','$months','$emi_amount','0','$pay_status','$created_on','','$status')");
                                 $i++;
                                  }
            }
	
	}}
	
	}
    

//--------------------- Setting Up the user id's for HR.
/*$hrID = array("24","329"); 
  if (in_array($_SESSION['ERP_SESS_ID'], $hrID)) */
   else if($dept_id == '11'){
    
	  $af_req_id = $_POST['af_req_id'];
	                             //-------------------checking TL Approval(HR) Exixt or Not
    $ftchtlappr = mysqli_query($con, "SELECT dept_id,tl_appr FROM hr_assetfinance_request WHERE af_req_id='$af_req_id'");
	  
/*----------------Setting line for dept head.
	   $ftchtlapp = mysqli_query($con, "SELECT dept_head,tl_app FROM hr_advanceloan_request WHERE req_id='$req_id'");*/
	  
	  
    $ftchtlappr_result =mysqli_fetch_object($ftchtlappr);
	  
/*--------Setting line for Dept head.
	  if($ftchtlapp_result->tl_app=='0' && $ftchtlapp_result->dept_head=='11')*/
	 
         if($ftchtlappr_result->tl_appr =='0' && $ftchtlappr_result->dept_id=='11')
	          {
		         $afapprovalquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET tl_appr = '1', tl_remark = '$remark' WHERE af_req_id='$af_req_id'");
	          }
	     else
		      {                             //-------------------checking TL Approval(HR) Exist or Not
                 $afapprovalquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET hr_appr = '3' , hr_remark = '$remark' WHERE af_req_id='$af_req_id'");
        
        if($afapprovalquery)
             {
			$af_req_id1= $_POST['af_req_id'];
			$emp_srvc_reg_id1= $_POST['emp_srvc_reg_id'];
			$appr_amount= $_POST['appr_amount'];
			$disc= $_POST['disc'];
			$disc_amount= $_POST['disc_amount'];
			$payble_amount = $_POST['payble_amount'];
			$created_date = $_POST['date'];
    $bank_name = mysqli_real_escape_string($con, $_POST['bank_name']);
    $afcheque_no = mysqli_real_escape_string($con, $_POST['cheque_no']);
   
    $emi= $_POST['emi'];
    $tenure = $_POST['month'];
    $start_month = $_POST['start_month'];
    $end_month=$_POST['end_month'];
			                                //-------------------Insert Bank Cheque Details.
            $afinsertbankdetails = mysqli_query($con, "INSERT INTO hr_assetfinance_cheque_details (af_req_id, emp_srvc_reg_id, appr_amount,disc,disc_amount, payble_amount, created_date, bank_name, cheque_no, start_month, end_month , emi, tenure,status) VALUES ('$af_req_id1','$emp_srvc_reg_id1','$appr_amount','$disc','$disc_amount','$payble_amount','$created_date' ,'$bank_name',  '$afcheque_no','$start_month', '$end_month' , '$emi', '$tenure',  '1')");
            }}}

//------------- Setting Up the user id's for Team Leads.	
/*$tlsID = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); 
  if (in_array($_SESSION['ERP_SESS_ID'], $tlsID))*/ 
else if($hlevel == '1')

	{
$afapprovalquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET tl_appr = '1', tl_remark = '$remark' WHERE af_req_id='$af_req_id'");
	}
   
	
	
if($afapprovalquery){
	//echo 'hi';
/*echo "<script>window.opener.location.href='mngassetfinancerequest.php';window.close();</script>";
    */
    if($_POST['flw_id'] == 'papp')
    {echo "<script> window.opener.location.href='../approvals/pendingapprovals.php';window.close();</script>";
    }
    else{
    echo "<script> window.opener.location.href='mngassetfinancerequest.php';window.close();</script>";
}

        }

else{$msg="Sorry couldn't Added Successfully ";} 
//echo "<script>window.close();</script>";
}
                      //--------------------------Approval Update End




?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Asset Finance: Suryam Group</title>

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

        
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
		<!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
		

<!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({
	
      format:'YYYY-MM',
		minDate: new moment().add(1, 'months'),
    });
  });
</script>
<!-- End of Script for DateTimepickers -->


<!--------------------------Script for emi calculation-------------------------------------------------->	
<script>
            

function monthDiff(d1, d2) {
    var months;
    months = (d2.getFullYear() - d1.getFullYear()) * 12;
    months -= d1.getMonth();
    months += d2.getMonth()+1;
    return months <= 0 ? 0 : months;
}

function cal() {
d1 = new Date($( "#datepicker1" ).val());
	
d2 = new Date($( "#datepicker2").val());
    var months= monthDiff(d1, d2);
    
    var emi= ($( "#payble_amount" ).val())/months;
	if (isNaN(months)) months = 0;
	$("#month").val(months);
	if (isNaN(emi)) emi = 0;
     $("#emi").val(emi.toFixed());
    
   
}
    $(document).ready(function(){
        d1 = new Date($( "#datepicker1" ).val());
	
d2 = new Date($( "#datepicker2").val());
    var months= monthDiff(d1, d2);
    
    var emi= ($( "#payble_amount" ).val())/months;
	if (isNaN(months)) months = 0;
	$("#month").val(months);
	if (isNaN(emi)) emi = 0;
     $("#emi").val(emi.toFixed());
    });
</script>
		<!--------------------------Script for discount calculation-------------------------------------------------->	
<script>
function discal() {
	
d1 =$( "#appr_amount" ).val();
	
d2 =$( "#disc" ).val();
    
    
    var dis= (d2/100);
	
	var disc_amount = d1*dis;
	
	var payble_amount= d1-disc_amount;
	if (isNaN(disc_amount)) { alert("Please Enter Number only");}
   // if (isNaN(disc_amount)) { alert("Please Enter Number only");}
	
	 $("#disc_amount").val(disc_amount.toFixed());
	
     $("#payble_amount").val(payble_amount.toFixed());
    
    
    d1 = new Date($( "#datepicker1" ).val());
	
d2 = new Date($( "#datepicker2").val());
    var months= monthDiff(d1, d2);
    
    var emi= ($( "#payble_amount" ).val())/months;
	if (isNaN(months)) months = 0;
	$("#month").val(months);
	if (isNaN(emi)) emi = 0;
     $("#emi").val(emi.toFixed());
    
    
   
}
</script>
		

    </head>
    <body>

        <div id="wrapper">
<!--------------------- heading------------------------------------------------>
	         <!-- <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

			   <?php //require_once('../header.php'); // include Header Portion ?>
			   <?php //require_once('../menu.php'); // include Menu Portion ?>         
		         <center><h4 style="color:white;">SURYAM GROUP</h4></center>
               </nav>-->
            
		<div id="page-wrapper" style="margin-left: 2px;margin-top:15px;">

            	
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->   
               
                    <form name="form" action="assetfinance_approval.php" method="post" class="forms-sample">
                     <fieldset>
						 <legend><h4><b>Approval Details:</b></h4></legend>
					<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
		<!--Hidden Input for edit request id.-->
		<input type="hidden" name="af_req_id" id="" value="<?php if(isset($_GET['id'])){ $id = $_GET['id'];echo $id;}?>"                                                           class="form-control" autocomplete="off" readonly> 
						 <input type="hidden" name="emp_srvc_reg_id" id="" value="<?php if(isset($_GET['empservc_id'])){ $id2 = $_GET['empservc_id'];echo $id2;}?>"                                                                                             class="form-control" autocomplete="off" readonly> 
						 
								    

        <?php /*$hrID3 = array("24","329"); // Setting Up the user id's for HR.
             if (in_array($_SESSION['ERP_SESS_ID'], $hrID3))*/
                         if($dept_id == '11'){
	               
		                   $id = $_GET['id'];//Getting req_id
				
	                  $ftchtlapp12 = mysqli_query($con, "SELECT x.sa_appr, x.hr_appr FROM hr_assetfinance_request x WHERE x.af_req_id='$id'");
                       $ftchtlapp_result12 =mysqli_fetch_object($ftchtlapp12);
                                if($ftchtlapp_result12->sa_appr =='2' && $ftchtlapp_result12->hr_appr =='0')
	                              {
							?>
						 <h6><b>Payment Details:</b></h6>
						 <?php
						 $id1 = $_GET['id'];//Getting req_id
				
	                  $fetchpaydetails = mysqli_query($con, "SELECT x.*, y.organisation, z.fullname  FROM hr_assetfinance_request x, prj_organisation y, mstr_emp z WHERE x.name_id=z.id AND x.org_id=y.id AND x.af_req_id='$id1'");
                       $fetchpaydetailsrs =mysqli_fetch_object($fetchpaydetails);
									?>
						     <div class="col-lg-12">                                                              
                                 <div class="col-sm-4">
                                       <div class="form-group">
                                         <label for="request_id">Request Id</label>
										   
									
								  
                                          <input type="text" name="af_req_id" id="af_req_id" class="form-control" value="<?php echo $fetchpaydetailsrs->af_req_id ?>" autocomplete="off" placeholder="Request Id" required readonly> 
                                       </div> 
                                 </div>                  
                                   
                                 <div class="col-sm-4">
                                     <div class="form-group">
                                        <label for="org_id">Organisation</label>
                                        
                                        
                                          <input type="text" name="org" id="org" value="<?php echo $fetchpaydetailsrs->organisation ?>" class="form-control" autocomplete="off" placeholder="Organisation" required readonly> 
                                  
                                     </div>
                                  </div>
							      <div class="col-sm-4">
                                       <div class="form-group">
                                         <label for="employee_name">Employee Name</label>
										   
									
								  
                                          <input type="text" name="employee_name" id="employee_name" value="<?php echo $fetchpaydetailsrs->fullname ?>" class="form-control" autocomplete="off" placeholder="Employee Name" required readonly> 
                                       </div> 
                                    </div> 
                                   </div>
						           <div class="col-lg-12">                                                              
                                      <div class="col-sm-4">
                                       <div class="form-group">
                                         <label for="doj">DOJ</label>
										   
									
								  
                                          <input type="text" name="doj" id="doj" value="<?php echo $fetchpaydetailsrs->doj ?>" class="form-control" autocomplete="off" placeholder="DOJ " required readonly> 
                                       </div> 
                                    </div>                  
                                   
                                   <div class="col-sm-4">
                                     <div class="form-group">
                                        <label for="salary">Salary</label>
                                        
                                        
										 <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                          <input type="text" name="salary" id="salary" value="<?php echo $fetchpaydetailsrs->salary ?>"  class="form-control" oninput="cal()" autocomplete="off" placeholder="Salay" required readonly> 
										 </div>
                                  
                                     </div>
                                   </div>
									   <div class="col-sm-4">
                                       <div class="form-group">
                                         <label for="approved_amount">Requested Amount</label>
										   
									
								  
                                          <input type="text" name="afl_amount" id="req_amount" value="<?php echo $fetchpaydetailsrs->afl_amount ?>" class="form-control" autocomplete="off" placeholder="Approved Amount" required  readonly> 
                                       </div> 
                                    </div>  
							      
                                   </div>
						           <div class="col-lg-12"> 
									   <div class="col-sm-4">
                                       <div class="form-group">
                                         <label for="approved_amount">Approved Amount</label>
										   
									
								  
                                          <input type="text" name="appr_amount" id="appr_amount" class="form-control" autocomplete="off" placeholder="Approved Amount" required > 
                                       </div> 
                                    </div>  
                                   <div class="col-sm-2">
                                       <div class="form-group">
                                         <label for="disc">Discount(%)</label>
										   
									
								  
                                          <input type="text" name="disc" id="disc" oninput="discal()" onblur="cal()" class="form-control" autocomplete="off" placeholder="Discount" required > 
                                       </div> 
                                    </div>                  
                                   
                                   <div class="col-sm-3">
                                     <div class="form-group">
                                        <label for="disc_amount">Discount Amount</label>
                                        
                                        
                                          <input type="text" name="disc_amount" id="disc_amount" class="form-control" autocomplete="off" placeholder="Discount Amount" required readonly> 
                                  
                                     </div>
                                  </div>
							     <div class="col-sm-3">
                                       <div class="form-group">
                                         <label for="payble_amount">Payble Amount</label>
										   
									
								  
                                          <input type="text" name="payble_amount" id="payble_amount" class="form-control" autocomplete="off" placeholder="Payble Amount" required readonly> 
                                       </div> 
                                    </div>      
                               </div>
						       <div class="col-lg-12">                                                              
                                   <div class="col-sm-4">
                                       <div class="form-group">
                                         <label for="date">Date</label>
										   
									
								  
                                          <input type="date" name="date" id="date" class="form-control" autocomplete="off" placeholder="Bank Name" required > 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-sm-4">
                                     <div class="form-group">
                                        <label for="purpose">Purpose</label>
                                        
                                        
                                          <input type="text" name="purpose" id="purpose" value="<?php echo $fetchpaydetailsrs->purpose ?>" class="form-control" autocomplete="off" placeholder="Purpose" required readonly> 
                                  
                                     </div>
                                </div>
							    <div class="col-sm-4">
                                       <div class="form-group">
                                         <label for="message">Message</label>
										   
									
								  
										   <textarea name="message" id="message"  class="form-control" autocomplete="off" placeholder="Message" required readonly><?php echo $fetchpaydetailsrs->message ?> </textarea>
                                       </div> 
                                    </div>     
                            </div>
						 
						 
						  <h6><b>Bank Cheque Details:</b></h6>
                            <div class="col-lg-12">                                                              
                                   <div class="col-sm-4">
                                       <div class="form-group">
                                         <label for="bank_name">Bank Name</label>
										   
									
								  
                                          <input type="text" name="bank_name" id="bank_name" class="form-control" autocomplete="off" placeholder="Bank Name" required> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-sm-4">
                                     <div class="form-group">
                                        <label for="org_id">Cheque No</label>
                                        
                                        
                                          <input type="text" name="cheque_no" id="cheque_no" class="form-control" autocomplete="off" placeholder="Cheuqe No" required> 
                                  
                                     </div>
                                </div> 
								      

                            </div>
                         <div class="col-lg-12">      
							 <div class="col-sm-6">
                                       <div class="form-group">
                                         <label for="start_month">Start Month</label>
                                         <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="start_month" id="datepicker1" class="form-control xyz" placeholder="mm-yyyy" autocomplete="off" >
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-sm-6">
                                     <div class="form-group">
                                        <label for="end_month">End Month</label>
										 <div class='input-group date' id='datetimepicker2'>
                      <input type="text" name="end_month" id="datepicker2" onblur="cal()" class="form-control abc" placeholder="mm-yyyy" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                               
                                  
                                     </div>
                                </div>
                                   
                        </div>
                        <div class="col-lg-12">                                                              
                                   
                                 <div class="col-sm-6">
                                       <div class="form-group">
                                         <label for="tenure">Tenure</label>
                                        
                                          <input type="text" name="month" id="month"  class="form-control"  autocomplete="off" placeholder="Tenure" required readonly> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-sm-6">
                                     <div class="form-group">
                                        <label for="emi">EMI</label>
                                        <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                      <input type="text" name="emi" id="emi"  class="form-control"  autocomplete="off" placeholder="EMI" required readonly>
                                          </div>
                                  
                                     </div>
                                 </div>

                        </div>

                 <?php }}?>
                        </fieldset>
                        
                        <fieldset>
                        <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="message">Remark</label><br>

           <textarea name="remark" id="remark"  class="form-control" rows="3" autocomplete="off" required></textarea>
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        
                                          
                                  
                                     </div>
                                </div>

                        </div>
                        </fieldset>

                            <div class="col-lg-12">
                                  <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
                                  <input type="submit" name="afaddapproval" id="addapproval"  value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                                 
                            </div>




                        </form>
                        <p style="padding-top:20px;">&nbsp;</p> 
					
					
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
  
		<script src="../js/startmin.js"></script>
		<script>
jQuery(function($) {
$('.datepicker1').datepicker( {
    changeMonth: true,
    changeYear: true,
    showButtonPanel: true,
    dateFormat: 'MM yy',
    onClose: function(dateText, inst) { 
        var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
        var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
        $(this).datepicker('setDate', new Date(year, month, 1));
    }
});
});</script>
    </body>
</html>
