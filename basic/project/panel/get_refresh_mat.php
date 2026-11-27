<?php 
	require_once('../../config.php'); 
	if(!isset($_GET['unq'])){
		$unqd = $_POST['unqd'];
	}else{
		$unqd = $_GET['unq'];
	}
?>

<!-- <input type="hidden" name="drct" id="drct" value="<?php// echo 'Direct'; ?>"> -->
	<div class="col-lg-12" style="border:3px double cadetblue;margin-top: 10px;">

			<?php   
        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`sub_bms` FROM `prj_ofc_mat` x, `prj_sub_bms` y WHERE x.`unique_id`= $unqd AND x.`bms_supply` = y.`id` GROUP BY y.`sub_bms` ");
        $i = 1;
        // $fetchs = mysqli_fetch_object($sql_fetchs);

        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
      ?>
            
            <table class="table table-bordered table-hover" style="margin-top: 10px;">
              <thead>
                <tr>
                  <th>Billing Milestone</th>
                  <th>Sl. No</th>
                  <th>Materials</th>
                  <th>UOM</th>
                  <th>Action</th>
                </tr>
              </thead>
   
                  <tbody>

                    <?php
                      $sql_fetch1 = mysqli_query($con,"SELECT x.*,y.`sub_bms`, z.`material_name`, z.`id` as mti FROM `prj_ofc_mat` x, `prj_sub_bms` y, `prj_material` z WHERE x.`unique_id`= '$unqd' AND x.`bms_supply` = y.`id` AND x.`bms_supply` = '$fetchs->bms_supply' AND x.`mat_id` = z.`id` "); 
                      $cntu = mysqli_num_rows($sql_fetch1);
                      
                    ?>

                    <td rowspan="<?php echo $cntu+1; ?>" style="background: lightgreen;font-weight: bold;">
                      <?php if (isset($fetchs->sub_bms)) { echo $fetchs->sub_bms; } ?>
                    </td>

                    <?php
                      $jk = 1;
                      while ($fetchs1 = mysqli_fetch_object($sql_fetch1)) {
                    ?>

                    <tr>
                      <td><?php echo $jk; ?>
                  		  <input type="hidden" name="bms_work_upd1[]" id="bms_work_upd1" value="<?php echo $fetchs1->bms_work; ?>">
                		    <input type="hidden" name="bms_supply_upd1[]" id="bms_supply_upd1" value="<?php echo $fetchs1->bms_supply; ?>">
                	   </td>

                      <td><?php if (isset($fetchs1->material_name)) { echo $fetchs1->material_name; } ?>
                        <input type="hidden" name="mtrl1[]" id="mtrl1" value="<?php echo $fetchs1->mti; ?>">
                  		</td>
                      
                      <td><?php if (isset($fetchs1->uom)) { echo $fetchs1->uom; } ?>
                        <input type="hidden" name="uom1[]" id="uom1" value="<?php echo $fetchs1->uom; ?>">
                  		</td>

                      <td align="center">
    		                <a href="javascript:rcDelete('<?php echo $fetchs1->id; ?>','<?php echo $fetchs1->unique_id; ?>')">
    							        <i class="fa fa-close" aria-hidden="true" style="color:red;"></i>
    						        </a>
		                  </td>
                    </tr>
                    
                  <?php $jk++; } ?>
                </tbody>
                
              </table>

              <?php $i++;} ?>
						</div>
