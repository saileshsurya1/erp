<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>


<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: assetfinance_emi_req1.php
            # About Page: This page is used for submit raised request for asset finance emi details .
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 

            # Modification By: Sradha Suman Behera
            # Modification Date:2022-02-11 

            # Linked Page(s): assetfinance_emi_req.php
            # Database Tables: hr_assetfinance_request,hr_assetfinance_cheque_details,hr_assetfinance_emi_month_details
        -->

<?php/*
if(isset($_POST['updateemi']))
{
	$rowCount = count($_POST['update']);
	for($i=0;$i<$rowCount;$i++){
		$update_date = date('Y-m-d H:i:s');
		$id=$_POST['update'][$i];
		
		$update= mysqli_query($con,"UPDATE `hr_advloan_emi_month_details` SET `pay_status`='2',`amount_paid`='0' WHERE id='$id'");
		echo mysqli_error($con);
	
	}
	
	}
	*/
	?>
<?php
if (isset($_POST['updateemi'])) {//------check the function.
//--------Loop Starts here.
	if(!empty($_POST['update'])){
 for ($i=0; $i < count($_REQUEST['update']) ; $i++) {//------loop for checked data
  $id=$_REQUEST['update'][$i];
  $amount=$_REQUEST['amount'][$i];
   $check=1;          
   //------Fetching EMI for store amount_paid and pay_status for checking pay status.
       $fetch_emi = mysqli_query($con,"SELECT emi_amount, pay_status,astfinl_id,af_req_id from `hr_assetfinance_emi_month_details` WHERE id='$id'");
	    $fetchemi = mysqli_fetch_object($fetch_emi);
		         
	 $pay_status1 = $fetchemi->pay_status;
     $aflid = $fetchemi->astfinl_id;
     $afreq_id = $fetchemi->af_req_id;
	 //---------------Condition for pending paystatus(priviously) or first update.
	 if($pay_status1 == '0'){
		 
		 //$emi1=$fetchemi->emi_amount;
		 $update_on = date('Y-m-d H:i:s');
		 $update1=mysqli_query($con,"UPDATE `hr_assetfinance_emi_month_details` SET `pay_status`='$check',`amount_paid`='$amount',`update_on` = '$update_on' WHERE id='$id'");
	 }
	 //---------------Condition for second updation of paystatus.
	 else{
		 
		 //$emi1=$fetchemi->emi_amount;
		 $update_on = date('Y-m-d H:i:s');
		 $update2=mysqli_query($con,"UPDATE `hr_assetfinance_emi_month_details` SET `pay_status`='$check',`amount_paid`='$amount',`update_on` = '$update_on' WHERE id='$id'");
  //---------------Condition for after actions of second update.
	 if($update2){
		 $loan_id1=$fetchemi->astfinl_id;
		 //---------------Fetching id of last row for delete .
   $fetchlrow=mysqli_query($con,"SELECT id FROM `hr_assetfinance_emi_month_details` where astfinl_id= '$loan_id1'AND id IN ( SELECT max(id) FROM `hr_assetfinance_emi_month_details` group by astfinl_id );");
		 $fetchdata1=mysqli_fetch_object($fetchlrow);
			 $idfrdelete=$fetchdata1->id;
			 //---------------Delete last row .
			 $deletelrow1=mysqli_query($con,"DELETE FROM hr_assetfinance_emi_month_details WHERE id='$idfrdelete'");
		 
   }
      
	 }
     
     
   
     
     //OLD CONDITION FOR STATUS updating active close status here.........
     /*$ftchdtls = mysqli_query($con,"SELECT x.payble_amount, SUM(y.amount_paid) AS paid_amount FROM hr_assetfinance_cheque_details x, hr_assetfinance_emi_month_details y WHERE x.af_req_id=y.af_req_id AND y.astfinl_id = '$aflid'");
         $ftchdtlsrs = mysqli_fetch_object($ftchdtls);
         $total_amt = $ftchdtlsrs->payble_amount;
         $pamount = $ftchdtlsrs->paid_amount;
         if($total_amt == $pamount)
         {
             	                       //--------Update pay status as closed.
              $updates=mysqli_query($con,"UPDATE `hr_assetfinance_request` SET `status`='0' WHERE astfinl_id = '$aflid'");
              header("Location:assetfinance_emi_req.php");    
         }
         else{
                     //--------Update pay status as active.
              $updates=mysqli_query($con,"UPDATE `hr_assetfinance_request` SET `status`='1' WHERE astfinl_id = '$aflid'");
             header("Location:assetfinance_emi_req.php");    
         }*/
	header("Location:assetfinance_emi_req.php");    
 }
 //------------------------------------------Loop Ends Here
 
 $uncheck=array();//--------------create array
 $uncheck=$_REQUEST['update'];
	$org_id=$_POST['org_id'];
	//echo $org_id;
	$my_details=$_POST['my_details'];
	//echo $my_details;
	//---------------Fetching ids.
 $query="SELECT x.id FROM `hr_assetfinance_emi_month_details` x, `hr_assetfinance_request` y WHERE x.astfinl_id = y.astfinl_id AND y.org_id= '$org_id' AND x.my_details = '$my_details' AND x.id NOT IN(".implode(',',array_map('intval',$uncheck)).")";
 $result=mysqli_query($con,$query);
 while($ro=mysqli_fetch_array($result)){
  $id1=$ro['id'];
	 
	 $fetch_paystatus = mysqli_query($con,"SELECT  pay_status,astfinl_id from `hr_assetfinance_emi_month_details` WHERE id='$id1'");
	    $fetchpaystatus = mysqli_fetch_object($fetch_paystatus);
	 if($fetchpaystatus->pay_status == '0')
	 {
	   $update_on1=date('Y-m-d H:i:s');
	 //echo $id1;
	 //----update emi as passed
  $update2=mysqli_query($con,"UPDATE `hr_assetfinance_emi_month_details` SET `amount_paid`='0', `pay_status`='2',`update_on` = '$update_on1' WHERE id='$id1'");
  if($update2){
  //----------------Fetching loan id of cancelec data.
	  $fetchloan_id=mysqli_query($con,"SELECT astfinl_id FROM `hr_assetfinance_emi_month_details` where  id='$id1'");
	  $fetchloan_id1=mysqli_fetch_object($fetchloan_id);
		  $loan_id=$fetchloan_id1->astfinl_id;
	  //----------------fetching last id of cancelled months loan id.
   $fetchrow=mysqli_query($con,"SELECT * FROM `hr_assetfinance_emi_month_details` where astfinl_id= '$loan_id'AND id IN ( SELECT max(id) FROM `hr_assetfinance_emi_month_details` group by astfinl_id );");
	  if($fetchdata=mysqli_fetch_object($fetchrow)){
	  $req_id=$fetchdata->af_req_id;
	  $loan_id2=$fetchdata->astfinl_id;
		  //echo $loan_id2;
	  $my_details1=$fetchdata->my_details;
	  $my_details=date('Y-m', strtotime($my_details1. ' + 1 month')); // adding one more month to the cancellec month
	  $months=date('F', strtotime($my_details));
	  $emi_amount=$fetchdata->emi_amount;
	 
	  $pay_status='0';
	  $created_on=date('Y-m-d H:i:s');
	  $status='1';
		//------------insert new month for the cancelation of emi
		  $addrow=mysqli_query($con,"INSERT INTO `hr_assetfinance_emi_month_details` (af_req_id, astfinl_id, my_details, months, emi_amount, amount_paid, pay_status, created_on,status) VALUES('$req_id','$loan_id2','$my_details','$months','$emi_amount','0','$pay_status','$created_on','$status')");
		  
  }
  if($addrow){
   header("Location:assetfinance_emi_req.php");
   }
  }
 }
	 /*else{
		 $id2=$ro['id'];
		 $update_on1=date('Y-m-d H:i:s');
	 //echo $id1;
	 //----update emi as passed
  $update3=mysqli_query($con,"UPDATE `hr_assetfinance_emi_month_details` SET `amount_paid`='0', `pay_status`='2',`update_on` = '$update_on1' WHERE id='$id2'");
		 
		if($update3){
   header("Location:assetfinance_emi_req.php");
   } 
	 }*/
 }
}
else{
	$echomsg='Please select atleast one';
}


}
?>

<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

      
        <title>Manage Asset Finance: Suryam Group</title>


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
	<!-- Data tables start-->
		<!-- jQuery Data Table CDN -->
<link href="../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="../css/dataTables/dataTables.responsive.css" rel="stylesheet">


		<!--  Data tables end// -->

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>
	
		<script>$(document).ready(function() {
    $('#select-all').click(function() {
        var checked = this.checked;
        $('input[type="checkbox"]').each(function() {
        this.checked = checked;
    });
    })
});</script>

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

                        <h4 class="page-header">Asset Finance EMI Request</h4>
				</div>
				
				
                       <?php if(isset($_GET['org_id']) && ($_GET['my_details'])){
																$org=$_GET['org_id'];
								                                 $date=$_GET['my_details'];
							$year=date('Y', strtotime($date)); 
							$month=date('F', strtotime($date)); 
	   $fetch_org=mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='$org'");
	        $org_result=mysqli_fetch_object($fetch_org);
	                                                  
							?>
				 <div class="col-lg-12">
				<div class="col-lg-4" >
					<h5 style="float:left">Organisation:</h5><h4 style="float:left"><?php echo $org_result->organisation;?></h4></div>
						<div class="col-lg-3" >	
							<h5 style="float:left">Year:</h5><h4 style="float:left"><?php echo $year;?></h4></div>
						<div class="col-lg-3">		
							<h5 style="float:left">Month:</h5><h4 style="float:left"><?php echo $month;}?></h4></div>
						
                    </div>

                    <!-- /.col-lg-12 -->

                    <div class="row">
<?php if(isset($msg_update)) { echo "<i style=color:#33D15B;>".$msg_update."</i>"; } ?>
<?php if(isset($echomsg)) { echo "<i style=color:#33D15B;>".$echomsg."</i>"; } ?>
                    	<div class="col-lg-12">

            		<div class="panel panel-default">

            			<div class="panel-heading">
							
                                <span><button onClick='javascript:location.href="assetfinance_emi_req.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>

								</span>

								

								<!--<span style="float:right;">

								<form name='search' method='get'>

									<input type='text' name='p_name' placeholder='Search Name' autocomplete='off' style="width:100px;" required>

									<input type='submit' value='Search' class="btn btn-success btn-xs">

								</form>

								</span>

							<?php //if(isset($_GET['p_name']))	{ // Show Only if Search Action Performed ?>

								<span style="float:right; padding-right:10px;">

								<button onClick='javascript:location.href="mngapplyloan.php"' class="btn btn-primary btn-xs">Refresh</button>

								</span>-->

							<?php// } ?>

							</div>

							<!-- panel heading ends-->

							<div class="panel-body">

								 <div class="table-responsive" style="margin-top:20px;margin-right:5px;margin-left:5px;">
									
                                   <form name="frmpage" method="post" action="">
								 	<table class="table table-striped" id="table">

								 		<thead> 

											<tr> 
												<th> <input type="checkbox" id="select-all"> &nbsp;All</th>
												<th>#</th>
                                                <th>Req ID</th>

												<th>ASTFIN ID</th>

												<th>Employee</th>

												<th>Location</th>

												<th>Amount</th>

												<th>Status</th>

												
											</tr> 

										</thead> 

										 <tbody>

										 	

<?php 

/* pagination

$emplyID = array("1", "2", "24", "219","6");

if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){

$query = mysqli_query($con , "SELECT COUNT(*) as num from hr_loan_application where status ='1'");

}

else{

	$id= $_SESSION['ERP_SESS_ID'];

$query = mysqli_query($con , "SELECT COUNT(*) as num from hr_loan_application where status ='1' AND name_id=".$id);



}

$pages = mysqli_fetch_array($query);

$pages = $pages['num'];





$limit = 10;



 if (isset($_GET['page']))

  {

  	$page = $_GET['page'];

  } else {

  	$page = 0;

  }

  if($page) 

        $start = ($page - 1) * $limit;

    else

        $start = 0;

    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

    $prev = $page - 1;                          // Previous page is page - 1

	

	$first_number = $prev+1;                    // Mid Portion 

	$showing_limit = $first_number+2;           // Pagination

	

    $next = $showing_limit + 1;            		// Next page is page + 1

	

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

    $last_number = $lastpage-2;



    $pagination = "";



    if($lastpage > 1)

    {   

        $pagination .= "<div class=\"pagination\">";

       

		// Previous button

        if ($page > 1) 

		 {

			$pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link

			$pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";

		 }

        else

		 {

            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 

            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 



		 }

		 if ($page > $last_number)

		     {

				  for($i = $last_number; $i <= $last_number+2; $i++)

             

        	    {

                  $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

			    }

             }

		

		else

		  {

		         for($i = $first_number; $i <= $showing_limit; $i++)

             

        	    {

                 $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

			    }

		  }

		

        // Next button

        if ($page < $last_number)

		     {

            $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";

		    $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";

		     }

        else

		   {

            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";

		    $pagination.= "<span class=\"disabled\">Last »|</span>";

		   }

		

      

	   $pagination.= "</div>\n";       

    }
*/
   if(isset($_GET['getemi'])) // For Search

                 {

	        

				$org_id = $_GET['org_id'];
	            $my_details = $_GET['my_details'];
                 //echo $my_details;
       
       
       
               function monthExist($con,$my_details)
                  {
                    //$mnth = $my_details;
                    $spexist =  mysqli_query($con,"SELECT COUNT(*) AS num FROM hr_employee_salary_processing WHERE month='$my_details'");
                    $spexistrs =  mysqli_fetch_object($spexist);
                         return $spexistrs->num;
                  }
	   
       
       
	   $updateexist= mysqli_query($con,"SELECT x.update_on FROM `hr_assetfinance_emi_month_details` x, `hr_assetfinance_request` y WHERE x.af_req_id=y.af_req_id AND  x.my_details='$my_details' AND y.org_id='$org_id' AND x.update_on != '0000-00-00 00:00:00'" );
       //echo "SELECT x.update_on FROM `hr_assetfinance_emi_month_details` x, `hr_assetfinance_request` y WHERE x.af_req_id=y.af_req_id AND  x.my_details='$my_details' AND y.org_id='$org_id' AND x.update_on != '0000-00-00 00:00:00'";
	   $updateexist_rs=mysqli_fetch_object($updateexist);
       $updateexistrw=mysqli_num_rows($updateexist);
      // echo $updateexistrw;
	   if( $updateexistrw>0)
	   {
           //echo 'hi';
		   if($updateexist_rs->update_on !='0000-00-00 00:00:00')
	               {
                         if(monthExist($con,$my_details)>0)
                         {
		                      $result = mysqli_query($con,"SELECT x.id,x.af_req_id,x.astfinl_id, y.fullname, k.lname, x.emi_amount, x.status FROM `hr_assetfinance_emi_month_details` x, `mstr_emp` y, `hr_location` k, `hr_employee_salary_processing` a, `hr_assetfinance_request` z LEFT JOIN `hr_employee_salary_report` b ON z.name_id= b.emp_id  WHERE x.af_req_id=z.af_req_id AND z.name_id= y.id AND z.loc_id= k.id AND x.my_details='$my_details' AND z.org_id='$org_id' AND x.pay_status= '2' AND x.my_details=a.month AND a.id=b.unique_id AND (a.stats='0' OR a.status is null)  ORDER BY id DESC" );
                         }
                         else{
                              
                              $result = mysqli_query($con,"SELECT x.id,x.af_req_id,x.astfinl_id, y.fullname, k.lname, x.emi_amount, x.status FROM `hr_assetfinance_emi_month_details` x, `mstr_emp` y, `hr_assetfinance_request` z, `hr_location` k WHERE x.af_req_id=z.af_req_id AND z.name_id= y.id AND z.loc_id= k.id AND x.my_details='$my_details' AND z.org_id='$org_id' AND x.pay_status= '2' ORDER BY id DESC" );
                             
                         }
		   
                    }
	   }
	   else{
           //echo "hi";
		            if(monthExist($con,$my_details)>0)
                         {
                        //echo "hi";
		                       
		                      $result = mysqli_query($con,"SELECT x.id,x.af_req_id,x.astfinl_id, y.fullname, k.lname, x.emi_amount, x.status FROM `hr_assetfinance_emi_month_details` x, `mstr_emp` y, `hr_location` k, `hr_employee_salary_processing` a, `hr_assetfinance_request` z LEFT JOIN `hr_employee_salary_report` b ON z.name_id= b.emp_id  WHERE x.af_req_id=z.af_req_id AND z.name_id= y.id AND z.loc_id= k.id AND x.my_details='$my_details' AND z.org_id='$org_id' AND x.pay_status= '0' AND x.my_details=a.month AND a.id=b.unique_id AND (a.status='0' OR a.status is null)  ORDER BY id DESC" );
                       //echo "SELECT x.id,x.af_req_id,x.astfinl_id, y.fullname, k.lname, x.emi_amount, x.status FROM `hr_assetfinance_emi_month_details` x, `mstr_emp` y, `hr_location` k, `hr_employee_salary_processing` a, `hr_assetfinance_request` z LEFT JOIN `hr_employee_salary_report` b ON z.name_id= b.emp_id  WHERE x.af_req_id=z.af_req_id AND z.name_id= y.id AND z.loc_id= k.id AND x.my_details='$my_details' AND z.org_id='$org_id' AND x.pay_status= '0' AND x.my_details=a.month AND a.id=b.unique_id AND (a.stats='0' OR a.status is null)  ORDER BY id DESC";
                         }
                         else{
                             echo 'no';
                              
                               $result = mysqli_query($con,"SELECT x.id,x.af_req_id,x.astfinl_id, y.fullname, k.lname, x.emi_amount, x.status FROM `hr_assetfinance_emi_month_details` x, `mstr_emp` y, `hr_assetfinance_request` z, `hr_location` k WHERE x.af_req_id=z.af_req_id AND z.name_id= y.id AND z.loc_id= k.id AND x.my_details='$my_details' AND z.org_id='$org_id' AND x.pay_status= '0' ORDER BY id DESC" );
                            // echo "SELECT x.id,x.af_req_id,x.astfinl_id, y.fullname, k.lname, x.emi_amount, x.status FROM `hr_assetfinance_emi_month_details` x, `mstr_emp` y, `hr_assetfinance_request` z, `hr_location` k WHERE x.af_req_id=z.af_req_id AND z.name_id= y.id AND z.loc_id= k.id AND x.my_details='$my_details' AND z.org_id='$org_id' AND x.pay_status= '0' ORDER BY id DESC";
                             
                         }

		    
        	
	   }

					$total_results = mysqli_num_rows($result);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message="NO RECORDS FOUND.";

						}



						$i=1;

				    while($fetch=mysqli_fetch_object($result))

					    {
                         //Here we calculate emi for month   after disburse and balance calculation 
                                                    // Fetching sum of total debit amount which is disburse amount.
                                                     $disbursamt = mysqli_query($con,"SELECT SUM(x.`afl_amount`) as disburseamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`astfinl_id`='$fetch->astfinl_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
                                                    // echo "SELECT SUM(x.`afl_amount`) as disburseamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`astfinl_id`='$fetch->astfinl_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'";
                       
                                                     $disbursamtrw = mysqli_num_rows($disbursamt);
                                                     //echo $disbursamtrw;
                                                     $disbursamtrs = mysqli_fetch_object($disbursamt);
                                                     $disbursamount = $disbursamtrs->disburseamount;
                        
                                                    // Fetching sum of total credit amount.
                                                     $creditamt = mysqli_query($con,"SELECT SUM(x.`afl_amount`) as creditamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`astfinl_id`='$fetch->astfinl_id' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
                                                     $creditamtrw = mysqli_num_rows($creditamt);
                                                     $creditamtrs = mysqli_fetch_object($creditamt);
                                                     $creditamount = $creditamtrs->creditamount;
                           
                                                    // Fetching sum of total paid amount from monthly EMI payment.
                                                     $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_assetfinance_emi_month_details` WHERE `astfinl_id`='$fetch->astfinl_id' AND `pay_status`='3'");
                                                     $emipaidamtrw = mysqli_num_rows($emipaidamt);
                                                     $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                                                     $emipaidamount = $emipaidamtrs->emipaidamount;
                                                    
                                                    // Fetching Approved amount .
                                                     /*$appramt = mysqli_query($con,"SELECT `approved_amount` FROM `hr_advanceloan_cheque_details` WHERE `req_id`='$fetch->req_id'");
                                                     $appramtrw = mysqli_num_rows($appramt);
                                                     $appramtrs = mysqli_fetch_object($appramt);
                                                     */
                                                     
                                                     $paidmount = $creditamount+$emipaidamount;
                                                     $pendingamt = $disbursamount-$paidmount;
                                                      if($disbursamtrw>0 && $disbursamount != $paidmount)
                                                      {
                                                         if($pendingamt>=$fetch->emi_amount)
                                                         {
                                                             $amount = $fetch->emi_amount;
                                                         }else{
                                                             $amount = $pendingamt;
                                                         }
                                                          
                                                      }
                                                       else{
                                                           $amount = 0;
                                                       }
                                                
                        
                                                         //echo $amount;  

				                       if (!empty($disbursamount))
                                             {
                                            ?>
                                             

	                                    <tr> 
											<td><input type="hidden" name="my_details" class="form-check-input" value="<?php echo $_GET['my_details'];?>">
											<input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org_id'];?>">
											<input type="checkbox" name="update[]" class="form-check-input" value="<?php echo $fetch->id; ?>" <?php if($disbursamtrw<=0){ echo 'disabled';}?>>
											
											</td>
												<td><?php echo $i; ?></td> 
                                            <td><?php echo $fetch->af_req_id;  ?></td>

												<td><?php echo $fetch->astfinl_id;  ?></td>

												<td><?php echo $fetch->fullname;  ?></td> 

												<td> <?php echo $fetch->lname;  ?></td>

												<td>&#8377; <?php echo $amount; ?>
                                            
                                            
                                                       <input type="hidden" name="amount[]" value="<?php echo $amount; ?>">
                                            
                                            
                                            
                                            </td>

												<td><?php if($fetch->status == '1'){echo 'Active';}else{echo 'Clossed';} ?> </td>

												

										</tr> 

<?php }
 $i++; }} ?>

<?php /* Error Message For Record Not Found.

  if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";

    }
*/
?>

                                        </tbody>

                                    </table>

<?php 

/*Displaying Pagination. 

 if(!isset($_GET['p_name']))

    {

   echo $pagination;

    } 
*/
?>
								<span><input type="submit" name="updateemi" value="Submit" class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-bottom:15px;" >

	</span>	</form> 
							 </div>

								<!-- /.table-responsive -->

								

							</div>

							<!-- panel body ends-->

                     </div>



                </div>


                    </div>

            </div>

     </div>

        <!-- /#page-wrapper -->



<?php require_once('../footer.php'); ?>



   </div>

<!-- /#wrapper -->

 <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>
 <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>


        <!-- Custom Theme JavaScript -->

        
	<!-- DataTables JavaScript -->
        <script src="../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>
	
<!-- All Request Tables - call -->
        <script>
            $(document).ready(function() {
				
                $('#table').DataTable();
				
            })
        </script>

</body>

</html>