<script>
  $('#choose_all_mat').click(function() {
    //alert("HELLO");
   $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
  });
</script>


<?php include("../../config.php"); ?>
<?php
if(isset($_POST['p_id'])) {
$id = $_POST['p_id'];
$spid = $_POST['sp_id'];
$bms_id = $_POST['bms_id'];
$vndr_id = $_POST['vndr_id'];
}else{
$pm_id = $_POST['pm_id'];
}
if(isset($_POST['p_id'])) { ?>

<legend><h5><b>Material Details:</b></h5></legend>
<div class="col-lg-12"><br><br>
	<table class="table table-bordered table-hover">
        <thead>
          	<tr>
               <th>Sl. No</th>
               <th>
                <input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat" style="float: left;">
                Materials
              </th>
               <th>UOM</th>
               <th>Stock in Hand</th>
               <th>Returned</th>
               <th>Balance</th>
            </tr>
        </thead>

        <?php   
          
          	$sql_fetchs = mysqli_query($con,"SELECT x.`material_name`,x.`id`, x.`uom` FROM `prj_material` x, `prj_material_info` y, `prj_order` z WHERE y.`project_id` = z.`id` AND z.`project_name` = $id AND y.`sub_id` = $spid AND y.`sub_work_new` = '$bms_id' AND y.`material_name` = x.`id` ");
          	$i = 1;

          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
        ?>
   
            <tbody>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td>
                    <input type="checkbox" class="form-check-input" id="choose_mat" name="choose_mat[]" value="<?php echo $fetchs->id; ?>">&nbsp;
                    <?php echo $fetchs->material_name; ?>
                  	<input type="hidden" name="mat_id[]" id="mat_id" class="form-control" value="<?php echo $fetchs->id; ?>">
                  </td>
                  <td><?php echo $fetchs->uom; ?></td>
                  <td>
                  	<?php
                  		//$qrys = mysqli_query($con,"SELECT y.`qty` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`proj_id` = '$id' AND x.`vendor` = '$vndr_id' AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = '$spid' AND y.`bm` = '$bms_id' AND x.`second_stage_approve` = '1'");

                  		//$ftchnew = mysqli_fetch_object($qrys);
                  	?>
                  	<input type="text" name="stock_qty[]" id="stock_qty" class="form-control" readonly>
                  </td>
                  <td><input type="text" name="returned_qty[]" id="returned_qty" class="form-control"></td>
                  <td><input type="text" name="balance_qty[]" id="balance_qty" class="form-control" readonly></td>
                </tr>
            </tbody>
        <?php
            $i++; 
            } 
        ?>
        
    </table>
</div>
	<?php }else{ ?>

    <legend><h5><b>Material Details:</b></h5></legend>
<div class="col-lg-12"><br><br>
  <table class="table table-bordered table-hover">
        <thead>
            <tr>
               <th>Sl. No</th>
               <th>
                
                Materials
              </th>
               <th>UOM</th>
               <th>Stock in Hand</th>
               <th>Returned</th>
               <th>Balance</th>
            </tr>
        </thead>

        <?php   
          
            $sql_fetchs1 = mysqli_query($con,"SELECT z.`material_name`,y.*,z.`uom` FROM `prj_mtrl_rtrn_gdwn` x, `prj_mtrl_rtrn_gdwn_dtl` y, `prj_material` z WHERE x.`pmr_no` = $pm_id AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` ");
            $i = 1;

            while ($fetchs1 = mysqli_fetch_object($sql_fetchs1)) { 
        ?>
   
            <tbody>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td>
                    
                    <?php echo $fetchs1->material_name; ?>
                    <input type="hidden" name="mat_id[]" id="mat_id" class="form-control" value="<?php echo $fetchs1->mat_id; ?>">
                  </td>
                  <td><?php echo $fetchs1->uom; ?></td>
                  <td>
                    <?php
                      //$qrys = mysqli_query($con,"SELECT y.`qty` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`proj_id` = '$id' AND x.`vendor` = '$vndr_id' AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = '$spid' AND y.`bm` = '$bms_id' AND x.`second_stage_approve` = '1'");

                      //$ftchnew = mysqli_fetch_object($qrys);
                    ?>
                    <input type="text" name="stock_qty[]" id="stock_qty" class="form-control" value="<?php echo $fetchs1->stock_qty;  ?>">
                  </td>
                  <td><input type="text" name="returned_qty[]" id="returned_qty" class="form-control" value="<?php echo $fetchs1->returned_qty;  ?>"></td>
                  <td><input type="text" name="balance_qty[]" id="balance_qty" class="form-control" value="<?php echo $fetchs1->balance_qty;  ?>"></td>
                </tr>
            </tbody>
        <?php
            $i++; 
            } 
        ?>
        
    </table>
</div>

<?php } ?>


