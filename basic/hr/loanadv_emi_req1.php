<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<?php 
if (isset($_POST['updateemi'])) {//------check the Submit Event.
//--------Loop Starts here.
	if(!empty($_POST['update'])){//---- Check for checked data.
                for ($i=0; $i < count($_REQUEST['update']) ; $i++) {//------loop for checked data
                        $id=$_REQUEST['update'][$i];
                        $amount=$_REQUEST['amount'][$i];
                        $check=1;      //status for payment pass.    
                         //------Fetching  pay_status for checking pay status.
                         $fetch_emial = mysqli_query($con,"SELECT emi_amount, pay_status, loan_id from `hr_advloan_emi_month_details` WHERE id='$id'");
	                     $fetchemial = mysqli_fetch_object($fetch_emial);
		         
	                      $pay_statusal=$fetchemial->pay_status;
                          $lid = $fetchemial->loan_id;
	                        //---------------Condition for pending paystatus(priviously) or first update.
	                        if($pay_statusal == '0'){//if pay status pending.
		 
		                       //$emi1=$fetchemial->emi_amount;
		                       $update_on = date('Y-m-d H:i:s');
		                          $update1al=mysqli_query($con,"UPDATE `hr_advloan_emi_month_details` SET `pay_status`='$check',`amount_paid`='$amount',`update_on` = '$update_on' WHERE id='$id'");
	                           }
	                           //---------------Condition for second updation of paystatus for previously canceled row.
	                          else{
		 
		                         //$emi1=$fetchemial->emi_amount;
		                        $update_on = date('Y-m-d H:i:s');
		                        $update2al=mysqli_query($con,"UPDATE `hr_advloan_emi_month_details` SET `pay_status`='$check',`amount_paid`='$amount',`update_on` = '$update_on' WHERE id='$id'");
                                    //---------------Condition for after actions of second update.
	                                if($update2al){
		                              
		                                 //---------------Fetching id of last row for delete .
                                         $fetchlrowal=mysqli_query($con,"SELECT id FROM `hr_advloan_emi_month_details` where loan_id= '$lid'AND id IN ( SELECT max(id) FROM `hr_advloan_emi_month_details` group by loan_id );");
		                                  $fetchdata1=mysqli_fetch_object($fetchlrowal);
			                              $idfrdelete=$fetchdata1->id;
			                               //---------------Delete last row .
			                              $deletelrow1al=mysqli_query($con,"DELETE FROM hr_advloan_emi_month_details WHERE id='$idfrdelete'");
		 
                                          }
	                                }

                    
//------------------------------------------------------------------------------------                    
	header("Location:loanadv_emi_req.php");  
                    
//updating active close ends here.........
                    
                }
 //------------------------------------------Loop Ends Here
        
//Updation of unchecked row starts here.        
 
 $uncheck=array();//--------------create array
    $uncheck=$_REQUEST['update'];
	$org_id=$_POST['org_id'];
	//echo $org_id;
	$my_details=$_POST['my_details'];
	//echo $my_details;
	//---------------Fetching ids.
 $query="SELECT x.id FROM `hr_advloan_emi_month_details` x, `hr_advanceloan_request` y WHERE x.loan_id = y.loan_id AND y.org_id= '$org_id' AND x.my_details = '$my_details' AND x.id NOT IN(".implode(',',array_map('intval',$uncheck)).")";
 $result=mysqli_query($con,$query);
 while($ro=mysqli_fetch_array($result)){
  $id1=$ro['id'];
	 
	 $fetch_paystatus = mysqli_query($con,"SELECT  pay_status, loan_id from `hr_advloan_emi_month_details` WHERE id='$id1'");
	    $fetchpaystatus = mysqli_fetch_object($fetch_paystatus);
	 if($fetchpaystatus->pay_status == '0')
	 {
	   $update_on1=date('Y-m-d H:i:s');
	 //echo $id1;
	 //----update emi as passed
       $update2=mysqli_query($con,"UPDATE `hr_advloan_emi_month_details` SET `amount_paid`='0', `pay_status`='2',`update_on` = '$update_on1' WHERE id='$id1'");
  if($update2){
      //----------------Fetching loan id of cancelec data.
	  $fetchloan_id=mysqli_query($con,"SELECT loan_id FROM `hr_advloan_emi_month_details` where  id='$id1'");
	  $fetchloan_id1=mysqli_fetch_object($fetchloan_id);
		  $loan_id=$fetchloan_id1->loan_id;
	  //----------------fetching last id of cancelled months loan id.
   $fetchlrowal=mysqli_query($con,"SELECT * FROM `hr_advloan_emi_month_details` where loan_id= '$loan_id'AND id IN ( SELECT max(id) FROM `hr_advloan_emi_month_details` group by loan_id )");
	  if($fetchldata=mysqli_fetch_object($fetchlrowal)){
	  $req_id=$fetchldata->req_id;
	  $loan_id2=$fetchldata->loan_id;
		  //echo $loan_id2;
	  $my_details1=$fetchldata->my_details;
	  $my_details=date('Y-m', strtotime($my_details1. ' + 1 month')); // adding one more month to the cancellec month
	  $months=date('F', strtotime($my_details));
	  $emi_amount=$fetchldata->emi_amount;
	 
	  $pay_status='0';
	  $created_on=date('Y-m-d H:i:s');
	  $status='1';
		//------------insert new month for the cancelation of emi
		  $addrowal=mysqli_query($con,"INSERT INTO `hr_advloan_emi_month_details` (req_id, loan_id, my_details, months, emi_amount, amount_paid, pay_status, created_on,status) VALUES('$req_id','$loan_id2','$my_details','$months','$emi_amount','0','$pay_status','$created_on','$status')");
		  
  }
  if($addrowal){
   header("Location:loanadv_emi_req.php");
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
        <title>Manage Advance Loan: Suryam Group</title>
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
          });
         });
        </script>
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
                       <h4 class="page-header">Loan Advance EMI Request</h4>
				    </div>
				          <?php if(isset($_GET['org_id']) && ($_GET['my_details'])){
				               $org = $_GET['org_id'];
				               $date = $_GET['my_details'];
                               $emp_type = $_GET['emp_type'];
                               $ofc_id = $_GET['ofc_id'];
                               $dept_id = $_GET['dept_id'];
							   $year = date('Y', strtotime($date)); 
							   $month = date('F', strtotime($date)); 
	                           $fetch_org = mysqli_query($con,"SELECT `organisation` FROM `prj_organisation` WHERE `id`='$org'");
	                           $org_result = mysqli_fetch_object($fetch_org);
                               
                                 }
							?>
				    <div class="col-lg-12">
				        <div class="col-lg-4" >
					        <h5 style="float:left">Organisation:</h5><h4 style="float:left"><?php echo $org_result->organisation; ?></h4></div>
						<div class="col-lg-3" >	
							<h5 style="float:left">Year:</h5><h4 style="float:left"><?php echo $year; ?></h4></div>
						<div class="col-lg-3">		
							<h5 style="float:left">Month:</h5><h4 style="float:left"><?php echo $month; ?></h4></div>
						<?php if($emp_type == 'office'){ ?>
                          <div class="col-lg-2">		
							<h5 style="float:left">Location:</h5><h4 style="float:left">
                              <?php $fetch_loc=mysqli_query($con,"SELECT `lname` FROM `hr_location` WHERE `id`='$ofc_id'");
	                           $loc_result=mysqli_fetch_object($fetch_loc); echo $loc_result->lname; ?></h4></div>
                        <?php }else{ ?>
                          <div class="col-lg-2">		
							<h5 style="float:left">Department:</h5><h4 style="float:left">
                              <?php $fetch_dept=mysqli_query($con,"SELECT `dept_name` FROM `hr_department` WHERE `id`='$dept_id'");
	                           $dept_result=mysqli_fetch_object($fetch_dept); echo $dept_result->dept_name; ?></h4></div>
                        <?php }  ?>
                    </div>

                    <!-- /.col-lg-12 -->

                <div class="row">
                       <?php if(isset($msg_update)) { echo "<i style=color:#33D15B;>".$msg_update."</i>"; } ?>
                       <?php if(isset($echomsg)) { echo "<i style=color:#33D15B;>".$echomsg."</i>"; } ?>
                    	<div class="col-lg-12">
                             <div class="panel panel-default">

            			         <div class="panel-heading">
							       <span><button onClick='javascript:location.href="loanadv_emi_req.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
                                   </span>
                                 </div>
                                 <!-- panel heading ends-->
                                 <div class="panel-body">

								   <div class="table-responsive" style="margin-top:20px;margin-right:5px;margin-left:5px;">
									
                                      <form name="frmpage"  method="post" action="">
								 	    <table class="table table-striped" id="table">

								 		  <thead> 

											<tr> 
												<th> <input type="checkbox" id="select-all"> &nbsp;All</th>
												<th>#</th>
                                                
                                                <th>Req ID</th>

												<th>Loan ID</th>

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
              function monthExist($con,$my_details)
              {
                  $mnth = $my_details;
                  $spexist =  mysqli_query($con,"SELECT COUNT(*) AS num FROM hr_employee_salary_processing WHERE month='$mnth'");
                  $spexistrs =  mysqli_fetch_object($spexist);
                  $num = $spexistrs->num;
                  return $num;
              }
	          if(isset($_GET['emp_type']) && $_GET['emp_type'] != '')
              {
                 $x=$_GET['emp_type'];
                $qpart = "l.loc_type='".$x."'";
              }
              else{
                $qpart ="1=1";
              }
            
          
       
	        $updateexist= mysqli_query($con,"SELECT x.*, l.lname, k.fullname FROM `hr_advloan_emi_month_details` x, `hr_advanceloan_request` y, `hr_employee_service_register` z, `mstr_emp` k, `hr_location` l WHERE x.req_id=y.req_id AND y.emp_srvc_reg_id=z.id AND y.fullname_id=k.id AND y.location_id=l.id AND  x.my_details='$my_details' AND y.org_id='$org_id' AND x.pay_status IN('0','2') AND ($qpart)");
	     
            //echo "SELECT x.update_on FROM `hr_advloan_emi_month_details` x, `hr_advanceloan_request` y WHERE x.req_id=y.req_id AND  x.my_details='$my_details' AND y.org_id='$org_id'AND x.update_on!='0000-00-00 00:00:00'";
            
            $updateexistrw=mysqli_num_rows($updateexist);
    
					$total_results = mysqli_num_rows($updateexist);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message="NO RECORDS FOUND.";

						}

						$i=1;

				    while($fetch=mysqli_fetch_object($updateexist))

					    {
                        //echo $fetch->loan_id;
                        
                    //Here we calculate emi for month   after disburse and balance calculation 
                                                    // Fetching sum of total debit amount which is disburse amount.
                                                     $disbursamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as disburseamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
                                                      
                                                     $disbursamtrw = mysqli_num_rows($disbursamt);
                                                     $disbursamtrs = mysqli_fetch_object($disbursamt);
                                                      $disbursamount = $disbursamtrs->disburseamount;
                        
                                                    // Fetching sum of total credit amount.
                                                     $creditamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as creditamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
                                                     $creditamtrw = mysqli_num_rows($creditamt);
                                                     $creditamtrs = mysqli_fetch_object($creditamt);
                                                      $creditamount = $creditamtrs->creditamount;
                           
                                                    // Fetching sum of total paid amount from monthly EMI payment.
                                                     $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_advloan_emi_month_details` WHERE `loan_id`='$fetch->loan_id' AND `pay_status`='3'");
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
                                            
                                                <td><?php echo $fetch->req_id;  ?></td>

												<td><?php echo $fetch->loan_id; //echo $disbursamount;  ?></td>

												<td><?php echo $fetch->fullname; //echo $creditamount; ?></td> 

												<td> <?php echo $fetch->lname; //echo $emipaidamount; ?></td>

												<td>&#8377; <?php echo $amount; ?>
                                            
                                            
                                                       <input type="hidden" name="amount[]" value="<?php echo $amount; ?>">
                                            
                                            
                                            
                                            </td>

												<td><?php if($fetch->status == '1'){echo 'Active';}else{echo 'Clossed';} ?> </td>

											
										</tr> 

<?php } //closing of inner if.
                        $i++; 
                    }// Closing of while.
                    }//Closing of Outer If  ?>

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
        <script src="../js/metisMenu.min.js"></script> <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script><!-- Custom Theme JavaScript -->
	  <!-- DataTables JavaScript -->
        <script src="../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>
</body>

</html>