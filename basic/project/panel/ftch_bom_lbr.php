<?php include("../../config.php"); ?>

<div class="col-lg-12" style="border:3px double darkseagreen;border-radius: 0px 40px;">
	

<legend><h5><b>Labour Work Details</b></h5></legend>

<?php
$unq = $_POST['unqi'];
                $sql_fet = mysqli_query($con,"SELECT x.*,y.`sub_bms` as bmw, y.`id` as sbid FROM `prj_bom_lbr_temp` x, `prj_sub_bms` y WHERE x.`unique_id` = $unq AND x.`bms_work` = y.`id` GROUP BY y.`sub_bms`"); 
                
                
                

                while($ftnw = mysqli_fetch_object($sql_fet)){
            ?>
<table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>BMS</th>
        <th>Sl. No</th>
        <th>Work Desc</th>
        <th>UOM</th>
        <th>Height</th>
        <th>Length</th>
        <th>Width</th>                            
        <th>Qty</th>
        <th>Rate</th>
        <th>Total</th>
        <th>Percentage</th>
      </tr>
    </thead>

	
	<tbody>
        
            <?php 
                $sql12 = mysqli_query($con,"SELECT * FROM `prj_bom_lbr_temp`  WHERE `unique_id` = $unq AND bms_work = '$ftnw->bms_work' ");
                $cntu = mysqli_num_rows($sql12);
            ?>
            <td rowspan="<?php echo $cntu+1; ?>" style="background: lightgreen;">
                <?php echo "<b>" .$ftnw->bmw."</b>"; ?>
                
            </td>
        
        
        <?php
                $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_bom_lbr_temp`  WHERE `unique_id` = $unq AND bms_work = '$ftnw->bms_work' ");

                $i=1;
                
                while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
            ?>
        <tr>

    
            <td><?php echo $i; ?></td>

            
            <td>
            	<input type="text" name="work_upd[]" id="work_upd" class="form-control" value="<?php echo $fetchs->work; ?>" readonly>
            	<input type="hidden" name="bms_work_upd[]" id="bms_work_upd" value="<?php echo $fetchs->bms_work; ?>">
                <input type="hidden" name="bms_supply_upd[]" id="bms_supply_upd" value="<?php echo $fetchs->bms_supply; ?>">
            </td>
            <td>
            	<input type="text" name="uom_upd[]" id="uom_upd" class="form-control" value="<?php echo $fetchs->vendor_uom; ?>" readonly>
            </td>
            <td>
                <input type="text" name="vendor_height_upd[]" id="vendor_height_upd" class="form-control" value="<?php echo $fetchs->vendor_height; ?>" readonly>
            </td>
            <td>
                <input type="text" name="vendor_length_upd[]" id="vendor_length_upd" class="form-control" value="<?php echo $fetchs->vendor_length; ?>" readonly>
            </td>
            <td>
                <input type="text" name="vendor_width_upd[]" id="vendor_width_upd" class="form-control" value="<?php echo $fetchs->vendor_width; ?>" readonly>
            </td>                                  
            <td>
            	<input type="text" name="vendor_qty_upd[]" id="vendor_qty_upd" class="form-control" value="<?php echo $fetchs->vendor_qty; ?>" readonly>
            </td>
            <td>
            	<input type="text" name="vendor_rate_upd[]" id="vendor_rate_upd" class="form-control" value="<?php echo $fetchs->vendor_rate; ?>" readonly>
            </td>
            <td>
                <input type="text" name="vendor_total_upd[]" id="vendor_total_upd" class="form-control" value="<?php echo $fetchs->vendor_total; ?>" readonly>
            </td>
            <td>
                <?php
                    $sql_fetchmx = mysqli_query($con,"SELECT *,SUM(vendor_total) as ttv FROM `prj_bom_lbr_temp`  WHERE `unique_id` = $unq AND bms_work = '$ftnw->bms_work'");
                    $ftmx = mysqli_fetch_object($sql_fetchmx);
                    $str = $ftmx->ttv;
                    $ttl = $fetchs->vendor_total;

                    $prct = round(($ttl/$str)*100,3);
                ?>
                <input type="text" name="vendor_prcnt_upd[]" id="vendor_prcnt_upd" class="form-control" value="<?php echo $prct; ?>" readonly>
            </td>

            
            
        </tr>

        <?php
                $i++; 
                } 
            ?>
        
    </tbody>

    

    <tr>
        <td colspan="9" style="font-size: 15px;">Total</td>
        <td style="font-size: 15px;text-align: right;">
            <?php 
            $sql_fetchs1 = mysqli_query($con,"SELECT *,SUM(vendor_total) as ttv FROM `prj_bom_lbr_temp`  WHERE `unique_id` = $unq AND bms_work = '$ftnw->bms_work'");
            $ftl = mysqli_fetch_object($sql_fetchs1);
            echo $ftl->ttv; 
            ?>
        </td>
    </tr>
</table>
<?php } ?>
</div>
		
		<script src="chosen/chosen.jquery.js" type="text/javascript"></script>
  		<!-- init.js called after the DOM load -->
		<script src="chosen/init.js" type="text/javascript" charset="utf-8"></script>