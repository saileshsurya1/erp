<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$bank_id    = $_POST['bank_id'];
$details_id = $_POST['details_id'];

// Fetch ONLY THIS record and its parent details
$query = mysqli_query($con, "SELECT 
        ms.new_utr, ms.remark, ms.id as manual_id,ms.old_utr,ms.manual_appr_status,    
        de.id AS detail_id,de.amount, de.amount_type,de.transaction_date, de.account_number,de.utr_number,
        n.organization_id,n.project_id,n.subproject_id
      FROM single_statement_main_details n
      LEFT JOIN single_statement_details de
            ON de.parent_id = n.id
      LEFT JOIN single_manual_statement ms
            ON ms.single_deatils_id = de.id
      WHERE de.id = '$details_id'");

$details = mysqli_fetch_assoc($query);

// Assign values
$transaction_date = date("d-m-Y H:i:s", strtotime($details['transaction_date']));
$amount_type      = $details['amount_type'];
$amount           = $details['amount'];
$new_utr          = $details['new_utr'];
$utr_number       = $details['utr_number'];  
$old_utr          = $details['old_utr'];
$account_number   = $details['account_number'];
$remark           = $details['remark'];
$manual_id        = $details['manual_id'];
$manual_appr_status = $details['manual_appr_status'];

$org_id = $details['organization_id'];
$pro_id = $details['project_id'];
$sub_id = $details['subproject_id'];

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
                  <input type="text" class="form-control" value="<?= $transaction_date ?>" readonly>
                </div> 
                <div class="col-md-4">
                  <label><b>Transaction Type</b> <span style="color:red">*</span></label>
                  <input type="text" class="form-control" value="<?= $amount_type ?>" readonly>
                </div>
                <div class="col-md-4">
                  <label><b>Amount</b> <span style="color:red">*</span></label>
                  <input type="text" class="form-control" value="<?= $amount ?>" readonly>
                </div>
                <div class="col-md-4 mt-1">
                  <label><b>Account Number</b> <span style="color:red">*</span></label>
                  <input type="text" class="form-control" value="<?= $account_number ?>" readonly>
                </div>
                <?php 
                  $existing_display_utr = (!empty($old_utr)) ? $old_utr : $utr_number;
                ?>
                <div class="col-md-4 mt-1">
                  <label><b>Existing Reference Number</b> <span style="color:red">*</span></label>
                  <input type="text" class="form-control" value="<?= $existing_display_utr ?>" readonly>
                </div>
                <div class="col-md-4 mt-1">
                  <label><b>New Reference Number</b> <span style="color:red">*</span></label>
                  <input type="text" class="form-control" name="newutr" value="<?= ($manual_appr_status == 6) ? '' : $new_utr ?>">
                </div>
                <div class="col-md-4 mt-1">
                  <label><b>Remark</b> <span style="color:red">*</span></label>
                  <textarea class="form-control" name="remark" rows="1"><?= ($manual_appr_status == 6) ? '' : $remark ?></textarea>
                </div>

                <input type="hidden" name="bank_id" value="<?= $bank_id ?>">
                <input type="hidden" name="details_id" value="<?= $details_id ?>">
                <input type="hidden" name="org_id" value="<?= $org_id ?>">
                <input type="hidden" name="project_id" value="<?= $pro_id ?>">
                <input type="hidden" name="subproject_id" value="<?= $sub_id ?>">
                <input type="hidden" name="action_type" id="action_type" value="<?= isset($_POST['action_type']) ? $_POST['action_type'] : '' ?>">
                <input type="hidden" name="manual_id" value="<?= $manual_id; ?>">
                <input type="hidden" name="amount" value="<?= $amount ?>">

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
      const response = await fetch('get_subtype_list.php');
      if (!response.ok) throw new Error('Network issue');

      const data = await response.json();
      //return (data.utrs || []).map(u => u.toUpperCase().trim());
       return (data.utrs || [])
      .map(u => (u.utr || '').toUpperCase().trim())
      .filter(Boolean); 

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
  document.getElementById('matchModal').style.display = 'none';
  document.getElementById('matchModal').classList.remove('show');

  document.body.classList.remove('modal-open');
  document.body.style.overflow = 'auto';
  document.body.style.paddingRight = '0';

  document.querySelector('.modal-backdrop')?.remove();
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
document.getElementById("matchForm").addEventListener("submit", function(e){
    e.preventDefault();
    let newUtr = document.querySelector("input[name='newutr']").value.trim();

    if(newUtr === ""){
      let input = document.querySelector("input[name='newutr']");
      input.style.border = "2px solid red";
      input.style.boxShadow = "0 0 3px #d33";
      Swal.fire({
          icon: 'warning',
          title: '<span class="swal-title-red">Reference Required</span>',
          html: '<span class="swal-bold-text">Please enter the New Reference number before confirming.</span>',
          confirmButtonColor: '#198754'
      });
      return;
    }

    // FORMAT CHECK (8–22 ALPHANUMERIC)
    // const utrPattern = /^[A-Za-z0-9]{8,22}$/;
    // if (!utrPattern.test(newUtr)) {
    //   highlightField("newutr", true); 
    //   Swal.fire({
    //       icon: "error",
    //       title: "Invalid UTR Format",
    //       html: "<span class='swal-bold-text'>UTR must be 8–22 characters long and contain only A–Z or 0–9.</span>",
    //       confirmButtonColor: "#198754"
    //   });
    //   return false;
    // }

    // Duplicate UTR Check
    fetchUTRs().then(existingUTRs => {
      if (existingUTRs.includes(newUtr.toUpperCase())) {
        let input = document.querySelector("input[name='newutr']");
        input.style.border = "2px solid red";
        input.style.boxShadow = "0 0 3px #d33";

        Swal.fire({
          icon: "error",
          title: "Duplicate UTR Detected",
          html: "<span class='swal-bold-text'>This UTR already exists in the system. Please verify the number.</span>",
          confirmButtonColor: "#35551bff"
        });

        return;
      }
    });

    let remarkBox = document.querySelector("textarea[name='remark']");
    let remark = remarkBox.value.trim();

    // -------- ONLY REMARK REQUIRED --------
    if (remark === "") {
        remarkBox.style.border = "2px solid red";
        remarkBox.style.boxShadow = "0 0 3px #d33";
        Swal.fire({
            icon: "warning",
            title: "Remark Required",
            text: "Please enter a remark before confirming.",
            confirmButtonColor: "#198754"
        });
        return;
    }
    
    const submitBtn = document.querySelector("#matchForm button[type='submit']");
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
            // Disable button after click
            submitBtn.disabled = true;
            submitBtn.innerHTML = "Processing...";

            let formData = new FormData(document.getElementById('matchForm'));
            fetch('match_modal_update.php', { method: 'POST', body: formData })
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
                            window.location.href = "manual_match_report_list.php?lo_type=my_all";
                        });
                    } else {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = "Submit";
                        Swal.fire({ icon: 'error', title: 'Error!', text: data.message, confirmButtonColor: '#d33' });
                    }
                })
                .catch(err => {
                  submitBtn.disabled = false;
                  submitBtn.innerHTML = "Submit";
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'Something went wrong.', confirmButtonColor: '#d33' });
                    console.error(err);
                });
        }
    });
});
</script>
