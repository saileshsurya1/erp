<?php include("../../../config.php"); ?>
<script>
// start 15-09-2026 sailesh
    $(document).ready(function () {
      $('#fdno').select2();
      $('#prjctnm_select').select2();
      $('#sbprjctnm_select').select2();
    });
    $(document).on('change', '#prjctnm_select', function(){
      $("#sbprjctnm_select").html('<option value="">--- Select Sub Project ---</option>');
      var prjid = $(this).val();
      $("#prjctnm").val(prjid);
      $("#sbprjctnm").val('');
      if (prjid != "") {
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/finance/payment_assign/other_pay_assign/get_data.php",
          data:{prjid:prjid,type:'prjnm'},
          type:'POST',
          success:function(response) {
            var rslt = $.trim(response);
            $("#sbprjctnm_select").html(rslt);
          }
        });
      }
    });
    $(document).on('change', '#sbprjctnm_select', function(){
      $("#sbprjctnm").val($(this).val());
    });
// 15-09-2026 sailesh
</script>
<script>
// start 15-09-2026 sailesh
  $("#fdno").change(function () {
    const selectedValue = $(this).val();
    if (!selectedValue) {
      $("#amount").val('');
      $("#acc_no").val('');
      $("#bank_name").val('');
      $("#ifsc").val('');
      $("#orgnistid").val('');
      $("#orgnist").val('');
      $("#prjctnm").val('');
      $("#sbprjctnm").val('');
      $("#prjctid").val('');
      $("#sbprjctid").val('');
      $("#prj_readonly_box").hide();
      $("#prj_select_box").hide();
      $("#sbprj_readonly_box").hide();
      $("#sbprj_select_box").hide();
      calc();
      return;
    }
    $.ajax({
      url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/fd_pay_assign/get_fd_details.php",
      type: 'GET',
      data: { fdno: selectedValue }, // Fix data format
      success: function (response) {
        const data = JSON.parse(response); // Parse JSON response
        // Populate fields with response data
        $("#amount").val(data.f_amt);
        $("#acc_no").val(data.accntno);
        $("#bank_name").val(data.fd_banknm);
        $("#ifsc").val(data.bank_ifsc);
        $("#orgnistid").val(data.orgnist);
        $("#orgnist").val(data.organisation);

        // Project and subproject logic
        if (data.has_project && data.prj_id > 0) {
          // Project and Subproject found in fin_fddtls -> show readonly text, do NOT allow selecting again
          $("#prjctid").val(data.pname);
          $("#prjctnm").val(data.prj_id);
          $("#prj_readonly_box").show();
          $("#prj_select_box").hide();

          $("#sbprjctid").val(data.spname);
          $("#sbprjctnm").val(data.sprj_id);
          $("#sbprj_readonly_box").show();
          $("#sbprj_select_box").hide();
        } else {
          // No project found in fin_fddtls -> show dropdowns for organisation and corporate projects
          $("#prjctid").val('');
          $("#prjctnm").val('');
          $("#prj_readonly_box").hide();
          $("#prj_select_box").show();
          $("#prjctnm_select").val('').trigger('change.select2');

          $("#sbprjctid").val('');
          $("#sbprjctnm").val('');
          $("#sbprj_readonly_box").hide();
          $("#sbprj_select_box").show();
          $("#sbprjctnm_select").html('<option value="">--- Select Sub Project ---</option>');
        }
        calc();
      },
      error: function () {
        alert("Failed to fetch data");
      }
    });
  });
// 15-09-2026 sailesh
</script>
<?php
  if (!isset($_GET['organisation_id'])) {
    echo "<p style='color: red;'>Error: Organisation name is missing.</p>";
    exit;
  }else{
    $org_id = $_GET['organisation_id'];
  }
?>
<!-- FD -->
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">FD Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
        <div class="form-group">
            <label for="org_id">FD No.<span style="color:red">*</span></label>
            <select class="form-control" name="fdno" id="fdno">
            <option value="">-- Select FD No. --</option>
            <?php
                $orgdd = mysqli_query($con, "SELECT a.id,a.fd_no FROM `fin_fddtls` a INNER JOIN fin_fd_transactions b ON a.id = b.parent_fd_id  WHERE b.status = '1' AND a.orgnist = '$org_id'");
                $total_results = mysqli_num_rows($orgdd);
                if($total_results>0)
                {
                  while ($fthodd = mysqli_fetch_object($orgdd)) { 
                  echo "<option value='".$fthodd->id ."'>".$fthodd->fd_no."</option>";
                  } 
                }else{
                  echo "<option value=''>No FD Found</option>";
                }
            ?>
            </select>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="org_name">Organisation Name<span style="color:red">*</span></label>
        <input type="text" class="form-control" name="orgnist" id="orgnist" readonly>
        <input type="hidden" class="form-control" name="orgnistid" id="orgnistid" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="prjctnm">Project Name<span style="color:red">*</span></label>
        <!-- start 15-09-2026 sailesh -->
        <input type="hidden" name="prj_name" id="prjctnm">
        <div id="prj_readonly_box" style="display: block;">
          <input type="text" class="form-control" name="prjctid" id="prjctid" readonly>
        </div>
        <div id="prj_select_box" style="display: none;">
          <select class="form-control select2" id="prjctnm_select" style="width:100%;">
            <option value="">--- Select Project ---</option>
            <?php
              $prjqr = mysqli_query($con, "SELECT id,pname FROM `prj_project` WHERE `status`='1' AND (`ptype_org`='$org_id' OR `ptype`='Corporate') ORDER BY `pname` ASC");
              while ($prjnm = mysqli_fetch_object($prjqr)) {
                echo "<option value='$prjnm->id'>".$prjnm->pname."</option>";
              }
            ?>
          </select>
        </div>
        <!-- 15-09-2026 sailesh -->
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="sbprjctnm">Sub Project Name<span style="color:red">*</span></label>
        <!-- start 15-09-2026 sailesh -->
        <input type="hidden" name="sprj_name" id="sbprjctnm">
        <div id="sbprj_readonly_box" style="display: block;">
          <input type="text" class="form-control" name="sbprjctid" id="sbprjctid" readonly>
        </div>
        <div id="sbprj_select_box" style="display: none;">
          <select class="form-control select2" id="sbprjctnm_select" style="width:100%;">
            <option value="">--- Select Sub Project ---</option>
          </select>
        </div>
        <!-- 15-09-2026 sailesh -->
      </div>
    </div>
    <!-- 11-9-26 start -->
    
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="acc_no">Account No<span style="color:red">*</span></label>
        <input type="text" class="form-control" name="acc_no" id="acc_no" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="bank_name">Bank Name<span style="color:red">*</span></label>
        <input type="text" class="form-control" name="bank_name" id="bank_name" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="ifsc">Bank IFSC<span style="color:red">*</span></label>
        <input type="text" class="form-control" name="ifsc" id="ifsc" readonly>
      </div>
    </div>
    <!-- 11-9-26 end -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="purpose">Purpose<span style="color:red">*</span></label>
        <input type="text" class="form-control" name="fdpurpose" id="purpose">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="amount">FD Amount</label>
        <input type="text" class="form-control" name="fd_rqst_amt" id="amount" readonly>
      </div>
    </div>
    <!-- 11-9-26 start -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="amount">Other Charges Reason</label>
        <select class="form-control" name="other_reason" id="othres">
          <option value="">---Select---</option>
          <?php
          $queryoth = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE 'Indivisual'");
          while ($other = mysqli_fetch_object($queryoth)) {
            echo "<option value='$other->id'>" . $other->subtypenm . "</option>";
          }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="amount">Other Charges</label>
        <input type="text" class="form-control" name="other_amt"
          oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..*)\\./g, '$1')" id="oth_amount"
          onkeyup="calc();" required="true">
      </div>
    </div>
    <!-- 11-9-26 end -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="message">Message<span style="color:red">*</span></label>
        <textarea name="fdmessage" id="message" class="form-control"></textarea>
      </div>
    </div>
        <!-- 11-9-26 start -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="fd_attch">Attachment</label>
        <?php /* if (isset($_GET['id'])) { ?>
       <input type="hidden" class="form-control" name="oldfd_attch"
           id="oldfd_attch" value="<?php echo $row->fd_attch; ?>" readonly>
       <strong><a style="text-decoration: none;"
               href="<?php echo SITE_URL; ?>/basic/finance/dwnldfdatt.php?id=<?php echo $row->id; ?>&&download_file=<?php echo $row->fd_attch; ?>"
               target="_blank"><?php echo $row->fd_attch; ?></a></strong>
     <?php } */ ?>
        <input type="file" name="fd_attch" id="fd_attch" class="form-control" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="amount">Total Amount</label>
        <input type="text" class="form-control" name="total_amount" id="total_amount" readonly>
      </div>
    </div>
  </div>
  <!-- 11-9-26 end -->
  </div>        
</div>

<!-- 11-9-26 start -->
<script>
  function calc() {
    var fd_amt = parseFloat($("#amount").val()) || 0.00;
    var oth_amt = parseFloat($("#oth_amount").val()) || 0.00;
    var all_total = parseFloat(fd_amt) + parseFloat(oth_amt);
    $("#total_amount").val(all_total.toFixed(2));
  }
  $(document).ready(function () {
    $('#othres').select2();
    $('#oth_amount').prop('disabled', true);
    $('#othres').on('change', function () {
      if ($(this).val() === '') {
        $('#oth_amount').prop('disabled', true).val('');
        calc();
      } else {
        $('#oth_amount').prop('disabled', false);
      }
    });


  });

</script>
<!-- 11-9-26 end -->

<!-- End of FD -->