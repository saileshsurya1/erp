<?php

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

?>
<link rel="stylesheet" type="text/css" href="list.css" >
<!-- bank upload Form Modal -->
<div class="modal fade" id="bankformModal" tabindex="-1" role="dialog" aria-labelledby="nocFormModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" id="bankImportForm" enctype="multipart/form-data">
      <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header bg-success"
          style="display: flex; justify-content: center; align-items: center; position: relative;">
          <div class="header-content text-center flex-grow-1">
            <h4 class="mb-1 fw-bolder text-success">Upload Bulk Bank Statement</h4>
          </div>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"
              style="color: green; position: absolute; right: 10px;">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <!-- Modal Body -->
        <div class="modal-body-custom">
          <!-- ---------- INFO BOX SECTION ------------>
          <div class="row justify-content-center mb-2">
            <div class="col-md-12">
              <div class="alert alert-info shadow-sm">
                <h5 class="text-success"><u><strong>Things To Follow Before Importing/Uploading A File:<strong></u></h5>
                <ol class="pl-3" style="font-size:15px;">
                  <li><strong>Download the <u><a href="sample_bank_statement1.xls" class="text-primary">Sample Excel file</a></u> First. Delete the demo data and enter your details according to the headings/columns in the file before importing it.<strong></li>
                  <li><strong>Download the <strong><u><a href="importcondition.docx" class="text-danger"><strong>Upload Conditions<strong></a></u> <strong>to avoid errors.<strong></li>
                  <li>
                    Ensure <strong>Transaction Date</strong>, <strong>Amount Type</strong>, <strong>Amount</strong>,
                    <strong>Reference Number</strong>, and <strong>Payee Name</strong> are mandatory.                  
                    <strong>Description / Remark is not mandatory by default;</strong> however, when a transaction
                    matches an existing record based on <strong>Transaction Date, Amount, Amount Type, and
                    Reference Number</strong>, Description must be provided for <strong>both matching records</strong>.
                  </li>
                  <li class="text-danger">Use only "Credit" or "Debit" in Amount Type fields. Avoid Cr/Dr.</li>
                  <li>Upload only <code>.xls</code> files. Do not change the Extension.</li>
                  <li class="text-danger">Do not include currency symbols <b>(Rs)</b> in Amount. Use only numbers.</li>
                  <li class="text-danger">Do not modify the column headers.</li>
                  <li class="text-danger">Use <code>dd-mm-yyyy or dd/mm/yyyy</code> date format in Excel.</li>
                  <li class="text-danger">Avoid Duplicates With Same Transaction date, Amount Type, Description, Reference and Amount.</li>   
                  <li class="text-danger"><strong>Closing Balance is mandatory for Every Transaction.</strong></li>                
                </ol>
              </div>
            </div>
          </div>
          <!-- ---------- IMPORT FORM CARD ---------- -->
          <div class="row justify-content-center">
            <div class="col-md-12">
              <div class="card shadow-sm">
                <div class="card-body">               
                    <div class="row g-3">
                      <!-- Organisation -->
                      <div class="col-md-4">
                        <label for="orgpdfrm">Organisation <span style="color:red">*</span></label>
                        <select class="form-control select2" name="modal_organization" id="modal_organization">
                          <option value="">--- Select Organisation ---</option>
                          <?php
                            $orgnsnqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                            while ($fthorgnsn = mysqli_fetch_object($orgnsnqr)) {
                              echo "<option value='".$fthorgnsn->id."'>".$fthorgnsn->organisation."</option>";
                            }
                          ?>
                        </select>
                        <div id="errororgpdfrm" class="text-danger small mt-1" style="display:none;">
                          <span id="orgpdfrmmsg"></span>
                        </div>
                      </div>
                      
                      <!-- Sub Project -->
                      <div class="col-md-4">
                        <label for="project">Project</label>
                        <select name="modal_project" id="modal_project" class="form-control select2">
                          <option value="">Pick A Project</option>
                        </select>
                      </div>

                      <!-- Sub Project -->
                      <div class="col-md-4">
                        <label for="subproject">Sub Project</label>
                        <select name="modal_subprj" id="modal_subprj" class="form-control select2">
                          <option value="">Pick A Sub Project</option>
                        </select>
                      </div>                    

                      <!-- Bank Account -->
                      <div class="col-md-4 mt-2">
                        <label for="bnkaccnt">From Bank Account Name <span style="color:red">*</span></label>
                        <select class="form-control select2" name="modal_bank_account_name" id="modal_bank_account_name">
                          <option value="">--- Select Bank Account ---</option>
                        </select>
                         <input type="hidden" name="bank_name" id="bank_name">
                        <div id="errorbnkaccnt" class="text-danger small mt-1" style="display:none;">
                          <span id="bnkaccntmsg"></span>
                        </div>
                      </div>

                      <div class="col-md-4 mt-2">
                        <label for="account_number">From Account Number <span style="color:red">*</span></label>
                        <input type="text" name="modal_account_number" id="modal_account_number" class="form-control" placeholder="Enter Account Number" maxlength="18" oninput="validateAccountNumber(this)" readonly>
                        <small id="account_number_msg" class="msg-feedback"></small>
                      </div>

                      <!-- Upload File -->
                     <div class="col-md-4 mt-2">
                        <label for="importdoc">Upload File <span style="color:red">*</span></label>
                        <input type="file" class="form-control" name="importdoc" id="importdoc" accept=".xls">
                        
                        <input type="hidden" name="uploadFile" id="importdoc">
                        <small id="selectedFileName" class="text-primary mt-1 d-block"></small>

                        <div id="errorimportdoc" class="text-danger small mt-1" style="display:none;">
                          <span id="importdocmsg"></span>
                        </div>
                      </div>

                      <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $employeeDetails = getAllemployeedetails($con, $sessionid);
                        $createdby     = strip_tags($employeeDetails);

                      ?>
                      <!-- created by  -->
                      <div class="col-md-4 mt-2">
                        <label for="Created_by">Upload By <span style="color:red">*</span></label>
                        <input type="text" name="Created_by" id="Created_by" class="form-control"  value="<?php echo htmlspecialchars($createdby); ?>"readonly>     
                      </div>
                    </div>
                    
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- Modal Footer -->
        <div class="modal-footer" style="background-color: white;">
          <button type="submit" id="imprtsbmt" class="btn btn-success fw-bold px-4">Submit</button>
          <button type="button" class="btn btn-danger" onclick="$('#bankformModal').modal('hide')">Close</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
//  Select2 inside the modal when it opens
$('#bankformModal').on('shown.bs.modal', function () {
  $('.select2').select2({
    dropdownParent: $('#bankformModal') 
  });
});


</script>
<script>
 
$(document).on('change', '#modal_organization', function () {
  let orgId = $(this).val();
  $(this).select2('close');

  $('#modal_project').html('<option>Loading...</option>');
  $('#modal_bank_account_name').html('<option>Loading...</option>');
  $('#modal_account_number').val('');

  if (orgId !== '') {
    $.ajax({
      url: "<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/get_payee_list.php",
      type: 'POST',
      data: { organisation: orgId },
      dataType: 'json',
      success: function (response) {
        $('#modal_project').html(response.tprj || '<option>No Projects Found</option>');
        $('#modal_bank_account_name').html(response.accounts || '<option>No Accounts Found</option>');
        $('#modal_project').trigger('change.select2');
        $('#modal_bank_account_name').trigger('change.select2');
      },
      error: function () {
        $('#modal_project').html('<option>Error loading projects</option>');
        $('#modal_bank_account_name').html('<option>Error loading accounts</option>');
      }
    });
  } else {
    $('#modal_project').html('<option value="">Pick A Project</option>');
    $('#modal_bank_account_name').html('<option value="">Pick A Bank Account</option>');
    $('#modal_account_number').val('');
  }
});

// ========= Auto-Fill Account Number When Bank Selected =========
  $("#modal_bank_account_name").change(function() {
  let bankId = $(this).val();
  let bankName = $("#modal_bank_account_name option:selected").text(); 

    $("#bank_name").val(bankName);
    $("#edit_bank_id").val(bankId);      

    if (bankId !== "") {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/get_payee_list.php",
            type: "POST",
            data: { getbankdetails: bankId },
            success: function(response) {
                try {
                    let data = JSON.parse(response);
                    $("#modal_account_number").val(data.accntnum || "");
                } catch (e) {
                    $("#modal_account_number").val("Error reading account data");
                }
            },
            error: function() {
                $("#modal_account_number").val("Error fetching account number");
            }
        });
    } else {
        $("#modal_account_number").val("");
        $("#bank_name").val("");
    }
  });

// When project changes → Load subprojects
  $('#modal_project').change(function() {
    let projectId = $(this).val();
    $('#modal_subprj').html('<option>Loading...</option>');

    if (projectId !== '') {
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/get_payee_list.php",
        type: 'POST',
        data: { project_id: projectId },
        dataType: 'json',
        success: function(response) {
          $('#modal_subprj').html(response.subprj);
          $('#modal_subprj').trigger('change.select2');

        },
        error: function() {
          $('#modal_subprj').html('<option>Error loading subprojects</option>');
        }
      });
    } else {
      $('#modal_subprj').html('<option value="">Pick A Sub Project</option>');
    }
  });

</script>
<script>
  let validSubtypeIds = [];
  let existingUTRs = [];
  let existingRecords = [];

  $.ajax({
    url: "<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/get_subtype_list.php",
    type: 'GET',
    dataType: 'json',
    async: false, 
    success: function(data) {
      //console.log("First Record:", existingRecords[0]);
      validSubtypeIds = data.subtypes.map(item => item.id.toString().trim());
      existingUTRs = data.utrs.map(u => ({
          utr: u.utr.toString().replace(/^'+|'+$/g, '').trim().toUpperCase(),
          account_number: (u.account_number || "").trim()
      }));
      existingRecords = data.existingRecords || [];
      console.log("Existing DB Records:", existingRecords);
console.log("Total DB Records:", existingRecords.length);
    },
    error: function() {
      console.error(' Could not load subtypes or UTR numbers');
    }
  });

</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
  function highlightField(selector, message) {
    const $field = $(selector);
    const isSelect2 = $field.hasClass('select2-hidden-accessible');

    if (isSelect2) {
      $field.next('.select2-container').find('.select2-selection').addClass('is-invalid');
    } else {
      $field.addClass('is-invalid');
    }

    Swal.fire({
      icon: 'warning',
      title: '<span style="color:red;">Invalid Data</span>',
      html: `<span class='swal-bold-text'>${message}</span>`,
      confirmButtonColor: '#198754'
    });
  }

  $('#bankImportForm input, #bankImportForm select').on('change', function () {
    $(this).removeClass('is-invalid');
    if ($(this).hasClass('select2-hidden-accessible')) {
      $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
    }
  });


$('#imprtsbmt').off('click').on('click', function (e) {
  e.preventDefault();
  $('#bankImportForm input, #bankImportForm select').removeClass('is-invalid');

  let org         = $('#modal_organization').val();
  let bank        = $('#modal_bank_account_name').val();
  const fileInput = document.getElementById('importdoc');
  let project     = $('#modal_project').val();
  let subproject  = $('#modal_subprj').val();

  if (!org) { highlightField('#modal_organization', 'Please select an organisation.'); return; }
  if (!bank) { highlightField('#modal_bank_account_name', 'Please select a bank account.'); return; }

  if (project && !subproject) {
    highlightField('#modal_subprj', 'Please select a Sub Project When a Project is selected.');
    return;
  }

  const file = fileInput?.files?.[0];
  const fileName = file ? file.name : '';

  if (!file) return highlightField('#importdoc', 'Please select a file.');

  const ext = file.name.split('.').pop().toLowerCase();
  if (ext !== 'xls') {
    return highlightField('#importdoc', 'Only Excel (.xls) files are allowed.');
  }

  const reader = new FileReader();
  reader.onload = function (e) {
    try {
      const data = e.target.result;
      const workbook = XLSX.read(data, { type: 'binary', raw: true, cellDates: false, cellText: false });
      if (!workbook.SheetNames.length) {
        Swal.fire({ icon: 'error', title: 'Empty Workbook', text: 'The file contains no sheets.' });
        return;
      }

      const ws = workbook.Sheets[workbook.SheetNames[0]];
      const json = XLSX.utils.sheet_to_json(ws, { defval: '', raw: true });
      if (!json.length) {
        Swal.fire({ icon: 'error', title: 'No Data', text: 'The sheet has no rows.' });
        return;
      }

      window._seenDuplicates = new Set();
      window._seenUTRs = new Set();

      /* -------------------- STRICT HEADER VALIDATION -------------------- */
      const expectedHeaders = ['transaction date','account no','amount type','amount','payee name','description','reference' ,'closing balance'];         
      const headerRow = json[0];
      const headers = Object.keys(headerRow).map(h =>
        h.toString().trim().toLowerCase().replace(/\s+/g, ' ')
      );

      //=========================== Check column count=====================
      if (headers.length !== expectedHeaders.length) {
        Swal.fire({
          icon: 'error',
          title: 'Invalid Template',
          html: `<b>Invalid number of columns.</b><br><br>
                 <b>Expected:</b> ${expectedHeaders.length}<br>
                 <b>Found:</b> ${headers.length}<br><br>
                 <b>Expected Order:</b><br><span style="color:green;">${expectedHeaders.join(', ')}</span>`,
          confirmButtonColor: '#198754'
        });
        return;
      }

      //================= Check order and exact match==========
      for (let i = 0; i < expectedHeaders.length; i++) {
        if (headers[i] !== expectedHeaders[i]) {
          Swal.fire({
            icon: 'error',
            title: 'Header Mismatch',
            html: `<b>Column ${i + 1}:</b> <span style="color:red;">"${headers[i] || '(blank)'}"</span> is invalid.<br><br>
                   <b>Expected Order:</b><br><span style="color:green;">${expectedHeaders.join(', ')}</span>`,
            confirmButtonColor: '#198754'
          });
          return;
        }
      }
      function normalizeReference(value) {
        if (value === null || value === undefined || value === '') {
            return '';
        }

        let str = value.toString().trim();

        // Convert scientific notation into a normal number string
        if (/^[0-9]+(\.[0-9]+)?e\+[0-9]+$/i.test(str)) {
            str = BigInt(Number(str)).toString();
        }

        return str.replace(/^'+|'+$/g, '').trim();
      }

      function expandScientificNotation(value) {
        let str = String(value).trim();

        if (!/[eE]/.test(str)) {
            return str;
        }

        let [mantissa, exponentText] = str.toLowerCase().split('e');
        let exponent = parseInt(exponentText, 10);

        let sign = '';
        if (mantissa.startsWith('-')) {
            sign = '-';
            mantissa = mantissa.substring(1);
        }

        let parts = mantissa.split('.');
        let digits = parts.join('');
        let decimalPosition = (parts[0] || '').length + exponent;

        if (decimalPosition <= 0) {
            return sign + '0.' + '0'.repeat(-decimalPosition) + digits;
        }

        if (decimalPosition >= digits.length) {
            return sign + digits + '0'.repeat(decimalPosition - digits.length);
        }

        return sign + digits.substring(0, decimalPosition) + '.' + digits.substring(decimalPosition);
      }

      const colMap = {};
      headers.forEach((h, i) => { colMap[h] = Object.keys(headerRow)[i]; });
      // ---------------------------------------- END HEADER VALIDATION ------------------------------------------ //
      // ------------------------------------ EXISTING ROW ----------------------------------- //
      
      json.forEach((row, idx) => {
        const rowNum = idx + 2;

        // -------------------------- Transaction Date Validation -----------------------------------------//
        let transDateRaw = row[colMap['transaction date']] ? row[colMap['transaction date']].toString() : '';
        let transDate = transDateRaw.trim();

        if (!transDate) {
          Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Transaction Date is mandatory. </span`,
            confirmButtonColor: '#198754'
          });
          throw new Error('Stop validation');
        }

        //====================== converts Excel numeric date to dd-mm-yyyy===============
        if (!isNaN(transDateRaw) && Number(transDateRaw) > 30000 && Number(transDateRaw) < 60000) {
          const excelDate = new Date((Number(transDateRaw) - 25569) * 86400 * 1000);
          const d = String(excelDate.getDate()).padStart(2, '0');
          const m = String(excelDate.getMonth() + 1).padStart(2, '0');
          const y = excelDate.getFullYear();
          transDateRaw = `${d}-${m}-${y}`;
          transDate = transDateRaw;
        }

        //========================== Remove ALL spaces ====================
        let cleanInput = transDate.replace(/\s+/g, '');

        //============================ Step 2: Allow ONLY digits, /, and - ===========================
        if (/[^0-9\/-]/.test(cleanInput)) {
          Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Transaction Date contains invalid characters.<br>
                  <b>Only digits (0-9), /, and - are allowed.</b><br>
                  Found: "<b>${transDateRaw}</b>"</span`,
            confirmButtonColor: '#198754'
          });
          throw new Error('Stop validation');
        }

        //================== Must contain exactly two separators =================
        const separators = (cleanInput.match(/[\/-]/g) || []);
        if (separators.length !== 2) {
          Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Transaction Date must have <b>exactly two</b> separators.<br>
                  Only <b>/</b> or <b>-</b> allowed (same type).<br>
                  Found: "${transDateRaw}"</span>`,
            confirmButtonColor: '#198754'
          });
          throw new Error('Stop validation');
        }

        //================= Check: both separators must be the SAME =====================
        if (separators[0] !== separators[1]) {
          Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Mixed separators not allowed.<br>
                  Use either <b>/</b> or <b>-</b> throughout.<br>
                    Found: "${transDateRaw}"</span>`,
            confirmButtonColor: '#198754'
          });
          throw new Error('Stop validation');
        }

        let cleanDate = cleanInput.replace(/\//g, '-');

        //============================== Now strict: dd-mm-yyyy ====================
        const dateRegex = /^(\d{1,2})-(\d{1,2})-(\d{4})$/;
        const match = cleanDate.match(dateRegex);
        if (!match) {
          Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Invalid format.<br>
                  Use: <b>dd-mm-yyyy</b> or <b>d/m/yyyy</b><br>
                  Found: "${transDateRaw}"</span`,
            confirmButtonColor: '#198754'
          });
          throw new Error('Stop validation');
        }

        let [_, dayStr, monthStr, yearStr] = match;
        let day = parseInt(dayStr, 10);
        let month = parseInt(monthStr, 10);
        let year = parseInt(yearStr, 10);

        //============================ Validate real date ==========================
        const dateObj = new Date(year, month - 1, day);
        if (
          dateObj.getFullYear() !== year ||
          dateObj.getMonth() !== (month - 1) ||
          dateObj.getDate() !== day
        ) {
          Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> <b>${transDateRaw}</b> is not a valid date.<br>
                  Check day/month.</span>`,
            confirmButtonColor: '#198754'
          });
          throw new Error('Stop validation');
        }

        row[colMap['transaction date']] = `${day.toString().padStart(2, '0')}-${month.toString().padStart(2, '0')}-${year}`;

        // -------------------------- End Transaction Date Validation --------------------------
        // =========================================== UTR Number Validation ------------------------------------------
          let utrRaw = row[colMap['reference']] ? row[colMap['reference']].toString() : '';
          let utr = normalizeReference(utrRaw).replace(/\s+/g, '').toUpperCase();

          row[colMap['reference']] = utr;

          utr = utr.replace(/^'+|'+$/g, '');
          let allowedPattern = /^[A-Za-z0-9-]+$/;

          if (!utr) {
            Swal.fire({
                icon: 'warning',
                title: '<span style="color:red;">Invalid Data</span>',
                html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Reference Number is Mandatory.</span>`,
                confirmButtonColor: '#198754'
            });
            throw new Error('Stop validation');
          }
       
        //-----------------------------------Reference end---------------------------//
        //------------------------------- Account no Validation ---------------------------//
          let accRaw = row[colMap['account no']] ? row[colMap['account no']].toString() : '';
          let acc = accRaw.trim();

          acc = acc.replace(/['’‘`]/g, '');
          acc = acc.replace(/\s+/g, '');
       
          if (acc) {
            if (!/^[A-Za-z]+[0-9]*$|^[0-9]+[A-Za-z]*$/.test(acc)) {
              let reason = 'Account Number must start with letters or numbers, and cannot switch more than once between letters and numbers.<br>No spaces or special characters allowed.<br>';
              Swal.fire({
                  icon: 'warning',
                  title: '<span style="color:red;">Invalid Data</span>',
                  html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> ${reason}Found: "${accRaw}"</span>`,
                  confirmButtonColor: '#198754'
              });
                throw new Error('Stop validation');
            }

            // Length check
            if (acc.length < 9 || acc.length > 16) {
                Swal.fire({
                    icon: 'warning',
                    title: '<span style="color:red;">Invalid Data</span>',
                    html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Account Number length must be between 9 and 16 characters.<br>Found: "${accRaw}"</span>`,
                    confirmButtonColor: '#198754'
                });
                throw new Error('Stop validation');
            }
            row[colMap['account no']] = acc;
            // ----------------------- From vs To Account Check -----------------------
            let fromAcc = $('#modal_account_number').val().trim(); // from modal
            let toAccRaw = row[colMap['account no']] ? row[colMap['account no']].toString() : '';
            let toAcc = acc;

            if (fromAcc && toAcc && fromAcc === toAcc) {
                Swal.fire({
                    icon: 'warning',
                    title: '<span style="color:red;">Invalid Data</span>',
                    html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> From Account Number and Account Number cannot be the same.<br>
                          From Account: "${fromAcc}"<br>To Account: "${toAcc}"</span>`,
                    confirmButtonColor: '#198754'
                });
                throw new Error('Stop validation');
            }
          }
        //--------------------------------- to acc num validation end -------------------------------//
        //------------------------------------- Amount Type Validation -----------------------
        let amountTypeRaw = row[colMap['amount type']]?.toString();
        let amountType = amountTypeRaw.trim(); 
        if (!amountType) {
          Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Amount Type is mandatory.</span>`,
            confirmButtonColor: '#198754'
          });
          throw new Error('Stop validation');
        }

        // Case 2: Contains spaces (before, after, or middle)
        if (/\s/.test(amountTypeRaw)) {
          Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Amount Type cannot contain spaces.<br>Found: "${amountTypeRaw}"</span>`,
            confirmButtonColor: '#198754'
          });
          throw new Error('Stop validation');
        }

        // Case 3: Check for valid words only (Credit / Debit)
        const normalized = amountType.toUpperCase();
        if (!['CREDIT', 'DEBIT'].includes(normalized)) {
          Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Amount Type must be <b>"Credit"</b> or <b>"Debit"</b> only.<br>Found: "${amountTypeRaw}"</span>`,
            confirmButtonColor: '#198754'
          });
          throw new Error('Stop validation');
        }
        amountType = normalized.toLowerCase();
        
        // -------------------------- Amount Validation ----------------------------
        // -------------------------- Amount Validation ----------------------------
          let rawAmt = row[colMap['amount']] !== null && row[colMap['amount']] !== undefined ? String(row[colMap['amount']]).trim() : '';
          if (!rawAmt) {
            Swal.fire({
              icon: 'warning',
              title: 'Invalid Data',
              html: `<b>Row ${rowNum}:</b> Amount is mandatory.`,
              confirmButtonColor: '#198754'
            });
            throw new Error('Stop validation');
          }

          let cleanAmt = expandScientificNotation(rawAmt);
          cleanAmt = cleanAmt.replace(/,/g, '');

          if (!/^-?\d+(\.\d{1,3})?$/.test(cleanAmt)) {
            Swal.fire({
              icon: 'warning',
              title: 'Invalid Data',
              html: `<b>Row ${rowNum}:</b> Amount must be numeric with maximum 3 decimal places.<br>
                    Found: "${rawAmt}"`,
              confirmButtonColor: '#198754'
            });
            throw new Error('Stop validation');
          }
          row[colMap['amount']] = cleanAmt;

        // -------------------------- End Amount Validation --------------------------
        // -------------------------- Payee Name Validation --------------------------
          let payeeRaw = row[colMap['payee name']] ? row[colMap['payee name']].toString(): '';
          let payee = payeeRaw.trim();
          // Mandatory check
          if (!payee) {
              Swal.fire({
                  icon: 'warning',
                  title: '<span style="color:red;">Invalid Data</span>',
                  html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Payee Name is mandatory.</span>`,
                  confirmButtonColor: '#198754'
              });
              throw new Error('Stop validation');
          }

          // Maximum length (optional)
          if (payee.length > 100) {
            Swal.fire({
              icon: 'warning',
              title: '<span style="color:red;">Invalid Data</span>',
              html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Payee Name cannot exceed 100 characters.</span>`,
              confirmButtonColor: '#198754'
            });
            throw new Error('Stop validation');
          }

          // Allow only letters, numbers, spaces and common symbols
          if (!/^[A-Za-z0-9 .,&()\/'-]+$/.test(payee)) {
            Swal.fire({
              icon: 'warning',
              title: '<span style="color:red;">Invalid Data</span>',
              html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Payee Name contains invalid characters.<br>Found: "<b>${payeeRaw}</b>"</span>`,
              confirmButtonColor: '#198754'
            });
            throw new Error('Stop validation');
          }

          // Store cleaned value
          row[colMap['payee name']] = payee;
          // -------------------------- End Payee Name Validation --------------------------
          // ========================== Closing Balance Validation ==========================

            let closingBalanceRaw = row[colMap['closing balance']] !== null && row[colMap['closing balance']] !== undefined ? String(row[colMap['closing balance']]).trim(): '';
            if (!closingBalanceRaw) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Data',
                    html: `<b>Row ${rowNum}:</b> Closing Balance is mandatory.`,
                    confirmButtonColor: '#198754'
                });
                throw new Error('Stop validation');
            }

            let closingBalance = expandScientificNotation(closingBalanceRaw);
            closingBalance = closingBalance.replace(/,/g, '');

            if (!/^-?\d+(\.\d{1,3})?$/.test(closingBalance)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Data',
                    html: `<b>Row ${rowNum}:</b> Closing Balance must be numeric with maximum 3 decimal places.<br>
                          Found: "${closingBalanceRaw}"`,
                    confirmButtonColor: '#198754'
                });
                throw new Error('Stop validation');
            }

            row[colMap['closing balance']] = closingBalance;

          // -------------------------- End Closing Balance Validation --------------------------
         // ---------------------- End Duplicate Row Check ---------------------------------------
      });
      // ================CHECK DUPLICATE TRANSACTIONS in excel===================
      const escapeHtml = value =>
        String(value ?? '').replace(/[&<>"']/g, char => ({ '&': '&amp;','<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[char]);

        const excelDuplicateRows = new Set();
        const databaseDuplicateRows = new Set();

        const duplicateCheck = {};
        const duplicateRows = [];
        json.forEach((row, idx) => {
            const rowNum = idx + 2;
            const transactionDate =(row[colMap['transaction date']] || '').toString().trim();
            const amount =(row[colMap['amount']] || '').toString().trim();
            const amountType =(row[colMap['amount type']] || '').toString().trim().toUpperCase();
            const reference =(row[colMap['reference']] || '').toString().trim().toUpperCase();
            const description =(row[colMap['description']] || '').toString().trim().toUpperCase();

            const currentKey = [transactionDate,amount,amountType,reference,description].join('|');
            if (duplicateCheck[currentKey]) {

                excelDuplicateRows.add(duplicateCheck[currentKey]);
                excelDuplicateRows.add(rowNum);

                duplicateRows.push({
                    row1: duplicateCheck[currentKey],
                    row2: rowNum,
                    transaction_date: transactionDate,
                    amount: amount,
                    amount_type: amountType,
                    reference: reference,
                    description: description
                });

            } else {
                duplicateCheck[currentKey] = rowNum;
            }
        });
        
      
      if (duplicateRows.length > 0) {
          let duplicateHtml = `
              <div class="excel-duplicate-container">
                  <div class="excel-duplicate-heading">
                      <div>
                          <h3>Excel Duplicate Transactions Found</h3>
                          <p>Duplicate transactions were found in the uploaded Excel file.</p>
                      </div>
                      <span class="excel-duplicate-count">
                          ${duplicateRows.length} Duplicate(s)
                      </span>
                  </div>
                  <div class="excel-duplicate-table-wrapper">
                      <table class="excel-duplicate-record-table">
                          <thead>
                              <tr>
                                  <th>Sl. No.</th>
                                  <th>Excel Rows</th>
                                  <th>Transaction Date</th>
                                  <th>Amount</th>
                                  <th>Type</th>
                                  <th>Reference</th>
                                  <th>Description</th>
                              </tr>
                          </thead>
                          <tbody>
                              ${duplicateRows.map((dup, index) => `
                                  <tr>
                                      <td>${index + 1}</td>
                                      <td><span class="excel-row-badge">${escapeHtml(dup.row1)} & ${escapeHtml(dup.row2)}</span></td>
                                      <td>${escapeHtml(dup.transaction_date)}</td>
                                      <td class="excel-amount-cell">${escapeHtml(dup.amount)}</td>
                                      <td><span class="excel-type-badge">${escapeHtml(dup.amount_type)}</span></td>
                                      <td>${escapeHtml(dup.reference)}</td>
                                      <td class="excel-description-cell">${escapeHtml(dup.description || '(Blank)')}</td>
                                  </tr>
                              `).join('')}
                          </tbody>
                      </table>
                  </div>
              </div>
          `;

          Swal.fire({
              icon: 'warning',
              title: 'Excel Duplicate Transactions Found',
              html: duplicateHtml,
              width: 850,
              customClass: {
                  popup: 'bank-duplicate-table-popup'
              },
              showCancelButton: true,
              confirmButtonText: 'Continue to Upload',
              cancelButtonText: 'Cancel Upload',
              confirmButtonColor: '#198754',
              cancelButtonColor: '#dc3545',
              reverseButtons: true,
              allowOutsideClick: false
          }).then(function(result) {

              if (result.isConfirmed) {
                  checkDatabaseDuplicates(json, colMap);
              } else {
                  $("#imprtsbmt").prop("disabled", false).html('Submit');
              }

          });

          return;
      }


      checkDatabaseDuplicates(json, colMap);

      // ==================================== End Duplicate Row Check =================================
      function checkDatabaseDuplicates(json, colMap) {
        const databaseDuplicates = [];
        const normalizeText   = value =>(value ?? '').toString().trim().toLowerCase();
        const normalizeUpper  = value =>(value ?? '').toString().trim().toUpperCase();
        const normalizeAmount = value => {
            const number = Number((value ?? '').toString().replace(/,/g, '').trim());
            return Number.isFinite(number) ? number : null;
        };
        const normalizeAccountNumber = value =>(value ?? '').toString() .replace(/[\s\u00A0\u200B\uFEFF'’‘`]/g, '').toUpperCase();

        json.forEach((row, idx) => {
          const excelRow = idx + 2;
          const transactionDate = normalizeText(row[colMap['transaction date']]);
          const amount      = normalizeAmount(row[colMap['amount']]);
          const amountType  = normalizeUpper(row[colMap['amount type']]);
          const reference   = normalizeUpper(row[colMap['reference']]);
          const description = normalizeText(row[colMap['description']]);
          const acc         = normalizeAccountNumber($('#modal_account_number').val());
          const matchedRecord = existingRecords.find(dbRow => {
              const dbDate = normalizeText(dbRow.transaction_date);
              const dbAmount = normalizeAmount(dbRow.amount);
              const dbAmountType = normalizeUpper(dbRow.amount_type);
              const dbReference = normalizeUpper(dbRow.utr_number);
              const dbDescription = normalizeText(dbRow.description);
              // Database Account Number
              const dbAccountNumber = normalizeAccountNumber(dbRow.account_number);
              const checks = {
                  date: dbDate === transactionDate,
                  amount: dbAmount === amount,
                  amountType: dbAmountType === amountType,
                  reference: dbReference === reference,
                  description: dbDescription === description,
                  accountNumber: dbAccountNumber === acc
              };
              return Object.values(checks).every(value => value === true);
          });

          if (matchedRecord) {
              databaseDuplicateRows.add(excelRow);
              databaseDuplicates.push({
                  excel_row: excelRow,
                  transaction_date: transactionDate,
                  amount: amount,
                  amount_type: amountType,
                  reference: reference,
                  description: description,
                  account_number: acc
              });
          }
        });
        if (databaseDuplicates.length > 0) {

       const escapeHtml = value =>
        String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[char]);

        let duplicateHtml = `
            <div class="duplicate-table-container">
              <div class="duplicate-table-heading">
                  <div>
                      <h3>Database Duplicate Transactions Found</h3>
                      <p>These transactions already exist in the database.</p>
                  </div>
                  <span class="duplicate-count">${databaseDuplicates.length} Duplicate(s)</span>
              </div>
              <div class="duplicate-table-wrapper">
                  <table class="duplicate-record-table">
                      <thead>
                          <tr>
                              <th>Sl. No.</th>
                              <th>Excel Row</th>
                              <th>Transaction Date</th>
                              <th>Amount</th>
                              <th>Type</th>
                              <th>Reference</th>
                              <th>Description</th>
                          </tr>
                      </thead>
                      <tbody>
                          ${databaseDuplicates.map((item, index) => `
                              <tr>
                                  <td>${index + 1}</td>
                                  <td><span class="row-badge duplicate">${escapeHtml(item.excel_row)}</span></td>
                                  <td>${escapeHtml(item.transaction_date)}</td>
                                  <td class="amount-cell">${escapeHtml(item.amount)}</td>
                                  <td>${escapeHtml(item.amount_type)}</td>
                                  <td>${escapeHtml(item.reference)}</td>
                                  <td class="description-cell">${escapeHtml(item.description || '(Blank)')}</td>
                              </tr>
                          `).join('')}
                      </tbody>
                  </table>
              </div>
            </div>
        `;
 
          Swal.fire({
              icon: 'warning',
              title: 'Database Duplicate Transactions Found',
              html: duplicateHtml,
              width: 850,
              customClass: {
                  popup: 'bank-duplicate-table-popup'
              },
              showCancelButton: true,
              confirmButtonText: 'Continue to Upload',
              cancelButtonText: 'Cancel Upload',
              confirmButtonColor: '#198754',
              cancelButtonColor: '#dc3545',
              reverseButtons: true,
              allowOutsideClick: false
          }).then(function(result) {
              if (result.isConfirmed) {
                  showUploadConfirmation();
              } else {
                  $("#imprtsbmt").prop("disabled", false).html('Submit');
              }
          });

          return;
        }
        showUploadConfirmation();
      }


      function showUploadConfirmation() {
        Swal.fire({
          icon: 'question',
          title: 'Confirm Upload',
          text: `${json.length} row(s) passed validation. Proceed to upload?`,
          showCancelButton: true,
          confirmButtonText: 'Yes, Upload',
          cancelButtonText: 'Cancel',
          confirmButtonColor: '#198754',
          cancelButtonColor: '#dc3545'
        }).then(res => {
          if (res.isConfirmed) {
            const normalizedData = json.map((row, index) => {

              const excelRow = index + 2;
              const isExcelDuplicate = excelDuplicateRows.has(excelRow);
              const isDatabaseDuplicate = databaseDuplicateRows.has(excelRow);
              
              let duplicateType = 0;

              if (isExcelDuplicate && isDatabaseDuplicate) {
                  duplicateType = 3;
              } 
              else if (isExcelDuplicate) {
                  duplicateType = 2;
              } 
              else if (isDatabaseDuplicate) {
                  duplicateType = 1;
              }
              return {
                  'transaction date': row[colMap['transaction date']],
                  'reference': row[colMap['reference']],
                  'account no': row[colMap['account no']],
                  'amount type': row[colMap['amount type']],
                  'payee name': row[colMap['payee name']],
                  'amount': row[colMap['amount']],
                  'description': row[colMap['description']],
                  'closing balance': row[colMap['closing balance']],
                  'duplicate_type': duplicateType
              };
            });

          const formData = new FormData();
            formData.append('organization', $('#modal_organization').val());
            formData.append('project', $('#modal_project').val());
            formData.append('subproject', $('#modal_subprj').val());
            formData.append('bank_account_name', $('#bank_name').val());
            formData.append('account_number', $('#modal_account_number').val());
            formData.append('created_by', $('#Created_by').val());
            formData.append('uploadFile', file);  // 
            formData.append('excel_data', JSON.stringify(normalizedData));

            $.ajax({
              url: '<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/insert_excel_data.php',
              type: 'POST',
              data: formData,
              dataType: 'json',
              processData: false, 
              contentType: false, 
              beforeSend: function () {
                $("#imprtsbmt").prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Uploading...');

                Swal.fire({
                  title: 'Uploading...',
                  text: 'Please wait while we insert data into the database.',
                  allowOutsideClick: false,
                  didOpen: () => Swal.showLoading()
                });
              },
              success: function (response) {
                if (response.status === 'success') {
                  $('#bankImportForm')[0].reset();
                  $('#bankformModal').modal('hide');
                  Swal.fire({
                    icon: 'success',
                    title: 'Upload Complete',
                    text: response.message,
                    confirmButtonColor: '#198754'
                  }).then(() => location.reload());
                } else {
                  // Re-enable button if error
                  $("#imprtsbmt").prop("disabled", false).html('Submit');
                  Swal.fire({
                    icon: 'error',
                    title: 'Upload Failed',
                    html: response.message,
                    confirmButtonColor: '#dc3545'
                  });
                }
              },
              error: function () {
                // Re-enable button if server error
                $("#imprtsbmt").prop("disabled", false).html('Submit');
                Swal.fire({
                  icon: 'error',
                  title: 'Server Error',
                  text: 'Something went wrong during upload.',
                  confirmButtonColor: '#dc3545'
                });
              }
            });
          }
        });
      }                 
    } catch (err) {
      if (err.message === 'Stop validation') return;
      console.error('Excel read error:', err);
      Swal.fire({ icon: 'error', title: 'File Error', text: 'Could not read your Excel file.'

      });
    }
  };
  

  reader.readAsBinaryString(file);
 });
 
</script>

 