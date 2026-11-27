<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

// $bank_id    = $_POST['bank_id'];
$fbi_id     = $_POST['fbi_id'];

// Fetch  record and its parent details
$query = mysqli_query($con, "SELECT 
        fbi.transac_dt, fbi.transac_type, fbi.transac_amt, fbi.account_num, fbi.reference,
        fsp.orgnstn_id,
        fmp.id As manualpay_id, fmp.new_utr, fmp.old_utr, fmp.remark, fmp.manualpay_appr_status
      FROM fin_banking_imports fbi
      LEFT JOIN fin_statement_preview AS fsp  ON fsp.id = fbi.preview_id
      LEFT JOIN fin_manual_payment AS fmp  ON fmp.import_id = fbi.id
      WHERE fbi.id = '$fbi_id'");

$details = mysqli_fetch_assoc($query);

// Assign values
$transac_dt            = date("d-m-Y ", strtotime($details['transac_dt']));
$transac_type          = $details['transac_type'];
$transac_amt           = $details['transac_amt'];
$new_utr               = $details['new_utr'];
$reference             = $details['reference'];  
$account_num           = $details['account_num'];
$remark                = $details['remark'];
$manualpay_id          = $details['manualpay_id'];
$manualpay_appr_status = $details['manualpay_appr_status'];
$orgnstn_id            = $details['orgnstn_id'];


function getPrjSubprj($con, $empid)
{
    $sql = mysqli_query($con, "SELECT  x.prj_id, x.subprj_id 
        FROM hr_employee_service_register x 
        JOIN mstr_emp y ON x.emp_name = y.id 
        WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$empid'
        UNION 
        SELECT  x.prj_id, x.subprj_id 
        FROM hr_employee_service_register x 
        JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
        WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$empid'");

    if ($sql && mysqli_num_rows($sql) > 0) {
        return mysqli_fetch_assoc($sql);
    }

    return null; //  important
}
$created_by = $_SESSION['ERP_SESS_ID'];
$data       = getPrjSubprj($con, $created_by);

$project_id    = $data['prj_id'];
$subproject_id = $data['subprj_id'];

?>


<!-- Modal HTML -->
<style>
.modal-dialog { max-width: 80%; height: auto; }
.modal-content { max-height: 90vh; display: flex; flex-direction: column; border-radius: 10px; overflow: hidden; }
.modal-body-custom { flex: 1; overflow-y: auto; padding: 25px 30px; background-color: #fff; scrollbar-width: thin; scrollbar-color: grey; }
.modal-body-custom::-webkit-scrollbar { width: 8px; }
.modal-body-custom::-webkit-scrollbar-thumb { background-color: #198754; border-radius: 4px; }
.modal-body-custom::-webkit-scrollbar-track { background: #eaf8ff; }
.card { border: 2px solid #198754; border-radius: 8px; background-color: #ffffff; }
.card-body { padding: 25px; }
.swal-bold-text { font-weight: bold; font-size: 16px; color: #333; }
.swal-title-red { font-weight: bold; font-size: 18px; color: red; }

</style>

<div class="modal fade" id="matchModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" id="matchForm">
      <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header bg-success text-white d-flex justify-content-center align-items-center position-relative">
          <h4 class="mb-1 fw-bolder text-center w-100 text-success">Move to Matched</h4>
          <button type="button" class="close text-white position-absolute" onclick="closeModal()" style="right: 15px;  font-size: 30px;">&times;
          </button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body-custom">
          <div class="card shadow-sm">
            <div class="card-body">
              <div class="row">
                <div class="col-md-4">
                  <label><b>Transaction Date</b> <span style="color:red">*</span></label>
                  <input type="text" class="form-control" value="<?= $transac_dt ?>" readonly>
                </div> 
                <div class="col-md-4">
                  <label><b>Transaction Type</b> <span style="color:red">*</span></label>
                  <input type="text" class="form-control" value="<?= $transac_type ?>" readonly>
                </div>
                <div class="col-md-4">
                  <label><b>Amount</b> <span style="color:red">*</span></label>
                  <input type="text" class="form-control" value="<?= $transac_amt ?>" readonly>
                </div>
                <div class="col-md-4 mt-1">
                  <label><b>Account Number</b> <span style="color:red">*</span></label>
                  <input type="text" class="form-control" value="<?= $account_num ?>" readonly>
                </div>
                <?php 
                  $existing_display_utr = (!empty($old_utr)) ? $old_utr : $reference;
                ?>
                <div class="col-md-4 mt-1">
                  <label><b>Existing UTR Number</b> <span style="color:red">*</span></label>
                  <input type="text" class="form-control" value="<?= $existing_display_utr ?>" readonly>
                </div>
                <div class="col-md-4 mt-1">
                  <label><b>New UTR Number</b> <span style="color:red">*</span></label>
                  <input type="text" class="form-control" name="newutr" value="<?= ($manualpay_appr_status == 6) ? '' : $new_utr ?>">
                </div>
                <div class="col-md-4 mt-1">
                  <label><b>Remark</b> <span style="color:red">*</span></label>
                  <textarea class="form-control" name="remark" rows="1"><?= ($manualpay_appr_status == 6) ? '' : $remark ?></textarea>
                </div>

                <input type="hidden" name="bank_id" value="<?= $bank_id ?>">
                <input type="hidden" name="fbi_id" value="<?= $fbi_id ?>">
                <input type="hidden" name="orgnstn_id" value="<?= $orgnstn_id ?>">               
                <input type="hidden" name="action_type" id="action_type" value="<?= isset($_POST['action_type']) ? $_POST['action_type'] : '' ?>">
                <input type="hidden" name="manualpay_id" value="<?= $manualpay_id; ?>">
                <input type="hidden" name="amount" value="<?= $transac_amt ?>">
                <input type="hidden" name="project" value="<?= $project_id ?>">
                <input type="hidden" name="sub_proj" value="<?= $subproject_id ?>">

              </div>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer" style="background-color: white;">
          <button type="submit" class="btn btn-success fw-bold px-4">Confirm</button>
          <button type="button" class="btn btn-danger" onclick="closeModal()">Close</button>
        </div>

      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  async function fetchUTRs() {
    try {
      const response = await fetch('manual_match_bankassign/get_subtype_list.php');
      if (!response.ok) throw new Error('Network issue');

      const data = await response.json();
      return (data.utrs || []).map(u => u.toUpperCase().trim());

    } catch (err) {
      console.error("Failed to fetch UTRs:", err);

      Swal.fire({
        icon: "error",
        title: "UTR Fetch Error",
        text: "Unable to load UTR list. Please refresh the page.",
        confirmButtonColor: "#35551bff"
      });

      return []; 
    }
  }

function closeModal() {
    const modal = document.getElementById('matchModal');
    modal.classList.remove('show');
    modal.style.display = 'none';
}

document.querySelector("input[name='newutr']").addEventListener("input", function() {
    this.style.border = "";
    this.style.boxShadow = "";
});

document.querySelector("textarea[name='remark']").addEventListener("input", function() {
    this.style.border = "";
    this.style.boxShadow = "";
});


// Handle form submit
  document.getElementById("matchForm").addEventListener("submit", async function(e){
    e.preventDefault();
    
    let submitBtn = document.querySelector("#matchForm button[type='submit']");

    let newUtrInput = document.querySelector("input[name='newutr']");
    let remarkBox  = document.querySelector("textarea[name='remark']");

    let newUtr = newUtrInput.value.trim();
    let remark = remarkBox.value.trim();

    // Reset styles
    newUtrInput.style.border = "";
    newUtrInput.style.boxShadow = "";
    remarkBox.style.border = "";
    remarkBox.style.boxShadow = "";

    // UTR required
    if (newUtr === "") {
        newUtrInput.style.border = "2px solid red";
        Swal.fire({
            icon: 'warning',
            title: 'UTR Required',
            text: 'Please enter the new UTR number.'
        });
        return;
    }

    //  await now works
    const existingUTRs = await fetchUTRs();

    if (existingUTRs.includes(newUtr.toUpperCase())) {
        newUtrInput.style.border = "2px solid red";
        Swal.fire({
            icon: "error",
            title: "Duplicate UTR Detected",
            html: "<span class='swal-bold-text'>This UTR already exists.</span>"
        });
        return;
    }

    // Remark required
    if (remark === "") {
        remarkBox.style.border = "2px solid red";
        Swal.fire({
            icon: "warning",
            title: "Remark Required",
            text: "Please enter a remark."
        });
        return;
    }

    // Continue confirmation...
     Swal.fire({
        title: '<span class="swal-title-red">Are you sure?</span>',
        html: '<span class="swal-bold-text">Do you want to move this record to Matched?</span>',
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#198754",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Confirm"
    }).then(result => {
        if(result.isConfirmed){
          // Disable button after confirm
          submitBtn.disabled = true;
          submitBtn.innerText = "Processing...";

          let formData = new FormData(document.getElementById('matchForm'));

          let actionType = document.getElementById('action_type').value.trim();
          let url = '';
          let redirectUrl = '';

          if (actionType === 'edit') {
              url = 'manualpay_match_insert.php';
              redirectUrl = 'manual_payment_report_list.php?lo_type=my_all';
          } else if (actionType === 'insert') {
              url = 'manual_match_bankassign/manualpay_match_insert.php';
              redirectUrl = 'manual_match_bankassign/manual_payment_report_list.php?lo_type=my_all';
          }


            fetch(url,{ method: 'POST', body: formData })
              .then(res => res.json())
              .then(data => {
                  if(data.status === 'success'){
                      Swal.fire({
                          icon: 'success',
                          title: 'Successfully Added!',
                          text: data.message,
                          confirmButtonColor: '#198754'
                      }).then(() => {
                          closeModal();
                          window.location.href = redirectUrl;
                      });
                  } else {
                    // Enable button again if failed
                    submitBtn.disabled = false;
                    submitBtn.innerText = "Submit";
                    Swal.fire({ icon: 'error', title: 'Error!', text: data.message, confirmButtonColor: '#d33' });
                  }
              })
              .catch(err => {
                  // Enable button again if failed
                  submitBtn.disabled = false;
                  submitBtn.innerText = "Submit";
                  Swal.fire({ icon: 'error', title: 'Error!', text: 'Something went wrong.', confirmButtonColor: '#d33' });
                  console.error(err);
              });
        }
    });
});

</script>
