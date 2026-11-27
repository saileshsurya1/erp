<?php include("../../config.php"); ?>

<div class="col-lg-12" style="border:3px double darkseagreen;border-radius: 0px 40px;">
	

<legend><h5><b>All Material Details</b></h5></legend>
<table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>Sl. No</th>
        <th>Invoice No</th>
        <th>Material Name</th>
        <th>UOM</th>                            
        <th>Inv Qty</th>
        <th>Return Qty</th>
      </tr>
    </thead>

	<?php   
        
        $unq = $_POST['unqi'];
        
        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` as mname,y.`uom`,y.`id` as mid FROM `prj_suplr_mat_temp` x, `prj_material` y WHERE x.`unique_id` = $unq AND x.`material_id` = y.`id`");

        $i=1;
        
        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        
    ?>

	<tbody>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
            	<input type="hidden" name="invc_no[]" id="invc_no" value="<?php echo $fetchs->invc_no; ?>"><?php echo $fetchs->invc_no; ?>
            </td>
            <td>
            	<input type="hidden" name="material_name[]" id="material_name" class="form-control" value="<?php echo $fetchs->mid; ?>" readonly>
            	<?php echo $fetchs->mname; ?>
            </td>
            <td>
            	<input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly>
            </td>                                  
            <td>
            	<input type="text" name="invc_qty[]" id="invc_qty<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->inv_qty; ?>" readonly>
            </td>
            <td>
            	<input type="text" name="rtrn_qty[]" id="rtrn_qty" class="form-control" value="<?php echo $fetchs->rtrn_qty; ?>" readonly>
            </td>
            
        </tr>
    </tbody>

    <?php
        $i++; 
        } 
    ?>
</table>
</div>
		
		<script src="chosen/chosen.jquery.js" type="text/javascript"></script>
  		<!-- init.js called after the DOM load -->
		<script src="chosen/init.js" type="text/javascript" charset="utf-8"></script>