<?php 
//error_reporting(E_ALL);
require_once('../../auth.php');
require_once('../../config.php');
require_once ('../../new_header.php');
$empid = $_SESSION['ERP_SESS_ID'];
?>
<link rel="stylesheet" type="text/css" href="list.css">
<div id="page-wrapper">
  <div class="row align-items-center">
    <div class="col-md-4 text-left">
      <!-- Optional left column content if needed -->
    </div>
    
    <div class="col-md-4 text-center">
      <h3 class="text-uppercase font-weight-bold" style="color: #900c09;">
        <i class="fa fa-upload" aria-hidden="true"></i> Import Bank Statement
      </h3>
    </div>
    
    <div class="col-md-4 text-right">
      <a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/mngimprtstmnt.php" 
        class="btn btn-warning btn-sm font-weight-bold mt-2 mb-2">
        <i class="fa fa-arrow-left"></i> Back to List
      </a>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-12">
      <div class="alert alert-info shadow-sm">
        <h5><strong class="text-success"><u>Things To Follow Before Importing/Uploading A File:</u></strong></h5>
        <ol class="pl-3" style="font-size: 15px;">
          <li>Download the <u><a href="sample_bank_statement.xls" class="text-primary">sample Excel file</a></u> first. Delete the demo data and enter your details according to the headings/columns in the file before importing it..</li>
          <li>Download the <u><a href="importcondition.doc" class="text-primary">Upload Conditions</a></u> to avoid errors.</li>
          <li>Ensure <strong>Transaction Date</strong>, <strong>Amount Type</strong> and <strong>Amount</strong> are mandatory.The Amount Type should be either <strong>"Credit" or "Debit"</strong>.</li>
          <li class="text-danger">Use only "Credit" or "Debit" in amount type fields. Avoid Cr/Dr.</li>
          <li>Upload only <code>.xls</code> files. Do not change the extension.</li>
          <li class="text-danger">Do not include currency symbols <b>(Rs)</b> in Amount. Use only numbers.</li>
          <li class="text-danger">Do not modify the column headers.</li>
          <li class="text-danger">Use <code>dd-mm-yyyy</code> date format in Excel.</li>
          <li class="text-danger">Avoid duplicates with same reference number, date, and amount, amount type, and description.</li>
          <li class="text-danger">Closing balance is mandatory.</li>
        </ol>
      </div>
    </div>
  </div>

  <div class="row justify-content-center mt-4">
    <div class="col-md-12">
      <div class="card shadow-sm">
        <div class="card-body">
          <form method="post" id="bankImportForm" enctype="multipart/form-data">
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="orgpdfrm">Organisation</label>
                <select class="form-control select2" name="orgpdfrm" id="orgpdfrm">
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

              <div class="form-group col-md-4">
                <label for="bnkaccnt">Bank Account</label>
                <select class="form-control select2" name="bnkaccnt" id="bnkaccnt">
                  <option value="">--- Select Bank Account ---</option>
                </select>
                <div id="errorbnkaccnt" class="text-danger small mt-1" style="display:none;">
                  <span id="bnkaccntmsg"></span>
                </div>
              </div>
              
              <div class="form-group col-md-4">
                <label for="bnkaccntnum">Bank Account Number</label>
                <select class="form-control select2" name="bnkaccntnum"  id="bnkaccntnum">
                    <option value="">--- Select Bank Account Number ---</option>
                </select>
                <div id="errorbnkaccntnum"class="text-danger small mt-1" style="display:none;">
                    <span id="bnkaccntnmmsg"></span>
                </div>
              </div>

              <div class="form-group col-md-4">
                <label for="importdoc">Upload File</label>
                <input type="file" class="form-control" name="importdoc" id="importdoc">
                <div id="errorimportdoc" class="text-danger small mt-1" style="display:none;">
                  <span id="importdocmsg"></span>
                </div>
              </div>
            </div>

            <?php
                $statement_upload_access = false;
                $access_query = mysqli_query($con, "SELECT employees FROM fin_payment_access WHERE payment = 'Statement Upload'");

                while ($access = mysqli_fetch_object($access_query)) {
                    $employees = array_map('trim', explode(',', $access->employees));
                    if (in_array((string)$empid, $employees, true)) {
                        $statement_upload_access = true;
                        break;
                    }
                }
            if ($statement_upload_access) { ?>
              <div class="form-group text-right mt-3">
                <input type="submit" name="imprtsbmt" id="imprtsbmt" value="Upload Statement" class="btn btn-success font-weight-bold">
              </div>
            <?php } ?>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
      <!-- /#page-wrapper -->
      <?php require_once('../../new_footer.php'); ?>
      
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!--- Add by rani --------------->
<script>
$(document).ready(function () {

    let duplicateConfirmed = false;
    let dbDuplicateConfirmed = false;
    let uploadInProgress = false;

    const form = $('#bankImportForm')[0];
    const submitBtn = $('#imprtsbmt');

    // Escape values before inserting into HTML.
    function escapeHtml(value) {
        return String(value ?? '—').replace(/[&<>"']/g, function (char) {
            return {'&': '&amp;','<': '&lt;','>': '&gt;','"': '&quot;',"'": '&#039;' }[char];
        });
    }

    // =========FORM SUBMIT AND VALIDATION===========================================
    $('#bankImportForm').on('submit', function (e) {
        e.preventDefault();
        if (uploadInProgress) {
            return;
        }
        $("#errororgpdfrm, #errorbnkaccnt, #errorbnkaccntnum, #errorimportdoc").hide();
        $("#orgpdfrmmsg, #bnkaccntmsg, #bnkaccntnmmsg, #importdocmsg").text('');
        let hasError = false;
        if ($("#orgpdfrm").val() === '') {
            $("#errororgpdfrm").show();
            $("#orgpdfrmmsg").text("Please select the organisation.");
            hasError = true;
        }
        if ($("#bnkaccnt").val() === '') {
            $("#errorbnkaccnt").show();
            $("#bnkaccntmsg").text("Please select the bank account.");
            hasError = true;
        }
        if ($("#bnkaccntnum").val() === '') {
            $("#errorbnkaccntnum").show();
            $("#bnkaccntnmmsg").text("Please select the bank account number.");
            hasError = true;
        }
        if (!form.elements['importdoc'].files.length) {
            $("#errorimportdoc").show();
            $("#importdocmsg").text("Please upload the bank statement.");
            hasError = true;
        }

        if (hasError) {
            return;
        }

        // Reset flags for a new upload.
        duplicateConfirmed = false;
        dbDuplicateConfirmed = false;

        uploadStatement();
    });
    // =========UPLOAD FUNCTION=========================================
    function uploadStatement() {
        if (uploadInProgress) {
            return;
        }

        const formData = new FormData(form);
        formData.set('duplicate_confirmed',duplicateConfirmed ? '1' : '0');
        formData.set('db_duplicate_confirmed',dbDuplicateConfirmed ? '1' : '0');
        uploadInProgress = true;
        submitBtn.prop('disabled', true);

        $.ajax({
            url: 'upload_importbnk_statement.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',

            beforeSend: function () {
                Swal.fire({
                    title: 'Uploading...',
                    text: 'Please wait while we process your file.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: function () {
                        Swal.showLoading();
                    }
                });
            },

            success: function (res) {
                // ========== EXCEL HEADER MISMATCH ALERT ==========
                if (res.status === 'error' && res.header_errors) {
                    uploadInProgress = false;
                    submitBtn.prop('disabled', false);
                    let errorMessage = `
                        <div style="text-align:left;"><p>${escapeHtml(res.message)}</p>`;
                    res.header_errors.forEach(function(error) {
                        errorMessage += `
                            <div style="border:1px solid #ddd; border-radius:6px; padding:10px; margin-bottom:8px;">
                                <strong>Column ${escapeHtml(error.column)}</strong><br>
                                <span style="color:green;"><b>Expected:</b> ${escapeHtml(error.expected)}</span><br>
                                <span style="color:red;"><b>Uploaded:</b> ${escapeHtml(error.actual)}</span>
                            </div>
                        `;
                    });

                    errorMessage += '</div>';
                    Swal.fire({
                        icon: 'error',
                        title: 'Excel Header Mismatch',
                        html: errorMessage,
                        width: 550,
                        confirmButtonText: 'OK',
                        allowOutsideClick: false
                    });
                    return;
                }
                // ========== END HEADER MISMATCH ALERT ==========
                // =========DUPLICATE CONFIRMATION===================================
                if (res.status === 'confirm_duplicate') {
                    Swal.close();

                    const duplicateType = res.duplicate_type || 'excel';
                    const isDatabaseDuplicate = duplicateType === 'database';

                    const duplicates = Array.isArray(res.duplicates)? res.duplicates: [];
                    let detailsHtml = '';

                    // --------DATABASE DUPLICATES--------------------------------------
                    if (isDatabaseDuplicate) {
                        detailsHtml = `
                            <div style="text-align:left;">
                                <div style="font-weight:700; color:#92400e; font-size:16px; margin-bottom:12px;">
                                    ${Number(res.duplicate_count ?? duplicates.length)}
                                    transaction record(s) already exist in the database.
                                </div>
                                <div style="max-height:300px;overflow-y:auto;padding-right:5px;">
                                    ${
                                        duplicates.length ? duplicates.map(function (item, index) {
                                            return `
                                                <div style="border:1px solid #e5e7eb;
                                                    border-radius:8px; padding:12px; margin-bottom:10px; background:#fff;">
                                                    <div style="font-weight:700; color:#92400e; margin-bottom:8px;">
                                                        Duplicate ${index + 1}
                                                    </div>

                                                    <div class="detail-row">
                                                        <span class="detail-label">Excel Row:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.excel_row)}
                                                        </span>
                                                    </div>

                                                    <div class="detail-row">
                                                        <span class="detail-label">Database Record ID:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.database_id)}
                                                        </span>
                                                    </div>

                                                    <div class="detail-row">
                                                        <span class="detail-label">Transaction Date:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.date)}
                                                        </span>
                                                    </div>

                                                    <div class="detail-row">
                                                        <span class="detail-label">Amount:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.amount)}
                                                        </span>
                                                    </div>

                                                    <div class="detail-row">
                                                        <span class="detail-label">Description:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.description)}
                                                        </span>
                                                    </div>

                                                    <div class="detail-row">
                                                        <span class="detail-label">Reference Number:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.reference)}
                                                        </span>
                                                    </div>

                                                    <div class="detail-row">
                                                        <span class="detail-label">Transaction Type:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.type)}
                                                        </span>
                                                    </div>
                                                </div>
                                            `;
                                        }).join(''): `
                                        <div>${escapeHtml(res.message || 'Duplicate records were found.')}</div>`
                                    }
                                </div>
                            </div>
                        `;
                    }
                    // --------EXCEL DUPLICATES------------------------------------
                    else {
                        detailsHtml = `
                            <div style="text-align:left;">
                                <div style="font-weight:700;color:#92400e;font-size:16px;argin-bottom:12px;">
                                    ${
                                        Number(res.duplicate_group_count ?? duplicates.length)
                                    }
                                    duplicate group(s) found in the Excel file.
                                </div>

                                <div style="max-height:300px; overflow-y:auto; padding-right:5px;">
                                    ${
                                        duplicates.length
                                        ? duplicates.map(function (item, index) {

                                            const rows = Array.isArray(item.rows)? item.rows : (item.matching_rows ??  item.excel_rows ?? item.excel_row ?? '—');
                                            const rowText = Array.isArray(rows) ? rows.join(', ') : rows;
                                            return `
                                                <div style="border:1px solid #e5e7eb; border-radius:8px; padding:12px; margin-bottom:10px; background:#fff; ">
                                                    <div style="font-weight:700; color:#92400e; margin-bottom:8px; ">
                                                        Duplicate Group ${index + 1}
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="detail-label">Matching Excel Rows:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(rowText)}
                                                        </span>
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="detail-label">Transaction Date:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.date ?? item.transaction_date)}
                                                        </span>
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="detail-label">Amount:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.amount)}
                                                        </span>
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="detail-label">Description:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.description)}
                                                        </span>
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="detail-label">Reference Number:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.reference)}
                                                        </span>
                                                    </div>
                                                    <div class="detail-row">
                                                        <span class="detail-label">Transaction Type:</span>
                                                        <span class="detail-value">
                                                            ${escapeHtml(item.type)}
                                                        </span>
                                                    </div>
                                                </div>
                                            `;
                                        }).join('')
                                        : `
                                        <div>${escapeHtml(res.message || 'Duplicate transactions were found in the Excel file.')}</div> `
                                    }
                                </div>
                            </div>
                        `;
                    }
                    const duplicateLocationText = isDatabaseDuplicate ? 'database': 'Excel file';
                    const fullHtml = `
                        ${detailsHtml}
                        <div class="duplicate-alert-note" style="text-align:left; margin-top:12px;">
                            <strong>Please review:</strong>
                            These duplicate transactions were found in the
                            <strong>${duplicateLocationText}</strong>.
                            <br><br>Choose <strong>Continue Anyway</strong>
                            to proceed, or <strong>Cancel Upload</strong> to stop.
                        </div>`;
                    Swal.fire({
                        icon: 'warning',
                        title: 'Duplicate Transactions Found',
                        html: fullHtml,
                        width: 700,
                        customClass: {
                            popup: 'duplicate-alert-popup',
                            title: 'duplicate-alert-title',
                            htmlContainer: 'duplicate-alert-content',
                            confirmButton: 'duplicate-alert-confirm',
                            cancelButton: 'duplicate-alert-cancel'
                        },
                        showCancelButton: true,
                        confirmButtonText: res.confirm_text || 'Continue Anyway',
                        cancelButtonText: res.cancel_text || 'Cancel Upload',
                        reverseButtons: true,
                        focusCancel: true,
                        allowOutsideClick: false,
                        allowEscapeKey: false

                    }).then(function (result) {
                        if (result.isConfirmed) {
                            if (isDatabaseDuplicate) {
                                dbDuplicateConfirmed = true;
                            } else {
                                duplicateConfirmed = true;
                            }
                            uploadInProgress = false;
                            uploadStatement();
                        } else {
                            duplicateConfirmed = false;
                            dbDuplicateConfirmed = false;
                            uploadInProgress = false;
                            submitBtn.prop('disabled', false);
                            Swal.fire({
                                icon: 'info',
                                title: 'Upload Cancelled',
                                text: 'The upload has been cancelled.'
                            });
                        }
                    });
                    return;
                }

                // ========UPLOAD SUCCESS======================================
                if (res.status === 'success') {
                    duplicateConfirmed = false;
                    dbDuplicateConfirmed = false;
                    uploadInProgress = false;
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: res.message
                    }).then(function () {
                        window.location.href = 'mngimprtstmnt.php';
                    });

                    return;
                }
                // ===============sERVER-SIDE VALIDATION / FAILURE================================
                uploadInProgress = false;
                submitBtn.prop('disabled', false);
                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text: res.message || 'File upload failed.'
                });
            },
            // =============aJAX ERROR=================================
            error: function (xhr) {
                uploadInProgress = false;
                submitBtn.prop('disabled', false);
                let errorMessage = 'Something went wrong during the upload.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMessage
                });
            }
        });
    }
});
</script>
<script>
    $(document).ready(function() {
      $("#orgpdfrm").change(function() {
        var orgnstn = $(this).val();
        
        if(orgnstn != "") {
          $.ajax({
            url:"get_bankacc.php",
            data:{orgpdfrm:orgnstn},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#bnkaccnt").html(resp);
            }
          });
        }
        else {
          $("#bnkaccnt").html('<option value="">Pick A Valid Organisation</option>');
        }
      });
    });
    //================== Account Number
    $("#bnkaccnt").change(function() {
        var bnkaccnt = $(this).val();

        if (bnkaccnt != "") {
            $.ajax({
                url: "get_bankacc.php",
                data: {bnkaccnt: bnkaccnt},
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    $("#bnkaccntnum").html(resp);
                }
            });
        } else {
            $("#bnkaccntnum").html(
                '<option value="">Pick A Bank Account Number</option>'
            );
        }
    });
  </script>
