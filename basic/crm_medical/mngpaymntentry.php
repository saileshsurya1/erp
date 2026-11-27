<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php 

if(isset($_POST['sbmtpymnt'])){
$id = $_POST['pymnt_id'];


	$ftqry = mysqli_query($con, "SELECT * FROM crmmed_payment_entry  WHERE  id=".$id);

	$ftch_pymnt = mysqli_fetch_object($ftqry);


$customer_id  = $ftch_pymnt->customer_id;
$inv_id = $ftch_pymnt->inv_id;
$addrss = $ftch_pymnt->addrss;
$state_id = $ftch_pymnt->state_id;
$dist_id = $ftch_pymnt->dist_id;
$mob_no = $ftch_pymnt->mob_no;
$email =  $ftch_pymnt->email;
$ordr_date = $ftch_pymnt->ordr_date;
$bank_nme = mysqli_real_escape_string($con, $_POST['bank_nme']);
$brnch_nme = mysqli_real_escape_string($con, $_POST['brnch_nme']);
$ifsc_code = mysqli_real_escape_string($con, $_POST['ifsc_code']);
$deposte_date = $_POST['deposte_date'];
$chq_utr_no = mysqli_real_escape_string($con, $_POST['chq_utr_no']);
$amnt_val = mysqli_real_escape_string($con, $_POST['amnt_val']);
$totl_amnt = mysqli_real_escape_string($con,$_POST['remnng_amnt']);
$dffrnc_amnt = mysqli_real_escape_string($con, $_POST['difference']);
$created_on = date('Y-m-d H:i:s');
$p_flag ='1';
 $pymnt_type ='SUB'; 


$insqry = "INSERT INTO `crmmed_payment_entry`(`customer_id`, `inv_id`, `addrss`, `state_id`, `dist_id`, `mob_no`, `email`, `ordr_date`, `bank_nme`, `brnch_nme`, `ifsc_code`, `deposte_date`, `chq_utr_no`, `amnt_val`, `totl_amnt`, `dffrnc_amnt`, `created_on`, `status`,`p_flag`, `pymnt_type`) VALUES ('$customer_id', '$inv_id', '$addrss', '$state_id', '$dist_id', '$mob_no', '$email', '$ordr_date', '$bank_nme', '$brnch_nme', '$ifsc_code', '$deposte_date', '$chq_utr_no', '$amnt_val', '$totl_amnt', '$dffrnc_amnt', '$created_on', '1','$p_flag', '$pymnt_type')";

$sql = mysqli_query($con, $insqry);	

if($sql){

	$insqry = mysqli_query($con, "UPDATE `crmmed_payment_entry` SET `p_flag` ='0' WHERE id=".$id );
}
if($sql){

	$msg = "Payment Added Successfully.";
}
else{

	$msg = "Payment Alredy Added.";
}


}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Payment Entry: Suryam Group</title>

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

        <!-- <script src="../js/bootstrap.min.js"></script> -->


 <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
    

        <link rel="shortcut icon" href="../images/favicon.png" />

        <!--Clock-->

        <script src="../js/clock.js" type="text/javascript"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
</head>
<body>
	<div id="wrapper">
   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>
        <div id="page-wrapper">
        	<div class="row">
        			
                    <div class="col-lg-12">
                        <h4 class="page-header">Manage Payment Entry</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                    <div class="row">
                    	<?php if(isset($msg)) { echo "<i style=color:#D71313;>".$msg."</i>"; } ?>
                    	<div class="col-lg-12">
            		<div class="panel panel-default">
            			<div class="panel-heading">
                                <span><button onClick='javascript:location.href="paymntentry.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD PAYMENT ENTRY</button>
								</span>
								
								<span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='c_name' placeholder='Search Customer Name' autocomplete='off' style="width:160px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
								</span>
							<?php if(isset($_GET['c_name']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="mngpaymntentry.php"' class="btn btn-primary btn-xs">Refresh</button>
								</span>
							<?php } ?>
							</div>
							<!-- panel heading ends-->
							<div class="panel-body">
								 <div class="table-responsive">
								 	<table class="table table-striped">
								 		<thead> 
											<tr> 
												<th>#</th>
												<th>Customer Name</th>
												<th>Order Date</th>
												<th>Deposite Date</th>
												<th>Amount Value/Deposite Amount</th>
												
												<th>Operations</th> 
											</tr> 
										</thead> 
										 <tbody>
										 	
<?php 
// pagination
$query = mysqli_query($con , "SELECT COUNT(*) as num from crmmed_proforma_invoice where status ='1'");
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
    if(isset($_GET['c_name'])) // For Search
                 {
	        
				$c_name = mysqli_real_escape_string($con,$_GET['c_name']); // Prevent SQL-Injection

			   	$result = mysqli_query($con,"SELECT x.*,y.`custmr_name` FROM `crmmed_payment_entry` x , `crmmed_enquiry` y WHERE y.`custmr_name` LIKE '%$c_name%' AND x.`customer_id`= y.`id` AND x.`status`='1'AND y.`status`='1'");
		
                 }
				 else // For Normal
				  {


        		$result = mysqli_query($con,"SELECT x.*,y.`custmr_name` FROM `crmmed_payment_entry` x , `crmmed_enquiry` y WHERE x.`customer_id`= y.`id` AND x.`status`='1' AND y.`status`='1' ORDER BY x.`id` DESC limit $start,$limit ");
				  } 
				  
					$total_results = mysqli_num_rows($result);
		
					if($total_results == 0) // Set For Record Not Found 
						{
							$Error_message="NO RECORDS FOUND.";
						}

						$i=$start;
				    while($fetch=mysqli_fetch_object($result))
					    {

				?>
	                                    <tr> 
												<td><?php echo $i; ?></td> 
												<td><?php echo $fetch->custmr_name; ?></td>
												<td><?php echo $fetch->ordr_date; ?></td> 
												<td><?php echo $fetch->deposte_date ; ?></td>
												<td><?php echo $fetch->amnt_val; ?></td>
										 
												<td nowrap=""> 
													<a href="viewpaymntentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
													<?php

													$difference = $fetch->dffrnc_amnt;
													 if($difference > 0.00 && $fetch->p_flag == '1'){


													?>

													<button id="remning_pymnt<?php echo $fetch->id; ?>" class="btn btn-success btn-xs"><strong>Make Remaining Payment</strong></button>
												<?php } ?>
													
												</td>
												
												
										</tr> 
										<script>

// This Script is Dynamic Hide/Show for "Message Box" Table.

$(document).ready(function(){

	$("#showpymnt<?php echo $fetch->id; ?>").hide();

	

    $("#remning_pymnt<?php echo $fetch->id; ?>").click(function(){

        $("#showpymnt<?php echo $fetch->id; ?>").show();

    });

    $("#close_pymnt<?php echo $fetch->id; ?>").click(function(){

        $("#showpymnt<?php echo $fetch->id; ?>").hide();

    });

});

</script>

                                          <tr> 

										    <td colspan='12'>

												<table class="table table-striped" id="showpymnt<?php echo $fetch->id; ?>" border='5' bordercolor="darkred">

												

												<tr>

												<td colspan='6'>

												<form name="payment" method="post">

												

												

												<input type="hidden" name="pymnt_id" value="<?php echo $fetch->id; ?>"> 
												<div class="col-lg-12">

                                                      <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="bank_nme">Bank Name</label>
                                    <select name="bank_nme" id="bank_nme"  class="form-control" required>

                                       
                                    <option value="">--Select--</option>
                                    <option value="Allahabad Bank">Allahabad Bank</option>
                                    <option value="Andhra Bank">Andhra Bank</option>
                                    <option value="Axis Bank">Axis Bank</option>
                                    <option value="Bandhan Bank">Bandhan Bank</option>
                                    <option value="Bank of Baroda">Bank of Baroda</option>
                                    <option value="Bank of India">Bank of India</option>
                                    <option value="Bank of Maharashtra">Bank of Maharashtra</option>                                    
                                    <option value="Canara Bank">Canara Bank</option>
                                    <option value="Catholic Syrian Bank">Catholic Syrian Bank</option>
                                    <option value="Central Bank of India">Central Bank of India</option>
                                    <option value="City Bank">City Union Bank</option>
                                    <option value="City Union Bank">City Union Bank</option>
                                    <option value="Corporation Bank">Corporation Bank</option>
                                    <option value="DCB Bank">DCB Bank</option>
                                    <option value="Dena Bank">Dena Bank</option>
                                    <option value="Dhanlaxmi Bank">Dhanlaxmi Bank</option>
                                    <option value="Federal Bank">Federal Bank</option>
                                    <option value="HDFC Bank">HDFC Bank</option>
                                    <option value="ICICI Bank">ICICI Bank</option>
                                    <option value="IDBI Bank">IDBI Bank</option>
                                    <option value="IDFC FIRST Bank">IDFC FIRST Bank</option>
                                    <option value="Indian Bank">Indian Bank</option>
                                    <option value="Indian Overseas Bank">Indian Overseas Bank</option>
                                    <option value="IndusInd Bank">IndusInd Bank</option>
                                    <option value="Jammu & Kashmir Bank">Jammu & Kashmir Bank</option>
                                    <option value="Karnataka Bank">Karnataka Bank</option>
                                    <option value="Karur Vysya Bank">Karur Vysya Bank</option>
                                    <option value="Kotak Mahindra Bank">Kotak Mahindra Bank</option>
                                    <option value="Lakshmi Vilas Bank">Lakshmi Vilas Bank</option>
                                    <option value="Nainital Bank">Nainital Bank</option>
                                    <option value="Oriental Bank of Commerce">Oriental Bank of Commerce</option>
                                    <option value="Punjab National Bank">Punjab National Bank</option>
                                    <option value="Punjab & Sind Bank">Punjab & Sind Bank</option>
                                    <option value="RBL Bank">RBL Bank</option>
                                    <option value="South Indian Bank">South Indian Bank</option>
                                    <option value="Standard Chartered">Standard Chartered</option>
                                    <option value="State Bank of India">State Bank of India</option>
                                    <option value="Syndicate Bank">Syndicate Bank</option>
                                    <option value="Tamilnad Mercantile Bank">Tamilnad Mercantile Bank</option>                                    
                                    <option value="Union Bank of India">Union Bank of India</option>
                                    <option value="United Bank of India">United Bank of India</option>
                                    <option value="UCO Bank">UCO Bank</option>
                                    <option value="Vijaya Bank">Vijaya Bank</option>
                                    <option value="YES Bank">YES Bank</option>
                       

                                </select>
                                     
                                    
                                </div>
                            </div>

					 <div class="col-lg-6">
                            <div class="form-group">
                                    <label for="brnch_nme">Branch Name</label>
                                    
                                        <input type="text" name="brnch_nme" id="brnch_nme" placeholder="Branch Name" value="" class="form-control" autocomplete="off">
                                                                      
                                </div>
                            </div>


	</div>
	<div class="col-lg-12">
		<div class="col-lg-4">
                            <div class="form-group">
                                    <label for="ifsc_code">IFSC Code</label>
                                    
                                        <input type="text" name="ifsc_code" id="ifsc_code" placeholder="IFSC Code" value="" class="form-control" autocomplete="off">
                                                                      
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="deposte_date">Deposite Date</label>

                                        <div class='input-group date' id='datetimepicker<?php echo $i; ?>'>
                                    <input type="text" name="deposte_date" id="deposte_date" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" required autocomplete="off">
                                <span class="input-group-addon">
                                       <span class="glyphicon glyphicon-calendar"></span>
                                   </span>
                          </div>
                           
                                </div>
                            </div>
                            <div class="col-lg-4">
                            <div class="form-group">
                                    <label for="chq_utr_no">Cheque/UTR No.</label>
                                    
                                        <input type="text" name="chq_utr_no" id="chq_utr_no" placeholder="Cheque/UTR No." value="" required="" class="form-control" autocomplete="off">
                                                                      
                                </div>
                            </div>

    </div>

										    <div class="col-lg-12">

                                            <div class="col-lg-4">

                                              <div class="form-group">

                                              	<label for="amnt_val">Amount Value</label>

												 <input type="text" name="amnt_val"  id="amnt_val<?php echo $i; ?>" autocomplete="off" value= "" required="" class="form-control"  placeholder="Amount Value">

											</div>

										    </div>

										    <div class="col-lg-4">

											    <div class="form-group">

											        <label for="remnng_amnt">Remaining Amount</label>

											         

											        

											          <input type="text" name="remnng_amnt"  id="remnng_amnt<?php echo $i; ?>" autocomplete="off" readonly value= "<?php echo $fetch->dffrnc_amnt ; ?>"  class="form-control"  placeholder="Amount Remaining">

											          

											    </div>

											</div>

															<div class="col-lg-4">

				                                <div class="form-group">

				                                    <label for="difference">Difference Amount</label>
				                                    <input type="text" name="difference"  id="difference<?php echo $i; ?>" autocomplete="off" value= ""  class="form-control"  placeholder="Difference Amount" readonly>

				                               
				                                </div>

				                            </div>


										</div>


											
 <input type="submit" name="sbmtpymnt" id="sbmtpymnt" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">

												</form>

												

												</td>
 <td><button id="close_pymnt<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></td>
												</tr>

	</table>	



	<script>

  $(document).on("keyup", "#amnt_val<?php echo $i; ?>", function() { //input type added due to multiple field key up......




          var v_amnt = $('#amnt_val<?php echo $i; ?>').val();
          var t_amnt = $('#remnng_amnt<?php echo $i; ?>').val();

          

          if ( v_amnt == ""){


            $("#difference<?php echo $i; ?>").val('');


          }

          else{

            var cal_sum = t_amnt - v_amnt;

         

         
          $("#difference<?php echo $i; ?>").val(cal_sum.toFixed(2));


          }
          


      });

</script>										

</td>

												</tr>

												<script>

   $(function () {

    $('#datetimepicker<?php echo $i; ?>').datetimepicker({

      format:'YYYY-MM-DD',
	  
	  widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
	   
    }
	  

    });

  });

</script> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='6'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['c_name']))
    {
   echo $pagination;
    } 
?>




										 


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
</body>
</html>