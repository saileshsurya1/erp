<?php include("../../config.php"); ?>

<style>
    .chosen-choices{
		    height:150px;
		    overflow:scroll;
		}
</style>

<link rel="stylesheet" href="chosen/chosen.css">
<script src="../../js/jquery.min.js"></script>

<?php
	$sb_id = $_POST['sb_id'];
	$prj_id = $_POST['prj_id'];
	$sp = $_POST['sp'];
	if(isset($_POST['sb_id'])) { ?>
	
<select name="site_name[]" id="site_name" data-placeholder="Choose Site..." multiple class="form-control" style="width: 300px;" required>

		<?php
			$qry = mysqli_query($con,"SELECT x.unique_id FROM prj_order x, prj_order_details y WHERE x.id = $prj_id AND x.unique_id = y.unique_id AND y.sp_name = $sp ");
			$ftch = mysqli_fetch_object($qry);

  			$site_qry = mysqli_query($con,"SELECT `habitatname` FROM `prj_order_add`  WHERE `unique_id` = $ftch->unique_id AND `status` ='1' AND `habitatname` NOT IN (SELECT y.site_name FROM prj_requisition x, prj_requisition_sites y,prj_req_approval z WHERE x.project_name = $prj_id AND x.sp_id = $sp AND y.bms_id = $sb_id AND x.unique_id = y.unique_id and x.unique_id = z.unique_id and z.approve!='2') ");



  			while ($rows = mysqli_fetch_object($site_qry)) {
  		
  		 		echo "<option value='" . $rows->habitatname ."'>" . $rows->habitatname."</option>";
		    } 
		}
	    ?>

</select>

<script>
	$(document).ready(function(){
		$('#supply select').chosen({width: "300px"});
	});
</script>





<!-- <script>
	$('#select').click(function(){
		$('#site_name option').prop('selected', true).trigger('chosen:updated');
		var slct = $("#site_name :selected").length;
		$("#testd").text(slct);
	});
	$('#deselect').click(function(){
		$("#site_name option:selected").removeAttr("selected").trigger('chosen:updated');
		var slct = $("#site_name :selected").length;
		$("#testd").text(slct);
	});
</script> -->



<script src="chosen/chosen.jquery.js" type="text/javascript"></script>
  	<!-- init.js called after the DOM load -->
<script src="chosen/init.js" type="text/javascript" charset="utf-8"></script>