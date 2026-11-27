<script>
  $('#choose_all_mat').click(function() {
    //alert("HELLO");
   $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
  });
</script>

<?php include("../../config.php"); ?>
<?php
  $id = $_POST['p_id'];
  $spid = $_POST['sp_id'];
  $bms_id = $_POST['bms_id'];
  $gt_id = $_POST['gt_id'];
?>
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
              <th>Issued Qty</th>
              <th>Received Qty</th>
              <th>Short/Exc Qty</th>
              <th>BMS</th>
            </tr>
        </thead>

       

        <?php   
          
            
            //$ftide = $_GET['id'];
            $sql_fetchs1 = mysqli_query($con,"SELECT z.`material_name`,y.*, x.`rcv_prjct_id` FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y, `prj_material` z WHERE x.`id` = $gt_id AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` ");
          
            $ik = 1;

            while ($fetchs1 = mysqli_fetch_object($sql_fetchs1)) { 
        ?>
   
            <tbody>
                <tr>
                  <td><?php echo $ik; ?></td>
                  <td>
                    <input type="checkbox" class="form-check-input" id="choose_mat" name="choose_mat[]" value="<?php echo $fetchs1->mat_id; ?>">&nbsp;
                    <?php echo $fetchs1->material_name; ?>
                    <input type="hidden" name="mat_id[]" id="mat_id" class="form-control" value="<?php echo $fetchs1->mat_id; ?>">
                  </td>
                  <td><input type="text" name="issued_qty[]" id="issued_qty<?php echo $ik; ?>" class="form-control" required value="<?php echo $fetchs1->issued_qty; ?>" readonly></td>
                  <td><input type="text" name="rcvd_qty[]" id="rcvd_qty<?php echo $ik; ?>" class="form-control rcve" required placeholder="Enter Received Qty"></td>
                  <td><input type="text" name="short_qty[]" id="short_qty<?php echo $ik; ?>" class="form-control shrt" required placeholder="Enter Short/Exc Qty"></td>
                  <td>
                    <select class="form-control" name="bms_rcv[]" id="bms_rcv">
                      <option value="">Select BMS</option>
                      <?php
                        $selvn = "SELECT * from prj_sub_bms WHERE project_id= '$fetchs1->rcv_prjct_id'";
                        $resvn = mysqli_query($con,$selvn); 
                        while ($rowvn = mysqli_fetch_object($resvn)) {
                          echo "<option value='" . $rowvn->id ."'>" . $rowvn->sub_bms."</option>";
                        } 
                      ?>
                    </select>
                  </td>
                </tr>
            </tbody>
<!-- <script>
  var nid = '<?php echo $ik; ?>';
  $("#rcvd_qty"+nid).keyup(function() {
    var isu = $("#issued_qty"+nid).val();
    //alert(isu);
    var rcv = $("#rcvd_qty"+nid).val();
    //alert(rcv);
    var rmn = isu-rcv;
      alert(rmn);
  });
</script> -->
        <?php
            $ik++; 
            } 
        ?>
        
    </table>
</div>
	

