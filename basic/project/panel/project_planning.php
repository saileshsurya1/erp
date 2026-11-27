<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['pprsbmt'])) // Add query
{
	$project_name = mysqli_real_escape_string($con,$_POST['project_name']);
	$sub_id = $_POST['sub_id'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(100000,999999);

	$query = "INSERT INTO `prj_ppr_project` (`project_name`, `sub_id`, `created_on`, `status`, `unique_id`) VALUES ('$project_name', '$sub_id', '$created_on', '1', '$random')";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$sub = count($_POST['dist_id']);
		 
		for($i=0; $i < $sub ; $i++)
		{ 

			$dist_id = $_POST['dist_id'][$i];
			$blk_id = $_POST['blk_id'][$i];
			$gp_id = $_POST['gp_id'][$i];
			$vlg_id = $_POST['vlg_id'][$i];
			$hbt = $_POST['hbt'][$i];
	        $sub_work = mysqli_real_escape_string($con, $_POST['sub_work'][$i]);
	        $work_sequence = mysqli_real_escape_string($con, $_POST['work_sequence'][$i]);
			$sub_work_new = $_POST['sub_work_new'][$i];
			$site_engnr = $_POST['site_engnr_id'][$i];
			$vndr_name = $_POST['vndr_id'][$i];
			$week_no = $_POST['week_no'][$i];
			$plan_stdate = $_POST['plan_stdate'][$i];
			$plan_enddate = $_POST['plan_enddate'][$i];
			$days =$_POST['days'][$i];
			//$qty = $_POST['qty'][$i];
			
			$manpower_money = $_POST['manpower_money'][$i];
			$machine_money = $_POST['machine_money'][$i];
			$material_money = $_POST['material_money'][$i];
			$dpt_bill_value = $_POST['dpt_bill_value'][$i];
			$bill_plan_date = $_POST['bill_plan_date'][$i];

			$new_query = "INSERT INTO `prj_ppr_subwork` (`dist_id`, `blk_id`, `gp_id`, `vlg_id`, `hbt`,`sub_work`, `work_sequence`, `sub_work_new` , `site_engnr`, `vndr_name`, `week_no`, `plan_stdate`, `plan_enddate`, `days`, `manpower_money`, `machine_money`, `material_money`, `dpt_bill_value`, `bill_plan_date`, `project_id`, `unique_id`, `status`, `created_on`) VALUES ('$dist_id','$blk_id','$gp_id','$vlg_id', '$hbt','$sub_work', '$work_sequence', '$sub_work_new' , '$site_engnr', '$vndr_name', '$week_no', '$plan_stdate', '$plan_enddate', '$days', '$manpower_money', '$machine_money', '$material_money', '$dpt_bill_value', '$bill_plan_date', '$project_name', '$random', '1', '$created_on')"; 
 			
	   	$new_sql = mysqli_query($con, $new_query);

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

		$project_name = $_POST['project_name'];
		$sub_id = $_POST['sub_id'];
		$random = $_GET['unique'];
		$created_on = date('Y-m-d H:i:s');

		$sub = count($_POST['dist_id']);
		 
		for($i=0; $i < $sub ; $i++)
		{ 

			$dist_id = $_POST['dist_id'][$i];
			$blk_id = $_POST['blk_id'][$i];
			$gp_id = $_POST['gp_id'][$i];
			$vlg_id = $_POST['vlg_id'][$i];
			$hbt = $_POST['hbt'][$i];
	        $sub_work = mysqli_real_escape_string($con, $_POST['sub_work'][$i]);
	        $work_sequence = mysqli_real_escape_string($con, $_POST['work_sequence'][$i]);
			$sub_work_new = $_POST['sub_work_new'][$i];
			$site_engnr = $_POST['site_engnr_id'][$i];
			$vndr_name = $_POST['vndr_id'][$i];
			$week_no = $_POST['week_no'][$i];
			$plan_stdate = $_POST['plan_stdate'][$i];
			$plan_enddate = $_POST['plan_enddate'][$i];
			$days =$_POST['days'][$i];
			$manpower_money = $_POST['manpower_money'][$i];
			$machine_money = $_POST['machine_money'][$i];
			$material_money = $_POST['material_money'][$i];
			$dpt_bill_value = $_POST['dpt_bill_value'][$i];
			$bill_plan_date = $_POST['bill_plan_date'][$i];

			$new_query = "INSERT INTO `prj_ppr_subwork` (`dist_id`, `blk_id`, `gp_id`, `vlg_id`, `hbt`,`sub_work`, `work_sequence`, `sub_work_new` , `site_engnr`, `vndr_name`, `week_no`, `plan_stdate`, `plan_enddate`, `days`, `manpower_money`, `machine_money`, `material_money`, `dpt_bill_value`, `bill_plan_date`, `project_id`, `unique_id`, `status`, `created_on`) VALUES ('$dist_id','$blk_id','$gp_id','$vlg_id', '$hbt','$sub_work', '$work_sequence', '$sub_work_new' , '$site_engnr', '$vndr_name', '$week_no', '$plan_stdate', '$plan_enddate', '$days', '$manpower_money', '$machine_money', '$material_money', '$dpt_bill_value', '$bill_plan_date', '$project_name', '$random', '1', '$created_on')"; 
 			
	   	$new_sql = mysqli_query($con, $new_query);

	} // new

	if ($new_sql) {
		$msg="Sub Work Planning Updated Successfully.";
		// header( "refresh:3;url=view_orders.php" );
	}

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
		
		<!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
			.glyphicon{
				line-height: 0 !important;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->

<!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->
		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>

<script>
   $(function () {
    $('#datetimepicker1, #datetimepicker2, #datetimepicker3').datetimepicker({format:'YYYY-MM-DD'});
  });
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


<!-- <script type="text/javascript">
    $(document).ready(function(){
        $(".load").click(function(){
            location.reload(true);
        });
    });
</script> -->

<?php
	if(isset($_GET['plan_id'])){ ?>

		<script>
    function addend(){
		var tt = document.getElementById('plan_stdate').value;
		//alert(tt);
		var dayst = parseInt(document.getElementById("days").value);
		//alert(dayst);
		var newdate = new Date(tt);
		//alert(newdate);

		newdate.setDate(newdate.getDate() + dayst);
				    
		var dd = newdate.getDate();
		//alert(dd);
		var mm = newdate.getMonth() + 1;
		var y = newdate.getFullYear();

		var someFormattedDate = y + '-' + mm + '-' + dd;
		//alert(someFormattedDate);
		document.getElementById('plan_enddate').value = someFormattedDate;


		var plndt = new Date(document.getElementById("plan_stdate").value);
        //alert(plndt);
        var adjustedDate = plndt.getDate()+plndt.getDay();
        var prefixes = ['0', '1', '2', '3', '4', '5'];
        var res =  (parseInt(prefixes[0 | adjustedDate / 7])+1);
        document.getElementById("week_no").value = "Week "+res;
	}
</script>


<?php	} 
?>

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
                    <div class="col-lg-12" style="margin-bottom: 25px;">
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

								$new = "SELECT * from `prj_project` WHERE `id` = $prid AND `status`= '1'";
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

                                    	echo '<option value="'. $getproject->prid . '">' . $getproject->pname .'</option>';     }
                                ?>
                                	<?php if(!isset($_GET['unique'])){ ?>
							  		<?php while ($row = mysqli_fetch_array($ress)) { 
										 echo "<option value='" . $row['id'] ."'>" . $row['pname']."</option>";
									} }?>
								</select>
		                    </div>
						</div> 

						<div class="col-lg-4">
	                    	<?php if(isset($_GET['plan_id'])){
	                    		$sid = $_GET['sub_id'];

								$new = "SELECT * from `prj_subproject` WHERE `id` = $sid AND `status`= '1'";
								$ress = mysqli_query($con,$new); 

							}?>

							<div class="form-group">
		                      <label for="sub_id">Sub Project</label>
							  	<select name="sub_id" id="sub_id" class="form-control" required readonly>

							  		<?php
                                    if(isset($_GET['unique'])) { // Only for Update Purpose

                                    	$uid = $_GET['unique'];
                                   		$pname=mysqli_query($con,"SELECT x.*, y.`spname`, y.`id` as sprid FROM `prj_ppr_project` x, `prj_subproject` y WHERE x.`unique_id` = $uid AND x.`sub_id` = y.`id` AND x.`status`='1'");
                                    	$getproject = mysqli_fetch_object($pname);

                                    	echo '<option value="'. $getproject->sprid . '">' . $getproject->spname .'</option>';
                                    }
                                ?>
                                	<?php if(!isset($_GET['unique'])){ ?>
							  		<?php while ($row = mysqli_fetch_array($ress)) { 
										 echo "<option value='" . $row['id'] ."'>" . $row['spname']."</option>";
									} }?>
								</select>
		                    </div>
						</div>
					</div>
				</fieldset><br>

	<fieldset>
		<legend>
			<h5><b><center>Sub Work Planning</center></b></h5>
		</legend>
	</fieldset>

	<?php 

	if (isset($_GET['plan_id'])) {
		$id = $_GET['plan_id'];
		$fetch = mysqli_query($con,"SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y WHERE y.`id` = $id AND x.`project_id` = y.`project_name` AND x.`status` = '1'");
							
								
		$cnt_rows = mysqli_num_rows($fetch);
	}

	if (isset($_GET['plan_id'])){ 
		$l = 0;

?>

	<?php
		if(isset($_GET['plan_id'])){	
			$seltool = "SELECT * from `prj_tool` WHERE status= '1'";
			$restool = mysqli_query($con,$seltool);

			$prji = $_GET['plan_id'];
			
			$fets = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE project_id = $prji");
		}else{
			$seltool = "SELECT * from `prj_tool` WHERE status= '1'";
			$restool = mysqli_query($con,$seltool);

			$prji = $_GET['unique'];
			
			$fets = mysqli_query($con,"SELECT y.* FROM `prj_ppr_project` x, `prj_sub_bms` y WHERE x.`unique_id` = $prji AND y.project_id = x.project_name");
		}		
	?>
			

<script>
	$(document).ready(function() {		
    var max_field      = 100; //Maximum input boxes allowed
	
    var wrap         = $(".totaladd"); //Fields wrapper
    var add_mat      = $(".addtl"); //Add button ID
   
    var y = 1; //initlal text box count
    var max_fields = 10; //Maximum input boxes allowed
    var t = 47;
    var z = 10;
    var w = 30;
    var lo = 877;

    var s = 1;

    $(add_mat).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="tappend col-lg-12" style="margin-top: 12px;margin-bottom: 10px;border: 2px dashed black;padding:20px;"><div class="col-lg-2"><div class="form-group"><label for="dist_id">District</label><select name="dist_id[]" id="dist_id'+z+'" class="form-control dist" required><option value="">------</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="blk_id">Block</label><select name="blk_id[]" id="blk_id'+z+'" class="form-control blk_id" required><option value="">------</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="gp_id">Grama Panchayat</label><select name="gp_id[]" id="gp_id'+z+'" class="form-control gp_id" required><option value="">------</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vlg_id">Village</label><select name="vlg_id[]" id="vlg_id'+z+'" class="form-control vlg_id" required><option value="">------</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="hbt">Habitat</label><select name="hbt[]" id="hbt'+z+'" class="form-control hbt" required><option value="">------</option></select></div></div><div class="col-lg-2" id="sub_work_block"><div class="form-group"> <label for="sub_work">Billing Milestone</label> <select name="sub_work[]" id="sub_work'+t+'" class="form-control sub_work" required><option value="">Select Sub Work</option> <?php while ($rowf = mysqli_fetch_object($fets)) { echo '<option value="' . $rowf->id .'">' . $rowf->sub_bms.'</option>'; } ?></select></div></div><div class="col-lg-2"><div class="form-group"> <label for="work_sequence">Sequence</label> <input type="text" name="work_sequence[]" id="work_sequence'+z+'" class="form-control" placeholder="Enter Sequence" readonly></div></div><div class="col-lg-2" id="sub_work_block"><div class="form-group"> <label for="sub_work[]">After Finish BM</label> <input type="hidden" name="sub_work_new[]" id="sub_work_new'+z+'" class="form-control" placeholder="Enter BM" readonly><input type="text" name="sub_work_next[]" id="sub_work_next'+z+'" class="form-control" placeholder="Enter BM" readonly></div></div><div class="col-lg-3" id="site_engnr'+z+'"><div class="form-group"><label for="site_engnr">Site Engineer Name</label><input type="text" name="site_engnr[]" class="form-control" placeholder="Enter Site Engineer Name" required readonly></div></div><div class="col-lg-3" id="vndr_name'+z+'"><div class="form-group"><label for="vndr_name">Vendor Name</label><input type="text" name="vndr_name[]" class="form-control" placeholder="Enter Vendor Name" required readonly></div></div><div class="col-lg-2"><div class="form-group"><label for="days">Need Work Days</label><input type="text" name="days[]" id="days'+z+'" class="form-control" placeholder="Enter No of Days" required readonly></div></div><div class="col-lg-2"><div class="form-group"><label for="week_no">Week No</label><input type="text" name="week_no[]" id="week_no'+z+'" class="form-control" placeholder="Enter Week No" readonly></div></div><div class="col-lg-2"><div class="form-group"><label for="plan_stdate">Work Start Date</label><div class="input-group date" id="datetimepicker1'+z+'"><input type="text" class="form-control" name="plan_stdate[]" id="plan_stdate'+z+'" required><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div class="col-lg-2"><div class="form-group"><label for="plan_enddate">Work End Date</label><input type="text" class="form-control datepicker" name="plan_enddate[]" id="plan_enddate'+z+'" required readonly></div></div><div class="col-lg-2"><div class="form-group"> <label for="manpower_money">Manpower Money</label> <input type="text" name="manpower_money[]" id="manpower_money'+z+'" class="form-control" placeholder="Enter Amount" required readonly></div></div><div class="col-lg-2"><div class="form-group"> <label for="machine_money">Machine Money</label> <input type="text" name="machine_money[]" id="machine_money'+z+'" class="form-control" placeholder="Enter Amount" required readonly></div></div><div class="col-lg-2"><div class="form-group"> <label for="material_money">Material Money</label> <input type="text" name="material_money[]" id="material_money'+z+'" class="form-control" placeholder="Enter Amount" required readonly></div></div><div class="col-lg-2"><div class="form-group"> <label for="bill_plan_date">Billing Plan Date</label><div class="input-group date" id="datetimepicker2'+z+'"> <input type="text" class="form-control" name="bill_plan_date[]" id="bill_plan_date'+z+'" required onblur="adds()"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span></div></div></div><div class="col-lg-3"><div class="form-group"> <label for="dpt_bill_value">Department Billing Value</label> <input type="text" name="dpt_bill_value[]" id="dpt_bill_value'+z+'" class="form-control" placeholder="Enter Billing Value" required readonly></div></div><div id="fieldGroup'+t+'"><div class="col-lg-12" id="mnp'+z+'"></div></div><div class="col-lg-12" id="tools_machine'+t+'"></div><div class="col-lg-12 deid" id="deid'+t+'"></div><button id="removet" class="btn btn-danger btn-xs removet" style="margin-top:50px;float:right;">X</button></div>'); //add input box
		  
			}else{
				alert('Maximum '+max_field+' groups are allowed.');
			}

			//alert(z);
			$("#plan_stdate"+z).blur(function(){ 
				//alert(z);
				var q = z-1;
				//function adds'.q.'(){
					var tt = document.getElementById('plan_stdate'+q).value;
					//alert(tt);
					var dayst = parseInt(document.getElementById("days"+q).value);
					//alert(dayst);
					var newdate = new Date(tt);
					//alert(newdate);

					newdate.setDate(newdate.getDate() + dayst);
							    
					var dd = newdate.getDate();
					//alert(dd);
					var mm = newdate.getMonth() + 1;
					var y = newdate.getFullYear();

					var someFormattedDate = y + '-' + mm + '-' + dd;
					//alert(someFormattedDate);
					document.getElementById('plan_enddate'+q).value = someFormattedDate;
				//}


				var plndt = new Date(document.getElementById('plan_stdate'+q).value);
		        var adjustedDate = plndt.getDate()+plndt.getDay();
		        var prefixes = ['0', '1', '2', '3', '4', '5'];
		        var res =  (parseInt(prefixes[0 | adjustedDate / 7])+1);
		        document.getElementById('week_no'+q).value = "Week "+res;
			});


			$("#addtl").click(function(){ 
				var r = t-1;
				var m = z-1;
				$("#sub_work"+r).change(function() { 
			        var s_id = $(this).val();
			        var p_id = $("#project_name").val();
			        var spj = $("#sub_id").val();
			        var nid = 200;
			        if(s_id != "") {
			          $.ajax({
			           	url:"getnewbom.php", 
			            data:{sub_id:s_id,spj_id:spj, pid:p_id, newi:nid},
			            type:'POST',
			            success:function(response) {
			              var resp = $.trim(response);
			              $("#deid"+r).html(resp);
			            }
			          });
			        }else {
			          $("#deid").html("<p>NO RECORDS FOUND</p>");
			        }

			        var project_id = $("#project_name").val();
        			var sub_wo = $("#sub_id").val();
		        	var bms = $(this).val();
			        if(bms != "") {
			          $.ajax({
			            url:"getmnpwr.php",
			            data:{p_id:project_id,sub_id:sub_wo,bm_id:bms,nz:r},
			            type:'POST',
			            success:function(response) {
			              var resp = $.trim(response);			  
			              $("#mnp"+m).html(resp);			  
			            }
			          });
			        }

			         
			        var project_id = $("#project_name").val();
		        	var sub_wo = $("#sub_id").val();
		        	var bms = $(this).val();
		        	var zt = lo-1;
			        if(bms != "") {
			          $.ajax({
			            url:"get_toolsasgn.php",
			            data:{p_id:project_id,sub_id:sub_wo,bm_id:bms,nz:zt},
			            type:'POST',
			            success:function(response) {
			              var resp = $.trim(response);	

			              $("#tools_machine"+r).html(resp);			  
			            }
			          });
			        }
     	

			        
			          var bms = $(this).val();
				      var prj = $("#project_name").val();
				      var subp = $("#sub_id").val();
				      if(bms != "") {
				        $.ajax({
				          url:"getpprall.php",
				          data:{bms_id:bms,pid:prj,spid:subp},
				          type:'POST',

				          success:function(response) {

				            var resp = $.trim(response);

				            var str = resp;
				            var bms_id = str.split("*");

				            document.getElementById("days"+m).value = bms_id[0];
				            document.getElementById("bill_plan_date"+m).value = bms_id[1];
				            document.getElementById("dpt_bill_value"+m).value = bms_id[2];
				            document.getElementById("work_sequence"+m).value = bms_id[3];
				            document.getElementById("sub_work_new"+m).value = bms_id[4];
            				document.getElementById("sub_work_next"+m).value = bms_id[5];
            				document.getElementById("manpower_money"+m).value = bms_id[6];
            				document.getElementById("material_money"+m).value = bms_id[7];
            				document.getElementById("machine_money"+m).value = bms_id[8];

				          }
				        });
				      } 
				      	else if(bms == ""){
				    
				          	document.getElementById("days"+m).value = '';
				            document.getElementById("bill_plan_date"+m).value = '';
				            document.getElementById("dpt_bill_value"+m).value = '';
				            document.getElementById("work_sequence"+m).value = '';
							document.getElementById("sub_work_new"+m).value = '';
							document.getElementById("sub_work_next"+m).value = '';
							document.getElementById("manpower_money"+m).value = '';
            				document.getElementById("material_money"+m).value = '';
            				document.getElementById("machine_money"+m).value = '';       
				        }
			    });
			});

			$("#addtl").click(function(){ 
				var q = z-1;
				//alert(q);
		        var project_id = $("#project_name").val();
		        var sub_wo = $("#sub_id").val();
		        if(project_id != "") {
		          $.ajax({
		            url:"getdist.php",
		            data:{p_id:project_id,sub_id:sub_wo},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);			  
		              $("#dist_id"+q).html(resp);			  
		            }
		          });
		        }

		        if(project_id != "") {
		        	//alert(q);
		          $.ajax({
		            url:"getblk.php",
		            data:{p_id:project_id,sub_id:sub_wo},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);			  
		              $("#blk_id"+q).html(resp);			  
		            }
		          });
		        }

		        if(project_id != "") {
		          $.ajax({
		            url:"getgp.php",
		            data:{p_id:project_id,sub_id:sub_wo},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);			  
		              $("#gp_id"+q).html(resp);			  
		            }
		          });
		        }

		        if(project_id != "") {
		          $.ajax({
		            url:"getvlg.php",
		            data:{p_id:project_id,sub_id:sub_wo},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);			  
		              $("#vlg_id"+q).html(resp);			  
		            }
		          });
		        }

		        if(project_id != "") {
		          $.ajax({
		            url:"gethbt.php",
		            data:{p_id:project_id,sub_id:sub_wo},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);			  
		              $("#hbt"+q).html(resp);			  
		            }
		          });
		        }

		        $("#vlg_id"+q).change(function() { 
		        	var a = z-1;
		        	//alert(q);
			        var vlg_id = $(this).val();
			        var project_id = $("#project_name").val();
			        if(vlg_id != "") {
			          $.ajax({
			            url:"getsite_inchrg.php",
			            data:{vl_id:vlg_id,prj:project_id},
			            type:'POST',
			            success:function(response) {
			              var resp = $.trim(response);			  
			              $("#site_engnr"+a).html(resp);			  
			            }
			          });
			        }

			        if(vlg_id != "") {
			          $.ajax({
			            url:"getvndr_inchrg.php",
			            data:{vl_id:vlg_id,prj:project_id},
			            type:'POST',
			            success:function(response) {
			              var resp = $.trim(response);			  
			              $("#vndr_name"+a).html(resp);			  
			            }
			          });
			        }
		     	});

		     	$(function () {
				    $('#datetimepicker1'+q).datetimepicker({format:'YYYY-MM-DD'});
				    $('#datetimepicker2'+q).datetimepicker({format:'YYYY-MM-DD'});
				    $('#datetimepicker3'+q).datetimepicker({format:'YYYY-MM-DD'});
				});

				//$("#addtl").click(function(){
					
				//});
		    });


<?php
	$seltool = "SELECT * from `prj_tool` WHERE status= '1'";
	$restool = mysqli_query($con,$seltool);
?>

	    var max_fieldN = 100; //Maximum input boxes allowed
    	var wrapNew         = $("#fieldGroups"+t); //Fields wrapper
    	var add_materialN      = $(".adds"); //Add button ID
   
    	var a = 1; //initlal text box count
    	
    	$(add_materialN).click(function(f){ //on add input button click
    		var nt = s-1;
        	f.preventDefault();
        	if(a < max_field){ //max input box allowed
            	a++; //text box increment
			
           		$(wrapNew).append('<div class="col-lg-12 newappends"><div class="col-lg-3"><div class="form-group"><label for="toolname">Machine & Tool</label><select name="toolname'+nt+'[]" id="toolname" class="form-control"><option value="">Select Machine & Tool</option><?php while ($rowtool = mysqli_fetch_object($restool)) { echo '<option value="'.$rowtool->id.'">' . $rowtool->toolname .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="macqty">Quantity</label><input type="text" name="macqty'+nt+'[]" id="macqty" class="form-control"></div></div><button id="addrem" class="btn btn-danger btn-xs removes" style="margin-top:25px;">X</button></div>'); //add input box
		  
			}else{
				alert('Maximum '+max_field+' groups are allowed.');
			}
			//nt++;
    	});
   
    	$(wrapNew).on("click",".removes", function(f){ //user click on remove text
        	f.preventDefault(); 
			$(this).parent('.newappends').remove(); 
			a--;
    	});

	t++;
	z++;
	s++;
	nid++;
    });
			
   
    $(wrap).on("click",".removet", function(f){ //user click on remove text
    	//alert("HELLO");
        f.preventDefault(); 
		$(this).parent('.tappend').remove(); y--;
    });
});
</script>



<?php
	$sel = "SELECT * from `prj_manpower` WHERE status= '1'";
	$res = mysqli_query($con,$sel);

	$seltool = "SELECT * from `prj_tool` WHERE status= '1'";
	$restool = mysqli_query($con,$seltool);
?>

<script>
	$(document).ready(function() {		
    var max_field      = 10; //Maximum input boxes allowed
	
    var wrap         = $(".fieldGroups"); //Fields wrapper
    var add_material      = $(".adds"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<div class="col-lg-12 fieldGroup newappends"><div class="col-lg-3"><div class="form-group"><label for="toolname">Machine & Tool</label><select name="toolname<?php echo $l; ?>[]" id="toolname" class="form-control"><option value="">Select Machine & Tool</option><?php while ($rowtool = mysqli_fetch_object($restool)) { echo '<option value="'.$rowtool->id.'">' . $rowtool->toolname .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="macqty">Quantity</label><input type="text" name="macqty<?php echo $l; ?>[]" id="macqty" class="form-control"></div></div><div class="col-lg-2 removes"><div class="form-group removes" id="remove"><br><button id="addrem" class="btn btn-danger btn-xs removes">X</button></div><br></div></div>'); //add input box
		  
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
      $("#sub_work").change(function() { 
        var s_id = $(this).val();
        var p_id = $("#project_name").val();
        var spj = $("#sub_id").val();
        var nid = '<?php echo $l; ?>'
        //alert(nid);
        if(s_id != "") {
          $.ajax({
           	url:"getnewbom.php", 
            data:{sub_id:s_id,spj_id:spj, pid:p_id, newi:nid},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#deid").html(resp);
            }
          });
        } else {
          $("#deid").html("<p>NO RECORDS FOUND</p>");
        }
      });
    });
</script>

<script>
    	$(document).ready(function() {
      //$("#project_name").change(function() { 
        var project_id = $("#project_name").val(); 
        var sub_wo = $("#sub_id").val();
        if(project_id != "") {
          $.ajax({
            url:"getsubworkppr.php",
            data:{p_id:project_id,sub_id:sub_wo},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);			  
              $("[id='sub_work']").html(resp);			  
            }
          });
        }
      //});
    });
</script>



<script>
    $(document).ready(function() {
        var project_id = $("#project_name").val();
        var sub_wo = $("#sub_id").val();
        if(project_id != "") {
          $.ajax({
            url:"getdist.php",
            data:{p_id:project_id,sub_id:sub_wo},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);			  
              $("[id='dist_id']").html(resp);			  
            }
          });
        }

        if(project_id != "") {
          $.ajax({
            url:"getblk.php",
            data:{p_id:project_id,sub_id:sub_wo},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);			  
              $("[id='blk_id']").html(resp);			  
            }
          });
        }

        if(project_id != "") {
          $.ajax({
            url:"getgp.php",
            data:{p_id:project_id,sub_id:sub_wo},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);			  
              $("[id='gp_id']").html(resp);			  
            }
          });
        }

        if(project_id != "") {
          $.ajax({
            url:"getvlg.php",
            data:{p_id:project_id,sub_id:sub_wo},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);			  
              $("[id='vlg_id']").html(resp);			  
            }
          });
        }

        if(project_id != "") {
          $.ajax({
            url:"gethbt.php",
            data:{p_id:project_id,sub_id:sub_wo},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);			  
              $("[id='hbt']").html(resp);			  
            }
          });
        }
    });
</script>

<script>
    $(document).ready(function() {
     	$("#vlg_id").change(function() { 
	        var vlg_id = $(this).val();
	        var project_id = $("#project_name").val();
	        if(vlg_id != "") {
	          $.ajax({
	            url:"getsite_inchrg.php",
	            data:{vl_id:vlg_id,prj:project_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);			  
	              $("#site_engnr").html(resp);			  
	            }
	          });
	        }

	        if(vlg_id != "") {
	          $.ajax({
	            url:"getvndr_inchrg.php",
	            data:{vl_id:vlg_id,prj:project_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);			  
	              $("#vndr_name").html(resp);			  
	            }
	          });
	        }
     	});
    });
</script>

<script>
    $(document).ready(function() {
     	$("#sub_work").change(function() { 
	        var project_id = $("#project_name").val();
        	var sub_wo = $("#sub_id").val();
        	var bms = $(this).val();
        	var z = 1;
	        if(bms != "") {
	          $.ajax({
	            url:"getmnpwr.php",
	            data:{p_id:project_id,sub_id:sub_wo,bm_id:bms,nz:z},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);			  
	              $("#mnp").html(resp);			  
	            }
	          });
	        }
     	});
    });
</script>

<script>
    $(document).ready(function() {
     	$("#sub_work").change(function() { 
	        var project_id = $("#project_name").val();
        	var sub_wo = $("#sub_id").val();
        	var bms = $(this).val();
        	var z = 500;
	        if(bms != "") {
	          $.ajax({
	            url:"get_toolsasgn.php",
	            data:{p_id:project_id,sub_id:sub_wo,bm_id:bms,nz:z},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);			  
	              $("#tools_machine").html(resp);			  
	            }
	          });
	        }
     	});
    });
</script>

<script>
  $(document).ready(function() {
    $("#sub_work").change(function() { 
      var bms = $(this).val();
      var prj = $("#project_name").val();
      var subp = $("#sub_id").val();
      if(bms != "") {
        $.ajax({
          url:"getpprall.php",
          data:{bms_id:bms,pid:prj,spid:subp},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;
            var bms_id = str.split("*");

            document.getElementById("days").value = bms_id[0];
            document.getElementById("bill_plan_date").value = bms_id[1];
            document.getElementById("dpt_bill_value").value = bms_id[2];
            document.getElementById("work_sequence").value = bms_id[3];
            document.getElementById("sub_work_new").value = bms_id[4];
            document.getElementById("sub_work_next").value = bms_id[5];
            document.getElementById("manpower_money").value = bms_id[6];
            document.getElementById("material_money").value = bms_id[7];
            document.getElementById("machine_money").value = bms_id[8];

          }
        });
      } 
      	else if(bms == ""){
    
          	document.getElementById("days").value = '';
            document.getElementById("bill_plan_date").value = '';
            document.getElementById("dpt_bill_value").value = '';
            document.getElementById("work_sequence").value = '';
            document.getElementById("sub_work_new").value = '';
            document.getElementById("sub_work_next").value = '';
            document.getElementById("manpower_money").value = '';
            document.getElementById("material_money").value = '';
            document.getElementById("machine_money").value = '';
        }
    });
  });

</script>



<div class="totaladd">
				<fieldset style="border: 2px dashed black;">
					<div class="col-lg-12" style="margin-top: 12px;margin-bottom: 10px;">
						<div class="col-lg-2">
							<div class="form-group">
								<label for="dist_id">District</label>
								<select name="dist_id[]" id="dist_id" class="form-control dist" required>
									<option value="">------</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="blk_id">Block</label>
								<select name="blk_id[]" id="blk_id" class="form-control blk_id" required>
									<option value="">------</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="gp_id">Grama Panchayat</label>
								<select name="gp_id[]" id="gp_id" class="form-control gp_id" required>
									<option value="">------</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="vlg_id">Village</label>
								<select name="vlg_id[]" id="vlg_id" class="form-control vlg_id" required>
									<option value="">------</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="hbt">Habitat</label>
								<select name="hbt[]" id="hbt" class="form-control hbt" required>
									<option value="">------</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2" id="sub_work_block">
							<div class="form-group">
								<label for="sub_work">Billing Milestone</label>
								<select name="sub_work[]" id="sub_work" class="form-control sub_work" required>
									<option value="">------</option>
								</select>
							</div>
						</div>
						
					</div>
					<div class="col-lg-12">
						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_sequence">Sequence</label>
								<input type="text" name="work_sequence[]" id="work_sequence" class="form-control" placeholder="Enter Sequence" readonly>
							</div>
						</div>
						<div class="col-lg-2" id="sub_work_block">
							<div class="form-group">
								<label for="sub_work_new">After Finish BM</label>
								<input type="hidden" name="sub_work_new[]" id="sub_work_new" class="form-control" placeholder="Enter BM" readonly>
								<input type="text" name="sub_work_next[]" id="sub_work_next" class="form-control" placeholder="Enter BM" readonly>
							</div>
						</div>
						<div class="col-lg-3" id="site_engnr">
							<div class="form-group">
								<label for="site_engnr">Site Engineer Name</label>
								<input type="text" name="site_engnr[]" id="site_engnr" class="form-control" placeholder="Enter Site Engineer Name" required readonly>
							</div>
						</div>
						<div class="col-lg-3" id="vndr_name">
							<div class="form-group">
								<label for="vndr_name">Vendor Name</label>
								<input type="text" name="vndr_name[]" id="vndr_name" class="form-control" placeholder="Enter Vendor Name" required readonly>
							</div>
						</div>
						<!-- <div class="col-lg-3">
							<div class="form-group">
								<label for="work_rate">Planned Work Rate</label>
								<input type="text" name="work_rate[]" id="work_rate" class="form-control" placeholder="Enter Rate" required>
							</div>
						</div> -->
						<div class="col-lg-2">
							<div class="form-group">
								<label for="days">Need Work Days</label>
								<input type="text" name="days[]" id="days" class="form-control" placeholder="Enter No of Days" required readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="week_no">Week No</label>
								<input type="text" name="week_no[]" id="week_no" class="form-control" placeholder="Enter Week No" readonly>
							</div>
						</div>


						<div class="col-lg-2">
							<div class="form-group">
								<label for="plan_stdate">Work Start Date</label>
								<div class='input-group date' id='datetimepicker1'>
									<input type="text" class="form-control" name="plan_stdate[]" id="plan_stdate" required value="<?php if(isset($_GET['unique'])){echo $newfetch->plan_stdate;} ?>" onblur="addend();">
									<span class="input-group-addon">
		                          		<span class="glyphicon glyphicon-calendar"></span>
		                        	</span>
	                    		</div>
							</div>
						</div>
						
						<div class="col-lg-2">
							<div class="form-group">
								<label for="plan_enddate">Work End Date</label>
								<input type="text" class="form-control datepicker" name="plan_enddate[]" id="plan_enddate" required readonly>
							</div>
						</div>
						<!-- <div class="col-lg-12"> -->
						<div class="col-lg-2">
							<div class="form-group">
								<label for="manpower_money">Manpower Money</label>
								<input type="text" name="manpower_money[]" id="manpower_money" class="form-control" placeholder="Enter Amount" required readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="machine_money">Machine Money</label>
								<input type="text" name="machine_money[]" id="machine_money" class="form-control" placeholder="Enter Amount" required readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="material_money">Material Money</label>
								<input type="text" name="material_money[]" id="material_money" class="form-control" placeholder="Enter Amount" required readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="bill_plan_date">Billing Plan Date</label>
								<div class='input-group date' id='datetimepicker2'>
									<input type="text" class="form-control" name="bill_plan_date[]" id="bill_plan_date" required value="<?php if(isset($_GET['unique'])){echo $newfetch->plan_stdate;} ?>" onblur="adds()">
									<span class="input-group-addon">
		                          		<span class="glyphicon glyphicon-calendar"></span>
		                        	</span>
	                    		</div>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="dpt_bill_value">Department Billing Value</label>
								<input type="text" name="dpt_bill_value[]" id="dpt_bill_value" class="form-control" placeholder="Enter Billing Value" required readonly>
							</div>
						</div>
						
					<!-- </div> -->
						<!-- <div class="col-lg-2">
							<div class="form-group">
								<label for="qty_as_per">Quantity As Per</label>
								<select name="qty_as_per[]" id="qty_as_per" class="form-control" required>
									<option value="">Select Time</option>
									<option value="Day">Day</option>
									<option value="Week">Week</option>
									<option value="Month">Month</option>
									<option value="Year">Year</option>
								</select>
							</div>
						</div> -->
						<!-- <div class="col-lg-2">
							<div class="form-group" id="add"><br>
								<button id="addrem" class="btn btn-primary add">Add</button>
							</div><br>
						</div> -->
					</div>
					<div class="fieldGroup" style="margin-top: 30px;">
						<div class="col-lg-12" id="mnp">
							
						</div>
					</div>

					<div class="fieldGroups">
						<div class="col-lg-12" id="tools_machine">
							
						</div>
					</div>
						
					<div class="col-lg-12 deid" id="deid">
						
					</div>

					<div class="col-lg-12" style="float: right;">
						<div class="form-group" id="addtl"><br>
							<button id="addtl" class="btn btn-primary btn-xs addtl">+</button>
						</div><br>
					</div>
				</fieldset>
				</div>
				<br><br>
				<?php $l++; } ?>

				<?php 
					if (isset($_GET['unique'])) { ?>
						
					<div class="col-lg-2" style="float: right;" id="addtl">
						<button id="addtl" class="btn btn-primary btn-xs addtl">+</button>
					</div>

				<?php 
					$uid = $_GET['unique'];
					$fetchnew = mysqli_query($con,"SELECT x.*, y.`sub_bms`, y.`id` as subid, z.`distname`, a.`blockname`, b.`gpname`, c.`villagename`, d.`fullname`, e.`vendor_name` FROM `prj_ppr_subwork` x, `prj_sub_bms` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `mstr_emp` d, `prj_vendor` e WHERE x.`unique_id` = $uid AND x.`sub_work` = y.`id` AND x.`dist_id` = z.`id` AND x.`blk_id` = a.`id` AND x.`gp_id` = b.`id` AND x.`vlg_id` = c.`id` AND x.`site_engnr` = d.`id` AND x.`vndr_name` = e.`id` AND x.`status` = '1'");

					$jw = 1;											
					$cnt_row = mysqli_num_rows($fetchnew);
				}

					if (isset($_GET['unique'])){ 
									//for ($j=0; $j < $cnt_rows; $j++) {
						$j = 0;	
						while($newfetch = mysqli_fetch_object($fetchnew)){ 

				?>



	

		<script>
		    $(document).ready(function() {
		      $(".sub_work<?php echo $j;?>").change(function() { 
		        var s_id = $("#sub_work<?php echo $j;?>").val();
		        var p_id = $("#project_name").val();
		        var spj = $("#sub_id").val();
		        if(s_id != "") {
		          $.ajax({
		           url:"getnewbom.php", 
		            data:{sub_id:s_id, pid:p_id, spj_id:spj, row_count:<?php echo $j; ?>},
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
    $('#plan_stdate<?php echo $j; ?>').blur(function(){
		var tt = document.getElementById('plan_stdate<?php echo $j; ?>').value;
		//alert(tt);
		var dayst = parseInt(document.getElementById("days<?php echo $j; ?>").value);
		//alert(dayst);
		var newdate = new Date(tt);
		//alert(newdate);

		newdate.setDate(newdate.getDate() + dayst);
				    
		var dd = newdate.getDate();
		//alert(dd);
		var mm = newdate.getMonth() + 1;
		var y = newdate.getFullYear();

		var someFormattedDate = y + '-' + mm + '-' + dd;
		//alert(someFormattedDate);
		document.getElementById('plan_enddate<?php echo $j; ?>').value = someFormattedDate;


		var plndt = new Date(document.getElementById("plan_stdate<?php echo $j; ?>").value);
        //alert(plndt);
        var adjustedDate = plndt.getDate()+plndt.getDay();
        var prefixes = ['0', '1', '2', '3', '4', '5'];
        var res =  (parseInt(prefixes[0 | adjustedDate / 7])+1);
        document.getElementById("week_no<?php echo $j; ?>").value = "Week "+res;
        //alert("Week "+res);
        
	});
	});

</script>

<script>
  $(document).ready(function() {
    $("#sub_work<?php echo $j; ?>").change(function() { 
    	//alert('<?php echo $j; ?>');
      var bms = $(this).val();
      var prj = $("#project_name").val();
      var subp = $("#sub_id").val();
      if(bms != "") {
        $.ajax({
          url:"getpprall.php",
          data:{bms_id:bms,pid:prj,spid:subp},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;
            var bms_id = str.split("*");

            document.getElementById("days<?php echo $j; ?>").value = bms_id[0];
            
            document.getElementById("bill_plan_date<?php echo $j; ?>").value = bms_id[1];
            
            document.getElementById("dpt_bill_value<?php echo $j; ?>").value = bms_id[2];
            
            document.getElementById("work_sequence<?php echo $j; ?>").value = bms_id[3];
            
            document.getElementById("sub_work_new<?php echo $j; ?>").value = bms_id[4];
            document.getElementById("sub_work_next<?php echo $j; ?>").value = bms_id[5];
            document.getElementById("manpower_money<?php echo $j; ?>").value = bms_id[6];
            document.getElementById("material_money<?php echo $j; ?>").value = bms_id[7];
            document.getElementById("machine_money<?php echo $j; ?>").value = bms_id[8];

          }
        });
      } 
      	else if(bms == ""){
    
          	document.getElementById("days<?php echo $j; ?>").value = '';
            document.getElementById("bill_plan_date<?php echo $j; ?>").value = '';
            document.getElementById("dpt_bill_value<?php echo $j; ?>").value = '';
            document.getElementById("work_sequence<?php echo $j; ?>").value = '';
            document.getElementById("sub_work_new<?php echo $j; ?>").value = '';
            document.getElementById("sub_work_next<?php echo $j; ?>").value = '';
            document.getElementById("manpower_money<?php echo $j; ?>").value = '';
            document.getElementById("material_money<?php echo $j; ?>").value = '';
            document.getElementById("machine_money<?php echo $j; ?>").value = '';
        }
    });
  });

</script>

<script>
    $(document).ready(function() {
     	$("#vlg_id<?php echo $j; ?>").change(function() { 
	        var vlg_id = $(this).val();
	        var project_id = $("#project_name").val();
	        if(vlg_id != "") {
	          $.ajax({
	            url:"getsite_inchrg.php",
	            data:{vl_id:vlg_id,prj:project_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);	
	              //alert(resp);	  
	              $("#site_engnr<?php echo $j; ?>").html(resp);			  
	            }
	          });
	        }

	        if(vlg_id != "") {
	          $.ajax({
	            url:"getvndr_inchrg.php",
	            data:{vl_id:vlg_id,prj:project_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);			  
	              $("#vndr_name<?php echo $j; ?>").html(resp);			  
	            }
	          });
	        }
     	});
    });
</script>



<?php
		if(isset($_GET['plan_id'])){	
			$seltool = "SELECT * from `prj_tool` WHERE status= '1'";
			$restool = mysqli_query($con,$seltool);

			$prji = $_GET['plan_id'];
			
			$fets = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE project_id = $prji");
		}else{
			$seltool = "SELECT * from `prj_tool` WHERE status= '1'";
			$restool = mysqli_query($con,$seltool);

			$prji = $_GET['unique'];
			
			$fets = mysqli_query($con,"SELECT y.* FROM `prj_ppr_project` x, `prj_sub_bms` y WHERE x.`unique_id` = $prji AND y.project_id = x.project_name");
		}		
	?>
			

<script>
	$(document).ready(function() {		
    var max_field      = 100; //Maximum input boxes allowed
	
    var wrap         = $(".totaladd"); //Fields wrapper
    var add_mat      = $("#addtl"); //Add button ID
   
    var y = 1; //initlal text box count
    var max_fields = 10; //Maximum input boxes allowed
    var t = 47;
    var z = 10;
    var w = 30;

    var s = 150;

    $(add_mat).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			var mo = '<?php echo $j;?>';
           $(wrap).append('<div class="tappend col-lg-12" style="margin-top: 12px;margin-bottom: 10px;border: 2px dashed black;padding:20px;"><div class="col-lg-2"><div class="form-group"><label for="dist_id">District</label><select name="dist_id[]" id="dist_id'+z+'" class="form-control dist" required><option value="">------</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="blk_id">Block</label><select name="blk_id[]" id="blk_id'+z+'" class="form-control blk_id" required><option value="">------</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="gp_id">Grama Panchayat</label><select name="gp_id[]" id="gp_id'+z+'" class="form-control gp_id" required><option value="">------</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vlg_id">Village</label><select name="vlg_id[]" id="vlg_id'+z+'" class="form-control vlg_id" required><option value="">------</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="hbt">Habitat</label><select name="hbt[]" id="hbt'+z+'" class="form-control hbt" required><option value="">------</option></select></div></div><div class="col-lg-2" id="sub_work_block"><div class="form-group"> <label for="sub_work">Billing Milestone</label> <select name="sub_work[]" id="sub_work'+t+'" class="form-control sub_work" required><option value="">Select Sub Work</option> <?php while ($rowf = mysqli_fetch_object($fets)) { echo '<option value="' . $rowf->id .'">' . $rowf->sub_bms.'</option>'; } ?></select></div></div><div class="col-lg-2"><div class="form-group"> <label for="work_sequence">Sequence</label> <input type="text" name="work_sequence[]" id="work_sequence'+z+'" class="form-control" placeholder="Enter Sequence" readonly></div></div><div class="col-lg-2" id="sub_work_block"><div class="form-group"> <label for="sub_work[]">After Finish BM</label> <input type="hidden" name="sub_work_new[]" id="sub_work_new'+z+'" class="form-control" placeholder="Enter BM" readonly><input type="text" name="sub_work_next[]" id="sub_work_next'+z+'" class="form-control" placeholder="Enter BM" readonly></div></div><div class="col-lg-3" id="site_engnrr'+z+'"><div class="form-group"><label for="site_engnr">Site Engineer Name</label><input type="text" name="site_engnr[]" class="form-control" placeholder="Enter Site Engineer Name" required readonly></div></div><div class="col-lg-3" id="vndr_name'+z+'"><div class="form-group"><label for="vndr_name">Vendor Name</label><input type="text" name="vndr_name[]" class="form-control" placeholder="Enter Vendor Name" required readonly></div></div><div class="col-lg-2"><div class="form-group"><label for="days">Need Work Days</label><input type="text" name="days[]" id="days'+z+'" class="form-control" placeholder="Enter No of Days" required readonly></div></div><div class="col-lg-2"><div class="form-group"><label for="week_no">Week No</label><input type="text" name="week_no[]" id="week_no'+z+'" class="form-control" placeholder="Enter Week No" readonly></div></div><div class="col-lg-2"><div class="form-group"><label for="plan_stdate">Work Start Date</label><div class="input-group date" id="datetimepicker1'+z+'"><input type="text" class="form-control" name="plan_stdate[]" id="plan_stdate'+z+'" required><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div class="col-lg-2"><div class="form-group"><label for="plan_enddate">Work End Date</label><input type="text" class="form-control datepicker" name="plan_enddate[]" id="plan_enddate'+z+'" required readonly></div></div><div class="col-lg-2"><div class="form-group"> <label for="manpower_money">Manpower Money</label> <input type="text" name="manpower_money[]" id="manpower_money'+z+'" class="form-control" placeholder="Enter Amount" required readonly></div></div><div class="col-lg-2"><div class="form-group"> <label for="machine_money">Machine Money</label> <input type="text" name="machine_money[]" id="machine_money" class="form-control" placeholder="Enter Amount" required readonly></div></div><div class="col-lg-2"><div class="form-group"> <label for="material_money">Material Money</label> <input type="text" name="material_money[]" id="material_money'+z+'" class="form-control" placeholder="Enter Amount" required readonly></div></div><div class="col-lg-2"><div class="form-group"> <label for="bill_plan_date">Billing Plan Date</label><div class="input-group date" id="datetimepicker2'+z+'"> <input type="text" class="form-control" name="bill_plan_date[]" id="bill_plan_date'+z+'" required onblur="adds()"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span></div></div></div><div class="col-lg-3"><div class="form-group"> <label for="dpt_bill_value">Department Billing Value</label> <input type="text" name="dpt_bill_value[]" id="dpt_bill_value'+z+'" class="form-control" placeholder="Enter Billing Value" required readonly></div></div><div class="col-lg-12" id="mnp'+z+'"></div><div class="col-lg-12" id="tools_machine'+t+'"></div><div class="col-lg-12 deid" id="deid'+t+'"></div><button id="removet" class="btn btn-danger btn-xs removet" style="margin-top:50px;float:right;">X</button></div>'); //add input box
		  
			}else{
				alert('Maximum '+max_field+' groups are allowed.');
			}

			$("#plan_stdate"+z).blur(function(){ 
				//alert(z);
				var q = z-1;
				//function adds'.q.'(){
					var tt = document.getElementById('plan_stdate'+q).value;
					//alert(tt);
					var dayst = parseInt(document.getElementById("days"+q).value);
					//alert(dayst);
					var newdate = new Date(tt);
					//alert(newdate);

					newdate.setDate(newdate.getDate() + dayst);
							    
					var dd = newdate.getDate();
					//alert(dd);
					var mm = newdate.getMonth() + 1;
					var y = newdate.getFullYear();

					var someFormattedDate = y + '-' + mm + '-' + dd;
					//alert(someFormattedDate);
					document.getElementById('plan_enddate'+q).value = someFormattedDate;
				//}


				var plndt = new Date(document.getElementById('plan_stdate'+q).value);
		        var adjustedDate = plndt.getDate()+plndt.getDay();
		        var prefixes = ['0', '1', '2', '3', '4', '5'];
		        var res =  (parseInt(prefixes[0 | adjustedDate / 7])+1);
		        document.getElementById('week_no'+q).value = "Week "+res;
			});


			//$("#addtl").click(function(){ 
				//alert(t);
				
				$("#sub_work"+t).change(function() { 
					var key = t-1;
					var chn = z-1;
					//alert(chn);
			        var s_id = $(this).val();
			        var p_id = $("#project_name").val();
			        var spj = $("#sub_id").val();
			        var nid = 200;
			        if(s_id != "") {
			          $.ajax({
			           	url:"getnewbom.php", 
			            data:{sub_id:s_id,spj_id:spj, pid:p_id, newi:nid},
			            type:'POST',
			            success:function(response) {
			              var resp = $.trim(response);
			              $("#deid"+key).html(resp);
			            }
			          });
			        }else {
			          $("#deid").html("<p>NO RECORDS FOUND</p>");
			        }

			        var project_id = $("#project_name").val();
        			var sub_wo = $("#sub_id").val();
		        	var bms = $(this).val();
			        if(bms != "") {
			          $.ajax({
			            url:"getmnpwr.php",
			            data:{p_id:project_id,sub_id:sub_wo,bm_id:bms,nz:chn},
			            type:'POST',
			            success:function(response) {
			              var resp = $.trim(response);			  
			              $("#mnp"+chn).html(resp);			  
			            }
			          });
			        }

			        
			          var bms = $(this).val();
				      var prj = $("#project_name").val();
				      var subp = $("#sub_id").val();
				      if(bms != "") {
				        $.ajax({
				          url:"getpprall.php",
				          data:{bms_id:bms,pid:prj,spid:subp},
				          type:'POST',

				          success:function(response) {

				            var resp = $.trim(response);

				            var str = resp;
				            var bms_id = str.split("*");
				            //var kg = m+1;
				            document.getElementById("days"+chn).value = bms_id[0];
				            document.getElementById("bill_plan_date"+chn).value = bms_id[1];
				            document.getElementById("dpt_bill_value"+chn).value = bms_id[2];
				            document.getElementById("work_sequence"+chn).value = bms_id[3];
				            document.getElementById("sub_work_new"+chn).value = bms_id[4];
            				document.getElementById("sub_work_next"+chn).value = bms_id[5];
            				document.getElementById("manpower_money"+chn).value = bms_id[6];
            				document.getElementById("material_money"+chn).value = bms_id[7];

				          }
				        });
				      } 
				      	else if(bms == ""){
				    
				          	document.getElementById("days"+chn).value = '';
				            document.getElementById("bill_plan_date"+chn).value = '';
				            document.getElementById("dpt_bill_value"+chn).value = '';
				            document.getElementById("work_sequence"+chn).value = '';
							document.getElementById("sub_work_new"+chn).value = '';
							document.getElementById("sub_work_next"+chn).value = '';
							document.getElementById("manpower_money"+chn).value = '';
            				document.getElementById("material_money"+chn).value = '';       
				        }
			    });
			//});

			//$("#addtl").click(function(){ 
				var q = z-1;
		        var project_id = $("#project_name").val();
		        var sub_wo = $("#sub_id").val();
		        if(project_id != "") {
		          $.ajax({
		            url:"getdist.php",
		            data:{p_id:project_id,sub_id:sub_wo},
		            type:'POST',
		            success:function(response) {
		            	var re = q+1;
		            	//alert("#dist_id"+re);
		              var resp = $.trim(response);			  
		              $("#dist_id"+re).html(resp);			  
		            }
		          });
		        }

		        if(project_id != "") {
		        	//alert(q);
		          $.ajax({
		            url:"getblk.php",
		            data:{p_id:project_id,sub_id:sub_wo},
		            type:'POST',
		            success:function(response) {
		            	var re = q+1;
		              var resp = $.trim(response);			  
		              $("#blk_id"+re).html(resp);			  
		            }
		          });
		        }

		        if(project_id != "") {
		          $.ajax({
		            url:"getgp.php",
		            data:{p_id:project_id,sub_id:sub_wo},
		            type:'POST',
		            success:function(response) {
		            	var re = q+1;
		              var resp = $.trim(response);			  
		              $("#gp_id"+re).html(resp);			  
		            }
		          });
		        }

		        if(project_id != "") {
		          $.ajax({
		            url:"getvlg.php",
		            data:{p_id:project_id,sub_id:sub_wo},
		            type:'POST',
		            success:function(response) {
		            	var re = q+1;
		              var resp = $.trim(response);			  
		              $("#vlg_id"+re).html(resp);			  
		            }
		          });
		        }

		        if(project_id != "") {
		          $.ajax({
		            url:"gethbt.php",
		            data:{p_id:project_id,sub_id:sub_wo},
		            type:'POST',
		            success:function(response) {
		            	var re = q+1;
		              var resp = $.trim(response);			  
		              $("#hbt"+re).html(resp);			  
		            }
		          });
		        }
		      
		        //alert(re);
		        $("#vlg_id"+z).change(function() { 
		        	var a = z-1;
		        	//alert(a);
			        var vlg_id = $(this).val();
			        var project_id = $("#project_name").val();
			        if(vlg_id != "") {
			          $.ajax({
			            url:"getsite_inchrg.php",
			            data:{vl_id:vlg_id,prj:project_id},
			            type:'POST',
			            success:function(response) {
			            	//var re = a+1;
			              var resp = $.trim(response);			  
			              $("#site_engnrr"+a).html(resp);			  
			            }
			          });
			        }

			        if(vlg_id != "") {
			          $.ajax({
			            url:"getvndr_inchrg.php",
			            data:{vl_id:vlg_id,prj:project_id},
			            type:'POST',
			            success:function(response) {
			            	//var re = a+1;
			              var resp = $.trim(response);			  
			              $("#vndr_name"+a).html(resp);			  
			            }
			          });
			        }
		     	});

		     	$(function () {
				    $('#datetimepicker1'+z).datetimepicker({format:'YYYY-MM-DD'});
				    $('#datetimepicker2'+z).datetimepicker({format:'YYYY-MM-DD'});
				    $('#datetimepicker3'+z).datetimepicker({format:'YYYY-MM-DD'});
				});
		     //});
			//alert(z);
			

				//$("#addtl").click(function(){
					
				//});
		   // });


<?php
	$seltool = "SELECT * from `prj_tool` WHERE status= '1'";
	$restool = mysqli_query($con,$seltool);
?>

	    var max_fieldN = 100; //Maximum input boxes allowed
    	var wrapNew         = $("#fieldGroups"+t); //Fields wrapper
    	var add_materialN      = $(".adds"); //Add button ID
   
    	var a = 1; //initlal text box count
    	
    	$(add_materialN).click(function(f){ //on add input button click
    		var nt = s-1;
    		//alert(nt);
        	f.preventDefault();
        	if(a < max_field){ //max input box allowed
            	a++; //text box increment
			
           		$(wrapNew).append('<div class="col-lg-12 newappends"><div class="col-lg-3"><div class="form-group"><label for="toolname">Machine & Tool</label><select name="toolname'+nt+'[]" id="toolname" class="form-control"><option value="">Select Machine & Tool</option><?php while ($rowtool = mysqli_fetch_object($restool)) { echo '<option value="'.$rowtool->id.'">' . $rowtool->toolname .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="macqty">Quantity</label><input type="text" name="macqty'+nt+'[]" id="macqty" class="form-control"></div></div><button id="addrem" class="btn btn-danger btn-xs removes" style="margin-top:25px;">X</button></div>'); //add input box
		  
			}else{
				alert('Maximum '+max_field+' groups are allowed.');
			}
			//nt++;
			
    	});
   
    	$(wrapNew).on("click",".removes", function(f){ //user click on remove text
        	f.preventDefault(); 
			$(this).parent('.newappends').remove(); 
			a--;
    	});

	t++;
	z++;
	s++;
	nid++;
    
	});		
   
    $(wrap).on("click",".removet", function(f){ //user click on remove text
        f.preventDefault(); 
		$(this).parent('.tappend').remove(); y--;
    });
});
</script>



			
				<div class="tappend col-lg-12" style="margin-top: 20px;">
					<fieldset style="border: 2px dashed black;">
					<div class="col-lg-12" style="margin-top: 12px;margin-bottom: 10px;">
		<?php 
			$uid = $_GET['unique'];
			
			$sqlp = mysqli_query($con,"SELECT y.* FROM `prj_order` x,`prj_order_details` y, `prj_ppr_project` z WHERE z.unique_id = $uid AND z.`project_name` = x.project_name AND z.`sub_id` = y.sp_name AND  x.`unique_id` = y.`unique_id` AND x.`status` = '1'");
			$ftcu = mysqli_fetch_object($sqlp);  
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT y.* FROM `prj_order_add` x, `prj_district` y WHERE x.`unique_id` = $ftcu->unique_id AND x.`did` = y.`id` AND y.`status` = '1'");
	        
	    ?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="dist_id">District</label>
								<select name="dist_id[]" id="dist_id" class="form-control dist" required>
									<?php
									
										echo '<option value="'. $newfetch->dist_id . '">' . $newfetch->distname .'</option>';
									?>
									<option value="">------</option>
									<?php while ($row = mysqli_fetch_object($sql_fetchs)) { ?>
										<?php echo "<option value='" . $row->id ."'>" . $row->distname."</option>";
									} ?>
								</select>
							</div>
						</div>

		<?php 

			$uid = $_GET['unique'];
			
			$sqlp = mysqli_query($con,"SELECT y.* FROM `prj_order` x,`prj_order_details` y, `prj_ppr_project` z WHERE z.unique_id = $uid AND z.`project_name` = x.project_name AND z.`sub_id` = y.sp_name AND  x.`unique_id` = y.`unique_id` AND x.`status` = '1'");
			$ftcu = mysqli_fetch_object($sqlp);  
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT y.* FROM `prj_order_add` x, `prj_block` y WHERE x.`unique_id` = $ftcu->unique_id AND x.`bid` = y.`id` AND y.`status` = '1'");
	        
	    ?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="blk_id">Block</label>
								<select name="blk_id[]" id="blk_id" class="form-control blk_id" required>
									<?php
									
										echo '<option value="'. $newfetch->blk_id . '">' . $newfetch->blockname .'</option>';
									?>
									<option value="">------</option>
									<?php while ($row = mysqli_fetch_object($sql_fetchs)) { ?>
										<?php echo "<option value='" . $row->id ."'>" . $row->blockname."</option>";
									} ?>
								</select>
							</div>
						</div>

		<?php 

			$uid = $_GET['unique'];
			
			$sqlp = mysqli_query($con,"SELECT y.* FROM `prj_order` x,`prj_order_details` y, `prj_ppr_project` z WHERE z.unique_id = $uid AND z.`project_name` = x.project_name AND z.`sub_id` = y.sp_name AND  x.`unique_id` = y.`unique_id` AND x.`status` = '1'");
			$ftcu = mysqli_fetch_object($sqlp);  
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT y.* FROM `prj_order_add` x, `prj_gpanchayat` y WHERE x.`unique_id` = $ftcu->unique_id AND x.`gid` = y.`id` AND y.`status` = '1'");
	        
	    ?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="gp_id">Grama Panchayat</label>
								<select name="gp_id[]" id="gp_id" class="form-control gp_id" required>
									<?php
									
										echo '<option value="'. $newfetch->gp_id . '">' . $newfetch->gpname .'</option>';
									?>
									<option value="">------</option>
									<?php while ($row = mysqli_fetch_object($sql_fetchs)) { ?>
										<?php echo "<option value='" . $row->id ."'>" . $row->gpname."</option>";
									} ?>
								</select>
							</div>
						</div>

		<?php 

			$uid = $_GET['unique'];
			
			$sqlp = mysqli_query($con,"SELECT y.* FROM `prj_order` x,`prj_order_details` y, `prj_ppr_project` z WHERE z.unique_id = $uid AND z.`project_name` = x.project_name AND z.`sub_id` = y.sp_name AND  x.`unique_id` = y.`unique_id` AND x.`status` = '1'");
			$ftcu = mysqli_fetch_object($sqlp);  
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT y.* FROM `prj_order_add` x, `prj_village` y WHERE x.`unique_id` = $ftcu->unique_id AND x.`vid` = y.`id` AND y.`status` = '1'");
	        
	    ?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="vlg_id">Village</label>
								<select name="vlg_id[]" id="vlg_id<?php echo $j; ?>" class="form-control vlg_id" required>
									<?php
									
										echo '<option value="'. $newfetch->vlg_id . '">' . $newfetch->villagename .'</option>';
									?>
									<option value="">------</option>
									<?php while ($row = mysqli_fetch_object($sql_fetchs)) { ?>
										<?php echo "<option value='" . $row->id ."'>" . $row->villagename."</option>";
									} ?>
								</select>
							</div>
						</div>

		<?php 

			$uid = $_GET['unique'];
			
			$sqlp = mysqli_query($con,"SELECT y.* FROM `prj_order` x,`prj_order_details` y, `prj_ppr_project` z WHERE z.unique_id = $uid AND z.`project_name` = x.project_name AND z.`sub_id` = y.sp_name AND  x.`unique_id` = y.`unique_id` AND x.`status` = '1'");
			$ftcu = mysqli_fetch_object($sqlp);  
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT `habitatname` FROM `prj_order_add` WHERE `unique_id` = $ftcu->unique_id AND `status` = '1'");
	        
	    ?>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="hbt">Habitat</label>
								<select name="hbt[]" id="hbt" class="form-control hbt" required>
									<?php
									
										echo '<option value="'. $newfetch->hbt . '">' . $newfetch->hbt .'</option>';
									?>
									<option value="">------</option>
									<?php while ($row = mysqli_fetch_object($sql_fetchs)) { ?>
										<?php echo "<option value='" . $row->habitatname ."'>" . $row->habitatname."</option>";
									} ?>
								</select>
							</div>
						</div>

		<?php 
			$unq = $_GET['unique'];        
	        $sql_fetchs = mysqli_query($con,"SELECT x.* FROM `prj_sub_bms` x, `prj_ppr_project` y WHERE y.unique_id = $unq AND x.`project_id` = y.project_name");
	    ?>
						<div class="col-lg-2" id="sub_work_block">
							<div class="form-group">
								<label for="sub_work">Billing Milestone</label>
								<select name="sub_work[]" id="sub_work<?php echo $j;?>" class="form-control sub_work<?php echo $j;?>" required>

								<?php
									
									echo '<option value="'. $newfetch->subid . '">' . $newfetch->sub_bms .'</option>';
								?>

									<option value="">------</option>
									<?php while ($row = mysqli_fetch_array($sql_fetchs)) { ?>
										<?php echo "<option value='" . $row['id'] ."'>" . $row['sub_bms']."</option>";
									} ?>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_sequence">Sequence</label>
								<input type="text" name="work_sequence[]" id="work_sequence<?php echo $j;?>" class="form-control" required readonly value="<?php echo $newfetch->work_sequence; ?>">
							</div>
						</div>
						<div class="col-lg-2" id="sub_work_block">
				<?php
					$nsb = $newfetch->sub_work_new;
					//echo $nsb;

                    $newfet = mysqli_query($con, "SELECT * FROM `prj_sub_bms`  WHERE id = $nsb");
                    //echo "SELECT * FROM `prj_sub_bms`  WHERE id = $nsb AND `status` = '1'";
                    //$r_cnt = mysqli_num_rows($newfet);
                    $sels = mysqli_fetch_object($newfet); 
				?>
							<div class="form-group">
								<label for="sub_work[]">After Finish BM</label>
								<input type="hidden" name="sub_work_new[]" id="sub_work_new<?php echo $j;?>" class="form-control" placeholder="Enter BM" readonly value="<?php echo $sels->id; ?>">
								<input type="text" name="sub_work_next[]" id="sub_work_next<?php echo $j;?>" class="form-control" readonly value="<?php echo $sels->sub_bms; ?>">
							</div>
						</div>
						<div class="col-lg-3" id="site_engnr<?php echo $j; ?>">
							<div class="form-group">
								<label for="site_engnr">Site Engineer Name</label>
								<input type="text" name="site_engnr[]" id="site_engnr" class="form-control" placeholder="Enter Site Engineer Name" required readonly value="<?php echo $newfetch->fullname; ?>">

								<input type="hidden" name="site_engnr_id[]" id="site_engnr_id" class="form-control" placeholder="Enter Site Engineer Name" required readonly value="<?php echo $newfetch->site_engnr; ?>">
							</div>
						</div>
						<div class="col-lg-3" id="vndr_name<?php echo $j; ?>">
							<div class="form-group">
								<label for="vndr_name">Vendor Name</label>
								<input type="text" name="vndr_name[]" id="vndr_name" class="form-control" placeholder="Enter Vendor Name" required readonly value="<?php if(isset($_GET['unique'])){echo $newfetch->vendor_name;} ?>">

								<input type="hidden" name="vndr_id[]" id="vndr_id" class="form-control" placeholder="Enter Site Engineer Name" required readonly value="<?php if(isset($_GET['unique'])){echo $newfetch->vndr_name;} ?>">
							</div>
						</div>
						<!-- <div class="col-lg-3">
							<div class="form-group">
								<label for="work_rate">Planned Work Rate</label>
								<input type="text" name="work_rate[]" id="work_rate" class="form-control" placeholder="Enter Rate" required>
							</div>
						</div> -->
						
						<div class="col-lg-2">
							<div class="form-group">
								<label for="days">Need Work Days</label>
								<input type="text" name="days[]" id="days<?php echo $j;?>" class="form-control" placeholder="Enter No of Days" required value="<?php if(isset($_GET['unique'])){echo $newfetch->days;} ?>" readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="week_no">Week No</label>
								<input type="text" name="week_no[]" id="week_no<?php echo $j; ?>" class="form-control" readonly value="<?php echo $newfetch->week_no; ?>">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="plan_stdate">Work Start Date</label>
								<div class='input-group date' id='datetimepicker1'>
									<input type="text" class="form-control" name="plan_stdate[]" id="plan_stdate<?php echo $j;?>" required value="<?php if(isset($_GET['unique'])){echo $newfetch->plan_stdate;} ?>" onblur="addend();">
									<span class="input-group-addon">
		                          		<span class="glyphicon glyphicon-calendar"></span>
		                        	</span>
	                    		</div>
							</div>
						</div>
						
						<div class="col-lg-2">
							<div class="form-group">
								<label for="plan_enddate">Work End Date</label>
								<input type="text" class="form-control" name="plan_enddate[]" id="plan_enddate<?php echo $j;?>" required readonly value="<?php if(isset($_GET['unique'])){echo $newfetch->plan_enddate;} ?>">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="manpower_money">Manpower Money</label>
								<input type="text" name="manpower_money[]" id="manpower_money<?php echo $j;?>" class="form-control" placeholder="Enter Amount" required value="<?php if(isset($_GET['unique'])){echo $newfetch->manpower_money;} ?>" readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="machine_money">Machine Money</label>
								<input type="text" name="machine_money[]" id="machine_money<?php echo $j;?>" class="form-control" placeholder="Enter Amount" required value="<?php if(isset($_GET['unique'])){echo $newfetch->machine_money;} ?>" readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="material_money">Material Money</label>
								<input type="text" name="material_money[]" id="material_money<?php echo $j;?>" class="form-control" placeholder="Enter Amount" required value="<?php if(isset($_GET['unique'])){echo $newfetch->material_money;} ?>" readonly>
							</div>
						</div>
						
						<div class="col-lg-2">
							<div class="form-group">
								<label for="bill_plan_date">Billing Plan Date</label>
								<div class='input-group date' id='datetimepicker2'>
									<input type="text" class="form-control" name="bill_plan_date[]" id="bill_plan_date<?php echo $j; ?>" required value="<?php if(isset($_GET['unique'])){echo $newfetch->bill_plan_date;} ?>" onblur="adds<?php echo $j; ?>()">
									<span class="input-group-addon">
		                          		<span class="glyphicon glyphicon-calendar"></span>
		                        	</span>
	                    		</div>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="dpt_bill_value">Department Billing Value</label>
								<input type="text" name="dpt_bill_value[]" id="dpt_bill_value<?php echo $j; ?>" class="form-control" placeholder="Enter Billing Value" required value="<?php if(isset($_GET['unique'])){echo $newfetch->dpt_bill_value;} ?>" readonly>
							</div>
						</div>
					</div>
					
				</fieldset>

				</div>
				
				<?php $j++; } }  ?>
				<?php if(isset($_GET['unique'])){ ?>
					<div class="totaladd">
				</div>
			<?php } ?>

			
				<div class="col-lg-12" style="margin-top: 20px;">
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
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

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
