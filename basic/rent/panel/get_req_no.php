<?php include("../../config.php"); ?>
<?php
// not in use  please remove on april 2026
    // if(isset($_POST['prj_id']) &&  $_POST['sp_id'] == '') {
    //   $prj = $_POST['prj_id'];
    //   $sql = "SELECT * FROM rent_approval as t2 WHERE NOT EXISTS (SELECT * FROM rent_entry_details as t1 WHERE t2.`req_no_rt` = t1.`req_no`) AND t2.`prj_id`='$prj' AND t2.`status` = '1'  ORDER BY `id` DESC";
    //   $res = mysqli_query($con, $sql);
    //   if(mysqli_num_rows($res) > 0) {
    //     echo "<option value=''>---Select Req No---</option>";
    //     while($row = mysqli_fetch_object($res)) {
    //       echo "<option value='".$row->req_no_rt."'>".$row->req_no_rt."</option>";
    //     }
    //   }
    // else{
    //  echo "<option value=''>No Records Found</option>";
    //   }
    // } 
    ?>
<?php
    if(isset($_POST['sp_id']) && $_POST['prj_id'] !='' && $_POST['sp_id'] !='') {
      $sub_prj = $_POST['sp_id'];
      $prj = $_POST['prj_id'];
      $sql = "SELECT * FROM rent_approval as t2 WHERE NOT EXISTS (SELECT * FROM rent_entry_details as t1 WHERE t2.`req_no_rt` = t1.`req_no`AND t1.ent_status != '6') AND t2.`prj_id`='$prj' AND t2.`sub_prj_id`='$sub_prj' AND t2.`status` = '1'  ORDER BY `id` DESC";
      $res = mysqli_query($con, $sql);
      if(mysqli_num_rows($res) > 0) {
        echo "<option value=''>---Select Req No---</option>";
        while($row = mysqli_fetch_object($res)) {
          echo "<option value='".$row->req_no_rt."'>".$row->req_no_rt."</option>";
        }
      }
    else{
     echo "<option value=''>No Records Found</option>";
      }
    } 
    ?>
<?php
    if(isset($_POST['req_n'])) {
      $rq_no = $_POST['req_n'];
      $rq_sql = mysqli_query($con,"SELECT * FROM `rent_approval` WHERE `req_no_rt`= '$rq_no' ");
      $rq_ftch = mysqli_fetch_object($rq_sql);
    ?>
<div class="col-lg-3">
    <div class="form-group">
        <label for="rent_rate">Rent Amount</label>
        <input type="text" name="rent_rate" id="rent_rate" class="form-control" value="<?php echo $rq_ftch->rate; ?>" readonly="">
    </div>
</div>
<div class="col-lg-3">
    <div class="form-group">
        <label for="requirement">Requirement</label>
        <input type="text" name="requirement" id="requirement" class="form-control" value="<?php echo $rq_ftch->rent_type; ?>" readonly="">
    </div>
</div>
<div class="col-lg-3">
    <div class="form-group">
        <label for="purpose">Purpose</label>
        <input type="text" name="purpose" id="purpose" class="form-control" value="<?php echo $rq_ftch->purpose; ?>"  readonly="">
    </div>
</div>
<div class="col-lg-3">
    <div class="form-group">
        <label for="pay_mode">Repayment Mode</label>
        <input type="text" name="pay_mode" id="pay_mode" class="form-control" value="<?php echo $rq_ftch->mode; ?>"  readonly="">
    </div>
</div>
<?php 
if(isset($_POST['req_n'])) {
if($rq_ftch->owner_id != "0") { ?>
<div class="col-lg-3">
    <div class="form-group">
        <label for="pay_mode">Owner Name</label>
        <?php
        $prjc = mysqli_query($con, "SELECT `companynm` FROM  `prj_creditor` WHERE `id`='$rq_ftch->owner_id'");
      $fetchqwerty=mysqli_fetch_object($prjc);
        ?>
        <input type="hidden" name="owner_id" id="owner_id" class="form-control" value="<?php echo $rq_ftch->owner_id; ?>"  readonly="">
        <input type="text" name="owner_name" id="owner_name" class="form-control" value="<?php echo $fetchqwerty->companynm; ?>"  readonly="">
    </div>
</div>
<div class="col-lg-3">
    <div class="form-group">
        <label for="pay_mode">Owner Contact No.</label>
        <input type="text" name="owner_cntct_no" id="owner_cntct_no" class="form-control" value="<?php echo $rq_ftch->owner_cntct_no; ?>"  readonly="">
    </div>
</div>
<div class="col-lg-3">
    <div class="form-group">
        <label for="pay_mode">Owner Alternative Contact No.</label>
        <input type="text" name="owner_alt_no" id="owner_alt_no" class="form-control" value="<?php echo $rq_ftch->owner_alt_no; ?>"  readonly="">
    </div>
</div>
<div class="col-lg-3">
    <div class="form-group">
        <label for="pay_mode">Owner Email</label>
        <input type="text" name="owner_email" id="owner_email" class="form-control" value="<?php echo $rq_ftch->owner_email; ?>"  readonly="">
    </div>
</div>
<div class="col-lg-3">
    <div class="form-group">
        <label for="pay_mode">Owner Addresss</label>
        <input type="text" name="owner_addrs" id="owner_addrs" class="form-control" value="<?php echo $rq_ftch->owner_addrs; ?>"  readonly="">
    </div>
</div>
<?php } else { ?>
    <div class="form-row">
        <script type="text/javascript">
            $("#owner_id").change(function() { 
                var c_id = $(this).val();
                if(c_id != "") {
                    $.ajax({        
                        url:"get_owner_dtls.php",
                        data:{cmpny:c_id},
                        type:'POST',
                        success:function(response){
                        var resp = $.trim(response);
                        $("#ownr_bind").html(resp);
                        }
                    });
                }
                else{
                    $("#ownr_bind").html('');
                }
            });
        </script>
     <?php if($_POST['getid'] == "") { ?>
     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
        <div class="form-group">
           <label for="owner_id">Owner Name</label>
           <select name="owner_id" id="owner_id" class="form-control">
              <option value="">--Select--</option>
              <?php
                 $prjc = mysqli_query($con, "SELECT * FROM  `prj_creditor` WHERE `group_subtype`='73' AND `cred_status`='1' AND `status` = '1' ");
                 while ($rowt = mysqli_fetch_object($prjc)) {
                     echo "<option value='" . $rowt->id ."'>" . $rowt->companynm."</option>";
                 }
                 ?>
           </select>
        </div>
        <div class="col-md-12" id="errorowner_id" style="display:none;" align="center">
           <strong style="color:red;font-size: 12px;" id="owner_idmsg"></strong>
        </div>
     </div>
    <?php } ?>
  </div>
  <div class="form-row" id="ownr_bind"></div>
<?php } } ?>
<?php if($rq_ftch->rent_type == "Machine") { ?>
<div class="col-lg-3">
    <div class="form-group">
        <label for="machine_type">Machine Type</label>
        <input type="text" name="machine_type" id="machine_type" class="form-control" value="<?php echo $rq_ftch->machine_type; ?>"  readonly="">
    </div>
</div>
<?php } else { ?>
<div class="col-lg-3">
    <div class="form-group">
        <label for="house_type">House & Building Type</label>
        <input type="text" name="house_type" id="house_type" class="form-control" value="<?php echo $rq_ftch->house_type; ?>" readonly="">
    </div>
</div>
<div class="col-lg-3">
    <div class="form-group">
        <label for="house_position">House Position</label>
        <input type="text" name="house_position" id="house_position" class="form-control" value="<?php echo $rq_ftch->house_position; ?>" readonly="">
    </div>
</div>
<div class="col-lg-3">
    <div class="form-group">
        <label for="locality">Locality</label>
        <input type="text" name="locality" id="locality" class="form-control" value="<?php echo $rq_ftch->locality; ?>" readonly="">
    </div>
</div>
<?php } } ?>