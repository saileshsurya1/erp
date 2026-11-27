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
            <h4 class="alert-success p-3 fw-bolder text-center">Add Financer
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
                  <form class="form-row" method="POST" enctype="" action="financer_function.php">
                    <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="organization">Financer</label>
                            <select name="financer" id="financer" class="form-control select2">
                                <option value="">---Select Financer---</option>
                                <?php
                                $financer_list = mysqli_query($con, "SELECT id, companynm, dprtmnt, pan, bilphone FROM prj_creditor WHERE group_subtype=141");

                                while ($financer = mysqli_fetch_object($financer_list)) {
                                    $optionName = htmlspecialchars($financer->companynm) . ' (' . htmlspecialchars($financer->dprtmnt) . ', ' . htmlspecialchars($financer->bilphone) . ', ' . htmlspecialchars($financer->pan) . ')';
                                    echo '<option value="' . htmlspecialchars($financer->id) . '">' . $optionName . '</option>';
                                }
                                ?>
                            </select>
                            <small id="financer_error" style="color: red; display: none;">Please select a financer.</small>
                        </div>
                    </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="organization">Organization</label>
                            <select name="orgnz_id" id="orgnz_id" class="form-control select2">
                                <option value="">---Select Organisation---</option>
                                <?php
                                $organisation_list = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` ORDER BY `organisation` ASC");
                                while ($org = mysqli_fetch_object($organisation_list)) {
                                    
                                    echo "<option value='$org->id'>$org->organisation</option>";
                                }
                                ?>
                            </select>
                            <small id="organ_error" style="color: red; display: none;">Please select an organisation.</small>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group date">
                        <label for="valid_dt">Valid From</label>
                         <div class="form-group">
                            <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" >    
                            <small id="fromdt_error" style="color: red; display: none;">Please select from date.</small>                
                         </div>
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group date">
                        <label for="valid_dt">Valid Upto</label>
                         <div class="form-group">
                            <input type="text" name="to_date" class="form-control " id="to_date" value="" placeholder="To Date" >  
                            <small id="todt_error" style="color: red; display: none;">Please select to date.</small>                  
                         </div>
                      </div>
                    </div>
                    
                    <div class="col-lg-12">
                        <h5 class="border-bottom fw-bolder">Bank & Limit Details :</h5>
                        <div id="field-container">
                            <div class="row bank-limit-row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="bankName">Bank Name</label>
                                        <select name="bank_id[]" id="bank_id" class="form-control bnknm select2">
                                            <option value="">---Bank---</option>
                                        </select>
                                        <small id="bank_error" style="color: red; display: none;">Please select bank.</small>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="limit">Limit</label>
                                        <input type="text" name="limit_val[]" id="limit_val"
                                            value="₹ 0.00"
                                            class="form-control limit_val limit-input" placeholder="Limit in INR format" readonly>
                                    </div>
                                    <input type="hidden" name="hid_limit[]" id="hid_limit" value="" class="form-control">
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label for="limit">Valid From</label>
                                        <input type="text" name="valid_fm[]" id="valid_fm"
                                            value="" class="form-control limit-input valid_fm" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <label for="limit">Valid Upto</label>
                                        <input type="text" name="valid_to[]" id="valid_to"
                                            value="" class="form-control limit-input valid_to" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-2 mt-2">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary"
                                            onclick="addField()">+</button>
                                    </div>
                                </div>
                                <!-- <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label for="description">Message :</label>
                                       <textarea name="description" id="description" class="form-control" rows="2"></textarea>
                                       <small id="message_error" style="color: red; display: none;">Please enter your message here...</small>
                                    </div>
                                 </div> -->
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="col-lg-3">
                                    <label for="totalAmount">Total Amount</label>
                                </div>
                                <div class="col-lg-3">
                                    <input type="text" name="totalAmount" id="totalAmount" class="form-control" value="₹ 0.00" readonly>
                                    <small id="total_error" style="color: red; display: none;"></small>
                                </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                         <h5 class="border-bottom fw-bolder"></h5>
                         <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="description">Message :</label>
                           <textarea name="description" id="description" class="form-control" rows="2"></textarea>
                           <small id="message_error" style="color: red; display: none;">Please enter your message here...</small>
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
</script>
<script>
let bankIdCounter = 0;

function addField() {
    const container = document.getElementById('field-container');
    const newRow = document.createElement('div');
    newRow.className = 'row bank-limit-row';

    bankIdCounter++;

    newRow.innerHTML = `
        <div class="col-lg-3">
            <div class="form-group">
                <select name="bank_id[${bankIdCounter}]" class="form-control bnknm select2">
                    <option value="">---Bank---</option>
                </select>
                <small id="bank_error_${bankIdCounter}" style="color: red; display: none;">Please select bank.</small>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="form-group">
                <input type="text" name="limit_val[${bankIdCounter}]" class="form-control limit_val limit-input" placeholder="Limit in INR format" readonly>
            </div>
            <input type="hidden" name="hid_limit[${bankIdCounter}]" value="" class="form-control">
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <input type="text" name="valid_fm[${bankIdCounter}]" class="form-control valid_fm limit-input" readonly>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <input type="text" name="valid_to[${bankIdCounter}]" class="form-control valid_to limit-input"  readonly>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <button type="button" class="btn btn-danger" onclick="removeField(this)">&#10006;</button>
            </div>
        </div>
    `;
    container.appendChild(newRow);
    initializeSelect2();
    get_bank($(`select[name="bank_id[${bankIdCounter}]"]`)); 
    calculateTotalAmount(); 
    updateSerialNumbers();
}


function removeField(button) {
    const row = button.closest('.bank-limit-row');
    const bankDropdown = row.querySelector('select[name^="bank_id"]');
    const bankError = document.getElementById(`bank_error_${bankDropdown.name.split('[')[1].split(']')[0]}`);

    row.remove();
    if (bankError) {
        bankError.remove();
    }
    calculateTotalAmount();
    updateSerialNumbers();
}
function updateSerialNumbers() {
    const rows = document.querySelectorAll('.bank-limit-row');
    rows.forEach((row, index) => {
        // Update select name and ID
        const bankSelect = row.querySelector('select[name^="bank_id"]');
        const bankError = row.querySelector('small[id^="bank_error_"]');
        if (bankSelect) {
            // Destroy old Select2 instance
            $(bankSelect).select2('destroy');

            // Update name
            bankSelect.name = `bank_id[${index}]`;

            // Reinitialize
            $(bankSelect).select2();
        }

        if (bankError) {
            bankError.id = `bank_error_${index}`;
        }

        // Update inputs
        const limitInput = row.querySelector('input[name^="limit_val"]');
        const hiddenLimit = row.querySelector('input[name^="hid_limit"]');
        if (limitInput) {
            limitInput.name = `limit_val[${index}]`;
        }
        if (hiddenLimit) {
            hiddenLimit.name = `hid_limit[${index}]`;
        }

        const validFrom = row.querySelector('input[name^="valid_fm"]');
        const validTo = row.querySelector('input[name^="valid_to"]');
        if (validFrom) {
            validFrom.name = `valid_fm[${index}]`;
        }
        if (validTo) {
            validTo.name = `valid_to[${index}]`;
        }
    });

    bankIdCounter = rows.length - 1;
}

function initializeSelect2() {
    $('.select2').select2();

   $('select[name^="bank_id"]').change(function () {
    const selectedBank = $(this).val();
    const allBanks = $('select[name^="bank_id"]').map(function () {
        return $(this).val();
    }).get();

    if (selectedBank && allBanks.filter(b => b === selectedBank).length > 1) {
        alert("This bank has already been selected. Please choose another one.");

        // Clear only the relevant fields in the current row
        const currentRow = $(this).closest('.bank-limit-row');
        currentRow.find('select[name^="bank_id"]').val('');
        currentRow.find('input, select').not('[name^="bank_id"]').val(''); // clears other fields in the row

        calculateTotalAmount();
    }
});

}

$("#orgnz_id").change(function () {
    get_bank($('select[name^="bank_id"]'));
    clearSelections();
});

function clearSelections() {
    $('.limit_val').each(function() {
        $(this).val('₹ 0.00');
    });
    $('.valid_fm').each(function() {
        $(this).val('0000-00-00');
    });
    $('.valid_to').each(function() {
        $(this).val('0000-00-00');
    });
    $('.bnknm').each(function() {
        $(this).html('<option value="">Select</option>'); 
        $(this).select2('destroy').select2();
    });
    
    $('#totalAmount').val('₹ 0.00');
}

function get_bank($dropdown) {
    var orgname = $('#orgnz_id').val();
    if (orgname) {
        $.ajax({
            url: "financer_function.php",
            type: "POST",
            data: { orgname: orgname },
            dataType: "json",
            success: function (response) {
                $dropdown.each(function () {
                    var bankDropdown = $(this);
                    bankDropdown.empty();
                    bankDropdown.append('<option value="">--Select Bank--</option>');

                    if (response.length > 0) {
                        response.forEach(function (bank) {
                            bankDropdown.append(
                                `<option value="${bank.id}">${bank.name}</option>`
                            );
                        });
                    } else {
                        console.error("No bank available for the selected organization.");
                        $('select[name^="bank_id"]').each(function () {
                            $(this).empty().append('<option value="">--No Bank Available--</option>');
                        });
                        setLimitAndTotalToZero($dropdown);
                    }
                });
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", status, error);
            }
        });
    } else {
        setLimitAndTotalToZero($dropdown);
    }
}

$(document).on('change', 'select[name^="bank_id"]', function () {
    get_limit($(this));
});

// function get_limit($bankDropdown) {
//     var bank_nm = $bankDropdown.val();
//     var organisation = $('select[name="orgnz_id"]').val(); 
//     if (bank_nm && organisation) {
//         $.ajax({
//             url: "financer_function.php",
//             type: "POST",
//             data: { bank_nm: bank_nm, organisation: organisation }, // Sending both bank_nm and organisation
//             dataType: "json",
//             success: function (response) {
//                 var $limitField = $bankDropdown.closest('.bank-limit-row').find('input[name^="limit_val"]');
//                 if (response.limit_val !== undefined) {
//                     var formattedLimit = formatCurrency(response.limit_val);
//                     $limitField.val(formattedLimit);
//                 } else {
//                     console.warn("No limit found for the selected bank.");
//                     setLimitAndTotalToZero($bankDropdown);
//                 }
//                 calculateTotalAmount();
//             },
//             error: function (xhr, status, error) {
//                 console.error("AJAX Error:", status, error);
//             }
//         });
//     } else {
//         setLimitAndTotalToZero($bankDropdown);
//     }
// }


function get_limit($bankDropdown) {
    var bank_nm = $bankDropdown.val();
    var organisation = $('select[name="orgnz_id"]').val(); 

    if (bank_nm && organisation) {
        $.ajax({
            url: "financer_function.php",
            type: "POST",
            data: { bank_nm: bank_nm, organisation: organisation },
            dataType: "json",
            success: function (response) {
                var $row = $bankDropdown.closest('.bank-limit-row');
                var $limitField = $row.find('input[name^="limit_val"]');
                var $validFromField = $row.find('input[name^="valid_fm"]');
                var $validToField = $row.find('input[name^="valid_to"]');

                if (response.limit_val !== undefined) {
                    var formattedLimit = formatCurrency(response.limit_val);
                    $limitField.val(formattedLimit);
                } else {
                    console.warn("No limit found for the selected bank.");
                    setLimitAndTotalToZero($bankDropdown);
                }

                if (response.valid_fm !== undefined) {
                    $validFromField.val(response.valid_fm);
                }
                if (response.valid_to !== undefined) {
                    $validToField.val(response.valid_to);
                }

                calculateTotalAmount();
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", status, error);
            }
        });
    } else {
        setLimitAndTotalToZero($bankDropdown);
    }
}



function calculateTotalAmount() {
    var total = 0;
    $('input[name^="limit_val"]').each(function () {
        var limit = parseFloat($(this).val().replace(/[^\d.-]/g, '') || 0);
        total += limit;
    });
    console.log("Total Amount: " + total);
    var formattedTotal = formatCurrency(total);
    $('#totalAmount').val(formattedTotal);
}

function setLimitAndTotalToZero($dropdown) {
    var $row = $dropdown.closest('.bank-limit-row');
    var $limitField = $row.find('input[name^="limit_val"]');
    var $validFromField = $row.find('input[name^="valid_fm"]');
    var $validToField = $row.find('input[name^="valid_to"]'); 

    $limitField.val(formatCurrency(0));
    $validFromField.val(''); 
    $validToField.val('');  

    calculateTotalAmount();
}

// Calculate and update total amount based on limit values
// function calculateTotalAmount() {
//     var total = 0;
//     $('input[name="limit_val[]"]').each(function () {
//         var limit = parseFloat($(this).val().replace(/[^\d.-]/g, '') || 0);
//         total += limit;
//     });
//     console.log("Total Amount: " + total);
//     var formattedTotal = formatCurrency(total);
//     $('#totalAmount').val(formattedTotal);
// }

function formatCurrency(amount) {
    amount = amount.toString().replace(/[^0-9.-]+/g, '');
    
    var number = parseFloat(amount);
    
    if (!isNaN(number)) {
        return number.toLocaleString('en-IN', { style: 'currency', currency: 'INR' });
    } else {
        return '₹0';
    }
}
// function formatCurrency(amount) {
//     return "₹ " + parseFloat(amount).toFixed(2);
// }

</script>
<script>
document.getElementById('itemsbmt').addEventListener('click', function (e) {
    let isValid = true;

    function validateField(field, errorElement) {
        if (!field.value) {
            field.classList.add('error-border');
            errorElement.style.display = 'inline'; 
            return false;
        } else {
            field.classList.remove('error-border');
            errorElement.style.display = 'none';
            return true;
        }
    }

    // financer validation
    const financer = document.getElementById('financer');
    const financerError = document.getElementById('financer_error');
    isValid = validateField(financer, financerError) && isValid;

    // Organisation validation
    const organisation = document.getElementById('orgnz_id');
    const organError = document.getElementById('organ_error');
    isValid = validateField(organisation, organError) && isValid;

    // From Date validation
    const fromdate = document.getElementById('from_date');
    const fdateError = document.getElementById('fromdt_error');
    isValid = validateField(fromdate, fdateError) && isValid;

    // To Date validation
    const todate = document.getElementById('to_date');
    const tdateError = document.getElementById('todt_error');
    isValid = validateField(todate, tdateError) && isValid;

    // Validate all bank dropdowns 
    const bankDropdowns = document.querySelectorAll('select[name^="bank_id"]');
    bankDropdowns.forEach((dropdown, index) => {
        let bankError = dropdown.parentNode.querySelector(`small.bank_error`);

        if (!bankError) {
            bankError = document.createElement('small');
            bankError.className = 'bank_error';
            bankError.style.color = 'red';
            bankError.style.display = 'none';  
            bankError.innerHTML = "Please select a bank.";
            dropdown.parentNode.appendChild(bankError);
        }

        isValid = validateField(dropdown, bankError) && isValid;
    });

    // Description validation
    const description = document.getElementById('description');
    const messageError = document.getElementById('message_error');
    isValid = validateField(description, messageError) && isValid;

    // total amount validation
    const totalAmountEl = document.getElementById('totalAmount');
    const totalError = document.getElementById('total_error');
    let totalAmount = parseFloat((totalAmountEl?.value || "0").replace(/[^0-9.]/g, ""));
    if (totalAmount == 0) {
        totalError.style.display = 'inline';
        totalError.textContent = 'Total amount cannot be 0';
        isValid = false;
    } else {
        totalError.style.display = 'none';
    }

    if (!isValid) {
        e.preventDefault();
    }
});
</script>

