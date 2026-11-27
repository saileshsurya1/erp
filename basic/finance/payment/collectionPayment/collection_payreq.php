<?php
require_once('../../../auth.php');
require_once('../../../config.php');
if (isset($_GET['prid'])) // Fetch query 
{
  $prid     = $_GET['prid'];
  $fthcoll  = mysqli_query($con, "SELECT * FROM `fin_payment_request_collection` WHERE `payreq_id`='$prid'");
  $collec   = mysqli_fetch_object($fthcoll);
  $fetchqry = mysqli_query($con, "SELECT organisation_id,project_id,sub_prj FROM `fin_all_pay_request` WHERE `pay_request_id`='$prid'");
  $orgrow   = mysqli_fetch_object($fetchqry);
}
?>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<div class="row mt-2">
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Collection Payment Details</h4>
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
              echo "<option value='" . $fthorgnm->id . "' selected>" . $fthorgnm->organisation . "</option>";
            }
          } else {
            $orgid = '';
          }
          $orgqr = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`!='$orgid' ORDER BY `organisation` ASC");
          while ($fthorg = mysqli_fetch_object($orgqr)) {
            echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
          }
          ?>
        </select>
        <div class="col-md-12" id="errororgnstn" style="display:none;">
          <small id="orgnstnmsg" style="color:red;font-size: 10px;"></small>
        </div>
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

            echo "<option value='" . $orgrow->project_id . "'>" . $fthpnm->pname . "</option>";
          } else {
            echo "<option value=''>Select Organisation First</option>";
          }
          ?>
        </select>
        <div class="col-md-12" id="errortnsp" style="display:none;">
          <small id="tnsmsgp" style="color:red;font-size: 10px;"></small>
        </div>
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
            echo "<option value='" . $orgrow->sub_prj . "'>" . $sprjnm->spname . "</option>";
          } else {
            echo "<option value=''>Select Project First</option>";
          }
          ?>
        </select>
        <div class="col-md-12" id="errortnssp" style="display:none;">
          <small id="tnsmsgsp" style="color:red;font-size: 10px;"></small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="dbtr_typ">Debtor Type <span style="color:red">*</span></label>
        <select class="form-control select2" name="dbtr_typ" id="dbtr_typ">
          <option value="">--- Select Debtor Type ---</option>
          <?php
          if (isset($_GET['prid'])) {
            $dtrid = $collec->dbtr_typ;
            $gtdtrnm = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='$dtrid'");
            $fthdtr = mysqli_fetch_object($gtdtrnm);
            echo "<option value='" . $fthdtr->id . "' selected>" . $fthdtr->subtypenm . "</option>";
          } else {
            $dtrid = '';
          }

          $dbtrqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' AND `grptypnm`='5' AND `status`='1' AND `id` !='$dtrid'");
          while ($fthdbtr = mysqli_fetch_object($dbtrqr)) {
            echo "<option value='" . $fthdbtr->id . "'>" . $fthdbtr->subtypenm . "</option>";
          }
          ?>
        </select>
        <div class="col-md-12" id="errordbtr_typ" style="display:none;">
          <small id="dbtr_typmsg" style="color:red;font-size: 10px;"></small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="client_nm">Client Name <span style="color:red">*</span></label>
        <select class="form-control client_nm select2" name="client_nm" id="client_nm">
          <option value="">--- Select Client Name ---</option>
          <?php
          if (isset($_GET['prid'])) {
            $clientid = $collec->client_nm;
            $clientqr = mysqli_query($con, "SELECT `id`,`companynm`,`pan`,`dprtmnt`,`bilphone` FROM `fin_customers` WHERE `status`='1' AND `id`='$clientid' ORDER BY `companynm` ASC");

            $clientnm = mysqli_fetch_object($clientqr);
            //echo "<option value='".$clientnm->id."' selected>".$clientnm->companynm."</option>";
            echo "<option value='" . $clientnm->id . "' selected>" . $clientnm->companynm .
              " (" . htmlspecialchars($clientnm->pan) . ", " . htmlspecialchars($clientnm->bilphone) . ", " .
              htmlspecialchars($clientnm->dprtmnt) . ")</option>";
          }
          ?>
        </select>
        <div class="col-md-12" id="errorclient_nm" style="display:none;">
          <small id="client_nmmsg" style="color:red;font-size: 10px;"></small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="crdlmt">Credit Limit</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="crdlmt" id="crdlmt" value="<?php if (isset($_GET['prid'])) {
                                                                                      echo $collec->crdlmt;
                                                                                    } ?>" placeholder="9999.99" readonly>
        </div>
        <div class="col-md-12" id="errorcrdlmt" style="display:none;">
          <small id="crdlmtmsg" style="color:red;font-size: 10px;"></small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="crdtbal">Debit/Credit Balanace</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="crdtbal" id="crdtbal" value="<?php if (isset($_GET['prid'])) {
                                                                                        echo $collec->crdtbal;
                                                                                      } ?>" placeholder="9999.99" readonly>
        </div>
        <div class="col-md-12" id="errorcrdtbal" style="display:none;">
          <small id="crdtbalmsg" style="color:red;font-size: 10px;"></small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="inprsamt">Inprocess Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="inprsamt" id="inprsamt" value="<?php if (isset($_GET['prid'])) {
                                                                                          echo $collec->inprsamt;
                                                                                        } ?>" placeholder="9999.99" readonly>
        </div>
        <div class="col-md-12" id="errorcrdtbal" style="display:none;">
          <small id="crdtbalmsg" style="color:red;font-size: 10px;"></small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="blnce">Balance</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="blnce" id="blnce" value="<?php if (isset($_GET['prid'])) {
                                                                                    echo $collec->blnce;
                                                                                  } ?>" placeholder="9999.99" readonly>
        </div>
        <div class="col-md-12" id="errorblnce" style="display:none;">
          <small id="blncemsg" style="color:red;font-size: 10px;"></small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group mt-2">
        <p style="color:#d9534f; font-weight:600;">
          ** Note : Balance =
          (( Credit Limit + Debit/Credit Balance) - ( Inprocess Amount ))
        </p>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="amnt">Request Amount <span style="color:red">*</span></label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="req_amnt" id="req_amnt" value="<?php if (isset($_GET['prid'])) { echo $collec->rqst_amnt; } ?>" placeholder="9999.99" autocomplete="off" onkeypress="return isNumber(event)">
        </div>
        <div class="col-md-12" id="erroramnt" style="display:none;">
          <small id="amntmsg" style="color:red;font-size: 10px;"></small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="attachment">Attachment <span style="color:blue;">(multiple attachment) </span><span style="color:red">*</span></label>

        <?php
        if (isset($_GET['prid'])) { ?>
          <input type="hidden" name="attchfile[]" value="<?= htmlspecialchars($collec->attachments) ?>">
          <input type="file" class="form-control" name="attach[]" id="attach" multiple>
          <?php
          $attachments = explode(',', $collec->attachments);
          foreach ($attachments as $attachment) {
            $attachment = trim($attachment);
            if (!empty($attachment)) {
              echo '<div style="margin-bottom: 5px;">';
              echo '<a href="uploads/collectionpayment/' . $attachment . '" target="_blank">' . $attachment . '</a>';
              echo ' <button type="button" class="btn btn-danger btn-sm remove-attachment" data-file="' . $attachment . '">X</button>';
              echo '</div>';
            }
          }
          ?>

        <?php } else { ?>
          <input type="file" class="form-control" name="attach[]" id="attach" accept=".jpg,.jpeg,.png,.doc,.pdf,.xlsx,.xls,.csv" multiple>
        <?php } ?>

        <div class="col-md-12" id="errorattach" style="display:none;">
          <small id="attachmsg" style="color:red;font-size: 10px;"></small>
        </div>
      </div>
    </div>
  </div>
  <div id="getdetails" class="getdetails"></div>
  <div class="clearfix"></div>
  <div class="form-row">
    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="reqmsg">Message <span style="color:red">*</span></label>
        <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"><?php if (isset($_GET['prid'])) {
                                                                                                                                                echo $collec->reqmsg;
                                                                                                                                              } ?></textarea>
        <div class="col-md-12" id="errorreqmsg" style="display:none;">
          <small id="reqmsgmsg" style="color:red;font-size: 10px;"></small>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 erp-loader"></div>
</div>

<div class="modal fade" id="myModal" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Manufacture Debtors Ledger Statement</h4>
      </div>
      <div class="modal-body" style="padding-top:0px;"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- Form Validation -->
<script type="text/javascript">
  $(document).ready(function() {
    const id = "<?php echo isset($_GET['prid']) ? $_GET['prid'] : ''; ?>";

    function loadBeneficiaryDetails(client_nm, dbtr_typ) {

      if (client_nm == '' || dbtr_typ == '') {
        $(".getdetails").html('');
        return;
      }

      $(".erp-loader").html(`
        <div id="preloader-background">
            <div id="circle-loader"
                 style="position: fixed; left:0; right:0; margin:0 auto;">
            </div>

            <svg id="centre-logo"
                 width="0.833in"
                 height="0.931in">

                <image
                    x="0px"
                    y="0px"
                    width="70px"
                    height="70px"
                    xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />

            </svg>
        </div>
      `);

      $.ajax({

        url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collection_function.php",

        type: "POST",

        dataType: "json",

        data: {
          action: "get_beneficiary_details",
          id: client_nm,
          subtype: dbtr_typ
        },

        success: function(response) {

          if (!response) {
            $(".getdetails").html(
              '<div class="text-danger">Invalid response from server</div>'
            );
            return;
          }

          if (response.status == "session_expired") {
            window.location.href =
              "<?php echo SITE_URL; ?>/index.php?msg=3";
            return;
          }

          if (response.status == "success") {

            $(".getdetails")
              .html(response.html)
              .fadeIn('fast');

          } else {

            $(".getdetails").html(
              '<div class="text-danger">' +
              (response.message || "Something went wrong") +
              '</div>'
            );
          }

        },

        error: function(xhr) {

          console.log(xhr.responseText);

          $(".getdetails").html(
            '<div class="text-danger">Error fetching beneficiary details</div>'
          );
        },

        complete: function() {

          $(".erp-loader").html('');

        }

      });

    }

    if (id) {

      let client_nm = $("#client_nm").val();

      let dbtr_typ = $("#dbtr_typ").val();

      loadBeneficiaryDetails(client_nm, dbtr_typ);

    }

    $('.select2').select2();
    // ================= COMMON FIELD VALIDATION =================
    function validateField(selector, errorBox, errorMsg, message, showTimeout = false) {

      let value = $(selector).val();

      if (value == '' || value == null) {

        $(errorMsg).html(message);
        $(errorBox).show();
        $(selector).next(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313");
        $(selector).css("border", "1px solid #ec1313");

        // Only on submit click
        if (showTimeout) {

          setTimeout(() => {
            $(errorBox).hide();
            $(selector).next(".select2-container").find(".select2-selection").css("border", "");
            $(selector).css("border", "");
          }, 6000);
        } else {
          $('#paysbmt').hide();
        }

        return false;

      } else {
        $(errorBox).hide();
        $('#paysbmt').show();
        $(selector).next(".select2-container").find(".select2-selection").css("border", "");
        $(selector).css("border", "");
        return true;
      }
    }

    // ================= ATTACHMENT VALIDATION =================
    function validateAttachment(showTimeout = false) {
      let attachment = $("#attach").val();
      let existingAttachments = $("input[name='attchfile[]']").filter(function() {
        return $(this).val().trim() !== '';
      }).length;

      if (attachment == '' && existingAttachments == 0) {
        $("#attachmsg").html("! Kindly choose any attachment");
        $("#errorattach").show();
        $("#attach").css("border", "1px solid #ec1313");

        // Only on submit click
        if (showTimeout) {
          setTimeout(() => {
            $("#errorattach").hide();
            $("#attach").css("border", "");
          }, 6000);
        }

        return false;

      } else {
        $("#errorattach").hide();
        $("#attach").css("border", "");
        return true;
      }
    }

    // ================= VALIDATIONS =================

    $("#orgnstn").on("change", function() {

      validateField("#orgnstn", "#errororgnstn", "#orgnstnmsg", "! Select Organisation");

    });

    $("#prjid").on("change", function() {

      validateField("#prjid", "#errortnsp", "#tnsmsgp", "! Pick A Project Name");

    });

    $("#subprj_id").on("change", function() {

      validateField("#subprj_id", "#errortnssp", "#tnsmsgsp", "! Pick A Sub Project Name");

    });

    $("#dbtr_typ").on("change", function() {

      validateField("#dbtr_typ", "#errordbtr_typ", "#dbtr_typmsg", "! Select Debtor Type");

    });

    $("#client_nm").on("change", function() {

      validateField("#client_nm", "#errorclient_nm", "#client_nmmsg", "! Select Client Name");

    });

    $("#reqmsg").on("blur", function() {

      validateField("#reqmsg", "#errorreqmsg", "#reqmsgmsg", "! Provide Request Message");

    });

    $("#attach").on("change", function() {

      validateAttachment();

    });

    // ================= FINAL SUBMIT VALIDATION =================

    $("#paysbmt").click(function() {

      let valid = true;

      valid &= validateField("#orgnstn", "#errororgnstn", "#orgnstnmsg", "! Select Organisation", true);

      valid &= validateField("#prjid", "#errortnsp", "#tnsmsgp", "! Pick A Project Name", true);

      valid &= validateField("#subprj_id", "#errortnssp", "#tnsmsgsp", "! Pick A Sub Project Name", true);

      valid &= validateField("#dbtr_typ", "#errordbtr_typ", "#dbtr_typmsg", "! Select Debtor Type", true);

      valid &= validateField("#client_nm", "#errorclient_nm", "#client_nmmsg", "! Select Client Name", true);

      valid &= validateField("#req_amnt", "#erroramnt", "#amntmsg", "! Provide Request Amount", true);

      valid &= validateField("#reqmsg", "#errorreqmsg", "#reqmsgmsg", "! Provide Request Message", true);

      valid &= validateAttachment(true);

      if (!valid) {
        return false;
      }

      return true;
    });

    // ================= CURRENT DATE =================
    var today = new Date();
    var tdts = String(today.getDate()).padStart(2, '0') + '-' +
      String(today.getMonth() + 1).padStart(2, '0') + '-' +
      today.getFullYear();

    $("#orgnstn").change(function() {
      var organisation = $(this).val();
      // Reset project dropdown
      $('#prjid')
        .empty()
        .append('<option value="">Loading Projects...</option>')
        .prop('disabled', true);

      // No organisation selected
      if (organisation == "") {
        $('#prjid')
          .empty()
          .append('<option value="">Select Organisation First</option>')
          .prop('disabled', true);
        return;
      }

      $.ajax({

        url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collection_function.php",
        data: {
          organisation: organisation
        },
        type: 'POST',
        beforeSend: function() {

          $(".erp-loader").html(`
                <div id="preloader-background">

                    <div id="circle-loader"
                         style="position: fixed; left:0; right:0; margin:0 auto;">
                    </div>

                    <svg id="centre-logo"
                         width="0.833in"
                         height="0.931in">

                        <image
                            x="0px"
                            y="0px"
                            width="70px"
                            height="70px"
                            xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />

                    </svg>

                </div>
            `);
        },
        success: function(response) {

          if ((typeof response === 'object' && response.status == 'session_expired') || (typeof response === 'string' &&
              response.indexOf('"status":"session_expired"') !== -1)) {
            window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
            return;
          }

          var resp = JSON.parse(response);

          $("#prjid")
            .html(resp.tprj)
            .prop('disabled', false);
        },

        error: function(xhr) {

          console.log("Error:", xhr.responseText);

          $("#prjid")
            .html('<option value="">Error fetching projects</option>')
            .prop('disabled', false);
        },

        complete: function() {

          $(".erp-loader").html('');
        }
      });
    });

    $("#prjid").change(function() {

      var prjctid = $(this).val();

      // Reset sub project dropdown
      $('#subprj_id')
        .empty()
        .append('<option value="">Loading Sub Projects...</option>')
        .prop('disabled', true);

      // No project selected
      if (prjctid == "") {

        $('#subprj_id')
          .empty()
          .append('<option value="">Select Project First</option>')
          .prop('disabled', true);

        return;
      }

      $.ajax({

        url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collection_function.php",

        data: {
          prjid: prjctid
        },

        type: 'POST',

        beforeSend: function() {

          $(".erp-loader").html(`
                <div id="preloader-background">

                    <div id="circle-loader"
                         style="position: fixed; left:0; right:0; margin:0 auto;">
                    </div>

                    <svg id="centre-logo"
                         width="0.833in"
                         height="0.931in">

                        <image
                            x="0px"
                            y="0px"
                            width="70px"
                            height="70px"
                            xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />

                    </svg>

                </div>
            `);
        },

        success: function(response) {
          if (
            (typeof response === 'object' && response.status == 'session_expired') ||

            (typeof response === 'string' &&
              response.indexOf('"status":"session_expired"') !== -1)
          ) {

            window.location.href =
              '<?php echo SITE_URL; ?>/index.php?msg=3';

            return;
          }

          var resp = JSON.parse(response);

          $("#subprj_id")
            .html(resp.subprjs)
            .prop('disabled', false);
        },

        error: function(xhr) {

          console.log("Error:", xhr.responseText);

          $("#subprj_id")
            .html('<option value="">Error fetching sub projects</option>')
            .prop('disabled', false);
        },

        complete: function() {

          $(".erp-loader").html('');
        }
      });
    });

    $("#dbtr_typ").change(function() {

      var dbtrid = $(this).val();

      // Reset client dropdown
      $("#client_nm")
        .html("<option value=''>Loading Clients...</option>")
        .prop("disabled", true);

      $("#crdlmt, #crdtbal, #inprsamt, #blnce").val('');

      // No debtor selected
      if (dbtrid == "") {

        $("#client_nm")
          .html("<option value=''>Select Valid Debtor</option>")
          .prop("disabled", true);

        $("#showTbl").hide();
        $("#shwRAmt").hide();

        return;
      }

      $.ajax({

        url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collectionpayreq_function.php",

        data: {
          dbtr_typ: dbtrid,
          action: "fetch_clients"
        },

        type: "POST",

        beforeSend: function() {

          $(".erp-loader").html(`
                <div id="preloader-background">

                    <div id="circle-loader"
                         style="position: fixed; left:0; right:0; margin:0 auto;">
                    </div>

                    <svg id="centre-logo"
                         width="0.833in"
                         height="0.931in">

                        <image
                            x="0px"
                            y="0px"
                            width="70px"
                            height="70px"
                            xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />

                    </svg>

                </div>
            `);
        },

        success: function(response) {

          if (
            (typeof response === "object" && response.status == "session_expired") ||
            (typeof response === "string" &&
              response.indexOf('"status":"session_expired"') !== -1)
          ) {

            window.location.href =
              "<?php echo SITE_URL; ?>/index.php?msg=3";

            return;
          }

          var resp = $.trim(response);

          $("#client_nm")
            .html(resp)
            .prop("disabled", false);

          $("#shwRAmt").show();
        },

        error: function(xhr) {

          console.log("Error:", xhr.responseText);

          $("#client_nm")
            .html("<option value=''>Error fetching clients</option>")
            .prop("disabled", false);

          $("#showTbl").hide();
          $("#shwRAmt").hide();
        },

        complete: function() {

          $(".erp-loader").html("");
        }
      });
    });

    // ================= ON CLIENT CHANGE - FETCH DETAILS, CREDIT LIMIT, DEBIT/CREDIT BALANCE =================
    $("#client_nm").change(function() {

      let client_nm = $("#client_nm").val();
      let dbtr_typ = $("#dbtr_typ").val();

      // ================= RESET =================
      $(".getdetails").html('');
      $("#crdlmt").val('');

      // ================= VALIDATION =================
      if (client_nm == '' || dbtr_typ == '') {

        $("#crdtbal").val('');
        $("#crdlmt").val('');
        $(".getdetails").html('');

        return;
      }

      // ================= GLOBAL LOADER =================
      $(".erp-loader").html(`
        <div id="preloader-background">
            <div id="circle-loader"
                 style="position: fixed; left:0; right:0; margin:0 auto;">
            </div>
            <svg id="centre-logo"
                 width="0.833in"
                 height="0.931in">
                <image
                    x="0px"
                    y="0px"
                    width="70px"
                    height="70px"
                    xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
            </svg>
        </div>
      `);

      // ================= BENEFICIARY DETAILS =================
      loadBeneficiaryDetails(client_nm, dbtr_typ);

      // ================= CREDIT LIMIT =================
      let creditLimit = $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collection_function.php",
        type: "POST",
        dataType: "json",
        data: {
          dbtr_id: client_nm,
          dbtr_typ: dbtr_typ,
          action: "get_credit_limit"
        },

        beforeSend: function() {
          $("#crdlmt").val('Loading...');
        },

        success: function(response) {
          // Session expired check
          if (response.status == 'session_expired') {
            window.location.href =
              '<?php echo SITE_URL; ?>/index.php?msg=3';
            return;
          }
          $("#crdlmt").val(response.crdlmt || '0');
        },

        error: function(xhr) {
          console.log("Credit Limit Error:", xhr.responseText);
          $("#crdlmt").val('');
        },

        complete: function() {
          $(".erp-loader").html('');
        }
      });

      // ================= DEBIT / CREDIT BALANCE =================
      let debitCreditBalance = null;
      if (dbtr_typ == '11') {
        debitCreditBalance = $.get(
          '<?php echo SITE_URL; ?>/basic/finance/util.php', {
            action: 'custlist4ledger',
            orgns: '1000',
            custid: client_nm,
            fdts: '01-01-2000',
            tdts: tdts
          },
          function(response) {
            let tempDiv = $('<div>').html(response);

            let rawText = tempDiv.find('#mdfr tbody tr:last td:last').text().trim();

            let closingBalance = rawText.replace(/[^0-9.-]+/g, "");

            if (closingBalance === '' || isNaN(closingBalance)) {
              closingBalance = 0;
            }
            $("#crdtbal").val(closingBalance);
          }
        );
      } else if (dbtr_typ == '12') {
        debitCreditBalance = $.get(
          '<?php echo SITE_URL; ?>/basic/finance/util4.php', {
            action: 'epclist4ledger',
            orgns: '1000',
            custid: client_nm,
            fdts: '01-01-2000',
            tdts: tdts
          },

          function(response) {
            let tempDiv = $('<div>').html(response);

            let rawText = tempDiv.find('#mdfr tbody tr:last td:last').text().trim();

            let closingBalance = rawText.replace(/[^0-9.-]+/g, "");

            if (closingBalance === '' || isNaN(closingBalance)) {
              closingBalance = 0;
            }
            $("#crdtbal").val(closingBalance);
          }
        );
      } else {
        $("#crdtbal").val(0);
        debitCreditBalance = $.Deferred().resolve().promise();
      }

      // ================= REQUEST AMOUNT =================
      let rqstAmount = $.ajax({

        url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collection_function.php",
        type: "POST",
        dataType: "json",

        data: {
          dbtr_id: client_nm,
          dbtr_typ: dbtr_typ,
          action: "get_inprocess_amt"
        },

        beforeSend: function() {
          $("#inprsamt").val('Loading...');
        },

        success: function(response) {
          if (response.status == 'session_expired') {
            window.location.href =
              '<?php echo SITE_URL; ?>/index.php?msg=3';
            return;
          }
          $("#inprsamt").val(response.inprsamt || '0');
        },

        error: function(xhr) {
          console.log("Inprocess Amount Error:", xhr.responseText);
          $("#inprsamt").val('0');
        }
      });

      // WAIT FOR ALL AJAX CALLS TO COMPLETE BEFORE CALCULATING BALANCE
      $.when(creditLimit, debitCreditBalance, rqstAmount).always(function() {
        let credit_limit = $("#crdlmt").val();
        let inprocess_amt = $("#inprsamt").val();
        let creditDebitBal = $("#crdtbal").val();

        if (credit_limit === 'Loading...' || inprocess_amt === 'Loading...') {
          console.log("values still loading");
          return;
        }

        credit_limit = credit_limit || 0;
        inprocess_amt = inprocess_amt || 0;
        creditDebitBal = creditDebitBal || 0;

        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collection_function.php",
          type: "POST",
          dataType: "json",
          data: {
            action: "calculate_balance",
            dbtr_id: client_nm,
            dbtr_typ: dbtr_typ,
            credit_limit: credit_limit,
            inprocess_amt: inprocess_amt,
            closing_balance: creditDebitBal

          },

          success: function(response) {
            // Session expired check
            if (response.status == 'session_expired') {
              window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
              return;
            }
            $("#blnce").val(response.balance || '0');
          },

          error: function(xhr) {
            console.log("Balance Error:", xhr.responseText);
            $("#blnce").val('');
          },

          complete: function() {
            $(".erp-loader").html('');
          }

        });

      });

    });

    // ========== Remove old click event first ============
    $("#crdtbal").off('click').on('click', function() {
      let cust_id = $("#client_nm").val();
      let dbtr_typ = $("#dbtr_typ").val();

      let currentBalance = $(this).val();
      if (currentBalance === '' || isNaN(currentBalance)) {
        return;
      }

      let tdtsFormatted = tdts.split('-').reverse().join('-');

      // ================= COMMON VALUES =================
      let ajaxUrl = '';
      let actionName = '';
      let modalTitle = '';

      // ================= TYPE 11 =================
      if (dbtr_typ == '11') {

        ajaxUrl =
          "<?php echo SITE_URL; ?>/basic/finance/util.php";

        actionName = "showledgerstmt";

        modalTitle = "Manufacture Debtor's Finance Report";
      }

      // ================= TYPE 12 =================
      else if (dbtr_typ == '12') {

        ajaxUrl =
          "<?php echo SITE_URL; ?>/basic/finance/util4.php";

        actionName = "showepcledgerstmt";

        modalTitle = "EPC Debtor's Finance Report";
      }

      // ================= OTHER TYPES =================
      else {
        return;
      }

      // ================= AJAX =================
      $.ajax({
        url: ajaxUrl,
        type: "POST",
        data: {
          action: actionName,
          cust_id: cust_id,
          from_date: '2000-01-01',
          to_date: tdtsFormatted,
          orgns: 1000
        },
        beforeSend: function() {
          $(".erp-loader").html(`
        <div id="preloader-background">
            <div id="circle-loader"
                 style="position: fixed; left:0; right:0; margin:0 auto;">
            </div>
            <svg id="centre-logo"
                 width="0.833in"
                 height="0.931in">
                <image
                    x="0px"
                    y="0px"
                    width="70px"
                    height="70px"
                    xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
            </svg>
        </div>
      `);
        },

        success: function(response) {
          if ((typeof response === "object" && response.status == "session_expired") || (typeof response === "string" &&
              response.indexOf('"status":"session_expired"') !== -1)) {
            window.location.href =
              "<?php echo SITE_URL; ?>/index.php?msg=3";
            return;
          }

          $("#myModal .modal-title")
            .html(modalTitle);

          $("#myModal .modal-body")
            .html(response);

          $("#myModal").modal('show');
        },

        error: function(xhr) {

          console.log("Error:", xhr.responseText);
        },

        complete: function() {

          $(".erp-loader").html("");
        }
      });

    });

    $("#req_amnt").on("blur", function() {

      let requestAmount = parseFloat($(this).val()) || 0;

      let balance = parseFloat($("#blnce").val()) || 0;

      if (requestAmount <= 0 || requestAmount > balance) {
        $("#erroramnt").show();

        $(this).css("border", "1px solid #ec1313");

        $("#amntmsg").text("Request amount must be between 0 and available balance : " + balance);

        $(this).val('');

        return false;
      }

      $("#erroramnt").hide();

      $(this).css("border", "1px solid #ccc");

      $("#amntmsg").text('');

      return true;
    });
  });
</script>
<script>
  $(document).ready(function() {
    $(".remove-attachment").click(function() {
      var fileToRemove = $(this).data("file");
      var parentDiv = $(this).closest(".attachment-item");

      if (confirm("Are you sure you want to remove this file?")) {
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collection_function.php",
          type: "POST",
          data: {
            file: fileToRemove,
            payreq_id: <?= json_encode($_GET['prid']) ?>,
            action: "delete_attachment"
          },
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