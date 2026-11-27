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
                          
                
                $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`sub_bms` FROM `prj_bom_labour` x, `prj_sub_bms` y WHERE x.`unique_id`= $unqd AND x.`sub_work_lbr` = y.`id` AND x.`status`='1' GROUP BY y.`sub_bms` ");
                $i = 1;
                  // $fetchs = mysqli_fetch_object($sql_fetchs);

                while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
            
            <table class="table table-bordered table-hover" style="margin-top: 10px;">
              <thead>
                <tr>
                  <th>Billing Milestone</th>
                  <th>Sl. No</th>
                  <th>Vendor Work</th>
                  
                  <th>UOM</th>
                  <th>Quantity</th>
                  <th>Rate</th>
                  <th>Total Cost</th>
                  <th>Percentage</th>
                  <th>Action</th>
                </tr>
              </thead>

              
                              
                  <tbody>

                    <?php
                      $sql_fetch1 = mysqli_query($con,"SELECT x.*,y.`sub_bms` FROM `prj_bom_labour` x, `prj_sub_bms` y WHERE x.`unique_id`= $unqd AND x.`sub_work_lbr` = y.`id` AND x.`status`='1' AND x.`sub_work_lbr` = '$fetchs->sub_work_lbr' "); 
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
                  		<input type="hidden" name="bms_work_upd1[]" id="bms_work_upd1" value="<?php echo $fetchs1->sub_work_lbr; ?>">
                		<input type="hidden" name="bms_supply_upd1[]" id="bms_supply_upd1" value="<?php echo $fetchs1->sub_work_supply; ?>">
                	  </td>
                      <td><?php if (isset($fetchs1->work)) { echo $fetchs1->work; } ?>
                      <input type="hidden" name="work1[]" id="work1" value="<?php echo $fetchs1->work; ?>">
                  		</td>
                      
                      <td><?php if (isset($fetchs1->vendor_uom)) { echo $fetchs1->vendor_uom; } ?>
                      <input type="hidden" name="uom1[]" id="uom1" value="<?php echo $fetchs1->vendor_uom; ?>">
                  		</td>
                      <td><?php echo $fetchs1->vendor_qty." Nos"; ?>
                      <input type="hidden" name="qty1[]" id="qty1" value="<?php echo $fetchs1->vendor_qty; ?>">
                  		</td>
                      <td><?php echo "Rs. ".$fetchs1->vendor_rate; ?>
                      <input type="hidden" name="rate1[]" id="rate1" value="<?php echo $fetchs1->vendor_rate; ?>">
                  		</td>
                      <td><?php echo "Rs. ".$fetchs1->vendor_total; ?>
                      <input type="hidden" name="total1[]" id="total1" value="<?php echo $fetchs1->vendor_total; ?>">
                  		</td>
                      <td>
                      	<?php 
                      		$sql_fetchmx = mysqli_query($con,"SELECT *,SUM(vendor_total) as ttv FROM `prj_bom_labour`  WHERE `unique_id` = $unqd AND sub_work_lbr = '$fetchs1->sub_work_lbr'");
		                    $ftmx = mysqli_fetch_object($sql_fetchmx);
		                    $str = $ftmx->ttv;
		                    $ttl = $fetchs1->vendor_total;

		                    $prct = round(($ttl/$str)*100,3);
		                    echo $prct;

                      		//if (isset($prct)) { echo $prct; }  
                      	?>
                      	<input type="hidden" name="prcnt1[]" id="prcnt1" value="<?php echo $prct; ?>">
                      </td>
                      <td align="center">
		                <a href="javascript:rcDelete('<?php echo $fetchs1->id; ?>','<?php echo $fetchs1->unique_id; ?>')" >
							<i class="fa fa-close" aria-hidden="true" style="color:red;"></i>
						</a>
		              </td>
                    </tr>
                    
                  <?php $jk++; } ?>
                  </tbody>
                
                <tr>
                  <td><b>Total</b></td>
                  <td colspan="5"></td>
                  <td>
                    <?php
                      $resultmat= mysqli_query($con,"SELECT SUM(vendor_total) AS totalvndr FROM prj_bom_labour WHERE `unique_id`=$unqd AND sub_work_lbr = '$fetchs->sub_work_lbr' ");
                      $rowto = mysqli_fetch_assoc($resultmat); 
                      $sumtotalv = $rowto['totalvndr'];
                    ?>
                      <h5><b></b><?php echo "<b>Rs. " .number_format($sumtotalv). "</b>" ?></h5>
                  </td>
                </tr>
              </table>

              <?php $i++;} ?>
						</div>
