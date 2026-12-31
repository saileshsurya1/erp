<?php
require_once('../config.php');
require_once('../auth.php');
?>
<?php
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $get_data = mysqli_query($con, "SELECT x.*,y.* FROM module_approval_matrix x INNER JOIN module_approval_matrix_details y ON x.id = y.parent_id WHERE x.id = '$id'");
  $fetch = mysqli_fetch_object($get_data);
  $updatestgecnt = mysqli_num_rows($get_data);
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
      initSelect2Field('.select2');
      initSelect2Field('.apprvempnm,#apprvempnm1,#cashapprvempnm1');

      var wrappers = $('#approval_stages');
      var add_buttons = $("#addStg");
      var a = <?php echo $updatestgecnt; ?>;
      var y = 1;
      // for non cash 
      $(add_buttons).click(function(e) {
        a++;
        y++;

        $(wrappers).append(`
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 mb-2" id="append${a}">
            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
              <div class="col-lg-12 col-md-12 col-sm-12 p-0 pt-1" style="margin-top: 10px;">
                <div class="form-row">
                  <!-- Stage Number -->
                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group">
                      <label for="aproval_stage">Stage Number</label>
                      <select name="stage_no[]" id="stage_no${a}" class="form-control stage_no">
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
                      <div class="col-md-12" id="errorstageno${a}" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="estageno${a}"></strong>
                      </div>
                    </div>
                  </div>

                  <!-- Stage Name -->
                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group">
                      <label for="aproval_stage">Stage Name</label>
                      <input type="hidden" name="incid[]" id="incid" value="${a}">
                      <input type="hidden" name="is_fixed[]" id="is_fixed${a}" value="0">
                      <input type="hidden" name="status" id="status" value="1">
                      <input type="text" name="aproval_stage[]" id="stage_name${a}" class="form-control aproval_stage" placeholder="Stage Name" autocomplete="off">
                      <div class="col-md-12" id="errorstage${a}" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="estage${a}"></strong>
                      </div>
                    </div>
                  </div>

                  <!-- Position -->
                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="apvl_postn${a}" style="display: block;">
                    <div class="form-group">
                      <label for="abbr">Postion</label>
                      <select class="form-control abbr" name="abbr[]" id="abbr${a}" onchange="GetPos(this.value,${a})">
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
                      <div class="col-md-12" id="errorabbr${a}" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="eabbr${a}"></strong>
                      </div>
                    </div>
                  </div>

                  <!-- Joint Approval Position -->
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="jp_apvl_postn${a}" style="display:none;">
                    <div class="form-group">
                      <label for="">Approval Postion</label>
                      <select class="form-control abbr select2" name="abbrjp${a}[]" multiple="multiple" id="abbrjp${a}">
                        <?php
                        $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                        $efq = mysqli_query($con, $eq);
                        while ($egq = mysqli_fetch_object($efq)) {
                        ?>
                          <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?> </option>
                        <?php } ?>
                      </select>
                      <div class="col-md-12" id="errorabbrjp${a}" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="eabbrjp${a}"></strong>
                      </div>
                    </div>
                  </div>

                  <!-- Approval Employee -->
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="apprvemp${a}" style="display:none;">
                    <div class="form-group">
                      <label for="">Approval Employee</label>
                      <select class="form-control apprvemp select2" name="apprvemp${a}[]" multiple="multiple" id="apprvempnm${a}">
                        <?php
                        $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                        $efq = mysqli_query($con, $eq);
                        while ($egq = mysqli_fetch_object($efq)) {
                        ?>
                          <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>)</option>
                        <?php } ?>
                      </select>
                      <div class="col-md-12" id="errorapprvemp${a}" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="eapprvemp${a}"></strong>
                      </div>
                    </div>
                  </div>

                  <!-- Remark -->
                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group">
                      <label for="">Status</label>
                      <textarea name="message[]" id="message${a}" class="form-control message" rows="1" placeholder="Enter Remark"></textarea>
                      <div class="col-md-12" id="errormessage${a}" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="emessage${a}"></strong>
                      </div>
                    </div>
                  </div>

                  <!-- TAT -->
                  <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                    <div class="form-group">
                      <label for="tat">TAT</label>
                      <input type="number" min="1" name="tat[]" id="tat${a}" class="form-control tat" placeholder="Days">
                      <div class="col-md-12" id="errortat${a}" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="etat${a}"></strong>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12" id="seqnc${a}" style="display:none;">
                    <div class="col-lg-2">
                        <label>Add Group</label><br>
                        <button type="button" class="btn btn-primary addGrp" id="addGrp" onclick="showSeqncDiv(${a})"><strong>+</strong></button>
                        
                    </div>
                    <div class="col-md-12 errorGroup" id="errorGroup${a}" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="errGrpMsg${a}">Please click to add group</strong>
                    </div>
                  </div>

                  <!-- Approval Type -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="paralleldiv${a}">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="apvl_type${a}">
                    <div class="form-group">
                      <label for="apvl_type${a}" style="font-size: 13px;">Approval Type</label><br>
                      <input type="radio" name="parallel[${a}]" id="Non_Parallel${a}" value="0" onclick="show_apvltype('is_parallel[${a}]',${a},this.value);" checked>
                      <label for="Non_Parallel${a}">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                      <input type="radio" name="parallel[${a}]" id="Parallel${a}" value="1" onclick="show_apvltype('is_parallel[${a}]',${a},this.value);" style="display:none;">
                      <label for="Parallel${a}" id="lbParallel${a}" style="display:none;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                      <input type="radio" name="parallel[${a}]" id="Joint_Parallel${a}" value="2" onclick="show_apvltype('is_parallel[${a}]',${a},this.value);">
                      <label for="Joint_Parallel${a}">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                      <input type="radio" name="parallel[${a}]" id="Sequence_Parallel${a}" value="3" onclick="show_apvltype('is_parallel[${a}]',${a},this.value);">
                      <label for="Sequence_Parallel${a}">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                      <input type="radio" name="parallel[${a}]" id="Common_Parallel${a}" value="4" onclick="show_apvltype('is_parallel[${a}]',${a},this.value);">
                      <label for="Common_Parallel${a}">Common_Parallel</label>
                      <input type="hidden" id="parallelval${a}" value="0" name="is_parallel[]">
                    </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
            <button class="btn btn-danger ml-1" id="rmv_stg${a}" style="margin-left: 40px;margin-top: 25px;"><strong>X</strong></button>
          </div>
        `);

        // Apply Select2 only after DOM is updated
        initSelect2Field('#abbr' + a + ', #abbrjp' + a + ', #apprvempnm' + a);

        // Remove button handler
        $('#rmv_stg' + a).click(function(e) {
          e.preventDefault();
          $('#append' + a).remove();
          // Optional: decrement counters if needed
        });

        setChecking(); // Keep your validation/setup function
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
      // non cash end
      //for noncash to cash edit used add stage button 
      var wrapper = $('#cash_approval_stages');
      var add_button1 = $("#addStg1");
      var x = 50; // Main stage counter
      var c = $("#cashstgcount").val(); // Stage count from input

      $(add_button1).click(function(e) {
        c++;
        x++;
        $("#cashstgcount").val(c);
        $(wrapper).append(`
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2" id="append">
                  <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                      <h5>Approval In Financial With Cash Range( <strong class="text-danger"> Approval</strong> )</h5>
                      <div class="form-row">
                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                  <label for="minamt">Minimum Amount</label><br>
                                  <div class="input-group">
                                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                      <input type="hidden" name="cashstatus" id="cashstatus1" value="1">
                                      <input type="hidden" name="cincid[]" id="incid${c}" value="${c}">
                                      <input type="hidden" name="cashstage_count_val${c}[]" id="cashstage_count_val${c}" value="${c}">
                                      <input type="number" step="0.01" class="form-control cashminamt" name="minamt[]" id="minamt${c}" autocomplete="off" min=0 oninput="validity.valid||(value='');">
                                  </div>
                                  <div class="col-md-12" id="errorminamt${c}" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 12px;" id="maxamt_minamt${c}"></strong>
                                  </div>
                              </div>
                          </div>
                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                  <label for="maxamt">Maximum Amount</label><br>
                                  <div class="input-group">
                                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                      <input type="number" step="0.01" class="form-control ClsUserName cashmaxamt" name="maxamt[]" id="maxamt${c}" placeholder="₹ 0.00" autocomplete="off" min=0 oninput="validity.valid||(value='');">
                                  </div>
                                  <div class="col-md-12" id="errormaxamt${c}" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 12px;" id="maxamt_msg${c}"></strong>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1" style="border: 3px double #1f5d4b; border-radius: 10px;">
                          <div class="form-row" id="newEmp${x}">
                              <!-- Stage Number -->
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                      <label for="cashstage_no${c}">Stage Number</label>
                                      <input type="text" class="form-control cashstage_no" name="" id="cashstage_no${c}" value="Final Stage" readonly>
                                      <input type="hidden" class="form-control stage_no" name="cashstage_no${c}[]" id="cashstage_no" value="0">
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                      <label for="cashstage_name${c}">Stage Name</label>
                                      <input type="text" name="cashaproval_stage${c}[]" id="cashstage_name${c}" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off">
                                      <input type="hidden" name="cashis_fixed${c}[]" id="cashis_fixed1" value="1">
                                      <div class="col-md-12" id="casherrorstage${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="cashestage${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn${x}" style="display: block;">
                                  <div class="form-group">
                                      <label for="cashabbr${c}">Position</label>
                                      <select class="form-control cashabbr select2" name="cashabbr${c}[]" id="cashabbr${c}" onchange="CashGetPos(this.value,'${x}')">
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
                                      <div class="col-md-12" id="casherrorabbr${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="casheabbr${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="cash_jp_apvl_postn${x}" style="display:none;">
                                  <div class="form-group">
                                      <label for="cash_abbrjp${c}">Approval Position</label>
                                      <select class="form-control abbr select2" name="cash_abbrjp${c}1[]" multiple="multiple" id="cash_abbrjp${c}">
                                          <?php
                                          $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                                          $efq = mysqli_query($con, $eq);
                                          while ($egq = mysqli_fetch_object($efq)) {
                                          ?>
                                              <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?></option>
                                          <?php } ?>
                                      </select>
                                      <div class="col-md-12" id="casherrorabbrjp${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="casheabbrjp${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp${x}" style="display:none;">
                                  <div class="form-group">
                                      <label for="cashapprvempnm${c}">Approval Employee</label>
                                      <select class="form-control apprvemp" name="cashapprvemp${c}1[]" multiple="multiple" id="cashapprvempnm${c}">
                                          <?php
                                          $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                          $efq = mysqli_query($con, $eq);
                                          while ($egq = mysqli_fetch_object($efq)) {
                                          ?>
                                              <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>)</option>
                                          <?php } ?>
                                      </select>
                                      <div class="col-md-12" id="casherrorapprvemp${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="casheapprvemp${c}"></strong>
                                      </div>
                                      <div class="col-md-12" id="casherrorapprvempjp${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="casheapprvempjp${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                      <label for="cashmessage${c}">Status</label>
                                      <textarea name="cashmessage${c}[]" id="cashmessage${c}" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                                      <div class="col-md-12" id="casherrormessage${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="cashemessage${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-1 col-md-2 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                      <label for="cashtat${c}">TAT</label>
                                      <input type="number" min="1" name="cashtat${x}[]" id="cashtat${c}" class="form-control cashtat" placeholder="Days">
                                      <div class="col-md-12" id="casherrortat${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="cashetat${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12" id="cashseqnc${c}" style="display:none;">
                                <div class="col-lg-2">
                                    <label>Add Group</label><br>
                                    <button type="button" class="btn btn-primary cashaddGrp" id="cashaddGrp" onclick="showcashSeqncDiv(${c})"><strong>+</strong></button>
                                </div>
                                <div class="col-md-12 errorGroup" id="casherrorGroup${c}" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="casherrGrpMsg${c}">Please click to add group</strong>
                                </div>
                              </div>
                              
                              <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12" id="cash_apvl_type${x}">
                                  <div class="form-group">
                                      <label for="cash_apvl_type${x}" style="font-size: 13px;">Approval Type</label><br>
                                      <input type="radio" name="cash_parallel${c}" id="cashNon_Parallel${x}" value="0" onclick="show_cash_apvltype('cashis_parallel${x}',${x},this.value);" checked><label for="cashNon_Parallel${x}">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                      <input type="radio" name="cash_parallel${c}" id="cashParallel${x}" value="1" onclick="show_cash_apvltype('cashis_parallel${x}',${x},this.value);" style="display:none;" disabled><label for="cashParallel${x}" id="cashlbParallel${x}" style="display:none;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                      <input type="radio" name="cash_parallel${c}" id="cashJoint_Parallel${x}" value="2" onclick="show_cash_apvltype('cashis_parallel${x}',${x},this.value);" disabled style="display:none;"><label for="cashJoint_Parallel${x}" style="display:none;">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                      <input type="radio" name="cash_parallel${c}" id="cashSequence_Parallel${x}" value="3" onclick="show_cash_apvltype('cashis_parallel${x}',${x},this.value);"style="display:none;"><label for="Sequence_Parallel${x}" style="display:none;">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                      <input type="radio" name="cash_parallel${c}" id="cashCommon_Parallel${x}" value="4" onclick="show_cash_apvltype('cashis_parallel${x}',${x},this.value);" style="display:none;" disabled><label for="cashCommon_Parallel${x}" style="display:none;">Common_Parallel</label>
                                      <input type="hidden" id="cashparallelval${x}" value="0" name="cashis_parallel${c}[]">
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                          <div class="form-group text-center">
                              <label>Add Stage</label><br>
                              <button type="button" class="btn btn-primary" id="addEmp${x}"><strong>+</strong></button>
                          </div>
                      </div>
                  </div>
                  <button class="btn btn-danger ml-1" id="rmv_stg${c}">X</button>
              </div>
          `);
        initSelect2Field('#cashapprvempnm' + c + ', #cash_abbrjp' + c + ', #cashabbr' + c);

        /* Append of cash under */
        var wrap = $("#newEmp" + x);
        var add_btn = $("#addEmp" + x);
        var z = $("#cashstage_count_val"+c).val();
        var y = 1; // Nested stage counter
        $(add_btn).click(function(e) {
          y++;
          var xy = parseInt(z.toString()); // Unique identifier for nested stage
          var yx = parseInt(z.toString() + y.toString());
          $(wrap).append(`
                  <div id="append3">
                    <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                      <!-- Stage Number -->
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                          <div class="form-group">
                              <label for="cashstage_no${yx}">Stage Number</label>
                              <select name="cashstage_no${z}[]" id="cashstage_no${yx}" class="form-control stage_no">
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
                              <div class="col-md-12" id="casherrorstageno${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="cashestageno${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                          <div class="form-group">
                              <label for="cashstage_name${yx}">Stage Name</label>
                              <input type="text" name="cashaproval_stage${z}[]" id="cashstage_name${yx}" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" required>
                              <input type="hidden" name="cashis_fixed${z}[]" id="cashis_fixed1" value="0">
                              <div class="col-md-12" id="casherrorstage${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="cashestage${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn${yx}" style="display: block;">
                          <div class="form-group">
                              <label for="cashabbr${yx}">Position</label>
                              <select class="form-control cashabbr select2" name="cashabbr${z}[]" id="cashabbr${yx}" onchange="CashGetPos(this.value,'${yx}')">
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
                              <div class="col-md-12" id="casherrorabbr${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="casheabbr${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="cash_jp_apvl_postn${yx}" style="display:none;">
                          <div class="form-group">
                              <label for="cash_abbrjp${yx}">Approval Position</label>
                              <select class="form-control abbr select2" name="cash_abbrjp${yx}[]" multiple="multiple" id="cash_abbrjp${yx}">
                                  <?php
                                  $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                                  $efq = mysqli_query($con, $eq);
                                  while ($egq = mysqli_fetch_object($efq)) {
                                  ?>
                                      <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?></option>
                                  <?php } ?>
                              </select>
                              <div class="col-md-12" id="casherrorabbrjp${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="casheabbrjp${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp${yx}" style="display:none;">
                          <div class="form-group">
                              <label for="cashapprvempnm${yx}">Approval Employee</label>
                              <select class="form-control apprvemp select2" name="cashapprvemp${yx}[]" multiple="multiple" id="cashapprvempnm${yx}" required>
                                  <?php
                                  $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                  $efq = mysqli_query($con, $eq);
                                  while ($egq = mysqli_fetch_object($efq)) {
                                  ?>
                                      <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>)</option>
                                  <?php } ?>
                              </select>
                              <div class="col-md-12" id="casherrorapprvemp${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="casheapprvemp${yx}"></strong>
                              </div>
                              <div class="col-md-12" id="casherrorapprvempjp${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="casheapprvempjp${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                          <div class="form-group">
                              <label for="cashmessage${yx}">Status</label>
                              <textarea name="cashmessage${z}[]" id="cashmessage${yx}" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                              <div class="col-md-12" id="casherrormessage${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="cashemessage${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-1 col-md-2 col-sm-6 col-xs-12">
                          <div class="form-group">
                              <label for="cashtat${yx}">TAT</label>
                              <input type="number" min="1" name="cashtat${z}[]" id="cashtat${yx}" class="form-control cashtat" placeholder="Days">
                              <div class="col-md-12" id="casherrortat${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="cashetat${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12" id="cashseqnc${yx}" style="display:none;">
                        <div class="col-lg-2">
                            <label>Add Group</label><br>
                            <button type="button" class="btn btn-primary cashaddGrp" id="cashaddGrp" onclick="showcashSeqncDiv(${yx})"><strong>+</strong></button>
                        </div>
                        <div class="col-md-12 errorGroup" id="casherrorGroup${yx}" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="casherrGrpMsg${yx}">Please click to add group</strong>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12" id="cash_apvl_type${yx}">
                          <div class="form-group mb-0 mt-3">
                              <label for="cash_apvl_type${yx}" style="font-size: 13px;">Approval Type</label><br>
                              <input type="radio" name="cash_parallel${yx}" id="cashNon_Parallel${yx}" value="0" onclick="show_cash_apvltype('cashis_parallel${yx}', '${yx}', this.value);" checked><label for="cashNon_Parallel${yx}">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel${yx}" id="cashParallel${yx}" value="1" onclick="show_cash_apvltype('cashis_parallel${yx}', '${yx}', this.value);" style="display:none;"><label for="cashParallel${yx}" id="cashlbParallel${yx}" style="display:none;" >Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel${yx}" id="cashJoint_Parallel${yx}" value="2" onclick="show_cash_apvltype('cashis_parallel${yx}', '${yx}', this.value);"><label for="cashJoint_Parallel${yx}">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel${yx}" id="cashSequence_Parallel${yx}" value="3" onclick="show_cash_apvltype('cashis_parallel${yx}',${yx},this.value);"><label for="Sequence_Parallel${yx}">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel${yx}" id="cashCommon_Parallel${yx}" value="4" onclick="show_cash_apvltype('cashis_parallel${yx}', '${yx}', this.value);"><label for="cashCommon_Parallel${yx}">Common_Parallel</label>
                              <input type="hidden" id="cashparallelval${yx}" value="0" name="cashis_parallel${z}[]">
                          </div>
                      </div>
                      </div>
                      <button class="btn btn-danger btn-xs mt-3" id="rmv_under${yx}">X</button>
                  </div>
              `);
          initSelect2Field("#cashapprvempnm" + yx + ", #cash_abbrjp" + yx + ", #cashabbr" + yx);
        });

        $(wrap).on("click", "[id^=rmv_under]", function(e) {
          $(this).parent('[id^=append3]').remove();
          y--;
        });

        $(wrapper).on("click", "[id^=rmv_stg]", function(e) {
          $(this).parent('[id^=append]').remove();
          x--;
          c--;
          $("#cashstgcount").val(c);
        });
      });


      //for cash range  edit used add stage button 
      var wrapper = $('#cash_approval_stages');
      var add_button2 = $("#addStg2");
      var x = 50; // Main stage counter
      var c = $("#cashstgcount").val(); // Stage count from input
      //var z = $("#cashstage_count_val"+c).val();
      $(add_button2).click(function(e) {
        c++;
        x++;
        $("#cashstgcount").val(c);
        $(wrapper).append(`
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2" id="append">
                  <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                      <h5>Approval In Financial With Cash Range( <strong class="text-danger"> Approval</strong> )</h5>
                      <div class="form-row">
                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                  <label for="minamt${c}">Minimum Amount</label><br>
                                  <div class="input-group">
                                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                      <input type="hidden" name="cashstatus" id="cashstatus1" value="1">
                                      <input type="hidden" name="cincid[]" id="incid${c}" value="${c}">
                                      <input type="hidden" name="cashstage_count_val${c}[]" id="cashstage_count_val${c}" value="${c}">
                                      <input type="number" step="0.01"class="form-control cashminamt" name="minamt[]" id="minamt${c}" autocomplete="off" min=0 oninput="validity.valid||(value='');">
                                  </div>
                                  <div class="col-md-12" id="errorminamt${c}" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 12px;" id="maxamt_minamt${c}"></strong>
                                  </div>
                              </div>
                          </div>
                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                  <label for="maxamt${c}">Maximum Amount</label><br>
                                  <div class="input-group">
                                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                      <input type="number" step="0.01" class="form-control ClsUserName cashmaxamt" name="maxamt[]" id="maxamt${c}" placeholder="₹ 0.00" autocomplete="off" min=0 oninput="validity.valid||(value='');">
                                  </div>
                                  <div class="col-md-12" id="errormaxamt${c}" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 12px;" id="maxamt_msg${c}"></strong>
                                  </div>
                              </div>
                          </div>
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                          <div class="form-group text-center">
                              <label>Add Stage</label><br>
                              <button type="button" class="btn btn-primary" id="addEmp${x}"><strong>+</strong></button>
                          </div>
                      </div>
                      </div>
                      <div class="form-row" id="newEmp${x}">
                            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1" style="border: 3px double #1f5d4b; border-radius: 10px;">
                              <!-- Stage Number -->
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                      <label for="cashstage_no${c}">Stage Number</label>
                                      <input type="text" class="form-control cashstage_no" name="" id="cashstage_no${c}" value="Final Stage" readonly>
                                      <input type="hidden" class="form-control stage_no" name="cashstage_no${c}[]" id="cashstage_no" value="0">
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                      <label for="cashstage_name${c}">Stage Name</label>
                                      <input type="text" name="cashaproval_stage${c}[]" id="cashstage_name${c}" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off">
                                      <input type="hidden" name="cashis_fixed${c}[]" id="cashis_fixed1" value="1">
                                      <div class="col-md-12" id="casherrorstage${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="cashestage${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn${x}" style="display: block;">
                                  <div class="form-group">
                                      <label for="cashabbr${c}">Position</label>
                                      <select class="form-control cashabbr select2" name="cashabbr${c}[]" id="cashabbr${c}" onchange="CashGetPos(this.value,'${x}')">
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
                                      <div class="col-md-12" id="casherrorabbr${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="casheabbr${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="cash_jp_apvl_postn${x}" style="display:none;">
                                  <div class="form-group">
                                      <label for="cash_abbrjp${c}">Approval Position</label>
                                      <select class="form-control abbr select2" name="cash_abbrjp${c}1[]" multiple="multiple" id="cash_abbrjp${c}">
                                          <?php
                                          $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                                          $efq = mysqli_query($con, $eq);
                                          while ($egq = mysqli_fetch_object($efq)) {
                                          ?>
                                              <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?></option>
                                          <?php } ?>
                                      </select>errorabbrjp
                                      <div class="col-md-12" id="casherrorabbrjp${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="casheabbrjp${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp${x}" style="display:none;">
                                  <div class="form-group">
                                      <label for="cashapprvempnm${c}">Approval Employee</label>
                                      <select class="form-control apprvemp" name="cashapprvemp${c}1[]" multiple="multiple" id="cashapprvempnm${c}">
                                          <?php
                                          $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                          $efq = mysqli_query($con, $eq);
                                          while ($egq = mysqli_fetch_object($efq)) {
                                          ?>
                                              <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>)</option>
                                          <?php } ?>
                                      </select>
                                      <div class="col-md-12" id="casherrorapprvemp${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="casheapprvemp${c}"></strong>
                                      </div>
                                      <div class="col-md-12" id="casherrorapprvempjp${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="casheapprvempjp${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                      <label for="cashmessage${c}">Status</label>
                                      <textarea name="cashmessage${c}[]" id="cashmessage${c}" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                                      <div class="col-md-12" id="casherrormessage${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="cashemessage${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-1 col-md-2 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                      <label for="cashtat${c}">TAT</label>
                                      <input type="number" min="1" name="cashtat${c}[]" id="cashtat${c}" class="form-control cashtat" placeholder="Days">
                                      <div class="col-md-12" id="casherrortat${c}" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="cashetat${c}"></strong>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12" id="cashseqnc${c}" style="display:none;">
                                <div class="col-lg-2">
                                    <label>Add Group</label><br>
                                    <button type="button" class="btn btn-primary cashaddGrp" id="cashaddGrp" onclick="showcashSeqncDiv(${c})"><strong>+</strong></button>
                                </div>
                                <div class="col-md-12 errorGroup" id="casherrorGroup${c}" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="casherrGrpMsg${c}">Please click to add group</strong>
                                </div>
                              </div>
                              <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12" id="cash_apvl_type${x}">
                                  <div class="form-group">
                                      <label for="cash_apvl_type${x}" style="font-size: 13px;">Approval Type</label><br>
                                      <input type="radio" name="cash_parallel${c}" id="cashNon_Parallel${x}" value="0" onclick="show_cash_apvltype('cashis_parallel${x}',${x},this.value);" checked><label for="cashNon_Parallel${x}">Non_Parallel</label>    
                                      <input type="radio" name="cash_parallel${c}" id="cashParallel${x}" value="1" onclick="show_cash_apvltype('cashis_parallel${x}',${x},this.value);" style="display:none;" disabled><label for="cashParallel${x}" id="cashlbParallel${x}" style="display:none;">Parallel</label>    
                                      <input type="radio" name="cash_parallel${c}" id="cashJoint_Parallel${x}" value="2" onclick="show_cash_apvltype('cashis_parallel${x}',${x},this.value);" style="display:none;" disabled><label for="cashJoint_Parallel${x}" style="display:none;">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                      <input type="radio" name="cash_parallel${c}" id="cashSequence_Parallel${x}" value="3" onclick="show_cash_apvltype('cashis_parallel${x}',${x},this.value);"style="display:none;"><label for="Sequence_Parallel${x}" style="display:none;">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                      <input type="radio" name="cash_parallel${c}" id="cashCommon_Parallel${x}" value="4" onclick="show_cash_apvltype('cashis_parallel${x}',${x},this.value);" style="display:none;" disabled><label for="cashCommon_Parallel${x}" style="display:none;">Common_Parallel</label>
                                      <input type="hidden" id="cashparallelval${x}" value="0" name="cashis_parallel${c}[]">
                                  </div>
                              </div>
                              
                            </div>
                      </div>

                  </div>

                  <button class="btn btn-danger ml-1" id="rmv_stg${c}">X</button>
              </div>
          `);
        initSelect2Field('#cashapprvempnm' + c + ', #cash_abbrjp' + c + ', #cashabbr' + c);

        /* Append of cash under */
        var wrap = $("#newEmp" + x);
        var add_btn = $("#addEmp" + x);
        var z = $("#cashstage_count_val"+c).val();
        var y = 1; // Nested stage counter
        $(add_btn).click(function(e) {
          y++;
          var xy = parseInt(z.toString()); // Unique identifier for nested stage
          var yx = parseInt(z.toString() + y.toString());
          $(wrap).append(`
                  <div id="append3">
                    <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;">
                      <!-- Stage Number -->
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                          <div class="form-group">
                              <label for="cashstage_no${yx}">Stage Number</label>
                              <select name="cashstage_no${z}[]" id="cashstage_no${yx}" class="form-control stage_no">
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
                              <div class="col-md-12" id="casherrorstageno${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="cashestageno${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                          <div class="form-group">
                              <label for="cashstage_name${yx}">Stage Name</label>
                              <input type="text" name="cashaproval_stage${z}[]" id="cashstage_name${yx}" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" required>
                              <input type="hidden" name="cashis_fixed${z}[]" id="cashis_fixed1" value="0">
                              <div class="col-md-12" id="casherrorstage${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="cashestage${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn${yx}" style="display: block;">
                          <div class="form-group">
                              <label for="cashabbr${yx}">Position</label>
                              <select class="form-control cashabbr seelect2" name="cashabbr${z}[]" id="cashabbr${yx}" onchange="CashGetPos(this.value,'${yx}')">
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
                              <div class="col-md-12" id="casherrorabbr${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="casheabbr${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="cash_jp_apvl_postn${yx}" style="display:none;">
                          <div class="form-group">
                              <label for="cash_abbrjp${yx}">Approval Position</label>
                              <select class="form-control abbr select2" name="cash_abbrjp${yx}[]" multiple="multiple" id="cash_abbrjp${yx}">
                                  <?php
                                  $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                                  $efq = mysqli_query($con, $eq);
                                  while ($egq = mysqli_fetch_object($efq)) {
                                  ?>
                                      <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?></option>
                                  <?php } ?>
                              </select>
                              <div class="col-md-12" id="casherrorabbrjp${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="casheabbrjp${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp${yx}" style="display:none;">
                          <div class="form-group">
                              <label for="cashapprvempnm${yx}">Approval Employee</label>
                              <select class="form-control apprvemp select2" name="cashapprvemp${yx}[]" multiple="multiple" id="cashapprvempnm${yx}" required>
                                  <?php
                                  $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                  $efq = mysqli_query($con, $eq);
                                  while ($egq = mysqli_fetch_object($efq)) {
                                  ?>
                                      <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>)</option>
                                  <?php } ?>
                              </select>
                              <div class="col-md-12" id="casherrorapprvemp${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="casheapprvemp${yx}"></strong>
                              </div>
                              <div class="col-md-12" id="casherrorapprvempjp${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="casheapprvempjp${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                          <div class="form-group">
                              <label for="cashmessage${yx}">Status</label>
                              <textarea name="cashmessage${z}[]" id="cashmessage${yx}" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                              <div class="col-md-12" id="casherrormessage${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="cashemessage${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-1 col-md-2 col-sm-6 col-xs-12">
                          <div class="form-group">
                              <label for="cashtat${yx}">TAT</label>
                              <input type="number" min="1" name="cashtat${z}[]" id="cashtat${yx}" class="form-control cashtat" placeholder="Days">
                              <div class="col-md-12" id="casherrortat${yx}" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="cashetat${yx}"></strong>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12" id="cashseqnc${yx}" style="display:none;">
                        <div class="col-lg-2">
                            <label>Add Group</label><br>
                            <button type="button" class="btn btn-primary cashaddGrp" id="cashaddGrp" onclick="showcashSeqncDiv(${yx})"><strong>+</strong></button>
                        </div>
                        <div class="col-md-12 errorGroup" id="casherrorGroup${yx}" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="casherrGrpMsg${yx}">Please click to add group</strong>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12" id="cash_apvl_type${yx}">
                          <div class="form-group mb-0 mt-3">
                              <label for="cash_apvl_type${yx}" style="font-size: 13px;">Approval Type</label><br>
                              <input type="radio" name="cash_parallel${yx}" id="cashNon_Parallel${yx}" value="0" onclick="show_cash_apvltype('cashis_parallel${yx}', '${yx}', this.value);" checked><label for="cashNon_Parallel${yx}">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel${yx}" id="cashParallel${yx}" value="1" onclick="show_cash_apvltype('cashis_parallel${yx}', '${yx}', this.value);" style="display:none;"><label for="cashParallel${yx}" id="cashlbParallel${yx}" style="display:none;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel${yx}" id="cashJoint_Parallel${yx}" value="2" onclick="show_cash_apvltype('cashis_parallel${yx}', '${yx}', this.value);"><label for="cashJoint_Parallel${yx}">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel${yx}" id="cashSequence_Parallel${yx}" value="3" onclick="show_cash_apvltype('cashis_parallel${yx}',${yx},this.value);"><label for="Sequence_Parallel${yx}">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel${yx}" id="cashCommon_Parallel${yx}" value="4" onclick="show_cash_apvltype('cashis_parallel${yx}', '${yx}', this.value);"><label for="cashCommon_Parallel${yx}">Common_Parallel</label>
                              <input type="hidden" id="cashparallelval${yx}" value="0" name="cashis_parallel${z}[]">
                          </div>
                      </div>
                      </div>
                      <button class="btn btn-danger btn-xs mt-3" id="rmv_under${yx}">X</button>
                  </div>
              `);
          initSelect2Field("#cashapprvempnm" + yx + ", #cash_abbrjp" + yx + ", #cashabbr" + yx);
        });

        $(wrap).on("click", "[id^=rmv_under]", function(e) {
          $(this).parent('[id^=append3]').remove();
          y--;
        });

        $(wrapper).on("click", "[id^=rmv_stg]", function(e) {
          $(this).parent('[id^=append]').remove();
          x--;
          c--;
          $("#cashstgcount").val(c);
        });
      });
    });

    // edit inside the group which are fetch while addd from add page
    function addstage(stid) {
      /* Append of cash under */
      var wrap = $("#newEmpdiv" + stid);
      var y = $("#stgcount" + stid).val();
      y++;
      $("#stgcount" + stid).val(y);
      var sty = stid + y; // Unique identifier for nested stage
      //alert(stid); // 1
      //alert(y); // 2
      //alert(sty); //12
      $(wrap).append(`
            <div id="append3">
              <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1" style="border: 3px double #1f5d4b; border-radius: 10px;">
                <!-- Stage Number check -->
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="cashstage_no${sty}">Stage Number</label>
                        <select name="cashstage_no${stid}[]" id="cashstage_no${sty}" class="form-control stage_no">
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
                        <div class="col-md-12" id="casherrorstageno${sty}" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="cashestageno${sty}"></strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="cashstage_name${sty}">Stage Name</label>
                        <input type="text" name="cashaproval_stage${stid}[]" id="cashstage_name${sty}" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" required>
                        <input type="hidden" name="cashis_fixed${stid}[]" id="cashis_fixed1" value="0">
                        <div class="col-md-12" id="casherrorstage${sty}" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="cashestage${sty}"></strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn${sty}" style="display: block;">
                    <div class="form-group">
                        <label for="cashabbr${sty}">Position</label>
                        <select class="form-control cashabbr" name="cashabbr${stid}[]" id="cashabbr${sty}" onchange="CashGetPos(this.value,'${sty}')">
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
                        <div class="col-md-12" id="casherrorabbr${sty}" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="casheabbr${sty}"></strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="cash_jp_apvl_postn${sty}" style="display:none;">
                    <div class="form-group">
                        <label for="cash_abbrjp${sty}">Approval Position</label>
                        <select class="form-control abbr select2" name="cash_abbrjp${sty}[]" multiple="multiple" id="cash_abbrjp${sty}">
                            <?php
                            $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                            $efq = mysqli_query($con, $eq);
                            while ($egq = mysqli_fetch_object($efq)) {
                            ?>
                                <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?></option>
                            <?php } ?>
                        </select>
                        <div class="col-md-12" id="casherrorabbrjp${sty}" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="casheabbrjp${sty}"></strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp${sty}" style="display:none;">
                    <div class="form-group">
                        <label for="cashapprvempnm${sty}">Approval Employee</label>
                        
                        <select class="form-control apprvemp" name="cashapprvemp${sty}[]" multiple="multiple" id="cashapprvempnm${sty}" required>
                            <?php
                            $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                            $efq = mysqli_query($con, $eq);
                            while ($egq = mysqli_fetch_object($efq)) {
                            ?>
                                <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>)</option>
                            <?php } ?>
                        </select>
                        <div class="col-md-12" id="casherrorapprvemp${sty}" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="casheapprvemp${sty}"></strong>
                        </div>
                        <div class="col-md-12" id="casherrorapprvempjp${sty}" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="casheapprvempjp${sty}"></strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="cashmessage${sty}">Status</label>
                        <textarea name="cashmessage${stid}[]" id="cashmessage${sty}" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                        <div class="col-md-12" id="casherrormessage${sty}" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="cashemessage${sty}"></strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-1 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="cashtat${sty}">TAT</label>
                        <input type="number" min="1" name="cashtat${stid}[]" id="cashtat${sty}" class="form-control cashtat" placeholder="Days">
                        <div class="col-md-12" id="casherrortat${sty}" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="cashetat${sty}"></strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12" id="cashseqnc${sty}" style="display:none;">
                  <div class="col-lg-2">
                      <label>Add Group</label><br>
                      <button type="button" class="btn btn-primary cashaddGrp" id="cashaddGrp" onclick="showcashSeqncDiv(${sty})"><strong>+</strong></button>
                  </div>
                  <div class="col-md-12 errorGroup" id="casherrorGroup${sty}" style="display:none;" align="center">
                      <strong style="color:red;font-size: 12px;" id="casherrGrpMsg${sty}">Please click to add group</strong>
                  </div>
                </div>
                <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12" id="cash_apvl_type${sty}">
                    <div class="form-group mb-0 mt-3">
                        <label for="cash_apvl_type${sty}" style="font-size: 13px;">Approval Type</label><br>
                        <input type="radio" name="cash_parallel${sty}" id="cashNon_Parallel${sty}" value="0" onclick="show_cash_apvltype('cashis_parallel${sty}', '${sty}', this.value);" checked><label for="cashNon_Parallel${sty}">Non_Parallel</label>    
                        <input type="radio" name="cash_parallel${sty}" id="cashParallel${sty}" value="1" onclick="show_cash_apvltype('cashis_parallel${sty}', '${sty}', this.value);" style="display:none;"><label for="cashParallel${sty}" id="cashlbParallel${sty}" style="display:none;">Parallel</label>    
                        <input type="radio" name="cash_parallel${sty}" id="cashJoint_Parallel${sty}" value="2" onclick="show_cash_apvltype('cashis_parallel${sty}', '${sty}', this.value);"><label for="cashJoint_Parallel${sty}">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="cash_parallel${sty}" id="cashSequence_Parallel${sty}" value="3" onclick="show_cash_apvltype('cashis_parallel${sty}',${sty},this.value);"><label for="Sequence_Parallel${sty}">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="cash_parallel${sty}" id="cashCommon_Parallel${sty}" value="4" onclick="show_cash_apvltype('cashis_parallel${sty}', '${sty}', this.value);"><label for="cashCommon_Parallel${sty}">Common_Parallel</label>
                        <input type="hidden" id="cashparallelval${sty}" value="0" name="cashis_parallel${stid}[]">
                    </div>
                </div>
              </div>
              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 mb-2 pt-1">
              <button class="btn btn-danger btn-xs mt-3" id="rmv_under${sty}">X</button>
              </div>
              
            </div>
        `);
      initSelect2Field("#cashapprvempnm" + sty + ", #cash_abbrjp" + sty + ", #cashabbr" + sty);

      $(wrap).on("click", "[id^=rmv_under]", function(e) {
        e.preventDefault(); // Prevent any form submission or button default behavior
        $(this).closest('#append3').remove(); // Remove the entire block
        y--;
        $("#stgcount" + stid).val(y);
      });
    }

    let groupTracker = {}; // Object to track counts per stage

    function showSeqncDiv(stageId) {
      const stage = parseInt(stageId);
      //$("#trackGrpcount" + stage).val(1);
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
              <input type="hidden" id="group${groupId}" name="grp_cnt_val[${groupId}]" value="${seqNum}">

              <br>
              <input type="radio" id="position_grp${groupId}" name="grp[${groupId}]" value="1" onclick="show_group('${groupId}', this.value);">
              <label for="position_grp${groupId}">Position</label>&nbsp;&nbsp;&nbsp;&nbsp;

              <input type="radio" id="emp_grp${groupId}" name="grp[${groupId}]" value="2" checked onclick="show_group('${groupId}', this.value);">
              <label for="emp_grp${groupId}">Employee</label>
              <br>

              <div class="form-group" id="pos_grp${groupId}" style="display: none;">
                <div class="col-lg-12 form-group">
                    <label>Approval Position</label>
                    <select class="form-control abbrGrp" id="abbrGrp${groupId}" name="abbrGrp${groupId}[]" multiple="multiple">
                      <?php
                      $sqeq = "SELECT * FROM `module_approval_position_details` ORDER BY `position_type` ASC";
                      $sqefq = mysqli_query($con, $sqeq);
                      while ($sqegq = mysqli_fetch_object($sqefq)) {
                        echo '<option value="' . $sqegq->position_type . '">' . $sqegq->position_name . '</option>';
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
                    <select class="form-control apprvGrpemp" id="apprvGrpemp${groupId}" name="apprvGrpemp${groupId}[]" multiple="multiple">
                      <?php
                      $sqeq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC";
                      $sqefq = mysqli_query($con, $sqeq);
                      while ($sqegq = mysqli_fetch_object($sqefq)) {
                        echo '<option value="' . $sqegq->id . '">' . $sqegq->fullname . ' (' . $sqegq->designation . ')</option>';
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

    function showcashSeqncDiv(stageId) {
      //alert(stageId);
      const stage = parseInt(stageId);

        const stageMap = {
          "101": 12,
          "102": 13,
          "103": 14,
          "104": 15,
          "105": 16,
          "106": 17,
          "107": 18,
          "108": 19
        };
      const chng_stage = stageMap[stage] || stage;
      //alert(chng_stage);
      if (!groupTracker[chng_stage]) groupTracker[chng_stage] = 1;
      //alert(stage);
      let seqNum = groupTracker[chng_stage];
      let groupId = `${chng_stage}${seqNum}`;
      //alert("groupId: " + groupId + " | groupNm: " + groupNm);

        // Button HTML - disabled for first group
        let btnHtml = `
          <button class="btn btn-danger btn-sm" 
            onclick="removecashGroup('${groupId}')"
            style="position: absolute; top: 0; right: 0; ${seqNum === 1 ? 'display: none;' : ''}">
            <strong>x</strong>
          </button>
        `;

        let html = `
          <div class="col-lg-10 col-md-2 col-sm-6 col-xs-12 mt-1 position-relative" id="cashsequnce${groupId}" 
              style="border: 3px double rgb(61, 239, 188); border-radius: 10px; margin-top:10px; padding-top: 10px;">

              ${btnHtml}

              <input type="hidden" id="cashgrp${groupId}" name="cashgrp_val[${groupId}]" value="2">
              <input type="hidden" id="cashgroupp${groupId}" name="cashgrp_cnt_val[${groupId}]" value="${seqNum}">
              <input type="hidden" id="cashgrpchk${groupId}" name="cashgrpchk[${groupId}]" value="${groupId}">

              <br>
              <input type="radio" id="cashposition_grp${groupId}" name="cashgrp[${groupId}]" value="1" onclick="show_cash_group('${groupId}', this.value);">
              <label for="cashposition_grp${groupId}">Position</label>&nbsp;&nbsp;&nbsp;&nbsp;

              <input type="radio" id="cashemp_grp${groupId}" name="cashgrp[${groupId}]" value="2" checked onclick="show_cash_group('${groupId}', this.value);">
              <label for="cashemp_grp${groupId}">Employee</label>
              <br>

              <div class="form-group" id="cashpos_grp${groupId}" style="display: none;">
                <div class="col-lg-12 form-group">
                    <label>Approval Position</label>
                    <select class="form-control abbrGrp" id="cashabbrGrp${groupId}" name="cashabbrGrp${groupId}[]" multiple="multiple">
                      <?php
                      $sqeq = "SELECT * FROM `module_approval_position_details` ORDER BY `position_type` ASC";
                      $sqefq = mysqli_query($con, $sqeq);
                      while ($sqegq = mysqli_fetch_object($sqefq)) {
                        echo '<option value="' . $sqegq->position_type . '">' . $sqegq->position_name . '</option>';
                      }
                      ?>
                    </select>
                </div>
                <div class="col-md-12 errorGrpApprv" id="casherrorGrpApprv${groupId}" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="casherrGrpMsg${groupId}">Please Select Atleast 2 Position</strong>
                </div>
              </div>

              <div class="form-group" id="cashempl_grp${groupId}" style="display: block;">
                <div class="col-lg-12 form-group">
                    <label>Approval Employee</label>
                    <select class="form-control apprvGrpemp" id="cashapprvGrpemp${groupId}" name="cashapprvGrpemp${groupId}[]" multiple="multiple">
                      <?php
                      $sqeq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC";
                      $sqefq = mysqli_query($con, $sqeq);
                      while ($sqegq = mysqli_fetch_object($sqefq)) {
                        echo '<option value="' . $sqegq->id . '">' . $sqegq->fullname . ' (' . $sqegq->designation . ')</option>';
                      }
                      ?>
                    </select>
                    
                </div>
                <div class="col-md-12 errorGrpApprvemp" id="casherrorGrpApprvemp${groupId}" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="casherrEmpMsg${groupId}">Please Select Atleast 2 Employee</strong>
                </div>
              </div>


          </div>
        `;

      $(`#cashseqnc${stage}`).append(html);
      initSelect2Field(`#cashabbrGrp${groupId}, #cashapprvGrpemp${groupId}`);
      groupTracker[chng_stage]++;
    }

    function showfetchSeqncDiv(stageId, currentGroupId) {
      const stage = parseInt(stageId);
      if (!groupTracker[stage]) groupTracker[stage] = currentGroupId;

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
            <input type="hidden" id="group${groupId}" name="grp_cnt_val[${groupId}]" value="${seqNum}">

            <br>
            <input type="radio" id="position_grp${groupId}" name="grp[${groupId}]" value="1" onclick="show_group('${groupId}', this.value);">
            <label for="position_grp${groupId}">Position</label>&nbsp;&nbsp;&nbsp;&nbsp;

            <input type="radio" id="emp_grp${groupId}" name="grp[${groupId}]" value="2" checked onclick="show_group('${groupId}', this.value);">
            <label for="emp_grp${groupId}">Employee</label>
            <br>

            <div class="form-group" id="pos_grp${groupId}" style="display: none;">
              <div class="col-lg-12 form-group">
                  <label>Approval Position</label>
                  <select class="form-control abbrGrp" id="abbrGrp${groupId}" name="abbrGrp${groupId}[]" multiple="multiple">
                    <?php
                    $sqeq = "SELECT * FROM `module_approval_position_details` ORDER BY `position_type` ASC";
                    $sqefq = mysqli_query($con, $sqeq);
                    while ($sqegq = mysqli_fetch_object($sqefq)) {
                      echo '<option value="' . $sqegq->position_type . '">' . $sqegq->position_name . '</option>';
                    }
                    ?>
                  </select>
              </div>
              <div class="col-md-12 errorGrpApprv" id="errorGrpApprv${groupId}" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="errGrpMsg${groupId}">Please Select Atleast 1 Position</strong>
              </div>
            </div>

            <div class="form-group" id="empl_grp${groupId}" style="display: block;">
              <div class="col-lg-12 form-group">
                  <label>Approval Employee</label>
                  <select class="form-control apprvGrpemp" id="apprvGrpemp${groupId}" name="apprvGrpemp${groupId}[]" multiple="multiple">
                    <?php
                    $sqeq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC";
                    $sqefq = mysqli_query($con, $sqeq);
                    while ($sqegq = mysqli_fetch_object($sqefq)) {
                      echo '<option value="' . $sqegq->id . '">' . $sqegq->fullname . ' (' . $sqegq->designation . ')</option>';
                    }
                    ?>
                  </select>
                  
              </div>
              <div class="col-md-12 errorGrpApprvemp" id="errorGrpApprvemp${groupId}" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="errEmpMsg${groupId}">Please Select Atleast 1 Employee</strong>
              </div>
            </div>


        </div>
      `;

      $(`#seqnc${stage}`).append(html);
      initSelect2Field(`#abbrGrp${groupId}, #apprvGrpemp${groupId}`);
      groupTracker[stage]++;
    }

    function showcashfetchSeqncDiv(stageId, currentGroupId) {
      const stage = parseInt(stageId);
      //alert(stage);
      if (!groupTracker[stage]) groupTracker[stage] = currentGroupId;

      let seqNum = groupTracker[stage];
      let groupId = `${stage}${seqNum}`;
      //alert(groupId);
      let btnHtml = `
          <button class="btn btn-danger btn-sm" 
            onclick="removecashGroup('${groupId}')"
            style="position: absolute; top: 0; right: 0; ${seqNum === 1 ? 'display: none;' : ''}">
            <strong>x</strong>
          </button>
        `;
      let html = `
        <div class="col-lg-10 col-md-2 col-sm-6 col-xs-12 mt-1 position-relative" id="cashsequnce${groupId}" 
            style="border: 3px double rgb(61, 239, 188); border-radius: 10px; margin-top:10px; padding-top: 10px;">

            ${btnHtml}

            <input type="hidden" id="cashgrp${groupId}" name="cashgrp_val[${groupId}]" value="2">
            <input type="hidden" id="cashgroupp${groupId}" name="cashgrp_cnt_val[${groupId}]" value="${seqNum}">
            <input type="hidden" id="cashgrpchk${groupId}" name="cashgrpchk[${groupId}]" value="${groupId}">

            <br>
            <input type="radio" id="cashposition_grp${groupId}" name="cashgrp[${groupId}]" value="1" onclick="show_cash_group('${groupId}', this.value);">
            <label for="cashposition_grp${groupId}">Position</label>&nbsp;&nbsp;&nbsp;&nbsp;

            <input type="radio" id="cashemp_grp${groupId}" name="cashgrp[${groupId}]" value="2" checked onclick="show_cash_group('${groupId}', this.value);">
            <label for="cashemp_grp${groupId}">Employee</label>
            <br>

            <div class="form-group" id="cashpos_grp${groupId}" style="display: none;">
              <div class="col-lg-12 form-group">
                  <label>Approval Position</label>
                  <select class="form-control abbrGrp" id="cashabbrGrp${groupId}" name="cashabbrGrp${groupId}[]" multiple="multiple">
                    <?php
                    $sqeq = "SELECT * FROM `module_approval_position_details` ORDER BY `position_type` ASC";
                    $sqefq = mysqli_query($con, $sqeq);
                    while ($sqegq = mysqli_fetch_object($sqefq)) {
                      echo '<option value="' . $sqegq->position_type . '">' . $sqegq->position_name . '</option>';
                    }
                    ?>
                  </select>
              </div>
              <div class="col-md-12 errorGrpApprv" id="casherrorGrpApprv${groupId}" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="casherrGrpMsg${groupId}">Please Select Atleast 1 Position</strong>
              </div>
            </div>

            <div class="form-group" id="cashempl_grp${groupId}" style="display: block;">
              <div class="col-lg-12 form-group">
                  <label>Approval Employee</label>
                  <select class="form-control apprvGrpemp" id="cashapprvGrpemp${groupId}" name="cashapprvGrpemp${groupId}[]" multiple="multiple">
                    <?php
                    $sqeq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC";
                    $sqefq = mysqli_query($con, $sqeq);
                    while ($sqegq = mysqli_fetch_object($sqefq)) {
                      echo '<option value="' . $sqegq->id . '">' . $sqegq->fullname . ' (' . $sqegq->designation . ')</option>';
                    }
                    ?>
                  </select>
                  
              </div>
              <div class="col-md-12 errorGrpApprvemp" id="casherrorGrpApprvemp${groupId}" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="casherrEmpMsg${groupId}">Please Select Atleast 1 Employee</strong>
              </div>
            </div>


        </div>
      `;

      $(`#cashseqnc${stage}`).append(html);
      initSelect2Field(`#cashabbrGrp${groupId}, #cashapprvGrpemp${groupId}`);
      groupTracker[stage]++;
    }



    function removeGroup(groupId) {
      $(`#sequnce${groupId}`).remove();
    }

    function removecashGroup(groupId) {
      $(`#cashsequnce${groupId}`).remove();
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

    function show_cash_group(pos, value) {
      if (value === '1') {
        $("#cashpos_grp" + pos).show();
        $("#cashempl_grp" + pos).hide();
        $("#cashgrp" + pos).val('1');
        initSelect2Field("#cashabbrGrp" + pos);
      } else if (value === '2') {
        $("#cashempl_grp" + pos).show();
        $("#cashpos_grp" + pos).hide();
        $("#cashgrp" + pos).val('2');
        initSelect2Field("#cashapprvGrpemp" + pos);
      } else {
        $("#cashpos_grp" + pos).hide();
        $("#cashempl_grp" + pos).hide();
        $("#cashgrp" + pos).val('0');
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

    function show_apvltype(posval, incid, value) {

      if (value == "1") { // Parallel
        $("#abbrjp" + incid).val("").trigger('change');
        $("#jp_apvl_postn" + incid).hide();
        $("#apprvemp" + incid).show();
        $("#apvl_postn" + incid).show();
        $("#seqnc" + incid).hide();
        $("#parallelval" + incid).val('1');
        initSelect2Field("#abbr" + incid + ", #apprvempnm" + incid);
      } else if (value == "2") { // Joint Parallel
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
      } else if (value == "4") { // Common Parallel
        $("#abbr" + incid).val("").trigger('change');
        $("#jp_apvl_postn" + incid).show();
        $("#apprvemp" + incid).show();
        $("#apvl_postn" + incid).hide();
        $("#seqnc" + incid).hide();
        $("#parallelval" + incid).val('4');
        initSelect2Field("#abbrjp" + incid + ", #apprvempnm" + incid);
      } else { // Non-Parallel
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

    function show_cash_apvltype(posval, incid, value) {
      var apvl_type_nm = value;
      if (value == "1") {
        $("#cash_abbrjp" + incid).val("").trigger('change');
        $("#cash_jp_apvl_postn" + incid).hide();
        $("#cashapprvemp" + incid).show();
        $("#cash_apvl_postn" + incid).show();
        $("#cashseqnc" + incid).hide();
        $("#cashparallelval" + incid).val('1');
        initSelect2Field("#cashabbr" + incid + ", #cashapprvempnm" + incid);
      } else if (value == "2") {
        $("#cashabbr" + incid).val("").trigger('change');
        $("#cash_jp_apvl_postn" + incid).show();
        $("#cashapprvemp" + incid).show();
        $("#cash_apvl_postn" + incid).hide();
        $("#cashseqnc" + incid).hide();
        $("#cashparallelval" + incid).val('2');
        initSelect2Field("#cash_abbrjp" + incid + ", #cashapprvempnm" + incid);
      } else if (value == "3") {
        $("#cashabbr" + incid).val("").trigger('change');
        $("#cashabbrjp" + incid).val("").trigger('change');
        $("#cash_apvl_postn" + incid).hide();
        $("#cash_jp_apvl_postn" + incid).hide();
        $("#cashapprvemp" + incid).hide();
        $("#cashapvl_postn" + incid).hide();
        $("#cashseqnc" + incid).show();
        $("#cashparallelval" + incid).val('3');
        showcashSeqncDiv(incid);
      } else if (value == "4") {
        $("#cashabbr" + incid).val("").trigger('change');
        $("#cash_jp_apvl_postn" + incid).show();
        $("#cashapprvemp" + incid).show();
        $("#cash_apvl_postn" + incid).hide();
        $("#cashseqnc" + incid).hide();
        $("#cashparallelval" + incid).val('4');
        initSelect2Field("#cash_abbrjp" + incid + ", #cashapprvempnm" + incid);
      } else {
        $("#cash_abbrjp" + incid).val("").trigger('change');
        $("#cash_jp_apvl_postn" + incid).hide();
        $("#cash_apvl_postn" + incid).show();
        $("#cashseqnc" + incid).hide();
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

    function show_cash_apvltype_type(posval, incid, value) {
        if (value == "1") {
        $("#cash_abbrjp" + incid).val("").trigger('change');
        $("#cash_jp_apvl_postn" + incid).hide();
        $("#cashapprvemp" + incid).show();
        $("#cash_apvl_postn" + incid).show();
        $("#cashseqnc" + incid).hide();
        $("#cashparallelval" + incid).val('1');
        initSelect2Field("#cashabbr" + incid + ", #cashapprvempnm" + incid);
      } else if (value == "2") {
        $("#cashabbr" + incid).val("").trigger('change');
        $("#cash_jp_apvl_postn" + incid).show();
        $("#cashapprvemp" + incid).show();
        $("#cash_apvl_postn" + incid).hide();
        $("#cashseqnc" + incid).hide();
        $("#cashparallelval" + incid).val('2');
        initSelect2Field("#cash_abbrjp" + incid + ", #cashapprvempnm" + incid);
      } else if (value == "3") {
        $("#cashabbr" + incid).val("").trigger('change');
        $("#cashabbrjp" + incid).val("").trigger('change');
        $("#cash_apvl_postn" + incid).hide();
        $("#cash_jp_apvl_postn" + incid).hide();
        $("#cashapprvemp" + incid).hide();
        $("#cashapvl_postn" + incid).hide();
        $("#cashseqnc" + incid).show();
        $("#cashparallelval" + incid).val('3');
        //showcashSeqncDiv(incid);
      } else if (value == "4") {
        $("#cashabbr" + incid).val("").trigger('change');
        $("#cash_jp_apvl_postn" + incid).show();
        $("#cashapprvemp" + incid).show();
        $("#cash_apvl_postn" + incid).hide();
        $("#cashseqnc" + incid).hide();
        $("#cashparallelval" + incid).val('4');
        initSelect2Field("#cash_abbrjp" + incid + ", #cashapprvempnm" + incid);
      } else {
        $("#cash_abbrjp" + incid).val("").trigger('change');
        $("#cash_jp_apvl_postn" + incid).hide();
        $("#cash_apvl_postn" + incid).show();
        $("#cashseqnc" + incid).hide();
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

    function CashGetPos(posval, incid) { //get designation details on change of abbrv. in finance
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
          $('#cashparallelval1' + incid).val(0);
          $('#cashparallelval' + incid).val(0);
          $('#cashNon_Parallel' + incid).prop('checked', true);
          $('#cashapprvemp' + incid).hide();
        }
        $('#cashparalleldiv' + incid).show();
        $('#cashParallel' + incid).hide();
        $('#cashlbParallel' + incid).hide();
      }
    }


    function stgremove(sl) {
      $('#append' + sl + '').remove();
    }

    function innerstgremove(sl) {
      $('#newEmp' + sl + '').remove();
      
      let firstKey = sl.toString().charAt(0);
      let $input = $('#stgcount' + firstKey);
      if ($input.length) {
        let currentVal = parseInt($input.val(), 10) || 0;
        if (currentVal > 0) {
          $input.val(currentVal - 1);
        }
      }
    }

    function innerstgrpemove(sl) {
      $('#append' + sl + '').remove();
    }

    function validate() {
      var total = ($(".aproval_stage").length);
      //alert(total);
      var cash_range_total = ($(".cashminamt").length);
      var cash_range_under_total = ($(".cashaproval_stage").length);
      var fin_sts = $("input[name='fin_sts']:checked").val();
      var csh_range = $("input[name='cash_range_req']:checked").val();
      var cashunder_stagename = document.querySelectorAll('[id^=cashstage_name]');
      var cashunder_Postion = $('[id^=cashabbr]:visible:enabled');
      var cashunder_cashmessage = document.querySelectorAll('[id^=cashmessage]');
      var cashunder_cashtat = document.querySelectorAll('[id^=cashtat]');
      var cashunder_emp = $('[id^=cashapprvempnm]:visible:enabled');
      var aprvl_message = $("#aprvl_message").val();
      if (aprvl_message == '') {
        $('#aprvl_msg').html("Please Mention briefly why you want to Add/Remove This !");
        $('#erroraprvl_msg').show().delay(20000).fadeOut();
        $("#aprvl_message").css("border", "2px solid #ec1313");
        $('#aprvl_message').focus();
        alert('Please Provide Some Message');
        return false;
      }
      // if ((total > 0) && (cash_range_under_total == 0)) {
      if ((total > 0) && (fin_sts == 0)) {
        for (let i = 1; i <= total; i++) {
          if ($("#stage_no" + i).val() === '') {
            $("#stage_no" + i).css("border", "2px solid #ec1313");
            $("#stage_no" + i).focus();
            $('#estageno' + i).html("Select Stage Number");
            alert('Select Stage Number');
            $('#errorstageno' + i).show().delay(20000).fadeOut();
            return false;
          } 

          if ($("#stage_name" + i).val() === '') {
            $("#stage_name" + i).css("border", "2px solid #ec1313");
            $("#stage_name" + i).focus();
            $('#estage' + i).html("Stage Name Should Fillup");
            alert('Stage Name Should Fillup');
            $('#errorstage' + i).show().delay(20000).fadeOut();
            return false;
          } 
          
          if ($("#apvl_postn" + i).is(":visible") && $("#abbr" + i).val() === '') {
            $("#abbr" + i).css("border", "2px solid #ec1313");
            $("#abbr" + i).focus();
            $('#eabbr' + i).html("Select Position");
            alert('Select Position');
            $('#errorabbr' + i).show().delay(20000).fadeOut();
            return false;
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
              let jpabbrVal = $("#abbrjp" + i).val() || [];   // array or null
              if (!jpabbrVal || jpabbrVal.length < 1) {
                  $("#abbrjp" + i).css("border", "2px solid #ec1313");
                  $("#abbrjp" + i).focus();
                  $('#eabbrjp' + i).html(typeLabel + " requires at least 1 positions");
                  $('#errorabbrjp' + i).show().delay(20000).fadeOut();
                  alert(typeLabel + " requires at least 1 positions");
                  return false;
              }

              let jpempVal = $("#apprvempnm" + i).val() || [];   // array or null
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
            $(`#seqnc${i} .position-relative`).each(function () {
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

          if ($("#message" + i).val() === '') {
            $("#message" + i).css("border", "2px solid #ec1313");
            $('#emessage' + i).html("Remark value should be fill up");
            $("#message" + i).focus();
            alert('Remark value should be fill up');
            $('#errormessage' + i).show().delay(20000).fadeOut();
            return false;
          } 
          
          if ($("#tat" + i).val() === '') {
            $("#tat" + i).css("border", "2px solid #ec1313");
            $('#etat' + i).html("TAT value should be fill up");
            $("#tat" + i).focus();
            alert('TAT value should be fill up');
            $('#errortat' + i).show().delay(20000).fadeOut();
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
              //location.reload();
            } else {
              alert(response);
              location.reload();

            }
          }
        });
      } else if ((cash_range_under_total > 0) && (fin_sts == 1)) {
        //alert(cash_range_under_total);
        for (let i = 1; i <= cash_range_total; i++) {
          let minAmt = $("#minamt" + i).val();
          let maxAmt = $("#maxamt" + i).val();
          let prevMaxAmt = i > 1 ? $("#maxamt" + (i - 1)).val() : null; // Get previous max amount

          if (minAmt == '') {
            $("#minamt" + i).css("border", "2px solid #ec1313");
            $('#maxamt_minamt' + i).html("Minimum Amount Should Fillup");
            $("#minamt" + i).focus();
            alert('Minimum Amount Should Fillup');
            $('#errorminamt' + i).show().delay(20000).fadeOut();
            return false;
          } else if (maxAmt == '') {
            $("#maxamt" + i).css("border", "2px solid #ec1313");
            $('#maxamt_msg' + i).html("Maximum Amount Should Fillup");
            $("#maxamt" + i).focus();
            alert('Maximum Amount Should Fillup');
            $('#errormaxamt' + i).show().delay(20000).fadeOut();
            return false;
          } else if (prevMaxAmt !== null && parseFloat(minAmt) <= parseFloat(prevMaxAmt)) {
            $("#minamt" + i).css("border", "2px solid #ec1313");
            $('#maxamt_minamt' + i).html("Minimum Amount should be greater than previous Maximum Amount");
            $("#minamt" + i).focus();
            alert('Minimum Amount should be greater than previous Maximum Amount');
            $('#errorminamt' + i).show().delay(20000).fadeOut();
            return false;
          } else if (parseFloat(maxAmt) <= parseFloat(minAmt)) {
            $("#maxamt" + i).css("border", "2px solid #ec1313");
            $('#maxamt_msg' + i).html("Maximum Amount should be greater than Minimum Amount");
            $("#maxamt" + i).focus();
            alert('Maximum Amount should be greater than Minimum Amount');
            $('#errormaxamt' + i).show().delay(20000).fadeOut();
            return false;
          }

          // Validate sub-stages for this cash stage
          let subStageCount = $(`[name='cashaproval_stage${i}[]']`).length;
          for (let j = 0; j < subStageCount; j++) {
            let id = i + "" + (j + 1);
            let first_add_id = i + "" + 0 + "" + (j + 1);
            let position = $("#cashabbr" + id).val();
            let empVal = $("#cashapprvempnm" + id).val() || [];
            let cashAbbrVal = $("#cash_abbrjp" + id).val() || [];

            let first_add_id_position = $("#cashabbr" + first_add_id).val();
            let first_add_id_empVal = $("#cashapprvempnm" + first_add_id).val() || [];
            let first_id_cashAbbrVal = $("#cash_abbrjp" + first_add_id).val() || [];

            // Individual
            if (position === 'IN' && empVal.length === 0) {
              $("#cashapprvempnm" + id).css("border", "2px solid #ec1313");
              $('#casheapprvemp' + id).html("Requires at least 1 employee");
              $("#cashapprvempnm" + id).focus();
              alert('Requires at least 1 employee');
              $('#casherrorapprvemp' + id).show().delay(20000).fadeOut();
              return false;
            }
            if (first_add_id_position === 'IN' && first_add_id_empVal.length === 0) {
              $("#cashapprvempnm" + first_add_id).css("border", "2px solid #ec1313");
              $('#casheapprvemp' + first_add_id).html("Requires at least 1 employee");
              $("#cashapprvempnm" + first_add_id).focus();
              alert('Requires at least 1 employee');
              $('#casherrorapprvemp' + first_add_id).show().delay(20000).fadeOut();
              return false;
            }
            // Parallel
            if ($("#cashparallelval" + id).val() === '1' && empVal.length < 2) {
              $("#cashapprvempnm" + id).css("border", "2px solid #ec1313");
              $('#casheapprvemp' + id).html("Parallel approval requires at least 2 employees");
              $("#cashapprvempnm" + id).focus();
              alert('Parallel approval requires at least 2 employees');
              $('#casherrorapprvemp' + id).show().delay(20000).fadeOut();
              return false;
            }
            if ($("#cashparallelval" + first_add_id).val() === '1' && first_add_id_empVal.length < 2) {
              $("#cashapprvempnm" + first_add_id).css("border", "2px solid #ec1313");
              $('#casheapprvemp' + first_add_id).html("Parallel approval requires at least 2 employees");
              $("#cashapprvempnm" + first_add_id).focus();
              alert('Parallel approval requires at least 2 employees');
              $('#casherrorapprvemp' + first_add_id).show().delay(20000).fadeOut();
              return false;
            }
            // Position required for Non-Parallel
            if ($("#cashparallelval" + id).val() === '0' && (!position || position.length === 0)) {
              $("#cashabbr" + id).css("border", "2px solid #ec1313");
              $('#casheabbr' + id).html("Select Position");
              $("#cashabbr" + id).focus();
              alert('Select Position');
              $('#casherrorabbr' + id).show().delay(20000).fadeOut();
              return false;
            }
            if ($("#cashparallelval" + first_add_id).val() === '0' && (!first_add_id_position || first_add_id_position.length === 0)) {
              $("#cashabbr" + first_add_id).css("border", "2px solid #ec1313");
              $('#casheabbr' + first_add_id).html("Select Position");
              $("#cashabbr" + first_add_id).focus();
              alert('Select Position');
              $('#casherrorabbr' + first_add_id).show().delay(20000).fadeOut();
              return false;
            }
            // Joint Parallel: at least 2 positions
            if (($("#cashparallelval" + id).val() === '2' || $("#cashparallelval" + id).val() === '4') && cashAbbrVal.length < 1) {
              var lbl = ($("#cashparallelval" + id).val() === '4') ? "Common parallel" : "Joint parallel";
              $("#cash_abbrjp" + id).css("border", "2px solid #ec1313");
              $('#casheabbrjp' + id).html(lbl + " requires at least 1 positions");
              $("#cash_abbrjp" + id).focus();
              alert(lbl + ' requires at least 1 positions');
              $('#casherrorabbrjp' + id).show().delay(20000).fadeOut();
              return false;
            }
            if (($("#cashparallelval" + first_add_id).val() === '2' || $("#cashparallelval" + first_add_id).val() === '4') && first_id_cashAbbrVal.length < 1) {
              var lbl = ($("#cashparallelval" + first_add_id).val() === '4') ? "Common parallel" : "Joint parallel";
              $("#cash_abbrjp" + first_add_id).css("border", "2px solid #ec1313");
              $('#casheabbrjp' + first_add_id).html(lbl + " requires at least 1 positions");
              $("#cash_abbrjp" + first_add_id).focus();
              alert(lbl + ' requires at least 1 positions');
              $('#casherrorabbrjp' + first_add_id).show().delay(20000).fadeOut();
              return false;
            }
            // Joint Parallel: at least 2 employees
            if (($("#cashparallelval" + id).val() === '2' || $("#cashparallelval" + id).val() === '4') && empVal.length < 1) {
              var lbl = ($("#cashparallelval" + id).val() === '4') ? "Common parallel" : "Joint parallel";
              $("#cashapprvempnm" + id).css("border", "2px solid #ec1313");
              $('#casheapprvempjp' + id).html(lbl + " requires at least 1 employees");
              $("#cashapprvempnm" + id).focus();
              alert(lbl + ' requires at least 1 employees');
              $('#casherrorapprvempjp' + id).show().delay(20000).fadeOut();
              return false;
            }
            if (($("#cashparallelval" + first_add_id).val() === '2' || $("#cashparallelval" + first_add_id).val() === '4') && first_add_id_empVal.length < 1) {
              var lbl = ($("#cashparallelval" + first_add_id).val() === '4') ? "Common parallel" : "Joint parallel";
              $("#cashapprvempnm" + first_add_id).css("border", "2px solid #ec1313");
              $('#casheapprvempjp' + first_add_id).html(lbl + " requires at least 1 employees");
              $("#cashapprvempnm" + first_add_id).focus();
              alert(lbl + ' requires at least 1 employees');
              $('#casherrorapprvempjp' + first_add_id).show().delay(20000).fadeOut();
              return false;
            }

            //Sequence Parallel: validate groups cashsequnce
            if ($("#cashparallelval" + id).val() === '3') {
                let is_valid = true;

                $(`#cashseqnc${id} .position-relative`).each(function () {
                    let grid = $(this).attr("id").replace("cashsequnce", "");
                    //alert(grid);

                    let groupType = $(`input[name='cashgrp[${grid}]']:checked`).val();
                    let cashgrpempVal = $("#cashapprvGrpemp" + grid).val() || [];
                    let cashgrpabrVal = $("#cashabbrGrp" + grid).val() || [];

                    if (groupType === '2' && cashgrpempVal.length < 1) {
                        $("#casherrorGrpApprv" + grid).css("border", "2px solid #ec1313");
                        $('#casherrGrpMsg' + grid).show().delay(20000).fadeOut();
                        alert("Sequence Parallel approval requires at least 1 employees");
                        is_valid = false;
                        return false; // break this loop
                    }

                    if (groupType === '1' && cashgrpabrVal.length < 1) {
                        $("#casherrorGrpApprvemp" + grid).css("border", "2px solid #ec1313");
                        $('#casherrEmpMsg' + grid).show().delay(20000).fadeOut();
                        alert("Sequence Parallel approval requires at least 1 positions");
                        is_valid = false;
                        return false; // break this loop
                    }
                });

                if (!is_valid) {
                    return false; // block form submission
                }
            }
            if ($("#cashparallelval" + first_add_id).val() === '3') {
                let is_valid = true;
                //alert(first_add_id);
                $(`#cashseqnc${first_add_id} .position-relative`).each(function () {
                    let grid = $(this).attr("id").replace("cashsequnce", "");
                    //alert(grid);

                    let groupType = $(`input[name='cashgrp[${grid}]']:checked`).val();
                    let cashgrpempVal = $("#cashapprvGrpemp" + grid).val() || [];
                    let cashgrpabrVal = $("#cashabbrGrp" + grid).val() || [];

                    if (groupType === '2' && cashgrpempVal.length < 1) {
                        $("#casherrorGrpApprv" + grid).css("border", "2px solid #ec1313");
                        $('#casherrGrpMsg' + grid).show().delay(20000).fadeOut();
                        alert("Sequence Parallel approval requires at least 1 employees");
                        is_valid = false;
                        return false; // break this loop
                    }

                    if (groupType === '1' && cashgrpabrVal.length < 1) {
                        $("#casherrorGrpApprvemp" + grid).css("border", "2px solid #ec1313");
                        $('#casherrEmpMsg' + grid).show().delay(20000).fadeOut();
                        alert("Sequence Parallel approval requires at least 1 positions");
                        is_valid = false;
                        return false; // break this loop
                    }
                });

                if (!is_valid) {
                    return false; // block form submission
                }
            }

          }
          
        }
        for (let i = 0; i < cashunder_stagename.length; i++) {
          if ($(cashunder_stagename[i]).val() == '') {
            $(cashunder_stagename[i]).css("border", "2px solid #ec1313");
            $(cashunder_stagename[i]).focus();
            alert("All Stage Name Should Fillup");
            return false;
          }
        }
        for (let i = 0; i < cashunder_Postion.length; i++) {
          if ($(cashunder_Postion[i]).val() == '' || $(cashunder_Postion[i]).val() == null) {
            $(cashunder_Postion[i]).css("border", "2px solid #ec1313");
            $(cashunder_Postion[i]).focus();
            alert("Select All Position");
            return false;
          }
        }

        for (let i = j = 0; i < cashunder_Postion.length && j < cashunder_emp.length; i++, j++) {
          if (($(cashunder_Postion[i]).val() == 'IN') && ($(cashunder_emp[j]).val() == '')) {
            //$(cashunder_Postion[i]).css("border", "2px solid #ec1313");
            alert("Select atleast One Employee Name");
            return false;
          }
        }

        for (let i = 0; i < cashunder_cashmessage.length; i++) {
          if ($(cashunder_cashmessage[i]).val() == '') {
            $(cashunder_cashmessage[i]).css("border", "2px solid #ec1313");
            $(cashunder_cashmessage[i]).focus();
            alert("All Status Remark Should Fillup");
            return false;
          }
        }
        for (let i = 0; i < cashunder_cashtat.length; i++) {
          if ($(cashunder_cashtat[i]).val() == '') {
            $(cashunder_cashtat[i]).css("border", "2px solid #ec1313");
            $(cashunder_cashtat[i]).focus();
            alert("TAT value should be fill up");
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
              //location.reload();
            } else if (response == 2) {
              alert('The stage number is not in a sequence');
              //location.reload();
            } else if (response == 3) {
              alert('Duplicate position not allowed');
              //location.reload();
            }else{
              alert(response);
              //location.reload();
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
        // force cashstatus = 0 when finance = 0
        $("input[name='cash_range_req'][value='0']").prop("checked", true);

        $("#cash_range").hide();
        $("#approval_stages").show();
        $("#cash_approval_stages").hide();
        $("#cash_apvl_type1").hide();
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


    function showauditor(getvalue) {
      if (getvalue == '1') {
        $("#priority").show();
      } else if (getvalue == '0') {
        $("#priority").hide();
      }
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

        $(wrapper).append(`<div id="append_un">
                  <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1" style="border: 3px double #1f5d4b; border-radius: 10px;">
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
                      <div class="col-md-12" id="casherrorstageno1" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="cashestageno1"></strong>
                      </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                  <div class="form-group">
                      <label for="aproval_stage">Stage Name</label>
                      <input type="text" name="cashaproval_stage1[]" id="cashstage_name` + x + `" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off">
                      <input type="hidden" name="cashis_fixed1[]" id="cashis_fixed1" value="0">
                      <div class="col-md-12" id="casherrorstage` + x + `" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="cashestage` + x + `"></strong>
                      </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn${x}" style="display: block;">
                  <div class="form-group">
                      <label for="abbr">Postion</label>
                      <select class="form-control cashabbr select2" name="cashabbr1[]" id="cashabbr` + x + `" onchange="CashGetPos(this.value,` + x + `)">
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
                      <div class="col-md-12" id="casherrorabbr` + x + `" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="casheabbr` + x + `"></strong>
                      </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="cash_jp_apvl_postn${x}" style="display:none;">
                    <div class="form-group">
                        <label for="cash_abbrjp${x}">Approval Position</label>
                        <select class="form-control abbr select2" name="cash_abbrjp1` + c + `[]" multiple="multiple" id="cash_abbrjp${x}">
                            <?php
                            $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                            $efq = mysqli_query($con, $eq);
                            while ($egq = mysqli_fetch_object($efq)) {
                            ?>
                                <option value="<?= $egq->position_type; ?>"><?= $egq->position_name; ?></option>
                            <?php } ?>
                        </select>
                        <div class="col-md-12" id="casherrorabbrjp${x}" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="casheabbrjp${x}"></strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp` + x + `" style="display:none;">
                  <div class="form-group">
                      <label for="">Approval Employee</label>
                      <!-- 03.04.2023 - -->
                      <select class="form-control apprvemp select2" name="cashapprvemp1` + c + `[]" multiple="multiple" id="cashapprvempnm` + x + `" required>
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
                      <div class="col-md-12" id="casherrorapprvempjp` + x + `" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="casheapprvempjp` + x + `"></strong>
                      </div>
                  </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                  <div class="form-group">
                      <label for="">Status</label>
                      <textarea name="cashmessage1[]" id="cashmessage` + x + `" class="form-control cashmessage" rows="1" placeholder="Enter Remark"></textarea>
                      <div class="col-md-12" id="casherrormessage` + x + `" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="cashemessage` + x + `"></strong>
                      </div>
                  </div>
                </div>
                <div class="col-lg-1 col-md-2 col-sm-6 col-xs-12">
                  <div class="form-group">
                      <label for="tat">TAT</label>
                      <input type="number" min="1" name="cashtat1[]" id="cashtat` + x + `" class="form-control cashtat" placeholder="Days">
                      <div class="col-md-12" id="casherrortat` + x + `" style="display:none;" align="center">
                        <strong style="color:red;font-size: 12px;" id="cashetat` + x + `"></strong>
                      </div>
                  </div>
                </div>
                <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12" id="cashseqnc${x}" style="display:none;">
                  <div class="col-lg-2">
                      <label>Add Group</label><br>
                      <button type="button" class="btn btn-primary cashaddGrp" id="cashaddGrp" onclick="showcashSeqncDiv(${x})"><strong>+</strong></button>
                  </div>
                  <div class="col-md-12 errorGroup" id="casherrorGroup${x}" style="display:none;" align="center">
                      <strong style="color:red;font-size: 12px;" id="casherrGrpMsg${x}">Please click to add group</strong>
                  </div>
                </div>
                <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12" id="cash_apvl_type${x}">
                  <div class="form-group mb-0 mt-3">
                      <label for="cash_apvl_type${x}" style="font-size: 13px;">Approval Type</label><br>
                      <input type="radio" name="cash_parallel${x}" id="cashNon_Parallel${x}" value="0" onclick="show_cash_apvltype('cashis_parallel${x}', '${x}', this.value);" checked><label for="cashNon_Parallel${x}">Non_Parallel</label>    
                      <input type="radio" name="cash_parallel${x}" id="cashParallel${x}" value="1" onclick="show_cash_apvltype('cashis_parallel${x}', '${x}', this.value);" style="display:none;"><label for="cashParallel${x}" id="cashlbParallel${x}" style="display:none;">Parallel</label>    
                      <input type="radio" name="cash_parallel${x}" id="cashJoint_Parallel${x}" value="2" onclick="show_cash_apvltype('cashis_parallel${x}', '${x}', this.value);"><label for="cashJoint_Parallel${x}">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                      <input type="radio" name="cash_parallel${x}" id="cashSequence_Parallel${x}" value="3" onclick="show_cash_apvltype('cashis_parallel${x}',${x},this.value);"><label for="Sequence_Parallel${x}">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                      <input type="radio" name="cash_parallel${x}" id="cashCommon_Parallel${x}" value="4" onclick="show_cash_apvltype('cashis_parallel${x}', '${x}', this.value);"><label for="cashCommon_Parallel${x}">Common_Parallel</label>
                      <input type="hidden" id="cashparallelval${x}" value="0" name="cashis_parallel1[]">
                  </div>
                </div>
              </div>
            <button class="btn btn-danger btn-xs mt-3 mb-1" id="rmv_list">X</button>
        `);
        //  }
        initSelect2Field('#cashapprvempnm' + x + ', #cash_abbrjp' + x + ', #cashabbr' + x);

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
          </div>
        </fieldset>
        <br>
        <!-- form start -->
        <form name="form" method="post" class="forms-sample" id="form">
          <!-- regular data start -->
          <div class="form-row">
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
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group" id="aprval_message">
                <label for="aprvl_message" style="font-size: 13px;">Message </label><br>
                <?php $dltapmatrix = mysqli_query($con, "Select total_stage,aprvl_message FROM `module_approval_matrix_history_details` WHERE parent_id = '$id' ORDER BY `id` DESC");
                $fetchmatrix = mysqli_fetch_object($dltapmatrix); ?>
                <textarea class="form-control" name="aprvl_message" id="aprvl_message" style="resize: none;" rows="4" required="" placeholder="Mention briefly why you want to Add/Remove This."><?php echo $fetchmatrix->aprvl_message; ?></textarea>

                <input type="hidden" name="prvs_total_stage" value="<?php echo $fetchmatrix->total_stage; ?>" />
                <div id="erroraprvl_msg" style="display:none;" align="center">
                  <strong style="color:red;font-size: 11px;" id="aprvl_msg"></strong>
                </div>
              </div>
            </div>
          </div>
          <!-- regular data end -->
          <!-- Non Cash start-->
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
            <!-- Non cash edit with data form while update start -->
            <?php
            $sl = 0;
            $approval_stage_qry = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $_GET['id'] . "' AND max_amt = 0 ORDER BY stage_no ASC");
            if (mysqli_num_rows($approval_stage_qry) > 0) {
              while ($getapproval = mysqli_fetch_object($approval_stage_qry)) {
                $sl++;
              ?>
                <script type="text/javascript">
                  $(document).ready(function() {
                    initSelect2Field('#apprvempnm<?= $sl; ?>, #abbrjp<?= $sl; ?>, #abbr<?= $sl; ?>');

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
                            <input type="text" id="stage_no<?= $sl; ?>" class="form-control stage_no" value="<?php
                                                                                                  if ($getapproval->stage_no == 0) {
                                                                                                    echo 'Final Stage';
                                                                                                  } ?>" readonly>
                            <input type="hidden" name="stage_no[]" value="<?= $getapproval->stage_no; ?>">
                          <?php } else { ?>
                            <select id="stage_no<?= $sl; ?>" class="form-control stage_no" disabled>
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
                          <input type="text" name="aproval_stage[]" id="stage_name<?= $sl; ?>" class="form-control aproval_stage" placeholder="Stage Name" autocomplete="off" value="<?= $getapproval->stage; ?>">
                          <div class="col-md-12" id="errorstage<?= $sl; ?>" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="estage<?= $sl; ?>"></strong>
                          </div>
                        </div>
                      </div>
                      <!-- Postion -->
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="apvl_postn<?= $sl; ?>" style="display:<?= ($getapproval->is_parallel != '2' && $getapproval->is_parallel != '3' && $getapproval->is_parallel != '4') ? '' : 'none'; ?>;">
                        <div class="form-group">
                          <label for="abbr">Postion</label>
                          <select class="form-control abbr select2" name="abbr[]" id="abbr<?= $sl; ?>" onchange="GetPos(this.value,<?= $sl; ?>)">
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
                            <option value="OM" <?php if (($getapproval->emp_type) == 'OM') {
                                                  echo 'selected';
                                                } ?>>Organisation Manager</option>
                          </select>
                          <div class="col-md-12" id="errorabbr<?= $sl; ?>" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="eabbr<?= $sl; ?>"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="jp_apvl_postn<?= $sl; ?>" style="display:<?= ($getapproval->is_parallel == '2' || $getapproval->is_parallel == '4') ? '' : 'none'; ?>;">
                        <div class="form-group">
                          <label for="">Approval Position</label>
                          <select class="form-control abbr select2" name="abbrjp<?= $sl; ?>[]" multiple="multiple" id="abbrjp<?= $sl; ?>">

                            <?php
                            $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                            $efq = mysqli_query($con, $eq);
                            // Fetch selected abbrjp for this stage if any
                            $selected_abbrjp = array();
                            $jp_q = mysqli_query($con, "SELECT abbr_type FROM module_approval_matrix_jp_details WHERE main_parent_id = '" . $_GET['id'] . "' AND parent_id = '" . $getapproval->id . "' AND stage_id = '" . $getapproval->stage_no . "' AND stage_name = '" . $getapproval->stage . "' AND status = '1'");
                            while ($jp_row = mysqli_fetch_object($jp_q)) {
                              $selected_abbrjp[] = $jp_row->abbr_type;
                            }
                            while ($egq = mysqli_fetch_object($efq)) {
                            ?>
                              <option value="<?= $egq->position_type; ?>" <?php if (in_array($egq->position_type, $selected_abbrjp)) echo 'selected'; ?>><?= $egq->position_name; ?> </option>
                            <?php } ?>
                          </select>
                          <div class="col-md-12" id="errorabbrjp<?= $sl; ?>" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="eabbrjp<?= $sl; ?>"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="apprvemp<?= $sl; ?>" style="display:<?php if ($getapproval->emp_type != 'IN' && $getapproval->emp_type != 'JP' && $getapproval->emp_type != 'CP') {
                                                                                                                  echo 'none;';
                                                                                                                } ?>">
                        <?php if ($getapproval->emp_type != 'JP' && $getapproval->emp_type != 'CP') { ?>
                          <div class="form-group">
                            <label for="">Approval Employee</label>
                            <select class="form-control apprvempnm" name="apprvemp<?= $sl; ?>[]" multiple="multiple" id="apprvempnm<?= $sl; ?>">
                              <?php
                              $parentid = $getapproval->id;
                              $stage = $getapproval->stage;
                              $array = array();
                              $res = "SELECT emp_id FROM `module_approval_employee_details` WHERE `parent_id`=" . $parentid . " AND stage_name = '" . $stage . "' AND emp_id != 0";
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
                            <div class="col-md-12" id="errorapprvemp<?= $sl; ?>" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="eapprvemp<?= $sl; ?>"></strong>
                            </div>
                          </div>
                        <?php } else { ?>
                          <div class="form-group">
                            <label for="">Approval Employee</label>
                            <select class="form-control apprvempnm" name="apprvemp<?= $sl; ?>[]" multiple="multiple" id="apprvempnm<?= $sl; ?>">
                              <?php
                              $parentid = $getapproval->id;
                              $stage = $getapproval->stage;
                              $array = array();
                              $res = "SELECT emp_id FROM `module_approval_matrix_jp_details` WHERE `parent_id`=" . $parentid . " AND stage_name = '" . $stage . "' AND emp_id != 0";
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
                            <div class="col-md-12" id="errorapprvempjp<?= $sl; ?>" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="eapprvempjp<?= $sl; ?>"></strong>
                            </div>
                          </div>
                        <?php } ?>
                      </div>
                      <!-- Status -->
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="">Status</label>
                          <textarea name="message[]" id="message<?= $sl; ?>" class="form-control " rows="1" placeholder="Enter Remark"><?= $getapproval->remarks; ?></textarea>
                          <div class="col-md-12" id="errormessage<?= $sl; ?>" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="emessage<?= $sl; ?>"></strong>
                          </div>
                        </div>
                      </div>
                      <!-- TAT -->
                      <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="tat">TAT</label>
                          <input type="number" min="1" name="tat[]" id="tat<?= $sl; ?>" class="form-control tat" placeholder="Days" value="<?= $getapproval->tat; ?>">
                          <div class="col-md-12" id="errortat<?= $sl; ?>" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="etat<?= $sl; ?>"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12" id="seqnc<?= $sl; ?>" style="display:<?= ($getapproval->is_parallel == '3') ? '' : 'none'; ?>;">


                        <?php
                        $parentid = $getapproval->id;
                        $stage = $getapproval->stage;

                        // Get unique group IDs
                        $res = mysqli_query($con, "SELECT DISTINCT group_id, stage_id FROM module_approval_matrix_sp_details 
                                                WHERE parent_id = '$parentid' AND stage_name = '$stage' AND status = '1' 
                                                ORDER BY group_id ASC");

                        $groups = [];
                        while ($row = mysqli_fetch_assoc($res)) {
                          $groups[] = $row;
                        }
                        $maxGroupJsId = count($groups) + 1;  // This gives next group index
                        ?>
                        <div class="col-lg-2">
                          <label>Add Group</label><br>
                          <button type="button" class="btn btn-primary addGrp" id="addGrp" onclick="showfetchSeqncDiv(<?= $sl; ?>, <?= $maxGroupJsId; ?>)"><strong>+</strong></button>
                        </div>
                        <?php
                        foreach ($groups as $index => $group) {
                          $groupJsId = $index + 1;
                          $group_id = $group['group_id'];
                          $sqstage_id = $group['stage_id'];

                          // Get abbr_type to determine Employee or Position
                          $abbr_type_q = mysqli_query($con, "SELECT abbr_type FROM module_approval_matrix_sp_details 
                                                            WHERE parent_id = '$parentid' AND stage_name = '$stage' 
                                                            AND group_id = '$group_id' AND status = '1' LIMIT 1");
                          $abbr_type_row = mysqli_fetch_object($abbr_type_q);
                          $abbr_type = $abbr_type_row->abbr_type;

                          // Fetch selected values
                          $selectedPositions = [];
                          $selectedEmployees = [];

                          if ($abbr_type != 'IN') {
                            $pos_q = mysqli_query($con, "SELECT abbr_type FROM module_approval_matrix_sp_details 
                                                          WHERE main_parent_id = '" . $_GET['id'] . "' 
                                                          AND stage_id = '$sqstage_id' AND parent_id = '$parentid' 
                                                          AND group_id = '$group_id' AND abbr_type != 'IN' AND status = '1'");
                            while ($r = mysqli_fetch_object($pos_q)) {
                              $selectedPositions[] = $r->abbr_type;
                            }
                          } else {
                            $emp_q = mysqli_query($con, "SELECT emp_id FROM module_approval_matrix_sp_details 
                                                          WHERE main_parent_id = '" . $_GET['id'] . "' 
                                                          AND stage_id = '$sqstage_id' AND parent_id = '$parentid' 
                                                          AND group_id = '$group_id' AND abbr_type = 'IN' AND status = '1'");
                            while ($r = mysqli_fetch_object($emp_q)) {
                              $selectedEmployees[] = $r->emp_id;
                            }
                          }
                        ?>
                          <div class="col-lg-10 col-md-2 col-sm-6 col-xs-12 mt-1 position-relative" id="sequnce<?= $sl . $groupJsId ?>"
                            style="border: 3px double rgb(61, 239, 188); border-radius: 10px; margin-top:10px; padding-top: 10px;">

                              <?php if ($groupJsId > 1) { ?>
                                <!-- Show remove button only for groups > 1 -->
                                <button class="btn btn-danger btn-sm" 
                                  onclick="removeGroup('<?= $sl . $groupJsId ?>')" 
                                  style="position: absolute; top: 0; right: 0;">
                                  <strong>x</strong>
                                </button>
                              <?php } ?>

                            <input type="hidden" id="grp<?= $sl . $groupJsId ?>" name="grp_val[<?= $sl . $groupJsId ?>]" value="<?= $abbr_type == 'IN' ? 2 : 1 ?>">
                            <input type="hidden" id="grp_cnt<?= $sl . $groupJsId ?>" name="grp_cnt_val[<?= $sl . $groupJsId ?>]" value="<?= $groupJsId ?>">

                            <br>
                            <input type="radio" id="position_grp<?= $sl . $groupJsId ?>" name="grp[<?= $sl . $groupJsId ?>]" value="1" <?= $abbr_type != 'IN' ? 'checked' : '' ?> onclick="show_group('<?= $sl . $groupJsId ?>', this.value);">
                            <label for="position_grp<?= $sl . $groupJsId ?>">Position</label>&nbsp;&nbsp;&nbsp;&nbsp;

                            <input type="radio" id="emp_grp<?= $sl . $groupJsId ?>" name="grp[<?= $sl . $groupJsId ?>]" value="2" <?= $abbr_type == 'IN' ? 'checked' : '' ?> onclick="show_group('<?= $sl . $groupJsId ?>', this.value);">
                            <label for="emp_grp<?= $sl . $groupJsId ?>">Employee</label>

                            <br>

                            <!-- Position Section -->
                            <div class="form-group" id="pos_grp<?= $sl . $groupJsId ?>" style="display: <?= $abbr_type != 'IN' ? 'block' : 'none' ?>;">
                              <div class="col-lg-12 form-group">
                                <label>Approval Position</label>
                                <select class="form-control abbr select2" name="abbrGrp<?= $sl . $groupJsId ?>[]" multiple="multiple" id="abbrGrp<?= $sl . $groupJsId ?>">
                                  <?php
                                  $pos_qry = mysqli_query($con, "SELECT * FROM module_approval_position_details ORDER BY position_type ASC");
                                  while ($row = mysqli_fetch_object($pos_qry)) {
                                    $sel = in_array($row->position_type, $selectedPositions) ? 'selected' : '';
                                    echo "<option value='$row->position_type' $sel>$row->position_name</option>";
                                  }
                                  ?>
                                </select>
                              </div>
                            </div>

                            <!-- Employee Section -->
                            <div class="form-group" id="empl_grp<?= $sl . $groupJsId ?>" style="display: <?= $abbr_type == 'IN' ? 'block' : 'none' ?>;">
                              <div class="col-lg-12 form-group">
                                <label>Approval Employee</label>
                                <select class="form-control apprvemp select2" id="apprvGrpemp<?= $sl . $groupJsId ?>" name="apprvGrpemp<?= $sl . $groupJsId ?>[]" multiple="multiple">
                                  <?php
                                  $emp_qry = mysqli_query($con, "SELECT id, fullname, designation FROM mstr_emp WHERE status = '1' ORDER BY fullname ASC");
                                  while ($emp = mysqli_fetch_object($emp_qry)) {
                                    $sel = in_array($emp->id, $selectedEmployees) ? 'selected' : '';
                                    echo "<option value='$emp->id' $sel>$emp->fullname ($emp->designation)</option>";
                                  }
                                  ?>
                                </select>
                              </div>
                            </div>
                          </div>
                        <?php } ?>

                      </div>

                      <div class="col-lg-6 col-md-5 col-sm-6 col-xs-12" id="paralleldiv<?= $sl; ?>">
                        <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12" id="apvl_type<?= $sl; ?>">
                          <div class="form-group">
                            <label for="apvl_type<?= $sl; ?>" style="font-size: 13px;">Approval Type </label><br>

                            <input type="radio" name="parallel[<?= $sl; ?>]" id="Non_Parallel<?= $sl; ?>" value="0"
                              onclick="show_apvltype('is_parallel[<?= $sl; ?>]', <?= $sl; ?>, this.value);"
                              <?= $getapproval->is_parallel == '0' ? 'checked' : ''; ?>>
                            <label for="Non_Parallel<?= $sl; ?>">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;

                            <input type="radio" name="parallel[<?= $sl; ?>]" id="Parallel<?= $sl; ?>" value="1"
                              onclick="show_apvltype('is_parallel[<?= $sl; ?>]', <?= $sl; ?>, this.value);"
                              style="display: <?= ($getapproval->is_parallel == '1' && $getapproval->emp_type == 'IN') ? '' : 'none'; ?>;" <?= $getapproval->is_parallel == '1' ? 'checked' : ''; ?> <?= $sl == '1' ? 'disabled' : ''; ?>>
                            <label for="Parallel<?= $sl; ?>" id="lbParallel<?= $sl; ?>" style="display: <?= ($getapproval->is_parallel == '1' && $getapproval->emp_type == 'IN') ? '' : 'none'; ?>;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;

                            <input type="radio" name="parallel[<?= $sl; ?>]" id="Joint_Parallel<?= $sl; ?>" value="2"
                              onclick="show_apvltype('is_parallel[<?= $sl; ?>]', <?= $sl; ?>, this.value);"
                              <?= $getapproval->is_parallel == '2' ? 'checked' : ''; ?> <?= $sl == '1' ? 'disabled' : ''; ?>>
                            <label for="Joint_Parallel<?= $sl; ?>">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;

                            <input type="radio" name="parallel[<?= $sl; ?>]" id="Sequence_Parallel<?= $sl; ?>" value="3"
                              onclick="show_apvltype('is_parallel[<?= $sl; ?>]', <?= $sl; ?>, this.value);"
                              <?= $getapproval->is_parallel == '3' ? 'checked' : ''; ?> <?= $sl == '1' ? 'disabled' : ''; ?>>
                            <label for="Sequence_Parallel<?= $sl; ?>">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;

                            <input type="radio" name="parallel[<?= $sl; ?>]" id="Common_Parallel<?= $sl; ?>" value="4"
                              onclick="show_apvltype('is_parallel[<?= $sl; ?>]', <?= $sl; ?>, this.value);"
                              style="display: <?= $sl == '1' ? 'none' : ''; ?>;"
                              <?= $getapproval->is_parallel == '4' ? 'checked' : ''; ?> <?= $sl == '1' ? 'disabled' : ''; ?>>
                            <label for="Common_Parallel<?= $sl; ?>" style="display: <?= $sl == '1' ? 'none' : ''; ?>;">Common_Parallel</label>

                            <input type="hidden" id="parallelval<?= $sl; ?>" value="<?= $getapproval->is_parallel; ?>" name="is_parallel[]">
                          </div>
                        </div>
                      </div>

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
              <!-- Non cash with edit data form while update end -->
              <!-- Non cash blannk form while update from cash range to non cash start -->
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
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="apvl_postn1" style="display: block;">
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
                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="jp_apvl_postn1" style="display:none;">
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
                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="apprvemp1" style="display:none;">
                        <div class="form-group">
                          <label for="">Approval Employee</label>
                          <select class="form-control apprvemp" name="apprvemp1[]" multiple="multiple" id="apprvempnm1">
                            <?php
                            $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' AND id != 0 order by `fullname` ASC";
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
                      <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="tat">TAT</label>
                          <input type="number" min="1" name="tat[]" id="tat1" class="form-control tat" placeholder="Days">
                          <div class="col-md-12" id="errortat1" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="etat1"></strong>
                          </div>
                        </div>
                      </div>
                      <!-- Joint Position -->
                      <!-- <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="jp_apvl_postn1" style="display:none;">
                        <div class="form-group">
                          <label for="">Joint Approval Position</label>
                          <select class="form-control abbr select2" name="abbrjp1[]" multiple="multiple" id="abbrjp1">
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
                      </div> -->

                      <!-- Parallel -->
                      <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="apvl_type1">
                        <div class="form-group">
                          <label for="apvl_type1" style="font-size: 13px;">Approval Type </label><br>
                          <input type="radio" name="parallel[1]" id="Non_Parallel1" value="0" onclick="show_apvltype('is_parallel[1]',1,this.value);" checked><label for="Non_Parallel1">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="radio" name="parallel[1]" id="Parallel1" value="1" onclick="show_apvltype('is_parallel[1]',1,this.value);" style="display:none;" disabled><label for="Parallel1" id="lbParallel1" style="display:none;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="radio" name="parallel[1]" id="Joint_Parallel1" value="2" onclick="show_apvltype('is_parallel[1]',1,this.value);" style="display:none;" disabled><label for="Joint_Parallel1" style="display:none;">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="radio" name="parallel[1]" id="Sequence_Parallel1" value="3" onclick="show_apvltype('is_parallel[1]',1,this.value);" style="display:none;" disabled><label for="Sequence_Parallel1" style="display:none;">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="radio" name="parallel[1]" id="Common_Parallel1" value="4" onclick="show_apvltype('is_parallel[1]',1,this.value);" style="display:none;" disabled><label for="Common_Parallel1" style="display:none;">Common_Parallel</label>
                          <input type="hidden" id="parallelval1" value="0" name="is_parallel[]">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Non cash blannk form while update from cash range to non cash end -->
            <?php } ?>
          </div>
          <!-- Non Cash end-->
          <!-- Cash Range start-->
          <div id="cash_approval_stages" style="display: <?php if (($fetch->cash_range_req == '0') && ($fetch->financial_status == '0')) {
                                                            echo 'none';
                                                          } ?>;">
            <h5 style="color: #18a0a0;" class="fw-bolder">Approval Stages</h5>
            <!-- Min Max range -->
            <!-- cash range edit with data form while update in cash range start -->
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
                            <input type="number" step="0.01" class="form-control cashminamt" name="minamt[]" id="minamt<?= $sl; ?>" value="<?= $getapprovalca->min_amt; ?>" autocomplete="off" min=0 oninput="validity.valid||(value='');">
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
                              initSelect2Field('#cashapprvempnm<?= $sl . $i; ?>, #cashabbr<?= $sl . $i; ?>, #cash_abbrjp<?= $sl . $i; ?>');

                            });
                          </script>
                          <div id="newEmp<?= $sl . $i; ?>">
                            <div>
                              <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1" style="border: 3px double #1f5d4b; border-radius: 10px;">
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
                                    <div class="col-md-12" id="casherrorstageno1" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 12px;" id="cashestageno1"></strong>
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
                                    <div class="col-md-12" id="casherrorstage1" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 12px;" id="cashestage1"></strong>
                                    </div>
                                  </div>
                                </div>
                                <!-- Postion -->
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn<?= $sl . $i; ?>" style="display:<?= ($getstages->is_parallel != '2' && $getstages->is_parallel != '3' && $getstages->is_parallel != '4') ? '' : 'none'; ?>;">
                                  <div class="form-group">
                                    <label for="abbr">Postion</label>
                                    <select class="form-control cashabbr select2" name="cashabbr<?= $sl . $i; ?>[]" id="cashabbr<?= $sl . $i; ?>" onchange="CashGetPos(this.value,'<?= $sl . $i; ?>')"  >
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
                                      <option value="OM" <?php if (($getstages->emp_type) == 'OM') {
                                                            echo 'selected';
                                                          } ?>>Organisation Manager</option>
                                    </select>
                                    <input type="hidden" name="cashabbr<?= $sl; ?>[]" value="<?php echo $getstages->emp_type; ?>">
                                    <div class="col-md-12" id="casherrorabbr<?= $sl . $i; ?>" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 12px;" id="casheabbr<?= $sl . $i; ?>"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="cash_jp_apvl_postn<?= $sl . $i; ?>" style="display:<?= ($getstages->is_parallel == '2' || $getstages->is_parallel == '4') ? '' : 'none'; ?>;">
                                  <div class="form-group">
                                    <label for="">Approval Position</label>
                                    <select class="form-control abbrjp select2" name="cash_abbrjp<?= $sl . $i; ?>[]" multiple="multiple" id="cash_abbrjp<?= $sl . $i; ?>">

                                      <?php
                                      $eq = "SELECT * FROM `module_approval_position_details` order by `position_type` ASC";
                                      $efq = mysqli_query($con, $eq);
                                      // Fetch selected abbrjp for this stage if any
                                      $selected_abbrjp = array();
                                      $jp_q = mysqli_query($con, "SELECT abbr_type FROM module_approval_matrix_jp_details WHERE main_parent_id = '" . $_GET['id'] . "' AND parent_id = '" . $getstages->id . "' AND stage_id = '" . $getstages->stage_no . "' AND stage_name = '" . $getstages->stage . "' AND status = '1'");
                                      while ($jp_row = mysqli_fetch_object($jp_q)) {
                                        $selected_abbrjp[] = $jp_row->abbr_type;
                                      }
                                      while ($egq = mysqli_fetch_object($efq)) {
                                      ?>
                                        <option value="<?= $egq->position_type; ?>" <?php if (in_array($egq->position_type, $selected_abbrjp)) echo 'selected'; ?>><?= $egq->position_name; ?> </option>
                                      <?php } ?>
                                    </select>
                                    <div class="col-md-12" id="casherrorabbrjp<?= $sl . $i; ?>" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 12px;" id="casheabbrjp<?= $sl . $i; ?>"></strong>
                                    </div>
                                  </div>
                                </div>
                                <!-- Approval employee -->

                                <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="cashapprvemp<?= $sl . $i; ?>" style="display:<?php if ($getstages->emp_type != 'IN' && $getstages->emp_type != 'JP' && $getstages->emp_type != 'CP') {
                                                                                                                                      echo 'none;';
                                                                                                                                    } ?>">
                                  <?php if ($getstages->emp_type != 'JP' && $getstages->emp_type != 'CP') { ?>
                                    <div class="form-group">
                                      <label for="">Approval Employee</label>
                                      <select class="form-control cashapprvempnm select2" name="cashapprvemp<?= $sl . $i; ?>[]" multiple="multiple" id="cashapprvempnm<?= $sl . $i; ?>">
                                        <?php
                                        $parentid = $getstages->id;
                                        $stage = $getstages->stage;
                                        $array = array();
                                        $res = "SELECT emp_id FROM `module_approval_employee_details` WHERE `parent_id`=" . $parentid . " AND stage_name = '" . $stage . "'";
                                        $eres = mysqli_query($con, $res);
                                        while ($resdata = mysqli_fetch_object($eres)) {
                                          $array[] = $resdata->emp_id;
                                        }
                                        $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' AND `id` != 0 order by `fullname` ASC";
                                        $efq = mysqli_query($con, $eq);
                                        while ($egq = mysqli_fetch_object($efq)) {
                                          $eid = $egq->id;
                                        ?>
                                          <option value="<?= $egq->id; ?>" <?php if (in_array($eid, $array)) { ?>selected="selected" <?php } ?>><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                        <?php } ?>
                                      </select>
                                      <div class="col-md-12" id="casherrorapprvemp<?= $sl . $i; ?>" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="casheapprvemp<?= $sl . $i; ?>"></strong>
                                      </div>
                                      <div class="col-md-12" id="casherrorapprvempjp<?= $sl . $i; ?>" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="casheapprvempjp<?= $sl . $i; ?>"></strong>
                                      </div>
                                    </div>
                                  <?php } else { ?>
                                    <div class="form-group">
                                      <label for="">Approval Employee</label>
                                      <select class="form-control cashapprvempnm" name="cashapprvemp<?= $sl . $i; ?>[]" multiple="multiple" id="cashapprvempnm<?= $sl . $i; ?>">
                                        <?php
                                        $parentid = $getstages->id;
                                        $stage = $getstages->stage;
                                        $array = array();
                                        $res = "SELECT emp_id FROM `module_approval_matrix_jp_details` WHERE `parent_id`=" . $parentid . " AND stage_name = '" . $stage . "'";
                                        $eres = mysqli_query($con, $res);
                                        while ($resdata = mysqli_fetch_object($eres)) {
                                          $array[] = $resdata->emp_id;
                                        }
                                        $eq = "SELECT id,fullname,designation FROM `mstr_emp` WHERE `status`='1' AND `id` != 0 order by `fullname` ASC";
                                        $efq = mysqli_query($con, $eq);
                                        while ($egq = mysqli_fetch_object($efq)) {
                                          $eid = $egq->id;
                                        ?>
                                          <option value="<?= $egq->id; ?>" <?php if (in_array($eid, $array)) { ?>selected="selected" <?php } ?>><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                        <?php } ?>
                                      </select>
                                      <div class="col-md-12" id="casherrorapprvempjp<?= $sl . $i; ?>" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="casheapprvempjp<?= $sl . $i; ?>"></strong>
                                      </div>
                                      
                                    </div>
                                  <?php } ?>
                                </div>
                                <!-- Status -->
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                    <label for="">Status</label>
                                    <textarea name="cashmessage<?= $sl; ?>[]" id="cashmessage1" class="form-control cashmessage" rows="1" placeholder="Enter Remark"><?= $getstages->remarks; ?></textarea>
                                    <div class="col-md-12" id="casherrormessage<?= $sl . $i; ?>" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 12px;" id="cashemessage<?= $sl . $i; ?>"></strong>
                                    </div>
                                  </div>
                                </div>
                                <!-- TAT -->
                                <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                    <label for="tat">TAT</label>
                                    <input type="number" min="1" name="cashtat<?= $sl; ?>[]" id="cashtat1" class="form-control cashtat" placeholder="Days" value="<?= $getstages->tat; ?>">
                                    <div class="col-md-12" id="casherrortat<?= $sl . $i; ?>" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 12px;" id="cashetat<?= $sl . $i; ?>"></strong>
                                    </div>
                                  </div>
                                </div>

                                <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12" id="cashseqnc<?= $sl . $i; ?>" style="display:<?= ($getstages->is_parallel == '3') ? '' : 'none'; ?>;">


                                  <?php
                                  $parentid = $getstages->id;
                                  $stage = $getstages->stage;

                                  // Get unique group IDs
                                  $res = mysqli_query($con, "SELECT DISTINCT group_id, stage_id FROM module_approval_matrix_sp_details 
                                                          WHERE parent_id = '$parentid' AND stage_name = '$stage' AND status = '1' 
                                                          ORDER BY group_id ASC");

                                  $groups = [];
                                  while ($row = mysqli_fetch_assoc($res)) {
                                    $groups[] = $row;
                                  }
                                  $maxGroupJsId = count($groups) + 1;  // This gives next group index
                                  ?>
                                  <div class="col-lg-2">
                                    <label>Add Group</label><br>
                                    <button type="button" class="btn btn-primary addGrp" id="cashaddGrp" onclick="showcashfetchSeqncDiv(<?= $sl . $i; ?>, <?= $maxGroupJsId; ?>)"><strong>+</strong></button>
                                  </div>
                                  <?php
                                  foreach ($groups as $index => $group) {
                                    $groupJsId = $index + 1;
                                    $group_id = $group['group_id'];
                                    $sqstage_id = $group['stage_id'];

                                    // Get abbr_type to determine Employee or Position
                                    $abbr_type_q = mysqli_query($con, "SELECT abbr_type FROM module_approval_matrix_sp_details 
                                                                      WHERE parent_id = '$parentid' AND stage_name = '$stage' 
                                                                      AND group_id = '$group_id' AND status = '1' LIMIT 1");
                                    $abbr_type_row = mysqli_fetch_object($abbr_type_q);
                                    $abbr_type = $abbr_type_row->abbr_type;

                                    // Fetch selected values
                                    $selectedPositions = [];
                                    $selectedEmployees = [];

                                    if ($abbr_type != 'IN') {
                                      $pos_q = mysqli_query($con, "SELECT abbr_type FROM module_approval_matrix_sp_details 
                                                                    WHERE main_parent_id = '" . $_GET['id'] . "' 
                                                                    AND stage_id = '$sqstage_id' AND parent_id = '$parentid' 
                                                                    AND group_id = '$group_id' AND abbr_type != 'IN' AND status = '1'");
                                      while ($r = mysqli_fetch_object($pos_q)) {
                                        $selectedPositions[] = $r->abbr_type;
                                      }
                                    } else {
                                      $emp_q = mysqli_query($con, "SELECT emp_id FROM module_approval_matrix_sp_details 
                                                                    WHERE main_parent_id = '" . $_GET['id'] . "' 
                                                                    AND stage_id = '$sqstage_id' AND parent_id = '$parentid' 
                                                                    AND group_id = '$group_id' AND abbr_type = 'IN' AND status = '1'");
                                      while ($r = mysqli_fetch_object($emp_q)) {
                                        $selectedEmployees[] = $r->emp_id;
                                      }
                                    }
                                  ?>
                                    <div class="col-lg-10 col-md-2 col-sm-6 col-xs-12 mt-1 position-relative" id="cashsequnce<?= $sl.$i . $groupJsId ?>"
                                      style="border: 3px double rgb(61, 239, 188); border-radius: 10px; margin-top:10px; padding-top: 10px;">

                                      <!-- <button class="btn btn-danger btn-sm" onclick="removecashGroup('<?= $sl.$sl . $groupJsId ?>')" style="position: absolute; top: 0; right: 0;"><strong>x</strong></button> -->

                                      <?php if ($groupJsId > 1) { ?>
                                        <!-- Show remove button only for groups > 1 -->
                                        <button class="btn btn-danger btn-sm" 
                                          onclick="removecashGroup('<?= $sl.$i. $groupJsId ?>')" 
                                          style="position: absolute; top: 0; right: 0;">
                                          <strong>x</strong>
                                        </button>
                                      <?php } ?>

                                      <input type="hidden" id="cashgrp<?= $sl.$i. $groupJsId ?>" name="cashgrp_val[<?= $sl.$i. $groupJsId ?>]" value="<?= $abbr_type == 'IN' ? 2 : 1 ?>">
                                      <input type="hidden" id="cashgroupp<?= $sl.$i. $groupJsId ?>" name="cashgrp_cnt_val[<?= $sl.$i. $groupJsId ?>]" value="<?= $groupJsId ?>">
                                      <input type="hidden" id="cashgrpchk$<?= $sl.$i. $groupJsId ?>" name="cashgrpchk[<?= $sl.$i. $groupJsId ?>]" value="<?= $sl.$i. $groupJsId ?>">

                                      <br>
                                      <input type="radio" id="cashposition_grp<?= $sl.$i. $groupJsId ?>" name="cashgrp[<?= $sl.$i. $groupJsId ?>]" value="1" <?= $abbr_type != 'IN' ? 'checked' : '' ?> onclick="show_cash_group('<?= $sl.$i. $groupJsId ?>', this.value);" >
                                      <label for="position_grp<?= $sl.$i. $groupJsId ?>">Position</label>&nbsp;&nbsp;&nbsp;&nbsp;

                                      <input type="radio" id="cashemp_grp<?= $sl.$i. $groupJsId ?>" name="cashgrp[<?= $sl.$i. $groupJsId ?>]" value="2" <?= $abbr_type == 'IN' ? 'checked' : '' ?> onclick="show_cash_group('<?= $sl.$i. $groupJsId ?>', this.value);" >
                                      <label for="emp_grp<?= $sl.$i. $groupJsId ?>">Employee</label>

                                      <br>

                                      <!-- Position Section -->
                                      <div class="form-group" id="cashpos_grp<?= $sl.$i. $groupJsId ?>" style="display: <?= $abbr_type != 'IN' ? 'block' : 'none' ?>;">
                                        <div class="col-lg-12 form-group">
                                          <label>Approval Position</label>
                                          <select class="form-control abbr select2" name="cashabbrGrp<?= $sl.$i. $groupJsId ?>[]" multiple="multiple" id="cashabbrGrp<?= $sl.$i. $groupJsId ?>">
                                            <?php
                                            $pos_qry = mysqli_query($con, "SELECT * FROM module_approval_position_details ORDER BY position_type ASC");
                                            while ($row = mysqli_fetch_object($pos_qry)) {
                                              $sel = in_array($row->position_type, $selectedPositions) ? 'selected' : '';
                                              echo "<option value='$row->position_type' $sel>$row->position_name</option>";
                                            }
                                            ?>
                                          </select>
                                        </div>
                                      </div>

                                      <!-- Employee Section -->
                                      <div class="form-group" id="cashempl_grp<?= $sl.$i. $groupJsId ?>" style="display: <?= $abbr_type == 'IN' ? 'block' : 'none' ?>;">
                                        <div class="col-lg-12 form-group">
                                          <label>Approval Employee</label>
                                          <select class="form-control apprvemp select2" id="cashapprvGrpemp<?= $sl.$i. $groupJsId ?>" name="cashapprvGrpemp<?= $sl.$i. $groupJsId ?>[]" multiple="multiple">
                                            <?php
                                            $emp_qry = mysqli_query($con, "SELECT id, fullname, designation FROM mstr_emp WHERE status = '1' ORDER BY fullname ASC");
                                            while ($emp = mysqli_fetch_object($emp_qry)) {
                                              $sel = in_array($emp->id, $selectedEmployees) ? 'selected' : '';
                                              echo "<option value='$emp->id' $sel>$emp->fullname ($emp->designation)</option>";
                                            }
                                            ?>
                                          </select>
                                        </div>
                                      </div>
                                    </div>
                                  <?php } ?>

                                </div>
                                <!-- parallel -->

                                <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12" id="cashparalleldiv<?= $sl . $i; ?>">
                                  <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12" id="cash_apvl_type<?= $sl . $i; ?>">
                                    <div class="form-group">
                                      <label for="cash_apvl_type<?= $sl . $i; ?>" style="font-size: 13px;">Approval Type </label><br>

                                      <input type="radio" name="cash_parallel[<?= $sl . $i; ?>]" id="cashNon_Parallel<?= $sl . $i; ?>" value="0"
                                        onclick="show_cash_apvltype('cashis_parallel[<?= $sl . $i; ?>]', '<?= $sl . $i; ?>', this.value);"
                                        <?= $getstages->is_parallel == '0' ? 'checked' : ''; ?> <?= $sl . $i == $sl . '1' ? 'disabled' : ''; ?>>
                                      <label for="cashNon_Parallel<?= $sl . $i; ?>">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;

                                      <input type="radio" name="cash_parallel[<?= $sl . $i; ?>]" id="cashParallel<?= $sl . $i; ?>" value="1"
                                        onclick="show_cash_apvltype('cashis_parallel[<?= $sl . $i; ?>]', '<?= $sl . $i; ?>', this.value);"
                                        style="display: <?= ($getstages->is_parallel == '1' && $getstages->emp_type == 'IN') ? '' : 'none'; ?>;"
                                        <?= $getstages->is_parallel == '1' ? 'checked' : ''; ?> <?= $sl . $i == $sl . '1' ? 'disabled' : ''; ?> >
                                      <label for="cashParallel<?= $sl . $i; ?>" id="cashlbParallel<?= $sl . $i; ?>" style="display: <?= ($getstages->is_parallel == '1' && $getstages->emp_type == 'IN') ? '' : 'none'; ?>; ">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;

                                      <input type="radio" name="cash_parallel[<?= $sl . $i; ?>]" id="cashJoint_Parallel<?= $sl . $i; ?>" value="2"
                                        onclick="show_cash_apvltype('cashis_parallel[<?= $sl . $i; ?>]', '<?= $sl . $i; ?>', this.value);"
                                        <?= $getstages->is_parallel == '2' ? 'checked' : ''; ?> <?= $sl . $i == $sl . '1' ? 'disabled' : ''; ?>>
                                      <label for="cashJoint_Parallel<?= $sl . $i; ?>" >Joint Parallel
                                        
                                      </label>&nbsp;&nbsp;&nbsp;&nbsp;

                                      <input type="radio" name="cash_parallel[<?= $sl . $i; ?>]" id="Sequence_Parallel<?= $sl . $i; ?>" value="3"
                                        onclick="show_cash_apvltype_type('is_parallel[<?= $sl . $i; ?>]', <?= $sl . $i; ?>, this.value);"
                                        <?= $getstages->is_parallel == '3' ? 'checked' : ''; ?> <?= $sl . $i == $sl . '1' ? 'disabled' : ''; ?>>
                                      <label for="Sequence_Parallel<?= $sl . $i; ?>">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;

                                      <input type="radio" name="cash_parallel[<?= $sl . $i; ?>]" id="cashCommon_Parallel<?= $sl . $i; ?>" value="4"
                                        onclick="show_cash_apvltype('cashis_parallel[<?= $sl . $i; ?>]', '<?= $sl . $i; ?>', this.value);"
                                        style="display: <?= ($sl . $i == $sl . '1') ? 'none' : ''; ?>;"
                                        <?= $getstages->is_parallel == '4' ? 'checked' : ''; ?> <?= $sl . $i == $sl . '1' ? 'disabled' : ''; ?>>
                                      <label for="cashCommon_Parallel<?= $sl . $i; ?>" style="display: <?= ($sl . $i == $sl . '1') ? 'none' : ''; ?>;">Common_Parallel</label>

                                      <input type="hidden" id="cashparallelval<?= $sl . $i; ?>" value="<?= $getstages->is_parallel; ?>" name="cashis_parallel<?= $sl; ?>[]">
                                    </div>
                                  </div>
                                </div>
                                <script type="text/javascript">
                                  $(document).ready(function() {
                                    $("input[name='cash_parallel[<?= $sl . $i; ?>]']").change(function() {
                                      var val = $(this).val();
                                      $("#cashparallelval<?= $sl . $i; ?>").val(val);
                                    });
                                  });
                                </script>
                              </div>
                              <?php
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
                        <div id="newEmpdiv<?= $sl; ?>">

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
                  <?php if ($sl == 1) {
                    echo " ";
                  } else { ?>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                      <div class="form-group">
                        <button type="button" class="btn btn-danger" style="margin-left: 40px;margin-top: 25px;" onclick="innerstgrpemove('<?= $sl; ?>')">x</button>
                      </div>
                    </div>
                  <?php
                  } ?>
                </div>
                
              <?php }
              
            } else { ?>
              <!-- cash range edit with data form while update in cash range end -->
              <!-- cash range blank form while change non cash to cash range start -->
              <div class="col-lg-1" style="padding-left: 40px; padding-top: 15px;" id="">
                <div class="form-group">
                  <label>Add Stage</label>
                  <div><button type="button" class="btn btn-primary" id="addStg2"><strong>+</strong></button>
                    <input type="hidden" id="cashstgcount" value="1" name="cashstgcount">
                  </div>
                </div>
              </div>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                <!-- <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11" style="border: 3px double #1f5d4b; border-radius: 10px;"> -->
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
                          <input type="number" step="0.01" class="form-control cashminamt" name="minamt[]" id="minamt1" value="0.00" autocomplete="off" min=0 oninput="validity.valid||(value='');">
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
                    <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1" style="border: 3px double #1f5d4b; border-radius: 10px;">
                      <div class="form-row" id="newEmp">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1" style="border: 3px double #1f5d4b; border-radius: 10px;">
                          <!-- Stage Number -->
                          <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="stage_no">Stage Number</label>
                              <input type="text" class="form-control cashstage_no" name="" id="" value="Final Stage" readonly>
                              <input type="hidden" class="form-control stage_no" name="cashstage_no1[]" id="cashstage_no1" value="0">
                            </div>
                          </div>
                          <!-- Stage Name -->
                          <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="aproval_stage">Stage Name</label>
                              <input type="text" name="cashaproval_stage1[]" id="cashstage_name1" class="form-control cashaproval_stage" placeholder="Stage Name" autocomplete="off" required>
                              <input type="hidden" name="cashis_fixed1[]" id="cashis_fixed1" value="1">
                              <div class="col-md-12" id="casherrorstage1" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="cashestage1"></strong>
                              </div>
                            </div>
                          </div>
                          <!-- Postion -->
                          <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_apvl_postn1" style="display:block;">
                            <div class="form-group">
                              <label for="abbr">Postion</label>
                              <select class="form-control cashabbr select2" name="cashabbr1[]" id="cashabbr1" onchange="CashGetPos(this.value,1)" required>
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
                              <div class="col-md-12" id="casherrorabbr1" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="casheabbr1"></strong>
                              </div>
                            </div>
                          </div>
                          <!-- Joint Position -->
                          <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cash_jp_apvl_postn1" style="display:none;">
                            <div class="form-group">
                              <label for="">Joint Approval Position</label>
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
                          <!-- Approval employee -->
                          <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="cashapprvemp1" style="display:none;">
                            <div class="form-group">
                              <label for="">Approval Employee</label>
                              <!-- 03.04.2023 - -->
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
                              <div class="col-md-12" id="casherrormessage1" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="cashemessage1"></strong>
                              </div>
                            </div>
                          </div>
                          <!-- TAT -->
                          <div class="col-lg-1 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="tat">TAT</label>
                              <input type="number" min="1" name="cashtat1[]" id="cashtat1" class="form-control cashtat" placeholder="Days" required>
                              <div class="col-md-12" id="casherrortat1" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="cashetat1"></strong>
                              </div>
                            </div>
                          </div>
                          <!-- parralee -->
                          <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12" id="cash_apvl_type1" style="display: none;">
                            <div class="form-group">
                              <label for="cash_apvl_type1" style="font-size: 13px;">Approval Type </label><br>
                              <input type="radio" name="cash_parallel[1]" id="cashNon_Parallel1" value="0" onclick="show_cash_apvltype('cashis_parallel[1]',1,this.value);" checked><label for="cashNon_Parallel1">Non_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel[1]" id="cashParallel1" value="1" onclick="show_cash_apvltype('cashis_parallel[1]',1,this.value);" style="display:none;" disabled><label for="cashParallel1" id="cashlbParallel1" style="display:none;">Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel[1]" id="cashJoint_Parallel1" value="2" onclick="show_cash_apvltype('cashis_parallel[1]',1,this.value);" style="display:none;" disabled><label for="cashJoint_Parallel1" style="display:none;">Joint_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel[1]" id="Sequence_Parallel1" value="3" onclick="show_cash_apvltype('cashis_parallel[1]',1, this.value);"style="display:none;" disabled><label for="Sequence_Parallel1" style="display:none;">Sequence_Parallel</label>&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="radio" name="cash_parallel[1]" id="cashCommon_Parallel1" value="4" onclick="show_cash_apvltype('cashis_parallel[1]',1, this.value);" style="display:none;" disabled><label for="cashCommon_Parallel1" style="display:none;">Common_Parallel</label>
                              <input type="hidden" id="cashparallelval1" value="0" name="cashis_parallel1[]">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                      <div class="form-group text-center">
                        <label>Add Stage</label><br>
                        <button type="button" class="btn btn-primary" id="addEmp">+</button>
                      </div>
                    </div>
                  </div>
                <!-- </div> -->

              </div>
              <!-- cash range blank form while change non cash to cash range end -->
            <?php } ?>
          </div>
          <!-- Cash Range end-->
          <div class="form-group">
            <button type="button" class="btn btn-success btn-sm" style="margin-top: 15px; float: right;font-weight: bold;color:black;" onclick="validate()">Update</button>
            <input type="hidden" name="aprid" value="<?= $_GET['id']; ?>">
          </div>
        </form>
        <!-- form end -->
      </div>
    </div>
    <?php require_once('../footer.php'); ?>
  </div> <!-- //.wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>
  <script type="text/javascript">
    $(document).ready(function() {
      initSelect2Field('#cashapprvempnm<?= $sl . $i; ?>, #cashabbr<?= $sl . $i; ?>, #abbrjp<?= $i; ?>, #abbr1');
    });
  </script>
</body>

</html>