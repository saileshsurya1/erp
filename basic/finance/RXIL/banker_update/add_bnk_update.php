<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php'); 
   require_once '../../../new_header.php';
   ?>
   <style>
   #quantity {
    table-layout: fixed;
    width: 100%;
   }
   #quantity th, #quantity td {
    word-wrap: break-word;
   }
   .error-border {
        border: 2px solid red !important;
    }

    .error-message {
        color: red;
        font-size: 12px;
        margin-top: 5px;
        font-weight: bold;
        border: 1px solid red;
        padding: 5px;
        border-radius: 3px;
        background-color: #fdd;
    }
    select.error-border {
        background-color: #fdd !important;
    }
   </style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Banker Update Form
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
                  <form class="form-row" method="POST" enctype="multipart/form-data" action="bnkupdate_function.php">
                    <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="financer">Financer</label>
                            <select name="financer" class="form-control select2" id="financer">
                                <option value="">--Select Financer--</option>
                                <?php
                                $financer_list = mysqli_query($con, "SELECT x.finacer_id, x.id, y.companynm, y.id as sub_id FROM fin_rxil_discounting x INNER JOIN prj_creditor y ON x.finacer_id = y.id WHERE y.group_subtype = 141 AND x.status=1 GROUP BY x.finacer_id");
                                    while ($org = mysqli_fetch_object($financer_list)) {
                                        // $selected = ($finacer_id === $org->sub_id) ? "selected" : "";
                                        echo "<option value='$org->sub_id' $selected>$org->companynm</option>";
                                    }
                                ?>
                            </select>
                            <small id="financer_error" style="color: red; display: none;">Please select a financer.</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="desig">Discount Request No</label>
                           <select name="discreq" id="discreq" class="form-control-select_discreq select2" >
                              <option value=""></option>
                           </select>
                           <small id="discreq_error" style="color: red; display: none;">Please select any Request no.</small>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="desig">Bank Name</label>
                           <select name="bank_name" id="bank_name" class="form-control-select_bankname select2" >
                              <option value=""></option>
                           </select>
                           <small id="banknm_error" style="color: red; display: none;">Please select any bank.</small>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="desig">Discount Request Value</label>
                           <input type="text" class="form-control" name="total_amount" id="total_amount" value="0.00" readonly>
                        <div id="error_message" style="color: red; display: none;"></div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="desig">Bank Limit</label>
                           <input type="text" class="form-control" name="limit" id="limit" readonly>
                        </div>
                     </div>
                 </div>
                 <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                             <label for="desig"> Bank Limit Used</label>
                             <?php
                             //$formatted_limit_val = isset($limit_val) ? number_format((float)$limit_val, 2, '.', ',') : '';
                             ?>
                             <input type="text" name="limit_used" id="limit_used" 
                                    value="<?php //echo $formatted_limit_val; ?>" 
                                    class="form-control" 
                                    oninput="formatCurrency(this)" readonly>
                         </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="desig">Bank Limit In Process</label>
                           <input type="text" name="limit_process" id="limit_process" class="form-control" readonly>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="desig">Bank Limit Available</label>
                           <input type="text" name="limit_available" id="limit_available" class="form-control" readonly>
                        </div>
                     </div>
                     
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id = "doa">
                          <div class="form-group ">
                             <label for="module">Date Of Approve </label>
                             <div class="form-group">
                                <input type="date" name="fdate" class="form-control" id="fdate" value="" onchange="handler(event);">    
                                <small id="date_error" style="color: red; display: none;">Please select date of approval.</small>
                             </div>
                          </div>
                       </div>
                       </div>
                       <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="desig">Credit Days</label>
                           <input type="text" class="form-control" name="credit_days" id= "credit_days" readonly>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="desig">Due Date</label>
                           <input type="text" class="form-control" name="due_date" id= "due_date" readonly>
                           <i style="color: #c37272;">(Due Date = Date of Approve + Credit Days)</i>
                        </div>
                     </div>
                     
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="desig">Rate Of Interest</label>
                           <input type="text" class="form-control" name="roi" id="roi" onkeypress="return isNumber(event)">
                           <small id="roi_error" style="color: red; display: none;" >Please enter rate of interest.</small>
                        </div>
                     </div>
                     
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="desig">Interest Amount</label>
                           <input type="text" class="form-control" name="interest_amount" id="interest_amount" onkeypress="return isNumber(event)">
                           <small id="amount_error" style="color: red; display: none;">Please enter interest amount.</small>
                        </div>
                     </div>
                     </div>
                     <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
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
$('.date').datetimepicker({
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
  blockManualInput('fdate');
$("#financer").change(function(){
    get_bankname_and_credit_days();
    $("#discreq").html('<option value="">Select</option>'); 
    $("#bank_name").html('<option value="">Select</option>'); 
});

function get_bankname_and_credit_days() {
    var finname = $('#financer').val();
    if (finname != '') {
        $.ajax({
            url: "bnkupdate_function.php",
            data: { fin: finname },
            type: 'POST',
            success: function(data) {
                var response = $.parseJSON(data); // Expecting JSON response
                if (response.bankNames && response.bankNames.length > 0) {
                    // Populate the bank names dropdown
                    var bankOptions = '<option value="">--Select Bank--</option>';
                    $.each(response.bankNames, function(index, bank) {
                        bankOptions += '<option value="' + bank.bank_id + '">' + bank.bankname + '</option>';
                    });
                    $("#bank_name").html(bankOptions);
                } else {
                    $("#bank_name").html('<option value="">No Bank Available</option>');
                }

                if (response.discReq && response.discReq.length > 0) {
                    var reqOptions = '<option value="">--Select Request--</option>';
                    $.each(response.discReq, function(index, reqno) {
                        reqOptions += '<option value="' + reqno.req_id + '">' + reqno.req_no + '</option>';
                    });
                    $("#discreq").html(reqOptions);
                } else {
                    $("#discreq").html('<option value="">Request No Not Available</option>');
                }

                // Uncomment the following if blocks if you plan to handle credit days and total amount responses.
                // if (response.creditDays) {
                //     $("#credit_days").val(response.creditDays); 
                // }
                // if (response.totalAmount) {
                //     $("#total_amount").val(response.totalAmount); 
                // }
            }
        });
    }
}
 
function handler(e){
  var doa = $('#fdate').val();
  var credit_days = $('#credit_days').val();

  if (doa != '' && credit_days != '') {
        $.ajax({
            url: "bnkupdate_function.php",
            data: { doa: doa, credit_days:credit_days},
            type: 'POST',
            success: function(data) {
                var response = $.parseJSON(data); 

                if (response.dueDate) {
                    $("#due_date").val(response.dueDate); 
                }
            }
        });
    }
}
$("#bank_name").change(function() {
    const discreqValue = $('#discreq').val();

    if (!discreqValue) {
        alert("Please select a Discount Request before choosing a Bank Name.");
        $(this).val(''); 
        return;
    }

    get_limit();

    // Reset limit fields
    $('#limit').val('₹ 0.00');
    $('#limit_used').val('₹ 0.00');
    $('#limit_process').val('₹ 0.00');
    $('#limit_available').val('₹ 0.00');
});


function get_limit() {
    var bank_id = $('#bank_name').val();
    var financer_id = $('#financer').val();
    var requestno = $('#discreq').val();
    if (bank_id !== '') {
        $.ajax({
            url: "bnkupdate_function.php", 
            data: { bank_id: bank_id,financer_id:financer_id,requestno:requestno },  
            type: 'POST',
            dataType: 'json',  
            success: function(data) {
                if (data) {
                    var formattedLimit = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' }).format(parseFloat(data.limit.replace(/[₹, ]/g, '').trim()));
                    var formattedLimitUsed = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' }).format(parseFloat(data.limit_used.replace(/[₹, ]/g, '').trim()));
                    var formattedLimitInProcess = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' }).format(parseFloat(data.limit_in_process.replace(/[₹, ]/g, '').trim()));
                    var formattedLimitAvailable = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' }).format(parseFloat(data.limit_available.replace(/[₹, ]/g, '').trim()));

                    $("#limit").val(formattedLimit);
                    $("#limit_used").val(formattedLimitUsed);
                    $("#limit_process").val(formattedLimitInProcess);
                    $("#limit_available").val(formattedLimitAvailable);

                    // var totalAmount = parseFloat($("#total_amount").val().replace(/[₹, ]/g, '').trim()) || 0;

                    // if (totalAmount > parseFloat(data.limit.replace(/[₹, ]/g, '').trim())) {
                    //     alert("Total amount exceeds the limit. Please check the details.");
                        
                    //     $("#limit").css("border", "2px solid red");
                    //     $("#total_amount").css("border", "2px solid red");
                        
                    //     //$("#itemsbmt").hide();
                    // } else {
                    //     $("#limit").css("border", "");
                    //     $("#total_amount").css("border", "");
                        
                    //     $("#itemsbmt").show();
                    // }
                }
            },
            error: function(xhr, status, error) {
                console.error("Error in AJAX request:", error);
            }
        });
    }
}

$("#discreq").change(function () {
    get_amount_and_creditdays();
    $('#total_amount').val('₹ 0.00');
    $('#credit_days').val('');
});

function get_amount_and_creditdays() {
    var discount_req = $('#discreq').val();
    if (discount_req != '') {
        $.ajax({
            url: "bnkupdate_function.php",
            data: { discount_req: discount_req },
            type: 'POST',
            success: function (response) {
                try {
                    var data = JSON.parse(response); // Parse JSON response
                    if (data.success) {
                        $("#total_amount").val(data.total_amount);
                        $("#credit_days").val(data.credit_days);
                    } else {
                        alert(data.message || 'Failed to fetch data.');
                    }
                } catch (e) {
                    alert('Error processing response: ' + response);
                }
            },
            error: function () {
                alert('An error occurred while making the request.');
            }
        });
    }
}


function formatCurrency(input) {
    let value = input.value.replace(/[^\d]/g, '');
    if (value) {
        value = parseInt(value).toLocaleString();
    }
    input.value = value ? '₹' + value : ''; 
}

function isNumber(evt) {
    evt = evt || window.event;
    const charCode = evt.which ? evt.which : evt.keyCode;

    // Allow: backspace, delete, left/right arrows, tab, and escape
    if (
        charCode === 8 || charCode === 46 || // backspace/delete
        charCode === 37 || charCode === 39 || // left/right arrows
        charCode === 9 || charCode === 27 // tab/esc
    ) {
        return true;
    }

    const charStr = String.fromCharCode(charCode);

    // Allow numbers and only one dot
    const input = evt.target.value;
    if (!/[0-9.]/.test(charStr) || (charStr === '.' && input.includes('.'))) {
        evt.preventDefault();
        return false;
    }

    return true;
}
</script>
<script>
    document.getElementById('itemsbmt').addEventListener('click', function (e) {
    let isValid = true;

    // Financer validation
    const financer = document.getElementById('financer');
    const financerError = document.getElementById('financer_error');
    if (!financer.value) {
        financer.classList.add('error-border');
        financerError.style.display = 'block';
        isValid = false;
    } else {
        financer.classList.remove('error-border');
        financerError.style.display = 'none';
    }

    // Request number validation
    const requestno = document.getElementById('discreq');
    const requestError = document.getElementById('discreq_error');
    if (!requestno.value) {
        requestno.classList.add('error-border');
        requestError.style.display = 'block';
        isValid = false;
    } else {
        requestno.classList.remove('error-border');
        requestError.style.display = 'none';
    }

    // Bank Name validation
    const bankName = document.getElementById('bank_name');
    const bankNameError = document.getElementById('banknm_error');
    if (!bankName.value) {
        bankName.classList.add('error-border');
        bankNameError.style.display = 'block';
        isValid = false;
    } else {
        bankName.classList.remove('error-border');
        bankNameError.style.display = 'none';
    }

    // Date of Approval validation
    const fdate = document.getElementById('fdate');
    const dateError = document.getElementById('date_error');
    if (!fdate.value) {
        fdate.classList.add('error-border');
        dateError.style.display = 'block';
        isValid = false;
    } else {
        fdate.classList.remove('error-border');
        dateError.style.display = 'none';
    }

    // Rate of Interest validation
    const roi = document.getElementById('roi');
    const roiError = document.getElementById('roi_error');
    if (!roi.value || parseFloat(roi.value) <= 0) {
        roi.classList.add('error-border');
        roiError.style.display = 'block';
        isValid = false;
    } else {
        roi.classList.remove('error-border');
        roiError.style.display = 'none';
    }

    // Interest Amount validation
    const interestAmount = document.getElementById('interest_amount');
    const amountError = document.getElementById('amount_error');
    if (!interestAmount.value || parseFloat(interestAmount.value) <= 0) {
        interestAmount.classList.add('error-border');
        amountError.style.display = 'block';
        isValid = false;
    } else {
        interestAmount.classList.remove('error-border');
        amountError.style.display = 'none';
    }

    // Description validation
    const description = document.getElementById('description');
    const messageError = document.getElementById('message_error');
    if (!description.value.trim()) {
        description.classList.add('error-border');
        messageError.style.display = 'block';
        isValid = false;
    } else {
        description.classList.remove('error-border');
        messageError.style.display = 'none';
    }

    // Limit vs. Total Request validation
    const bnklmt = document.getElementById('limit');
    const requestvalue = document.getElementById('total_amount');
    let totalbnklmt = parseFloat((bnklmt?.value || "0").replace(/[^0-9.-]/g, ""));
    let totalrequestvalue = parseFloat((requestvalue?.value || "0").replace(/[^0-9.-]/g, ""));
    const errMsg = document.getElementById('error_message');
    
    if (totalbnklmt < totalrequestvalue) {
        errMsg.style.display = 'inline';
        errMsg.textContent = 'Discount Requested value exceeds the bank limit.';
        isValid = false;
    } else {
        errMsg.style.display = 'none';
    }

    if (!isValid) {
        e.preventDefault(); 
    }
});

</script>
