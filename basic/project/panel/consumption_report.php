<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['reqsbmt'])) // Add query
{
	$project_name = mysqli_real_escape_string($con,$_POST['project_name']);
	//$site_name = $_POST['site_name'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(100000,999999);

	$query = "INSERT INTO `prj_consumption_report_project` (`project_name`,  `created_on`, `status`, `unique_id`) VALUES ('$project_name', '$created_on', '1', '$random')";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$subw = count($_POST['sub_work']);

		for($i=0; $i < $subw ; $i++) { 

	        $sub_work = mysqli_real_escape_string($con, $_POST['sub_work'][$i]);
	        $material_name = mysqli_real_escape_string($con, $_POST['material_name'][$i]);
			$uom = $_POST['uom'][$i];
			$supplier = $_POST['supplier'][$i];
			$quantity =$_POST['quantity'][$i];
			$tech_spec = $_POST['tech_spec'][$i];
			$use_material_qty = $_POST['use_material_qty'][$i];
			$damage_material_qty = $_POST['damage_material_qty'][$i];
			$total_consumption_qty = $_POST['total_consumption_qty'][$i];
			

			$new_query = "INSERT INTO `prj_consumption_report_details` (`sub_work`, `material_name` , `uom`, `supplier`, `quantity`, `tech_spec`, `use_material_qty`, `damage_material_qty`, `total_consumption_qty`, `unique_id`, `status`, `created_on`) VALUES ('$sub_work', '$material_name' , '$uom', '$supplier', '$quantity', '$tech_spec', '$use_material_qty', '$damage_material_qty', '$total_consumption_qty', '$random', '1', '$created_on')"; 

	    	$new_sql = mysqli_query($con, $new_query);
		}
	}

	if ($sql) {
		$msg="Consumption Report Submitted Successfully.";
		header( "refresh:3;url=view_orders.php" );
	}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Consumption Report "; } else { echo "Consumption Report :" ;} ?> Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}

			th{
				text-align: center;
			}
		</style>
		
		<!-- Calendar -->
			<script type="text/javascript" src="../../calendar/datepicker.js"></script>
			<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
		<!-- //Calendar -->
				
		<!--Clock-->
			<script src="../../js/clock.js" type="text/javascript"></script>
		<!--//Clock-->
		<script>
			$(document).ready(function() { 
			  startclock ();
			})
		</script>

		<script>
		    $(document).ready(function() {
		      $("#sub_id").change(function() { 
		        var site_id = $(this).val();
		        var pr_id = $("#project_name").val();
		        if(site_id != "") {
		          $.ajax({
		           url:"getbom_report.php", 
		            data:{site_id:site_id,prj:pr_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#deid").html(resp);
		            }
		          });
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#project_name").change(function() { 
		        var project_id = $(this).val();
		        if(project_id != "") {
		          $.ajax({
		            url:"getsub_co.php",
		            data:{p_id:project_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#sub_id").html(resp);
		            }
		          });
		        }
		      });
		    });
		</script>


		<script>
			// Form Validation
			$(document).ready(function(){
				
			$("#reqsbmt").click(function(){
			
			var project_name = $('#project_name').val();	
			var use_material_qty = $("#use_material_qty").val();
			var damage_material_qty = $("#damage_material_qty").val();
			var total_consumption_qty = $("#total_consumption_qty").val();

			//sDate = new Date(sdate); // For validating which date is greater than.
			//cDate = new Date(cdate); // For validating which date is greater than.

			// Checking for Blank Fields.
			if( project_name ==''){
			$('#project_name').css("border","2px solid #ec1313");
			alert("Select Project Name");
			$('#project_name').focus();
			return false;
			}
			else if( use_material_qty ==''){
			$('#project_name').css("border","1px solid #D3D3D3")

			$('#use_material_qty').css("border","2px solid #ec1313");
			alert("Enter Use Material Quantity");
			$('#use_material_qty').focus();
			return false;
			}
			else if( damage_material_qty ==''){
			$('#project_name,#use_material_qty').css("border","1px solid #D3D3D3");

			$('#damage_material_qty').css("border","2px solid #ec1313");
			alert("Enter Damage Material Quantity");
			$('#damage_material_qty').focus();
			return false;
			}
			else if( total_consumption_qty ==''){
			$('#project_name,#use_material_qty,#damage_material_qty').css("border","1px solid #D3D3D3");

			$('#total_consumption_qty').css("border","2px solid #ec1313");
			alert("Enter Total Consumption Quantity");
			$('#total_consumption_qty').focus();
			return false;
			}
			
			else {
				return true;
			}

			});
			});

		</script>
   	</head>

    <body>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Consumption Report Details :"; } else { echo "Consumption Report :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the consumption report form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:location.href="view_orders.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
                    <legend><h5><b>Consumption Report Form:</b></h5></legend>
					
					<div class="col-lg-12">
						<div class="col-lg-4">
	                    	<?php
								$sel = "SELECT DISTINCT y.pname,x.project_name from `prj_order` x, `prj_project` y  WHERE x.project_name = y.id AND x.status= '1'";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="project_id">Project Name</label>
								<select name="project_name" id="project_name" class="form-control">
							  		<option value="">Select Project Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['project_name'] ."'>" . $row['pname']."</option>";
									} ?>
								</select>
							</div>
						</div>

						<div class="col-lg-4">
							<div class="form-group">
								<label for="sub_id">Sub Project Name</label>
								<select name="sub_id" id="sub_id" class="form-control">
									<option value="">Select Sub Project</option>
								</select>
							</div>
						</div>
					</div>
				</fieldset>

				<fieldset id="deid">
							
					<div class="deid" id="deid">
								
					</div>
				</fieldset><br>

				<div class="col-lg-12">
				   <input type="submit" name="reqsbmt" id="reqsbmt"
				   value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
				</div>                              
			</form>

				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
        
        <script>
			 $(function() 
			 { 
			      $( "#datepicker" ).datepicker({
			      changeMonth:true,
			      changeYear:true,
			      yearRange:"-100:+0",
			      dateFormat:"dd MM yy"
			     });
			 });
		</script>
    </body>
</html>
