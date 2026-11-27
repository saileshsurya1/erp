<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<!-- 
::Page Nomenclature::

# Module Name: HR Module <Module name for which is it used>
# Page Name: leave_rpt.php <self page name>
# About Page: This page is used for fetching data according to organization and office/project.
        
# Creation By: Smita Mishra <who created the page>
# Creation Date: 2021-08-03<page creation date>approx.

# Modification By: Smita Mishra <who recently modified this page>
# Modification Date: 2021-08-19 <page modification date>

# Linked Page(s): suryainternational_ofc.php<pages name that link with this page>
# Database Tables: hr_employee_service_register, prj_organisation, mstr_emp<tables name that link with this page>

-->


<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage Leave Report: Suryam Group</title>

		<style>
		#abd:active {
			background: red !important;
			}
		#rdobtn{
			background-color: #1519971f;
			border-radius: 35px;
			text-align: center;
			width: 26%;
			box-shadow: 2px 1px 2px 1px;
		}	
		
		.yranimate {
		  background-color: white;
		  animation-name: example;
		  animation-duration: 2s;
		}
		@keyframes example {
	  from {background-color: lightgrey;}
	  to {background-color: #ccc;}
	}
		
		
		</style>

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
		<!--<link href="../css/dataTables/dataTables.bootstrap.css" rel="stylesheet" type="text/css">
		<link href="../css/dataTables/dataTables.responsive.css" rel="stylesheet" type="text/css">-->	
		<!-- Data tables cdn-->
		
		<!--<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>-->
		
		<!-- //cdn -->
		<script src="../js/dataTables/jquery.dataTables.min.js"></script>
		<script src="../js/dataTables/dataTables.bootstrap.min.js"></script>
		<!--Clock-->

		<script src="../js/clock.js" type="text/javascript"></script>

		<!--//Clock-->
				
		<script>
		  if ( window.history.replaceState ) {
				window.history.replaceState( null, null, window.location.href );
			}
		</script>		
				

		<script>
		$(document).ready(function() { 

		  startclock ();

		});
		</script>

		<script>
		/*$(window).on('beforeunload', function() {
			alert("hey");
		  $(window).on('unload', function() {
			window.location.href = 'leave_rpt.php';
		  });

		  return 'Not an empty string';
		});*/
		</script>

		<script type="text/javascript">
			$(document).ready(function() {
				$("#lv").change(function () {
					document.getElementById("loctn").value='';
					//$("#slct1").prop('checked', false);
					$('input[id="slct1"]:checked').prop("checked", false);
					$('#show_data').html('');
					//alert("hi smit");
					if ($(this).val() !== "") {
						$("#showradiobtn").show();
						
						//$("#intrvw1").prop('checked', false);
					}
					else {
						$("#showradiobtn").hide();
						$("#ofcdiv").hide();
						$("#prjdiv").hide();
					}
					
				});
			});
		</script>
        
		<!--To fetch data organization wise by sending organization id as a data variable to the given URL @start-->
		<script>
		$(document).ready(function() {
				//alert("hi");
			$("[id='slct1']").click(function(){
			var slctval = document.getElementById("lv").value;
			//alert(slctval);
			var loctn = document.getElementById("loctn").value;
					if(($(this).val() == "office") && (slctval != "") && (loctn == "")){
					$.ajax({
					url:"suryainternational_ofc.php",
					type:'GET',
					data:{"myData":slctval},
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
					
			});
			});
		</script>
		<!--To fetch data organization wise by sending organization id as a data variable to the given URL @end-->
		
		<!--To fetch data organization wise by sending organization id as a data variable to the given URL @start-->
		<script>
			$(document).ready(function() {
			$("[id='loctn']").change(function(){
			//var type = document.getElementById("slct1").value;
			var type = $("input:radio[name='chkoption']:checked").val();
			var org = document.getElementById("lv").value;
			var loctnn = $(this).val();
					if((type == "office") && (org != "") && (loctnn != "")){		
					$.ajax({
					url:'locationwise_ofc.php',
					data:{type:type,loctnn:loctnn,org:org},
					type:'GET',
					success:function(data) {
					  $('#show_data').html(data);
					  //alert(data);
					}
					});
					}
			});
			});
		</script>
		<!--To fetch data organization wise by sending organization id as a data variable to the given URL @start-->
		<script type="text/javascript">
				$(document).ready(function() {
				  $("[id='slct1']").click(function(){
					  var gtval = $("input:radio[name='chkoption']:checked").val();
					  if(gtval == "office"){
						  $("#ofcdiv").show();
						  $("#prjdiv").hide();
					  }else if(gtval == "project"){
						$("#ofcdiv").hide();
						$("#prjdiv").show();  
					  }
					
				  });
				});
		</script>
		<script>
			/*$(document).ready(function() {
				alert("hi");
			$("[id='slct1']").click(function(){
			var slctval = document.getElementById("lv").value;
			var loctn = document.getElementById("loctn").value;
					if(($(this).val() == "office") && (slctval == "1") && (loctn == "")){		
					$.ajax({
					url:"suryainternational_ofc.php",
					type:'GET',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
			});
			});*/
		</script>

		<script>
			/*$(document).ready(function() {
			$("[id='slct1']").click(function(){
			var slctval = document.getElementById("lv").value;
			var loctn = document.getElementById("loctn").value;
					if(($(this).val() == "project") && (slctval == "1") && (loctn == "")){		
					$.ajax({
					url:"suryainternational_prjct.php",
					type:'GET',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
			});
			});*/
		</script>

		<script>
			/*$(document).ready(function() {
			$("[id='slct1']").click(function(){
			var slctval = document.getElementById("lv").value;
			var loctn = document.getElementById("loctn").value;
					if(($(this).val() == "office") && (slctval == "2") && (loctn == "")){		
					$.ajax({
					url:"suryainterpvtltd_ofc.php",
					type:'GET',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
			});
			});*/
		</script>

		<script>
			/*$(document).ready(function() {
			$("[id='slct1']").click(function(){
			var slctval = document.getElementById("lv").value;
			var loctn = document.getElementById("loctn").value;
					if(($(this).val() == "project") && (slctval == "2") && (loctn == "")){		
					$.ajax({
					url:"suryainterpvtltd_prjct.php",
					type:'GET',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
			});
			});*/
		</script>

		<script>
			/*$(document).ready(function() {
			$("[id='slct1']").click(function(){
			var slctval = document.getElementById("lv").value;
			var loctn = document.getElementById("loctn").value;
					if(($(this).val() == "office") && (slctval == "3") && (loctn == "")){		
					$.ajax({
					url:"suryaindustries_ofc.php",
					type:'GET',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
			});
			});*/
		</script>

		<script>
			/*$(document).ready(function() {
			$("[id='slct1']").click(function(){
			var slctval = document.getElementById("lv").value;
			var loctn = document.getElementById("loctn").value;
					if(($(this).val() == "project") && (slctval == "3") && (loctn == "")){		
					$.ajax({
					url:"suryaindustries_prjct.php",
					type:'GET',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
			});
			});*/
		</script>

		<script>
			/*$(document).ready(function() {
			$("[id='slct1']").click(function(){
			var slctval = document.getElementById("lv").value;
			var loctn = document.getElementById("loctn").value;
					if(($(this).val() == "office") && (slctval == "4") && (loctn == "")){		
					$.ajax({
					url:"suryaintenterprise_ofc.php",
					type:'GET',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
			});
			});*/
		</script>

		<script>
			/*$(document).ready(function() {
			$("[id='slct1']").click(function(){
			var slctval = document.getElementById("lv").value;
			var loctn = document.getElementById("loctn").value;
					if(($(this).val() == "project") && (slctval == "4") && (loctn == "")){		
					$.ajax({
					url:"suryaintenterprise_prjct.php",
					type:'GET',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
			});
			});*/
		</script>

		<script>
			/*$(document).ready(function() {
			$("[id='loctn']").change(function(){
			//var type = document.getElementById("slct1").value;
			var type = $("input:radio[name='chkoption']:checked").val();
			//alert (type);
			var org = document.getElementById("lv").value;
			var loctnn = $(this).val();
					if((type == "project") && (org != "") && (loctnn != "")){		
					$.ajax({
					url:'locationwise_prjct.php',
					data:{type:type,loctnn:loctnn,org:org},
					type:'POST',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
					
					
			});
			});*/
		</script>

		<!-- checking radio btn after selecting loction once -->
		<script>
			/*$(document).ready(function() {
			$("[id='slct1']").click(function(){
			var type = $("input:radio[name='chkoption']:checked").val();	
			var org = document.getElementById("lv").value;
			var loctnn = document.getElementById("loctn").value;
					if((type == "project") && (org != "") && (loctnn !="")){		
					$.ajax({
					url:'locationwise_prjct.php',
					data:{type:type,loctnn:loctnn,org:org},
					type:'POST',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
					else if((type == "office") && (org != "") && (loctnn !="")){
					$.ajax({
					url:'locationwise_ofc.php',
					data:{type:type,loctnn:loctnn,org:org},
					type:'POST',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});	
					}
			});
			});*/
		</script>

		<script>
			/*$(document).ready(function() {
			$("[id='slct1']").click(function(){
			var type = $("input:radio[name='chkoption']:checked").val();	
			var org = document.getElementById("lv").value;
			var loctnn = document.getElementById("loctn").value;
					if(type == "office") && (org != "") && (loctnn !="")){		
					$.ajax({
					url:'locationwise_ofc.php',
					data:{type:type,loctnn:loctnn,org:org},
					type:'POST',
					success:function(data) {
					  $('#show_data').html(data);
					}
					});
					}
			});
			});*/
		</script>
<!-- checking radio btn after selecting loction once -->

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

						<div id="headr" style="padding-left: 27px"><h4 class="page-header">Leave Management Report</h4></div>
						<!--<div id="headr1" style="display:none;"><h4 class="page-header">Manage Interview(1st Round)</h4></div>
						<div id="headr2" style="display:none;"><h4 class="page-header">Manage Interview(2nd Round)</h4></div>
						<div id="headr3" style="display:none;"><h4 class="page-header">Manage Interview(3rd Round)</h4></div>-->
						<div class="col-lg-4" style="padding-bottom:7px;padding-left: 25px;">
						
							<select name="lv" id="lv" class="form-control" style="border: 2px solid #ccc;border-radius: 12px;">
												<option value="">--Select Organisation--</option>
												
												<?php
												$qry = mysqli_query($con, "SELECT * FROM prj_organisation WHERE `status`='1' AND `id` != 0 ");
												while ($resu = mysqli_fetch_object($qry))

														{

															echo '<option value="'. $resu->id .'">'. $resu->organisation .'</option> ';

														}
												?>
							</select>
					 
						</div>
						
						<div class="col-lg-4" style="padding-bottom:7px;display:none;" id="ofcdiv">
						
							<select name="loctn" id="loctn" class="form-control" style="border: 2px solid #ccc;border-radius: 12px;">
												<option value="">--Select Location--</option>
												
												<?php
												$qry = mysqli_query($con, "SELECT * FROM hr_location WHERE `status`='1' AND id != '0' AND loc_type='office'");
												while ($resu = mysqli_fetch_object($qry))

														{

															echo '<option value="'. $resu->id .'">'. $resu->lname .'</option> ';

														}
												?>
							</select>
					 
						</div>
						
						<div class="col-lg-4" style="padding-bottom:7px;display:none;" id="prjdiv">
						
							<select name="loctn" id="loctn" class="form-control" style="border: 2px solid #ccc;border-radius: 12px;">
												<option value="">--Select Location--</option>
												
												<?php
												$qry = mysqli_query($con, "SELECT * FROM hr_location WHERE `status`='1' AND id != '0' AND loc_type='project'");
												while ($resu = mysqli_fetch_object($qry))

														{

															echo '<option value="'. $resu->id .'">'. $resu->lname .'</option> ';

														}
												?>
							</select>
					 
						</div>
						<div class="col-lg-2 yranimate" style="padding: 3px;border: 2px solid grey;width: 12%;border-radius: 6px;color:red;box-shadow: 2px 2px 2px red;margin-left:10%;position:absolute;left:67%">   
						<b><i>YEAR:</i></b> 
						<?php
						//in case if start year is april(financial year) else start year is january, else as entered
						if (date('m') > 3) {
							$year = date('Y')."-".(date('Y') +1);
						}
						else {
							$year = (date('Y')-1)."-".date('Y');
						}
						echo "<b>" .$year. "</b>"; // 2015-2016
						?>
						
						</div>
						
					    <div class="col-lg-2" style="padding-bottom: 10px;position:absolute;left:89%">
										<form method="post" class="form-inline" action="leave_sheet_rpt_ofc.php"> 
												<input type="submit" name="leave_report" value="Download" style="width:66%; height:31px; text-shadow:0 0 black;border-radius: 20px;background-color: #95acc1;"> 
										</form> 
						</div>
						
                    </div>
					<div class="col-lg-12" id="showradiobtn" style="display:none;padding-top:10px;padding-left: 25px;">
					<div class="col-lg-8" style="padding-bottom:7px;padding-right: 122px;">
					<div class="col-lg-4" id='rdobtn'>
					<input type="radio" id="slct1" name="chkoption" value="office">
					<label for="office">From Office</label><br>
					</div>
					<div class="col-lg-4" id='rdobtn' style="margin-left:10px;">
					<input type="radio" id="slct1" name="chkoption" value="project" disabled>
					<label for="project">From Project</label><br>
					</div>
					</div>
					</div>

                    <!-- /.col-lg-12 -->
				<?php if(isset($msg)) { echo $msg; } ?>
				
            </div>
			
			
			<!--<div id="walkin_1strnd" style="display:none;">wwww1</div>
			<div id="walkin_2ndrnd" style="display:none;">wwww2</div>
			<div id="walkin_3rdrnd" style="display:none;">wwww3</div>
			<div id="walkin_hldrjct" style="display:none;">walkin hold reject</div>
			
			<div id="cvshrtlst_2ndrnd" style="display:none;">test1</div>
			<div id="cvshrtlst_3rdrnd" style="display:none;">test2</div>
			<div id="cvshrtlst_hldrjct" style="display:none;">cv shortlisting hold reject</div>-->
			
			
			<div id="show_data" >
            
			</div>	

        </div>

<!-- /row ends here -->



        </div>

        <!-- /#page-wrapper -->



<?php require_once('../footer.php'); ?>



   

<!-- /#wrapper -->





 <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>



</body>

</html>