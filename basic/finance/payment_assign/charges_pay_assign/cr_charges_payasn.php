<?php include("../../../config.php"); 

?>
<script>
  $(document).ready(function(){
    $("#othrhead").change(function(){
      $("#pjordno").html('<option value="">--- Select Order No. ---</option>');
      var headdid = $(this).val();
      if (headdid != "") {
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/finance/payment_assign/charges_pay_assign/get_data.php",
          data:{othrhead:headdid,type:'head'},
          type:'POST',
          success:function(response) {
            var rslt = $.trim(response);
            $("#pjordno").html(rslt);
          }
        });
      }
    });  
    $("#pjordno").change(function(){
      $("#ptcrt").html('<option value="">--- Select Sub Project ---</option>');
      var pjordno = $(this).val();
      var headdid = $('#othrhead').val();
      if (pjordno != "") {
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/finance/payment_assign/charges_pay_assign/get_data.php",
          data:{pjordno:pjordno,othrhead:headdid,type:'orderno'},
          type:'POST',
          success:function(response) {
            console.log(response);
            var rslt = $.trim(response);
            $("#ptcrt").html(rslt);
          }
        });
      }
    }); 
    $("#prjctnm").change(function(){
      $("#sbprjctnm").html('<option value="">--- Select Sub Project ---</option>');
      var prjid = $(this).val();
      if (prjid != "") {
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/finance/payment_assign/charges_pay_assign/get_data.php",
          data:{prjid:prjid,type:'prjnm'},
          type:'POST',
          success:function(response) {
            var rslt = $.trim(response);
            $("#sbprjctnm").html(rslt);
          }
        });
      }
    });  
  });
</script>
<script>
    $(document).ready(function () {
      $('#othrhead').select2();
      $('#ptcrt').select2();
      $('#prjctnm').select2();
      $('#sbprjctnm').select2();
    });
</script>
<!-- Other Payment Details Form -->
<div class="row" style="margin-top: 20px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Charges Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="othrhead">Head <span style="color:red">*</span></label>
        <select class="form-control" name="othrhead" id="othrhead">
            <option value="">---Select Head---</option>
            <?php
              $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND is_link=1");
              while($fchhd = mysqli_fetch_object($gethdqr)){
                echo "<option value='".$fchhd->id."'>".$fchhd->subtypenm."</option>";
              }
            ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="pjordno">Order No. <span style="color:red">*</span></label>
        <select class="form-control" name="pjordno" id="pjordno">
           <option value="">--- Select Order No. ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="ptcrt">Payment to be Credit to <span style="color:red">*</span></label>
        <select class="form-control" name="paytcr" id="ptcrt">
           <option value="">--- Select A Particular Name ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="prjctnm">Project Name<span style="color:red">*</span></label>
        <select class="form-control" name="prjnm_req_num" id="prjctnm">
          <option value="">--- Select Project ---</option>
        <?php
          $prjqr = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1' AND (ptype_org='$_GET[org_id]' OR ptype='Corporate')");
          while ($prjnm = mysqli_fetch_object($prjqr)) {
            echo "<option value='$prjnm->id'>".$prjnm->pname."</option>";
          }
        ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="sbprjctnm">Sub Project Name <span style="color:red">*</span></label>
        <select class="form-control" name="subprjnm_req_num" id="sbprjctnm">
          <option value="">--- Select Sub Project ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="form-group">
            <label>Attachment</label>
            <input type="file" name="attachment" class="form-control">
            <small class="text-muted">Max 2MB (PDF/JPG/PNG)</small>
        </div>
    </div>
    <div class="col-lg-3 col-md-12">
        <div class="form-group">
            <label>Remark <span class="text-danger">*</span></label>
            <textarea class="form-control" name="charges_remark"></textarea>
        </div>
    </div>
    
  </div>        
</div>
<!-- End Other Payment Details form -->
