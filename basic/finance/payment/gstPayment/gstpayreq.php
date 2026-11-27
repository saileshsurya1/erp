<?php 
    require_once('../../../config.php');
    $type = $_GET['type'];
?>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<style>
    .field_mandatory{
        color:red;
    }
</style>
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
<?php
if($type == 'GST'){
    if(isset($_GET['prid'])) // Fetch query 
      {
        $prid = $_GET['prid'];
        $fthtrns = mysqli_query($con,"SELECT * FROM `fin_payment_request_gst` WHERE `payreq_id`='$prid'");
        $trow = mysqli_fetch_object($fthtrns);
        $fetchqry = mysqli_query($con,"SELECT organisation_id,project_id,sub_prj FROM `fin_all_pay_request` WHERE `pay_request_id`='$prid'");
        $orgrow = mysqli_fetch_object($fetchqry);
      }
    ?>
    <div class="row mt-2">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
       <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">GST Payment Details</h4>
    </div>

    <div class="form-row">
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="orgnstn">Organisation <span style="color:red">*</span></label>
          <select class="form-control select2" name="orgnstn" id="orgnstn">
            <option value="">--- Select Organisation ---</option>
            <?php
              if (isset($_GET['prid']) && isset($orgrow->organisation_id)) {
                $orgid = mysqli_real_escape_string($con, $orgrow->organisation_id);
                $gtorgnm = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='$orgid' LIMIT 1");

                if ($fthorgnm = mysqli_fetch_object($gtorgnm)) {
                  echo "<option value='".$fthorgnm->id."' selected>".$fthorgnm->organisation."</option>";
                }
              }
              $orgqr = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`!='$orgid'ORDER BY `organisation` ASC");
              while ($fthorg = mysqli_fetch_object($orgqr)) {
                echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
              }
            ?>
          </select>
        </div>
        <div class="col-md-12" id="errororgnstn" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="orgnstnmsg"></span>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="prjid">Project Name <span style="color:red">*</span></label>
          <select class="form-control select2" name="prjid" id="prjid">
          <?php
            if (isset($_GET['prid'])) {
              $prjid = $orgrow->project_id;
              $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
              $fthpnm = mysqli_fetch_object($gtpnm);

              echo "<option value='".$orgrow->project_id."'>".$fthpnm->pname."</option>";
            }
          ?>
          </select>
        </div>
        <div class="col-md-12" id="errortnsp" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgp"></strong>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
          <label for="subprj_id">Sub Project Name <span style="color:red">*</span></label>
          <select class="form-control select2" name="subprj_id" id="subprj_id">
          <?php
            if (isset($_GET['prid'])) {
              $spid = $orgrow->sub_prj;
              $spqr = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`='$spid'");
              $sprjnm = mysqli_fetch_object($spqr);
              echo "<option value='".$orgrow->sub_prj."'>".$sprjnm->spname."</option>";
            }
          ?>
          </select>
        </div>
        <div class="col-md-12" id="errortnssp" style="display:none;" align="center">
            <strong style="color:red;font-size: 12px;" id="tnsmsgsp"></strong>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="statenm">State <span style="color:red">*</span></label>
        <select class="form-control select2" name="statenm" id="statenm" onchange="getGST()">
          <option value="">--- Select State ---</option>
          <?php
            // if (isset($_GET['prid'])) {
            //   $stateid = $trow->statenm;
            //   $gtsnm = mysqli_query($con, "SELECT id,sname FROM `prj_state` WHERE `id`='$stateid'");
            //   if ($fthtnm = mysqli_fetch_object($gtsnm)) {
            //   echo "<option value='".$fthtnm->id."'>".$fthtnm->sname."</option>";
            //   }
            // }
            

            if (isset($_GET['prid']) && isset($trow->statenm)) {
                $stateid = mysqli_real_escape_string($con, $trow->statenm);
                $gtsnm = mysqli_query($con, "SELECT id,sname FROM `prj_state` WHERE `id`='$stateid'");

                if ($fthsnm = mysqli_fetch_object($gtsnm)) {
                  echo "<option value='".$fthsnm->id."' selected>".$fthsnm->sname."</option>";
                }
              }
            $stateqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1' ORDER BY `sname` ASC");
            while ($fthstate = mysqli_fetch_object($stateqr)) {
              echo "<option value='".$fthstate->id."'>".$fthstate->sname."</option>";
            }
          ?>
        </select>
      </div>
      <div class="col-md-12" id="errorstatenm" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="statenmmsg"></span>
      </div>
    </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="gstin">GSTIN No<span style="color:red">*</span></label>
        <input type="text" name="gstin" id="gstin" class="form-control" placeholder="GSTIN" value="<?php if (isset($_GET['prid'])) { echo $trow->gstin; } ?>" readonly>
      </div>
      <div class="col-md-12" id="errorgstin" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="gstinmsg"></span>
      </div>
    </div>
   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
    <div class="form-group">
        <label for="fromdt">From Date <span style="color:red">*</span></label>
        <div class='input-group date' id='datetimepicker1'>
            <input type="text" name="fromdt" id="fromdt" class="form-control" 
                   placeholder="yyyy-mm-dd" 
                   value="<?php if (isset($_GET['prid'])) { echo $trow->fromdt; } ?>" 
                   autocomplete="off">
            <span class="input-group-addon">
                <span class="glyphicon glyphicon-calendar"></span>
            </span>
        </div>
        <div class="col-md-12" id="errorfromdt" style="display:none;" align="center">
            <span style="color:red;font-size: 12px;" id="fromdtmsg"></span>
        </div>
    </div>
</div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="todt">To Date <span style="color:red">*</span></label>
        <div class='input-group date' id='datetimepicker2'>
          <input type="text" name="todt" id="todt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['prid'])) { echo $trow->todt; } ?>" autocomplete="off">
          <span class="input-group-addon">
            <span class="glyphicon glyphicon-calendar"></span>
          </span>
        </div>
        <div class="col-md-12" id="errortodt" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="todtmsg"></span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="amnt">Amount <span style="color:red">*</span></label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="amnt" id="amnt" value="<?php if(isset($_GET['prid'])) { echo $trow->amnt; } ?>" placeholder="9999.99" autocomplete="off" onkeypress="return isNumber(event)">
        </div>
        <div class="col-md-12" id="erroramnt" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="amntmsg"></span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
            <label for="attachment">Attachment <span style="color:blue;">(multiple attachment) </span> <span class="field_mandatory">*</span></label>

            <?php
            if (isset($_GET['prid'])) { ?>
              <input type="hidden" name="attchfile[]" value="<?= htmlspecialchars($trow->attachments) ?>">
            <input type="file" class="form-control" name="attach[]" id="attach" multiple>
            <?php
                $attachments = explode(',', $trow->attachments);
                foreach ($attachments as $attachment) {
                    $attachment = trim($attachment);
                    if (!empty($attachment)) {
                        echo '<div style="margin-bottom: 10px;">';
                        echo '<a href="uploads/' . $attachment . '" target="_blank">' . $attachment . '</a>';
                        echo ' <button type="button" class="btn btn-danger btn-sm remove-attachment" data-file="' . $attachment . '">X</button>';
                        echo '</div>';
                    }
                }
            ?>
            
            <?php } else { ?>
            <input type="file" class="form-control" name="attach[]" id="attach" accept=".jpg,.jpeg,.png,.doc,.pdf,.xlsx,.xls,.csv" multiple>
            <?php } ?>

            <div class="col-md-12" id="errorattach" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="attachmsg"></strong>
            </div>
        </div>
    </div>
    <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="reqmsg" style="color: #d78b01;">Message <span style="color:red">*</span></label>
        <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"><?php if (isset($_GET['prid'])) { echo $trow->reqmsg; } ?></textarea>
      </div>
      <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
          <span style="color:red;font-size: 12px;" id="reqmsgmsg"></span>
      </div>
    </div>
  </div>
    
<?php } ?>
<!-- Form Validation -->
<script type="text/javascript">
  $(document).ready(function(){
    $("#paysbmt").click(function() {
        var orgnstn = $("#orgnstn").val();
        var prjid = $("#prjid").val();
        var subprj_id = $("#subprj_id").val();
        var statenm = $("#statenm").val();
        var gstin = $("#gstin").val();
        var amnt = $("#amnt").val();
        var fromdt = $("#fromdt").val();
        var todt = $("#todt").val();
        var reqmsg = $("#reqmsg").val();
        var attachment = $("#attach").val();
        var existingAttachments = $("input[name='attchfile[]']").length;
      // Checking for Blank Fields.
      if(orgnstn =='') {
          $("#orgnstnmsg").html("! Select Organisation");
          $("#errororgnstn").show().delay(1000).fadeOut();
          $('#orgnstn').css("border","1px solid #ec1313");
          $('#orgnstn').focus();
          return false;
        }else if (prjid =='') {
          $('#prjid').css("border","2px solid #ec1313");
          $("#tnsmsgp").html("! Pick A Project Name");
          $("#errortnsp").show().delay(1000).fadeOut();
          $('#prjid').focus();
          return false;
        }else if (subprj_id =='') {
          $('#subprj_id').css("border","2px solid #ec1313");
          $("#tnsmsgsp").html("! Pick A Sub Project Name");
          $("#errortnssp").show().delay(1000).fadeOut();
          $('#subprj_id').focus();
          return false;
        }else if(statenm =='') {
          $("#statenmmsg").html("! Select State");
          $("#errorstatenm").show().delay(1000).fadeOut();
          $('#statenm').css("border","1px solid #ec1313");
          $('#statenm').focus();
          return false;
        }else if(gstin =='') {
          $("#gstinmsg").html("! GST Can't Be Blank");
          $("#errorgstin").show().delay(1000).fadeOut();
          $('#gstin').css("border","1px solid #ec1313");
          $('#gstin').focus();
          return false;
        }else if(fromdt =='') {
          $("#fromdtmsg").html("! Pick The From Date");
          $("#errorfromdt").show().delay(1000).fadeOut();
          $('#fromdt').css("border","1px solid #ec1313");
          $('#fromdt').focus();
          return false;
        }else if(todt =='') {
          $("#todtmsg").html("! Pick The To Date");
          $("#errortodt").show().delay(1000).fadeOut();
          $('#todt').css("border","1px solid #ec1313");
          $('#todt').focus();
          return false;
        }else if(Date.parse(fromdt) > Date.parse(todt)){
            $("#todtmsg").html("! To Date Should be greater than Form Date");
            $("#errortodt").show().delay(1000).fadeOut();
            $('#todt').css("border","1px solid #ec1313");
            $('#todt').focus();
            return false;
        }else if(amnt =='') {
          $("#amntmsg").html("! Provide The Final Request Amount");
          $("#erroramnt").show().delay(1000).fadeOut();
          $('#amnt').css("border","1px solid #ec1313");
          $('#amnt').focus();
          return false;
        }else if (attachment =='' && existingAttachments == 0) {
          $('#attach').css("border","2px solid #ec1313");
          $("#attachmsg").html("! Kindly choose any attachment");
          $("#errorattach").show().delay(1000).fadeOut();
          $('#attach').focus();
          return false;
        }else if(reqmsg =='') {
          $("#reqmsgmsg").html("! Please enter Reqquest Message");
          $("#errorreqmsg").show().delay(1000).fadeOut();
          $('#reqmsg').css("border","1px solid #ec1313");
          $('#reqmsg').focus();
          return false;
        }else{
        return true;
      }
    });
  });
</script>
<!-- End of Form Validation -->


<script type="text/javascript">
$("#orgnstn").change(function() {
    var organisation = $(this).val();
    if (organisation != "") {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/gstPayment/gst_function.php",
            data: {
                organisation: organisation
            },
            type: 'POST',
            success: function(response) {
                var resp = JSON.parse(response);
                $("#prjid").html(resp.tprj);
            }
        });
    }
});
$("#prjid").change(function() {
    var prjctid = $(this).val();
    if (prjctid != "") {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/gstPayment/gst_function.php",
            data: {
                prjid: prjctid
            },
            type: 'POST',
            success: function(response) {
                var resp = JSON.parse(response);
                $("#subprj_id").html(resp.subprjs);
            }
        });
    } 
});
function getGST() {
  var orgnstn = $("#orgnstn").val();
  var statenm = $("#statenm").val();
  if (orgnstn != "" && statenm != "") {
      $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/gstPayment/gst_function.php",
          data: {
              orgid: orgnstn,
              stateid: statenm
          },
          type: 'POST',
          success: function(response) {
              var resp = $.trim(response);
              $("#gstin").val(resp);
          }
      });
  } else {
      $("#gstin").val("");
  }
}
$(function() {
    $('#datetimepicker1, #datetimepicker2').datetimepicker({
        format: 'YYYY-MM-DD',
    });
});

function blockManualInput(id) {
      document.getElementById(id).addEventListener('keypress', function(event) {
          event.preventDefault(); // Blocks keyboard input
      });

      document.getElementById(id).addEventListener('keydown', function(event) {
          event.preventDefault(); // Blocks arrow keys and other keyboard interactions
      });

      document.getElementById(id).addEventListener('paste', function(event) {
          event.preventDefault(); // Blocks pasting text
      });
  }

  // Apply to both From Date and To Date
  blockManualInput('fromdt');
  blockManualInput('todt');
</script>
<script>
$(document).ready(function() {
    $(".remove-attachment").click(function() {
        var fileToRemove = $(this).data("file");
        var parentDiv = $(this).closest(".attachment-item");

        if (confirm("Are you sure you want to remove this file?")) {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/gstPayment/gst_function.php",
                type: "POST",
                data: { file: fileToRemove, payreq_id: <?= json_encode($_GET['prid']) ?>, action: "delete_attachment" },
                success: function(response) {
                    if (response.trim() === "success") {
                        parentDiv.remove();
                        location.reload();
                    } else {
                        alert("Error removing file. Please try again.");
                    }
                }
            });
        }
    });
});
</script>