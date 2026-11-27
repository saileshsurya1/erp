<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Project Planning :" ;} ?> : Suryam Group</title>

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
    $(document).ready(function() {
      $("#project_name").change(function() { 

        var project_id = $(this).val();
        var url = "testcount.php";
		    window.location.href.replace(/\?.*/g,'').replace(/\/$/g,'');
        	history.replaceState({},'',url+'?id='+project_id);
        			//window.location.href = url+"?id="+project_id;
        if(project_id != "") {
          $.ajax({
            url:"getsubworkppr.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("[id='sub_work']").html(resp);
            }
          });
        } else {
          $("[id='sub_work']").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>
<script type="text/javascript">
    $(document).ready(function(){
        $("button").click(function(){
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
					<button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
				<fieldset>
					<div class="col-lg-12">
	                    <div class="col-lg-4">
	                    	<?php
								$sel = "SELECT * from prj_project WHERE status= '1' ";
								$res = mysqli_query($con,$sel);

								$new = "SELECT x.*, y.pname FROM `prj_order` x, `prj_project` y WHERE x.project_name = y.id AND  x.status ='1' ";
								$ress = mysqli_query($con,$new);
								$rows = mysqli_fetch_assoc($ress); 

							?>

							<div class="form-group">
		                      <label for="project_name">Project Name</label>
							  	<select name="project_name" id="project_name" class="form-control">
							  		<option value="">Select Project Name</option>
							  		<?php echo "<option value='" . $rows['id'] ."'>" . $rows['pname']."</option>";
									?>
								</select>
		                    </div>
						</div> 
						<div class="col-lg-2"><br>
							<button type="button" class="btn btn-primary">Get Details</button>
						</div>
					</div>
				</fieldset><br>
						<div col-lg-2>
							<p><?php 
							
							if (isset($_GET['id'])) {
								$id = $_GET['id'];
								$fetch = mysqli_query($con,"SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y WHERE y.`id` = $id AND x.`project_id` = y.`project_name` AND x.`status` = '1'");
								
									
									$rows = mysqli_num_rows($fetch);
							}
								
							 ?></p>
						</div>
						<?php if (isset($_GET['id'])){for ($i=0; $i < $rows; $i++) { ?>
							
						
				<fieldset>
					<div class="col-lg-12 fieldGroup">
						<div class="col-lg-2" id="sub_work_block">
							<div class="form-group">
								<label for="sub_work">Sub Work</label>
								<select name="sub_work" id="sub_work" class="form-control">
									<option value="">------</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_sequence">Sub Work Sequence</label>
								<select name="work_sequence" id="work_sequence" class="form-control">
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
								<label for="sub_work">Sub Work</label>
								<select name="sub_work" id="sub_work" class="form-control">
									<option value="">------</option>
								</select>
							</div>
						</div><div class="col-lg-12"></div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_rate">Planned Work Rate</label>
								<input type="number" name="work_rate" id="work_rate" class="form-control" placeholder="Enter Rate">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="days">Days</label>
								<input type="number" name="days" id="days" class="form-control" placeholder="Enter No of Days">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty">Quantity</label>
								<input type="number" name="qty" id="qty" class="form-control" placeholder="Enter No of Quantity">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="qty_as_per">Quantity As Per</label>
								<select name="qty_as_per" id="qty_as_per" class="form-control">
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
				</fieldset>
				<?php } }?>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "uptsksbmt";} else{echo "tsksbmt";}?>" id="tsksbmt"
				   value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
    </body>
</html>
