<?php include("../../../config.php"); ?>
<script>
  $(document).ready(function() {
    $('#sbprjctnm').select2();
    $('#prjctnm').select2();
    $('#dbtr_typ').select2();
    $('#client_nm').select2();
    $('#unit_nmid').select2();
    $('#transaction_for').select2();
    $('#multi_project').select2();
    if ($('#transaction_for').val() != '') {
      $('#transaction_for').trigger('change');
    }
  });
  $("#prjctnm").change(function() {
    var prjid = $(this).val();
    var transact_for = $("#transaction_for").val();
    var client_nm = $("#client_nm").val();

    // reset
    $("#sbprjctnm").html('<option value="">--- Select Sub Project ---</option>');
    $(".subprj_select").html('<option value="">--- Select Sub Project ---</option>');

    if (prjid !== "") {
      let ajaxUrl = "";
      let ajaxData = {};

      if (transact_for === "RESCO") {
        ajaxUrl = "<?php echo SITE_URL; ?>/basic/finance/payment_assign/get_prj_subprj_unt_forpayasgn.php";
        ajaxData = {
          project_id: prjid,
          action: "show_subprjdtls",
          client_id: client_nm
        };
      } else {
        ajaxUrl = "<?php echo SITE_URL; ?>/basic/finance/payment_assign/other_pay_assign/get_data.php";
        ajaxData = {
          prjid: prjid,
          type: "prjnm"
        };
      }

      $.ajax({
        url: ajaxUrl,
        data: ajaxData,
        type: "POST",
        success: function(response) {
          var rslt = $.trim(response);
          // populate single
          $("#sbprjctnm").html(rslt);
          // populate all multiples
          $(".subprj_select").each(function() {
            $(this).html(rslt);
          });
        }
      });
    }
  });


  // $("#dbtr_typ").change(function() {
  //   $("#client_nm").html('<option value="">--- Select Client Name ---</option>');
  //   $("#prjctnm").html('<option value="">--- Select Project ---</option>');
  //   $("#sbprjctnm").html('<option value="">--- Select Sub Project ---</option>');
  //   $("#multi_subprj_section").hide();
  //   $("#multi_subprj_option").hide();
  //   $("#subprj_container").html(`
  //     <div class="row subprj_row mb-2">
  //       <div class="col-md-5">
  //         <select class="form-control subprj_select" name="subprj_ids[]">
  //           <option value="">--- Select Sub Project ---</option>
  //         </select>
  //       </div>
  //       <div class="col-md-5">
  //         <input type="number" class="form-control" name="subprj_amounts[]" placeholder="Amount">
  //       </div>
  //       <div class="col-md-2">
  //         <button type="button" id="addSubPrj" class="btn btn-success">+</button>
  //       </div>
  //     </div>
  //   `);
  //   $("#unit").css("display", "none");
  //   $("#single_subprj_section").show();
  //   $("#transaction_for").val('');
  //   var org_id = $("#org_id").val();
  //   var dbtr_typ_id = $(this).val();
  //   if (dbtr_typ_id == "12") {
  //     $("#trans_for").css("display", "block");
  //   } else {
  //     $("#trans_for").css("display", "none");
  //   }
  //   if (dbtr_typ_id != "") {
  //     $.ajax({
  //       url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/get_client.php",
  //       data: {
  //         dbtr_typ: dbtr_typ_id
  //       },
  //       type: 'POST',
  //       success: function(response) {
  //         var rslt = $.trim(response);
  //         $("#client_nm").html(rslt);
  //       }
  //     });
  //     $.ajax({
  //       url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/get_unit_data.php",
  //       data: {
  //         dbtr_typ: dbtr_typ_id,
  //         type: 'db_type',
  //         org_id: org_id
  //       },
  //       type: 'POST',
  //       success: function(response) {
  //         var rslt = $.trim(response);
  //         $("#prjctnm").html(rslt);
  //       }
  //     });
  //   }
  // });
  $("#dbtr_typ").change(function() {
    $("#client_nm").html('<option value="">--- Select Client Name ---</option>');
    $("#prjctnm").html('<option value="">--- Select Project ---</option>');
    $("#sbprjctnm").html('<option value="">--- Select Sub Project ---</option>');
    $("#transaction_for").val("").trigger("change"); 
    // Always reset Multi Subproject section
    $("#multi_subprj_option").hide();
    $("#multi_subprj_section").hide();
    $("#multi_subprj").val("No");
    $("#subprj_container").html(`
    <div class="row subprj_row mb-2">
      <div class="col-md-5">
        <select class="form-control subprj_select" name="subprj_ids[]">
          <option value="">--- Select Sub Project ---</option>
        </select>
      </div>
      <div class="col-md-5">
        <input type="number" class="form-control" name="subprj_amounts[]" placeholder="Amount">
      </div>
      <div class="col-md-2">
        <button type="button" id="addSubPrj" class="btn btn-success">+</button>
      </div>
    </div>
  `);

    // Always show single subproject section for non-EPC
    $("#single_subprj_section").show();
    $("#unit").hide();

    var org_id = $("#org_id").val();
    var trnsc_type = $("#trnsc_type").val(); //--09-06-2026 - puja
    var dbtr_typ_id = $(this).val();
    //Code Start By Rudra at- 25-09-2026
    var lnkwith = '';
    $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/get_lnkwith.php",
        data: {
            dbtr_typ: dbtr_typ_id
        },
        type: 'POST',
        dataType: 'json',
        async: false,
        success: function(response) {
            lnkwith = response.lnkwith;
        }
    });
    //Code END By Rudra at- 25-09-2026

    if (dbtr_typ_id == "12") {
      $("#trans_for").show();
    } else {
      $("#trans_for").hide();
    }

    if (dbtr_typ_id != "") {
      // Code by Rudra / 02-07-2026 
      if (lnkwith == "tbl_dc_customer"){
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/get_dir_cstmr.php",
          data: {
          dbtr_typ: dbtr_typ_id
          },
          type: 'POST',
          success: function(response) {
          $("#client_nm").html($.trim(response));
          }
        });
      }else{
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/get_client.php",
          data: {
          dbtr_typ: dbtr_typ_id
          },
          type: 'POST',
          success: function(response) {
          $("#client_nm").html($.trim(response));
          }
        });
      }
      //End (Rudra's Code)
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/get_unit_data.php",
        data: {
          dbtr_typ: dbtr_typ_id,
          type: 'db_type',
          org_id: org_id,
          trnsc_type:trnsc_type //--09-06-2026 - puja
        },
        type: 'POST',
        success: function(response) {
          $("#prjctnm").html($.trim(response));
        }
      });
    }
  });

  $("#transaction_for").change(function() {
    $("#prjctnm").html('<option value="">--- Select Project ---</option>');
    $("#sbprjctnm").html('<option value="">--- Select Sub Project ---</option>');
    var org_id = $("#org_id").val();
    var client_nm = $("#client_nm").val();
    var trans_for = $("#transaction_for").val();
    var trnsc_type = $("#trnsc_type").val(); //--09-06-2026 - puja
    if (trans_for == "RESCO") {
      $("#unit").css("display", "block");
    } else {
      $("#unit").css("display", "none");
    }
    
    //=============================rani=========================================
    if (trans_for == "EPC" && trnsc_type.toUpperCase() == "CREDIT") {
      $("#multi_project_option").show();
      $("#multi_project").val("");
      $("#normal_project_section").show();
      $("#multi_subprj_option").hide();
      $("#multi_subprj_section").hide();
      $("#single_subprj_section").show();
    } else {
      $("#multi_project_option").hide();
      $("#multi_project").val("");
      $("#multiple_project_page_container").html("");
      $("#normal_project_section").show();
      $("#multi_subprj_option").hide();
      $("#multi_subprj_section").hide();
      $("#single_subprj_section").show();
    }
    //-======================end================================================

    // if (trans_for == "EPC") {
    //   $("#multi_subprj_option").show(); // Show Yes/No select
    // } else {
    //   $("#multi_subprj_option").hide();
    //   $("#multi_subprj_section").hide();
    //   $("#single_subprj_section").show();
    // }

    if (client_nm != "" && trans_for == "RESCO") {
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/get_prj_subprj_unt_forpayasgn.php",
        data: {
          client_id: client_nm,
          org_nm: org_id,
          action: 'show_prjdtls'
        },
        type: 'POST',
        success: function(response) {
          var rslt = $.trim(response);
          $("#prjctnm").html(rslt);
        }
      });
    } else {
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/get_unit_data.php",
        data: {
          transaction_for: trans_for,
          org_id: org_id,
          trnsc_type:trnsc_type //--09-06-2026 - puja
        },
        type: 'POST',
        success: function(response) {
          var rslt = $.trim(response);
          $("#prjctnm").html(response);
          $("#sbprjctnm").html('<option value="">--- Select Sub Project ---</option>');
        }
      });
    }
  });
  // $("#transaction_for").change(function(){
  //   //$("#client_nm").html('<option value="">--- Select Client Name ---</option>');

  //   var transaction_for = $(this).val();
  //   // if(transaction_for == "RESCO"){
  //   //   $("#unit").css("display","block");
  //   // }else{
  //   //   $("#unit").css("display","none");
  //   // }
  //   var org_id = $("#org_id").val();
  //     $.ajax({
  //       url:"<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/get_unit_data.php",
  //       data:{transaction_for:transaction_for,org_id:org_id},
  //       type:'POST',
  //       success:function(response) {
  //         var rslt = $.trim(response);
  //         $("#prjctnm").html(response);
  //         $("#sbprjctnm").html('<option value="">--- Select Sub Project ---</option>');
  //       }
  //     });

  // });

  ///=======================================rani -================================
  $("#multi_project").change(function() {
    var multiProject = $(this).val();
    var transactionFor = $("#transaction_for").val();
    var trnscTypee = $("#trnsc_type").val();

    if (transactionFor != "EPC" || trnscTypee.toUpperCase() != "CREDIT") {
        return;
    }
    if (multiProject == "Yes") {
        $("#normal_project_section").hide();
        $("#single_subprj_section").hide();
        $("#multi_subprj_option").hide();
        $("#multi_subprj_section").hide();

        //======================= Load separate Multiple Project page
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/multiple_project.php",
            type: "POST",
            data: {
                org_id: $("#org_id").val(),
                client_nm: $("#client_nm").val(),
                transaction_for: transactionFor,
                trnsc_type: $("#trnsc_type").val(),
                dbtr_typ: $("#dbtr_typ").val()
            },
            beforeSend: function() {
                $("#multiple_project_page_container").html(
                    '<div class="text-center">Loading...</div>'
                );
            },
            success: function(response) {
                $("#multiple_project_page_container").html($.trim(response));
            },
            error: function(xhr, status, error) {
              console.log("AJAX Error:", error);
              $("#multiple_project_page_container").html(
                  '<div class="alert alert-danger">' +
                  'Unable to load Multiple Project section.' +
                  '</div>'
              );
            }
        });
    } else {
      $("#multiple_project_page_container").html("");
      $("#normal_project_section").show();
      $("#multi_subprj_option").show();
      $("#single_subprj_section").show();
      $("#multi_subprj_section").hide();
      $("#multi_subprj").val("No");
    }
  });
  //========================rani end=====================================
  $("#sbprjctnm").change(function() {
    var transact_for = $("#transaction_for").val();
    var subprj = $(this).val();
    var prjid = $("#prjctnm").val();
    if (transact_for == "RESCO" && prjid != "" && subprj != "") {
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/get_prj_subprj_unt_forpayasgn.php",
        data: {
          project_id: prjid,
          subprj_id: subprj,
          transact_for: transact_for,
          action: 'show_unitdtls'
        },
        type: 'POST',
        success: function(response) {
          var rslt = $.trim(response);
          $("#unit_nmid").html(rslt);
        }
      });
    }
  });
  // On Multiple Sub Project selection
  $("#multi_subprj").change(function() {
    if ($(this).val() === "Yes") {
      $("#single_subprj_section").hide();
      $("#multi_subprj_section").show();
    } else {
      $("#single_subprj_section").show();
      $("#multi_subprj_section").hide();
    }
  });

  // Add new row
  // Add new subproject row
  // Function to refresh subproject dropdowns and disable already chosen ones
  function refreshSubProjectOptions() {
    // Get all selected subproject IDs
    var selected = [];
    $(".subprj_select").each(function() {
      var val = $(this).val();
      if (val) selected.push(val);
    });

    // Disable selected options in all selects
    $(".subprj_select").each(function() {
      var currentVal = $(this).val();
      $(this).find("option").prop("disabled", false); // reset first
      selected.forEach(sel => {
        if (sel !== currentVal) {
          $(this).find("option[value='" + sel + "']").prop("disabled", true);
        }
      });
    });
  }

  // On change of any subproject, refresh options
  $(document).on("change", ".subprj_select", function() {
    refreshSubProjectOptions();
  });

  // Add new subproject row
  // Add new subproject row (delegated binding so it survives reset)
  $(document).on("click", "#addSubPrj", function() {
    var options = $(".subprj_select:first").html();

    var newRow = `
    <div class="row subprj_row mb-2">
      <div class="col-md-5">
        <select class="form-control subprj_select" name="subprj_ids[]">
          ${options}
        </select>
      </div>
      <div class="col-md-5">
        <input type="number" class="form-control" name="subprj_amounts[]" placeholder="Amount">
      </div>
      <div class="col-md-2">
        <button type="button" class="btn btn-danger removeSubPrj">X</button>
      </div>
    </div>`;

    $("#subprj_container").append(newRow);

    refreshSubProjectOptions();
  });


  // Remove row
  $(document).on("click", ".removeSubPrj", function() {
    $(this).closest(".subprj_row").remove();
    refreshSubProjectOptions(); // reapply restriction
  });
  
</script>
<!-- Start Collection -->
<div class="row" style="margin-top: 20px;">
  <center>
    <h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Collection Payment Details</h4>
  </center>
  <?php
  //----- ADD New Code - 09-06-2026 - By Puja --Start
   $bimpid = $_GET['bimpid'];
   $dtlsqr = mysqli_query($con, "SELECT x.transac_type FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND x.`id`='$bimpid' AND y.`status`='1'");
   $fthimps = mysqli_fetch_object($dtlsqr);
  ?>
  <input type="hidden" class="form-control" name="trnsc_type" id="trnsc_type" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->transac_type; } ?>" readonly>
  <!----- ADD New Code - 09-06-2026 - By Puja --Start ---->
  
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="dbtr_typ">Debtor Type<span style="color:red">*</span></label>
        <select class="form-control select2" name="debtor_typ" id="dbtr_typ">
          <option value="">--- Select Debtor Type ---</option>
          <?php
          $dbtrqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype` WHERE `undergrp`='Type' AND `grptypnm`='5' AND (`lnkwith`= 'fin_customers' OR `lnkwith`= 'tbl_dc_customer') AND `status`='1'");
          while ($fthdbtr = mysqli_fetch_object($dbtrqr)) {
            echo "<option value='" . $fthdbtr->id . "'>" . $fthdbtr->subtypenm . "</option>";
          }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="client_nm">Client Name<span style="color:red">*</span></label>
        <select class="form-control client_nm" name="clientnm" id="client_nm">
          <option value="">--- Select Client Name ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" id="trans_for" style="display:none">
      <div class="form-group">
        <label for="transaction_for">Transaction For<span style="color:red">*</span></label>
        <select class="form-control" name="transaction_for" id="transaction_for">
          <option value="">--- Select ---</option>
          <option value="EPC">EPC</option>
          <option value="RESCO">RESCO</option>
        </select>
      </div>
    </div>
    <!------------------rani 25-08-26---------------------------------------->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" id="multi_project_option" style="display:none;">
        <div class="form-group">
            <label for="multi_project">Multiple Project<span style="color:red"> *</span>
            </label>
            <select class="form-control" name="multi_project" id="multi_project">
              <option value="">--- Select ---</option>
                <option value="No">No</option>
                <option value="Yes">Yes</option>
            </select>
        </div>
    </div>

    <!-- Separate Multiple Project Page will load here -->
    <div class="col-lg-12" id="multiple_project_page_container"></div>
    <!---------------------------rani end-------------------------------------->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" id="normal_project_section">
      <div class="form-group">
        <label for="prjctnm">Project Name<span style="color:red">*</span></label>
        <select class="form-control" name="prj_name" id="prjctnm">
          <option value="">--- Select Project ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" id="multi_subprj_option" style="display:none;">
      <div class="form-group">
        <label for="multi_subprj">Multiple Sub Project<span style="color:red">*</span></label>
        <select class="form-control" name="multi_subprj" id="multi_subprj">
          <option value="No">No</option>
          <option value="Yes">Yes</option>
        </select>
      </div>
    </div>

    <!-- Existing single sub project -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" id="single_subprj_section">
      <div class="form-group">
        <label for="sbprjctnm">Sub Project Name<span style="color:red">*</span></label>
        <select class="form-control" name="sbprjctnm" id="sbprjctnm">
          <option value="">--- Select Sub Project ---</option>
        </select>
      </div>
    </div>

    <!-- Multi Subproject Section -->
    <div class="col-lg-12" id="multi_subprj_section" style="display:none;">
      <label>Sub Project(s) & Amount</label>
      <div id="subprj_container">
        <!-- Default one row -->
        <div class="row subprj_row mb-2">
          <div class="col-md-5">
            <select class="form-control subprj_select" name="subprj_ids[]">
              <option value="">--- Select Sub Project ---</option>
            </select>
          </div>
          <div class="col-md-5">
            <input type="number" class="form-control" name="subprj_amounts[]" placeholder="Amount">
          </div>
          <div class="col-md-2">
            <button type="button" id="addSubPrj" class="btn btn-success">+</button>
          </div>
        </div>
        <div class="row mb-2">
          <div class="col-md-5">
            <label><strong>Total Amount</strong></label>
          </div>
          <div class="col-md-5">
            <input type="number" class="form-control" id="total_subprj_amount" readonly>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" id="unit" style="display:none">
      <div class="form-group">
        <label for="unit_nmid">UNIT Name<span style="color:red">*</span></label>
        <select class="form-control select2" name="unit_nmid" id="unit_nmid">

        </select>
      </div>
    </div>
    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="remark">Remark<span style="color:red">*</span></label>
        <textarea class="form-control" name="remark" id="remark"></textarea>
        <input type="hidden" name="org_id" id="org_id" value="<?php echo $_GET['org_id'] ?>">
      </div>
    </div>
  </div>
</div>

<!-- End of Collection -->