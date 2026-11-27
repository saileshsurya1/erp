<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['pprsbmt'])) // Add query
{
	$project_name = mysqli_real_escape_string($con,$_POST['project_name']);
	$created_on = date('Y-m-d H:i:s');
	$random = rand(100,10000);

	$query = "INSERT INTO `prj_ppr_project` (`project_name`, `created_on`, `status`, `unique_id`) VALUES ('$project_name', '$created_on', '1', '$random')";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$sub = count($_POST['sub_work']);
		 
		for($i=0; $i < $sub ; $i++)
					{ 

	        $sub_work = mysqli_real_escape_string($con, $_POST['sub_work'][$i]);
	        $work_sequence = mysqli_real_escape_string($con, $_POST['work_sequence'][$i]);
			$sub_work_new = $_POST['sub_work_new'][$i];
			$work_rate = $_POST['work_rate'][$i];
			$days =$_POST['days'][$i];
			$qty = $_POST['qty'][$i];
			$qty_as_per = $_POST['qty_as_per'][$i];
			$manpower_money = $_POST['manpower_money'][$i];
			$machine_money = $_POST['machine_money'][$i];

			$new_query = "INSERT INTO `prj_ppr_subwork` (`sub_work`, `work_sequence`, `sub_work_new` , `work_rate`, `days`, `qty`, `qty_as_per`, `manpower_money`, `machine_money`, `project_id`, `unique_id`, `status`, `created_on`) VALUES ('$sub_work', '$work_sequence', '$sub_work_new' , '$work_rate', '$days', '$qty', '$qty_as_per', '$manpower_money', '$machine_money', '$project_name', '$random', '1', '$created_on')"; 
 			
	   	$new_sql = mysqli_query($con, $new_query);
		


		$man = count($_POST['manpower'.$i]);
		for($k=0; $k < $man ; $k++) {

			$manpower = mysqli_real_escape_string($con, $_POST['manpower'.$i][$k]);
			$manqty = $_POST['manqty'.$i][$k];

			$manquery = mysqli_query($con, "INSERT INTO `prj_ppr_manpower` (`manpower`, `manqty`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`) VALUES ('$manpower', '$manqty', '$project_name', '$sub_work', '$random', '1', '$created_on') ");
		}

		$tool = count($_POST['toolname'.$i]);
		for($m=0; $m < $tool ; $m++) {

			$toolname = mysqli_real_escape_string($con, $_POST['toolname'.$i][$m]);
			$macqty = $_POST['macqty'.$i][$m];

			$macquery = mysqli_query($con, "INSERT INTO `prj_ppr_tools` (`toolname`, `macqty`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`) VALUES ('$toolname', '$macqty', '$project_name', '$sub_work', '$random', '1', '$created_on') ");
		}

		$matname = count($_POST['material_name'.$i]);
		for($n=0; $n < $matname ; $n++) {

			$material_name = $_POST['material_name'.$i][$n];
			$matquantity = $_POST['matquantity'.$i][$n];

			$matrquery = mysqli_query($con, "INSERT INTO `prj_ppr_mat` (`material_name`, `matquantity`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`) VALUES ('$material_name', '$matquantity', '$project_name', '$sub_work', '$random', '1', '$created_on') ");
		}
	} // new
	}

	if ($sql) {
		$msg="Sub Work Planning Added Successfully.";
		// header( "refresh:3;url=view_orders.php" );
	}
}
?>

<?php

	if (isset($_POST['uppprsbmt'])) {
	 	
		$delete1 = mysqli_query($con, "DELETE FROM `prj_ppr_subwork` WHERE `unique_id` = '$_GET[unique]'");
		$delete2 = mysqli_query($con, "DELETE FROM `prj_ppr_manpower` WHERE `unique_id` = '$_GET[unique]'");
		$delete3 = mysqli_query($con, "DELETE FROM `prj_ppr_tools` WHERE `unique_id` = '$_GET[unique]'");
		$delete4 = mysqli_query($con, "DELETE FROM `prj_ppr_mat` WHERE `unique_id` = '$_GET[unique]'");

		$sub = count($_POST['sub_work']);
		 
		for($i=0; $i < $sub ; $i++)
					{ 

	        $sub_work = mysqli_real_escape_string($con, $_POST['sub_work'][$i]);
	        $work_sequence = mysqli_real_escape_string($con, $_POST['work_sequence'][$i]);
			$sub_work_new = $_POST['sub_work_new'][$i];
			$work_rate = $_POST['work_rate'][$i];
			$days =$_POST['days'][$i];
			$qty = $_POST['qty'][$i];
			$qty_as_per = $_POST['qty_as_per'][$i];
			$manpower_money = $_POST['manpower_money'][$i];
			$machine_money = $_POST['machine_money'][$i];

			$new_query = "INSERT INTO `prj_ppr_subwork` (`sub_work`, `work_sequence`, `sub_work_new` , `work_rate`, `days`, `qty`, `qty_as_per`, `manpower_money`, `machine_money`, `project_id`, `unique_id`, `status`, `created_on`) VALUES ('$sub_work', '$work_sequence', '$sub_work_new' , '$work_rate', '$days', '$qty', '$qty_as_per', '$manpower_money', '$machine_money', '$project_name', '$random', '1', '$created_on')"; 
 			
	   	$new_sql = mysqli_query($con, $new_query);
		


		$man = count($_POST['manpower'.$i]);
		for($k=0; $k < $man ; $k++) {

			$manpower = mysqli_real_escape_string($con, $_POST['manpower'.$i][$k]);
			$manqty = $_POST['manqty'.$i][$k];

			$manquery = mysqli_query($con, "INSERT INTO `prj_ppr_manpower` (`manpower`, `manqty`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`) VALUES ('$manpower', '$manqty', '$project_name', '$sub_work', '$random', '1', '$created_on') ");
		}

		$tool = count($_POST['toolname'.$i]);
		for($m=0; $m < $tool ; $m++) {

			$toolname = mysqli_real_escape_string($con, $_POST['toolname'.$i][$m]);
			$macqty = $_POST['macqty'.$i][$m];

			$macquery = mysqli_query($con, "INSERT INTO `prj_ppr_tools` (`toolname`, `macqty`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`) VALUES ('$toolname', '$macqty', '$project_name', '$sub_work', '$random', '1', '$created_on') ");
		}

		$matname = count($_POST['material_name'.$i]);
		for($n=0; $n < $matname ; $n++) {

			$material_name = $_POST['material_name'.$i][$n];
			$matquantity = $_POST['matquantity'.$i][$n];

			$matrquery = mysqli_query($con, "INSERT INTO `prj_ppr_mat` (`material_name`, `matquantity`, `project_id`, `sub_id`, `unique_id`, `status`, `created_on`) VALUES ('$material_name', '$matquantity', '$project_name', '$sub_work', '$random', '1', '$created_on') ");
		}
	} // new

	 } 
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['unique'])) { echo "Update Project Planning :"; } else { echo "Project Planning :" ;} ?> : Suryam Group</title>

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
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>
		
	
 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#pprsbmt").click(function(){
		
	var project_name = $("#project_name").val();

	if( project_name ==''){
	$('#project_name').css("border","1px solid #D3D3D3");

	$('#project_name').css("border","2px solid #ec1313");
	alert("Enter Project Name");
	$('#project_name').focus();
	return false;
	}
	else {
		return true;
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
		           url:"getdistrict.php", 
		            data:{p_id:project_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#did").html(resp);
		            }
		          });
		        } else {
		          $("#did").html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });
		</script>


<script type="text/javascript">
    $(document).ready(function(){
        $(".load").click(function(){
            location.reload(true);
        });
    });
</script>

   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Project Planning :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the project planning report.</span>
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
					<button onClick='javascript:location.href="vw_ppr.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
				<fieldset>
					<div class="col-lg-12">
	                    <div class="col-lg-4">
	                    	<?php if(isset($_GET['plan_id'])){
	                    		$prid = $_GET['plan_id'];
								$sel = "SELECT * from `prj_project` WHERE status= '1' ";
								$res = mysqli_query($con,$sel);

								$new = "SELECT x.* from `prj_project` x, `prj_order` y WHERE y.`project_name` = $prid AND y.`project_name` = x.`id` AND y.`status`= '1' ";
								$ress = mysqli_query($con,$new); 

							}?>

							<div class="form-group">
		                      <label for="project_name">Cost Center</label>
							  	<select name="project_name" id="project_name" class="form-control" required readonly>

							  		<?php
                                    if(isset($_GET['unique'])) { // Only for Update Purpose

                                    	$uid = $_GET['unique'];
                                   		$pname=mysqli_query($con,"SELECT x.*, y.`pname`, y.`id` as prid, z.`id` FROM `prj_ppr_project` x, `prj_project` y, `prj_order` z WHERE x.`unique_id` = $uid AND x.`project_name` = z.`project_name` AND z.`project_name` = y.`id` AND x.`status`='1'");
                                    	$getproject = mysqli_fetch_object($pname);

                                    	echo '<option value="'. $getproject->prid . '">' . $getproject->pname .'</option>';
                                    }
                                ?>
                                	<?php if(!isset($_GET['unique'])){ ?>
							  		<?php while ($row = mysqli_fetch_array($ress)) { 
										 echo "<option value='" . $row['id'] ."'>" . $row['pname']."</option>";
									} }?>
								</select>
		                    </div>
						</div> 
						<?php 
		         			//if(!isset($_GET['unique'])){ ?>
						<!-- <div class="col-lg-2"><br>
							<a class="btn btn-warning load">Get Details</a>
						</div> -->
					<?php// } ?>
					</div>
				</fieldset><br>

				<?php 

					if (isset($_GET['plan_id'])) {
						$id = $_GET['plan_id'];
						$fetch = mysqli_query($con,"SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y WHERE y.`project_name` = $id AND x.`project_id` = y.`project_name` AND x.`status` = '1'");
											
												
						$cnt_rows = mysqli_num_rows($fetch);
					}

					if (isset($_GET['plan_id'])){ 
									for ($i=0; $i < $cnt_rows; $i++) { 

				?>

					<fieldset>
						<legend>
							<h5><b><center>Sub Work Planning</center></b></h5>
						</legend>
					</fieldset>

	<?php
			$sel = "SELECT * from `prj_manpower` WHERE status= '1'";
			$res = mysqli_query($con,$sel);

			$seltool = "SELECT * from `prj_tool` WHERE status= '1'";
			$restool = mysqli_query($con,$seltool);
		?>
			
		
 <script>
	$(document).ready(function() {		
    var max_field      = 10; //Maximum input boxes allowed
	
    var wrap         = $(".fieldGroup<?php echo $i; ?>"); //Fields wrapper
    var add_material      = $(".add<?php echo $i; ?>"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="col-lg-12 fieldGroup newappend"><div class="col-lg-3"><div class="form-group"><label for="manpower">Manpower Skill</label><select name="manpower<?php echo $i; ?>[]" id="manpower" class="form-control"><option value="">Select Manpower</option><?php while ($row = mysqli_fetch_object($res)) { echo '<option value="'.$row->id.'">' . $row->mname .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="manqty">Quantity</label><input type="text" name="manqty<?php echo $i; ?>[]" id="manqty" class="form-control"></div></div><div class="col-lg-2 remove"><div class="form-group remove" id="remove"><br><button id="addrem" class="btn btn-danger btn-xs remove">X</button></div><br></div></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}
    });
   
    $(wrap).on("click",".remove", function(f){ //user click on remove text
        f.preventDefault(); 
		$(this).parent('.newappend').remove(); y--;
    });
	
	
	

});
</script>

<script>
	$(document).ready(function() {		
    var max_field      = 10; //Maximum input boxes allowed
	
    var wrap         = $(".fieldGroups<?php echo $i; ?>"); //Fields wrapper
    var add_material      = $(".adds<?php echo $i; ?>"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="col-lg-12 fieldGroup newappends"><div class="col-lg-3"><div class="form-group"><label for="toolname">Machine & Tool</label><select name="toolname<?php echo $i; ?>[]" id="toolname" class="form-control"><option value="">Select Machine & Tool</option><?php while ($rowtool = mysqli_fetch_object($restool)) { echo '<option value="'.$rowtool->id.'">' . $rowtool->toolname .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="macqty">Quantity</label><input type="text" name="macqty<?php echo $i; ?>[]" id="macqty" class="form-control"></div></div><div class="col-lg-2 removes"><div class="form-group removes" id="remove"><br><button id="addrem" class="btn btn-danger btn-xs removes">X</button></div><br></div></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}
    });
   
    $(wrap).on("click",".removes", function(f){ //user click on remove text
        f.preventDefault(); 
		$(this).parent('.newappends').remove(); y--;
    });
	
	
	

});
</script>

		<script>
		    $(document).ready(function() {
		      $(".sub_work<?php echo $i;?>").change(function() { 
		        var s_id = $(this).val();
		        var p_id = $("#project_name").val();
		        if(s_id != "") {
		          $.ajax({
		           url:"getnewbom.php", 
		            data:{sub_id:s_id, pid:p_id,row_count:<?php echo $i; ?>},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#deid<?php echo $i;?>").html(resp);
		            }
		          });
		        } else {
		          $("#deid<?php echo $i;?>").html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });
		</script>

		<script>
    $(document).ready(function() {
      //$("#project_name").change(function() { 
        var project_id = $("#project_name").val(); 
        if(project_id != "") {
          $.ajax({
            url:"getsubworkppr.php",
            data:{p_id:project_id},
            type:'GET',
            success:function(response) {
              var resp = $.trim(response);			  
              $("[id='sub_work<?php echo $i; ?>']").html(resp);			  
            }
          });
        }
      //});
    });
</script>

<script>
    $(document).ready(function() {
     // $("#project_name").change(function() { 

        var project_id = $("#project_name").val();
        if(project_id != "") {
          $.ajax({
            url:"getsubworkpprnew.php",
            data:{p_id:project_id},
            type:'GET',
            success:function(response) {
              var resp = $.trim(response);			  
              $("[id='sub_work_new<?php echo $i; ?>']").html(resp);			  
            }
          });
        } else {
          $("[id='sub_work_new']<?php echo $i;?>").html("<option value=''>------- Select --------</option>");
        }
     // });
    });
</script>


				<fieldset style="border: 2px dashed black;">
					<div class="col-lg-12" style="margin-top: 12px;margin-bottom: 10px;">
						<div class="col-lg-2" id="sub_work_block">
							<div class="form-group">
								<label for="sub_work">Sub Work</label>
								<select name="sub_work[]" id="sub_work<?php echo $i;?>" class="form-control sub_work<?php echo $i;?>" required>
									<option value="">------</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_sequence">Sub Work Sequence</label>
								<select name="work_sequence[]" id="work_sequence<?php echo $i;?>" class="form-control" required>
									<option value="">Select Sequence</option>
									<option value="Initial">Initial</option>
									<option value="After">After</option>
									<option value="Before">Before</option>
									<option value="Parallel">Parallel</option>
									<option value="Independent">Independent</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2" id="sub_work_block">
							<div class="form-group">
								<label for="sub_work[]">Sub Work</label>
								<select name="sub_work_new[]" id="sub_work_new<?php echo $i;?>" class="form-control">
									<option value="">------</option>
								</select>
							</div>
						</div><div class="col-lg-12"></div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_rate">Planned Work Rate</label>
								<input type="text" name="work_rate[]" id="work_rate<?php echo $i;?>" class="form-control" placeholder="Enter Rate" required>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="days">Days</label>
								<input type="text" name="days[]" id="days<?php echo $i;?>" class="form-control" placeholder="Enter No of Days" required>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty">Quantity</label>
								<input type="text" name="qty[]" id="qty<?php echo $i;?>" class="form-control" placeholder="Enter No of Quantity" required>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty_as_per">Quantity As Per</label>
								<select name="qty_as_per[]" id="qty_as_per<?php echo $i;?>" class="form-control" required>
									<option value="">Select Time</option>
									<option value="Day">Day</option>
									<option value="Week">Week</option>
									<option value="Month">Month</option>
									<option value="Year">Year</option>
								</select>
							</div>
						</div>
						<!-- <div class="col-lg-2">
							<div class="form-group" id="add"><br>
								<button id="addrem" class="btn btn-primary add">Add</button>
							</div><br>
						</div> -->
					</div>
					<div class="col-lg-12 fieldGroup<?php echo $i; ?>">
						<div class="col-lg-3">
							<?php
								$sel = "SELECT * from `prj_manpower` WHERE status= '1'";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="manpower">Manpower Skill</label>
								<select name="manpower<?php echo $i; ?>[]" id="manpower<?php echo $i;?>" class="form-control" required>
								  	<option value="">Select Manpower</option>
									<?php while ($row = mysqli_fetch_array($res)) { 
											 echo "<option value='" . $row['id'] ."'>" . $row['mname']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty">Quantity</label>
								<input type="text" name="manqty<?php echo $i; ?>[]" id="manqty<?php echo $i;?>" class="form-control" placeholder="Enter Quantity" required>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group" id="add"><br>
								<button id="addrem" class="btn btn-primary btn-xs add<?php echo $i; ?>">+</button>
							</div><br>
						</div>
					</div>

					<div class="col-lg-12 fieldGroups<?php echo $i; ?>">
						<div class="col-lg-3">
							<?php
								$sel = "SELECT * from `prj_tool` WHERE status= '1'";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group">
								<label for="toolname">Machine & Tools</label>
								<select name="toolname<?php echo $i; ?>[]" id="toolname<?php echo $i;?>" class="form-control" required>
								  	<option value="">Select Machine & Tools</option>
									<?php while ($row = mysqli_fetch_array($res)) { 
											 echo "<option value='" . $row['id'] ."'>" . $row['toolname']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="mqty">Quantity</label>
								<input type="text" name="macqty<?php echo $i; ?>[]" id="macqty<?php echo $i;?>" class="form-control" placeholder="Enter Quantity" required>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group" id="adds"><br>
								<button id="addrem" class="btn btn-primary btn-xs adds<?php echo $i; ?>">+</button>
							</div><br>
						</div>
					</div>
						
					<div class="deid" id="deid<?php echo $i;?>">
							
					</div>

					<div class="col-lg-12">
						<h5 style="text-decoration: underline;margin-left: 10px;">Money</h5>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="manpower_money">Manpower</label>
								<input type="text" name="manpower_money[]" id="manpower_money<?php echo $i;?>" class="form-control" placeholder="Enter Amount" required>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="machine_money">Machine</label>
								<input type="text" name="machine_money[]" id="machine_money<?php echo $i;?>" class="form-control" placeholder="Enter Amount" required>
							</div>
						</div>
					</div>
				</fieldset><br><br>
				<?php } }  ?>

				<?php 

					if (isset($_GET['unique'])) {
						$uid = $_GET['unique'];
						$fetchnew = mysqli_query($con,"SELECT x.*, y.`type_of_work`, y.`id` as subid FROM `prj_ppr_subwork` x, `prj_manpower_tow` y WHERE x.`unique_id` = $uid AND x.`sub_work` = y.`id` AND x.`status` = '1'");
											
												
						$cnt_row = mysqli_num_rows($fetchnew);
					}

					if (isset($_GET['unique'])){ 
									//for ($j=0; $j < $cnt_rows; $j++) {

									$j = 0;	
						while($newfetch = mysqli_fetch_object($fetchnew)){ 

								?>

					<fieldset>
						<legend>
							<h5><b><center>Sub Work Planning</center></b></h5>
						</legend>
					</fieldset>

	<?php
			$sel = "SELECT * from `prj_manpower` WHERE status= '1'";
			$res = mysqli_query($con,$sel);

			$seltool = "SELECT * from `prj_tool` WHERE status= '1'";
			$restool = mysqli_query($con,$seltool);
		?>
			
		
 <script>
	$(document).ready(function() {		
    var max_field      = 10; //Maximum input boxes allowed
	
    var wrap         = $(".fieldGroup<?php echo $j; ?>"); //Fields wrapper
    var add_material      = $(".add<?php echo $j; ?>"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="col-lg-12 fieldGroup newappend"><div class="col-lg-3"><div class="form-group"><label for="manpower">Manpower Skill</label><select name="manpower<?php echo $j; ?>[]" id="manpower" class="form-control"><option value="">Select Manpower</option><?php while ($row = mysqli_fetch_object($res)) { echo '<option value="'.$row->id.'">' . $row->mname .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="manqty">Quantity</label><input type="text" name="manqty<?php echo $j; ?>[]" id="manqty" class="form-control"></div></div><div class="col-lg-2 remove"><div class="form-group remove" id="remove"><br><button id="addrem" class="btn btn-danger btn-xs remove">X</button></div><br></div></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}
    });
   
    $(wrap).on("click",".remove", function(f){ //user click on remove text
        f.preventDefault(); 
		$(this).parent('.newappend').remove(); y--;
    });
	
	
	

});
</script>

<script>
	$(document).ready(function() {		
    var max_field      = 10; //Maximum input boxes allowed
	
    var wrap         = $(".fieldGroups<?php echo $j; ?>"); //Fields wrapper
    var add_material      = $(".adds<?php echo $j; ?>"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="col-lg-12 fieldGroup newappends"><div class="col-lg-3"><div class="form-group"><label for="toolname">Machine & Tool</label><select name="toolname<?php echo $j; ?>[]" id="toolname" class="form-control"><option value="">Select Machine & Tool</option><?php while ($rowtool = mysqli_fetch_object($restool)) { echo '<option value="'.$rowtool->id.'">' . $rowtool->toolname .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="macqty">Quantity</label><input type="text" name="macqty<?php echo $j; ?>[]" id="macqty" class="form-control"></div></div><div class="col-lg-2 removes"><div class="form-group removes" id="remove"><br><button id="addrem" class="btn btn-danger btn-xs removes">X</button></div><br></div></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}
    });
   
    $(wrap).on("click",".removes", function(f){ //user click on remove text
        f.preventDefault(); 
		$(this).parent('.newappends').remove(); y--;
    });
	
	
	

});
</script>

		<script>
		    $(document).ready(function() {
		      $(".sub_work<?php echo $j;?>").change(function() { 
		        var s_id = $("#sub_work<?php echo $j;?>").val();
		        var p_id = $("#project_name").val();
		        if(s_id != "") {
		          $.ajax({
		           url:"getbomedit.php", 
		            data:{sub_id:s_id, pid:p_id, row_count:<?php echo $j; ?>},
		            type:'GET',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#deid<?php echo $j;?>").html(resp);
		            }
		          });
		        } else {
		          $("#deid<?php echo $j;?>").html("<p>NO RECORDS FOUND</p>");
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
            url:"getsubworkppr.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);			  
              $("[id='sub_work<?php echo $j; ?>']").html(resp);			  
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
            url:"getsubworkpprnew.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);			  
              $("[id='sub_work_new<?php echo $j; ?>']").html(resp);			  
            }
          });
        } else {
          $("[id='sub_work_new']<?php echo $j;?>").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>


				<fieldset style="border: 2px dashed black;">
					<div class="col-lg-12" style="margin-top: 12px;margin-bottom: 10px;">
						<div class="col-lg-3" id="sub_work_block">
							<div class="form-group">
								<label for="sub_work">Sub Work</label>
								<select name="sub_work[]" id="sub_work<?php echo $j;?>" class="form-control sub_work<?php echo $j;?>" required readonly>

								<?php
									
									echo '<option value="'. $newfetch->subid . '">' . $newfetch->type_of_work .'</option>';
								?>

									<option value="">------</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_sequence">Sub Work Sequence</label>
								<select name="work_sequence[]" id="work_sequence<?php echo $j;?>" class="form-control" required>

								<?php
									
									echo '<option value="'. $newfetch->work_sequence . '">' . $newfetch->work_sequence .'</option>';
								?>
									<option value="">Select Sequence</option>
									<option value="Initial">Initial</option>
									<option value="After">After</option>
									<option value="Before">Before</option>
									<option value="Parallel">Parallel</option>
									<option value="Independent">Independent</option>
								</select>
							</div>
						</div>
						<div class="col-lg-3" id="sub_work_block">
							<div class="form-group">
								<label for="sub_work[]">Sub Work</label>
								<select name="sub_work_new[]" id="sub_work_new<?php echo $j;?>" class="form-control">
				<?php

                    $newfet = mysqli_query($con, "SELECT x.*, y.* FROM `prj_ppr_subwork` x, `prj_manpower_tow` y WHERE x.`sub_work_new` = y.`id` AND x.`status` = '1'");
                    $r_cnt = mysqli_num_rows($newfet);
                    $sels = mysqli_fetch_object($newfet); 

                    if($r_cnt>0) {
                        $tow = $sels->type_of_work; 
                    }
                    else
                    {
                        $tow = "";
                    }

               
					echo '<option value="'. $tow . '">' . $tow.'</option>';
				?>

									<option value="">------</option>
								</select>
							</div>
						</div><div class="col-lg-12"></div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_rate">Planned Work Rate</label>
								<input type="text" name="work_rate[]" id="work_rate<?php echo $j;?>" class="form-control" placeholder="Enter Rate" required value="<?php if(isset($_GET['unique'])){echo $newfetch->work_rate;} ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="days">Days</label>
								<input type="text" name="days[]" id="days<?php echo $j;?>" class="form-control" placeholder="Enter No of Days" required value="<?php if(isset($_GET['unique'])){echo $newfetch->days;} ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty">Quantity</label>
								<input type="text" name="qty[]" id="qty<?php echo $j;?>" class="form-control" placeholder="Enter No of Quantity" required value="<?php if(isset($_GET['unique'])){echo $newfetch->qty;} ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty_as_per">Quantity As Per</label>
								<select name="qty_as_per[]" id="qty_as_per<?php echo $j;?>" class="form-control" required>

								<?php
									
									echo '<option value="'. $newfetch->qty_as_per . '">' . $newfetch->qty_as_per .'</option>';
								?>

									<option value="">Select Time</option>
									<option value="Day">Day</option>
									<option value="Week">Week</option>
									<option value="Month">Month</option>
									<option value="Year">Year</option>
								</select>
							</div>
						</div>
						<!-- <div class="col-lg-2">
							<div class="form-group" id="add"><br>
								<button id="addrem" class="btn btn-primary add">Add</button>
							</div><br>
						</div> -->
					</div>

							<?php
								$sel = "SELECT * from `prj_manpower` WHERE status= '1'";
								$res = mysqli_query($con,$sel); 

								if(isset($_GET['unique'])){

									$uid = $_GET['unique'];
									$subi = $newfetch->subid;
									$fetchst = mysqli_query($con,"SELECT x.*, y.`mname`, y.`id` as mid FROM `prj_ppr_manpower` x, `prj_manpower` y WHERE x.`unique_id` = $uid AND x.`sub_id` = $subi AND x.`manpower` = y.`id` AND x.`status` = '1'");

									$k = 0;

									while($newfetchs = mysqli_fetch_object($fetchst)){
								
							?>

					<div class="col-lg-12 fieldGroup<?php echo $k; ?>">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="manpower">Manpower Skill</label>
								<select name="manpower<?php echo $k; ?>[]" id="manpower<?php echo $k;?>" class="form-control" required>

									<?php
									
										echo '<option value="'. $newfetchs->mid . '">' . $newfetchs->mname .'</option>';
									?>

								  	<option value="">Select Manpower</option>
									<?php while ($row = mysqli_fetch_array($res)) { 
											 echo "<option value='" . $row['id'] ."'>" . $row['mname']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty">Quantity</label>
								<input type="text" name="manqty<?php echo $k; ?>[]" id="manqty<?php echo $k;?>" class="form-control" placeholder="Enter Quantity" required value="<?php if(isset($_GET['unique'])){echo $newfetchs->manqty;} ?>">
							</div>
						</div>
						<!-- <div class="col-lg-2 remove<?php echo $k; ?>">
							<div class="form-group remove<?php echo $k; ?>" id="remove<?php echo $k; ?>"><br>
								<button id="addrem" class="btn btn-danger btn-xs remove<?php echo $k; ?>">X</button>
							</div><br>
						</div> -->
					</div>
				<?php $k++; } } ?>

							<?php
								$sel = "SELECT * from `prj_tool` WHERE status= '1'";
								$res = mysqli_query($con,$sel); 

								if(isset($_GET['unique'])){

									$uid = $_GET['unique'];
									$subide = $newfetch->subid;
									$fetcht = mysqli_query($con,"SELECT x.*, y.`toolname`, y.`id` as tid FROM `prj_ppr_tools` x, `prj_tool` y WHERE x.`unique_id` = $uid AND x.`sub_id` = $subide AND x.`toolname` = y.`id` AND x.`status` = '1'");

									$p = 0;

									while($newfetcht = mysqli_fetch_object($fetcht)){
								
							?>

					<div class="col-lg-12 fieldGroups<?php echo $p; ?>">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="toolname">Machine & Tools</label>
								<select name="toolname<?php echo $p; ?>[]" id="toolname<?php echo $p;?>" class="form-control" required>

									<?php
									
										echo '<option value="'. $newfetcht->tid . '">' . $newfetcht->toolname .'</option>';
									?>

								  	<option value="">Select Machine & Tools</option>
									<?php while ($row = mysqli_fetch_array($res)) { 
											 echo "<option value='" . $row['id'] ."'>" . $row['toolname']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="mqty">Quantity</label>
								<input type="text" name="macqty<?php echo $p; ?>[]" id="macqty<?php echo $p;?>" class="form-control" placeholder="Enter Quantity" required value="<?php echo $newfetcht->macqty;?>">
							</div>
						</div>
						<!-- <div class="col-lg-2 removes<?php echo $p; ?>">
							<div class="form-group removes<?php echo $p; ?>" id="removes<?php echo $p; ?>">
								<br>
								<button id="addrem" class="btn btn-danger btn-xs removes<?php echo $p; ?>">X</button>
							</div><br>
						</div> -->
					</div>

					<?php $p++; } } ?>
						
					<div class="deid" id="deid<?php echo $j;?>">
							
					</div>

					<div class="col-lg-12">
						<h5 style="text-decoration: underline;margin-left: 10px;">Money</h5>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="manpower_money">Manpower</label>
								<input type="text" name="manpower_money[]" id="manpower_money<?php echo $j;?>" class="form-control" placeholder="Enter Amount" required value="<?php if(isset($_GET['unique'])){echo $newfetch->manpower_money;} ?>">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="machine_money">Machine</label>
								<input type="text" name="machine_money[]" id="machine_money<?php echo $j;?>" class="form-control" placeholder="Enter Amount" required value="<?php if(isset($_GET['unique'])){echo $newfetch->machine_money;} ?>">
							</div>
						</div>
					</div>
				</fieldset><br><br>
				<?php $j++; } }  ?>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['unique'])){echo "uppprsbmt";} else{echo "pprsbmt";}?>" id="pprsbmt"
				   value="<?php if(isset($_GET['unique'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
				</div>                              
			</form>
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

        <!-- Check both the address same as billing_details -->
        <script>
			function setShippingDetails(){
			  if ($("#checkadd").is(":checked")) {
			    $('#shipping_details').val($('#billing_details').val());
			    $('#shipping_details').attr('disabled', 'disabled');
			  } else {
			    $('#shipping_details').removeAttr('disabled');
			  }
			}

			$('#checkadd').click(function(){
			  setShippingDetails();
			})
			
		</script>

		<!-- <script>
           	$(document).ready(function(){
			    //group add limit
			    var maxGroup = 10;
			    
			    //add more fields group
			    $(".add").click(function(){
			        if($('body').find('.fieldGroup').length < maxGroup){
			            var fieldHTML = '<div class="col-lg-12 fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
			            $('body').find('.fieldGroup:last').after(fieldHTML);
			        }else{
			            alert('Maximum '+maxGroup+' groups are allowed.');
			        }
			    });
			    
			    //remove fields group
			    $("body").on("click",".remove",function(){ 
			        $(this).parents(".fieldGroup").remove();
			    });
			});
		</script> -->

<!-- <script>
	$(document).ready(function(){
  $("#addDays").click(function(event){
    event.preventDefault();
  });
});
</script>  -->

    </body>
</html>
