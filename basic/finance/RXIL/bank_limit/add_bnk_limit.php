<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php'); 
   require_once '../../../new_header.php';
?>
<link rel="stylesheet" type="text/css" href="../css/bill_discount.css">
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Add Bank Limit
               <span class="float-right list_icon mt-1">
               <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
               </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <form class="form-row" method="POST" enctype="" action="bnk_limit_function.php">
                    <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="organization">Organization</label>
                            <select name="orgnz_id" id="orgnz_id" class="form-control select2">
                                <option value="">---Select Organisation---</option>
                                <?php
                                $organisation_list = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE `status`='1' ORDER BY `id` ASC");
                                while ($org = mysqli_fetch_object($organisation_list)) {
                                    
                                    echo "<option value='".$org->id."'>".$org->organisation."</option>";
                                }
                                ?>
                            </select>
                            <small id="organ_error" style="color: red; display: none;">Please select a financer.</small>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="bankName">Bank Name</label>
                            <select name="bank_id" id="bank_id" class="form-control select2">
                                <option value="">---Select Bank---</option>
                                <?php
                                $getbank = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE status = '1'");
                                while ($bankdetl = mysqli_fetch_object($getbank)) {
                                    
                                    echo '<option value="' . $bankdetl->id . '">' . $bankdetl->bankname . '</option>';
                                }
                                ?>
                            </select>
                            <small id="bank_error" style="color: red; display: none;">Please select a Bank Name.</small>
                        </div>
                    </div>
                   <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="limit">Limit</label>
                            <input type="text" name="limit_val" id="limit_val" class="form-control" placeholder="Limit in INR format" onKeyPress="return validateNumber(event)">
                            <small id="limit_error" style="color: red; display: none;">Please enter limit.</small>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group date">
                        <label for="valid_dt">Valid From</label>
                         <div class="form-group">
                            <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" >    
                            <small id="fromdt_error" style="color: red; display: none;">Please select from date.</small>                
                         </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group date">
                        <label for="valid_dt">Valid Upto</label>
                         <div class="form-group">
                            <input type="text" name="to_date" class="form-control " id="to_date" value="" placeholder="To Date" >  
                            <small id="todt_error" style="color: red; display: none;">Please select to date.</small>                  
                         </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="description">Message :</label>
                           <textarea name="description" id="description" class="form-control" rows="2"></textarea>
                           <small id="message_error" style="color: red; display: none;">Please enter your message here...</small>
                        </div>
                     </div>
                </div>
                <div class="col-lg-12">
                    <input type="submit" name="itemsbmt" id="itemsbmt" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
$(function () {
    function initializeDatePicker(selector) {
        $(selector).datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format:'DD-MM-YYYY',
            icons: {
            time:'fa-sharp fa-solid fa-alarm-clock',
            date:'fa-duotone fa-trash-can',
            up:'fa fa-chevron-up',
            down:'fa fa-chevron-down',
            previous:'fa fa-chevron-left',
            next:'fa fa-chevron-right',
            today:'fa fa-chevron-up',
            clear:'fa fa-trash',
            close:'fa fa-close'
            },
        });
    }

    initializeDatePicker('#from_date');
    initializeDatePicker('#to_date');

    $('#from_date').on('dp.change', function (e) {
        var date1 = moment(e.date, 'DD/MM/YYYY HH:mm:ss'); // 24-hour format
        if (date1.isValid()) {
            $('#to_date').data("DateTimePicker").minDate(date1);
        } else {
            $('#to_date').data("DateTimePicker").maxDate(false);
        }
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
  blockManualInput('from_date');
  blockManualInput('to_date');

//for number validation
     function validateNumber(event){
       var key = window.event ? event.keyCode : event.which;
       if (event.keyCode === 8 || event.keyCode === 46) {
           return true;
       } else if ( key < 48 || key > 57 ) {
           return false;
       } else {
           return true;
       }
   };
//for form validation
    document.getElementById('itemsbmt').addEventListener('click', function (e) {
        let isValid = true;

        // Helper function for validation
        function validateField(field, errorElement) {
            if (!field.value) {
                field.classList.add('error-border');
                errorElement.style.display = 'block';
                return false;
            } else {
                field.classList.remove('error-border');
                errorElement.style.display = 'none';
                return true;
            }
        }

        // Organisation validation
        const organisation = document.getElementById('orgnz_id');
        const organError = document.getElementById('organ_error');
        isValid = validateField(organisation, organError) && isValid;

        // Bank Name validation
        const bnkname = document.getElementById('bank_id');
        const bankError = document.getElementById('bank_error');
        isValid = validateField(bnkname, bankError) && isValid;

        // Limit validation
        const limit = document.getElementById('limit_val');
        const limitError = document.getElementById('limit_error');
        isValid = validateField(limit, limitError) && isValid;

        // From Date validation
        const fromdate = document.getElementById('from_date');
        const fdateError = document.getElementById('fromdt_error');
        isValid = validateField(fromdate, fdateError) && isValid;

        // To Date validation
        const todate = document.getElementById('to_date');
        const tdateError = document.getElementById('todt_error');
        isValid = validateField(todate, tdateError) && isValid;

        // Description validation
        const description = document.getElementById('description');
        const messageError = document.getElementById('message_error');
        isValid = validateField(description, messageError) && isValid;

        // Prevent form submission if validation fails
        if (!isValid) {
            e.preventDefault();
        }
    });

const limitInput = document.getElementById('limit_val');

    limitInput.addEventListener('input', function() {
        const value = limitInput.value;
        if (value) {
            if (!value.startsWith('₹ ')) {
                limitInput.value = '₹ ' + value.replace(/₹ /, '');
            }
        } else {
            limitInput.value = '';
        }
    });

    limitInput.addEventListener('focus', function() {
        if (limitInput.value === '₹ ') {
            limitInput.value = '';
        }
    });

    limitInput.addEventListener('blur', function() {
        if (limitInput.value && !limitInput.value.startsWith('₹ ')) {
            limitInput.value = '₹ ' + limitInput.value;
        }
    });

</script>

