<?php 
  include("../../../config.php"); 
  include("../payment_ajax.php");
  $type = $_GET['type'];
?>
<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_payment.js"></script>
<style>
    .field_mandatory{
    color:red;
    }
</style>
<script type="text/javascript">
    $(document).ready(function(){
        $('.select2').select2();
      $("#paysbmt").click(function(){
        var type = $("#type").val();
        var orgnstn = $("#org_id").val();
        var year = $("#year").val();
        var message = $("#message").val();
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(type == 'charity')
            if (orgnstn == '') {
            $("#org_idmsg").html("! Select Organisation");
            $("#errororg_id").show().delay(6000).fadeOut();
            $('#org_id').css("border", "1px solid #ec1313");
            $('#org_id').focus();
            return false;
            } else if (year == '') {
            $("#yearmsg").html("! Select year");
            $("#erroryear").show().delay(6000).fadeOut();
            $('#year').css("border", "1px solid #ec1313");
            $('#year').focus();
            return false;
            }
            else if (message == '') {
            $("#charity_bindmsg").html("Remarks Not to be Blank");
            $("#errorcharity_bind").show().delay(6000).fadeOut();
            $('#charity_bind').focus();
            return false
            }
            else if ($('input[type=checkbox]:checked').length == 0) {
            $("#charity_bindmsg").html("! Select One Charity option Atleast");
            $("#errorcharity_bind").show().delay(6000).fadeOut();
            $('#charity_bind').focus();
            return false;
            }
        else {
          return true;
        }
      });
    });
</script>
<?php if($type == 'charity'){ ?>
  <center>
     <h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Charity Payment Details</h4>
  </center>
  <div class="col-lg-12">
     <div class="col-lg-4">
        <div class="form-group">
           <label for="org_id">Name of Person/Organization<span style="color:red">*</span></label>
           <select name="org_id[]" class="form-control select2" id="org_id">
              <?php if (isset($_GET['prid'])) {
                 echo "<option value='" . $srow->org_id . "'>" . $srow->organisation . "</option>";
                 }
                 if (!isset($_GET['prid'])) { ?>
              <option value="">--Select--</option>
              <?php $orgn = mysqli_query($con, "SELECT p.*
                 FROM   prj_creditor p, fin_charity_details od
                 WHERE p.group_subtype='109' AND p.cred_status = '1' AND p.id = od.creditor_id AND od.status = 1 AND od.charity_type = 1 AND NOT EXISTS (SELECT * FROM fin_payment_request_charity ch WHERE od.creditor_id = ch.org_id);");
                 
                 while ($roworg = mysqli_fetch_object($orgn)) {
                    echo "<option value='" . $roworg->id . "'>" . $roworg->companynm . "</option>";
                 }
                 } ?>
           </select>
           <div class="col-md-12" id="errororg_id" style="display:none;" align="center">
              <strong style="color:red;font-size: 12px;" id="org_idmsg"></strong>
           </div>
        </div>
     </div>
     <div class="col-lg-4">
        <label for="year">Select Date<span style="color:red">*</span></label>
        <input type="date" class="form-control" name="year" id="year" disabled="">
        </select>
        <div class="col-md-12" id="erroryear" style="display:none;" align="center">
           <strong style="color:red;font-size: 12px;" id="yearmsg"></strong>
        </div>
     </div>
     <div class="col-md-12" id="errorcharity_bind" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="charity_bindmsg"></strong>
     </div>
     </br></br>
     <div class="col-lg-12" id="charity_bind"></div>
     <input type="hidden" name="type" id="type" value="<?= $type ?>">
  </div>
<?php } ?>