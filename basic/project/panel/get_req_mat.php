<script>
  $('#choose_all_mat').click(function() {
    $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
  });
</script>

<?php include("../../config.php"); ?>
<?php
$req = $_POST['req'];
if(isset($_POST['req'])) { 
  $gdwn_id = $_POST['gdn_id']; ?>
<legend><h5><b>Materials Issued:</b></h5></legend>
<table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>Sl. No</th>
          <th>
          	<input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat" style="float: left;">
            Materials
            
          </th>
          <th>UOM</th>
          <th>Stock in Godown</th>
          <th>Required Qty</th>
          <th>Already Issued Qty</th>
          <th>Issued Qty</th>
        </tr>
      </thead>

      <?php   
        
        	$sql_fetchs = mysqli_query($con,"SELECT x.`reqd_qty`, y.`material_name`, y.`uom`, y.`id` FROM `prj_mtrl_all_rqst` x, `prj_material` y, `prj_material_rqst` z WHERE z.`req_no` = '$req' AND z.`unique_id` = x.`unique_id` AND x.`mat_id` = y.`id` ORDER BY y.`material_name` ASC ");
        	$i = 1;

        	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
      ?>
 
          <tbody>
              <tr>
                <td><?php echo $i; ?></td>
                <td>
                	<input type="checkbox" class="form-check-input" id="choose_mat<?php echo $i; ?>" name="choose_mat[]" value="<?php echo $fetchs->id.$req; ?>">&nbsp;
                	<?php echo $fetchs->material_name; ?>
                	<input type="hidden" name="mat_id<?php echo $fetchs->id.$req; ?>" id="mat_id" class="form-control" value="<?php echo $fetchs->id; ?>" readonly>

                  <input type="hidden" class="form-control" id="req_no" name="req_no<?php echo $fetchs->id.$req; ?>" value="<?php echo $req; ?>">
                </td>
                <td><?php echo $fetchs->uom; ?></td>
                <td>
                	<?php
                      $dspq = mysqli_query($con,"SELECT SUM(y.`mrn_qty_recv`) as smdq FROM `prj_mrn` x,  `prj_mrn_material_received` y WHERE x.`godwn_id` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = '$fetchs->id' ");

                      $ftsq = mysqli_fetch_object($dspq);

                      $dspq1 = mysqli_query($con,"SELECT SUM(y.`quantity`) as smdq1 FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetchs->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = '$gdwn_id'");
                      $ftsq1 = mysqli_fetch_object($dspq1);

                      //if(isset($ftsq->smdq)){ 
                        
                      //}else{
                        //$ttlrcv = '0';
                      //}

                        $qry_isu = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isdqt FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`godown` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetchs->id' ");
                        $ftc_isu = mysqli_fetch_object($qry_isu);

                        $ttlrcv = ($ftsq->smdq+$ftsq1->smdq1)-$ftc_isu->isdqt;
                        //echo $ttlrcv;
                    ?>
                	<input type="text" name="stock_godown<?php echo $fetchs->id.$req; ?>" id="stock_godown<?php echo $i; ?>" class="form-control" value="<?php echo $ttlrcv; ?>" readonly>
                </td>
                <td><input type="text" name="reqd_qty<?php echo $fetchs->id.$req; ?>" id="reqd_qty<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->reqd_qty; ?>" readonly></td>
                <td>
                  <?php
                    $qry_isu = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isdqt FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`godown` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetchs->id' AND y.`reqno` = '$req' ");
                    $ftc_isu = mysqli_fetch_object($qry_isu); 
                  ?>
                  <input type="text" name="aissue_qty<?php echo $fetchs->id.$req; ?>" id="aissue_qty<?php echo $i; ?>" class="form-control" value="<?php if(isset($ftc_isu->isdqt)){ echo $ftc_isu->isdqt; }else{echo '0';} ?>" readonly>
                </td>
                <td>
                  <?php
                    if(isset($fetchs->reqd_qty)){$rqd = $fetchs->reqd_qty;}else{$rqd = 0;}
                    if(isset($ftc_isu->isdqt)){$alisu = $ftc_isu->isdqt;}else{$alisu = 0;}

                    $blnc_qty = $rqd-$alisu; 
                  ?>
                  <input type="hidden" name="blnc_qty" id="blnc_qty<?php echo $i; ?>" class="form-control" value="<?php echo $blnc_qty; ?>">
                	<input type="text" name="issued_qty<?php echo $fetchs->id.$req; ?>" id="issued_qty<?php echo $i; ?>" class="form-control issu_qty"  autocomplete="off" readonly>
                </td>
              </tr>
          </tbody>

          <script>
            $(document).ready(function(){
              $("#issued_qty<?php echo $i; ?>").keyup(function(){
                var isu_qty = parseFloat($(this).val());
                var blnc = parseFloat($("#blnc_qty<?php echo $i; ?>").val());
                var stock_godown = parseFloat($("#stock_godown<?php echo $i; ?>").val());

                if(isu_qty > blnc){
                  alert("Issued Qty should not be greater than Balance Qty");
                  //$("#mtrlsbmt").hide();
                }

                if(isu_qty > stock_godown){
                  alert("Issued Qty should not be greater than Stock Godown Qty");
                }
              });
            });
          </script>

          <script>
            $('#choose_mat<?php echo $i; ?>').click(function(){
              var isuq = $("#blnc_qty<?php echo $i; ?>").val();
              if (($("#choose_mat<?php echo $i; ?>").is(":checked")) && isuq != 0 ) {
                $('#issued_qty<?php echo $i; ?>').removeAttr('readonly');
              } 

              else{
                $('#issued_qty<?php echo $i; ?>').attr('readonly', 'readonly');
              }
            });

            $('#choose_all_mat').click(function(){
              var isuq = $("#blnc_qty<?php echo $i; ?>").val();
                if (($("#choose_all_mat").is(":checked")) && isuq != 0 ) {
                  $('#issued_qty<?php echo $i; ?>').removeAttr('readonly');
                } 

                else{
                  $('#issued_qty<?php echo $i; ?>').attr('readonly', 'readonly');
                }
              
            });
          </script>

      <?php
          $i++; 
          } 
      ?>
</table>

	<?php } ?>
