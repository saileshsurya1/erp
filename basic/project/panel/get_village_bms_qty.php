<?php include("../../config.php"); ?>

<?php
	$bmqty_allvill = $_POST['bmqty_allvill'];
	$allbill_smqty = $_POST['allbill_smqty'];
	$prj_id = $_POST['prj_id'];
	$sp = $_POST['sp'];
  $id = $_POST['id'];
	//To be fetch from bms
	$suply_cost='';
  $sql_fet = mysqli_query($con,"SELECT x.* FROM `prj_manpower_tow` x, prj_bms_work_mstr y,prj_bms_supply_mstr z WHERE x.`project_id` = '$prj_id' AND sproject_id='$sp'  AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1' AND z.`first_stage_aprrove`='1' AND z.`sec_stage_approve`='1' AND x.unique_id=y.unique_id AND x.unique_id =z.unique_id");
	if(mysqli_num_rows($sql_fet)>0){
		$fetch_sup = mysqli_fetch_object($sql_fet);

		$suply_cost=$fetch_sup->suply_cost;
	}
	
if(isset($_POST['bmqty_allvill']) && isset($_POST['allbill_smqty']) ) { ?>

<button type="button" id="Modal" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal">View details</button>

<!-- Modal -->
<div id="myModal" class="modal fade" data-backdrop="static" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content" style="width:900px;">
      <div class="modal-header">
        <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
        <h4 class="modal-title">Site Details</h4>
      </div>
      <div class="modal-body">
      	<div class="table-responsive">
      		<?php 
      		if($bmqty_allvill=='Yes' and $allbill_smqty=='Yes' )
      		{
            $fetchupd = mysqli_query($con,"SELECT y.qty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id ");
             $rowupd = mysqli_fetch_array($fetchupd);
      		 ?>
      		 <div class="col-lg-4">
      		 </div>
      		 <div class="col-lg-4">
							<div class="form-group">
								<label><b>Enter Qty.</b></label>
								<div id="qty">
								<input type="text" name="bms_qty" id="bms_qty" value="<?php echo $rowupd['qty'];?>"  class="form-control" onkeypress="ValidateNumberOnly();" >
								</div>
							</div>
						</div>
						<div class="col-lg-4">
						</div>
      		<?php  
      		}
      		else if($bmqty_allvill=='Yes' and $allbill_smqty=='No' )
      		{
      	?>
      	<table  class="table table-bordered table-hover">
	      	<?php 
              $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $prj_id AND FIND_IN_SET('$sp',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");
              $i=1;
              while ($fetchs = mysqli_fetch_object($sql_fetchs)) {

                   $fetchupd = mysqli_query($con,"SELECT y.qty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id  and y.bm='$fetchs->id' and y.bm_type='Supply'");
                   $rowupd = mysqli_fetch_array($fetchupd);
               ?>
              	<tr>
              		<td><?php echo $i; ?></td>
            		<td style="text-align: center;"><?php echo $fetchs->bms_supply; ?></td>
            		<td><input type="text" name="bms_supply_qty" id="bms_supply_qty<?php echo $i;?>" data-id="<?php echo $i;?>"  class="form-control supplcst" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['qty'];?>" ></td>
            	</tr>

        <?php  $i++;} ?>
         <?php 
          $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $prj_id AND FIND_IN_SET('$sp',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");
          $i=1;
          while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 

            $fetchupd = mysqli_query($con,"SELECT y.qty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id  and y.bm='$fetchs->id' and y.bm_type='Work'");
             $rowupd = mysqli_fetch_array($fetchupd);

            ?>
          			<tr>
              		<td><?php echo $i; ?></td>
                   <td style="text-align: center;"><?php echo $fetchs->bms_work; ?></td>
                   	<td><input type="text" name="bms_work_qty" id="bms_work_qty<?php echo $i;?>" <?php if($suply_cost=='No'){ echo 'readonly';} ?> class="form-control" data-id="<?php echo $i;?>" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['qty'];?>"  ></td>
            	</tr>
        <?php  $i++; } ?>
        	</table>
				<?php
      		}
      		else if($bmqty_allvill=='No' and $allbill_smqty=='Yes' ){
      		?>
      	<table  class="table table-bordered table-hover">
      		<thead>
      			<tr>
      			<th>SL NO</th>
      			<th>BLOCK</th>
      			<th>GP</th>
      			<th>VILLAGE</th>
      			<th>HABITAT</th>
      			<th>NO OF QTY</th>
      		</tr>
      		</thead>
      		
	      	<tbody>
	      		<?php 
	      		$i=1;
	      		 $sql_fetch = mysqli_query($con,"SELECT x.*, x.`unit_cost` as untc ,y.*, x.id as mat_id, x.unique_id as unid, a.`spname` FROM `prj_order` x , `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE  x.project_name = y.id AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.status='1' AND x.project_name ='$prj_id' AND z.`sp_name`='$sp' ");
						  $fetch = mysqli_fetch_object($sql_fetch);

						$sql_habit = mysqli_query($con,"SELECT x.* , y.spname , z.distname , a.blockname,b.gpname,c.villagename, d.* FROM `prj_order_details` x , `prj_subproject` y , `prj_district` z , `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `prj_order_add` d WHERE x.unique_id ='$fetch->unique_id' AND x.`unique_id` = d.`unique_id` AND x.sp_name = y.id AND d.did = z.id AND d.bid = a.id AND d.gid = b.id AND d.vid = c.id AND x.status='1' ") or die(mysqli_error($con));
	      		 while($ftch1 = mysqli_fetch_object($sql_habit))
	    			{

	    			    $fetchupd = mysqli_query($con,"SELECT y.qty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id and y.habbitat='$ftch1->habitatname'");
                $rowupd = mysqli_fetch_array($fetchupd);
	      		 ?>
	      		<tr>
	      			<td><?php echo $i; ?></td>
	      			<td><?php echo $ftch1->blockname; ?> 
	      			<input type="hidden" name="block_id[]" id="block_id<?php echo $i;?>" class="form-control qtt"  value="<?php echo $ftch1->bid; ?>">
	      			<input type="hidden" name="id[]" id="id<?php echo $i;?>" class="form-control qtt"  value="<?php echo $ftch1->id; ?>">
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
	      			
	      			<td><input type="text" name="req_qty[]" id="req_qty<?php echo $i;?>" class="form-control addtls" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['qty'];?>"  ></td>
	      		</tr>
	      	<?php $i++; } ?>
	      		<tr>
	      			<td colspan="5">Total</td>
	      			<td><input type="text" name="total_amt" id="total_amt" value="" class="form-control" readonly=""></td>
	      		</tr>

	      	</tbody>
    	</table>
    <?php 	} ?>
    	</div>
      </div>
      <div class="modal-footer">
      	<button type="button" name="cancel" id="cancel" class="btn btn-danger" data-dismiss="modal">Cancel</button>
        <button type="button" name="site_data" id="site_data" class="btn btn-info" data-dismiss="modal">Save</button>
      </div>
    </div>

  </div>
</div>
<?php } ?>
