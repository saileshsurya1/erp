<?php
require_once('../config.php');
require_once('../auth.php');
?>
<?php
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $get_data = mysqli_query($con, "SELECT x.*,y.* FROM module_approval_matrix x INNER JOIN module_approval_matrix_details y ON x.id = y.parent_id WHERE x.id = '$id'");
  $fetch = mysqli_fetch_object($get_data);
} else {
  echo "No data found";
}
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
  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
  <!-- DATETIMEPICKER CDNs -->
  <!-- SELECT 2 link -->
  <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
  <link rel="shortcut icon" href="../images/favicon.png" />
  <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>

  <script type="text/javascript">
    $(document).ready(function() {

      $('.apprvempnm,#apprvempnm1,#cashapprvempnm1').select2();
      $("#is_parallel1").change(function() {
        if (this.checked) {
          $("#parallelval1").val('1');
        } else {
          $("#parallelval1").val('0');
        }
      });



      var wrappers = $('#approval_stages');
      var add_buttons = $("#addStg");
      var a = 40;
      var y = 1;
      $(add_buttons).click(function(e) {
        a++;
        y++;
        $(wrappers).append(`<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 mb-2" id="append` + a + `">
        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
        <div class="col-lg-12 col-md-12 col-sm-12 p-0 pt-1" style="margin-top: 10px;">
            <div class="form-row">
            <!-- Stage Number -->
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                  <div class="form-group">
                      <label for="aproval_stage">Stage Number</label>
                      <select name="stage_no[]" id="stage_no` + y + `"  class="form-control stage_no">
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
                      <div class="col-md-12" id="errorstageno` + y + `" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="estageno` + y + `"></strong>
                      </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group"><label for="aproval_stage">Stage Name</label><input type="hidden" name="incid[]" id="incid" value="` + a + `"><input type="hidden" name="is_fixed[]" id="is_fixed` + a + `" value="0"><input type="hidden" name="status" id="status" value="1"><input type="text" name="aproval_stage[]" id="stage_name` + y + `" class="form-control aproval_stage" placeholder="Stage Name" autocomplete="off">
                        <div class="col-md-12" id="errorstage` + y + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="estage` + y + `"></strong></div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group"><label for="abbr">Postion</label><select class="form-control abbr" name="abbr[]" id="abbr` + y + `" onchange="GetPos(this.value,` + a + `)">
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
                        <div class="col-md-12" id="errorabbr` + y + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="eabbr` + y + `"></strong></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="apprvemp` + a + `" style="display:none;">
                    <div class="form-group">
                      <label for="">Approval Employee</label>
                      <select class="form-control apprvemp" name="apprvemp` + a + `[]" multiple="multiple" id="apprvempnm` + a + `">
                          <?php
                          $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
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
                    <div class="form-group"><label for="">Status</label><textarea name="message[]" id="message` + y + `" class="form-control message" rows="1" placeholder="Enter Remark"></textarea>
                        <div class="col-md-12" id="errormessage` + y + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="emessage` + y + `"></strong></div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group"><label for="tat">TAT</label><input type="number" min="1" name="tat[]" id="tat` + y + `" class="form-control tat" placeholder="Days">
                        <div class="col-md-12" id="errortat` + y + `" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="etat` + y + `"></strong></div>
                    </div>
                </div>
                <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:none;" id="paralleldiv` + a + `">
                  <div class="form-group mb-0 mt-3">
                      <input type="checkbox" id="is_parallel` + a + `" name=""  >
                          <input type = "hidden" id ="parallelval` + a + `" value="0" name="is_parallel[]">
                      <label for="tat">Is Parallel</label>
                  </div>
                </div>
            </div>
        </div>
    </div><button class="btn btn-danger ml-1" id="rmv_stg` + a + `" style="margin-left: 40px;margin-top: 25px;"><strong>X</strong></button>
</div>`);
        $('#apprvempnm' + a + '').select2();
        $("#is_parallel" + a).change(function() {
          if (this.checked) {
            $("#parallelval" + a).val('1');
          } else {
            $("#parallelval" + a).val('0');
          }
        });
        $('#rmv_stg' + a + '').click(function(e) { //user click on remove text +incid
          $('#append' + a + '').remove();
          e.preventDefault();
          a--;
        });
        setChecking();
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
      //for noncash to cash edit used add stage button 
      // function addcashstage() {
      var wrapper = $('#cash_approval_stages');
      var add_button1 = $("#addStg1");
      var x = 50;
      c = $("#cashstgcount").val();
      $(add_button1).click(function(e) {
        c++;
        x++;
        $("#cashstgcount").val(c);
        $(wrapper).append(`<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2" id="append">
                                  <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                                  <h5>Approval In Financial With Cash Range( <strong class="text-danger"> Approval</strong> )</h5>
                                    <div class="form-row">
                                       <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="minamt">Minimum Amount</label><br>
                                             <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="hidden" name="cashstatus" id="cashstatus1" value="1">
                                                <input type="hidden" name="cincid[]" id="incid` + c + `" value="` + x + `">
                                                <input type="number" class="form-control cashminamt" name="minamt[]" id="minamt` + c + `"  autocomplete="off" min=0 oninput="validity.valid||(value='');">
                                             </div>
                                             <div class="col-md-12" id="errorminamt` + c + `" style="display:none;" align="center">
                                               <strong style="color:red;font-size: 12px;" id="maxamt_minamt` + c + `"></strong>
                                            </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="maxamt">Maximum Amount</label><br>
                                             <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="number" step="0.01" class="form-control ClsUserName cashmaxamt" name="maxamt[]" id="maxamt` + c + `" placeholder="₹ 0.00" autocomplete="off" min=0 oninput="validity.valid||(value='');">
                                                <?php // <input type="number" step="0.01" class="form-control ClsUserName cashmaxamt" name="maxamt[]" id="maxamt` + x + `" onchange="blnscash(this.value,` + x + `);cash_count(this.value,` + x + `)" placeholder="₹ 0.00" autocomplete="off">
                                                ?>
                                             </div>
                                             <div class="col-md-12" id="errormaxamt` + c + `" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="maxamt_msg` + c + `"></strong>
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
                                          <input type="text" class="form-control cashstage_no" name="" id="cashstage_no` + c + `" value="Final Stage" readonly>
                                          <input type="hidden" class="form-control stage_no" name="cashstage_no` + x + `[]" id="cashstage_no"  value="0" >
                                        </div>
                                    </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="aproval_stage">Stage Name</label>
                                        <input type="text" name="cashaproval_stage` + x + `[]" id="cashstage_name` + c + `" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off">
                            <input type="hidden" name="cashis_fixed` + x + `[]" id="cashis_fixed1" value="1">
                                        <div class="col-md-12" id="errorstage` + c + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="estage` + c + `"></strong>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="abbr">Postion</label>
                                        <select class="form-control cashabbr" name="cashabbr` + x + `[]" id="cashabbr` + c + `" onchange="CashGetPos(this.value,` + x + `)">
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
                                        <div class="col-md-12" id="errorabbr` + c + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="eabbr` + c + `"></strong>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp` + x + `" style="display:none;">
                                    <div class="form-group">
                                      <label for="">Approval Employee</label>
                                      <!-- 03.04.2023 - jyotsna -->
                                      <select class="form-control apprvemp" name="cashapprvemp` + x + `1[]" multiple="multiple" id="cashapprvempnm` + c + `" >
                                         <?php
                                          $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                          $efq = mysqli_query($con, $eq);
                                          while ($egq = mysqli_fetch_object($efq)) {
                                          ?>
                                         <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                         <?php } ?>
                                      </select>
                                      <div class="col-md-12" id="casherrorapprvemp` + c + `" style="display:none;" align="center">
                                         <strong style="color:red;font-size: 12px;" id="casheapprvemp` + c + `"></strong>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="">Status</label>
                                        <textarea name="cashmessage` + x + `[]" id="cashmessage` + c + `" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                                        <div class="col-md-12" id="errormessage` + c + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="emessage` + c + `"></strong>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="tat">TAT</label>
                                        <input type="number" min="1" name="cashtat` + x + `[]" id="cashtat` + c + `" class="form-control cashtat" placeholder="Days">
                                        <div class="col-md-12" id="errortat` + c + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="etat` + c + `"></strong>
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
                            <button class="btn btn-danger ml-1" id="rmv_stg1">X</button>

             `);
        $('#cashapprvempnm' + c).select2();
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
                                 <select name="cashstage_no` + x + `[]" id="cashstage_no` + c + `"  class="form-control stage_no">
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
                                  <input type="text" name="cashaproval_stage` + x + `[]" id="cashstage_name` + c + `" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" required>
                            <input type="hidden" name="cashis_fixed` + x + `[]" id="cashis_fixed1" value="0">
                                  <div class="col-md-12" id="errorstage` + c + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="estage` + c + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="abbr">Postion</label>
                                  <select class="form-control cashabbr" name="cashabbr` + x + `[]" id="cashabbr` + c + `" onchange="CashGetPos(this.value,` + x + y + `)">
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
                                  <div class="col-md-12" id="errorabbr` + c + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="eabbr` + c + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp` + x + y + `" style="display:none;">
                               <div class="form-group">
                                  <label for="">Approval Employee</label>
                                      <!-- 03.04.2023 - jyotsna -->
                                  <select class="form-control apprvemp" name="cashapprvemp` + x + y + `[]" multiple="multiple" id="cashapprvempnm` + x + y + `" required>
                                     <?php
                                      $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                      $efq = mysqli_query($con, $eq);
                                      while ($egq = mysqli_fetch_object($efq)) {
                                      ?>
                                     <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                     <?php } ?>
                                  </select>
                                  <div class="col-md-12" id="casherrorapprvemp` + c + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="casheapprvemp` + c + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="">Status</label>
                                  <textarea name="cashmessage` + x + `[]" id="cashmessage` + c + `" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                                  <div class="col-md-12" id="errormessage` + c + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="emessage` + c + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="tat">TAT</label>
                                  <input type="number" min="1" name="cashtat` + x + `[]" id="cashtat` + c + `" class="form-control cashtat" placeholder="Days">
                                  <div class="col-md-12" id="errortat` + c + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="etat` + c + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:none;" id="cashparalleldiv` + x + y + `">
                               <div class="form-group mb-0 mt-3">
                                <input type="checkbox" id="cashis_parallel` + x + y + `" name=""  >
                                    <input type = "hidden" id ="cashparallelval` + x + y + `" value="0" name="cashis_parallel` + x + `[]">
                                  <label for="tat">Is Parallel</label>
                               </div>
                            </div>
                            <button class="btn btn-danger btn-xs mt-3" id="rmv_under">X</button>
                          </div>

                          `);
          $("#cashapprvempnm" + x + y).select2();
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

        // });
        $(wrapper).on("click", "#rmv_stg1", function(e) {
          $(this).parent('#append').remove();
          x--;
        });
      });

      //for cash range  edit used add stage button 
      var wrapper = $('#cash_approval_stages');
      var add_button2 = $("#addStg2");
      var x = 50;
      c = $("#cashstgcount").val();
      $(add_button2).click(function(e) {
        c++;
        x++;
        $("#cashstgcount").val(c);
        $(wrapper).append(`<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2" id="append">
                                  <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                                  <h5>Approval In Financial With Cash Range( <strong class="text-danger"> Approval</strong> )</h5>
                                    <div class="form-row">
                                       <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="minamt">Minimum Amount</label><br>
                                             <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="hidden" name="cashstatus" id="cashstatus1" value="1">
                                                <input type="hidden" name="cincid[]" id="incid` + c + `" value="` + x + `">
                                                <input type="number" class="form-control cashminamt" name="minamt[]" id="minamt` + c + `"  autocomplete="off" min=0 oninput="validity.valid||(value='');">
                                             </div>
                                             <div class="col-md-12" id="errorminamt` + c + `" style="display:none;" align="center">
                                               <strong style="color:red;font-size: 12px;" id="maxamt_minamt` + c + `"></strong>
                                            </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                          <div class="form-group">
                                             <label for="maxamt">Maximum Amount</label><br>
                                             <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="number" step="0.01" class="form-control ClsUserName cashmaxamt" name="maxamt[]" id="maxamt` + c + `" placeholder="₹ 0.00" autocomplete="off" min=0 oninput="validity.valid||(value='');">
                                                <?php // <input type="number" step="0.01" class="form-control ClsUserName cashmaxamt" name="maxamt[]" id="maxamt` + x + `" onchange="blnscash(this.value,` + x + `);cash_count(this.value,` + x + `)" placeholder="₹ 0.00" autocomplete="off">
                                                ?>
                                             </div>
                                             <div class="col-md-12" id="errormaxamt` + c + `" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="maxamt_msg` + c + `"></strong>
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
                                          <input type="text" class="form-control cashstage_no" name="" id="cashstage_no` + c + `" value="Final Stage" readonly>
                                          <input type="hidden" class="form-control stage_no" name="cashstage_no` + x + `[]" id="cashstage_no"  value="0" >
                                        </div>
                                    </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="aproval_stage">Stage Name</label>
                                        <input type="text" name="cashaproval_stage` + x + `[]" id="cashstage_name` + c + `" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off">
                            <input type="hidden" name="cashis_fixed` + x + `[]" id="cashis_fixed1" value="1">
                                        <div class="col-md-12" id="errorstage` + c + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="estage` + c + `"></strong>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="abbr">Postion</label>
                                        <select class="form-control cashabbr" name="cashabbr` + x + `[]" id="cashabbr` + c + `" onchange="CashGetPos(this.value,` + x + `)">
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
                                        <div class="col-md-12" id="errorabbr` + c + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="eabbr` + c + `"></strong>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp` + x + `" style="display:none;">
                                    <div class="form-group">
                                      <label for="">Approval Employee</label>
                                      <!-- 03.04.2023 - jyotsna -->
                                      <select class="form-control apprvemp" name="cashapprvemp` + x + `1[]" multiple="multiple" id="cashapprvempnm` + c + `" >
                                         <?php
                                          $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                          $efq = mysqli_query($con, $eq);
                                          while ($egq = mysqli_fetch_object($efq)) {
                                          ?>
                                         <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                         <?php } ?>
                                      </select>
                                      <div class="col-md-12" id="casherrorapprvemp` + c + `" style="display:none;" align="center">
                                         <strong style="color:red;font-size: 12px;" id="casheapprvemp` + c + `"></strong>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="">Status</label>
                                        <textarea name="cashmessage` + x + `[]" id="cashmessage` + c + `" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                                        <div class="col-md-12" id="errormessage` + c + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="emessage` + c + `"></strong>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                        <label for="tat">TAT</label>
                                        <input type="number" min="1" name="cashtat` + x + `[]" id="cashtat` + c + `" class="form-control cashtat" placeholder="Days">
                                        <div class="col-md-12" id="errortat` + c + `" style="display:none;" align="center">
                                           <strong style="color:red;font-size: 12px;" id="etat` + c + `"></strong>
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
                            <button class="btn btn-danger ml-1" id="rmv_stg1">X</button>

             `);
        $('#cashapprvempnm' + c).select2();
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
                                 <select name="cashstage_no` + x + `[]" id="cashstage_no` + c + `"  class="form-control stage_no">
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
                                  <input type="text" name="cashaproval_stage` + x + `[]" id="cashstage_name` + c + `" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" required>
                            <input type="hidden" name="cashis_fixed` + x + `[]" id="cashis_fixed1" value="0">
                                  <div class="col-md-12" id="errorstage` + c + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="estage` + c + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="abbr">Postion</label>
                                  <select class="form-control cashabbr" name="cashabbr` + x + `[]" id="cashabbr` + c + `" onchange="CashGetPos(this.value,` + x + y + `)">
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
                                  <div class="col-md-12" id="errorabbr` + c + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="eabbr` + c + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp` + x + y + `" style="display:none;">
                               <div class="form-group">
                                  <label for="">Approval Employee</label>
                                      <!-- 03.04.2023 - jyotsna -->
                                  <select class="form-control apprvemp" name="cashapprvemp` + x + y + `[]" multiple="multiple" id="cashapprvempnm` + x + y + `" required>
                                     <?php
                                      $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                      $efq = mysqli_query($con, $eq);
                                      while ($egq = mysqli_fetch_object($efq)) {
                                      ?>
                                     <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                     <?php } ?>
                                  </select>
                                  <div class="col-md-12" id="casherrorapprvemp` + c + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="casheapprvemp` + c + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="">Status</label>
                                  <textarea name="cashmessage` + x + `[]" id="cashmessage` + c + `" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                                  <div class="col-md-12" id="errormessage` + c + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="emessage` + c + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="tat">TAT</label>
                                  <input type="number" min="1" name="cashtat` + x + `[]" id="cashtat` + c + `" class="form-control cashtat" placeholder="Days">
                                  <div class="col-md-12" id="errortat` + c + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="etat` + c + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:none;" id="cashparalleldiv` + x + y + `">
                               <div class="form-group mb-0 mt-3">
                                <input type="checkbox" id="cashis_parallel` + x + y + `" name=""  >
                                    <input type = "hidden" id ="cashparallelval` + x + y + `" value="0" name="cashis_parallel` + x + `[]">
                                  <label for="tat">Is Parallel</label>
                               </div>
                            </div>
                            <button class="btn btn-danger btn-xs mt-3" id="rmv_under">X</button>
                          </div>

                          `);
          $("#cashapprvempnm" + x + y).select2();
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

        // });
        $(wrapper).on("click", "#rmv_stg1", function(e) {
          $(this).parent('#append').remove();
          x--;
        });
      });
    });

    function addstage(stid) {
      /* Append of cash under */
      var wrap = $("#newEmpdiv" + stid);
      y = $("#stgcount" + stid).val();
      y++;
      $("#stgcount" + stid).val(y);

      $(wrap).append(`
                          <div id="append3">
                           <!-- Stage Number -->
                           <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="aproval_stage">Stage Number</label>
                                 <select name="cashstage_no` + stid + `[]" id="cashstage_no` + stid + `"  class="form-control stage_no">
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
                                  <input type="text" name="cashaproval_stage` + stid + `[]" id="cashstage_name` + stid + `" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" required><input type="hidden" name="cashis_fixed` + stid + `[]" id="cashis_fixed1" value="0">
                                  <div class="col-md-12" id="errorstage` + stid + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="estage` + stid + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="abbr">Postion</label>
                                  <select class="form-control cashabbr" name="cashabbr` + stid + `[]" id="cashabbr` + stid + `" onchange="CashGetPos(this.value,` + stid + y + `)">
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
                                  <div class="col-md-12" id="errorabbr` + stid + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="eabbr` + stid + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp` + stid + y + `" style="display:none;">
                               <div class="form-group">
                                  <label for="">Approval Employee</label>
                                      <!-- 03.04.2023 - jyotsna -->
                                  <select class="form-control apprvemp" name="cashapprvemp` + stid + y + `[]" multiple="multiple" id="cashapprvempnm` + stid + y + `" required>
                                     <?php
                                      $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                      $efq = mysqli_query($con, $eq);
                                      while ($egq = mysqli_fetch_object($efq)) {
                                      ?>
                                     <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                     <?php } ?>
                                  </select>
                                  <div class="col-md-12" id="casherrorapprvemp` + stid + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="casheapprvemp` + stid + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="">Status</label>
                                  <textarea name="cashmessage` + stid + `[]" id="cashmessage` + stid + `" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                                  <div class="col-md-12" id="errormessage` + stid + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="emessage` + stid + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <label for="tat">TAT</label>
                                  <input type="number" min="1" name="cashtat` + stid + `[]" id="cashtat` + stid + `" class="form-control cashtat" placeholder="Days">
                                  <div class="col-md-12" id="errortat` + stid + `" style="display:none;" align="center">
                                     <strong style="color:red;font-size: 12px;" id="etat` + stid + `"></strong>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:none;" id="cashparalleldiv` + stid + y + `">
                               <div class="form-group mb-0 mt-3">
                                <input type="checkbox" id="cashis_parallel` + stid + y + `" name=""  >
                                    <input type = "hidden" id ="cashparallelval` + stid + y + `" value="0" name="cashis_parallel` + stid + `[]">
                                  <label for="tat">Is Parallel</label>
                               </div>
                             </div>
                            <button class="btn btn-danger btn-xs mt-3" id="rmv_under">X</button>
                          </div>

                          `);
      $("#cashapprvempnm" + stid + y).select2();
      $("#cashis_parallel" + stid + y).change(function() {
        if (this.checked) {
          $("#cashparallelval" + stid + y).val('1');
        } else {
          $("#cashparallelval" + stid + y).val('0');
        }
      });

      $(wrap).on("click", "#rmv_under", function(e) {
        $(this).parent('#append3').remove();
        y--;
      });
    }

    function GetPos(posval, incid) { //get designation details on change of abbrv. in finance
      var abbr = posval;
      /* var parmeter = 'getposition';
       $.ajax({
         url:"<?php // echo SITE_URL;
              ?>/basic/master_module_approval/ajax.php",
         data:{abbr:abbr,parmeter:parmeter},
         type:'POST',
         success:function(data) {
           if(data == 2){
             $("#designated"+incid).html("<option value=''>---NA---</option>");
           }else{
             $("#designated"+incid).html(data);
           }
         }
       })*/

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

    function GetHeadName(headdval, incid) { //get head details on change of designation in finance
      var designated = headdval;
      var abbr = $("#abbr" + incid).val();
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
          $("#approver" + incid).html("<option value=''>---NA---</option>");
          $("#approver" + incid).val(response.empname);
          $("#head_id" + incid).val(response.empid);
        }
      });
    }

    function stgremove(sl) {
      $('#append' + sl + '').remove();
    }

    function innerstgremove(sl) {
      $('#newEmp' + sl + '').remove();
    }

    function validate() {
      var total = ($(".aproval_stage").length);
      // alert(total);
      var cash_range_total = ($(".cashminamt").length);
      // alert(cash_range_total);
      var cash_range_under_total = ($(".cashaproval_stage").length);
      var fin_sts = $("input[name='fin_sts']:checked").val();
      // alert(fin_sts);
      var csh_range = $("input[name='cash_range_req']:checked").val();
      var cashunder_stagename = document.querySelectorAll('[id^=cashstage_name]');
      var cashunder_Postion = document.querySelectorAll('[id^=cashabbr]');
      var cashunder_cashmessage = document.querySelectorAll('[id^=cashmessage]');
      var cashunder_cashtat = document.querySelectorAll('[id^=cashtat]');
      var cashunder_emp = document.querySelectorAll('[id^=cashapprvempnm]');
      // if ((total > 0) && (cash_range_under_total == 0)) {
      if ((total > 0) && (fin_sts == 0)) {
        for (let i = 1; i <= total; i++) {
          if ($("#stage_name" + i).val() == '') {
            $("#stage_name" + i).css("border", "2px solid #ec1313");
            $('#estage' + i).html("Stage Name Should Fillup");
            $('#errorstage' + i).show().delay(6000).fadeOut();
            return false;
          } else if ($("#stage_no" + i).val() == '') {
            $("#stage_no" + i).css("border", "2px solid #ec1313");
            $('#estageno' + i).html("Select Stage Number");
            $('#errorstageno' + i).show().delay(6000).fadeOut();
            return false;
          } else if ($("#abbr" + i).val() == '') {
            $("#abbr" + i).css("border", "2px solid #ec1313");
            $('#eabbr' + i).html("Select Postion");
            $('#errorabbr' + i).show().delay(6000).fadeOut();
            return false;
          }
          // else if (($("#abbr" + i).val() == 'IN') && ($("#apprvempnm" + i).val() == null)) {
          //   $("#apprvemp" + i).css("border", "2px solid #ec1313");
          //   $('#eapprvemp' + i).html("Employ Name Should be Requerd");
          //   $('#errorapprvemp' + i).show().delay(6000).fadeOut();
          //   return false;
          // }
          else if ($("#message" + i).val() == '') {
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
        // console.log($('#form').serializeArray());
        $.ajax({
          url: "approvaledit_submit.php",
          data: $('#form').serialize(),
          type: 'POST',
          success: function(response) {
            if (response == 1) {
              alert('Successfully Updated');
              document.location = "approval_matrix.php";
            } else if (response == 0) {
              alert('Please Try Again');
              location.reload();
            } else {
              alert(response);
              location.reload();

            }
          }
        });
      } else if ((cash_range_under_total > 0) && (fin_sts == 1)) {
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
          } else if ($("#cashstage_no" + i).val() == '') {
            $("#cashstage_no" + i).css("border", "2px solid #ec1313");
            $('#estageno' + i).html("Select Stage Number");
            $('#errorstageno' + i).show().delay(6000).fadeOut();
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
          url: "approvaledit_submit.php",
          data: $('#form').serialize(),
          type: 'POST',
          success: function(response) {
            // alert(response);
            if (response == 1) {
              alert('Successfully Updated');
              document.location = "approval_matrix.php";
            } else if (response == 0) {
              alert('Please Try Again');
              location.reload();
            } else if (response == 2) {
              alert('The stage number is not in a sequence');
              location.reload();
            } else if (response == 3) {
              alert('Duplicate position not allowed');
              location.reload();
            }
          }
        });
      }
    }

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

    function showauditor(getvalue) {
      if (getvalue == '1') {
        $("#priority").show();
      } else if (getvalue == '0') {
        $("#priority").hide();
      }
    }
    /*function validate() {
      $.ajax({
        url: "approvaledit_submit.php",
        data: $('#form').serialize(),
        type: 'POST',
        success: function(response) {
          if (response == 1) {
            alert('Successfully Updated');
            document.location = "approval_matrix.php";
          } else if (response == 0) {
            alert('Please Try Again');
            location.reload();
          }
        }
      });
    }*/

    // function getparallel(checkbox) {
    //  if(checkbox.checked == true){
    //   $("#parallelval"+checkbox).val(1);
    //  }else{
    //   $("#parallelval"+checkbox).val(0);
    //  }
    // }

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
                              $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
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
      <?php require_once('../menu.php'); // include Menu Portion
      ?>
    </nav>
    <div id="page-wrapper">
      <div class="row">
        <div class="col-lg-12">
          <legend>
            <h3 class="page-header mark alert-success p-3"><strong>UPDATE MODULE APPROVAL MATRIX</strong></h3>
          </legend>
          <span>
            <button onClick='javascript:location.href="approval_matrix.php"' class="btn btn-warning mr-2" style="font-weight:bold;color:black;float:right;">Back to List</button><br>
          </span><br>
        </div><br>
        <!-- /.col-lg-12 -->
      </div>
      <div class="row">
        <fieldset>
          <legend style="color: #18a0a0;">Primary Details</legend>
          <div class="row">
            <!-- <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>organisation</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              if(!empty($fetch->organisation)){
              $getmod = mysqli_query($con, "SELECT meid,organisation FROM prj_organisation WHERE status='1' AND id = '$fetch->organisation'");
              $ftchmod = mysqli_fetch_object($getmod);
              echo $ftchmod->organisation;
              }else{
                echo 'Not Available';
              }
              ?>
            </div> -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Module</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getmod = mysqli_query($con, "SELECT menu_nme FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
              $ftchmod = mysqli_fetch_object($getmod);
              echo $ftchmod->menu_nme;
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Sub-Module</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getsubsubmod = mysqli_query($con, "SELECT menu_nme FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
              $ftchsubmod = mysqli_fetch_object($getsubsubmod);
              echo $ftchsubmod->menu_nme;
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Form Menu</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getsubsubmod = mysqli_query($con, "SELECT menu_nme FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
              $ftchsubmod = mysqli_fetch_object($getsubsubmod);
              echo $ftchsubmod->menu_nme;
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Created By</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getcby = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE status='1' AND id = '$fetch->created_by'");
              $ftchcby = mysqli_fetch_object($getcby);
              echo $ftchcby->fullname;
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Created On</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              echo $fetch->created_on;
              ?>
            </div>
            <!-- <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Auditor Req</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              if ($fetch->audit_req == '1') {
                echo "Yes";
              } else if ($fetch->audit_req == '0') {
                echo "No";
              } else {
                echo "Not Required";
              }
              ?>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Audit Priority</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              if ($fetch->priority_req == '1') {
                echo "High";
              } else if ($fetch->priority_req == '2') {
                echo "Medium";
              } else if ($fetch->priority_req == '3') {
                echo "Low";
              } else {
                echo "Not Required";
              }
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Required One Stage After Final</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              if ($fetch->final_stage_req == '1') {
                echo "Yes";
              } else if ($fetch->final_stage_req == '0') {
                echo "No";
              } else {
                echo "Not Required";
              }
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Finance Status</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              if ($fetch->financial_status == '1') {
                echo "Yes";
              } else if ($fetch->financial_status == '0') {
                echo "No";
              } else {
                echo "Not Required";
              }
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Cash Range</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              if ($fetch->cash_range_req == '1') {
                echo "Yes";
              } else if ($fetch->cash_range_req == '0') {
                echo "No";
              } else if ($fetch->cash_range_req == '') {
                echo "Not Required";
              }
              ?>
            </div> -->
          </div>
          <!-- <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Created By</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getcby = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE status='1' AND id = '$fetch->created_by'");
              $ftchcby = mysqli_fetch_object($getcby);
              echo $ftchcby->fullname;
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Created On</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              echo $fetch->created_on;
              ?>
            </div>
          </div> -->
        </fieldset>
        <br>

        <form name="form" method="post" class="forms-sample" id="form">
          <div class="form-row">
                        <!-- organisation -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="module">Select Organisation</label>
                              <select class="form-control" name="organisation" id="organisation">
                              <option value="">--- Select Organization ---</option>
                              <option value="ALL" <?php if ($fetch->organisation == 'ALL') {
                                                  echo 'selected';
                                                } ?>>ALL</option>
                                      <?php
                                       $eqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status` = '1' AND id != 0");
                                       while ($fdeptnm = mysqli_fetch_object($eqr))
                                        { 
                                      ?>
                                         <option value=<?= $fdeptnm->id; ?> <?php if ($fetch->organisation == $fdeptnm->id) {
                                                  echo 'selected';
                                                } ?>><?= $fdeptnm->organisation; ?></option>
                                         <?php } ?>                                                                  
                              </select>
                              <div class="col-md-12" id="errororganisation" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="eorganisation"></strong>
                              </div>
                           </div>
                        </div>
            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="adr" style="font-size: 13px;">Auditor Required ? </label><br>
                <input type="radio" onclick="showauditor(this.value);" id="adr_yes" name="adr" value="1" <?php if ($fetch->audit_req == '1') {
                                                                                                            echo 'checked';
                                                                                                          } ?>><label for="adr_yes">YES</label>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" onclick="showauditor(this.value);" id="adr_no" name="adr" value="0" <?php if ($fetch->audit_req == '0') {
                                                                                                          echo 'checked';
                                                                                                        } ?>><label for="adr_no" checked>NO</label>
                <div id="erroradr" style="display:none;" align="center">
                  <strong style="color:red;font-size: 11px;" id="adr_msg"></strong>
                </div>
              </div>
            </div>
            <div id="priority" style="display: <?php if ($fetch->priority_req == '0') {
                                                  echo 'none';
                                                } ?>;" class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="prior" style="font-size: 13px;">Audit Priority:</label><br>
                <input type="radio" id="high" name="priority_req" value="1" <?php if ($fetch->priority_req == '1') {
                                                                              echo 'checked';
                                                                            } ?>><label for="high">High</label>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" id="medium" name="priority_req" value="2" <?php if ($fetch->priority_req == '2') {
                                                                                echo 'checked';
                                                                              } ?>><label for="medium">Medium</label>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" id="low" name="priority_req" value="3" <?php if ($fetch->priority_req == '3') {
                                                                              echo 'checked';
                                                                            } ?>><label for="low">Low</label>&nbsp;
                <div id="errorprior" style="display:none;" align="center">
                  <strong style="color:red;font-size: 11px;" id="prior_msg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="stg" style="font-size: 13px;">Required One Stage After Final ? </label><br>
                <input type="radio" id="stg_yes" name="stg" value="1" <?php if ($fetch->final_stage_req == '1') {
                                                                        echo 'checked';
                                                                      } ?>><label for="stg_yes">YES</label>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" id="stg_no" name="stg" value="0" <?php if ($fetch->final_stage_req == '0') {
                                                                        echo 'checked';
                                                                      } ?>><label for="stg_no">NO</label>
                <div id="errorstg" style="display:none;" align="center">
                  <strong style="color:red;font-size: 11px;" id="stg_msg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="fin_sts" style="font-size: 13px;">Financial Status ? </label><br>
                <input type="radio" name="fin_sts" value="1" onclick="showstage();" <?php if ($fetch->financial_status == '1') {
                                                                                      echo 'checked';
                                                                                    } ?>><label for="fin_sts_y">YES</label>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" name="fin_sts" value="0" onclick="showstage();" <?php if ($fetch->financial_status == '0') {
                                                                                      echo 'checked';
                                                                                    } ?>><label for="fin_sts_n">NO</label>
                <div id="errorfin_sts" style="display:none;" align="center">
                  <strong style="color:red;font-size: 11px;" id="fin_sts_msg"></strong>
                </div>
              </div>
            </div>
            <?php //if ($fetch->financial_status == '1') { 
            ?>
            <div id="cash_range" class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="display: <?php if ($fetch->financial_status == '0') {
                                                                                                echo 'none';
                                                                                              } ?>;">
              <div class="form-group">
                <label for="cash_range_req" style="font-size: 13px;">Cash Range Status ? </label><br>
                <input type="hidden" id="cash_range_value" name="cash_range_value" value="">
                <input type="radio" id="cr_yes" name="cash_range_req" value="1" onclick="showcashstage();" <?php if ($fetch->cash_range_req == '1') {
                                                                                                              echo 'checked';
                                                                                                            } ?>><label for="cr_yes">YES</label>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" id="cr_no" name="cash_range_req" value="0" onclick="showcashstage();" <?php if ($fetch->cash_range_req == '0') {
                                                                                                            echo 'checked';
                                                                                                          } ?>><label for="cr_no">NO</label>
                <div id="errorcsh_range" style="display:none;" align="center">
                  <strong style="color:red;font-size: 11px;" id="csh_range_msg"></strong>
                </div>
              </div>
            </div>
            <?php //} 
            ?>
          </div>


          <?php
          // if (($fetch->cash_range_req == '0') && ($fetch->financial_status == '0')) {
          ?>
          <div id="approval_stages" style="display: <?php if (($fetch->cash_range_req == '1') && ($fetch->financial_status == '1')) {
                                                      echo 'none';
                                                    } ?>;">
            <legend style="margin-left: 15px;">
              <h5 style="color: #18a0a0;"><strong>Approval Stages</strong></h5>
            </legend>
            <div class="col-lg-1" style="padding-left: 40px; padding-top: 15px;" id="">
              <div class="form-group">
                <label>Add Stage</label>
                <div><button type="button" class="btn btn-primary" id="addStg"><strong>+</strong></button></div>
              </div>
            </div>

            <?php
            $sl = 0;
            $approval_stage_qry = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $_GET['id'] . "' AND max_amt = 0 ORDER BY stage_no ASC");
            if (mysqli_num_rows($approval_stage_qry) > 0) {
              while ($getapproval = mysqli_fetch_object($approval_stage_qry)) {
                $sl++;
            ?>
                <script type="text/javascript">
                  $(document).ready(function() {
                    $('#apprvempnm<?= $sl; ?>').select2();
                    $("#is_parallel<?= $sl; ?>").change(function() {
                      if (this.checked) {
                        $("#parallelval<?= $sl; ?>").val('1');
                      } else {
                        $("#parallelval<?= $sl; ?>").val('0');
                      }
                    });
                  });
                </script>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 mb-2" id="append<?= $sl; ?>">
                  <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                    <?php if ($sl == 1) { ?>
                      <div class="col-lg-12 col-md-12 col-sm-12 p-0 pt-1"><span style="color:red;font-weight:600;padding-left:5px;">Fixed For Final Approval(Last Stage)</span></div>
                    <?php } ?>
                    <div class="row" style="margin-top: 10px;">
                      <!-- Stage Number -->
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="aproval_stage">Stage Number</label>
                          <?php if ($sl == 1) { ?>
                            <input type="text" id="stage_no" class="form-control stage_no" value="<?php
                                                                                                  if ($getapproval->stage_no == 0) {
                                                                                                    echo 'Final Stage';
                                                                                                  } ?>" readonly>
                            <input type="hidden" name="stage_no[]" value="<?= $getapproval->stage_no; ?>">
                          <?php } else { ?>
                            <select id="stage_no" class="form-control stage_no" disabled>
                              <option value="1" <?php if ($getapproval->stage_no == 1) {
                                                  echo 'selected';
                                                } ?>>1st stage</option>
                              <option value="3" <?php if ($getapproval->stage_no == 2) {
                                                  echo 'selected';
                                                } ?>>2nd stage</option>
                              <option value="2" <?php if ($getapproval->stage_no == 3) {
                                                  echo 'selected';
                                                } ?>>3rd stage</option>
                              <option value="4" <?php if ($getapproval->stage_no == 4) {
                                                  echo 'selected';
                                                } ?>>4th stage</option>
                              <option value="5" <?php if ($getapproval->stage_no == 5) {
                                                  echo 'selected';
                                                } ?>>5th stage</option>
                              <option value="6" <?php if ($getapproval->stage_no == 6) {
                                                  echo 'selected';
                                                } ?>>6th stage</option>
                              <option value="7" <?php if ($getapproval->stage_no == 7) {
                                                  echo 'selected';
                                                } ?>>7th stage</option>
                              <option value="8" <?php if ($getapproval->stage_no == 8) {
                                                  echo 'selected';
                                                } ?>>8th stage</option>
                              <option value="9" <?php if ($getapproval->stage_no == 9) {
                                                  echo 'selected';
                                                } ?>>9th stage</option>
                              <option value="10" <?php if ($getapproval->stage_no == 10) {
                                                    echo 'selected';
                                                  } ?>>10th stage</option>
                            </select>
                            <input type="hidden" name="stage_no[]" value="<?= $getapproval->stage_no; ?>">
                          <?php } ?>
                          <div class="col-md-12" id="errorstageno1" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="estageno1"></strong>
                          </div>
                        </div>
                      </div>
                      <!-- Stage Name -->
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="aproval_stage">Stage Name</label>
                          <input type="hidden" name="incid[]" id="incid" value="<?= $sl; ?>">
                          <input type="hidden" name="is_fixed[]" id="is_fixed1" value="<?php if ($sl == 1) {
                                                                                          echo 1;
                                                                                        } else {
                                                                                          echo 0;
                                                                                        } ?>">
                          <input type="hidden" name="status" id="status" value="1">
                          <input type="text" name="aproval_stage[]" id="stage_name1" class="form-control aproval_stage" placeholder="Stage Name" autocomplete="off" value="<?= $getapproval->stage; ?>">
                          <div class="col-md-12" id="errorstage1" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="estage1"></strong>
                          </div>
                        </div>
                      </div>
                      <!-- Postion -->
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="abbr">Postion</label>
                          <select class="form-control abbr" name="abbr[]" id="abbr1" onchange="GetPos(this.value,<?= $sl; ?>)">
                            <option value="">--- Select Postion ---</option>
                            <option value="BH" <?php
                                                if (($getapproval->emp_type) == 'BH') {
                                                  echo 'selected';
                                                } ?>>Business Unit Head</option>
                            <option value="ZH" <?php
                                                if (($getapproval->emp_type) == 'ZH') {
                                                  echo 'selected';
                                                } ?>>Zonal Head</option>
                            <option value="DH" <?php
                                                if (($getapproval->emp_type) == 'DH') {
                                                  echo 'selected';
                                                } ?>>Department Head</option>
                            <option value="VH" <?php
                                                if (($getapproval->emp_type) == 'VH') {
                                                  echo 'selected';
                                                } ?>>Vertical Head</option>
                            <option value="PM" <?php
                                                if (($getapproval->emp_type) == 'PM') {
                                                  echo 'selected';
                                                } ?>>Project Manager</option>
                            <option value="PI" <?php
                                                if (($getapproval->emp_type) == 'PI') {
                                                  echo 'selected';
                                                } ?>>Project Incharge</option>
                            <option value="IN" <?php
                                                if (($getapproval->emp_type) == 'IN') {
                                                  echo 'selected';
                                                } ?>>Individual</option>
                            <option value="RA" <?php
                                                if (($getapproval->emp_type) == 'RA') {
                                                  echo 'selected';
                                                } ?>>Reporting Authority</option>
                            <option value="SM" <?php if (($getapproval->emp_type) == 'SM') {
                                                  echo 'selected';
                                                } ?>>Segment Manager</option>
                            <option value="FM" <?php if (($getapproval->emp_type) == 'FM') {
                                                  echo 'selected';
                                                } ?>>Factory Manager</option>
                            <option value="LM" <?php if (($getapproval->emp_type) == 'LM') {
                                                                      echo 'selected';
                                                                    } ?>>Location Manager</option>
                          </select>
                          <div class="col-md-12" id="errorabbr1" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="eabbr1"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="apprvemp<?= $sl; ?>" style="display:<?php if (($getapproval->emp_type) != 'IN') {
                                                                                                                  echo 'none;';
                                                                                                                } ?>">
                        <div class="form-group">
                          <label for="">Approval Employee</label>
                          <select class="form-control apprvempnm" name="apprvemp<?= $sl; ?>[]" multiple="multiple" id="apprvempnm<?= $sl; ?>">
                            <?php
                            $parentid = $getapproval->id;
                            $stage = $getapproval->stage;
                            $array = array();
                            $res = "SELECT emp_id FROM `module_approval_employee_details` WHERE `parent_id`=" . $parentid . " AND stage_name = '" . $stage . "'";
                            $eres = mysqli_query($con, $res);
                            while ($resdata = mysqli_fetch_object($eres)) {
                              $array[] = $resdata->emp_id;
                            }
                            $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                            $efq = mysqli_query($con, $eq);
                            while ($egq = mysqli_fetch_object($efq)) {
                              $eid = $egq->id;
                            ?>
                              <option value="<?= $egq->id; ?>" <?php if (in_array($eid, $array)) { ?>selected="selected" <?php } ?>><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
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
                          <textarea name="message[]" id="message1" class="form-control " rows="1" placeholder="Enter Remark"><?= $getapproval->remarks; ?></textarea>
                          <div class="col-md-12" id="errormessage1" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="emessage1"></strong>
                          </div>
                        </div>
                      </div>
                      <!-- TAT -->
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="input-group">
                          <label for="tat">TAT</label>
                          <input type="number" min="1" name="tat[]" id="tat1" class="form-control" placeholder="Days" value="<?= $getapproval->tat; ?>">
                          <div class="col-md-12" id="errortat1" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="etat1"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:<?php if ($getapproval->emp_type != 'IN') {
                                                                                          echo 'none;';
                                                                                        } ?>;" id="paralleldiv<?= $sl; ?>">
                        <div class="form-group mb-0 mt-3">
                          <input type="checkbox" name="" id="is_parallel<?= $sl; ?>" <?php if ($getapproval->is_parallel == 1) {
                                                                                        echo 'checked';
                                                                                      } ?>>
                          <input type="hidden" id="parallelval<?= $sl; ?>" value=<?= $getapproval->is_parallel; ?> name="is_parallel[]">
                          <label for="tat">Is Parallel</label>
                        </div>
                      </div>

                      <?php /*if (($getapproval->emp_type) == 'IN') { ?>
                      <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" id="paralleldiv<?= $sl; ?>">
                        <div class="form-group mb-0 mt-3">
                          <input type="checkbox" name="" id="is_parallel<?= $sl; ?>" <?php if ($getapproval->is_parallel == 1) {
                                                                                        echo 'checked';
                                                                                      } ?>>
                          <input type="hidden" id="parallelval<?= $sl; ?>" value=<?= $getapproval->is_parallel; ?> name="is_parallel[]">
                          <label for="tat">Is Parallel</label>
                        </div>
                      </div>
                      <?php } */ ?>
                    </div>
                  </div>
                  <?php
                  if ($sl != 1) {
                  ?>
                    <button class="btn btn-danger" style="margin-left: 40px;margin-top: 25px;" onclick="stgremove('<?= $sl; ?>')"><strong>X</strong></button>
                  <?php  } ?>
                </div>
              <?php }
            } else { ?>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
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
                            $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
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
              </div>
            <?php } ?>
          </div>
          <?php // } 
          ?>

          <?php
          //if (($fetch->cash_range_req == '1') && ($fetch->financial_status == '1')) {
          ?>
          <div id="cash_approval_stages" style="display: <?php if (($fetch->cash_range_req == '0') && ($fetch->financial_status == '0')) {
                                                            echo 'none';
                                                          } ?>;">
            <h5 style="color: #18a0a0;" class="fw-bolder">Approval Stages</h5>
            <!-- Min Max range -->
            <?php
            $sl = 0;
            $approval_stage_qryca = mysqli_query($con, "SELECT DISTINCT min_amt , max_amt  FROM module_approval_matrix_details WHERE parent_id = '" . $_GET['id'] . "' AND status = '1' AND max_amt > 0 ORDER BY min_amt ASC");
            if (mysqli_num_rows($approval_stage_qryca) > 0) {
            ?>
              <div class="col-lg-1" style="padding-left: 40px; padding-top: 15px;" id="">
                <div class="form-group">
                  <label>Add Stage</label>
                  <div><button type="button" class="btn btn-primary" id="addStg1"><strong>+</strong>
                    </button>
                    <input type="hidden" id="cashstgcount" value="<?= mysqli_num_rows($approval_stage_qryca); ?>" name="cashstgcount">
                  </div>
                </div>
              </div>
              <?php
              while ($getapprovalca = mysqli_fetch_object($approval_stage_qryca)) {
                $sl++;
              ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2" id="append<?= $sl; ?>">
                  <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                    <h5>Approval In Financial With Cash Range( <strong class="text-danger"><?php if ($sl == 1) {
                                                                                              echo "Final approval and it is fixed";
                                                                                            } else {
                                                                                              echo "Approval";
                                                                                            } ?></strong> )</h5>
                    <div class="form-row">
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="minamt">Minimum Amount</label><br>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="hidden" name="cincid[]" id="incid" value="<?= $sl; ?>">
                            <input type="hidden" name="cashstatus" id="cashstatus" value="1">
                            <input type="number" class="form-control cashminamt" name="minamt[]" id="minamt<?= $sl; ?>" value="<?= $getapprovalca->min_amt; ?>" autocomplete="off" min=0 oninput="validity.valid||(value='');">
                          </div>
                          <div class="col-md-12" id="errorminamt<?= $sl; ?>" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="maxamt_minamt<?= $sl; ?>"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="maxamt">Maximum Amount</label><br>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="number" step="0.01" class="form-control ClsUserName cashmaxamt" name="maxamt[]" id="maxamt<?= $sl; ?>" placeholder="₹ 0.00" autocomplete="off" value="<?= $getapprovalca->max_amt; ?>" min=0 oninput="validity.valid||(value='');">
                          </div>
                          <div class="col-md-12" id="errormaxamt<?= $sl; ?>" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="maxamt_msg<?= $sl; ?>"></strong>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-row">
                      <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1" style="border: 3px double #1f5d4b; border-radius: 10px;" id="appendstage">
                        <?php
                        $i = 0;
                        $appr_stages = mysqli_query($con, "SELECT *  FROM module_approval_matrix_details WHERE parent_id = '" . $_GET['id'] . "' AND min_amt = '" . $getapprovalca->min_amt . "' AND max_amt = '" . $getapprovalca->max_amt . "' AND status = '1'");
                        $stagecount = mysqli_num_rows($appr_stages);
                        while ($getstages = mysqli_fetch_object($appr_stages)) {
                          $i++;
                        ?>

                          <script type="text/javascript">
                            $(document).ready(function() {
                              $('#cashapprvempnm<?= $sl . $i; ?>').select2();
                              $("#cashis_parallel<?= $sl . $i; ?>").change(function() {
                                if (this.checked) {
                                  $("#cashparallelval<?= $sl . $i; ?>").val('1');
                                } else {
                                  $("#cashparallelval<?= $sl . $i; ?>").val('0');
                                }
                              });
                            });
                          </script>
                          <div class="form-row" id="newEmp<?= $sl . $i; ?>">
                            <div class="form-row">
                              <!-- Stage Number -->
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <label for="aproval_stage">Stage Number</label>
                                  <?php if ($getstages->stage_no != 0) {
                                    if ($getstages->stage_no == 1) {
                                      $stageno = '1st stage';
                                    }
                                    if ($getstages->stage_no == 2) {
                                      $stageno = '2nd stage';
                                    }
                                    if ($getstages->stage_no == 3) {
                                      $stageno = '3rd stage';
                                    }
                                    if ($getstages->stage_no == 4) {
                                      $stageno = '4th stage';
                                    }
                                    if ($getstages->stage_no == 5) {
                                      $stageno = '5th stage';
                                    }
                                    if ($getstages->stage_no == 6) {
                                      $stageno = '6th stage';
                                    }
                                    if ($getstages->stage_no == 7) {
                                      $stageno = '7th stage';
                                    }
                                    if ($getstages->stage_no == 8) {
                                      $stageno = '8th stage';
                                    }
                                    if ($getstages->stage_no == 9) {
                                      $stageno = '9th stage';
                                    }
                                    if ($getstages->stage_no == 10) {
                                      $stageno = '10th stage';
                                    }
                                  ?>
                                    <input type="text" id="cashstage_name1" class="form-control cashstage_no<?= $sl; ?>" placeholder="Stage Name" autocomplete="off" value="<?= $stageno; ?>" readonly>
                                  <?php } else {
                                  ?>
                                    <input type="text" id="cashstage_no" class="form-control cashstage_no" value="<?php
                                                                                                                  if ($getstages->stage_no == 0) {
                                                                                                                    echo 'Final Stage';
                                                                                                                  } ?>" readonly>
                                  <?php } ?>
                                  <input type="hidden" name="cashstage_no<?= $sl; ?>[]" value="<?= $getstages->stage_no; ?>">
                                  <div class="col-md-12" id="errorstageno1" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="estageno1"></strong>
                                  </div>
                                </div>
                              </div>
                              <!-- Stage Name -->
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <label for="aproval_stage">Stage Name</label>
                                  <input type="text" name="cashaproval_stage<?= $sl; ?>[]" id="cashstage_name1" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" value="<?= $getstages->stage; ?>">
                                  <input type="hidden" name="cashis_fixed<?= $sl; ?>[]" id="cashis_fixed1" value="<?php if ($i == 1) {
                                                                                                                    echo 1;
                                                                                                                  } else {
                                                                                                                    echo 0;
                                                                                                                  } ?>">
                                  <div class="col-md-12" id="errorstage1" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="estage1"></strong>
                                  </div>
                                </div>
                              </div>
                              <!-- Postion -->
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <label for="abbr">Postion</label>
                                  <select class="form-control cashabbr" name="cashabbr<?= $sl; ?>[]" id="cashabbr<?= $i; ?>" onchange="CashGetPos(this.value,<?= $sl . $i; ?>)">
                                    <option value="">--- Select Postion ---</option>
                                    <option value="BH" <?php if (($getstages->emp_type) == 'BH') {
                                                          echo 'selected';
                                                        } ?>>Business Unit Head</option>
                                    <option value="ZH" <?php if (($getstages->emp_type) == 'ZH') {
                                                          echo 'selected';
                                                        } ?>>Zonal Head</option>
                                    <option value="DH" <?php if (($getstages->emp_type) == 'DH') {
                                                          echo 'selected';
                                                        } ?>>Department Head</option>
                                    <option value="VH" <?php if (($getstages->emp_type) == 'VH') {
                                                          echo 'selected';
                                                        } ?>>Vertical Head</option>
                                    <option value="PM" <?php if (($getstages->emp_type) == 'PM') {
                                                          echo 'selected';
                                                        } ?>>Project Manager</option>
                                    <option value="PI" <?php if (($getstages->emp_type) == 'PI') {
                                                          echo 'selected';
                                                        } ?>>Project Incharge</option>
                                    <option value="IN" <?php if (($getstages->emp_type) == 'IN') {
                                                          echo 'selected';
                                                        } ?>>Individual</option>
                                    <option value="RA" <?php if (($getstages->emp_type) == 'RA') {
                                                          echo 'selected';
                                                        } ?>>Reporting Authority</option>
                                    <option value="SM" <?php if (($getstages->emp_type) == 'SM') {
                                                          echo 'selected';
                                                        } ?>>Segment Manager</option>
                                    <option value="FM" <?php if (($getstages->emp_type) == 'FM') {
                                                          echo 'selected';
                                                        } ?>>Factory Manager</option>
                                                        <option value="LM" <?php if (($getstages->emp_type) == 'LM') {
                                                                              echo 'selected';
                                                                            } ?>>Location Manager</option>
                                  </select>
                                  <div class="col-md-12" id="errorabbr1" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="eabbr1"></strong>
                                  </div>
                                </div>
                              </div>
                              <!-- Approval employee -->
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp<?= $sl . $i; ?>" style="display:<?php if (($getstages->emp_type) != 'IN') {
                                                                                                                                    echo 'none;';
                                                                                                                                  } ?>">
                                <div class="form-group">
                                  <label for="">Approval Employee</label>
                                  <select class="form-control cashapprvempnm" name="cashapprvemp<?= $sl . $i; ?>[]" id="cashapprvempnm<?= $sl . $i; ?>" multiple="multiple">
                                    <?php
                                    $parentid = $getstages->id;
                                    $stage = $getstages->stage;
                                    $array = array();
                                    $res = "SELECT emp_id FROM `module_approval_employee_details` WHERE `parent_id`=" . $parentid . " AND stage_name = '" . $stage . "'";
                                    $eres = mysqli_query($con, $res);
                                    while ($resdata = mysqli_fetch_object($eres)) {
                                      $array[] = $resdata->emp_id;
                                    }
                                    $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                    $efq = mysqli_query($con, $eq);
                                    while ($egq = mysqli_fetch_object($efq)) {
                                      $eid = $egq->id;
                                    ?>
                                      <option value="<?= $egq->id; ?>" <?php if (in_array($eid, $array)) { ?>selected="selected" <?php } ?>><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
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
                                  <textarea name="cashmessage<?= $sl; ?>[]" id="cashmessage1" class="form-control cashmessage" rows="1" placeholder="Enter Remark"><?= $getstages->remarks; ?></textarea>
                                  <div class="col-md-12" id="errormessage1" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="emessage1"></strong>
                                  </div>
                                </div>
                              </div>
                              <!-- TAT -->
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <label for="tat">TAT</label>
                                  <input type="number" min="1" name="cashtat<?= $sl; ?>[]" id="cashtat1" class="form-control cashtat" placeholder="Days" value="<?= $getstages->tat; ?>">
                                  <div class="col-md-12" id="errortat1" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="etat1"></strong>
                                  </div>
                                </div>
                              </div>
                              <!-- parallel -->
                              <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12" style="display:<?php if ($getstages->emp_type != 'IN') {
                                                                                                  echo 'none;';
                                                                                                } ?>" id="cashparalleldiv<?= $sl . $i; ?>">
                                <div class="form-group mb-0 mt-3">
                                  <input type="checkbox" name="" id="cashis_parallel<?= $sl . $i; ?>" <?php if ($getstages->is_parallel == 1) {
                                                                                                        echo 'checked';
                                                                                                      } ?>>
                                  <input type="hidden" id="cashparallelval<?= $sl . $i; ?>" value=<?= $getstages->is_parallel; ?> name="cashis_parallel<?= $sl; ?>[]">
                                  <label for="tat">Is Parallel</label>
                                </div>
                              </div>
                              <?php /*if (($getstages->emp_type) == 'IN') { ?>
                              <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12"  id="cashparalleldiv<?= $sl . $i; ?>">
                                <div class="form-group mb-0 mt-3">
                                  <input type="checkbox" name="" id="cashis_parallel<?= $sl . $i; ?>" <?php if ($getstages->is_parallel == 1) {
                                                                                                        echo 'checked';
                                                                                                      } ?>>
                                  <input type="hidden" id="cashparallelval<?= $sl . $i; ?>" value=<?= $getstages->is_parallel; ?> name="cashis_parallel<?= $sl; ?>[]">
                                  <label for="tat">Is Parallel</label>
                                </div>
                              </div>
                              <?php } */
                              if ($i != 1) {
                              ?>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                                  <div class="form-group">
                                    <button type="button" class="btn btn-danger" style="margin-left: 40px;margin-top: 25px;" onclick="innerstgremove('<?= $sl . $i; ?>')">x</button>
                                  </div>
                                </div>
                              <?php } ?>
                            </div>
                          </div>
                        <?php } ?>
                        <div class="form-row" id="newEmpdiv<?= $sl; ?>">
                        </div>
                      </div>
                      <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                        <div class="form-group text-center">
                          <label>Add Stage</label><br>
                          <button type="button" class="btn btn-primary" id="addEmp<?= $sl; ?>" onclick="addstage('<?= $sl; ?>')"><strong>+</strong></button>
                          <input type="hidden" id="stgcount<?= $sl; ?>" value="<?= $stagecount; ?>" name="stgcount<?= $sl; ?>">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php }
            } else { ?>


              <div class="col-lg-1" style="padding-left: 40px; padding-top: 15px;" id="">
                <div class="form-group">
                  <label>Add Stage</label>
                  <div><button type="button" class="btn btn-primary" id="addStg2"><strong>+</strong></button>
                    <input type="hidden" id="cashstgcount" value="1" name="cashstgcount">
                  </div>
                </div>
              </div>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                  <!-- <h5>Approval In Financial With Cash Range( <strong class="text-danger">Final approval and it is fixed</strong> )</h5> -->
                  <div class="form-row">
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="minamt">Minimum Amount</label><br>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <!-- <input type="hidden" name="cashis_fixed[]" id="cashis_fixed1" value="1"> -->
                          <input type="hidden" name="cashstatus" id="cashstatus" value="1">
                          <input type="hidden" name="cincid[]" id="incid" value="1">
                          <input type="number" class="form-control cashminamt" name="minamt[]" id="minamt1" value="0.00" autocomplete="off" min=0 oninput="validity.valid||(value='');">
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
                          <input type="number" step="0.01" class="form-control ClsUserName cashmaxamt" name="maxamt[]" id="maxamt1" onchange="blnscash(this.value,1);cash_count(this.value,1)" placeholder="₹ 0.00" autocomplete="off" required min=0 oninput="validity.valid||(value='');">
                        </div>
                        <div class="col-md-12" id="errormaxamt1" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="maxamt_msg1"></strong>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-row">
                    <?php //if (!isset($_GET['id'])) { 
                    ?>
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
                            <input type="hidden" name="cashis_fixed1[]" id="cashis_fixed1" value="1">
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
                              $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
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
                    <?php //} 
                    ?>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                      <div class="form-group text-center">
                        <label>Add Stage</label><br>
                        <button type="button" class="btn btn-primary" id="addEmp">+</button>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                  <div class="form-group">
                    <button type="button" class="btn btn-primary" id="addStg1">+</button>
                  </div>
                </div> -->
              </div>
            <?php } ?>
          </div>
          <?php // } 
          ?>


          <div class="form-group">
            <button type="button" class="btn btn-success btn-sm" style="margin-top: 15px; float: right;font-weight: bold;color:black;" onclick="validate()">Update</button>
            <input type="hidden" name="aprid" value="<?= $_GET['id']; ?>">
            <!-- <input type="hidden" name="fin_sts" value="<?= $fetch->financial_status; ?>"> -->
          </div>
        </form>

      </div>
    </div>
    <?php require_once('../footer.php'); ?>
  </div> <!-- //.wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>
</body>

</html>