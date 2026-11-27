<?php include("../../../config.php"); setlocale(LC_MONETARY, 'en_IN');?>



<?php if(isset($_POST['prqid'])) {?>
<legend><h6><strong style="color: #2bc59b;">Rent Details</strong></h6></legend>
<div class="table-responsive">
  <table class="table table-bordered table-responsive">
    <thead>
      <tr>
        <th>Sl. No.</th>
        <th> Code</th>
        <th>Client</th>
        <th>Project</th>
        <th>Sub Project</th>
        <th>Amount</th>
      </tr>

    </thead>




    <tbody>
<?php

$prqid = $_POST['prqid'];
   $tl_rte =  $_POST['tl_rt'];
$qry = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname` FROM `fin_payment_request_rent_details` x,`prj_project` y,`prj_subproject` z WHERE x.`p_id`=y.`id` AND x.`sp_id`=z.`id` AND x.`payreq_id`='$prqid' ");
$i =1;
while($fetch = mysqli_fetch_object($qry)){
  $ownerdetaisl = mysqli_query($con,"SELECT * FROM `prj_creditor` WHERE id = ".$fetch->client);
  $ownerdet = mysqli_fetch_object($ownerdetaisl);
 ?>
<tr>
  <td><?php echo $i; ?></td>
  <td> <!-- <input type="checkbox" class="form-check-input" id="rnt_chk_bx<?php //echo $i; ?>" name="rnt_chk_bx[]" value="<?php //echo $fetch->rate; ?>" checked> <input type="hidden" class="form-control" id="rnt_code<?php //echo $i; ?>" name="rnt_code[]" value="<?php //echo $fetch->rnt_code; ?>" enabled> -->
    <?php echo $fetch->rnt_code; ?>
</td>
  <td><input type="hidden" readonly="" class="form-control" name="client[]" id="client<?php echo $i; ?>" value="<?php echo $fetch->client; ?>"enabled><?php echo $ownerdet->companynm; ?></td>
  <td><input type="hidden" readonly="" class="form-control" name="p_id[]" id="p_id<?php echo $i; ?>" value="<?php echo $fetch->p_id; ?>"enabled><?php echo $fetch->pname; ?></td>
  <td><input type="hidden" readonly="" class="form-control" name="sp_id[]" id="sp_id<?php echo $i; ?>" value="<?php echo $fetch->sp_id; ?>"enabled><?php echo $fetch->spname; ?></td>
  <td><input type="hidden" readonly="" class="form-control rate" name="rate[]" id="rate<?php echo $i; ?>" value="<?php echo $fetch->rate; ?>"enabled><?php echo money_format('%!i', $fetch->rate);?></td>
</tr>
<script>
$('#rnt_chk_bx<?php echo $i; ?>').change(function() {
    var total = 0;
    $(':checkbox:checked').each(function() {
        total = total +  +$(this).val();
    });
$(".ttl_rate").val(total.toFixed(2));
});
     
</script>  

 <script>

$(document).ready(function(){
     $('#rnt_chk_bx<?php echo $i; ?>').click(function() {
    $('#rnt_code<?php echo $i; ?>,#rnt_pymnt_dt<?php echo $i; ?>,#client<?php echo $i; ?>,#p_id<?php echo $i; ?>,#sp_id<?php echo $i; ?>,#rate<?php echo $i; ?>').attr('disabled', !this.checked);

  });
       });
</script>  

<?php $i++; } ?>
<tr>
  <td colspan="5"></td>
  <td><b>Total Amount :</b></td>
  <td><input type="text" readonly="" class="ttl_rate" name="ttl_rate" id="ttl_rate" value="<?php  echo money_format('%!i', $tl_rte);?>" style="border:none;"></td>
</tr>
    </tbody>
  </table>
</div>


<?php } ?>