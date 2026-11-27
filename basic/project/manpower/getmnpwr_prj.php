<?php include("../../config.php"); ?>


<!-- <script type="text/javascript">

  $("#mnpwrsbmt").click(function(){
    var checked = $(".mxchk:checked").length > 0;
    if (!checked){
        alert("Please check at least one checkbox");
        return false;
        
    }
   
});
</script> -->

<script>
	$(document).ready(function(){
		$("#dted").DataTable();
	});
</script>
<?php
	if(isset($_POST['csv_id'])) { 
		$id = $_POST['csv_id'];
		$p_id = $_POST['prj'];
		$spj = $_POST['spj'];

		$cnt = count($id);
	?>

		<fieldset>
			<legend><h6><b>Project Details</b></h6></legend>
		</fieldset>

		<div class="table-responsive">
			<table class="table table-striped">
				<thead>
					<tr>
						<th>
							Sl. No
							<input type="checkbox" class="form-check-input" id="choose_all" name="choose_all_mat1">
						</th>
						<th>Dist</th>
						<th>Block</th>
						<th>Gramapanchayat</th>
						<th>Village</th>
						<th>Habitat Name</th>
						<!-- <th style="width: 8%;">Available Qty</th>
						<th style="width: 8%;">Available Assign Qty</th>
						<th style="width: 8%;">Assign Qty</th> -->

						<?php
							for($j=0;$j<$cnt;$j++){
								if(isset($id[$j])){
							
								$qry = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = $id[$j]");
								//$cnt = mysqli_num_rows($qry);
								$ftch = mysqli_fetch_object($qry);
						 ?>
							<th>
								<?php echo $ftch->fullname; ?>
								<input type="checkbox" class="form-check-input" id="choose_all_mat<?php echo $j; ?>" name="choose_all_mat">
							</th>

						<?php } } ?>
					</tr>
				</thead>

				<tbody>
					
					<?php
						$qry1 = mysqli_query($con,"SELECT x.`project_name`, y.*, z.`distname`, a.`blockname`, b.`gpname`, c.`villagename` FROM `prj_order` x, `prj_order_add` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c WHERE x.`id` = $p_id AND x.`unique_id` = y.`unique_id` AND y.`did` = z.`id` AND y.`bid` = a.`id` AND y.`gid` = b.`id` AND y.`vid` = c.`id` AND x.`status` = '1' ");
						$i = 1;
						while($ftch1 = mysqli_fetch_object($qry1)){
					?>     
					<tr>
						<td>
							<?php echo $i; ?>
							<input type="checkbox" name="choose_assign[]" id="choose_assign<?php echo $i; ?>" class="chk2<?php echo $i; ?> mxchk" value="<?php echo $i; ?>">
						</td>
						<td>
							<?php echo $ftch1->distname; ?>
							<input type="hidden" name="did<?php echo $i; ?>" id="did" value="<?php echo $ftch1->did; ?>">
						</td>
						<td>
							<?php echo $ftch1->blockname; ?>
							<input type="hidden" name="bid<?php echo $i; ?>" id="bid" value="<?php echo $ftch1->bid; ?>">
						</td>
						<td>
							<?php echo $ftch1->gpname; ?>
							<input type="hidden" name="gid<?php echo $i; ?>" id="gid" value="<?php echo $ftch1->gid; ?>">
						</td>
						<td>
							<?php echo $ftch1->villagename; ?>
							<input type="hidden" name="vid<?php echo $i; ?>" id="vid" value="<?php echo $ftch1->vid; ?>">
						</td>
						<td>
							<?php echo $ftch1->habitatname; ?>
							<input type="hidden" name="habitat<?php echo $i; ?>" id="habitat" value="<?php echo $ftch1->habitatname; ?>">
						</td>

						
						<script>
							$(document).ready(function(){
								var zz = '<?php echo $i; ?>';
								var avl1 = $("#avlbl_qty"+zz).val();
								var asavl1 = $("#avlbl_assign_qty"+zz).val();

								if(avl1 == asavl1){
									$("#assign_qty"+zz).prop('readonly',true);
									$("#avlbl_assign_qty"+zz).val('0');
								}
								$("#assign_qty"+zz).keyup(function(){
									var avl = $("#avlbl_qty"+zz).val();
									var asavl = $("#avlbl_assign_qty"+zz).val();
									var asgn = $("#assign_qty"+zz).val();
									var ttl = parseInt(avl)-parseInt(asavl);
									
									if(asgn > ttl){
										alert("Assign Qty should not be greater than Avaliable Assign Qty");
									}
								});
							});
						</script>



						<?php

							//$nqry = mysqli_query($con,"SELECT DISTINCT y.`avlbl_qty`, SUM(y.`assign_qty`) as asgnsm, y.`sprv_assign` FROM `prj_manpower` x, `prj_manpower_person_assign` y WHERE x.`unique_id` = y.`unique_id` AND y.`habitat` = '$ftch1->habitatname'");
							

							//$ftn = mysqli_fetch_object($nqry);
							//if(isset($ftn->sprv_assign)){
//
                            //    $bm = $ftn->sprv_assign;
                            //    $bmsf = explode(",",$bm);
                               
                            //    $av = $ftn->avlbl_qty;
                            //    $as = $ftn->asgnsm;
							//}
						?>

		<?php 
			for($j=0;$j<$cnt;$j++){ ?>

			
				<td>
					<input type="checkbox" name="bms_check<?php echo $j.$i; ?>" id="bms_check<?php echo $j; ?>" value="<?php echo $id[$j]; ?>" class="chk<?php echo $j; ?>">
				</td>
						

<script>
    $(document).ready(function() {
      $('#choose_all_mat<?php echo $j; ?>').click(function() {
        $('.chk<?php echo $j; ?>').prop('checked', this.checked);
      });
    });
</script>

<script>
    $(document).ready(function() {
      $('#choose_all').click(function() {
        $('.chk2<?php echo $i; ?>').prop('checked', this.checked);
      });
    });
</script>

						<?php } ?>
						
						<?php $i++; } ?>
					</tr>
				</tbody>
			</table>
		</div>

<?php } ?>

<?php
	

	if(isset($_POST['csv_id1'])) { 
		$id = $_POST['csv_id1'];
		$p_id1 = $_POST['prj1'];
		$spj = $_POST['spj'];

		$cnt = count($id);
	?>

		<fieldset>
			<legend><h6><b>Project Details</b></h6></legend>
		</fieldset>

		<div class="table-responsive">
			<table class="table table-striped">
				<thead>
					<tr>
						<th>
							Sl. No
							<input type="checkbox" class="form-check-input" id="choose_all" name="choose_all_mat1">
						</th>
						<th>Dist</th>
						<th>Block</th>
						<th>Gramapanchayat</th>
						<th>Village</th>
						<th>Habitat Name</th>
						<!-- <th style="width: 8%;">Available Qty</th>
						<th style="width: 8%;">Available Assign Qty</th>
						<th style="width: 8%;">Assign Qty</th> -->

						<?php
							for($j=0;$j<$cnt;$j++){
								if(isset($id[$j])){
							
								$qry = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = $id[$j]");
								//$cnt = mysqli_num_rows($qry);
								$ftch = mysqli_fetch_object($qry);
						?>

							<th>
								<?php echo $ftch->fullname; ?>
								<input type="checkbox" class="form-check-input" id="choose_all_mat<?php echo $j; ?>" name="choose_all_mat">
							</th>

						<?php } } ?>
					</tr>
				</thead>

				<tbody>
					
					<?php
						$qry1 = mysqli_query($con,"SELECT x.`project_name`, y.*, z.`distname`, a.`blockname`, b.`gpname`, c.`villagename` FROM `prj_order` x, `prj_order_add` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c WHERE x.`id` = $p_id1 AND x.`unique_id` = y.`unique_id` AND y.`did` = z.`id` AND y.`bid` = a.`id` AND y.`gid` = b.`id` AND y.`vid` = c.`id` AND x.`status` = '1' ");
						$i = 1;
						while($ftch1 = mysqli_fetch_object($qry1)){
					?>
					
					<tr>
						<td>
							<?php echo $i; ?>
							<?php
								$hbt2 = mysqli_query($con,"SELECT y.`habitat` FROM `prj_manpower` x, `prj_manpower_person_assign` y WHERE x.`prj_id` = '$p_id1' AND x.`unique_id` = y.`unique_id` "); 
							//echo	"SELECT y.`habitat` FROM `prj_manpower` x, `prj_manpower_person_assign` y WHERE x.`prj_id` = '$p_id1' AND x.`unique_id` = 
							//y.`unique_id`";
							?>
							<input type="checkbox" name="choose_assign[]" id="choose_assign<?php echo $i;?>" class="chk2<?php echo $i;?>" value="<?php echo $i;?>" <?php while($ft2 = mysqli_fetch_object($hbt2)){
									  $nwhbt = $ft2->habitat; 
									 if($nwhbt == $ftch1->habitatname){echo "Checked";} } ?> >
						
						</td>
						<td>
							<?php echo $ftch1->distname; ?>
							<input type="hidden" name="did<?php echo $i; ?>" id="did" value="<?php echo $ftch1->did; ?>">
						</td>
						<td>
							<?php echo $ftch1->blockname; ?>
							<input type="hidden" name="bid<?php echo $i; ?>" id="bid" value="<?php echo $ftch1->bid; ?>">
						</td>
						<td>
							<?php echo $ftch1->gpname; ?>
							<input type="hidden" name="gid<?php echo $i; ?>" id="gid" value="<?php echo $ftch1->gid; ?>">
						</td>
						<td>
							<?php echo $ftch1->villagename; ?>
							<input type="hidden" name="vid<?php echo $i; ?>" id="vid" value="<?php echo $ftch1->vid; ?>">
						</td>
						<td>
							<?php echo $ftch1->habitatname; ?>
							<input type="hidden" name="habitat<?php echo $i; ?>" id="habitat" value="<?php echo $ftch1->habitatname; ?>">
							<?php
								$hbt1 = mysqli_query($con,"SELECT y.`sprv_assign` FROM `prj_manpower` x, `prj_manpower_person_assign` y WHERE x.`prj_id` = '$p_id1' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$ftch1->habitatname' ");
								$fth_ht = mysqli_fetch_array($hbt1);
								$tst = $fth_ht['sprv_assign'];
								//echo $tst; 
							?>
						</td>

						<script>
							$(document).ready(function(){
								var zz = '<?php echo $i; ?>';
								var avl1 = $("#avlbl_qty"+zz).val();
								var asavl1 = $("#avlbl_assign_qty"+zz).val();

								if(avl1 == asavl1){
									$("#assign_qty"+zz).prop('readonly',true);
									$("#avlbl_assign_qty"+zz).val('0');
								}
								$("#assign_qty"+zz).keyup(function(){
									var avl = $("#avlbl_qty"+zz).val();
									var asavl = $("#avlbl_assign_qty"+zz).val();
									var asgn = $("#assign_qty"+zz).val();
									var ttl = parseInt(avl)-parseInt(asavl);
									
									if(asgn > ttl){
										alert("Assign Qty should not be greater than Avaliable Assign Qty");
									}
								});
							});
						</script>

						<?php
							//if(isset($_GET['pid'])){
								$nt[] = $ftch1->habitatname;
								//print_r($nt);
								$hbt = mysqli_query($con,"SELECT y.`habitat`, y.`sprv_assign` FROM `prj_manpower` x, `prj_manpower_person_assign` y WHERE x.`prj_id` = '$p_id1' AND x.`unique_id` = y.`unique_id` ");
								while($ftc_hbt = mysqli_fetch_object($hbt)){
									$new_hbt = $ftc_hbt->habitat;
									//echo $new_hbt;
									//echo $ftc_hbt->sprv_assign;
								}
								
							//}

								// $nt_hbt = implode($new_hbt,",");
								// echo $nt_hbt;
								// echo "<br>";


						?>

						<?php

							//$nqry = mysqli_query($con,"SELECT DISTINCT y.`avlbl_qty`, SUM(y.`assign_qty`) as asgnsm, y.`sprv_assign` FROM `prj_manpower` x, `prj_manpower_person_assign` y WHERE x.`unique_id` = y.`unique_id` AND y.`habitat` = '$ftch1->habitatname'");
							

							//$ftn = mysqli_fetch_object($nqry);
							//if(isset($ftn->sprv_assign)){
//
                            //    $bm = $ftn->sprv_assign;
                            //    $bmsf = explode(",",$bm);
                               
                            //    $av = $ftn->avlbl_qty;
                            //    $as = $ftn->asgnsm;
							//}
						?>

		<?php 
			for($j=0;$j<$cnt;$j++){ ?>

			
				<td>
					<?php 
						$ar1 = $tst;
						$try = explode("," , $ar1); 
						$cntnw = count($try);

						for($m=0; $m < $cntnw; $m++){
						
							$str = $try[$m];
						 	
					?>
					<input type="checkbox" name="bms_check<?php echo $j.$i; ?>" id="bms_check<?php echo $j; ?>" value="<?php echo $id[$j]; ?>" class="chk<?php echo $j; ?>" <?php if($id[$j] == $str){echo "Checked";} } ?>>
				</td>
						

				<script>
					$(document).ready(function() {
					$('#choose_all_mat<?php echo $j; ?>').click(function() {
						$('.chk<?php echo $j; ?>').prop('checked', this.checked);
					});
					});
				</script>

				<script>
					$(document).ready(function() {
					$('#choose_all').click(function() {
						$('.chk2<?php echo $i; ?>').prop('checked', this.checked);
					});
					});
				</script>

						<?php } ?>
						
						<?php $i++; } ?>
					</tr>
				</tbody>
			</table>
		</div>

<?php } ?>


