<script>
  $('#choose_all_mat').click(function() {
    //alert("HELLO");
   $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
  });
</script>


<?php include("../../config.php"); ?>
<?php

if(isset($_POST['pmr_id'])) { $pmr_id = $_POST['pmr_id']; ?>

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
               <th>Returned Qty</th>
               <th>Received Qty</th>
               <th>Short/Excess Qty</th>
            </tr>
        </thead>

        <?php   
          
          	$sql_fetchs = mysqli_query($con,"SELECT y.*,z.`material_name` FROM `prj_mtrl_rtrn_gdwn` x, `prj_mtrl_rtrn_gdwn_dtl` y, `prj_material` z WHERE x.`pmr_no` = $pmr_id AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id`");
          	$i = 1;

          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
        ?>
   
            <tbody>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td>
                    <input type="checkbox" class="form-check-input" id="choose_mat" name="choose_mat[]" value="<?php echo $fetchs->mat_id; ?>">&nbsp;
                    <?php echo $fetchs->material_name; ?>
                  	<input type="hidden" name="mat_id[]" id="mat_id" class="form-control" value="<?php echo $fetchs->mat_id; ?>">
                  </td>
                  <td>
                    <?php 
                      $um = mysqli_query($con,"SELECT uom FROM prj_material WHERE id = $fetchs->mat_id ");
                      $ftm = mysqli_fetch_object($um);
                      echo $ftm->uom; 
                    ?>
                      
                  </td>
                  <td>
                  	<?php
                  		//$qrys = mysqli_query($con,"SELECT y.`qty` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`proj_id` = '$id' AND x.`vendor` = '$vndr_id' AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = '$spid' AND y.`bm` = '$bms_id' AND x.`second_stage_approve` = '1'");

                  		//$ftchnew = mysqli_fetch_object($qrys);
                  	?>
                  	<input type="text" name="returned_qty[]" id="returned_qty<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->returned_qty; ?>" readonly>
                  </td>
                  <td><input type="text" name="received_qty[]" id="received_qty<?php echo $i; ?>" class="form-control"></td>
                  <td><input type="text" name="short_qty[]" id="short_qty<?php echo $i; ?>" class="form-control" readonly></td>
                </tr>
            </tbody>
            <script>
              //$(document).ready(function() {
              
                $("#received_qty<?php echo $i; ?>").keyup(function(){
                  var rcvd = $(this).val();
                  var rtrn = $("#returned_qty<?php echo $i; ?>").val();

                  var shrt = rtrn-rcvd;
                  $("#short_qty<?php echo $i; ?>").val(shrt);
                });
              //});
            </script>
            
        <?php
            $i++; 
            } 
        ?>
        
    </table>
</div>
	<?php } ?>


