<script>
  $('#choose_all_mat').click(function() {
    //alert("HELLO");
   $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
  });
</script>

<script>
  //$(document).ready(function(){
    $("#issued_qty").keyup(function(){
      var isu = parseFloat($("#issued_qty").val());
      var stck = parseFloat($("#stock").val());

      var difvlu = stck - isu;
      $("#blnc_qty").val(difvlu);
    });
  //});
</script>

<?php include("../../config.php"); ?>
<?php
  $id = $_POST['p_id'];
  $spid = $_POST['sp_id'];
  $bms_id = $_POST['bms_id'];
  $gt_id = $_POST['gt_id'];
  $vndr = $_POST['vndr'];
?>
<legend><h5><b>Material Details:</b></h5></legend>
<div class="col-lg-12"><br><br>
	<table class="table table-bordered table-hover">
        <thead>
          	<tr>
              <th>Sl. No</th>
              <th>
                <?php if($gt_id == ''){ ?>
                <input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat" style="float: left;">
              <?php } ?>
                Materials
              </th>
              <th>UOM</th>
              <th>Stock Qty</th>
              <th>Issued Qty</th>
              <th>Balance Qty</th>
            </tr>
        </thead>

        <?php   
          if($gt_id == ''){

          	$sql_fetchs = mysqli_query($con,"SELECT x.`material_name`,x.`id`, x.`uom` FROM `prj_material` x, `prj_material_info` y, `prj_order` z WHERE y.`project_id` = z.`id` AND z.`project_name` = $id AND y.`sub_id` = $spid AND y.`sub_work_new` = '$bms_id' AND y.`material_name` = x.`id` ");
          
          	$i = 1;

          while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
        ?>
   
            <tbody>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td>
                    <input type="checkbox" class="form-check-input" id="choose_mat" name="choose_mat[]" value="<?php if(isset($_GET['id'])){echo $fetchs->mat_id;}else{echo $fetchs->id; } ?>">&nbsp;
                    <?php echo $fetchs->material_name; ?>
                  	<input type="hidden" name="mat_id[]" id="mat_id" class="form-control" value="<?php echo $fetchs->id; ?>">
                  </td>
                  <td><?php echo $fetchs->uom; ?></td>
                  <td>
                    <?php
                      $stck = mysqli_query($con,"SELECT SUM(y.`received_qty`) as rcv_qty FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y WHERE x.`vndr_id` = '$vndr' AND x.`prj_id` = $id AND x.`sp_id` = $spid AND x.`unique_id` = y.`unique_id` AND  y.`mat_id` = '$fetchs->id' ");
                      $ftstk = mysqli_fetch_object($stck);

                      $mtrq = mysqli_query($con,"SELECT SUM(y.`reqd_qty`) as rqd_qty FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`vndr_id` = '$vndr' AND x.`prj_id` = '$id' AND x.`sp_id` = '$spid' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetchs->id' ");
                      $ft_mt = mysqli_fetch_object($mtrq);

                      $stless = $ftstk->rcv_qty - $ft_mt->rqd_qty;
                    ?>
                    <input type="text" name="stock[]" id="stock" class="form-control" readonly value="<?php echo $stless; ?>">
                  </td>
                  
                  <td><input type="text" name="issued_qty[]" id="issued_qty" class="form-control"></td>
                  <td><input type="text" name="blnc_qty[]" id="blnc_qty" class="form-control" readonly></td>
                </tr>
            </tbody>
        <?php
            $i++; 
            } }
        ?>

        <?php   
          if($gt_id != ''){
            
            //$ftide = $_GET['id'];
            $sql_fetchs1 = mysqli_query($con,"SELECT z.`material_name`,z.`uom`,y.* FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y, `prj_material` z WHERE x.`id` = $gt_id AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` ");
          
            $ik = 1;

            while ($fetchs1 = mysqli_fetch_object($sql_fetchs1)) { 
        ?>
   
            <tbody>
                <tr>
                  <td><?php echo $ik; ?></td>
                  <td>
                    
                    <?php echo $fetchs1->material_name; ?>
                    <input type="hidden" name="mat_id[]" id="mat_id" class="form-control" value="<?php echo $fetchs1->mat_id; ?>">
                  </td>
                  <td><?php echo $fetchs1->uom; ?></td>
                  <td><input type="text" name="stock[]" id="stock" class="form-control" required value="<?php echo $fetchs1->stock; ?>"></td>
                  
                  <td><input type="text" name="issued_qty[]" id="issued_qty" class="form-control" required value="<?php echo $fetchs1->issued_qty; ?>"></td>
                  <td><input type="text" name="blnc_qty[]" id="blnc_qty" class="form-control" required value="<?php echo $fetchs1->blnc_qty; ?>"></td>
                </tr>
            </tbody>
        <?php
            $ik++; 
            } }
        ?>
        
    </table>
</div>
	

