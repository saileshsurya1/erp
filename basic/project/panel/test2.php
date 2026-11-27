<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<link rel="stylesheet" href="chosen/chosen.css">
<script src="../../js/jquery.min.js"></script>
<script src="../../js/bootstrap.min.js"></script>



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



<div class="col-lg-3" id="supply">
						<div class="addSites">
							<div class="form-group">
		                      <label for="site_name">Site Name ( <span id="testd" style="color: red;font-weight: bold;font-size: 15px;"></span> Sites Selected )</label>
							  	<div id="site_nameq">
<?php
									$uni = '48';	
									$new = "SELECT y.`habitatname` FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = '$uni' AND x.`unique_id` = y.`unique_id` AND x.`status` ='1' ";
									$ress = mysqli_query($con,$new); 
								?>
							  		<select name="site_namem[]" id="site_name" data-placeholder="Choose Site..." class="form-control" multiple>
								  		<option value="">Select Site Name</option>
								  		<?php while ($rows = mysqli_fetch_assoc($ress)) {
								  		
								  		 echo "<option value='" . $rows['habitatname'] ."'>" . $rows['habitatname']."</option>";
										}?>
									</select></div>
		                    </div>
						</div>
						<button type="button" class="chosen-toggle select btn btn-success" id="select">Select all sites</button>
  						<button type="button" class="chosen-toggle deselect btn btn-danger" id="deselect">Deselect all sites</button>
					</div>


				<script>
						$(document).ready(function(){
							$('#select').click(function(){
								$('#site_name option').prop('selected', true).trigger('chosen:updated');
								$("#site_name").trigger('change');
								var slct = $("#site_name :selected").length;
								$("#testd").text(slct);
							});
							$('#deselect').click(function(){
								$("#site_name option:selected").removeAttr("selected").trigger('chosen:updated');
								$("#site_name").trigger('change');
								var slct = $("#site_name :selected").length;
								$("#testd").text(slct);
							});
						});
					</script> 

<script>
	$(document).ready(function(){
		$('#supply select').chosen({width: "300px"});
	});
</script>
























<div class="col-lg-4" id="manual">
<div class="addSite">
							<div class="col-lg-10">
		                    	<?php
									$uni = '48';	
									$new = "SELECT y.`habitatname` FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = '$uni' AND x.`unique_id` = y.`unique_id` AND x.`status` ='1' ";
									$ress = mysqli_query($con,$new); 
								?>

								<div class="form-group">
			                      <label for="site_name">Site Name ( <span id="testd1" style="color: red;font-weight: bold;font-size: 15px;"></span> Sites Selected )</label>
								  	<select name="site_namem[]" id="site_namem" data-placeholder="Choose Site..." class="form-control" multiple>
								  		<option value="">Select Site Name</option>
								  		<?php while ($rows = mysqli_fetch_assoc($ress)) {
								  		
								  		 echo "<option value='" . $rows['habitatname'] ."'>" . $rows['habitatname']."</option>";
										}?>
									</select>
			                    </div>
			                    <button type="button" class="chosen-toggle select btn btn-success" id="select1">Select all sites</button>
  								<button type="button" class="chosen-toggle deselect btn btn-danger" id="deselect1">Deselect all sites</button>
							</div>
						</div>
</div>
						<script>
						$(document).ready(function(){
							$("#site_namem").change(function(){
								var slct = $("#site_namem :selected").length;
								$("#testd1").text(slct);
							});
							$('#select1').click(function(){
								$('#site_namem option').prop('selected', true).trigger('chosen:updated');
								$("#site_namem").trigger('change');
								var dslct = $("#site_namem :selected").length;
								$("#testd1").text(dslct);
							});
							$('#deselect1').click(function(){
								$("#site_namem option:selected").removeAttr("selected").trigger('chosen:updated');
								$("#site_namem").trigger('change');
								var dslct = $("#site_namem :selected").length;
								$("#testd1").text(dslct);
							});
						});
					</script>


<script>
	$(document).ready(function(){
		$('#manual select').chosen({width: "300px"});
	});
</script>

<script src="chosen/chosen.jquery.js" type="text/javascript"></script>
  	<!-- init.js called after the DOM load -->
<script src="chosen/init.js" type="text/javascript" charset="utf-8"></script>