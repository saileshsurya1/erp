<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>




<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Date Wise Reports: Suryam Group</title>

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

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>

   $(function () {

    $('#datetimepicker1,#datetimepicker2').datetimepicker({



      format:'YYYY-MM-DD',

    });

  });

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
                        <h4 class="page-header">Manage Date Wise Reports</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                    <div class="row">

<form name='search' method='get'>
                    	<div class="col-lg-12">
                    		<div class="col-lg-3">
                                <div class="form-group">
                                    <label for="frm_dt">From Date:</label>
                                    
                                       <div class='input-group date' id='datetimepicker1'>

                                    <input type="text" name="frm_dt" id="frm_dt" placeholder="YYYY-MM-DD" class="form-control datepicker" autocomplete="off" required="">

                                <span class="input-group-addon">

                                                          <span class="glyphicon glyphicon-calendar"></span>

                                                        </span>

                          </div> 
                                        
                                  
                    		    </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="to_dt">To Date:</label>
                                   
                                      <div class='input-group date' id='datetimepicker2'>

                                    <input type="text" name="to_dt" id="to_dt" placeholder="YYYY-MM-DD"class="form-control datepicker" autocomplete="off" required="">

                                <span class="input-group-addon">

                                                          <span class="glyphicon glyphicon-calendar"></span>

                                                        </span>

                          </div>  
                                        
                                  
                    		    </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">

                                	<input type='submit' value='Search' class="btn btn-success btn-xs" style="margin-top: 24px;">
                                </div>
                            </div>
                    	</div>
                    	</form>
                    	<div class="col-lg-12">
<?php if((isset($_GET['frm_dt'])) && (isset($_GET['to_dt'])))   {  ?>
            		<div class="panel panel-default">
            	
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="dtwiserpt.php"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            
            			
							<!-- panel heading ends-->
							<div class="panel-body">
								 <div class="table-responsive">
								 	<table class="table table-striped">
								 		<thead> 
											<tr> 

												<th>#</th>

												
												<th>By</th>
												<th>Institution Name</th>

												<th>Contact Person</th>

												

												<th>Contact Number</th>
												
												<th>Status</th> 
												<th>Operations</th> 

											</tr>  
										</thead> 
										 <tbody>
										 	
<?php 

   } if((isset($_GET['frm_dt'])) && (isset($_GET['to_dt']))) 
                 {
	        
				$frm_dt = mysqli_real_escape_string($con,$_GET['frm_dt']);
				$to_dt = mysqli_real_escape_string($con,$_GET['to_dt']);

				

			  
			   	$result = mysqli_query($con,"SELECT x.*,z.`sname`,y.`fullname` FROM `fund_investor_details` x,`mstr_status` z,`mstr_emp` y WHERE   x.`createdby_id` = y.`id` AND x.`enqry_status`=z.`id` AND x.`status`='1' AND (date(x.`updated_on`) BETWEEN '$frm_dt' AND '$to_dt') ");
		             

				  
					$total_results = mysqli_num_rows($result);
		
					if($total_results == 0) // Set For Record Not Found 
						{
							$Error_message="NO RECORDS FOUND.";
						}

						$i=1;
				    while($fetch=mysqli_fetch_object($result))
					    {

				?>
	                                    <tr> 

												<td><?php echo $i; ?></td> 

												
												<td><?php echo $fetch->fullname;  ?></td>
												<td><?php echo $fetch->instin_nme;  ?></td>
												
										       <td>
										       	<?php 
                                            $cntctqry=mysqli_query($con, "SELECT * FROM fund_investor_cntct_dtls WHERE unique_id =".$fetch->unique_id);



										while($cntctft=mysqli_fetch_object($cntctqry)) { 	 
											echo "<li>".$cntctft->cntct_prsn."</li>";
 
									
									            } ?>
								              </td>
								               <td>
										       	<?php 
                                            $cntctqr=mysqli_query($con, "SELECT * FROM fund_investor_cntct_dtls WHERE unique_id =".$fetch->unique_id);



										while($cntctf=mysqli_fetch_object($cntctqr)) { 	 
											echo "<li style='padding-right:10px;'>".$cntctf->cntct_nmbr."</li>";
 
									
									            } ?>
								              </td>	
		                                        
		                                        <td><?php echo $fetch->sname;  ?></td>

												

												<td nowrap="">

													<a href="viewinvstrdtls.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>

													<!-- <a href="invstrdtls.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
													<button id="follow_up<?php echo $fetch->id; ?>" class="btn btn-success btn-xs"><strong>Follow Up</strong></button>
												</td>

										</tr>

										<script>

// This Script is Dynamic Hide/Show for "Message Box" Table.

$(document).ready(function(){

	$("#showdetail<?php echo $fetch->id; ?>").hide();

	

    $("#follow_up<?php echo $fetch->id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->id; ?>").show();

    });

    $("#cmessage<?php echo $fetch->id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->id; ?>").hide();

    });

});

</script>

                                          <tr> 

										    <td colspan='12'>

												<table class="table table-striped" id="showdetail<?php echo $fetch->id; ?>" border='5' bordercolor="darkred">

												

												

												

												<tr> 

												<th>#</th> 
												<th>Creation Date</th>

												<th>Message</th> 

												<th>Follow Up Date</th>
												<th>Reason</th>

				

										

												<th><button id="cmessage<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>

												</th>

												</tr>

<?php		

$qry_chat = mysqli_query($con, "SELECT * FROM `fund_investor_details_follwup` WHERE `status` = '1'AND (date(created_on) BETWEEN '$frm_dt' AND '$to_dt') AND `enquiry_id` =". $fetch->id." ORDER BY `id` DESC");

		 					

$p = 1;

	while($fch_chat = mysqli_fetch_object($qry_chat))

		{

?>	 

												 <tr> 

												<td><?php echo $p; ?></td> 
												
												<td ><?php echo $fch_chat->created_on; ?></td>

												<td ><?php echo $fch_chat->follow_msg; ?></td>

												<td><?php echo $fch_chat->new_follow_date; ?></td>
												<td><?php echo $fch_chat->reason; ?></td>

												<td>&nbsp;</td>

																							

												</tr> 

												

 <?php $p++; }	?> 

												</table> 

											</td>			

										</tr>



 


<?php $i++; } } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>





										 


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