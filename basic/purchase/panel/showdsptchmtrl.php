<?php include("../../config.php"); ?>

<?php
if(isset($_POST['r_id'])){

$unique_id=$_POST['r_id'];

    $sql_fetchm = mysqli_query($con,"SELECT modl_id,sum(ordr_qty) as totl_ordr , sum(dispatched_qty) as totl_disp FROM `prj_dispatch_initial_po_material` WHERE `status`='1' AND `dispatched_qty` <>'' AND `unique_id`=".$unique_id." GROUP   BY modl_id");

    $j = 1;



 ?>

 <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
    

  
  <tr>
    <th>Sl. No</th>
    <th>Materials</th>
    <th>UOM</th>
    <th>Order Quantity</th>
    <th>Dispatched Quantity</th>
  
    
     
  </tr>

  <?php
      
    while($show = mysqli_fetch_object($sql_fetchm)){
		
		
		$sql_fetcho = mysqli_query($con,"SELECT SUM(o.total) as totl_ordr FROM (SELECT `ordr_qty` as total FROM `prj_dispatch_initial_po_material` WHERE `status`='1' AND `dispatched_qty` <>'' AND `unique_id`=".$unique_id." AND `modl_id` = '".$show->modl_id."' GROUP BY `po_no`) AS o");
		$showo = mysqli_fetch_object($sql_fetcho)
  ?>

  <tr>
    <td><?php echo $j; ?></td>
    <td>
       <?php $prdct_qry= mysqli_query($con, "SELECT * FROM `prj_material` z WHERE `status`='1' AND `id`=".$show->modl_id); 
       $ftch_prdct= mysqli_fetch_object($prdct_qry);?>
      <input type="hidden" class="form-control" id="trnst_matid" name="trnst_matid[]" readonly value="<?php echo $show->modl_id; ?>" > <?php echo $ftch_prdct->material_name; ?>
        <!-- <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $random; ?>"> -->
     

  </td>
     <td>

      <input type="text" name="trnst_uom[]" id="trnst_uom" class="form-control" value="<?php echo $ftch_prdct->uom; ?>" readonly>
      
    </td>
     <td>

      <input type="text" name="trnst_ordr_qty[]" id="trnst_ordr_qty" class="form-control" value="<?php echo $showo->totl_ordr; ?>" readonly>
      
    </td>  

    <td>

      <input type="text" name="trnst_dip_qty[]" id="trnst_dip_qty" class="form-control" value="<?php echo $show->totl_disp; ?>" readonly>
      
    </td>




  </tr>



  <?php $j++; } ?>

  <input type="hidden" name="random" id="random" class="form-control" value="<?php echo $_POST['r_id']; ?>" readonly>
</table>

<?php } ?>