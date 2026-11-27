<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Active Early Salary: Suryam Group</title>

		<style>
		#abd:active {
			background: red !important;
			}
		</style>

        <!-- Bootstrap Core CSS -->

        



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

		

		 

        <!-- Bootstrap Core JavaScript -->

        

		

		<link rel="shortcut icon" href="../images/favicon.png" />
		

		 
		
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
       
       datas = 'submitdt=' + submitdt + '&colname=' + colname + '&fname=' + fname + '&frmdate=' + frmdate + '&todate=' + todate;

    $.ajax({
      type: 'get',
      url: 'suryam_active_erlysal.php',
      data: datas,
      success:function(results){
              $('#early_salary_statement').html(results);
			  }
    });
	
	});

});
</script>

<!-- //Ajax Search -->



	


<script type="text/javascript">
function showDiv(){
	//alert("Hi");
	var slctval = document.getElementById("org_type").value;
	var slctval2 = document.getElementById("status").value;
            if((slctval2 == "1") && (slctval == "2")){		
			$.ajax({
            url:"suryam_active_erlysal.php",
            type:'GET',
            success:function(data) {
              $('#early_salary_statement').html(data);
            }
			});
		}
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
      url: 'suryam_active_erlysal.php',
      data: datas,
      success:function(results1){
		  //alert(results1);
              $('#early_salary_statement').html(results1);
			  
			  }
			  
    });
	
	return false;
	});

});
</script>




</head>

<body>
			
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

										<option value="esadv_id">ESA Id</option>

										<option value="esadv_date">ESA Date</option>

										<option value="fullname">Name of Employee</option>

										<option value="esalapproved_amount">Advance Taken</option>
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
						<?php if(isset($_GET['colname']) || isset($_GET['fname']) || isset($_GET['frmdate']) || isset($_GET['todate']))	{ ?>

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
												
												<th>ESA ID</th>
												
												<th>ESA Date</th>
												
												<th>Name of Employee</th>
												
												<th>Adv Taken</th>
												
												<th>Adv Collected</th>
												
												<th>Adv Due</th>

												<th>Operations</th> 
											
											</tr> 

										</thead> 

										<tbody>

										 	

<?php 

// pagination
$query = mysqli_query($con , "SELECT COUNT(*) as `num` FROM  `hr_earlysalary_request` x, `mstr_emp` y, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = y.`id`AND x.org_id = '2' AND x.status='1' AND x.`esadv_id` != ''");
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

    if(isset($_GET['submitdt'])) // For Search
                {
			        if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection
					if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection
					if(isset($_GET['frmdate'])) { $frmdate   = $_GET['frmdate']; } 
					if(isset($_GET['todate'])) { $todate   = $_GET['todate']; } 
			    
					$whr="";
			  		if(isset($select) && $select!== "" && isset($field_name) && $field_name!== "")
					{
						if($select == 'esadv_id' || $select == 'esadv_date')
                        {
						$whr .= "AND x.`$select` LIKE '%$field_name%' "; 
                        }
                        else if($select == 'fullname')
                        {
                            $whr .= "AND y.`$select` LIKE '%$field_name%' "; 
                        }
                        else if($select == 'esalapproved_amount')
                        {
                            $whr .= "AND z.`$select` LIKE '%$field_name%' "; 
                        }
					}						
                    
					if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== "")
					{
						$whr .= "AND x.`esadv_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
					}
						
					$result = mysqli_query($con,"SELECT x.`early_sal_req_id`, x.`esadv_id`, x.`esadv_date`, y.`fullname`, z.`esalapproved_amount` FROM  `hr_earlysalary_request` x, `mstr_emp` y, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = y.`id`AND x.org_id = '2' AND x.status='1' AND x.`esadv_id` != '' ". $whr ." ");
        //echo "SELECT x.`early_sal_req_id`, x.`esadv_id`, x.`esadv_date`, y.`fullname`, z.`esalapproved_amount` FROM  `hr_earlysalary_request` x, `mstr_emp` y, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = y.`id`AND x.org_id = '2' AND x.status='1' AND x.`esadv_id` != '' ". $whr ."";
				}

				 else // For Normal

				  {



        		$result = mysqli_query($con,"SELECT x.`early_sal_req_id`, x.`esadv_id`, x.`esadv_date`, y.`fullname`, z.`esalapproved_amount` FROM  `hr_earlysalary_request` x, `mstr_emp` y, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = y.`id`AND x.org_id = '2' AND x.status='1' AND x.`esadv_id` != '' ORDER BY x.id DESC limit $start,$limit");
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
                                                
												<td><?php echo $fetch->early_sal_req_id;  ?></td>
												<td><?php echo $fetch->esadv_id;  ?></td>

												<td><?php $year1=$fetch->esadv_date;
													$date=date('Y-m-d', strtotime($year1)); 
	                                                  echo $date; ?></td> 

												<td><?php echo $fetch->fullname; ?></td>

												<td>&#8377;<?php echo $fetch->esalapproved_amount; ?></td>

												<td>&#8377;<?php 
						$esreq_id=$fetch->early_sal_req_id;
						$esadv_id=$fetch->esadv_id;
						//-----------------------------Checking loan id present in table or not
						$check_esadvid = mysqli_query($con,"SELECT `early_sal_req_id`, `esadv_id` FROM `hr_earlysalary_emi_details` WHERE `early_sal_req_id`='$esreq_id' AND `esadv_id` = '$esadv_id' ");
					     $checkesadvid_result =mysqli_fetch_object($check_esadvid);
						if($checkesadvid_result){
							//---------------------------------Fetching total adv collected.
							$fetch_esadvcollected = mysqli_query($con,"SELECT SUM(amount_paid) as adv_collected FROM `hr_earlysalary_emi_details` WHERE `early_sal_req_id`='$esreq_id' AND `esadv_id` = '$esadv_id' ");
								  $fetchesadvcollected_result =mysqli_fetch_object($fetch_esadvcollected);
							      if($fetchesadvcollected_result){
									  echo $fetchesadvcollected_result->adv_collected;
								  }
						else{echo '0';}
						}else{echo '0';}
	                                            ?></td>
												
												<td>&#8377;<?php 
						if($fetchesadvcollected_result->adv_collected)
						{
							$adv=$fetch->esalapproved_amount;
							$adv_col=$fetchesadvcollected_result->adv_collected;
							$adv_due = $adv - $adv_col;
							if($adv_due > 0){
							echo $adv_due;}
							else{echo '0';}
						}
						else{
							$adv1=$fetch->esalapproved_amount;
							$adv_due= $adv1-0;
							echo $adv_due;
						}
																									  ?></td>
												
												<td><a href="view_esemi_details.php?id=<?php echo $fetch->early_sal_req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>
		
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



</body>

</html>