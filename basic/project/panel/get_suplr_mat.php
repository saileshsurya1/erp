<script>
  $('#choose_all_mat').click(function() {
    //alert("HELLO");
   $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
  });
</script>

<script>
  //$(document).ready(function() {
    $('#choose_all_mat').click(function(){ 
      if ($("#choose_all_mat").is(":checked")) {
        $('.rtrn').removeAttr('readonly');
      }else{
        $('.rtrn').attr('readonly', 'readonly');
      }
    });
  //});
</script>


<?php 
  include("../../config.php");
   
?>
<?php
if(isset($_POST['in_no'])) {
  $in_no = $_POST['in_no'];
  $unqid = $_POST['unqid'];
}
if(isset($_POST['in_no'])) { ?>


<div class="col-lg-12" style="border:3px double darkseagreen;border-radius: 0px 40px;">
  <input type="hidden" name="drct" id="drct" value="<?php if(isset($_POST['gtid'])){ echo 'Direct'; } ?>">
  <legend><h5><b>Material Details:</b></h5></legend>
	<table class="table table-bordered table-hover">
        <thead>
          	<tr>
               <th>Sl. No</th>
               <th>
                <input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat" style="float: left;">
                Materials
                <input type="hidden" name="unq" id="unq" value="<?php echo $unqid; ?>">
                <input type="hidden" name="invc_no" id="invc_no" value="<?php echo $in_no; ?>">
              </th>
               <th>UOM</th>
               <th>Inv Qty</th>
               <th>Return Qty</th>
            </tr>
        </thead>

        <?php   
          
          	$sql_fetchs = mysqli_query($con,"SELECT SUM(y.`mrn_qty_disp`) as mxqty, x.`material_name`,x.`id`, x.`uom` FROM `prj_material` x, `prj_mrn_material_received` y, `prj_mrn` z WHERE z.`inv_no` = '$in_no' AND z.`unique_id` = y.`unique_id` AND y.`mrn_matid` = x.`id` GROUP BY y.`mrn_matid` ");
          	$i = 1;

          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
        ?>
   
            <tbody>
              <tr>
                <td><?php echo $i; ?></td>
                <td>
                  <input type="checkbox" class="form-check-input chky" id="choose_mat<?php echo $i; ?>" name="choose_mat[]" value="<?php echo $fetchs->id; ?>">&nbsp;
                  <?php echo $fetchs->material_name; ?>
                	<input type="hidden" name="mat_id[]" id="mat_id" class="form-control" value="<?php echo $fetchs->id; ?>">
                </td>
                <td>
                  <?php echo $fetchs->uom; ?>
                  <input type="hidden" name="uom[]" id="uom" value="<?php echo $fetchs->uom; ?>">
                </td>
                <td>
                	<input type="text" name="inv_qty[]" id="inv_qty<?php echo $i; ?>" class="form-control" readonly value="<?php echo $fetchs->mxqty; ?>">
                </td>
                <td><input type="text" name="returned_qty[]" id="returned_qty<?php echo $i; ?>" class="form-control rtrn" readonly></td>
              </tr>
            </tbody>

            <script>
              $('#choose_mat<?php echo $i; ?>').click(function(){ 
                if ($("#choose_mat<?php echo $i; ?>").is(":checked")) {
                  $('#returned_qty<?php echo $i; ?>').removeAttr('readonly');
                }else{
                  $('#returned_qty<?php echo $i; ?>').attr('readonly', 'readonly');
                }
              });
            </script>

            <script>
              $("#returned_qty<?php echo $i; ?>").keyup(function(){
                var rtrnq = parseInt($(this).val());
                var invq = parseInt($("#inv_qty<?php echo $i; ?>").val());

                if(rtrnq > invq){
                  alert("Return Qty should not be greater than Invoice Qty");
                }
              });
            </script>


        <?php
          $i++; 
          } 
        ?>
        
    </table>
</div>
	<?php } ?>



