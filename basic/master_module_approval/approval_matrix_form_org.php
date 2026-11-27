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
   <script type="text/javascript">
      $(document).ready(function() {
         startclock();
         $('#module,#sub_module,#s_sub_module,#3s_sub_module,#4s_sub_module,#apprvempnm1,#cashapprvempnm1,#organisation').select2();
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

         $("#is_parallel1").change(function() {
            if (this.checked) {
               $("#parallelval1").val('1');
            } else {
               $("#parallelval1").val('0');
            }
         });

         $("#cashis_parallel1").change(function() {
            if (this.checked) {
               $("#cashparallelval1").val('1');
            } else {
               $("#cashparallelval1").val('0');
            }
         });
         //   $(function() {
         //      $("#datetimepicker1, #crdatetimepicker1").datetimepicker({
         //      format: 'hh:mm:ss',
         //      defaultDate: moment(),
         //      sideBySide: true
         //      });
         //   });
      });

      function showstage() {
         var finanacestatus = document.querySelector('input[name="fin_sts"]:checked').value;
         if (finanacestatus == '1') {
            $("#cash_range").show();
            $("#approval_stages").hide();
            $("#cash_approval_stages").hide();
         } else if (finanacestatus == '0') {
            $("#cash_range").hide();
            $("#approval_stages").show();
            $("#cash_approval_stages").hide();
         }
      }

      function showcashstage() {
         var finanacestatus = document.querySelector('input[name="fin_sts"]:checked').value;
         var cashstatus = document.querySelector('input[name="cash_range_req"]:checked').value;
         if (finanacestatus == '1' && cashstatus == '1') {
            $("#cash_approval_stages").show();
            $("#approval_stages").hide();
         } else if (finanacestatus == '1' && cashstatus == '0') {
            $("#approval_stages").show();
            $("#cash_approval_stages").hide();
         }
      }

      function validate() {
         var organisation = $("#organisation").val();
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
         var cashunder_Postion = document.querySelectorAll('[id^=cashabbr]');
         var cashunder_cashmessage = document.querySelectorAll('[id^=cashmessage]');
         var cashunder_cashtat = document.querySelectorAll('[id^=cashtat]');
         var cashunder_emp = document.querySelectorAll('[id^=cashapprvempnm]');
         if (organisation == '') {
            $("#organisation").css("border", "2px solid #ec1313");
            $("#organisation").focus();
            $('#eorganisation').html(" Select Any Organisation !");
            $('#errororganisation').show().delay(6000).fadeOut();
            return false;
         } else if (mainmodule == '') {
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
         } else if (fin_sts == '0' || (csh_range == '0' && fin_sts == '1')) {
            for (let i = 1; i <= total; i++) {
               if ($("#stage_name" + i).val() == '') {
                  $("#stage_name" + i).css("border", "2px solid #ec1313");
                  $('#estage' + i).html("Stage Name Should Fillup");
                  $('#errorstage' + i).show().delay(6000).fadeOut();
                  return false;
               } else if ($("#abbr" + i).val() == '') {
                  $("#abbr" + i).css("border", "2px solid #ec1313");
                  $('#eabbr' + i).html("Select Postion");
                  $('#errorabbr' + i).show().delay(6000).fadeOut();
                  return false;
               } else if (($("#abbr" + i).val() == 'IN') && ($("#apprvempnm" + i).val() == null)) {
                  $("#apprvemp" + i).css("border", "2px solid #ec1313");
                  $('#eapprvemp' + i).html("Employ Name Should be Requerd");
                  $('#errorapprvemp' + i).show().delay(6000).fadeOut();
                  return false;
               } else if ($("#message" + i).val() == '') {
                  $("#message" + i).css("border", "2px solid #ec1313");
                  $('#emessage' + i).html("Remark value should be fill up");
                  $('#errormessage' + i).show().delay(6000).fadeOut();
                  return false;
               } else if ($("#tat" + i).val() == '') {
                  $("#tat" + i).css("border", "2px solid #ec1313");
                  $('#etat' + i).html("TAT value should be fill up");
                  $('#errortat' + i).show().delay(6000).fadeOut();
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
            for (let i = 1; i <= cash_range_total; i++) {
               if ($("#minamt" + i).val() == '') {
                  $("#minamt" + i).css("border", "2px solid #ec1313");
                  $('#maxamt_minamt' + i).html("Minimum Amount Should Fillup");
                  $('#errorminamt' + i).show().delay(6000).fadeOut();
                  return false;
               } else if ($("#maxamt" + i).val() == '') {
                  $("#maxamt" + i).css("border", "2px solid #ec1313");
                  $('#maxamt_msg' + i).html("Maximum Amount Should Fillup");
                  $('#errormaxamt' + i).show().delay(6000).fadeOut();
                  return false;
               }
            }
            for (let i = 1; i <= cash_range_under_total; i++) {
               if ($("#cashstage_name" + i).val() == '') {
                  $("#cashstage_name" + i).css("border", "2px solid #ec1313");
                  $('#estage' + i).html("Stage Should Fillup");
                  $('#errorstage' + i).show().delay(6000).fadeOut();
                  return false;
               } else if ($("#cashabbr" + i).val() == '') {
                  $("#cashabbr" + i).css("border", "2px solid #ec1313");
                  $('#eabbr' + i).html("Postion Should Select");
                  $('#errorabbr' + i).show().delay(6000).fadeOut();
                  return false;
               } else if ($("#cashmessage" + i).val() == '') {
                  $("#cashmessage" + i).css("border", "2px solid #ec1313");
                  $('#errormessage' + i).html("Status Should Select");
                  $('#emessage' + i).show().delay(6000).fadeOut();
                  return false;
               } else if ($("#cashtat" + i).val() == '') {
                  $("#cashtat" + i).css("border", "2px solid #ec1313");
                  $('#errortat' + i).html("Status Should Select");
                  $('#etat' + i).show().delay(6000).fadeOut();
                  return false;
               } else if (($("#cashabbr" + i).val() == 'IN') && ($("#cashapprvempnm" + i).val() == null)) {
                  $("#cashapprvempnm" + i).css("border", "2px solid #ec1313");
                  $('#casheapprvemp' + i).html("Employ Name Should be Requerd");
                  $('#casherrorapprvemp' + i).show().delay(6000).fadeOut();
                  return false;
               }
            }
            for (let i = 0; i < cashunder_stagename.length; i++) {
               if ($(cashunder_stagename[i]).val() == '') {
                  $(cashunder_stagename[i]).css("border", "2px solid #ec1313");
                  alert("All Stage Name Requer");
                  return false;
               }
            }
            for (let i = 0; i < cashunder_Postion.length; i++) {
               if ($(cashunder_Postion[i]).val() == '') {
                  $(cashunder_Postion[i]).css("border", "2px solid #ec1313");
                  alert("Select All Position");
                  return false;
               }
            }
            for (let i = 0; i < cashunder_cashmessage.length; i++) {
               if ($(cashunder_cashmessage[i]).val() == '') {
                  $(cashunder_cashmessage[i]).css("border", "2px solid #ec1313");
                  alert("All Status Requered");
                  return false;
               }
            }
            for (let i = 0; i < cashunder_cashtat.length; i++) {
               if ($(cashunder_cashtat[i]).val() == '') {
                  $(cashunder_cashtat[i]).css("border", "2px solid #ec1313");
                  alert("All TAT Requered");
                  return false;
               }
            }
            for (let i = j = 0; i < cashunder_Postion.length && j < cashunder_emp.length; i++, j++) {
               if (($(cashunder_Postion[i]).val() == 'IN') && ($(cashunder_emp[j]).val() == null)) {
                  $(cashunder_Postion[i]).css("border", "2px solid #ec1313");
                  alert("Select Employ's Requered");
                  return false;
               }
            }
            $.ajax({
               url: "approval_submit.php",
               data: $('#form').serialize(),
               type: 'POST',
               success: function(response) { //alert (response);
                  // alert(response);
                  // window.location = "approval_matrix.php?message_submit=" + response;
                  if (response == 1) {
                  alert('Successfully added');
                  document.location = "approval_matrix.php?message_submit=" + response;
                  } else if (response == 0) {
                  alert('Please Try Again');
                  location.reload();
                  } else if (response == 2) {
                  alert('The stage number is not in a sequence');
                  location.reload();
                  }else if (response == 3) {
                  alert('Duplicate position not allowed');
                  location.reload();
                  }
               }
            });
         }
      }

      function GetPos(posval, incid) { //get designation details on change of abbrv. in finance
         var abbr = posval;
         var parmeter = 'getposition';

         if (abbr == 'IN') {
            $('#apprvemp' + incid).show();
            $('#paralleldiv' + incid).show();
         } else {
            $('#apprvemp' + incid).hide();
            $('#paralleldiv' + incid).hide();
         }
      }

      function CashGetPos(posval, incid) { //get designation details on change of abbrv. in finance
         var abbr = posval;
         var parmeter = 'getposition';

         if (abbr == 'IN') {
            $('#cashapprvemp' + incid).show();
            $('#cashparalleldiv' + incid).show();
            //  $('#cashapprvempnm'+incid).select2();
         } else {
            $('#cashapprvemp' + incid).hide();
            $('#cashparalleldiv' + incid).hide();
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

      function CashGetHeadName(headdval, incid) { //get head details on change of designation in finance
         var designated = headdval;
         var abbr = $("#cashabbr" + incid).val();
         var parmeter = 'gethead';
         $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_module_approval/ajax.php",
            data: {
               abbr: abbr,
               designated: designated,
               parmeter: parmeter
            },
            type: 'POST',
            success: function(response) {
               response = JSON.parse(response);
               $("#cashapprover" + incid).html("<option value=''>---NA---</option>");
               $("#cashapprover" + incid).val(response.empname);
               $("#cashhead_id" + incid).val(response.empid);
            }
         });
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
            $(wrapper).append(`<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 mb-2" id="append2">
                           <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                              <div class="col-lg-12 col-md-12 col-sm-12 p-0 pt-1" style="margin-top: 10px;">
                                    <div class="form-row">
                                       <!-- Stage Number -->
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="aproval_stage">Stage Number</label>
                                             <select name="stage_no[]" id="stage_no"  class="form-control stage_no">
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
                                          <div class="form-group"><label for="aproval_stage">Stage Name</label><input type="hidden" name="incid[]" id="incid" value="` + x + `"><input type="hidden" name="is_fixed[]" id="is_fixed` + x + `" value="0"><input type="hidden" name="status" id="status" value="1"><input type="text" name="aproval_stage[]" id="stage_name` + x + `" class="form-control aproval_stage" placeholder="Stage Name" autocomplete="off">
                                                <div class="col-md-12" id="errorstage` + x + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="estage1"></strong></div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group"><label for="abbr">Postion</label><select class="form-control abbr" name="abbr[]" id="abbr` + x + `" onchange="GetPos(this.value,` + x + `)">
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
                                                </select>
                                                <div class="col-md-12" id="errorabbr` + x + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="eabbr` + x + `"></strong></div>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="apprvemp` + x + `" style="display:none;">
                                          <div class="form-group">
                                          <label for="">Approval Employee</label>
                                          <select class="form-control apprvemp" name="apprvemp` + x + `[]" multiple="multiple" id="apprvempnm` + x + `">
                                             <?php
                                                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                                $efq = mysqli_query($con, $eq);
                                                while ($egq = mysqli_fetch_object($efq)) {
                                                ?>
                                             <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                             <?php } ?>
                                          </select>
                                          <div class="col-md-12" id="errorapprvemp" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 12px;" id="eapprvemp"></strong>
                                          </div>
                                     </div>
                                  </div>
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group"><label for="">Status</label><textarea name="message[]" id="message` + x + `" class="form-control message" rows="1" placeholder="Enter Remark"></textarea>
                                                <div class="col-md-12" id="errormessage` + x + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="emessage` + x + `"></strong></div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group"><label for="tat">TAT</label><input type="number" min="1" name="tat[]" id="tat` + x + `" class="form-control tat" placeholder="Days">
                                                <div class="col-md-12" id="errortat` + x + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="etat` + x + `"></strong>/div></div>
                                          </div>
                                       </div>
                                       <!-- Parallel -->
                                       <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:none;" id="paralleldiv` + x + `">
                                          <div class="form-group mb-0 mt-3">
                                             <input type="checkbox" id="is_parallel` + x + `" name=""  >
                                             <input type = "hidden" id ="parallelval` + x + `" value="0" name="is_parallel[]">
                                             <label for="tat">Is Parallel</label>
                                          </div>
                                       </div>
                                    </div>
                              </div>
                           </div><button class="btn btn-danger ml-1" id="rmv_stg"><strong>X</strong></button>
                        </div>`);

            $('#apprvempnm' + x + '').select2();

            $("#is_parallel" + x).change(function() {
               if (this.checked) {
                  $("#parallelval" + x).val('1');
               } else {
                  $("#parallelval" + x).val('0');
               }
            });
            $(wrapper).on("click", "#rmv_stg", function(e) { //user click on remove text +incid
               $(this).parent('#append2').remove();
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
         var x = 1; //04.04.2023 - jyotsna
         //   var a = 1;
         $(add_button1).click(function(e) {
            x++; //04.04.2023 - jyotsna
            $(wrapper).append(`<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2" id="append">
                                  <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                                    <div class="form-row">
                                       <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="minamt">Minimum Amount</label><br>
                                             <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="hidden" name="cashstatus" id="cashstatus1" value="1">
                                                <input type="number" class="form-control cashminamt" name="minamt[]" id="minamt` + x + `"  autocomplete="off" >
                                             </div>
                                             <div class="col-md-12" id="errorminamt` + x + `" style="display:none;" align="center">
                                               <strong style="color:red;font-size: 12px;" id="maxamt_minamt` + x + `"></strong>
                                            </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="maxamt">Maximum Amount</label><br>
                                             <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="number" step="0.01" class="form-control ClsUserName cashmaxamt" name="maxamt[]" id="maxamt` + x + `" onchange="blnscash(this.value,` + x + `);cash_count(this.value,` + x + `)" placeholder="₹ 0.00" autocomplete="off">
                                             </div>
                                             <div class="col-md-12" id="errormaxamt` + x + `" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="maxamt_msg` + x + `"></strong>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                              <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1" style="border: 3px double #1f5d4b; border-radius: 10px;">
                                <div class="form-row" id="newEmp` + x + `">
                                 <!-- Stage Number -->
                                 <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="stage_no">Stage Number</label>
                                       <input type="text" class="form-control cashstage_no" name="" id="" value="Final Stage" readonly>
                                       <input type="hidden" class="form-control stage_no" name="cashstage_no` + x + `[]" id="cashstage_no"  value="0" >
                                    </div>
                                 </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="aproval_stage">Stage Name</label>
                                        <input type="hidden" name="incid[]" id="incid" value="1">
                                        <input type="text" name="cashaproval_stage` + x + `[]" id="cashstage_name` + x + `" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off">
                                                <input type="hidden" name="cashis_fixed` + x + `[]" id="cashis_fixed1" value="1">
                                        <div class="col-md-12" id="errorstage` + x + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="estage` + x + `"></strong>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="abbr">Postion</label>
                                        <select class="form-control cashabbr" name="cashabbr` + x + `[]" id="cashabbr` + x + `" onchange="CashGetPos(this.value,` + x + `)">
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
                                        </select>
                                        <div class="col-md-12" id="errorabbr` + x + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="eabbr` + x + `"></strong>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp` + x + `" style="display:none;">
                                    <div class="form-group">
                                      <label for="">Approval Employee</label>
                                      <!-- 03.04.2023 - jyotsna -->
                                      <select class="form-control apprvemp" name="cashapprvemp` + x + `1[]" multiple="multiple" id="cashapprvempnm` + x + `">
                                         <?php
                                          $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                          $efq = mysqli_query($con, $eq);
                                          while ($egq = mysqli_fetch_object($efq)) {
                                          ?>
                                         <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                         <?php } ?>
                                      </select>
                                      <div class="col-md-12" id="casherrorapprvemp` + x + `" style="display:none;" align="center">
                                         <strong style="color:red;font-size: 12px;" id="casheapprvemp` + x + `"></strong>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="">Status</label>
                                        <textarea name="cashmessage` + x + `[]" id="cashmessage` + x + `" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                                        <div class="col-md-12" id="errormessage` + x + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="emessage` + x + `"></strong>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="tat">TAT</label>
                                        <input type="number" min="1" name="cashtat` + x + `[]" id="cashtat` + x + `" class="form-control cashtat" placeholder="Days">
                                        <div class="col-md-12" id="errortat` + x + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="etat` + x + `"></strong>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:none;" id="cashparalleldiv` + x + `">
                                     <div class="form-group mb-0 mt-3">
                                     <input type="checkbox" id="cashis_parallel` + x + `" name=""  >
                                       <input type = "hidden" id ="cashparallelval` + x + `" value="0" name="cashis_parallel` + x + `[]">
                                        <label for="tat">Is Parallel</label>
                                     </div>
                                  </div>
                                </div>
                             </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                   <div class="form-group text-center">
                                      <label>Add Stage</label><br>
                                      <button type="button" class="btn btn-primary" id="addEmp` + x + `"><strong>+</strong></button>
                                   </div>
                                </div>
                              </div>
                            <button class="btn btn-danger ml-1" id="rmv_stg1">X</button>`);

            $('#cashapprvempnm' + x).select2();
            $("#cashis_parallel" + x).change(function() {
               if (this.checked) {
                  $("#cashparallelval" + x).val('1');
               } else {
                  $("#cashparallelval" + x).val('0');
               }
            });
            /* Append of cash under */
            var wrap = $("#newEmp" + x);
            var add_btn = $("#addEmp" + x);
            var y = 1; //03.04.2023 - jyotsna
            $(add_btn).click(function(e) { //on add input button click
               y++;
               // alert(x);
               $(wrap).append(`
                          <div id="append3">
                           <!-- Stage Number -->
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="aproval_stage">Stage Number</label>
                                    <select name="cashstage_no` + x + `[]" id="cashstage_no"  class="form-control cashstage_no` + x + `">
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
                                  <input type="text" name="cashaproval_stage` + x + `[]" id="cashstage_name` + x + y + `" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" required>
                                                <input type="hidden" name="cashis_fixed` + x + `[]" id="cashis_fixed1" value="0">
                                  <div class="col-md-12" id="errorstage` + x + y + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="estage` + x + y + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="abbr">Postion</label>
                                  <select class="form-control cashabbr" name="cashabbr` + x + `[]" id="cashabbr` + x + y + `" onchange="CashGetPos(this.value,` + x + y + `)">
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
                                  </select>
                                  <div class="col-md-12" id="errorabbr` + x + y + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="eabbr` + x + y + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp` + x + y + `" style="display:none;">
                               <div class="form-group">
                                  <label for="">Approval Employee</label>
                                      <!-- 03.04.2023 - jyotsna -->
                                  <select class="form-control apprvemp" name="cashapprvemp` + x + y + `[]" multiple="multiple" id="cashapprvempnm` + x + y + `" required>
                                     <?php
                                       $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                       $efq = mysqli_query($con, $eq);
                                       while ($egq = mysqli_fetch_object($efq)) {
                                       ?>
                                     <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                     <?php } ?>
                                  </select>
                                  <div class="col-md-12" id="casherrorapprvemp` + x + y + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="casheapprvemp` + x + y + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="">Status</label>
                                  <textarea name="cashmessage` + x + `[]" id="cashmessage` + x + y + `" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                                  <div class="col-md-12" id="errormessage` + x + y + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="emessage` + x + y + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="tat">TAT</label>
                                  <input type="number" min="1" name="cashtat` + x + `[]" id="cashtat` + x + y + `" class="form-control cashtat" placeholder="Days">
                                  <div class="col-md-12" id="errortat` + x + y + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="etat` + x + y + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:none;" id="cashparalleldiv`  + x + y + `">
                               <div class="form-group mb-0 mt-3">
                                 <input type="checkbox" id="cashis_parallel` + x + y + `" name=""  >
                                    <input type = "hidden" id ="cashparallelval` + x + y + `" value="0" name="cashis_parallel` + x + `[]">
                                  <label for="tat">Is Parallel</label>
                               </div>
                            </div>
                            <button class="btn btn-danger btn-xs mt-3" id="rmv_under">X</button>
                          </div>

                          `);
               $('#cashapprvempnm' + x + y).select2();
               $("#cashis_parallel" + x + y).change(function() {
                  if (this.checked) {
                     $("#cashparallelval" + x + y).val('1');
                  } else {
                     $("#cashparallelval" + x + y).val('0');
                  }
               });
            });

            $(wrap).on("click", "#rmv_under", function(e) {
               $(this).parent('#append3').remove();
               y--;
            });


            setChecking(+ x );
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

         var c = 1; //03.04.2023 - jyotsna

         $(add_button).click(function(e) { //on add input button click
            //  if(x < max_fields){
            x++; //text box increment

            c++; //03.04.2023 - jyotsna

            $(wrapper).append(`<div id="append_un">
                           <!-- Stage Number -->
                           <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="aproval_stage">Stage Number</label>
                                 <select name="cashstage_no1[]" id="cashstage_no"  class="form-control cashstage_no1">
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
                          <input type="text" name="cashaproval_stage1[]" id="cashstage_name` + x + `" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off">
                           <input type="hidden" name="cashis_fixed1[]" id="cashis_fixed1" value="0">
                          <div class="col-md-12" id="errorstage` + x + `" style="display:none;" align="center">
                             <strong style="color:red;font-size: 12px;" id="estage` + x + `"></strong>
                          </div>
                       </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                       <div class="form-group">
                          <label for="abbr">Postion</label>
                          <select class="form-control cashabbr" name="cashabbr1[]" id="cashabbr` + x + `" onchange="CashGetPos(this.value,` + x + `)">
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
                          </select>
                          <div class="col-md-12" id="errorabbr` + x + `" style="display:none;" align="center">
                             <strong style="color:red;font-size: 12px;" id="eabbr` + x + `"></strong>
                          </div>
                       </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp` + x + `" style="display:none;">
                       <div class="form-group">
                          <label for="">Approval Employee</label>
                           <!-- 03.04.2023 - jyotsna -->
                          <select class="form-control apprvemp" name="cashapprvemp1` + c + `[]" multiple="multiple" id="cashapprvempnm` + x + `" required>
                             <?php
                              $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                              $efq = mysqli_query($con, $eq);
                              while ($egq = mysqli_fetch_object($efq)) {
                              ?>
                             <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                             <?php } ?>
                          </select>
                          <div class="col-md-12" id="casherrorapprvemp` + x + `" style="display:none;" align="center">
                             <strong style="color:red;font-size: 12px;" id="casheapprvemp` + x + `"></strong>
                          </div>
                       </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                       <div class="form-group">
                          <label for="">Status</label>
                          <textarea name="cashmessage1[]" id="cashmessage` + x + `" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                          <div class="col-md-12" id="errormessage` + x + `" style="display:none;" align="center">
                             <strong style="color:red;font-size: 12px;" id="emessage` + x + `"></strong>
                          </div>
                       </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                       <div class="form-group">
                          <label for="tat">TAT</label>
                          <input type="number" min="1" name="cashtat1[]" id="cashtat` + x + `" class="form-control cashtat" placeholder="Days">
                          <div class="col-md-12" id="errortat` + x + `" style="display:none;" align="center">
                             <strong style="color:red;font-size: 12px;" id="etat` + x + `"></strong>
                          </div>
                       </div>
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:none;" id="cashparalleldiv` + x + `">
                       <div class="form-group mb-0 mt-3">
                      <input type="checkbox" id="cashis_parallel` + x + `" name=""  >
                          <input type = "hidden" id ="cashparallelval` + x + `" value="0" name="cashis_parallel1[]">
                          <label for="tat">Is Parallel</label>
                       </div>
                    </div>
                    <button class="btn btn-danger btn-xs mt-3 mb-1" id="rmv_list">X</button>
                  `);
            //  }
            $('#cashapprvempnm' + x).select2();
            $("#cashis_parallel" + x).change(function() {
               if (this.checked) {
                  $("#cashparallelval" + x).val('1');
               } else {
                  $("#cashparallelval" + x).val('0');
               }
            });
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
                        <!-- organisation -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="module">Select Organisation</label>
                              <select class="form-control" name="organisation" id="organisation">
                                 <option value="">--- Select Organization ---</option>
                                 <option value="ALL">ALL</option>
                                      <?php
                                       $eqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status` = '1'");
                                       while ($fdeptnm = mysqli_fetch_object($eqr))
                                         {
                                              echo '<option value="'. $fdeptnm->id .'">'. $fdeptnm->organisation .'</option> ';
                                          }
                                       ?>                                                                  
                              </select>
                              <div class="col-md-12" id="errororganisation" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="eorganisation"></strong>
                              </div>
                           </div>
                        </div>
                        <!-- sub_module -->
                        <!-- module -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="module">Select Module</label>
                              <select class="form-control" name="module" id="module">
                                 <option value="">--Select--</option>
                                 <?php
                                 $module1 = mysqli_query($con, "SELECT * FROM master_menu WHERE parent_id = '0' AND active_status = '1' AND is_approval = '1' ORDER BY menu_nme");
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
                              <select class="form-control" name="sub_module" id="sub_module">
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
                              <select class="form-control" name="s_sub_module" id="s_sub_module">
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
                              <select class="form-control" name="3s_sub_module" id="3s_sub_module">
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
                              <select class="form-control" name="4s_sub_module" id="4s_sub_module">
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
                              <input type="radio" onclick="showauditor(this.value);" id="adr_no" name="adr" value="0"><label for="adr_no" checked>NO</label>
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
                                             <input type="hidden" class="form-control stage_no" name="stage_no[]" id="stage_no" value="0" >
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
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="abbr">Postion</label>
                                             <select class="form-control abbr" name="abbr[]" id="abbr1" onchange="GetPos(this.value,1)">
                                                <option value="">--- Select Postion ---</option>
                                                <option value="BH">Business Unit Head</option>
                                                <option value="ZH">Zonal Head</option>
                                                <option value="DH">Department Head</option>
                                                <option value="VH">Vertical Head</option>
                                                <option value="PM">Project Manager</option>
                                                <option value="PI">Project Incharge</option>
                                                <option value="IN">Individual</option>
                                                <option value="Ra">Reporting Authority</option>
                                                <option value="SM">Segment Manager</option>
                                                <option value="FM">Factory Manager</option>
                                                <option value="LM">Location Manager</option>
                                             </select>
                                             <div class="col-md-12" id="errorabbr1" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="eabbr1"></strong>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- Approval employee -->
                                       <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="apprvemp1" style="display:none;">
                                          <div class="form-group">
                                             <label for="">Approval Employee</label>
                                             <select class="form-control apprvemp" name="apprvemp1[]" multiple="multiple" id="apprvempnm1">
                                                <?php
                                                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                                $efq = mysqli_query($con, $eq);
                                                while ($egq = mysqli_fetch_object($efq)) {
                                                ?>
                                                   <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                                <?php } ?>
                                             </select>
                                             <div class="col-md-12" id="errorapprvemp" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="eapprvemp"></strong>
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
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="tat">TAT</label>
                                             <input type="number" min="1" name="tat[]" id="tat1" class="form-control tat" placeholder="Days">
                                             <div class="col-md-12" id="errortat1" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="etat1"></strong>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- Parallel -->
                                       <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:none;" id="paralleldiv1">
                                          <div class="form-group mb-0 mt-3">
                                             <input type="checkbox" id="is_parallel1" name="">
                                             <input type="hidden" id="parallelval1" value="0" name="is_parallel[]">
                                             <label for="tat">Is Parallel</label>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           <?php } ?>
                           <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 mt-4" id="">
                              <div class="form-group">
                                 <label>Add Stage</label><br>
                                 <button type="button" class="btn btn-primary" id="addStg"><strong>+</strong></button>
                              </div>
                           </div>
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
                                                <input type="hidden" class="form-control stage_no" name="cashstage_no1[]" id="cashstage_no" value="0" >
                                             </div>
                                          </div>
                                          <!-- Stage Name -->
                                          <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="aproval_stage">Stage Name</label>
                                                <input type="text" name="cashaproval_stage1[]" id="cashstage_name1" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" required>
                                                <div class="col-md-12" id="errorstage1" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 12px;" id="estage1"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <!-- Postion -->
                                          <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="abbr">Postion</label>
                                                <select class="form-control cashabbr" name="cashabbr1[]" id="cashabbr1" onchange="CashGetPos(this.value,1)" required>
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
                                                </select>
                                                <div class="col-md-12" id="errorabbr1" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 12px;" id="eabbr1"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <!-- Approval employee -->
                                          <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp1" style="display:none;">
                                             <div class="form-group">
                                                <label for="">Approval Employee</label>
                                                <!-- 03.04.2023 - jyotsna -->
                                                <select class="form-control apprvemp" name="cashapprvemp11[]" multiple="multiple" id="cashapprvempnm1">
                                                   <?php
                                                   $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                                   $efq = mysqli_query($con, $eq);
                                                   while ($egq = mysqli_fetch_object($efq)) {
                                                   ?>
                                                      <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                                   <?php } ?>
                                                </select>
                                                <div class="col-md-12" id="casherrorapprvemp" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 12px;" id="casheapprvemp"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <!-- Status -->
                                          <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="">Status</label>
                                                <textarea name="cashmessage1[]" id="cashmessage1" class="form-control cashmessage" rows="1" placeholder="Enter Remark" required></textarea>
                                                <div class="col-md-12" id="errormessage1" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 12px;" id="emessage1"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <!-- TAT -->
                                          <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="tat">TAT</label>
                                                <input type="number" min="1" name="cashtat1[]" id="cashtat1" class="form-control cashtat" placeholder="Days" required>
                                                <div class="col-md-12" id="errortat1" style="display:none;" align="center">
                                                   <strong style="color:red;font-size: 12px;" id="etat1"></strong>
                                                </div>
                                             </div>
                                          </div>
                                          <!-- parralee -->
                                          <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:none;" id="cashparalleldiv1">
                                             <div class="form-group mb-0 mt-3">
                                                <!-- <input type="checkbox" id="is_parallel" name="cashis_parallel1" value="1"> -->
                                                <input type="checkbox" id="cashis_parallel1" name="">
                                                <input type="hidden" id="cashparallelval1" value="0" name="cashis_parallel1[]">
                                                <label for="tat">Is Parallel</label>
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