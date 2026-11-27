<?php 
//error_reporting(E_ALL);
require_once('../../auth.php');
require_once('../../config.php');
require_once ('../../new_header.php');
$empid = $_SESSION['ERP_SESS_ID'];
?>
<div id="page-wrapper">
  <div class="row align-items-center">
    <div class="col-md-4 text-left">
      <!-- Optional left column content if needed -->
    </div>
    
    <div class="col-md-4 text-center">
      <h3 class="text-uppercase font-weight-bold" style="color: #900c09;">
        <i class="fa fa-upload" aria-hidden="true"></i> Import Bank Statement
      </h3>
    </div>
    
    <div class="col-md-4 text-right">
      <a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/mngimprtstmnt.php" 
        class="btn btn-warning btn-sm font-weight-bold mt-2 mb-2">
        <i class="fa fa-arrow-left"></i> Back to List
      </a>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-12">
      <div class="alert alert-info shadow-sm">
        <h5><strong class="text-success"><u>Things To Follow Before Importing/Uploading A File:</u></strong></h5>
        <ol class="pl-3" style="font-size: 15px;">
          <li>Download the <u><a href="sample_bank_statement.xls" class="text-primary">sample Excel file</a></u> first. Delete the demo data and enter your details according to the headings/columns in the file before importing it..</li>
          <li>Download the <u><a href="importcondition.doc" class="text-primary">Upload Conditions</a></u> to avoid errors.</li>
          <li>Ensure <strong>Transaction Date</strong>, <strong>Amount Type</strong> and <strong>Amount</strong> are mandatory.The Amount Type should be either <strong>"Credit" or "Debit"</strong>.</li>
          <li class="text-danger">Use only "Credit" or "Debit" in amount type fields. Avoid Cr/Dr.</li>
          <li>Upload only <code>.xls</code> files. Do not change the extension.</li>
          <li class="text-danger">Do not include currency symbols <b>(Rs)</b> in Amount. Use only numbers.</li>
          <li class="text-danger">Do not modify the column headers.</li>
          <li class="text-danger">Use <code>dd-mm-yyyy</code> date format in Excel.</li>
          <li class="text-danger">Avoid duplicates with same reference number, date, and amount.</li>
        </ol>
      </div>
    </div>
  </div>

  <div class="row justify-content-center mt-4">
    <div class="col-md-12">
      <div class="card shadow-sm">
        <div class="card-body">
          <form method="post" id="bankImportForm" enctype="multipart/form-data">
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="orgpdfrm">Organisation</label>
                <select class="form-control select2" name="orgpdfrm" id="orgpdfrm">
                  <option value="">--- Select Organisation ---</option>
                  <?php
                    $orgnsnqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                    while ($fthorgnsn = mysqli_fetch_object($orgnsnqr)) {
                      echo "<option value='".$fthorgnsn->id."'>".$fthorgnsn->organisation."</option>";
                    }
                  ?>
                </select>
                <div id="errororgpdfrm" class="text-danger small mt-1" style="display:none;">
                  <span id="orgpdfrmmsg"></span>
                </div>
              </div>

              <div class="form-group col-md-4">
                <label for="bnkaccnt">Bank Account</label>
                <select class="form-control select2" name="bnkaccnt" id="bnkaccnt">
                  <option value="">--- Select Bank Account ---</option>
                </select>
                <div id="errorbnkaccnt" class="text-danger small mt-1" style="display:none;">
                  <span id="bnkaccntmsg"></span>
                </div>
              </div>

              <div class="form-group col-md-4">
                <label for="importdoc">Upload File</label>
                <input type="file" class="form-control" name="importdoc" id="importdoc">
                <div id="errorimportdoc" class="text-danger small mt-1" style="display:none;">
                  <span id="importdocmsg"></span>
                </div>
              </div>
            </div>

            <?php if ($empid == 520 || $empid == 907 || $empid == 938 || $empid == 43 || $empid == 20) { ?>
              <div class="form-group text-right mt-3">
                <input type="submit" name="imprtsbmt" id="imprtsbmt" value="Upload Statement" class="btn btn-success font-weight-bold">
              </div>
            <?php } ?>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
      <!-- /#page-wrapper -->
      <?php require_once('../../new_footer.php'); ?>
      
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  $(document).ready(function () {
    $("#bankImportForm").on("submit", function (e) {
      e.preventDefault(); // Prevent default form submission
      let form = $('#bankImportForm')[0];
      let formData = new FormData(form);
      let submitBtn = $("#bankImportForm button[type='submit']");
      // Client-side validation
      // Hide all error messages
      $("#errororgpdfrm, #errorbnkaccnt, #errorimportdoc").hide();
      $("#orgpdfrmmsg, #bnkaccntmsg, #importdocmsg").text('');

      let hasError = false;

      if ($("#orgpdfrm").val() == ''){
        $("#errororgpdfrm").show();
        $("#orgpdfrmmsg").text("Please select the organisation.");
        hasError = true;
      }

      if($("#bnkaccnt").val() == ''){
        $("#errorbnkaccnt").show();
        $("#bnkaccntmsg").text("Please select the bank account.");
        hasError = true;
      }
      if($("#importdoc").val() == ''){
        $("#errorimportdoc").show();
        $("#importdocmsg").text("Please upload the bank statement.");
        hasError = true;
      }
      if(hasError) return false;
      // Disable submit button
      submitBtn.prop("disabled", true);
      $.ajax({
        url: "upload_importbnk_statement.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function () {
          Swal.fire({
            title: 'Uploading...',
            text: 'Please wait while we process your file.',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading()
            }
          });
        },
        success: function (response) {
          //submitBtn.prop("disabled", false); // Re-enable button
          let res = {};
          try {
            res = JSON.parse(response);
          } catch (e) {
            Swal.fire("Error", "File Upload Failed!", "error");
            return;
          }
          if (res.status === 'success') {
            Swal.fire({
              icon: 'success',
              title: 'Success',
              text: res.message
            }).then(() => {
              window.location.href = "mngimprtstmnt.php";
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Failed',
              html: res.message
            });
          }
        },
        error: function (xhr, status, error) {
          submitBtn.prop("disabled", false); // Re-enable button
          Swal.fire("Error", "Something went wrong during the upload.", "error");
        }
      });
    });
  });
</script>



      <script>
        $(document).ready(function() {
          $("#orgpdfrm").change(function() {
            var orgnstn = $(this).val();
            
            if(orgnstn != "") {
              $.ajax({
                url:"get_bankacc.php",
                data:{orgpdfrm:orgnstn},
                type:'POST',
                success:function(response) {
                  var resp = $.trim(response);
                  $("#bnkaccnt").html(resp);
                }
              });
            }
            else {
              $("#bnkaccnt").html('<option value="">Pick A Valid Organisation</option>');
            }
          });
        });
      </script>
