<?php
require_once('../config.php');
require_once('../auth.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title><?php if (isset($_GET['id'])) {
               echo "Update-Module-Approval-Matrix";
            } else {
               echo "Module-Approval-Matrix";
            } ?> : Suryam Group</title>
   <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
   <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
   <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
   <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
   <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
   <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
   <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
   <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
   <!-- DATETIMEPICKER CDNs -->
   <!-- SELECT 2 link -->
   <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
   <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
   <link rel="shortcut icon" href="../images/favicon.png" />
   <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
   <style>
      .select2-hidden-accessible {
         border: 0 !important;
         clip: rect(0 0 0 0) !important;
         clip-path: inset(50%) !important;
         height: 1px !important;
         overflow: hidden !important;
         padding: 0 !important;
         position: absolute !important;
         width: 1px !important;
         white-space: nowrap !important;
      }
      .select2-container {
         width: 100% !important;
         max-width: 100% !important;
         box-sizing: border-box;
      }
      .select2-container--default .select2-selection--single {
         height: 34px !important;
         border: 1px solid #ccc !important;
         border-radius: 4px !important;
      }
      .select2-container--default .select2-selection--single .select2-selection__rendered {
         line-height: 32px !important;
      }
      .select2-container--default .select2-selection--single .select2-selection__arrow {
         height: 32px !important;
      }
      .select2-container--default .select2-selection--multiple {
         min-height: 34px !important;
         border: 1px solid #ccc !important;
         border-radius: 4px !important;
         padding: 2px 4px !important;
         box-sizing: border-box;
      }
      .select2-container--default .select2-selection--multiple .select2-selection__rendered {
         display: block;
         padding: 0;
         margin: 0;
      }
      .select2-container--default .select2-selection--multiple .select2-selection__choice {
         max-width: 100%;
         overflow: hidden;
         text-overflow: ellipsis;
         white-space: nowrap;
         margin-top: 3px !important;
         margin-bottom: 2px !important;
      }
      .select2-container--default .select2-search--inline .select2-search__field {
         border: none !important;
         box-shadow: none !important;
         outline: none !important;
         height: 24px !important;
         min-height: 24px !important;
         margin-top: 3px !important;
         padding: 0 4px !important;
         width: auto !important;
         min-width: 60px;
         max-width: 100%;
         background: transparent !important;
         resize: none !important;
      }
      #approval_stages .form-row,
      #cash_approval_stages .form-row {
         display: flex;
         flex-wrap: wrap;
         align-items: flex-start;
      }
   </style>
   <script type="text/javascript">
      function initSelect2Field(selector) {
         $(selector).each(function() {
            var $el = $(this);
            if (!$el.length) return;
            if ($el.hasClass('select2-hidden-accessible')) {
               $el.next('.select2-container').css('width', '100%');
            } else {
               $el.select2({ width: '100%' });
            }
         });
      }
      $(document).ready(function() {
         startclock();
         initSelect2Field('.select2');
         initSelect2Field('#cashapprvempnm1');
         // Using Module name get <<  sub-menu_name  >>
         $("#module").on('change', function() {
            var module = $(this).val();
            $.ajax({
               url: "apprsub_module_data.php",
               data: {
                  module: module,
                  parameter: "module"
               },
               type: 'POST',
               success: function(data) {
                  if (data == 1) {
                     $("#sub_module").html("<option value=''>---Sub Module Not Available---</option>");
                  } else {
                     $('#sub_module').html(data);
                  }
               }
            });
         });
         // Using Module name get <<  sub-sub-menu_name  >>
         $("#sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $(this).val();
            if (submodule != '0') {
               $.ajax({
                  url: "apprsub_module_data.php",
                  data: {
                     module: module,
                     submodule: submodule,
                     parameter: "submodule"
                  },
                  type: 'POST',
                  success: function(data) {
                     if (data == 1) {
                        $("#ssubmodule").hide();
                     } else {
                        $("#ssubmodule").show();
                        $('#s_sub_module').html(data);
                     }
                  }
               });
            } else {
               $("#s_sub_module").hide();
            }
         });
         // Using Module name get <<  sub-sub-sub-menu_name  >>
         $("#s_sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $("#sub_module").val();
            var s_sub_module = $(this).val();
            if (s_sub_module != '0') {
               $.ajax({
                  url: "apprsub_module_data.php",
                  data: {
                     s_sub_module: s_sub_module,
                     module: module,
                     submodule: submodule,
                     parameter: "subsubmodule"
                  },
                  type: 'POST',
                  success: function(data) {
                     if (data == 1) {
                        $("#3submodule").hide();
                     } else {
                        $("#3submodule").show();
                        $('#3s_sub_module').html(data);
                     }
                  }
               });
            } else {
               $("#3s_sub_module").hide();
            }
         });
         // Using Module name get <<  sub-sub-sub-sub-menu_name  >>
         $("#3s_sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $("#sub_module").val();
            var s_sub_module = $("#3s_sub_module").val();
            var sss_sub_module = $(this).val();
            if (sss_sub_module != '0') {
               $.ajax({
                  url: "sub_module_data.php",
                  data: {
                     sss_sub_module: sss_sub_module,
                     s_sub_module: s_sub_module,
                     module: module,
                     submodule: submodule,
                     parameter: "subsubsubmodule"
                  },
                  type: 'POST',
                  success: function(data) {
                     if (data == 1) {
                        $("#4submodule").hide();
                     } else {
                        $("#4submodule").show();
                        $('#4s_sub_module').html(data);
                        $("#others_name").hide();
                     }
                  }
               });
            } else {
               $("#4submodule").hide();
            }
         });

      });

      function showstage() {
         var finanacestatus = document.querySelector('input[name="fin_sts"]:checked').value;
         if (finanacestatus == '1') {
            $("#cash_range").show();
            $("#approval_stages").hide();
            $("#cash_approval_stages").hide();
         } else if (finanacestatus == '0') {
            $("input[name='cash_range_req'][value='0']").prop("checked", true);
            $("#cash_range").hide();
            $("#approval_stages").show();
            $("#cash_approval_stages").hide();
            $("#cash_apvl_type1").hide();
         }
      }


      let groupTracker = {}; // Object to track counts per stage

      function showSeqncDiv(stageId) {
         const stage = parseInt(stageId);
         if (!groupTracker[stage]) groupTracker[stage] = 1;

         let seqNum = groupTracker[stage];
         let groupId = `${stage}${seqNum}`;

         // Button HTML - disabled for first group
         let btnHtml = `
          <button class="btn btn-danger btn-sm" 
            onclick="removeGroup('${groupId}')"
            style="position: absolute; top: 0; right: 0; ${seqNum === 1 ? 'display: none;' : ''}">
            <strong>x</strong>
          </button>
        `;

         let html = `
            <div class="col-lg-10 col-md-2 col-sm-6 col-xs-12 mt-1 position-relative" id="sequnce${groupId}" 
               style="border: 3px double rgb(61, 239, 188); border-radius: 10px; margin-top:10px; padding-top: 10px;">

               ${btnHtml}

               <input type="hidden" id="grp${groupId}" name="grp_val[${groupId}]" value="2">
               <input type="hidden" id="grp${groupId}" name="grp_cnt_val[${groupId}]" value="${seqNum}">

               <br>
               <input type="radio" id="position_grp${groupId}" name="grp[${groupId}]" value="1" onclick="show_group('${groupId}', this.value);">
               <label for="position_grp${groupId}">Position</label>&nbsp;&nbsp;&nbsp;&nbsp;

               <input type="radio" id="emp_grp${groupId}" name="grp[${groupId}]" value="2" checked onclick="show_group('${groupId}', this.value);">
               <label for="emp_grp${groupId}">Employee</label>
               <br>

               <div class="form-group" id="pos_grp${groupId}" style="display: none;">
                  <div class="col-lg-12 form-group">
                     <label>Approval Position</label>
                     <select class="form-control abbr select2" id="abbrGrp${groupId}" name="abbrGrp${groupId}[]" multiple="multiple">
                        <?php
                        $eq = "SELECT * FROM `module_approval_position_details` ORDER BY `position_type` ASC";
                        $efq = mysqli_query($con, $eq);
                        while ($egq = mysqli_fetch_object($efq)) {
                           echo '<option value="' . $egq->position_type . '">' . $egq->position_name . '</option>';
                        }
                        ?>
                     </select>
                  </div>
                  <div class="col-md-12 errorGrpApprv" id="errorGrpApprv${groupId}" style="display:none;" align="center">
                   <strong style="color:red;font-size: 12px;" id="errGrpMsg${groupId}">Please Select Atleast 2 Position</strong>
                  </div>
               </div>

               <div class="form-group" id="empl_grp${groupId}" style="display: block;">
                  <div class="col-lg-12 form-group">
                     <label>Approval Employee</label>
                     <select class="form-control apprvemp select2" id="apprvGrpemp${groupId}" name="apprvGrpemp${groupId}[]" multiple="multiple">
                        <?php
                        $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC";
                        $efq = mysqli_query($con, $eq);
                        while ($egq = mysqli_fetch_object($efq)) {
                           echo '<option value="' . $egq->id . '">' . $egq->fullname . ' (' . $egq->designation . ')</option>';
                        }
                        ?>
                     </select>
                     
                  </div>
                  <div class="col-md-12 errorGrpApprvemp" id="errorGrpApprvemp${groupId}" style="display:none;" align="center">
                   <strong style="color:red;font-size: 12px;" id="errEmpMsg${groupId}">Please Select Atleast 2 Employee</strong>
                  </div>
               </div>


            </div>
         `;

         $(`#seqnc${stage}`).append(html);
         initSelect2Field(`#abbrGrp${groupId}, #apprvGrpemp${groupId}`);
         groupTracker[stage]++;
      }


      function removeGroup(groupId) {
         $(`#sequnce${groupId}`).remove();
      }


      function show_group(pos, value) {
         if (value === '1') {
            $("#pos_grp" + pos).show();
            $("#empl_grp" + pos).hide();
            $("#grp" + pos).val('1');
            initSelect2Field("#abbrGrp" + pos);
         } else if (value === '2') {
            $("#empl_grp" + pos).show();
            $("#pos_grp" + pos).hide();
            $("#grp" + pos).val('2');
            initSelect2Field("#apprvGrpemp" + pos);
         } else {
            $("#pos_grp" + pos).hide();
            $("#empl_grp" + pos).hide();
            $("#grp" + pos).val('0');
         }
      }



      function show_apvltype(posval, incid, value) {
         var apvl_type_nm = value;
         if (value == "1") {
            $("#abbrjp" + incid).val("").trigger('change');
            $("#jp_apvl_postn" + incid).hide();
            $("#apprvemp" + incid).show();
            $("#apvl_postn" + incid).show();
            $("#seqnc" + incid).hide();
            $("#parallelval" + incid).val('1');
            initSelect2Field("#abbr" + incid + ", #apprvempnm" + incid);
         } else if (value == "2") {
            $("#abbr" + incid).val("").trigger('change');
            $("#jp_apvl_postn" + incid).show();
            $("#apprvemp" + incid).show();
            $("#apvl_postn" + incid).hide();
            $("#seqnc" + incid).hide();
            $("#parallelval" + incid).val('2');
            initSelect2Field("#abbrjp" + incid + ", #apprvempnm" + incid);
         } else if (value == "3") {
            $("#abbr" + incid).val("").trigger('change');
            $("#abbrjp" + incid).val("").trigger('change');
            $("#jp_apvl_postn" + incid).hide();
            $("#apprvemp" + incid).hide();
            $("#apvl_postn" + incid).hide();
            $("#seqnc" + incid).show();
            $("#parallelval" + incid).val('3');
            showSeqncDiv(incid);
         } else if (value == "4") {
            $("#abbr" + incid).val("").trigger('change');
            $("#jp_apvl_postn" + incid).show();
            $("#apprvemp" + incid).show();
            $("#apvl_postn" + incid).hide();
            $("#seqnc" + incid).hide();
            $("#parallelval" + incid).val('4');
            initSelect2Field("#abbrjp" + incid + ", #apprvempnm" + incid);
         } else {
            $("#abbrjp" + incid).val("").trigger('change');
            $("#jp_apvl_postn" + incid).hide();
            $("#apvl_postn" + incid).show();
            $("#seqnc" + incid).hide();
            $("#parallelval" + incid).val('0');
            if ($("#abbr" + incid).val() === 'IN') {
               $("#apprvemp" + incid).show();
               initSelect2Field("#apprvempnm" + incid);
            } else {
               $("#apprvemp" + incid).hide();
            }
            initSelect2Field("#abbr" + incid);
         }
      }

      function showcashstage() {
         var finanacestatus = document.querySelector('input[name="fin_sts"]:checked').value;
         var cashstatus = document.querySelector('input[name="cash_range_req"]:checked').value;
         if (finanacestatus == '1' && cashstatus == '1') {
            $("#cash_approval_stages").show();
            $("#approval_stages").hide();
            $("#cash_apvl_type1").show();
         } else if (finanacestatus == '1' && cashstatus == '0') {
            $("#approval_stages").show();
            $("#cash_approval_stages").hide();
            $("#cash_apvl_type1").hide();
         } else if (finanacestatus == '0') {
            // reset if finance = 0
            $("input[name='cash_range_req'][value='0']").prop("checked", true);
            $("#approval_stages").show();
            $("#cash_approval_stages").hide();
            $("#cash_apvl_type1").hide();
         }
      }

      function validate() {
         var mainmodule = $("#module").val();
         var sub_module = $("#sub_module").val();
         var s_sub_module = $("#s_sub_module").val();
         var s_sub_length = document.getElementById('s_sub_module').options.length;
         var iiis_sub_module = $("#3s_sub_module").val();
         var iiis_sub_length = document.getElementById('3s_sub_module').options.length;
         var ivs_sub_module = $("#4s_sub_module").val();
         var ivs_sub_length = document.getElementById('4s_sub_module').options.length;
         var adr = $("input[name='adr']:checked").val();
         var priority_req = $("input[name='priority_req']:checked").val();
         var stg = $("input[name='stg']:checked").val();
         var fin_sts = $("input[name='fin_sts']:checked").val();
         var csh_range = $("input[name='cash_range_req']:checked").val();
         var total = ($(".aproval_stage").length);
         var cash_range_total = ($(".cashminamt").length);
         var cash_range_under_total = ($(".cashaproval_stage").length);

         var cashunder_stagename = document.querySelectorAll('[id^=cashstage_name]');
         //var cashunder_Postion = document.querySelectorAll('[id^=cashabbr]');
         var cashunder_Postion = $('[id^=cashabbr]:visible:enabled');
         var cashunder_cashmessage = document.querySelectorAll('[id^=cashmessage]');
         var cashunder_cashtat = document.querySelectorAll('[id^=cashtat]');
         //var cashunder_emp = document.querySelectorAll('[id^=cashapprvempnm]');
         var cashunder_emp = $('[id^=cashapprvempnm]:visible:enabled');
         var aprvl_message = $("#aprvl_message").val();
         if (mainmodule == '') {
            $("#module").css("border", "2px solid #ec1313");
            $("#module").focus();
            $('#emodule').html(" Select Any Module !");
            $('#errormodule').show().delay(6000).fadeOut();
            return false;
         } else if (sub_module == '') {
            $("#sub_module").css("border", "2px solid #ec1313");
            $("#sub_module").focus();
            $('#sub_modulemsg').html(" Select Any Sub-Module !");
            $('#errorsub_module').show().delay(6000).fadeOut();
            return false;
         } else if (s_sub_module == '' && s_sub_length > 1) {
            $("#s_sub_module").css("border", "2px solid #ec1313");
            $("#s_sub_module").focus();
            $('#ssubmodulemsg').html(" Select Any Sub-Module !");
            $('#errorssubmodule').show().delay(6000).fadeOut();
            return false;
         } else if (iiis_sub_module == '' && iiis_sub_length > 1) {
            $("#3s_sub_module").css("border", "2px solid #ec1313");
            $("#3s_sub_module").focus();
            $('#3submodulemsg').html(" Select Any Sub-Module !");
            $('#error3submodule').show().delay(6000).fadeOut();
            return false;
         } else if (ivs_sub_module == '' && ivs_sub_length > 1) {
            $("#4s_sub_module").css("border", "2px solid #ec1313");
            $("#4s_sub_module").focus();
            $('#4submodulemsg').html(" Select Any Sub-Module !");
            $('#error4submodule').show().delay(6000).fadeOut();
            return false;
         } else if (adr == '' || adr == null) {
            $('#adr_msg').html(" Please Select Any !");
            $('#erroradr').show().delay(6000).fadeOut();
            return false;
         } else if (adr != '' && adr == 1 && !priority_req) {
            $('#prior_msg').html(" Please Choose Priority !");
            $('#errorprior').show().delay(6000).fadeOut();
            return false;
         } else if (stg == '') {
            $('#stg_msg').html("Please Select Any !");
            $('#errorstg').show().delay(6000).fadeOut();
            return false;
         } else if (fin_sts == '' || fin_sts == null) {
            $('#fin_sts_msg').html("Please Select Any !");
            $('#errorfin_sts').show().delay(6000).fadeOut();
            return false;
         } else if (fin_sts == '1' && csh_range == null) {
            $('#csh_range_msg').html("Please Select Any !");
            $('#errorcsh_range').show().delay(6000).fadeOut();
            return false;
         } else if (aprvl_message == '') {
            $('#aprvl_msg').html("Please Mention briefly why you want to Add/Remove This !");
            $('#erroraprvl_msg').show().delay(6000).fadeOut();
            $("#aprvl_message").css("border", "2px solid #ec1313");
            $('#aprvl_message').focus();
            return false;
         } else if (fin_sts == '0' || (csh_range == '0' && fin_sts == '1')) {
            for (let i = 1; i <= total; i++) {
               if ($("#stage_name" + i).val() == '') {
                  $("#stage_name" + i).css("border", "2px solid #ec1313");
                  $('#estage' + i).html("Stage Name Should Fillup");
                  $("#stage_name" + i).focus();
                  $('#errorstage' + i).show().delay(6000).fadeOut();
                  return false;
               } else if ($("#apvl_postn" + i).is(":visible")) {
                  if ($("#abbr" + i).val() === '') {
                     $("#abbr" + i).css("border", "2px solid #ec1313");
                     $('#eabbr' + i).html("Select Position");
                     $("#abbr" + i).focus();
                     $('#errorabbr' + i).show().delay(6000).fadeOut();
                     return false;
                  }
               }

               // Individual approval requires at least 1 employee
               if ($("#parallelval" + i).val() === '0' && $("#abbr" + i).val() === 'IN') {
                  let emp = $("#apprvempnm" + i).val() || [];
                  if (emp.length === 0) {
                     $("#apprvempnm" + i).css("border", "2px solid #ec1313");
                     $("#apprvempnm" + i).focus();
                     $('#eapprvemp' + i).html("Requires at least 1 employee");
                     $('#errorapprvemp' + i).show().delay(20000).fadeOut();
                     alert("Requires at least 1 employee");
                     return false;
                  }
               }

               // Parallel approval requires at least 2 employees
               let empVal = $("#apprvempnm" + i).val() || [];
               if ($("#parallelval" + i).val() === '1' && empVal.length < 2) {
                  $("#apprvempnm" + i).css("border", "2px solid #ec1313");
                  $("#apprvempnm" + i).focus();
                  $('#eapprvemp' + i).html("Parallel approval requires at least 2 employees");
                  $('#errorapprvemp' + i).show().delay(20000).fadeOut();
                  alert("Parallel approval requires at least 2 employees");
                  return false;
               }

               // Joint parallel / Common parallel requires at least 1 position & 1 employee
               if ($("#parallelval" + i).val() === '2' || $("#parallelval" + i).val() === '4') {
                  let typeLabel = ($("#parallelval" + i).val() === '4') ? "Common parallel" : "Joint parallel";
                  let jpabbrVal = $("#abbrjp" + i).val() || []; // array or null
                  if (!jpabbrVal || jpabbrVal.length < 1) {
                     $("#abbrjp" + i).css("border", "2px solid #ec1313");
                     $("#abbrjp" + i).focus();
                     $('#eabbrjp' + i).html(typeLabel + " requires at least 1 positions");
                     $('#errorabbrjp' + i).show().delay(20000).fadeOut();
                     alert(typeLabel + " requires at least 1 positions");
                     return false;
                  }

                  let jpempVal = $("#apprvempnm" + i).val() || []; // array or null
                  if (!jpempVal || jpempVal.length < 1) {
                     $("#apprvempnm" + i).css("border", "2px solid #ec1313");
                     $("#apprvempnm" + i).focus();
                     $('#eapprvemp' + i).html(typeLabel + " requires at least 1 employees");
                     $('#errorapprvemp' + i).show().delay(20000).fadeOut();
                     $("#apprvempnmjp" + i).css("border", "2px solid #ec1313");
                     $("#apprvempnmjp" + i).focus();
                     $('#eapprvempjp' + i).html(typeLabel + " requires at least 1 employees");
                     $('#errorapprvempjp' + i).show().delay(20000).fadeOut();
                     alert(typeLabel + " requires at least 1 employees");
                     return false;
                  }
               }
               if ($("#jp_apvl_postn" + i).is(":visible")) {
                  let jpabbr = $("#abbrjp" + i).val() || [];
                  if (jpabbr.length === 0) {
                     let typeLabel = ($("#parallelval" + i).val() === '4') ? "Common parallel" : "Joint parallel";
                     $("#abbrjp" + i).css("border", "2px solid #ec1313");
                     $("#abbrjp" + i).focus();
                     $('#eabbr' + i).html("Select Position(s)");
                     $('#errorabbr' + i).show().delay(20000).fadeOut();
                     alert(typeLabel + " requires at least 1 positions");
                     return false;
                  }
               }


               if ($("#parallelval" + i).val() === '3') {
                  let isValid = true; // track validation status

                  // Loop through all groups inside this stage
                  $(`#seqnc${i} .position-relative`).each(function() {
                     let groupId = $(this).attr("id").replace("sequnce", ""); // e.g. "21"

                     // Check which radio is selected
                     let selectedType = $(`input[name="grp[${groupId}]"]:checked`).val();

                     if (selectedType === "2") {
                        // Employee
                        let empVals = $(`#apprvGrpemp${groupId}`).val() || [];
                        let empCount = empVals.length;

                        // Check count and empty/null
                        if (empCount < 1 || empVals.some(v => v === null || v.trim() === "")) {
                           $(`#errorGrpApprvemp${groupId}`).show().delay(20000).fadeOut();
                           $(`#apprvGrpemp${groupId}`).css("border", "2px solid #ec1313");
                           alert('Please Select Atleast 1 Employee');
                           $(`#apprvGrpemp${groupId}`).focus();
                           isValid = false;
                           return false; // break out of loop
                        } else {
                           $(`#apprvGrpemp${groupId}`).css("border", "");
                        }

                     } else if (selectedType === "1") {
                        // Position
                        let posVals = $(`#abbrGrp${groupId}`).val() || [];
                        let posCount = posVals.length;

                        // Check count and empty/null
                        if (posCount < 1 || posVals.some(v => v === null || v.trim() === "")) {
                           $(`#errorGrpApprv${groupId}`).show().delay(20000).fadeOut();
                           $(`#abbrGrp${groupId}`).css("border", "2px solid #ec1313");
                           alert('Please Select Atleast 1 Position');
                           $(`#abbrGrp${groupId}`).focus();
                           isValid = false;
                           return false; // break out of loop
                        } else {
                           $(`#abbrGrp${groupId}`).css("border", "");
                        }
                     }
                  });

                  if (!isValid) {
                     return false;
                  }
               }


               if ($("#message" + i).val() == '') {
                  $("#message" + i).css("border", "2px solid #ec1313");
                  $('#emessage' + i).html("Remark value should be fill up");
                  $('#errormessage' + i).show().delay(6000).fadeOut();
                  $("#message" + i).focus();
                  return false;
               } else if ($("#tat" + i).val() == '') {
                  $("#tat" + i).css("border", "2px solid #ec1313");
                  $('#etat' + i).html("TAT value should be fill up");
                  $('#errortat' + i).show().delay(6000).fadeOut();
                  $("#tat" + i).focus();
                  return false;
               }
            }
            $.ajax({
               url: "approval_submit.php",
               data: $('#form').serialize(),
               type: 'POST',
               success: function(response) {
                  if (response == 1) {
                     window.location = "approval_matrix.php?message_submit=" + response;
                  } else {
                     alert(response);
                  }
               }
            });
         } else if (csh_range == '1' && fin_sts == '1') {

            var cash_range_total = $(".cashminamt").length;

            // Validate each cash range
            for (let i = 1; i <= cash_range_total; i++) {
               let minAmt = $("#minamt" + i).val();
               let maxAmt = $("#maxamt" + i).val();
               let prevMaxAmt = i > 1 ? $("#maxamt" + (i - 1)).val() : null;

               if (minAmt == '' || minAmt == null) {
                  $("#minamt" + i).css("border", "2px solid #ec1313");
                  $('#maxamt_minamt' + i).html("Minimum Amount Should Fillup");
                  $('#errorminamt' + i).show().delay(6000).fadeOut();
                  $("#minamt" + i).focus();
                  return false;
               } else if (maxAmt == '' || maxAmt == null) {
                  $("#maxamt" + i).css("border", "2px solid #ec1313");
                  $('#maxamt_msg' + i).html("Maximum Amount Should Fillup");
                  $('#errormaxamt' + i).show().delay(6000).fadeOut();
                  $("#maxamt" + i).focus();
                  return false;
               } else if (prevMaxAmt !== null && parseFloat(minAmt) <= parseFloat(prevMaxAmt)) {
                  $("#minamt" + i).css("border", "2px solid #ec1313");
                  $('#maxamt_minamt' + i).html("Minimum Amount should be greater than previous Maximum Amount");
                  $('#errorminamt' + i).show().delay(6000).fadeOut();
                  $("#minamt" + i).focus();
                  return false;
               } else if (parseFloat(maxAmt) <= parseFloat(minAmt)) {
                  $("#maxamt" + i).css("border", "2px solid #ec1313");
                  $('#maxamt_msg' + i).html("Maximum Amount should be greater than Minimum Amount");
                  $('#errormaxamt' + i).show().delay(6000).fadeOut();
                  $("#maxamt" + i).focus();
                  return false;
               }

               // Get all stages for this cash range
               let stageNames = $(`[name='cashaproval_stage${i}[]']`);
               let stageCount = stageNames.length;

               // Validate each stage within this cash range
               for (let j = 0; j < stageCount; j++) {
                  let stageIndex = j === 0 ? i : i + "" + (j + 1);
                  
                  // Stage name validation
                  if ($("#cashstage_name" + stageIndex).val() == '') {
                     $("#cashstage_name" + stageIndex).css("border", "2px solid #ec1313");
                     $('#cashestage' + stageIndex).html("Stage Name Should Fillup");
                     $('#casherrorstage' + stageIndex).show().delay(6000).fadeOut();
                     $("#cashstage_name" + stageIndex).focus();
                     return false;
                  }

                  // Position validation
                  let position = $("#cashabbr" + stageIndex).val();
                  let parallelVal = $("#cashparallelval" + stageIndex).val();
                  let empVal = $("#cashapprvempnm" + stageIndex).val() || [];
                  let cashAbbrVal = $("#cash_abbrjp" + stageIndex).val() || [];

                  // Individual position validation
                  if (parallelVal === '0') {
                     if (!position || position === '') {
                        $("#cashabbr" + stageIndex).css("border", "2px solid #ec1313");
                        $('#casheabbr' + stageIndex).html("Select Position");
                        $("#cashabbr" + stageIndex).focus();
                        alert('Select Position');
                        $('#casherrorabbr' + stageIndex).show().delay(6000).fadeOut();
                        return false;
                     }
                     
                     if (position === 'IN' && empVal.length < 1) {
                        $("#cashapprvempnm" + stageIndex).css("border", "2px solid #ec1313");
                        $('#casheapprvemp' + stageIndex).html("Requires at least 1 employee");
                        $("#cashapprvempnm" + stageIndex).focus();
                        alert('Requires at least 1 employee');
                        $('#casherrorapprvemp' + stageIndex).show().delay(6000).fadeOut();
                        return false;
                     }
                  }

                  // Parallel validation
                  if (parallelVal === '1' && empVal.length < 2) {
                     $("#cashapprvempnm" + stageIndex).css("border", "2px solid #ec1313");
                     $('#casheapprvemp' + stageIndex).html("Parallel approval requires at least 2 employees");
                     $("#cashapprvempnm" + stageIndex).focus();
                     alert('Parallel approval requires at least 2 employees');
                     $('#casherrorapprvemp' + stageIndex).show().delay(6000).fadeOut();
                     return false;
                  }

                  // Joint Parallel / Common Parallel validation
                  if (parallelVal === '2' || parallelVal === '4') {
                     let typeLabel = (parallelVal === '4') ? "Common parallel" : "Joint parallel";
                     if (cashAbbrVal.length < 1) {
                        $("#cash_abbrjp" + stageIndex).css("border", "2px solid #ec1313");
                        $('#casheabbrjp' + stageIndex).html(typeLabel + " requires at least 1 positions");
                        $("#cash_abbrjp" + stageIndex).focus();
                        alert(typeLabel + ' requires at least 1 positions');
                        $('#casherrorabbrjp' + stageIndex).show().delay(6000).fadeOut();
                        return false;
                     }

                     if (empVal.length < 1) {
                        $("#cashapprvempnm" + stageIndex).css("border", "2px solid #ec1313");
                        $('#casheapprvempjp' + stageIndex).html(typeLabel + " requires at least 1 employees");
                        $("#cashapprvempnm" + stageIndex).focus();
                        alert(typeLabel + ' requires at least 1 employees');
                        $('#casherrorapprvempjp' + stageIndex).show().delay(6000).fadeOut();
                        return false;
                     }
                  }

                  // Message validation
                  if ($("#cashmessage" + stageIndex).val() == '') {
                     $("#cashmessage" + stageIndex).css("border", "2px solid #ec1313");
                     $('#cash_emessage' + stageIndex).html("Stage Message Required");
                     $('#cash_errormessage' + stageIndex).show().delay(6000).fadeOut();
                     $("#cashmessage" + stageIndex).focus();
                     return false;
                  }

                  // TAT validation
                  if ($("#cashtat" + stageIndex).val() == '') {
                     $("#cashtat" + stageIndex).css("border", "2px solid #ec1313");
                     $('#cash_etat' + stageIndex).html("TAT Is Required");
                     $('#cash_errortat' + stageIndex).show().delay(6000).fadeOut();
                     $("#cashtat" + stageIndex).focus();
                     return false;
                  }
               }
            }

            // Submit cash range approval
            $.ajax({
               url: "approval_submit.php",
               data: $('#form').serialize(),
               type: 'POST',
               success: function(response) {
                  if (response == 1) {
                     alert('Successfully added');
                     window.location = "approval_matrix.php?message_submit=" + response;
                  } else if (response == 0) {
                     alert('Please Try Again');
                  } else if (response == 2) {
                     alert('The stage number is not in a sequence');
                  } else if (response == 3) {
                     alert('Duplicate position not allowed');
                  } else {
                     alert(response);
                  }
               }
            });
            return false;
         }
      }

      function GetPos(posval, incid) {
         var curType = $('#parallelval' + incid).val();
         if (posval == 'IN') {
            $('#apprvemp' + incid).show();
            $('#paralleldiv' + incid).show();
            $('#Parallel' + incid).show();
            $('#lbParallel' + incid).show();
            initSelect2Field('#apprvempnm' + incid);
         } else {
            if (curType == '0' || curType == '1') {
               $('#parallelval' + incid).val(0);
               $('#Non_Parallel' + incid).prop('checked', true);
               $('#apprvemp' + incid).hide();
            }
            $('#paralleldiv' + incid).show();
            $('#Parallel' + incid).hide();
            $('#lbParallel' + incid).hide();
         }
      }

      function show_cash_apvltype(posval, incid, value) {
         var apvl_type_nm = value;
         if (value == "1") {
            $("#cash_abbrjp" + incid).val("").trigger('change');
            $("#cash_jp_apvl_postn" + incid).hide();
            $("#cashapprvemp" + incid).show();
            $("#cash_apvl_postn" + incid).show();
            $("#cashparallelval" + incid).val('1');
            initSelect2Field("#cashabbr" + incid + ", #cashapprvempnm" + incid);
         } else if (value == "2") {
            $("#cashabbr" + incid).val("").trigger('change');
            $("#cash_jp_apvl_postn" + incid).show();
            $("#cashapprvemp" + incid).show();
            $("#cash_apvl_postn" + incid).hide();
            $("#cashparallelval" + incid).val('2');
            initSelect2Field("#cash_abbrjp" + incid + ", #cashapprvempnm" + incid);
         } else if (value == "4") {
            $("#cashabbr" + incid).val("").trigger('change');
            $("#cash_jp_apvl_postn" + incid).show();
            $("#cashapprvemp" + incid).show();
            $("#cash_apvl_postn" + incid).hide();
            $("#cashparallelval" + incid).val('4');
            initSelect2Field("#cash_abbrjp" + incid + ", #cashapprvempnm" + incid);
         } else {
            $("#cash_abbrjp" + incid).val("").trigger('change');
            $("#cash_jp_apvl_postn" + incid).hide();
            $("#cash_apvl_postn" + incid).show();
            $("#cashparallelval" + incid).val('0');
            if ($("#cashabbr" + incid).val() === 'IN') {
               $("#cashapprvemp" + incid).show();
               initSelect2Field("#cashapprvempnm" + incid);
            } else {
               $("#cashapprvemp" + incid).hide();
            }
            initSelect2Field("#cashabbr" + incid);
         }
      }

      function CashGetPos(posval, incid) {
         var abbr = posval;
         var curType = $('#cashparallelval' + incid).val();

         if (abbr == 'IN') {
            $('#cashapprvemp' + incid).show();
            $('#cashparalleldiv' + incid).show();
            $('#cashParallel' + incid).show();
            $('#cashlbParallel' + incid).show();
            initSelect2Field('#cashapprvempnm' + incid);
         } else {
            if (curType == '0' || curType == '1') {
               $('#cashparallelval' + incid).val(0);
               $('#cashNon_Parallel' + incid).prop('checked', true);
               $('#cashapprvemp' + incid).hide();
            }
            $('#cashparalleldiv' + incid).show();
            $('#cashParallel' + incid).hide();
            $('#cashlbParallel' + incid).hide();
         }
      }

      function blnscash(posval, incid) {
         var max = posval;
         var min = $('#minamt' + incid).val();
         /*if(min >= max){
          $("#minamt"+incid+",#maxamt"+incid).css("border", "2px solid #ec1313");
          $("#maxamt_msg"+incid).html("Minimum Amount and Maximum Amount Not to be same,Minimum Amount not Gater then Maximum Amount.");
          $("#errormaxamt"+incid).show().delay(6000).fadeOut();
          document.getElementById("submit_button").disabled = true;
         }else{
          document.getElementById("submit_button").disabled = false;
         }*/
      }

      function cash_count(posval, incid) {
         var mxvalue_p = $('#maxamt' + incid).val();
         var minvalue_p = parseInt(mxvalue_p) + 1;
         var minid = parseInt(incid) + 1;
         $("#minamt" + minid).val(minvalue_p);
      }



      function showauditor(getvalue) {
         if (getvalue == '1') {
            $("#priority").show();
         } else if (getvalue == '0') {
            $("#priority").hide();
         }
      }
   </script>
   <script type="text/javascript">
      $(document).ready(function() {
         var wrapper = $('#approval_stages');
         var add_button = $("#addStg");
         var x = 1;
         $(add_button).click(function(e) {
            x++;
            if (x == '2') {
               $stage = '1st';
            } else if (x == '3') {
               $stage = '2nd';
            } else if (x == '4') {
               $stage = '3rd';
            } else if (x == '5') {
               $stage = '4th';
            } else if (x == '6') {
               $stage = '5th';
            } else if (x == '7') {
               $stage = '6th';
            } else if (x == '8') {
               $stage = '7th';
            } else if (x == '9') {
               $stage = '8th';
            } else if (x == '10') {
               $stage = '9th';
            }
            var rowId = x;
            $(wrapper).append(`<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 mb-2" id="append` + rowId + `">
                           <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                              <div class="col-lg-12 col-md-12 col-sm-12 p-0 pt-1" style="margin-top: 10px;">
                                    <div class="form-row">
                                       <!-- Stage Number -->
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="aproval_stage">Stage Number</label>
                                             <select name="stage_no[]" id="stage_no` + rowId + `"  class="form-control stage_no">
                                                <option value="1">1st stage</option>
                                                <option value="2">2nd stage</option>
                                                <option value="3">3rd stage</option>
                                                <option value="4">4th stage</option>
                                                <option value="5">5th stage</option>
                                                <option value="6">6th stage</option>
                                                <option value="7">7th stage</option>
                                                <option value="8">8th stage</option>
                                                <option value="9">9th stage</option>
                                                <option value="10">10th stage</option>
                                             </select>
                                             <div class="col-md-12" id="errorstageno` + x + `" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="estageno` + x + `"></strong>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group"><label for="aproval_stage">Stage Name</label><input type="hidden" name="incid[]" id="incid" value="` + x + `"><input type="hidden" name="is_fixed[]" id="is_fixed` + x + `" value="0"><input type="hidden" name="status" id="status" value="1"><input type="text" name="aproval_stage[]" id="stage_name` + x + `" class="form-control aproval_stage" placeholder="Stage Name" autocomplete="off">
                                                <div class="col-md-12" id="errorstage` + x + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="estage` + x + `"></strong></div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="apvl_postn` + x + `" style="display: block;">
                                          <div class="form-group"><label for="abbr">Postion</label><select class="form-control abbr select2" name="abbr[]" id="abbr` + x + `" onchange="GetPos(this.value,` + x + `)">
                                                   <option value="">--- Select Postion ---</option>
                                                   <option value="BH">Business Unit Head</option>
                                                   <option value="ZH">Zonal Head</option>
                                                   <option value="DH">Department Head</option>
                                                   <option value="VH">Vertical Head</option>
                                                   <option value="PM">Project Manager</option>
                                                   <option value="PI">Project Incharge</option>
                                                   <option value="IN">Individual</option>
                                                   <option value="RA">Reporting Authority</option>
                                                <option value="SM">Segment Manager</option>
                                                <option value="FM">Factory Manager</option>
                                                   <option value="LM">Location Manager</option>
                                                   <option value="OM">Organisation Manager</option>
                                                </select>
                                                <div class="col-md-12" id="errorabbr` + x + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="eabbr` + x + `"></strong></div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="jp_apvl_postn` + x + `" style="display:none;">
                                          <div class="form-group">
                                             <label for="">Approval Postion</label>
                                             <select class="form-control abbr select2" name="abbrjp` + x + `[]" multiple="multiple" id="abbrjp` + x + `">
                                                <?php
                                                $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                                                $efq = mysqli_query($con, $eq);
                                                while ($egq = mysqli_fetch_object($efq)) {
                                                ?>
                                                   <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?> </option>
                                                <?php } ?>
                                             </select>
                                                <div class="col-md-12" id="errorabbrjp` + x + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="eabbrjp` + x + `"></strong></div>
                                          </div>
                                       </div>
                                       <!-- Approval employee -->
                                       <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="apprvemp` + x + `" style="display:none;">
                                          <div class="form-group">
                                          <label for="">Approval Employee</label>
                                          <select class="form-control apprvemp select2" name="apprvemp` + x + `[]" multiple="multiple" id="apprvempnm` + x + `">
                                             <?php
                                             $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                             $efq = mysqli_query($con, $eq);
                                             while ($egq = mysqli_fetch_object($efq)) {
                                             ?>
                                             <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                             <?php } ?>
                                          </select>
                                          <div class="col-md-12" id="errorapprvemp` + x + `" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 12px;" id="eapprvemp` + x + `"></strong>
                                          </div>
                                     </div>

                                  </div>


                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group"><label for="">Status</label><textarea name="message[]" id="message` + x + `" class="form-control message" rows="1" placeholder="Enter Remark"></textarea>
                                                <div class="col-md-12" id="errormessage` + x + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="emessage` + x + `"></strong></div>
                                          </div>
                                       </div>
                                       <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="tat">TAT</label>
                                             <input type="number" min="1" name="tat[]" id="tat` + x + `" class="form-control tat" placeholder="Days">

                                             <div class="col-md-12" id="errortat` + x + `" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="etat` + x + `"></strong>
                                             </div>
                                          </div>

                                       </div>
                                       <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12" id="seqnc` + x + `" style="display:none;">
                                          <div class="col-lg-2">
                                             <label>Add Group</label><br>
                                             <button type="button" class="btn btn-primary addGrp" id="addGrp" onclick="showSeqncDiv(` + x + `)"><strong>+</strong></button>
                                          </div>
                                          <div class="col-md-12 errorGroup" id="errorGroup${x}" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 12px;" id="errGrpMsg${x}">Please click to add group</strong>
                                          </div>
                                       </div>
                                       <!-- Parallel -->

                                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="apvl_type` + x + `">
                                          <div class="form-group">
                                             <label for="apvl_type1" style="font-size: 13px;">Approval Type </label><br>
                                             <input type="radio" name="parallel[` + x + `]" id="Non_Parallel` + x + `" value="0" onclick="show_apvltype('is_parallel[` + x + `]',` + x + `,this.value);" checked><label for="Non_Parallel` + x + `">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                             <input type="radio" name="parallel[` + x + `]" id="Parallel` + x + `" value="1" onclick="show_apvltype('is_parallel[` + x + `]',` + x + `,this.value);" style="display:none;"><label for="Parallel` + x + `" id="lbParallel` + x + `" style="display:none;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                             <input type="radio" name="parallel[` + x + `]" id="Joint_Parallel` + x + `" value="2" onclick="show_apvltype('is_parallel[` + x + `]',` + x + `,this.value);"><label for="Joint_Parallel` + x + `">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                             <input type="radio" name="parallel[` + x + `]" id="Sequence_Parallel` + x + `" value="3" onclick="show_apvltype('is_parallel[` + x + `]',` + x + `,this.value);"><label for="Sequence_Parallel` + x + `">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                             <input type="radio" name="parallel[` + x + `]" id="Common_Parallel` + x + `" value="4" onclick="show_apvltype('is_parallel[` + x + `]',` + x + `,this.value);"><label for="Common_Parallel` + x + `">Common_Parallel</label>
                                             <input type="hidden" id="parallelval` + x + `" value="0" name="is_parallel[]">
                                          </div>
                                       </div>
                                    </div>
                              </div>
                           </div><button type="button" class="btn btn-danger ml-1" id="rmv_stg` + rowId + `"><strong>X</strong></button>
                        </div>`);

            initSelect2Field('#abbr' + rowId + ', #abbrjp' + rowId + ', #apprvempnm' + rowId);

            $('#rmv_stg' + rowId).on('click', function(e) {
               e.preventDefault();
               $('#append' + rowId).remove();
               x--;
            });

            setChecking();
         });
      });





      function setChecking() {
         $('select[name="stage_no[]"]').change(function() {
            var used = new Set;
            $('.stage_no').each(function() {
               var reset = false;
               $('option', this).each(function() {
                  var hide = used.has($(this).text());
                  if (hide && $(this).is(':selected')) reset = true;
                  $(this).prop('hidden', hide);
                  var id = $(this).children(":selected").attr("id");
               });
               if (reset) $('option:not([hidden]):first', this).prop('selected', true);
               if ($('option:selected', this).text() != '--Select Stage Number--') {
                  used.add($('option:selected', this).text());
               }
            });
         }).trigger('change'); // run at load
      }

      $(document).ready(function() {
         var wrapper = $('#cash_approval_stages');
         var add_button1 = $("#addStg1");
         var x = 1;
         $(add_button1).click(function(e) {
            x++;
            $(wrapper).append(`<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2" id="append">
               <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                  <div class="form-row">
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="minamt">Minimum Amount</label><br>
                           <div class="input-group">
                              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                              <input type="hidden" name="cashstatus" id="cashstatus1" value="1">
                              <input type="number" class="form-control cashminamt" name="minamt[]" id="minamt${x}" autocomplete="off">
                           </div>
                           <div class="col-md-12" id="errorminamt${x}" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="maxamt_minamt${x}"></strong>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="maxamt">Maximum Amount</label><br>
                           <div class="input-group">
                              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                              <input type="number" step="0.01" class="form-control ClsUserName cashmaxamt" name="maxamt[]" id="maxamt${x}" onchange="blnscash(this.value,${x});cash_count(this.value,${x})" placeholder="₹ 0.00" autocomplete="off">
                           </div>
                           <div class="col-md-12" id="errormaxamt${x}" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="maxamt_msg${x}"></strong>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1" style="border: 3px double #1f5d4b; border-radius: 10px;">
                     <div class="form-row" id="newEmp${x}">
                        <!-- Stage Number -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="stage_no">Stage Number</label>
                              <input type="text" class="form-control cashstage_no" name="" id="" value="Final Stage" readonly>
                              <input type="hidden" class="form-control stage_no" name="cashstage_no${x}[]" id="cashstage_no" value="0">
                           </div>
                        </div>
                        <!-- Stage Name -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="cashstage_name">Stage Name</label>
                              <input type="text" name="cashaproval_stage${x}[]" id="cashstage_name${x}" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off">
                              <div class="col-md-12" id="casherrorstage${x}" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="cashestage${x}"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- Position -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn${x}" style="display: block;">
                           <div class="form-group">
                              <label for="abbr">Position</label>
                              <select class="form-control cashabbr select2" name="cashabbr${x}[]" id="cashabbr${x}" onchange="CashGetPos(this.value,${x})">
                                 <option value="">--- Select Position ---</option>
                                 <option value="BH">Business Unit Head</option>
                                 <option value="ZH">Zonal Head</option>
                                 <option value="DH">Department Head</option>
                                 <option value="VH">Vertical Head</option>
                                 <option value="PM">Project Manager</option>
                                 <option value="PI">Project Incharge</option>
                                 <option value="IN">Individual</option>
                                 <option value="RA">Reporting Authority</option>
                                 <option value="SM">Segment Manager</option>
                                 <option value="FM">Factory Manager</option>
                                 <option value="LM">Location Manager</option>
                                 <option value="OM">Organisation Manager</option>
                              </select>
                              <div class="col-md-12" id="casherrorabbr${x}" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="casheabbr${x}"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- Joint Position -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_jp_apvl_postn${x}" style="display:none;">
                           <div class="form-group">
                              <label for="">Approval Position</label>
                              <select class="form-control cashabbr select2" name="cash_abbrjp${x}1[]" multiple="multiple" id="cash_abbrjp${x}">
                                 <?php
                                 $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                                 $efq = mysqli_query($con, $eq);
                                 while ($egq = mysqli_fetch_object($efq)) {
                                 ?>
                                    <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?> </option>
                                 <?php } ?>
                              </select>
                              <div class="col-md-12" id="casherrorabbrjp${x}" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="casheabbrjp${x}"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- Approval Employee -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp${x}" style="display:none;">
                           <div class="form-group">
                              <label for="">Approval Employee</label>
                              <select class="form-control apprvemp select2" name="cashapprvemp${x}1[]" multiple="multiple" id="cashapprvempnm${x}">
                                 <?php
                                 $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                 $efq = mysqli_query($con, $eq);
                                 while ($egq = mysqli_fetch_object($efq)) {
                                 ?>
                                    <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                 <?php } ?>
                              </select>
                              <div class="col-md-12" id="casherrorapprvemp${x}" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="casheapprvemp${x}"></strong>
                              </div>
                              <div class="col-md-12" id="casherrorapprvempjp${x}" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="casheapprvempjp${x}"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- Status -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="">Status</label>
                              <textarea name="cashmessage${x}[]" id="cashmessage${x}" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                              <div class="col-md-12" id="cash_errormessage${x}" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="cash_emessage${x}"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- TAT -->
                        <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="tat">TAT</label>
                              <input type="number" min="1" name="cashtat${x}[]" id="cashtat${x}" class="form-control cashtat" placeholder="Days">
                              <div class="col-md-12" id="cash_errortat${x}" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="cash_etat${x}"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- Approval Type -->
                        <div class="col-lg-4 col-md-3 col-sm-6 col-xs-12" id="cash_apvl_type${x}">
                           <div class="form-group">
                              <label for="cash_apvl_type${x}" style="font-size: 13px;">Approval Type </label><br>
                              <input type="radio" name="cash_parallel[${x}]" id="cashNon_Parallel${x}" value="0" onclick="show_cash_apvltype('is_parallel[${x}]',${x},this.value);" checked><label for="cashNon_Parallel${x}">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel[${x}]" id="cashParallel${x}" value="1" onclick="show_cash_apvltype('is_parallel[${x}]',${x},this.value);" style="display:none;" disabled><label for="cashParallel${x}" id="cashlbParallel${x}" style="display:none;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel[${x}]" id="cashJoint_Parallel${x}" value="2" onclick="show_cash_apvltype('is_parallel[${x}]',${x},this.value);" disabled><label for="cashJoint_Parallel${x}">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel[${x}]" id="cashCommon_Parallel${x}" value="4" onclick="show_cash_apvltype('is_parallel[${x}]',${x},this.value);" style="display:none;" disabled><label for="cashCommon_Parallel${x}" style="display:none;">Common_Parallel</label>

                              <input type="hidden" id="cashparallelval${x}" value="0" name="cashis_parallel${x}[]">
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                     <div class="form-group text-center">
                        <label>Add Stage</label><br>
                        <button type="button" class="btn btn-primary" id="addEmp${x}">+</button>
                     </div>
                  </div>
               </div>
               <button class="btn btn-danger ml-1" id="rmv_stg1">X</button>
            </div>`);

            initSelect2Field('#cashapprvempnm' + x + ', #cash_abbrjp' + x + ', #cashabbr' + x);

            var wrap = $("#newEmp" + x);
            var add_btn = $("#addEmp" + x);
            var y = 1;
            $(add_btn).click(function(e) {
               y++;
               $(wrap).append(`
                  <div id="append3">
                     <!-- Stage Number -->
                     <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="aproval_stage">Stage Number</label>
                           <select name="cashstage_no${x}[]" id="cashstage_no" class="form-control cashstage_no${x}">
                              <option value="1">1st stage</option>
                              <option value="2">2nd stage</option>
                              <option value="3">3rd stage</option>
                              <option value="4">4th stage</option>
                              <option value="5">5th stage</option>
                              <option value="6">6th stage</option>
                              <option value="7">7th stage</option>
                              <option value="8">8th stage</option>
                              <option value="9">9th stage</option>
                              <option value="10">10th stage</option>
                           </select>
                           <div class="col-md-12" id="errorstageno1" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="estageno1"></strong>
                           </div>
                        </div>
                     </div>
                     <!-- Stage Name -->
                     <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="aproval_stage">Stage Name</label>
                           <input type="text" name="cashaproval_stage${x}[]" id="cashstage_name${x}${y}" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" required>
                           <div class="col-md-12" id="casherrorstage${x}${y}" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="cashestage${x}${y}"></strong>
                           </div>
                        </div>
                     </div>
                     <!-- Position -->
                     <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn${x}${y}" style="display: block;">
                        <div class="form-group">
                           <label for="abbr">Position</label>
                           <select class="form-control cashabbr select2" name="cashabbr${x}[]" id="cashabbr${x}${y}" onchange="CashGetPos(this.value,${x}${y})">
                              <option value="">--- Select Position ---</option>
                              <option value="BH">Business Unit Head</option>
                              <option value="ZH">Zonal Head</option>
                              <option value="DH">Department Head</option>
                              <option value="VH">Vertical Head</option>
                              <option value="PM">Project Manager</option>
                              <option value="PI">Project Incharge</option>
                              <option value="IN">Individual</option>
                              <option value="RA">Reporting Authority</option>
                              <option value="SM">Segment Manager</option>
                              <option value="FM">Factory Manager</option>
                              <option value="LM">Location Manager</option>
                              <option value="OM">Organisation Manager</option>
                           </select>
                           <div class="col-md-12" id="casherrorabbr${x}${y}" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="casheabbr${x}${y}"></strong>
                           </div>
                        </div>
                     </div>
                     <!-- Joint Position -->
                     <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_jp_apvl_postn${x}${y}" style="display:none;">
                        <div class="form-group">
                           <label for="">Approval Position</label>
                           <select class="form-control cashabbr select2" name="cash_abbrjp${x}${y}[]" multiple="multiple" id="cash_abbrjp${x}${y}">
                              <?php
                              $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                              $efq = mysqli_query($con, $eq);
                              while ($egq = mysqli_fetch_object($efq)) {
                              ?>
                                 <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?> </option>
                              <?php } ?>
                           </select>
                           <div class="col-md-12" id="casherrorabbrjp${x}${y}" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="casheabbrjp${x}${y}"></strong>
                           </div>
                        </div>
                     </div>
                     <!-- Approval Employee -->
                     <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp${x}${y}" style="display:none;">
                        <div class="form-group">
                           <label for="">Approval Employee</label>
                           <select class="form-control apprvemp select2" name="cashapprvemp${x}${y}[]" multiple="multiple" id="cashapprvempnm${x}${y}">
                              <?php
                              $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                              $efq = mysqli_query($con, $eq);
                              while ($egq = mysqli_fetch_object($efq)) {
                              ?>
                                 <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                              <?php } ?>
                           </select>
                           <div class="col-md-12" id="casherrorapprvemp${x}${y}" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="casheapprvemp${x}${y}"></strong>
                           </div>
                           <div class="col-md-12" id="casherrorapprvempjp${x}${y}" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="casheapprvempjp${x}${y}"></strong>
                           </div>
                        </div>
                     </div>
                     <!-- Status -->
                     <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="">Status</label>
                           <textarea name="cashmessage${x}[]" id="cashmessage${x}${y}" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                           <div class="col-md-12" id="cash_errormessage${x}${y}" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="cash_emessage${x}${y}"></strong>
                           </div>
                        </div>
                     </div>
                     <!-- TAT -->
                     <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="tat">TAT</label>
                           <input type="number" min="1" name="cashtat${x}[]" id="cashtat${x}${y}" class="form-control cashtat" placeholder="Days">
                           <div class="col-md-12" id="cash_errortat${x}${y}" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="cash_etat${x}${y}"></strong>
                           </div>
                        </div>
                     </div>
                     <!-- Approval Type -->
                     <div class="col-lg-4 col-md-3 col-sm-6 col-xs-12" id="cash_apvl_type${x}${y}">
                        <div class="form-group">
                           <label for="cash_apvl_type${x}${y}" style="font-size: 13px;">Approval Type </label><br>
                           <input type="radio" name="cash_parallel[${x}${y}]" id="cashNon_Parallel${x}${y}" value="0" onclick="show_cash_apvltype('is_parallel[${x}${y}]',${x}${y},this.value);" checked><label for="cashNon_Parallel${x}${y}">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                           <input type="radio" name="cash_parallel[${x}${y}]" id="cashParallel${x}${y}" value="1" onclick="show_cash_apvltype('is_parallel[${x}${y}]',${x}${y},this.value);" style="display:none;"><label for="cashParallel${x}${y}" id="cashlbParallel${x}${y}" style="display:none;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                           <input type="radio" name="cash_parallel[${x}${y}]" id="cashJoint_Parallel${x}${y}" value="2" onclick="show_cash_apvltype('is_parallel[${x}${y}]',${x}${y},this.value);"><label for="cashJoint_Parallel${x}${y}">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                           <input type="radio" name="cash_parallel[${x}${y}]" id="cashCommon_Parallel${x}${y}" value="4" onclick="show_cash_apvltype('is_parallel[${x}${y}]',${x}${y},this.value);"><label for="cashCommon_Parallel${x}${y}">Common_Parallel</label>
                           
                           <input type="hidden" id="cashparallelval${x}${y}" value="0" name="cashis_parallel${x}[]">
                        </div>
                     </div>
                     <button class="btn btn-danger btn-xs mt-3" id="rmv_under">X</button>
                  </div>
               `);
               initSelect2Field('#cashapprvempnm' + x + y + ', #cash_abbrjp' + x + y + ', #cashabbr' + x + y);
            });

            $(wrap).on("click", "#rmv_under", function(e) {
               $(this).parent('#append3').remove();
               y--;
            });
         });

         $(wrapper).on("click", "#rmv_stg1", function(e) {
            $(this).parent('#append').remove();
            x--;
         });
      });

      function setChecking(x) {
         $('select[name="cashstage_no[]"]').change(function() {
            var used = new Set;
            $('.cashstage_no').each(function() {
               var reset = false;
               $('option', this).each(function() {
                  var hide = used.has($(this).text());
                  if (hide && $(this).is(':selected')) reset = true;
                  $(this).prop('hidden', hide);
                  var id = $(this).children(":selected").attr("id");
               });
               if (reset) $('option:not([hidden]):first', this).prop('selected', true);
               if ($('option:selected', this).text() != '--Select Stage Number--') {
                  used.add($('option:selected', this).text());
               }
            });
         }).trigger('change'); // run at load
      }
      $(document).ready(function() {
         var max_fields = 5; //Maximum input boxes allowed
         var wrapper = $("#newEmp"); //Fields wrapper
         var add_button = $("#addEmp"); //Add button ID

         var x = 100; //initlal text box count

         var c = 1;

         $(add_button).click(function(e) { //on add input button click
            //  if(x < max_fields){
            x++; //text box increment

            c++;
            let idx = '1' + c;

            $(wrapper).append(`<div id="append_un">
                           <!-- Stage Number -->
                           <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="aproval_stage">Stage Number</label>
                                 <select name="cashstage_no1[]" id="cashstage_no` + idx + `"  class="form-control cashstage_no1">
                                    <option value="1">1st stage</option>
                                    <option value="2">2nd stage</option>
                                    <option value="3">3rd stage</option>
                                    <option value="4">4th stage</option>
                                    <option value="5">5th stage</option>
                                    <option value="6">6th stage</option>
                                    <option value="7">7th stage</option>
                                    <option value="8">8th stage</option>
                                    <option value="9">9th stage</option>
                                    <option value="10">10th stage</option>
                                 </select>
                                 <div class="col-md-12" id="errorstageno1" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="estageno1"></strong>
                                 </div>
                              </div>
                           </div>
                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                       <div class="form-group">
                          <label for="aproval_stage">Stage Name</label>
                          <input type="text" name="cashaproval_stage1[]" id="cashstage_name` + idx + `" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off">
                           <input type="hidden" name="cashis_fixed1[]" id="cashis_fixed1" value="0">
                          <div class="col-md-12" id="casherrorstage` + idx + `" style="display:none;" align="center">
                             <strong style="color:red;font-size: 12px;" id="cashestage` + idx + `"></strong>
                          </div>
                       </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn` + idx + `" style="display: block;">
                       <div class="form-group">
                          <label for="abbr">Postion</label>
                          <select class="form-control cashabbr select2" name="cashabbr1[]" id="cashabbr` + idx + `" onchange="CashGetPos(this.value,` + idx + `)">
                             <option value="">--- Select Postion ---</option>
                             <option value="BH">Business Unit Head</option>
                             <option value="ZH">Zonal Head</option>
                             <option value="DH">Department Head</option>
                             <option value="VH">Vertical Head</option>
                             <option value="PM">Project Manager</option>
                             <option value="PI">Project Incharge</option>
                             <option value="IN">Individual</option>
                             <option value="RA">Reporting Authority</option>
                              <option value="SM">Segment Manager</option>
                              <option value="FM">Factory Manager</option>
                                                   <option value="LM">Location Manager</option>
                                                   <option value="OM">Organisation Manager</option>
                          </select>
                          <div class="col-md-12" id="casherrorabbr` + idx + `" style="display:none;" align="center">
                             <strong style="color:red;font-size: 12px;" id="casheabbr` + idx + `"></strong>
                          </div>
                       </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="cash_jp_apvl_postn` + idx + `" style="display:none;">
                        <div class="form-group">
                           <label for="">Approval Postion</label>
                           <select class="form-control abbr select2" name="cash_abbrjp` + idx + `[]" multiple="multiple" id="cash_abbrjp` + idx + `">
                              <?php
                              $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                              $efq = mysqli_query($con, $eq);
                              while ($egq = mysqli_fetch_object($efq)) {
                              ?>
                                 <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?> </option>
                              <?php } ?>
                           </select>
                              <div class="col-md-12" id="casherrorabbrjp` + idx + `" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="casheabbrjp` + idx + `"></strong>
                              </div>
                        </div>
                     </div>
                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp` + idx + `" style="display:none;">
                       <div class="form-group">
                          <label for="">Approval Employee</label>
                           <!-- 03.04.2023 -->
                          <select class="form-control apprvemp select2" name="cashapprvemp` + idx + `[]" multiple="multiple" id="cashapprvempnm` + idx + `" required>
                             <?php
                              $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                              $efq = mysqli_query($con, $eq);
                              while ($egq = mysqli_fetch_object($efq)) {
                              ?>
                             <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                             <?php } ?>
                          </select>
                          <div class="col-md-12" id="casherrorapprvemp` + idx + `" style="display:none;" align="center">
                             <strong style="color:red;font-size: 12px;" id="casheapprvemp` + idx + `"></strong>
                          </div>
                          <div class="col-md-12" id="casherrorapprvempjp` + idx + `" style="display:none;" align="center">
                             <strong style="color:red;font-size: 12px;" id="casheapprvempjp` + idx + `"></strong>
                          </div>
                       </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                       <div class="form-group">
                          <label for="">Status</label>
                          <textarea name="cashmessage1[]" id="cashmessage` + idx + `" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                          <div class="col-md-12" id="cash_errormessage` + idx + `" style="display:none;" align="center">
                             <strong style="color:red;font-size: 12px;" id="cash_emessage` + idx + `"></strong>
                          </div>
                       </div>
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                       <div class="form-group">
                          <label for="tat">TAT</label>
                          <input type="number" min="1" name="cashtat1[]" id="cashtat` + idx + `" class="form-control cashtat" placeholder="Days">
                          <div class="col-md-12" id="cash_errortat` + idx + `" style="display:none;" align="center">
                             <strong style="color:red;font-size: 12px;" id="cash_etat` + idx + `"></strong>
                          </div>
                       </div>
                    </div>
                     <!-- Approval Type -->
                     <div class="col-lg-4 col-md-3 col-sm-6 col-xs-12" id="cash_apvl_type${idx}">
                        <div class="form-group">
                           <label for="cash_apvl_type${idx}" style="font-size: 13px;">Approval Type </label><br>
                           <input type="radio" name="cash_parallel[${idx}]" id="cashNon_Parallel${idx}" value="0" onclick="show_cash_apvltype('is_parallel[${idx}]',${idx},this.value);" checked><label for="cashNon_Parallel${idx}">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                           <input type="radio" name="cash_parallel[${idx}]" id="cashParallel${idx}" value="1" onclick="show_cash_apvltype('is_parallel[${idx}]',${idx},this.value);" style="display:none;"><label for="cashParallel${idx}" id="cashlbParallel${idx}" style="display:none;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                           <input type="radio" name="cash_parallel[${idx}]" id="cashJoint_Parallel${idx}" value="2" onclick="show_cash_apvltype('is_parallel[${idx}]',${idx},this.value);"><label for="cashJoint_Parallel${idx}">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                           <input type="radio" name="cash_parallel[${idx}]" id="cashCommon_Parallel${idx}" value="4" onclick="show_cash_apvltype('is_parallel[${idx}]',${idx},this.value);"><label for="cashCommon_Parallel${idx}">Common_Parallel</label>

                           <input type="hidden" id="cashparallelval${idx}" value="0" name="cashis_parallel1[]">
                        </div>
                     </div>
                    <button class="btn btn-danger btn-xs mt-3 mb-1" id="rmv_list">X</button>
                  `);
            //  }
            initSelect2Field('#cashapprvempnm' + idx + ', #cash_abbrjp' + idx + ', #cashabbr' + idx);


            setChecking();
         });

         $(wrapper).on("click", "#rmv_list", function(e) { //user click on remove text
            $(this).parent('#append_un').remove();
            x--;
         });

         function setChecking() {
            $('select[name="cashstage_no1[]"]').change(function() {
               var used = new Set;
               $('.cashstage_no1').each(function() {
                  var reset = false;
                  $('option', this).each(function() {
                     var hide = used.has($(this).text());
                     if (hide && $(this).is(':selected')) reset = true;
                     $(this).prop('hidden', hide);
                     var id = $(this).children(":selected").attr("id");
                  });
                  if (reset) $('option:not([hidden]):first', this).prop('selected', true);
                  if ($('option:selected', this).text() != '--Select Stage Number--') {
                     used.add($('option:selected', this).text());
                  }
               });
            }).trigger('change'); // run at load
         }

      });
   </script>
</head>

<body>
   <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php require_once('../header.php'); // include Header Portion
         ?>
         <?php require_once('../menu.php');  // include Menu Portion
         ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="alert-success p-3 fw-bolder">Implementation of Module Approval Matrix</h4>
               </div>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                  <button onClick='javascript:location.href="approval_matrix.php"' class="btn btn-warning btn-xs">Back</button>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <center>
                     <span>
                        <?php if (isset($_GET['existmsg'])) { ?>
                           <script>
                              swal.fire({
                                 title: "Saved Successfully",
                                 text: "You clicked the button!",
                                 icon: "success"
                              });
                           </script>
                        <?php } ?>
                     </span>
                  </center>
                  <form name="form" method="post" class="forms-sample" id="form">
                     <h5 style="color: #18a0a0;" class="fw-bolder border-bottom">Module Details</h5>
                     <div class="form-row">
                        <!-- module -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="module">Select Module</label>
                              <select class="form-control select2" name="module" id="module">
                                 <option value="">--Select--</option>
                                 <?php
                                 $module1 = mysqli_query($con, "SELECT * FROM master_menu WHERE parent_id = '0' AND active_status = '1' ORDER BY menu_nme");
                                 while ($rowmodule = mysqli_fetch_object($module1)) {
                                    echo "<option value='" . $rowmodule->id . "'>" . $rowmodule->menu_nme . "</option>";
                                 }
                                 ?>
                              </select>
                              <div class="col-md-12" id="errormodule" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="emodule"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- sub_module -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="sub_module">Select Next Module</label>
                              <select class="form-control select2" name="sub_module" id="sub_module">
                                 <option value="">--Select--</option>
                              </select>
                              <div class="col-md-12" id="errorsub_module" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="sub_modulemsg"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- 2s_sub_module -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="display:none;" id="ssubmodule">
                           <div class="form-group">
                              <label for="s_sub_module">Select Sub Sub Module</label>
                              <select class="form-control select2" name="s_sub_module" id="s_sub_module">
                                 <option value="">--Select--</option>
                              </select>
                              <div class="col-md-12" id="errorssubmodule" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="ssubmodulemsg"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- 3s_sub_module -->
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="3submodule">
                           <div class="form-group">
                              <label for="pname">Select Next Sub Module</label>
                              <select class="form-control select2" name="3s_sub_module" id="3s_sub_module">
                                 <option value="">---Select---</option>
                              </select>
                              <div class="col-md-12" id="error3submodule" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="3submodulemsg"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- 4s_sub_module -->
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="4submodule">
                           <div class="form-group">
                              <label for="pname">Select Next Sub Module</label>
                              <select class="form-control select2" name="4s_sub_module" id="4s_sub_module">
                                 <option value="">--Select--</option>
                              </select>
                              <div class="col-md-12" id="error4submodule" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 12px;" id="4submodulemsg"></strong>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="adr" style="font-size: 13px;">Auditor Required ? </label><br>
                              <input type="radio" onclick="showauditor(this.value);" id="adr_yes" name="adr" value="1"><label for="adr_yes">YES</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" onclick="showauditor(this.value);" id="adr_no" name="adr" value="0" checked><label for="adr_no" checked>NO</label>
                              <div id="erroradr" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 11px;" id="adr_msg"></strong>
                              </div>
                           </div>
                        </div>
                        <div id="priority" style="display:none;" class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="prior" style="font-size: 13px;">Audit Priority:</label><br>
                              <input type="radio" id="high" name="priority_req" value="1"><label for="high">High</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" id="medium" name="priority_req" value="2"><label for="medium">Medium</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" id="low" name="priority_req" value="3" checked><label for="low">Low</label>&nbsp;
                              <div id="errorprior" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 11px;" id="prior_msg"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="stg" style="font-size: 13px;">Required One Stage After Final ? </label><br>
                              <input type="radio" id="stg_yes" name="stg" value="1"><label for="stg_yes">YES</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" id="stg_no" name="stg" value="0" checked><label for="stg_no">NO</label>
                              <div id="errorstg" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 11px;" id="stg_msg"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="fin_sts" style="font-size: 13px;">Financial Status ? </label><br>
                              <input type="radio" name="fin_sts" value="1" onclick="showstage();"><label for="fin_sts_y">YES</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="fin_sts" value="0" onclick="showstage();"><label for="fin_sts_n">NO</label>
                              <div id="errorfin_sts" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 11px;" id="fin_sts_msg"></strong>
                              </div>
                           </div>
                        </div>
                        <div id="cash_range" style="display:none;" class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="cash_range_req" style="font-size: 13px;">Cash Range Status ? </label><br>
                              <input type="hidden" id="cash_range_value" name="cash_range_value" value="">
                              <input type="radio" id="cr_yes" name="cash_range_req" value="1" onclick="showcashstage();"><label for="cr_yes">YES</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" id="cr_no" name="cash_range_req" value="0" onclick="showcashstage();"><label for="cr_no">NO</label>
                              <div id="errorcsh_range" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 11px;" id="csh_range_msg"></strong>
                              </div>
                           </div>
                        </div>
                        <div id="err_aprvl_message" class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="aprvl_message" style="font-size: 13px;">Message </label><br>
                              <textarea class="form-control" name="aprvl_message" id="aprvl_message" style="resize: none;" rows="4" required="" placeholder="Mention briefly why you want to Add/Remove This."></textarea>
                              <div id="erroraprvl_msg" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 11px;" id="aprvl_msg"></strong>
                              </div>
                           </div>
                        </div>
                     </div>

                     <div id="approval_stages" style="display:none;">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                           <?php if (!isset($_GET['id'])) { ?>
                              <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2" style="border: 3px double #1f5d4b; border-radius: 10px;">
                                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                                    <h5 class="text-danger fw-bolder">Fixed For Final Approval(Last Stage)</h5>
                                    <div class="form-row">
                                       <!-- Stage Number -->
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="stage_no">Stage Number</label>
                                             <input type="text" class="form-control stage_no" name="" id="" value="Final Stage" readonly>
                                             <input type="hidden" class="form-control stage_no" name="stage_no[]" id="stage_no" value="0">
                                          </div>
                                       </div>
                                       <!-- Stage Name -->
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="aproval_stage">Stage Name</label>
                                             <input type="hidden" name="incid[]" id="incid" value="1">
                                             <input type="hidden" name="is_fixed[]" id="is_fixed1" value="1">
                                             <input type="hidden" name="status" id="status" value="1">
                                             <input type="text" name="aproval_stage[]" id="stage_name1" class="form-control aproval_stage" placeholder="Stage Name" autocomplete="off">
                                             <div class="col-md-12" id="errorstage1" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="estage1"></strong>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- Postion -->
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="apvl_postn1" style="display: block;">
                                          <div class="form-group">
                                             <label for="abbr">Position</label>
                                             <select class="form-control abbr select2" name="abbr[]" id="abbr1" onchange="GetPos(this.value,1)">
                                                <option value="">--- Select Position ---</option>
                                                <option value="BH">Business Unit Head</option>
                                                <option value="ZH">Zonal Head</option>
                                                <option value="DH">Department Head</option>
                                                <option value="VH">Vertical Head</option>
                                                <option value="PM">Project Manager</option>
                                                <option value="PI">Project Incharge</option>
                                                <option value="IN">Individual</option>
                                                <option value="RA">Reporting Authority</option>
                                                <option value="SM">Segment Manager</option>
                                                <option value="FM">Factory Manager</option>
                                                <option value="LM">Location Manager</option>
                                                <option value="OM">Organisation Manager</option>
                                             </select>
                                             <div class="col-md-12" id="errorabbr1" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="eabbr1"></strong>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="jp_apvl_postn1" style="display:none;">
                                          <div class="form-group">
                                             <label for="">Approval Postion</label>
                                             <select class="form-control abbr select2" name="abbrjp1[]" multiple="multiple" id="abbrjp1">
                                                <option value="">--- Select Joint Position ---</option>
                                                <?php
                                                $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                                                $efq = mysqli_query($con, $eq);
                                                while ($egq = mysqli_fetch_object($efq)) {
                                                ?>
                                                   <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?> </option>
                                                <?php } ?>
                                             </select>
                                             <div class="col-md-12" id="errorabbrjp1" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="eabbrjp1"></strong>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- Approval employee -->
                                       <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="apprvemp1" style="display:none;">
                                          <div class="form-group">
                                             <label for="">Approval Employee</label>
                                             <select class="form-control apprvemp select2" name="apprvemp1[]" multiple="multiple" id="apprvempnm1">

                                                <option value="">--- Select Employee ---</option>
                                                <?php
                                                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                                $efq = mysqli_query($con, $eq);
                                                while ($egq = mysqli_fetch_object($efq)) {
                                                ?>
                                                   <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                                <?php } ?>
                                             </select>
                                             <div class="col-md-12" id="errorapprvemp1" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="eapprvemp1"></strong>
                                             </div>
                                             <div class="col-md-12" id="errorapprvempjp1" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="eapprvempjp1"></strong>
                                             </div>
                                          </div>
                                       </div>

                                       <!-- Status -->
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="">Status</label>
                                             <textarea name="message[]" id="message1" class="form-control message" rows="1" placeholder="Enter Remark"></textarea>
                                             <div class="col-md-12" id="errormessage1" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="emessage1"></strong>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- TAT -->
                                       <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="tat">TAT</label>
                                             <input type="number" min="1" name="tat[]" id="tat1" class="form-control tat" placeholder="Days">
                                             <div class="col-md-12" id="errortat1" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="etat1"></strong>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12" id="seqnc1" style="display:none;">
                                          <div class="col-lg-2">
                                             <label>Add Group</label><br>
                                             <button type="button" class="btn btn-primary addGrp" id="addGrp" onclick="showSeqncDiv(1)"><strong>+</strong></button>
                                          </div>

                                       </div>
                                    </div>


                                    <!-- TAT -->
                                    <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12" id="apvl_type1">
                                       <div class="form-group">
                                          <label for="apvl_type1" style="font-size: 13px;">Approval Type </label><br>
                                          <input type="radio" name="parallel[1]" id="Non_Parallel1" value="0" onclick="show_apvltype('is_parallel[1]',1,this.value);" checked><label for="Non_Parallel1">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                          <input type="radio" name="parallel[1]" id="Parallel1" value="1" onclick="show_apvltype('is_parallel[1]',1,this.value);" style="display:none;" disabled><label for="Parallel1" id="lbParallel1" style="display:none;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                          <input type="radio" name="parallel[1]" id="Joint_Parallel1" value="2" onclick="show_apvltype('is_parallel[1]',1,this.value);" style="display:none;"><label for="Joint_Parallel1" style="display:none;">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                          <input type="radio" name="parallel[1]" id="Sequence_Parallel1" value="3" onclick="show_apvltype('is_parallel[1]',1,this.value);" style="display:none;"><label for="Sequence_Parallel1" style="display:none;">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                          <input type="radio" name="parallel[1]" id="Common_Parallel1" value="4" onclick="show_apvltype('is_parallel[1]',1,this.value);" style="display:none;" disabled><label for="Common_Parallel1" style="display:none;">Common_Parallel</label>
                                          <input type="hidden" id="parallelval1" value="0" name="is_parallel[]">
                                       </div>
                                    </div>

                                 </div>
                              </div>
                              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 mt-4" id="">
                                 <div class="form-group">
                                    <label>Add Stage</label><br>
                                    <button type="button" class="btn btn-primary" id="addStg"><strong>+</strong></button>
                                 </div>
                              </div>
                        </div>

                     <?php } ?>


                     </div>
               </div>


               <div id="cash_approval_stages" style="display:none;">
                  <h5 style="color: #18a0a0;" class="fw-bolder">Approval Stages</h5>
                  <!-- Min Max range -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                     <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                        <!-- <h5>Approval In Financial With Cash Range( <strong class="text-danger">Final approval and it is fixed</strong> )</h5> -->
                        <div class="form-row">
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="minamt">Minimum Amount</label><br>
                                 <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="hidden" name="cashis_fixed[]" id="cashis_fixed1" value="1">
                                    <input type="hidden" name="cashstatus" id="cashstatus" value="1">
                                    <input type="number" class="form-control cashminamt" name="minamt[]" id="minamt1" value="0.00" autocomplete="off">
                                 </div>
                                 <div class="col-md-12" id="errorminamt1" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="maxamt_minamt1"></strong>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="maxamt">Maximum Amount</label><br>
                                 <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="number" step="0.01" class="form-control ClsUserName cashmaxamt" name="maxamt[]" id="maxamt1" onchange="blnscash(this.value,1);cash_count(this.value,1)" placeholder="₹ 0.00" autocomplete="off" required>
                                 </div>
                                 <div class="col-md-12" id="errormaxamt1" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="maxamt_msg1"></strong>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">

                           <?php if (!isset($_GET['id'])) { ?>
                              <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1" style="border: 3px double #1f5d4b; border-radius: 10px;">
                                 <div class="form-row" id="newEmp">
                                    <!-- Stage Number -->
                                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="stage_no">Stage Number</label>
                                          <input type="text" class="form-control cashstage_no" name="" id="" value="Final Stage" readonly>
                                          <input type="hidden" class="form-control stage_no" name="cashstage_no1[]" id="cashstage_no" value="0">
                                       </div>
                                    </div>
                                    <!-- Stage Name -->
                                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="aproval_stage">Stage Name</label>
                                          <input type="text" name="cashaproval_stage1[]" id="cashstage_name1" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" required>
                                          <div class="col-md-12" id="casherrorstage1" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 12px;" id="cashestage1"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- Position -->
                                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn1" style="display: block;">
                                       <div class="form-group">
                                          <label for="abbr">Position</label>
                                          <select class="form-control cashabbr select2" name="cashabbr1[]" id="cashabbr1" onchange="CashGetPos(this.value,1)" required>
                                             <option value="">--- Select Position ---</option>
                                             <option value="BH">Business Unit Head</option>
                                             <option value="ZH">Zonal Head</option>
                                             <option value="DH">Department Head</option>
                                             <option value="VH">Vertical Head</option>
                                             <option value="PM">Project Manager</option>
                                             <option value="PI">Project Incharge</option>
                                             <option value="IN">Individual</option>
                                             <option value="RA">Reporting Authority</option>
                                             <option value="SM">Segment Manager</option>
                                             <option value="FM">Factory Manager</option>
                                             <option value="LM">Location Manager</option>
                                             <option value="OM">Organisation Manager</option>
                                          </select>
                                          <div class="col-md-12" id="casherrorabbr1" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 12px;" id="casheabbr1"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- Joint Position -->
                                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_jp_apvl_postn1" style="display:none;">
                                       <div class="form-group">
                                          <label for="">Approval Position</label>
                                          <select class="form-control cashabbr select2" name="cash_abbrjp11[]" multiple="multiple" id="cash_abbrjp1">
                                             <?php
                                             $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                                             $efq = mysqli_query($con, $eq);
                                             while ($egq = mysqli_fetch_object($efq)) {
                                             ?>
                                                <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?> </option>
                                             <?php } ?>
                                          </select>
                                          <div class="col-md-12" id="casherrorabbrjp1" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 12px;" id="casheabbrjp1"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- Approval Employee -->
                                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp1" style="display:none;">
                                       <div class="form-group">
                                          <label for="">Approval Employee</label>
                                          <select class="form-control apprvemp select2" name="cashapprvemp11[]" multiple="multiple" id="cashapprvempnm1">
                                             <?php
                                             $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                             $efq = mysqli_query($con, $eq);
                                             while ($egq = mysqli_fetch_object($efq)) {
                                             ?>
                                                <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                             <?php } ?>
                                          </select>
                                          <div class="col-md-12" id="casherrorapprvemp1" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 12px;" id="casheapprvemp1"></strong>
                                          </div>
                                          <div class="col-md-12" id="casherrorapprvempjp1" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 12px;" id="casheapprvempjp1"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- Status -->
                                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="">Status</label>
                                          <textarea name="cashmessage1[]" id="cashmessage1" class="form-control cashmessage" rows="1" placeholder="Enter Remark" required></textarea>
                                          <div class="col-md-12" id="cash_errormessage1" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 12px;" id="cash_emessage1"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- TAT -->
                                    <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="tat">TAT</label>
                                          <input type="number" min="1" name="cashtat1[]" id="cashtat1" class="form-control cashtat" placeholder="Days" required>
                                          <div class="col-md-12" id="cash_errortat1" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 12px;" id="cash_etat1"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- Approval Type -->
                                    <div class="col-lg-4 col-md-3 col-sm-6 col-xs-12" id="cash_apvl_type1">
                                       <div class="form-group">
                                          <label for="cash_apvl_type1" style="font-size: 13px;">Approval Type </label><br>
                                          <input type="radio" name="cash_parallel[1]" id="cashNon_Parallel1" value="0" onclick="show_cash_apvltype('is_parallel[1]',1,this.value);" checked><label for="cashNon_Parallel1">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                          <input type="radio" name="cash_parallel[1]" id="cashParallel1" value="1" onclick="show_cash_apvltype('is_parallel[1]',1,this.value);" style="display:none;" disabled><label for="cashParallel1" id="cashlbParallel1" style="display:none;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                          <input type="radio" name="cash_parallel[1]" id="cashJoint_Parallel1" value="2" onclick="show_cash_apvltype('is_parallel[1]',1,this.value);" style="display:none;" disabled><label for="cashJoint_Parallel1" style="display:none;">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                          <input type="radio" name="cash_parallel[1]" id="cashCommon_Parallel1" value="4" onclick="show_cash_apvltype('is_parallel[1]',1,this.value);" style="display:none;" disabled><label for="cashCommon_Parallel1" style="display:none;">Common_Parallel</label>
                                          <!-- <input type="radio" name="cash_parallel[1]" id="cashSequence_Parallel1" value="3" onclick="show_cash_apvltype('is_parallel[1]',1,this.value);" disabled><label for="cashSequence_Parallel1">Sequence_Parallel</label> -->
                                          <input type="hidden" id="cashparallelval1" value="0" name="cashis_parallel1[]">
                                       </div>
                                    </div>
                                 </div>
                              </div>

                           <?php } ?>
                           <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                              <div class="form-group text-center">
                                 <label>Add Stage</label><br>
                                 <button type="button" class="btn btn-primary" id="addEmp">+</button>
                              </div>
                           </div>
                        </div>
                     </div>

                     <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                        <div class="form-group">
                           <button type="button" class="btn btn-primary" id="addStg1">+</button>
                        </div>
                     </div>
                  </div>
               </div>

               <!-- Action Buttons -->
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                     <button type="button" id="submit_button" class="btn btn-success btn-sm" onclick="validate()">SUBMIT</button>
                     <a href="approval_matrix_form.php" class="btn btn-info btn-sm">RESET</a>
                  </div>
               </div>
               </form>
            </div>
      </div>
      </section>
   </div>
   <!-- //.page-wrapper -->
   <?php require_once('../footer.php'); ?>
   </div>
   <!-- //.wrapper -->
   <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
   <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
</body>

</html>