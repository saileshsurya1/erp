<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['sbmtenqry'])){

	//echo "xyz";

	$reqname = mysqli_real_escape_string($con , $_POST['reqname']);

	$reqpost = mysqli_real_escape_string($con , $_POST['reqpost']);

	$reqdept = mysqli_real_escape_string($con , $_POST['reqdept']);

	$reqlocn = mysqli_real_escape_string($con , $_POST['reqlocn']);

	$expsal = mysqli_real_escape_string($con , $_POST['expsal']);

	$fnlsal = mysqli_real_escape_string($con , $_POST['fnlsal']);

	$new_joiningdt = mysqli_real_escape_string($con , $_POST['new_joiningdt']);

	$ftchid = $_POST['ftchid'];

	$created_on = date('Y-m-d H:i:s');

	//$grade =  mysqli_real_escape_string($con , $_POST['grd']);

	$appntd_fr =  mysqli_real_escape_string($con , $_POST['appntd_fr']);

	$consolidted = mysqli_real_escape_string($con , $_POST['consolidted']);

	$basic = $_POST['basic'];

	$hra = $_POST['hra'];

	$ca = $_POST['ca'];

	$ma = $_POST['ma'];

	$gross = $_POST['gross'];

	//additional components...added on 21/09/2022...

	$bsicyrly = $_POST['basicyrly'];

	$hrayrly = $_POST['hrayrly'];

	$cayrly = $_POST['cayrly'];

	$mayrly = $_POST['mayrly'];

	$grossyrly = $_POST['grossyrly'];

	

	$incentvmnthly = $_POST['incentv'];

	$incentvyrly = $_POST['incentvyrly'];

	$spclallowncmnthly = $_POST['spal'];

	$spclallowncyrly = $_POST['spalyrly'];

	

	$pfemployeemnthly = $_POST['pfemp'];

	$pfemployeeyrly = $_POST['pfempyrly'];

	$pfemployeeper =  $_POST['pfempyrly1'];

	

	$pfemployermnthly = $_POST['pfemplor'];

	$pfemployeryrly = $_POST['pfemploryrly'];

	$pfemployerper =  $_POST['pfemploryrly1'];

	

	$esiemployeemnthly = $_POST['esiemp'];

	$esiemployeeyrly =  $_POST['esiempyrly'];

	$esiemployeeper =  $_POST['esiempyrly1'];

	

	$esiemployermnthly = $_POST['esiemplor'];

	$esiemployeryrly =  $_POST['esiemploryrly'];

	$esiemployerper =  $_POST['esiemploryrly1'];

	

	$proftaxmnthly = $_POST['ptax'];

	$proftaxyrly = $_POST['ptaxyrly'];

	

	$ttldeductmnthly = $_POST['ttldeductn'];

	$ttldeductyrly = $_POST['ttldeductnyrly'];

	

	$ntsalmnthly = $_POST['ntsal'];

	$ntsalyrly = $_POST['ntsalyrly'];

	

	$ctcmnthly = $_POST['ctc'];

	$ctcyrly = $_POST['ctcyrly'];

	

	$interimbonus = $_POST['intrmyrly'];

	$lta = $_POST['ltayrly'];

	$retentionbonous = $_POST['retentionyrly'];

	$gratuity = $_POST['gratuityyrly'];

	$ttlanualctcmnthly = $_POST['ttlanulctc'];

	$ttlanualctcyrly = $_POST['ttlanulctc1'];

	

	

	

	

	

	

	$query="INSERT INTO hr_onboarding_raise_request (row_id, reqname, reqpost, department, location, exp_salary, final_salary, basic, hra, ca, ma, gross, joining_date, status, creation_date, apprv_status, apprv_status2, appontd_fr, consolidated_or_nt, basic_yrly, hra_yrly, ca_yrly, ma_yrly, gross_yrly, incentv_mnthly, incentv_yrly, spclalownc_mnthly, spclalownc_yrly, pf_employee_mnthly, pf_employee_yrly, pf_employee_per, pf_employer_mnthly, pf_employer_yrly, pf_employer_per, esi_employee_mnthly, esi_employee_yrly, esi_employee_per, esi_employer_mnthly, esi_employer_yrly, esi_employer_per, proftax_mnthly, proftax_yrly, ttldeduct_mnthly, ttldeduct_yrly, ntsal_mnthly, ntsal_yrly, ctc_mnthly, ctc_yrly, interimbonus, lta, retentionbonous, gratuity, ttlanualctcmnthly, ttlanualctcyrly) VALUES ('$ftchid', '$reqname', '$reqpost', '$reqdept', '$reqlocn', '$expsal', '$fnlsal', '$basic', '$hra', '$ca', '$ma', '$gross', '$new_joiningdt', '1', '$created_on', 'Pending', 'Not Raised', '$appntd_fr', '$consolidted', '$bsicyrly', '$hrayrly', '$cayrly', '$mayrly', '$grossyrly', '$incentvmnthly', '$incentvyrly', '$spclallowncmnthly', '$spclallowncyrly', '$pfemployeemnthly', '$pfemployeeyrly', '$pfemployeeper', '$pfemployermnthly', '$pfemployeryrly', '$pfemployerper', '$esiemployeemnthly', '$esiemployeeyrly', '$esiemployeeper', '$esiemployermnthly', '$esiemployeryrly', '$esiemployerper', '$proftaxmnthly', '$proftaxyrly', '$ttldeductmnthly', '$ttldeductyrly', '$ntsalmnthly', '$ntsalyrly', '$ctcmnthly', '$ctcyrly', '$interimbonus', '$lta', '$retentionbonous', '$gratuity', '$ttlanualctcmnthly', '$ttlanualctcyrly')";

	

	//echo "INSERT INTO hr_onboarding_raise_request (row_id, reqname, reqpost, department, location, exp_salary, final_salary, basic, hra, ca, ma, gross, joining_date, status, creation_date, apprv_status, apprv_status2, appontd_fr, consolidated_or_nt, basic_yrly, hra_yrly, ca_yrly, ma_yrly, gross_yrly, incentv_mnthly, incentv_yrly, spclalownc_mnthly, spclalownc_yrly, pf_employee_mnthly, pf_employee_yrly, pf_employee_per, pf_employer_mnthly, pf_employer_yrly, pf_employer_per, esi_employee_mnthly, esi_employee_yrly, esi_employee_per, esi_employer_mnthly, esi_employer_yrly, esi_employer_per, proftax_mnthly, proftax_yrly, ttldeduct_mnthly, ttldeduct_yrly, ntsal_mnthly, ntsal_yrly, ctc_mnthly, ctc_yrly, interimbonus, lta, retentionbonous, gratuity, ttlanualctcmnthly, ttlanualctcyrly) VALUES ('$ftchid', '$reqname', '$reqpost', '$reqdept', '$reqlocn', '$expsal', '$fnlsal', '$basic', '$hra', '$ca', '$ma', '$gross', '$new_joiningdt', '1', '$created_on', 'Pending', 'Not Raised', '$appntd_fr', '$consolidted', '$bsicyrly', '$hrayrly', '$cayrly', '$mayrly', '$grossyrly', '$incentvmnthly', '$incentvyrly', '$spclallowncmnthly', '$spclallowncyrly', '$pfemployeemnthly', '$pfemployeeyrly', '$pfemployeeper', '$pfemployermnthly', '$pfemployeryrly', '$pfemployerper', '$esiemployeemnthly', '$esiemployeeyrly', '$esiemployeeper', '$esiemployermnthly', '$esiemployeryrly', '$esiemployerper', '$proftaxmnthly', '$proftaxyrly', '$ttldeductmnthly', '$ttldeductyrly', '$ntsalmnthly', '$ntsalyrly', '$ctcmnthly', '$ctcyrly', '$interimbonus', '$lta', '$retentionbonous', '$gratuity', '$ttlanualctcmnthly', '$ttlanualctcyrly')";

	$sql = mysqli_query($con , $query);

	if($sql){

	$msg="Request Data Updated Successfully."; 

	$qryupd3 = "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `req_raise` = 'Completed', `apprv_status` = 'Pending' WHERE `id` = $ftchid";

	//echo "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `req_raise` = 'Completed', `apprv_status` = 'Pending' WHERE `id` = $ftchid";

	$updqry3 = mysqli_query($con,$qryupd3);	

	}

	//echo "INSERT INTO hr_onboarding_raise_request (row_id, reqname, reqpost, department, location, exp_salary, final_salary ,joining_date , status , creation_date) VALUES ('$ftchid', '$reqname', '$reqpost', '$reqdept', '$reqlocn', '$expsal', '$fnlsal', '$new_joiningdt', '1', '$created_on')";

} 



?>

<!DOCTYPE html>

<html lang="en">

<head>	

	<meta charset="utf-8">        

	<meta http-equiv="X-UA-Compatible" content="IE=edge">        

	<meta name="viewport" content="width=device-width, initial-scale=1"> <title>Onboarding Process : Suryam Group</title>        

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

	<!--[if lt IE 9]>        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>        

	<script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>        

	<![endif]-->				 

	<!-- jQuery -->        

	<script src="../js/jquery.min.js"></script>        

	<!-- Bootstrap Core JavaScript -->        

	<script src="../js/bootstrap.min.js"></script>				

	<!-- DATETIMEPICKER CDNs -->		

	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>		

	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>		

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">		

	<!-- DATETIMEPICKER CDNs -->				

	<link rel="shortcut icon" href="../images/favicon.png" />

	<!--Clock-->

	<script src="../js/clock.js" type="text/javascript"></script>

	<!--//Clock-->

	<script>

	if ( window.history.replaceState ) {

        window.history.replaceState( null, null, window.location.href );

    }

	</script>

	<script>

	$(document).ready(function() {   startclock ();})

	</script>

	<script>      

	$(function () {$('#datepicker1').datetimepicker({format:'YYYY-MM-DD',});});

	</script>

	<script>  

	$(function () {        

	$('#datepicker2').datetimepicker({

		format:'YYYY-MM-DD',        

	});      

		});

	</script>

	<script type="text/javascript">

		$(function () {

			$("#cltrackselect").change(function () {

				if ($(this).val() !== "") {

					$("#cltrckfname").show();

				} else {

					$("#cltrckfname").hide();

				}

			});

		});

	</script>

	<script type="text/javascript">

		$(function () {

			$("#cltrackselect").change(function () {

				if ($(this).val() !== "") {

					document.getElementById("submitdt").style.position = "absolute";

				} 

			});

		});

	</script>

	

	<!--script to auto calaulate hra which is half of basic....start....-->

	

	<!--script to auto calaulate hra which is half of basic....end....-->

	

<style>

	.form-control[disabled], .form-control[readonly], fieldset[disabled] .form-control {

		background-color:#d2d2d2;

	}

	.salcomp{

		padding-right:20px;

	}

	</style>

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

					<h4 class="page-header">Manage Onboarding Process</h4>  

				</div>                 

					<!-- /.col-lg-12 -->

			<?php if(isset($msg)) { echo $msg; } ?>			

			</div>            

		<div class ="row">            	

		<div class="col-lg-12">            

		<div class="panel panel-default">            	

							<div class="panel-heading" style="height: 70px;">                    

								<div class="col-lg-12">

								<div class="col-lg-3">						

								<!--<button onClick='javascript:location.href="manpreq.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD MANPOWER REQUISITION</button>-->	

								</div>							

									<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">						

									<div class="col-lg-12">				

										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">						

										<form name='search' method='get'>							

										<select name='colname' class="form-control" id="cltrackselect">			

										<option value="">--Select--</option>										

										<option value="apply_pos">Job Title</option>										

										<option value="per_name">Name</option>										

										<option value="jd_no">JD No.</option>										

										<option value="lname">Location</option>

										<option value="req_raise">Req Raise(Completed/Pending)</option>										

										</select>						

										</div>								

										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5" id="cltrckfname" style="display:none;">									

										<input type='text' name='fname' id="fname" class="form-control" placeholder='Search' autocomplete='off'>

										

										</div>																										

										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">								

										<div class='input-group date' id='datepicker1'>	

										<input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date">	

										<span class="input-group-addon">												  

										<span class="glyphicon glyphicon-calendar"></span>												

										</span>								

										</div>								

										</div>				

										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">								

										<div class='input-group date' id='datepicker2' >						

										<input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" >	

										<span class="input-group-addon">												  

										<span class="glyphicon glyphicon-calendar"></span>												

										</span>								

										</div>								

										</div>					

										<div >		

										<input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>			

										</div>			

										</form>						

										<?php if(isset($_GET['colname']) || isset($_GET['fname']) || isset($_GET['frmdate']) || isset($_GET['todate']))	{ ?>

										<span>							

										<button onClick='javascript:location.href="onboarding_process_selected.php"' class="btn btn-primary btn-xs">Refresh</button>	

										</span>

										<?php } ?>					

									</div>			

									</div>				

								</div>		

							</div>			

										<!-- panel heading ends--><div class="panel-body">	

										<div class="table-responsive">

											<table class="table table-striped">								 		

										<thead> 											

											<tr> 



												<th>#</th>

												

												<th>Creation Date</th>

												

												<th>Name</th>

												

												<th>JD No.</th>

												

												<th>Job Title</th>

												

												<th>Experience</th>

												

												<th>Location</th>



												<th>Contact</th>	



												<th>Email</th>	

												

												<th>Operation</th>	



											</tr>

								

										</thead> 										 

											<tbody>										 	

											<?php // pagination

$query = mysqli_query($con , "SELECT COUNT(*) as num FROM `hr_onboarding_cvshortlisting_walkin_merge`y, `hr_location` x WHERE x.`id` = y.`loctn` AND y.`status`='1'");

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

	if(isset($_GET['submitdt'])) // For Search 

        {	 if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection					

                  if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection					

                  if(isset($_GET['frmdate'])) { $frmdate   = $_GET['frmdate']; } 					

                  if(isset($_GET['todate'])) { $todate   = $_GET['todate']; } 	

                  $whr="";			  		

                  if(isset($select) && $select!== "" && isset($field_name) && $field_name!== ""){$whr .= "AND `$select` LIKE '%$field_name%' ";}

                  if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){$whr .= "AND `creation_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 

                  }

                  $result = mysqli_query($con,"SELECT y.*, x.lname FROM `hr_onboarding_cvshortlisting_walkin_merge`y, `hr_location` x WHERE x.`id` = y.`loctn` AND y.`status`='1' ". $whr ." ");	

				  //echo "SELECT * FROM `hr_onboarding_cvshortlisting_walkin_merge` WHERE `status`='1' ". $whr ." ";

                  }

				  else // For Normal				  

                  {	

				  //$result = mysqli_query($con,"SELECT * FROM `hr_onboarding_cvshortlisting_walkin_merge` OREDR BY `id` DESC limit $start,$limit");

				  $result = mysqli_query($con,"SELECT y.*, x.lname FROM `hr_onboarding_cvshortlisting_walkin_merge`y, `hr_location` x WHERE x.`id` = y.`loctn` AND y.`status`='1' ORDER BY id DESC  limit $start,$limit");

				  //echo "SELECT * FROM `hr_onboarding_cvshortlisting_walkin_merge` WHERE `status`='1' ORDER BY id DESC  limit $start,$limit";x.lname FROM `hr_location` x, `hr_onboarding_cvshortlisting_walkin_merge` y WHERE x.id = y.loctn

                  } 

                  $total_results = mysqli_num_rows($result);							

                  if($total_results == 0) // Set For Record Not Found 						

                  {	$Error_message="NO RECORDS FOUND.";						}			

                  $i=$start;				    

                  while($fetch=mysqli_fetch_object($result)) {?>

				  <?php if($fetch->req_raise == "Completed") {?>

                  <tr style="color:red;"> 

				  <?php } else{?>

				  <tr>

				  <?php } ?>	

												<td><?php echo $i; ?></td> 



												<td><?php echo $fetch->creation_date; ?></td>



												<td><?php echo $fetch->per_name; ?></td> 



												<td><?php echo $fetch->jd_no; ?></td>



												<td><?php echo $fetch->apply_pos; ?></td>



												<td><?php echo $fetch->total_exp; ?></td>

												

												<td><?php echo $fetch->lname; ?></td>

												

												<td><?php echo $fetch->phone_no; ?></td>

												

												<td><?php echo $fetch->email_id; ?></td>

				  <td>

				  <?php if($fetch->req_raise == "Pending") { ?>

				  <button id="req_raise<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Raise</strong></button>

				  <?php } else { ?>

				  

				  <a href = "req_raised_view.php?id=<?php echo $fetch->id;  ?>" class="btn btn-success btn-xs">Req Raised</a>

				  <?php } ?>

                  </td>						

                  </tr>

				  

<?php

$qry = mysqli_query($con, "SELECT * FROM hr_onboarding_cvshortlisting_walkin_merge WHERE id = '$fetch->id'");

$fetchdata = mysqli_fetch_object($qry);

?>				 



<script>

  if ( window.history.replaceState ) {

        window.history.replaceState( null, null, window.location.href );

    }

</script>				  

<script>



$(document).ready(function(){



	$("#showdetail<?php echo $fetch->id; ?>").hide();



	



    $("#req_raise<?php echo $fetch->id; ?>").click(function(){



        $("#showdetail<?php echo $fetch->id; ?>").show();



    });



    $("#cmessage<?php echo $fetch->id; ?>").click(function(){



        $("#showdetail<?php echo $fetch->id; ?>").hide();



    });



});



</script>

<script>

      $(function () {

        $('#datepicker3<?php echo $fetch->id; ?>').datetimepicker({

          format:'YYYY-MM-DD',

		  widgetPositioning: { horizontal: 'left', vertical: 'bottom'}

		});

      });

</script>

<script>

function isNumber(evt)

       {

          var charCode = (evt.which) ? evt.which : evt.keyCode;

          if (charCode != 46 && charCode > 31 

            && (charCode < 48 || charCode > 57))

             return false;



          return true;

       }

</script>

<script>

	$(document).ready(function(){

		$("#basic<?php echo $fetch->id; ?>").keyup(function(){

			//alert("hiiiii");

			var bsic_val = document.getElementById("basic<?php echo $fetch->id;?>").value;

			//document.getElementById("hra<?php echo $fetch->id;?>").value = bsic_val/2;

		});

		

	});	

</script>



<script>

$(document).ready(function(){

//function checkData(){

	$("#basic<?php echo $fetch->id; ?>,#hra<?php echo $fetch->id; ?>,#ca<?php echo $fetch->id; ?>, #ma<?php echo $fetch->id; ?>").keyup(function(){

	var x = document.getElementById("consolidted<?php echo $fetch->id;?>").value;

	//alert(x);

	var y = document.getElementById("fnlsal<?php echo $fetch->id;?>").value;

	var g = document.getElementById("basic<?php echo $fetch->id;?>").value;

	var a = document.getElementById("appntd_fr<?php echo $fetch->id; ?>").value;

	var h = document.getElementById("hra<?php echo $fetch->id; ?>").value;

	var c = document.getElementById("ca<?php echo $fetch->id; ?>").value;

	var m = document.getElementById("ma<?php echo $fetch->id; ?>").value;

	

	document.getElementById("basicyrly<?php echo $fetch->id;?>").value = g*12;

	document.getElementById("hrayrly<?php echo $fetch->id;?>").value = h*12;

	document.getElementById("cayrly<?php echo $fetch->id;?>").value = c*12;

	document.getElementById("mayrly<?php echo $fetch->id;?>").value = m*12;

	if(x != '' && y != ''){

		$.ajax({



          url:"get_gross_salary.php",



          data:{consoidt:x, basic:g, ctc:y, appoindfr:a, hra:h, ca:c, ma:m},



          type:'POST',



          success:function(response) {



            var resp = $.trim(response);



            var str = resp;



            var info = str.split("*");



           document.getElementById("gross<?php echo $fetch->id;?>").value = info[0];

		   document.getElementById("incentv<?php echo $fetch->id;?>").value = info[1];

		   document.getElementById("spal<?php echo $fetch->id;?>").value = info[2];

            //document.getElementById("repo_person").value = empinfo[1];

		   document.getElementById("incentvyrly<?php echo $fetch->id;?>").value= info[3];

		   document.getElementById("spalyrly<?php echo $fetch->id;?>").value= info[4];

              // alert(str);

		   document.getElementById("grossyrly<?php echo $fetch->id;?>").value= info[5];

		   

		   document.getElementById("pfempyrly1<?php echo $fetch->id;?>").value= info[6];	

		   document.getElementById("pfemp<?php echo $fetch->id;?>").value= info[7];	

		   document.getElementById("pfempyrly<?php echo $fetch->id;?>").value= info[8];

		   

		   document.getElementById("pfemplor<?php echo $fetch->id;?>").value= info[9];

		   document.getElementById("pfemploryrly<?php echo $fetch->id;?>").value= info[10];

		   document.getElementById("pfemploryrly1<?php echo $fetch->id;?>").value= info[11];

		   

		   document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[12];

		   document.getElementById("esiempyrly<?php echo $fetch->id;?>").value= info[13];

		   document.getElementById("esiempyrly1<?php echo $fetch->id;?>").value= info[14];

		   

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[15];

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[16];

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[17];

		   

		   document.getElementById("esiemplor<?php echo $fetch->id;?>").value= info[15];

		   document.getElementById("esiemploryrly<?php echo $fetch->id;?>").value= info[16];

		   document.getElementById("esiemploryrly1<?php echo $fetch->id;?>").value= info[17];

		   

		   document.getElementById("ptax<?php echo $fetch->id;?>").value= info[18];

		   document.getElementById("ptaxyrly<?php echo $fetch->id;?>").value= info[19];

		   

		   document.getElementById("ttldeductn<?php echo $fetch->id;?>").value= info[20];

		   document.getElementById("ttldeductnyrly<?php echo $fetch->id;?>").value= info[21];

		   

		   document.getElementById("ntsal<?php echo $fetch->id;?>").value= info[22];

		   document.getElementById("ntsalyrly<?php echo $fetch->id;?>").value= info[23];

		   

		   document.getElementById("ctc<?php echo $fetch->id;?>").value= info[24];

		   document.getElementById("ctcyrly<?php echo $fetch->id;?>").value= info[25];

		   

		   document.getElementById("intrmyrly<?php echo $fetch->id;?>").value= info[26];

		   

		   document.getElementById("ltayrly<?php echo $fetch->id;?>").value= info[27];

		   

		   document.getElementById("retentionyrly<?php echo $fetch->id;?>").value= info[28];

		   

		   document.getElementById("gratuityyrly<?php echo $fetch->id;?>").value= info[29];

		   

		   document.getElementById("ttlanulctc<?php echo $fetch->id;?>").value= info[30];

		   

		   document.getElementById("ttlanulctc1<?php echo $fetch->id;?>").value= info[31];

		   



		   

		   

          }



        });

	} 

	

});

});

</script>



<script>

$(document).ready(function(){

//function checkData(){

	$("#fnlsal<?php echo $fetch->id; ?>").keyup(function(){

	var x = document.getElementById("consolidted<?php echo $fetch->id;?>").value;

	//alert(x);

	var y = document.getElementById("fnlsal<?php echo $fetch->id;?>").value;

	var g = document.getElementById("basic<?php echo $fetch->id;?>").value;

	var a = document.getElementById("appntd_fr<?php echo $fetch->id; ?>").value;

	var h = document.getElementById("hra<?php echo $fetch->id; ?>").value;

	var c = document.getElementById("ca<?php echo $fetch->id; ?>").value;

	var m = document.getElementById("ma<?php echo $fetch->id; ?>").value;

	if(x != '' && g != ''){

		$.ajax({



          url:"get_gross_salary.php",



          data:{consoidt:x, basic:g, ctc:y, appoindfr:a, hra:h, ca:c, ma:m},



          type:'POST',



          success:function(response) {



            var resp = $.trim(response);



            var str = resp;



            var info = str.split("*");



           



            document.getElementById("gross<?php echo $fetch->id;?>").value = info[0];

		   document.getElementById("incentv<?php echo $fetch->id;?>").value = info[1];

		   document.getElementById("spal<?php echo $fetch->id;?>").value = info[2];

            //document.getElementById("repo_person").value = empinfo[1];

		   document.getElementById("incentvyrly<?php echo $fetch->id;?>").value= info[3];

		   document.getElementById("spalyrly<?php echo $fetch->id;?>").value= info[4];

              // alert(str);

		   document.getElementById("grossyrly<?php echo $fetch->id;?>").value= info[5];

		   

		   document.getElementById("pfempyrly1<?php echo $fetch->id;?>").value= info[6];	

		   document.getElementById("pfemp<?php echo $fetch->id;?>").value= info[7];	

		   document.getElementById("pfempyrly<?php echo $fetch->id;?>").value= info[8];

		   

		   document.getElementById("pfemplor<?php echo $fetch->id;?>").value= info[9];

		   document.getElementById("pfemploryrly<?php echo $fetch->id;?>").value= info[10];

		   document.getElementById("pfemploryrly1<?php echo $fetch->id;?>").value= info[11];

		   

		   document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[12];

		   document.getElementById("esiempyrly<?php echo $fetch->id;?>").value= info[13];

		   document.getElementById("esiempyrly1<?php echo $fetch->id;?>").value= info[14];

		   

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[15];

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[16];

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[17];

		   

		   document.getElementById("esiemplor<?php echo $fetch->id;?>").value= info[15];

		   document.getElementById("esiemploryrly<?php echo $fetch->id;?>").value= info[16];

		   document.getElementById("esiemploryrly1<?php echo $fetch->id;?>").value= info[17];

		   

		   document.getElementById("ptax<?php echo $fetch->id;?>").value= info[18];

		   document.getElementById("ptaxyrly<?php echo $fetch->id;?>").value= info[19];

		   

		   document.getElementById("ttldeductn<?php echo $fetch->id;?>").value= info[20];

		   document.getElementById("ttldeductnyrly<?php echo $fetch->id;?>").value= info[21];

		   

		   document.getElementById("ntsal<?php echo $fetch->id;?>").value= info[22];

		   document.getElementById("ntsalyrly<?php echo $fetch->id;?>").value= info[23];

		   

		   document.getElementById("ctc<?php echo $fetch->id;?>").value= info[24];

		   document.getElementById("ctcyrly<?php echo $fetch->id;?>").value= info[25];

		   

		   document.getElementById("intrmyrly<?php echo $fetch->id;?>").value= info[26];

		   

		   document.getElementById("ltayrly<?php echo $fetch->id;?>").value= info[27];

		   

		   document.getElementById("retentionyrly<?php echo $fetch->id;?>").value= info[28];

		   

		   document.getElementById("gratuityyrly<?php echo $fetch->id;?>").value= info[29];

		   

		   document.getElementById("ttlanulctc<?php echo $fetch->id;?>").value= info[30];

		   

		   document.getElementById("ttlanulctc1<?php echo $fetch->id;?>").value= info[31];



              // alert(str);



          }



        });

	} 

	/*else if(x == ''){

		alert("Please choose Consolidated or Not");

	}

	else if(g == ''){

		alert("Please enter Basic");

	}*/

	

//}

});

});

</script>

	

<script>

	$(document).ready(function(){

	$('#consolidted<?php echo $fetch->id;?>'). on('change', function() {

	//alert("hii");

	

	var x = document.getElementById("consolidted<?php echo $fetch->id;?>").value;

	//alert(x);

	var y = document.getElementById("fnlsal<?php echo $fetch->id;?>").value;

	var g = document.getElementById("basic<?php echo $fetch->id;?>").value;

	var a = document.getElementById("appntd_fr<?php echo $fetch->id; ?>").value;

	var h = document.getElementById("hra<?php echo $fetch->id; ?>").value;

	var c = document.getElementById("ca<?php echo $fetch->id; ?>").value;

	var m = document.getElementById("ma<?php echo $fetch->id; ?>").value;

	if(y != '' && g != ''){

		$.ajax({



          url:"get_gross_salary.php",



          data:{consoidt:x, basic:g, ctc:y, appoindfr:a, hra:h, ca:c, ma:m},



          type:'POST',



          success:function(response) {



            var resp = $.trim(response);



            var str = resp;



            var info = str.split("*");



           



            document.getElementById("gross<?php echo $fetch->id;?>").value = info[0];

		   document.getElementById("incentv<?php echo $fetch->id;?>").value = info[1];

		   document.getElementById("spal<?php echo $fetch->id;?>").value = info[2];

            //document.getElementById("repo_person").value = empinfo[1];

		   document.getElementById("incentvyrly<?php echo $fetch->id;?>").value= info[3];

		   document.getElementById("spalyrly<?php echo $fetch->id;?>").value= info[4];

              // alert(str);

		   document.getElementById("grossyrly<?php echo $fetch->id;?>").value= info[5];

		   

		   document.getElementById("pfempyrly1<?php echo $fetch->id;?>").value= info[6];	

		   document.getElementById("pfemp<?php echo $fetch->id;?>").value= info[7];	

		   document.getElementById("pfempyrly<?php echo $fetch->id;?>").value= info[8];

		   

		   document.getElementById("pfemplor<?php echo $fetch->id;?>").value= info[9];

		   document.getElementById("pfemploryrly<?php echo $fetch->id;?>").value= info[10];

		   document.getElementById("pfemploryrly1<?php echo $fetch->id;?>").value= info[11];

		   

		   document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[12];

		   document.getElementById("esiempyrly<?php echo $fetch->id;?>").value= info[13];

		   document.getElementById("esiempyrly1<?php echo $fetch->id;?>").value= info[14];

		   

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[15];

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[16];

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[17];

		   

		   document.getElementById("esiemplor<?php echo $fetch->id;?>").value= info[15];

		   document.getElementById("esiemploryrly<?php echo $fetch->id;?>").value= info[16];

		   document.getElementById("esiemploryrly1<?php echo $fetch->id;?>").value= info[17];

		   

		   document.getElementById("ptax<?php echo $fetch->id;?>").value= info[18];

		   document.getElementById("ptaxyrly<?php echo $fetch->id;?>").value= info[19];

		   

		   document.getElementById("ttldeductn<?php echo $fetch->id;?>").value= info[20];

		   document.getElementById("ttldeductnyrly<?php echo $fetch->id;?>").value= info[21];

		   

		   document.getElementById("ntsal<?php echo $fetch->id;?>").value= info[22];

		   document.getElementById("ntsalyrly<?php echo $fetch->id;?>").value= info[23];

		   

		   document.getElementById("ctc<?php echo $fetch->id;?>").value= info[24];

		   document.getElementById("ctcyrly<?php echo $fetch->id;?>").value= info[25];

		   

		   document.getElementById("intrmyrly<?php echo $fetch->id;?>").value= info[26];

		   

		   document.getElementById("ltayrly<?php echo $fetch->id;?>").value= info[27];

		   

		   document.getElementById("retentionyrly<?php echo $fetch->id;?>").value= info[28];

		   

		   document.getElementById("gratuityyrly<?php echo $fetch->id;?>").value= info[29];

		   

		   document.getElementById("ttlanulctc<?php echo $fetch->id;?>").value= info[30];

		   

		   document.getElementById("ttlanulctc1<?php echo $fetch->id;?>").value= info[31];



              // alert(str);



          }



        });

	} 

	/*else if(y == ''){

		alert("Please Enter CTC");

	}

	else if(g == ''){

		alert("Please enter Basic");

	}*/

	



});

	});

</script>



<script>

	$(document).ready(function(){

	$('#appntd_fr<?php echo $fetch->id;?>'). on('change', function() {

	//alert("hii");

	

	var x = document.getElementById("consolidted<?php echo $fetch->id;?>").value;

	//alert(x);

	var y = document.getElementById("fnlsal<?php echo $fetch->id;?>").value;

	var g = document.getElementById("basic<?php echo $fetch->id;?>").value;

	var a = document.getElementById("appntd_fr<?php echo $fetch->id; ?>").value;

	var h = document.getElementById("hra<?php echo $fetch->id; ?>").value;

	var c = document.getElementById("ca<?php echo $fetch->id; ?>").value;

	var m = document.getElementById("ma<?php echo $fetch->id; ?>").value;

	if(y != '' && g != ''){

		$.ajax({



          url:"get_gross_salary.php",



          data:{consoidt:x, basic:g, ctc:y, appoindfr:a, hra:h, ca:c, ma:m},



          type:'POST',



          success:function(response) {



            var resp = $.trim(response);



            var str = resp;



            var info = str.split("*");



           



            document.getElementById("gross<?php echo $fetch->id;?>").value = info[0];

		   document.getElementById("incentv<?php echo $fetch->id;?>").value = info[1];

		   document.getElementById("spal<?php echo $fetch->id;?>").value = info[2];

            //document.getElementById("repo_person").value = empinfo[1];

		   document.getElementById("incentvyrly<?php echo $fetch->id;?>").value= info[3];

		   document.getElementById("spalyrly<?php echo $fetch->id;?>").value= info[4];

              // alert(str);

		   document.getElementById("grossyrly<?php echo $fetch->id;?>").value= info[5];

		   

		   document.getElementById("pfempyrly1<?php echo $fetch->id;?>").value= info[6];	

		   document.getElementById("pfemp<?php echo $fetch->id;?>").value= info[7];	

		   document.getElementById("pfempyrly<?php echo $fetch->id;?>").value= info[8];

		   

		   document.getElementById("pfemplor<?php echo $fetch->id;?>").value= info[9];

		   document.getElementById("pfemploryrly<?php echo $fetch->id;?>").value= info[10];

		   document.getElementById("pfemploryrly1<?php echo $fetch->id;?>").value= info[11];

		   

		   document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[12];

		   document.getElementById("esiempyrly<?php echo $fetch->id;?>").value= info[13];

		   document.getElementById("esiempyrly1<?php echo $fetch->id;?>").value= info[14];

		   

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[15];

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[16];

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[17];

		   

		   document.getElementById("esiemplor<?php echo $fetch->id;?>").value= info[15];

		   document.getElementById("esiemploryrly<?php echo $fetch->id;?>").value= info[16];

		   document.getElementById("esiemploryrly1<?php echo $fetch->id;?>").value= info[17];

		   

		   document.getElementById("ptax<?php echo $fetch->id;?>").value= info[18];

		   document.getElementById("ptaxyrly<?php echo $fetch->id;?>").value= info[19];

		   

		   document.getElementById("ttldeductn<?php echo $fetch->id;?>").value= info[20];

		   document.getElementById("ttldeductnyrly<?php echo $fetch->id;?>").value= info[21];

		   

		   document.getElementById("ntsal<?php echo $fetch->id;?>").value= info[22];

		   document.getElementById("ntsalyrly<?php echo $fetch->id;?>").value= info[23];

		   

		   document.getElementById("ctc<?php echo $fetch->id;?>").value= info[24];

		   document.getElementById("ctcyrly<?php echo $fetch->id;?>").value= info[25];

		   

		   document.getElementById("intrmyrly<?php echo $fetch->id;?>").value= info[26];

		   

		   document.getElementById("ltayrly<?php echo $fetch->id;?>").value= info[27];

		   

		   document.getElementById("retentionyrly<?php echo $fetch->id;?>").value= info[28];

		   

		   document.getElementById("gratuityyrly<?php echo $fetch->id;?>").value= info[29];

		   

		   document.getElementById("ttlanulctc<?php echo $fetch->id;?>").value= info[30];

		   

		   document.getElementById("ttlanulctc1<?php echo $fetch->id;?>").value= info[31];



              // alert(str);



          }



        });

	} 

	/*else if(y == ''){

		alert("Please Enter CTC");

	}

	else if(g == ''){

		alert("Please enter Basic");

	}*/

	



});

	});

</script>



<script>

	$(document).ready(function(){

	$('#consolidted<?php echo $fetch->id;?>'). on('change', function() {

	//alert("hii");

	

	var x = document.getElementById("consolidted<?php echo $fetch->id;?>").value;

	//alert(x);

	var y = document.getElementById("fnlsal<?php echo $fetch->id;?>").value;

	var g = document.getElementById("basic<?php echo $fetch->id;?>").value;

	var a = document.getElementById("appntd_fr<?php echo $fetch->id; ?>").value;

	var h = document.getElementById("hra<?php echo $fetch->id; ?>").value;

	var c = document.getElementById("ca<?php echo $fetch->id; ?>").value;

	var m = document.getElementById("ma<?php echo $fetch->id; ?>").value;

	if(y != '' && g != ''){

		$.ajax({



          url:"get_gross_salary.php",



          data:{consoidt:x, basic:g, ctc:y, appoindfr:a, appoindfr:a, hra:h, ca:c, ma:m},



          type:'POST',



          success:function(response) {



            var resp = $.trim(response);



            var str = resp;



            var info = str.split("*");



           



           document.getElementById("gross<?php echo $fetch->id;?>").value = info[0];

		   document.getElementById("incentv<?php echo $fetch->id;?>").value = info[1];

		   document.getElementById("spal<?php echo $fetch->id;?>").value = info[2];

            //document.getElementById("repo_person").value = empinfo[1];

		   document.getElementById("incentvyrly<?php echo $fetch->id;?>").value= info[3];

		   document.getElementById("spalyrly<?php echo $fetch->id;?>").value= info[4];

              // alert(str);

		   document.getElementById("grossyrly<?php echo $fetch->id;?>").value= info[5];

		   

		   document.getElementById("pfempyrly1<?php echo $fetch->id;?>").value= info[6];	

		   document.getElementById("pfemp<?php echo $fetch->id;?>").value= info[7];	

		   document.getElementById("pfempyrly<?php echo $fetch->id;?>").value= info[8];

		   

		   document.getElementById("pfemplor<?php echo $fetch->id;?>").value= info[9];

		   document.getElementById("pfemploryrly<?php echo $fetch->id;?>").value= info[10];

		   document.getElementById("pfemploryrly1<?php echo $fetch->id;?>").value= info[11];

		   

		   document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[12];

		   document.getElementById("esiempyrly<?php echo $fetch->id;?>").value= info[13];

		   document.getElementById("esiempyrly1<?php echo $fetch->id;?>").value= info[14];

		   

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[15];

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[16];

		   //document.getElementById("esiemp<?php echo $fetch->id;?>").value= info[17];

		   

		   document.getElementById("esiemplor<?php echo $fetch->id;?>").value= info[15];

		   document.getElementById("esiemploryrly<?php echo $fetch->id;?>").value= info[16];

		   document.getElementById("esiemploryrly1<?php echo $fetch->id;?>").value= info[17];

		   

		   document.getElementById("ptax<?php echo $fetch->id;?>").value= info[18];

		   document.getElementById("ptaxyrly<?php echo $fetch->id;?>").value= info[19];

		   

		   document.getElementById("ttldeductn<?php echo $fetch->id;?>").value= info[20];

		   document.getElementById("ttldeductnyrly<?php echo $fetch->id;?>").value= info[21];

		   

		   document.getElementById("ntsal<?php echo $fetch->id;?>").value= info[22];

		   document.getElementById("ntsalyrly<?php echo $fetch->id;?>").value= info[23];

		   

		   document.getElementById("ctc<?php echo $fetch->id;?>").value= info[24];

		   document.getElementById("ctcyrly<?php echo $fetch->id;?>").value= info[25];

		   

		   document.getElementById("intrmyrly<?php echo $fetch->id;?>").value= info[26];

		   

		   document.getElementById("ltayrly<?php echo $fetch->id;?>").value= info[27];

		   

		   document.getElementById("retentionyrly<?php echo $fetch->id;?>").value= info[28];

		   

		   document.getElementById("gratuityyrly<?php echo $fetch->id;?>").value= info[29];

		   

		   document.getElementById("ttlanulctc<?php echo $fetch->id;?>").value= info[30];

		   

		   document.getElementById("ttlanulctc1<?php echo $fetch->id;?>").value= info[31];



              // alert(str);



          }



        });

	} 

	/*else if(y == ''){

		alert("Please Enter CTC");

	}

	else if(g == ''){

		alert("Please enter Basic");

	}*/

	



});

	});

</script>



<?php if($fetch->req_raise == "Pending"){?>					  

	<tr> 



								<td colspan='12'>



									<table class="table table-striped" id="showdetail<?php echo $fetch->id; ?>" border='5' bordercolor="darkred">



									<tr>



									<td colspan='17'>



									<form name="req_raise" method="post">

									

									    <input type="hidden" name="req_raise_id" value="<?php echo $fetch->id; ?>"> 

										

										<div class="col-lg-12">



                                            <div class="col-lg-3">



												<div class="form-group">



                                              	<label for="reqname">Name</label>

											    <input type="text" name="reqname" id="reqname<?php echo $fetch->id;?>" class="form-control" value="<?php echo $fetchdata->per_name?>" readonly>

												</div>



										    </div>



										    <div class="col-lg-3">



											    <div class="form-group">



											    <label for="post">Post</label>

												<input type="text" name="reqpost" id="reqpost<?php echo $fetch->id;?>" class="form-control" value="<?php echo $fetchdata->apply_pos?>" readonly>

												

											    </div>



											</div>



											<div class="col-lg-3">



				                                <div class="form-group">

												

													<label for="department">Department</label>

													<?php 

													$deptqry = mysqli_query($con , "SELECT x.dept_name, x.id FROM `hr_department` x, `hr_onboarding_cvshortlisting_walkin_merge` y WHERE x.id = y.dept AND y.id = '$fetchdata->id'");

													$deptq = mysqli_fetch_object($deptqry);

													?>

													<select name="reqdept" id="reqdept"  class="form-control" readonly>

													<?php echo '<option value="'. $deptq->id .'">'. $deptq->dept_name .'</option> ';?>

													</select>	



				                                </div>

											</div>

											

											<div class="col-lg-3">



				                                <div class="form-group">

												

				                                <label for="location">Location</label>

												<?php 

												$lctnqry = mysqli_query($con , "SELECT x.lname, x.id FROM `hr_location` x, `hr_onboarding_cvshortlisting_walkin_merge` y WHERE x.id = y.loctn AND y.id = '$fetchdata->id'");

												$lctnq = mysqli_fetch_object($lctnqry);

												?>

												<select name="reqlocn" id="reqlocn<?php echo $fetch->id;?>"  class="form-control" readonly>

												<?php echo '<option value="'. $lctnq->id .'">'. $lctnq->lname .'</option> ';?>

												</select>

												</div>

											</div>

				                            



									</div>

									<div class="col-lg-12">

										<div class="col-lg-3">

												<div class="form-group">

												<label for="exp_sal">Expected Salary</label>

												<input type="text" name="expsal" id="expsal<?php echo $fetch->id;?>" class="form-control" value="<?php echo $fetchdata->exp_sal?>" readonly onkeypress="javascript: return isNumber(event);">    

												</div>

												<input type="hidden" id="ftchid" name="ftchid" value="<?php echo $fetchdata->id?>">

										</div>

										

										<div class="col-lg-3">

												<div class="form-group">

												

				                                <label for="fnl_sal">Final CTC</label>

												<input type="text" name="fnlsal" id="fnlsal<?php echo $fetch->id;?>" class="form-control" placeholder="Enter" required onkeypress="javascript: return isNumber(event);" onkeyup="checkData();">    

												</div>

										</div>

										<div class="col-lg-3">

											<div class="form-group">

												<label for="joining_date">Joining Date</label>

													<div class='input-group date' id='datepicker3<?php echo $fetch->id; ?>'>

													<input type="text" name="new_joiningdt" id="new_joiningdt" placeholder="YYYY-MM-DD" required class="form-control" autocomplete="off" placeholder="Joining Date">

													<span class="input-group-addon">

													  <span class="glyphicon glyphicon-calendar"></span>

													</span>

													</div>

											</div>

										</div>

										<div class="col-lg-3">

											<div class="form-group">

												<label for="appointed_for">Appointed For</label>

												<select name="appntd_fr" id="appntd_fr<?php echo $fetch->id;?>" class="form-control" required>

												<option value="">--Select--</option>

												<option value="Office">Office</option>

												<option value="Site">Site</option>

												</select>

											</div>	

										</div>

									</div>

									<div class="col-lg-12">

										<div class="col-lg-3">

											<div class="form-group">

												<label for="consolidate">Consolidated or Not</label>

												<select name="consolidted" id="consolidted<?php echo $fetch->id;?>" class="form-control" required>

												<option value="">--Select--</option>

												<option value="Yes">Yes</option>

												<option value="No">No</option>

												</select>

											</div>

										</div>

									</div>	

									</div>

									<br><br>

									<p><center><b style="color:green;"><u>SALARY COMPONENTS</u></b></center></p><br>	

									<center>

									<table class="salcomptbl">

									    <tr>

											<td class="salcomp">

											</td>

											<td class="salcomp" style="padding-left: 53px;">

											MONTHLY

											</td>

											<td class="salcomp" style="padding-left: 53px;">

											YEARLY

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>BASIC</b>

											</td>

											<td class="salcomp">

											<input type="text" name="basic" id="basic<?php echo $fetch->id;?>" class="form-control" placeholder="Enter" required onkeypress="javascript: return isNumber(event);" onkeyup="checkData();">

											</td>

											<td class="salcomp">

											<input type="text" name="basicyrly" id="basicyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>HRA</b>

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" placeholder="Enter" name="hra" id="hra<?php echo $fetch->id;?>" class="form-control" required> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="hrayrly" id="hrayrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>CA</b>

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ca" placeholder="Enter" id="ca<?php echo $fetch->id;?>" class="form-control" required onkeypress="javascript: return isNumber(event);"> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="cayrly" id="cayrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>MA</b>

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ma" placeholder="Enter" id="ma<?php echo $fetch->id;?>" class="form-control" required onkeypress="javascript: return isNumber(event);"> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="mayrly" id="mayrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>INCENTIVE</b>

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="incentv" id="incentv<?php echo $fetch->id;?>" class="form-control" readonly> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="incentvyrly" id="incentvyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>SPECIAL ALLOWANCES</b>

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="spal" id="spal<?php echo $fetch->id;?>" class="form-control" readonly> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="spalyrly" id="spalyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>GROSS SALARY</b>

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="gross" id="gross<?php echo $fetch->id;?>" class="form-control" readonly> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="grossyrly" id="grossyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr><td colspan="3" style="padding-top:5px;"><center><b style="color:red;"><u>DEDUCTIONS</u></b></center></td></tr><br>	

										<tr>

											<td class="salcomp">

											<b>PF(EMPLOYEES CONTRIBUTION)</b>

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="pfemp" id="pfemp<?php echo $fetch->id;?>" class="form-control" readonly> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="pfempyrly" id="pfempyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

											<td><input type="text" name="pfempyrly1" id="pfempyrly1<?php echo $fetch->id;?>" class="form-control" readonly></td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>PF(EMPLOYER CONTRIBUTION)</b>

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="pfemplor" id="pfemplor<?php echo $fetch->id;?>" class="form-control" readonly> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="pfemploryrly" id="pfemploryrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

											<td><input type="text" name="pfemploryrly1" id="pfemploryrly1<?php echo $fetch->id;?>" class="form-control" readonly></td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>ESI(EMPLOYEES CONTRIBUTION)</b>

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="esiemp" id="esiemp<?php echo $fetch->id;?>" class="form-control" readonly> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="esiempyrly" id="esiempyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

											<td><input type="text" name="esiempyrly1" id="esiempyrly1<?php echo $fetch->id;?>" class="form-control" readonly></td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>ESI(EMPLOYER CONTRIBUTION)</b>

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="esiemplor" id="esiemplor<?php echo $fetch->id;?>" class="form-control" readonly> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="esiemploryrly" id="esiemploryrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

											<td><input type="text" name="esiemploryrly1" id="esiemploryrly1<?php echo $fetch->id;?>" class="form-control" readonly></td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>PROFESSIONAL TAX</b></td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ptax" id="ptax<?php echo $fetch->id;?>" class="form-control" readonly> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ptaxyrly" id="ptaxyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>TOTAL DEDUCTIONS</b></td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ttldeductn" id="ttldeductn<?php echo $fetch->id;?>" class="form-control" readonly> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ttldeductnyrly" id="ttldeductnyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>NET SALARY PAYABLE</b></td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ntsal" id="ntsal<?php echo $fetch->id;?>" class="form-control" readonly> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ntsalyrly" id="ntsalyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>CTC</b></td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ctc" id="ctc<?php echo $fetch->id;?>" class="form-control" readonly> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ctcyrly" id="ctcyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>INTERIM ANNUAL BONUS</b></td>

											<td class="salcomp" style="padding-top:5px;">

											<!--<input type="text" name="intrm" id="intrm<?php //echo $fetch->id;?>" class="form-control" readonly>--> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="intrmyrly" id="intrmyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>LTA</b></td>

											<td class="salcomp" style="padding-top:5px;">

											<!--<input type="text" name="lta" id="lta<?php echo $fetch->id;?>" class="form-control" readonly>--> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ltayrly" id="ltayrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>RETENTION BONUS</b></td>

											<td class="salcomp" style="padding-top:5px;">

											<!--<input type="text" name="retention" id="retention<?php //echo $fetch->id;?>" class="form-control" readonly>--> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="retentionyrly" id="retentionyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>GRATUITY</b></td>

											<td class="salcomp" style="padding-top:5px;">

											<!--<input type="text" name="gratuity" id="gratuity<?php //echo $fetch->id;?>" class="form-control" readonly>--> 

											</td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="gratuityyrly" id="gratuityyrly<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

										</tr>

										<tr>

											<td class="salcomp">

											<b>TOTAL ANNUAL CTC</b></td>

											<td class="salcomp" style="padding-top:5px;">

											<input type="text" name="ttlanulctc" id="ttlanulctc<?php echo $fetch->id;?>" class="form-control" readonly>

											</td>

											<td class="salcomp" style="padding-top:5px;"><b>

											<input type="text" name="ttlanulctc1" id="ttlanulctc1<?php echo $fetch->id;?>" class="form-control" readonly></b>

											</td>

										</tr>

										



									</table>

									</center>

									

									<input type="submit" name="sbmtenqry" id="sbmtenqry<?php echo $fetch->id;?>" value="Submit" class="btn btn-success mr-2">

									<button id="cmessage<?php echo $fetch->id; ?>" class="btn btn-danger mr-2"><strong>Close</strong></button>	



									</form>



												</td>

									</tr>



									</table> 



								</td>			



 </tr> 

<?php } ?>

	

		<?php $i++; 

				  } ?>

				  

				 <?php //Error Message For Record Not Found.  

				if(isset($Error_message))    

				{  

			echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";    

			}?>  

				</tbody>			

			   </table>

			   <?php //Displaying Pagination. 

			 if(!isset($_GET['fname']) && !isset($_GET['frmdate']))    

			 {   

		 echo $pagination;    

		 }?>

		 </tbody>								 										 	

			 

		</table>

		</div><!-- /.table-responsive -->

		</div><!-- panel body ends-->

		</div> 

		</div>            

		</div><!-- /row ends here -->        

		</div>        <!-- /#page-wrapper -->

		<?php require_once('../footer.php'); ?>   

		</div><!-- /#wrapper --> <!-- Metis Menu Plugin JavaScript -->        

		<script src="../js/metisMenu.min.js"></script>        <!-- Custom Theme JavaScript -->        

		<script src="../js/startmin.js"></script>

		</body>

		</html>