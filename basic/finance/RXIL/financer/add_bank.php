<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php'); 
   require_once '../../../new_header.php';
   include('../../../workflownotif.php');
   include('../../../approvalmatrixfunction.php');
   include "financer_common_function.php";
   ?>
   <?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
$type = $_GET['type'];
$edit_data = mysqli_query($con, "SELECT x.*,x.id as xid,x.financer_id as xfinancer,y.* FROM `fin_rxil_financer` x,`fin_rxil_financer_dtls` y WHERE x.id=y.financer_id AND x.`id`=".$id);

$edit_value = mysqli_fetch_object($edit_data);
}


function formatDate($date, $format) {
    return date($format, strtotime($date));
}
//For data update
if (isset($_POST['addsbmt'])) {
     //echo "<pre>";print_r($_POST);exit;
    // Start transaction
    mysqli_begin_transaction($con);
    
    try {
        // Input variables
        $id = $_GET['id'];
        $financer   = $_POST['financer'];
        $organisation = $_POST['orgnz_id'];
        $from_date = date('Y-m-d', strtotime($_POST['from_date']));
        $to_date = date('Y-m-d', strtotime($_POST['to_date']));
        $message = $_POST['description'];
        $total_amount = floatval(str_replace(['₹', ',', ' '], '', $_POST['totalAmount']));
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $status = 0;
        $stage = 0;
        $ip_addrs = $_SERVER['REMOTE_ADDR'];
        $id = $_GET['id'];
        $bank_id = count($_POST['bank_id']); 
        
        // Update the financer details
        $update_qry = "UPDATE `fin_rxil_financer` 
                       SET `total_amount`='$total_amount',`status`='$status', `stage_no`='$stage',`valid_dt`='$from_date',`valid_upto`='$to_date'
                       WHERE `id` = '$id'";
        if (!mysqli_query($con, $update_qry)) {
            throw new Exception("Error updating fin_rxil_financer: " . mysqli_error($con));
        }

        // Insert into history table
        $histry_qry = "INSERT INTO `fin_rxil_financer_histry`(`financer_id`, `approved_by`, `status`, `app_status`, `stage_no`,`message`,`stage_remark`, `created_on`, `ip_addrs`) 
                       VALUES ('$id','$created_by','0','0','0','$message','Added','$created_on','$ip_addrs')";
        
        if (!mysqli_query($con, $histry_qry)) {
            throw new Exception("Error inserting into fin_rxil_financer_histry: " . mysqli_error($con));
        }

        // Insert new details
        for ($i = 0; $i < $bank_id; $i++) {
            $current_bank_id = $_POST['bank_id'][$i];
            $limit_val = str_replace(['₹', ',', ' '], '', $_POST['limit_val'][$i]);
            $limit_val = (float)$limit_val;

            if (!empty($current_bank_id) && is_numeric($limit_val)) {
                $details_qry = "INSERT INTO `fin_rxil_financer_dtls`(`financer_id`, `bank_id`, `limit_val`) 
                                VALUES ('$id', '$current_bank_id', '$limit_val')";
                                
                if (!mysqli_query($con, $details_qry)) {
                    throw new Exception("Error inserting new details: " . mysqli_error($con));
                }
            }
        }

        // Commit transaction
        mysqli_commit($con);
        $menuurl = "finance/RXIL/financer/mng_financer.php";
        $menuid = getMenuById($con, $menuurl);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $sessionid);
        $stage_no = '0';
        $status = '0';
        $reqamount = $_POST['totalAmount'];
        $table = 'fin_rxil_financer_histry';
        $fieldname = 'financer_id';
        $refid = $id;
        $refcolmn = 'app_status';
        $stage_nm = 'stage_no';
        $prj_id = '';
        $subprj_id = '';
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $prj_id, $subprj_id, $deptid, $reqamount, $sessionid, $table, $fieldname, $refid, $refcolmn, $stage_nm);
       
        $status_type = "Added";
        $notmsg = "Financer Req No " .$id . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval In First Stage";
        saveNotice($con, $id, "Financer Request", '0', "finance/RXIL/financer/financer_view.php?id=" . $id, $reqamount, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $created_on);

        // Success message
        echo "<script>alert('Bank Limit No " . $id . " Added successfully.'); window.location.replace('mng_financer.php');</script>";
        
    } catch (Exception $e) {
        // Rollback transaction in case of an error
        mysqli_rollback($con);
        error_log("Error: " . $e->getMessage());
        echo "<script>alert('An error occurred: " . addslashes($e->getMessage()) . "');</script>";
    }
}

?>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center"><?php if ($edit_value->status != 1){ ?>Update Financer <?php }else{?> Add Bank <?php }?>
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
                  <form class="form-row" method="POST" enctype="" action="">
                    <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="organization">Financer</label>

                                <select name="financer" class="form-control select2" id="financer"
                                    <?php if ($edit_value->status == 1) { echo 'disabled'; } ?>>
                                    <option value="">--Select Financer--</option>
                                    <?php
                                    $financer_list = mysqli_query($con, "SELECT id, companynm, dprtmnt, pan, bilphone FROM prj_creditor WHERE group_subtype=141");

                                    while ($financer = mysqli_fetch_object($financer_list)) { ?>
                                        <option value="<?php echo $financer->id; ?>"
                                            <?php if ($edit_value->xfinancer == $financer->id) { echo "selected"; } ?>>
                                            <?php echo htmlspecialchars($financer->companynm) . ' (' . 
                                                         htmlspecialchars($financer->dprtmnt) . ', ' . 
                                                         htmlspecialchars($financer->bilphone) . ', ' . 
                                                         htmlspecialchars($financer->pan) . ')'; ?>
                                        </option>
                                    <?php } ?>
                                </select>

                                <?php if ($edit_value->status == 1) { ?>
                                    <!-- Hidden input to preserve financer value in submission -->
                                    <input type="hidden" name="financer" value="<?php echo htmlspecialchars($edit_value->xfinancer); ?>">
                                    <input type="hidden" id="financer_id" name="financer_id" value="<?php echo htmlspecialchars($edit_value->financer_id); ?>">
                                <?php } ?>
                                <input type="hidden" name="typecat" id="typecat" value="<?php echo htmlspecialchars($type); ?>">
                                <small id="financer_error" style="color: red; display: none;">Please select a financer.</small>
                            </div>
                        </div>

                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="organization">Organization</label>

                            <select name="orgnz_id" id="orgnz_id" class="form-control select2"
                                <?php if ($edit_value->status == 1) { echo 'disabled'; } ?>>
                                <option value="">---Select Organisation---</option>
                                <?php
                                $organisation_list = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC");
                                while ($org = mysqli_fetch_object($organisation_list)) { ?>
                                    <option value="<?php echo $org->id; ?>"
                                        <?php if($edit_value->orgnz_id == $org->id) { echo "selected"; } ?>>
                                        <?php echo htmlspecialchars($org->organisation); ?>
                                    </option>
                                <?php } ?>
                            </select>

                            <?php if ($edit_value->status == 1) { ?>
                                <!-- Hidden input to preserve orgnz_id value -->
                                <input type="hidden" name="orgnz_id" value="<?php echo htmlspecialchars($edit_value->orgnz_id); ?>">
                            <?php } ?>

                            <small id="organ_error" style="color: red; display: none;">Please select an organisation.</small>
                        </div>
                    </div>
                    <?php $readonly = ($type == 'bank') ? 'readonly' : ''; ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group date">
                            <label for="from_date">Valid From</label>
                            <div class="form-group">
                                <input type="text" name="from_date" class="form-control" id="from_date"
                                    value="<?php echo isset($edit_value->valid_dt) ? date('d-m-Y', strtotime($edit_value->valid_dt)) : ''; ?>"
                                    <?php //if ($edit_value->status == 1) { echo 'readonly'; } ?> <?= $readonly ?>>

                                <small id="fromdt_error" style="color: red; display: none;">Please select from date.</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group date">
                            <label for="to_date">Valid Upto</label>
                            <div class="form-group">
                                <input type="text" name="to_date" class="form-control" id="to_date"
                                    value="<?php echo isset($edit_value->valid_upto) ? date('d-m-Y', strtotime($edit_value->valid_upto)) : ''; ?>"
                                    <?php //if ($edit_value->status == 1) { echo 'readonly'; } ?> <?= $readonly ?>>
                                
                                <small id="todt_error" style="color: red; display: none;">Please select to date.</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <h5 class="border-bottom fw-bolder">Bank & Limit Details :</h5>

                  <?php
                  $today = date('Y-m-d');
                  $orgnz_id = isset($edit_value->orgnz_id) ? intval($edit_value->orgnz_id) : '';
                  $financer_id = isset($edit_value->xid) ? intval($edit_value->xid) : '';

                  $banks = [];
                  $bankqry = mysqli_query($con, "
                      SELECT b.id AS bank_id, b.bankname 
                      FROM fin_rxil_financer_dtls f 
                      JOIN fin_bankname b ON f.bank_id = b.id 
                      WHERE f.financer_id = $financer_id
                  ");

                  while ($row = mysqli_fetch_assoc($bankqry)) {
                      $banks[] = $row;
                  }
                  ?>
                  <table class='table table-bordered' style='width: 100%;'>
                      <thead>
                          <tr>
                              <th>Sl No.</th>
                              <th>Bank Name</th>
                              <th>Bank Limit</th>
                              <th>Valid From</th>
                              <th>Valid Upto</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php
                          $sl = 1;
                          $totalLimit = 0;

                          foreach ($banks as $bank) {
                              $bank_id = intval($bank['bank_id']);
                              $bankname = htmlspecialchars($bank['bankname'], ENT_QUOTES, 'UTF-8');

                              $limitqry = mysqli_query($con, "
                                  SELECT limit_val, valid_dt, valid_upto 
                                  FROM fin_rxil_bnk_limit 
                                  WHERE bank_id = $bank_id 
                                    AND orgnz_id = $orgnz_id 
                                    AND status = 1 
                                    AND valid_dt <= '$today' 
                                    AND valid_upto >= '$today' 
                                  ORDER BY id DESC 
                                  LIMIT 1
                              ");

                              if ($limitqry && mysqli_num_rows($limitqry) > 0) {
                                  $limitdata = mysqli_fetch_assoc($limitqry);
                                  $limit = floatval($limitdata['limit_val']);
                                  $valid_dt = htmlspecialchars($limitdata['valid_dt'], ENT_QUOTES, 'UTF-8');
                                  $valid_upto = htmlspecialchars($limitdata['valid_upto'], ENT_QUOTES, 'UTF-8');
                              } else {
                                  $limit = 0.00;
                                  $valid_dt = '0000-00-00';
                                  $valid_upto = '0000-00-00';
                              }

                              $totalLimit += $limit;
                              $limit_amount = "₹" . number_format($limit, 2);

                              echo "<tr>
                                      <td>{$sl}</td>
                                      <td>{$bankname}</td>
                                      <td>{$limit_amount}</td>
                                      <td>{$valid_dt}</td>
                                      <td>{$valid_upto}</td>
                                    </tr>";
                              $sl++;
                          }
                          ?>
                          <tr>
                              <td colspan='2' class='fw-bolder'>Total Amount</td>
                              <td class='fw-bolder'>₹<?php echo number_format($totalLimit, 2); ?></td>
                              <td colspan='3'></td>
                          </tr>
                          <tr>
                              <td colspan='2' class='fw-bolder'>Total Amount In Words</td>
                              <td class='fw-bolder'>
                                  <?php echo htmlspecialchars(convert_number_to_words($totalLimit) . ' Rupees Only', ENT_QUOTES, 'UTF-8'); ?>
                              </td>
                              <td colspan='3'></td>
                          </tr>
                      </tbody>
                  </table>
                  <?php if($type != 'date'){?>
                    <div class="col-lg-12">
                        <h5 class="border-bottom fw-bolder">Add Bank</h5>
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
                  <?php } ?>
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
                        <input type="submit" name="addsbmt" id="addsbmt" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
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
            format: 'DD-MM-YYYY',
            icons: {
                time: 'fa fa-clock',
                date: 'fa fa-calendar',
                up: 'fa fa-chevron-up',
                down: 'fa fa-chevron-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-calendar-day',
                clear: 'fa fa-trash',
                close: 'fa fa-times'
            },
        });
    }

    initializeDatePicker('#from_date');
    initializeDatePicker('#to_date');

    $('#from_date').on('dp.change', function (e) {
        if (e.date) {
            $('#to_date').data("DateTimePicker").minDate(e.date);
        } else {
            $('#to_date').data("DateTimePicker").minDate(false);
        }
    });

    var toDate = $('#to_date').val();
    if (toDate) {
        var parsedDate = moment(toDate, 'DD-MM-YYYY');
        if (parsedDate.isValid()) {
            $('#to_date').data('DateTimePicker').minDate(parsedDate);
        }
    }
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
                <input type="text" name="limit_vall[${bankIdCounter}]" class="form-control limit_vall limit-input" placeholder="Limit in INR format" readonly>
            </div>
            <input type="hidden" name="hid_limit[${bankIdCounter}]" value="" class="form-control">
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <input type="text" name="valid_fmm[${bankIdCounter}]" class="form-control valid_fmm limit-input" readonly>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <input type="text" name="valid_too[${bankIdCounter}]" class="form-control valid_too limit-input"  readonly>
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
$(document).ready(function () {
    if ($("#orgnz_id").val()) {
        get_bank($('select[name^="bank_id"]'));
    }
});

function get_bank($dropdown) {
    var orgn = $('#orgnz_id').val();
    var financer_id = $("#financer_id").val();
    if (orgn && financer_id) {
        $.ajax({
            url: "financer_function.php",
            type: "POST",
            data: { orgn: orgn, financer: financer_id },
            dataType: "json",
            success: function (response) {
                $dropdown.each(function () {
                    var bankDropdown = $(this);
                    bankDropdown.empty().append('<option value="">--Select Bank--</option>');

                    if (response.length > 0) {
                        response.forEach(function (bank) {
                            bankDropdown.append(
                                `<option value="${bank.id}">${bank.name}</option>`
                            );
                        });
                    } else {
                        console.warn("No bank available for the selected organization.");
                        bankDropdown.empty().append('<option value="">--No Bank Available--</option>');
                        setLimitAndTotalToZero(bankDropdown);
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

function formatCurrency(amount) {
    amount = amount.toString().replace(/[^0-9.-]+/g, '');
    
    var number = parseFloat(amount);
    
    if (!isNaN(number)) {
        return number.toLocaleString('en-IN', { style: 'currency', currency: 'INR' });
    } else {
        return '₹0';
    }
}

</script>
<script>
    $(document).ready(function () {
    $("#addsbmt").click(function (event) {
        var description = $("#description").val();
        var typecat = $("#typecat").val();
        let hasError = false;

        // Clear all errors initially
        $('#message_error').hide();
        $('.bank_error').hide();
        $('#total_error').hide();

        // Validate description for 'date', 'alltype', or 'bank'
        if (['date', 'alltype', 'bank'].includes(typecat)) {
            if (!description.trim()) {
                $('#message_error').show();
                hasError = true;
            }
        }

        // Additional validations only if typecat is 'bank'
        if (typecat === 'bank') {
            // Validate all bank dropdowns
            $('select[name^="bank_id"]').each(function () {
                var dropdown = $(this);
                var bankError = dropdown.siblings('.bank_error');

                // Add error element if it doesn't exist
                if (!bankError.length) {
                    bankError = $('<small class="bank_error" style="color: red; display: none;">Please select a bank.</small>');
                    dropdown.parent().append(bankError);
                }

                // Show/hide error
                if (!dropdown.val()) {
                    bankError.show();
                    hasError = true;
                } else {
                    bankError.hide();
                }
            });

            // Validate total amount
            const totalAmountEl = document.getElementById('totalAmount');
            const totalError = document.getElementById('total_error');
            let totalAmount = parseFloat((totalAmountEl?.value || "0").replace(/[^0-9.]/g, ""));
            if (isNaN(totalAmount) || totalAmount === 0) {
                totalError.style.display = 'inline';
                totalError.textContent = 'Total amount cannot be 0';
                hasError = true;
            } else {
                totalError.style.display = 'none';
            }
        }

        // Prevent form submission if there’s any error
        if (hasError) {
            event.preventDefault();
        }
    });
});


</script>

