<?php include("../../config.php");
session_start();
 ?>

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
	$sbw_id = $_POST['sbw_id'];
	$prj_id = $_POST['prj_id'];
	$sp = $_POST['sp'];
if(isset($_POST['sb_id'])) { ?>
	


<button type="button" id="Modal" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal">View Sites</button>

<!-- Modal -->
<div id="myModal" class="modal fade" data-backdrop="static" role="dialog">
  <div class="modal-dialog" style="width:900px;">

    <!-- Modal content-->
    <div class="modal-content" style="overflow-x: scroll; height: 600px;">
      <div class="modal-header">
        <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
        <h4 class="modal-title">Site Details 
        	<div class="pull-right">
        	<button type="button" name="matrll_add" class="btn btn-warning site_manual">Add material</button>
        </div></h4>
        
      </div>
      <div class="modal-body">
      	<div class="table-responsive">
      		
      	<table  class="table table-bordered table-hover">
      		<thead>
      			<tr>
      			<th><input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat"  style="float: left;display: none;"> SL NO</th>
      			<th>BLOCK</th>
      			<th>GP</th>
      			<th>VILLAGE</th>
      			<th>HABITAT</th>
      			<th>NO OF UNIT
      				<input type="hidden" name="bms_supply" id="bms_supply" value="<?php echo $sb_id; ?>">
      				<input type="hidden" name="bms_work" id="bms_work" value="<?php echo $sbw_id; ?>">
      			</th>
      			<th>Action</th>
      		</tr>
      		</thead>
      		
	      	<tbody>
	      		<?php 
	      		$i=1;
	      		 $sql_habit=mysqli_query($con,"SELECT DISTINCT y.*, x.`project_name`, z.`distname`, a.`blockname`, b.`gpname`, c.`villagename` FROM `prj_order` x, `prj_order_add` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c WHERE x.`id` = $prj_id AND x.`unique_id` = y.`unique_id` AND y.`did` = z.`id` AND y.`bid` = a.`id` AND y.`gid` = b.`id` AND y.`vid` = c.`id` AND x.`status` = '1' ORDER BY y.`id`  ");
	      		 while($ftch1 = mysqli_fetch_object($sql_habit))
	    			{

	      		 ?>
	      		<tr>
	      			<td><input type="radio" class="form-check-input choose_sitemtrl" id="choose_site<?php echo $i; ?>" name="choose_site[]"  value="<?php echo $ftch1->habitatname; ?>"> <?php echo $i; ?></td>
	      			<td><?php echo $ftch1->blockname; ?> 
	      			<input type="hidden" name="block_id[]" id="block_id<?php echo $i;?>" class="form-control qtt"  value="<?php echo $ftch1->bid; ?>">
	      			
	      			<input type="hidden" name="location_id[]" id="location_id<?php echo $i;?>" class="form-control"  value="<?php echo $ftch1->id; ?>">
	      			</td>
	      			<td><?php echo $ftch1->gpname; ?>
	      				<input type="hidden" name="gp_id[]" id="gp_id<?php echo $i;?>" class="form-control qtt"  value="<?php echo $ftch1->gid; ?>">
	      			</td>
	      			<td><?php echo $ftch1->villagename; ?>
	      				<input type="hidden" name="v_id[]" id="v_id<?php echo $i;?>" class="form-control qtt"  value="<?php echo $ftch1->vid; ?>">
	      			</td>
	      			<td><?php echo $ftch1->habitatname; ?>
	      				<input type="hidden" name="habitat_name[]" id="habitat_name<?php echo $i;?>" class="form-control qtt"  value="<?php echo $ftch1->habitatname; ?>">
	      			</td>
	      			<td>
	      				<?php
							 echo $ftch1->qty;
						?>
	      			</td>
	      			<td><button type="button" name="details_view" id="details_view<?php echo $i; ?>" class="btn btn-info">View</button></td>
	      			
	      			
	      		</tr>
	      		<tr id="showmat_detail<?php echo $i; ?>">
						        	
						 </tr>

						        <script>

										// This Script is Dynamic Hide/Show for "View Box" Table.

										$(document).ready(function(){

											$("#showmat_detail<?php echo $i; ?>").hide();

											

										    $("#details_view<?php echo $i; ?>").click(function(){

										        $("#showmat_detail<?php echo $i; ?>").toggle();

										        var unq = $("#unq").val();
												//alert(unq);
										        var prj_id = $("#prj_id").val();
										        var sub_work = $("#sub_work").val();
										        var habitat = '<?php echo $ftch1->habitatname; ?>';
										        if(unq != "") {
										          $.ajax({
										           url:"fetch_habitatwise_material.php", 
										            data:{unqi:unq,prjid:prj_id,subw:sub_work,habitat:habitat},
										            type:'POST',
										            success:function(response) {
										              var resp = $.trim(response);
										              $("#showmat_detail<?php echo $i; ?>").html(resp);
										            }
										          });
										        } 

										    });

										  
										});

										</script>

	      	<?php $i++; } ?>
	      		

	      	</tbody>
    	</table>
    	</div>
      </div>
      <div class="modal-footer">
      	<button type="button" name="cancel" id="cancel" class="btn btn-danger" data-dismiss="modal">Cancel</button>
        <button type="button" name="site_data" id="site_data" class="btn btn-info" data-dismiss="modal">Save</button>
      </div>
    </div>

  </div>
</div>
<div class="addbomnew" id="addbomnew" style="margin-top: 30px;">
					
</div>

<?php } ?>
<script>
		$(document).ready(function(){
			$('#reqsbmt').prop('disabled',false);
			
		});

</script>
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