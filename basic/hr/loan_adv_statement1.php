<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

		
<script>
 /* if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }*/
</script>		
 
<!-- // Ajax Search -->
 
<script>
$(document).ready(function(){
	
$('#submitdt').click(function(e)
	{
	e.preventDefault();

	//alert('zak');
	
	var submitdt = $('#submitdt').val(),
		colname = $('#select1').val(),
       fname = $('#fname').val(),
	   frmdate = $('#frmdate').val(),
	   todate = $('#todate').val(),
        org = <?php echo $_POST['organisation']; ?>,
        status = <?php echo $_POST['status']; ?>,
       
       
       datas = 'submitdt=' + submitdt + '&colname=' + colname + '&fname=' + fname + '&frmdate=' + frmdate + '&todate=' + todate + '&orgnation=' + org + '&statusp=' + status;

    $.ajax({
      type: 'post',
      url: 'loan_adv_statement1.php',
      data: datas,
      success:function(results){
              $('#loan_adv_statement').html(results);
			  }
    });
	
	});

});
</script>

<!-- //Ajax Search -->

<script type="text/javascript">
function showDiv(){
	//alert("Hi");
	var org = document.getElementById("org_type").value;
	var status = document.getElementById("status").value;
           	
			$.ajax({
            url:"loan_adv_statement1.php",
            type:'post',
                data:{organisation:org,status:status},
            success:function(data) {
              $('#loan_adv_statement').html(data);
            }
			});
		
}
</script>

<script>
/*Ajax Pagination*/
$(document).ready(function(){
	
$('.testh').click(function(pg)
	{
	pg.preventDefault();
	var get_value = $(this).attr('href').split('=');
	var gtv = get_value[1]; 
	datas = 'page=' + gtv;
	//alert(datas);
	
	$.ajax({
      type: 'get',
      url: 'loan_adv_statement1.php',
      data: datas,
      success:function(results1){
		  //alert(results1);
              $('#loan_adv_statement').html(results1);
			  
			  }
			  
    });
	
	return false;
	});

});
</script>





            <div class ="row">

            	<div class="col-lg-12">

            		<div class="panel panel-default">

            			<div class="panel-heading" style="height: 70px;">

				<div class="col-lg-12">
						<div class="col-lg-3">
						<!--<button onClick='javascript:location.href="caltracking.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD CV Shortlisting</button>-->

								
						</div>		
						
					<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
						
						<div class="col-lg-12">
							<form name='search' method='get'> 
						<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
						
							
									<select name='colname' class="form-control" id="select1">
									    <option value="">--Select--</option>

										<option value="loan_id">Loan Id</option>

										<option value="loan_date">Loan Date</option>

										<option value="fullname">Name of Employee</option>

										<option value="approved_amount">Advance Taken</option>
									</select>
						 </div>		
						 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" id="cvfname" style="display:none;">
									<input type='text' name='fname' id="fname"  class="form-control" placeholder='Search' autocomplete='off'>
									
								
						 </div>
									
									
								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
								<div class='input-group date' id='datepicker1'>																	
												<input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date">
												<span class="input-group-addon">
												  <span class="glyphicon glyphicon-calendar"></span>
												</span>
								</div>
								</div>
								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
								<div class='input-group date' id='datepicker2' >																	
												<input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" >
												<span class="input-group-addon">
												  <span class="glyphicon glyphicon-calendar"></span>
												</span>
								</div>
								</div>
								
								<div>
									<input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs">
								</div>
								
								
							</form>  
						<?php if(isset($_POST['colname']) || isset($_POST['fname']) || isset($_POST['frmdate']) || isset($_POST['todate']))	{ ?>

								<span>
								
								<button class="btn btn-primary btn-xs" onClick="showDiv();" id = "refresher">Refresh</button>

								</span>

							<?php } ?>
						</div>
								
								
								
						
					</div>
				</div>

			</div>

							<!-- panel heading ends-->

							<div class="panel-body">

								 <div class="table-responsive">

								 	<table class="table table-striped">

								 		<thead> 

											<tr> 

												<th>#</th>
                                                
                                                <th>Req ID</th>
												
												<th>Loan ID</th>
												
												<th>Loan Date</th>
												
												<th>Name of Employee</th>
                                                
                                                <th>Approved Amount</th>
												
												<th>Adv Taken</th>
												
												<th>Adv Collected</th>
												
												<th>Adv Due</th>

												<th>Operations</th> 
											
											</tr> 

										</thead> 

										<tbody>

										 	

<?php 
if(isset($_POST['organisation']))
{
$org = $_POST['organisation'];
$status = $_POST['status'];                                            
}
if(isset($_POST['orgnation']))
{
    $org = $_POST['orgnation'];
    $status = $_POST['statusp'];      
}
      
// pagination
$query = mysqli_query($con , "SELECT COUNT(*) as `num` FROM  `hr_advanceloan_request` x, `mstr_emp` y, `hr_advanceloan_cheque_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = y.`id`AND x.org_id = '$org' AND x.status='$status' AND x.`loan_id` != ''");

$pages = mysqli_fetch_array($query);

$pages = $pages['num'];

$limit = 30;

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

			$pagination.= "<a href=\"?page=1\" class=\"testh\" id=\"testh\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link

			$pagination.= "<a href=\"?page=$prev\" class=\"testh\" id=\"testh\">« Previous</a> &nbsp;&nbsp;&nbsp;";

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

                  $pagination .= '<a href="?page='.$i.'" class="testh" id="testh">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

			    }

             }

		

		else

		  {

		         for($i = $first_number; $i <= $showing_limit; $i++)

             

        	    {

                 $pagination .= '<a href="?page='.$i.'" class="testh" id="testh">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

			    }

		  }

		

        // Next button

        if ($page < $last_number)

		     {

            $pagination.= "<a href=\"?page=$next\" class=\"testh\" id=\"testh\">Next »</a> &nbsp;&nbsp;&nbsp;";

		    $pagination.= "<a href=\"?page=$lastpage\" class=\"testh\" id=\"testh\">Last »|</a>";

		     }

        else

		   {

            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";

		    $pagination.= "<span class=\"disabled\">Last »|</span>";

		   }

		

      

	   $pagination.= "</div>\n";       

    }

    if(isset($_POST['submitdt'])) // For Search
                {
			        if(isset($_POST['colname'])) { $select = mysqli_real_escape_string($con,$_POST['colname']); } // Prevent SQL-Injection
					if(isset($_POST['fname'])) { $field_name  = mysqli_real_escape_string($con,$_POST['fname']); } // Prevent SQL-Injection
					if(isset($_POST['frmdate'])) { $frmdate   = $_POST['frmdate']; } 
					if(isset($_POST['todate'])) { $todate   = $_POST['todate']; } 
			    
					$whr="";
			  		if(isset($select) && $select!== "" && isset($field_name) && $field_name!== "")
					{
						$whr .= "AND `$select` LIKE '%$field_name%' "; 
					}						
                    
					if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== "")
					{
						$whr .= "AND `loan_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
					}
						
					$result = mysqli_query($con,"SELECT x.`req_id`, x.`loan_id`, x.`loan_date`, y.`fullname`, z.`approved_amount` FROM  `hr_advanceloan_request` x, `mstr_emp` y, `hr_advanceloan_cheque_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = y.`id`AND x.org_id = '$org' AND x.status='$status' AND x.`loan_id` != '' ". $whr ." ");
				}

				 else // For Normal

				  {



        		$result = mysqli_query($con,"SELECT x.`req_id`, x.`loan_id`, x.`loan_date`, y.`fullname`, z.`approved_amount` FROM  `hr_advanceloan_request` x, `mstr_emp` y, `hr_advanceloan_cheque_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = y.`id`AND x.org_id = '$org' AND x.status='$status' AND x.`loan_id` != '' ORDER BY x.id DESC limit $start,$limit");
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
                                                
                                                <td><?php echo $fetch->req_id;  ?></td>

												<td><?php echo $fetch->loan_id;  ?></td>

												<td><?php $year1=$fetch->loan_date;
													$date=date('Y-m-d', strtotime($year1)); 
	                                                  echo $date; ?></td> 

												<td><?php echo $fetch->fullname; ?></td>

												<td>&#8377;<?php echo $fetch->approved_amount; ?></td>
                                                
                                                <td>&#8377;<?php 
                                                     $disbursamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as disburseamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
                                                     //echo "SELECT SUM(x.`l_amount`) as disburseamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'";
                       
                                                     $disbursamtrw = mysqli_num_rows($disbursamt);
                                                     $disbursamtrs = mysqli_fetch_object($disbursamt);
                                                     $disbursamount = $disbursamtrs->disburseamount;
                                                     if($disbursamtrw>0 && $disbursamount !== NULL)
                                                     {
                                                         echo $disbursamount;
                                                     }
                                                     else
                                                     {
                                                         $disbursamount = 0;
                                                         echo $disbursamount;
                                                     }
                                                    
                                                    
                                                    
                                                    ?></td>

												<td>&#8377;<?php 
						                           $req_id1=$fetch->req_id;
						                           $loan_id1=$fetch->loan_id;
						                             //-----------------------------Checking loan id present in table or not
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
                        
                                                    if($creditamtrw>0)
                                                      {
                                                        $creditamount = $creditamount;
                                                      }
                                                     else
                                                       {
                                                         $creditamount =0;
                                                       }
                        
                                                    if($emipaidamtrw>0)
                                                      {
                                                        $emipaidamount = $emipaidamount;
                                                      }
                                                     else
                                                       {
                                                         $emipaidamount =0;
                                                       }
                        
                                                       $paidamount = $creditamount + $emipaidamount;                 
                        
                                                        $balance = $disbursamount-$paidamount;
                                                        echo $paidamount;
                                                    
	                                            ?></td>
												
												<td>&#8377;<?php echo $balance; ?></td>
												
												<td><a href="view_emi_details.php?id=<?php echo $fetch->req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                </td>
											
										</tr> 

<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";

    }

?>

                                        </tbody>

                                    </table>

<?php 

//Displaying Pagination. 

 if(!isset($_GET['fname']) && !isset($_GET['frmdate']))

    {

   echo $pagination;

    }

?>
							</div>



								 </div>

								<!-- /.table-responsive -->

								

							</div>

							<!-- panel body ends-->



  





                     </div>



                </div>
			

        

<!-- /row ends here -->



       

        <!-- /#page-wrapper -->



   

<!-- /#wrapper -->





 <!-- Metis Menu Plugin JavaScript -->

		
		<script type="text/javascript">
    $(function () {
        $("#select1").change(function () {
            if ($(this).val() !== "") {
                $("#cvfname").show();
            } else {
                $("#cvfname").hide();
            }
        });
    });
</script>
<script type="text/javascript">
    $(function () {
        $("#select1").change(function () {
            if ($(this).val() !== "") {
                document.getElementById("submitdt").style.position = "absolute";
            } 
        });
    });
</script>
		
<script>
      $(function () {
        $('#datepicker1,#datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
</script>
