<?php include("../../config.php"); ?>

<?php
if(isset($_POST['r_id'])){
  $unique_id=$_POST['r_id'];
  $sql_fetchm = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_mat_issue_vitual_table` x, `prj_material` y WHERE x.`unique_id`='$unique_id' AND x.`mat_id` = y.`id`");
  $j = 1;
 ?>

 <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
  <tr>
    <th>Sl. No</th>
    <th>Req No</th>
    <th>Materials</th>
    <th>Stock in Godown</th>
    <th>Reqd. Qty</th>
    <th>Issued Qty</th>
  </tr>

  <?php
    while($show = mysqli_fetch_object($sql_fetchm)){
  ?>

  <tr>
    <td><?php echo $j; ?></td>
    <td>
      <?php echo $show->req_no; ?>
      <input type="hidden" class="form-control" id="reqno" name="reqno[]" readonly value="<?php echo $show->req_no; ?>" >
    </td>
    <td>
      <input type="hidden" class="form-control" id="matid" name="matid[]" readonly value="<?php echo $show->mat_id; ?>" > <?php echo $show->material_name; ?>
    </td>
    <td>
      <input type="text" name="stock_godown[]" id="stock_godown" class="form-control" value="<?php echo $show->stock_godown; ?>" readonly>
    </td>
    <td>
      <input type="text" name="reqd_qty[]" id="reqd_qty" class="form-control" value="<?php echo $show->reqd_qty; ?>" readonly>
    </td>  
    <td>
      <input type="text" name="issued_qty[]" id="issued_qty" class="form-control" value="<?php echo $show->issued_qty; ?>" readonly>
    </td>
  </tr>

<?php $j++; } ?>

</table>

<?php } ?>